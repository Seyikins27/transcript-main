<?php

namespace App\Http\Controllers;

use App\Enums\DegreeType;
use App\Enums\VerificationStatus;
use App\Models\Country;
use App\Models\Department;
use App\Models\Profession;
use App\Models\ProfessionalDetail;
use App\Models\ProfessionCategory;
use App\Models\Program;
use App\Models\Requester;
use App\Models\SchoolDetail;
use App\Models\State;
use App\Services\AuthService;
use App\Services\RequesterVerificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class RequesterAuthController extends Controller
{
    public function showRegister(): View|RedirectResponse
    {
        if (Auth::guard('requester')->check()) {
            return redirect()->route('portal.dashboard');
        }

        $countries = Country::orderBy('name')->get(['id', 'name', 'code']);
        $states = State::orderBy('name')->get(['id', 'name']);
        $departments = Department::orderBy('name')->get(['id', 'name', 'code']);
        $programs = Program::where('active', true)->orderBy('name')->get(['id', 'name', 'code', 'department_id']);
        $professionCategories = ProfessionCategory::where('active', true)
            ->with(['professions' => fn ($q) => $q->where('active', true)->orderBy('name')])
            ->orderBy('name')
            ->get();

        $nigeriaCountryId = $countries->firstWhere('code', 'NG')?->id;

        return view('front.auth.register', compact(
            'countries',
            'states',
            'departments',
            'programs',
            'professionCategories',
            'nigeriaCountryId'
        ));
    }

    public function umisLookup(Request $request, AuthService $umisService): JsonResponse
    {
        $validated = $request->validate([
            'matric_number' => ['required', 'string', 'max:50'],
            'password' => ['required', 'string'],
        ]);

        try {
            $surl = $umisService->getUrl() . '?view=60:0:0&linkdata=' . urlencode($validated['matric_number']);
            $response = $umisService->apiAuth($surl, $validated['matric_number'], $validated['password']);
            $json = json_decode($response);

            if (! empty($json->access_token) && ($json->ResultCode ?? 1) == 0) {
                $verify = $umisService->apiCall($json->access_token, $surl, 'read', '{valid:1}');
                $authenticate = json_decode($verify, true);

                if (! empty($authenticate['data'][0])) {
                    $record = $authenticate['data'][0];

                    return response()->json([
                        'status' => true,
                        'message' => 'UMIS record retrieved. Please review and complete your academic & career details.',
                        'data' => [
                            'first_name' => $record['firstname'] ?? '',
                            'last_name' => $record['surname'] ?? '',
                            'middle_name' => $record['othernames'] ?? '',
                            'email' => $record['email'] ?? '',
                            'matric_number' => $record['studentid'] ?? $validated['matric_number'],
                        ],
                    ]);
                }
            }
        } catch (Throwable $e) {
            return response()->json([
                'status' => false,
                'message' => 'Unable to verify against UMIS right now. Please complete the registration form below.',
            ], 422);
        }

        return response()->json([
            'status' => false,
            'message' => 'UMIS credentials could not be matched. You can still register manually below for Registrar verification.',
        ], 422);
    }

    public function register(Request $request): RedirectResponse
    {
        $isAlumni = $request->boolean('graduation_status');

        $validated = $request->validate([
            // Basic personal details
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'middle_name' => ['nullable', 'string', 'max:100'],
            'date_of_birth' => ['required', 'date', 'before:today'],
            'email' => ['required', 'email', 'max:255', 'unique:requesters,email'],
            'phone' => ['required', 'string', 'min:7', 'max:20'],
            'country_of_origin' => ['nullable', 'exists:countries,id'],
            'state_id' => ['nullable', 'exists:states,id'],
            'country_of_residence' => ['nullable', 'exists:countries,id'],
            'residence_state_id' => ['nullable', 'exists:states,id'],
            'current_address' => ['required', 'string', 'max:500'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],

            // Academic details
            'degree_type' => ['required', Rule::in([DegreeType::Undergraduate->value, DegreeType::Postgraduate->value])],
            'graduation_status' => ['required', 'boolean'],
            'matric_number' => ['required', 'string', 'max:50', 'unique:requesters,matric_number'],
            'department' => ['nullable', 'string', 'max:100'],
            'program_id' => ['required', 'exists:programs,id'],
            'graduation_year' => [
                Rule::requiredIf($isAlumni),
                'nullable',
                'integer',
                'min:1959',
                'max:' . (date('Y') + 1),
            ],

            // Career details
            'profession_category_id' => ['required', 'exists:profession_categories,id'],
            'profession_id' => [
                'required',
                Rule::exists('professions', 'id')->where('profession_category_id', $request->input('profession_category_id')),
            ],
            'designation' => ['nullable', 'string', 'max:150'],
            'office_address' => ['nullable', 'string', 'max:500'],
        ], [
            'graduation_year.required' => 'Year of graduation is required for alumni applicants.',
            'matric_number.unique' => 'This matriculation number is already registered. Please sign in instead.',
        ]);

        $requester = DB::transaction(function () use ($validated, $isAlumni) {
            $requester = Requester::create([
                'matric_number' => trim($validated['matric_number']),
                'first_name' => trim($validated['first_name']),
                'last_name' => trim($validated['last_name']),
                'middle_name' => $validated['middle_name'] ? trim($validated['middle_name']) : null,
                'date_of_birth' => $validated['date_of_birth'],
                'email' => trim($validated['email']),
                'phone' => trim($validated['phone']),
                'country_of_origin' => $validated['country_of_origin'] ?? null,
                'state_id' => $validated['state_id'] ?? null,
                'country_of_residence' => $validated['country_of_residence'] ?? null,
                'residence_state_id' => $validated['residence_state_id'] ?? null,
                'current_address' => trim($validated['current_address']),
                'password' => Hash::make($validated['password']),
                'active' => true,
                'profile_status' => true,
                'verification_status' => VerificationStatus::Pending->value,
            ]);

            $program = Program::find($validated['program_id']);

            SchoolDetail::create([
                'requester_id' => $requester->id,
                'program_id' => $validated['program_id'],
                'degree_type' => $validated['degree_type'],
                'matric_number' => trim($validated['matric_number']),
                'graduation_status' => $isAlumni,
                'graduation_year' => $isAlumni ? (string) $validated['graduation_year'] : null,
                'department' => $validated['department'] ?: $program?->department_id,
                'is_primary' => true,
                'verification_status' => VerificationStatus::Pending->value,
            ]);

            ProfessionalDetail::create([
                'requester_id' => $requester->id,
                'profession_category_id' => $validated['profession_category_id'],
                'profession_id' => $validated['profession_id'],
                'designation' => $validated['designation'] ?? null,
                'office_address' => $validated['office_address'] ?? null,
            ]);

            return $requester;
        });

        RequesterVerificationService::notifyVerifiersOfSubmission($requester, false);

        Auth::guard('requester')->login($requester, true);
        $request->session()->regenerate();

        return redirect()
            ->route('portal.dashboard')
            ->with('success', 'Registration submitted! Your profile has been sent to the Registrar for verification. You will be notified once your record is verified.');
    }

    public function showLogin(): View|RedirectResponse
    {
        if (Auth::guard('requester')->check()) {
            return redirect()->route('portal.dashboard');
        }

        return view('front.auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $loginField = filter_var($credentials['login'], FILTER_VALIDATE_EMAIL)
            ? 'email'
            : 'matric_number';

        $remember = $request->boolean('remember');

        if (Auth::guard('requester')->attempt([
            $loginField => trim($credentials['login']),
            'password' => $credentials['password'],
        ], $remember)) {
            $user = Auth::guard('requester')->user();
            if (! $user->active) {
                Auth::guard('requester')->logout();

                return back()->withErrors([
                    'login' => 'Your account is currently inactive. Please contact the Registry.',
                ])->onlyInput('login');
            }

            $request->session()->regenerate();

            return redirect()->intended(route('portal.dashboard'));
        }

        return back()->withErrors([
            'login' => 'The provided matriculation number / email or password is incorrect.',
        ])->onlyInput('login');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('requester')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('index')->with('success', 'You have been signed out.');
    }

    public function showForgotPassword(): View|RedirectResponse
    {
        if (Auth::guard('requester')->check()) {
            return redirect()->route('portal.dashboard');
        }

        return view('front.auth.forgot-password');
    }

    public function sendResetLink(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'login' => ['required', 'string', 'max:255'],
        ], [
            'login.required' => 'Please enter your email address or matriculation number.',
        ]);

        $identifier = trim($validated['login']);
        $email = filter_var($identifier, FILTER_VALIDATE_EMAIL)
            ? $identifier
            : Requester::where('matric_number', $identifier)->value('email');

        if (empty($email)) {
            return back()->with('success', 'If an account matches the details provided, a password reset link has been sent to its registered email address.');
        }

        try {
            $status = Password::broker('requesters')->sendResetLink(['email' => $email]);

            if ($status !== Password::RESET_LINK_SENT && $status !== Password::RESET_THROTTLED) {
                return back()->withErrors(['login' => __($status)])->withInput();
            }
        } catch (Throwable $e) {
            Log::warning('Password reset email failed: ' . $e->getMessage());

            return back()->withErrors([
                'login' => 'Unable to send password reset email right now. Please try again later or contact support.',
            ])->withInput();
        }

        return back()->with('success', 'If an account matches the details provided, a password reset link has been sent to its registered email address.');
    }

    public function showResetPassword(Request $request, string $token): View|RedirectResponse
    {
        if (Auth::guard('requester')->check()) {
            return redirect()->route('portal.dashboard');
        }

        return view('front.auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email', ''),
        ]);
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $status = Password::broker('requesters')->reset(
            $validated,
            function (Requester $requester, string $password): void {
                $requester->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()
                ->route('requester.login')
                ->with('success', 'Your password has been reset successfully. You may now sign in with your new password.');
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => __($status)]);
    }
}
