<?php 
include ('config/config.php');
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>SB Admin 2 - Dashboard</title>

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">

</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.html">
                <div class="sidebar-brand-icon rotate-n-15">

                </div>
                <div class="sidebar-brand-text mx-3">Admin</div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item active">
                <a class="nav-link" href="#">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Admin</span></a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Nav Item - Charts -->
            <li class="nav-item">
                <a class="nav-link" href="index.php">
                    <i class="fas fa-fw fa-chart-area"></i>
                    <span>Main Website</span></a>
            </li>
                <li class="nav-item">
                <a class="nav-link" href="admin_add.php">
                    <i class="fas fa-fw fa-chart-area"></i>
                    <span>Tambah Data</span></a>
            </li>

            <!-- Nav Item - Tables -->
            <li class="nav-item">
                <a class="nav-link" href="admin.php">
                    <i class="fas fa-fw fa-table"></i>
                    <span>Dashboard</span></a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">

        </ul>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">



                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800 mt-5">Dashboard</h1>
                    </div>

                    <!-- Content Row -->
                    <div class="row">

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Jumlah Yang Zakat</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php
                                            $query = mysqli_query($koneksi, "SELECT COUNT(id_zakat) as Jumlah FROM tbl_zakat");

                                            $row = mysqli_fetch_assoc($query);
                                            echo $row['Jumlah'] . " Manusia";
                                            ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-calendar fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-warning shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                                Jumlah Beras</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php 
                                            
                                            $query = mysqli_query($koneksi, "SELECT SUM(Jumlah_Beras) as total FROM tbl_zakat");
                                            $row = mysqli_fetch_assoc($query);
                                            echo number_format($row['total'], 0, ',', '.') . " Kg " ;
                                            ?></div>
                                        </div>
                                        <div class="col-auto">
                                        <i class="fa-solid fa-bowl-food text-gray-300 fa-2x"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                                                <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Jumlah Uang</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php 
                                            
                                            $query = mysqli_query($koneksi, "SELECT SUM(jumlah_uang) as total FROM tbl_zakat");
                                            $row = mysqli_fetch_assoc($query);
                                            echo "Rp. " . number_format($row['total'], 0, ',', '.');
                                            ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
    


                    <!-- Content Row -->

                    <div class="row">
    <div class="container">
                    <div class="card shadow mb-4">
                        <div class="card-header bg-primary">
                            <h6 class="m-0 font-weight-bold text-white">Data Sudah Zakat</h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Name</th>
                                            <th>Jenis Zakat</th>
                                            <th>Jumlah Zakat (Rp)</th>
                                            <th>Jumlah Zakat (Beras)</th>
                                            <th>Metode</th>
                                            <th>Keterangan</th>
                                            <th>Tanggal</th>
                                            <th class="text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <?php 
                                    $no = 1;
                                    $data = mysqli_query($koneksi,"select * from tbl_zakat");
                                    ?>
                                    
                                    <?php foreach ($data as $row) { ?>
                                    <tbody>
                                        <tr>
                                            <td><?= $no++ ?></td>
                                            <td><?php echo $row['nama_pemberi']; ?></td>
                                            <td><?php echo $row['jenis_zakat']; ?></td>
                                            <td><?php echo "Rp. " . number_format($row['jumlah_uang'], 0, ',', '.'); ?></td>
                                            <td><?php echo $row['Jumlah_Beras']; ?></td>
                                            <td><?php echo $row['metode']; ?></td>
                                            <td><?php echo $row['tanggal']; ?></td>
                                            <td><?php echo $row['keterangan'];?></td>
                                            <td><a href="edit.php?id=<?php echo $row['id_zakat']; ?>" class="btn btn-sm btn-primary p-1 fw-bold">Edit</a>
                                                <a href="#" class="btn btn-danger fw-bold p-1" data-toggle="tooltip" onclick="confirmDelete(<?= $row['id_zakat']; ?>)" title="Hapus">Hapus</a>
                                        </tr>
                                        <tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div></div>
                        <!-- Pie Chart -->


                    <!-- Content Row -->


                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true"></span>
                    </button>
                </div>
                <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <a class="btn btn-primary" href="login.html">Logout</a>
                </div>
            </div>
        </div>
    </div>
    

    <script>
        function confirmDelete(id) {
            swal.fire({
                title: "Apakah Anda Yakin?",
                text: "Data yang dihapus tidak dapat dikembalikan!",
                icon: "warning",
                showDenyButton: true,
                showCancelButton: true,
                confirmButtonText: "Delete",
                denyButtonText: `Jangan Hapus`,
                cancelButtonText: "Batalkan",
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire("Deleted!", "", "success");
                    window.location = "config/delete.php?id=" + id;
                } else if (result.isDenied) {
                    Swal.fire("Data tidak dihapus", "", "info");
                }
            });
        }
    </script>

    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>

    <!-- Page level plugins -->
    <script src="vendor/chart.js/Chart.min.js"></script>

    <!-- Page level custom scripts -->
    <script src="js/demo/chart-area-demo.js"></script>
    <script src="js/demo/chart-pie-demo.js"></script>

</body>

</html>