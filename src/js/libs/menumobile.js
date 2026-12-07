import $ from 'jquery';


  const $menu = $('.header__mobile-menu');

  // OTWIERANIE SUBMENU
  $menu.on('click', '.open-submenu', function () {
    const $li = $(this).closest('li');
    const $currentLevel = $(this).closest('.mobile-menu__level');
    const currentLevel = parseInt($currentLevel.data('level'), 10);
    const menuId = $currentLevel.data('menu');

    const submenuId = $li.data('submenu-id');
    const $nextLevel = $menu.find(`.mobile-menu__level[data-submenu="${submenuId}"]`);

    if ($nextLevel.length) {
      // Nie ustawiamy data-parent-submenu w JS, bo mamy to już w HTML
      $currentLevel.removeClass('active').addClass('hidden-left');
      $nextLevel.addClass('active').removeClass('hidden-left');
    }
  });

  // GO BACK
  $menu.on('click', '.go-back', function () {
    const $current = $(this).closest('.mobile-menu__level');
    const parentSubmenuId = $current.data('parent-submenu');

    if (!parentSubmenuId) return;

    const $prev = $menu.find(`.mobile-menu__level[data-submenu="${parentSubmenuId}"]`);

    if ($prev.length) {
      $current.removeClass('active');

      setTimeout(() => {
        $current.addClass('hidden-left');
      }, 300);

      $prev.addClass('active').removeClass('hidden-left');
    }
  });

