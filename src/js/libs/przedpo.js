import $ from 'jquery';
document.addEventListener("DOMContentLoaded", () => {

  document.querySelectorAll(".ba-slider").forEach((slider) => {

    const range = slider.querySelector(".ba-range");
    const after = slider.querySelector(".ba-after");
    const handle = slider.querySelector(".ba-handle");

    const update = (value) => {

      after.style.clipPath = `inset(0 ${100 - value}% 0 0)`;
      handle.style.left = value + "%";

    };

    range.addEventListener("input", (e) => {
      update(e.target.value);
    });

    update(range.value);

  });

});