# Database Schema for Telemedicine System

## Overview
This schema is designed to support a multi-role telemedicine platform (Doctors, Patients, Pharmacy, Admin). It handles authentication, appointments, medical records, pharmacy inventory, and billing.

## 1. Users & Authentication

### `users`
Centralized user table for authentication.
- `id` (BigInt, PK)
- `name` (String)
- `email` (String, Unique)
- `password` (String)
- `role` (Enum: 'patient', 'doctor', 'pharmacy', 'admin')
- `phone` (String, Nullable)
- `profile_image` (String, Nullable)
- `status` (Enum: 'active', 'inactive', 'banned')
- `email_verified_at` (Timestamp, Nullable)
- `remember_token` (String, Nullable)
- `created_at`, `updated_at`

### `password_resets`
- `email` (String, Index)
- `token` (String)
- `created_at`

## 2. Doctor Module

### `doctors`
Extended profile for users with role 'doctor'.
- `id` (BigInt, PK)
- `user_id` (BigInt, FK -> users.id)
- `specialization_id` (BigInt, FK -> specializations.id)
- `bio` (Text, Nullable)
- `experience_years` (Integer)
- `consultation_fee` (Decimal, 10,2)
- `video_consultation_fee` (Decimal, 10,2)
- `is_available` (Boolean, Default: true)
- `created_at`, `updated_at`

### `specializations`
Medical specialties (e.g., Cardiology, Dentistry).
- `id` (BigInt, PK)
- `name` (String)
- `image` (String, Nullable)
- `description` (Text, Nullable)
- `created_at`, `updated_at`

### `clinics`
Physical locations where doctors practice.
- `id` (BigInt, PK)
- `doctor_id` (BigInt, FK -> doctors.id) -- *Owner/Primary doctor of the clinic*
- `name` (String)
- `address` (Text)
- `city` (String)
- `image` (String, Nullable)
- `created_at`, `updated_at`

### `doctor_availabilities`
Weekly schedule for doctors.
- `id` (BigInt, PK)
- `doctor_id` (BigInt, FK -> doctors.id)
- `clinic_id` (BigInt, FK -> clinics.id, Nullable) -- *Null if video consultation*
- `day_of_week` (Enum: 'Monday', 'Tuesday', ..., 'Sunday')
- `start_time` (Time)
- `end_time` (Time)
- `created_at`, `updated_at`

## 3. Patient Module

### `patients`
Extended profile for users with role 'patient'.
- `id` (BigInt, PK)
- `user_id` (BigInt, FK -> users.id)
- `date_of_birth` (Date)
- `gender` (Enum: 'male', 'female', 'other')
- `blood_group` (String, Nullable)
- `address` (Text, Nullable)
- `city` (String, Nullable)
- `state` (String, Nullable)
- `zip_code` (String, Nullable)
- `created_at`, `updated_at`

### `dependents`
Family members linked to a patient account.
- `id` (BigInt, PK)
- `patient_id` (BigInt, FK -> patients.id)
- `name` (String)
- `relationship` (String) -- *e.g., Child, Spouse*
- `date_of_birth` (Date)
- `gender` (Enum)
- `profile_image` (String, Nullable)
- `created_at`, `updated_at`

## 4. Appointments & Telemedicine

### `appointments`
Core booking record.
- `id` (BigInt, PK)
- `doctor_id` (BigInt, FK -> doctors.id)
- `patient_id` (BigInt, FK -> patients.id)
- `clinic_id` (BigInt, FK -> clinics.id, Nullable) -- *Null for virtual*
- `appointment_date` (Date)
- `appointment_time` (Time)
- `type` (Enum: 'clinic', 'video', 'audio', 'chat', 'home')
- `status` (Enum: 'pending', 'confirmed', 'completed', 'cancelled')
- `reason` (Text, Nullable)
- `amount` (Decimal, 10,2)
- `created_at`, `updated_at`

### `medical_records`
Patient history and uploaded reports.
- `id` (BigInt, PK)
- `patient_id` (BigInt, FK -> patients.id)
- `doctor_id` (BigInt, FK -> doctors.id, Nullable) -- *Nullable if uploaded by patient*
- `type` (String) -- *e.g., 'Lab Report', 'Prescription', 'X-Ray'*
- `description` (Text, Nullable)
- `attachment_path` (String)
- `record_date` (Date)
- `created_at`, `updated_at`

### `prescriptions`
- `id` (BigInt, PK)
- `appointment_id` (BigInt, FK -> appointments.id)
- `doctor_id` (BigInt, FK -> doctors.id)
- `patient_id` (BigInt, FK -> patients.id)
- `notes` (Text, Nullable)
- `prescribed_date` (Date)
- `created_at`, `updated_at`

