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
                console.log($(this));
                $(this).addClass('hidden');
            }
        });

        const $toggle = $('<div class="woof-more-toggle">Zobacz więcej filtrów</div>');
        $container.append($toggle);

        $toggle.on('click', function () {
            $container.find('.woof_container.hidden').slideDown().removeClass('hidden');
            $(this).hide();
        });
    }
}

function watchWoofZone() {
    const target = document.querySelector('.woof_redraw_zone');
    if (!target) return;

    const observer = new MutationObserver((mutations, obs) => {
        obs.disconnect();
        initWoofMoreToggle($(target));

        setTimeout(() => {
            obs.observe(target, { childList: true, subtree: true });
        }, 100);
    });

    observer.observe(target, { childList: true, subtree: true });
}

$(document).ready(function () {
    if (window.innerWidth > 720) {
        initWoofMoreToggle($('.woof_redraw_zone'));
        watchWoofZone();
    }
});





setTimeout(() => {
$('.current-cat').parent().show();

   if ($('.wpb-wmca-current-cat-parent').parent().hasClass('children')){
      $('.wpb-wmca-current-cat-parent').parent().show();
   }

}, 3000);


setTimeout(function() {
      $('.shop__catalog--top .woof_front_toggle.woof_front_toggle_opened').removeClass('woof_front_toggle_opened');
      $('.shop__catalog--top .woof_container_inner .woof_block_html_items').hide();

 }, 500 );
 $('.woof_front_toggle').on('click',function(){
   if ($(this).hasClass('woof_front_toggle_opened')) {
    return;
  }
    // Zamknij wszystkie inne otwarte elementy
  $('.woof_front_toggle').not(this).removeClass('woof_front_toggle_opened');
  $('.woof_block_html_items.woof_closed_block.woof_closed_block').slideUp(200);

  // Przełącz klasę na klikniętym elemencie
  $(this).toggleClass('woof_front_toggle_opened');
})




