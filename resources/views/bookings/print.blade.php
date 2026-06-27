<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Booking {{ $booking->booking_number }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'DejaVu Sans', sans-serif; }
        body { font-size: 12px; color: #1a1a2e; padding: 20px; }
        .header { text-align: center; border-bottom: 3px solid #37a000; padding-bottom: 15px; margin-bottom: 20px; }
        .header h1 { color: #37a000; font-size: 22px; }
        .header p { color: #666; font-size: 11px; margin-top: 4px; }
        .section { margin-bottom: 18px; }
        .section h3 { font-size: 13px; color: #37a000; border-bottom: 1px solid #e0e0e0; padding-bottom: 6px; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; }
        td, th { padding: 6px 10px; border: 1px solid #e0e0e0; text-align: left; font-size: 11px; }
        th { background: #f8f9fa; font-weight: 600; color: #555; }
        .label { color: #888; font-size: 10px; text-transform: uppercase; }
        .value { font-weight: 500; }
        .status-badge { display: inline-block; padding: 3px 10px; border-radius: 10px; font-size: 10px; font-weight: bold; }
        .status-confirmed, .status-completed { background: #d4edda; color: #155724; }
        .status-pending { background: #fff3cd; color: #856404; }
        .status-cancelled { background: #f8d7da; color: #721c24; }
        .footer { text-align: center; margin-top: 25px; padding-top: 12px; border-top: 1px dashed #ccc; font-size: 10px; color: #999; }
        .info-grid { width: 100%; }
        .info-grid td { padding: 5px 10px; border: none; vertical-align: top; }
        .passenger-table th { font-size: 10px; text-transform: uppercase; }
        .passenger-table td { font-size: 11px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $booking->company?->name ?? 'BusTicket' }}</h1>
        <p>Booking Confirmation | {{ $booking->booking_number }}</p>
    </div>

    <div class="section">
        <h3>Booking Information</h3>
        <table class="info-grid">
            <tr><td class="label" style="width:130px">Booking No.</td><td class="value">{{ $booking->booking_number }}</td>
                <td class="label" style="width:100px">Status</td><td><span class="status-badge status-{{ $booking->status }}">{{ ucfirst($booking->status) }}</span></td></tr>
            <tr><td class="label">Booking Date</td><td class="value">{{ $booking->booking_date?->format('d M Y') ?? $booking->booking_date }}</td>
                <td class="label">Payment</td><td>{{ ucfirst($booking->payment_status) }}</td></tr>
            <tr><td class="label">Contact</td><td class="value">{{ $booking->contact_name }}</td>
                <td class="label">Phone</td><td>{{ $booking->contact_phone }}</td></tr>
            <tr><td class="label">Email</td><td colspan="3">{{ $booking->contact_email ?? 'N/A' }}</td></tr>
        </table>
    </div>

    <div class="section">
        <h3>Trip Details</h3>
        <table>
            <tr><th>Route</th><td>{{ $booking->trip?->route?->sourceCity?->name ?? 'N/A' }} → {{ $booking->trip?->route?->destinationCity?->name ?? 'N/A' }}</td></tr>
            <tr><th style="width:130px">Date</th><td>{{ $booking->trip?->date?->format('d M Y') ?? 'N/A' }}</td></tr>
            <tr><th>Time</th><td>{{ $booking->trip?->departure_time ? substr($booking->trip->departure_time, 0, 5) : 'N/A' }}</td></tr>
            <tr><th>Bus</th><td>{{ $booking->trip?->bus?->bus_number ?? 'N/A' }}</td></tr>
        </table>
    </div>

    <div class="section">
        <h3>Passengers ({{ $booking->passengers->count() }})</h3>
        <table class="passenger-table">
            <thead><tr><th>#</th><th>Name</th><th>Phone</th><th>Seat</th><th>Gender</th></tr></thead>
            <tbody>
                @foreach($booking->passengers as $i => $p)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $p->name }}</td>
                    <td>{{ $p->phone ?? 'N/A' }}</td>
                    <td>{{ $p->seat?->seat_label ?? $p->seat?->seat_number ?? 'N/A' }}</td>
                    <td>{{ ucfirst($p->gender ?? 'N/A') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="section">
        <h3>Payment Summary</h3>
        <table>
            <tr><th style="width:130px">Total Fare</th><td>{{ number_format($booking->total_fare, 2) }} BDT</td></tr>
            @if($booking->discount_amount > 0)<tr><th>Discount</th><td>-{{ number_format($booking->discount_amount, 2) }} BDT</td></tr>@endif
            @if($booking->tax_amount > 0)<tr><th>Tax</th><td>+{{ number_format($booking->tax_amount, 2) }} BDT</td></tr>@endif
            @if($booking->commission_amount > 0)<tr><th>Commission</th><td>-{{ number_format($booking->commission_amount, 2) }} BDT</td></tr>@endif
            <tr><th>Net Amount</th><td><strong>{{ number_format($booking->net_amount, 2) }} BDT</strong></td></tr>
            <tr><th>Paid</th><td>{{ number_format($booking->paid_amount, 2) }} BDT</td></tr>
            @if($booking->due_amount > 0)<tr><th>Due</th><td style="color:#dc2626">{{ number_format($booking->due_amount, 2) }} BDT</td></tr>@endif
        </table>
    </div>

    <div class="footer">
        <p>Thank you for choosing {{ $booking->company?->name ?? 'BusTicket' }}. Please arrive 15 minutes before departure.</p>
        <p style="margin-top:5px;">Booking: <strong>{{ $booking->booking_number }}</strong> | Generated: {{ now()->format('d M Y h:i A') }}</p>
    </div>
</body>
</html>