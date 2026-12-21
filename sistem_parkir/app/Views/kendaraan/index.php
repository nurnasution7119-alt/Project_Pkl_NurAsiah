
<div class="container-fluid">

    <div class="row page-titles">
        <div class="col-sm-6">
            <h4>Data Kendaraan</h4>
            <p class="mb-0">Kelola data kendaraan yang menggunakan area parkir.</p>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">

                <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
                    <div>
                        <h4 class="card-title mb-1">Daftar Kendaraan</h4>
                        <span class="text-muted">Informasi kendaraan terdaftar</span>
                    </div>

                    <button type="button" class="btn btn-primary mt-2 mt-md-0">
                        <i class="fa fa-plus me-2"></i>
                        Tambah Kendaraan
                    </button>
                </div>

                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-5 ms-auto">
                            <div class="input-group">
                                <input type="text" class="form-control"
                                    placeholder="Cari nomor polisi atau jenis kendaraan...">
                                <button class="btn btn-primary" type="button">
                                    <i class="fa fa-search"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead class="table-light">
                                <tr>
                                    <th width="60">No</th>
                                    <th>Nomor Polisi</th>
                                    <th>Jenis Kendaraan</th>
                                    <th width="150">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td colspan="4" class="text-center py-4">
                                        <i class="fa fa-car fa-2x text-muted mb-2"></i>
                                        <p class="mb-0">Belum ada data kendaraan.</p>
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
