<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Our Video Memories 🎥</title>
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

h2 {
  color: #e91e63;
}

video {
  width: 100%;
  border-radius: 15px;
  margin-top: 15px;
  box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

.btn {
  margin-top: 15px;
  padding: 10px 18px;
  border: none;
  border-radius: 20px;
  background: #e91e63;
  color: white;
  cursor: pointer;
  font-size: 13px;
}

.btn:hover {
  background: #d81b60;
}

.back {
  background: #ff80ab;
  margin-right: 8px;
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

  <h2>Our Video Memories 🎥</h2>

  <video controls>
    <source src="assets/6.mp4" type="video/mp4">
    Browser kamu tidak mendukung video.
  </video>

  <div>
    <button class="btn back" onclick="histor
