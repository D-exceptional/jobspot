// ----------------------------------------------------
// Import Configs & Request
// ----------------------------------------------------
import { makeRequest } from "./core/index.js";
// ----------------------------------------------------
// Import Validators
// ----------------------------------------------------
import { validateInput } from "./utils/index.js";
// ----------------------------------------------------
// Import UI Alerts
// ----------------------------------------------------
import { displayMessage } from "./ui/index.js";
// ----------------------------------------------------
// Import Redirect
// ----------------------------------------------------
import { redirect } from "./modules/index.js";

(function ($) {
  ("use strict");

  // ----- Form Validation ----- //
  $(".form-control .form-membership").on("change", function () {
    const value = $(this).val().trim();
    if (!value) {
      displayMessage("Select a valid membership");
      return;
    }
  });

  // ----- Switch Membership ----- //
  $(".btn-switch").on("click", function () {
    swichMembership();
  });

  // ------------------------------------------------- //
  // --------- HELPER FUNCTIONS DEFINITIONS ---------- //
  // ----------------------------------------------- //
  // ----- Switch Membership ----- //
  async function swichMembership() {
    const email = validateInput($(".form-email"), true);
    const role = validateInput($(".form-membership"), true);

    if (!email || !role) {
      displayMessage("Some fields are empty", "info");
      return;
    } else {
      manageButton("Processing...", true);
      // Prepare data
      const payload = { email: email, role: role };

      try {
        // Send payment request to backend
        const result = await makeRequest(
          `/user/switch`,
          "PUT",
          payload,
        );

        if (
          result.status === 200 &&
          result.message === "Role switched successfully"
        ) {
          displayMessage(`${result.message}`, "success");
          manageButton("Redirecting...", true);
          //Redirect to dashboard
          setTimeout(() => {
            redirect(result.data.path);
          }, 2000);
        } else {
          displayMessage(`${result.message}`, "info");
          manageButton("Change Membership", false);
        }
      } catch (err) {
        displayMessage("Network error occured", "warning");
        manageButton("Change Membership", false);
      }
    }
  }

  // ----- Manage Button UI ----- //
  function manageButton(text, state) {
    $(".btn-switch").text(text).prop("disabled", state);
  }
})(jQuery);
