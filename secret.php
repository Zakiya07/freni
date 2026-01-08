<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Secret 💌</title>
<style>
body {
  font-family: Georgia, serif;
  background: linear-gradient(135deg, #ffd1dc, #ffe6f0);
  display: flex;
  justify-content: center;
  align-items: center;
  height: 100vh;
}

.card {
  background: white;
  padding: 25px;
  border-radius: 20px;
  text-align: center;
  width: 320px;
  box-shadow: 0 10px 25px rgba(0,0,0,0.15);
  position: relative;
}

.envelope-container {
  position: relative;
  width: 220px;
  height: 140px;
  margin: 20px auto;
  cursor: pointer;
  perspective: 1000px;
}

.envelope-back {
  position: absolute;
  width: 100%;
  height: 100%;
  background: #f8a5c2;
  border-radius: 10px;
}

.envelope-flap {
  position: absolute;
  width: 100%;
  height: 100%;
  background: #f48fb1;
  clip-path: polygon(0 0, 100% 0, 50% 60%);
  transform-origin: top;
  transition: transform 1s ease;
}

.envelope-open {
  transform: rotateX(180deg);
}

.btn {
  margin-top: 20px;
  padding: 10px 20px;
  border: none;
  border-radius: 20px;
  background: #e91e63;
  color: white;
  cursor: pointer;
}

.home {
  position: absolute;
  top: 15px;
  left: 15px;
  text-decoration: none;
  font-size: 22px;
}
</style>
</head>

<body>

<div class="card">
  <!-- Tombol Home -->
  <a href="success.php" class="home">🏠</a>

  <h2>Knock knockk 💖</h2>

  <div class="envelope-container" onclick="openLetter()">
    <div class="envelope-back"></div>
    <div class="envelope-flap" id="flap"></div>
  </div>

  <button onclick="openLetter()" class="btn">Open Letter</button>
</div>

<script>
function openLetter(){
  document.getElementById("flap").classList.add("envelope-open");
  setTimeout(() => {
    window.location.href = "surat.php";
  }, 1000);
}
</script>

</body>
</html>
