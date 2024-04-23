@extends('layout.master')
@section('content-breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Transaksi</li>
    <li class="breadcrumb-item active" aria-current="page">Pengembalian Buku</li>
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
                                <h4 class="card-title">Transaksi Pengembalian Buku</h4>
                            </div>
                            <div class="user-list-files d-flex float-right">

                            </div>
                        </div>
                        <div class="iq-card-body">
                            <table id="pengembalian-table" class="table table-bordered mt-2 mb-2" role="grid"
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
                                    @foreach ($pengembalian as $item)
                                        <tr>
                                            <td class="text-center">{{ $loop->iteration }}</td>
                                            <td>{{ $item->user->nama_lengkap }}</td>
                                            <td>{{ $item->buku->judul }}</td>
                                            <td class="text-center">
                                                {{ \Carbon\Carbon::parse($item->tanggal_peminjaman)->locale('id')->translatedFormat('d/m/Y') }}
                                            </td>
                                            <td class="text-center" style="{{ \Carbon\Carbon::parse($item->tanggal_pengembalian)->isToday() ? 'color: brown; font-weight: bolder;' : '' }}">

                                                {{ \Carbon\Carbon::parse($item->tanggal_pengembalian)->locale('id')->translatedFormat('d/m/Y') }}
                                            </td>
                                            <td class="text-center">
                                                <div class="badge badge-pill badge-primary">Dipinjam</div>
                                            </td>
                                            <td class="text-center">
                                                {{ \Carbon\Carbon::parse($item->created_at)->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d/m/Y H:i:s') }}
                                            </td>
                                            <td class="text-center">
                                                <div class="flex align-items-center list-user-action">
                                                    <a data-toggle="tooltip" data-placement="top" title=""
                                                        data-original-title="Approval"
                                                        href="{{ route('transaksi.pengembalian.detail_approval', $item->id) }}"><i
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
                                <h4 class="card-title">Transaksi Pengembalian Buku - <strong
                                        class="text-danger">TELAT</strong></h4>
                            </div>
                            <div class="user-list-files d-flex float-right">
                            </div>
                        </div>
                        <div class="iq-card-body">
                            <table id="telat-table" class="table table-bordered mt-2 mb-2" role="grid"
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
                                    @foreach ($telat as $item)
                                        <tr>
                                            <td class="text-center">{{ $loop->iteration }}</td>
                                            <td>{{ $item->user->nama_lengkap }}</td>
                                            <td>{{ $item->buku->judul }}</td>
                                            <td class="text-center">
                                                {{ \Carbon\Carbon::parse($item->tanggal_peminjaman)->locale('id')->translatedFormat('d/m/Y') }}
                                            </td>
                                            <td class="text-center text-danger">
                                                <strong>{{ \Carbon\Carbon::parse($item->tanggal_pengembalian)->locale('id')->translatedFormat('d/m/Y') }}</strong>
                                            </td>
                                            <td class="text-center">
                                                <div class="badge badge-pill badge-dark">Telat</div>
                                            </td>
                                            <td class="text-center">
                                                {{ \Carbon\Carbon::parse($item->created_at)->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d/m/Y H:i:s') }}
                                            </td>
                                            <td class="text-center">
                                                @php
                                                    $tanggal_now = new DateTime(
                                                        'now',
                                                        new DateTimeZone('Asia/Jakarta'),
                                                    );
                                                    $tanggal_pengembalian = new DateTime(
                                                        $item->tanggal_pengembalian,
                                                        new DateTimeZone('Asia/Jakarta'),
                                                    );

                                                    $selisih = $tanggal_pengembalian->diff($tanggal_now);

                                                    $rentang_hari = $selisih->days;
                                                @endphp

                                                <div class="flex align-items-center list-user-action">
                                                    <a data-toggle="modal" data-target="#modalTelatPengembalian"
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
                                                        data-rentang_hari="{{ $rentang_hari ?? 0 }}"
                                                        data-harga_buku="{{ $item->buku->harga ?? 0 }}"
                                                         id="detailLabel"><i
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

    <div class="modal fade bd-example-modal-xl" tabindex="-1" role="dialog" id="modalTelatPengembalian"
        aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detail Pengembalian Buku - <strong class="text-danger">TELAT</strong></h5>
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
                                            name="tanggalpeminjaman" placeholder="Tanggal Peminjaman" required disabled>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="mobno">Tanggal Pengembalian:</label>
                                        <input type="date" class="form-control text-danger font-weight-bold"
                                            id="tanggalPengembalian" name="tanggalpengembalian"
                                            placeholder="Tanggal Pengembalian" required disabled>
                                    </div>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="form-group col-md-6" id="kategoridenda">
                                        <label for="vpass">Kategori Denda:</label>
                                        <select class="form-control" id="kategori_denda" name="kategoriDenda" required>
                                            <option>Pilih Kategori Denda</option>
                                            <option value="telat_pengembalian">Telat Pengembalian</option>
                                            <option value="buku_hilang">Buku Hilang</option>
                                            <option value="buku_rusak">Buku Rusak</option>
                                        </select>
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label for="altconno">Jumlah Hari Terlambat:</label>
                                        <input type="number" class="form-control text-dark" id="rentangHari"
                                            name="hariterlambat" placeholder="Jumlah Hari Terlambat" required disabled>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-12">
                                        <div id="alertdenda">
                                            <div class="alert alert-danger" role="alert">
                                                <div class="iq-alert-text">
                                                    <h5 class="alert-heading">Catatan Denda!</h5>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                {{-- hidden --}}
                                <input type="number" class="form-control" name="totalDendaSebenarnya" id="total_denda_sebenarnya"
                                            placeholder="Total Denda Semua" style="display: none">
                                            {{-- hidden --}}
                                <div class="row">
                                    <div class="form-group col-md-12" id="totaldenda" style=" display: none;">
                                        <label for="vpass">Total Denda:</label>
                                        <input type="number" class="form-control" name="totalDenda"
                                            placeholder="Total Denda Buku Rusak   " min="15000" max="25000"
                                            step="1">
                                    </div>

                                </div>

                                <div class="row">
                                    <div class="form-group col-md-12" id="kalkulasidenda" style=" display: none;">
                                        <label for="vpass">Total Denda:</label>
                                    </div>
                                </div>
                                <hr>
                                <table id="telat-modal-table" class="table table-bordered mt-2 mb-2" role="grid"
                                    aria-describedby="user-list-page-info" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th class="text-left">Cover</th>
                                            <th>Nama Buku</th>
                                            <th class="text-left">Penulis</th>
                                            <th class="text-left">Penerbit</th>
                                            <th class="text-left">Harga Buku</th>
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
            var tablePeminjaman = $('#pengembalian-table').DataTable({
                pageLength: 5,
                lengthMenu: [5, 10, 25, 50, {
                    label: 'All',
                    value: -1
                }]
            });

            var tablePenerimaan = $('#telat-table').DataTable({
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

        $('#modalTelatPengembalian').on('show.bs.modal', function(event) {
            var button = $(event.relatedTarget);
            var peminjamanId = button.data('peminjaman_id');
            var actionUrl = "{{ route('transaksi.pengembalian.approval_pengembalian_telat', ':id') }}";
            actionUrl = actionUrl.replace(':id', peminjamanId);
            $('#approvalNya').attr('action', actionUrl);


            if ($.fn.DataTable.isDataTable('#telat-modal-table')) {
                $('#telat-modal-table').DataTable().destroy();
            }

            $('#telat-modal-table tbody').empty();

            $.ajax({
                url: "/transaksi/pengembalian/detail_telat/" + peminjamanId,
                type: "GET",
                success: function(response) {
                    console.log(response);

                    $('#telat-modal-table tbody').empty();

                    // Populate table with book data
                    var book = response.buku;
                    var coverImageUrl = '{{ asset('storage/') }}' + '/' + book.cover;
                    var row = '<tr>' +
                        '<td class="text-center"><img src="' + coverImageUrl +
                        '" alt="Cover Image" class="img-thumbnail" style="width: 100px;"></td>' +
                        '<td>' + book.judul + '</td>' +
                        '<td>' + book.penulis + '</td>' +
                        '<td>' + book.penerbit + '</td>' +
                        '<td class"text-center">' + book.harga + '</td>' +
                        '</tr>';
                    $('#telat-modal-table tbody').append(row);

                    // Initialize DataTable
                    if ($.fn.DataTable.isDataTable('#telat-modal-table')) {
                        $('#telat-modal-table').DataTable().destroy();
                    }
                    $('#telat-modal-table').DataTable({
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
                    var rentangHari = button.data('rentang_hari');
                    var hargaBuku = button.data('harga_buku');
                    var modal = $(event.target);

                    modal.find('#kodePeminjaman').val(kodePeminjaman);
                    modal.find('#namaPeminjam').val(namaPeminjam);
                    modal.find('#emailUser').val(emailUser);
                    modal.find('#tanggalPeminjaman').val(tanggalPeminjaman);
                    modal.find('#tanggalPengembalian').val(tanggalPengembalian);
                    modal.find('#statusPeminjaman').val(statusPeminjaman);
                    modal.find('#jumlahBuku').val(jumlahBuku);
                    modal.find('#rentangHari').val(rentangHari);
                    

                    function populateAlertDenda(hargaBuku) {
                        var formattedPrice = new Intl.NumberFormat('id-ID', {
                            style: 'currency',
                            currency: 'IDR',
                            minimumFractionDigits: 0,
                            maximumFractionDigits: 0,
                        }).format(hargaBuku);
                        var htmlContent = `
                            <strong>Denda Buku Hilang: ${formattedPrice}.</strong> Jika buku hilang, total denda akan sesuai dengan harga bukunya dan otomatis ditambahkan kedalam tagihan denda.<br>
                            <strong>Denda Buku Rusak:</strong> Jika buku rusak, berikan denda: <br>
                            1. Jika rusak ringan, berikan denda sebesar <strong>Rp15.000.</strong><br>
                            2. Jika rusak sedang, berikan denda sesuai dengan perkiraan kerusakan.<br>
                            3. Jika rusak parah, berikan denda maksimal <strong>Rp25.000.</strong><br>
                            <strong>Denda Telat Pengembalian: Rp.3.000.</strong> Jika pengembalian telat dari tanggal yang telah disetujui maka pelaku wajib membayar denda <strong>Rp.3.000/hari</strong> sesuai dengan selisih rentang hari sekarang dengan tanggal pengembalian<br>
                            Diharapkan kejujurannya dalam memberikan denda sesuai dengan aturan yang berlaku. Terima kasih atas perhatiannya.
                        `;
                        $('#alertdenda').html(htmlContent);
                    }

                    function populateAlertDenda2(rentangHari, hargaBuku) {
                        $('#kategori_denda').change(function() {
                            $('#kalkulasidenda').show();
                            var selectedValue = $(this).val();
                            var totalDenda = 0;
                            var formattedTotalDenda = '';
                            if (selectedValue === 'buku_rusak') {
                                // Jika kategori denda adalah "Buku Rusak"
                                // total denda = harga buku rusak + (jumlah hari terlambat * tarif denda per hari)
                                // Event listener for input field change
                                $('#totaldenda input[name="totalDenda"]').on('input',
                            function() {
                                    // Get the value of hargaBukuRusak from the input field
                                    var hargaBukuRusak = parseInt($(this).val());
                                    formattedBukuRusak = new Intl.NumberFormat(
                                    'id-ID', {
                                        style: 'currency',
                                        currency: 'IDR',
                                        minimumFractionDigits: 0,
                                        maximumFractionDigits: 0,
                                    }).format(hargaBukuRusak);


                                    var totalDenda = hargaBukuRusak + (rentangHari *
                                        3000);

                                    var formattedTotalDenda = new Intl.NumberFormat(
                                        'id-ID', {
                                            style: 'currency',
                                            currency: 'IDR',
                                            minimumFractionDigits: 0,
                                            maximumFractionDigits: 0,
                                        }).format(totalDenda);

                                    // Update the HTML content dynamically
                                    $('#kalkulasidenda').html(`
                                    <p>Total denda untuk buku rusak adalah:<br>
                                    (Harga buku rusak) + (Jumlah hari terlambat * Tarif denda per hari)<br>
                                    Kalkulasi Denda: <strong>${formattedBukuRusak} + (${rentangHari} hari x Rp.3.000.)</strong><br>
                                    Total Denda: <strong>${formattedTotalDenda}</strong></p>
                                `);
                                modal.find('#total_denda_sebenarnya').val(totalDenda);
                                });

                                // Trigger the input event to calculate total denda based on the default value
                                $('#totaldenda input[name="totalDenda"]').trigger('input');
                            } else if (selectedValue === 'buku_hilang') {
                                // Jika kategori denda adalah "Buku Hilang"
                                // total denda = harga buku yang hilang + (jumlah hari terlambat * tarif denda per hari)
                                totalDenda = hargaBuku + (rentangHari * 3000);
                                formattedTotalDenda = new Intl.NumberFormat('id-ID', {
                                    style: 'currency',
                                    currency: 'IDR',
                                    minimumFractionDigits: 0,
                                    maximumFractionDigits: 0,
                                }).format(totalDenda);
                                formattedHargaBuku = new Intl.NumberFormat('id-ID', {
                                    style: 'currency',
                                    currency: 'IDR',
                                    minimumFractionDigits: 0,
                                    maximumFractionDigits: 0,
                                }).format(hargaBuku);
                                $('#kalkulasidenda').html(`
                                    <p>Total denda untuk buku hilang adalah:<br>
                                    Harga buku yang hilang + ( Jumlah hari terlambat x Tarif denda per hari ) <br>
                                    Kalkulasi Denda: <strong> ${formattedHargaBuku} + ( ${rentangHari} hari * Rp.3.000.) </strong><br>
                                    Total Denda: <strong> ${formattedTotalDenda} </strong></p>
                                `);
                                modal.find('#total_denda_sebenarnya').val(totalDenda);
                            } else if (selectedValue === 'telat_pengembalian') {
                                // Jika kategori denda adalah "Telat Pengembalian"
                                // total denda = jumlah hari terlambat * tarif denda per hari
                                totalDenda = rentangHari * 3000;
                                formattedTotalDenda = new Intl.NumberFormat('id-ID', {
                                    style: 'currency',
                                    currency: 'IDR',
                                    minimumFractionDigits: 0,
                                    maximumFractionDigits: 0,
                                }).format(totalDenda);
                                $('#kalkulasidenda').html(`
                                    <p>Total denda untuk pengembalian telat adalah:<br>
                                    Jumlah hari terlambat x Tarif denda per hari <br>
                                    Kalkulasi Denda: <strong>${rentangHari} hari x Rp.3.000. </strong><br>
                                    Total Denda: <strong>${formattedTotalDenda}.</strong>
                                </p>
                                `);
                                modal.find('#total_denda_sebenarnya').val(totalDenda);
                            }

                            // Format total denda menjadi format mata uang Indonesia (Rupiah)
                            var formattedTotalDenda = new Intl.NumberFormat('id-ID', {
                                style: 'currency',
                                currency: 'IDR',
                                minimumFractionDigits: 0,
                                maximumFractionDigits: 0,
                            }).format(totalDenda);

                            // Menampilkan total denda dalam elemen dengan id "kalkulasidenda"
                            // var htmlContent =
                            //     `<strong>Total Denda: ${formattedTotalDenda}</strong>`;
                            // $('#kalkulasidenda').html(htmlContent);
                        });
                    }


                    var hargaBuku = button.data('harga_buku');
                    populateAlertDenda(hargaBuku);
                    populateAlertDenda2(rentangHari, hargaBuku);

                    $('#kategori_denda').change(function() {
                        var selectedValue = $(this).val();
                        if (selectedValue === 'buku_rusak') {
                            $('#totaldenda').show();
                            $('#garisdenda').show();

                        } else {
                            $('#totaldenda').hide();
                            $('#garisdenda').hide();
                        }
                    });

                },
                error: function(xhr, status, error) {
                    console.error(xhr.responseText);
                }
            });


        });

        $(document).ready(function() {
            $('#detailLabel').tooltip({
                title: "Approval Pengembalian",
                placement: "top"
            });
        });
    </script>
@endsection
