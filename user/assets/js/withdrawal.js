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
  const fieldsetType = "Withdrawal";

  // ----- Filter Withdrawals ----- //
  $(".pay-switch").on("click", function (e) {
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
      case "completed":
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
        fetchWithdrawals({ type: fieldsetType, page: offset, limit: limit });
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

  // ------------------------------------------------- //
  // --------- HELPER FUNCTIONS DEFINITIONS ---------- //
  // ------------------------------------------------- //
  // ----- Fetch Withdrawals ----- //
  async function fetchWithdrawals(payload) {
    try {
      const result = await makeRequest(`/payment/user`, "GET", payload);

      if (
        result.isSuccessful() &&
        result.data &&
        result.data !== null &&
        result.data.length > 0
      ) {
        displayWithdrawals(result.data);
      } else {
        displayMessage("No more withdrawals found", "info");
        $(".load-more").hide();
      }
    } catch (response) {
      displayMessage(response.message, "error");
    }
  }

  // ----- Display Withdrawals ----- //
  function displayWithdrawals(withdrawals) {
    if (!withdrawals || withdrawals.length === 0) {
      displayMessage("No more withdrawals found", "info");
      return;
    }

    withdrawals.forEach((withdrawal) => {
      const {
        amount,
        bank,
        account,
        reference,
        withdrawal_status,
        created_at,
      } = withdrawal;

      const html = `
        <tr>
          <td>#</td>
          <td>${formatAmount(amount)}</td>
          <td>${account}</td>
          <td>${bank}</td>
          <td>${created_at}</td>
          <td>
            <button class='btn ${
              withdrawal_status === "Completed" ? "btn-success" : "btn-danger"
            } btn-sm'>
              ${withdrawal_status}
            </button> 
          </td>
          <td>${reference}</td>
          <td>
            <button class='btn btn-info btn-sm'>
              View
            </button> 
          </td>
        </tr>
      `;
      $("tbody").append(html);
    });
  }
})(jQuery);
