<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'DejaVu Sans', sans-serif; }
        body { font-size: 11px; line-height: 1.3; color: #1a1a2e; }
        .ticket-wrapper { max-width: 750px; margin: 0 auto; padding: 8px 10px; }

        .header { display: flex; align-items: center; justify-content: space-between; border-bottom: 3px solid #37a000; padding-bottom: 6px; margin-bottom: 6px; }
        .header-left h1 { color: #37a000; font-size: 16px; margin-bottom: 1px; }
        .header-left p { color: #666; font-size: 8px; }
        .header-right { text-align: center; }

        .info-row { background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 4px; padding: 4px 8px; margin-bottom: 5px; font-size: 9px; }
        .info-row strong { color: #15803d; }

        .ticket-grid { width: 100%; border-collapse: collapse; margin-bottom: 5px; font-size: 9px; }
        .ticket-grid td { padding: 3px 6px; border: 1px solid #e0e0e0; }
        .ticket-grid td.label { background: #f8f9fa; font-weight: bold; width: 80px; color: #555; font-size: 8px; text-transform: uppercase; }
        .ticket-grid td.value { color: #1a1a2e; }
        .status-badge { display: inline-block; padding: 1px 8px; border-radius: 8px; font-size: 8px; font-weight: bold; }
        .status-confirmed { background: #d4edda; color: #155724; }
        .status-boarding { background: #cce5ff; color: #004085; }
        .status-completed { background: #e2e3e5; color: #383d41; }
        .status-cancelled { background: #f8d7da; color: #721c24; }
        .status-reserved { background: #fff3cd; color: #856404; }

        .layout-section { border-top: 2px solid #e0e0e0; padding-top: 5px; margin-top: 3px; }
        .layout-section h3 { font-size: 8px; color: #555; margin-bottom: 3px; text-align: center; font-weight: bold; }

        .bus-frame { margin: 0 auto; display: inline-block; border: 2px solid #2563eb; border-radius: 18px 18px 8px 8px; padding: 6px 8px; background: #f8faff; }
        .bus-front { text-align: center; font-size: 6px; color: #2563eb; font-weight: bold; margin-bottom: 3px; letter-spacing: 2px; }
        .bus-front span { display: inline-block; background: #dbeafe; padding: 0 10px; border-radius: 4px; }

        .seat-table { border-collapse: separate; border-spacing: 2px; margin: 0 auto; }
        .seat-table td { width: 26px; height: 26px; text-align: center; vertical-align: middle; border-radius: 4px; border: 1px solid #93c5fd; font-size: 6px; font-weight: bold; padding: 0; background: #dbeafe; color: #1e40af; }
        .seat-table td svg { display: block; margin: 0 auto 0.5px; width: 9px; height: 9px; }
        .seat-table td .sl { display: block; font-size: 5px; line-height: 1; }
        .seat-table td.aisle { border: none; background: transparent; width: 12px; min-width: 12px; }
        .seat-table td.aisle-inner { width: 6px; min-width: 6px; border: none; background: transparent; }
        .seat-table td.driver { background: #fef3c7; border-color: #fcd34d; color: #92400e; font-size: 5px; border-radius: 6px; width: 26px; height: 26px; }
        .seat-table td.driver svg { width: 10px; height: 10px; }

        .seat-table td.seat-vip { background: #fef3c7; border-color: #fcd34d; color: #92400e; }
        .seat-table td.seat-female { background: #d1fae5; border-color: #6ee7b7; color: #065f46; }
        .seat-table td.seat-disabled { background: #f3e8ff; border-color: #c4b5fd; color: #5b21b6; }
        .seat-table td.seat-ticket { background: #bfdbfe; border-color: #2563eb; border-width: 2px; color: #1e3a5f; }
        .seat-table td.seat-empty { background: #f9fafb; border-color: #e5e7eb; color: #d1d5db; }
        .seat-table td.seat-inactive { opacity: 0.4; }

        .bus-mid-label { text-align: center; font-size: 5px; color: #93c5fd; letter-spacing: 3px; margin: 1px 0; }

        .legend { text-align: center; font-size: 6px; color: #666; margin-top: 3px; }
        .legend span { display: inline; margin: 0 4px; }
        .legend .sw { display: inline-block; width: 7px; height: 7px; border-radius: 2px; border: 1px solid #ccc; margin-right: 1px; vertical-align: middle; }

        .footer { text-align: center; border-top: 1px dashed #ccc; padding-top: 4px; margin-top: 4px; font-size: 7px; color: #999; }
    </style>
</head>
<body>
    <div class="ticket-wrapper" style="text-align:center;">
        @php
            use chillerlan\QRCode\QRCode;
            $qrData = $ticket->qr_code ? (is_string($ticket->qr_code) ? $ticket->qr_code : json_encode($ticket->qr_code)) : $ticket->ticket_number;
            $qrUri = (new QRCode)->render($qrData);
            $chairSvg = '<svg viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg"><rect x="2" y="5" width="12" height="8" rx="1.5" fill="currentColor"/><rect x="4" y="13" width="2.5" height="3" rx="0.5" fill="currentColor"/><rect x="9.5" y="13" width="2.5" height="3" rx="0.5" fill="currentColor"/></svg>';
            $wheelSvg = '<svg viewBox="0 0 12 12" xmlns="http://www.w3.org/2000/svg"><circle cx="6" cy="6" r="4" fill="none" stroke="currentColor" stroke-width="1.5"/><circle cx="6" cy="6" r="1" fill="currentColor"/></svg>';
        @endphp

        <div class="header" style="text-align:left;">
            <div class="header-left">
                <h1>{{ $ticket->booking?->company?->name ?? 'BusTicket' }}</h1>
                <p>E-Ticket · {{ $ticket->ticket_number }}</p>
            </div>
            <div class="header-right">
                <img src="{{ $qrUri }}" alt="QR" style="width:45px;height:45px;">
            </div>
        </div>

        @if($ticket->bookingPassenger)
        <div class="info-row" style="text-align:left;">
            <strong>{{ $ticket->bookingPassenger->name }}</strong>
            <span style="color:#555;margin-left:8px;">{{ $ticket->bookingPassenger->phone ?? '' }}</span>
            @if($ticket->bookingPassenger->email)<span style="color:#888;margin-left:6px;">{{ $ticket->bookingPassenger->email }}</span>@endif
        </div>
        @else
        <div class="info-row" style="text-align:left;">
            <strong>{{ $ticket->booking?->contact_name ?? 'N/A' }}</strong>
            <span style="color:#555;margin-left:8px;">{{ $ticket->booking?->contact_phone ?? '' }}</span>
            @if($ticket->booking?->contact_email)<span style="color:#888;margin-left:6px;">{{ $ticket->booking->contact_email }}</span>@endif
            <span style="color:#888;margin-left:8px;">{{ $ticket->booking?->passengers->count() ?? 0 }} passenger(s)</span>
        </div>
        @endif

        <table class="ticket-grid" style="text-align:left;">
            <tr>
                <td class="label">Ticket</td>
                <td class="value"><strong>{{ $ticket->ticket_number }}</strong></td>
                <td class="label">Status</td>
                <td class="value"><span class="status-badge status-{{ $ticket->status }}">{{ ucfirst($ticket->status) }}</span></td>
            </tr>
            <tr>
                <td class="label">Route</td>
                <td class="value" colspan="3">{{ $ticket->trip?->route?->sourceCity?->name ?? 'N/A' }} → {{ $ticket->trip?->route?->destinationCity?->name ?? 'N/A' }}</td>
            </tr>
            <tr>
                <td class="label">Date</td>
                <td class="value">{{ $ticket->trip?->date?->format('d M Y') ?? 'N/A' }} @if($ticket->trip?->departure_time) {{ substr($ticket->trip->departure_time,0,5) }} @endif</td>
                <td class="label">Seat</td>
                <td class="value"><strong>{{ $ticket->seat?->seat_label ?? ($ticket->booking?->passengers->pluck('seat.seat_label')->filter()->implode(', ') ?: ($ticket->booking?->passengers->count() > 1 ? 'Multiple' : 'N/A')) }}</strong></td>
            </tr>
            <tr>
                <td class="label">Boarding</td>
                <td class="value">{{ $ticket->boarding_point ?? $ticket->trip?->route?->sourceCity?->name ?? 'N/A' }}</td>
                <td class="label">Dropping</td>
                <td class="value">{{ $ticket->dropping_point ?? $ticket->trip?->route?->destinationCity?->name ?? 'N/A' }}</td>
            </tr>
        </table>

        @php
            $layout = $ticket->seat?->seatLayout;
            if (!$layout && $ticket->booking?->passengers) {
                foreach ($ticket->booking->passengers as $p) {
                    if ($p->seat?->seatLayout) { $layout = $p->seat->seatLayout; break; }
                }
            }
            if (!$layout && $ticket->trip?->bus) {
                $layout = $ticket->trip->bus->seatLayouts()->first();
            }
            $allSeats = $layout?->seats()->orderBy('deck')->orderBy('row_number')->orderBy('column_number')->get();
            $bookedSeatIds = $ticket->booking?->bookingSeats?->pluck('seat_id')->toArray() ?? [];
            $ticketSeatIds = [];
            if ($ticket->seat_id) {
                $ticketSeatIds[] = $ticket->seat_id;
            }
            if ($ticket->bookingPassenger?->seat_id) {
                $ticketSeatIds[] = $ticket->bookingPassenger->seat_id;
            }
            if ($ticket->booking?->passengers) {
                foreach ($ticket->booking->passengers as $p) {
                    if ($p->seat_id) $ticketSeatIds[] = $p->seat_id;
                }
            }
            $ticketSeatIds = array_unique($ticketSeatIds);
        @endphp

        @if(!$ticket->bookingPassenger && $ticket->booking && $ticket->booking->passengers->count() > 0)
        <table class="ticket-grid" style="margin-top:4px;">
            <tr><th style="background:#f8f9fa;border:1px solid #e0e0e0;padding:3px 6px;font-size:8px;text-align:left;color:#555;">#</th>
                <th style="background:#f8f9fa;border:1px solid #e0e0e0;padding:3px 6px;font-size:8px;text-align:left;color:#555;">Passenger</th>
                <th style="background:#f8f9fa;border:1px solid #e0e0e0;padding:3px 6px;font-size:8px;text-align:left;color:#555;">Phone</th>
                <th style="background:#f8f9fa;border:1px solid #e0e0e0;padding:3px 6px;font-size:8px;text-align:left;color:#555;">Seat</th></tr>
            @foreach($ticket->booking->passengers as $i => $p)
            <tr><td style="border:1px solid #e0e0e0;padding:2px 6px;font-size:8px;">{{ $i + 1 }}</td>
                <td style="border:1px solid #e0e0e0;padding:2px 6px;font-size:8px;">{{ $p->name }}</td>
                <td style="border:1px solid #e0e0e0;padding:2px 6px;font-size:8px;">{{ $p->phone ?? '—' }}</td>
                <td style="border:1px solid #e0e0e0;padding:2px 6px;font-size:8px;">{{ $p->seat?->seat_label ?? '—' }}</td></tr>
            @endforeach
        </table>
        @endif

        @if($ticket->booking)
        <div class="layout-section">
            <h3>Payment Summary</h3>
            <table class="ticket-grid" style="margin-top:2px;">
                <tr><td class="label">Total Fare</td><td class="value" style="text-align:right;">{{ number_format($ticket->booking->total_fare, 2) }} BDT</td></tr>
                @if($ticket->booking->discount_amount > 0)<tr><td class="label">Discount</td><td class="value" style="text-align:right;color:#16a34a;">-{{ number_format($ticket->booking->discount_amount, 2) }} BDT</td></tr>@endif
                @if($ticket->booking->tax_amount > 0)<tr><td class="label">Tax</td><td class="value" style="text-align:right;">+{{ number_format($ticket->booking->tax_amount, 2) }} BDT</td></tr>@endif
                @if($ticket->booking->commission_amount > 0)<tr><td class="label">Commission</td><td class="value" style="text-align:right;color:#16a34a;">-{{ number_format($ticket->booking->commission_amount, 2) }} BDT</td></tr>@endif
                <tr><td class="label" style="font-weight:bold;">Net Amount</td><td class="value" style="text-align:right;font-weight:bold;">{{ number_format($ticket->booking->net_amount, 2) }} BDT</td></tr>
                <tr><td class="label">Paid</td><td class="value" style="text-align:right;">{{ number_format($ticket->booking->paid_amount, 2) }} BDT</td></tr>
                @if($ticket->booking->due_amount > 0)<tr><td class="label" style="color:#dc2626;">Due</td><td class="value" style="text-align:right;color:#dc2626;">{{ number_format($ticket->booking->due_amount, 2) }} BDT</td></tr>@endif
            </table>
        </div>
        @endif

        @if($layout && $allSeats && $allSeats->count() > 0)
        <div class="layout-section">
            <h3>{{ $layout->name }} · {{ $layout->total_seats }} seats</h3>

            @php
                $decks = $allSeats->groupBy('deck');
                $styleMap = [
                    'regular' => '', 'vip' => 'seat-vip',
                    'female_reserved' => 'seat-female', 'disabled_reserved' => 'seat-disabled',
                ];
            @endphp

            @foreach($decks as $deck => $deckSeats)
                @if($decks->count() > 1)
                <p style="text-align:center;font-size:6px;font-weight:bold;color:#888;margin:2px 0;">— {{ $deck === 'lower' ? 'LOWER DECK' : 'UPPER DECK' }} —</p>
                @endif

                @php
                    $rows = $deckSeats->groupBy('row_number');
                    $maxRow = $rows->keys()->max();
                    $minRow = $rows->keys()->min();
                    $cols = $deckSeats->groupBy('column_number');
                    $maxCol = $cols->keys()->max();
                    $midCol = (int) floor(($maxCol + 1) / 2);
                @endphp

                <div class="bus-frame">
                    <div class="bus-front"><span>⟵ FRONT ⟶</span></div>

                    @php
                        $colGroups = $cols->sortKeys();
                        $half = (int) ceil($colGroups->count() / 2);
                        $leftKeys = $colGroups->keys()->slice(0, $half);
                        $rightKeys = $colGroups->keys()->slice($half);
                        $allRowNums = range($minRow, $maxRow);
                    @endphp

                    <table class="seat-table">
                        @php $firstLeft = true; @endphp
                        @foreach($leftKeys as $ck)
                        <tr>
                            @if($firstLeft)
                            <td class="driver" rowspan="{{ count($leftKeys) }}">
                                {!! $wheelSvg !!}
                                <span class="sl">DRIVER</span>
                            </td>
                            @php $firstLeft = false; @endphp
                            @endif
                            @foreach($allRowNums as $rn)
                                @php $seat = $rows->get($rn)?->firstWhere('column_number', $ck); @endphp
                                @if($seat)
                                    @php
                                        $cls = $styleMap[$seat->seat_type] ?? '';
                                        if (in_array($seat->id, $ticketSeatIds)) $cls = 'seat-ticket';
                                        if (in_array($seat->id, $bookedSeatIds) && !in_array($seat->id, $ticketSeatIds)) $cls = 'seat-female';
                                        if (!$seat->is_active) $cls .= ' seat-inactive';
                                    @endphp
                                    <td class="{{ $cls ?: '' }}">
                                        {!! $chairSvg !!}
                                        <span class="sl">{{ $seat->seat_label }}</span>
                                    </td>
                                @else
                                    <td class="seat-empty"></td>
                                @endif
                            @endforeach
                        </tr>
                        @endforeach
                        <tr><td class="aisle" colspan="{{ 1 + count($allRowNums) }}" style="width:auto;font-size:6px;padding:2px 0;letter-spacing:3px;">⏐ AISLE ⏐</td></tr>
                        @foreach($rightKeys as $ck)
                        <tr>
                            <td style="border:none;background:transparent;width:26px;"></td>
                            @foreach($allRowNums as $rn)
                                @php $seat = $rows->get($rn)?->firstWhere('column_number', $ck); @endphp
                                @if($seat)
                                    @php
                                        $cls = $styleMap[$seat->seat_type] ?? '';
                                        if (in_array($seat->id, $ticketSeatIds)) $cls = 'seat-ticket';
                                        if (in_array($seat->id, $bookedSeatIds) && !in_array($seat->id, $ticketSeatIds)) $cls = 'seat-female';
                                        if (!$seat->is_active) $cls .= ' seat-inactive';
                                    @endphp
                                    <td class="{{ $cls ?: '' }}">
                                        {!! $chairSvg !!}
                                        <span class="sl">{{ $seat->seat_label }}</span>
                                    </td>
                                @else
                                    <td class="seat-empty"></td>
                                @endif
                            @endforeach
                        </tr>
                        @endforeach
                    </table>
                </div>
            @endforeach

            <div class="legend">
                <span><span class="sw" style="background:#dbeafe;border-color:#93c5fd;"></span> Regular</span>
                <span><span class="sw" style="background:#fef3c7;border-color:#fcd34d;"></span> VIP</span>
                <span><span class="sw" style="background:#d1fae5;border-color:#6ee7b7;"></span> Female</span>
                <span><span class="sw" style="background:#f3e8ff;border-color:#c4b5fd;"></span> Disabled</span>
                <span><span class="sw" style="background:#bfdbfe;border-color:#2563eb;border-width:2px;"></span> Your Seat</span>
                <span><span class="sw" style="background:#fef3c7;border-color:#fcd34d;"></span> Driver</span>
            </div>
        </div>
        @endif

        <div class="footer">
            <p>{{ $ticket->booking?->company?->name ?? 'BusTicket' }} · {{ $ticket->ticket_number }} · {{ $ticket->issue_date->format('d M Y h:i A') }}</p>
        </div>
    </div>
</body>
</html>
