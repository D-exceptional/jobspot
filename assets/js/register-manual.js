// ----------------------------------------------------
// Import Configs & Request
// ----------------------------------------------------
import {
  supportedCountries,
  baseUrl,
  makeRequest,
  BASE_CURRENCY,
  FIXED_AMOUNT,
} from "./core/index.js";
// ----------------------------------------------------
// Import UI Alerts
// ----------------------------------------------------
import { displayMessage } from "./ui/index.js";
// -------------------------------------------------------------------
// Import Validators, Togglers, Preview, Loaders, Uploads & Register
// -------------------------------------------------------------------
import {
  validateInput,
  togglePasswordVisibility,
  previewFile,
  loadCountries,
  uploadToCloudinary,
  loadStates,
  loadLGA,
  professionalRegister,
} from "./utils/index.js";
// ----------------------------------------------------
// Import Redirect
// ----------------------------------------------------
import { redirect } from "./modules/index.js";

(async function ($) {
  // ----- Get Data From URL ----- //
  const queryString = new URL(window.location);
  const urlParams = new URLSearchParams(queryString.search);
  const id = urlParams.get("ref") || 1;

  // ----- Initialize Variables ----- //
  const facilitator = [1, 2, 3].includes(id) ? "Admin" : "Leader";
  const narration = "Manual"; // Manual payments
  let currency = "NGN";
  let dialingCode = "+234";
  let ratesArray = [];
  let countriesArray = [];
  let statesArray = [];
  let constituentsArray = [];
  let hasUploadedFile = false;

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

  // ----- Load Exchange Rates ----- //
  await getExchangeRates();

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
  $(".btn-signup").on("click", handleProceed);
  $(".btn-receipt").on("click", showContinueSection);
  $(".form-file").on("change", handleFilePreview);
  $(".btn-submit").on("click", handleFormSubmit);
  $(".modal-close").on("click", closePaymentOverlay);

  // ------------------------------------------------- //
  // --------- HELPER FUNCTIONS DEFINITIONS ---------- //
  // ----------------------------------------------- //
  // ----- Load Exchange Rates ----- //
  async function getExchangeRates() {
    try {
      const response = await fetch(
        "https://api.exchangerate-api.com/v4/latest/NGN",
      );

      if (!response.ok) {
        throw new Error("Network response was not ok");
      }

      const data = await response.json();

      ratesArray = Object.entries(data.rates).map(([currency, rate]) => ({
        currency,
        rate,
      }));
    } catch (error) {
      displayMessage("Error connecting to server");
    }
  }

  // ----- Update Details ----- //
  function updateDetails() {
    const selectedCountry = $(".form-country").val();
    const country = countriesArray.find((c) => c.name === selectedCountry);

    if (country) {
      currency = country.currency;
      dialingCode = country.code;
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

  // ----- Format Currencies ----- //
  function formatCurrency(amount, currency) {
    const rate = ratesArray.find((rate) => rate.currency === currency)?.rate;
    return rate
      ? Intl.NumberFormat("en-US", { style: "currency", currency }).format(
          amount * rate,
        )
      : "";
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
        manageButton("Redirecting to login...", true);
        setTimeout(() => {
          redirect(`${baseUrl}/login`);
        }, 1200);
      } else {
        displayMessage(result.message, "info");
        manageButton("Submit", false);
      }
    } catch (response) {
      displayMessage(`Network error occurred: ${response.message}`, "error");
      manageButton("Submit", false);
    }
  }

  // ----- Proceed Handler ----- //
  function handleProceed() {
    const data = {
      firstname: $(".form-firstname").val(),
      lastname: $(".form-lastname").val(),
      email: $(".form-email").val(),
      contact: $(".form-phone").val(),
      country: $(".form-country").val(),
      password: $(".form-password").val(),
      membership: $(".form-membership").val(),
    };

    if (
      Object.values(data).some(
        (val) => val.trim() === "" || val === null || val === undefined,
      )
    ) {
      displayMessage("Some fields are empty");
      return;
    }

    if (!data.country) {
      displayMessage("Select your country to proceed");
      return;
    }

    if (!supportedCountries.includes(data.country)) {
      displayMessage("Country not supported");
      return;
    }

    const nairaAmount = formatCurrency(FIXED_AMOUNT, BASE_CURRENCY);
    const internationalAmount = formatCurrency(
      parseFloat(FIXED_AMOUNT) + 500,
      currency,
    );

    const isNigeria = data.country === "Nigeria";
    const paymentAmount = isNigeria ? nairaAmount : internationalAmount;
    const accountNumber = isNigeria ? "2389038690" : "9131963174";
    const accountHolder = isNigeria ? "JOBSPOT LTD" : "Chukwuebuka Okeke";
    const bankName = isNigeria ? "UBA" : "Mobile Money (MoMo)";

    const paymentText = `Pay <b>${paymentAmount}</b> to this ${bankName} Bank Account: 
      <br>
      <br>
      <b>${accountNumber} | ${accountHolder}</b>
      <br>
      <br>After payment, click on the <b>I have paid</b> button to proceed.
    `;

    $(".modal-header").text("Make Payment");
    $(".modal-bank").attr(
      "src",
      isNigeria ? "assets/img/uba.png" : "assets/img/momo.png",
    );
    $(".modal-info").html(paymentText);
    $(".overlay").removeClass("d-none");
    $(".btn-receipt").removeClass("d-none");
    $(".file-section").addClass("d-none");
    $(".btn-submit").addClass("d-none");
  }

  // ----- Payment Handler ----- //
  function showContinueSection() {
    $(".modal-header").text("Attach Receipt");
    $(".btn-receipt").addClass("d-none");
    $(".file-section").removeClass("d-none");
    $(".btn-submit").removeClass("d-none");
    $(".modal-info").html(
      `Attach the payment receipt from your payment app or channel and click on the <b>Submit</b> button afterwards to register`,
    );
  }

  // ----- File Preview Handler ----- //
  function handleFilePreview() {
    const input = this;

    const result = previewFile(input, "image");
    if (result.ok) {
      $(input).css({ border: "none" });
      $(".btn-submit").prop("disabled", false);
    } else {
      $(input).css({ border: "2px solid red" });
      $(".btn-submit").prop("disabled", true);
    }

    displayMessage(result.message, result.type);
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

    if (Object.values(data).some((val) => val === "")) {
      displayMessage("Some fields are empty", "info");
      manageButton("Submit", false);
      return;
    }

    if (!supportedCountries.includes(data.country)) {
      displayMessage("Country not supported");
      manageButton("Submit", false);
      return;
    }

    const fileInput = $(".form-file")[0];
    let fileUrl = null;

    const check = previewFile(fileInput, "image");
    if (check.ok) {
      // Only upload file once
      if (hasUploadedFile === false) {
        fileUrl = await uploadToCloudinary(check.file, "payments");
        hasUploadedFile = true;
      }

      // Prepare final payload
      const payload = {
        ...data,
        receipt: fileUrl,
        amount: FIXED_AMOUNT,
        narration: narration,
        id,
        facilitator,
        currency,
        code: dialingCode,
      };

      // Initialize registration
      registerUser(payload);
    } else {
      displayMessage(check.message, check.type);
      manageButton("Submit", false);
      return;
    }
  }

  // ----- Close Handler ----- //
  function closePaymentOverlay() {
    $(".overlay").addClass("d-none");
  }

  // ----- Manage Button UI ----- //
  function manageButton(text, state) {
    $(".btn-submit").text(text).prop("disabled", state);
  }
})(jQuery);
