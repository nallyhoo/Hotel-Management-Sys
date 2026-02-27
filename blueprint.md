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
*   **Welcome Page:**
    *   Created a custom, branded welcome page for the application.
    *   Refactored to use the new `button` component.
*   **Authentication UI:**
    *   Created a visually appealing and user-friendly login page.
    *   Refactored to use reusable `card`, `input`, and `button` components.
*   **Dashboard & Layout:**
    *   Created a main application layout with a sidebar and header.
    *   Implemented a modern, data-rich dashboard UI.
    *   Refactored to use reusable `card` component.
    *   Dynamically set the application name and logo.
    *   Replaced hardcoded user profile with generic placeholders.
*   **Bookings Page:**
    *   Created a booking list page with search, filtering, and pagination.
    *   The page now dynamically displays bookings from the database.
    *   Refactored to use reusable `card` and `button` components.
*   **New Booking Page:**
    *   Designed and built the "New Booking" form.
    *   Includes fields for guest information, check-in/check-out dates, and room selection.
    *   Utilizes the `flatpickr` library for date selection.
    *   Implemented form submission handling with a `store` method and route.
    *   Added a success message display upon form submission.
*   **Booking Detail Page:**
    *   Created a detailed view for a single booking.
    *   The page now dynamically displays booking details from the database.
    *   Refactored to use reusable `card` and `button` components.
*   **Check-in Page:**
    *   Created a guest check-in page.
    *   The page now dynamically displays booking details from the database.
    *   Refactored to use reusable `card` and `button` components.
*   **Checkout & Billing Page:**
    *   Created a billing and checkout page.
    *   The page now dynamically displays booking details from the database.
    *   Refactored to use reusable `card` and `button` components.
*   **Guest Directory Page:**
    *   Created a guest directory page with search, filtering, and a table of guests.
    *   Refactored to use reusable `card`, `input`, and `button` components.
*   **Guest Detail Page:**
    *   Created a new page to display detailed information about a specific guest.
    *   The page includes the guest's profile information, key metrics, and a tabbed section for their booking history and notes.
    *   Created the necessary backend logic (controller, route) to support this feature.
*   **Housekeeping Page:**
    *   Created a housekeeping page to manage room cleaning schedules and staff assignments.
    *   Refactored to use reusable `card` and `button` components.
*   **Reports Page:**
    *   Created a financial reports page to track revenue, ADR, and other operational metrics.
    *   Refactored to use reusable `card`, `button`, and `input` components.
*   **Rooms Page:**
    *   Created a room overview page with a grid view of room statuses.
    *   Refactored to use reusable `card` and `button` components.
*   **Staff Directory Page:**
    *   Created a staff directory page with a table of employees, search, and filtering.
    *   Refactored to use reusable `card` and `button` components.
*   **Add Employee Page:**
    *   Created a three-step form for adding new employees.
    *   The form is broken down into Personal Information, Professional Details, and Access & Security.
    *   Used Alpine.js for the multi-step functionality.
    *   Refactored to use reusable `card`, `input`, and `button` components.
    *   Created the necessary backend logic (controller, migration, model update) to support this feature.
*   **Staff Profile Page:**
    *   Created a detailed profile page for individual staff members.
    *   The page displays personal and professional information, performance metrics, shifts, and recent activity.
    *   Refactored to use reusable `card` and `button` components.
*   **Shift Roster Page:**
    *   Created a new page to display the staff shift roster.
    *   The page includes a weekly view of shifts for each staff member.
    *   Refactored to use reusable `card` and `button` components.
*   **Payroll Management Page:**
    *   Created a new page for managing payroll.
    *   The page displays a summary of the current payroll period, a breakdown of employee salaries, and a monthly cost trend chart.
*   **Inventory Management Page:**
    *   Created a new page for managing inventory.
    *   The page displays an overview of stock levels, including total items, low stock items, and out-of-stock items.
    *   It also includes a breakdown of stock by category and a list of recent low stock alerts.
*   **Inventory Submodules:**
    *   **Create Purchase Order Page:**
        *   Created a form to draft new purchase orders.
        *   The form includes sections for vendor information, item details, and additional notes.
        *   It also displays an order summary and an approval workflow.
    *   **Vendors Page:**
        *   Created a page to manage vendors.
        *   The page displays a list of vendors with their details, performance ratings, and status.
        *   It also includes quick stats, tabs, and filters.
    *   **Linen Tracking Page:**
        *   Created a page to track linen inventory.
        *   The page displays an overview of linen stock, including total stock, dirty/pending items, in-cleaning items, and ready/clean items.
        *   It also includes a table to track the status of different linen types.
    *   **Asset Registry Page:**
        *   Created a page to manage and track all physical assets across the property.
        *   The page displays an overview of total assets, assets needing maintenance, furniture count, and inventory value.
        *   It also includes a table to list all assets with their details.
*   **Database:**
    *   Created a `bookings` table with columns for all the fields in the "New Booking" form.
    *   Created a `Booking` model with the corresponding fillable attributes.
*   **Sidebar Navigation:**
    *   Implemented a dropdown menu for the "Staff" module, with links to the Staff Directory and Shift Roster.
    *   Implemented a dropdown menu for the "Inventory" module, with links to the Dashboard, New PO, Vendors, Linen Tracking, and Asset Registry pages.
    *   Added a "New Booking" button to the sidebar.
*   **Reusable UI Components:**
    *   Created a `components` directory for reusable Blade components.
    *   Created a `card` component for wrapping content sections.
    *   Created a `button` component with support for different variants and sizes.
    *   Created an `input` component for consistent text input fields.
    *   Created a `modal` component for displaying modal dialogs.

---

## 3. Current Task: Display Booking Details in Checkout

**Plan:** Display the booking details on the `/bookings/{booking}/checkout` page.

**Steps:**
1.  **Update the `checkout` method:**
    *   Update the `checkout` method in the `BookingController` to fetch the specified booking from the database.
2.  **Update the `checkout` view:**
    *   Update the `resources/views/bookings/checkout.blade.php` file to display the details of the booking.
3.  **Update Blueprint:**
    *   Update the `blueprint.md` file to document the changes to the checkout page.
