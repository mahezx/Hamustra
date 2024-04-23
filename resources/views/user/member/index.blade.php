@extends('layout.master')
@section('content-breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">User</li>
    <li class="breadcrumb-item active" aria-current="page">Member</li>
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
                                <h4 class="card-title">Data Member</h4>
                            </div>
                            <div class="user-list-files d-flex float-right">
                                <a href="{{route('user.export_member')}}" class="chat-icon-phone">
                                    <i class="ri-file-excel-2-line"></i>
                                </a>
                            </div>
                        </div>
                        <div class="iq-card-body">

                            <table id="user-list-table" class="table table-bordered mt-2 mb-2" role="grid"
                                aria-describedby="user-list-page-info" style="width:100%">
                                <thead>
                                    <tr>
                                        <th class="text-left">No</th>
                                        <th>Nama Lengkap</th>
                                        <th>Username</th>
                                        <th class="text-left">Nomor Telepon</th>
                                        <th>Role</th>
                                        <th>Status</th>
                                        <th>Created At</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($member as $item)
                                        <tr>
                                            <td class="text-center">{{ $loop->iteration }}</td>
                                            <td>{{ $item->nama_lengkap }}</td>
                                            <td>{{ $item->username }}</td>
                                            <td class="text-center">{{ $item->no_telepon }}</td>
                                            <td>{{ $item->roles->role }}</td>
                                            <td class="text-center">
                                                @if ($item->is_enable == true)
                                                    <span class="badge iq-bg-primary">Enabled</span>
                                                @elseif($item->is_enable == false)
                                                    <span class="badge iq-bg-danger">Disabled</span>
                                                @endif
                                            </td>

                                            <td class="text-center">
                                                {{ \Carbon\Carbon::parse($item->created_at)->locale('id')->translatedFormat('d/m/Y') }}
                                            </td>
                                            <td class="text-center">
                                                <div class="flex align-items-center list-user-action">
                                                    <a data-toggle="tooltip" data-placement="top" title=""
                                                        data-original-title="Detail"
                                                        href="{{ route('user.member.detail', $item->id) }}"><i
                                                            class="ri-file-list-line"></i></a>
                                                    <a data-toggle="tooltip" data-placement="top" title=""
                                                        data-original-title="Edit"
                                                        href="{{ route('user.member.edit', $item->id) }}"><i
                                                            class="ri-pencil-line"></i></a>
                                                    <a data-toggle="tooltip" data-placement="top" title=""
                                                        data-original-title="Delete" href="#"
                                                        onclick="confirmDelete('{{ route('user.member.delete', $item->id) }}')"><i
                                                            class="ri-delete-bin-line"></i></a>
                                                    <a data-toggle="tooltip" data-placement="top" title=""
                                                        data-original-title="{{$item->is_enable == true ? 'Disable' : 'Enable'}}"
                                                        href="#" data-status-url="/user/member/change_status/{{$item->id}}" data-is-active="{{$item->is_enable}}" class="status-btn"><i
                                                            class="ri-lock-line" class="status-btn"></i></a>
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
                                text: "User berhasil dihapus.",
                                icon: "success"
                            }).then(() => {
                                window.location.reload();
                            });
                        })
                        .catch(error => {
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

        $(document).ready(function () {
				$(document).on('click','.status-btn', async function (e) {
					e.preventDefault(); 

					var statusUrl = $(this).data('status-url');
					var isActive = $(this).data('is-active');
					var confirmationMessage = isActive == 1 ? 'Apakah kamu yakin untuk menonaktifkan akun ini?' : 'Apakah kamu yakin untuk mengaktifkan akun ini?';

					try {
						const editStatus = await new Promise((resolve, reject) => { 
							Swal.fire({
								title: 'Confirmation',
								text: confirmationMessage,
								icon: 'warning',
								showCancelButton: true,
								confirmButtonColor: '#3085d6',
								cancelButtonColor: '#d33',
								confirmButtonText: 'Yes, proceed!'
							}).then((result) => {
								if (result.isConfirmed) {
									$.ajax({
										url: statusUrl,
										type: 'POST',
										headers: {
                                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                           'Content-Type': 'application/json'
										},
										success: function (response) {
											
											Swal.fire({
												title: 'Success!',
												text: 'Account status has been updated.',
												icon: 'success',
												showConfirmButton: false,
												timer: 1500
											}).then(() => {
												location.reload();
											});
										},
										error: function (xhr, status, error) {
				
											Swal.fire({
												title: 'Error!',
												text: 'An error occurred while updating account status.',
												icon: 'error',
												confirmButtonText: 'OK'
											});
										},
									});
								}
							});
						});
					} catch (error) {
						console.error('Error update:', error);
						Swal.fire({
							icon: 'Error!',
							title: 'An error occurred while updating account status.',
							text: 'Error Update:' + error,
							customClass: {
								confirmButton: 'btn btn-primary'
							}
						});
					}
				});
			});

        

    </script>
@endsection
