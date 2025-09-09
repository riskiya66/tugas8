<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kalkulator Eval</title>
  <style>
    body {
      background: linear-gradient(135deg, #f9f9f9, #f1f8f4);
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
    }
    .calc-container {
      background: #ffffff;
      padding: 25px;
      border-radius: 20px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.12);
      width: 320px;
    }
    .display {
      background: #fefefe;
      color: #333;
      font-size: 32px;
      text-align: right;
      padding: 15px;
      border-radius: 12px;
      margin-bottom: 20px;
      border: 2px solid #c8e6c9;
      overflow-x: auto;
    }
    .buttons {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 12px;
    }
    button {
      background: #f6f6f6;
      color: #333;
      border: none;
      padding: 18px;
      font-size: 18px;
      border-radius: 12px;
      cursor: pointer;
      transition: 0.2s;
    }
    button:hover {
      background: #eaeaea;
      transform: scale(1.05);
    }
    .operator {
      background: #ffe0b2;
      color: #e65100;
      font-weight: bold;
    }
    .equal {
      background: #43a047;
      color: #fff;
      font-weight: bold;
      grid-column: span 2;
    }
    .clear {
      background: #a5d6a7;
      color: #1b5e20;
      font-weight: bold;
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
      <button type="submit" name="btn" value="/" class="operator">÷</button>
      <button type="submit" name="btn" value="*" class="operator">×</button>

      <button type="submit" name="btn" value="7">7</button>
      <button type="submit" name="btn" value="8">8</button>
      <button type="submit" name="btn" value="9">9</button>
      <button type="submit" name="btn" value="-" class="operator">-</button>

      <button type="submit" name="btn" value="4">4</button>
      <button type="submit" name="btn" value="5">5</button>
      <button type="submit" name="btn" value="6">6</button>
      <button type="submit" name="btn" value="+" class="operator">+</button>

      <button type="submit" name="btn" value="1">1</button>
      <button type="submit" name="btn" value="2">2</button>
      <button type="submit" name="btn" value="3">3</button>
      <button type="submit" name="btn" value="=" class="equal">=</button>

      <button type="submit" name="btn" value="0">0</button>
      <button type="submit" name="btn" value=".">.</button>
    </div>
  </form>
</div>

</body>
</html>
