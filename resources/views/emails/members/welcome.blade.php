<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to NUSETA</title>
</head>
<body style="margin:0;padding:30px 12px;background:#f4f6fa;font-family:Arial,sans-serif;color:#263247;">

<div style="max-width:620px;margin:auto;background:#ffffff;border-radius:14px;overflow:hidden;">

    <div style="background:#00096A;padding:35px 25px;text-align:center;color:#ffffff;">
        <h1 style="margin:0;font-size:27px;letter-spacing:1px;">NUSETA</h1>
        <p style="margin:10px 0 0;font-size:14px;color:#ffffff;">
            Welcome to our membership community
        </p>
    </div>

    <div style="padding:35px 30px;">

        <h2 style="color:#00096A;margin-top:0;">
            Welcome, {{ $user->name }}!
        </h2>

        <p style="font-size:15px;line-height:1.8;">
            We are pleased to inform you that your NUSETA member account
            has been successfully created.
        </p>

        <div style="background:#f4f6fa;border-left:4px solid #EF4700;padding:18px;margin:25px 0;">
            <p style="margin:0 0 10px;">
                <strong>Account details</strong>
            </p>

            <p style="margin:7px 0;">
                <strong>Name:</strong> {{ $user->name }}
            </p>

            <p style="margin:7px 0;">
                <strong>Email:</strong> {{ $user->email }}
            </p>

            <p style="margin:7px 0;">
                <strong>Membership category:</strong>
                {{ str_replace('-', ' ', $user->membership_type) }}
            </p>

            <p style="margin:7px 0;">
                <strong>Account status:</strong> Active
            </p>
        </div>

        <p style="font-size:15px;line-height:1.8;">
            You can now sign in to NUSETA and access the available
            member services. We encourage you to review your profile
            and ensure that your information is accurate.
        </p>

        <div style="text-align:center;margin:30px 0;">
            <a href="{{ url('/login') }}"
               style="display:inline-block;background:#EF4700;color:#ffffff;
               padding:14px 30px;text-decoration:none;border-radius:7px;
               font-weight:bold;">
                Sign In to Your Account
            </a>
        </div>

        <p style="font-size:14px;line-height:1.7;color:#596579;">
            For your security, never share your password with anyone.
            NUSETA will never ask you to disclose your password.
        </p>

        <p style="font-size:14px;line-height:1.7;">
            Welcome aboard!
        </p>

        <p style="font-weight:bold;color:#00096A;">
            NUSETA NEB
        </p>

    </div>

    <div style="background:#f4f6fa;padding:20px;text-align:center;
                font-size:12px;color:#778195;">
        This is an automated account notification from NUSETA.
        <br>
        Please do not reply directly to this email.
    </div>

</div>

</body>
</html>