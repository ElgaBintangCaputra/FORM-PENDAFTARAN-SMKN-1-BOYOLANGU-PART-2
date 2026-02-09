<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pendaftaran</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial;
        }

        .bg {
            background-image: url("bgdt.jpg");
            background-size: cover;
            min-height: 100vh;
            padding: 30px;
        }

        .header {
            background: rgba(255,255,255,0.9);
            max-width: 800px;
            margin: auto;
            padding: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-radius: 10px;
        }

        .header img {
            width: 60px;
        }

        .header h1 {
            font-size: 18px;
            text-align: center;
        }

        .form-box {
            background: rgba(255,255,255,0.95);
            max-width: 650px;
            margin: 20px auto;
            padding: 20px;
            border-radius: 12px;
        }

        h3 {
            margin-top: 0;
        }

        p {
            margin: 5px 0;
        }

        hr {
            margin: 15px 0;
        }

        button {
            padding: 10px 15px;
            cursor: pointer;
        }
    </style>

</head>
<body>

<div class="bg">

    <div class="header">
        <img src="logo mkb.jpeg">
        <h1>DATA PENDAFTARAN SISWA</h1>
        <img src="logo jatim.png">
    </div>

    <div class="form-box">

        <h3>Data Siswa</h3>
        <p><b>Nama Lengkap:</b> <?php echo $_POST['nama']; ?></p>
        <p><b>NISN:</b> <?php echo $_POST['nisn']; ?></p>
        <p><b>Tempat Lahir:</b> <?php echo $_POST['tempat_lahir']; ?></p>
        <p><b>Tanggal Lahir:</b> <?php echo $_POST['tanggal_lahir']; ?></p>
        <p><b>Jenis Kelamin:</b> <?php echo $_POST['jk']; ?></p>
        <p><b>Agama:</b> <?php echo $_POST['agama']; ?></p>
        <p><b>Alamat:</b> <?php echo $_POST['alamat']; ?></p>
        <p><b>No HP Siswa:</b> <?php echo $_POST['hp_siswa']; ?></p>
        <p><b>Email:</b> <?php echo $_POST['email']; ?></p>

        <hr>

        <h3>Data Sekolah Asal</h3>
        <p><b>Asal Sekolah:</b> <?php echo $_POST['asal_sekolah']; ?></p>
        <p><b>Tahun Lulus:</b> <?php echo $_POST['tahun_lulus']; ?></p>
        <p><b>Nilai Rata-rata:</b> <?php echo $_POST['nilai']; ?></p>

        <hr>

        <h3>Pilihan Jurusan & Ekstrakurikuler</h3>
        <p><b>Jurusan:</b> <?php echo $_POST['jurusan']; ?></p>
        <p><b>Ekstrakurikuler:</b>
            <?php
                if (!empty($_POST['ekskul'])) {
                    echo implode(", ", $_POST['ekskul']);
                } else {
                    echo "-";
                }
            ?>
        </p>

        <hr>

        <h3>Data Orang Tua</h3>
        <p><b>Nama Ayah:</b> <?php echo $_POST['nama_ayah']; ?></p>
        <p><b>Pekerjaan Ayah:</b> <?php echo $_POST['kerja_ayah']; ?></p>
        <p><b>Nama Ibu:</b> <?php echo $_POST['nama_ibu']; ?></p>
        <p><b>Pekerjaan Ibu:</b> <?php echo $_POST['kerja_ibu']; ?></p>
        <p><b>No HP Orang Tua:</b> <?php echo $_POST['hp_ortu']; ?></p>

        <br>
       <a href="Halaman 1.html">
    <button>Kembali ke Beranda</button>
</a>

        </a>

    </div>

</div>

</body>
</html>
