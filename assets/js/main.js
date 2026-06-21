// ----------------------------------------------------
// Import Configs & Request
// ----------------------------------------------------
import { makeRequest } from "./core/index.js";
// ----------------------------------------------------
// Import UI Alerts
// ----------------------------------------------------
import { displayMessage } from "./ui/index.js";

(function ($) {
  ("use strict");

  // Get current page
  const urlPath = window.location.pathname;
  const urlContent = urlPath.split("/")[4].toLowerCase();
  const isHome = ["", null].includes(urlContent);
  const activePage = isHome ? $(".nav-home") : $(`.nav-${urlContent}`);
  // ----- Update pointer ----- //
  $(".nav-item").removeClass("active");
  activePage.addClass("active");
  // ----- Hide `Home` link on home page ----- //
  $(".nav-home").css({ display: isHome ? "none" : "block" });

  // Spinner
  var spinner = function () {
    setTimeout(function () {
      if ($("#spinner").length > 0) {
        $("#spinner").removeClass("show");
      }
    }, 1);
  };
  spinner(0);

  // Initiate the wowjs
  new WOW().init();

  // Sticky Navbar
  $(window).scroll(function () {
    if ($(this).scrollTop() > 45) {
      $(".nav-bar").addClass("sticky-top shadow-sm").css("top", "0px");
    } else {
      $(".nav-bar").removeClass("sticky-top shadow-sm").css("top", "-100px");
    }
  });

  // Header carousel
  $(".header-carousel").owlCarousel({
    animateOut: "fadeOut",
    items: 1,
    margin: 0,
    stagePadding: 0,
    autoplay: true,
    smartSpeed: 500,
    dots: true,
    loop: true,
    nav: true,
    navText: [
      '<i class="bi bi-arrow-left"></i>',
      '<i class="bi bi-arrow-right"></i>',
    ],
  });

  // Facts counter
  $('[data-toggle="counter-up"]').counterUp({
    delay: 5,
    time: 2000,
  });

  // Back to top button
  $(window).scroll(function () {
    if ($(this).scrollTop() > 300) {
      $(".back-to-top").fadeIn("slow");
    } else {
      $(".back-to-top").fadeOut("slow");
    }
  });
  $(".back-to-top").click(function () {
    $("html, body").animate({ scrollTop: 0 }, 1500, "easeInOutExpo");
    return false;
  });

  // -------------------------------------------------
  // API Test
  // -------------------------------------------------
  async function testApi() {
    // Prepare data
    const payload = {};
    try {
      // Send payment request to backend
      const result = await makeRequest(`/test/ping`, "GET", payload);

      if (result.status === 200) {
        console.log(`Server responsed with success message: ${result.message}`);
      } else {
        console.log(`Server responsed with error message: ${result.message}`);
      }
    } catch (err) {
      console.log(`An error occurred and the error details: ${err}`);
    }
  }

  // -------------------------------------------------
  // Redis Test
  // -------------------------------------------------
  async function testRedis() {
    // Prepare data
    const payload = {};
    try {
      // Send payment request to backend
      const result = await makeRequest(`/test/beep`, "GET", payload);

      if (result.status === 200) {
        console.log(`Server responsed with success message: ${result.message}`);
      } else {
        console.log(`Server responsed with error message: ${result.message}`);
      }
    } catch (err) {
      console.log(`An error occurred and the error details: ${err}`);
    }
  }

  // testApi();
  // testRedis();

})(jQuery);
