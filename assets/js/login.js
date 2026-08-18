// ----------------------------------------------------
// Import Configs & Request
// ----------------------------------------------------
import {
  MAX_TRIALS,
  makeRequest
} from "./core/index.js";
// ----------------------------------------------------
// Import UI Alerts
// ----------------------------------------------------
import { displayMessage } from "./ui/index.js";
// ----------------------------------------------------
// Import Validators & Togglers
// ----------------------------------------------------
import {
  validateInput,
  togglePasswordVisibility
} from "./utils/index.js";
// ----------------------------------------------------
// Import Redirect
// ----------------------------------------------------
import { redirect } from "./modules/index.js";
// ----------------------------------------------------
// Import Push Client
// ----------------------------------------------------
import PushClient from "./push/PushClient.js";

(function ($) {
  ("use strict");

  // ----- Initialize Tracker ----- //
  let trials = MAX_TRIALS;

  // ----- Basic Setup ----- //
  $(".otp-section, .new-password-section").addClass("d-none");
  $(".form-email").val("");
  $(".form-password").val("");

  // ----- Toggle Password Visibility ----- //
  $(".password-section i").on("click", function () {
    togglePasswordVisibility($(this), "password");
  });

  // ----- Toggle Password Visibility ----- //
  $(".new-password-section i").on("click", function () {
    togglePasswordVisibility($(this), "re-password");
  });

  // ----- Form Validation ----- //
  $(".form-control").each(function () {
    $(this).on("blur", function () {
      validateInput(this, false);
    });
  });

  // ----- Password Reset ----- //
  $(".reset").on("click", function () {
    $(".password-section, .info-p").addClass("d-none");
    $(".form-email").val("");
    $(".guide-text").text("Verify your email address");
    manageButton("Verify Email", false);
  });

  // ----- Initiate Actions Based On Button Text ----- //
  $(".btn-login").on("click", function () {
    const loginButtonText = $(this).text().trim();
    switch (loginButtonText) {
      case "Login":
        login();
        break;
      case "Verify Email":
        verify();
        break;
      case "Update Password":
        update();
        break;
    }
  });

  // ------------------------------------------------- //
  // --------- HELPER FUNCTIONS DEFINITIONS ---------- //
  // ----------------------------------------------- //
  // ----- Login ----- //
  async function login() {
    const email = validateInput($(".form-email"), true);
    const password = validateInput($(".form-password"), true);

    if (!email || !password) {
      displayMessage("Some fields are empty", "info");
      return;
    } else {
      manageButton("Loggin in...");
      const payload = { email: email, password: password };

      try {
        const result = await makeRequest(
          `/user/login`,
          "POST",
          payload,
        );

        if (
          result.isSuccessful() &&
          result.message === "Login successful"
        ) {
          // Sync push notification subscription
          await PushClient.sync(true);
          manageButton("Redirecting...");
          setTimeout(() => {
            redirect(result.data.dashboard);
          }, 500);
        } else {
          displayMessage(result.message, "info");
          manageButton("Login", false);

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
              $(".password-section, .info-p").css({ display: "none" });
              $(".form-email").val("");
              $(".guide-text").text("Verify your email address");
              manageButton("Verify Email", false);
            }, 7000);
          }
        }
      } 
      catch (response) {
        displayMessage(response.message, "warning");
        manageButton("Login", false);
      }
      /*
      finally {
        manageButton("Login", false);
      }*/
    }
  }

  // ----- Get OTP ----- //
  async function getOTP(email) {
    const payload = { email: email };
    try {
      const result = await makeRequest(`/user/otp`, "POST", payload);

      if (
        result.isSuccessful() &&
        result.message === "OTP sent to your email"
      ) {
        $(
          ".email-section, .password-section, .new-password-section, .otp-section",
        ).removeClass("d-none");
        $(".info-p").addClass("d-none");
        $(".form-email").val(email);
        $(".guide-text").text("Update your password");
        manageButton("Update Password", false);
      } else {
        displayMessage(result.message, "warning");
        $(".guide-text").text("Verify your email address");
        manageButton("Verify Email", false);
      }
    } 
    catch (response) {
      displayMessage(response.message, "warning");
      $(".guide-text").text("Verify your email address");
      manageButton("Verify Email", false);
    }
  }

  // ----- Verify Email ----- //
  function verify() {
    const email = validateInput($(".form-email"));
    if (!email) {
      return displayMessage("Enter your email", "info");
    } else {
      manageButton("Verifying...", true);
      getOTP(email);
    }
  }

  // ----- Update Password ----- //
  async function update() {
    const email = $(".form-email").val();
    const password = validateInput($(".form-password"), true);
    const changedPassword = validateInput($(".form-password-new"), true);
    const otp = validateInput($(".form-otp"), true);

    if (!otp) {
      return displayMessage(
        "Enter the OTP sent to your email address",
        "warning",
      );
    } else if (!password) {
      return displayMessage("Type a password", "warning");
    } else if (!changedPassword) {
      return displayMessage("Re-type password", "warning");
    }
    if (password !== changedPassword) {
      return displayMessage("Passwords do not match", "warning");
    } else {
      manageButton("Updating password...", true);

      const payload = {
        email: email,
        password: changedPassword,
        otp: otp,
      };

      try {
        const result = await makeRequest(
          `/user/password/reset`,
          "PUT",
          payload,
        );

        if (
          result.isSuccessful() &&
          result.message === "Password reset successful"
        ) {
          setTimeout(function () {
            $(".password-section, .email-section, .info-p").removeClass(
              "d-none",
            );
            $(".new-password-section, .otp-section").addClass("d-none");
            $(".guide-text").text(
              "Login to your account with your credentials.",
            );
            manageButton("Login", false);
          }, 2000);
        } else {
          displayMessage("Check your email or password", "info");
          $(".guide-text").text("Update your password");
          manageButton("Update password", false);
        }
      } 
      catch (response) {
        displayMessage(response.message, "warning");
        $(".guide-text").text("Update your password");
        manageButton("Update password", false);
      }
    }
  }

  // ----- Manage Button UI ----- //
  function manageButton(text = "Login", state = true) {
    $(".btn-login").text(text).prop("disabled", state);
  }
})(jQuery);
