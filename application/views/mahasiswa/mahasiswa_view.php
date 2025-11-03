<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa oleh Firda Fitria - 2310020063 (Dazai Style)</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        /* 🌰 Tema Dazai Osamu: coklat hangat + krem lembut */
        body {
            background: linear-gradient(135deg, #3b2f2f, #a37c58);
            font-family: "Poppins", sans-serif;
            color: #3e2c1c;
            padding: 40px;
        }

        h1,
        h3 {
            text-align: center;
            color: #f5e6ca;
        }

        h3 {
            font-weight: 500;
            border-bottom: 2px solid #d7b899;
            display: inline-block;
            padding-bottom: 8px;
            margin-bottom: 30px;
        }

        .table-container {
            background-color: #f5e6ca;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 8px 18px rgba(0, 0, 0, 0.3);
            max-width: 900px;
            margin: 0 auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #fff8ee;
            border-radius: 10px;
            overflow: hidden;
        }

        thead {
            background-color: #4b2e05;
            color: #f5e6ca;
        }

        th,
        td {
            padding: 12px 16px;
            border-bottom: 1px solid #d7ccc8;
        }

        tbody tr:nth-child(even) {
            background-color: #fcf8f3;
        }

        tbody tr:hover {
            background-color: #fce4ec;
            transition: 0.3s;
        }

        a.btn-action {
            text-decoration: none;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 0.9rem;
            color: white;
            transition: 0.3s;
        }

        .btn-edit {
            background-color: #6d4c41;
        }

        .btn-edit:hover {
            background-color: #5d4037;
        }

        .btn-delete {
            background-color: #b23c17;
        }

        .btn-delete:hover {
            background-color: #8e2a0f;
        }

        .add-button {
            display: inline-block;
            margin-bottom: 20px;
            background-color: #4b2e05;
            color: #f5e6ca;
            font-weight: 600;
            border-radius: 8px;
            padding: 10px 18px;
            text-decoration: none;
            transition: 0.3s;
        }

        .add-button:hover {
            background-color: #3b2204;
        }
    </style>
</head>

<body>
    <h1>Data Mahasiswa</h1>
    <div class="text-center">
        <h3>oleh Firda Fitria - 2310020063</h3>
    </div>

    <div class="table-container">
        <a href="<?= site_url('mahasiswa/tambah') ?>" class="add-button">+ Tambah Mahasiswa</a>
        <a href="<?= site_url('mahasiswa/print') ?>" class="add-button">+ Cetak</a>

        <table>
            <thead>
                <tr>
                    <th style="width: 5%;">No</th>
                    <th style="width: 25%;">NIM</th>
                    <th style="width: 40%;">Nama</th>
                    <th style="width: 40%;">Program Studi</th>
                    <th style="width: 30%;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                if (isset($mahasiswa) && (is_array($mahasiswa) || is_object($mahasiswa))) {
                    foreach ($mahasiswa as $row) {
                ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($row->NIM ?? '') ?></td>
                            <td><?= htmlspecialchars($row->nama_mhs ?? '') ?></td>
                            <td><?= htmlspecialchars($row->nama_prodi ?? '') ?></td>
                            <td>
                                <a href="<?= site_url('mahasiswa/edit/' . $row->id_mahasiswa) ?>" class="btn-action btn-edit">Edit</a>
                                <a href="#" class="btn-action btn-delete" onclick="konfirmasiHapus('<?= site_url('mahasiswa/hapus/' . $row->id_mahasiswa) ?>')">Hapus</a>
                            </td>
                        </tr>
                <?php
                    }
                } else {
                    echo '<tr><td colspan="4" style="text-align: center; color: #4b2e05;">Data mahasiswa tidak ditemukan.</td></tr>';
                }
                ?>
            </tbody>
        </table>
    </div>

    <script>
        // SweetAlert konfirmasi hapus
        function konfirmasiHapus(url) {
            Swal.fire({
                title: 'Yakin ingin menghapus?',
                text: "Data yang dihapus tidak bisa dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#8e2a0f',
                cancelButtonColor: '#6d4c41',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = url;
                }
            });
        }
    </script>
</body>

</html>