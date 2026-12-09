import $ from 'jquery';
 $('form.cart').on( 'click', 'button.plus, button.minus', function() {
     
    // Get current quantity values
    var qty = $( this ).closest( 'form.cart' ).find( '.qty' );
    var val   = parseFloat(qty.val());
    var max = parseFloat(qty.attr( 'max' ));
    var min = parseFloat(qty.attr( 'min' ));
    var step = parseFloat(qty.attr( 'step' ));

    // Change the value if plus or minus
    if ( $( this ).is( '.plus' ) ) {
       if ( max && ( max <= val ) ) {
          qty.val( max );
       } 
    else {
       qty.val( val + step );
         }
    } 
    else {
       if ( min && ( min >= val ) ) {
          qty.val( min );
       } 
       else if ( val > 1 ) {
          qty.val( val - step );
       }
    }
     
 });

$(document).on('click', 'form.cart button.plus, form.cart button.minus, form.woocommerce-cart-form button.plus, form.woocommerce-cart-form button.minus', function () {
    var qty = $(this).closest('.quantity').find('.qty');
    var val = parseFloat(qty.val());
    var max = parseFloat(qty.attr('max'));
    var min = parseFloat(qty.attr('min'));
    var step = parseFloat(qty.attr('step')) || 1;

    if ($(this).is('.plus')) {
        if (max && val >= max) {
            qty.val(max);
        } else {
            qty.val(val + step);
        }
    } else {
        if (min && val <= min) {
            qty.val(min);
        } else if (val > 1) {
            qty.val(val - step);
        }
    }

    qty.trigger('change');

    // Trigger update after 1 second
    setTimeout(function () {
        $('.actions .button[name="update_cart"]').prop('disabled', false).trigger('click');
    }, 1000);
});



$( document.body ).on( 'updated_cart_totals', function(){
  $('form.cart, form.woocommerce-cart-form').on('click', 'button.plus, button.minus', function () {
    var qty = $(this).closest('.quantity').find('.qty');
    var val = parseFloat(qty.val());
    var max = parseFloat(qty.attr('max'));
    var min = parseFloat(qty.attr('min'));
    var step = parseFloat(qty.attr('step'));

    if ($(this).is('.plus')) {
        if (max && val >= max) {
            qty.val(max);
        } else {
            qty.val(val + step);
        }
    } else {
        if (min && val <= min) {
            qty.val(min);
        } else if (val > 1) {
            qty.val(val - step);
        }
    }

    qty.trigger('change'); // odpala zdarzenia WooCommerce

    // Odblokuj i kliknij przycisk po 1 sekundzie
    setTimeout(function () {
        $('.actions .button[name="update_cart"]').prop('disabled', false).trigger('click');
    }, 1000);
});
});



if ($(window).width() > 1000){
  if ($('.post__sidebar').length) {
    var sidebar = new StickySidebar('.post__sidebar', {
        topSpacing: 180, // Odstęp od góry (np. dla sticky headera)
        bottomSpacing: 30, // Odstęp od dołu
        containerSelector: '.post__row', // Rodzic, w którym ma działać sticky
        innerWrapperSelector: '.adver__sidebar' // Wewnętrzny kontener do "klejenia"
    });
  }
  if ($('.summary.entry-summary').length) {
    var sidebar = new StickySidebar('.summary.entry-summary', {
        topSpacing: 180, // Odstęp od góry (np. dla sticky headera)
        bottomSpacing: 30, // Odstęp od dołu
        containerSelector: '.single-product-details', // Rodzic, w którym ma działać sticky
        innerWrapperSelector: '.adver__sidebar' // Wewnętrzny kontener do "klejenia"
    });
  }
  // Aktualizacja sticky po zmianie zakładki (jeśli używasz WooCommerce default)
  $(document).on('click', '.woocommerce-tabs .wc-tabs a', function () {
    setTimeout(function () {
      sidebar.updateSticky();
    }, 300); // małe opóźnienie dla animacji
  });

  // Jeśli masz własny accordion jak w Twoim HTMLu
  $(document).on('click', '.js-accordion .c-accordion__content-title', function () {
    setTimeout(function () {
      sidebar.updateSticky();
    }, 300);
  });
} 


$('.c-accordion__content-wrapper .c-accordion__content').each(function(){
   $(this).find('.c-accordion__content-title').on('click', function(){
      
      if($(this).parent().hasClass('is-open')){
         $('.c-accordion__content').removeClass('is-open');
      }else{
        //  $('.c-accordion__content').removeClass('is-open');
         $(this).parent().addClass('is-open');
      }
   });
});

$('.gotoreview').on('click', function(e){
   e.preventDefault();
   $('html, body').animate({
      scrollTop: $('#tab-reviews').offset().top - 150
   }, 500);
});


