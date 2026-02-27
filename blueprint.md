# Grand Hotel Management System - Blueprint

## Overview
A premium, full-stack Laravel application designed for high-end hotel operations management. The system provides a unified dashboard for tracking bookings, room status, staff rosters, and inventory levels with a focus on luxury aesthetics and intuitive user experience.

## Design & Aesthetics
- **Theme**: Warm, earthy tones (Primary: #f27f0d) with slate/stone dark mode support.
- **Typography**: Manrope (Sans-serif) for a modern, high-end feel.
- **Components**: Custom Blade components for buttons, cards, inputs, and modals with subtle shadows and micro-animations.
- **Identity**: "Grand Hotel" branding with personalized admin profiles.

## Implemented Features

### 1. Dashboard
- **Metrics**: Real-time stats for check-ins, check-outs, occupancy, and revenue.
- **Recent Activity**: Activity log with guest portraits and status tracking.
- **Visual Status**: Circular progress indicators for room availability and cleaning status.

### 2. Room Management
- **Visual Grid**: Interactive room cards showing occupancy, cleaning, and maintenance status.
- **Quick Actions**: Hover-triggered "Check In" flow for available rooms.
- **Capacity Tracking**: Breakdown of room types (Deluxe King, Standard Twin, etc.).

### 3. Staff & Operations
- **Directory**: Full searchable list of employees with department filtering.
- **Roster**: Weekly shift overview with drag-and-drop aesthetics and color-coded shifts (Day, Evening, Night).
- **Profiles**: Detailed staff profiles showing performance metrics, attendance, and recent activity history.
- **Onboarding**: Multi-step employee creation flow with workspace access management.

### 4. Inventory Hub
- **Stock Tracking**: Visual fill levels for categories like Linens, Toiletries, and F&B.
- **Alert System**: Low-stock and Out-of-stock highlights with quick "Order" links to PO creation.

### 5. Guest Management
- **Directory**: Comprehensive guest list with loyalty status (Gold, Platimum, etc.) and stay history.

## Technical Architecture
- **Backend**: Laravel 12 / PHP 8.2
- **Frontend**: Blade Templating, Tailwind CSS, AlpineJS.
- **Database**: Eloquent ORM with dedicated models for Users, Bookings, Rooms, and Inventory.
- **State Management**: AlpineJS for frontend interactivity (modals, dropdowns, steppers).

## Current Task: Link & Dynamic Interactivity Polish
- **Objective**: Fix broken links, standardize branding, and add interactive life to the UI.
- **Steps & Achievements**:
    1. **Route Resolution**: Reordered routes to fix 404 on `/staff/roster`, ensuring the specialized path is matched before generic ID parameters.
    2. **Staff Interactivity**: 
        - Implemented **AlpineJS Search & Department Filtering** in the Staff Directory for real-time results.
        - Added **Tabbed Profiles** (Details, Shifts, Timeline) with smooth transitions on the Staff Profile page.
    3. **Room Overview Enhancement**:
        - Created **View Toggling** (Grid vs List) and **Live Status Filtering** using AlpineJS.
        - Polished room cards with hover-reveal "Check In" actions.
    4. **Link Consistency**: 
        - Connected inventory order alerts to PO creation.
        - Ensured all staff directory entries link to their respective profile pages.
    5. **Branding Alignment**: Standardized "Grand Hotel" terminology and premium earthy aesthetic across all views.
