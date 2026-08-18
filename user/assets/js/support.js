(async function ($) {
  ("use strict");

  // ----- Basic Setup ----- //
  const actionText = $(this).text().trim();
  const li = $(this).closest("li");
  const text = li.find("h5").text().trim();

  if (actionText === "Call") {
    // The phone number you want to dial
    window.location.href = `tel:${text}`;
  }
  if (actionText === "Mail") {
    // The email address you want to send to
    window.location.href = `mailto:${text}`;
  }
  if (actionText === "Chat") {
    // Open the chat widget
    window.Tawk_API.toggle();
  }
  if (actionText === "Join Now") {
    // Open the telegram group
    window.location.href = `https://t.me/+rFcgbu-zIDpkYjM0`;
  }
})(jQuery);
