<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Data Program Studi</title>
    <style>
        :root {
            --color-background: #f5f5dc; 
            --color-text: #2c3e50; 
            --color-accent: #a0522d; 
            --color-button: #4b3621; 
            --color-hover: #3b2a1a; 
            --color-table-header: #8b4513; 
        }

        /* Gaya Dasar Halaman: Dibuat Flexbox untuk Pemusatan */
        body {
            font-family: 'Times New Roman', Times, serif; 
            background-color: var(--color-background); 
            color: var(--color-text); 
            padding: 40px;
            display: flex;
            flex-direction: column;
            align-items: center; /* Pusatkan konten horizontal */
            min-height: 100vh;
            margin: 0;
        }

        /* Kontainer Utama untuk membatasi lebar tabel saat di tengah */
        .container {
            width: 80%; /* Batasi lebar kontainer */
            max-width: 900px;
            margin: 0 auto; 
            text-align: center; /* Untuk memusatkan tombol Tambah */
        }
        
        /* Judul */
        h1 {
            color: var(--color-button);
            border-bottom: 2px solid var(--color-accent);
            padding-bottom: 10px;
            text-transform: uppercase;
            font-weight: normal;
            letter-spacing: 2px;
            text-align: center;
        }

        /* Gaya Tombol "Tambah Data" */
        .button-tambah {
            background-color: var(--color-button); 
            color: white;
            padding: 10px 18px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s;
            display: inline-block;
            margin-bottom: 25px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .button-tambah:hover {
            background-color: var(--color-hover);
        }
        
        /* Gaya Tabel */
        table {
            width: 100%;
            border: 1px solid var(--color-accent);
            border-collapse: collapse;
            box-shadow: 5px 5px 15px rgba(0, 0, 0, 0.1);
            background-color: #fffaf0; 
            margin-top: 20px;
            text-align: left; /* Kembalikan perataan teks ke kiri di dalam tabel */
        }
        th, td {
            border: 1px solid #c8a2c8; 
            padding: 12px;
        }
        th {
            background-color: var(--color-table-header); 
            color: white;
            font-weight: bold;
            text-transform: uppercase;
        }
        tr:nth-child(even) {
            background-color: #eee9e9; 
        }
        tr:hover {
            background-color: #d2b48c; 
            color: var(--color-text);
        }

        td {
            text-align: center; 
        }

        th {
            text-align: center;
        }

        table tbody tr td:nth-child(3),
        table tbody tr td:nth-child(4) { 
            text-align: left; 
        }

        /* Gaya Aksi Link (Edit/Hapus) */
        .aksi-link {
            color: var(--color-accent); 
            text-decoration: none;
            margin: 0 5px;
            font-weight: bold;
            transition: color 0.3s;
        }
        .aksi-link:hover {
            color: var(--color-button);
            text-decoration: underline;
        }
        
    </style>
</head>
<body>
    <div class="container">
        <h1>Data Program Studi</h1>

        <a href="<?= site_url('prodi/tambah') ?>" class="button-tambah">
            + Tambah Data Prodi
        </a>

        <table>
            <thead>
                <tr>
                    <th style="width: 5%;">No</th>
                    <th style="width: 20%;">Kode Prodi</th>
                    <th>Nama Prodi</th>
                    <th style="width: 15%;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                foreach($prodi as $row) { 
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $row->kode_prodi ?></td>
                    <td><?= $row->nama_prodi ?></td>
                    <td>
                        <a href="<?= site_url('prodi/edit/'.$row->id_prodi) ?>" class="aksi-link">Edit</a> 
                        | 
                        <a href="<?= site_url('prodi/hapus/'.$row->id_prodi) ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')" class="aksi-link">Hapus</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>