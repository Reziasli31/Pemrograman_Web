<?php

require_once('./orm/pelangganORM.php');

$pelanggan = pelangganORM::findOne($_GET['id']);

if (isset($_POST['Perbaharui'])) {
    $id = isset($_POST['id']) ? $_POST['id'] : null;

    $pelanggan = pelangganORM::findOne($id);
    var_dump($pelanggan); // Debugging: Periksa isi objek pelanggan
    
    if (!$pelanggan) {
        echo "<script>alert('pelanggan tidak ditemukan'); window.location.href='?page=pelanggan';</script>";
        exit;
    }
    
    $post = (object) $_POST;

    $pelanggan->Tipe_kamar = $post->Tipe_kamar;
    $pelanggan->Harga = $post->Harga;   
    $pelanggan->Status_tersedia = $post->Status_tersedia;
    $pelanggan->email = $post->email;

    if ($pelanggan->save()) {
        echo "<script>alert('Data berhasil diperbarui'); window.location.href='?page=pelanggan';</script>";
    } else {
        echo "<script>alert('Data gagal diperbarui'); window.location.href='?page=pelanggan';</script>";
    }
}

?>

<!-- [ Main Content ] start -->
<div class="pcoded-main-container">
	<div class="pcoded-wrapper">
		<div class="pcoded-content">
			<div class="pcoded-inner-content">
				<div class="main-body">
					<div class="page-wrapper">
						<!-- [ breadcrumb ] start -->
						<div class="page-header">
							<div class="page-block">
								<div class="row align-items-center">
									<div class="col-md-12">
										<div class="page-header-title">
											<h5>Home</h5>
										</div>
										<ul class="breadcrumb">
											<li class="breadcrumb-item"><a href="index.php"><i
														class="feather icon-home"></i></a></li>
											<li class="breadcrumb-item"><a href="?page=pelanggan">Modul pelanggan</a></li>
										</ul>
									</div>
								</div>
							</div>
						</div>
						<!-- [ breadcrumb ] end -->
						<!-- [ Main Content ] start -->
						<div class="row">
                            <!-- [ basic-form ] start -->
                            <div class="col-md-12">
                                
                                <div class="card">
                                    <div class="card-header">
                                        <h5>Form pelanggan</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <form action="?page=pelanggan/edit" method="POST" onsubmit="return validateForm()">
                                                    <input type="hidden" name="id" value="<?= $_GET['id'] ?>">

                                                    <div class="mb-3">
                                                        <label class="form-label" for="Tipe_kamar">Tipe Kamar</label>
                                                        <input type="text" class="form-control" id="Tipe_kamar" name="Tipe_kamar" placeholder="Enter tipe kamar" required value="<?= $pelanggan->Tipe_kamar ?>">
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label" for="Harga">Harga</label>
                                                        <input type="text" class="form-control" id="Harga" name="Harga" placeholder="Enter harga" required value="<?= $pelanggan->Harga ?>">
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label" for="Status_tersedia">Status Tersedia</label>
                                                        <input type="text" class="form-control" id="Status_tersedia" name="Status_tersedia" placeholder="Enter status tersedia" required value="<?= $pelanggan->Status_tersedia ?>">
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label" for="email">Email</label>
                                                        <input type="text" class="form-control" id="email" name="email" placeholder="Enter email" required value="<?= $pelanggan->email ?>">
                                                    </div>
                                                    <button type="submit" name="Perbaharui" class="btn btn-primary mb-4">Submit</button>
                                                </form>

                                                <script>
                                                function validateForm() {
                                                    const Tipe_kamar = document.getElementById('Tipe_kamar').value.trim();
                                                    const Harga = document.getElementById('Harga').value.trim();
                                                    const Status_tersedia = document.getElementById('Status_tersedia').value.trim();
                                                    const email = document.getElementById('email').value.trim();

                                                    if (!Tipe_kamar || !Harga || !Status_tersedia || !email) {
                                                        alert('Semua field harus diisi');
                                                        return false;
                                                    }

                                                    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                                                        alert('Email tidak valid');
                                                        return false;
                                                    }


                                                    return true;
                                                }
                                                </script>
                                            </div>
                                           
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <!-- [ basic-form] end -->
                      
                            
                            <!-- [ Background-Utilities ] start -->

                            <!-- [ Background-Utilities ] end -->
                        </div>

						<!-- [ Main Content ] end -->
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<!-- [ Main Content ] end -->