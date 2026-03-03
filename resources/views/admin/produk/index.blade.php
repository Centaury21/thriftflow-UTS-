@extends('layouts.app')

@section('content')
    <div class="mb-4 pb-2 border-bottom">
        <h2 class="fw-bold">Manajemen Katalog Thrift</h2>
    </div>

    <a href="{{ route('produk.create') }}" class="btn btn-sm btn-outline-dark mb-3">+ Tambah Produk Baru</a>

    @if (session('success'))
        <div class="alert alert-secondary py-2" role="alert">
            {{ session('success') }}
        </div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered align-middle" style="color: #333;">
            <thead class="text-center" style="background-color: #f8f9fa;">
                <tr>
                    <th>No</th>
                    <th>Foto</th>
                    <th>Nama Produk</th>
                    <th>Ukuran</th>
                    <th>Harga</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($produks as $key => $p)
                    <tr>
                        <td class="text-center">{{ $key + 1 }}</td>
                        <td class="text-center">
                            @if ($p->foto)
                                <img src="{{ asset('storage/' . $p->foto) }}" alt="Foto" width="50"
                                    style="border: 1px solid #ccc; padding: 2px;">
                            @else
                                <small class="text-muted">No Image</small>
                            @endif
                        </td>
                        <td>
                            <div class="fw-bold">{{ $p->nama_produk }}</div>
                            <small class="text-muted">{{ $p->merek }}</small>
                        </td>
                        <td class="text-center">{{ $p->ukuran }}</td>
                        <td>Rp {{ number_format($p->harga) }}</td>
                        <td class="text-center">
                            @if ($p->status == 'ready')
                                <small>[READY]</small>
                            @elseif($p->status == 'booked')
                                <small>[BOOKED]</small>
                            @else
                                <small style="color: #999;">[SOLD]</small>
                            @endif
                        </td>
                        <td class="text-center">
                            <a href="{{ route('produk.show', $p->id) }}" class="btn btn-sm btn-outline-dark py-0">
                                Detail
                            </a>
                            <a href="{{ route('produk.edit', $p->id) }}" class="btn btn-sm btn-outline-dark py-0">
                                Edit
                            </a>

                            @if ($p->status == 'ready')
                                <form action="{{ route('booking.store') }}" method="POST" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="produk_id" value="{{ $p->id }}">
                                    <input type="hidden" name="total_harga" value="{{ $p->harga }}">
                                    <button type="submit" class="btn btn-sm btn-dark py-0">Jual</button>
                                </form>
                            @else
                                <button class="btn btn-sm btn-light py-0 border text-muted" disabled>Sold</button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4 small">Data produk belum diinput.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
