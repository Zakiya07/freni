<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Our Memories 📸</title>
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
  height: 520px;
  box-shadow: 0 10px 25px rgba(0,0,0,0.15);
  position: relative;
  overflow: hidden;
}

h2 {
  color: #e91e63;
}

.camera {
  font-size: 60px;
  margin-top: 5px;
}

.photos {
  position: relative;
  margin-top: 20px;
  height: 320px;
}

.photo {
  position: absolute;
  width: 120px;
  height: 90px;
  background: #fff;
  border-radius: 8px;
  box-shadow: 0 5px 10px rgba(0,0,0,0.2);
  left: 50%;
  transform: translateX(-50%) translateY(-150px);
  opacity: 0;
  transition: all 1.2s ease;
  overflow: hidden;
}

.photo img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.photo.show {
  opacity: 1;
}

.photo1.show {
  transform: translateX(-90px) translateY(20px) rotate(-6deg);
}

.photo2.show {
  transform: translateX(-50%) translateY(130px) rotate(4deg);
}

.photo3.show {
  transform: translateX(30px) translateY(240px) rotate(-3deg);
}

.btn {
  margin-top: 10px;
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

.next {
  background: #ff80ab;
  margin-left: 8px;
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
  <a href="success.php" class="home">🏠</a>

  <h2>Our Memories 📸</h2>

  <div class="camera">📷</div>

  <div class="photos">
    <div class="photo photo1" id="p1">
      <img src="assets/3.jpeg">
    </div>
    <div class="photo photo2" id="p2">
      <img src="assets/4.jpeg">
    </div>
    <div class="photo photo3" id="p3">
      <img src="assets/5.jpeg">
    </div>
  </div>

  <button class="btn" onclick="dropPhotos()">Show Memories</button>
  <button class="btn next" onclick="location='memoriesvideo.php'">Next ▶</button>
</div>

<script>
function dropPhotos() {
  setTimeout(() => {
    document.getElementById("p1").classList.add("show");
  }, 200);

  setTimeout(() => {
    document.getElementById("p2").classList.add("show");
  }, 600);

  setTimeout(() => {
    document.getElementById("p3").classList.add("show");
  }, 1000);
}
</script>

</body>
</html>
