// ----------------------------------------------------
// Import Request
// ----------------------------------------------------
import { makeRequest } from "../../../assets/js/core/index.js";
// ----------------------------------------------------
// Import UI Alerts
// ----------------------------------------------------
import { displayMessage } from "../../../assets/js/ui/index.js";
// ----------------------------------------------------
// Import Validators
// ----------------------------------------------------
import { validateInput } from "../../../assets/js/utils/index.js";

(async function ($) {
  ("use strict");

  // ----- Initial Text ----- //
  const initialText = $(".btn-bank").text();

  // ----- Form Validation ----- //
  $(".form-security").on("input blur", function () {
    validateInput(this);
  });

  // ----- Update Password ----- //
  $(".btn-password").on("click", function () {
    updatePassword();
  });

  // ------------------------------------------------- //
  // --------- HELPER FUNCTIONS DEFINITIONS ---------- //
  // ------------------------------------------------- //
  // ----- Update Password ----- //
  async function updatePassword() {
    const inputs = {
      password: $(".form-password").val().trim(),
      repassword: $(".form-repassword").val().trim(),
    };

    if (Object.values(inputs).some((val) => val === "")) {
      displayMessage("Some fields are empty", "info");
      return;
    }

    manageButton("Processing...", true);

    try {
      const payload = {
        ...inputs,
      };

      const result = await makeRequest(
        `/user/password/change`,
        "PUT",
        payload,
      );

      if (
        result.status === 200 &&
        result.message === "Password changed successfully"
      ) {
        displayMessage(result.message, "success");
        manageButton(initialText, false);
      } else {
        displayMessage(result.message, "info");
        manageButton(initialText, false);
      }
    } catch (err) {
      displayMessage(`Network error occurred: ${err}`, "error");
      manageButton(initialText, false);
    }
  }

  // ----- Update Button UI ----- //
  function manageButton(text = "Update", state = true) {
    $(`.btn-password`).html(`<b>${text}</b>`).prop("disabled", state);
  }
})(jQuery);


