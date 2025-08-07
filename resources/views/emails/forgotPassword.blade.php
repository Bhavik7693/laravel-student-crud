<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Password Reset Request</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f4f7; padding: 20px;">
    <table width="100%" cellpadding="0" cellspacing="0" style="max-width: 600px; margin: auto; background: #ffffff; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.05);">
        <tr>
            <td style="padding: 40px;">
                <h2 style="color: #333333;">🔐 Reset Your Password</h2>
                <p style="font-size: 16px; color: #555;">Hello,</p>
                <p style="font-size: 16px; color: #555;">
                    We received a request to reset your password. Click the button below to set a new password:
                </p>

                <div style="text-align: center; margin: 30px 0;">
                    <a href="{{ route('password.forgot.link', ['token' => $token]) }}" 
                       style="padding: 12px 25px; background-color: #2d89ff; color: white; text-decoration: none; border-radius: 5px; font-size: 16px;">
                       Reset Password
                    </a>
                </div>

                <p style="font-size: 14px; color: #888;">
                    If you didn't request a password reset, please ignore this email.
                </p>

                <hr style="margin: 30px 0; border: none; border-top: 1px solid #eee;">

                <p style="font-size: 12px; color: #aaa;">
                    &copy; {{ date('Y') }} Sahya App. All rights reserved.
                </p>
            </td>
        </tr>
    </table>
</body>
</html>
