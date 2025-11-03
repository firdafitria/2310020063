<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mahasiswa oleh Firda Fitria - 2310020063</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* 🌰 Tema Coklat Elegan ala Dazai */
        body {
            background: linear-gradient(135deg, #3b2f2f, #a37c58);
            font-family: "Poppins", sans-serif;
            color: #3e2c1c;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card {
            border: none;
            border-radius: 15px;
            background-color: #f5e6ca;
            box-shadow: 0 8px 18px rgba(0, 0, 0, 0.3);
        }

        .card-header {
            background-color: #4b2e05;
            color: #f5e6ca;
            border-top-left-radius: 15px;
            border-top-right-radius: 15px;
            text-align: center;
            padding: 1rem;
        }

        .form-label {
            color: #4b2e05;
            font-weight: 600;
        }

        input[type="text"] {
            border: 1px solid #bfa383;
            border-radius: 8px;
            background-color: #fff8ee;
            color: #3e2c1c;
        }

        input[type="text"]:focus {
            border-color: #a37c58;
            box-shadow: 0 0 8px rgba(163, 124, 88, 0.4);
        }

        .btn-primary {
            background-color: #4b2e05;
            border: none;
            font-weight: 600;
        }

        .btn-primary:hover {
            background-color: #3b2204;
        }

        .card-footer {
            background-color: transparent;
        }

        a {
            color: #4b2e05;
            font-weight: 500;
        }

        a:hover {
            color: #2d1b04;
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">

                <div class="card shadow-lg">
                    <div class="card-header">
                        <h4 class="mb-0">Edit Mahasiswa</h4>
                    </div>

                    <div class="card-body p-4">
                        <form action="<?= site_url('mahasiswa/perbaharui/' . $mahasiswa->id_mahasiswa) ?>" method="post">

                            <div class="mb-3">
                                <label for="nim" class="form-label">NIM</label>
                                <input type="text" class="form-control" id="nim" name="nim"
                                    value="<?= $mahasiswa->NIM ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="nama_mhs" class="form-label">Nama Mahasiswa</label>
                                <input type="text" class="form-control" id="nama_mhs" name="nama_mhs"
                                    value="<?= $mahasiswa->nama_mhs ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="id_prodi">Program Studi</label>
                                <select name="id_prodi" id="id_prodi" required>
                                    <option value="">Pilih Program Studi</option>
                                    <?php foreach ($prodi as $ps) : ?>
                                        <option value="<?= $ps->id_prodi ?>" <?= $mahasiswa->id_prodi == $ps->id_prodi ? 'selected' : '' ?>><?= $ps->nama_prodi ?></option>
                                    <?php endforeach; ?>
                                </select><br>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">Perbaharui</button>
                            </div>

                        </form>
                    </div>

                    <div class="card-footer text-center mt-2">
                        <a href="<?= site_url('mahasiswa') ?>" class="text-decoration-none">← Kembali ke Daftar Mahasiswa</a>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>