<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    <title>Hamustra - Dashboard Perpustakaan Digital</title>
    <!-- Favicon -->

    <script src=" {{ asset('assets2/js/jquery.min.js') }}"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!--     Fonts and icons     -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="shortcut icon" href="{{ asset('assets2/images/favicon.ico') }}" />
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('assets2/css/bootstrap.min.css') }}">
    <!-- Typography CSS -->
    <link rel="stylesheet" href="{{ asset('assets2/css/typography.css') }}">
    <!-- Style CSS -->
    <link rel="stylesheet" href="{{ asset('assets2/css/style.css') }}">
    <!-- Responsive CSS -->
    <link rel="stylesheet" href="{{ asset('assets2/css/responsive.css') }}">
    <link href="https://cdn.datatables.net/v/bs4/jq-3.7.0/dt-2.0.3/datatables.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <script src="https://cdn.datatables.net/v/bs4/jq-3.7.0/dt-2.0.3/datatables.min.js"></script>

    <link rel="stylesheet"href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.15.2/css/selectize.default.min.css" integrity="sha512-pTaEn+6gF1IeWv3W1+7X7eM60TFu/agjgoHmYhAfLEU8Phuf6JKiiE8YmsNC0aCgQv4192s4Vai8YZ6VNM6vyQ=="crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.15.2/js/selectize.min.js" integrity="sha512-IOebNkvA/HZjMM7MxL0NYeLYEalloZ8ckak+NDtOViP7oiYzG5vn6WVXyrJDiJPhl4yRdmNAG49iuLmhkUdVsQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <style>
        
        .form-control-nya {
            -webkit-box-shadow: none;
            -moz-box-shadow: none;
            box-shadow: none;
            height: 31px;
            border: #bdb9b9 1.3px solid;
            border-radius: 5px;
        }

        .form-control-nya::-webkit-input-placeholder {
            /* WebKit browsers */
            color: #afb3bb;
        }

        .form-control-nya:-moz-placeholder {
            /* Mozilla Firefox 4 to 18 */
            color: #afb3bb;
        }

        .form-control-nya::-moz-placeholder {
            /* Mozilla Firefox 19+ */
            color: #afb3bb;
        }

        .form-control-nya:-ms-input-placeholder {
            /* Internet Explorer 10+ */
            color: #afb3bb;
        }

        .form-control-nya:focus {
            border-color: #e3e3e3;
            -webkit-box-shadow: none;
            -moz-box-shadow: none;
            box-shadow: none;
        }

        .colored-toast.swal2-icon-success {
            background-color: #a5dc86 !important;

        }

        .colored-toast.swal2-icon-error {
            background-color: #f27474 !important;
        }

        .colored-toast.swal2-icon-warning {
            background-color: #f8bb86 !important;
        }

        .colored-toast.swal2-icon-info {
            background-color: #3fc3ee !important;
        }

        .colored-toast.swal2-icon-question {
            background-color: #87adbd !important;
        }

        .colored-toast .swal2-title {
            color: white;
            font-family: Poppins, sans-serif;
            font-size: 14px !important;
        }

        .colored-toast .swal2-close {
            color: white;
        }

        .colored-toast .swal2-html-container {
            color: white;
        }
        .selectize-input{
            border: none;
        }
        .selectize-control.multiplerakitan .selectize-input {
            min-height: 27.35px;
            line-height: 27.35px;
            background: #e9edf4;
            border-radius: 0px;
            box-shadow: none;
            border: none;
            font-size: 14px;
            color: #777d74;
            border-radius: .25rem;
            transition: border-color .15s ease-in-out, box-shadow .15s ease-in-out;
        }

        .stars-outer-ulasan {
        position: relative;
        display: inline-block;
        }

        .stars-inner-ulasan {
        position: absolute;
        top: 0;
        left: 0;
        white-space: nowrap;
        overflow: hidden;
        width: 0;
        }

        .stars-outer-ulasan::before {
        content: "\f005 \f005 \f005 \f005 \f005";
        font-family: "Font Awesome 5 Free";
        font-weight: 900;
        color: #ccc;
        }

        .stars-inner-ulasan::before {
        content: "\f005 \f005 \f005 \f005 \f005";
        font-family: "Font Awesome 5 Free";
        font-weight: 900;
        color: #f8ce0b;
        }

        .selectize-control.single .selectize-input.input-active, .selectize-input {
            background: #e9edf4;
            cursor: text;
            display: inline-block;
        }
        
    </style>
