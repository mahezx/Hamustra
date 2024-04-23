@extends('layout.master')
@section('content-breadcrumb')
    <li class="breadcrumb-item" aria-current="page">Arsip</li>
    <li class="breadcrumb-item" aria-current="page">Data Peminjaman</li>
    <li class="breadcrumb-item active" aria-current="page">Detail Page</li>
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
                                                    src="{{ asset('storage/' . $peminjaman_detail->buku->cover) }}"
                                                    alt="profile-pic">
                                            </div>
                                            <hr class="mt-0">
                                            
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

                                            <hr class="mt-2">
                                            <div class="col-sm-12 col-md-12 pb-2">
                                                <div class="mt-2 text-center">
                                                    <h6>Judul Buku</h6>
                                                    <p>{{ $peminjaman_detail->buku->judul }}</p>
                                                </div>
                                                <div class="mt-2 text-center">
                                                    <h6>Penulis Buku</h6>
                                                    <p>{{ $peminjaman_detail->buku->penulis }}</p>
                                                </div>
                                                <div class="mt-2 text-center">
                                                    <h6>Penerbit Buku</h6>
                                                    <p>{{ $peminjaman_detail->buku->penerbit }}</p>
                                                </div>
                                                <div class="mt-2 text-center">
                                                    <h6>Jumlah Halaman</h6>
                                                    <p>{{ $peminjaman_detail->buku->jumlah_halaman }}</p>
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
                                                                        value="{{ $peminjaman_detail->buku->judul }}"
                                                                        placeholder="Judul Buku" required>
                                                                </div>
                                                                <div class="form-group col-md-6">
                                                                    <label for="altconno">Penulis Buku:</label>
                                                                    <input disabled type="text" class="form-control"
                                                                        id="penulis_buku" name="penulisBuku"
                                                                        value="{{ $peminjaman_detail->buku->penulis }}"
                                                                        placeholder="Penulis Buku" required>
                                                                </div>
                                                                <div class="form-group col-md-6">
                                                                    <label for="mobno">Penerbit Buku:</label>
                                                                    <input disabled type="text" class="form-control"
                                                                        id="penerbit_buku" name="penerbitBuku"
                                                                        value="{{ $peminjaman_detail->buku->penerbit }}"
                                                                        placeholder="Penerbit Buku" required>
                                                                </div>
                                                                <div class="form-group col-md-6">
                                                                    <label for="tahun_terbit">Tahun Terbit:</label>
                                                                    <input disabled type="number" class="form-control"
                                                                        id="tahun_terbit" name="tahunTerbit"
                                                                        placeholder="Tahun Terbit" min="1800"
                                                                        max="2099" step="1"
                                                                        value="{{ $peminjaman_detail->buku->tahun_terbit }}"
                                                                        required>
                                                                </div>

                                                                <div class="form-group col-md-6">
                                                                    <label for="altconno">Jumlah Buku:</label>
                                                                    <input type="number" class="form-control"
                                                                        id="jumlah_buku" name="jumlahBuku"
                                                                        value="{{ $peminjaman_detail->buku->stokBuku->jumlah_buku }}"
                                                                        placeholder="Jumlah Buku" required disabled>
                                                                </div>
                                                                <div class="form-group col-md-6">
                                                                    <label for="altconno">Harga Buku:</label>
                                                                    <input type="number" class="form-control"
                                                                        id="harga_buku" name="hargaBuku"
                                                                        value="{{ $peminjaman_detail->buku->harga }}"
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
                                                                    <p>{{ $peminjaman_detail->buku->deskripsi_buku }}</p>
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
                                            <h4 class="card-title">Detail Pengembalian</h4>
                                        </div>
                                    </div>
                                    <div class="iq-card-body">
                                        <form
                                            action="{{ route('transaksi.pengembalian.approval_pengembalian', $peminjaman_detail->id) }}"
                                            method="POST" enctype="multipart/form-data">
                                            @csrf
                                            @method('PUT')
                                            <div class="form-group">
                                                <label for="cpass">Nama Peminjam:</label>
                                                <input type="text" class="form-control" id="namaUser"
                                                    value="{{ $peminjaman_detail->user->nama_lengkap }}" disabled>
                                            </div>
                                            <div class="row">
                                                <div class="form-group col-md-6">
                                                    <label for="cpass">Tanggal Peminjaman:</label>
                                                    <input type="date" class="form-control" id="tanggal_peminjaman"
                                                        value="{{ $peminjaman_detail->tanggal_peminjaman }}" disabled>
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label for="npass">Tanggal Pengembalian:</label>
                                                    <input type="date" class="form-control" id="tanggal_pengembalian"
                                                        value="{{ $peminjaman_detail->tanggal_pengembalian }}" disabled>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label for="vpass">Status Peminjaman:</label>
                                                @php
                                                    $tanggal_peminjaman = new DateTime(
                                                        $peminjaman_detail->tanggal_peminjaman,
                                                    );
                                                    $tanggal_pengembalian = new DateTime(
                                                        $peminjaman_detail->tanggal_pengembalian,
                                                    );

                                                    $selisih = $tanggal_peminjaman->diff($tanggal_pengembalian);

                                                    $rentang_hari = $selisih->days;
                                                @endphp
                                                <a href="javascripe:void();" class="float-right">Rentang Waktu Peminjaman
                                                    : {{ $rentang_hari }}</a>
                                                @php
                                                    $statusNya = '';
                                                    if ($peminjaman_detail->status_peminjaman == 'returned') {
                                                        $statusNya = 'Returned';
                                                    } elseif ($peminjaman_detail->status_peminjaman == 'cancelled') {
                                                        $statusNya = 'Cancelled';
                                                    } elseif ($peminjaman_detail->status_peminjaman == 'rejected') {
                                                        $statusNya = 'Rejected';
                                                    }
                                                @endphp
                                                <input type="text" class="form-control" id="statusPeminjaman"
                                                    value="{{ $statusNya }}" disabled>
                                            </div>

                                            @if($peminjaman_detail->keterangan_lainnya != null)
                                                <div class="form-group" id="inialasanpenolakan">
                                                    <label for="npass">Alasan Penolakan / Cancel:</label>
                                                    <textarea class="form-control" style="line-height: 2;" id="keterangan_lainnya" rows="3"
                                                        placeholder="Keterangan Lainnya / Alasan Penolakan" name="keteranganLainnya" required>{{$peminjaman_detail->keterangan_lainnya}}</textarea>
                                                </div>
                                            @endif

                                            @if ($dendaPeminjaman)
                                                <hr>
                                                <h5 class="mb-3">Informasi Denda Peminjaman</h5>

                                                <div class="row">
                                                    <div class="form-group col-md-6">
                                                        <label for="cpass">Kategori Denda:</label>
                                                        @php
                                                            $kategoriDenda = '';
                                                            if ($dendaPeminjaman->kategori_denda == 'buku_rusak') {
                                                                $kategoriDenda = 'Buku Rusak';
                                                            } elseif (
                                                                $dendaPeminjaman->kategori_denda == 'buku_hilang'
                                                            ) {
                                                                $kategoriDenda = 'Buku Hilang';
                                                            } elseif (
                                                                $dendaPeminjaman->kategori_denda == 'telat_pengembalian'
                                                            ) {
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
                                                            value="{{ $dendaPeminjaman->created_at }}" disabled>
                                                    </div>
                                                    <div class="form-group col-md-12">
                                                        <label for="cpass">Status Denda:</label>
                                                        @php
                                                            $statusdnya = '';
                                                            if ($dendaPeminjaman->status_denda == 'belum_lunas') {
                                                                $statusdnya = 'Belum Lunas';
                                                            } elseif ($dendaPeminjaman->status_denda == 'lunas') {
                                                                $statusdnya = 'Lunas';
                                                            } else {
                                                                $statusdnya = 'Unknown';
                                                            }
                                                        @endphp
                                                        <input type="text" class="form-control" name="statusDenda"
                                                            style="{{ $dendaPeminjaman->status_denda == 'belum_lunas' ? 'color: red; font-weight: bolder;' : 'color: green; font-weight: bolder;' }}"
                                                            value="{{ $statusdnya }}" disabled>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="form-group col-md-6">
                                                        <label for="cpass">Total Denda:</label>
                                                        <input type="number" class="form-control" id="totalDenda"
                                                            value="{{ $dendaPeminjaman->total_denda }}" disabled
                                                            style="color: red; font-weight: bolder">
                                                    </div>
                                                    <div class="form-group col-md-6">
                                                        <label for="cpass">Jumlah Yang Telah Dibayar:</label>
                                                        <input type="number" class="form-control" name="jumlahDibayar"
                                                            max="{{ $dendaPeminjaman->total_denda }}"
                                                            value="{{ $dendaPeminjaman->jumlah_dibayar }}" required>
                                                    </div>
                                                </div>
                                            @endif

                                            @if ($ulasanUser)
                                                <hr>
                                                <h5 class="mb-3">Informasi Ulasan Peminjam</h5>
                                                {{-- ini ulasan --}}
                                                <div
                                                    class="iq-card iq-card-block iq-card-stretch "style="border: 1px solid #ddd;">
                                                    <div class="iq-card-body p-0">
                                                        <div class="user-post-data" style="padding: 1rem 0 1rem 0">
                                                            <div class="d-flex flex-wrap">
                                                                <div class="media-support-user-img mr-3">
                                                                    <img class="rounded-circle img-fluid"
                                                                        src="images/user/02.jpg" alt="">
                                                                </div>
                                                                <div class="media-support-info mt-2">
                                                                    <h5 class="mb-0"><a href="{{route('user.member.detail', $ulasanUser->user_id)}}"
                                                                            class="">{{$ulasanUser->user->nama_lengkap}} | {{$ulasanUser->user->username}}</a></h5>
                                                                    <p class="mb-0 text-primary">{{$ulasanUser->created_at->format('d/m/Y')}}</p>
                                                                </div>

                                                            </div>
                                                        </div>
                                                        <hr class="mt-0" style="padding-left: 1rem; padding-right: 1rem">
                                                        <p class="p-3 mb-0">{{$ulasanUser->ulasan}}</p>

                                                        <div class="comment-area p-3">
                                                            <hr class="mt-0">
                                                            <div class="d-flex justify-content-between align-items-center">
                                                                <div class="d-flex align-items-center">
                                                                    <div
                                                                        class="d-flex align-items-center feather-icon mr-3">
                                                                        <div class="d-flex align-items-center">
                                                                            <div>
                                                                                @for ($i = 1; $i <= 5; $i++)
                                                                                    @if ($i <= $ulasanUser->rating)
                                                                                        <i class="ri-star-fill"></i> 
                                                                                    @else
                                                                                        <i class="ri-star-line"></i> 
                                                                                    @endif
                                                                                @endfor
                                                                            </div>
                                                                            
                                                                            <div class="ml-2">{{$ulasanUser->rating ?? 0}} dari 5 bintang</div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif


                                            <a href="{{ route('arsip.peminjaman') }}"><button type="button"
                                                    class="btn iq-bg-secondary">Kembali</button></a>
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
