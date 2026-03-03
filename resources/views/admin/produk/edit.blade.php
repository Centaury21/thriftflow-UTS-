@extends('layouts.app')

@section('content')
    <div class="row mt-4">
        <div class="col-md-8 mx-auto">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Edit Data Baju: {{ $produk->nama_produk }}</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('produk.update', $produk->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Produk</label>
                            <input type="text" name="nama_produk" class="form-control" value="{{ $produk->nama_produk }}"
                                required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Merek</label>
                                <input type="text" name="merek" class="form-control" value="{{ $produk->merek }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Ukuran</label>
                                <select name="ukuran" class="form-select" required>
                                    <option value="S" {{ $produk->ukuran == 'S' ? 'selected' : '' }}>S</option>
                                    <option value="M" {{ $produk->ukuran == 'M' ? 'selected' : '' }}>M</option>
                                    <option value="L" {{ $produk->ukuran == 'L' ? 'selected' : '' }}>L</option>
                                    <option value="XL" {{ $produk->ukuran == 'XL' ? 'selected' : '' }}>XL</option>
                                    <option value="Oversize" {{ $produk->ukuran == 'Oversize' ? 'selected' : '' }}>Oversize
                                    </option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Harga Jual (Rp)</label>
                            <input type="number" name="harga" class="form-control" value="{{ $produk->harga }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Deskripsi</label>
                            <textarea name="deskripsi" class="form-control" rows="3" required>{{ $produk->deskripsi }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Foto Produk (Opsional)</label>
                            @if ($produk->foto)
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $produk->foto) }}" width="100"
                                        class="img-thumbnail d-block">
                                    <small class="text-muted">Foto saat ini</small>
                                </div>
                            @endif
                            <input type="file" name="foto" class="form-control" accept="image/*">
                        </div>

                        <hr>
                        <button type="submit" class="btn btn-primary w-100 mb-2">Simpan Perubahan</button>
                        <a href="{{ route('produk.index') }}" class="btn btn-secondary w-100">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
