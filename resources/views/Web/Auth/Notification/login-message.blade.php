<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Security Alert: New Login</title>
    <style>
        body,
        table,
        td,
        p {
            margin: 0;
            padding: 0;
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
        }

        img {
            max-width: 100%;
            height: auto;
        }

        @media only screen and (max-width: 600px) {
            .container {
                width: 100% !important;
                padding: 10px !important;
            }

            .content-wrap {
                padding: 20px !important;
            }

            h1 {
                font-size: 20px !important;
            }

            h4,
            p {
                font-size: 14px !important;
            }
        }
    </style>
</head>

<body style="background-color: #f6f6f6;">

    <table width="100%" bgcolor="#f6f6f6">
        <tr>
            <td align="center">

                <!-- Container -->
                <table class="container" width="600" cellpadding="0" cellspacing="0" bgcolor="#ffffff"
                    style="max-width:600px; margin:0 auto; border-radius:7px; box-shadow: 0 2px 6px rgba(60,64,67,0.15);">
                    <tr>
                        <td class="content-wrap " style="padding:30px;">

                            <!-- Title -->
                            <h1 style="text-align:center; margin-bottom:20px; color:#333;">Did you just sign in?
                            </h1>

                            <!-- Greeting -->
                            <h4 style="margin-bottom:10px; color:#555;">
                                Hello, {{ $firstName ?? 'User' }}
                            </h4>

                            <p style="margin-bottom:20px; color:#555;">
                                We detected a new login to your account today, {{ $date ?? '0000' }} at {{ $time ?? '00' }}. 
                                Your session has been authenticated successfully.
                            </p>

                            <!-- Info -->
                            <p style="margin-bottom:20px; text-decoration:underline; color:#d93025;">
                                If this wasn't you, please secure your account and contact support immediately.
                            </p>

                            <!-- Signature -->
                            <p style="margin-bottom:5px;"><b>Back Tales</b></p>
                            <p style="margin-bottom:30px; color:#555;">Support Team</p>

                            <!-- Footer -->
                            <p style="text-align:center; font-size:12px; color:#aaa;">
                                &copy; {{ now()->year }} Back Tales
                            </p>

                        </td>
                    </tr>
                </table>
                <!-- /Container -->

            </td>
        </tr>
    </table>

</body>

</html>