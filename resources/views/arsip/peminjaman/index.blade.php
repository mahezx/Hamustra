@extends('layout.master')
@section('content-breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Arsip</li>
    <li class="breadcrumb-item active" aria-current="page">Data Peminjaman</li>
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
                                <h4 class="card-title">Arsip Data Peminjaman</h4>
                            </div>
                            <div class="user-list-files d-flex float-right">
                                <select class="form-control" id="selectfilter" name="filter" required>
                                    <option>Select</option>
                                    <option value="returned">Returned</option>
                                    <option value="rejected">Rejected</option>
                                    <option value="cancelled">Cancelled</option>
                                </select>
                                @php
                                    
                                @endphp
                                <a href="{{route('arsip.peminjaman_arsip.export' , $today->year)}}" class="chat-icon-phone">
                                    <i class="ri-file-excel-2-line"></i>
                                </a>
                            </div>
                        </div>
                        <div class="iq-card-body">
                            <table id="peminjaman-arsip-table" class="table table-bordered mt-2 mb-2" role="grid"
                                aria-describedby="user-list-page-info" style="width:100%">
                                <thead>
                                    <tr>
                                        <th class="text-left">No</th>
                                        <th class="text-left">Nama User</th>
                                        <th class="text-left">Judul Buku</th>
                                        <th class="text-left">Tanggal Peminjaman</th>
                                        <th class="text-left">Tanggal Pengembalian</th>
                                        <th class="text-left">Status</th>
                                        <th class="text-left">Created At</th>
                                        <th class="text-left">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($peminjaman_arsip as $item)
                                        <tr>
                                            <td class="text-center">{{ $loop->iteration }}</td>
                                            <td>{{ $item->user->nama_lengkap }}</td>
                                            <td>{{ $item->buku->judul }}</td>
                                            <td class="text-center">
                                                {{ \Carbon\Carbon::parse($item->tanggal_peminjaman)->locale('id')->translatedFormat('d/m/Y') }}
                                            </td>
                                            <td class="text-center">
                                                {{ \Carbon\Carbon::parse($item->tanggal_pengembalian)->locale('id')->translatedFormat('d/m/Y') }}
                                            </td>
                                            <td class="text-center">
                                                @if ($item->status_peminjaman == 'returned')
                                                    <div class="badge badge-pill badge-secondary text-white">Returned
                                                    </div>
                                                @elseif($item->status_peminjaman == 'cancelled')
                                                    <div class="badge badge-pill badge-danger text-white">Cacelled</div>
                                                @elseif($item->status_peminjaman == 'rejected')
                                                    <div class="badge badge-pill badge-danger text-white">Rejected</div>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                {{ \Carbon\Carbon::parse($item->created_at)->locale('id')->translatedFormat('d/m/Y') }}
                                            </td>
                                            <td class="text-center">
                                                <div class="flex align-items-center list-user-action">
                                                    <a data-toggle="tooltip" data-placement="top" title=""
                                                        data-original-title="Detail"
                                                        href="{{ route('arsip.peminjaman.detail', $item->id) }}"><i
                                                            class="ri-file-list-line"></i></a>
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

    <!-- Page Content - END -->

    <script>
       $(document).ready(function() {
    var tablePeminjaman = $('#peminjaman-arsip-table').DataTable({
        pageLength: 5,
        lengthMenu: [5, 10, 25, 50, {
            label: 'All',
            value: -1
        }]
    });

    // Add event listener to the select element for filtering
    $('#selectfilter').on('change', function() {
        var selectedStatus = $(this).val(); 
        tablePeminjaman.column(5).search(selectedStatus).draw(); 
    });

    // Additional modifications to your DataTable styling
    $('#dt-search-0').addClass('form-control-nya');
    $('#dt-search-1').addClass('form-control-nya');
    $('.dt-length .form-control').removeClass('form-control');
    $('.dt-search .form-control').removeClass('form-control');
    $('.form-control-sm').removeClass('form-control-sm');
    $('#row justify-content-between ').addClass('align-items-center');
    $('#user-list-table_info').addClass('pt-0');
});

    </script>
@endsection
