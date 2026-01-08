<!DOCTYPE html>
<html>
<head>
  <title>I'm with you</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="card blue">
  <h2>I'm with you</h2>

  <img src="assets/1.jpeg" class="circle">

  <div id="timer" class="timer"></div>

  <div class="distance">
    <img src="assets/map.jpeg">
    <p id="distanceText"></p>
  </div>

  <a href="success.php" class="home">🏠</a>
</div>

<script>
const start = new Date("2024-04-01").getTime(); // mulai dari April 2024
const distance = 5604.3; // km

setInterval(() => {
  const now = new Date().getTime();
  const diff = now - start;

  const days = Math.floor(diff / (1000 * 60 * 60 * 24));
  const years = Math.floor(days / 365);
  const months = Math.floor((days % 365) / 30);

  const h = Math.floor(diff / (1000 * 60 * 60) % 24);
  const m = Math.floor(diff / (1000 * 60) % 60);
  const s = Math.floor(diff / 1000 % 60);

  document.getElementById("timer").innerHTML =
    `${days} : ${h} : ${m} : ${s}<br><small>Days : Hrs : Mins : Secs</small>`;

  document.getElementById("distanceText").innerHTML =
    `Udah ${years} tahun ${months} bulan aja kita ${distance} km-nya! 💙`;

}, 1000);
</script>

</body>
</html>
