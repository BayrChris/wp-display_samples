

<script>
/*
document.addEventListener('DOMContentLoaded', function () {
  const previewElements = document.querySelectorAll('[id$="_PREVIEW"]');

  previewElements.forEach(el => {
    if (el.id === 'Background_PREVIEW') return;
    else if(el.id === 'Popup_PREVIEW') return; // <== ausgeschlossen
          else if(el.classList.contains('wpd_no_drag')) return;


    // --- 1. Auswahl durch Klick + Rahmen
    el.addEventListener('click', function (e) {
      previewElements.forEach(p => p.style.outline = 'none');
      this.style.outline = '2px dashed #00f';
      e.stopPropagation();
    });

    // --- 2. Dragging
    el.style.position = 'absolute';
    el.style.cursor = 'move';

    let isDragging = false;
    let startX, startY, startLeft, startTop;

    el.addEventListener('mousedown', function (e) {
      isDragging = true;
      startX = e.clientX;
      startY = e.clientY;
      startLeft = parseInt(getComputedStyle(this).left) || 0;
      startTop = parseInt(getComputedStyle(this).top) || 0;

      e.preventDefault();
    });

    document.addEventListener('mousemove', function (e) {
      if (!isDragging) return;
      const dx = e.clientX - startX;
      const dy = e.clientY - startY;
      el.style.left = (startLeft + dx) + 'px';
      el.style.top = (startTop + dy) + 'px';
    });

    document.addEventListener('mouseup', function () {
      isDragging = false;
    });

    // --- 3. Resize-Ecke
    const resizer = document.createElement('div');
    resizer.style.width = '12px';
    resizer.style.height = '12px';
    resizer.style.position = 'absolute';
    resizer.style.right = '0';
    resizer.style.bottom = '0';
    resizer.style.cursor = 'nwse-resize';
    resizer.style.background = '#00f';
    resizer.style.zIndex = '9999';
    el.appendChild(resizer);

    let isResizing = false;
    let startWidth, startHeight;

    resizer.addEventListener('mousedown', function (e) {
      e.stopPropagation();
      isResizing = true;
      startX = e.clientX;
      startY = e.clientY;
      startWidth = parseInt(getComputedStyle(el).width);
      startHeight = parseInt(getComputedStyle(el).height);
      e.preventDefault();
    });

    document.addEventListener('mousemove', function (e) {
      if (!isResizing) return;
      const dx = e.clientX - startX;
      const dy = e.clientY - startY;
      el.style.width = (startWidth + dx) + 'px';
      el.style.height = (startHeight + dy) + 'px';
    });

    document.addEventListener('mouseup', function () {
      isResizing = false;
    });
  });

  // Rahmen zurücksetzen bei Klick außerhalb
  document.addEventListener('click', () => {
    previewElements.forEach(p => {
      if (p.id !== 'Background_PREVIEW') {
        p.style.outline = 'none';
      }
    });
  });
});


function fitTextToContainer(el) {
  const parent = el.parentElement;
  if (!parent) return;

  const parentWidth = parent.offsetWidth;
  el.style.fontSize = (parentWidth / 5) + 'px'; // Passe den Teiler nach Bedarf an
}


// Auf alle .auto-font anwenden
function applyFitText() {
  document.querySelectorAll('.auto-font').forEach(fitTextToContainer);
}

// Beim Laden & Resizing des Fensters
window.addEventListener('load', applyFitText);
window.addEventListener('resize', applyFitText);

// Beobachte jede übergeordnete Div mit ResizeObserver
document.querySelectorAll('.auto-font').forEach(el => {
  const parent = el.parentElement;
  if (!parent) return;

  const resizeObserver = new ResizeObserver(() => {
    fitTextToContainer(el);
  });

  resizeObserver.observe(parent);
});


//simple Slider

/* Make instances accessible from anywhere
window.wpdSliders = [];
window.wpdSlidersById = {};

document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('.wpd-slider').forEach((el) => {
    const api = initWpdSlider(el);
    if (!api) return;
    wpdSliders.push(api);
    const key = el.dataset.handle || el.id; // optional: data-handle or element id
    if (key) wpdSlidersById[key] = api;
  });
});

function initWpdSlider(root){
  const track    = root.querySelector('.wpd-slider-track');
  const slides   = Array.from(root.querySelectorAll('.wpd-slide'));
  const prevBtn  = root.querySelector('.wpd-prev');
  const nextBtn  = root.querySelector('.wpd-next');
  const dotsWrap = root.querySelector('.wpd-dots');
  if (!track || !slides.length) return null;

  let index   = 0;
  let timer   = null;
  let isAuto  = (root.dataset.autoplay ?? 'true') === 'true'; // mutable autoplay flag
  const intervalMs = Number(root.dataset.interval) || 5000;
  const pauseHover = (root.dataset.pauseOnHover ?? 'true') === 'true';

  // Build dots
  const dots = [];
  if (dotsWrap){
    dotsWrap.innerHTML = '';
    slides.forEach((_, i) => {
      const b = document.createElement('button');
      b.type = 'button';
      b.className = 'dot';
      b.setAttribute('aria-label', 'Go to slide ' + (i + 1));
      b.addEventListener('click', () => goTo(i));
      dotsWrap.appendChild(b);
      dots.push(b);
    });
  }

  // Core mechanics
  function update(){
    track.style.transform = `translateX(-${index * 100}%)`;
    slides.forEach((s, i) => s.classList.toggle('is-active', i === index));
    dots.forEach((d, i) => d.toggleAttribute('aria-current', i === index));
  }
  function goTo(i){
    index = i;
    update();
    if (isAuto) restart();
  }
  function nextSlide(){ goTo((index + 1) % slides.length); }
  function prevSlide(){ goTo((index - 1 + slides.length) % slides.length); }
  function restart(){ stop(); timer = setInterval(nextSlide, intervalMs); }
  function stop(){ if (timer) clearInterval(timer); timer = null; }

  // Controls
  prevBtn?.addEventListener('click', () => { prevSlide(); if (isAuto) restart(); });
  nextBtn?.addEventListener('click', () => { nextSlide(); if (isAuto) restart(); });

  // Hover behavior (only if autoplay is enabled)
  if (pauseHover){
    root.addEventListener('mouseenter', () => { if (isAuto) stop(); });
    root.addEventListener('mouseleave', () => { if (isAuto) restart(); });
  }

  // Init
  update();
  if (isAuto) restart();

  // Public API returned to the caller
  return {
    stopSlider(){ isAuto = false; stop(); },   // fully stop autoplay, no restart on hover/click
    startSlider(){ if (!timer){ isAuto = true; restart(); } },
    goTo,
    nextSlide,
    prevSlide,
    isAutoplay(){ return isAuto; }
  };
}
*/

</script>

