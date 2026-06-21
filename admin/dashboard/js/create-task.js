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
// ----------------------------------------------------
// Import Redirect
// ----------------------------------------------------
import { redirect } from "../../../assets/js/modules/index.js";

(async function ($) {
  ("use strict");

  // ----- Form Validation ----- //
  $(".form-data").on("input blur", function () {
    validateInput(this);
  });

  // ----- Create Task ----- //
  $(".btn-create").on("click", function () {
    createTask();
  });

  // ------------------------------------------------- //
  // --------- HELPER FUNCTIONS DEFINITIONS ---------- //
  // ----------------------------------------------- //
  // ----- Create Task ----- //
  async function createTask() {
    const inputs = {
      name: $(".form-name").val().trim(),
      description: $(".form-description").val(),
      reward: $(".form-reward").val(),
      start: $(".form-start").val(),
      end: $(".form-end").val(),
    };

    if (Object.values(inputs).some((val) => val === "")) {
      displayMessage("Some fields are empty", "info");
      return;
    }

    // Parse dates
    let start = inputs.start.split("/");
    let end = inputs.end.split("/");
    let formatOne = start[0].split("-");
    let formatTwo = end[0].split("-");
    const taskStart =
      formatOne[0] + "-" + formatOne[1] + "-" + formatOne[2];
    const taskEnd = formatTwo[0] + "-" + formatTwo[1] + "-" + formatTwo[2];

    // Update values
    inputs.start = taskStart;
    inputs.end = taskEnd;

    manageButton("Processing...");

    try {
      const payload = {
        ...inputs,
      };

      const result = await makeRequest(
        `/task`,
        "POST",
        payload,
      );

      if (
        result.status === 201 &&
        result.message === "Task created successfully"
      ) {
        displayMessage(result.message, "success");
        $(".form-data").val("");
        manageButton("Task Created");
        setTimeout(() => {
          redirect(`./task-list`);
        }, 1200);
      } else {
        displayMessage(result.message, "info");
      }
    } catch (err) {
      displayMessage(`Network error occurred: ${err}`, "error");
    } finally {
      manageButton("Create Task", false);
    }
  }

  // ----- Update Button UI ----- //
  function manageButton(text = "Create Task", state = true) {
    $(".btn-create").text(text).prop("disabled", state);
  }
})(jQuery);
