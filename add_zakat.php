<?php
include ('config/config.php');
?>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="assets/fonts_login/icomoon/style.css">

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <link rel="stylesheet" href="assets1/css_login/owl.carousel.min.css">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="assets1/css_login/bootstrap.min.css">

    <!-- Style -->
    <link rel="stylesheet" href="assets1/css_login/style.css">

    <title>Zakat</title>
</head>

<body>

<a href="index.php" class="position-absolute top-0 right-0 btn btn-info m-4">Kembali</a>

    <div class="d-lg-flex half">

        <div class="container">
            <div class="row align-items-center justify-content-center">
                <div class="col-md-7">
                    <h3 class="pt-5 fw-bold text-center">Masuki Zakat</strong></h3>
                    <form method="POST">
                        <div class="form-group first">
                            <label for="username">Nama</label>
                            <input type="text" class="form-control" placeholder="Nama Anda" id="nama_pemberi"
                                name="nama_pemberi">
                        </div>
                        <div class="form-group first">
                            <label for="username">Jenis Zakat</label>
                            <select class="form-control" id="jenis_zakat" name="jenis_zakat">
                                <option>Zakat Mal</option>
                                <option>Zakat Fitrah</option>
                            </select>
                        </div>
                        <div class="form-group last mb-3">
                            <label for="no hp">Jumlah Uang (Rp)</label>
                            <input type="number" class="form-control"
                                placeholder="Jumlah Uang (0 jika tidak zakat uang)" id="jumlah_uang" name="jumlah_uang">
                        </div>
                        <div class="form-group last mb-3">
                            <label for="instansi">Jumlah Beras</label>
                            <input type="number" class="form-control"
                                placeholder="Jumlah Beras (0 jika tidak zakat beras)" id="Jumlah_Beras"
                                name="Jumlah_Beras">
                        </div>
                        <div class="form-group last mb-3">
                            <label for="bertemu">Metode</label>
                            <select class="form-control mb-3" id="metode" name="metode">
                                <option>Langsung</option>
                                <option>transfer</option>
                            </select>
                        </div>
                        <div class="form-group last mb-3">
                            <label for="tanggals">Tanggal</label>
                            <input type="date" class="form-control" placeholder="Tanggal Kunjungan" id="tanggal"
                                name="tanggal">
                        </div>
                        <div class="form-group last mb-3">
                            <label for="keperluan">Keterangan</label>
                            <input type="text" class="form-control" placeholder="Keterangan Anda" id="keterangan"
                                name="keterangan">
                        </div>
                        <button type="submit" class="btn btn-info btn-block">Submit</a>

                    </form>
                </div>
            </div>
        </div>
    </div>

    </div>


    <?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $nama_pemberi = $_POST['nama_pemberi'];
        $jenis_zakat = $_POST['jenis_zakat'];
        $jumlah_uang = $_POST['jumlah_uang'];
        $jumlah_beras = $_POST['Jumlah_Beras'];
        $metode = $_POST['metode'];
        $tanggal = $_POST['tanggal'];
        $keterangan = $_POST['keterangan'];


        $query = "INSERT INTO tbl_zakat (nama_pemberi, jenis_zakat, jumlah_uang, jumlah_beras, metode, tanggal, keterangan) VALUES ('$nama_pemberi', '$jenis_zakat', '$jumlah_uang', '$jumlah_beras', '$metode', '$tanggal', '$keterangan')";
        $result = mysqli_query($koneksi, $query);

        if ($result) {
                        echo "<script>
        Swal.fire({
            title: 'Good job!',
            text: 'Data Berhasil Disimpan!',
            icon: 'success'
        }).then(() => {
            window.location.href = 'index.php';
        });
    </script>";
                    }
    }

    ?>



    <script src="assets1/js/jquery-3.3.1.min.js"></script>
    <script src="assets1/js/popper.min.js"></script>
    <script src="assets1/js/bootstrap.min.js"></script>
    <script src="assets1/js/main.js"></script>

</body>

</html>