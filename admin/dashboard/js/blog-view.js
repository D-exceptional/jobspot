// ----------------------------------------------------
// Import Request
// ----------------------------------------------------
import { makeRequest } from "../../../assets/js/core/index.js";
// ----------------------------------------------------
// Import UI Alerts
// ----------------------------------------------------
import { displayMessage } from "../../../assets/js/ui/index.js";
// ----------------------------------------------------
// Import Uploads
// ----------------------------------------------------
import { uploadToCloudinary } from "../../../assets/js/utils/index.js";

(async function ($) {
  ("use strict");

  // ----- Get ID ----- //
  const params = new URLSearchParams(window.location.search);
  const blogId =
    params.has("blogId") && !isNaN(params.get("blogId"))
      ? parseInt(params.get("blogId"))
      : null;

  // ----- Get Initial Data ----- //
  const initialData = {
    title: $(".form-title").val().trim(),
    article: $(".form-article").val().trim(),
  };

  // ----- Zoom Images On Click ----- //
  $(document).on("click", ".media-card img", async function () {
    const parentContainer = $(this).closest(".media-card");
    const mediaUrl = parentContainer.find("img").attr("src");

    $(".overlay").css({ display: "flex" });
    $(".zoom-container").html(`<img src='${mediaUrl}' alt='Blog Image'>`);
  });

  // ----- Click Actions On Image Icons ----- //
  $(document).on("click", ".media-icons i", async function () {
    const parentContainer = $(this).closest(".media-card");
    const mediaUrl = parentContainer.find("img").attr("src");
    const classId = $(this).attr("class");

    switch (classId) {
      case "fa fa-expand":
        $(".overlay").css({ display: "flex" });
        $(".zoom-container").html(`<img src='${mediaUrl}' alt='Blog Image'>`);
        break;

      case "fa fa-retweet":
        parentContainer.find("input").click();
        break;

      case "fa fa-angle-right":
        displayMessage(
          "You can change blog banner by clicking on the refresh icon",
        );
        break;
    }
  });

  // ----- File Change ----- //
  $(document).on("change", ".media-card input", function () {
    updateMedia(this);
  });

  // ----- Update Details ----- //
  $(".btn-update").on("click", function () {
    updateDetails();
  });

  // ----- Close Overlay ----- //
  $(".close-overlay, .overlay").on("click", function () {
    $(".overlay").css({ display: "none" });
    $(".zoom-container").html("");
  });

  // ------------------------------------------------- //
  // --------- HELPER FUNCTIONS DEFINITIONS ---------- //
  // ----------------------------------------------- //
  // ----- Update Media ----- //
  async function updateMedia(input) {
    const fileInput = $(input)[0];
    const file = fileInput?.files?.[0];
    const parentContainer = $(fileInput).closest(".media-card");
    const allowedTypes = ["image/"];

    if (!file) {
      return displayMessage("Upload a valid image", "info");
    }

    if (!allowedTypes.some((type) => file.type.startsWith(type))) {
      displayMessage(`"${file.name}" is not an image file.`, "info");
      return;
    }

    try {
      const fileUrl = await uploadToCloudinary(file, "blogs");

      parentContainer.find(".card-overlay").css({ zIndex: 20 });
      if (parentContainer.find("img").length) {
        parentContainer.find("img").attr("src", fileUrl);
      }

      const result = await makeRequest(`/blog/banner`, "PUT", {
        id: blogId,
        url: fileUrl,
      });

      if (
        result.status === 200 &&
        result.message === "Banner updated successfully"
      ) {
        displayMessage(result.message, "success");
      } else {
        displayMessage(result.message, "info");
      }
    } catch (err) {
      displayMessage(`Network error occurred: ${err}`, "error");
    } finally {
      parentContainer.find(".card-overlay").css({ zIndex: -10 });
    }
  }

  // ----- Update Details ----- //
  async function updateDetails() {
    const currentData = {
      title: $(".form-title").val().trim(),
      article: $(".form-article").val().trim(),
    };

    if (
      initialData.title === currentData.title &&
      initialData.article === currentData.article
    ) {
      displayMessage("No changes made", "info");
      return;
    }

    if (Object.values(currentData).some((val) => val === "")) {
      displayMessage("Some fields are empty", "info");
      return;
    }

    manageButton("Processing...");

    try {
      const payload = {
        ...currentData,
        id: blogId,
      };

      const result = await makeRequest(
        `/blog/details`,
        "PUT",
        payload,
      );

      if (
        result.status === 200 &&
        result.message === "Details updated successfully"
      ) {
        displayMessage(result.message, "success");
        manageButton("Details Updated");
        setTimeout(() => {
          manageButton("Update Details", false);
        }, 1200);
      } else {
        displayMessage(result.message, "info");
        manageButton("Update Details", false);
      }
    } catch (err) {
      displayMessage(`Network error occurred: ${err}`, "error");
      manageButton("Update Details", false);
    }
  }

  // ----- Update Button UI ----- //
  function manageButton(text = "Update Details", state = true) {
    $(`.btn-update`).val(text).prop("disabled", state);
  }
})(jQuery);
