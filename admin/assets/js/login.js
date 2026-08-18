// ----------------------------------------------------
// Import Configs & Request
// ----------------------------------------------------
import {
  makeRequest,
  MAX_TRIALS,
} from "../../../assets/js/core/index.js";
// ----------------------------------------------------
// Import UI Alerts
// ----------------------------------------------------
import { displayMessage } from "../../../assets/js/ui/index.js";
// ----------------------------------------------------
// Import Validators
// ----------------------------------------------------
import { validateInput } from "../../../assets/js/utils/index.js";
// ----------------------------------------------------
// Import Redirect
// ----------------------------------------------------
import { redirect } from "../../../assets/js/modules/index.js";
// ----------------------------------------------------
// Import Push Client
// ----------------------------------------------------
import PushClient from "../../../assets/js/push/PushClient.js";

(function ($) {
  ("use strict");

  // ----- Basic Setup ----- //
  let trials = MAX_TRIALS;
  $(".form-email").val("").focus();
  $(".form-password").val("");

  // ----- Toggle Password Visibility ----- //
  $(".psw-span").on("click", function () {
    togglePasswordVisibility();
  });

  // ----- Input Validations ----- //
  $(".form-control").each(function () {
    $(this).on("input blur", function () {
      validateInput(this);
      if ($(this).val() !== "") {
        $(this).css({ border: "none" });
        $(".btn-login").attr("disabled", false);
      } else {
        $(this).css({ border: "2px solid red" });
        $(".btn-login").attr("disabled", true);
      }
    });
  });

  // ----- Attempt Login ----- //
  $(".btn-login").on("click", function () {
    login();
  });

  // ------------------------------------------------- //
  // --------- HELPER FUNCTIONS DEFINITIONS ---------- //
  // ------------------------------------------------- //
  //  ----- Login To Dashboard ----- //
  async function login() {
    const email = validateInput($(".form-email"));
    const password = validateInput($(".form-password"));

    if (!email || !password) {
      displayMessage("Some fields are empty", "info");
      return;
    } else {
      manageButton("Logging in...");

      const payload = { email: email, password: password };

      try {
        const result = await makeRequest(`/user/login`, "POST", payload);

        if (
          result.isSuccessful() &&
          result.message === "Login successful"
        ) {
          manageButton("Redirecting...");
          // Sync push notification subscription
          await PushClient.sync(true);

          // Redirect to dashboard
          setTimeout(() => {
            redirect(result.data.dashboard);
          }, 2000);
        } else {
          displayMessage(`${result.message}`, "info");
          manageButton("Sign In", false);

          trials--;
          if (trials === 0) {
            setTimeout(() => {
              displayMessage(
                "You have entered incorrect password 5 times",
                "warning",
              );
            }, 4000);
            setTimeout(function () {
              displayMessage(
                "It seems you forgot your password; reset it now",
                "info",
              );
            }, 7000);
          }
        }
      } catch (response) {
        displayMessage(response.message, "warning");
        manageButton("Sign In", false);
      }
    }
  }

  // ----- Toggle Password ----- //
  function togglePasswordVisibility() {
    const $passwordInput = $(".form-password");
    const isHidden = $passwordInput.attr("type") === "password";
    $passwordInput.attr("type", isHidden ? "text" : "password");
  }

  // ----- Manage Button UI ----- //
  function manageButton(text = "Sign In", state = true) {
    $(".btn-login").text(text).prop("disabled", state);
  }
})(jQuery);