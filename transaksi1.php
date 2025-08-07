<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hasil Transaksi</title>
</head>
<body>
    <div style="background-color: #774222; color: white; padding: 9px; text-align: center;">
        <h3>Hasil Transaksi</h3>
    </div>
    <div style="background-color: #FFDEAD; padding: 10px; text-align: center;">
        <a href="index.html">Menu |</a> 
        <a href="transaksi.html">Transaksi |</a>
        <a href="tentang.html">Tentang Kami |</a>
    </div>

    <hr>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $nama = $_POST['Nama'];
        $nomor = $_POST['Nomor'];
        $alamat = $_POST['Alamat'];
        $pesanan = $_POST['Pesanan'];
        $metode = $_POST['metode'];

        $menu = array();
        if (isset($_POST['bakso_tempur'])) $menu[] = "Bakso Tempur";
        if (isset($_POST['mie_bangladesh'])) $menu[] = "Mie Bangladesh";
        if (isset($_POST['sop_buah'])) $menu[] = "Sop Buah";
        if (isset($_POST['strawberry_parfait'])) $menu[] = "Strawberry Parfait";
        if (isset($_POST['fruit_lemon_soda'])) $menu[] = "Fruit Lemon Soda";
        if (isset($_POST['nasi_hepatitis'])) $menu[] = "Nasi Hepatitis";

        $menu_terpilih = implode(", ", $menu);

        // Simpan ke file
        $file = fopen("pesanan.txt", "a");
        fwrite($file, "Nama: $nama\nNo HP: $nomor\nAlamat: $alamat\nMenu: $menu_terpilih\nJumlah: $pesanan\nMetode: $metode\n---------------------\n");
        fclose($file);

        // Tampilkan hasil
        echo "<h3>Data Pemesanan Anda:</h3>";
        echo "Nama: $nama<br>";
        echo "Nomor Telepon: $nomor<br>";
        echo "Alamat: $alamat<br>";
        echo "Menu yang dipilih: $menu_terpilih<br>";
        echo "Jumlah pesanan: $pesanan<br>";
        echo "Metode Pembayaran: $metode<br><br>";

        echo "<b>Apakah pesanan sudah sesuai?</b><br><br>";
        echo "<b>Terima kasih telah memesan di Café Flavor!</b>";
    } else {
        echo "Form belum diisi.";
    }
    ?>

    <hr>
    <center><b>© 2025 Café Flavor</b></center>
</body>
</html>
