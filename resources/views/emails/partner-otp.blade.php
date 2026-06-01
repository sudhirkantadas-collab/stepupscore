<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 0; }
        .container { max-width: 480px; margin: 40px auto; background: #fff; border-radius: 8px; padding: 32px; }
        .otp { font-size: 36px; font-weight: bold; letter-spacing: 8px; color: #1a1a1a; text-align: center; margin: 24px 0; }
        .footer { font-size: 12px; color: #888; margin-top: 24px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Hello, {{ $user->full_name }}</h2>
        <p>Your One-Time Password (OTP) to login is:</p>
        <div class="otp">{{ $otp }}</div>
        <p>This OTP is valid for <strong>10 minutes</strong>. Do not share it with anyone.</p>
        <div class="footer">If you did not request this, please ignore this email.</div>
    </div>
</body>
</html>