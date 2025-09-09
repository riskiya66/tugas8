<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kalkulator Array Map</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: linear-gradient(135deg, #667eea, #764ba2);
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }
    .calc-container {
      background: #fff;
      padding: 30px;
      border-radius: 20px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.25);
      text-align: center;
      width: 350px;
      transition: transform 0.2s;
    }
    .calc-container:hover {
      transform: scale(1.02);
    }
    .calc-container h2 {
      margin-bottom: 25px;
      color: #444;
    }
    input, select {
      padding: 12px;
      margin: 10px 0;
      width: 100%;
      border: 1px solid #ccc;
      border-radius: 10px;
      font-size: 16px;
      outline: none;
      transition: 0.2s;
    }
    input:focus, select:focus {
      border-color: #667eea;
      box-shadow: 0 0 6px rgba(102, 126, 234, 0.6);
    }
    input[type="submit"] {
      background: #667eea;
      color: white;
      border: none;
      cursor: pointer;
      font-weight: bold;
      transition: 0.3s;
    }
    input[type="submit"]:hover {
      background: #5646d8;
    }
    .result {
      margin-top: 20px;
      font-size: 20px;
      font-weight: bold;
      color: #333;
      padding: 15px;
      border-radius: 12px;
      background: #f9f9f9;
      border: 2px solid #667eea;
    }
  </style>
</head>
<body>

<div class="calc-container">
  <h2>Kalkulator Array Map</h2>

  <form method="get">
      <input type="number" name="angka1" placeholder="Masukkan angka pertama" 
             value="<?php echo isset($_GET['angka1']) ? $_GET['angka1'] : ''; ?>" required><br>
      <input type="number" name="angka2" placeholder="Masukkan angka kedua" 
             value="<?php echo isset($_GET['angka2']) ? $_GET['angka2'] : ''; ?>" required><br>
      
      <select name="operasi" required>
          <option value="">--Pilih Operasi--</option>
          <option value="tambah" <?php if(isset($_GET['operasi']) && $_GET['operasi']=="tambah") echo "selected"; ?>>Tambah (+)</option>
          <option value="kurang" <?php if(isset($_GET['operasi']) && $_GET['operasi']=="kurang") echo "selected"; ?>>Kurang (-)</option>
          <option value="kali"   <?php if(isset($_GET['operasi']) && $_GET['operasi']=="kali") echo "selected"; ?>>Kali (×)</option>
          <option value="bagi"   <?php if(isset($_GET['operasi']) && $_GET['operasi']=="bagi") echo "selected"; ?>>Bagi (÷)</option>
      </select><br>
      
      <input type="submit" name="hitung" value="Hitung">
  </form>

  <?php
  if (isset($_GET['hitung'])) {
      $angka1 = $_GET['angka1'];
      $angka2 = $_GET['angka2'];
      $operasi = $_GET['operasi'];

      // Definisi operasi pakai array fungsi
      $ops = [
          "tambah" => fn($a, $b) => $a + $b,
          "kurang" => fn($a, $b) => $a - $b,
          "kali"   => fn($a, $b) => $a * $b,
          "bagi"   => fn($a, $b) => ($b != 0) ? $a / $b : "Error: Tidak bisa dibagi 0!"
      ];

      if (array_key_exists($operasi, $ops)) {
          // array_map butuh array → bungkus angka1 & angka2 jadi array
          $hasil = array_map($ops[$operasi], [$angka1], [$angka2])[0];
      } else {
          $hasil = "Operasi tidak valid!";
      }

      echo "<div class='result'>Hasil: $hasil</div>";
  }
  ?>
</div>

</body>
</html>
