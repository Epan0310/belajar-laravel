@extends('layouts.master')

@section('content')
    <!-- Header Halaman -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800 font-weight-bold">Dashboard Toko Enjoy</h1>
            <p class="mb-0 text-muted small">Ringkasan inventaris produk dan kategori secara real-time.</p>
        </div>
        <div class="mt-3 mt-sm-0">
            <a href="/products/create" class="btn btn-primary btn-sm shadow-sm">
                <i class="fas fa-plus fa-sm text-white-50 mr-1"></i> Tambah Produk Baru
            </a>
            <a href="/kategori/create" class="btn btn-outline-primary btn-sm ml-1">
                <i class="fas fa-folder-plus fa-sm mr-1"></i> Tambah Kategori
            </a>
        </div>
    </div>

    <!-- Baris Kartu Statistik (4 Kolom) -->
    <div class="row">
        <!-- Total Produk -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow-sm h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Produk
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $total_produk }} Item</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-box fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Kategori -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow-sm h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Kategori Produk
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $total_kategori }} Kategori</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-tags fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Stok Tersedia -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow-sm h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Total Stok Gudang
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ number_format($total_stok, 0, ',', '.') }} Unit
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-cubes fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Estimasi Nilai Inventaris -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow-sm h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Nilai Aset Barang
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Rp
                                {{ number_format($nilai_aset, 0, ',', '.') }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-wallet fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Baris Konten Utama: Tabel Produk Terbaru & Peringatan Stok -->
    <div class="row">
        <!-- Tabel 5 Produk Terbaru -->
        <div class="col-lg-8 mb-4">
            <div class="card shadow-sm">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between bg-white">
                    <h6 class="m-0 font-weight-bold text-primary">Produk Terbaru Ditambahkan</h6>
                    <a href="/products" class="small font-weight-bold text-primary">Lihat Semua &rarr;</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="bg-light text-gray-700 small text-uppercase">
                                <tr>
                                    <th class="border-top-0 pl-4">Kode</th>
                                    <th class="border-top-0">Nama Produk</th>
                                    <th class="border-top-0">Kategori</th>
                                    <th class="border-top-0">Harga</th>
                                    <th class="border-top-0 text-center">Stok</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($produk_terbaru as $item)
                                    <tr>
                                        <td class="pl-4 font-weight-bold text-muted small">{{ $item->kode_produk }}</td>
                                        <td class="font-weight-bold text-gray-800">{{ $item->nama_produk }}</td>
                                        <td>
                                            <span class="badge badge-light border text-dark px-2 py-1">
                                                {{ $item->nama_kategori }}
                                            </span>
                                        </td>
                                        <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                                        <td class="text-center">
                                            @if ($item->stok <= 10)
                                                <span class="badge badge-danger">{{ $item->stok }}</span>
                                            @else
                                                <span class="badge badge-success">{{ $item->stok }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">Belum ada data produk.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Panel Monitoring Stok Menipis & Info Toko -->
        <div class="col-lg-4 mb-4">
            <div class="card shadow-sm mb-4">
                <div class="card-header py-3 bg-white">
                    <h6 class="m-0 font-weight-bold text-danger">
                        <i class="fas fa-exclamation-triangle mr-1"></i> Perlu Restock (Stok &le; 10)
                    </h6>
                </div>
                <div class="card-body">
                    @forelse ($stok_menipis as $item)
                        <div class="d-flex justify-content-between align-items-center pb-2 mb-2 border-bottom">
                            <div>
                                <div class="font-weight-bold text-gray-800 small">{{ $item->nama_produk }}</div>
                                <div class="text-muted" style="font-size: 12px;">Kode: {{ $item->kode_produk }}</div>
                            </div>
                            <div class="text-right">
                                <span class="badge badge-warning text-dark mr-1">Sisa {{ $item->stok }}</span>
                                <a href="/products/{{ $item->id_produk }}/edit" class="btn btn-sm btn-light border py-0 px-2"
                                    title="Update Stok">
                                    <i class="fas fa-edit fa-xs"></i>
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-3 text-muted small">
                            <i class="fas fa-check-circle text-success fa-lg mb-2 d-block"></i>
                            Semua stok produk dalam kondisi aman.
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Info Singkat Toko -->
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="small text-uppercase font-weight-bold text-muted mb-2">Informasi Operasional</div>
                    <div class="font-weight-bold text-gray-800">Toko Enjoy</div>
                    <div class="text-muted small mb-2">Jl. Raya No. 123 &bull; Toko Online</div>
                    <hr class="my-2">
                    <div class="d-flex justify-content-between small">
                        <span class="text-muted">Status Sistem</span>
                        <span class="text-success font-weight-bold">&bull; Online</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection