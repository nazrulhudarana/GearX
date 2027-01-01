<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>GearX Admin Portal Access</title>
</head>
<body style="font-family: 'Inter', Arial, sans-serif; background-color: #F8FAFC; margin: 0; padding: 30px 0; color: #1E293B;">
    <div style="max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 24px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.06); border: 1px solid #E2E8F0;">
        
        <!-- Header with GearX Logo -->
        <div style="background: #ffffff; padding: 30px 40px; text-align: center; border-bottom: 1px solid #F1F5F9;">
            <img src="{{ asset('images/trevyqa-logo.png') }}" alt="GearX Logo" style="height: 44px; width: auto; object-fit: contain; display: inline-block;">
        </div>

        <!-- Banner Section -->
        <div style="background: linear-gradient(135deg, #0F172A 0%, #1E293B 100%); padding: 35px 40px; color: white; text-align: left;">
            <span style="background: #F5A900; color: #000000; font-size: 10px; font-weight: 900; text-transform: uppercase; padding: 5px 12px; border-radius: 20px; letter-spacing: 1px; display: inline-block; margin-bottom: 12px;">
                @if($staff->is_partner) Business Partner Portal Access @else Admin Portal Access @endif
            </span>
            <h1 style="margin: 0; font-size: 24px; font-weight: 800; letter-spacing: -0.5px; color: #ffffff;">
                Welcome, {{ $staff->name }}!
            </h1>
        </div>

        <!-- Body Content -->
        <div style="padding: 40px;">
            <p style="font-size: 15px; color: #475569; line-height: 1.6; margin-top: 0; margin-bottom: 25px;">
                @if($staff->is_partner)
                    We are thrilled to officially welcome you as a <strong>Business Partner</strong> at <strong>GearX</strong>. Your profit-share agreement has been configured successfully with a share of <strong style="color: #A86B00;">{{ $staff->profit_share_percentage }}%</strong>.
                @else
                    You have been successfully added as a staff member to the <strong>GearX</strong> management portal. You can now access your dashboard using the credentials below.
                @endif
            </p>

            <!-- Details Box -->
            <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 20px; padding: 25px; margin-bottom: 30px;">
                <h3 style="margin: 0 0 15px 0; font-size: 13px; font-weight: 800; text-transform: uppercase; color: #64748B; letter-spacing: 0.5px; border-bottom: 1px solid #E2E8F0; padding-bottom: 8px;">
                    Account & Access Details
                </h3>
                
                <table style="width: 100%; font-size: 13.5px; border-collapse: collapse;">
                    <tr>
                        <td style="padding: 6px 0; color: #64748B; width: 40%;">Portal URL:</td>
                        <td style="padding: 6px 0; font-weight: bold;"><a href="{{ route('admin.login') }}" style="color: #A86B00; text-decoration: none;" target="_blank">Admin Login Page</a></td>
                    </tr>
                    <tr>
                        <td style="padding: 6px 0; color: #64748B;">Username / Phone:</td>
                        <td style="padding: 6px 0; font-weight: bold; color: #0F172A;">{{ $staff->phone ?? $staff->email }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 6px 0; color: #64748B;">Temporary Password:</td>
                        <td style="padding: 6px 0;"><span style="background: #F5A90020; color: #A86B00; padding: 3px 10px; border-radius: 6px; font-weight: bold;">{{ $password }}</span></td>
                    </tr>
                    @if($staff->is_partner)
                    <tr>
                        <td style="padding: 6px 0; color: #64748B;">Profit Share:</td>
                        <td style="padding: 6px 0; font-weight: 900; color: #059669;">{{ $staff->profit_share_percentage }}% of Net Profit</td>
                    </tr>
                    @endif
                </table>
            </div>

            <p style="font-size: 12.5px; color: #DC2626; font-weight: bold; background: #FEF2F2; border: 1px solid #FEE2E2; padding: 12px 16px; border-radius: 12px; margin-bottom: 30px;">
                ⚠️ Security Notice: Please change your temporary password immediately after your first login.
            </p>

            <!-- CTA Button -->
            <div style="text-align: center; margin-bottom: 35px;">
                <a href="{{ route('admin.login') }}" style="background: #F5A900; color: #000000; padding: 14px 40px; border-radius: 14px; font-size: 15px; font-weight: 900; text-decoration: none; display: inline-block; box-shadow: 0 4px 15px rgba(245,169,0,0.3);">
                    Access Admin Portal
                </a>
            </div>
        </div>

        <!-- Footer with Social Media Buttons & Copyright -->
        <div style="background: #0B0F19; padding: 30px 40px; text-align: center; color: #94A3B8;">
            <p style="font-size: 11px; font-weight: bold; color: #CBD5E1; margin: 0 0 15px 0; text-transform: uppercase; letter-spacing: 1px;">Stay Connected with Us</p>
            
            <!-- Social Buttons -->
            <div style="margin-bottom: 25px;">
                <a href="https://facebook.com" target="_blank" style="background: #1877F2; color: white; padding: 8px 16px; border-radius: 8px; font-size: 11px; font-weight: bold; text-decoration: none; display: inline-block; margin: 0 4px;">Facebook</a>
                <a href="https://whatsapp.com" target="_blank" style="background: #25D366; color: white; padding: 8px 16px; border-radius: 8px; font-size: 11px; font-weight: bold; text-decoration: none; display: inline-block; margin: 0 4px;">WhatsApp</a>
                <a href="{{ route('home') }}" target="_blank" style="background: #334155; color: white; padding: 8px 16px; border-radius: 8px; font-size: 11px; font-weight: bold; text-decoration: none; display: inline-block; margin: 0 4px;">Website</a>
            </div>

            <p style="font-size: 11px; margin: 0; color: #64748B;">
                &copy; {{ date('Y') }} GearX. All Rights Reserved.
            </p>
        </div>
    </div>
</body>
</html>