@extends('layout.master')
@section('content-breadcrumb')
    <li class="breadcrumb-item" aria-current="page">User</li>
    <li class="breadcrumb-item" aria-current="page">Admin</li>
    <li class="breadcrumb-item active" aria-current="page">Edit Page</li>
@endsection
@section('content')
    <!-- Page Content  -->
    <!-- Page Content  -->
    <div id="content-page" class="content-page">
        <div class="container-fluid">
            <form action="{{ route('user.admin.update',$user->id) }}" method="POST" enctype="multipart/form-data" autocomplete="off">
                @csrf
                @method('PUT')
            <div class="row">
                <div class="col-lg-3">
                    <div class="iq-card">
                        <div class="iq-card-header d-flex justify-content-between">
                            <div class="iq-header-title">
                                <h4 class="card-title">Edit User</h4>
                            </div>
                        </div>
                        <div class="iq-card-body">
                            <form>
                                <div class="form-group">
                                    <div class="add-img-user profile-img-edit">
                                        @if($user->avatar == null)
                                            <img class="profile-pic img-fluid w-100 h-100" style="object-fit: cover; object-position: center;"
                                        src="{{ asset('assets2/images/user/blank.png') }}" alt="profile-pic">
                                        @else
                                            <img class="profile-pic img-fluid w-100 h-100" style="object-fit: cover; object-position: center;"
                                        src="{{ asset('storage/' . $user->avatar) }}" alt="profile-pic">
                                        @endif
                                        
                                        <div class="p-image">
                                            <!-- <h5 class="upload-button">file upload</h5> -->
                                            <a href="javascript:void();" class="upload-button btn iq-bg-primary">File
                                                Upload</a>
                                            <input class="file-upload" name="avatar" type="file" accept="image/*">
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
                                </div>
                                <div class="form-group">
                                    <label>User Role:</label>
                                    <select class="form-control" id="selectuserrole" name="role" required>
                                        <option>Select</option>
                                        <option value="superadmin" {{ $user->roles->role === 'superadmin' ? 'selected' : '' }}>Super Admin</option>
                                        <option value="admin" {{ $user->roles->role === 'admin' ? 'selected' : '' }}>Admin</option>
                                    </select>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-lg-9">
                    <div class="iq-card">
                        <div class="iq-card-header d-flex justify-content-between">
                            <div class="iq-header-title">
                                <h4 class="card-title">Informasi Pribadi User</h4>
                            </div>
                        </div>
                        <div class="iq-card-body">
                            <div class="new-user-info">
                                    <div class="row">
                                        <div class="form-group col-md-12">
                                            <label for="fname">Nama Lengkap:</label>
                                            <input type="text" class="form-control" id="nama_lengkap" name="namaLengkap"
                                                placeholder="Nama Lengkap" value="{{$user->nama_lengkap ?? ''}}" required>
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label for="cname">Alamat Rumah:</label>
                                            <textarea class="form-control" id="alamat" rows="3" placeholder="Alamat Rumah" name="alamatRumah" required>{{$user->alamat ?? ''}}</textarea>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="mobno">Jenis Kelamin:</label>
                                            <select class="form-control" id="jenis_kelamin" name="jenisKelamin" required>
                                                <option>Select</option>
                                                <option value="laki-laki" {{ $user->jenis_kelamin === 'laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                                <option value="perempuan" {{ $user->jenis_kelamin === 'perempuan' ? 'selected' : '' }}>Perempuan</option>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="altconno">Tanggal Lahir:</label>
                                            <input type="date" class="form-control" id="tanggal_lahir" name="tanggalLahir"
                                                placeholder="Tanggal Lahir" value="{{$user->tanggal_lahir ?? ''}}" required>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="mobno">Nomor Telepon:</label>
                                            <input type="text" class="form-control" id="no_telepon" name="noTelepon"
                                                placeholder="Nomor Telepon" value="{{$user->no_telepon ?? ''}}" required>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="altconno">Alamat Email:</label>
                                            <input type="email" class="form-control" id="email" name="alamatEmail"
                                                placeholder="Alamat Email" value="{{$user->email ?? ''}}" required>
                                        </div>
                                    </div>
                                    <hr>
                                    <h5 class="mb-3">Akun User Dashboard</h5>
                                    <div class="row">
                                        <div class="form-group col-md-6">
                                            <label for="uname">Username:</label>
                                            <input type="text" class="form-control" id="username" name="username" 
                                                placeholder="User Name" value="{{$user->username ?? ''}}" required>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="pass">Password:</label>
                                            <input type="password" class="form-control" id="pass" name="password"
                                                placeholder="Password" minlength="8">
                                        </div>
                                    </div>
                                    <button type="submit" class="btn btn-primary">Update User</button>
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
@endsection
