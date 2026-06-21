// ----------------------------------------------------
// Import Request
// ----------------------------------------------------
import { makeRequest } from "../../../assets/js/core/index.js";
// ----------------------------------------------------
// Import UI Alerts
// ----------------------------------------------------
import { displayMessage } from "../../../assets/js/ui/index.js";

(async function ($) {
  ("use strict");

  // ----- Common Roles ----- //
  const roles = [
    "admin",
    "user",
    "leader",
    "worker",
    "dermatologist",
    "doctor",
    "freelancer",
    "lawyer",
    "therapist",
    "vendor",
  ];

  // ----- Storage Array ----- //
  let mailRecipients = [];

  // ----- Open Modal ----- //
  $(".form-recipient").on("click", function () {
    $(this).blur();
    $(".mail-overlay").removeClass("d-none");
  });

  // ----- Prepend Admin Card ----- //
  $(`.admin-section .user-card`).each(function () {
    const name = $(this).find(".user-card-name").text();
    if (name === $("#admin-name").val()) {
      $(`.admin-section`).prepend($(this));
    }
  });

  // ----- Search Users ----- //
  $(".user-search").each(function () {
    $(this).on("input blur", function () {
      const searchValue = $(this).val().toLowerCase().trim(); 
      const userScroll = $(this).closest(".user-view").find(".user-scroll");

      if (searchValue !== "") {
        userScroll.children(".user-card").each(function () {
          const cardText = $(this)
            .find(".user-card-name")
            .text()
            .toLowerCase()
            .trim();

          if (cardText.includes(searchValue)) {
            $(this).css("display", "flex"); 
          } else {
            $(this).css("display", "none"); 
          }
        });
      } else {
        userScroll.children(".user-card").each(function () {
          $(this).css("display", "flex"); 
        });
      }
    });
  });

  // ----- Show Email Popup ----- //
  $(".user-card").on("click", "img, .user-card-name", function () {
    const emailText = $(this)
      .closest(".user-card")
      .find(".email-address")
      .text();
    $(".email-preview")
      .css({ width: "80%", paddingLeft: "2%" })
      .text(`Email is: ${emailText}`);
    
    setTimeout(function () {
      $(".email-preview").css({ width: "0%", paddingLeft: "0%" }).text(``);
    }, 2500);
  });

  // ----- Smooth Scroll ----- //
  $(document).on("click", ".views", function () {
    const targetItem = $(this).data("target");

    $(this).css({ "border-bottom": "3px solid #181d38" });
    $(".views").not(this).css({ "border-bottom": "none" });

    document.querySelector(`.${targetItem}-section-view`).scrollIntoView({
      behavior: "smooth",
      inline: "nearest",
      block: "center",
    });
  });

  // ----- Preview Mail File ----- //
  $(".form-attachment").on("change", function () {
    previewFile(this);
  });

  // ----- Add & Remove Users Singly ----- //
  $(document).on("change", ".user-card input", function () {
    const parentContainer = $(this).closest(".user-card");
    const id = parentContainer.data("id");
    const member = parentContainer.data("member");
    const email = parentContainer.find(".email-address").text();
    const name = parentContainer.find(".user-card-name").text();
    const section = member.toLowerCase();

    if (this.checked) {
      const receiver = {
        id: id,
        email: email,
        name: name,
        member: member,
      };
      mailRecipients.push(receiver);
    } else {
      $(".send-to-all").prop("checked", false);
      removeRecipient(id);
    }

    updateSub(section);
  });

  // ----- Add Or Remove All Category At Once ----- //
  $(".sub-checkbox").on("change", function () {
    const targetItem = $(this).data("target");

    if (this.checked) {
      removeMultiple(targetItem);
      addMembers(targetItem);
    } else {
      removeMultiple(targetItem);
      uncheckBoxes(targetItem);
    }
  });

  // ----- Add Or Remove Everyone At Once ----- //
  $(".send-to-all").on("change", function () {
    if (this.checked) {
      $(".send-to-all, .sub-checkbox").prop("checked", true);
      
      mailRecipients = [];
      $.each(roles, function (index, value) {
        addMembers(value);
      });
    } else {
      $(".send-to-all, .sub-checkbox").prop("checked", false);
      
      mailRecipients = [];
      $.each(roles, function (index, value) {
        uncheckBoxes(value);
      });
    }
  });

  // ----- Close Modal ----- //
  $(".main-content-close").on("click", function () {
    $(".mail-overlay").addClass("d-none");
  });

  // ----- Send Bulk Mail ----- //
  $(".btn-send").on("click", async function () {
    const sender = "Admin";
    const subject = $(".form-subject").val().trim();
    const message = $(".form-message").val().trim();
    const attachment = $(".form-attachment").val();

    if (!sender || !subject || !message) {
      displayMessage("Fill out all text fields before submitting!");
      $(".btn-send").attr("disabled", false);
      return;
    } else if (mailRecipients.length === 0) {
      $(".mail-overlay").removeClass("d-none");
      return;
    } else {
      if (!attachment || attachment === null) {
        if (confirm("Send without an attachment?")) {
          $(".btn-send").text("Sending...").attr("disabled", true);
          
          try {
            const payload = {
              recipients: mailRecipients,
              subject: subject,
              message: message,
              sender: sender,
            };

            const result = await makeRequest(
              "/mail/send",
              "POST",
              payload,
            );

            if (
              result.status === 200 &&
              result.message === "Message sent successfully"
            ) {
              displayMessage(result.message, "success");
              updateUI();
            } else {
              displayMessage(result.message, "info");
              updateButton();
            }
          } catch (err) {
            displayMessage(`Network error occurred: ${err}`, "error");
            updateButton();
          }
        } else {
          displayMessage("Select a file to continue..");
        }
      } else {
        const request = new FormData();
        request.append("recipients", mailRecipients);
        request.append("sender", sender);
        request.append("subject", subject);
        request.append("message", message);
        request.append(
          "attachment",
          document.querySelector(".form-attachment").files[0],
        );
        $(".btn-send").text("Sending...").attr("disabled", true);

        try {
          const result = await makeRequest(
            "/mail/send",
            "POST",
            request,
          );

          if (
            result.status === 200 &&
            result.message === "Message sent successfully"
          ) {
            displayMessage(result.message, "success");
            updateUI();
          } else {
            displayMessage(result.message, "info");
            updateButton();
          }
        } catch (err) {
          displayMessage(`Network error occurred: ${err}`, "error");
          updateButton();
        }
      }
    }
  });

  // ------------------------------------------------- //
  // --------- HELPER FUNCTIONS DEFINITIONS ---------- //
  // ----------------------------------------------- //
  // ----- Preview Mail File ----- //
  function previewFile(input) {
    if (input.files && input.files[0]) {
      let extension = input.files[0].name.split(".").pop().toLowerCase();

      if (["zip", "jfif"].includes(extension)) {
        displayMessage(
          "Selected file format not supported. Choose a file with either .jpg, .jpeg, .png, .pdf, .docx, .mp4 and .mp3 extension!",
          "info",
        );
        $(".btn-send").attr("disabled", true);
      } else {
        displayMessage("Included attachment is supported", "success");
        $(".btn-send").attr("disabled", false);
      }
    }
  }

  // ----- Update Sub Section ----- //
  function updateSub(section) {
    const parentSection = $(`.${section}-section-view`);
    const subCheckbox = parentSection.find(".user-view-header-icon input");
    const scrollContainer = parentSection.find(".user-scroll");
    const totalCards = scrollContainer.find(".user-card").length;
    const checkedCount = scrollContainer.find("input:checked").length;

    subCheckbox.prop("checked", checkedCount === totalCards ? true : false);
  }

  // ----- Remove Single Recipient ----- //
  function removeRecipient(id) {
    let newArray = mailRecipients.filter((obj) => obj.id !== id);
    mailRecipients = newArray;
  }

  // ----- Remove Multiple Recipients ----- //
  function removeMultiple(view) {
    let idsToRemove = [];

    $(`.${view}-section .user-card`).each(function () {
      const id = $(this).data("id");
      idsToRemove.push(id);
    });
    let newArray = mailRecipients.filter(
      (obj) => !idsToRemove.includes(obj.id),
    );
    mailRecipients = newArray;
  }

  // ----- Mass Add Or Remove Recipients ----- //
  function addMembers(view) {
    removeMultiple(view);
    $(`.${view}-section .user-card`).each(function () {
      const id = $(this).data("id");
      const member = $(this).data("member");
      const email = $(this).find(".email-address").text();
      const name = $(this).find(".user-card-name").text();
      $(this).find(".add-user").prop("checked", true);

      const receiver = {
        id: id,
        email: email,
        name: name,
        member: member,
      };
      mailRecipients.push(receiver);
    });
  }

  // ----- Unchecking All Checkboxes At Once ----- //
  function uncheckBoxes(view) {
    $(`.${view}-section .user-card`).each(function () {
      $(this).find("input").prop("checked", false);
    });
  }

  // ----- Update UI For Successful Message Sending ----- //
  function updateUI() {
    $(".send-to-all, .sub-checkbox").prop("checked", false);
    $.each(roles, function (index, value) {
      uncheckBoxes(value);
    });
    mailRecipients = [];
    $(".form-control").val("");
    $(".btn-send")
      .html("<i class='fas fa-check'></i> Sent")
      .attr("disabled", true);
    setTimeout(() => {
      $(".btn-send")
        .html("<i class='far fa-envelope'></i> Send")
        .attr("disabled", false);
      window.location.reload();
    }, 2000);
  }

  // ----- Update Button For Message Sending Errors ----- //
  function updateButton() {
    $(".btn-send")
      .html("<i class='far fa-envelope'></i> Send")
      .attr("disabled", false);
  }
})(jQuery);
