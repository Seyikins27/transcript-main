<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
</head>
<body style="font-family: 'Inter', Arial, sans-serif; background-color: #f4f6f9; margin: 0; padding: 24px; color: #1e293b;">
    <table width="100%" border="0" cellspacing="0" cellpadding="0">
        <tr>
            <td align="center">
                <table width="600" border="0" cellspacing="0" cellpadding="0" style="background-color: #ffffff; border-radius: 12px; overflow: hidden; border: 1px solid #e2e8f0;">
                    <tr>
                        <td style="background: linear-gradient(135deg, #001A38 0%, #004282 100%); padding: 28px; text-align: center; color: #ffffff;">
                            <img src="{{ asset('assets/images/logo.png') }}" height="52" alt="Babcock University" style="margin-bottom: 10px;">
                            <h2 style="margin: 0; font-size: 19px; font-weight: 700; color: #ffffff;">{{ $title }}</h2>
                            <p style="margin: 6px 0 0; font-size: 12px; color: #E1C96D; text-transform: uppercase; letter-spacing: 1px;">Babcock University Transcript Portal</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 32px; font-size: 15px; line-height: 1.7;">
                            <p style="margin-top: 0;">Hello <strong>{{ trim(($notifiable->first_name ?? '') . ' ' . ($notifiable->last_name ?? '')) ?: 'Portal User' }}</strong>,</p>
                            <p>{{ $messageText }}</p>
                            <div style="text-align: center; margin: 28px 0 8px;">
                                <a href="{{ $actionUrl }}" style="display: inline-block; background-color: #004282; color: #ffffff; text-decoration: none; padding: 12px 28px; border-radius: 999px; font-weight: 700; font-size: 14px;">
                                    {{ $actionLabel }}
                                </a>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td style="background-color: #002B5C; padding: 18px; text-align: center; color: #cbd5e1; font-size: 12px;">
                            &copy; {{ date('Y') }} Babcock University Transcript Portal. All Rights Reserved.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
