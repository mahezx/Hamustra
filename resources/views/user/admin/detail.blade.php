@extends('layout.master')
@section('content-breadcrumb')
    <li class="breadcrumb-item" aria-current="page">User</li>
    <li class="breadcrumb-item" aria-current="page">Admin</li>
    <li class="breadcrumb-item active" aria-current="page">Detail Page</li>
@endsection
@section('content')
    {{-- page content --}}
    <div id="content-page" class="content-page">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="iq-card iq-card-block iq-card-stretch iq-card-height">
                        <div class="iq-card-body profile-page p-0">
                            <div class="profile-header">
                                <div class="cover-container">
                                    <img src="{{ asset('assets2/images/page-img/profile-bg.jpg') }}" alt="profile-bg"
                                        class="rounded img-fluid w-100"
                                        style="object-fit: cover; object-position: top; height: 220px;">
                                </div>
                                <div class="profile-info p-4">
                                    <div class="row">
                                        <div class="col-sm-12 col-md-9">
                                            <div class="user-detail pl-3">
                                                <div class="d-flex flex-wrap align-items-center">
                                                    <div class="profile-img pr-4">
                                                        @if($user->avatar == null)
                                                            <img src="{{ asset('assets2/images/user/blank.png') }}"
                                                                alt="profile-img" class="avatar-130 img-fluid" />
                                                        @else
                                                            <img src="{{ asset('storage/' . $user->avatar) }}"
                                                                alt="profile-img" class="avatar-130 img-fluid" />
                                                        @endif
                                                    </div>
                                                    <div class="profile-detail d-flex align-items-center">
                                                        <h3>{{ ucwords($user->nama_lengkap) }}</h3>
                                                        @php
                                                            $role = '';
                                                            if($user->roles->role == 'superadmin' ){
                                                                $role = 'Super Admin';
                                                            }
                                                            elseif($user->roles->role == 'admin'){
                                                                $role = 'Admin';
                                                            }
                                                            elseif($user->roles->role == 'member'){
                                                                $role = 'Member';
                                                            }
                                                            else{
                                                                $role = 'Unknown';
                                                            }
                                                        @endphp
                                                        <p class="m-0 pl-1">- {{$role}}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-12 col-md-3">
                                            <ul
                                                class="nav nav-pills d-flex align-items-end float-right profile-feed-items p-0 m-0">
                                                <li>
                                                    <a class="nav-link active" data-toggle="pill"
                                                        href="#profile-profile">profile</a>
                                                </li>
                                                {{-- <li>
                                                    <a class="nav-link" data-toggle="pill"
                                                        href="#profile-activity">Activity</a>
                                                </li> --}}
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-12">
                    <div class="row">
                        <div class="col-lg-12 profile-center">
                            <div class="tab-content">
                                <div class="tab-pane fade active show" id="profile-profile" role="tabpanel">
                                    <div class="iq-card iq-card-block iq-card-stretch">
                                        <div class="iq-card-header d-flex justify-content-between">
                                            <div class="iq-header-title">
                                                <h4 class="card-title">About User</h4>
                                            </div>
                                        </div>
                                        <div class="iq-card-body d-flex flex-wrap justify-content-between">
                                            {{-- LEFT SIDE --}}
                                            <div class="col-sm-12 col-md-4">
                                                <div class="mt-2">
                                                    <h6>Nama Lengkap :</h6>
                                                    <p>{{ ucwords($user->nama_lengkap) }}</p>
                                                </div>
                                                <div class="mt-2">
                                                    <h6>Jenis Kelamin :</h6>
                                                    <p>{{ ucwords($user->jenis_kelamin) }}</p>
                                                </div>
                                                <div class="mt-2">
                                                    <h6>Tanggal Lahir :</h6>
                                                    <p>{{ \Carbon\Carbon::parse($user->tanggal_lahir)->locale('id')->translatedFormat('d F Y') }}</p>
                                                </div>
                                            </div>
                                        
                                            {{-- RIGHT SIDE --}}
                                            <div class="col-sm-12 col-md-4">
                                                <div class="mt-2">
                                                    <h6>Username :</h6>
                                                    <p>{{$user->username}}</p>
                                                </div>
                                                <div class="mt-2">
                                                    <h6>Email :</h6>
                                                    <p><a href="mailto:{{$user->email}}"> {{$user->email}}</a></p>
                                                </div>
                                                <div class="mt-2">
                                                    <h6>Nomor Telepon :</h6>
                                                    <p>{{$user->no_telepon}}</p>
                                                </div>
                                            </div>
                                        
                                            <div class="col-sm-12 col-md-4">
                                                <div class="mt-2">
                                                    <h6>Alamat Rumah :</h6>
                                                    <p>{{$user->alamat}}</p>
                                                </div>
                                                <div class="mt-2">
                                                    <h6>Created At :</h6>
                                                    <p>{{ \Carbon\Carbon::parse($user->created_at)->locale('id')->translatedFormat('d F Y') }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane fade" id="profile-activity" role="tabpanel">
                                    <div class="iq-card iq-card-block iq-card-stretch iq-card-height">
                                        <div class="iq-card-header d-flex justify-content-between">
                                            <div class="iq-header-title">
                                                <h4 class="card-title">Activity timeline</h4>
                                            </div>
                                            <div class="iq-card-header-toolbar d-flex align-items-center">
                                                <div class="dropdown">
                                                    <span class="dropdown-toggle text-primary" id="dropdownMenuButton5"
                                                        data-toggle="dropdown">
                                                        View All
                                                    </span>
                                                    <div class="dropdown-menu dropdown-menu-right p-0">
                                                        <a class="dropdown-item" href="#"><i
                                                                class="ri-file-excel-2-fill mr-2"></i>Export</a>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="iq-card-body">
                                            <ul class="iq-timeline">
                                                <li>
                                                    <div class="timeline-dots"></div>
                                                    <h6 class="float-left mb-1">Meminjamkan Buku kepada ``nama orang``</h6>
                                                    <small class="float-right mt-1">24 Maret 2024</small>
                                                    <div class="d-inline-block w-100">
                                                        <p>``nama bukunya`` - `` karya siapa ``</p>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="timeline-dots"></div>
                                                    <h6 class="float-left mb-1">Meminjamkan Buku kepada ``nama orang``</h6>
                                                    <small class="float-right mt-1">24 Maret 2024</small>
                                                    <div class="d-inline-block w-100">
                                                        <p>``nama bukunya`` - `` karya siapa ``</p>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="timeline-dots"></div>
                                                    <h6 class="float-left mb-1">Meminjamkan Buku kepada ``nama orang``</h6>
                                                    <small class="float-right mt-1">24 Maret 2024</small>
                                                    <div class="d-inline-block w-100">
                                                        <p>``nama bukunya`` - `` karya siapa ``</p>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="timeline-dots"></div>
                                                    <h6 class="float-left mb-1">Meminjamkan Buku kepada ``nama orang``</h6>
                                                    <small class="float-right mt-1">24 Maret 2024</small>
                                                    <div class="d-inline-block w-100">
                                                        <p>``nama bukunya`` - `` karya siapa ``</p>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="timeline-dots"></div>
                                                    <h6 class="float-left mb-1">Meminjamkan Buku kepada ``nama orang``</h6>
                                                    <small class="float-right mt-1">24 Maret 2024</small>
                                                    <div class="d-inline-block w-100">
                                                        <p>``nama bukunya`` - `` karya siapa ``</p>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- page content end --}}
@endsection
