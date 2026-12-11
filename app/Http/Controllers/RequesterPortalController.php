<?php

namespace App\Http\Controllers;

use App\Enums\AccessType;
use App\Enums\DegreeType;
use App\Enums\DeliveryMode;
use App\Enums\FeePaymentStatus;
use App\Enums\RequestType;
use App\Enums\RoleEnum;
use App\Enums\VerificationStatus;
use App\Models\Country;
use App\Models\Courier;
use App\Models\CourierPrice;
use App\Models\Currency;
use App\Models\Department;
use App\Models\MessagingModule;
use App\Models\News;
use App\Models\PaymentGateway;
use App\Models\PaymentType;
use App\Models\ProfessionalDetail;
use App\Models\ProfessionCategory;
use App\Models\Program;
use App\Models\PushSubscription;
use App\Models\Requester;
use App\Models\SchoolDetail;
use App\Models\ShippingType;
use App\Models\State;
use App\Models\TranscriptFeePayment;
use App\Models\TranscriptRequest;
use App\Models\TranscriptType;
use App\Models\User;
use App\Notifications\Channels\WebPushChannel;
use App\Services\BucommsService;
use App\Services\NotificationDispatcher;
use App\Services\Payments\Flutterwave;
use App\Services\RequesterVerificationService;
use App\Services\TranscriptBillingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class RequesterPortalController extends Controller
{
    protected function requester(): Requester
    {
        /** @var Requester $user */
        $user = Auth::guard('requester')->user();
        $user->loadMissing([
            'school.program',
            'school.departmentRecord',
            'schoolDetails.program',
            'schoolDetails.departmentRecord',
            'professional.profession_category',
            'professional.profession',
            'verifier',
            'origin',
            'residence',
            'state',
        ]);

        return $user;
    }

    public function dashboard(): View
    {
        $requester = $this->requester();

        $requests = TranscriptRequest::with(['transcript_type', 'handlers'])
            ->where('requester_id', $requester->id)
            ->latest()
            ->get();

        $stats = [
            'total' => $requests->count(),
            'paid' => $requests->where('payment_status', true)->count(),
            'completed' => $requests->where('status', 1)->count(),
            'unread_messages' => MessagingModule::where('receiver', $requester->id)
                ->where('read', 0)
                ->count(),
        ];

        $recentRequests = $requests->take(5);
        $notifications = $requester->notifications()->latest()->limit(8)->get();
        $latestNews = News::published()->orderByDesc('published_at')->limit(3)->get();
        $pushSubscriptionCount = $requester->pushSubscriptions()->count();
        $vapidPublicKey = (string) config('services.webpush.vapid_public_key', '');
        if ($vapidPublicKey === '') {
            try {
                $vapidPublicKey = WebPushChannel::ensureVapidKeys()['publicKey'] ?? '';
            } catch (Throwable) {
                $vapidPublicKey = '';
            }
        }

        return view('portal.dashboard', compact(
            'requester',
            'stats',
            'recentRequests',
            'notifications',
            'latestNews',
            'pushSubscriptionCount',
            'vapidPublicKey'
        ));
    }

    public function markNotificationRead(string $id): RedirectResponse
    {
        $requester = $this->requester();
        $notification = $requester->notifications()->where('id', $id)->first();
        if ($notification && is_null($notification->read_at)) {
            $notification->markAsRead();
        }

        return back();
    }

    public function markAllNotificationsRead(): RedirectResponse
    {
        $this->requester()->unreadNotifications->markAsRead();

        return back()->with('success', 'All notifications marked as read.');
    }

    public function profile(): View
    {
        $requester = $this->requester();
        $countries = Country::orderBy('name')->get(['id', 'name', 'code']);
        $states = State::orderBy('name')->get(['id', 'name']);
        $departments = Department::orderBy('name')->get(['id', 'name', 'code']);
        $programs = Program::where('active', true)->orderBy('name')->get(['id', 'name', 'code', 'department_id']);
        $professionCategories = ProfessionCategory::where('active', true)
            ->with(['professions' => fn ($q) => $q->where('active', true)->orderBy('name')])
            ->orderBy('name')
            ->get();
        $nigeriaCountryId = $countries->firstWhere('code', 'NG')?->id;

        return view('portal.profile', compact(
            'requester',
            'countries',
            'states',
            'departments',
            'programs',
            'professionCategories',
            'nigeriaCountryId'
        ));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $requester = $this->requester();
        $isAlumni = $request->boolean('graduation_status');

        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'middle_name' => ['nullable', 'string', 'max:100'],
            'date_of_birth' => ['required', 'date', 'before:today'],
            'phone' => ['required', 'string', 'min:7', 'max:20'],
            'country_of_origin' => ['nullable', 'exists:countries,id'],
            'state_id' => ['nullable', 'exists:states,id'],
            'country_of_residence' => ['nullable', 'exists:countries,id'],
            'residence_state_id' => ['nullable', 'exists:states,id'],
            'current_address' => ['required', 'string', 'max:500'],

            'degree_type' => ['required', Rule::in([DegreeType::Undergraduate->value, DegreeType::Postgraduate->value])],
            'graduation_status' => ['required', 'boolean'],
            'department' => ['nullable', 'string', 'max:100'],
            'program_id' => ['required', 'exists:programs,id'],
            'graduation_year' => [
                Rule::requiredIf($isAlumni),
                'nullable',
                'integer',
                'min:1959',
                'max:' . (date('Y') + 1),
            ],

            'profession_category_id' => ['required', 'exists:profession_categories,id'],
            'profession_id' => [
                'required',
                Rule::exists('professions', 'id')->where('profession_category_id', $request->input('profession_category_id')),
            ],
            'designation' => ['nullable', 'string', 'max:150'],
            'office_address' => ['nullable', 'string', 'max:500'],
        ]);

        $wasRejected = $requester->isRejectedVerification();

        DB::transaction(function () use ($requester, $validated, $isAlumni, $wasRejected) {
            $updateData = [
                'first_name' => trim($validated['first_name']),
                'last_name' => trim($validated['last_name']),
                'middle_name' => $validated['middle_name'] ? trim($validated['middle_name']) : null,
                'date_of_birth' => $validated['date_of_birth'],
                'phone' => trim($validated['phone']),
                'country_of_origin' => $validated['country_of_origin'] ?? null,
                'state_id' => $validated['state_id'] ?? null,
                'country_of_residence' => $validated['country_of_residence'] ?? null,
                'residence_state_id' => $validated['residence_state_id'] ?? null,
                'current_address' => trim($validated['current_address']),
                'profile_status' => true,
            ];

            if ($wasRejected) {
                $updateData['verification_status'] = VerificationStatus::Pending->value;
                $updateData['verification_notes'] = null;
                $updateData['verified_at'] = null;
                $updateData['verified_by'] = null;
            }

            $requester->update($updateData);

            $program = Program::find($validated['program_id']);

            $primaryDegree = $requester->schoolDetails()->first();
            $degreeAttrs = [
                'program_id' => $validated['program_id'],
                'degree_type' => $validated['degree_type'],
                'matric_number' => $primaryDegree?->matric_number ?: $requester->matric_number,
                'graduation_status' => $isAlumni,
                'graduation_year' => $isAlumni ? (string) $validated['graduation_year'] : null,
                'department' => $validated['department'] ?: $program?->department_id,
                'is_primary' => true,
            ];
            if ($wasRejected) {
                $degreeAttrs['verification_status'] = VerificationStatus::Pending->value;
                $degreeAttrs['verification_notes'] = null;
                $degreeAttrs['verified_at'] = null;
                $degreeAttrs['verified_by'] = null;
            }

            if ($primaryDegree) {
                $primaryDegree->update($degreeAttrs);
            } else {
                SchoolDetail::create(array_merge($degreeAttrs, [
                    'requester_id' => $requester->id,
                    'verification_status' => $requester->verification_status ?? VerificationStatus::Pending->value,
                ]));
            }

            ProfessionalDetail::updateOrCreate(
                ['requester_id' => $requester->id],
                [
                    'profession_category_id' => $validated['profession_category_id'],
                    'profession_id' => $validated['profession_id'],
                    'designation' => $validated['designation'] ?? null,
                    'office_address' => $validated['office_address'] ?? null,
                ]
            );
        });

        if ($wasRejected) {
            RequesterVerificationService::notifyVerifiersOfSubmission($requester->fresh(), true);

            return redirect()
                ->route('portal.dashboard')
                ->with('success', 'Your profile has been updated and re-submitted to the Registrar for verification.');
        }

        return back()->with('success', 'Profile details updated successfully.');
    }

    public function storeDegree(Request $request): RedirectResponse
    {
        $requester = $this->requester();

        if (! $requester->isVerified()) {
            return redirect()
                ->route('portal.profile')
                ->with('error', 'Your primary account must be verified by the Registrar before you can add additional university degrees.');
        }

        $isAlumni = $request->boolean('degree_graduation_status');

        $validated = $request->validate([
            'degree_type' => ['required', Rule::in([DegreeType::Undergraduate->value, DegreeType::Postgraduate->value])],
            'degree_matric_number' => ['nullable', 'string', 'max:50'],
            'degree_graduation_status' => ['required', 'boolean'],
            'degree_department' => ['nullable', 'string', 'max:100'],
            'degree_program_id' => ['required', 'exists:programs,id'],
            'degree_graduation_year' => [
                Rule::requiredIf($isAlumni),
                'nullable',
                'integer',
                'min:1959',
                'max:' . (date('Y') + 1),
            ],
        ], [
            'degree_graduation_year.required' => 'Year of graduation is required for completed degrees.',
        ]);

        $program = Program::find($validated['degree_program_id']);

        SchoolDetail::create([
            'requester_id' => $requester->id,
            'program_id' => $validated['degree_program_id'],
            'degree_type' => $validated['degree_type'],
            'matric_number' => ! empty($validated['degree_matric_number']) ? trim($validated['degree_matric_number']) : $requester->matric_number,
            'graduation_status' => $isAlumni,
            'graduation_year' => $isAlumni ? (string) $validated['degree_graduation_year'] : null,
            'department' => ($validated['degree_department'] ?? null) ?: $program?->department_id,
            'is_primary' => false,
            'verification_status' => VerificationStatus::Pending->value,
        ]);

        RequesterVerificationService::notifyVerifiersOfSubmission($requester->fresh(), true);

        return redirect()
            ->route('portal.profile')
            ->with('success', 'Additional university degree added and submitted for Registrar verification.');
    }

    public function destroyDegree(SchoolDetail $schoolDetail): RedirectResponse
    {
        $requester = $this->requester();
        abort_unless((int) $schoolDetail->requester_id === (int) $requester->id, 403);

        if ($schoolDetail->is_primary) {
            return back()->with('error', 'Your primary academic record cannot be deleted.');
        }

        if ($schoolDetail->isVerified()) {
            return back()->with('error', 'Verified academic degrees cannot be removed.');
        }

        $schoolDetail->delete();

        return back()->with('success', 'Additional degree entry removed.');
    }

    public function requestsIndex(Request $request): View
    {
        $requester = $this->requester();

        $query = TranscriptRequest::with(['transcript_type', 'handlers', 'country'])
            ->where('requester_id', $requester->id)
            ->latest();

        if ($request->filled('search')) {
            $search = '%' . trim($request->string('search')->toString()) . '%';
            $query->where(function ($q) use ($search) {
                $q->where('tracking_id', 'like', $search)
                    ->orWhere('destination_name', 'like', $search)
                    ->orWhere('destination_email', 'like', $search);
            });
        }

        if ($request->string('filter')->toString() === 'paid') {
            $query->where('payment_status', true);
        } elseif ($request->string('filter')->toString() === 'unpaid') {
            $query->where(fn ($q) => $q->where('payment_status', false)->orWhereNull('payment_status'));
        } elseif ($request->string('filter')->toString() === 'completed') {
            $query->where('status', 1);
        }

        $requests = $query->paginate(10)->withQueryString();

        $unreadCounts = MessagingModule::where('receiver', $requester->id)
            ->where('read', 0)
            ->select('transcript_request_id', DB::raw('COUNT(*) as total'))
            ->groupBy('transcript_request_id')
            ->pluck('total', 'transcript_request_id');

        return view('portal.requests.index', compact('requester', 'requests', 'unreadCounts'));
    }

    public function createRequest(): View|RedirectResponse
    {
        $requester = $this->requester();

        if (! $requester->isVerified()) {
            return redirect()
                ->route('portal.dashboard')
                ->with('error', 'Your record must be verified by the Registrar before you can submit a new transcript request.');
        }

        $degrees = $requester->schoolDetails;
        $allowedAccessTypes = [AccessType::Both->value];
        if ($degrees->contains(fn ($d) => (bool) $d->graduation_status)) {
            $allowedAccessTypes[] = AccessType::Graduates->value;
        }
        if ($degrees->contains(fn ($d) => ! (bool) $d->graduation_status) || $degrees->isEmpty()) {
            $allowedAccessTypes[] = AccessType::NonGraduates->value;
        }

        $transcriptTypes = TranscriptType::where('active', true)
            ->whereIn('accessible_by', array_unique($allowedAccessTypes))
            ->with(['transcriptPrices.currency', 'payment_types.prices.currency'])
            ->orderBy('name')
            ->get();

        $couriers = Courier::orderBy('name')->get(['id', 'name']);
        $gateways = PaymentGateway::where('active', true)->get();

        return view('portal.requests.create', compact('requester', 'degrees', 'transcriptTypes', 'couriers', 'gateways'));
    }

    public function courierOptions(Request $request): JsonResponse
    {
        $courierId = $request->integer('courier_id');
        $countryId = $request->integer('country_id');
        $stateId = $request->integer('state_id');

        if (! $courierId) {
            return response()->json(['countries' => [], 'states' => [], 'shipping_types' => []]);
        }

        $countryIds = CourierPrice::where('courier_id', $courierId)->pluck('country_id');
        $countries = Country::whereIn('id', $countryIds)->orderBy('name')->get(['id', 'name', 'code']);

        $states = collect();
        $shippingTypes = collect();

        if ($countryId) {
            $country = Country::find($countryId);
            if ($country && $country->code === 'NG') {
                $stateIds = CourierPrice::where('courier_id', $courierId)
                    ->where('country_id', $countryId)
                    ->whereNotNull('state_id')
                    ->pluck('state_id');
                $states = State::whereIn('id', $stateIds)->orderBy('name')->get(['id', 'name']);
            }

            $courierPrice = CourierPrice::where('courier_id', $courierId)
                ->where('country_id', $countryId)
                ->when($country && $country->code === 'NG' && $stateId, fn ($q) => $q->where('state_id', $stateId))
                ->first();

            if ($courierPrice) {
                $shippingTypes = $courierPrice->shipping_types()->get(['id', 'name', 'price']);
            }
        }

        return response()->json([
            'countries' => $countries,
            'states' => $states,
            'shipping_types' => $shippingTypes,
        ]);
    }

    public function calculateFees(Request $request): JsonResponse
    {
        $requester = $this->requester();
        $transcriptTypeId = $request->integer('transcript_type_id');

        if (! $transcriptTypeId) {
            return response()->json(['total' => 0, 'items' => []]);
        }

        $transcriptType = TranscriptType::findOrFail($transcriptTypeId);
        $usdPayment = $request->boolean('usd_payment');
        $rate = TranscriptBillingService::getdollarRate() ?: 1;
        $currencySymbol = $usdPayment ? '$' : '₦';
        $currencyCode = $usdPayment ? 'USD' : 'NGN';

        $ngnTranscriptPrice = (float) ($transcriptType->transcriptPrices()
            ->whereHas('currency', fn ($q) => $q->where('code', 'NGN'))
            ->value('amount') ?? 0);

        $transcriptFee = $usdPayment ? ($ngnTranscriptPrice / $rate) : $ngnTranscriptPrice;

        $deliveryFee = 0.0;
        $shippingFee = 0.0;
        $deliveryMethod = $request->integer('delivery_method');
        $requestType = $request->integer('request_type');

        if ($requestType !== RequestType::Internal->value && $deliveryMethod === DeliveryMode::Courier->value) {
            $courierId = $request->integer('courier_id');
            $countryId = $request->integer('destination_country');
            $stateId = $request->integer('state_id');
            $shippingTypeId = $request->integer('shipping_type_id');

            if ($courierId && $countryId) {
                $courierPrice = CourierPrice::where('courier_id', $courierId)
                    ->where('country_id', $countryId)
                    ->when($stateId, fn ($q) => $q->where('state_id', $stateId))
                    ->first();

                $ngnDelivery = (float) ($courierPrice?->currency_rates()
                    ?->whereHas('currency', fn ($q) => $q->where('code', 'NGN'))
                    ?->value('price') ?? 0);

                $deliveryFee = $usdPayment ? ($ngnDelivery / $rate) : $ngnDelivery;
            }

            if ($shippingTypeId) {
                $ngnShipping = (float) (ShippingType::where('id', $shippingTypeId)->value('price') ?? 0);
                $shippingFee = $usdPayment ? ($ngnShipping / $rate) : $ngnShipping;
            }
        }

        $otherFeeIds = array_filter((array) $request->input('other_fees', []));
        $otherFeesList = TranscriptBillingService::calculate_other_fees($otherFeeIds);
        $otherFeeTotal = collect($otherFeesList)->sum('amount');
        if ($usdPayment) {
            $otherFeeTotal = $otherFeeTotal / $rate;
        }

        // Periodical fees check using a transient request instance for this requester
        $dummyRequest = new TranscriptRequest(['requester_id' => $requester->id]);
        $ngnCurrency = Currency::where('code', 'NGN')->first();
        $periodicalFees = $ngnCurrency
            ? TranscriptBillingService::getPendingFees($dummyRequest, $ngnCurrency, $usdPayment)
            : collect();
        $periodicalTotal = (float) $periodicalFees->sum('amount');

        $total = round($transcriptFee + $deliveryFee + $shippingFee + $otherFeeTotal + $periodicalTotal, 2);

        return response()->json([
            'currency_code' => $currencyCode,
            'currency_symbol' => $currencySymbol,
            'exchange_rate' => $rate,
            'transcript_fee' => round($transcriptFee, 2),
            'delivery_fee' => round($deliveryFee, 2),
            'shipping_fee' => round($shippingFee, 2),
            'other_fee_total' => round($otherFeeTotal, 2),
            'other_fees' => $otherFeesList,
            'periodical_fee_total' => round($periodicalTotal, 2),
            'periodical_fees' => $periodicalFees->values(),
            'total' => $total,
        ]);
    }

    public function storeRequest(Request $request): RedirectResponse
    {
        $requester = $this->requester();

        if (! $requester->isVerified()) {
            return redirect()
                ->route('portal.dashboard')
                ->with('error', 'Your record must be verified by the Registrar before you can submit a transcript request.');
        }

        $requestType = $request->integer('request_type');
        $deliveryMethod = $requestType === RequestType::Internal->value
            ? DeliveryMode::Electronic->value
            : $request->integer('delivery_method');
        $isCourier = $requestType === RequestType::External->value && $deliveryMethod === DeliveryMode::Courier->value;

        $validated = $request->validate([
            'school_detail_id' => [
                'nullable',
                Rule::exists('school_details', 'id')->where('requester_id', $requester->id),
            ],
            'transcript_type_id' => ['required', 'exists:transcript_types,id'],
            'request_type' => ['required', Rule::in([RequestType::Internal->value, RequestType::External->value])],
            'delivery_method' => [
                Rule::requiredIf($requestType === RequestType::External->value),
                'nullable',
                Rule::in([DeliveryMode::Electronic->value, DeliveryMode::Courier->value]),
            ],
            'destination_name' => ['required', 'string', 'max:255'],
            'destination_email' => [
                Rule::requiredIf(! $isCourier),
                'nullable',
                'email',
                'max:255',
            ],
            'courier_id' => [Rule::requiredIf($isCourier), 'nullable', 'exists:couriers,id'],
            'destination_country' => [Rule::requiredIf($isCourier), 'nullable', 'exists:countries,id'],
            'state_id' => ['nullable', 'exists:states,id'],
            'destination_city' => [Rule::requiredIf($isCourier), 'nullable', 'string', 'max:150'],
            'destination_address' => [Rule::requiredIf($isCourier), 'nullable', 'string', 'max:500'],
            'shipping_type_id' => ['nullable', 'exists:shipping_types,id'],
            'other_fees' => ['nullable', 'array'],
            'other_fees.*' => ['exists:payment_types,id'],
            'usd_payment' => ['nullable', 'boolean'],
            'provider_id' => ['nullable', 'exists:payment_gateways,id'],
        ]);

        // Calculate fee summary server-side
        $feeRequest = new Request($request->all());
        $feeData = $this->calculateFees($feeRequest)->getData(true);

        $trackingId = 'TRF-' . substr($requester->matric_number, -4) . '-' . date('ymdhi') . uniqid();
        $transcriptType = TranscriptType::findOrFail($validated['transcript_type_id']);

        $handlerId = $this->assignHandlerId();

        $transcriptRequest = TranscriptRequest::create([
            'tracking_id' => $trackingId,
            'requester_id' => $requester->id,
            'school_detail_id' => $validated['school_detail_id'] ?? $requester->school?->id,
            'transcript_type_id' => $validated['transcript_type_id'],
            'request_type' => $requestType,
            'delivery_method' => $requestType === RequestType::Internal->value ? null : $deliveryMethod,
            'destination_name' => $validated['destination_name'],
            'destination_email' => ! $isCourier ? ($validated['destination_email'] ?? null) : null,
            'courier_id' => $isCourier ? ($validated['courier_id'] ?? null) : null,
            'destination_country' => $isCourier ? ($validated['destination_country'] ?? null) : null,
            'state_id' => $isCourier ? ($validated['state_id'] ?? null) : null,
            'destination_city' => $isCourier ? ($validated['destination_city'] ?? null) : null,
            'destination_address' => $isCourier ? ($validated['destination_address'] ?? null) : null,
            'shipping_type_id' => $isCourier ? ($validated['shipping_type_id'] ?? null) : null,
            'other_fees' => $validated['other_fees'] ?? null,
            'usd_payment' => $request->boolean('usd_payment'),
            'exchange_rate' => $request->boolean('usd_payment') ? (int) round((float) ($feeData['exchange_rate'] ?? 0)) : null,
            'currency' => $feeData['currency_code'] ?? 'NGN',
            'amount_payable' => (int) round((float) ($feeData['total'] ?? 0)),
            'fees_paid' => $feeData['periodical_fees'] ?? [],
            'handler' => $handlerId,
            'request_date' => now()->toDateString(),
            'provider_id' => $validated['provider_id'] ?? null,
            'payment_status' => false,
            'status' => 0,
        ]);

        NotificationDispatcher::sendActivity(
            $requester,
            'transcript_request_submitted',
            'Transcript Request Created',
            "Your transcript request ({$transcriptRequest->tracking_id}) has been submitted.",
            route('portal.requests.show', $transcriptRequest),
            'View Request',
            ['transcript_request_id' => $transcriptRequest->id]
        );

        if ($handlerId && ($assignedHandler = User::find($handlerId))) {
            NotificationDispatcher::sendActivity(
                $assignedHandler,
                'transcript_request_submitted',
                'New Transcript Request Assigned',
                "Transcript request {$transcriptRequest->tracking_id} from {$requester->first_name} {$requester->last_name} has been assigned to you.",
                url('/registry/transcript-requests/' . $transcriptRequest->id . '/view'),
                'Open Request',
                ['transcript_request_id' => $transcriptRequest->id]
            );
        }

        if ($request->input('submit_action') === 'pay_now' && ! empty($validated['provider_id'])) {
            return $this->initiateGatewayPayment($transcriptRequest, (int) $validated['provider_id'], $feeData);
        }

        return redirect()
            ->route('portal.requests.show', $transcriptRequest)
            ->with('success', 'Transcript request created! Tracking ID: ' . $transcriptRequest->tracking_id . '. Complete payment when ready.');
    }

    public function payRequest(Request $request, TranscriptRequest $transcriptRequest): RedirectResponse
    {
        $requester = $this->requester();
        abort_unless((int) $transcriptRequest->requester_id === (int) $requester->id, 403);

        if ($transcriptRequest->payment_status) {
            return back()->with('success', 'This transcript request has already been paid for.');
        }

        $validated = $request->validate([
            'provider_id' => ['required', 'exists:payment_gateways,id'],
        ]);

        $feeRequest = new Request([
            'transcript_type_id' => $transcriptRequest->transcript_type_id,
            'request_type' => $transcriptRequest->request_type,
            'delivery_method' => $transcriptRequest->delivery_method,
            'courier_id' => $transcriptRequest->courier_id,
            'destination_country' => $transcriptRequest->destination_country,
            'state_id' => $transcriptRequest->state_id,
            'shipping_type_id' => $transcriptRequest->shipping_type_id,
            'other_fees' => $transcriptRequest->other_fees ?? [],
            'usd_payment' => (bool) $transcriptRequest->usd_payment,
        ]);
        $feeData = $this->calculateFees($feeRequest)->getData(true);

        return $this->initiateGatewayPayment($transcriptRequest, (int) $validated['provider_id'], $feeData);
    }

    protected function initiateGatewayPayment(TranscriptRequest $transcriptRequest, int $providerId, array $feeData): RedirectResponse
    {
        $requester = $this->requester();
        $gateway = PaymentGateway::findOrFail($providerId);
        $currencyCode = $transcriptRequest->usd_payment ? 'USD' : 'NGN';
        $currency = Currency::where('code', $currencyCode)->first() ?? Currency::where('code', 'NGN')->first();

        $transRef = $transcriptRequest->trans_ref;
        if (empty($transRef)) {
            $transRef = $gateway->ref_prefix . '-' . substr($requester->matric_number, -4) . '-' . date('ymdhi') . uniqid();
        } elseif ($transcriptRequest->incomplete_payment && ! str_starts_with($transRef, 'TRN-INC')) {
            $transRef = 'TRN-INC-' . substr($requester->matric_number, -4) . '-' . date('ymdhi') . uniqid();
        }

        $amountToPay = (float) ($transcriptRequest->incomplete_payment ? $transcriptRequest->amount_payable : ($feeData['total'] ?? $transcriptRequest->amount_payable));

        $transcriptRequest->update([
            'trans_ref' => $transRef,
            'provider_id' => $gateway->id,
            'amount_payable' => (int) round($amountToPay),
            'request_date' => now()->toDateString(),
        ]);

        if (! empty($feeData['periodical_fees'])) {
            foreach ($feeData['periodical_fees'] as $item) {
                $paymentType = PaymentType::find($item['payment_type_id']);
                if (! $paymentType) {
                    continue;
                }
                TranscriptFeePayment::updateOrCreate(
                    ['reference' => $transRef, 'payment_type_id' => $paymentType->id],
                    [
                        'transcript_request_id' => $transcriptRequest->id,
                        'payment_type_id' => $paymentType->id,
                        'payment_type_price_id' => $item['price_id'] ?? null,
                        'currency' => $currency?->code ?? 'NGN',
                        'amount_paid' => $item['amount'],
                        'transRef' => $transRef,
                        'status' => FeePaymentStatus::Pending->value,
                        'paid_at' => now(),
                        'expires_at' => $paymentType->calculateExpiryFrom(now()),
                    ]
                );
            }
        }

        if ($gateway->code === 'FLW' && $currency) {
            session(['payment_origin' => 'portal']);

            $payload = [
                'tx_ref' => $transRef,
                'transcript_request_id' => $transcriptRequest->id,
                'payment_provider' => $gateway->id,
                'matric_number' => $requester->matric_number,
                'requester_name' => $requester->name,
                'amount' => $amountToPay,
                'email' => $requester->email,
                'phone' => $requester->phone,
                'currency' => $currency,
                'narration' => 'Transcript fee for ' . $requester->matric_number,
                'requetser_id' => $requester->id,
                'customer' => [
                    'email' => $requester->email,
                    'phone_number' => $requester->phone,
                    'name' => $requester->name,
                ],
                'payment_meta' => [
                    'amount_payable' => $amountToPay,
                    'transcript_request_id' => $transcriptRequest->id,
                    'payment_provider' => $gateway->id,
                    'other_fees' => json_encode($feeData['other_fees'] ?? []),
                    'fees_paid' => json_encode($feeData['periodical_fees'] ?? []),
                ],
            ];

            $redirect = (new Flutterwave())->initialize($payload);
            if ($redirect instanceof RedirectResponse) {
                return $redirect;
            }
        }

        return redirect()
            ->route('portal.requests.show', $transcriptRequest)
            ->with('error', 'Unable to connect to the payment gateway right now. Please try again shortly.');
    }

    public function showRequest(TranscriptRequest $transcriptRequest): View
    {
        $requester = $this->requester();
        abort_unless((int) $transcriptRequest->requester_id === (int) $requester->id, 403);

        $transcriptRequest->loadMissing([
            'transcript_type',
            'school_detail.program',
            'handlers',
            'country',
            'state',
            'shipping_type',
        ]);

        // Mark incoming handler messages as read when requester views the request
        MessagingModule::where('transcript_request_id', $transcriptRequest->id)
            ->where('receiver', $requester->id)
            ->where('read', 0)
            ->update(['read' => 1]);

        $messages = MessagingModule::where('transcript_request_id', $transcriptRequest->id)
            ->orderBy('created_at')
            ->get();

        $bucommsTracking = app(BucommsService::class)->syncMemoTracking($transcriptRequest);
        $bucommsSteps = is_array($bucommsTracking['workflow_steps'] ?? null) ? $bucommsTracking['workflow_steps'] : [];

        $gateways = PaymentGateway::where('active', true)->get();

        return view('portal.requests.show', compact('requester', 'transcriptRequest', 'messages', 'bucommsSteps', 'bucommsTracking', 'gateways'));
    }

    public function messagesIndex(Request $request): View
    {
        $requester = $this->requester();

        $requests = TranscriptRequest::with(['transcript_type', 'handlers'])
            ->where('requester_id', $requester->id)
            ->latest()
            ->get();

        $activeRequest = null;
        if ($request->filled('request_id')) {
            $activeRequest = $requests->firstWhere('id', $request->string('request_id')->toString());
        }
        $activeRequest ??= $requests->first();

        $messages = collect();
        if ($activeRequest) {
            MessagingModule::where('transcript_request_id', $activeRequest->id)
                ->where('receiver', $requester->id)
                ->where('read', 0)
                ->update(['read' => 1]);

            $messages = MessagingModule::where('transcript_request_id', $activeRequest->id)
                ->orderBy('created_at')
                ->get();
        }

        $unreadByRequest = MessagingModule::where('receiver', $requester->id)
            ->where('read', 0)
            ->select('transcript_request_id', DB::raw('COUNT(*) as total'))
            ->groupBy('transcript_request_id')
            ->pluck('total', 'transcript_request_id');

        return view('portal.messages.index', compact('requester', 'requests', 'activeRequest', 'messages', 'unreadByRequest'));
    }

    public function sendMessage(Request $request, TranscriptRequest $transcriptRequest): RedirectResponse
    {
        $requester = $this->requester();
        abort_unless((int) $transcriptRequest->requester_id === (int) $requester->id, 403);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'message' => ['required', 'string', 'max:3000'],
        ]);

        MessagingModule::create([
            'transcript_request_id' => $transcriptRequest->id,
            'title' => trim($validated['title']),
            'sender' => $requester->id,
            'receiver' => $transcriptRequest->handler,
            'message' => nl2br(e(trim($validated['message']))),
            'sent_by' => ucwords($requester->first_name . ' ' . $requester->last_name),
            'read' => 0,
            'is_handler' => false,
        ]);

        if ($transcriptRequest->handler && ($assignedHandler = User::find($transcriptRequest->handler))) {
            NotificationDispatcher::sendActivity(
                $assignedHandler,
                'requester_message_received',
                'New Message from Requester',
                "{$requester->first_name} {$requester->last_name} sent a message on request {$transcriptRequest->tracking_id}: {$validated['title']}",
                url('/registry/transcript-requests/' . $transcriptRequest->id . '/view'),
                'View Correspondence',
                ['transcript_request_id' => $transcriptRequest->id]
            );
        }

        return back()->with('success', 'Your message has been sent to the Registry handler.');
    }

    public function subscribePush(Request $request): JsonResponse
    {
        $requester = $this->requester();

        $validated = $request->validate([
            'endpoint' => ['required', 'url', 'max:2000'],
            'keys.p256dh' => ['required', 'string', 'max:500'],
            'keys.auth' => ['required', 'string', 'max:500'],
            'contentEncoding' => ['nullable', 'string', 'max:50'],
        ]);

        $hash = hash('sha256', $validated['endpoint']);

        PushSubscription::updateOrCreate(
            ['endpoint_hash' => $hash],
            [
                'requester_id' => $requester->id,
                'endpoint' => $validated['endpoint'],
                'public_key' => $validated['keys']['p256dh'],
                'auth_token' => $validated['keys']['auth'],
                'content_encoding' => $validated['contentEncoding'] ?? 'aes128gcm',
                'user_agent' => substr((string) $request->userAgent(), 0, 250),
            ]
        );

        return response()->json([
            'status' => true,
            'message' => 'Push notifications enabled for this browser.',
        ]);
    }

    public function unsubscribePush(Request $request): JsonResponse
    {
        $requester = $this->requester();
        $endpoint = trim((string) $request->input('endpoint', ''));

        if ($endpoint !== '') {
            $requester->pushSubscriptions()->where('endpoint_hash', hash('sha256', $endpoint))->delete();
        } else {
            $requester->pushSubscriptions()->delete();
        }

        return response()->json([
            'status' => true,
            'message' => 'Push notifications disabled.',
        ]);
    }

    public function testPush(): RedirectResponse
    {
        $requester = $this->requester();

        if ($requester->pushSubscriptions()->count() === 0) {
            return back()->with('error', 'Please enable browser push notifications first before sending a test push.');
        }

        NotificationDispatcher::sendActivity(
            $requester,
            'transcript_request_submitted',
            'Test Push Notification',
            'Push notifications are active on your Babcock University Transcript Portal.',
            route('portal.dashboard'),
            'Open Portal'
        );

        return back()->with('success', 'Test push notification dispatched to your subscribed browser(s).');
    }

    protected function assignHandlerId(): ?int
    {
        $handlers = User::where('role', RoleEnum::Handler->value)
            ->where('active', true)
            ->get(['id']);

        if ($handlers->isEmpty()) {
            return User::where('role', RoleEnum::Handler->value)->value('id');
        }

        $loads = [];
        foreach ($handlers as $handler) {
            $loads[$handler->id] = TranscriptRequest::where('handler', $handler->id)
                ->where('status', 0)
                ->count();
        }

        asort($loads);

        return array_key_first($loads);
    }
}
