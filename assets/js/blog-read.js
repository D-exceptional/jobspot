// ----------------------------------------------------
// Import Configs & Request
// ----------------------------------------------------
import {
  makeRequest,
  baseUrl,
} from "./core/index.js";
// ----------------------------------------------------
// Import UI Alerts
// ----------------------------------------------------
import { displayMessage } from "./ui/index.js";
// ----------------------------------------------------
// Import Formatters
// ----------------------------------------------------
import {
  formatStat,
  shareContent
} from "./utils/index.js";

(async function ($) {
  ("use strict");

  // ----- Get Data From URL ----- //
  const params = new URLSearchParams(window.location.search);
  const blogId = params.has("id") ? params.get("id") : null;
  const title = $(".title").text();
  const article = $(".article").text();

  // ----- Update Read Count ----- //
  updateCount({ id: blogId, type: "read" });

  // ----- Like Blog ----- //
  $(".btn-like").on("click", function () {
    updateCount({ id: blogId, type: "like" });
  });

  // ----- Share Blog ----- //
  $(".btn-share").on("click", function () {
    updateCount({ id: blogId, type: "share" });

    const contentConfig = {
      title: title,
      text: article,
      url: `${baseUrl}/read?id=${blogId}`,
    };

    shareContent(contentConfig.title, contentConfig.text, contentConfig.url);
  });

  // ------------------------------------------------- //
  // --------- HELPER FUNCTIONS DEFINITIONS ---------- //
  // ----------------------------------------------- //
  // ----- Update Count ----- //
  async function updateCount(payload) {
    try {
      const result = await makeRequest(`/blog/stat`, "PUT", payload);

      if (
        result.isSuccessful() &&
        result.message === "Counter updated successfully"
      ) {
        displayMessage(result.message, "success");
        const count = formatStat(result.data.stats[`${payload.type}_count`]);
        $(`.${payload.type}-count`).text(count);
      } else {
        displayMessage(result.message, "info");
      }
    } catch (response) {
      displayMessage(response.message, "warning");
    }
  }
})(jQuery);
