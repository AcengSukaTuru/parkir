<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Ticket {{ $transaction->vehicle_plate }}</title>
  <style>
    body { font-family: DejaVu Sans, Arial, sans-serif; }
    .container { width: 100%; padding: 20px; text-align: center; }
    .header { font-weight: bold; }
    .title { font-size: 24px; font-weight:700; margin: 20px 0; }
    .muted { color: #666; font-size: 12px; }
    .big { font-size: 18px; font-weight:700; }
    .ticket-info { margin-top: 20px; text-align: left; display: inline-block; }
    .center { text-align: center; }
    .notice { margin-top: 30px; font-size: 11px; color: #333; }
  </style>
</head>
<body>
  <div class="container">
    <div class="header">SIJA PARKING</div>
    <div class="muted">Jl. Raya Karadenan No.7, Karadenan,<br> Kec. Cibinong, Kabupaten Bogor, Jawa Barat 16111</div>

    <div class="title">TIKET PARKIR</div>

    <div class="big">{{ $locationName }}</div>
    <div class="big">{{ $transaction->vehicle_type }}</div>
    <div class="big" style="margin-top:8px;">
      <i class="fas fa-{{ (str_contains(strtolower($transaction->vehicle_type ?? ''),'motor') ? 'motorcycle' : (str_contains(strtolower($transaction->vehicle_type ?? ''),'car') ? 'car' : 'truck')) }}"></i>
    </div>

    <div class="ticket-info">
      <p>No Tiket : <strong>{{ $transaction->vehicle_plate }}</strong></p>
      <p>Tanggal : <strong>{{ \Carbon\Carbon::parse($transaction->created_at ?? $transaction->entry_time)->format('Y-m-d H:i:s') }}</strong></p>
    </div>

    <div class="notice">JANGAN MENINGGALKAN TIKET DAN BARANG BERHARGA DI DALAM KENDARAAN</div>
  </div>
</body>
</html>