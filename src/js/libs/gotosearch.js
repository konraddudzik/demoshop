import $ from 'jquery';



window.goToSearch = function () {
  const type = document.getElementById('search-type')?.value;
  const interior = document.getElementById('search-typew')?.value;
  const style = document.getElementById('search-style')?.value;
  const location = document.getElementById('search-location')?.value;

  const params = new URLSearchParams();

  // typ nieruchomości
  if (type) params.append('typ_nieruchomosci', type);

  // typ wnętrza
  if (interior) params.append('typ_wnetrza', interior);

  // styl
  if (style) params.append('styl', style);

  // lokalizacja
  if (location) params.append('lokalizacja', location);

  window.location.href = '/realizacje/?' + params.toString();
};

if (document.body.classList.contains('realizacje-page')) {
    console.log('Realizacje archive page detected');
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('realizacje-filter');
    const selects = form.querySelectorAll('select.filter-select');
    const searchInput = form.querySelector('input.filter-search');
    const applyBtn = document.getElementById('apply-filters');
    const clearBtn = document.getElementById('clear-filters');
    const filterButtons = form.querySelector('#clear-filters');
    const selectedFiltersDiv = document.getElementById('selected-filters');

    // Funkcja pobiera parametry z URL
    function getParamsFromURL() {
        const urlParams = new URLSearchParams(window.location.search);
        const params = {};
        urlParams.forEach((value, key) => { params[key] = value; });
        return params;
    }

    // Ustawia selecty i input na podstawie URL
    function initFiltersFromURL() {
        const params = getParamsFromURL();
        selects.forEach(s => { if (params[s.name]) s.value = params[s.name]; });
        if (params['search_term']) searchInput.value = params['search_term'];
    }

    // Pobranie aktualnych parametrów z formularza
    function getParamsObj() {
        const params = {};
        selects.forEach(s => { if (s.value) params[s.name] = s.value; });
        if (searchInput.value) params['search_term'] = searchInput.value;
        return params;
    }

    // Aktualizacja widoku zaznaczonych filtrów
    function updateSelectedFilters() {
        selectedFiltersDiv.innerHTML = '';
        const params = getParamsObj();
        let hasFilter = false;

        Object.entries(params).forEach(([key, val]) => {
            if (!val) return;
            hasFilter = true;
            let displayText = '';
            if (key === 'search_term') {
                displayText = `Szukaj: ${val}`;
            } else {
                const optionText = form.querySelector(`[name="${key}"] option[value="${val}"]`)?.text || val;
                displayText = optionText;
            }

            const span = document.createElement('span');
            span.className = 'selected-filter';
            span.textContent = displayText;
            selectedFiltersDiv.appendChild(span);
        });

        if (hasFilter) {
            filterButtons.style.display = 'inline-block';
        } else {
            filterButtons.style.display = 'none';
        }
    }

    // Inicjalizacja filtrów po załadowaniu strony
    initFiltersFromURL();
    updateSelectedFilters();

    // Eventy – zmiana selectów lub inputu
    selects.forEach(s => s.addEventListener('change', updateSelectedFilters));
    searchInput.addEventListener('input', updateSelectedFilters);

    // Filtruj – odświeża stronę z parametrami
    applyBtn.addEventListener('click', () => {
        const params = new URLSearchParams(getParamsObj()).toString();
        window.location.href = window.location.pathname + (params ? '?' + params : '');
    });

    // Wyczyść – usuwa filtry i odświeża stronę
    clearBtn.addEventListener('click', () => {
        selects.forEach(s => s.value = '');
        searchInput.value = '';
        updateSelectedFilters();
        window.location.href = window.location.pathname;
    });
});
}





// animacja filtrow mobile
const body = document.body;
const btn = document.querySelector('.filters-btn');
// const closeBtn = document.querySelector('.filters-close');
const overlay = document.querySelector('.filters-overlay');

function openFilters() {
  body.classList.add('filters-open');
  $('#header').hide();
}

function closeFilters() {
    body.classList.remove('filters-open');
    $('#header').show();
}
if (btn) {
    btn.addEventListener('click', openFilters);
    // closeBtn.addEventListener('click', closeFilters);
    overlay.addEventListener('click', closeFilters);
}
// // LOGIKA FILTROW NIERUCHOMOSCI
// function getFilters() {
//     return {
//         type: document.getElementById('filter-type').value,
//         price: document.getElementById('filter-price').value,
//         rooms: document.getElementById('filter-rooms').value,
//         sea: document.getElementById('filter-sea').value,
//         sort: document.getElementById('filter-sort').value,
//     };
// }

// function filterProperties() {
//     const filters = getFilters();

//     // 🔥 pokaż reset jeśli coś wybrane
//     const hasFilters = Object.entries(filters).some(([key, val]) => {
//         if (key === 'sort') return false;
//         return val !== '';
//     });

//     document.getElementById('reset-filters').style.display = hasFilters ? 'inline-block' : 'none';