### `prescription_items`
- `id` (BigInt, PK)
- `prescription_id` (BigInt, FK -> prescriptions.id)
- `drug_name` (String)
- `dosage` (String) -- *e.g., '500mg'*
- `frequency` (String) -- *e.g., '1-0-1'*
- `duration` (String) -- *e.g., '5 Days'*
- `instructions` (Text, Nullable) -- *e.g., 'After food'*
- `created_at`, `updated_at`

## 5. Pharmacy Module

### `pharmacies`
Extended profile for users with role 'pharmacy'.
- `id` (BigInt, PK)
- `user_id` (BigInt, FK -> users.id)
- `pharmacy_name` (String)
- `address` (Text)
- `license_number` (String)
- `opening_hours` (String, Nullable)
- `created_at`, `updated_at`

### `product_categories`
- `id` (BigInt, PK)
- `name` (String)
- `image` (String, Nullable)
- `created_at`, `updated_at`

### `products`
Inventory items.
- `id` (BigInt, PK)
- `pharmacy_id` (BigInt, FK -> pharmacies.id)
- `category_id` (BigInt, FK -> product_categories.id)
- `name` (String)
- `description` (Text, Nullable)
- `price` (Decimal, 10,2)
- `quantity` (Integer)
- `discount_percent` (Integer, Default: 0)
- `is_active` (Boolean, Default: true)
- `expiry_date` (Date, Nullable)
- `created_at`, `updated_at`

### `product_images`
- `id` (BigInt, PK)
- `product_id` (BigInt, FK -> products.id)
- `image_path` (String)
- `is_primary` (Boolean, Default: false)
- `created_at`, `updated_at`

### `orders`
Pharmacy orders.
- `id` (BigInt, PK)
- `patient_id` (BigInt, FK -> patients.id)
- `pharmacy_id` (BigInt, FK -> pharmacies.id)
- `total_amount` (Decimal, 10,2)
- `status` (Enum: 'pending', 'processing', 'shipped', 'delivered', 'cancelled')
- `shipping_address` (Text)
- `created_at`, `updated_at`

### `order_items`
- `id` (BigInt, PK)
- `order_id` (BigInt, FK -> orders.id)
- `product_id` (BigInt, FK -> products.id)
- `quantity` (Integer)
- `price` (Decimal, 10,2) -- *Price at time of purchase*
- `created_at`, `updated_at`

## 6. Financials

### `invoices`
Generated after appointments.
- `id` (BigInt, PK)
- `appointment_id` (BigInt, FK -> appointments.id)
- `doctor_id` (BigInt, FK -> doctors.id)
- `patient_id` (BigInt, FK -> patients.id)
- `amount` (Decimal, 10,2)
- `status` (Enum: 'unpaid', 'paid')
- `issued_at` (Date)
- `paid_at` (Timestamp, Nullable)
- `created_at`, `updated_at`

### `payments`
Transaction records.
- `id` (BigInt, PK)
- `invoice_id` (BigInt, FK -> invoices.id, Nullable)
- `order_id` (BigInt, FK -> orders.id, Nullable)
- `user_id` (BigInt, FK -> users.id) -- *Payer*
- `transaction_id` (String) -- *Gateway ID*
- `payment_method` (Enum: 'card', 'mpesa', 'paypal', 'cash')
- `amount` (Decimal, 10,2)
- `status` (Enum: 'pending', 'success', 'failed')
- `created_at`, `updated_at`

## 7. Communication & Misc

### `chats`
Real-time messaging.
- `id` (BigInt, PK)
- `sender_id` (BigInt, FK -> users.id)
- `receiver_id` (BigInt, FK -> users.id)
- `message` (Text, Nullable)
- `attachment_path` (String, Nullable)
- `is_read` (Boolean, Default: false)
- `created_at`, `updated_at`

### `reviews`
Doctor reviews.
- `id` (BigInt, PK)
- `doctor_id` (BigInt, FK -> doctors.id)
- `patient_id` (BigInt, FK -> patients.id)
- `appointment_id` (BigInt, FK -> appointments.id)
- `rating` (Integer) -- *1 to 5*
- `comment` (Text, Nullable)
- `created_at`, `updated_at`

### `notifications`
System notifications.
- `id` (BigInt, PK)
- `user_id` (BigInt, FK -> users.id)
- `title` (String)
- `message` (Text)
- `type` (String) -- *e.g., 'appointment_reminder', 'payment_success'*
- `read_at` (Timestamp, Nullable)
- `created_at`, `updated_at`
