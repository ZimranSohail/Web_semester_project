# DineAura Restaurant Web Application

A PHP + MySQL restaurant website with menu browsing, cart, checkout, user accounts, table booking, and customer reviews. The project is built on a Bootstrap-based UI and a modular PHP structure with reusable components and form handlers.

## 📋 Table of Contents

- [Overview](#overview)
- [Features](#features)
- [Database](#database)
- [Project Structure](#project-structure)
- [How It Works](#how-it-works)
- [Installation](#installation)
- [Usage](#usage)
- [Code Architecture & Request Flow](#code-architecture--request-flow)
- [Technologies Used](#technologies-used)
- [Results](#results)
- [Future Improvements](#future-improvements)

## 🎯 Overview

This project delivers a complete restaurant experience:
- Landing page with sections like About, Menu, Specials, Events, Gallery, Chefs, Testimonials, and Contact
- Dynamic menu categories and items pulled from the database
- Shopping cart and checkout flow
- User authentication with optional "remember me"
- Profile management
- Table booking, contact messages, and customer reviews

The codebase is organized around reusable components, centralized database connection logic, and clear request flows that make it easy to extend and maintain.

## ✨ Features

- **Dynamic Menu**: Categories and menu items loaded from MySQL
- **Cart System**: Add, update, and remove menu items
- **Checkout Flow**: Billing details + order summary + order placement
- **User Accounts**: Signup, login, logout, profile update
- **Remember Me Login**: Cookie-based auto-login flow
- **Table Booking**: Reservation form with backend insert
- **Reviews**: Star ratings + review submissions + testimonials display
- **Contact Form**: Stores messages in the database
- **Modular Layout**: `components/` and shared `header.php` and `footer.php`

## 🗃️ Database

This project expects a MySQL database named `semester_project`. The code references the following tables:

- `users`
- `categories`
- `menu_items`
- `cart`
- `orders`
- `order_items`
- `reservations`
- `testimonials`
- `contact_messages`
- `about_section`
- `chefs`
- `events`
- `gallery`
- `specials`

If your schema differs, update queries or adjust the table/column names accordingly.

## 📁 Project Structure

```
Semester_Project/
│
├── assets/                      # CSS, JS, images, vendor libraries
├── components/                  # Section components (About, Menu, Events, etc.)
├── forms/                       # Form handlers (login, signup, booking, reviews)
├── uploads/                     # Uploaded images (reviews, etc.)
│
├── index.php                    # Main landing page
├── category.php                 # Category view for menu items
├── cart.php                     # Shopping cart
├── checkout.php                 # Checkout and billing
├── place_order.php              # Order submission backend
├── login.php                    # Login page
├── signup.php                   # Signup page
├── profile.php                  # User profile page
├── connection.php               # DB connection
├── header.php                   # Shared header and nav
├── footer.php                   # Shared footer
└── README.md                    # Project documentation
```

## 🔧 How It Works

### 1. Data Flow

- Pages load shared UI from `header.php` and `footer.php`
- Dynamic sections in `components/` query the database
- Form actions post to `forms/` scripts that insert or update data

### 2. Cart & Checkout

- `add_to_cart.php` inserts items or increments quantity
- `cart.php` lists items with quantity controls
- `checkout.php` loads user info and cart summary
- `place_order.php` creates an order and clears the cart

### 3. Reviews & Testimonials

- `leave-review.php` collects rating + details
- `forms/submit-review.php` saves the review
- `components/Testimonials.php` shows recent entries

## 🚀 Installation

### Prerequisites

- PHP 8.x
- MySQL or MariaDB
- Local server stack such as XAMPP or WAMP

### Setup

1. Move the project folder to your web server root (e.g., `htdocs`).
2. Create a MySQL database named `semester_project`.
3. Create tables that match the queries used in the code.
4. Update database settings in `connection.php` if needed.
5. Start Apache and MySQL from your local server panel.

## 💻 Usage

1. Open `http://localhost/Semester_Project/index.php` in your browser.
2. Browse menu categories and add items to the cart.
3. Register or log in to proceed to checkout.
4. Place an order and submit a review.

## 🏗️ Code Architecture & Request Flow

### Key Design Principles

- **Separation of concerns**: UI in `components/`, data handling in `forms/`
- **Reusable layout**: shared `header.php` and `footer.php`
- **Single DB entry point**: `connection.php` is included across pages

### Backend Modules

- `connection.php`: database connection and charset setup
- `forms/login_backend.php`: authentication logic
- `forms/signup_backend.php`: account creation
- `place_order.php`: order creation and cart cleanup
- `forms/submit-review.php`: review + rating insert

## 🛠️ Technologies Used

- **PHP**: Server-side scripting
- **MySQL**: Database
- **HTML/CSS**: Structure and styling
- **Bootstrap 5**: UI components and layout
- **JavaScript**: UI interactions and star rating

## 📈 Results

The application provides a complete restaurant ordering experience with:
- Dynamic content from the database
- A functional cart and checkout flow
- User authentication and profile management
- Reviews and testimonials integration

## 🔮 Future Improvements

1. Admin dashboard for managing menu, categories, and orders
2. Payment gateway integration
3. Order status tracking
4. Input validation and stronger server-side sanitization
5. Schema migration scripts or SQL dump for easier setup
6. Email notifications for orders and reservations

