<!DOCTYPE html>
<html>
<head>
    <title>Data Pemesanan</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            margin:20px;
            background:#f4f4f4;
        }

        .container{
            background:white;
            padding:20px;
            border-radius:10px;
            box-shadow:0 0 10px rgba(0,0,0,0.1);
        }

        h2{
            margin-bottom:20px;
        }

        table{
            width:100%;
            border-collapse:collapse;
            margin-top:20px;
        }

        table, th, td{
            border:1px solid #ddd;
        }

        th{
            background:#007bff;
            color:white;
            padding:10px;
        }

        td{
            padding:10px;
            text-align:center;
        }
    </style>
</head>
<body>

<div class="container">

    <h2>Data Pemesanan Mobil</h2>

    <table>

        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Customer</th>
                <th>ID Mobil</th>
                <th>Tanggal Sewa</th>
                <th>Tanggal Kembali</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>

        <?php if(!empty($pemesanan)){ ?>

            <?php foreach($pemesanan as $p){ ?>

            <tr>
                <td><?= $p->id_pemesanan; ?></td>
                <td><?= $p->nama_customer; ?></td>
                <td><?= $p->id_mobil; ?></td>
                <td><?= $p->tanggal_sewa; ?></td>
                <td><?= $p->tanggal_kembali; ?></td>
                <td><?= $p->status; ?></td>
            </tr>

            <?php } ?>

        <?php } else { ?>

            <tr>
                <td colspan="6">
                    Belum ada data pemesanan
                </td>
            </tr>

        <?php } ?>

        </tbody>

    </table>

</div>

</body>
</html>