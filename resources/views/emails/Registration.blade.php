<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Our Service!</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333333; max-width: 600px; margin: 0 auto; padding: 20px;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #f4f4f4;">
        <tr>
            <td>
                <table width="100%" cellpadding="0" cellspacing="0">
                    <tr>
                        <td style="background-color: #4CAF50; padding: 20px; text-align: center;">
                            <h1 style="color: #ffffff; margin: 0;">Welcome to Hell</h1>
                        </td>
                    </tr>
                    <tr>
                        <td style="background-color: #ffffff; padding: 20px;">
                            <p>Hello, {{$user->name}} </p>
                            {{-- <p>Hello, {{$otp}} </p> --}}
                            <p>Thank you for registering with  We're excited to have you on board!</p>
                            <p>Here are a few things you can do to get started:</p>
                            <ul>
                                <li>Complete your profile</li>
                                <li>Explore our features</li>
                                <li>Connect with other users</li>
                            </ul>
                            <p>If you have any questions, please don't hesitate to reach out to our support team.</p>
                            <p style="text-align: center;">
                                <a href="/getting-started" style="display: inline-block; padding: 10px 20px; background-color: #4CAF50; color: #ffffff; text-decoration: none; border-radius: 5px;">Get Started</a>
                            </p>
                            <p>Best regards,<br>The Team</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="background-color: #f4f4f4; padding: 20px; text-align: center; font-size: 12px; color: #888888;">
                            <p>This email was sent to  If you didn't create an account with please ignore this email.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>