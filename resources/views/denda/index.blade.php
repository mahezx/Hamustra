@extends('layout.master')
@section('content-breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Denda</li>
    <li class="breadcrumb-item active" aria-current="page">Data Denda</li>
@endsection
@section('content')
    <!-- Page Content  -->
    <!-- Page Content  -->
    <div id="content-page" class="content-page">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="iq-card">
                        <div class="iq-card-header d-flex justify-content-between">
                            <div class="iq-header-title">
                                <h4 class="card-title">Data Denda</h4>
                            </div>
                            <div class="user-list-files d-flex float-right">
                                <a href="{{route('denda.export_data_denda.approval_denda', $today->year)}}" class="chat-icon-phone">
                                    <i class="ri-file-excel-2-line"></i>
                                </a>
                            </div>
                        </div>
                        <div class="iq-card-body">
                            <table id="denda-table" class="table table-bordered mt-2 mb-2" role="grid"
                                aria-describedby="user-list-page-info" style="width:100%">
                                <thead>
                                    <tr>
                                        <th class="text-left">No</th>
                                        <th class="text-left">Nama User</th>
                                        <th class="text-left">Total Denda</th>
                                        <th class="text-left">Jumlah Yang Telah Dibayar</th>
                                        <th class="text-left">Kategori Denda</th>
                                        <th class="text-left">Status</th>
                                        <th class="text-left">Created At</th>
                                        <th class="text-left">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($denda as $item)
                                        <tr>
                                            <td class="text-center">{{ $loop->iteration }}</td>
                                            <td>{{ $item->user->nama_lengkap }}</td>
                                            <td class="text-center">{{ $item->total_denda }}</td>
                                            <td class="text-center">
                                                {{ $item->jumlah_dibayar }}
                                            </td>
                                            <td class="text-center">
                                                @if ($item->kategori_denda == 'buku_hilang')
                                                    Buku Hilang
                                                @elseif($item->kategori_denda == 'buku_rusak')
                                                    Buku Rusak
                                                @elseif($item->kategori_denda == 'telat_pengembalian')
                                                    Telat Mengembalikan
                                                @else
                                                    Unknown
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if ($item->status_denda == 'belum_lunas')
                                                    <div class="badge badge-pill badge-danger text-white">Belum Lunas</div>
                                                @else
                                                    <div class="badge badge-pill badge-success text-white">Lunas</div>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                {{ \Carbon\Carbon::parse($item->created_at)->locale('id')->translatedFormat('d/m/Y') }}
                                            </td>
                                            <td class="text-center">
                                                <div class="flex align-items-center list-user-action">
                                                    <a data-toggle="tooltip" data-placement="top" title=""
                                                        data-original-title="Detail"
                                                        href="{{ route('denda.detail_approval', $item->id) }}"><i
                                                            class="ri-quill-pen-line"></i></a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                    <!-- Add more rows here -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    

    <script>
        $(document).ready(function() {
            // Initialize DataTable
            var table = $('#denda-table').DataTable();
            $('#dt-search-0').addClass('form-control-nya');
            $('.dt-length .form-control').removeClass('form-control');
            $('.dt-search .form-control').removeClass('form-control');
            $('.form-control-sm').removeClass('form-control-sm');
            $('#row justify-content-between ').addClass('align-items-center');
            $('#denda-table_info').addClass('pt-0');
        });
    </script>
@endsection
