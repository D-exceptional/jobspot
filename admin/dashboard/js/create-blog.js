// ----------------------------------------------------
// Import Request
// ----------------------------------------------------
import { makeRequest } from "../../../assets/js/core/index.js";
// ----------------------------------------------------
// Import UI Alerts
// ----------------------------------------------------
import { displayMessage } from "../../../assets/js/ui/index.js";
// ----------------------------------------------------
// Import Validators, Preview & Uploads
// ----------------------------------------------------
import {
  validateInput,
  previewFile,
  uploadToCloudinary,
} from "../../../assets/js/utils/index.js";
// ----------------------------------------------------
// Import Redirect
// ----------------------------------------------------
import { redirect } from "../../../assets/js/modules/index.js";

(async function ($) {
  ("use strict");

  // ----- Basic Setup ----- //
  let hasUploadedFile = false;

  // ----- Form Validation ----- //
  $(".form-data").on("input blur", function () {
    validateInput(this);
  });

  // ----- Category Validation ----- //
  $(".form-category").on("change", function () {
    const isCategory = $(this).hasClass("form-category");
    const value = $(this).val().trim();
    if (!value) {
      displayMessage(
        `Select a valid ${isCategory ? "category" : "sub category"}`,
        "info",
      );
      return;
    }
  });

  // ----- Create Blog ----- //
  $(".btn-create").on("click", function () {
    createBlog();
  });

  // ----- Event Handlers ----- //
  $(".form-file").on("change", handleFilePreview);

  // ------------------------------------------------- //
  // --------- HELPER FUNCTIONS DEFINITIONS ---------- //
  // ----------------------------------------------- //
  // ----- Preview File ----- //
  function handleFilePreview() {
    const input = this;

    const result = previewFile(input, "image", null);
    if (result.ok) {
      $(input).css({ border: "none" });
    } else {
      $(input).css({ border: "2px solid red" });
    }

    displayMessage(result.message, result.type);
  }

  // ----- Create Blog ----- //
  async function createBlog() {
    const inputs = {
      title: $(".form-title").val(),
      category: $(".form-category").val(),
      article: $(".form-article").val(),
    };

    if (Object.values(inputs).some((val) => val === "")) {
      displayMessage("Some fields are empty", "info");
      return;
    }

    const fileInput = $(".form-file")[0];
    let fileUrl = null;

    const check = previewFile(fileInput, "image", null);
    if (!check.ok) {
      displayMessage(check.message, check.type);
      manageButton("Create Blog", false);
      return;
    }

    // Only upload file once
    if (hasUploadedFile === false) {
      fileUrl = await uploadToCloudinary(check.file, "blogs");
      hasUploadedFile = true;
    }

    manageButton("Processing...");

    try {
      const payload = {
        ...inputs,
        banner: fileUrl,
      };

      const result = await makeRequest(`/blog`, "POST", payload);

      if (
        result.status === 201 &&
        result.message === "Blog created successfully"
      ) {
        displayMessage(result.message, "success");
        $(".form-data").val("");
        manageButton("Blog Created");
        setTimeout(() => {
          redirect(`./blog-list?status=Pending`);
        }, 1200);
      } else {
        displayMessage(result.message, "info");
      }
    } catch (err) {
      displayMessage(`Network error occurred: ${err}`, "error");
    } finally {
      manageButton("Create Blog", false);
    }
  }

  // ----- Update Button UI ----- //
  function manageButton(text = "Create Blog", state = true) {
    $(".btn-create").text(text).prop("disabled", state);
  }
})(jQuery);
