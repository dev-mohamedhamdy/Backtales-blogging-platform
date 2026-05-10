<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Verification</title>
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

                            <!-- Logo -->
                            <div style="text-align:center; margin-bottom:30px;">
                                @php
                                    $logoPath = $webSettings->logo 
                                        ? public_path('storage/dashboard/assets/images/web-setting/' . $webSettings->logo) 
                                        : public_path('assets/images/logo-email.png');
                                @endphp
                                <img src="{{ $message->embed($logoPath) }}"
                                    alt="{{ __('dashboard/layout.header.logo') }}" alt="Logo"
                                    style="height:50px;">
                            </div>

                            <!-- Title -->
                            <h1 style="text-align:center; margin-bottom:20px; color:#333;">From Back Tales Team</h1>

                            <!-- Greeting -->
                            <h4 style="margin-bottom:10px; color:#555;">
                                We’re happy to have you with us, Dear {{ $firstName }}
                            </h4>
                            <p style="color:#555;">
                                To reset your password, please use the verification code below.
                            </p>
                            <p style="margin-bottom:20px; color:#555;">
                                Kindly note that this code will expire in 30 minutes.
                            </p>

                            <!-- Code -->
                            <p
                                style="display:inline-block; padding:12px 20px; background-color:#c5f5d3; font-size:20px; letter-spacing:4px; border-radius:3px; margin-bottom:30px;">
                                {{ $code ?? '0000' }}
                            </p>

                            <!-- Info -->
                            <p style="margin-bottom:20px; color:#555;">
                                After resetting your password, you can sign in to your account right away.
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
