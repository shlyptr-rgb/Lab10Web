<?php
/**
* Program sederhana pendefinisian class dan pemanggilan class.
**/
class Mobil
{
    private $warna;
    private $merk;
    private $harga;

    public function __construct()
    {
        $this->warna = "Biru";
        $this->merk = "BMW";
        $this->harga = "10000000";
    }

    public function gantiwarna ($warnaBaru)
    {
        $this->warna = $warnaBaru;
    }

    public function tampilWarna ()
    {
        // Perubahan di sini: Menggunakan tag HTML div/span untuk styling
        echo "<span style='font-weight: bold;'>Warna mobilnya: </span>";
        echo "<span style='color: " . strtolower($this->warna) . ";'>" . $this->warna . "</span><br>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Praktikum OOP Mobil</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 20px; background-color: #f4f4f9; }
        .container { max-width: 600px; margin: auto; padding: 20px; background: white; border-radius: 10px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); }
        h2 { border-bottom: 2px solid #007bff; padding-bottom: 5px; color: #007bff; }
        .mobil-card { border: 1px solid #ccc; padding: 15px; margin-bottom: 15px; border-radius: 8px; background-color: #e9ecef; }
        .ganti-warna { color: #28a745; font-style: italic; margin-top: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🚗 Simulasi Objek Mobil (PHP OOP)</h1>
        
        <div class="mobil-card">
            <h2>Mobil Pertama</h2>
            <?php
                // membuat objek mobil
                $a = new Mobil();
                
                // memanggil objek
                echo "<p>Warna default saat objek dibuat:</p>";
                $a->tampilWarna();
                
                echo "<p class='ganti-warna'>Mobil pertama ganti warna...</p>";
                $a->gantiwarna ("Merah");
                echo "<p>Warna setelah ganti:</p>";
                $a->tampilWarna();
            ?>
        </div>

        <div class="mobil-card">
            <h2>Mobil Kedua</h2>
            <?php
                // membuat objek mobil
                $b = new Mobil();

                // memanggil objek
                echo "<p>Warna default saat objek dibuat:</p>";
                $b->tampilWarna();

                echo "<p class='ganti-warna'>Mobil kedua ganti warna...</p>";
                $b->gantiwarna("Hijau");
                echo "<p>Warna setelah ganti:</p>";
                $b->tampilWarna();
            ?>
        </div>
    </div>
</body>
</html>