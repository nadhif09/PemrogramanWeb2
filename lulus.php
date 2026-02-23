<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Perhitungan Nilai Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white text-center">
            <h4>Program Nilai Mahasiswa</h4>
        </div>
        <div class="card-body">

            <form method="post">
                <?php for($i=1; $i<=5; $i++) { ?>
                    <div class="mb-3">
                        <label class="form-label">Nilai <?= $i ?></label>
                        <input type="number" name="nilai[]" class="form-control" required>
                    </div>
                <?php } ?>

                <button type="submit" name="proses" class="btn btn-success w-100">
                    Hitung Rata-rata
                </button>
            </form>

            <?php
            if(isset($_POST['proses'])){

                $nilai = $_POST['nilai'];
                $jumlah = array_sum($nilai);
                $rata = $jumlah / count($nilai);

                if($rata >= 75){
                    $status = "Lulus";
                    $warna = "success";
                } else {
                    $status = "Tidak Lulus";
                    $warna = "danger";
                }
            ?>

            <hr>

            <h5 class="text-center">Hasil</h5>

            <table class="table table-bordered mt-3">
                <tr>
                    <th>Nilai</th>
                    <td><?= implode(", ", $nilai) ?></td>
                </tr>
                <tr>
                    <th>Rata-rata</th>
                    <td><?= number_format($rata,2) ?></td>
                </tr>
                <tr class="table-<?= $warna ?>">
                    <th>Status</th>
                    <th><?= $status ?></th>
                </tr>
            </table>

            <?php } ?>

        </div>
    </div>
</div>

</body>
</html>