import $ from 'jquery';

jQuery(document).ready(function($) {
  const $popup = $('.hotspot-popup');

  $('.hotspot').on('click', function(e) {
    console.log("TESTSTSTSTST");
    e.stopPropagation();

    const $this = $(this);

    const image = $this.data('image');
    const title = $this.data('title');
    const text = $this.data('text');
    const link = $this.data('link');

    $popup.find('.hotspot-popup__image').attr('src', image);
    $popup.find('.hotspot-popup__title').text(title);
    $popup.find('.hotspot-popup__text').text(text);
    $popup.find('.hotspot-popup__link').attr('href', link);

    // Ustawienie pozycji popupa – względem klikniętego hotspotu
    const offset = $this.offset();
    const popupWidth = $popup.outerWidth();
    const popupHeight = $popup.outerHeight();

    $popup.css({
      top: offset.top - popupHeight - 20 + 'px',
      left: offset.left - popupWidth / 2 + 'px'
    });

    $popup.addClass('visible');
  });

  // Ukryj popup po kliknięciu poza nim
  $(document).on('click', function(e) {
    if (!$(e.target).closest('.hotspot, .hotspot-popup').length) {
      $popup.removeClass('visible');
    }
  });
});
