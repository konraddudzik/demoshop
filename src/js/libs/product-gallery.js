
jQuery(function ($) {

    const galleryElement = document.querySelector('.js-gallery-swiper');
    const thumbsElement  = document.querySelector('.js-thumbs-swiper');

    if (!galleryElement || !thumbsElement) return;

    const galleryWrapper = galleryElement.querySelector('.swiper-wrapper');
    const thumbsWrapper  = thumbsElement.querySelector('.swiper-wrapper');
    const galleryContainer = galleryElement.closest('.prodgalwrap');

    if (!galleryWrapper || !thumbsWrapper || !galleryContainer) return;

    // Aktualny układ galerii z ustawień WooCommerce.
    const galleryLayout = galleryContainer.dataset.galleryLayout || 'below';

    // ==========================================
    // ORYGINALNA GALERIA PRODUKTU
    // ==========================================

    const originalGallery = Array.from(
        galleryWrapper.querySelectorAll('.swiper-slide')
    ).map(slide => {

        const img  = slide.querySelector('img');
        const link = slide.querySelector('a');

        return {
            src: img?.getAttribute('src') || '',
            full: link?.getAttribute('href') || img?.dataset.zoom || img?.src || '',
            alt: img?.getAttribute('alt') || ''
        };

    });

    const originalThumbs = Array.from(
        thumbsWrapper.querySelectorAll('.swiper-slide img')
    ).map(img => ({
        src: img.getAttribute('src') || '',
        alt: img.getAttribute('alt') || ''
    }));

    let gallerySwiper = null;
    let thumbsSwiper  = null;
    let lightbox      = null;
    let zoomView      = null;

    // ==========================================
    // NISZCZENIE INSTANCJI
    // ==========================================

    function destroyGallery() {

        if (galleryElement.swiper && !galleryElement.swiper.destroyed) {
            galleryElement.swiper.destroy(true, true);
        }

        if (thumbsElement.swiper && !thumbsElement.swiper.destroyed) {
            thumbsElement.swiper.destroy(true, true);
        }

        gallerySwiper = null;
        thumbsSwiper  = null;

        if (lightbox) {
            lightbox.destroy();
            lightbox = null;
        }

        if (zoomView) {
            zoomView.remove();
            zoomView = null;
        }
    }

    // ==========================================
    // INICJALIZACJA LIGHTBOX
    // ==========================================

    function initLightbox() {

        if (typeof GLightbox === 'function') {

            lightbox = GLightbox({
                selector: '.js-gallery-swiper a',
                loop: true,
                touchNavigation: true
            });

        }
    }

    // ==========================================
    // INICJALIZACJA GALERII
    // ==========================================

    function initGallery() {

        const count = galleryWrapper.querySelectorAll('.swiper-slide').length;

        if (!count) return;

        const prev = galleryElement.querySelector('.swiper-button-prev');
        const next = galleryElement.querySelector('.swiper-button-next');

        const thumbsCount = thumbsWrapper.querySelectorAll('.swiper-slide').length;

        // Widoczność strzałek.
        prev?.classList.toggle('hidethis', count < 2);
        next?.classList.toggle('hidethis', count < 2);

        // KAFELKI
        if (galleryLayout === 'grid') {

            thumbsElement.style.display = 'none';
            thumbsElement.classList.add('hidethis');

            initLightbox();
            initZoom();

            console.log('Galeria kafelkowa:', count);

            return;
        }

        // MINIATURY POD LUB OBOK
        thumbsElement.style.display = thumbsCount <= 1 ? 'none' : '';
        thumbsElement.classList.toggle('hidethis', thumbsCount < 2);

        const sideLayout = galleryLayout === 'side';

        // Swiper miniaturek.
        thumbsSwiper = new Swiper(thumbsElement, {

            direction: sideLayout ? 'vertical' : 'horizontal',

            slidesPerView: sideLayout ? 5 : 3,
            spaceBetween: 15,

            freeMode: true,
            watchSlidesProgress: true,

            observer: true,
            observeParents: true,

            breakpoints: sideLayout ? {} : {
                768: {
                    slidesPerView: 3
                },
                1024: {
                    slidesPerView: 3
                }
            }

        });

        // Główna galeria.
        gallerySwiper = new Swiper(galleryElement, {

            loop: count > 1,
            spaceBetween: 10,
            autoHeight: true,

            observer: true,
            observeParents: true,

            navigation: {
                nextEl: next,
                prevEl: prev
            },

            thumbs: count > 1 ? {
                swiper: thumbsSwiper
            } : undefined

        });

        initLightbox();
        initZoom();

        thumbsSwiper.update();
        gallerySwiper.update();

        console.log('Galeria zainicjalizowana:', {
            layout: galleryLayout,
            main: gallerySwiper.slides.length,
            thumbs: thumbsSwiper.slides.length
        });
    }

    // ==========================================
    // ZOOM
    // ==========================================

    function initZoom() {

        zoomView = document.createElement('div');
        zoomView.classList.add('custom-zoom-view');
        zoomView.style.display = 'none';

        document.body.appendChild(zoomView);

        galleryElement.querySelectorAll('img[data-zoom]').forEach(img => {

            img.addEventListener('mouseenter', () => {

                zoomView.style.backgroundImage =
                    `url("${img.dataset.zoom}")`;

                zoomView.style.display = 'block';

            });

            img.addEventListener('mousemove', e => {

                const rect = img.getBoundingClientRect();

                const x = ((e.clientX - rect.left) / rect.width) * 100;
                const y = ((e.clientY - rect.top) / rect.height) * 100;

                zoomView.style.backgroundPosition = `${x}% ${y}%`;

                const zoomSize = 200;

                zoomView.style.left = `${e.pageX - zoomSize / 2}px`;
                zoomView.style.top  = `${e.pageY - zoomSize / 2}px`;

            });

            img.addEventListener('mouseleave', () => {
                zoomView.style.display = 'none';
            });

        });
    }

    // ==========================================
    // BUDOWANIE GALERII WARIANTU
    // ==========================================

    function buildGallery(images) {

        destroyGallery();

        galleryWrapper.innerHTML = '';
        thumbsWrapper.innerHTML  = '';

        images.forEach(image => {

            // Zdjęcie główne.
            const slide = document.createElement('div');
            slide.className = 'swiper-slide';

            const link = document.createElement('a');
            link.href = image.full || image.src;

            const img = document.createElement('img');
            img.src = image.src;
            img.alt = image.alt || '';
            img.dataset.zoom = image.full || image.src;

            link.appendChild(img);
            slide.appendChild(link);

            galleryWrapper.appendChild(slide);

            // Miniatura.
            const thumbSlide = document.createElement('div');
            thumbSlide.className = 'swiper-slide';

            const thumbImg = document.createElement('img');
            thumbImg.src = image.thumb || image.src;
            thumbImg.alt = image.alt || '';

            thumbSlide.appendChild(thumbImg);
            thumbsWrapper.appendChild(thumbSlide);

        });

        initGallery();
    }

    // ==========================================
    // PRZYWRACANIE ORYGINALNEJ GALERII
    // ==========================================

    function restoreGallery() {

        destroyGallery();

        galleryWrapper.innerHTML = '';
        thumbsWrapper.innerHTML  = '';

        // Oryginalne zdjęcia główne.
        originalGallery.forEach(image => {

            const slide = document.createElement('div');
            slide.className = 'swiper-slide';

            const link = document.createElement('a');
            link.href = image.full;

            const img = document.createElement('img');
            img.src = image.src;
            img.alt = image.alt;
            img.dataset.zoom = image.full;

            link.appendChild(img);
            slide.appendChild(link);

            galleryWrapper.appendChild(slide);

        });

        // Oryginalne miniatury.
        originalThumbs.forEach(image => {

            const slide = document.createElement('div');
            slide.className = 'swiper-slide';

            const img = document.createElement('img');
            img.src = image.src;
            img.alt = image.alt;

            slide.appendChild(img);
            thumbsWrapper.appendChild(slide);

        });

        console.log('Przywracanie oryginalnej galerii:', {
            main: galleryWrapper.querySelectorAll('.swiper-slide').length,
            thumbs: thumbsWrapper.querySelectorAll('.swiper-slide').length
        });

        initGallery();
    }

    // ==========================================
    // START
    // ==========================================

    initGallery();

    // ==========================================
    // ZMIANA WARIANTU
    // ==========================================

    $('form.variations_form')
        .off('show_variation.productGallery')
        .on('show_variation.productGallery', function (event, variation) {

            if (!variation) return;

            if (
                Array.isArray(variation.custom_gallery) &&
                variation.custom_gallery.length > 0
            ) {

                buildGallery(variation.custom_gallery);

            } else {

                restoreGallery();

            }

        });

    // ==========================================
    // RESET WARIANTÓW
    // ==========================================

    $('form.variations_form')
        .off('reset_data.productGallery')
        .on('reset_data.productGallery', function () {

            restoreGallery();

        });

});
