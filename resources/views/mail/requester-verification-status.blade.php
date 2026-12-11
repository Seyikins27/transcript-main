<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Babcock University Transcript Portal — Verification Status</title>
</head>
<body style="font-family: 'Inter', Arial, sans-serif; background-color: #f4f6f9; margin: 0; padding: 24px; color: #1e293b;">
    <table width="100%" border="0" cellspacing="0" cellpadding="0">
        <tr>
            <td align="center">
                <table width="620" border="0" cellspacing="0" cellpadding="0" style="background-color: #ffffff; border-radius: 12px; overflow: hidden; border: 1px solid #e2e8f0;">
                    <tr>
                        <td style="background: linear-gradient(135deg, #001A38 0%, #004282 100%); padding: 32px; text-align: center; color: #ffffff;">
                            <img src="{{ asset('assets/images/logo.png') }}" height="56" alt="Babcock University" style="margin-bottom: 12px;">
                            <h2 style="margin: 0; font-size: 20px; font-weight: 700; color: #ffffff;">Babcock University Transcript Portal</h2>
                            <p style="margin: 6px 0 0; font-size: 13px; color: #E1C96D; text-transform: uppercase; letter-spacing: 1px;">Office of the Registrar — Record Verification</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 36px 32px; font-size: 15px; line-height: 1.7;">
                            <p style="margin-top: 0;">Dear <strong>{{ $requester->first_name }} {{ $requester->last_name }}</strong>,</p>

                            @if($isVerified)
                                <div style="background-color: #ecfdf5; border-left: 4px solid #10b981; padding: 16px 20px; border-radius: 6px; margin: 20px 0;">
                                    <p style="margin: 0; font-weight: 700; color: #065f46;">
                                        Verification Confirmed: Bonafide {{ $studentCategory }} Record
                                    </p>
                                </div>

                                <p>
                                    This is to formally notify you that your submitted details have been reviewed and <strong>verified by the Office of the Registrar</strong>.
                                    You are hereby confirmed as having a <strong>bonafide record as a {{ strtolower($studentCategory) }}</strong> of Babcock University.
                                </p>

                                <table width="100%" cellpadding="8" cellspacing="0" style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; margin: 20px 0; font-size: 14px;">
                                    <tr>
                                        <td style="color: #64748b; width: 42%;">Matriculation Number</td>
                                        <td style="font-weight: 600;">{{ $requester->matric_number }}</td>
                                    </tr>
                                    <tr>
                                        <td style="color: #64748b;">Category</td>
                                        <td style="font-weight: 600;">{{ $studentCategory }}</td>
                                    </tr>
                                    @if($requester->school?->program)
                                    <tr>
                                        <td style="color: #64748b;">Academic Program</td>
                                        <td style="font-weight: 600;">{{ $requester->school->program->name }}</td>
                                    </tr>
                                    @endif
                                    @if($requester->school?->graduation_status && $requester->school?->graduation_year)
                                    <tr>
                                        <td style="color: #64748b;">Year of Graduation</td>
                                        <td style="font-weight: 600;">{{ $requester->school->graduation_year }}</td>
                                    </tr>
                                    @endif
                                </table>

                                @if(!empty($notes))
                                    <p style="font-size: 14px; color: #475569;"><strong>Registrar Note:</strong> {{ $notes }}</p>
                                @endif

                                <p>You may now log in to your Requester Portal to submit transcript requests, track progress in real time, and communicate with Registry handlers.</p>
                            @else
                                <div style="background-color: #fef2f2; border-left: 4px solid #ef4444; padding: 16px 20px; border-radius: 6px; margin: 20px 0;">
                                    <p style="margin: 0; font-weight: 700; color: #991b1b;">
                                        Verification Requires Correction
                                    </p>
                                </div>

                                <p>
                                    Your registration details (Matriculation Number: <strong>{{ $requester->matric_number }}</strong>) could not be verified at this time by the Office of the Registrar.
                                </p>

                                @if(!empty($notes))
                                    <p style="background-color: #f8fafc; border: 1px solid #e2e8f0; padding: 12px 16px; border-radius: 6px; font-size: 14px;">
                                        <strong>Remarks from Registrar:</strong><br>{{ $notes }}
                                    </p>
                                @endif

                                <p>Please sign in to your portal profile to review and update your academic or personal details so your record can be re-submitted for verification.</p>
                            @endif

                            <div style="text-align: center; margin: 28px 0 8px;">
                                <a href="{{ $portalUrl }}" style="display: inline-block; background-color: #004282; color: #ffffff; text-decoration: none; padding: 12px 28px; border-radius: 999px; font-weight: 700; font-size: 14px;">
                                    Go to Requester Portal
                                </a>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td style="background-color: #002B5C; padding: 20px; text-align: center; color: #cbd5e1; font-size: 12px;">
                            &copy; {{ date('Y') }} Babcock University Transcript Portal. All Rights Reserved.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
