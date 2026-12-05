
<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>

<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">
        Data Customer
    </h1>

    <div class="card shadow mb-4">

        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-danger">
                Daftar Customer Rental Mobil ARTA
            </h6>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover"
                       width="100%" cellspacing="0">

                    <thead class="text-white" style="background-color: #8b0000;">
    <tr>
        <th>No</th>
        <th>Nama Customer</th>
        <th>Username</th>
        <th>NIK</th>
        <th>Telepon</th>
        <th>Alamat</th>
    </tr>
</thead>

<tbody>
    <?php if (!empty($customer)): ?>
        <?php $no = 1; ?>

        <?php foreach ($customer as $c): ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= html_escape($c->nama); ?></td>
                <td><?= html_escape($c->username ?? '-'); ?></td>
                <td><?= html_escape($c->nik ?: '-'); ?></td>
                <td><?= html_escape($c->telepon ?: '-'); ?></td>
                <td><?= html_escape($c->alamat ?: '-'); ?></td>
            </tr>
        <?php endforeach; ?>

    <?php else: ?>
        <tr>
            <td colspan="6" class="text-center">
                Belum ada data customer.
            </td>
        </tr>
    <?php endif; ?>
</tbody>

                </table>

            </div>

        </div>
    </div>
</div>
