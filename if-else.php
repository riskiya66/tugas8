<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kalkulator If ElseIf</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: linear-gradient(135deg, #74ebd5, #ACB6E5);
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
      border-color: #4CAF50;
      box-shadow: 0 0 6px rgba(76, 175, 80, 0.5);
    }
    input[type="submit"] {
      background: #4CAF50;
      color: white;
      border: none;
      cursor: pointer;
      font-weight: bold;
      transition: 0.3s;
    }
    input[type="submit"]:hover {
      background: #388E3C;
    }
    .result {
      margin-top: 20px;
      font-size: 20px;
      font-weight: bold;
      color: #333;
      padding: 15px;
      border-radius: 12px;
      background: #e3f2fd;
      border: 2px solid #2196F3;
    }
  </style>
</head>
<body>

<div class="calc-container">
  <h2>Kalkulator If-ElseIf</h2>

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
  // Jika form dikirim
  if (isset($_GET['hitung'])) {
      $angka1 = $_GET['angka1'];
      $angka2 = $_GET['angka2'];
      $operasi = $_GET['operasi'];
      $hasil = "";

      if ($operasi == "tambah") {
          $hasil = $angka1 + $angka2;
      } elseif ($operasi == "kurang") {
          $hasil = $angka1 - $angka2;
      } elseif ($operasi == "kali") {
          $hasil = $angka1 * $angka2;
      } elseif ($operasi == "bagi") {
          if ($angka2 != 0) {
              $hasil = $angka1 / $angka2;
          } else {
              $hasil = "Error: Tidak bisa dibagi 0!";
          }
      }

      echo "<div class='result'>Hasil: $hasil</div>";
  }
  ?>
</div>

</body>
</html>
