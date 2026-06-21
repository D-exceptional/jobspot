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

  // ----- Basic Setup ----- //
  const params = new URLSearchParams(window.location.search);
  const email = params.has("email") ? params.get("email") : null;

  // ----- Toggle Password Visibility ----- //
  $(document).on("click", ".fas.fa-lock", function () {
    togglePasswordVisibility(this);
  });

  // ----- Validate Inputs ----- //
  $(".form-control").each(function () {
    $(this).on("input blur", function () {
      validateInput(this);
      if ($(this).val() !== "") {
        $(this).css({ border: "none" });
        $(".btn-update").attr("disabled", false);
      } else {
        $(this).css({ border: "2px solid red" });
        $(".btn-update").attr("disabled", true);
      }
    });
  });

  // ----- Update Password ----- //
  $(".btn-update").on("click", function () {
    update();
  });

  // ------------------------------------------------- //
  // --------- HELPER FUNCTIONS DEFINITIONS ---------- //
  // ------------------------------------------------- //
  //  ----- Update Password ----- //
  async function update() {
    const otp = $(".form-otp").val().trim();
    const password = $(".form-password").val().trim();
    const changedPassword = $(".form-repassword").val().trim();

    if (!otp || !password || !changedPassword) {
      displayMessage("Some fields are empty", "info");
      return;
    } else if (password !== changedPassword) {
      displayMessage("Passwords do not match", "info");
      return;
    } else {
      manageButton("Updating Password...");

      const payload = { email: email, password: password, otp: otp };

      try {
        const result = await makeRequest(
          `/user/password/reset`,
          "PUT",
          payload,
        );

        if (
          result.status === 200 &&
          result.message === "Password reset successful"
        ) {
          manageButton("Redirecting...");
          // Redirect to dashboard
          redirect("./");
        } else {
          displayMessage(`${result.message}`, "info");
          manageButton("Update Password", false);
        }
      } catch (err) {
        displayMessage("Network error occured", "warning");
        manageButton("Update Password", false);
      }
    }
  }

  // ----- Toggle Password ----- //
  function togglePasswordVisibility(iconElement) {
    const $icon = $(iconElement);
    const $container = $icon.closest(".input-group.mb-3"); 
    const $passwordInput = $container.find("input");

    const isHidden = $passwordInput.attr("type") === "password";
    $passwordInput.attr("type", isHidden ? "text" : "password");
  }

  // ----- Manage Button UI ----- //
  function manageButton(text = "Update Password", state = true) {
    $(".btn-update").text(text).prop("disabled", state);
  }
})(jQuery);
