# HotelAdmin - Hotel Management System

<p align="center">
  <img src="https://raw.githubusercontent.com/nallyhoo/Hotel-Management-Sys/main/screenshots/dashboard.png" alt="HotelAdmin Dashboard">
</p>

HotelAdmin is a modern, professional Hotel Management System dashboard built with the Laravel framework. It provides a centralized and intuitive interface for managing bookings, staff, and various other hotel operations.

## ✨ Features

This project is packed with features to streamline hotel management:

*   **🎛️ Dashboard**: A data-rich overview of hotel operations, including key metrics and recent activity.
*   **🏨 Booking Management**:
    *   List, search, filter, and paginate all bookings.
    *   Create new bookings with a comprehensive multi-step form.
    *   View detailed information for each booking.
    *   A streamlined process for guest check-in and check-out.
*   **👥 Guest Management**:
    *   A complete guest directory with search and filtering capabilities.
    *   Detailed guest profiles, including their booking history and notes.
*   **👨‍💼 Staff Management**:
    *   Employee directory with roles and contact information.
    *   Onboard new employees with a guided multi-step form.
    *   View detailed staff profiles, shift rosters, and manage payroll.
*   **📦 Inventory & Asset Management**:
    *   An inventory dashboard to monitor stock levels.
    *   Create and manage Purchase Orders (POs).
    *   Track vendors, linen, and all physical hotel assets.
*   **🧹 Operations**:
    *   Manage housekeeping schedules and room statuses.
    *   Generate financial and operational reports.
    *   Get an at-a-glance overview of all room statuses.
*   **🎨 UI/UX**:
    *   A modern, clean, and fully responsive design.
    *   Reusable, component-based architecture (Cards, Buttons, Modals).
    *   **Light and Dark mode** support.

## 🚀 Tech Stack

*   **Backend**: PHP, Laravel
*   **Frontend**: Blade, Tailwind CSS, Alpine.js
*   **Database**: Eloquent ORM (compatible with MySQL, PostgreSQL, etc.)
*   **Build Tool**: Vite

## ⚙️ Getting Started

Follow these steps to get the project up and running on your local machine.

### Prerequisites

*   PHP >= 8.1
*   Composer
*   Node.js & npm
*   A database server (e.g., MySQL, PostgreSQL)

### Installation

1.  **Clone the repository:**
    ```bash
    git clone https://github.com/nallyhoo/Hotel-Management-Sys.git
    cd Hotel-Management-Sys
    ```

2.  **Install dependencies:**
    ```bash
    composer install
    npm install
    ```

3.  **Set up the environment:**
    ```bash
    # Create a copy of the example environment file
    cp .env.example .env

    # Generate a new application key
    php artisan key:generate
    ```

4.  **Configure your database:**
    Open the `.env` file and update the `DB_*` variables with your database credentials.

5.  **Run database migrations and seeders:**
    *Note: Seeders will populate the database with dummy data for demonstration.*
    ```bash
    php artisan migrate --seed
    ```

6.  **Start the development servers:**
    You'll need to run two commands in separate terminal windows.

    ```bash
    # Terminal 1: Start the PHP server
    php artisan serve
    ```

    ```bash
    # Terminal 2: Start the Vite server for frontend assets
    npm run dev
    ```

7.  **Access the application:**
    Open your browser and navigate to `http://127.0.0.1:8000`.

## 📸 Screenshots

Here are a few screenshots showcasing the application's interface.

| Dashboard | Bookings |
| :---: | :---: |
| <img src="https://raw.githubusercontent.com/nallyhoo/Hotel-Management-Sys/main/screenshots/dashboard.png" alt="Dashboard View"> | <img src="https://raw.githubusercontent.com/nallyhoo/Hotel-Management-Sys/main/screenshots/bookings.png" alt="Bookings View"> |

| New Booking | Check-in |
| :---: | :---: |
| <img src="https://raw.githubusercontent.com/nallyhoo/Hotel-Management-Sys/main/screenshots/new-booking.png" alt="New Booking Form"> | <img src="https://raw.githubusercontent.com/nallyhoo/Hotel-Management-Sys/main/screenshots/check-in.png" alt="Check-in Page"> |


## 📄 License

This project is open-source and licensed under the **MIT License**.
