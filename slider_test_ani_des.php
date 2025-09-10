<!DOCTYPE html>
<html lang="de">
<head>
  <meta charset="UTF-8">
  <title>Slider mit Background-Images</title>
  <style>
    html, body {
      margin: 0;
      padding: 0;
      font-family: sans-serif;
    }

    #slider {
      position: relative;
      width: 100%;
      max-width: 100%;
      height: 500px;
      overflow: hidden;
    }

    #sliderTrack {
      display: flex;
      width: 100%;
      height: 100%;
      transition: transform 0.6s ease;
    }

    .slide {
      min-width: 100%;
      height: 100%;
      position: relative;
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      box-sizing: border-box;
    }

    .slide-description {
      position: absolute;
      bottom: 30px;
      left: 30px;
      background: rgba(0, 0, 0, 0.6);
      color: #fff;
      padding: 15px 20px;
      border-radius: 5px;
      max-width: 90%;
      opacity: 0;
      transform: translateY(20px);
      transition: opacity 0.6s ease, transform 0.6s ease;
    }

    .slide.active .slide-description {
      opacity: 1;
      transform: translateY(0);
    }

    .slide-description.exit {
      opacity: 0 !important;
      transform: translateY(20px) !important;
    }

    .nav-btn {
      position: absolute;
      top: 50%;
      transform: translateY(-50%);
      background: rgba(0, 0, 0, 0.5);
      color: white;
      border: none;
      padding: 10px;
      cursor: pointer;
      z-index: 10;
    }

    #prevBtn { left: 10px; }
    #nextBtn { right: 10px; }

    #dotsContainer {
      display: flex;
      justify-content: center;
      gap: 10px;
      margin-top: 15px;
    }

    .dot {
      width: 12px;
      height: 12px;
      background-color: #bbb;
      border-radius: 50%;
      cursor: pointer;
    }

    .dot.active {
      background-color: #333;
    }

    @media (max-width: 768px) {
      #slider {
        height: 300px;
      }

      .slide-description {
        bottom: 20px;
        left: 20px;
        font-size: 14px;
      }
    }
  </style>
</head>
<body>

  <div id="slider">
    <div id="sliderTrack">
      <div class="slide active" style="background-image: url('https://picsum.photos/1200/500?random=1');">
        <div class="slide-description">Erster Slide – Willkommen im Abenteuer!</div>
      </div>
      <div class="slide" style="background-image: url('https://picsum.photos/1200/500?random=2');">
        <div class="slide-description">Zweiter Slide – Genieße die Natur</div>
      </div>
      <div class="slide" style="background-image: url('https://picsum.photos/1200/500?random=3');">
        <div class="slide-description">Dritter Slide – Zeit für Entspannung</div>
      </div>
    </div>

    <button id="prevBtn" class="nav-btn">&#10094;</button>
    <button id="nextBtn" class="nav-btn">&#10095;</button>
  </div>

  <div id="dotsContainer"></div>

  <script>
    const track = document.getElementById('sliderTrack');
    const dotsContainer = document.getElementById('dotsContainer');
    const slider = document.getElementById('slider');
    const slides = track.children;
    const totalSlides = slides.length;

    slides[0].classList.add('active');

    let currentIndex = 0;
    window.interval = null;

    for (let i = 0; i < totalSlides; i++) {
      const dot = document.createElement('div');
      dot.classList.add('dot');
      if (i === 0) dot.classList.add('active');
      dot.addEventListener('click', () => moveToSlide(i));
      dotsContainer.appendChild(dot);
    }

    const dots = dotsContainer.children;

    function moveToSlide(index) {
      const currentSlide = slides[currentIndex];
      const nextSlide = slides[index];
      const currentDescription = currentSlide.querySelector('.slide-description');
      const nextDescription = nextSlide.querySelector('.slide-description');

      if (currentDescription) {
        currentDescription.classList.add('exit');
      }

      setTimeout(() => {
        track.style.transform = `translateX(-${index * 100}%)`;

        dots[currentIndex].classList.remove('active');
        dots[index].classList.add('active');

        currentSlide.classList.remove('active');
        nextSlide.classList.add('active');

        if (nextDescription) {
          nextDescription.classList.remove('exit');
        }

        currentIndex = index;
      }, 300);

      resetInterval();
    }

    function nextSlide() {
      const nextIndex = (currentIndex + 1) % totalSlides;
      moveToSlide(nextIndex);
    }

    function prevSlide() {
      const prevIndex = (currentIndex - 1 + totalSlides) % totalSlides;
      moveToSlide(prevIndex);
    }

    function resetInterval() {
      clearInterval(interval);
      interval = setInterval(nextSlide, 5000);
    }

    resetInterval();

    document.getElementById('nextBtn').addEventListener('click', nextSlide);
    document.getElementById('prevBtn').addEventListener('click', prevSlide);

    slider.addEventListener('mouseenter', () => clearInterval(interval));
    slider.addEventListener('mouseleave', resetInterval);
  </script>

</body>
</html>
