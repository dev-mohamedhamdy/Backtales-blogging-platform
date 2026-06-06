<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Weekly Activity Report</title>
    <style>
        body,
        table,
        td,
        p {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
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
                padding: 25px !important;
            }

            h1 {
                font-size: 22px !important;
            }
        }
    </style>
</head>

<body style="background-color: #f0f2f5; padding: 30px 0;">

    <table width="100%" bgcolor="#f0f2f5" cellpadding="0" cellspacing="0">
        <tr>
            <td align="center">

                <!-- Container -->
                <table class="container" width="550" cellpadding="0" cellspacing="0" bgcolor="#ffffff"
                    style="max-width:550px; margin:0 auto; border-radius:16px; box-shadow: 0 4px 20px rgba(0,0,0,0.08);">

                    <tr>
                        <td class="content-wrap" style="padding:40px;">

                            <!-- Header Section (Updated for Weekly) -->
                            <div style="text-align:center; margin-bottom:40px;">
                                <h1 style="color:#111827; font-size:24px; font-weight:800; margin-bottom:12px;">Weekly
                                    Performance Recap</h1>
                                <p style="color:#6b7280; font-size:15px; line-height:1.5;">Your growth and engagement
                                    summary for the past 7 days is here.</p>
                            </div>

                            <!-- Vertical Stats Cards -->
                            <table width="100%" cellpadding="0" cellspacing="0">
                                <!-- Views Card -->
                                <tr>
                                    <td style="padding-bottom: 15px;">
                                        <table width="100%" cellpadding="0" cellspacing="0" bgcolor="#f0f7ff"
                                            style="border-radius:12px; border-left: 5px solid #3b82f6;">
                                            <tr>
                                                <td style="padding: 20px;">
                                                    <table width="100%" cellpadding="0" cellspacing="0">
                                                        <tr>
                                                            <td
                                                                style="font-size:14px; color:#1e40af; font-weight:700; text-transform:uppercase; letter-spacing: 0.5px;">
                                                                Weekly Total Views</td>
                                                            <td align="right"
                                                                style="font-size:26px; color:#1e3a8a; font-weight:800;">
                                                                {{ number_short($statsData['views']) }}</td>
                                                        </tr>
                                                    </table>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>

                                <!-- Likes Card -->
                                <tr>
                                    <td style="padding-bottom: 15px;">
                                        <table width="100%" cellpadding="0" cellspacing="0" bgcolor="#fff1f2"
                                            style="border-radius:12px; border-left: 5px solid #f43f5e;">
                                            <tr>
                                                <td style="padding: 20px;">
                                                    <table width="100%" cellpadding="0" cellspacing="0">
                                                        <tr>
                                                            <td
                                                                style="font-size:14px; color:#9f1239; font-weight:700; text-transform:uppercase; letter-spacing: 0.5px;">
                                                                New Weekly Likes</td>
                                                            <td align="right"
                                                                style="font-size:26px; color:#881337; font-weight:800;">
                                                                {{ number_short($statsData['likes']) }}</td>
                                                        </tr>
                                                    </table>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>

                                <!-- Comments Card -->
                                <tr>
                                    <td style="padding-bottom: 15px;">
                                        <table width="100%" cellpadding="0" cellspacing="0" bgcolor="#f5f3ff"
                                            style="border-radius:12px; border-left: 5px solid #8b5cf6;">
                                            <tr>
                                                <td style="padding: 20px;">
                                                    <table width="100%" cellpadding="0" cellspacing="0">
                                                        <tr>
                                                            <td
                                                                style="font-size:14px; color:#5b21b6; font-weight:700; text-transform:uppercase; letter-spacing: 0.5px;">
                                                                New Weekly Comments</td>
                                                            <td align="right"
                                                                style="font-size:26px; color:#4c1d95; font-weight:800;">
                                                                {{ number_short($statsData['comments']) }}</td>
                                                        </tr>
                                                    </table>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>

                            <!-- Signature -->
                            <div
                                style="margin-top:30px; padding-top:20px; border-top: 1px solid #f3f4f6; text-align: left;">
                                <p style="color:#374151; font-size:14px; margin-bottom:4px;"><b>To a productive week
                                        ahead,</b></p>
                                <p style="color:#6b7280; font-size:14px;">Back Tales Management Team</p>
                            </div>

                        </td>
                    </tr>

                    <!-- Footer (Updated for Weekly) -->
                    <tr>
                        <td bgcolor="#f9fafb"
                            style="padding:30px; text-align:center; border-bottom-left-radius:16px; border-bottom-right-radius:16px;">
                            <p style="font-size:11px; color:#9ca3af; line-height:1.6;">
                                &copy; {{ now()->year }} Back Tales. All rights reserved.<br>
                                You are receiving this weekly digest because notifications are enabled.
                                <br><a href="#" style="color:#3b82f6; text-decoration:none;">Unsubscribe</a> | <a
                                    href="#" style="color:#3b82f6; text-decoration:none;">Settings</a>
                            </p>
                        </td>
                    </tr>
                </table>

            </td>
        </tr>
    </table>

</body>

</html>
