@extends('layouts.app')

@section('content')
    <div class="mb-4 pb-2 border-bottom">
        <h2 class="h4 fw-bold">Daftar Pesanan (Global Booking)</h2>
    </div>

    @if (session('success'))
        <div class="alert alert-secondary py-2 small" role="alert">
            {{ session('success') }}
        </div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered align-middle small" style="color: #333;">
            <thead class="text-center" style="background-color: #f8f9fa;">
                <tr>
                    <th>No</th>
                    <th>ID Transaksi</th>
                    <th>Tanggal</th>
                    <th>Nama Barang</th>
                    <th>Total Harga</th>
                    <th>Status</th>
                    <th>Aksi Modifikasi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings as $key => $b)
                    <tr>
                        <td class="text-center">{{ $key + 1 }}</td>
                        <td class="fw-bold text-center">{{ $b->id_booking }}</td>
                        <td>{{ $b->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $b->produk->nama_produk ?? 'Barang sudah dihapus' }}</td>
                        <td>Rp {{ number_format($b->total_bayar) }}</td>
                        <td class="text-center">
                            <small>[{{ strtoupper($b->status_pesanan) }}]</small>
                        </td>
                        <td class="text-center">
                            <a href="{{ route('booking.cetak', $b->id) }}" class="btn btn-sm btn-outline-dark py-0"
                                target="_blank">
                                Cetak
                            </a>

                            <form action="{{ route('booking.hapus', $b->id) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Yakin mau batalin transaksi ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-secondary py-0">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Belum ada transaksi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
