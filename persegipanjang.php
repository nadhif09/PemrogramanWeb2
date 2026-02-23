<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Perhitungan Persegi Panjang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<?php

class PersegiPanjang {

    public $panjang;
    public $lebar;

    public function __construct($panjang, $lebar) {
        $this->panjang = $panjang;
        $this->lebar = $lebar;
    }

    public function hitungLuas() {
        return $this->panjang * $this->lebar;
    }

    public function hitungKeliling() {
        return 2 * ($this->panjang + $this->lebar);
    }
}

// Membuat object
$pp = new PersegiPanjang(10, 5);

$luas = $pp->hitungLuas();
$keliling = $pp->hitungKeliling();

?>

<div class="container mt-5 d-flex justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-lg">
            <div class="card-header bg-success text-white text-center">
                <h4>Perhitungan Persegi Panjang</h4>
            </div>
            <div class="card-body">
                <p><strong>Panjang :</strong> <?= $pp->panjang ?></p>
                <p><strong>Lebar :</strong> <?= $pp->lebar ?></p>
                <hr>
                <p><strong>Luas :</strong> <?= $luas ?></p>
                <p><strong>Keliling :</strong> <?= $keliling ?></p>
            </div>
        </div>
    </div>
</div>

</body>
</html>