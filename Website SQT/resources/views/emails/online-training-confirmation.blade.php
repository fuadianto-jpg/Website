<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Training Registration Confirmation</title>
</head>
<body style="margin:0; padding:0; background-color:#f8fafc; font-family:Arial, Helvetica, sans-serif; color:#1e293b;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#f8fafc; padding:32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellspacing="0" cellpadding="0" style="max-width:600px; width:100%; background-color:#ffffff; border-radius:12px; border:1px solid #dbeafe; overflow:hidden;">
                    <tr>
                        <td style="background-color:#1e3a8a; padding:24px 32px; color:#ffffff;">
                            <p style="margin:0; font-size:11px; font-weight:700; letter-spacing:1.5px; text-transform:uppercase; color:#bfdbfe;">PT Sarana Quality Teknik</p>
                            <h1 style="margin:8px 0 0; font-size:22px; line-height:1.3; font-weight:700;">Registration Request Received</h1>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:28px 32px; font-size:15px; line-height:1.6;">
                            <p style="margin:0 0 16px;">Dear <strong>{{ $details['recipient_name'] }}</strong>,</p>
                            <p style="margin:0 0 20px;">Thank you for submitting your NDT training registration. We have received your request and our training team will review your documents and contact you shortly to confirm schedule availability and next steps.</p>

                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#eff6ff; border:1px solid #dbeafe; border-radius:8px; margin-bottom:20px;">
                                <tr>
                                    <td style="padding:16px 20px;">
                                        <p style="margin:0 0 10px; font-size:13px; font-weight:700; text-transform:uppercase; letter-spacing:0.8px; color:#1e40af;">Registration Summary</p>
                                        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="font-size:14px; color:#334155;">
                                            <tr>
                                                <td style="padding:4px 0; width:160px; color:#64748b;">Participant Name</td>
                                                <td style="padding:4px 0; font-weight:600;">{{ $details['participant_name'] }}</td>
                                            </tr>
                                            @if(!empty($details['company']))
                                                <tr>
                                                    <td style="padding:4px 0; color:#64748b;">Company</td>
                                                    <td style="padding:4px 0; font-weight:600;">{{ $details['company'] }}</td>
                                                </tr>
                                            @endif
                                            <tr>
                                                <td style="padding:4px 0; color:#64748b;">Registration Type</td>
                                                <td style="padding:4px 0; font-weight:600;">{{ $details['registration_type_label'] }}</td>
                                            </tr>
                                            <tr>
                                                <td style="padding:4px 0; color:#64748b;">Training</td>
                                                <td style="padding:4px 0; font-weight:600;">{{ $details['training'] }}</td>
                                            </tr>
                                            @if(!empty($details['schedule_label']))
                                                <tr>
                                                    <td style="padding:4px 0; color:#64748b;">Schedule</td>
                                                    <td style="padding:4px 0; font-weight:600;">{{ $details['schedule_label'] }}</td>
                                                </tr>
                                            @endif
                                        </table>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:0 0 8px; font-size:14px; color:#475569;">If you have any questions or need urgent confirmation, please reply to this email or contact our team directly.</p>
                            <p style="margin:20px 0 0; font-size:14px;">Best regards,<br><strong>PT Sarana Quality Teknik — Training Team</strong></p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
