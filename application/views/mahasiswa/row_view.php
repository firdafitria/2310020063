<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa oleh firda fitria - 2310020063 (Dazai Style)</title>
    <style>
        /* Palet Warna Dazai Osamu-inspired:
           - Navy/Dark Blue: #1a237e (Judul & Teks Utama)
           - Trench Coat Brown: #4e342e (Aksen/Garis)
           - Krem/Putih Pucat: #f5f5f5 (Latar Belakang)
           - Putih: #ffffff (Card Background)
        */

        body {
            font-family: 'Georgia', serif;
            /* Font yang sedikit lebih klasik */
            margin: 0;
            padding: 0;
            background-color: #f5f5f5;
            /* Krem/Putih Pucat (Perban/Kemeja) */
            color: #333;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            /* Agar konten berada di tengah vertikal */
        }

        .container {
            width: 90%;
            max-width: 550px;
            /* Batasi lebar agar fokus */
            background-color: #ffffff;
            border-radius: 10px;
            box-shadow: 0 10px 20px rgba(78, 52, 46, 0.4);
            /* Bayangan Cokelat Tua */
            padding: 40px;
            text-align: center;
            border-top: 5px solid #4e342e;
            /* Garis Trench Coat Brown di atas card */
        }

        h1 {
            color: #1a237e;
            /* Biru Tua/Navy */
            font-size: 28px;
            margin-bottom: 20px;
            border-bottom: 1px solid #d7ccc8;
            /* Garis pemisah halus */
            padding-bottom: 15px;
        }

        .data-display {
            font-size: 1.2em;
            line-height: 1.8;
            color: #333;
            margin-top: 30px;
            padding: 20px;
            border: 1px solid #eee;
            border-radius: 5px;
            background-color: #fcfcfc;
        }

        /* Gaya untuk menyorot Nama dan NIM */
        .highlight-name {
            color: #1a237e;
            /* Navy */
            font-weight: bold;
            font-size: 1.1em;
            letter-spacing: 0.5px;
        }

        .highlight-nim {
            color: #4e342e;
            /* Trench Coat Brown */
            font-style: italic;
            font-weight: bold;
        }

        /* Footer/Identitas */
        .footer-identity {
            margin-top: 40px;
            font-size: 0.9em;
            color: #795548;
            /* Cokelat muda */
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Welcome to Row Metodes Web</h1>

        <?php
        // Cek apakah variabel $row ada dan merupakan objek
        if (isset($row) && is_object($row)) {
        ?>
            <div class="data-display">
                <span>Nama saya
                    <span class="highlight-name"><?php echo htmlspecialchars($row->nama_mhs ?? 'N/A') ?></span>
                    dan NIM
                    <span class="highlight-nim"><?php echo htmlspecialchars($row->NIM ?? 'N/A') ?></span>
                </span>
            </div>

        <?php } else { ?>
            <div class="data-display" style="color: #cc0000;">
                Data mahasiswa tidak ditemukan atau variabel $row belum disetel.
            </div>
        <?php } ?>

        <div class="footer-identity">
            oleh firda fitria - 2310020063
        </div>
    </div>
</body>

</html>