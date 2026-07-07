<?php include 'config/koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Basic Template UAS Pemrograman Web</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <div class="app-layout">
        <aside class="sidebar">
            <div class="brand">
                <div class="brand-icon">UAS</div>
                <div>
                    <h1>Web App</h1>
                    <p>Basic Template</p>
                </div>
            </div>

            <nav class="menu">
                <a href="#dashboard" class="active">Dashboard</a>
                <a href="#data-lokal">Data Lokal</a>
                <a href="#api-panel">Panel API</a>
                <a href="#tentang">Tentang</a>
            </nav>
        </aside>

        <main class="content">
            <header class="topbar">
                <div>
                    <h2>Basic Template UAS Pemrograman Web</h2>
                    <p>Kembangkan template ini menjadi aplikasi web sederhana.</p>
                </div>
                <button class="btn-primary" onclick="showInfo()">Info Tugas</button>
            </header>

            <section id="dashboard" class="section">
                <div class="hero-card">
                    <h3>Selamat Datang</h3>
                    <p>
                        Template ini berisi struktur awal aplikasi. Mahasiswa dapat mengubah tema, warna,
                        konten, dan komponen tampilan sesuai kreativitas masing masing.
                    </p>
                </div>

                <div class="grid-3">
                    <div class="stat-card">
                        <span>Fitur Wajib</span>
                        <strong>CRUD</strong>
                        <p>Minimal satu tabel database.</p>
                    </div>
                    <div class="stat-card">
                        <span>Fitur Wajib</span>
                        <strong>Public API</strong>
                        <p>Ditampilkan pada panel tersendiri.</p>
                    </div>
                    <div class="stat-card">
                        <span>Output</span>
                        <strong>Project</strong>
                        <p>File aplikasi, SQL, dan dokumentasi.</p>
                    </div>
                </div>
            </section>

            <section id="data-lokal" class="section two-column">
                <div class="panel">
                    <h3>Area Data Lokal</h3>
                    <!-- Tabel Data Lokal -->
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Menu</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            include 'config/koneksi.php';
                            $result = $conn->query("SELECT * FROM menu");
                            $no = 1;
                            while ($row = $result->fetch_assoc()):
                                ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= $row['nama_menu'] ?></td>
                                    <td><?= $row['kategori'] ?></td>
                                    <td><?= number_format($row['harga'], 0, ',', '.') ?></td>
                                    <td><?= $row['stok'] ?></td>
                                    <td>
                                        <a href="edit.php?id=<?= $row['id_menu'] ?>" class="btn-small">Edit</a>
                                        <a href="delete.php?id=<?= $row['id_menu'] ?>"
                                            class="btn-small btn-danger">Hapus</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>

                <div class="panel">
                    <h3>Form Input</h3>
                    <!-- FORM TAMBAH DATA -->
                    <form method="POST" action="tambah.php">
                        <label>Nama Menu</label>
                        <input type="text" name="nama_menu" required>

                        <label>Kategori</label>
                        <input type="text" name="kategori" required>

                        <label>Harga</label>
                        <input type="number" name="harga" required>

                        <label>Stok</label>
                        <input type="number" name="stok" required>

                        <button type="submit" class="btn-primary">Simpan Menu</button>
                    </form>
                </div>
            </section>

            <section id="api-panel" class="section">
                <div class="panel">
                    <h3>Panel Public API</h3>
                    <div class="api-placeholder">
                        Data dari Public API akan tampil di sini.
                    </div>
                </div>
            </section>



            <section id="tentang" class="section">
                <div class="panel">
                    <h3>Tentang Template</h3>
                    <p>
                        Template ini dibuat sebagai kerangka awal ujian. Mahasiswa wajib mengembangkan
                        fitur, tampilan, database, dan integrasi API sesuai instruksi dosen.
                    </p>
                </div>
            </section>
        </main>
    </div>

    <script src="assets/js/app.js"></script>
</body>

</html>