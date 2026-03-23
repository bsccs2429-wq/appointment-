# Hospital Appointment System Documentation

## Project Overview
This project is a web-based **Hospital Appointment System** built with **Laravel 10+**. It facilitates the interaction between patients, doctors, and administrators, allowing for seamless appointment booking and management.

---

## 1. Getting Started

### Prerequisites
- PHP >= 8.1
- Composer
- MySQL Database
- Node.js & NPM

### Installation
1.  **Clone the repository** (if not already done).
2.  **Install PHP dependencies**:
    ```bash
    composer install
    ```
3.  **Install & compile frontend assets**:
    ```bash
    npm install && npm run build
    ```
4.  **Configure Environment**:
    - Copy `.env.example` to `.env`.
    - Update `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` in `.env`.
5.  **Generate Application Key**:
    ```bash
    php artisan key:generate
    ```
6.  **Run Migrations & Seeders**:
    ```bash
    php artisan migrate --seed
    ```
7.  **Serve the Application**:
    ```bash
    php artisan serve
    ```

---

## 2. User Roles & Features

The system manages three primary user roles, distinguished by the `role` column in the `users` table:

### **Admin**
- **Dashboard**: Overview of system statistics.
- **Manage Departments**: Create, update, and delete hospital departments.
- **Manage Doctors**: Add new doctors, assign them to departments, and manage their profiles.
- **View Appointments**: Oversee all appointments in the system.

### **Doctor**
- **Dashboard**: View upcoming appointments and schedule.
- **Manage Schedule**: Set availability slots for patient bookings.
- **Appointment Actions**: Update appointment status (e.g., Completed, Cancelled).

### **Patient**
- **Dashboard**: View booking history and upcoming appointments.
- **Book Appointment**: Browse doctors by department, view available slots, and book appointments.
- **Profile**: Manage personal details.

---

## 3. Database Schema Overview

### Core Tables

#### `users`
Stores all user accounts (Admin, Doctor, Patient).
- `id`: Primary Key
- `name`, `email`, `password`: Standard credentials
- `role`: Enum/String ('admin', 'doctor', 'patient')
- `phone`, `address`: Contact details

#### `departments`
Medical departments (e.g., Cardiology, Neurology).
- `id`: Primary Key
- `name`: Department Name
- `description`: Details
- `image`: Cover image path

#### `doctors`
Extended profile for users with the 'doctor' role.
- `id`: Primary Key
- `user_id`: FK to `users`
- `department_id`: FK to `departments`
- `specialization`: Specific field of expertise
- `experience_years`: Numeric experience
- `bio`: Biography

#### `schedules`
Doctor availability slots.
- `id`: Primary Key
- `doctor_id`: FK to `doctors`
- `day_of_week`: Day (e.g., 'Monday')
- `start_time`: Shift start
- `end_time`: Shift end

#### `appointments`
Booking records.
- `id`: Primary Key
- `user_id`: FK to `users` (Patient)
- `doctor_id`: FK to `doctors`
- `date`, `time`: Appointment slot
- `status`: 'pending', 'confirmed', 'completed', 'cancelled'
- `notes`: Optional patient usage/reason

---

## 4. Key Routes

### Public
- `/`: Landing page with Departments and top Doctors.
- `/home`: Redirects users based on role.

### Admin (`/admin`)
- `/admin/dashboard`
- `/admin/doctors` (Resource)
- `/admin/departments` (Resource)

### Doctor (`/doctor`)
- `/doctor/dashboard`
- `/doctor/schedules` (Resource)

### Patient (`/patient`)
- `/patient/dashboard`
- `/patient/bookings` (Resource)
- `/patient/get-slots`: AJAX route for fetching doctor availability.
