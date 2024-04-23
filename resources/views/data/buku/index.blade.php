@extends('layout.master')
@section('content-breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Data</li>
    <li class="breadcrumb-item active" aria-current="page">Buku</li>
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
                                <h4 class="card-title">Data Buku</h4>
                            </div>
                            <div class="user-list-files d-flex float-right">
                                <a href="{{ route('data.buku.create') }}">Add +</a>
                                <a href="#" data-toggle="modal" data-target="#importModal" class="chat-icon-phone">
                                    Import <i class="ri-file-excel-2-line"></i>
                                </a>
                                <a href="{{ route('data.buku.export_buku') }}"  class="chat-icon-phone">
                                    Export <i class="ri-file-excel-2-line"></i>
                                </a>
                                
                            </div>
                        </div>

                        
                        <div class="iq-card-body">
                            <table id="user-list-table" class="table table-bordered mt-2 mb-2" role="grid"
                                aria-describedby="user-list-page-info" style="width:100%">
                                <thead>
                                    <tr>
                                        <th class="text-left">No</th>
                                        <th class="text-left">Judul Buku</th>
                                        <th class="text-left">Penulis</th>
                                        <th class="text-left">Penerbit</th>
                                        <th class="text-left">Harga Buku</th>
                                        <th class="text-left">Jumlah Buku</th>
                                        <th class="text-left">Created At</th>
                                        <th class="text-left">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($buku as $item)
                                        <tr>
                                            <td class="text-center">{{ $loop->iteration }}</td>
                                            <td>{{ $item->judul }}</td>
                                            <td>{{ $item->penulis }}</td>
                                            <td>{{ $item->penerbit }}</td>
                                            <td class="text-center">{{ $item->harga }}</td>
                                            <td class="text-center">{{ $item->stokBuku->jumlah_buku }}</td>
                                            <td class="text-center">
                                                {{ \Carbon\Carbon::parse($item->created_at)->locale('id')->translatedFormat('d/m/Y') }}
                                            </td>
                                            <td class="text-center">
                                                <div class="flex align-items-center list-user-action">
                                                    <a data-toggle="tooltip" data-placement="top" title=""
                                                        data-original-title="Detail"
                                                        href="{{ route('data.buku.detail', $item->id) }}"><i
                                                            class="ri-file-list-line"></i></a>
                                                    <a data-toggle="tooltip" data-placement="top" title=""
                                                        data-original-title="Edit"
                                                        href="{{ route('data.buku.edit', $item->id) }}"><i
                                                            class="ri-pencil-line"></i></a>
                                                    <a data-toggle="tooltip" data-placement="top" title=""
                                                        data-original-title="Delete" href="#"
                                                        onclick="confirmDelete('{{ route('data.buku.delete', $item->id) }}')"><i
                                                            class="ri-delete-bin-line"></i></a>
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
    <!-- Modal -->
    <div class="modal fade" id="importModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <form action="{{route('data.buku.import_buku')}}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                   <div class="modal-header">
                      <h5 class="modal-title" id="exampleModalLabel">Import Buku</h5>
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                      </button>
                   </div>
                   <div class="modal-body">
                     <div class="form-group">
                            <label for="fname">Template Import Data Buku:</label>
                            <br>
                            <a href="{{route('data.buku.download_template_import_buku')}}">
                                <button type="button" class="btn btn-primary">Download Template</button>
                            </a>
                            <br>
                            <br>

                        <input type="file" class="form-control-file" id="import_file" name="importFile">
                     </div>
                   </div>
                   <div class="modal-footer">
                      <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                      <button type="submit" class="btn btn-primary">Submit</button>
                   </div>
                </div>
             </div>
        </form>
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
                                text: "Buku berhasil dihapus.",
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

       

    </script>
@endsection
