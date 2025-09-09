<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kalkulator FUNCTION</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #eaf2ff;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }
    .container {
      background: #fff;
      padding: 25px;
      border-radius: 15px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
      width: 400px;
    }
    h2 {
      color: #1976f3;
      margin-bottom: 20px;
    }
    input, select, button {
      width: 100%;
      padding: 12px;
      margin: 8px 0;
      border-radius: 8px;
      border: 1px solid #ddd;
      font-size: 16px;
    }
    button {
      background: #1976f3;
      color: white;
      border: none;
      cursor: pointer;
      transition: 0.3s;
    }
    button:hover {
      background: #0d5ed9;
    }
    .result {
      margin-top: 15px;
      padding: 12px;
      background: #f4f8ff;
      border-radius: 8px;
      font-weight: bold;
      color: #333;
    }
    .back {
      margin-top: 10px;
      display: inline-block;
      padding: 10px 18px;
      background: #1976f3;
      color: white;
      text-decoration: none;
      border-radius: 8px;
      transition: 0.3s;
    }
    .back:hover {
      background: #0d5ed9;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Kalkulator FUNCTION</h2>
    <form method="post">
      <input type="number" name="angka1" placeholder="Angka 1" required>
      <input type="number" name="angka2" placeholder="Angka 2" required>
      <select name="operasi" required>
        <option value="+">+</option>
        <option value="-">-</option>
        <option value="*">×</option>
        <option value="/">÷</option>
      </select>
      <button type="submit" name="hitung">Hitung</button>
    </form>

    <?php
    function hitung($a, $b, $op) {
        switch ($op) {
            case '+': return $a + $b;
            case '-': return $a - $b;
            case '*': return $a * $b;
            case '/': return ($b != 0) ? $a / $b : "Error: ÷0";
            default: return "Operasi tidak valid";
        }
    }

    if (isset($_POST['hitung'])) {
        $angka1 = $_POST['angka1'];
        $angka2 = $_POST['angka2'];
        $operasi = $_POST['operasi'];
        $hasil = hitung($angka1, $angka2, $operasi);
        echo "<div class='result'>Hasil: $hasil</div>";
        echo "<a href='' class='back'>Kembali</a>";
    }
    ?>
  </div>
</body>
</html>
