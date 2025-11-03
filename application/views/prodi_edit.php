<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Program Studi</title>
    <style>
        /* Palet Warna & Font Konsisten */
        :root {
            --color-background: #f5f5dc;
            --color-text: #2c3e50;
            --color-accent: #a0522d;
            --color-button-primary: #4b3621;
            --color-button-secondary: #7f8c8d;
            --color-hover-primary: #3b2a1a;
        }

        /* Gaya Dasar Halaman: Dibuat Flexbox untuk Pemusatan */
        body {
            font-family: 'Times New Roman', Times, serif; 
            background-color: var(--color-background); 
            color: var(--color-text); 
            padding: 40px;
            display: flex; /* Aktifkan Flexbox */
            flex-direction: column;
            align-items: center; /* Pusatkan konten horizontal */
            min-height: 100vh;
            margin: 0;
        }

        /* Judul */
        h1 {
            color: var(--color-button-primary);
            border-bottom: 2px solid var(--color-accent);
            padding-bottom: 10px;
            text-transform: uppercase;
            font-weight: normal;
            letter-spacing: 2px;
            margin-bottom: 20px;
            text-align: center;
        }

        /* Gaya Form */
        form {
            background-color: #fffaf0; 
            padding: 30px;
            border: 1px solid var(--color-accent);
            width: 450px;
            max-width: 90%;
            box-shadow: 10px 10px 20px rgba(0, 0, 0, 0.1); 
            margin: 0 auto; 
        }

        /* Label */
        label {
            display: block;
            margin-top: 15px;
            margin-bottom: 5px;
            font-weight: bold;
        }

        /* Input Teks */
        input[type="text"] {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid var(--color-accent);
            box-sizing: border-box;
            background-color: #fff8e1; 
            color: var(--color-text);
            font-size: 16px;
        }

        /* Tombol Submit (Update Data) */
        input[type="submit"] {
            background-color: var(--color-button-primary); 
            color: white;
            padding: 12px 25px;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s;
            font-family: 'Times New Roman', serif;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-right: 10px;
        }
        
        input[type="submit"]:hover {
            background-color: var(--color-hover-primary);
        }

        /* Tombol Batal */
        a.button-cancel {
            background-color: var(--color-button-secondary);
            color: white;
            padding: 12px 25px;
            text-decoration: none;
            display: inline-block;
            transition: background-color 0.3s;
            text-transform: uppercase;
        }
        a.button-cancel:hover {
            background-color: #5d6d7e;
        }
    </style>
</head>
<body>
    <h1>Form Edit Program Studi</h1>

    <?php 
    foreach($prodi as $row) { 
    ?>
    <form action="<?= site_url('prodi/update') ?>" method="post">
        
        <input type="hidden" name="id_prodi" value="<?= $row->id_prodi ?>">

        <label for="kode_prodi">Kode Program Studi</label>
        <input type="text" name="kode_prodi" value="<?= $row->kode_prodi ?>" required>

        <label for="nama_prodi">Nama Program Studi</label>
        <input type="text" name="nama_prodi" value="<?= $row->nama_prodi ?>" required>

        <input type="submit" value="Update Data">
        <a href="<?= site_url('prodi') ?>" class="button-cancel">Batal</a>
    </form>
    <?php } ?>
</body>
</html>