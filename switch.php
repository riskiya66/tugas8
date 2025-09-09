<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kalkulator Light Mode</title>
  <style>
    body {
      background: linear-gradient(135deg, #e0f7fa, #ffffff);
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
    }
    .calc-container {
      background: #fff;
      padding: 25px;
      border-radius: 20px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.15);
      width: 320px;
    }
    .display {
      background: #f7f7f7;
      color: #222;
      font-size: 30px;
      text-align: right;
      padding: 15px;
      border-radius: 12px;
      margin-bottom: 20px;
      border: 2px solid #d0d0d0;
      overflow-x: auto;
    }
    .buttons {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 12px;
    }
    button {
      background: #f0f0f0;
      color: #333;
      border: none;
      padding: 18px;
      font-size: 18px;
      border-radius: 12px;
      cursor: pointer;
      transition: all 0.2s ease-in-out;
    }
    button:hover {
      background: #e0e0e0;
      transform: scale(1.05);
    }
    .operator {
      background: #d1ecf1;
      color: #007B8F;
      font-weight: bold;
    }
    .operator:hover {
      background: #bce2ea;
    }
    .equal {
      background: #007B8F;
      color: #fff;
      font-weight: bold;
      grid-column: span 2;
    }
    .equal:hover {
      background: #005f6e;
    }
    .wide {
      grid-column: span 2;
    }
    .clear {
      background: #ffcccc;
      color: #b30000;
      font-weight: bold;
    }
    .clear:hover {
      background: #ff9999;
    }
  </style>
</head>
<body>

<div class="calc-container">
  <?php
  $tampil = "0";

  if (isset($_GET['display'])) {
      $tampil = $_GET['display'];
  }

  if (isset($_GET['btn'])) {
      $btn = $_GET['btn'];

      if ($btn == "C") {
          $tampil = "0";
      } elseif ($btn == "=") {
          try {
              // evaluasi ekspresi matematika
              $hasil = eval("return $tampil;");
              $tampil = $hasil;
          } catch (Throwable $e) {
              $tampil = "Error";
          }
      } else {
          if ($tampil == "0" || $tampil == "Error") {
              $tampil = $btn;
          } else {
              $tampil .= $btn;
          }
      }
  }
  ?>

  <form method="get">
    <div class="display"><?php echo $tampil; ?></div>
    <input type="hidden" name="display" value="<?php echo $tampil; ?>">

    <div class="buttons">
      <button type="submit" name="btn" value="C" class="clear">C</button>
      <button type="submit" name="btn" value="%">%</button>
      <button type="submit" name="btn" value="/">÷</button>
      <button type="submit" name="btn" value="*">×</button>

      <button type="submit" name="btn" value="7">7</button>
      <button type="submit" name="btn" value="8">8</button>
      <button type="submit" name="btn" value="9">9</button>
      <button type="submit" name="btn" value="-">-</button>

      <button type="submit" name="btn" value="4">4</button>
      <button type="submit" name="btn" value="5">5</button>
      <button type="submit" name="btn" value="6">6</button>
      <button type="submit" name="btn" value="+">+</button>

      <button type="submit" name="btn" value="1">1</button>
      <button type="submit" name="btn" value="2">2</button>
      <button type="submit" name="btn" value="3">3</button>
      <button type="submit" name="btn" value="=" class="equal">=</button>

      <button type="submit" name="btn" value="0" class="wide">0</button>
      <button type="submit" name="btn" value=".">.</button>
    </div>
  </form>
</div>

</body>
</html>
