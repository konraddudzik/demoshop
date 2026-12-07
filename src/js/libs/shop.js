import $ from 'jquery';

document.addEventListener('click', function (e) {
    const button = e.target.closest('.shop__filters-toggle');

    if (!button) return;

    const catalog = button.closest('.shop__catalog');

    if (!catalog) return;

    const isOpen = catalog.classList.toggle('filters-open');

    button.setAttribute('aria-expanded', isOpen ? 'true' : 'false');

    const icon = button.querySelector('.shop__filters-toggle-icon');

    if (icon) {
        icon.textContent = isOpen ? '−' : '+';
    }
});


function initWoofMoreToggle($container) {
    // 🔒 Uruchamiaj tylko na ekranach większych niż 720px
    if (window.innerWidth <= 720) return;

    const $items = $container.find('.woof_container'); 

    // Jeśli już był toggle, usuń go
    $container.find('.woof-more-toggle').remove();

    if ($items.length > 4) {
        $items.each(function (index) {
            if (index >= 4) {
                jQuery(this).addClass('hidden');
            }
        });

        const $toggle = jQuery('<div class="woof-more-toggle">Zobacz więcej filtrów - do sprawdzniea</div>');
        $container.append($toggle);

        $toggle.on('click', function () {
            $container.find('.woof_container.hidden').slideDown().removeClass('hidden');
            jQuery(this).hide();
        });
    }
}

function watchWoofZone() {
    const target = document.querySelector('.woof_redraw_zone');
    if (!target) return;

    const observer = new MutationObserver((mutations, obs) => {
        obs.disconnect();
        initWoofMoreToggle(jQuery(target));

        setTimeout(() => {
            obs.observe(target, { childList: true, subtree: true });
        }, 100);
    });

    observer.observe(target, { childList: true, subtree: true });
}

jQuery(document).ready(function () {
    if (window.innerWidth > 720) {
        initWoofMoreToggle(jQuery('.woof_redraw_zone'));
        watchWoofZone();
    }
});
