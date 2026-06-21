// ----------------------------------------------------
// Import Configs & Request
// ----------------------------------------------------
import { makeRequest } from "./core/index.js";
// ----------------------------------------------------
// Import UI Alerts
// ----------------------------------------------------
import { displayMessage } from "./ui/index.js";
// ----------------------------------------------------
// Import Validators & Loaders
// ----------------------------------------------------
import {
  validateInput,
  loadCountries,
} from "./utils/index.js";

(async function ($) {
  ("use strict");

  // ----- Initialize Variables ----- //
  let countriesArray = [];
  let dialingCode = "+234";

  // ----- Load Countries ----- //
  countriesArray = await loadCountries();

  // ----- Name Validation ----- //
  $(".form-name")
    .on("keypress", function (e) {
      if (/\d/.test(e.key)) {
        e.preventDefault();
        displayMessage("Numbers not allowed in name field", "info");
      }
    })
    .on("paste", function (e) {
      const paste = (e.clipboardData || window.clipboardData).getData("text");
      if (/\d/.test(paste)) {
        e.preventDefault();
        displayMessage("Numbers not allowed in name field", "info");
      }
    });

  // ----- Form Validation ----- //
  $(".form-control.form-text").on("input", function () {
    validateInput(this, false);
  });

  // ----- Update Country ----- //
  $(".form-country").on("change", function () {
    updateDetails();
  });

  // ----- Send Message ----- //
  $(".btn-contact").on("click", function () {
    sendMessage();
  });

  // ------------------------------------------------- //
  // --------- HELPER FUNCTIONS DEFINITIONS ---------- //
  // ----------------------------------------------- //
  // ----- Update Details ----- //
  function updateDetails() {
    const selectedCountry = $(".form-country").val();
    const country = countriesArray.find((c) => c.name === selectedCountry);

    if (country) {
      dialingCode = country.code;
    } else {
      displayMessage("Country not supported.", "warning");
    }
  }

  // ----- Reset Form ----- //
  function resetForm() {
    $(".form-text .form-control").val("");
  }

  // ----- Send Message ----- //
  async function sendMessage() {
    const inputs = {
      name: $(".form-name").val(),
      email: $(".form-email").val(),
      contact: $(".form-phone").val(),
      country: $(".form-country").val(),
      subject: $(".form-subject").val(),
      message: $(".form-message").val(),
    };

    if (Object.values(inputs).some((val) => val === "")) {
      displayMessage("Some fields are empty", "info");
      return;
    }

    manageButton("Processing...", true);

    try {
      const payload = {
        ...inputs,
        code: dialingCode,
      };

      const result = await makeRequest(
        `/user/contact`,
        "POST",
        payload,
      );

      if (
        result.status === 200 &&
        result.message === "Message sent successfully"
      ) {
        displayMessage(result.message, "success");
        resetForm();
      } else {
        displayMessage(result.message, "info");
      }
    } catch (err) {
      displayMessage(`Network error occurred: ${err}`, "error");
    }
    finally {
      manageButton("Send Message", false);
    }
  }

  // ----- Manage Button UI ----- //
  function manageButton(text, state) {
    $(".btn-contact").text(text).prop("disabled", state);
  }
})(jQuery);
