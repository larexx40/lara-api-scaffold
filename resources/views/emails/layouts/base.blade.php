<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $appName ?? config('app.name') }}</title>
</head>
<body style="margin:0; padding:0; font-family: 'Verdana', sans-serif; background-color: #f4f4f5; width:100%;">
<table role="presentation" style="width:100%; background-color:#f4f4f5;">
    <tr>
        <td height="60" style="font-size:30px; font-weight:700; color:#CB997E; text-align:center;">
            {{ $appName ?? config('app.name') }}
        </td>
    </tr>
    <tr>
        <td align="center">
            <table role="presentation" style="max-width:680px; width:100%; background:#ffffff; margin:0 auto;">
                <tr>
                    <td style="padding:25px;">
                        {{-- BODY CONTENT SLOT --}}
                        @yield('content')

                        <br>
                        <p style="line-height:30px; font-size:16px; margin:0;">Best regards,</p>
                        <p style="font-weight:700; line-height:30px; font-size:16px; margin:0;">
                            The {{ $appName ?? config('app.name') }} Team
                        </p>
                    </td>
                </tr>

                {{-- CONTACT INFO --}}
                <tr>
                    <td style="padding:25px;">
                        <p style="font-weight:700; font-size:14px; color:#CB997E; margin:0;">Contact Us:</p>
                        <p style="font-size:14px; font-weight:500; color:#CB997E; margin:0;">
                            <span style="font-weight:400; color:#8d91a0;">Email:</span> {{ $supportEmail ?? 'support@example.com' }}
                        </p>
                        <p style="font-size:14px; font-weight:500; color:#CB997E; margin:0;">
                            <span style="font-weight:400; color:#8d91a0;">Address:</span> {{ $address ?? 'Default Address' }}
                        </p>
                    </td>
                </tr>

                {{-- FOOTER --}}
                <tr>
                    <td style="padding:0 25px;">
                        <p style="font-size:14px; font-weight:400; color:#8d91a0; margin:0;">
                            {{ $appDescription ?? 'Default app description here...' }}
                        </p>

                        {{-- SOCIAL LINKS --}}
                        <table role="presentation" style="width:100%; margin-top:25px;">
                            <tr>
                                <td style="width:30%; vertical-align:top;">
                                    <table role="presentation" style="display:flex; gap:20px;">
                                        @if(!empty($socialLinks['facebook']))
                                            <td>
                                                <a href="{{ $socialLinks['facebook'] }}" target="_blank">
                                                    <img src="https://cdn-icons-png.flaticon.com/256/124/124010.png" alt="Facebook" style="width:30px; border-radius:30px;">
                                                </a>
                                            </td>
                                        @endif
                                        @if(!empty($socialLinks['instagram']))
                                            <td>
                                                <a href="{{ $socialLinks['instagram'] }}" target="_blank">
                                                    <img src="https://cdn-icons-png.freepik.com/256/15707/15707869.png" alt="Instagram" style="width:30px; border-radius:30px;">
                                                </a>
                                            </td>
                                        @endif
                                        @if(!empty($socialLinks['twitter']))
                                            <td>
                                                <a href="{{ $socialLinks['twitter'] }}" target="_blank">
                                                    <img src="https://uxwing.com/wp-content/themes/uxwing/download/brands-and-social-media/x-social-media-black-icon.png" alt="Twitter" style="width:30px; border-radius:30px;">
                                                </a>
                                            </td>
                                        @endif
                                    </table>
                                </td>
                                <td style="width:70%; text-align:right;">
                                    <span style="font-size:30px; font-weight:700; color:#CB997E;">
                                        {{ strtoupper($appName ?? config('app.name')) }}
                                    </span>
                                </td>
                            </tr>
                        </table>

                        <div style="padding:25px 0; font-size:14px; text-align:left;">
                            <a href="{{ $privacyUrl ?? '#' }}" style="color:#8d91a0; text-decoration:none; margin-right:10px;" target="_blank">Privacy Policy</a>
                            <a href="{{ $termsUrl ?? '#' }}" style="color:#8d91a0; text-decoration:none;" target="_blank">Terms and Conditions</a>
                        </div>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>
