        @extends('layout.master')
        @section('content-breadcrumb')
            <li class="breadcrumb-item active" aria-current="page">Home</li>
        @endsection
        @section('content')
            <!-- Page Content  -->
            <div id="content-page" class="content-page">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-6 col-lg-3">
                            <div class="iq-card iq-card-block iq-card-stretch iq-card-height overflow-hidden">
                                <div class="iq-card-body pb-4">
                                    <div class="rounded-circle iq-card-icon iq-bg-primary"><i class="ri-book-2-line"></i>
                                    </div>
                                    <span class="float-right line-height-6">Total Buku</span>
                                    <div class="clearfix"></div>
                                    <div class="text-center">
                                        <h2 class="mb-0"><span class="counter">650</span></h2>
                                        <p class="mb-0 text-secondary line-height"><i
                                                class="ri-arrow-up-line text-success mr-1"></i><span
                                                class="text-success">10%</span> Increased</p>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <div class="iq-card iq-card-block iq-card-stretch iq-card-height overflow-hidden">
                                <div class="iq-card-body pb-4">
                                    <div class="rounded-circle iq-card-icon iq-bg-warning"><i class="ri-group-line"></i>
                                    </div>
                                    <span class="float-right line-height-6">Total Member</span>
                                    <div class="clearfix"></div>
                                    <div class="text-center">
                                        <h2 class="mb-0"><span class="counter">4500</span></h2>
                                        <p class="mb-0 text-secondary line-height"><i
                                                class="ri-arrow-up-line text-success mr-1"></i><span
                                                class="text-success">20%</span> Increased</p>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <div class="iq-card iq-card-block iq-card-stretch iq-card-height overflow-hidden">
                                <div class="iq-card-body pb-4">
                                    <div class="rounded-circle iq-card-icon iq-bg-success"><i
                                            class="las la-exchange-alt"></i></div>
                                    <span class="float-right line-height-6">Total Peminjaman</span>
                                    <div class="clearfix"></div>
                                    <div class="text-center">
                                        <h2 class="mb-0"><span class="counter">96.6</span><span>K</span></h2>
                                        <p class="mb-0 text-secondary line-height"><i
                                                class="ri-arrow-up-line text-success mr-1"></i><span
                                                class="text-success">30%</span> Increased</p>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <div class="iq-card iq-card-block iq-card-stretch iq-card-height overflow-hidden">
                                <div class="iq-card-body pb-4">
                                    <div class="rounded-circle iq-card-icon iq-bg-danger"><i
                                            class="ri-delete-bin-2-line"></i></div>
                                    <span class="float-right line-height-6">Total Buku Hilang</span>
                                    <div class="clearfix"></div>
                                    <div class="text-center">
                                        <h2 class="mb-0"><span class="counter">15.5</span><span>K</span></h2>
                                        <p class="mb-0 text-secondary line-height"><i
                                                class="ri-arrow-down-line text-danger mr-1"></i><span
                                                class="text-danger">10%</span> Increased</p>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="col-lg-8">
                            <div class="iq-card iq-card-block iq-card-stretch iq-card-height overflow-hidden">
                                <div class="iq-card-header d-flex justify-content-between">
                                    <div class="iq-header-title">
                                        <h4 class="card-title">Peminjaman Buku </h4>
                                    </div>
                                    <div class="iq-card-header-toolbar d-flex align-items-center">
                                        <ul class="nav nav-pills">
                                            <li class="nav-item">
                                                <span class="nav-link active">2024</span>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="iq-card-body">
                                    <div class="d-flex justify-content-around">
                                        <div class="price-week-box mr-5">
                                            <span>Current Week</span>
                                            <h2>$<span class="counter">180</span> <i
                                                    class="ri-funds-line text-success font-size-18"></i></h2>
                                        </div>
                                        <div class="price-week-box">
                                            <span>Previous Week</span>
                                            <h2>$<span class="counter">52.55</span><i
                                                    class="ri-funds-line text-danger font-size-18"></i></h2>
                                        </div>
                                    </div>
                                </div>
                                <div id="chart-5"></div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="iq-card iq-card-block iq-card-stretch iq-card-height animation-card">
                                <div class="iq-card-body p-0">
                                    <div class="an-text">
                                        <span>Quarterly Target </span>
                                        <h2 class="display-4 font-weight-bold">$<span>2M</span></h2>
                                    </div>
                                    <div class="an-img">
                                        <div class="bodymovin" data-bm-path="images/small/data.json" data-bm-renderer="svg"
                                            data-bm-loop="true"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="iq-card">
                                <div class="iq-card-header d-flex justify-content-between">
                                    <div class="iq-header-title">
                                        <h4 class="card-title">Table Peminjaman Buku</h4>
                                    </div>
                                </div>
                                <div class="iq-card-body">
                                    <div class="table-responsive">
                                        <table class="table mb-0 table-borderless">
                                            <thead>
                                                <tr>
                                                    <th scope="col">No</th>
                                                    <th scope="col">Nama Peminjam</th>
                                                    <th scope="col" class="text-center">Tanggal Peminjaman</th>
                                                    <th scope="col" class="text-center">Tanggal Pengembalian</th>
                                                    <th scope="col" class="text-center">Jumlah Buku</th>
                                                    <th scope="col" class="text-center">Status</th>
                                                    <th scope="col" class="text-center">Action</th>

                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>1</td>
                                                    <td>Mahesa Alfian Dhika</td>
                                                    <td class="text-center">30/04/2024</td>
                                                    <td class="text-center">08/05/2024</td>
                                                    <td class="text-center">17 Buku</td>
                                                    <td class="text-center">
                                                        <div class="badge badge-pill badge-success">Moving</div>
                                                    </td>
                                                    <td class="text-center">
                                                        <div class="flex align-items-center list-user-action">
                                                            <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Detail" href="#"><i class="ri-file-list-line"></i></a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>2</td>
                                                    <td>Mahesa Alfian Dhika</td>
                                                    <td class="text-center">30/04/2024</td>
                                                    <td class="text-center">08/05/2024</td>
                                                    <td class="text-center">17 Buku</td>
                                                    <td class="text-center">
                                                        <div class="badge badge-pill badge-success">Moving</div>
                                                    </td>
                                                    <td class="text-center">
                                                        <div class="flex align-items-center list-user-action">
                                                            <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Detail" href="#"><i class="ri-file-list-line"></i></a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>3</td>
                                                    <td>Mahesa Alfian Dhika</td>
                                                    <td class="text-center">30/04/2024</td>
                                                    <td class="text-center">08/05/2024</td>
                                                    <td class="text-center">17 Buku</td>
                                                    <td class="text-center">
                                                        <div class="badge badge-pill badge-success">Moving</div>
                                                    </td>
                                                    <td class="text-center">
                                                        <div class="flex align-items-center list-user-action">
                                                            <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Detail" href="#"><i class="ri-file-list-line"></i></a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>4</td>
                                                    <td>Mahesa Alfian Dhika</td>
                                                    <td class="text-center">30/04/2024</td>
                                                    <td class="text-center">08/05/2024</td>
                                                    <td class="text-center">17 Buku</td>
                                                    <td class="text-center">
                                                        <div class="badge badge-pill badge-success">Moving</div>
                                                    </td>
                                                    <td class="text-center">
                                                        <div class="flex align-items-center list-user-action">
                                                            <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Detail" href="#"><i class="ri-file-list-line"></i></a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>5</td>
                                                    <td>Mahesa Alfian Dhika</td>
                                                    <td class="text-center">30/04/2024</td>
                                                    <td class="text-center">08/05/2024</td>
                                                    <td class="text-center">17 Buku</td>
                                                    <td class="text-center">
                                                        <div class="badge badge-pill badge-success">Moving</div>
                                                    </td>
                                                    <td class="text-center">
                                                        <div class="flex align-items-center list-user-action">
                                                            <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Detail" href="#"><i class="ri-file-list-line"></i></a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Page Content - END -->
        @endsection
