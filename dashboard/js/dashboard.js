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
  formatCurrency,
  formatNum,
} from "../../assets/js/utils/index.js";

(async function ($) {
  ("use strict");

  // ----- Basic Setup ----- //
  $(".totals").css({ display: "flex" });
  $(".modal-card.info, .range-section").addClass("d-none");

  // ----- Filter Earnings By Currencies ----- //
  $(".currency-filter").on("change", function () {
    const currency = $(this).val().trim();
    filterCurrency(currency);
  });

  // ----- Filter Sales Summary By Timeframes ----- //
  $(".commission-filter").on("change", function () {
    const value = $(this).val().trim();
    if (value === "") {
      displayMessage("Select a filter from the dropdown menu", "info");
      return;
    } else {
      $(".modal-card").removeClass("d-none");
      getSummary(value);
    }
  });

  // ----- Get Sales Summary Form Custom Dates ----- //
  $(".range-check").on("click", function () {
    const from = $(".date-from").val();
    const to = $(".date-to").val();
    if (!from || !to) {
      displayMessage("Enter a valid start and end date", "info");
      return;
    }
    getRangeSales(from, to);
  });

  // ----- Close Overlay ----- //
  $(".close-modal").on("click", function () {
    $(".modal-card").addClass("d-none");
    $(".totals").find("span").text("");
  });

  // ------------------------------------------------- //
  // --------- HELPER FUNCTIONS DEFINITIONS ---------- //
  // ------------------------------------------------- //
  // ----- Fetch Details ----- //
  async function fetchDetails(payload) {
    try {
      const result = await makeRequest(
        `/payment/summary`,
        "GET",
        payload,
      );

      if (
        result.isSuccessful() &&
        result.message === "Stats fetched"
      ) {
        displayMessage(result.message, "success");

        const totalRevenue = formatAmount(result.data.total_revenue);
        const totalSales = formatNum(result.data.total_payments);

        $(".modal-card").removeClass("d-none");
        $(".modal-card.info, .range-section").addClass("d-none");
        $(".totals").removeClass("d-none");
        $(".amount-section span").text(`${totalRevenue}`);
        $(".sales-section span").text(`${totalSales}`);
      } else {
        displayMessage(result.message, "info");
      }
    } catch (response) {
      displayMessage(response.message, "error");
    }
  }

  // ----- Get Sales Summary ----- //
  function getSummary(period) {
    switch (period) {
      case "today":
      case "yesterday":
      case "last_week":
      case "last_month":
      case "last_year":
        $(".modal-card.info, .range-section").addClass("d-none");
        $(".totals").removeClass("d-none");
        
        fetchDetails({
          view: "admin",
          period: period,
          start: null,
          end: null,
        });
        break;
      case "custom":
        $(".modal-card.info, .range-section").removeClass("d-none");
        $(".totals").addClass("d-none");
        break;
    }
  }

  // ----- Custom Sales Reports ----- //
  function getRangeSales(from, to) {
    if (!from || !to) {
      displayMessage("Select a range of dates to continue", "info");
      return;
    } else {
      const start = from.split("/");
      const end = to.split("/");
      const formatOne = start[0].split("-");
      const formatTwo = end[0].split("-");
      const formattedStart =
        formatOne[0] + "-" + formatOne[1] + "-" + formatOne[2];
      const formattedEnd =
        formatTwo[0] + "-" + formatTwo[1] + "-" + formatTwo[2];
     
      const payload = {
        view: "admin",
        period: "custom",
        start: formattedStart,
        end: formattedEnd,
      };
      
      fetchDetails(payload);
    }
  }

  // ----- Currency Filter ----- //
  function filterCurrency(currency) {
    if (!currency) {
      displayMessage("Select a currrency to proceed", "info");
      return;
    }
    switch (currency) {
      case "dollar":
        $(".dashboard-item").each(function () {
          if ($(this).find(".amount-view").length > 0) {
            const amount =
              Number($(this).find(".amount-view").data("amount")) / 1000;
            const outputAmount = formatCurrency(amount);
            $(this).find("h4").empty().html(`&#x24;${outputAmount}`);
          }
        });
        break;
      case "naira":
        $(".dashboard-item").each(function () {
          if ($(this).find(".amount-view").length > 0) {
            const amount = Number($(this).find(".amount-view").data("amount"));
            const outputAmount = formatCurrency(amount);
            $(this).find("h4").empty().html(`&#x20A6;${outputAmount}`);
          }
        });
        break;
      case "cedis":
        $(".dashboard-item").each(function () {
          if ($(this).find(".amount-view").length > 0) {
            const amount =
              Number($(this).find(".amount-view").data("amount")) / 100;
            const outputAmount = formatCurrency(amount);
            $(this).find("h4").empty().html(`&#x20B5;${outputAmount}`);
          }
        });
        break;
      case "shillings":
        $(".dashboard-item").each(function () {
          if ($(this).find(".amount-view").length > 0) {
            const amount =
              Number($(this).find(".amount-view").data("amount")) * 0.077;
            const outputAmount = formatCurrency(amount);
            $(this).find("h4").empty().html(`&#83;${outputAmount}`);
          }
        });
        break;
      case "cefa":
        $(".dashboard-item").each(function () {
          if ($(this).find(".amount-view").length > 0) {
            const amount =
              Number($(this).find(".amount-view").data("amount")) * 0.37;
            const outputAmount = formatCurrency(amount);
            $(this).find("h4").empty().html(`&#x20A3;${outputAmount}`);
          }
        });
        break;
      case "rand":
        $(".dashboard-item").each(function () {
          if ($(this).find(".amount-view").length > 0) {
            const amount =
              Number($(this).find(".amount-view").data("amount")) * 0.011;
            const outputAmount = formatCurrency(amount);
            $(this).find("h4").empty().html(`&#82;${outputAmount}`);
          }
        });
        break;
    }
  }
})(jQuery);