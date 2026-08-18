// ----------------------------------------------------
// Import Configs & Request
// ----------------------------------------------------
import { makeRequest } from "./core/index.js";
// ----------------------------------------------------
// Import UI Alerts
// ----------------------------------------------------
import { displayMessage } from "./ui/index.js";
// ----------------------------------------------------
// Import Formatters
// ----------------------------------------------------
import {
  formatNum,
  formatDate
} from "../js/utils/index.js";

(async function ($) {
  ("use strict");

  // ----- Initialize Counter ----- //
  let offset = 1;
  const limit = 20;

  // ----- Get Data From URL ----- //
  const params = new URLSearchParams(window.location.search);
  const status = params.has("status") ? params.get("status") : "Active";

  // ----- Load More Blogs ----- //
  $(".btn-load").on("click", function () {
    manageButton("Processing...", true);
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
        result.data !== null
        && result.data.blogs.length > 0
      ) {
        displayBlogs(result.data.blogs);
      } else {
        displayMessage("No more blogs found", "info");
        $(".btn-load").hide();
      }
    } catch (response) {
      displayMessage(response.message, "warning");
    } finally {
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
        banner,
        title,
        category,
        article,
        read_count,
        created_at,
      } = blog;

      const html = `
        <div class="col-lg-6 col-xl-4 wow fadeInUp" data-wow-delay="0.2s">
          <div class="blog-item">
            <div class="blog-img">
              <img src="${banner}" class="img-fluid rounded-top w-100 blog-main-height" alt="">
              <div class="blog-categiry py-2 px-4">
                <span>${category}</span>
              </div>
            </div>
            <div class="blog-content p-4">
              <div class="blog-comment d-flex justify-content-between mb-3">
                <div class="small"><span class="fa fa-user text-primary"></span> Admin</div>
                <div class="small"><span class="fa fa-calendar text-primary"></span> ${formatDate(created_at)}</div>
                <div class="small"><span class="fa fa-comment-alt text-primary"></span> ${formatNum(read_count ?? 0)} Reads</div>
              </div>
              <a href="read?id=${blog_id}" class="h4 d-inline-block mb-3">${title}</a>
              <br>
              <a href="read?id=${blog_id}" class="btn p-0">Read More  <i class="fa fa-arrow-right"></i></a>
            </div>
          </div>
        </div>
        `;
      
      $(".blog-list").append(html);
    });
  }

  // ----- Manage Button UI ----- //
  function manageButton(text, state) {
    $(".btn-load").text(text).prop("disabled", state);
  }
})(jQuery);
