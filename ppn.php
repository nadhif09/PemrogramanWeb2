<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Perhitungan PPN 11%</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-primary text-white text-center">
            <h4>Program Perhitungan PPN 11%</h4>
        </div>
        <div class="card-body">

            <form method="post">
                <div class="mb-3">
                    <label class="form-label">Nama Barang</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Harga</label>
                    <input type="number" name="harga" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Qty</label>
                    <input type="number" name="qty" class="form-control" required>
                </div>

                <button type="submit" name="hitung" class="btn btn-success w-100">
                    Hitung Total
                </button>
            </form>

            <?php
            // Fungsi menghitung subtotal
            function hitungSubtotal($harga, $qty) {
                return $harga * $qty;
            }

            if(isset($_POST['hitung'])){

                $nama  = $_POST['nama'];
                $harga = $_POST['harga'];
                $qty   = $_POST['qty'];

                $subtotal = hitungSubtotal($harga, $qty);
                $ppn = $subtotal * 0.11;
                $total = $subtotal + $ppn;
            ?>

            <hr>

            <h5 class="text-center mb-3">Hasil Perhitungan</h5>

            <table class="table table-bordered">
                <tr>
                    <th>Nama Barang</th>
                    <td><?= $nama ?></td>
                </tr>
                <tr>
                    <th>Harga</th>
                    <td>Rp <?= number_format($harga,0,",",".") ?></td>
                </tr>
                <tr>
                    <th>Qty</th>
                    <td><?= $qty ?></td>
                </tr>
                <tr>
                    <th>Subtotal</th>
                    <td>Rp <?= number_format($subtotal,0,",",".") ?></td>
                </tr>
                <tr>
                    <th>PPN 11%</th>
                    <td>Rp <?= number_format($ppn,0,",",".") ?></td>
                </tr>
                <tr class="table-success">
                    <th>Total Bayar</th>
                    <th>Rp <?= number_format($total,0,",",".") ?></th>
                </tr>
            </table>

            <?php } ?>

        </div>
    </div>
</div>

</body>
</html>