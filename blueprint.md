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
*   **Staff Directory Page:**
    *   Created a staff directory page with a table of employees, search, and filtering.
*   **Add Employee Modal:**
    *   Implemented a three-step modal form for adding new employees.
    *   The form is broken down into Personal Information, Professional Details, and Access & Security.
    *   Used Alpine.js for the multi-step functionality.
    *   Created the necessary backend logic (controller, migration, model update) to support this feature.
*   **Staff Profile Page:**
    *   Created a detailed profile page for individual staff members.
    *   The page displays personal and professional information, performance metrics, shifts, and recent activity.

---

## 3. Current Task: Staff Profile Page

**Plan:** Create a new page to display the details of a single staff member.

**Steps:**
1.  **Create Route and Controller Method:**
    *   Add a `/staff/{user}` route to `routes/web.php`.
    *   Create a `show` method in `StaffController` to handle the logic for displaying a user's profile.
2.  **Create Seeder:**
    *   Create a `UserSeeder` to generate a dummy user for development and testing.
3.  **Create Profile View:**
    *   Create a new Blade file: `resources/views/staff/show.blade.php`.
    *   Implement the UI using Tailwind CSS to match the provided design.
4.  **Update Blueprint:**
    *   Update the `blueprint.md` file to reflect the new feature.
