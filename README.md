# 🏡 BlueNest – Apartment Booking Platform

**Find Your Perfect Stay in Al Hoceima.**

BlueNest is a web-based apartment booking platform designed to make finding and booking accommodation in Al Hoceima, Morocco, easier, safer, and more transparent.

The platform connects property owners with people looking for accommodation, allowing clients to explore apartments, check availability, compare prices, and manage their reservations online.

---

## 🌊 Project Overview

Finding a suitable apartment in Al Hoceima, especially during the summer season, can be difficult.

People often rely on Facebook groups, WhatsApp, or intermediaries to find accommodation. This can lead to outdated photos, unclear prices, and double bookings.

BlueNest aims to solve these problems by providing a centralized platform where clients can discover apartments and owners can manage their properties and reservations.

---

## 📸 Project Screenshots

### 🏠 Homepage

Explore apartments, discover neighborhoods, and find your perfect stay in Al Hoceima.

<p align="center">
  <img src="docs/screenshots/homepage.png" alt="BlueNest Homepage" width="600" height="350">
</p>

### 📝 Register Page

Create an account and join BlueNest.

<p align="center">
  <img src="docs/screenshots/register.png" alt="BlueNest Register" width="600" height="350">
</p>

### 📅 Owner Reservations

Manage reservations, booking statuses, deposits, and payments.

<p align="center">
  <img src="docs/screenshots/owner-reservations.png" alt="Owner Reservations" width="600" height="350">
</p>

### 🛡️ Admin Neighborhood Management

Add, edit, and manage neighborhoods available on BlueNest.

<p align="center">
  <img src="docs/screenshots/admin-neighborhoods.png" alt="Admin Neighborhoods" width="600" height="350">
</p>

---

## ✨ Main Features

### 🏠 Public Features
- Modern and responsive homepage.
- Explore available apartments.
- Search apartments by neighborhood and dates.
- Discover popular neighborhoods in Al Hoceima.
- View apartment details and photos.
- Explore apartment amenities and prices.

### 👤 Client Features
- Register and log in.
- Manage personal profile.
- Browse and search apartments.
- Make apartment reservations.
- Manage personal bookings.
- Track booking statuses and payments.
- Save favorite apartments.
- Leave reviews after completed stays.

### 🏡 Owner Features
- Dedicated owner dashboard.
- Manage personal apartments (CRUD).
- Upload apartment photos.
- Manage apartment information and amenities.
- Manage booking requests.
- Accept or refuse reservations.
- Record deposits and remaining payments.
- Track reservation and payment information.

### 🛡️ Admin Features
- Dedicated admin dashboard.
- Manage owners.
- Approve or refuse owner accounts.
- Manage neighborhoods.
- Manage amenities.
- Manage and monitor reservations.
- View platform statistics.

---

## 👥 User Roles

BlueNest has three main user roles:

| Role | Description |
|---|---|
| Admin | Manages the platform, owners, neighborhoods, amenities, and reservations. |
| Owner | Manages apartments, booking requests, and payments. |
| Client | Searches for apartments, makes reservations, and manages stays. |

Each role has its own dashboard and permissions.

---

## 🛠️ Technologies Used

**Backend**
- PHP
- Laravel

**Frontend**
- Blade
- HTML5
- CSS3
- Tailwind CSS
- JavaScript

**Database**
- SQLite

**Tools & Packages**
- Composer
- NPM
- Vite
- Spatie Laravel Permission
- Git & GitHub

---

## ⚙️ Installation Guide

Follow these steps to install and run BlueNest locally.

### 1. Clone the repository

```bash
git clone YOUR_GITHUB_REPOSITORY_URL
```

### 2. Navigate to the project folder

```bash
cd BlueNest
```

### 3. Install PHP dependencies

```bash
composer install
```

### 4. Install frontend dependencies

```bash
npm install
```

### 5. Create the environment file

```bash
cp .env.example .env
```

### 6. Generate the application key

```bash
php artisan key:generate
```

### 7. Configure SQLite

BlueNest uses SQLite as its database.

**Windows PowerShell:**

```powershell
New-Item database/database.sqlite -ItemType File
```

**Linux / macOS:**

```bash
touch database/database.sqlite
```

Configure your `.env` file:

```env
DB_CONNECTION=sqlite
```

Make sure the database file exists at:

`database/database.sqlite`

### 8. Run migrations and seeders

```bash
php artisan migrate --seed
```

This command creates the database tables and inserts the initial test data.

### 9. Create the storage symbolic link

```bash
php artisan storage:link
```

### 10. Start the frontend development server

```bash
npm run dev
```

### 11. Start the Laravel server

Open another terminal:

```bash
php artisan serve
```

Open your browser:

**http://127.0.0.1:8000**

---

## 🔑 Test Accounts

Use the following accounts to explore the different roles and dashboards.

| Role | Email | Password |
|---|---|---|
| Admin | admin@bluenest.ma | password |
| Owner | ouarda@example.com | password |
| Client | tst@gmail.com | password |

**Note:** All test accounts use the same password: `password`.

---

## 🎨 Design & User Experience

BlueNest features a clean and modern interface designed to provide a simple and comfortable booking experience.

- Blue as the primary brand color.
- Clean layouts and organized content.
- Responsive design.
- Easy navigation.
- Clear booking and payment information.
- Dedicated dashboards for each role.

---

## 📍 Project Location

**Al Hoceima, Morocco 🇲🇦**

BlueNest focuses on making accommodation booking easier for visitors, families, and residents looking for apartments in Al Hoceima.

---

## 👩‍💻 Project Information

| Detail | Information |
|---|---|
| Project Name | BlueNest |
| Project Type | Apartment Booking Platform |
| Framework | Laravel |
| Database | SQLite |
| Training Center | MolenGeek Al Hoceima |
| Year | 2026 |

---

## 📄 License

This project was developed as part of the Laravel Final Project at MolenGeek Al Hoceima.

© 2026 BlueNest. All rights reserved.