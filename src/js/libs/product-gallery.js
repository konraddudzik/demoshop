document.addEventListener('DOMContentLoaded', () => {

  /* ===== Thumbs Swiper ===== */
  const thumbsSwiper = new Swiper('.js-thumbs-swiper', {
    slidesPerView: 3,
    spaceBetween: 15,
    freeMode: true,
    watchSlidesProgress: true,
    breakpoints: {
      768: { slidesPerView: 3 },
      1024: { slidesPerView: 3 }
    }
  });

  /* ===== Główny Swiper ===== */
  const gallerySwiper = new Swiper('.js-gallery-swiper', {
    loop: true,
    spaceBetween: 10,
    autoHeight: true,
    navigation: {
      nextEl: '.swiper-button-next',
      prevEl: '.swiper-button-prev'
    },
    thumbs: {
      swiper: thumbsSwiper
    }
  });

  /* ===== Lightbox ===== */
  const lightbox = GLightbox({
    selector: '.js-gallery-swiper a',
    loop: true,
    touchNavigation: true
  });

  /* ===== Zoom ===== */
  // document.querySelectorAll('.js-gallery-swiper img[data-zoom]')
  // .forEach(img => new Drift(img, {
  //   paneContainer: document.querySelector('.js-gallery-swiper'), // poza slidami
  //   inlinePane: false,      // osobne okienko
  //   hoverBoundingBox: true, // ramka na podglądanym fragmencie
  //   sourceAttribute: 'data-zoom',
  //   zoomFactor: 6           // możesz zwiększyć lub zmniejszyć
  // }));

  
  
});
document.querySelectorAll('.js-gallery-swiper img[data-zoom]').forEach(img => {
  console.log('Zoom initialized for', img);
  const zoomView = document.createElement('div');
  zoomView.classList.add('custom-zoom-view');
  zoomView.style.backgroundImage = `url(${img.getAttribute('data-zoom')})`;

  // Dodajemy do body, by nie ograniczać się do kontenera
  document.body.appendChild(zoomView);

  img.addEventListener('mouseenter', () => {
    zoomView.style.display = 'block';
  });

  img.addEventListener('mousemove', e => {
    const rect = img.getBoundingClientRect();
    const xPercent = ((e.clientX - rect.left) / rect.width) * 100;
    const yPercent = ((e.clientY - rect.top) / rect.height) * 100;

    zoomView.style.backgroundPosition = `${xPercent}% ${yPercent}%`;

    const zoomSize = 200; // szerokość/wysokość lupy

    // Wyśrodkowanie względem kursora
    zoomView.style.left = `${e.pageX - zoomSize / 2}px`;
    zoomView.style.top = `${e.pageY - zoomSize / 2}px`;
  });

  img.addEventListener('mouseleave', () => {
    zoomView.style.display = 'none';
  });
});
