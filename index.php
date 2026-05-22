<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Cek Resi Indah Logistik Cargo</title>

    <!-- Custom fonts for this template-->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <style>
        .form-container {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
        }
    </style>
</head>

<body>

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                    <img src="img/logo_indah.jpg" alt="Cekresi.com - Lacak Paket All-in-One" title="Home" width="148" height="40">

                    <!-- Topbar Search -->
                    <form class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search">
                        <div class="input-group">
                            <input type="text" class="form-control bg-light border-0 small" placeholder="Search for..."
                                aria-label="Search" aria-describedby="basic-addon2">
                            <div class="input-group-append">
                                <button class="btn btn-primary" type="button">
                                    <i class="fas fa-search fa-sm"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </nav>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="col-lg-6 col-md-12 col-xs-12">
                        <center>
                            <br>
                            <h1>Cek Resi Indah Logistik Cargo</h1>
                            Contact center: Email: callcenter@indahlogistik.co.id<br>
                            Website: www.indahonline.com atau indahlogistik.co.id<br>
                            <br><br><br>
                        </center>
                    </div>
                    <div class="col-lg-6 col-md-12 col-xs-12 pb-5">
                        <center>
                            <form method="GET" action="#" onsubmit="showModal(event)">
                                <div class="row g-0">
                                    <div class="col-9"><!-- Input untuk nomor resi -->
                                        <input type="text" class="form-control" name="nomor_resi" id="nomor_resi" placeholder="Nomor Resi Pengiriman" required>
                                    </div>
                                    <div class="col-3"><!-- Tombol cek resi -->
                                        <button type="submit" class="btn btn-primary w-100">CEK RESI</button>
                                    </div>
                                </div>
                            </form>
                        </center>
                    </div>

                    <!-- Modal untuk menampilkan hasil cek resi -->
                    <div class="modal fade" id="resiModal" tabindex="-1" aria-labelledby="resiModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" style="max-width: 650px;">
                            <div class="modal-content border-0 shadow-lg" style="border-radius: 8px;">
                                <div class="modal-header text-white px-4 py-3" style="background-color: #4f74df; border-bottom: none; border-top-left-radius: 8px; border-top-right-radius: 8px;">
                                    <h5 class="modal-title font-weight-bold" id="resiModalLabel" style="font-size: 1.25rem;">Detail Resi</h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body bg-white px-4 py-2" id="modalBody">
                                    <p>Loading data...</p>
                                </div>
                                <div class="modal-footer border-0 bg-white px-4 pb-3 pt-0" style="justify-content: flex-end;">
                                    <button type="button" class="btn btn-secondary px-3 py-1.5" data-bs-dismiss="modal" style="background-color: #727482; border-color: #727482; font-size: 0.95rem; border-radius: 4px;">Close</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-6 ">
                            <div class="card mb-4">
                                <div class="card-body">
                                    <div class="container">
                                        <div class="row">
                                            <div class="col-lg-12 col-md-12 col-xs-12">
                                                <h2 class="wp-block-heading">Lacak Paket</h2>
                                                <p>Cara melacak paket atau cek resi Indah Logistik Cargo cukup mudah. Yang diperlukan hanya no resi,
                                                    lalu ketik atau <em>copy paste</em>-kan pada kotak <em>tracking</em> di atas.</p>
                                                <p>Resi Indah Cargo terdiri dari gabungan huruf dan angka sebanyak 14 digit, contohnya
                                                    SGN1CS20303XXX.</p>
                                                <p>Apabila kesulitan atau resi belum bisa dilacak, teman-teman bisa mengunjungi <a href="#">forum tanya
                                                        paket</a>.</p>
                                                <h2 class="wp-block-heading">Kapan Diantar ke Rumah?</h2>
                                                <p>Apabila hasil lacak resi sudah muncul keterangan <strong><em>“Paket sedang diantar oleh
                                                         kurir”</em></strong> itu tandanya paket akan dikirim hari itu. </p>
                                                <p>Pastikan ada orang di rumah yang bisa menerima paket dan jangan lupa no HP selalu aktif untuk
                                                    berjaga-jaga kalo kurir menelepon atau kirim pesan WA minta <em>share loc</em>.</p>
                                                <center>
                                                    <div class="row pr-2 pl-2">
                                                        <img fetchpriority="high" decoding="async" width="100%" src="img/banner_indah.jpg" alt="cek resi indah logistik cargo" class="img-responsive">
                                                    </div>
                                                </center>
                                                <p>
                                                <h2 class="wp-block-heading">Layanan Pengiriman</h2>
                                                <p>Indah Logistik memiliki sejumlah layanan andalan yang akan mengantar paket reguler dan cargo
                                                    untuk tujuan domestik dan internasional.</p>

                                                <table class="table table-striped table-bordered">
                                                    <thead>
                                                        <tr>
                                                            <th>Produk</th>
                                                            <th>Keterangan</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>CITY KURIR</td>
                                                            <td>Instan (1-2 jam), Same Day (6-8 jam)</td>
                                                        </tr>
                                                        <tr>
                                                            <td>DARAT</td>
                                                            <td>Pengiriman dengan transportasi darat dengan tarif bersaing untuk pengiriman barang ke seluruh Indonesia.</td>
                                                        </tr>
                                                        <tr>
                                                            <td>LAUT</td>
                                                            <td>Pengiriman dengan tarif cargo laut yang terjangkau untuk kirim barang dalam jumlah banyak dan berat.</td>
                                                        </tr>
                                                        <tr>
                                                            <td>UDARA</td>
                                                            <td>Pengiriman barang cargo udara untuk tujuan seluruh kota besar di Indonesia.</td>
                                                        </tr>
                                                        <tr>
                                                            <td>TRUCKING</td>
                                                            <td>Pengiriman menggunakan armada truk antar kota hingga antar pulau untuk barang dalam jumlah besar/carter.</td>
                                                        </tr>
                                                        <tr>
                                                            <td>TOWING</td>
                                                            <td>Layanan jasa pengangkutan motor dan mobil menggunakan towing dalam kota Jakarta maupun antar kota dan provinsi.</td>
                                                        </tr>
                                                        <tr>
                                                            <td>INTERNATIONAL</td>
                                                            <td>Pengiriman barang antar negara via laut dan udara untuk kiriman barang dalam jumlah kecil maupun besar.</td>
                                                        </tr>
                                                    </tbody>
                                                </table>

                                                <p>Layanan Indah Cargo antara lain tersedia untuk pengiriman pesanan barang dari Bukalapak.</p>
                                                <h2 class="wp-block-heading">Barang Belum Diterima?</h2>
                                                <p>Apabila estimasi waktu (SLA) yang dijanjikan sudah lewat, saatnya mengajukan komplain <a href="#">melalui
                                                         whatsapp resmi Indah Cargo</a>.</p>
                                                <p>Sedangkan untuk paket yang dikirim dari <em>e-commerce</em> bisa langsung disampaikan melalui
                                                    aplikasi masing-masing (<a href="#" target="_blank" rel="noreferrer noopener nofollow">Lihat Bukalapak</a>).</p>
                                                <p>Demikian sekilas tentang cara cek resi Indah Cargo atau Indah Logistik dan saluran komplain untuk
                                                    kiriman barang yang belum sampai.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; Indah Cargo Expedisi 2024</span>
                    </div>
                </div>
            </footer>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>
    <script>
        function showModal(event) {
            event.preventDefault(); // Mencegah form reload halaman

            const noResi = document.getElementById('nomor_resi').value;
            const modalBody = document.getElementById('modalBody');
            const resiModal = new bootstrap.Modal(document.getElementById('resiModal'));

            // Tampilkan modal dan kosongkan kontennya
            modalBody.innerHTML = '<p>Loading data...</p>';
            resiModal.show();

            // Kirim data menggunakan AJAX
            fetch(`result.php?nomor_resi=${encodeURIComponent(noResi)}`)
                .then(response => response.text())
                .then(data => {
                    modalBody.innerHTML = data;
                })
                .catch(error => {
                    modalBody.innerHTML = '<p class="text-danger">Gagal memuat data. Silakan coba lagi.</p>';
                    console.error('Error:', error);
                });
        }
    </script>

</body>

</html>
