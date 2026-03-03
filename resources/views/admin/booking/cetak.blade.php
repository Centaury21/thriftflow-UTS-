<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Cetak Bukti Booking</title>
    <style>
        body {
            font-family: monospace;
            width: 300px;
            margin: 0 auto;
            padding: 20px;
        }

        .center {
            text-align: center;
        }

        hr {
            border-top: 1px dashed #000;
        }
    </style>
</head>

<body>

    <div class="center">
        <h3>THRIFTFLOW</h3>
        <p>Bukti Transaksi / Booking</p>
    </div>
    <hr>
    <p>Kode : {{ $booking->kode_booking }}</p>
    <p>Tgl : {{ $booking->created_at->format('d/m/Y H:i') }}</p>
    <p>Admin: {{ $booking->anggota->name ?? 'Admin' }}</p>
    <hr>
    <p>Barang: {{ $booking->produk->nama_baju }}</p>
    <p>Harga : Rp {{ number_format($booking->total_bayar) }}</p>
    <hr>
    <div class="center">
        <p>*** LUNAS ***</p>
        <p>Terima kasih sudah berbelanja!</p>
    </div>

    <script>
        window.print();
        window.onafterprint = function() {
            window.location.href = "{{ route('booking.index') }}";
        };
    </script>

</body>

</html>
