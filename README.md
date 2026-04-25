# 🚗 DriveNow Vehicle Rental System

A full-stack vehicle rental web application that allows users to browse cars, bikes, and electric vehicles, make bookings, manage reservations, and process returns through a clean PHP-based interface.

---

## 🌍 Project Overview

DriveNow Vehicle Rental System is designed to simplify short-term vehicle rentals. Users can explore multiple vehicle categories, book vehicles with pickup/drop details, cancel bookings, and manage their reservations.

This project demonstrates web development using **PHP**, **HTML**, **CSS**, **JavaScript**, and **MySQL**.

---

## ✨ Features

### 👤 Customer Features
- Browse Cars, Bikes, and EVs
- Book Vehicles Online
- Pickup & Drop Entry
- View My Bookings
- Cancel Booking
- Return Vehicle
- Booking Success Confirmation

### 🛠️ Admin Features
- Manage Booking Records
- Track Vehicle Returns
- Database Driven Storage

### 🎨 UI Features
- Responsive Landing Page
- Clean Vehicle Rental Interface
- Smooth Navigation

---

## 🛠️ Tech Stack

| Frontend | Backend | Database |
|---------|---------|----------|
| HTML5 | PHP | MySQL |
| CSS3 | PHP Forms | phpMyAdmin |
| JavaScript | Server-side Logic | SQL Tables |

---

## 🚀 How It Works

### Browse Vehicles
- Open homepage and view categories
- Cars, Bikes, and EV rental pages available

### Booking
- Select vehicle
- Enter customer details
- Submit booking request

### Manage Bookings
- View current reservations
- Cancel booking
- Return rented vehicle

---

## 🔌 Main Files

| File | Purpose |
|------|---------|
| `index.html` | Homepage |
| `book.php` | Booking page |
| `booking.php` | Save booking |
| `mybookings.php` | View bookings |
| `manage_bookings.php` | Manage reservations |
| `cancel.php` | Cancel booking |
| `return.php` | Return vehicle |
| `db.php` | Database connection |

---

## 📂 Project Structure

The repository is organized to separate core logic, user interfaces, and media assets[cite: 1]:

### 1. Core Logic & Database
* **`db.php`**: Essential database connection strings and configuration[cite: 1].
* **`booking.php`**: Handles server-side logic for processing new vehicle reservations[cite: 1].
* **`success.php`**: Confirmation landing page for completed bookings[cite: 1].

### 2. User Interface (Frontend)
* **`index.html`**: The primary entry point and landing page[cite: 1].
* **`bikes.php`**: Dynamic gallery displaying available motorcycles and scooters[cite: 1].
* **`carss.php`**: Dynamic gallery showcasing available car models[cite: 1].
* **`ecoss.php`**: Dedicated section for electric or eco-friendly vehicle options[cite: 1].

### 3. Management & Returns
* **`mybookings.php`**: Allows users to view their personal rental history[cite: 1].
* **`manage_bookings.php`**: Centralized control for handling active rental data[cite: 1].
* **`cancel.php`**: Interface for users to initiate booking cancellations[cite: 1].
* **`return.php`**: Logic for processing the return of a rented vehicle[cite: 1].

---

## ⚙️ Installation

Follow these steps to set up the project locally using XAMPP:

1. **Move Project**: Place the `rtp3` folder into your `htdocs` directory[cite: 1].
2. **Start Services**: Launch the XAMPP Control Panel and start **Apache** and **MySQL**[cite: 1].
3. **Database Setup**: 
   * Open **phpMyAdmin** via `http://localhost/phpmyadmin/`[cite: 1].
   * Create a new database and import your SQL file[cite: 1].
   * Ensure `db.php` credentials match your local MySQL settings[cite: 1].
4. **Launch**: Access the project in your browser at `http://localhost/rtp3/`[cite: 1].

---

## 📈 Future Enhancements

* **User Authentication**: Implementing secure login and signup systems[cite: 1].
* **Online Payment Integration**: Support for digital transactions[cite: 1].
* **Vehicle Availability Tracking**: Real-time updates on fleet status to prevent overbooking[cite: 1].
* **Admin Dashboard**: A comprehensive interface for fleet and user management[cite: 1].
* **Automated Notifications**: Email alerts for booking and return status[cite: 1].
* **Cloud Deployment**: Scaling the application for hosting on cloud platforms[cite: 1].

---
If you like this project:
⭐ Star this repository
🍴 Fork it
📢 Share it
