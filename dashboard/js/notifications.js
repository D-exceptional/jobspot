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
import { formatTimeAgo } from "../../assets/js/utils/index.js";

(async function ($) {
  ("use strict");

  // ----- Initialize Counters ----- //
  let offset = 1;
  const limit = 20;

  // ----- Load More Notifications ----- //
  $(".load-more").on("click", function () {
    offset++;

    fetchNotifications({ offset: offset, limit: limit });
  });

  // ------------------------------------------------- //
  // --------- HELPER FUNCTIONS DEFINITIONS ---------- //
  // ------------------------------------------------- //
  // ----- Fetch Notifications ----- //
  async function fetchNotifications(payload) {
    try {
      const result = await makeRequest(
        `/notification`,
        "GET",
        payload,
      );

      if (
        result.isSuccessful() &&
        result.data &&
        result.data !== null &&
        result.data.length > 0
      ) {
        displayNotifications(result.data);
      } else {
        displayMessage("No more notification found", "info");
        $(".load-more").hide();
      }
    } catch (response) {
      displayMessage(response.message, "error");
    }
  }

  // ----- Display Notifications ----- //
  function displayNotifications(notifications) {
    if (!notifications || notifications.length === 0) {
      displayMessage("No more notification found", "info");
      return;
    }

    notifications.forEach((notification) => {
      const { notification_type, notification_details, created_at } =
        notification;
      const timeAgo = formatTimeAgo(created_at);

      // Select icon and color based on type
      let icon = "fas fa-refresh bg-pink";

      switch (notification_type) {
        case "New Blog":
          icon = "fas fa-rss bg-pink";
          break;
        case "New Registration":
          icon = "fas fa-user-plus bg-yellow";
          break;
        case "New Message":
          icon = "fas fa-envelope bg-blue";
          break;
        case "Fund Request":
          icon = "fas fa-university bg-green";
          break;
        case "Fund Payout":
          icon = "fas fa-chart-line bg-red";
          break;
      }

      const html = `
        <div>
          <i class="${icon}"></i>
          <div class="timeline-item">
            <span class="time"><i class="fas fa-clock"></i> ${timeAgo}</span>
            <h3 class="timeline-header"><a href="#">${notification_type}</a></h3>
            <div class="timeline-body">${notification_details}</div>
            <div class="timeline-footer">
              <!--<a href="#" class="btn btn-primary btn-sm">View</a>-->
            </div>
          </div>
        </div>
      `;
      $(".notification-list").append(html);
    });
  }
})(jQuery);