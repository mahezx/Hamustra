@extends('layout.master')
@section('content-breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Data</li>
    <li class="breadcrumb-item active" aria-current="page">Kategori Buku</li>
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
                                <h4 class="card-title">Data Kategori Buku</h4>
                            </div>
                            <div class="user-list-files d-flex float-right">

                                <a href="#" data-toggle="modal" data-target="#createModal">Add +</a>
                            </div>
                        </div>
                        <div class="iq-card-body">

                            <table id="user-list-table" class="table table-bordered mt-2 mb-2" role="grid"
                                aria-describedby="user-list-page-info" style="width:100%">
                                <thead>
                                    <tr>
                                        <th class="text-left">No</th>
                                        <th class="text-left">Nama Kategori</th>
                                        <th class="text-left">Jumlah Buku</th>
                                        <th class="text-left">Created At</th>
                                        <th class="text-left">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($kategori_buku as $item)
                                        <tr>
                                            <td class="text-center">{{ $loop->iteration }}</td>
                                            <td>{{ $item->nama_kategori }}</td>
                                            <td class="text-center">{{ $item->jumlah_buku ?? 0 }}</td>
                                            <td class="text-center">
                                                {{ \Carbon\Carbon::parse($item->created_at)->locale('id')->translatedFormat('d/m/Y') }}
                                            </td>
                                            <td class="text-center">
                                                <div class="flex align-items-center list-user-action">
                                                    <a data-toggle="modal" data-target="#modalDetail" data-placement="top"
                                                        title="" data-original-title="Detail" href="#"
                                                        data-kategori_id="{{ $item->id }}"
                                                        data-kategori="{{ $item->nama_kategori }}"
                                                        data-jumlah_buku="{{ $item->jumlah_buku ?? 0 }}"
                                                        data-jumlah="{{ $item->buku_count }}" id="detailLabel"><i
                                                            class="ri-file-list-line"></i></a>
                                                    <a data-placement="top" title="Edit" href="#"
                                                        data-target="#editModal" data-toggle="modal"
                                                        data-KategoriId="{{ $item->id }}"
                                                        data-KategoriNama="{{ $item->nama_kategori }}">
                                                        <i class="ri-pencil-line" id="editLabel"></i>
                                                    </a>
                                                    <a data-toggle="tooltip" data-placement="top" title=""
                                                        data-original-title="Delete" href="#"
                                                        onclick="confirmDelete('{{ route('data.kategori_buku.delete', $item->id) }}')"><i
                                                            class="ri-delete-bin-line"></i></a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal - CREATE -->
    <div class="modal fade" id="createModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <form method="POST" action="{{ route('data.kategori_buku.store') }}">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalCenterTitle">Tambah Kategori Buku</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="fname">Nama Kategori Buku:</label>
                            <input type="text" class="form-control" id="kategori_buku" name="kategoriBuku"
                                placeholder="Kategori Buku" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- MODAL - EDIT --}}
    <div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <form id="editForm" method="POST" action="">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalCenterTitle">Edit Kategori Buku</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="kategori_buku">Nama Kategori Buku:</label>
                            <input type="text" class="form-control" id="kategori_buku" name="kategoriBuku" required>
                            <input type="hidden" id="kategori_id" name="kategori_id">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- MODAL DETAIL --}}
    <div class="modal fade bd-example-modal-xl" tabindex="-1" role="dialog" id="modalDetail" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detail Kategori Buku</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="iq-card-body">
                        <div class="new-user-info">

                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label for="altconno">Nama Kategori Buku</label>
                                    <input type="text" class="form-control text-dark" id="kategoriBuku"
                                        name="kategoribuku" placeholder="Kategori Buku" required disabled>
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="mobno">Jumlah Buku:</label>
                                    <input type="number" class="form-control text-dark" id="jumlahBuku"
                                        name="jumlahbuku" placeholder="Jumlah Buku" required disabled>
                                </div>
                            </div>
                            <hr>
                            <table id="kategoribuku-table" class="table table-bordered mt-2 mb-2" role="grid"
                                aria-describedby="user-list-page-info" style="width:100%">
                                <thead>
                                    <tr>
                                        <th class="text-left">No</th>
                                        <th>Nama Buku</th>
                                        <th class="text-center">Jumlah Buku</th>
                                    </tr>
                                </thead>
                                <tbody>

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Page Content - END -->

    <script>
        $(document).ready(function() {
            // Initialize DataTable
            var table = $('#user-list-table').DataTable();
            $('#dt-search-0').addClass('form-control-nya');
            $('.dt-length .form-control').removeClass('form-control');
            $('.dt-search .form-control').removeClass('form-control');
            $('.form-control-sm').removeClass('form-control-sm');
            $('#row justify-content-between ').addClass('align-items-center');
            $('#user-list-table_info').addClass('pt-0');
        });


        $('#modalDetail').on('show.bs.modal', function(event) {
            var button = $(event.relatedTarget);
            var kategoriId = button.data('kategori_id');

            // Destroy existing DataTable instance, if it exists
            if ($.fn.DataTable.isDataTable('#kategoribuku-table')) {
                $('#kategoribuku-table').DataTable().destroy();
            }

            // Clear existing table data
            $('#kategoribuku-table tbody').empty();

            // Fetch data from the server
            $.ajax({
                url: "/data/kategori_buku/detail/" + kategoriId,
                type: "GET",
                success: function(response) {
                    console.log(response); // Log the response data to the console

                    // Clear existing table data
                    $('#kategoribuku-table tbody').empty();

                    $.each(response, function(index, item) {
                        var row = '<tr>' +
                            '<td class="text-center">' + (index + 1) + '</td>' +
                            '<td>' + item.judul + '</td>';

                        if (item.stok_buku.jumlah_buku) {
                            row += '<td class="text-center">' + item.stok_buku.jumlah_buku +
                                '</td>';
                        } else {
                            row +=
                            '<td class="text-center" > 0 </td>'; // Or any placeholder value
                        }

                        row += '</tr>';
                        $('#kategoribuku-table tbody').append(row);
                    });

                    // Initialize DataTable
                    var table = $('#kategoribuku-table').DataTable({
                        "lengthMenu": [5, 10, 25],
                        "pageLength": 5,
                        "language": {
                            "emptyTable": "No data available in table"
                        }
                    });

                    // Add custom classes or modifications
                    $('#dt-search-0').addClass('form-control-nya');

                    $('.dt-length .form-control').removeClass('form-control');
                    $('.dt-search .form-control').removeClass('form-control');
                    $('.form-control-sm').removeClass('form-control-sm');
                    $('#row justify-content-between ').addClass('align-items-center');
                    $('#user-list-table_info').addClass('pt-0');

                    // Update modal inputs with the extracted data
                    var kategoriBuku = button.data('kategori');
                    var jumlahBuku = button.data('jumlah_buku');
                    var modal = $(event.target);
                    modal.find('#kategoriBuku').val(kategoriBuku);
                    modal.find('#jumlahBuku').val(jumlahBuku);
                },
                error: function(xhr, status, error) {
                    console.error(xhr.responseText);
                }
            });
        });







        //     $(document).ready(function() {
        //     // Function to handle when the detail button is clicked
        //     $('#detailLabel').click(function(e) {
        //         e.preventDefault();
        //         var categoryId = $(this).data('kategoriid');

        //         // AJAX request to fetch category details
        //         $.ajax({
        //             url: "{{ route('data.kategori_buku.detail', ['id' => ':id']) }}".replace(':id', categoryId),
        //             type: 'GET',
        //             success: function(response) {
        //                 // Populate modal fields with fetched data
        //                 $('#kategoriBuku').val(response.nama_kategori);
        //                 $('#jumlahBuku').val(response.jumlah_buku);

        //                 // Populate book details table
        //                 $('#bookDetails').empty(); // Clear existing data
        //                 $.each(response.books, function(index, book) {
        //                     var row = '<tr>' +
        //                         '<td>' + book.id + '</td>' +
        //                         '<td>' + book.title + '</td>' +
        //                         '</tr>';
        //                     $('#bookDetails').append(row);
        //                 });

        //                 // Show the modal
        //                 $('#modalDetail').modal('show');
        //             },
        //             error: function(xhr) {
        //                 console.error(xhr.responseText);
        //                 // Handle error
        //             }
        //         });
        //     });
        // });

        function confirmDelete(deleteUrl) {
            Swal.fire({
                title: "Apakah kamu yakin?",
                text: "Dengan menekan tombol Yes, data yang dipilih akan dihapus!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes!"
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(deleteUrl, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Content-Type': 'application/json',
                            },
                        })
                        .then(data => {
                            console.log(data);
                            Swal.fire({
                                title: "Terhapus!",
                                text: "Kategori buku berhasil dihapus.",
                                icon: "success"
                            }).then(() => {
                                window.location.reload();
                            });
                        })
                        .catch(error => {
                            // Handle error
                            console.error('There was a problem with the fetch operation:', error);
                            Swal.fire({
                                title: "Error",
                                text: "An error occurred while deleting the user.",
                                icon: "error"
                            });
                        });
                }
            });
        }

        $('#editModal').on('show.bs.modal', function(event) {
            var button = $(event.relatedTarget);
            var kategoriId = button.data('kategoriid');
            var kategoriNama = button.data('kategorinama');
            var modal = $(this);
            modal.find('.modal-body #kategori_buku').val(kategoriNama);
            modal.find('.modal-body #kategori_id').val(kategoriId);

            var formAction = '{{ route('data.kategori_buku.update', ':id') }}';
            formAction = formAction.replace(':id', kategoriId);
            modal.find('#editForm').attr('action', formAction);
        });


        $(document).ready(function() {
            $('#editLabel').tooltip({
                title: "Edit",
                placement: "top"
            });
        });

        $(document).ready(function() {
            $('#detailLabel').tooltip({
                title: "Detail",
                placement: "top"
            });
        });
    </script>
@endsection
