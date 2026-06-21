// -------------------------------------------------
// Base Urls
// -------------------------------------------------
export const baseUrl =
  window.location.hostname === "localhost"
    ? "http://localhost/projects/showcase/jobspot"
    : "";

// -------------------------------------------------
// API Urls
// -------------------------------------------------
export const apiUrl =
  window.location.hostname === "localhost"
    ? "http://localhost/projects/showcase/jobspot/api"
    : "";

// -------------------------------------------------
// All Supported Countries
// -------------------------------------------------
export const supportedCountries = [
  "Benin",
  "Botswana",
  "Burkina Faso",
  "Burundi",
  "Cameroon",
  "Chad",
  "China",
  "Congo",
  "Congo (DRC)",
  "Ethiopia",
  "Ghana",
  "Guinea",
  "Guinea-Bissau",
  "India",
  "Ivory Coast",
  "Kenya",
  "Liberia",
  "Madagascar",
  "Malawi",
  "Mali",
  "Mozambique",
  "Niger",
  "Nigeria",
  "Philippines",
  "Rwanda",
  "Senegal",
  "Seychelles",
  "Sierra Leone",
  "Somalia",
  "South Africa",
  "South Sudan",
  "Swaziland",
  "Tanzania",
  "Togo",
  "Turkey",
  "Uganda",
  "Zambia",
  "Zimbabwe",
];

// -------------------------------
// Supported African Countries
// -------------------------------
export const francophoneCountries = [
  "Cameroon", // Central Africa
  "Central African Republic",
  "Chad",
  "Republic of the Congo",
  "Democratic Republic of the Congo",
  "Gabon",
  "Equatorial Guinea",
  "Benin", // West Africa
  "Burkina Faso",
  "Ivory Coast",
  "Guinea",
  "Mali",
  "Niger",
  "Senegal",
  "Togo",
];

// -------------------------------
// European Zone Countries
// -------------------------------
export const eurozoneCountries = [
  "Austria",
  "Belgium",
  "Croatia",
  "Cyprus",
  "Estonia",
  "Finland",
  "France",
  "Germany",
  "Greece",
  "Ireland",
  "Italy",
  "Latvia",
  "Lithuania",
  "Luxembourg",
  "Malta",
  "Netherlands",
  "Portugal",
  "Slovakia",
  "Slovenia",
  "Spain",
  "Andorra",
  "Kosovo",
  "Monaco",
  "Montenegro",
  "San Marino",
  "Vatican City",
];

// -------------------------------
// Fixed Registration Amount
// -------------------------------
export const FIXED_AMOUNT = 10000;

// -------------------------------
// Base Currency
// -------------------------------
export const BASE_CURRENCY = "NGN";

// -------------------------------
// Flutterwave Public Key
// -------------------------------
export const FLW_PUBLIC_KEY = "";

// -------------------------------
// Maximum Login Trials
// -------------------------------
export const MAX_TRIALS = 5;

// -------------------------------
// Cloudinry Name
// -------------------------------
export const CLOUDINARY_NAME = "dxlwyzwa0";

// ---------------------------------
// Upload Size Limit For Images
// -------------------------------
export const MAX_IMAGE_SIZE_MB = 5;

// -------------------------------
//  Upload Size Limit For Videos
// ------------------------------
export const MAX_VIDEO_SIZE_MB = 50;

// -----------------------------------
//  Upload Size Limit For Documents
// ---------------------------------
export const MAX_DOCUMENT_SIZE_MB = 5;

// ----------------------------------------------------------------
//  Supported Image Extensions
// ----------------------------------------------------------------
export const SUPPORTED_IMAGE_EXTENSTIONS = ["jpg", "jpeg", "png"];

// ----------------------------------------------------------------------
//   Supported Video Extensions
// ----------------------------------------------------------------------
export const SUPPORTED_VIDEO_EXTENSTIONS = ["mp4", "mov", "avi", "mkv"];

// ------------------------------------------------------------------------------------
//   Supported Document Extensions
// ------------------------------------------------------------------------------------
export const SUPPORTED_DOCUMENT_EXTENSTIONS = [
  "jpg",
  "jpeg",
  "png",
  "pdf",
  "docx",
];

// -----------------------------------------------------------------------------
//   Supported Image Mime Types
// -----------------------------------------------------------------------------
export const SUPPORTED_IMAGE_MIMES = ["image/jpeg", "image/png", "image/jpg"];

// -----------------------------------
//   Supported Video Mime Types
// ---------------------------------
export const SUPPORTED_VIDEO_MIMES = [
  "video/mp4",
  "video/quicktime", // mov
  "video/x-msvideo", // avi
  "video/x-matroska", // mkv
];

// -----------------------------------
//   Supported Document Mime Types
// ---------------------------------
export const SUPPORTED_DOCUMENT_MIMES = [
  "application/pdf",
  "application/vnd.openxmlformats-officedocument.wordprocessingml.document", // docx
];

// -------------------------------
// Firebase Configurations
// -------------------------------
export const firebaseConfig = {
  apiKey: "AIzaSyCPQilXyd7It45xiyFn0BEKNTHK3MLPQ64",
  authDomain: "showcase-9c23f.firebaseapp.com",
  projectId: "showcase-9c23f",
  storageBucket: "showcase-9c23f.firebasestorage.app",
  messagingSenderId: "373205600166",
  appId: "1:373205600166:web:6217e083c435f7c589f167",
  measurementId: "G-13C4D378MD",
  vapidKey:
    "BAFCoNUBjb3R8bERhPyGYs5smXZG74nsKYpJWnctCgufhCB8pTZZBki79q5UiQVVt2xHV7P5v3Szzaz9Ls8wik8",
};

