// ----------------------------------------------------
// Import Request Builder
// ----------------------------------------------------
import { makeRequest } from "../core/index.js";
// ----------------------------------------------------
// Import UI Alerts
// ----------------------------------------------------
import { displayMessage } from "../ui/index.js";

// ---------------------------------------------------------------
// Redirect
// ---------------------------------------------------------------
export function redirect(path) {
  window.location.href = path;
}

// ---------------------------------------------------------------
// Logout
// ---------------------------------------------------------------
export async function logout() {
  try {
    // Send request to backend
    const result = await makeRequest(`/user/logout`, "POST", {});

    if (
      result.isSuccessful() &&
      result.message === "Logout successful"
    ) {
      
      displayMessage(result.message, "success");

    } else {
      displayMessage(result.message, "info");
    }

  } catch (response) {
    
    displayMessage(response.message, "warning");
  }
}

// ---------------------------------------------------------------
// Refresh
// ---------------------------------------------------------------
export function refresh() {
  window.location.reload();
}
