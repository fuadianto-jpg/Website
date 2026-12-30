<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>New Training Registration</title>
</head>
<body style="margin:0;padding:24px;background:#f1f5f9;font-family:Arial,Helvetica,sans-serif;color:#0f172a;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:600px;margin:0 auto;background:#ffffff;border-radius:12px;overflow:hidden;border:1px solid #dbeafe;">
        <tr>
            <td style="padding:22px 26px;background:#1e3a8a;color:#ffffff;">
                <p style="margin:0;font-size:11px;font-weight:700;letter-spacing:0.12em;text-transform:uppercase;color:#bfdbfe;">PT Sarana Quality Teknik · Admin Alert</p>
                <h1 style="margin:6px 0 0;font-size:20px;line-height:1.3;">New Online Training Registration</h1>
            </td>
        </tr>
        <tr>
            <td style="padding:24px 26px;font-size:14px;line-height:1.6;">
                <p style="margin:0 0 14px;">A new training registration has been submitted on the website:</p>
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="border-collapse:collapse;background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;">
                    <tr><td style="padding:10px 14px;border-bottom:1px solid #e2e8f0;color:#475569;width:38%;">Applicant Type</td><td style="padding:10px 14px;border-bottom:1px solid #e2e8f0;font-weight:700;">{{ $details['applicant_type_label'] ?? 'Individual' }}</td></tr>
                    <tr><td style="padding:10px 14px;border-bottom:1px solid #e2e8f0;color:#475569;">Participant Name</td><td style="padding:10px 14px;border-bottom:1px solid #e2e8f0;font-weight:700;">{{ $details['name'] ?? '-' }}</td></tr>
                    <tr><td style="padding:10px 14px;border-bottom:1px solid #e2e8f0;color:#475569;">WhatsApp / Phone</td><td style="padding:10px 14px;border-bottom:1px solid #e2e8f0;">{{ $details['phone'] ?? '-' }}</td></tr>
                    <tr><td style="padding:10px 14px;border-bottom:1px solid #e2e8f0;color:#475569;">Email</td><td style="padding:10px 14px;border-bottom:1px solid #e2e8f0;">{{ $details['email'] ?: '-' }}</td></tr>
                    @if(!empty($details['company']))
                        <tr><td style="padding:10px 14px;border-bottom:1px solid #e2e8f0;color:#475569;">Company</td><td style="padding:10px 14px;border-bottom:1px solid #e2e8f0;font-weight:700;">{{ $details['company'] }}</td></tr>
                        <tr><td style="padding:10px 14px;border-bottom:1px solid #e2e8f0;color:#475569;">PIC / Contact</td><td style="padding:10px 14px;border-bottom:1px solid #e2e8f0;">{{ $details['contact_name'] ?? '-' }} ({{ $details['contact_phone'] ?? '-' }})</td></tr>
                    @endif
                    <tr><td style="padding:10px 14px;border-bottom:1px solid #e2e8f0;color:#475569;">Training</td><td style="padding:10px 14px;border-bottom:1px solid #e2e8f0;font-weight:700;">{{ $details['training'] ?? '-' }}</td></tr>
                    <tr><td style="padding:10px 14px;border-bottom:1px solid #e2e8f0;color:#475569;">Registration Type</td><td style="padding:10px 14px;border-bottom:1px solid #e2e8f0;">{{ $details['registration_type_label'] ?? '-' }}</td></tr>
                    <tr><td style="padding:10px 14px;border-bottom:1px solid #e2e8f0;color:#475569;">Schedule</td><td style="padding:10px 14px;border-bottom:1px solid #e2e8f0;">{{ $details['schedule_label'] ?? 'To be confirmed' }}</td></tr>
                    @if(!empty($details['notes']))
                        <tr><td style="padding:10px 14px;color:#475569;">Notes</td><td style="padding:10px 14px;">{{ $details['notes'] }}</td></tr>
                    @endif
                </table>
                <p style="margin:18px 0 0;">
                    <a href="{{ url('/admin/participants') }}" style="display:inline-block;padding:10px 18px;border-radius:8px;background:#1d4ed8;color:#ffffff;text-decoration:none;font-weight:700;font-size:13px;">Open Admin Participants &rarr;</a>
                </p>
            </td>
        </tr>
    </table>
</body>
</html>