//     // 🔥 reset paginacji → zawsze wracamy na 1 stronę
//     loadProperties(1);
// }
// function loadProperties(paged = 1, shouldScroll = false) {
//     const ctx = getContext();
//      const data = {
//         action: 'filter_properties',

//         type: document.getElementById('filter-type')?.value || '',
//         price: document.getElementById('filter-price')?.value || '',
//         rooms: document.getElementById('filter-rooms')?.value || '',
//         sea: document.getElementById('filter-sea')?.value || '',
//         sort: document.getElementById('filter-sort')?.value || '',
//         paged: paged,

//         // 🔥 KLUCZ FIX
//         postType: ctx.postType,
//         term: ctx.term,
//         taxonomy: ctx.taxonomy
//     };

//     document.getElementById('ajax-properties').innerHTML = 'Ładowanie...';

//     fetch('/wp-admin/admin-ajax.php', {
//         method: 'POST',
//         headers: {
//             'Content-Type': 'application/x-www-form-urlencoded'
//         },
//         body: new URLSearchParams(data)
//     })
//     .then(res => res.json())
//     .then(data => {

//         // 🔥 HTML
//         document.getElementById('ajax-properties').innerHTML = data.html;

//         // 🔥 COUNT
//         const countEl = document.getElementById('results-count');
//         const counttxt = document.getElementById('results-txt');

//         if (countEl) {
//             countEl.innerText = data.count;
//         }

//         // 🔥 PLURAL
//         if (counttxt) {
//             const count = parseInt(data.count) || 0;

//             let word = 'ofert';

//             if (count === 1) {
//                 word = 'ofertę';
//             } else if (
//                 count % 10 >= 2 &&
//                 count % 10 <= 4 &&
//                 !(count % 100 >= 12 && count % 100 <= 14)
//             ) {
//                 word = 'oferty';
//             }

//             counttxt.innerText = word;
//         }

//         // 🔥 PAGINATION REBIND
//         initPaginationLinks();

//         // 🔥 SCROLL (TYLKO GDY TRZEBA)
//         if (shouldScroll) {
//             document.getElementById('ajax-properties')
//                 .scrollIntoView({ behavior: 'smooth', block: 'start' });
//         }
//     });
// }



// // paginacja ajax
// function initPaginationLinks() {
//     document.querySelectorAll('.pagination-wrapper a').forEach(link => {
//         link.addEventListener('click', function(e) {
//             e.preventDefault();

//             const page = this.dataset.page || this.textContent;

//             loadProperties(page, true);
//         });
//     });
// }

// // start
// document.addEventListener('DOMContentLoaded', function () {
//     initPaginationLinks();
// });

// function getContext() {
//     const el = document.getElementById('ajax-properties');

//     return {
//         postType: el?.dataset.postType || 'nieruchomosci',
//         term: el?.dataset.term || '',
//         taxonomy: el?.dataset.taxonomy || ''
//     };
// }

// function fetchFilteredProperties(data = {}) {

//     const formData = new FormData();

//     formData.append('action', 'filter_properties');

//     // filtry
//     formData.append('type', document.querySelector('[name="type"]')?.value || '');
//     formData.append('price', document.querySelector('[name="price"]')?.value || '');
//     formData.append('rooms', document.querySelector('[name="rooms"]')?.value || '');
//     formData.append('sea', document.querySelector('[name="sea"]')?.value || '');
//     formData.append('sort', document.querySelector('[name="sort"]')?.value || '');

//     if (data.paged) {
//         formData.append('paged', data.paged);
//     }

//     fetch('/wp-admin/admin-ajax.php', {
//         method: 'POST',
//         body: formData
//     })
//     .then(res => res.text())
//     .then(html => {
//         document.querySelector('#ajax-properties').innerHTML = html;
//     });
// }


// function resetFilters() {
//     document.querySelectorAll('.filters-bar select').forEach(select => {
//         select.value = '';
//     });

//     document.getElementById('filter-sort').value = 'default';

//     document.getElementById('reset-filters').style.display = 'none';

//     filterProperties();
// }

// document.querySelectorAll('.filter-input').forEach(el => {
//     el.addEventListener('change', () => {
//         fetchFilteredProperties();
//     });
// });

// window.filterProperties = filterProperties;
// window.loadProperties = loadProperties;
// window.initPaginationLinks = initPaginationLinks;
// window.resetFilters = resetFilters;



// // animacja filtrow mobile
// const body = document.body;
// const btn = document.querySelector('.filters-btn');
// const closeBtn = document.querySelector('.filters-close');
// const overlay = document.querySelector('.filters-overlay');

// function openFilters() {
//   body.classList.add('filters-open');
//   $('#header').hide();
// }

// function closeFilters() {
//     body.classList.remove('filters-open');
//     $('#header').show();
// }
// if (btn) {
//     btn.addEventListener('click', openFilters);
//     closeBtn.addEventListener('click', closeFilters);
//     overlay.addEventListener('click', closeFilters);
// }