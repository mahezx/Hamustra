@extends('layout.master')
@section('content-breadcrumb')
    <li class="breadcrumb-item" aria-current="page">Data</li>
    <li class="breadcrumb-item" aria-current="page">Buku</li>
    <li class="breadcrumb-item active" aria-current="page">Edit Page</li>
@endsection
@section('content')
    <!-- Page Content  -->
    <!-- Page Content  -->
    <div id="content-page" class="content-page">
        <div class="container-fluid">
            <form method="POST" action="{{ route('data.buku.update',$buku->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
            <div class="row">
                <div class="col-lg-3">
                    <div class="iq-card">
                        <div class="iq-card-header d-flex justify-content-between">
                            <div class="iq-header-title">
                                <h4 class="card-title">Detail Buku</h4>
                            </div>
                        </div>
                        <div class="iq-card-body d-flex justify-content-center align-items-center">
                            @if($buku->cover == null)
                                <img class="profile-pic" style="max-width: 200%; object-fit: cover; width: 200px; height: 330px; border-radius: 10px;" src="{{ asset('assets2/images/blank-cover.png') }}" alt="profile-pic">
                            @else
                                <img class="profile-pic" style="max-width: 200%; object-fit: cover; width: 200px; height: 330px; border-radius: 10px;" src="{{ asset('storage/' . $buku->cover) }}" alt="profile-pic">
                            @endif
                            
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
                                <p>{{ $buku->judul }}</p>
                            </div>
                            <div class="mt-2 text-center">
                                <h6>Penulis Buku</h6>
                                <p>{{ $buku->penulis }}</p>
                            </div>
                            <div class="mt-2 text-center">
                                <h6>Penerbit Buku</h6>
                                <p>{{$buku->penerbit}}</p>
                            </div>
                            <div class="mt-2 text-center">
                                <h6>Jumlah Halaman</h6>
                                <p>{{$buku->jumlah_halaman}}</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-9">
                    <div class="iq-card">
                        <div class="iq-card-header d-flex flex-wrap justify-content-between align-items-center" style="padding-left: 5px; padding-right: 5px">
                            <div class="col-12 col-md-auto text-center text-md-left mb-3 mb-md-0">
                                <h4 class="card-title ml-0 mb-0">Informasi Buku</h4>
                            </div>
                            <div class="col-12 col-md-auto mt-3 mt-md-0">
                                <ul class="nav nav-pills profile-feed-items mb-0 justify-content-md-end">
                                    <li class="nav-item">
                                        <a class="nav-link active" data-toggle="pill" href="#informasi-informasi">Informasi</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-toggle="pill" href="#ulasan-ulasan">Ulasan</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        
                        
                        
                        <div class="tab-content">
                            <div class="tab-pane fade active show" id="informasi-informasi" role="tabpanel">
                                <div class="iq-card-body">
                                    <div class="new-user-info">
                                            <div class="row">
                                                <div class="form-group col-md-12">
                                                    <label for="fname">Judul Buku:</label>
                                                    <input disabled type="text" class="form-control" id="judul_buku" name="judulBuku" value="{{$buku->judul}}"
                                                        placeholder="Judul Buku" required>
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label for="altconno">Penulis Buku:</label>
                                                    <input disabled type="text" class="form-control" id="penulis_buku" name="penulisBuku" value="{{$buku->penulis}}"
                                                        placeholder="Penulis Buku" required>
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label for="mobno">Penerbit Buku:</label>
                                                    <input disabled type="text" class="form-control" id="penerbit_buku" name="penerbitBuku" value="{{$buku->penerbit}}"
                                                        placeholder="Penerbit Buku" required>
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label for="tahun_terbit">Tahun Terbit:</label>
                                                    <input disabled type="number" class="form-control" id="tahun_terbit" name="tahunTerbit" placeholder="Tahun Terbit" min="1800" max="2099" step="1" value="{{$buku->tahun_terbit}}" required>
                                                </div>
                                                
                                                <div class="form-group col-md-6">
                                                    <label for="altconno">Jumlah Buku:</label>
                                                    <input type="number" class="form-control" id="jumlah_buku" name="jumlahBuku" value="{{$buku->stokBuku->jumlah_buku}}"
                                                        placeholder="Jumlah Buku" required disabled>
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label for="altconno">Harga Buku:</label>
                                                    <input type="number" class="form-control" id="harga_buku" name="hargaBuku" value="{{$buku->harga}}"
                                                        placeholder="Harga Buku" required disabled>
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label for="altconno">Kategori Buku:</label>
                                                    <br>
                                                    @foreach($kategoriBuku as $item)
                                                    <button type="button" class=" btn mb-1 btn-primary">{{$item->kategoriBuku->nama_kategori}}</button>
                                                    @endforeach
                                                </div>
                                                <div class="form-group col-md-12">
                                                    <label for="cname">Deskripsi Buku:</label>
                                                    <p>{{$buku->deskripsi_buku}}</p>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="tab-pane fade" id="ulasan-ulasan" role="tabpanel">
                                    <div class="iq-card-body">
                                        {{-- ini ulasan --}}
                                        @if ($ulasan)
                                            @foreach ($ulasan as $item)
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
                                                                <h5 class="mb-0"><a href="{{route('user.member.detail', $item->user_id)}}"
                                                                        class="">{{$item->user->nama_lengkap}} | {{$item->user->username}}</a></h5>
                                                                <p class="mb-0 text-primary">{{$item->created_at->format('d/m/Y')}}</p>
                                                            </div>

                                                        </div>
                                                    </div>
                                                    <hr class="mt-0" style="padding-left: 1rem; padding-right: 1rem">
                                                    <p class="p-3 mb-0">{{$item->ulasan}}</p>

                                                    <div class="comment-area p-3">
                                                        <hr class="mt-0">
                                                        <div class="d-flex justify-content-between align-items-center">
                                                            <div class="d-flex align-items-center">
                                                                <div
                                                                    class="d-flex align-items-center feather-icon mr-3">
                                                                    <div class="d-flex align-items-center">
                                                                        <div>
                                                                            @for ($i = 1; $i <= 5; $i++)
                                                                                @if ($i <= $item->rating)
                                                                                    <i class="ri-star-fill"></i> 
                                                                                @else
                                                                                    <i class="ri-star-line"></i> 
                                                                                @endif
                                                                            @endfor
                                                                        </div>
                                                                        
                                                                        <div class="ml-2">{{$item->rating ?? 0}} dari 5 bintang</div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            @endforeach
                                        @endif
                                    </div>
                                </div>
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
        $(document).ready(function() {
            const starsTotal = 5;
            document.addEventListener('DOMContentLoaded', getRatings);
            function getRatings() {
                for (let rating in ratings) {
                    const starPercentage = (ratings[rating] / starsTotal) * 100;
                    const starPercentageRounded = `${Math.round(starPercentage / 10) * 10}%`;
                    document.querySelector(`.${rating} .stars-inner-ulasan`).style.width = starPercentageRounded;
                    document.querySelector(`.${rating} .number-rating-ulasan`).innerHTML = ratings[rating];
                }
                }
        });

    </script>
@endsection
