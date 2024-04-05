<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('assets3/img/apple-icon.png') }}">
  <link rel="shortcut icon" href="{{ asset('assets2/images/favicon.ico') }}" />
  <title>Hamustra - Dashboard Perpustakaan Digital</title>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  
  <!--     Fonts and icons     -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <!-- Nucleo Icons -->
  <link href="{{ asset('assets3/css/nucleo-icons.css') }}" rel="stylesheet" />
  <link href="{{ asset('assets3/css/nucleo-svg.css') }}" rel="stylesheet" />
  <!-- CSS Files -->
  <link id="pagestyle" href="{{ asset('assets3/css/argon-dashboard.css?v=2.0.4') }}" rel="stylesheet" />
  <link rel="stylesheet" href="{{ asset('assets2/css/typography.css') }}">
  <style>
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

  </style>
</head>

<body >
    @if(session('success'))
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
             <div class="sides">
                <div class="top"></div>
                <div class="right"></div>
                <div class="bottom"></div>
                <div class="left"></div>
                <div class="front"></div>
                <div class="back"></div>
             </div>
          </div>
       </div>
    </div>
 </div>
  <main class="main-content  mt-0">
  
    <section>
       
      <div class="page-header min-vh-100">
       
    
        <div class="container">
          <div class="row">
            <div class="col-xl-5 col-lg-5 col-md-7 d-flex flex-column mx-lg-0 mx-auto">
              <div class="card card-plain">
                <div class=" pb-0 text-start" style="padding: 1.5rem">
                    <h1 class="mb-0">Sign in</h1>
                  <p class="mb-0">Masukkan username dan password untuk masuk</p>
                </div>
                <div class="card-body">
                  <form role="form" method="POST" action="{{ route('loginPost') }}">
                    @csrf
                    <div class="mb-3">
                      <input type="text" class="form-control form-control-lg" name="username" placeholder="Username" aria-label="Username" style="font-family: Poppins, sans-serif;" required>
                    </div>
                    <div class="mb-3">
                      <input type="password" class="form-control form-control-lg" name="password" placeholder="Password" aria-label="Password" style="font-family: Poppins, sans-serif;" required>
                    </div>
                        <a href="#" style="font-family: Poppins, sans-serif;">Forgot password?</a>
                    <div class="text-center">
                        <button type="submit" class="btn btn-lg btn-primary btn-lg w-100 mt-4 mb-0" style="font-family: Poppins, sans-serif; transition: all 0.3s ease; background-color: #007bff; border-color: #007bff;" onmouseover="this.style.backgroundColor='#0056b3'; this.style.borderColor='#0056b3';" onmouseout="this.style.backgroundColor='#007bff'; this.style.borderColor='#007bff';">Sign in</button>
                    </div>
                  </form>
                </div>
              </div>
            </div>
            <div class="col-6 d-lg-flex d-none h-100 my-auto pe-0 position-absolute top-0 end-0 text-center justify-content-center flex-column">
              <div class="position-relative  h-100 m-3 px-7 border-radius-lg d-flex flex-column justify-content-center overflow-hidden" style="background-image: url({{ asset('assets2/images/login/cover-login.png') }});
          background-size: cover;">
                <div class="sign-in-logo mb-6"><img style="width: 200px" src="{{ asset('assets2/images/COIN.png') }}" class="img-fluid" alt="logo"></div>
                <span class="opacity-6"></span>
                <p class="text-white position-relative">Sebuah aplikasi yang digunakan untuk mengelola perpustakaan beserta anggotanya secara digital.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>
  <!--   Core JS Files   -->

  <script>
    var win = navigator.platform.indexOf('Win') > -1;
    if (win && document.querySelector('#sidenav-scrollbar')) {
      var options = {
        damping: '0.5'
      }
      Scrollbar.init(document.querySelector('#sidenav-scrollbar'), options);
    }
  </script>
  <!-- Github buttons -->
  <script async defer src="https://buttons.github.io/buttons.js"></script>

  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <!-- jQuery first, then Popper.js, then Bootstrap JS -->
  <script src=" {{ asset('assets2/js/jquery.min.js') }}"></script>
  <script src="{{ asset('assets2/js/popper.min.js') }}"></script>
  <script src="{{ asset('assets2/js/bootstrap.min.js') }}"></script>
 
  <script src="{{ asset('assets2/js/custom.js') }}"></script>


  
</body>

</html>