$(".undertitle_form").click(function (){
   $(this).hide();
   $('.out__form').slideDown();
   setTimeout(function () {
      sidebar.updateSticky();
    }, 300); 
});
$(".hidebtnsprod").click(function (){
  $('.out__form').slideUp();
  setTimeout(function () {
     $('.undertitle_form').show();
      sidebar.updateSticky();
    }, 300); 
});

$(".contact-price").click(function (e){
   e.preventDefault();
   $(".undertitle_form").hide();
   $('.out__form').slideDown();
   $('html, body').animate({
      scrollTop: $('.out__form').offset().top - 200
   }, 500);
      setTimeout(function () {
      sidebar.updateSticky();
    }, 600);  
});



// document.addEventListener("DOMContentLoaded", function () {
//     // sprawdzamy czy na stronie jest formularz wariantów
//     if (document.querySelector('.variations_form')) {
//         var customPrice = document.querySelector('.custom-price-wrapper');
//         if (customPrice) {
//             customPrice.style.display = "none";
//         }
//     }
// });

$('.woof_price2_search_container').on('click', function(e) {
      // Sprawdź, czy kliknięto h4 lub jego potomka
      if ($(e.target).closest('h4').length > 0) {
        // Właściwe działanie
        $('.woof_price2_search_container .chosen-container-single').slideToggle();
        $('.woof_price2_search_container').toggleClass('openprice');
      }
    });
    setTimeout(function() {
      $('.woof_front_toggle.woof_front_toggle_opened').removeClass('woof_front_toggle_opened');
      $('.woof_container_inner .woof_block_html_items').hide();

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
$('.woof_autohide_wrapper a').on('click', function(){
    $(this).toggleClass('activ');
    $('body').toggleClass('no-scroll');
});
 $('.mobilefiltr').on('click', function(){
  $(this).toggleClass('activ');

  $('body').toggleClass('noscroll');
  $('.woo_head_start2').addClass('whs__stick');
  $('.woo_head_start2 .woof_autohide_wrapper a').trigger('click');
  $('.woo_head_start2 .woof_show_auto_form').addClass("XXXXX");
});
 $('.mobilefiltr.activ').on('click', function(){
  $(this).removeClass('activ');
  $('.woo_head_start2').removeClass('whs__stick');
});

 document.addEventListener('DOMContentLoaded', function () {
  const sorting = document.querySelector('.woocommerce-ordering');
  const target = document.querySelector('.widget-woof .woof_redraw_zone .woof_submit_search_form_container');
  const target_mb = document.querySelector('.woo_head_start .woof_products_top_panel_content');
  const mobilesort2 = document.querySelector('.mobilesort');
  if (window.innerWidth > 758 && sorting && target) {
    target.parentNode.insertBefore(sorting, target); // Na większych ekranach
  } else if (window.innerWidth <= 758 ) {
    // Tworzymy nowy div o klasie .mobilesort
    
    // Dodajemy .woocommerce-ordering do .mobilesort
    mobilesort2.appendChild(sorting);

    // Umieszczamy .mobilesort przed .woof_products_top_panel_content
    // target_mb.parentNode.insertBefore(mobileSortDiv, target_mb);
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

        const $toggle = jQuery('<div class="woof-more-toggle">Zobacz wszystkie</div>');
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


document.addEventListener('DOMContentLoaded', function () {
    const showMoreTile = document.querySelector('[data-role="show-more"]');
    if (showMoreTile) {
        showMoreTile.addEventListener('click', function () {
            document.querySelectorAll('.hidden-subcategory').forEach(el => {
                el.style.display = 'flex';
            });
            showMoreTile.style.display = 'none'; // ukryj kafelek
        });
    }
});



// const filterHeader = document.querySelector('.filtertitle'); // Twój nagłówek "Filtruj"
document.addEventListener('DOMContentLoaded', function () {
setTimeout(function () {
  
  const filterTitle = document.querySelector('.filtertitle'); // <- Twój nagłówek
  const woof_autohide_wrapper = document.querySelector('.woof_autohide_wrapper'); // <- Twój nagłówek
	const filterContainers = document.querySelectorAll('.woof_container');

	if (filterTitle && filterContainers.length) {
		let anyVisible = false;
    
		filterContainers.forEach(container => {
			const style = window.getComputedStyle(container);
			if (style.display !== 'none') {
				anyVisible = true;
			}
      console.log(style.display);
		});

		if (!anyVisible) {
			filterTitle.style.display = 'none';
			woof_autohide_wrapper.style.display = 'none';
		}
	}
  }, 1100); // 300ms opóźnienia – możesz zwiększyć jeśli trzeba
});