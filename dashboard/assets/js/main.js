// ----------------------------------------------------
// Import Request
// ----------------------------------------------------
import { makeRequest } from "../../../assets/js/core/index.js";
// ----------------------------------------------------
// Import UI Alerts
// ----------------------------------------------------
import { displayMessage } from "../../../assets/js/ui/index.js";
// ----------------------------------------------------
// Import Logout
// ----------------------------------------------------
import { logout } from "../../../assets/js/modules/index.js";
// ----------------------------------------------------
// Import Push Client
// ----------------------------------------------------
import PushClient from "../../../assets/js/push/PushClient.js";

(async function ($) {
  ("use strict");

  // ----- Initialize Push Client ----- //
  PushClient.bootstrap();

  // ----- Initialize Tracker ----- //
  let pushBusy = false;

  // ----- Manual Notification Toggle ----- //
  $(".notification-bell").on("click", async function () {
    if (!PushClient.initialized) {
      displayMessage(
        "Initializing notifications, please try again shortly.",
        "info",
      );
      return;
    }

    if (pushBusy) return;
    pushBusy = true;

    try {
      const state = await PushClient.state();

      if (state === "blocked") {
        displayMessage(
          "Notifications are blocked in your browser settings. Please enable them manually to continue.",
          "warning",
        );
        return;
      }

      if (state === "unsubscribed") {
        await PushClient.subscribe();
      } else if (state === "subscribed") {
        if (confirm("Are you sure to disable notifications?")) {
          await PushClient.unsubscribe();
        }
      }
    } finally {
      pushBusy = false;
    }
  });

  // ----- Manage Notifications ----- //
  $(".btn-notification, .btn-notification-mark").on(
    "click",
    async function (e) {
      e.preventDefault();

      if ($(".notification-bell-top").css("display") === "block") {
        $(".notification-bell-top").css({ display: "none" }).text("");
        
        try {
          const payload = {};

          const result = await makeRequest(
            `/notification/mark/read`,
            "PUT",
            payload,
          );

          if (
            result.status === 200 &&
            result.message === "Notification marked as read"
          ) {
            displayMessage(result.message, "success");
          } else {
            displayMessage(result.message, "info");
          }
        } catch (err) {
          displayMessage(`Network error occurred: ${err}`, "error");
        }
      }
    },
  );

  // ----- Smooth Scroll ----- //
  $(window).on("scroll", function () {
    if ($(this).scrollTop() > 20) {
      $(".scroll-top").addClass("visible");
    } else {
      $(".scroll-top").removeClass("visible");
    }
  });

  // ----- Scroll To Top ----- //
  $(".scroll-top").on("click", function () {
    $("html, body").animate(
      {
        scrollTop: 0,
      },
      500,
    ); 
  });

  // -----  Dashboard Logout ----- //
  $(document).on(
    "click",
    ".btn-header-logout, .btn-sidebar-logout",
    function (e) {
      e.preventDefault();
      const linkText = $(this).text().trim();

      if (["Logout", "Log Out"].includes(linkText)) {
        if (confirm("Are you sure to log out?")) {
          logout();
        }
      }
    },
  );
})(jQuery);
