<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>OTP Verification</title>
</head>
<body style="font-family: 'Inter', Arial, sans-serif; background-color: #F8FAFC; margin: 0; padding: 30px 0; color: #1E293B;">
    <div style="max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 24px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.06); border: 1px solid #E2E8F0;">
        
        <!-- Header with Clean GearX Logo -->
        <div style="background: #ffffff; padding: 30px 40px; text-align: center; border-bottom: 1px solid #F1F5F9;">
            @if(!empty($settings->logo))
                <img src="{{ asset('storage/' . $settings->logo) }}" alt="GearX" style="max-height: 50px; width: auto; display: inline-block; border: 0;">
            @else
                <img src="{{ asset('images/trevyqa-logo.png') }}" alt="GearX Logo" style="height: 48px; width: auto; object-fit: contain; display: inline-block;">
            @endif
        </div>

        <!-- Body Content -->
        <div style="padding: 40px;">
            <p style="font-size: 18px; font-weight: bold; margin-bottom: 10px; color: #1E293B;">Account Verification</p>
            <p style="font-size: 14px; color: #64748B; line-height: 1.6; margin-bottom: 25px;">
                Hello,<br>
                To keep your account secure on our platform, use the OTP code below. The code is valid for only <strong>15 minutes</strong>.
            </p>

            <!-- OTP Box with Copy Button Layout -->
            <div style="text-align: center; margin-bottom: 25px;">
                <div style="display: inline-block; background: #FFFBF7; border: 2px dashed #F5A900; border-radius: 16px; padding: 15px 25px;">
                    <table cellpadding="0" cellspacing="0" border="0">
                        <tr>
                            <td valign="middle" style="padding-right: 20px;">
                                <span style="color: #A86B00; font-size: 34px; font-weight: 900; letter-spacing: 6px; font-family: monospace;">
                                    {{ $otp }}
                                </span>
                            </td>
                            <td valign="middle" style="border-left: 2px solid #FDE68A; padding-left: 15px;">
                                <a href="#" style="display: inline-block; background: #F5A900; color: #000000; text-decoration: none; padding: 8px 16px; border-radius: 8px; font-size: 13px; font-weight: bold; font-family: Arial, sans-serif;">
                                    Copy
                                </a>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>

            <p style="font-size: 13px; color: #EF4444; font-weight: bold; margin-bottom: 10px; text-align: center; background: #FEF2F2; border: 1px solid #FEE2E2; padding: 12px; border-radius: 12px;">
                ⚠️ If you did not make this request, please ignore the email. Do not share the OTP with anyone.
            </p>
        </div>

        <!-- Footer & Social Icons Section -->
        <div style="background: #0B0F19; padding: 30px 40px; text-align: center; color: #94A3B8;">
            
            <p style="font-size: 11px; font-weight: bold; color: #CBD5E1; margin: 0 0 15px 0; text-transform: uppercase; letter-spacing: 1px;">Stay Connected with Us</p>

            <!-- Dynamic Social Icons -->
            <div style="margin-bottom: 20px;">
                @if(!empty($settings->facebook_url))
                    <a href="{{ $settings->facebook_url }}" target="_blank" style="display: inline-block; margin: 0 6px; text-decoration: none;">
                        <img src="https://cdn-icons-png.flaticon.com/512/733/733547.png" alt="Facebook" style="width: 24px; height: 24px;">
                    </a>
                @endif
                
                @if(!empty($settings->instagram_url))
                    <a href="{{ $settings->instagram_url }}" target="_blank" style="display: inline-block; margin: 0 6px; text-decoration: none;">
                        <img src="https://cdn-icons-png.flaticon.com/512/2111/2111463.png" alt="Instagram" style="width: 24px; height: 24px;">
                    </a>
                @endif

                @if(!empty($settings->youtube_url))
                    <a href="{{ $settings->youtube_url }}" target="_blank" style="display: inline-block; margin: 0 6px; text-decoration: none;">
                        <img src="https://cdn-icons-png.flaticon.com/512/1384/1384060.png" alt="YouTube" style="width: 24px; height: 24px;">
                    </a>
                @endif

                @if(!empty($settings->tiktok_url))
                    <a href="{{ $settings->tiktok_url }}" target="_blank" style="display: inline-block; margin: 0 6px; text-decoration: none;">
                        <img src="https://cdn-icons-png.flaticon.com/512/3046/3046121.png" alt="TikTok" style="width: 24px; height: 24px;">
                    </a>
                @endif
            </div>

            <p style="margin: 0; font-size: 11px; color: #64748B; line-height: 1.5; font-weight: 500;">
                &copy; {{ date('Y') }} GearX. All Rights Reserved.<br>
                {{ $settings->address ?? 'Dhaka, Bangladesh' }}
            </p>
        </div>
    </div>
</body>
</html>