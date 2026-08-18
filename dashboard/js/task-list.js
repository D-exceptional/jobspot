// ----------------------------------------------------
// Import Request
// ----------------------------------------------------
import { makeRequest } from "../../assets/js/core/index.js";
// ----------------------------------------------------
// Import UI Alerts
// ----------------------------------------------------
import { displayMessage } from "../../assets/js/ui/index.js";
// ----------------------------------------------------
// Import Redirect
// ----------------------------------------------------
import { redirect } from "../../assets/js/modules/index.js";
// ----------------------------------------------------
// Import Formatters
// ----------------------------------------------------
import { formatAmount, formatDateTime } from "../../assets/js/utils/index.js";

(async function ($) {
  ("use strict");

  // -----Initialize Counters ----- //
  let offset = 1;
  const limit = 20;

  // ----- Get Status ----- //
  const params = new URLSearchParams(window.location.search);
  const status = params.has("status") ? params.get("status") : null;

  // ----- Get Current Date ----- //
  const currentDate = formatDateTime();

  // ----- Manage Tasks ----- //
  $(document).on("click", ".action button", async function () {
    const buttonText = $(this).text().trim();
    const parentContainer = $(this).closest("tr");
    const taskId = parseInt(parentContainer.data("id"));
    const taskTitle = parentContainer.find(".title").text().trim();

    switch (buttonText) {
      case "Details":
        redirect(`./task-view?taskId=${taskId}`);
        break;

      case "Delete":
        const verify = confirm(`Are you sure to delete task "${taskTitle}"?`);
        if (verify) {
          try {
            const payload = {
              id: taskId,
            };

            const result = await makeRequest(
              `/task`,
              "DELETE",
              payload,
            );

            if (
              result.isSuccessful() &&
              result.message === "Task deleted successfully"
            ) {
              displayMessage(result.message, "success");
              
              $("tbody tr").each(function () {
                if ($(this).data("id") === taskId) {
                  $(this).fadeOut(200);
                  $(this).remove();
                }
              });
              setTimeout(() => {
                countTotal(`${status}`);
                updateUI();
              }, 1500);
            } else {
              displayMessage(result.message, "info");
            }
          } catch (response) {
            displayMessage(response.message, "error");
          }
        }
        break;

      default:
        redirect(`./task-view?taskId=${taskId}`);
        break;
    }
  });

  // ----- Load More Tasks ----- //
  $(".btn-load").on("click", function () {
    manageButton("Processing...");
    offset++;
    
    fetchTasks({ status: status, page: offset, total: limit });
  });

  // ------------------------------------------------- //
  // --------- HELPER FUNCTIONS DEFINITIONS ---------- //
  // ----------------------------------------------- //
  // ----- Fetch Tasks ----- //
  async function fetchTasks(payload) {
    try {
      const result = await makeRequest(
        `/task/list/status`,
        "GET",
        payload,
      );

      if (
        result.isSuccessful() &&
        result.data &&
        result.data !== null &&
        result.data.tasks.length > 0
      ) {
        displayTasks(result.data.tasks);
      } else {
        displayMessage("No more tasks found", "info");
        $(".btn-load").hide();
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
        task_status
      } = task;

      const statusText  = end_date > currentDate ? "Active" : "Expired";
      const statusClass = statusText === "Active" ? "btn-success" : "btn-danger";

      const html = `
        <tr class='content-row' data-id='${task_id}>
          <td>#</td>
          <td class='title'>${task_name}</td>
          <td>${formatAmount(task_reward ?? 0)}</td>
          <td>${begin_date}</td>
          <td>${end_date}</td>
          <td class='status'>
            <button class='btn ${statusClass} btn-sm'>
              ${statusText}
            </button> 
          </td>
          <td class='action'>
            <div style="display: flex; gap: 10px;">
              <button class='btn btn-info btn-view btn-sm wmg-70'>Details</button> 
              <button class='btn btn-danger btn-delete btn-sm wmg-70'>Delete</button> 
            </div>
          </td>
        </tr>
      `;
      $("tbody").append(html);
    });

    countTotal(`${status}`);
  }

  // ----- Count Total ----- //
  function countTotal(type = "Active") {
    const total = $("tbody tr.content-row").length;
    $(".header-count h1 b").text(`${type} Tasks (${formatNum(total)})`);
  }

  // ----- Update UI ----- //
  function updateUI() {
    const total = $("tbody tr.content-row").length;
    if (total === 0) {
      $(".btn-load").hide();
      $("tbody").html(
        `<td colspan="9" class='text-center'>No task available</td>`,
      );
    }
  }

  // ----- Manage Button UI ----- //
  function manageButton(text = "Load More", state = true) {
    $(".btn-load").text(text).prop("disabled", state);
  }
})(jQuery);
