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
                                            Detail Buku
                                        </a>
                                    </li>
                                    <li class="col-md-6 p-0">
                                        <a class="nav-link" data-toggle="pill" href="#approval-peminjaman">
                                            Detail Peminjaman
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
                                                    <h4 class="card-title">Detail Buku</h4>
                                                </div>
                                            </div>
                                            <div class="iq-card-body d-flex justify-content-center align-items-center">
                                                <img class="profile-pic"
                                                    style="max-width: 200%; object-fit: cover; width: 200px; height: 330px; border-radius: 10px;"
                                                    src="{{ asset('storage/' . $peminjaman->buku->cover) }}"
                                                    alt="profile-pic">
                                            </div>
                                            <hr class="mt-0">
                                            <div class="col-sm-12 col-md-12 pb-2">
                                                <div class="mt-2 text-center">
                                                        <div class="stars-outer-ulasan">
                                                            <div class="stars-inner-ulasan" style="width: {{ $averageRating / 5 * 100 }}%;"></div>
                                                          </div>
                                                </div>
                                                <div class="mt-0 text-center">
                                                    <span class="number-rating-ulasan">{{ $averageRating ?? 0}} dari 5 bintang</span>
                                                </div>
                                                <div class="mt-0 text-center">
                                                    <span class="number-rating-ulasan">({{ $ratingCount }} ulasan)</span>
                                                </div>
                                            </div>
                                            <hr class="mt-2">
                                            <div class="col-sm-12 col-md-12 pb-2">
                                                <div class="mt-2 text-center">
                                                    <h6>Judul Buku</h6>
                                                    <p>{{ $peminjaman->buku->judul }}</p>
                                                </div>
                                                <div class="mt-2 text-center">
                                                    <h6>Penulis Buku</h6>
                                                    <p>{{ $peminjaman->buku->penulis }}</p>
                                                </div>
                                                <div class="mt-2 text-center">
                                                    <h6>Penerbit Buku</h6>
                                                    <p>{{ $peminjaman->buku->penerbit }}</p>
                                                </div>
                                                <div class="mt-2 text-center">
                                                    <h6>Jumlah Halaman</h6>
                                                    <p>{{ $peminjaman->buku->jumlah_halaman }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-9">
                                        <div class="iq-card">
                                            <div class="iq-card-header d-flex flex-wrap justify-content-between align-items-center"
                                                style="padding-left: 5px; padding-right: 5px">
                                                <div class="col-12 col-md-auto text-center text-md-left mb-3 mb-md-0">
                                                    <h4 class="card-title ml-0 mb-0">Informasi Buku</h4>
                                                </div>
                                                <div class="col-12 col-md-auto mt-3 mt-md-0">
                                                    <ul
                                                        class="nav nav-pills profile-feed-items mb-0 justify-content-md-end">
                                                        <li class="nav-item">
                                                            <a class="nav-link active" data-toggle="pill"
                                                                href="#informasi-informasi">Informasi</a>
                                                        </li>

                                                    </ul>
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
                                                                    <input disabled type="text" class="form-control"
                                                                        id="judul_buku" name="judulBuku"
                                                                        value="{{ $peminjaman->buku->judul }}"
                                                                        placeholder="Judul Buku" required>
                                                                </div>
                                                                <div class="form-group col-md-6">
                                                                    <label for="altconno">Penulis Buku:</label>
                                                                    <input disabled type="text" class="form-control"
                                                                        id="penulis_buku" name="penulisBuku"
                                                                        value="{{ $peminjaman->buku->penulis }}"
                                                                        placeholder="Penulis Buku" required>
                                                                </div>
                                                                <div class="form-group col-md-6">
                                                                    <label for="mobno">Penerbit Buku:</label>
                                                                    <input disabled type="text" class="form-control"
                                                                        id="penerbit_buku" name="penerbitBuku"
                                                                        value="{{ $peminjaman->buku->penerbit }}"
                                                                        placeholder="Penerbit Buku" required>
                                                                </div>
                                                                <div class="form-group col-md-6">
                                                                    <label for="tahun_terbit">Tahun Terbit:</label>
                                                                    <input disabled type="number" class="form-control"
                                                                        id="tahun_terbit" name="tahunTerbit"
                                                                        placeholder="Tahun Terbit" min="1800"
                                                                        max="2099" step="1"
                                                                        value="{{ $peminjaman->buku->tahun_terbit }}"
                                                                        required>
                                                                </div>

                                                                <div class="form-group col-md-6">
                                                                    <label for="altconno">Jumlah Buku:</label>
                                                                    <input type="number" class="form-control"
                                                                        id="jumlah_buku" name="jumlahBuku"
                                                                        value="{{ $peminjaman->buku->stokBuku->jumlah_buku }}"
                                                                        placeholder="Jumlah Buku" required disabled>
                                                                </div>
                                                                <div class="form-group col-md-6">
                                                                    <label for="altconno">Harga Buku:</label>
                                                                    <input type="number" class="form-control"
                                                                        id="harga_buku" name="hargaBuku"
                                                                        value="{{ $peminjaman->buku->harga }}"
                                                                        placeholder="Harga Buku" required disabled>
                                                                </div>
                                                                <div class="form-group col-md-6">
                                                                    <label for="altconno">Kategori Buku:</label>
                                                                    <br>
                                                                    @foreach ($kategoriBuku as $item)
                                                                        <button type="button"
                                                                            class=" btn mb-1 btn-primary">{{ $item->kategoriBuku->nama_kategori }}</button>
                                                                    @endforeach
                                                                </div>
                                                                <div class="form-group col-md-12">
                                                                    <label for="cname">Deskripsi Buku:</label>
                                                                    <p>{{ $peminjaman->buku->deskripsi_buku }}</p>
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
                                            <h4 class="card-title">Detail Peminjaman</h4>
                                        </div>
                                    </div>
                                    <div class="iq-card-body">
                                        <form action="{{ route('transaksi.peminjaman.approval_request', $peminjaman->id) }}"
                                            method="POST" enctype="multipart/form-data">
                                            @csrf
                                            @method('PUT')
                                            <div class="form-group">
                                                <label for="cpass">Nama Peminjam:</label>
                                                <input type="text" class="form-control" id="namaUser"
                                                    value="{{ $peminjaman->user->nama_lengkap }}" disabled>
                                            </div>
                                            <div class="form-group">
                                                <label for="cpass">Tanggal Peminjaman:</label>
                                                <input type="date" class="form-control" id="tanggal_peminjaman"
                                                    value="{{ $peminjaman->tanggal_peminjaman }}" disabled>
                                            </div>
                                            <div class="form-group">
                                                <label for="npass">Tanggal Pengembalian:</label>
                                                <input type="date" class="form-control" id="tanggal_pengembalian"
                                                    value="{{ $peminjaman->tanggal_pengembalian }}" disabled>
                                            </div>
                                            <div class="form-group">
                                                <label for="vpass">Konfirmasi Status:</label>
                                                @php
                                                    $tanggal_peminjaman = new DateTime($peminjaman->tanggal_peminjaman);
                                                    $tanggal_pengembalian = new DateTime(
                                                        $peminjaman->tanggal_pengembalian,
                                                    );

                                                    $selisih = $tanggal_peminjaman->diff($tanggal_pengembalian);

                                                    $rentang_hari = $selisih->days;
                                                @endphp
                                                <a href="javascripe:void();" class="float-right">Rentang Waktu Peminjaman
                                                    : {{ $rentang_hari }}</a>
                                                <select class="form-control" id="status_peminjaman"
                                                    name="statusPeminjaman" required>
                                                    <option>Konfirmasi Permintaan</option>
                                                    <option value="allowed">Allowed</option>
                                                    <option value="rejected">Rejected</option>
                                                </select>
                                            </div>

                                            <div class="form-group" id="inialasanpenolakan" style=" display: none;">
                                                <label for="npass">Alasan Penolakan:</label>
                                                <textarea class="form-control" style="line-height: 2;" id="keterangan_lainnya" rows="3"
                                                    placeholder="Keterangan Lainnya / Alasan Penolakan" name="keteranganLainnya"></textarea>
                                            </div>
                                            <button type="submit" class="btn btn-primary mr-2">Submit</button>
                                            <a href="{{ route('transaksi.peminjaman') }}"><button type="button"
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

    <script>
        $(document).ready(function() {
            $('#inialasanpenolakan').hide();

            $('#status_peminjaman').change(function() {
                var selectedValue = $(this).val();
                if (selectedValue === 'rejected') {
                    $('#inialasanpenolakan').show().val(''); // Show and reset value
                } else {
                    $('#inialasanpenolakan').hide().val(''); // Hide and reset value
                }
            });
        });
    </script>
@endsection
