@extends('layouts.app')

@section('content')
    <div class="mb-4 pb-2 border-bottom">
        <h4 class="fw-bold">Laporan Pendapatan</h4>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered align-middle small" style="color: #333;">
            <thead class="text-center" style="background-color: #f8f9fa;">
                <tr>
                    <th>ID Transaksi</th>
                    <th>Tanggal Jual</th>
                    <th>Nama Barang</th>
                    <th>Harga Terjual</th>
                </tr>
            </thead>
            <tbody>
                @forelse($laporan as $lap)
                    <tr>
                        <td class="text-center fw-bold">{{ $lap->id_booking }}</td>
                        <td class="text-center">{{ $lap->created_at->format('d/m/Y') }}</td>
                        <td>{{ $lap->produk->nama_produk ?? 'Barang Dihapus' }}</td>
                        <td>Rp {{ number_format($lap->total_bayar) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4 small">Data penjualan belum tersedia.</td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot style="border-top: 2px solid #333;">
                <tr class="fw-bold">
                    <td colspan="3" class="text-end">Total Pendapatan Akhir:</td>
                    <td>Rp {{ number_format($total_pendapatan) }}</td>
                </tr>
            </tfoot>
        </table>
    </div>
@endsection
