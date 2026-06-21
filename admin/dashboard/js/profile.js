// ----------------------------------------------------
// Import Request
// ----------------------------------------------------
import { makeRequest } from "../../../assets/js/core/index.js";
// ----------------------------------------------------
// Import UI Alerts
// ----------------------------------------------------
import { displayMessage } from "../../../assets/js/ui/index.js";
// ----------------------------------------------------
// Import Preview & Uploads
// ----------------------------------------------------
import {
  previewFile,
  uploadToCloudinary,
} from "../../../assets/js/utils/index.js";

(async function ($) {
  ("use strict");

  // ----- Detect File Click ----- //
  $(".file-click").on("click", function () {
    $(".form-file").click();
  });

  // ----- Toggle Tab View ----- //
  $(".nav-item a").each(function () {
    $(this).on("click", function () {
      const linkText = $(this).text();
      switch (linkText) {
        case "Details":
          $("#details").css({ display: "block" });
          $("#bank, #security").css({ display: "none" });
          break;
        case "Earnings":
          $("#bank").css({ display: "block" });
          $("#details, #security").css({ display: "none" });
          break;
        case "Security":
          $("#security").css({ display: "block" });
          $("#details, #bank").css({ display: "none" });
          break;
      }
    });
  });

  // ----- Event Handlers ----- //
  $(".form-file").on("change", handleFilePreview);

  // ------------------------------------------------- //
  // --------- HELPER FUNCTIONS DEFINITIONS ---------- //
  // ----------------------------------------------- //
  // ----- Update Profile ----- //
  async function updateProfile(file) {
    manageButton("Processing...", true);

    try {
      const fileUrl = await uploadToCloudinary(file, "uploads");

      const payload = {
        avatar: fileUrl,
      };

      const result = await makeRequest(
        `/user/profile`,
        "PUT",
        payload
      );

      if (
        result.status === 200 &&
        result.message === "Profile updated successfully"
      ) {
        displayMessage(result.message, "success");
        manageButton("Profile Updated", false);
        setTimeout(() => {
          refresh();
        }, 1200);
      } else {
        displayMessage(result.message, "info");
        manageButton("Update Profile", false);
      }
    } catch (err) {
      displayMessage(`Network error occurred: ${err}`, "error");
      manageButton("Update Profile", false);
    }
  }

  // ----- File Preview ----- //
  function handleFilePreview() {
    const input = this;

    const check = previewFile(input, "image");
    if (check.ok) {
      $(input).css({ border: "none" });
      manageButton("Loading...");

      let reader = new FileReader();
      reader.onload = function (e) {
        $(".profile-user-img").attr("src", e.target.result);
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

  // ----- Update Button UI ----- //
  function manageButton(text = "Save", state = true) {
    $(`.file-click`).html(`<b>${text}</b>`).prop("disabled", state);
  }
})(jQuery);