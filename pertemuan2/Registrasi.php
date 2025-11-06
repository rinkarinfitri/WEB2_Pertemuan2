<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Registrasi</title>
</head>

<body>
    <?php
    // Definisikan tautan kembali
    $kembali = "<a href ='formRegistrasi.php'>Kembali</a>";

    // LANGKAH 1: Cek apakah data sudah dikirimkan melalui POST
    // Kita cek apakah setidaknya salah satu kunci POST, misalnya 'nama', sudah di-set
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        
        // Inisialisasi variabel dengan operator null coalescing (??) untuk mencegah error
        // Jika kunci tidak ada di $_POST, nilainya akan diatur menjadi string kosong ('')
        $nama = $_POST['nama'] ?? '';
        $email = $_POST['email'] ?? '';
        $alamat = $_POST['alamat'] ?? '';
        // Kita asumsikan 'jenis_kelamin' selalu ada jika form disubmit
        $jenis_kelamin = $_POST['jenis_kelamin'] ?? ''; 

        // LANGKAH 2: Lakukan validasi data yang di-set (diisi atau tidak)
        if (empty($nama) || empty($email) || empty($alamat)) {
            
            // Variabel untuk menampung pesan error
            $pesan_error = "";

            if (empty($nama)) {
                $pesan_error .= "Maaf, nama harus diisi" . "<br>";
            }
            if (empty($email)) {
                $pesan_error .= "Maaf, email harus diisi" . "<br>";
            }
            if (empty($alamat)) {
                $pesan_error .= "Maaf, alamat harus diisi" . "<br>";
            }
            
            // Tampilkan semua pesan error
            echo $pesan_error;
            echo $kembali;

        } else {
            //  LANGKAH 3: Data sudah lengkap, tampilkan hasil registrasi
    ?>
            <h2>Registrasi Berhasil</h2>
            <table border="1">
                <tr>
                    <td>Nama</td>
                    <td><?php echo htmlspecialchars($nama); ?></td>
                </tr>
                <tr>
                    <td>Email</td>
                    <td><?php echo htmlspecialchars($email); ?></td>
                </tr>
                <tr>
                    <td>Jenis Kelamin</td>
                    <td><?php echo htmlspecialchars($jenis_kelamin); ?></td>
                </tr>
                <tr>
                    <td>Alamat</td>
                    <td><?php echo htmlspecialchars($alamat); ?></td>
                </tr>
                <tr>
                    <td></td>
                    <td><a href="formRegistrasi.php">Kembali</a></td>
                </tr>
            </table>
    <?php
        }
    } else {
        // Jika file ini diakses langsung tanpa method POST (akses URL langsung)
        echo "<h3>Akses ditolak! Silakan isi formulir terlebih dahulu.</h3>";
        echo $kembali;
    }
    ?>
</body>

</html>