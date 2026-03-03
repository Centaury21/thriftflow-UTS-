@extends('layouts.app')

@section('content')
    <div class="row mt-4">
        <div class="col-md-6 mx-auto">
            <div class="card border-1 shadow-none">
                <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold">Detail Produk</h5>
                    <a href="{{ route('produk.index') }}" class="btn btn-sm btn-outline-dark"> Kembali </a>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        @if ($produk->foto)
                            <img src="{{ asset('storage/' . $produk->foto) }}" class="img-thumbnail border-1 shadow-none"
                                style="max-height: 250px;">
                        @else
                            <div class="py-5 border text-muted small">Gambar tidak tersedia</div>
                        @endif
                    </div>

                    <table class="table table-sm border-top">
                        <tr>
                            <th width="150" class="text-muted small">NAMA PRODUK</th>
                            <td>: {{ $produk->nama_produk }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted small">MEREK</th>
                            <td>: {{ $produk->merek ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted small">UKURAN</th>
                            <td>: {{ $produk->ukuran }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted small">HARGA</th>
                            <td>: <strong>Rp {{ number_format($produk->harga) }}</strong></td>
                        </tr>
                        <tr>
                            <th class="text-muted small">STATUS</th>
                            <td>:
                                @if ($produk->status == 'ready')
                                    <span>[READY]</span>
                                @elseif($produk->status == 'booked')
                                    <span>[BOOKED]</span>
                                @else
                                    <span class="text-muted">[SOLD]</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th class="text-muted small">DESKRIPSI</th>
                            <td>: {{ $produk->deskripsi }}</td>
                        </tr>
                    </table>
                </div>
                <div class="card-footer bg-white border-top-0">
                    <a href="{{ route('produk.edit', $produk->id) }}" class="btn btn-sm btn-dark w-100">Edit Data</a>
                </div>
            </div>
        </div>
    </div>
@endsection
