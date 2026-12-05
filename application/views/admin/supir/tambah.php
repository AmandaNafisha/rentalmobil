
<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">Tambah Supir</h1>

    <div class="card shadow mb-4">

        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                Form Tambah Supir
            </h6>
        </div>

        <div class="card-body">

            <form action="<?= base_url('supir/simpan'); ?>" method="post">

                <div class="form-group">
                    <label>Nama Supir</label>
                    <input type="text"
                           name="nama"
                           class="form-control"
                           placeholder="Masukkan nama supir"
                           required>
                </div>

                <div class="form-group">
                    <label>Nomor Telepon</label>
                    <input type="text"
                           name="telepon"
                           class="form-control"
                           placeholder="Masukkan nomor telepon"
                           required>
                </div>

                <div class="form-group">
                    <label>Alamat</label>
                    <textarea name="alamat"
                              class="form-control"
                              rows="3"
                              placeholder="Masukkan alamat supir"
                              required></textarea>
                </div>

                <div class="form-group">
                    <label>Status Supir</label>
                    <select name="status" class="form-control" required>
                        <option value="">-- Pilih Status --</option>
                        <option value="Tersedia">Tersedia</option>
                        <option value="Tidak Tersedia">Tidak Tersedia</option>
                    </select>
                </div>

                <hr>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan
                </button>

                <a href="<?= base_url('supir'); ?>" class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>
    </div>

</div>
