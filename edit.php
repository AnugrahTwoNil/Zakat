<?php 
include ('config/config.php');
include ('header.php');

$id = $_GET['id'] ?? null;
if ($id) {
    $qeeer = mysqli_query($koneksi, "SELECT * FROM tbl_zakat WHERE id_zakat = '$id'");
    $zakat = mysqli_fetch_assoc($qeeer);
} 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nama = $_POST['nama_pemberi'];
    $jenis_zakat = $_POST['jenis_zakat'];
    $jumlah_uang = $_POST['jumlah_uang'];
    $jumlah_beras = $_POST['jumlah_beras'];
    $metode = $_POST['metode'];
    $tanggal = $_POST['tanggal'];
    $keterangan = $_POST['keterangan'];

    $sql = "UPDATE tbl_zakat SET 
        nama_pemberi = '$nama',
        jenis_zakat = '$jenis_zakat',
        jumlah_uang = '$jumlah_uang',
        jumlah_beras = '$jumlah_beras',
        metode = '$metode',
        tanggal = '$tanggal',
        keterangan = '$keterangan'
        WHERE id_zakat = '$id'";

    $query = mysqli_query($koneksi, $sql);}
    ?>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="../assets/fonts_login/icomoon/style.css">

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <link rel="stylesheet" href="../assets1/css_login/owl.carousel.min.css">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="../assets1/css_login/bootstrap.min.css">

    <!-- Style -->
    <link rel="stylesheet" href="../assets1/css_login/style.css">

    <title>Zakat</title>
</head>


<body>



    <div class="d-lg-flex half">

        <div class="container">
            <div class="row align-items-center justify-content-center">
                <div class="col-md-7 mt-5">
                    <h3>Edit Data Zakat</strong></h3>
                    <form method="POST">
                        <div class="form-group first">
                            <label for="username">Nama</label>
                            <input type="text" class="form-control" placeholder="Nama Anda" id="nama_pemberi" required value="<?= $zakat['nama_pemberi'] ?>"
                                name="nama_pemberi">
                        </div>
                        <div class="form-group first">
                            <label for="username">Jenis Zakat</label>
                            <select class="form-control" id="jenis_zakat" name="jenis_zakat">
                                <option value="Zakat Mal" <?= ($zakat['jenis_zakat'] === 'Zakat Mal') ? 'selected' : '' ?>>Zakat Mal</option>
                                <option value="Zakat Fitrah" <?= ($zakat['jenis_zakat'] === 'Zakat Fitrah') ? 'selected' : '' ?>>Zakat Fitrah</option>
                            </select>
                        </div>
                        <div class="form-group last mb-3">
                            <label for="no hp">Jumlah Uang (Rp)</label>
                            <input type="number" class="form-control" min="0" required value="<?= $zakat['jumlah_uang']?>"
                                placeholder="Jumlah Uang (0 jika tidak zakat uang)" id="jumlah_uang" name="jumlah_uang">
                        </div>
                        <div class="form-group last mb-3">
                            <label for="instansi">Jumlah Beras</label>
                            <input type="number" class="form-control" min="0" required value="<?= $zakat['Jumlah_Beras']?>"
                                placeholder="Jumlah Beras (0 jika tidak zakat beras)" id="jumlah_beras"
                                name="jumlah_beras">
                        </div>
                        <div class="form-group last mb-3">
                            <label for="bertemu">Metode</label>
                            <select class="form-control mb-3" id="metode" name="metode">
                                <option value="Langsung" <?= ($zakat['metode'] === 'Langsung') ? 'selected' : '' ?>>Langsung</option>
                                <option value="transfer" <?= ($zakat['metode'] === 'transfer') ? 'selected' : '' ?>>Transfer</option>
                            </select>
                        </div>
                        <div class="form-group last mb-3">
                            <label for="tanggals">Tanggal</label>
                            <input type="date" class="form-control" placeholder="Tanggal Kunjungan" id="tanggal" required value="<?= $zakat['tanggal'] ?>"
                                name="tanggal">
                        </div>
                        <div class="form-group last mb-3">
                            <label for="keperluan">Keterangan</label>
                            <input type="text" class="form-control" placeholder="Keterangan Anda" id="keterangan" required value="<?= $zakat['keterangan']?>"
                                name="keterangan">
                        </div>
                        <button type="submit" class="btn btn-block btn-info mb-5">Submit</button>

                    </form>
                </div>
            </div>
        </div>
    </div>

    </div>

    <script src="assets/js/jquery-3.3.1.min.js"></script>
    <script src="assets/js/popper.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/js/main.js"></script>

</body>

</html>



<?php
include "config/config.php";


    if (isset($query) && $query) {
                        echo "<script>
        Swal.fire({
            title: 'Good job!',
            text: 'Data Berhasil Disimpan!',
            icon: 'success'
        }).then(() => {
            window.location.href = 'admin.php';
        });
    </script>";
                    }
                

?>

