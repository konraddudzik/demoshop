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
