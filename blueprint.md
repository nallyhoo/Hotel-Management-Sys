# Project Blueprint: HotelAdmin

## 1. Overview

**Purpose:** A modern, professional Hotel Management System dashboard.
**Capabilities:** Manage bookings, staff, and hotel operations from a centralized interface.
**Tech Stack:** Laravel, Blade, Tailwind CSS, Alpine.js (for interactivity).

---

## 2. Project Outline

### 2.1. Design & Style

*   **Aesthetics:** Modern, clean, and intuitive UI. Visually balanced layouts with ample spacing.
*   **Color Palette:**
    *   **Primary:** `#f27f0d` (Orange)
    *   **Background (Light):** `#f8f7f5`
    *   **Background (Dark):** `#221910`
    *   **Surface (Light):** `#ffffff`
    *   **Surface (Dark):** `#2d241b`
*   **Typography:**
    *   **Display Font:** 'Manrope', sans-serif.
*   **Iconography:** Material Symbols Outlined.
*   **Effects:**
    *   Soft, deep drop shadows on cards to create a "lifted" look.
    *   Interactive elements have a subtle "glow" effect using the primary color.
    *   Smooth transitions on hover/focus states.

### 2.2. Features Implemented

*   **Initial Project Setup:**
    *   Standard Laravel project structure.
    *   Vite for asset bundling.
*   **Authentication UI:**
    *   Created a visually appealing and user-friendly login page.
*   **Dashboard & Layout:**
    *   Created a main application layout with a sidebar and header.
    *   Implemented a modern, data-rich dashboard UI.
*   **Bookings Page:**
    *   Created a booking list page with search, filtering, and pagination.
*   **Booking Detail Page:**
    *   Created a detailed view for a single booking.

---

## 3. Current Task: Create Booking Detail Page

**Plan:** Create a new page to display the details of a single booking.

**Steps:**
1.  **Create Booking Detail View:**
    *   Create a new Blade file: `resources/views/booking-detail.blade.php`.
    *   This view will extend the main layout and display booking information.
2.  **Create Route:**
    *   Modify `routes/web.php` to add a `/booking-detail` route that displays the new view.
3.  **Inform User:**
    *   Explain the changes and how to access the new booking detail page.
