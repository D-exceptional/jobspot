// ----------------------------------------------------
// Import Configs & Request
// ----------------------------------------------------
import {
  supportedCountries,
  makeRequest,
  FIXED_AMOUNT,
} from "./core/index.js";
// ----------------------------------------------------
// Import UI Alerts
// ----------------------------------------------------
import { displayMessage } from "./ui/index.js";
// -------------------------------------------------
// Import Validators, Togglers, Loaders & Register
// -------------------------------------------------
import {
  validateInput,
  togglePasswordVisibility,
  loadCountries,
  loadStates,
  loadLGA,
  professionalRegister,
} from "./utils/index.js";
// ----------------------------------------------------
// Import Payments
// ----------------------------------------------------
import {
  setPaymentOptions,
  makePayment
} from "./modules/index.js";

(async function ($) {
  // ----- Get Details From URL ----- //
  const queryString = new URL(window.location);
  const urlParams = new URLSearchParams(queryString.search);
  const id = Number(urlParams.get("ref")) || 1;

  // ----- Initialize Variables ----- //
  const facilitator = id && [1, 2, 3].includes(id) ? "Admin" : "Leader";
  const narration = "Auto"; // Flutterwave enabled payments
  let currency = "NGN";
  let dialingCode = "+234";
  let countriesArray = [];
  let statesArray = [];
  let constituentsArray = [];
  let paymentOptions = null;

  // ----- Load Data ----- //
  countriesArray = await loadCountries();
  statesArray = await loadStates();
  constituentsArray = await loadLGA();

  // ----- Name Validation ----- //
  $(".form-firstname, .form-lastname")
    .on("keypress", function (e) {
      // When typing
      if (/\d/.test(e.key)) {
        e.preventDefault();
        displayMessage("Numbers not allowed in name field");
      }
    })
    .on("paste", function (e) {
      // When pasted
      const paste = (e.clipboardData || window.clipboardData).getData("text");
      if (/\d/.test(paste)) {
        e.preventDefault();
        displayMessage("Numbers not allowed in name field");
      }
    });

  // ----- Toggle Password Visibility ----- //
  $(".password-section i").on("click", function () {
    togglePasswordVisibility($(this), "password");
  });

  // ----- Form Validation ----- //
  $(".form-control.form-text").on("input", function () {
    validateInput(this, false);
  });

  // ----- Update Details ----- //
  $(".form-country").on("change", function () {
    updateDetails();
  });

  // ----- Update LGAs ----- //
  $(".form-state").on("change", function () {
    updateLGA($(this).val());
  });

  // ----- Basic Checks ----- //
  $(".form-lga").on("change", function () {
    const value = $(this).val();
    if (!value) {
      displayMessage("Select your LGA to proceed", "info");
      return;
    }
  });

  // ----- Event Handlers ----- //
  $(".btn-signup").on("click", handleFormSubmit);

  // ------------------------------------------------- //
  // --------- HELPER FUNCTIONS DEFINITIONS ---------- //
  // ----------------------------------------------- //
  // ----- Update Details ----- //
  function updateDetails() {
    const selectedCountry = $(".form-country").val();
    const country = countriesArray.find((c) => c.name === selectedCountry);

    if (country) {
      currency = country.currency;
      dialingCode = country.code;
      // Set Payment Options
      paymentOptions = setPaymentOptions(selectedCountry);
      // Display states only for Nigeria
      if (["Nigeria"].includes(selectedCountry)) {
        $(".state-section, .lga-section").removeClass("d-none");
      } else {
        $(".state-section, .lga-section").addClass("d-none");
      }
    } else {
      displayMessage("Currency not found for the selected country.");
    }
  }

  // ----- Update LGAs ----- //
  function updateLGA(state) {
    if (!state) {
      displayMessage("Select your state to proceed", "info");
      return;
    }
    $(".form-lga").html(`<option value="">Loading LGAs...</option>`);
    setTimeout(() => {
      $(".form-lga").empty();

      constituentsArray[state].lgas.forEach((lga) => {
        $(".form-lga").append(
          `<option value="${lga.name}">${lga.name}</option>`,
        );
      });
      $(".form-lga").prepend(`<option value="">Select Your LGA</option>`);
    }, 2000);
  }

  // ----- Register User ----- //
  async function registerUser(payload) {
    try {
      const result = await makeRequest(
        `/user/register`,
        "POST",
        payload,
      );

      if (
        result.isSuccessful() &&
        result.message === "Registration successful"
      ) {
        // Send data to external service (Professional Dashboard)
        await professionalRegister(payload.membership, payload);
        displayMessage(result.message, "success");
        manageButton("Opening payment modal...", true);
        //Initiaten payment
        setTimeout(
          () =>
            makePayment(
              paymentOptions,
              result.data.reference,
              result.data.user,
            ),
          1500,
        );
      } else {
        displayMessage(result.message, "info");
        manageButton("Submit", false);
      }
    } catch (response) {
      displayMessage(`Network error occurred: ${response.message}`, "error");
      manageButton("Submit", false);
    }
  }

  // ----- Submit Handler ----- //
  async function handleFormSubmit() {
    manageButton("Processing...", true);

    const data = {
      avatar: "None",
      firstname: $(".form-firstname").val(),
      lastname: $(".form-lastname").val(),
      email: $(".form-email").val(),
      contact: $(".form-phone").val(),
      country: $(".form-country").val(),
      password: $(".form-password").val(),
      membership: $(".form-membership").val(),
      state: $(".form-state").val() ?? "Not Specified",
      lga: $(".form-lga").val() ?? "Not Specified",
    };

    if (
      Object.values(data).some(
        (val) => val.trim() === "" || val === null || val === undefined,
      )
    ) {
      displayMessage("Some fields are empty", "info");
      manageButton("Submit", false);
      return;
    }

    if (!supportedCountries.includes(data.country)) {
      displayMessage("Country not supported");
      manageButton("Submit", false);
      return;
    }

    if (!paymentOptions) {
      displayMessage(
        `No supported payment options for your country, ${data.country}.`,
      );
      manageButton("Submit", false);
      return;
    }

    // Prepare final payload
    const payload = {
      ...data,
      receipt: "None",
      amount: FIXED_AMOUNT,
      narration: narration,
      id,
      facilitator,
      currency,
      code: dialingCode,
    };

    // Initialize registration
    registerUser(payload);
  }

  // ----- Manage Button UI ----- //
  function manageButton(text, state) {
    $(".btn-submit").text(text).prop("disabled", state);
  }
})(jQuery);
