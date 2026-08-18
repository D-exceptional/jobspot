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
import { formatNum } from "../../assets/js/utils/index.js";

(async function ($) {
  ("use strict");

  // ----- Get Role ----- //
  const params = new URLSearchParams(window.location.search);
  const role = params.has("role") ? params.get("role") : null;

  // ----- Count Total ----- //
  countTotal(`${role}s`);

  // ----- Initialize Counters ----- //
  let offset = 1;
  const limit = 20;

  // ----- Show All Users ----- //
  $(".btn-all").on("click", function () {
    $(".content-row").each(function () {
      if ($(this).css("display") === "none") {
        $(this).css({ display: "table-row" });
      }
    });
  });

  // ----- Show Pending Users ----- //
  $(".btn-pending").on("click", function () {
    $(".content-row").each(function () {
      const statusText = $(this).find(".status button").text().trim();
      if (["Pending", "Deactivated"].includes(statusText)) {
        $(this).css({ display: "table-row" });
      } else {
        $(this).css({ display: "none" });
      }
    });
  });

  // ----- Show Active Users ----- //
  $(".btn-active").on("click", function () {
    $(".content-row").each(function () {
      const statusText = $(this).find(".status button").text().trim();
      if (statusText === "Active") {
        $(this).css({ display: "table-row" });
      } else {
        $(this).css({ display: "none" });
      }
    });
  });

  // ----- Load More Users ----- //
  $(".btn-load").on("click", function () {
    manageButton("Processing...");
    offset++;
    
    fetchUsers({ role: role, page: offset, total: limit });
  });

  // ----- Toggle Users Status ----- //
  $(document).on("click", ".action .btn-action", function () {
    const actionText = $(this).text().trim();
    const userId = $(this).closest("tr").data("id");
    
    manageStatus({ status: actionText, id: userId }, $(this));
  });

  // ----- Delete Account ----- //
  $(document).on("click", ".action .btn-delete", function () {
    const userId = $(this).closest("tr").data("id");
    
    deleteAccount({ id: userId }, $(this));
  });

  // ----- Page Search ----- //
  $(document).on("input", ".page-search", function () {
    let searchValue = $(this).val().trim().toLowerCase();
    if (searchValue) {
      $("tbody tr").each(function (index, el) {
        if ($(el).find("td").text().toLowerCase().includes(searchValue)) {
          $(el).css({ display: "table-row" });
        } else {
          $(el).css({ display: "none" });
        }
      });
    } else {
      $("tbody tr").each(function (index, el) {
        if ($(el).css("display") === "none") {
          $(el).css({ display: "table-row" });
        }
      });
      displayMessage("Enter a valid search", "info");
    }
  });

  // ----- Close Overlay ----- //
  $(".close-overlay").on("click", function () {
    $(".overlay").css({ display: "none" });
    $(".overlay").find("iframe").remove();
  });

  // ------------------------------------------------- //
  // --------- HELPER FUNCTIONS DEFINITIONS ---------- //
  // ------------------------------------------------- //
  // ----- Fetch Users ----- //
  async function fetchUsers(payload) {
    try {
      const result = await makeRequest(`/user/fetch`, "GET", payload);

      if (
        result.isSuccessful() &&
        result.data &&
        result.data !== null &&
        result.data.users.length > 0
      ) {
        displayUsers(result.data.users);
      } else {
        displayMessage(`No more ${role.toLocaleLowerCase()}s found`, "info");
        $(".btn-load").hide();
      }
    } catch (response) {
      displayMessage(response.message, "error");
    } finally {
      manageButton("Load More", false);
    }
  }

  // ----- Display Users ----- //
  function displayUsers(users) {
    if (!users || users.length === 0) {
      displayMessage(`No more ${role.toLocaleLowerCase()}s found`, "info");
      return;
    }

    users.forEach((user) => {
      const {
        user_id,
        avatar,
        fullname,
        email,
        contact,
        country,
        user_role,
        user_status,
        created_at,
      } = user;

      const html = `
        <tr class='content-row' data-id='${user_id}'>
          <td>#</td>
          <td>
            <img src='${
              avatar !== "None" ? avatar : "assets/img/avatar.jpg"
            }' class='profile-user-img img-circle wmg-70 hmg-70' alt='User Image'>
          </td>
          <td class='fullname'>${fullname}</td>
          <td class='email'>${email}</td>
          <td class='contact'>${contact}</td>
          <td class='country'>${country}</td>
          <td class='role'>${user_role}</td>
          <td class='status'>
            <button class='btn ${
              user_status === "Active" ? "btn-success" : "btn-danger"
            } btn-sm'>
              ${user_status}
            </button> 
          </td>
          <td>${created_at}</td>
          <td class='action'>
            <div style="display: flex; gap: 10px;">
              ${
                user_status === "Active"
                  ? "<button class='btn bg-primary color-white btn-sm btn-action w-150'>Deactivate</button>"
                  : "<button class='btn bg-primary color-white btn-sm btn-action w-150'>Activate</button>"
              }
              <button class='btn btn-danger btn-delete btn-sm wmg-70'>Delete</button> 
            </div>
          </td>
        </tr>
      `;
      $("tbody").append(html);
    });

    countTotal(`${role}s`);
  }

  // ----- Count Total ----- //
  function countTotal(type = "Users") {
    const total = $("tbody tr.content-row").length;
    $(".content-header h1 b").text(`${type} (${formatNum(total)})`);
  }

  // ----- Manage Status ----- //
  async function manageStatus(payload, el) {
    const statusMap = {
      Activate: "Active",
      Deactivate: "Deactivated",
    };
    if (confirm(`Are you sure to ${payload.status} account?`)) {
      el.attr("disabled", true).text(
        `${payload.status === "Activate" ? "Activating..." : "Deactivating..."}`,
      );
      payload.status = statusMap[payload.status];

      try {
        const result = await makeRequest(
          `/user/status`,
          "PUT",
          payload,
        );

        if (
          result.isSuccessful() &&
          result.message === "Account status updated successfully"
        ) {
          displayMessage(result.message, "success");
          $("tbody tr").each(function () {
            if ($(this).data("id") === payload.id) {
              $(this)
                .find(".action .btn-action")
                .text(
                  `${payload.status === "Active" ? "Deactivate" : "Activate"}`,
                )
                .attr("disabled", false);
              $(this)
                .find(".status")
                .empty()
                .html(
                  ` <button class='btn ${
                    payload.status === "Active" ? "btn-success" : "btn-danger"
                  } btn-sm'>
                      ${payload.status}
                    </button> 
                  `,
                );
            }
          });
        } else {
          displayMessage(result.message, "info");
          el.attr("disabled", false).text(`${payload.status}`);
        }
      } catch (response) {
        displayMessage(response.message, "error");
        el.attr("disabled", false).text(`${payload.status}`);
      }
    }
  }

  // ----- Delete Account ----- //
  async function deleteAccount(payload, el) {
    if (confirm(`Are you sure to delete account?`)) {
      el.attr("disabled", true).text("Deleting...");

      try {
        const result = await makeRequest(
          `/user/delete`,
          "DELETE",
          payload,
        );

        if (
          result.isSuccessful() &&
          result.message === "User deleted successfully"
        ) {
          displayMessage(result.message, "success");
          $("tbody tr").each(function () {
            if ($(this).data("id") === payload.id) {
              $(this).fadeOut(200);
              $(this).remove();
              
              setTimeout(() => {
                countTotal(`${role}s`);
              }, 2000);
            }
          });
        } else {
          displayMessage(result.message, "info");
          el.attr("disabled", false).text("Delete");
        }
      } catch (response) {
        displayMessage(response.message, "error");
        el.attr("disabled", false).text("Delete");
      }
    }
  }

  // ----- Manage Button UI ----- //
  function manageButton(text, state) {
    $(".btn-load").text(text).prop("disabled", state);
  }
})(jQuery);
