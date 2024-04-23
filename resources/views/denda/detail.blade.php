@extends('layout.master')
@section('content-breadcrumb')
    <li class="breadcrumb-item" aria-current="page">Transaksi</li>
    <li class="breadcrumb-item" aria-current="page">Peminjaman Buku</li>
    <li class="breadcrumb-item active" aria-current="page">Detail Approval Page</li>
@endsection
@section('content')
    <!-- Page Content  -->
    <!-- Page Content  -->
    <div id="content-page" class="content-page">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <div class="iq-card">
                        <div class="iq-card-body p-0">
                            <div class="iq-edit-list">
                                <ul class="iq-edit-profile d-flex nav nav-pills">
                                    <li class="col-md-6 p-0">
                                        <a class="nav-link active" data-toggle="pill" href="#buku-information">
                                            Detail Buku & User
                                        </a>
                                    </li>
                                    <li class="col-md-6 p-0">
                                        <a class="nav-link" data-toggle="pill" href="#approval-peminjaman">
                                            Detail Peminjaman & Denda
                                        </a>
                                    </li>

                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12">
                    <div class="iq-edit-list-data">
                        <div class="tab-content">
                            <div class="tab-pane fade active show" id="buku-information" role="tabpanel">
                                <div class="row">
                                    <div class="col-lg-3">
                                        <div class="iq-card">
                                            <div class="iq-card-header d-flex justify-content-between">
                                                <div class="iq-header-title">
                                                    <h4 class="card-title">Buku</h4>
                                                </div>
                                            </div>
                                            <div class="iq-card-body d-flex justify-content-center align-items-center">
                                                <img class="profile-pic"
                                                    style="max-width: 200%; object-fit: cover; width: 200px; height: 330px; border-radius: 10px;"
                                                    src="{{ asset('storage/' . $denda->peminjaman->buku->cover) }}"
                                                    alt="profile-pic">
                                                    
                                            </div>
                                            <hr class="mt-2">
                                            <div class="col-sm-12 col-md-12 pb-4">
                                                <div class="mt-2 text-center">
                                                        <div class="stars-outer-ulasan">
                                                            <div class="stars-inner-ulasan" style="width: {{ $averageRating / 5 * 100 }}%;"></div>
                                                          </div>
                                                </div>
                                                <div class="mt-0 text-center">
                                                    <span class="number-rating-ulasan">{{ $averageRating ?? 0 }} dari 5 bintang</span>
                                                </div>
                                                <div class="mt-0 text-center">
                                                    <span class="number-rating-ulasan">({{ $ratingCount }} ulasan)</span>
                                                </div>
                                            </div>
                                            

                                        </div>
                                    </div>
                                    <div class="col-lg-9">
                                        <div class="iq-card">
                                            <div class="iq-card-header d-flex flex-wrap justify-content-between align-items-center"
                                                style="padding-left: 5px; padding-right: 5px">
                                                <div class="col-12 col-md-auto text-center text-md-left mb-3 mb-md-0">
                                                    <h4 class="card-title ml-0 mb-0">Informasi Buku & Peminjam</h4>
                                                </div>

                                            </div>

                                            <div class="tab-content">
                                                <div class="tab-pane fade active show" id="informasi-informasi"
                                                    role="tabpanel">
                                                    <div class="iq-card-body">
                                                        <div class="new-user-info">
                                                            <div class="row">
                                                                <div class="form-group col-md-12">
                                                                    <label for="fname">Judul Buku:</label>
                                                                    <input type="text" class="form-control"
                                                                        id="nama_lengkap" name="namaLengkap"
                                                                        placeholder="Judul Buku"
                                                                        value="{{ $denda->peminjaman->buku->judul }}"
                                                                        disabled>
                                                                </div>
                                                                <div class="form-group col-md-6">
                                                                    <label for="fname">Jumlah Buku Yang Dipinjam:</label>
                                                                    <input type="text" class="form-control"
                                                                        id="nama_lengkap" name="namaLengkap"
                                                                        placeholder="Jumlah Buku"
                                                                        value="{{ $denda->peminjaman->jumlah_buku }}"
                                                                        disabled>
                                                                </div>
                                                                <div class="form-group col-md-6">
                                                                    <label for="fname">Jumlah Halaman:</label>
                                                                    <input type="text" class="form-control"
                                                                        id="nama_lengkap" name="namaLengkap"
                                                                        placeholder="Jumlah Halaman"
                                                                        value="{{ $denda->peminjaman->buku->jumlah_halaman }}" disabled>
                                                                </div>
                                                            </div>
                                                            <h5 class="mb-3">Infromasi Peminjam</h5>
                                                            <div class="row">
                                                                <div class="form-group col-md-6">
                                                                    <label for="fname">Nama Lengkap:</label>
                                                                    <input type="text" class="form-control"
                                                                        id="nama_lengkap" name="namaLengkap"
                                                                        placeholder="Nama Lengkap"
                                                                        value="{{ $denda->user->nama_lengkap }}" disabled>
                                                                </div>
                                                                <div class="form-group col-md-6">
                                                                    <label for="fname">Username:</label>
                                                                    <input type="text" class="form-control"
                                                                        id="nama_lengkap" name="namaLengkap"
                                                                        placeholder="Username"
                                                                        value="{{ $denda->user->username }}" disabled>
                                                                </div>
                                                                <div class="form-group col-md-6">
                                                                    <label for="mobno">Nomor Telepon:</label>
                                                                    <input type="text" class="form-control"
                                                                        id="no_telepon" name="noTelepon"
                                                                        placeholder="Nomor Telepon"
                                                                        value="{{ $denda->user->no_telepon }}" disabled>
                                                                </div>
                                                                <div class="form-group col-md-6">
                                                                    <label for="altconno">Alamat Email:</label>
                                                                    <input type="email" class="form-control"
                                                                        id="email" name="alamatEmail"
                                                                        placeholder="Alamat Email"
                                                                        value="{{ $denda->user->email }}" disabled>
                                                                </div>
                                                                <div class="form-group col-md-12">
                                                                    <label for="cname">Alamat Rumah:</label>
                                                                    <textarea class="form-control" id="alamat" rows="3" placeholder="Alamat Rumah" name="alamatRumah"
                                                                        disabled>{{ $denda->user->alamat }}</textarea>
                                                                </div>
                                                            </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <div class="tab-pane fade" id="approval-peminjaman" role="tabpanel">
                                <div class="iq-card">
                                    <div class="iq-card-header d-flex justify-content-between">
                                        <div class="iq-header-title">
                                            <h4 class="card-title">Detail Peminjaman & Denda</h4>
                                        </div>
                                    </div>
                                    <div class="iq-card-body">
                                        <form action="{{ route('denda.detail_approval.approval_denda', $denda->id) }}"
                                            method="POST" enctype="multipart/form-data">
                                            @csrf
                                            @method('PUT')
                                            <div class="row">
                                                <div class="form-group col-md-6">
                                                    <label for="cpass">Kode Peminjaman:</label>
                                                    <input type="text" class="form-control" id="namaUser"
                                                        value="{{ $denda->peminjaman->kode_peminjaman }}" disabled>
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label for="cpass">Tanggal Peminjaman:</label>
                                                    <input type="date" class="form-control" id="namaUser"
                                                        value="{{ $denda->peminjaman->tanggal_peminjaman }}" disabled>
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label for="cpass">Tanggal Pengembalian:</label>
                                                    <input type="date" class="form-control" id="namaUser"
                                                        value="{{ $denda->peminjaman->tanggal_pengembalian }}" disabled>
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label for="cpass">Status Peminjaman:</label>
                                                    @php
                                                        $statusnya = '';
                                                        if ($denda->peminjaman->status_peminjaman == 'fine') {
                                                            $statusnya = 'Denda';
                                                        } elseif ($denda->peminjaman->status_peminjaman == 'returned') {
                                                            $statusnya = 'Dikembalikan';
                                                        } else {
                                                            $statusnya = 'Unknown';
                                                        }
                                                    @endphp
                                                    <input type="text" class="form-control" id="namaUser"
                                                        value="{{ $statusnya }}" disabled>
                                                </div>
                                            </div>
                                            <h5 class="mb-3">Infromasi Denda</h5>
                                            <div class="row">
                                                <div class="form-group col-md-6">
                                                    <label for="cpass">Kategori Denda:</label>
                                                    @php
                                                        $kategoriDenda = '';
                                                        if ($denda->kategori_denda == 'buku_rusak') {
                                                            $kategoriDenda = 'Buku Rusak';
                                                        } elseif ($denda->kategori_denda == 'buku_hilang') {
                                                            $kategoriDenda = 'Buku Hilang';
                                                        } elseif ($denda->kategori_denda == 'telat_pengembalian') {
                                                            $kategoriDenda = 'Telat Mengembalikan Buku';
                                                        } else {
                                                            $kategoriDenda = 'Unknown';
                                                        }
                                                    @endphp
                                                    <input type="text" class="form-control" id="kategoriDenda"
                                                        value="{{ $kategoriDenda }}" disabled>
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label for="cpass">Tanggal Denda Dibuat:</label>
                                                    <input type="datetime" class="form-control" name="tanggalDenda"
                                                        value="{{ $denda->created_at }}" disabled>
                                                </div>
                                                <div class="form-group col-md-12">
                                                    <label for="cpass">Status Denda:</label>
                                                    @php
                                                        $statusdnya = '';
                                                        if ($denda->status_denda == 'belum_lunas') {
                                                            $statusdnya = 'Belum Lunas';
                                                        } elseif ($denda->status_denda == 'lunas') {
                                                            $statusdnya = 'Lunas';
                                                        } else {
                                                            $statusdnya = 'Unknown';
                                                        }
                                                    @endphp
                                                    <input type="text" class="form-control" name="statusDenda" style="{{$denda->status_denda == 'belum_lunas' ? 'color: red; font-weight: bolder;' : 'color: green; font-weight: bolder;'}}"
                                                        value="{{ $statusdnya }}" disabled>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="form-group col-md-6">
                                                    <label for="cpass">Total Denda:</label>
                                                    <input type="number" class="form-control" id="totalDenda"
                                                        value="{{ $denda->total_denda }}" disabled style="color: red; font-weight: bolder">
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label for="cpass">Jumlah Yang Telah Dibayar:</label>
                                                    <input type="number" class="form-control" name="jumlahDibayar" max="{{$denda->total_denda}}"
                                                        value="{{ $denda->jumlah_dibayar }}" required>
                                                </div>
                                            </div>
                                            <button type="submit" class="btn btn-primary mr-2">Submit</button>
                                            <a href="{{ route('denda') }}"><button type="button"
                                                    class="btn iq-bg-danger">Cancel</button></a>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Page Content - END -->

    
@endsection
