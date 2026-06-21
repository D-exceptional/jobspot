// ----------------------------------------------------
// Import Configs & Request
// ----------------------------------------------------
import { makeRequest } from "./core/index.js";
// ----------------------------------------------------
// Import UI Alerts
// ----------------------------------------------------
import { displayMessage } from "./ui/index.js";
// ----------------------------------------------------
// Import Validators
// ----------------------------------------------------
import { validateInput } from "./utils/index.js";

(function ($) {
  ("use strict");

  // ----- Basic Setup ----- //
  $(".subscription-email").val("");

  // ----- Check Email Input ----- //
  $(".form-control.subscription-email").on("input", function () {
    validateInput(this, false);
  });

  // ----- Subscribe To Notification ----- //
  $(".btn-subscribe").on("click", function () {
    subscribe();
  });

  // ------------------------------------------------- //
  // --------- HELPER FUNCTIONS DEFINITIONS ---------- //
  // ----------------------------------------------- //
  // ----- Subscribe ----- //
  async function subscribe() {
    const email = validateInput($(".subscription-email"), false);

    if (!email) {
      displayMessage("Enter your email address", "info");
      return;
    } else {
      manageButton("Processing...", true);

      try {
        // Prepare data
        const payload = { email: email };

        // Send payment request to backend
        const result = await makeRequest(
          `/mail/subscribe`,
          "POST",
          payload,
        );

        if (result.status === 200) {
          displayMessage(
            result.message,
            result.message === "Mail subscribed successfully"
              ? "success"
              : "info",
          );
          manageButton("Subscribe", false);
        } else {
          displayMessage(result.message);
          manageButton("Subscribe", false);
        }
      } catch (err) {
        console.log("Network error: ", err);
        displayMessage("Network error occured", "warning");
        manageButton("Subscribe", false);
      }
    }
  }

  // ----- Manage Button UI ----- //
  function manageButton(text, state) {
    $(".btn-subscribe").text(text).prop("disabled", state);
  }
})(jQuery);
