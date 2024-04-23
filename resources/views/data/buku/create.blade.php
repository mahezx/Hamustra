@extends('layout.master')
@section('content-breadcrumb')
    <li class="breadcrumb-item" aria-current="page">Data</li>
    <li class="breadcrumb-item" aria-current="page">Buku</li>
    <li class="breadcrumb-item active" aria-current="page">Create Page</li>
@endsection
@section('content')
    <!-- Page Content  -->
    <!-- Page Content  -->
    <div id="content-page" class="content-page">
        <div class="container-fluid">
            <form method="POST" action="{{ route('data.buku.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
            <div class="row">
                <div class="col-lg-3">
                    <div class="iq-card">
                        <div class="iq-card-header d-flex justify-content-between">
                            <div class="iq-header-title">
                                <h4 class="card-title">Tambah Buku</h4>
                            </div>
                        </div>
                        <div class="iq-card-body">
                            <form>
                                <div class="form-group">
                                    <div class="add-img-user profile-img-edit">
                                        <img class="profile-pic" style="max-width: 200%;object-fit: cover; width: 200px; height: 330px; border-radius: 10px;" src="{{ asset('assets2/images/blank-cover.png') }}" alt="profile-pic">

                                        <div class="p-image">
                                            <!-- <h5 class="upload-button">file upload</h5> -->
                                            <a href="javascript:void();" class="upload-button btn iq-bg-primary">File
                                                Upload</a>
                                            <input class="file-upload" name="cover" type="file" accept="image/*" required>
                                        </div>
                                    </div>
                                    <div class="img-extension mt-3">
                                        <div class="d-inline-block align-items-center">
                                            <span>Only</span>
                                            <a href="javascript:void();">.jpg</a>
                                            <a href="javascript:void();">.png</a>
                                            <a href="javascript:void();">.jpeg</a>
                                            <span>allowed</span>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="form-group">
                                        <label for="altconno">Jumlah Halaman:</label>
                                        <input type="number" class="form-control" id="jumlah_halaman" name="jumlahHalaman"
                                            placeholder="Jumlah Halaman" required>
                                    </div>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-lg-9">
                    <div class="iq-card">
                        <div class="iq-card-header d-flex justify-content-between">
                            <div class="iq-header-title">
                                <h4 class="card-title">Informasi Buku</h4>
                            </div>
                        </div>
                        <div class="iq-card-body">
                            <div class="new-user-info">
                               
                                    <div class="row">
                                        <div class="form-group col-md-12">
                                            <label for="fname">Judul Buku:</label>
                                            <input type="text" class="form-control" id="judul_buku" name="judulBuku"
                                                placeholder="Judul Buku" required>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="altconno">Penulis Buku:</label>
                                            <input type="text" class="form-control" id="penulis_buku" name="penulisBuku"
                                                placeholder="Penulis Buku" required>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="mobno">Penerbit Buku:</label>
                                            <input type="text" class="form-control" id="penerbit_buku" name="penerbitBuku"
                                                placeholder="Penerbit Buku" required>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>Kategori Buku:</label>
                                            <select class="multiplerakitan" id="kategori_buku" name="kategoriBuku[]"  required>
                                                @foreach ($kategoriBuku as $item)
                                                <option value="{{$item->id}}">{{$item->nama_kategori}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="tahun_terbit">Tahun Terbit:</label>
                                            <input type="number" class="form-control" id="tahun_terbit" name="tahunTerbit" placeholder="Tahun Terbit" min="1800" max="2099" step="1" required>
                                        </div>
                                        
                                        <div class="form-group col-md-6">
                                            <label for="altconno">Jumlah Buku:</label>
                                            <input type="number" class="form-control" id="jumlah_buku" name="jumlahBuku"
                                                placeholder="Jumlah Buku" required>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="altconno">Harga Buku:</label>
                                            <input type="number" class="form-control" id="harga_buku" name="hargaBuku"
                                                placeholder="Harga Buku" required>
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label for="cname">Deskripsi Buku:</label>
                                            <textarea class="form-control" style="line-height: 2" id="deskripsi_buku" rows="11" placeholder="Deskripsi Buku" name="deskripsiBuku" required></textarea>
                                        </div>
                                    </div>
                                    <button type="submit" class="btn btn-primary">Tambah Buku Baru</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
        </div>
    </div>
    <!-- Page Content - END -->

    <script>
        $(function () {
            $('#kategori_buku').selectize({
                plugins: ['remove_button',"restore_on_backspace", "clear_button"],
                delimiter: ',',
                persist: false,
                create: false,
                maxItems: 1,
                hideSelected: true,
                closeAfterSelect: true,
                preload: true,
                dropdownParent: 'body'
            });
        });

      </script>

@endsection
