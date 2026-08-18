// ----------------------------------------------------
// Import Request
// ----------------------------------------------------
import { makeRequest } from "../../assets/js/core/index.js";
// ----------------------------------------------------
// Import UI Alerts
// ----------------------------------------------------
import { displayMessage } from "../../assets/js/ui/index.js";
// ----------------------------------------------------
// Import Formatters
// ----------------------------------------------------
import {
  formatAmount,
  formatNum
} from "../../assets/js/utils/index.js";

(async function ($) {
  ("use strict");

  // ----- Initialize Counters ----- //
  let offset = 1;
  const limit = 20;

  // ----- Get Status ----- //
  const params = new URLSearchParams(window.location.search);
  const taskId = params.has("taskId") ? params.get("taskId") : null;

  // ----- Manage Task ----- //
  $(document).on("click", ".action button", async function () {
    const buttonText = $(this).text().trim();
    const parentContainer = $(this).closest("tr");
    const userId = parseInt(parentContainer.data("uid"));

    switch (buttonText) {
      case "Approve":
        const verify = confirm(`Are you sure to approve this attempt`);
        if (verify) {
          manageActionButton(this, "Approving...");

          try {
            const payload = {
              id: taskId,
              user: userId,
              status: "Approved",
            };

            const result = await makeRequest(
              `/task/finalize`,
              "PUT",
              payload,
            );

            if (
              result.isSuccessful() &&
              result.message === "Task approved successfully"
            ) {
              displayMessage(result.message, "success");
              
              $("tbody tr").each(function () {
                if ($(this).data("uid") === userId) {
                  $(this).find(".status").html(`
                    <button class='btn btn-success btn-sm'>
                      Approved
                    </button>
                  `);
                  $(this).find(".action").html(`
                    <button class='btn bg-primary color-white btn-sm btn-action w-150'>
                      <i class='fa fa-check'></i>
                      Approved
                    </button>
                  `);
                }
              });
            } else {
              displayMessage(result.message, "info");
              manageActionButton(this, "Approve", false);
            }
          } catch (response) {
            displayMessage(response.message, "error");
            manageActionButton(this, "Approve", false);
          }
        }
        break;

      default:
        displayMessage(`Button clicked`, "info");
        break;
    }
  });

  // ----- Load More Attempts ----- //
  $(".btn-load").on("click", function () {
    manageButton("Processing...");
    offset++;
    
    fetchAttempts({ id: taskId, page: offset, total: limit });
  });

  // ------------------------------------------------- //
  // --------- HELPER FUNCTIONS DEFINITIONS ---------- //
  // ----------------------------------------------- //
  // ----- Fetch Attempts ----- //
  async function fetchAttempts(payload) {
    try {
      const result = await makeRequest(
        `/task/attempt`,
        "GET",
        payload,
      );

      if (
        result.isSuccessful() &&
        result.data &&
        result.data !== null &&
        result.data.attempts.length > 0
      ) {
        displayAttempts(result.data.attempts);
        manageButton("Load More", false);
      } else {
        displayMessage("No more attempts found", "info");
        $(".btn-load").hide();
      }
    } catch (response) {
      displayMessage(response.message, "error");
      manageButton("Load More", false);
    }
  }

  // ----- Display Attempts ----- //
  function displayAttempts(attempts) {
    if (!attempts || attempts.length === 0) {
      displayMessage("No more attempts found", "info");
      return;
    }

    attempts.forEach((attempt) => {
      const {
        user_id,
        fullname,
        task_name,
        task_reward,
        task_link,
        created_at,
        task_status,
      } = attempt;

      const html = `
        <tr class='content-row' data-uid='${user_id}'>
          <td>#</td>
          <td>${fullname}</td>
          <td>${task_name}</td>
          <td>${formatAmount(task_reward ?? 0)}</td>
          <td>${task_link}</td>
          <td>${created_at}</td>
          <td class='status'>
            <button class='btn ${task_status === "Approved" ? "btn-success" : "btn-danger"} btn-sm'>
              ${task_status}
            </button> 
          </td>
          <td class='action'>
            <div style="display: flex; gap: 10px;">
            ${task_status === "Approved" ?
              `<button class='btn bg-primary color-white btn-sm btn-action w-150'>
                <i class='fa fa-check'></i>
                Approved
              </button>`
            : `<button class='btn bg-primary color-white btn-sm btn-action w-150'>Approve</button>`}
            </div>
          </td>
        </tr>
      `;
      $("tbody").append(html);
    });

    countTotal();
  }

  // ----- Count Total ----- //
  function countTotal() {
    const total = $("tbody tr.content-row").length;
    $(".header-count h1 b").text(`Task Attempts (${formatNum(total)})`);
  }

  // ----- Update Button UI ----- //
  function manageActionButton(el, text = "Finalize", state = true) {
    $(el).text(text).prop("disabled", state);
  }

  // ----- Manage Button UI ----- //
  function manageButton(text, state) {
    $(".btn-submit").text(text).prop("disabled", state);
  }
})(jQuery);
