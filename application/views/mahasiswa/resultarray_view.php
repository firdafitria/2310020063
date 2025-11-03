<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa oleh firda fitria - 2310020063 (Dazai Style)</title>
    <style>
        /* Palet Warna Dazai Osamu-inspired:
           - Navy/Dark Blue: #1a237e (Judul)
           - Trench Coat Brown: #4e342e (Header Tabel)
           - Bandage/Cream: #f5f5f5 (Latar Belakang)
           - Accent: #795548 (Garis Bawah)
        */

        /* Gaya untuk body */
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f5f5f5;
            /* Krem/Abu-abu Terang */
            color: #333;
        }

        /* Gaya untuk header utama */
        h1 {
            text-align: center;
            color: #2c3e50;
            /* Biru Tua/Navy */
            margin-bottom: 2px;
            padding-bottom: 5px;
        }

        h3 {
            text-align: center;
            color: #2c3e50;
            /* Biru Tua/Navy */
            margin-bottom: 30px;
            border-bottom: 2px solid #795548;
            /* Cokelat muda sebagai aksen */
            padding-bottom: 10px;
        }

        /* Gaya untuk tabel */
        table {
            width: 80%;
            margin: 0 auto;
            border-collapse: collapse;
            box-shadow: 0 4px 10px rgba(78, 52, 46, 0.2);
            /* Bayangan dengan sentuhan warna cokelat */
            background-color: #ffffff;
            border-radius: 8px;
            overflow: hidden;
        }

        /* Gaya untuk header tabel (Trench Coat Brown) */
        thead {
            background-color: #4e342e;
            /* Cokelat Tua / Merah Anggur */
            color: white;
            text-align: left;
        }

        th,
        td {
            padding: 12px 15px;
            border: 1px solid #d7ccc8;
            /* Garis pemisah yang lebih halus */
        }

        /* Gaya untuk baris di body tabel */
        tbody tr {
            border-bottom: 1px solid #d7ccc8;
        }

        /* Hover effect pada baris */
        tbody tr:hover {
            background-color: #fce4ec;
            /* Pink muda/pucat sebagai kontras */
        }

        /* Warna latar belakang bergantian (zebra stripping) */
        tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        /* Penyesuaian lebar kolom */
        td:nth-child(1) {
            width: 5%;
            text-align: center;
        }

        /* Kolom No */
        td:nth-child(2) {
            width: 25%;
        }

        /* Kolom NIM */
        td:nth-child(3) {
            width: 70%;
        }

        /* Kolom Nama */
    </style>
</head>

<body>
    <h1>Data Mahasiswa</h1>
    <h3>oleh firda fitria - 2310020063</h3>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>NIM</th>
                <th>Nama</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            // Pastikan variabel $mahasiswa adalah array yang dapat di-loop
            if (isset($resultarray) && (is_array($resultarray) || is_object($resultarray))) {
                foreach ($resultarray as $row) {
            ?>
                    <tr>
                        <td><?php echo $no++ ?></td>
                        <td><?php echo htmlspecialchars($row['NIM'] ?? '') ?></td>
                        <td><?php echo htmlspecialchars($row['nama_mhs'] ?? '') ?></td>
                    </tr>
            <?php
                }
            } else {
                // Tampilkan pesan jika data tidak ditemukan
                echo '<tr><td colspan="3" style="text-align: center; color: #1a237e;">Data mahasiswa tidak ditemukan.</td></tr>';
            }
            ?>
        </tbody>
    </table>
</body>

</html>