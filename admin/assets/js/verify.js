// ----------------------------------------------------
// Import Request
// ----------------------------------------------------
import { makeRequest } from "../../../assets/js/core/index.js";
// ----------------------------------------------------
// Import UI Alerts
// ----------------------------------------------------
import { displayMessage } from "../../../assets/js/ui/index.js";
// ----------------------------------------------------
// Import Validations
// ----------------------------------------------------
import { validateInput } from "../../../assets/js/utils/index.js";
// ----------------------------------------------------
// Import Redirect
// ----------------------------------------------------
import { redirect } from "../../../assets/js/modules/index.js";

(function ($) {
  ("use strict");

  // ----- Validate Inputs ----- //
  $(".form-control").each(function () {
    $(this).on("input blur", function () {
      validateInput(this);
      if ($(this).val() !== "") {
        $(this).css({ border: "none" });
        $(".btn-verify").attr("disabled", false);
      } else {
        $(this).css({ border: "2px solid red" });
        $(".btn-verify").attr("disabled", true);
      }
    });
  });

  // ----- Attempt Email Verification ----- //
  $(".btn-verify").on("click", function () {
    verify();
  });

  // ------------------------------------------------- //
  // --------- HELPER FUNCTIONS DEFINITIONS ---------- //
  // ------------------------------------------------- //
  //  ----- Verify Email ----- //
  async function verify() {
    const email = $(".form-email").val().trim();

    if (!email) {
      displayMessage("Enter your email address", "info");
      return;
    } else {
      manageButton("Verifying...");

      const payload = { email: email };

      try {
        const result = await makeRequest(`/user/otp`, "POST", payload);

        if (
          result.status === 200 &&
          result.message === "OTP sent to your email"
        ) {
          manageButton("Redirecting...");
          // Redirect to dashboard
          redirect(`recover-password?email=${email}`);
        } else {
          displayMessage(`${result.message}`, "info");
          manageButton("Verify Email", false);
        }
      } catch (err) {
        displayMessage("Network error occured", "warning");
        manageButton("Verify Email", false);
      }
    }
  }

  // ----- Manage Button UI ----- //
  function manageButton(text = "Verify Email", state = true) {
    $(".btn-verify").text(text).prop("disabled", state);
  }
})(jQuery);
