import $ from 'jquery';
if (document.body.classList.contains('post-type-archive-realizacje')) {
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