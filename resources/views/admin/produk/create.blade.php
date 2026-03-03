@extends('layouts.app')

@section('content')
    <div class="row mt-4">
        <div class="col-md-8 mx-auto">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Baju Trift</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('produk.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Produk</label>
                            <input type="text" name="nama_produk" class="form-control"
                                placeholder="Contoh: Crewneck Dickies Hitam" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Merek</label>
                                <input type="text" name="merek" class="form-control"
                                    placeholder="Contoh: Dickies, Uniqlo">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Ukuran</label>
                                <select name="ukuran" class="form-select" required>
                                    <option value="" disabled selected>Pilih Ukuran...</option>
                                    <option value="S">S</option>
                                    <option value="M">M</option>
                                    <option value="L">L</option>
                                    <option value="XL">XL</option>
                                    <option value="Oversize">Oversize</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Harga Jual (Rp)</label>
                            <input type="number" name="harga" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Deskripsi & Kondisi</label>
                            <textarea name="deskripsi" class="form-control" rows="3" required></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Upload Foto Baju</label>
                            <input type="file" name="foto" class="form-control" accept="image/*">
                            <small class="text-muted">*Format jpg/png.</small>
                        </div>

                        <hr>
                        <button type="submit" class="btn btn-success w-100 mb-2">Simpan Data Baju</button>
                        <a href="{{ route('katalog.index') }}" class="btn btn-secondary w-100">Batal / Kembali</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
