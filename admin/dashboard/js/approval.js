// ----------------------------------------------------
// Import Request
// ----------------------------------------------------
import { makeRequest } from "../../../assets/js/core/index.js";
// ----------------------------------------------------
// Import UI Alerts
// ----------------------------------------------------
import { displayMessage } from "../../../assets/js/ui/index.js";
// ----------------------------------------------------
// Import Validations
// ----------------------------------------------------
import {
  formatAmount,
  formatNum
} from "../../../assets/js/utils/index.js";

(async function ($) {
  ("use strict");

  // ----- Basic Setup ----- //
  const params = new URLSearchParams(window.location.search);
  const channel = params.has("channel") ? params.get("channel") : "Admin";
  const defaultStatus = "Pending";

  // ----- Initialize Counter ----- //
  let offset = 1;
  const limit = 20;

  // ----- Approve Payment ----- //
  $(".action button").each(function () {
    $(this).on("click", async function () {
      const defaultText = $(this).text().trim();

      if (defaultText === "View") {
        return;
      }

      const parentContainer = $(this).closest("tr.content-row");
      const reference = parentContainer.find(".reference").text().trim();
      const fullname = parentContainer.find(".fullname").text().trim();

      if (!reference) {
        displayMessage(`No reference found or invalid`, "info");
        return;
      }

      if (!fullname) {
        displayMessage(`User name not found or invalid`, "info");
        return;
      }

      if (confirm(`Are you sure to approve ${fullname}'s payment?`)) {
        manageActionButton(this, "Processing...", true);

        try {
          const payload = {
            reference: reference,
          };

          const result = await makeRequest(
            `/payment/verify/manual`,
            "POST",
            payload,
          );

          if (
            result.status === 200 &&
            result.message === "Payment processed and completed successfully"
          ) {
            displayMessage(result.message, "success");

            $("tbody tr").each(function () {
              if ($(this).find(".reference").text() === reference) {
                // Update status
                $(this)
                  .find(".status button")
                  .removeClass("btn-danger")
                  .addClass("btn-success")
                  .text("Completed");
                // Update text
                $(this).find(".action button").text("View");
              }
            });
          } else {
            displayMessage(result.error.message, "info");
            manageActionButton(this, defaultText, false);
          }
        } catch (err) {
          displayMessage(`Network error occurred: ${err}`, "error");
          manageActionButton(this, defaultText, false);
        }
      }
    });
  });

  // ----- Search Payments ----- //
  $(".page-search").on("input blur", function () {
    const searchValue = $(this).val().toLowerCase();
    if (searchValue) {
      $(".content-row").each(function (index, el) {
        if ($(this).find("td").text().toLowerCase().includes(searchValue)) {
          $(this).css({ display: "table-row" });
        } else {
          $(this).css({ display: "none" });
        }
      });
    } else {
      displayMessage("Enter a valid search", "info");
      $(".content-row").each(function (index, el) {
        if ($(this).css("display") === "none") {
          $(this).css({ display: "table-row" });
        }
      });
    }
  });

  // ----- Load More Payments ----- //
  $(".btn-load").on("click", function () {
    manageButton("Processing...");
    offset++;

    fetchPayments({
      channel: channel,
      status: defaultStatus,
      page: offset,
      total: limit,
    });
  });

  // ------------------------------------------------- //
  // --------- HELPER FUNCTIONS DEFINITIONS ---------- //
  // ------------------------------------------------- //
  // ----- Fetch Payments ----- //
  async function fetchPayments(payload) {
    try {
      const result = await makeRequest(
        `/payment/channel`,
        "GET",
        payload,
      );

      if (
        result.data &&
        result.data !== null &&
        result.data.payments.length > 0
      ) {
        displayPayments(result.data.payments);
        manageButton("Load More", false);
      } else {
        displayMessage("No more payments found", "info");
        $(".btn-load").hide();
      }
    } catch (err) {
      displayMessage(`Network error occurred: ${err}`, "error");
      manageButton("Load More", false);
    }
  }

  // ----- Display Payments ----- //
  function displayPayments(payments) {
    if (!payments || payments.length === 0) {
      displayMessage("No more payments found", "info");
      return;
    }

    payments.forEach((payment) => {
      const {
        payment_id,
        receipt_name,
        fullname,
        email,
        payment_amount,
        created_at,
        payment_ref,
        payment_channel,
        payment_status,
      } = payment;

      const receiptPath = getPath(receipt_name);

      const html = `
        <tr class='content-row' data-id='${payment_id}>
          <td>#</td>
          <td>
            <img src='${receiptPath}' class='img-fluid wb-50 hmg-100 border-radius-10'>
          </td>
          <td class='fullname'>${fullname}</td>
          <td>${email}</td>
          <td>${formatAmount(payment_amount ?? 0)}</td>
          <td>${created_at}</td>
          <td class='reference'>${payment_ref}</td>
          <td>${payment_channel}</td>
          <td class='status'>
            <button class='btn ${payment_status === "Completed" ? "btn-success" : "btn-danger"} btn-sm'>
              ${payment_status}
            </button> 
          </td>
          <td class='action'>
            <button class='btn btn-info btn-sm'>
              ${payment_status === "Pending" ? "Approve" : "View"}
            </button>
          </td>
        </tr>
      `;
      $("tbody").append(html);
    });

    countTotal(`${defaultStatus}`);
  }

  // ----- Get Count ----- //
  function countTotal(type = "Pending") {
    const total = $("tbody tr.content-row").length || 0;
    $(".content-header h1 b").text(`${type} Payments (${formatNum(total)})`);
  }

  // ----- Get Path ----- //
  function getPath(filename) {
    let extension = filename.split(".").pop().toLowerCase();
    let receiptUrl =
      (["jpg", "jpeg", "png"].includes(extension) &&
        filename.startsWith("https")) ||
      filename.includes("https")
        ? filename
        : "../../../assets/img/pdf-preview.jpg";

    return receiptUrl;
  }

  // ----- Manage Button UI ----- //
  function manageButton(text = "Load More", state = true) {
    $(".btn-load").text(text).prop("disabled", state);
  }

  // ----- Manage Action Button UI ----- //
  function manageActionButton(el, text = "Approve", state = true) {
    $(el).text(text).prop("disabled", state);
  }
})(jQuery);
