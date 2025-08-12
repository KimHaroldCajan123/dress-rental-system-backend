<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Email</title>
    <style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f8f9fa;
        margin: 0;
        padding: 0;
    }

    .container {
        width: 100%;
        max-width: 600px;
        margin: 40px auto;
        padding: 20px;
        background-color: #ffffff;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    h1 {
        color: #333;
        text-align: center;
        font-size: 24px;
        margin-bottom: 20px;
    }

    p {
        color: #666;
        line-height: 1.5;
        font-size: 16px;
        margin: 15px 0;
        text-align: center;
    }

    .verify-button {
        display: block;
        padding: 12px 30px;
        margin: 25px auto;
        background-color: #8458b3;
        color: white;
        text-decoration: none;
        border-radius: 5px;
        font-weight: bold;
        text-align: center;
        transition: background-color 0.3s ease;
        font-size: 16px;
        width: fit-content;
    }

    .verify-button:hover {
        background-color: #6b3f93;
    }

    .footer {
        text-align: center;
        margin-top: 30px;
        font-size: 14px;
        color: #999;
        border-top: 1px solid #e4e4e4;
        padding-top: 20px;
    }

    .content {
        text-align: center;
    }

    @media (max-width: 600px) {
        .container {
            width: 90%;
            padding: 15px;
        }

        h1 {
            font-size: 22px;
        }

        p {
            font-size: 15px;
        }

        .verify-button {
            font-size: 15px;
            padding: 10px 25px;
        }
    }
    </style>
</head>

<body>
    <div class="container">
        <h1>H&R Bridal Boutique</h1>
        <p>Hello {{ $user->email }},</p>

        <div class="content">
            <p>Thank you for registering. Please click the button below to verify your email address:</p>
            <a href="{{ URL::temporarySignedRoute('verification.verify', now()->addMinutes(30), ['id' => $user->id]) }}"
                class="verify-button" aria-label="Verify your email address" rel="noopener noreferrer">
                Verify Email
            </a>
            <p>If you did not request this, please ignore this email.</p>
        </div>

        <div class="footer">
            <p>&copy; 2024 H&R Bridal Boutique. All rights reserved.</p>
        </div>
    </div>
</body>

</html>