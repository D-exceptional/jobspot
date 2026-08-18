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
// ----------------------------------------------------
// Import Redirect
// ----------------------------------------------------
import { redirect } from "../../assets/js/modules/index.js";

(async function ($) {
  ("use strict");

  // ----- Initialize Counter ----- //
  let offset = 1;
  const limit = 20;

  // ----- Get Status ----- //
  const params = new URLSearchParams(window.location.search);
  const status = params.has("status") ? params.get("status") : null;

  // ----- Manage Blog ----- //
  $(document).on("click", ".action button", async function () {
    const buttonText = $(this).text().trim();
    const parentContainer = $(this).closest("tr");
    const blogId = parseInt(parentContainer.data("id"));
    const blogTitle = parentContainer.find(".title").text().trim();

    switch (buttonText) {
      case "Details":
        redirect(`./blog-view?blogId=${blogId}`);
        break;

      case "Approve":
      case "Disapprove":
        manageStatus({ status: buttonText, id: blogId }, $(this));
        break;

      case "Delete":
        const verify = confirm(`Are you sure to delete blog "${blogTitle}"?`);
        if (verify) {
          try {
            const payload = {
              id: blogId,
            };

            const result = await makeRequest(`/blog`, "DELETE", payload);

            if (
              result.isSuccessful() &&
              result.message === "Blog deleted successfully"
            ) {
              displayMessage(result.message, "success");

              $("tbody tr").each(function () {
                if ($(this).data("id") === blogId) {
                  $(this).fadeOut(200);
                  $(this).remove();
                }
              });
              setTimeout(() => {
                countTotal(`${status}`);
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
        redirect(`./blog-view?blogId=${blogId}`);
        break;
    }
  });

  // ----- Load More Blogs ----- //
  $(".btn-load").on("click", function () {
    manageButton("Processing...");

    offset++;

    fetchBlogs({ status: status, page: offset, total: limit });
  });

  // ------------------------------------------------- //
  // --------- HELPER FUNCTIONS DEFINITIONS ---------- //
  // ----------------------------------------------- //
  // ----- Fetch Blogs ----- //
  async function fetchBlogs(payload) {
    try {
      const result = await makeRequest(`/blog/list/status`, "GET", payload);

      if (
        result.isSuccessful() &&
        result.data &&
        result.data !== null &&
        result.data.blogs.length > 0
      ) {
        displayBlogs(result.data.blogs);
        manageButton("Load More", false);
      } else {
        displayMessage("No more blogs found", "info");
        $(".btn-load").hide();
      }
    } catch (response) {
      displayMessage(response.message, "error");
      manageButton("Load More", false);
    }
  }

  // ----- Display Blogs ----- //
  function displayBlogs(blogs) {
    if (!blogs || blogs.length === 0) {
      displayMessage("No more blogs found", "info");
      return;
    }

    blogs.forEach((blog) => {
      const {
        blog_id,
        title,
        category,
        blog_status,
        read_count,
        like_count,
        share_count,
        created_at,
      } = blog;

      const html = `
        <tr class='content-row' data-id='${blog_id}'>
          <td>#</td>
          <td class='title'>${title}</td>
          <td class='category'>${category}</td>
          <td class='status'>
            <button class='btn ${
              blog_status === "Active" ? "btn-success" : "btn-danger"
            } btn-sm'>
            ${blog_status}
            </button> 
          </td>
          <td class='reads'>${formatNum(read_count ?? 0)}</td>
          <td class='likes'>${formatNum(like_count ?? 0)}</td>
          <td class='shares'>${formatNum(share_count ?? 0)}</td>
          <td>${created_at}</td>
          <td class='action'>
            <div style="display: flex; gap: 10px;">
              ${
                blog_status === "Active"
                  ? "<button class='btn bg-primary color-white btn-sm btn-action w-150'>Disapprove</button>"
                  : "<button class='btn bg-primary color-white btn-sm btn-action w-150'>Approve</button>"
              }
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
  function countTotal(type = "Pending") {
    const total = $("tbody tr.content-row").length;
    $(".header-count h1 b").text(`${type} Blogs (${formatNum(total)})`);
  }

  // ----- Update UI ----- //
  function updateUI() {
    const total = $("tbody tr.content-row").length;
    if (total === 0) {
      $(".btn-load").hide();
      $("tbody").html(
        `<td colspan="9" class='text-center'>No blog available</td>`,
      );
    }
  }

  // ----- Manage Status ----- //
  async function manageStatus(payload, el) {
    const inputStatus = payload.status;

    const statusMap = {
      Approve: "Active",
      Disapprove: "Pending",
    };

    if (confirm(`Are you sure to ${payload.status.toLowerCase()} blog?`)) {
      manageActionButton(el, `${payload.status === "Approve" ? "Approving..." : "Disapproving..."}`, true);
      payload.status = statusMap[payload.status];

      try {
        const result = await makeRequest(`/blog/status`, "PUT", payload);

        if (
          result.isSuccessful() &&
          result.message === "Status updated successfully"
        ) {
          displayMessage(result.message, "success");

          $("tbody tr").each(function () {
            if ($(this).data("id") === payload.id) {
              $(this)
                .find(".action .btn-action")
                .text(`${inputStatus === "Approve" ? "Disapprove" : "Approve"}`)
                .attr("disabled", false);
              $(this)
                .find(".status")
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

          setTimeout(() => {
            $("tbody tr").each(function () {
              if ($(this).data("id") === payload.id) {
                $(this).fadeOut(200);
                $(this).remove();
              }
            });
            countTotal(`${status}`);
            updateUI();
          }, 1000);
        } else {
          displayMessage(result.message, "info");
          manageActionButton(el, inputStatus, false);
        }
      } catch (response) {
        displayMessage(response.message, "error");
        manageActionButton(el, inputStatus, false);
      }
    }
  }

  // ----- Update Button UI ----- //
  function manageButton(text = "Load More", state = true) {
    $(`.btn-load`).text(text).prop("disabled", state);
  }

  // ----- Manage Action Button UI ----- //
  function manageActionButton(el, text = "Approve", state = true) {
    $(el).text(text).prop("disabled", state);
  }
})(jQuery);
