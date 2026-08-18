// ----------------------------------------------------
// Import Request
// ----------------------------------------------------
import { makeRequest } from "../../../assets/js/core/index.js";
// ----------------------------------------------------
// Import UI Alerts
// ----------------------------------------------------
import { displayMessage } from "../../../assets/js/ui/index.js";
// ----------------------------------------------------
// Import Formatters
// ----------------------------------------------------
import { formatAmount } from "../../../assets/js/utils/index.js";

(async function ($) {
  ("use strict");

  // ----- Initialize Counter ----- //
  let offset = 1;
  const limit = 20;
  const today = formatDate();

  // ----- Filter tasks ----- //
  $(".task-switch").on("click", function (e) {
    e.preventDefault();

    const action = $(this).data("type");

    switch (action) {
      case "all":
        $("tbody tr").each(function () {
          if ($(this).css("display") === "none") {
            $(this).css({ display: "table-row" });
          }
        });

        break;
      case "pending":
      case "expired":
        $("tbody tr").each(function () {
          const statusText = $(this)
            .find(".status button")
            .text()
            .toLowerCase();

          if (statusText.includes(action)) {
            $(this).css({ display: "table-row" });
          } else {
            $(this).css({ display: "none" });
          }
        });

        break;
      case "load":
        offset++;
        // ----- Implement Load More ----- //
        fetchTasks({ page: offset, limit: limit });
        break;

      default:
        $("tbody tr").each(function () {
          if ($(this).css("display") === "none") {
            $(this).css({ display: "table-row" });
          }
        });
        break;
    }
  });

  // ----- Search Tasks ----- //
  $(".task-search").on("input blur", function () {
    const searchValue = $(this).val().toLowerCase();
    if (searchValue) {
      $("tbody tr").each(function () {
        const rowText = $(this).find(".title").text().toLowerCase();
        if (rowText.includes(searchValue)) {
          $(this).css({ display: "table-row" });
        } else {
          $(this).css({ display: "none" });
        }
      });
    } else {
      $("tbody tr").each(function () {
        if ($(this).css("display") === "none") {
          $(this).css({ display: "table-row" });
        }
      });
    }
  });

  // ----- Fetch Description ----- //
  $(document).on("click", ".btn-description", function () {
    const taskId = $(this).closest("tr").data("id");

    fetchDescription(taskId);
  });

  // ----- Perform Tasks ----- //
  $(document).on("click", ".action .participate-btn", function () {
    const container = $(this).closest("tr");
    const parent = $(this).parent();
    const taskId = container.data("id");
    const link = parent.find("input").val();
    const text = $(this).text().toLowerCase();

    if (text.includes("perform task")) {
      $(this).text("Submit");
      parent.find("input").attr("hidden", false);
    } else {
      performTask(taskId, link, container);
    }
  });

  // ----- Validate Inputs ----- //
  $(document).on("input blur", ".action input", function () {
    const parent = $(this).parent();
    const value = $(this).val();

    if (!value) {
      displayMessage("Input field is empty");
      parent.find("button").attr("disabled", true);
      return;
    } else {
      parent.find("button").attr("disabled", false);
    }
  });

  // ----- Close Modal ----- //
  $(".modal-close").on("click", function () {
    $(".overlay").addClass("d-none");
    $(".task-text").html("");
  });

  // ------------------------------------------------- //
  // --------- HELPER FUNCTIONS DEFINITIONS ---------- //
  // ------------------------------------------------- //
  // ----- Format Date ----- //
  function formatDate() {
    const date = new Date();
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, "0");
    const day = String(date.getDate()).padStart(2, "0");

    return `${year}-${month}-${day}`;
  }

  // ----- Fetch Description ----- //
  async function fetchDescription(id) {
    const payload = { id: id };
    try {
      const result = await makeRequest(`/task/description`, "GET", payload);

      if (
        result.isSuccessful() &&
        result.data &&
        result.data !== null
      ) {
        $(".overlay").removeClass("d-none");
        $(".task-text").html(result.data.description);
      } else {
        displayMessage(result.message, "info");
      }
    } catch (response) {
      displayMessage(response.message, "error");
    }
  }

  // ----- Perform Task ----- //
  async function performTask(id, link, container) {
    if (!id || !link) {
      displayMessage("Some fields are empty");
      return;
    } else {
      const payload = { link: link, id: id };
      try {
        const result = await makeRequest(`/task/attempt`, "POST", payload);

        if (
          result.isSuccessful() &&
          result.message === "Attempt saved successfully"
        ) {
          displayMessage(result.message, "success");

          container.find(".action").html(
            `<button type='button' class='btn-success btn-sm' disabled>
                  <i class='fa fa-check' aria-hidden='true'></i>
                  Done
                </button>
                <button type="button" class="btn-info btn-description btn-sm">
                  View Description
                </button>
              `,
          );
        } else {
          displayMessage(result.message, "info");
        }
      } catch (response) {
        displayMessage(response.message, "error");
      }
    }
  }

  // ----- Fetch Tasks ----- //
  async function fetchTasks(payload) {
    try {
      const result = await makeRequest(`/task/load`, "GET", payload);

      if (
        result.isSuccessful() &&
        result.data &&
        result.data !== null
        && result.data.tasks.length > 0
      ) {
        displayTasks(result.data.tasks);
      } else {
        displayMessage("No more tasks found", "info");
        $(".load-more").hide();
      }
    } catch (response) {
      displayMessage(response.message, "error");
    }
  }

  // ----- Display Tasks ----- //
  function displayTasks(tasks) {
    if (!tasks || tasks.length === 0) {
      displayMessage("No more tasks found", "info");
      return;
    }

    tasks.forEach((task) => {
      const {
        task_id,
        task_name,
        task_reward,
        begin_date,
        end_date,
        task_global_status,
        participant_id,
      } = task;

      const userParticipation = participant_id !== null;
      const isExpired = end_date < today;

      let actionContent = ``;

      if (userParticipation) {
        actionContent = ` 
          <button type="button" class="btn-success btn-sm" disabled>
            <i class="fa fa-check" aria-hidden="true"></i>
            Done
          </button>`;
      } else {
        if (isExpired) {
          actionContent = ` 
            <button type="button" class="btn-error btn-sm" disabled>
              Undone
            </button>`;
        } else {
          actionContent = `
            <button type="button" class="btn-info participate-btn btn-sm">
              Perform Task
            </button>
            <input type="text" class="form-control task-link-input" placeholder="Enter task link" hidden />`;
        }
      }

      const html = `
        <tr class="tasks" data-id="${task_id}">

          <td>#</td>
          <td class="title">${task_name}</td>
          <td>${formatAmount(task_reward || 0)} </td>
          <td>${begin_date}</td>
          <td>${end_date}</td>

          <!-- STATUS -->
          <td class="status">
            <button type="button" class="${
              isExpired ? "btn-error" : "btn-success"
            }" disabled>
              ${isExpired ? "Expired" : "Active"}
            </button>
          </td>

          <!-- ACTION -->
          <td class="action" style="white-space: nowrap !important;">
            ${actionContent}
            <button type="button" class="btn-info btn-description btn-sm">
              View Description
            </button>
          </td>
        </tr>
      `;
      $("tbody").append(html);
    });
  }
})(jQuery);