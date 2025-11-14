<<<<<<< HEAD
# booking-rooms
=======
# Boking Room — Room Booking System

A web application for booking rooms with Admin and User roles. Admins manage rooms, process transactions, view dashboards and statistics, and generate reports with filters and PDF/Excel (CSV fallback). Users make bookings and upload payment proofs.

## Key Features

- Transactions
  - Confirm/Reject payments via flexible modals (`x-confirm-modal` component)
  - Input rejection reason directly in the modal
  - Transaction list, details, and payment proof viewing

- Admin Dashboard & Statistics
  - Summary: total bookings, total users, available rooms, today’s revenue, occupancy rate
  - Daily revenue chart (last 30 days) using Chart.js
  - Monthly revenue chart (last 12 months) using Chart.js
  - Latest transactions table

- Admin Reports
  - Filter by date range and transaction type (`pending|confirmed|rejected|all`)
  - Total revenue (sum of `total_price` for `confirmed` transactions)
  - Export to Excel (CSV) without extra packages
  - Export to PDF (uses DomPDF if installed, otherwise print-friendly HTML fallback)

- Rooms & Facilities
  - CRUD for rooms and facilities (via admin pages)

## Technology

- Laravel (PHP)
- TailwindCSS (via Vite)
- Chart.js (CDN)
- Optional: DomPDF (`barryvdh/laravel-dompdf`) for direct PDF export
- Optional: Laravel Excel (`maatwebsite/excel`) for XLSX export

## Prerequisites

- PHP 8.1+
- Composer
- Node.js 16+ and npm
- Database (MySQL or SQLite configured via `.env`)

## Installation

1. Copy environment file:
>>>>>>> 0d0416d (Initial import: booking room app)
