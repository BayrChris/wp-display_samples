 <style>

    .slider-container {
      position: relative;
      width: 100%;
      overflow: hidden;
    }

    .cs_slider_track {
      display: flex;
      transition: transform 0.5s ease-in-out;
      height: 100%;
    }

.slide {
  flex: 0 0 100%; /* <--- DAS ist entscheidend */
  height: 100%;
  position: relative;
  display: flex;
  justify-content: center;
  align-items: center;
  color: white;
  background-repeat: no-repeat;
  background-size: cover;
  background-position: center;
}
	.slide-content {
		pointer-events: none;
		position: relative;
		width: 100%;
		height: 100%;
	}
	
    .slide-title,
    .slide-subtext-1,
    .slide-subtext-2 {
      opacity: 0;
      transition: all 0.6s ease;
    }

    .slide-title {
      transform: translateX(-40px);
    }

    .slide.active .slide-title {
      transform: translateX(0);
      opacity: 1;
      transition-delay: 0.2s;
    }

    .slide-subtext-1 {
      transform: translateY(30px);
    }

    .slide.active .slide-subtext-1 {
      transform: translateY(0);
      opacity: 1;
      transition-delay: 0.7s;
    }

    .slide-subtext-2 {
      transform: translateX(40px);
    }

    .slide.active .slide-subtext-2 {
      transform: translateX(0);
      opacity: 1;
      transition-delay: 1.2s;
    }

    .dots {
      position: absolute;
      bottom: 15px;
      left: 50%;
      transform: translateX(-50%);
      display: flex;
      gap: 10px;
    }

    .dot {
      width: 12px;
      height: 12px;
      border-radius: 50%;
      background-color: #999999;
      cursor: pointer;
    }

    .dot.active {
      background-color: #222222;
    }

    .nav-arrow {
      position: absolute;
      top: 50%;
      transform: translateY(-50%);
      font-size: 2rem;
      background: rgba(0, 0, 0, 0.5);
      color: white;
      padding: 0.4em 0.6em;
      cursor: pointer;
      opacity: 0;
      transition: opacity 0.3s ease;
      user-select: none;
    }

    .slider-container:hover .nav-arrow {
      opacity: 1;
    }

    .nav-left {
      left: 10px;
    }

    .nav-right {
      right: 10px;
    }
    
	.wpd_overlay a {
		position: absolute;
		width: 100%;
		height: 100%;
		top: 0px;
		left: 0px;
	}

  </style>

	<div class="slider-container" id="slider">
	  <div class="cs_slider_track" id="sliderTrack">
		  


				 <div class="slide" style="background: red;"></div>
				 <div class="slide" style="background: blue;"></div>
				 <div class="slide" style="background: black;"></div>
	  </div>
	
		<div class="nav-arrow nav-left" id="prevBtn">❮</div>
		<div class="nav-arrow nav-right" id="nextBtn">❯</div>
		
		<div class="dots" id="dotsContainer"></div>
	</div>
	

<script>
  const track = document.getElementById('sliderTrack');
  const dotsContainer = document.getElementById('dotsContainer');
  const slider = document.getElementById('slider');
  const slides = track.children;
  const totalSlides = slides.length;

  // Setze erste Slide auf aktiv beim Laden
  slides[0].classList.add('active');

  let currentIndex = 0;
  let interval;

  // Dots erstellen
  for (let i = 0; i < totalSlides; i++) {
    const dot = document.createElement('div');
    dot.classList.add('dot');
    if (i === 0) dot.classList.add('active');
    dot.addEventListener('click', () => moveToSlide(i));
    dotsContainer.appendChild(dot);
  }

  const dots = dotsContainer.children;

  function moveToSlide(index) {
    track.style.transform = `translateX(-${index * 100}%)`;

    dots[currentIndex].classList.remove('active');
    dots[index].classList.add('active');

    slides[currentIndex].classList.remove('active');
    slides[index].classList.add('active');

    currentIndex = index;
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

  // Pfeilnavigation
  document.getElementById('nextBtn').addEventListener('click', nextSlide);
  document.getElementById('prevBtn').addEventListener('click', prevSlide);

  // Hover stop
  slider.addEventListener('mouseenter', () => clearInterval(interval));
  slider.addEventListener('mouseleave', resetInterval);
</script>

