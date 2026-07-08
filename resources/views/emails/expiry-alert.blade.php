<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Grocery Expiry Alert</title>
</head>
<body style="margin:0;padding:0;background:#fffaf0;font-family:Arial,Helvetica,sans-serif;color:#243238;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#fffaf0;padding:28px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:680px;background:#ffffff;border-radius:22px;overflow:hidden;border:1px solid #eef1d0;box-shadow:0 12px 32px rgba(36,50,56,.08);">
                    <tr>
                        <td style="background:#708238;padding:24px 28px;color:#ffffff;">
                            <div style="font-size:13px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;">Smart Grocery Planner</div>
                            <h1 style="margin:8px 0 0;font-size:26px;line-height:1.25;">Smart Grocery Expiry Alert</h1>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:28px;">
                            <p style="margin:0 0 16px;font-size:16px;line-height:1.7;">
                                Hi <strong>{{ $user->name }}</strong>,
                            </p>

                            <p style="margin:0 0 24px;font-size:15px;line-height:1.7;color:#66757b;">
                                The following ingredient(s) in your inventory are expired or expiring within 3 days.
                            </p>

                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:separate;border-spacing:0 10px;">
                                <thead>
                                    <tr>
                                        <th align="left" style="font-size:12px;text-transform:uppercase;letter-spacing:.06em;color:#66757b;padding:0 12px;">Ingredient</th>
                                        <th align="left" style="font-size:12px;text-transform:uppercase;letter-spacing:.06em;color:#66757b;padding:0 12px;">Expiry Date</th>
                                        <th align="left" style="font-size:12px;text-transform:uppercase;letter-spacing:.06em;color:#66757b;padding:0 12px;">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($ingredients as $ingredient)
                                        <tr>
                                            <td style="background:#f7f8ed;border-radius:14px 0 0 14px;padding:14px 12px;font-weight:700;">
                                                {{ ucwords($ingredient->ingredient_name) }}
                                                @if($ingredient->quantity)
                                                    <div style="font-size:12px;color:#66757b;font-weight:600;margin-top:4px;">
                                                        {{ $ingredient->quantity }} {{ $ingredient->unit }}
                                                    </div>
                                                @endif
                                            </td>
                                            <td style="background:#f7f8ed;padding:14px 12px;color:#243238;">
                                                {{ \Carbon\Carbon::parse($ingredient->expiry_date)->format('d M Y') }}
                                            </td>
                                            <td style="background:#f7f8ed;border-radius:0 14px 14px 0;padding:14px 12px;">
                                                <span style="display:inline-block;background:{{ str_starts_with($ingredient->expiry_status, 'Expired') ? '#b85f68' : '#708238' }};color:#ffffff;border-radius:999px;padding:7px 10px;font-size:12px;font-weight:700;">
                                                    {{ $ingredient->expiry_status }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                            <p style="margin:24px 0 0;font-size:14px;line-height:1.7;color:#66757b;">
                                Please review expired items and use safe ingredients soon to reduce food waste.
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:18px 28px;background:#f7f8ed;color:#66757b;font-size:12px;line-height:1.6;">
                            This email was sent automatically by Smart Grocery Planner.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
