// ----------------------------------------------------
// Manage Log
// ----------------------------------------------------

export function getID(tag) {
  return localStorage.getItem(tag);
}

export function saveID(tag, value) {
  localStorage.setItem(tag, value);
}

export function clearID(tag) {
  localStorage.removeItem(tag);
}
