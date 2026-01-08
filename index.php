<!DOCTYPE html>
<html>
<head>
<title>Unlock Love 💙</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="card">
  <h2>🔒 Unlock Love</h2>

  <form action="check.php" method="post">
    <input type="password" name="password" id="pass" readonly placeholder="Enter password">

    <div class="keypad">
      <?php
      foreach ([1,2,3,4,5,6,7,8,9,0] as $n){
        echo "<button type='button' onclick='add($n)'>$n</button>";
      }
      ?>
    </div>

    <button class="btn">Unlock 💖</button>
  </form>
</div>

<script>
function add(n){
  document.getElementById('pass').value += n;
}
</script>
</body>
</html>