@extends('layout.master')
@section('content-breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Transaksi</li>
    <li class="breadcrumb-item active" aria-current="page">Peminjaman Buku</li>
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
                                <h4 class="card-title">Transaksi Peminjaman Buku</h4>
                            </div>
                            <div class="user-list-files d-flex float-right">
                            </div>
                        </div>
                        <div class="iq-card-body">
                            <table id="peminjaman-table" class="table table-bordered mt-2 mb-2" role="grid"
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
                                    @foreach ($peminjaman as $item)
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
                                                <div class="badge badge-pill badge-warning text-white">Pending</div>
                                            </td>
                                            <td class="text-center">
                                                {{ \Carbon\Carbon::parse($item->created_at)->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d/m/Y H:i:s') }}

                                            </td>
                                            <td class="text-center">
                                                <div class="flex align-items-center list-user-action">
                                                    <a data-toggle="tooltip" data-placement="top" title=""
                                                        data-original-title="Approval"
                                                        href="{{ route('transaksi.peminjaman.detail_approval', $item->id) }}"><i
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

        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="iq-card">
                        <div class="iq-card-header d-flex justify-content-between">
                            <div class="iq-header-title">
                                <h4 class="card-title">Konfirmasi Peminjaman Buku</h4>
                            </div>
                            <div class="user-list-files d-flex float-right">
                            </div>
                        </div>
                        <div class="iq-card-body">
                            <table id="penerimaan-table" class="table table-bordered mt-2 mb-2" role="grid"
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
                                    @foreach ($peminjamanTerima as $item)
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
                                                <div class="badge badge-pill badge-success">Allowed</div>
                                            </td>
                                            <td class="text-center">
                                                {{ \Carbon\Carbon::parse($item->created_at)->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d/m/Y H:i:s') }}
                                            <td class="text-center">
                                                <div class="flex align-items-center list-user-action">
                                                    <a data-toggle="modal" data-target="#modalKonfimasiPenerimaan"
                                                        href="{{ $item->id }}" data-placement="top" title=""
                                                        data-original-title="Konfirmasi Peminjaman" href="#"
                                                        data-peminjaman_id="{{ $item->id }}"
                                                        data-kode_peminjaman="{{ $item->kode_peminjaman ?? 0 }}"
                                                        data-nama_peminjam="{{ $item->user->nama_lengkap ?? 0 }}"
                                                        data-email_peminjam="{{ $item->user->email ?? 0 }}"
                                                        data-tanggal_peminjaman="{{ $item->tanggal_peminjaman ?? 0 }}"
                                                        data-tanggal_pengembalian="{{ $item->tanggal_pengembalian ?? 0 }}"
                                                        data-cover="{{ $item->buku->cover ?? 0 }}"
                                                        data-judul="{{ $item->buku->judul ?? 0 }}"
                                                        data-penulis="{{ $item->buku->penulis ?? 0 }}"
                                                        data-penerbit="{{ $item->buku->penerbit ?? 0 }}"
                                                        data-status_peminjaman="{{ $item->status_peminjaman ?? 0 }}"
                                                        data-jumlah_buku="{{ $item->buku->stokBuku->jumlah_buku ?? 0 }}"
                                                        
                                                        id="detailLabel"><i class="ri-quill-pen-line"></i></a>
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

    <div class="modal fade bd-example-modal-xl" tabindex="-1" role="dialog" id="modalKonfimasiPenerimaan"
        aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detail Konfirmasi Peminjaman Buku</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="" method="POST" id="approvalNya">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="iq-card-body">
                            <div class="new-user-info">
                                <div class="row">
                                    <div class="form-group col-md-6">
                                        <label for="altconno">Kode Peminjaman:</label>
                                        <input type="text" class="form-control text-dark" id="kodePeminjaman"
                                            name="kodepeminjaman" placeholder="Kode Peminjaman" required disabled>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="mobno">Nama Peminjam:</label>
                                        <input type="text" class="form-control text-dark" id="namaPeminjam"
                                            name="namapeminjam" placeholder="Nama Peminjam" required disabled>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-6">
                                        <label for="altconno">Alamat Email Peminjam:</label>
                                        <input type="text" class="form-control text-dark" id="emailUser"
                                            name="emailuser" placeholder="Kode Peminjaman" required disabled>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="mobno">Status Peminjaman:</label>
                                        <input type="text" class="form-control text-dark" id="statusPeminjaman"
                                            name="statuspeminjaman" placeholder="Nama Peminjam" required disabled>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-6">
                                        <label for="altconno">Tanggal Peminjaman</label>
                                        <input type="date" class="form-control text-dark" id="tanggalPeminjaman"
                                            name="tanggalpeminjaman" placeholder="Tanggal Peminjaman" required
                                            min="{{ date('Y-m-d') }}">
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="mobno">Tanggal Pengembalian:</label>
                                        <input type="date" class="form-control text-dark" id="tanggalPengembalian"
                                            name="tanggalpengembalian" placeholder="Tanggal Pengembalian" required
                                            min="{{ date('Y-m-d') }}">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-6">
                                        <label for="altconno">Konfirmasi Peminjaman</label>
                                        <select class="form-control" id="status_peminjaman" name="statusPeminjaman"
                                            required>
                                            <option>Konfirmasi Peminjaman</option>
                                            <option value="borrowed">Dipinjam</option>
                                            <option value="rejected">Rejected</option>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <div class="form-group" id="inialasanpenolakan" style=" display: none;">
                                            <label for="npass">Alasan Penolakan:</label>
                                            <textarea class="form-control" style="line-height: 2;" id="keterangan_lainnya" rows="3"
                                                placeholder="Keterangan Lainnya / Alasan Penolakan" name="keteranganLainnya"></textarea>
                                        </div>
                                    </div>
                                </div>
                                    <hr>
                                    <table id="penerimaan-modal-table" class="table table-bordered mt-2 mb-2"
                                        role="grid" aria-describedby="user-list-page-info" style="width:100%">
                                        <thead>
                                            <tr>
                                                <th class="text-left">Cover</th>
                                                <th>Nama Buku</th>
                                                <th class="text-left">Penulis</th>
                                                <th class="text-left">Penerbit</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Kirim</button>
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        </div>
                </form>
            </div>
        </div>
    </div>



    <!-- Page Content - END -->

    <script>

        $(document).ready(function() {
            var tablePeminjaman = $('#peminjaman-table').DataTable({
                pageLength: 5,
                lengthMenu: [5, 10, 25, 50, {
                    label: 'All',
                    value: -1
                }]
            });

            var tablePenerimaan = $('#penerimaan-table').DataTable({
                pageLength: 5,
                lengthMenu: [5, 10, 25, 50, {
                    label: 'All',
                    value: -1
                }]
            });
            $('#dt-search-0').addClass('form-control-nya');
            $('#dt-search-1').addClass('form-control-nya');
            $('.dt-length .form-control').removeClass('form-control');
            $('.dt-search .form-control').removeClass('form-control');
            $('.form-control-sm').removeClass('form-control-sm');
            $('#row justify-content-between ').addClass('align-items-center');
            $('#user-list-table_info').addClass('pt-0');
        });

        $('#modalKonfimasiPenerimaan').on('show.bs.modal', function(event) {
            var button = $(event.relatedTarget);
            var peminjamanId = button.data('peminjaman_id');
            var actionUrl = "{{ route('transaksi.peminjaman.approval_peminjaman', ':id') }}";
            actionUrl = actionUrl.replace(':id', peminjamanId);
            $('#approvalNya').attr('action', actionUrl);


            if ($.fn.DataTable.isDataTable('#penerimaan-modal-table')) {
                $('#penerimaan-modal-table').DataTable().destroy();
            }

            $('#penerimaan-modal-table tbody').empty();

            $.ajax({
                url: "/transaksi/peminjaman/detail_penerimaan/" + peminjamanId,
                type: "GET",
                success: function(response) {
                    console.log(response);

                    $('#penerimaan-modal-table tbody').empty();

                    // Populate table with book data
                    var book = response.buku;
                    var coverImageUrl = '{{ asset('storage/') }}' + '/' + book.cover;
                    var row = '<tr>' +
                        '<td class="text-center"><img src="' + coverImageUrl +
                        '" alt="Cover Image" class="img-thumbnail" style="width: 100px;"></td>' +
                        '<td>' + book.judul + '</td>' +
                        '<td>' + book.penulis + '</td>' +
                        '<td>' + book.penerbit + '</td>' +
                        '</tr>';
                    $('#penerimaan-modal-table tbody').append(row);

                    // Initialize DataTable
                    if ($.fn.DataTable.isDataTable('#penerimaan-modal-table')) {
                        $('#penerimaan-modal-table').DataTable().destroy();
                    }
                    $('#penerimaan-modal-table').DataTable({
                        "lengthMenu": [5, 10, 25],
                        "pageLength": 5,
                        "language": {
                            "emptyTable": "No data available in table"
                        }
                    });

                    $('#dt-search-0').addClass('form-control-nya');
                    $('#dt-search-1').addClass('form-control-nya');
                    $('#dt-search-2').addClass('form-control-nya');
                    $('.dt-length .form-control').removeClass('form-control');
                    $('.dt-search .form-control').removeClass('form-control');
                    $('.form-control-sm').removeClass('form-control-sm');
                    $('#row.justify-content-between').addClass('align-items-center');
                    $('#user-list-table_info').addClass('pt-0');

                    var kodePeminjaman = button.data('kode_peminjaman');
                    var namaPeminjam = button.data('nama_peminjam');
                    var emailUser = button.data('email_peminjam');
                    var tanggalPeminjaman = button.data('tanggal_peminjaman');
                    var tanggalPengembalian = button.data('tanggal_pengembalian');
                    var cover = button.data('cover');
                    var judul = button.data('judul');
                    var penulis = button.data('penulis');
                    var penerbit = button.data('penerbit');
                    var statusPeminjaman = button.data('status_peminjaman');
                    var jumlahBuku = button.data('jumlah_buku');
                    var modal = $(event.target);

                    modal.find('#kodePeminjaman').val(kodePeminjaman);
                    modal.find('#namaPeminjam').val(namaPeminjam);
                    modal.find('#emailUser').val(emailUser);
                    modal.find('#tanggalPeminjaman').val(tanggalPeminjaman);
                    modal.find('#tanggalPengembalian').val(tanggalPengembalian);
                    modal.find('#statusPeminjaman').val(statusPeminjaman);
                    modal.find('#jumlahBuku').val(jumlahBuku);

                },
                error: function(xhr, status, error) {
                    console.error(xhr.responseText);
                }
            });


        });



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

        $(document).ready(function() {
            $('#detailLabel').tooltip({
                title: "Approval Peminjaman",
                placement: "top"
            });
        });
    </script>
@endsection
