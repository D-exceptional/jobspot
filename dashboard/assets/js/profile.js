// ----------------------------------------------------
// Import Request
// ----------------------------------------------------
import { makeRequest } from "../../../assets/js/core/index.js";
// ----------------------------------------------------
// Import UI Alerts
// ----------------------------------------------------
import { displayMessage } from "../../../assets/js/ui/index.js";
// ----------------------------------------------------
// Import Validators, Togglers, Preview & Uploads
// ----------------------------------------------------
import {
  validateInput,
  togglePasswordVisibility,
  previewFile,
  uploadToCloudinary,
} from "../../../assets/js/utils/index.js";
// ----------------------------------------------------
// Import Refresh
// ----------------------------------------------------
import { refresh } from "../../../assets/js/modules/index.js";

(async function ($) {
  ("use strict");

  // ----- Basic Setup ----- //
  const initialBio = $(".user-bio").val();
  const initialAccount = $(".user-account").val();
  const initialBank = $(".user-bank").val();
  let bankCode = null;

  // ----- Initialize File Click ----- //
  $(".file-click").on("click", function () {
    $(".file-select").click();
  });

  // ----- Sanitize Bio Input ----- //
  $(".user-bio").on("input", function () {
    validateInput(this, false);
  });

  // ----- Verify Account Number ----- //
  $(".user-account").on("input", function () {
    const account = $(this).val();
    const bank = $(".user-bank").val();

    if (!account || account === 0) {
      displayMessage("Enter a valid account number");
      return;
    } else if (account.length === 10) {
      $(this).blur();

      $.each(bankCodeArray, function (index, obj) {
        if (obj.name === bank) {
          bankCode = obj.code;
          setTimeout(() => {
            $("body").css({ opacity: 1 });
          }, 100);
        }
      });
    }
  });

  // ----- Verify Bank Name ----- //
  $(".user-bank").on("change", function () {
    const name = $(this).val();
    const account = $(".user-account").val();

    if (!account || account === 0) {
      displayInfo("Enter a valid account number");
      return;
    } else if (account === "") {
      displayInfo("Account number field is empty");
      return;
    } else if (account.length < 10) {
      displayInfo("Account number must be ten digits");
      return;
    } else if (account.length > 10) {
      displayInfo("Account number must not exceed ten digits");
      return;
    } else {
      $.each(bankCodeArray, function (index, obj) {
        if (obj.name === name) {
          bankCode = obj.code;
          setTimeout(() => {
            $("body").css({ opacity: 1 });
          }, 100);
        }
      });
    }
  });

  // ----- Toggle Password Visibility ----- //
  $(".password-section i").on("click", function () {
    togglePasswordVisibility($(this), "password");
  });

  // ----- Toggle Password Visibility ----- //
  $(".new-password-section i").on("click", function () {
    togglePasswordVisibility($(this), "re-password");
  });

  // ----- Event Handlers ----- //
  $(".btn-details").on("click", handleDetails);
  $(".btn-link").on("click", copyLink);
  $(".file-select").on("change", handleFilePreview);
  $(".btn-bank").on("click", handleBank);
  $(".btn-password").on("click", handlePassword);

  // ------------------------------------------------- //
  // --------- HELPER FUNCTIONS DEFINITIONS ---------- //
  // ----------------------------------------------- //
  // ----- Update Status ----- //
  function updateStatus(text) {
    $(".status-checker").text(text);
  }

  // ----- Update Text ----- //
  function updateText(type = "details", text = "Save", state = true) {
    $(`.btn-${type}`).text(text).prop("disabled", state);
  }

  // ----- Edit Profile ----- //
  async function updateProfile(file) {
    updateStatus("Processing...");

    try {
      const fileUrl = await uploadToCloudinary(file, "uploads");

      const payload = {
        avatar: fileUrl,
      };

      const result = await makeRequest(`/user/profile`, "PUT", payload);

      if (
        result.status === 200 &&
        result.message === "Profile updated successfully"
      ) {
        displayMessage(result.message, "success");
        updateStatus("Updated");
        setTimeout(() => {
          refresh();
        }, 1200);
      } else {
        displayMessage(result.message, "info");
        updateStatus("Profile");
      }
    } catch (err) {
      displayMessage(`Network error occurred: ${err}`, "error");
      updateStatus("Profile");
    }
  }

  // ----- Preview File ----- //
  function handleFilePreview() {
    const input = this;

    const check = previewFile(input, "image");
    if (check.ok) {
      $(input).css({ border: "none" });

      let reader = new FileReader();
      reader.onload = function (e) {
        $(".user-profile").attr("src", e.target.result);
        setTimeout(() => {
          const verify = confirm("Are you sure to use this image as profile?");
          if (verify) {
            updateProfile(check.file);
          }
        }, 2000);
      };
      reader.readAsDataURL(input.files[0]);
    } else {
      $(input).css({ border: "2px solid red" });
    }

    displayMessage(check.message, check.type);
  }

  // ----- Edit Bio Data ----- //
  async function handleDetails() {
    const data = {
      bio: $(".user-bio").val(),
    };

    if (
      Object.values(data).some(
        (val) => val.trim() === "" || val === null || val === undefined,
      )
    ) {
      displayMessage("Bio field is empty");
      return;
    }

    if (data.bio === initialBio) {
      displayMessage("No changes made");
      return;
    }

    updateText("details", "Processing...");

    try {
      const payload = data;

      const result = await makeRequest(`/user/update`, "PUT", payload);

      if (
        result.status === 200 &&
        result.message === "Details updated successfully"
      ) {
        displayMessage(result.message, "success");
        updateText("details", "Details Saved", false);
        setTimeout(() => {
          updateText("details", "Save", false);
        }, 1200);
      } else {
        displayMessage(result.message, "info");
        updateText("details", "Save", false);
      }
    } catch (err) {
      displayMessage(`Network error occurred: ${err}`, "error");
      updateText("details", "Save", false);
    }
  }

  // ----- Copy Link ----- //
  function copyLink() {
    const link = $(".link-text").val();
    // Use clipboard API directly to copy the text
    navigator.clipboard
      .writeText(link)
      .then(() => {
        displayMessage("Link copied", "success");
      })
      .catch((err) => {
        console.error("Error copying link: ", err);
      });
  }

  // ----- Edit Bank Details ----- //
  async function handleBank() {
    const data = {
      account: $(".user-account").val(),
      bank: $(".user-bank").val(),
      code: bankCode,
    };

    if (
      Object.values(data).some(
        (val) => val.trim() === "" || val === null || val === undefined,
      )
    ) {
      displayMessage("Some fields are empty");
      return;
    }

    if (data.account === initialAccount && data.bank === initialBank) {
      displayMessage("No changes made");
      return;
    }

    updateText("bank", "Processing...");

    try {
      const payload = data;

      const result = await makeRequest(
        `/payment/details/update`,
        "PUT",
        payload,
      );

      if (
        result.status === 200 &&
        result.message === "Details updated successfully"
      ) {
        displayMessage(result.message, "success");
        updateText("bank", "Details Saved", false);
        setTimeout(() => {
          updateText("bank", "Save", false);
        }, 1200);
      } else {
        displayMessage(result.message, "info");
        updateText("bank", "Save", false);
      }
    } catch (err) {
      displayMessage(`Network error occurred: ${err}`, "error");
      updateText("bank", "Save", false);
    }
  }

  // ----- Edit Password ----- //
  async function handlePassword() {
    const data = {
      password: $(".form-password").val(),
      newpassword: $(".form-password-new").val(),
    };

    if (
      Object.values(data).some(
        (val) => val.trim() === "" || val === null || val === undefined,
      )
    ) {
      displayMessage("Some fields are empty");
      return;
    }

    updateText("password", "Processing...");

    try {
      const payload = data;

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
        updateText("password", "Password Updated", false);
        setTimeout(() => {
          updateText("password", "Save", false);
        }, 1200);
      } else {
        displayMessage(result.message, "info");
        updateText("password", "Save", false);
      }
    } catch (err) {
      displayMessage(`Network error occurred: ${err}`, "error");
      updateText("password", "Save", false);
    }
  }
})(jQuery);
