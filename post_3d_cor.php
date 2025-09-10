<!DOCTYPE html>
<html lang="de">
<head>
  <meta charset="UTF-8">
  <title>Fixiertes 3D Karussell Vertikal</title>
  <style>
    body {
      margin: 0;
      background: #f9f9f9;
      font-family: sans-serif;
    }

    .carousel-wrapper {
      width: 300px;
      height: 300px;
      margin: 100px auto;
      perspective: 1000px;
      position: relative;
    }

    .carousel {
      width: 100%;
      height: 100%;
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      transform-style: preserve-3d;
      transition: transform 1s;
    }

    .carousel-item {
      width: 250px;
      height: 180px;
      background-size: cover;
      background-position: center;
      position: absolute;
      top: 50%;
      left: 50%;
      transform-origin: center center;
      transform: translate(-50%, -50%);
      border-radius: 12px;
      box-shadow: 0 0 10px rgba(0,0,0,0.2);
    }
  </style>
</head>
<body>

<div class="carousel-wrapper">
  <div id="carousel" class="carousel">
    <div class="carousel-item" style="background-image: url('https://wp-display.com/wp-content/uploads/hometrainer.jpg')"></div>
    <div class="carousel-item" style="background-image: url('https://wp-display.com/wp-content/uploads/rowmachine.jpg')"></div>
    <div class="carousel-item" style="background-image: url('https://wp-display.com/wp-content/uploads/dumbbell.jpg')"></div>
    <div class="carousel-item" style="background-image: url('https://wp-display.com/wp-content/uploads/hometrainer.jpg')"></div>
    <div class="carousel-item" style="background-image: url('https://wp-display.com/wp-content/uploads/rowmachine.jpg')"></div>
    <div class="carousel-item" style="background-image: url('https://wp-display.com/wp-content/uploads/dumbbell.jpg')"></div>
  </div>
</div>

<script>
  const carousel = document.getElementById("carousel");
  const items = document.querySelectorAll(".carousel-item");

  let currdeg = 0;

  function setTransforms() {
    const angleStep = 360 / items.length;
    const radius = 300; // Abstand zum Mittelpunkt

    items.forEach((item, i) => {
      const angle = angleStep * i;
      item.style.transform = `translate(-50%, -50%) rotateX(${angle}deg) translateZ(${radius}px)`;
    });
  }

  function rotateCarousel() {
    currdeg -= 60;
    carousel.style.transform = `translate(-50%, -50%) rotateX(${currdeg}deg)`;
  }

  setTransforms();
  setInterval(rotateCarousel, 3000);
</script>

</body>
</html>
