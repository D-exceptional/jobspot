// ----------------------------------------------------
// Import Request
// ----------------------------------------------------
import { makeRequest } from "../../../assets/js/core/index.js";

// ----------------------------------------------------
// Import Formatters
// ----------------------------------------------------
import {
  currentDay,
  week,
  extractAmount,
  formatAmount,
} from "../../../assets/js/utils/index.js";

(function ($) {
  ("use strict");

  // ----- Basic Setup ----- //
  let withdrawalType = null;
  const DEFAULT_TEXT = "Place Withdrawal";

  // ----- Open Modal ----- //
  $(".btn-referral-withdraw, .btn-task-withdraw, .btn-bonus-withdraw").on(
    "click",
    function () {
      withdrawalType = $(this).data("description");

      const amountText = $(this).closest("tr").find(".balance").text();
      const available = extractAmount(amountText);

      $(".available_amount").val(available);
      $(".overlay").removeClass("d-none");

      resetUI();
    },
  );

  // ----- Amount Validation ----- //
  $(".withdrawal_amount").on("input", function () {
    const validation = validateWithdrawal();

    if (!validation.valid) {
      showError(validation.message);
      disableButton();
    } else {
      clearMessage();
      enableButton();
    }
  });

  // ----- Submit Handler ----- //
  $(".btn-withdraw").on("click", function () {
    disableButton("Processing...");

    const validation = validateWithdrawal();

    if (!validation.valid) {
      showError(validation.message);
      disableButton();
      return;
    }

    const { withdrawalAmount, formattedWithdrawal } = validation;

    const narration = `Withdrawal request of ₦${withdrawalAmount} for ${currentDay}, ${week}`;

    placeWithdrawal(
      {
        amount: withdrawalAmount,
        narration,
        description: withdrawalType,
      },
      formattedWithdrawal,
    );
  });

  // ----- Close Handler ----- //
  $(".modal-close").on("click", closeModal);

  // ------------------------------------------------- //
  // --------- HELPER FUNCTIONS DEFINITIONS ---------- //
  // ----------------------------------------------- //
  // ----- Amount Validation  ----- //
  function validateWithdrawal() {
    const availableAmount = parseFloat($(".available_amount").val());
    const withdrawalAmount = parseFloat($(".withdrawal_amount").val());

    if (isNaN(withdrawalAmount)) {
      return { valid: false, message: "Enter a valid amount" };
    }

    if (withdrawalAmount <= 0) {
      return { valid: false, message: "Enter a non-zero amount" };
    }

    if (availableAmount <= 0) {
      return { valid: false, message: "Insufficient balance" };
    }

    if (withdrawalAmount > availableAmount) {
      return {
        valid: false,
        message: `Enter an amount not greater than <b>${formatAmount(
          availableAmount,
        )}</b>`,
      };
    }

    return {
      valid: true,
      withdrawalAmount,
      formattedWithdrawal: formatAmount(withdrawalAmount),
    };
  }

  // ----- Place Withdrawal ----- //
  async function placeWithdrawal(payload, amount) {
    try {
      const result = await makeRequest(`/payment/withdraw`, "POST", payload);

      if (result.status === 200 && result.message === "Withdrawal successful") {
        showSuccess(
          `Your withdrawal request for <b>${amount}</b> was successful. Check your mail for more details`,
        );
        setTimeout(closeModal, 3000);
      } else {
        showError(
          `Your withdrawal request for <b>${amount}</b> failed. Kindly try again shortly`,
        );
      }
    } catch (err) {
      console.error(err);
      showError("Network error occurred. Try again shortly");
    } finally {
      disableButton(DEFAULT_TEXT);
    }
  }

  // ----- Show Error ----- //
  function showError(message) {
    notifyUser(message, "red");
  }

  // ----- Show Success ----- //
  function showSuccess(message) {
    notifyUser(message, "green");
  }

  // ----- Clear Message ----- //
  function clearMessage() {
    notifyUser("", "gray");
  }

  // ----- Disable Button ----- //
  function disableButton(text = DEFAULT_TEXT) {
    $(".btn-withdraw").text(text).prop("disabled", true);
  }

  // ----- Enable Button ----- //
  function enableButton(text = DEFAULT_TEXT) {
    $(".btn-withdraw").text(text).prop("disabled", false);
  }

  // ----- Notify User ----- //
  function notifyUser(message, color) {
    $(".info-span").html(message).css({ color });
  }

  // ----- Reset UI ----- //
  function resetUI() {
    $(".withdrawal_amount").val("");
    clearMessage();
    enableButton();
  }

  // ----- Close Modal ----- //
  function closeModal() {
    $(".overlay").addClass("d-none");
    resetUI();
  }
})(jQuery);
