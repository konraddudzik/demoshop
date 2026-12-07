import $ from 'jquery';


$('.faq__item').each(function () {
    $(this).on('click', function(){

        $(this).toggleClass('active');
        
    });
});


$('.zol').on('click', function(e){
    // e.preventDefault();
    $('html, body').animate({
        scrollTop: $('#formdom').offset().top - 100
    }, 500, 'linear');
});
$('.ask').on('click', function(e){
    // e.preventDefault();
    $('html, body').animate({
        scrollTop: $('#formdom').offset().top - 100
    }, 500, 'linear');
});
$('.pos__top').on('click', function() {
	var parent = $(this).closest('.pos__item');
	parent.toggleClass('actives');
	parent.find('.pos__gal').toggleClass('active');
});

$('.socialshare__title').on('click', function() {
	$('.socialshare__icons').toggleClass('active');
});



document.addEventListener('change', function(e) {
    if (e.target.type === 'file') {
        const label = e.target.closest('.file-upload');
        if (!label) return;

        const text = label.querySelector('.file-upload__text');
        if (e.target.files.length) {
            text.textContent = e.target.files[0].name;
        } else {
            text.textContent = 'Dodaj załącznik';
        }
    }
});
