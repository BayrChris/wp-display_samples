<!DOCTYPE html>
<html lang="de">
<head>
  <meta charset="UTF-8">
  <title>Wolkenanimation erweitert</title>
  <style>
    body {
      margin: 0;
      background: #cce5ff;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      font-family: sans-serif;
    }
    .cloud-testere{}    
    .cloud-container {
      position: relative;
      width: 1000px;
      height: 600px;
      background: linear-gradient(to top, #a0c4ff, #ffffff);
      border: 2px solid #aaa;
      border-radius: 16px;
      overflow: hidden;
    }

    .cloud {
      position: absolute;
      width: 120px;
      height: 80px;
      background-size: contain;
      background-repeat: no-repeat;
      background-position: center;
      opacity: 0.85;
      pointer-events: auto;
      will-change: transform;
      cursor: pointer;
      animation-timing-function: linear, ease-in-out, step-start;
      animation-iteration-count: infinite;
      animation-name: scaleCloud, zLayer;
    }

    /* Flugrichtungen als separate Animationen */
    @keyframes float-right-up {
      0% { transform: translate(0, 0); }
      100% { transform: translate(200px, -100px); }
    }

    @keyframes float-left-down {
      0% { transform: translate(0, 0); }
      100% { transform: translate(-150px, 80px); }
    }

    @keyframes float-vertical {
      0% { transform: translate(0, 0); }
      100% { transform: translate(0, 120px); }
    }

    @keyframes float-horizontal {
      0% { transform: translate(0, 0); }
      100% { transform: translate(160px, 0); }
    }

    @keyframes scaleCloud {
      0%, 100% { scale: 1; }
      50% { scale: 1.07; }
    }

    @keyframes zLayer {
      0%, 33% { z-index: 1; }
      34%, 66% { z-index: 2; }
      67%, 100% { z-index: 3; }
    }

    .preview-box {
      position: absolute;
      right: 20px;
      top: 20px;
      width: 300px;
      height: 220px;
      background: white;
      border: 2px solid #444;
      border-radius: 12px;
      display: none;
      background-size: contain;
      background-repeat: no-repeat;
      background-position: center;
      box-shadow: 0 0 10px rgba(0,0,0,0.3);
      z-index: 9999;
    }

    .preview-box.active {
      display: block;
    }

    .close-btn {
      position: absolute;
      top: 5px;
      right: 10px;
      font-size: 20px;
      font-weight: bold;
      color: #333;
      cursor: pointer;
    }
  </style>
</head>
<body>

  <div class="cloud-container" id="cloud-area">
    <div class="cloud" data-float="float-right-up" style="background-image: url('https://wp-display.com/wp-content/uploads/dumbbell.jpg'); left: 5%; top: 10%;"></div>
    <div class="cloud" data-float="float-left-down" style="background-image: url('https://cdn-icons-png.flaticon.com/512/1163/1163661.png'); left: 200px; top: 250px;"></div>
    <div class="cloud" data-float="float-vertical" style="background-image: url('https://cdn-icons-png.flaticon.com/512/1163/1163629.png'); left: 600px; top: 150px;"></div>
    <div class="cloud" data-float="float-horizontal" style="background-image: url('https://cdn-icons-png.flaticon.com/512/4007/4007684.png'); left: 400px; top: 50px;"></div>
    <div class="cloud" data-float="float-left-down" style="background-image: url('https://cdn-icons-png.flaticon.com/512/4007/4007673.png'); left: 100px; top: 400px;"></div>
    <div class="cloud" data-float="float-right-up" style="background-image: url('https://cdn-icons-png.flaticon.com/512/414/414965.png'); left: 700px; top: 300px;"></div>
  </div>

  <div class="preview-box" id="preview-box">
    <div class="close-btn" id="close-preview">×</div>
  </div>

  <script>
    const clouds = document.querySelectorAll('.cloud');
    const preview = document.getElementById('preview-box');
    const closeBtn = document.getElementById('close-preview');

    clouds.forEach((cloud, i) => {
      const floatAnim = cloud.dataset.float;
      const floatDuration = 10 + Math.random() * 10;
      const scaleDuration = 6 + Math.random() * 3;
      const zDuration = 12 + Math.random() * 5;
      const delay = Math.random() * 3;

      cloud.style.animationName = `${floatAnim}, scaleCloud, zLayer`;
      cloud.style.animationDuration = `${floatDuration}s, ${scaleDuration}s, ${zDuration}s`;
      cloud.style.animationDelay = `${delay}s, ${delay}s, ${delay}s`;
      cloud.style.animationDirection = `alternate, alternate, normal`;

      cloud.addEventListener('click', () => {
        cloud.style.animationPlayState = 'paused';
        preview.style.backgroundImage = cloud.style.backgroundImage;
        preview.classList.add('active');

        clouds.forEach(c => {
          if (c !== cloud) c.style.animationPlayState = 'running';
        });
      });
    });

    closeBtn.addEventListener('click', () => {
      preview.classList.remove('active');
      clouds.forEach(c => c.style.animationPlayState = 'running');
    });
  </script>

</body>
</html>
