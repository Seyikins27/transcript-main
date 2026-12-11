<?php

namespace Tests\Unit;

use App\Enums\DegreeType;
use App\Enums\RecordsOfficerType;
use App\Enums\RoleEnum;
use App\Enums\VerificationStatus;
use App\Models\Program;
use App\Models\Requester;
use App\Models\SchoolDetail;
use App\Models\User;
use App\Notifications\RequesterResetPasswordNotification;
use App\Notifications\RequesterVerificationStatusNotification;
use Tests\TestCase;

class RequesterVerificationTest extends TestCase
{
    public function test_user_verification_authorization_respects_registrar_and_verifier_designations(): void
    {
        $registrar = new User(['role' => RoleEnum::Handler->value, 'is_registrar' => true]);
        $designatedVerifier = new User(['role' => RoleEnum::Dispatcher->value, 'can_verify_requesters' => true]);
        $pgOfficer = new User(['role' => RoleEnum::Handler->value, 'records_officer_type' => RecordsOfficerType::Postgraduate->value]);
        $ugOfficer = new User(['role' => RoleEnum::Handler->value, 'records_officer_type' => RecordsOfficerType::Undergraduate->value]);
        $bothOfficer = new User(['role' => RoleEnum::Handler->value, 'records_officer_type' => RecordsOfficerType::Both->value]);
        $admin = new User(['role' => RoleEnum::Admin->value]);
        $devTeam = new User(['role' => RoleEnum::DevTeam->value]);
        $regularHandler = new User(['role' => RoleEnum::Handler->value, 'is_registrar' => false, 'can_verify_requesters' => false]);

        $this->assertTrue($registrar->canVerifyRequesters());
        $this->assertTrue($designatedVerifier->canVerifyRequesters());
        $this->assertTrue($pgOfficer->canVerifyRequesters());
        $this->assertTrue($ugOfficer->canVerifyRequesters());
        $this->assertTrue($bothOfficer->canVerifyRequesters());
        $this->assertSame('Postgraduate Records Officer', $pgOfficer->recordsOfficerLabel());
        $this->assertSame('Undergraduate Records Officer', $ugOfficer->recordsOfficerLabel());
        $this->assertSame('Both (Undergraduate & Postgraduate)', $bothOfficer->recordsOfficerLabel());
        $this->assertTrue($admin->canVerifyRequesters());
        $this->assertTrue($devTeam->canVerifyRequesters());
        $this->assertFalse($regularHandler->canVerifyRequesters());
    }

    public function test_school_detail_degree_type_and_verification_helpers(): void
    {
        $ug = new SchoolDetail(['degree_type' => DegreeType::Undergraduate->value, 'verification_status' => VerificationStatus::Verified->value]);
        $pg = new SchoolDetail(['degree_type' => DegreeType::Postgraduate->value, 'verification_status' => VerificationStatus::Pending->value]);

        $this->assertSame('Undergraduate', $ug->degreeTypeLabel());
        $this->assertTrue($ug->isVerified());

        $this->assertSame('Postgraduate', $pg->degreeTypeLabel());
        $this->assertFalse($pg->isVerified());
    }

    public function test_registration_view_renders_degree_type_options(): void
    {
        $html = view('front.auth.register', [
            'errors' => new \Illuminate\Support\ViewErrorBag(),
            'countries' => collect(),
            'states' => collect(),
            'departments' => collect(),
            'programs' => collect(),
            'professionCategories' => collect(),
            'nigeriaCountryId' => null,
        ])->render();

        $this->assertStringContainsString('Type of Degree', $html);
        $this->assertStringContainsString('value="undergraduate"', $html);
        $this->assertStringContainsString('value="postgraduate"', $html);
    }

    public function test_requester_status_helpers_and_student_category_labels(): void
    {
        $alumni = new Requester(['verification_status' => VerificationStatus::Verified->value]);
        $alumni->setRelation('school', new SchoolDetail(['graduation_status' => true, 'graduation_year' => '2023']));

        $currentStudent = new Requester(['verification_status' => VerificationStatus::Pending->value]);
        $currentStudent->setRelation('school', new SchoolDetail(['graduation_status' => false]));

        $rejected = new Requester(['verification_status' => VerificationStatus::Rejected->value]);

        $this->assertTrue($alumni->isVerified());
        $this->assertSame('Alumni', $alumni->studentTypeLabel());

        $this->assertTrue($currentStudent->isPendingVerification());
        $this->assertSame('Current Student', $currentStudent->studentTypeLabel());

        $this->assertTrue($rejected->isRejectedVerification());
    }

    public function test_verification_notification_contains_bonafide_record_message_for_alumni_and_student(): void
    {
        $program = new Program(['name' => 'B.Sc. Computer Science']);
        $school = new SchoolDetail(['graduation_status' => true, 'graduation_year' => '2022']);
        $school->setRelation('program', $program);

        $requester = new Requester([
            'first_name' => 'Ada',
            'last_name' => 'Lovelace',
            'matric_number' => '18/0042',
            'email' => 'ada@example.com',
            'verification_status' => VerificationStatus::Verified->value,
        ]);
        $requester->verified_at = now();
        $requester->setRelation('school', $school);

        $notification = new RequesterVerificationStatusNotification($requester, VerificationStatus::Verified, 'Confirmed');
        $payload = $notification->toArray($requester);

        $this->assertSame('verified', $payload['status']);
        $this->assertSame('Alumni', $payload['student_category']);
        $this->assertStringContainsString('bonafide record as a Alumni', $payload['message']);

        $renderedHtml = view('mail.requester-verification-status', [
            'requester' => $requester,
            'status' => VerificationStatus::Verified,
            'studentCategory' => 'Alumni',
            'notes' => 'Confirmed',
            'isVerified' => true,
            'portalUrl' => url('/portal'),
        ])->render();

        $this->assertStringContainsString('bonafide record as a alumni', $renderedHtml);
        $this->assertStringContainsString('B.Sc. Computer Science', $renderedHtml);
    }

    public function test_login_page_renders_and_portal_redirects_guests_to_login(): void
    {
        $this->get(route('requester.login'))
            ->assertOk()
            ->assertSee('Sign In to Your Account')
            ->assertSee('Forgot password?');

        $this->get(route('requester.password.request'))
            ->assertOk()
            ->assertSee('Forgot Your Password?');

        $this->get(route('password.reset', ['token' => 'sample-token', 'email' => 'ada@example.com']))
            ->assertOk()
            ->assertSee('Set a New Password');

        $this->get('/portal')
            ->assertRedirect(route('requester.login'));
    }

    public function test_requester_reset_password_notification_renders_reset_link(): void
    {
        $requester = new Requester([
            'first_name' => 'Ada',
            'last_name' => 'Lovelace',
            'matric_number' => '18/0042',
            'email' => 'ada@example.com',
        ]);

        $notification = new RequesterResetPasswordNotification('test-token-123');
        $mail = $notification->toMail($requester);
        $rendered = view($mail->view, $mail->viewData)->render();

        $this->assertStringContainsString('test-token-123', $rendered);
        $this->assertStringContainsString('Reset My Password', $rendered);
    }
}
