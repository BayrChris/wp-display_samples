<!DOCTYPE html>
<html lang="de">
<head>
  <meta charset="UTF-8">
  <title>Slider mit Pfeilen und doppeltem Untertitel</title>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      font-family: sans-serif;
      background: #111;
      color: #fff;
    }

    .slider-container {
      position: relative;
      width: 100%;
      height: 400px;
      overflow: hidden;
    }

    .slider-track {
      display: flex;
      height: 100%;
      transition: transform 0.5s ease;
    }

    .slide {
      flex: 0 0 100%;
      height: 100%;
      background-size: cover;
      background-position: center;
    }

    .slider-text {
      position: absolute;
      top: 20%;
      left: 50%;
      transform: translateX(-50%);
      text-align: center;
      z-index: 2;
      pointer-events: none;
    }

    .slider-text h2,
    .slider-text p {
      transition: opacity 0.3s ease;
    }

    .slider-text p + p {
      margin-top: 10px;
    }

    .dots {
      position: absolute;
      bottom: 15px;
      left: 50%;
      transform: translateX(-50%);
      display: flex;
      gap: 8px;
      z-index: 3;
    }

    .dot {
      width: 12px;
      height: 12px;
      border-radius: 50%;
      background: #888;
      cursor: pointer;
    }

    .dot.active {
      background: #fff;
    }

    .arrow {
      position: absolute;
      top: 50%;
      transform: translateY(-50%);
      font-size: 2rem;
      color: #fff;
      background: rgba(0, 0, 0, 0.4);
      border: none;
      cursor: pointer;
      z-index: 3;
      padding: 10px;
    }

    .arrow.left {
      left: 10px;
    }

    .arrow.right {
      right: 10px;
    }
  </style>
</head>
<body>

  <div class="slider-container">

    <!-- Textbereich -->
    <div class="slider-text">
      <h2 id="title">Titel 1</h2>
      <p id="subtitle1">Untertitel 1a</p>
      <p id="subtitle2">Untertitel 1b</p>
    </div>

    <!-- Slider Bilder -->
    <div class="slider-track" id="track">
      <div class="slide" style="background-image: url('https://wp-display.com/wp-content/uploads/hometrainer.jpg');"
        data-title="Titel 1" data-subtitle1="Untertitel 1a" data-subtitle2="Untertitel 1b"></div>
      <div class="slide" style="background-image: url('https://wp-display.com/wp-content/uploads/rowmachine.jpg');"
        data-title="Titel 2" data-subtitle1="Untertitel 2a" data-subtitle2="Untertitel 2b"></div>
      <div class="slide" style="background-image: url('https://wp-display.com/wp-content/uploads/hometrainer.jpg');"
        data-title="Titel 3" data-subtitle1="Untertitel 3a" data-subtitle2="Untertitel 3b"></div>
    </div>

    <!-- Pfeile -->
    <button class="arrow left" onclick="prev()">‹</button>
    <button class="arrow right" onclick="next()">›</button>

    <!-- Dots -->
    <div class="dots" id="dots"></div>

  </div>

<script>
  const track = document.getElementById('track');
  const slides = track.children;
  const titleEl = document.getElementById('title');
  const subtitle1El = document.getElementById('subtitle1');
  const subtitle2El = document.getElementById('subtitle2');
  const dotsContainer = document.getElementById('dots');
  const sliderContainer = document.querySelector('.slider-container');
  let current = 0;
  let timer;

  // Dots erstellen
  for (let i = 0; i < slides.length; i++) {
    const dot = document.createElement('div');
    dot.className = 'dot';
    if (i === 0) dot.classList.add('active');
    dot.addEventListener('click', () => moveTo(i));
    dotsContainer.appendChild(dot);
  }

  const dots = dotsContainer.children;

  function updateText(index) {
    titleEl.style.opacity = 0;
    subtitle1El.style.opacity = 0;
    subtitle2El.style.opacity = 0;
    setTimeout(() => {
      const slide = slides[index];
      titleEl.textContent = slide.dataset.title;
      subtitle1El.textContent = slide.dataset.subtitle1;
      subtitle2El.textContent = slide.dataset.subtitle2;
      titleEl.style.opacity = 1;
      subtitle1El.style.opacity = 1;
      subtitle2El.style.opacity = 1;
    }, 200);
  }

  function moveTo(index) {
    track.style.transform = `translateX(-${index * 100}%)`;
    dots[current].classList.remove('active');
    dots[index].classList.add('active');
    updateText(index);
    current = index;
  }

  function next() {
    let nextIndex = (current + 1) % slides.length;
    moveTo(nextIndex);
  }

  function prev() {
    let prevIndex = (current - 1 + slides.length) % slides.length;
    moveTo(prevIndex);
  }

  function startTimer() {
    timer = setInterval(next, 5000);
  }

  function stopTimer() {
    clearInterval(timer);
  }

  // Hover-Events
  sliderContainer.addEventListener('mouseenter', stopTimer);
  sliderContainer.addEventListener('mouseleave', startTimer);

  // Pfeil-Buttons
  document.querySelector('.arrow.left')?.addEventListener('click', prev);
  document.querySelector('.arrow.right')?.addEventListener('click', next);

  // Initial
  updateText(0);
  startTimer();
</script>

</body>
</html>
