const sideMenu = document.querySelector("aside");
const menuBtn = document.querySelector("#menu-btn");
const closeBtn = document.querySelector("#close-btn");
const themeToggler = document.querySelector(".language-toggler");
const datepicker = document.querySelector("#datepicker");

//toggle successful booking
$('#toggle').click(function() {
  $('.circle-loader').toggleClass('load-complete');
  $('.checkmark').toggle();
});

// show sidebar
// menuBtn.addEventListener("click", () => {
//   sideMenu.style.display = "block";
// });

// close sidebar
// closeBtn.addEventListener("click", () => {
//   sideMenu.style.display = "none";
// });

// change theme
// themeToggler.addEventListener("click", () => {
//   document.body.classList.toggle("dark-theme-variables");
//
//   themeToggler.querySelector("span:nth-child(1)").classList.toggle("active");
//   themeToggler.querySelector("span:nth-child(2)").classList.toggle("active");
// });

$(".auth-nav-btn a").on("click", function (e) {
  e.preventDefault();

  $(this).parent().addClass("active");
  $(this).parent().siblings().removeClass("active");

  target = $(this).attr("href");

  $(".tab-content > div").not(target).hide();

  $(target).fadeIn(600);
});

$(function () {
  $("#datepicker").datepicker({
    changeMonth: true,
    changeYear: true,
    dateFormat: "yy-mm-dd",
  });
});

// document.getElementById('input[type="range"]').oninput = function () {
//   var value = ((this.value - this.min) / (this.max - this.min)) * 100;
//   this.style.background =
//     "linear-gradient(to right, #82CFD0 0%, #82CFD0 " +
//     value +
//     "%, #fff " +
//     value +
//     "%, white 100%)";
// };

slider.oninput = function () {
  this.style.background = `linear-gradient(to right, red 0%, red ${
    ((this.value - this.min) / (this.max - this.min)) * 100
  }%, #DEE2E6 ${
    ((this.value - this.min) / (this.max - this.min)) * 100
  }%, #DEE2E6 100%)`;
};

const popover = new bootstrap.Popover('.popover-dismiss', {
  trigger: 'focus'
})
