import $ from 'jquery';
document.addEventListener("DOMContentLoaded", function () {
  let input, suggestionBox;

  if (window.innerWidth > 920) {
    input         = document.getElementById("search-input");
    suggestionBox = document.getElementById("search-suggestions");
  } else {
    input         = document.getElementById("search-inputmb");
    suggestionBox = document.getElementById("search-suggestionsmb");
  }

  let timer;
  input.addEventListener("input", function () {
    
    const query = this.value;
    clearTimeout(timer);

    if (query.length < 2) {
      suggestionBox.style.display = "none";
      return;
    }

    timer = setTimeout(() => {
      console.log("input2");
      fetch(`/wp-json/wp/v2/product?search=${encodeURIComponent(query)}&per_page=5`)
        .then(res => res.json())
        .then(data => {
          if (data.length) {
            const items = data
              .map(item => `<li data-url="${item.link}">${item.title.rendered}</li>`)
              .join("");
            suggestionBox.innerHTML = `<ul>${items}</ul>`;
            suggestionBox.style.display = "block";
          } else {
            suggestionBox.style.display = "none";
          }
        });
    }, 300);
  });

  suggestionBox.addEventListener("click", function (e) {
    if (e.target.tagName === "LI") {
      window.location.href = e.target.getAttribute("data-url");
    }
  });
});

document.addEventListener('DOMContentLoaded', function () {
  const form = document.querySelector('.product-search-form');
  form.addEventListener('submit', function () {
    const select = form.querySelector('[name="product_cat"]');
    if (select && select.value === '') {
      select.disabled = true; // nie zostanie wysłany w URL
    }
  });
});