</head>

<body>
    @if (session('success'))
        <script>
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-right',
                iconColor: 'white',
                customClass: {
                    popup: 'colored-toast',
                },
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
            });

            Toast.fire({
                icon: 'success',
                title: '{{ session('success') }}',
            });
        </script>
    @elseif(session('error'))
        <script>
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-right',
                iconColor: 'white',
                customClass: {
                    popup: 'colored-toast',
                },
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
            });

            Toast.fire({
                icon: 'error',
                title: '{{ session('error') }}',
            });
        </script>
    @endif
    <!-- loader Start -->
    <div id="loading">
        <div id="loading-center">
            <div class="loader">
                <div class="cube">
                    <img src="{{ asset('assets2/images/COIN-BLUE.png') }}" alt="" class="coin">
                </div>
            </div>
        </div>
    </div>
    <!-- loader END -->
    <!-- Wrapper Start -->
    <div class="wrapper">
        <!-- Sidebar  -->
        <div class="iq-sidebar">
            <div class="iq-sidebar-logo d-flex justify-content-between">
                <a href="{{ route('home') }}">
                    <img src="{{ asset('assets2/images/logo.png') }}" class="img-fluid  " alt="">
                    <span>Hamustra</span>
                </a>
                <div class="iq-menu-bt align-self-center">
                    <div class="wrapper-menu">
                        <div class="line-menu half start"></div>
                        <div class="line-menu"></div>
                        <div class="line-menu half end"></div>
                    </div>
                </div>
            </div>
            <div id="sidebar-scrollbar">
                <nav class="iq-sidebar-menu">
                    <ul id="iq-sidebar-toggle" class="iq-menu">
                        <li class="iq-menu-title"><i class="ri-separator"></i><span>Main</span></li>
                        <li class="{{ Request::is('home*') ? 'active' : '' }}"><a href="{{ route('home') }}"
                                class="iq-waves-effect"><i class="ri-home-4-line"></i><span>Dashboard</span></a></li>
                        {{-- @if (Auth::user()->roles->role == 'admin')
                        <li>
                            <a href="#mailbox" class="iq-waves-effect collapsed" data-toggle="collapse"
                                aria-expanded="false"><i class="ri-notification-2-line"></i><span>Notifikasi</span><i
                                    class="ri-arrow-right-s-line iq-arrow-right"></i></a>
                            <ul id="mailbox" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                                <li><a href="app/index.html">Inbox</a></li>
                                <li><a href="app/email-compose.html">Kirim Notifikasi</a></li>
                            </ul>
                        </li>
                        @endif --}}

                        <li
                            class="{{ request()->is('user/admin*') || request()->is('user/member*') ? 'active' : '' }}
                            ">
                            <a href="#user-info" class="iq-waves-effect collapsed" data-toggle="collapse"
                            aria-expanded="false"><i class="ri-user-line"></i><span>User</span><i
                            class="ri-arrow-right-s-line iq-arrow-right"></i></a>
                            <ul id="user-info" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                                @if (Auth::user()->roles->role == 'superadmin')
                                <li class="{{ request()->is('user/admin*') ? 'active' : '' }}"><a
                                    href="{{ route('user.admin') }}">Admin</a></li>
                                    @endif
                                @if (Auth::user()->roles->role == 'superadmin' || Auth::user()->roles->role == 'admin')
                                <li class="{{ request()->is('user/member*') ? 'active' : '' }}"><a
                                        href="{{ route('user.member') }}">Member</a></li>
                                @endif
                            </ul>
                        </li>
                        @if (Auth::user()->roles->role == 'admin')
                        <li
                            class="{{ request()->is('data/kategori_buku*') || request()->is('data/buku*') ? 'active' : '' }}">
                            <a href="#data-info" class="iq-waves-effect collapsed" data-toggle="collapse"
                                aria-expanded="false"><i class="ri-folders-line"></i><span>Data</span><i
                                    class="ri-arrow-right-s-line iq-arrow-right"></i></a>
                            <ul id="data-info" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                                <li class="{{ request()->is('data/kategori_buku*') ? 'active' : '' }}"><a
                                        href="{{ route('data.kategori_buku') }}">Kategori Buku</a></li>
                                <li class="{{ request()->is('data/buku*') ? 'active' : '' }}"><a
                                        href="{{ route('data.buku') }}">Buku</a></li>
                            </ul>
                        </li>
                        @endif
                        @if (Auth::user()->roles->role == 'admin')
                        <li class="{{ request()->is('transaksi/peminjaman*') || request()->is('transaksi/pengembalian*') ? 'active' : '' }}">
                            <a href="#transaksi-info" class="iq-waves-effect collapsed" data-toggle="collapse"
                                aria-expanded="false"><i class="las la-exchange-alt"></i><span>Transaksi</span><i
                                    class="ri-arrow-right-s-line iq-arrow-right"></i></a>
                            <ul id="transaksi-info" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                                <li class="{{ request()->is('transaksi/peminjaman*') ? 'active' : '' }}"><a
                                    href="{{ route('transaksi.peminjaman') }}">Peminjaman</a></li>
                                    <li class="{{ request()->is('transaksi/pengembalian*') ? 'active' : '' }}"><a
                                        href="{{ route('transaksi.pengembalian') }}">Pengembalian</a></li>
                            </ul>
                        </li>
                        @endif
                        @if (Auth::user()->roles->role == 'admin')
                        <li class="{{ request()->is('denda*')  ? 'active' : '' }}"><a href="{{route('denda')}}" class="iq-waves-effect"><i
                                    class="ri-money-dollar-circle-line"></i><span>Denda</span></a></li>
                        @endif
                        @if (Auth::user()->roles->role == 'superadmin' || Auth::user()->roles->role == 'admin')
                        <li
                            class="{{ request()->is('arsip/peminjaman*') || request()->is('arsip/denda*') ? 'active' : '' }}">
                            <a href="#arsip-info" class="iq-waves-effect collapsed" data-toggle="collapse"
                                aria-expanded="false"><i class="ri-archive-line"></i><span>Arsip</span><i
                                    class="ri-arrow-right-s-line iq-arrow-right"></i></a>

                            <ul id="arsip-info" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                                <li class="{{ request()->is('arsip/peminjaman*') ? 'active' : '' }}"><a
                                        href="{{ route('arsip.peminjaman') }}">Peminjaman</a></li>
                                <li class="{{ request()->is('arsip/denda*') ? 'active' : '' }}"><a
                                        href="{{ route('arsip.denda') }}">Denda</a></li>
                            </ul>
                        </li>
                        {{-- <li class="{{ request()->is('arsip*')  ? 'active' : '' }}"><a href="{{route('arsip')}}" class="iq-waves-effect"><i
                                    class="ri-archive-line"></i><span>Arsip</span></a></li> --}}
                        @endif
                        <li class="iq-menu-title"><i class="ri-separator"></i><span>Other</span></li>
                        {{-- @if (Auth::user()->roles->role == 'superadmin')
                        <li><a href="todo.html" class="iq-waves-effect"><i
                                    class="ri-settings-3-line"></i><span>Pengaturan Umum</span></a></li>
                        @endif --}}
                        <li><a href="{{ route('logout') }}" class="iq-waves-effect"><i
                                    class="ri-logout-box-line"></i><span>Log Out</span></a></li>
                    </ul>
                </nav>
                <div class="p-3"></div>
            </div>
        </div>
        <!-- TOP Nav Bar -->
        <div class="iq-top-navbar">
            <div class="iq-navbar-custom">
                <div class="iq-sidebar-logo">
                    <div class="top-logo">
                        <a href="{{ route('home') }}" class="logo">
                            <img src="{{ asset('assets2/images/logo.png') }}" class="img-fluid" alt="">
                            <span>Hamustra</span>
                        </a>
                    </div>
                </div>
                <div class="navbar-breadcrumb">
                    <h5 class="mb-0">Dashboard</h5>
                    <nav aria-label="breadcrumb">
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                            @yield('content-breadcrumb')
                        </ul>
                    </nav>
                </div>
                <nav class="navbar navbar-expand-lg navbar-light p-0">
                    <button class="navbar-toggler" type="button" data-toggle="collapse"
                        data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                        aria-expanded="false" aria-label="Toggle navigation">
                        <i class="ri-menu-3-line"></i>
                    </button>
                    <div class="iq-menu-bt align-self-center">
                        <div class="wrapper-menu">
                            <div class="line-menu half start"></div>
                            <div class="line-menu"></div>
                            <div class="line-menu half end"></div>
                        </div>
                    </div>
                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="navbar-nav ml-auto navbar-list">
                            {{-- <li class="nav-item">
                                <a href="#" class="search-toggle iq-waves-effect">
                                    <i class="ri-notification-2-line"></i>
                                    <span class="bg-danger dots"></span>
                                </a>
                                <div class="iq-sub-dropdown">
                                    <div class="iq-card iq-card-block iq-card-stretch iq-card-height shadow-none m-0">
                                        <div class="iq-card-body p-0 ">
                                            <div class="bg-danger p-3">
                                                <h5 class="mb-0 text-white">All Notifications<small
                                                        class="badge  badge-light float-right pt-1">4</small></h5>
                                            </div>
                                            <a href="#" class="iq-sub-card">
                                                <div class="media align-items-center">
                                                    <div class="media-body ml-3">
                                                        <h6 class="mb-0 ">New Order Recieved</h6>
                                                        <small class="float-right font-size-12">23 hrs ago</small>
                                                        <p class="mb-0">Lorem is simply</p>
                                                    </div>
                                                </div>
                                            </a>
                                            <a href="#" class="iq-sub-card">
                                                <div class="media align-items-center">
                                                    <div class="">
                                                        <img class="avatar-40 rounded" src="images/user/01.jpg"
                                                            alt="">
                                                    </div>
                                                    <div class="media-body ml-3">
                                                        <h6 class="mb-0 ">Emma Watson Nik</h6>
                                                        <small class="float-right font-size-12">Just Now</small>
                                                        <p class="mb-0">95 MB</p>
                                                    </div>
                                                </div>
                                            </a>
                                            <a href="#" class="iq-sub-card">
                                                <div class="media align-items-center">
                                                    <div class="">
                                                        <img class="avatar-40 rounded" src="images/user/02.jpg"
                                                            alt="">
                                                    </div>
                                                    <div class="media-body ml-3">
                                                        <h6 class="mb-0 ">New customer is join</h6>
                                                        <small class="float-right font-size-12">5 days ago</small>
                                                        <p class="mb-0">Jond Nik</p>
                                                    </div>
                                                </div>
                                            </a>
                                            <a href="#" class="iq-sub-card">
                                                <div class="media align-items-center">
                                                    <div class="">
                                                        <img class="avatar-40" src="images/small/jpg.svg"
                                                            alt="">
                                                    </div>
                                                    <div class="media-body ml-3">
                                                        <h6 class="mb-0 ">Updates Available</h6>
                                                        <small class="float-right font-size-12">Just Now</small>
                                                        <p class="mb-0">120 MB</p>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </li> --}}
                            <li class="nav-item iq-full-screen"><a href="#" class="iq-waves-effect"
                                    id="btnFullscreen"><i class="ri-fullscreen-line"></i></a></li>
                        </ul>
                    </div>
                    <ul class="navbar-list">
                        <li>
                            <a href="#" class="search-toggle iq-waves-effect bg-primary text-white">
                                @if (Auth::user()->avatar == null)
                                    <img src="{{ asset('assets2/images/user/blank.png') }}" alt="profile-img"
                                        class="img-fluid" />
                                @else
                                    <img src="{{ asset('storage/' . Auth::user()->avatar) }}" alt="profile-img"
                                        class="img-fluid" />
                                @endif
                            </a>
                            <div class="iq-sub-dropdown iq-user-dropdown">
                                <div class="iq-card iq-card-block iq-card-stretch iq-card-height shadow-none m-0">
                                    <div class="iq-card-body p-0 ">
                                        <div class="bg-primary p-3">
                                            <h5 class="mb-0 text-white line-height">Hello,
                                                {{ Auth::user()->username }}</h5>
                                            <span
                                                class="text-white font-size-12">{{ strtoupper(Auth::user()->roles->role) }}</span>
                                        </div>
                                        <a href="{{ route('profile', Auth::user()->id) }}"
                                            class="iq-sub-card iq-bg-primary-hover">
                                            <div class="media align-items-center">
                                                <div class="rounded iq-card-icon iq-bg-primary">
                                                    <i class="ri-file-user-line"></i>
                                                </div>
                                                <div class="media-body ml-3">
                                                    <h6 class="mb-0 ">Profil</h6>
                                                    <p class="mb-0 font-size-12">Lihat profilmu secara detail.</p>
                                                </div>
                                            </div>
                                        </a>
                                        <div class="d-inline-block w-100 text-center p-3">
                                            <a class="iq-bg-danger iq-sign-btn" href="{{ route('logout') }}"
                                                role="button">Log Out<i class="ri-login-box-line ml-2"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
        <!-- TOP Nav Bar END -->
        {{-- CONTENT - START --}}
        @yield('content')
        {{-- CONTENT - END --}}
    </div>
    <!-- Wrapper END -->
    <!-- Footer -->
    <footer class="bg-white iq-footer">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="text-center">
                    &copy; Copyright 2024 <a href="#">Hamustra</a> All Rights Reserved.
                </div>
            </div>
        </div>
    </footer>
    @stack('js')
    <!-- Footer END -->
    <!-- Optional JavaScript -->

    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    @if( Request::is('home*'))
    <script src=" {{ asset('assets2/js/jquery.min.js') }}"></script>
    @endif
    <script src="{{ asset('assets2/js/popper.min.js') }}"></script>
    <script src="{{ asset('assets2/js/bootstrap.min.js') }}"></script>
    <!-- Appear JavaScript -->
    <script src="{{ asset('assets2/js/jquery.appear.js') }}"></script>
    <!-- Countdown JavaScript -->
    <script src="{{ asset('assets2/js/countdown.min.js') }}"></script>
    <!-- Counterup JavaScript -->
    <script src="{{ asset('assets2/js/waypoints.min.js') }}"></script>
    <script src="{{ asset('assets2/js/jquery.counterup.min.js') }}"></script>
    <!-- Wow JavaScript -->
    <script src="{{ asset('assets2/js/wow.min.js') }}"></script>
    <!-- Apexcharts JavaScript -->
    <script src="{{ asset('assets2/js/apexcharts.js') }}"></script>
    <!-- Slick JavaScript -->
    <script src="{{ asset('assets2/js/slick.min.js') }}"></script>
    <!-- Select2 JavaScript -->
    <script src="{{ asset('assets2/js/select2.min.js') }}"></script>
    <!-- Owl Carousel JavaScript -->
    <script src="{{ asset('assets2/js/owl.carousel.min.js') }}"></script>
    <!-- Magnific Popup JavaScript -->
    <script src="{{ asset('assets2/js/jquery.magnific-popup.min.js') }}"></script>
    <!-- Smooth Scrollbar JavaScript -->
    <script src="{{ asset('assets2/js/smooth-scrollbar.js') }}"></script>
    <!-- lottie JavaScript -->
    <script src="{{ asset('assets2/js/lottie.js') }}"></script>
    <!-- Chart Custom JavaScript -->
    <script src="{{ asset('assets2/js/chart-custom.js') }}"></script>
    <!-- Custom JavaScript -->
    <script src="{{ asset('assets2/js/custom.js') }}"></script>
</body>

</html>
