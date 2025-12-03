# Comprehensive Database Schema for Telemedicine & Medical Booking System

## Overview
This schema supports a complete multi-role telemedicine platform with Doctor, Patient, Pharmacy, and Admin modules. It includes comprehensive support for appointments, teleconsultations, medical records, prescriptions, pharmacy operations, payments, messaging, and audit trails.

---

## 📋 Complete Table List

### Core Authentication & Users
1. `users` - Central authentication table
2. `password_resets` - Password recovery tokens
3. `roles` - System roles definition
4. `user_roles` - Many-to-many user-role assignments
5. `permissions` - System permissions
6. `role_permissions` - Role-permission mapping

### Doctor Module
7. `doctors` - Doctor profiles
8. `specializations` - Medical specialties
9. `doctor_specializations` - Many-to-many doctor-specialization
10. `clinics` - Physical clinic locations
11. `doctor_clinics` - Many-to-many doctor-clinic mapping
12. `doctor_availabilities` - Weekly schedules
13. `doctor_education` - Education credentials
14. `doctor_experience` - Work experience
15. `doctor_ awards` - Awards and certifications
16. `doctor_services` - Services offered with pricing

### Patient Module
17. `patients` - Patient profiles
18. `dependents` - Family members
19. `patient_medical_history` - Chronic conditions, allergies
20. `medical_records` - Lab reports, documents
21. `favourites` - Saved doctors

### Appointments & Consultations
22. `appointments` - Appointment bookings
23. `appointment_services` - Many-to-many appointment-services
24. `prescriptions` - Doctor prescriptions
25. `prescription_items` - Individual medications
26. `consultation_notes` - Doctor's notes during consultation
27. `video_sessions` - Video call metadata
28. `appointment_attachments` - Patient-uploaded files

### Pharmacy Module
29. `pharmacies` - Pharmacy profiles
30. `product_categories` - Drug categories
31. `products` - Inventory items
32. `product_images` - Product photos
33. `suppliers` - Supplier information
34. `purchases` - Stock purchases
35. `purchase_items` - Purchase line items
36. `orders` - Customer orders
37. `order_items` - Order line items
38. `prescription_orders` - Orders linked to prescriptions

### Financial Module
39. `invoices` - Appointment invoices
40. `invoice_items` - Invoice line items
41. `payments` - Payment transactions
42. `doctor_earnings` - Doctor payout records
43. `pharmacy_earnings` - Pharmacy payout records
44. `refunds` - Refund transactions

### Communication & Reviews
45. `chats` - Real-time messages
46. `chat_attachments` - File attachments in chats
47. `reviews` - Doctor reviews
48. `notifications` - System notifications
49. `email_logs` - Email tracking
50. `sms_logs` - SMS tracking

### System & Audit
51. `settings` - System configuration
52. `audit_logs` - Complete audit trail
53. `activity_logs` - User activity tracking
54. `error_logs` - System errors

---

## 📊 Detailed Table Definitions

### 1. USERS & AUTHENTICATION

#### `users`
**Purpose:** Central authentication table for all user types.

| Field | Type | Constraints | Description |
|-------|------|-------------|-------------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | Primary key |
| name | VARCHAR(255) | NOT NULL | Full name |
| email | VARCHAR(255) | NOT NULL, UNIQUE | Email address |
| email_verified_at | TIMESTAMP | NULL | Email verification time |
| password | VARCHAR(255) | NOT NULL | Hashed password |
| phone | VARCHAR(20) | NULL, INDEX | Phone number |
| phone_verified_at | TIMESTAMP | NULL | Phone verification time |
| profile_image | VARCHAR(255) | NULL | Profile photo path |
| status | ENUM('active','inactive','suspended','banned') | DEFAULT 'active' | Account status |
| last_login_at | TIMESTAMP | NULL | Last login timestamp |
| last_login_ip | VARCHAR(45) | NULL | Last login IP address |
| remember_token | VARCHAR(100) | NULL | Remember me token |
| created_at | TIMESTAMP | NULL | Creation timestamp |
| updated_at | TIMESTAMP | NULL | Update timestamp |
| deleted_at | TIMESTAMP | NULL | Soft delete timestamp |

**Indexes:**
- PRIMARY KEY (`id`)
- UNIQUE KEY (`email`)
- INDEX (`phone`)
- INDEX (`status`)

---

#### `roles`
**Purpose:** Define system roles (admin, doctor, patient, pharmacy).

| Field | Type | Constraints | Description |
|-------|------|-------------|-------------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | Primary key |
| name | VARCHAR(50) | NOT NULL, UNIQUE | Role name |
| slug | VARCHAR(50) | NOT NULL, UNIQUE | URL-friendly name |
| description | TEXT | NULL | Role description |
| created_at | TIMESTAMP | NULL | Creation timestamp |
| updated_at | TIMESTAMP | NULL | Update timestamp |

**Predefined Roles:**
- `super_admin` - System administrator
- `doctor` - Medical practitioner
- `patient` - Patient/customer
- `pharmacy` - Pharmacy manager

---

#### `user_roles`
**Purpose:** Many-to-many mapping of users to roles.

| Field | Type | Constraints | Description |
|-------|------|-------------|-------------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | Primary key |
| user_id | BIGINT UNSIGNED | FK -> users.id | User reference |
| role_id | BIGINT UNSIGNED | FK -> roles.id | Role reference |
| created_at | TIMESTAMP | NULL | Assignment timestamp |

**Indexes:**
- PRIMARY KEY (`id`)
- UNIQUE KEY (`user_id`, `role_id`)

---

### 2. DOCTOR MODULE

#### `doctors`
**Purpose:** Extended profile for doctor users.

| Field | Type | Constraints | Description |
|-------|------|-------------|-------------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | Primary key |
| user_id | BIGINT UNSIGNED | FK -> users.id, UNIQUE | User reference |
| specialization_id | BIGINT UNSIGNED | FK -> specializations.id | Primary specialty |
| bio | TEXT | NULL | Biography |
| experience_years | INT | DEFAULT 0 | Years of experience |
| consultation_fee | DECIMAL(10,2) | DEFAULT 0.00 | Clinic consultation fee |
| video_consultation_fee | DECIMAL(10,2) | DEFAULT 0.00 | Video call fee |
| audio_consultation_fee | DECIMAL(10,2) | DEFAULT 0.00 | Audio call fee |
| chat_consultation_fee | DECIMAL(10,2) | DEFAULT 0.00 | Chat consultation fee |
| home_visit_fee | DECIMAL(10,2) | DEFAULT 0.00 | Home visit fee |
| is_available | BOOLEAN | DEFAULT TRUE | Current availability |
| is_verified | BOOLEAN | DEFAULT FALSE | Verification status |
| verification_documents | JSON | NULL | Uploaded documents |
| license_number | VARCHAR(100) | NULL | Medical license number |
| rating_average | DECIMAL(3,2) | DEFAULT 0.00 | Average rating (0-5) |
| total_reviews | INT UNSIGNED | DEFAULT 0 | Total review count |
| total_appointments | INT UNSIGNED | DEFAULT 0 | Total appointments |
| languages | JSON | NULL | Languages spoken |
| created_at | TIMESTAMP | NULL | Creation timestamp |
| updated_at | TIMESTAMP | NULL | Update timestamp |

**Indexes:**
- PRIMARY KEY (`id`)
- UNIQUE KEY (`user_id`)
- INDEX (`specialization_id`)
- INDEX (`is_available`, `is_verified`)

---

#### `specializations`
**Purpose:** Medical specialties (Cardiology, Neurology, etc.).

| Field | Type | Constraints | Description |
|-------|------|-------------|-------------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | Primary key |
| name | VARCHAR(100) | NOT NULL, UNIQUE | Specialty name |
| slug | VARCHAR(100) | NOT NULL, UNIQUE | URL-friendly slug |
| image | VARCHAR(255) | NULL | Icon/image path |
| description | TEXT | NULL | Description |
| is_active | BOOLEAN | DEFAULT TRUE | Active status |
| display_order | INT | DEFAULT 0 | Sort order |
| created_at | TIMESTAMP | NULL | Creation timestamp |
| updated_at | TIMESTAMP | NULL | Update timestamp |

---

#### `clinics`
**Purpose:** Physical clinic locations.

| Field | Type | Constraints | Description |
|-------|------|-------------|-------------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | Primary key |
| name | VARCHAR(255) | NOT NULL | Clinic name |
| address | TEXT | NOT NULL | Full address |
| city | VARCHAR(100) | NULL | City |
| state | VARCHAR(100) | NULL | State/province |
| zip_code | VARCHAR(20) | NULL | Postal code |
| latitude | DECIMAL(10,8) | NULL | GPS latitude |
| longitude | DECIMAL(11,8) | NULL | GPS longitude |
| phone | VARCHAR(20) | NULL | Contact phone |
| email | VARCHAR(255) | NULL | Contact email |
| image | VARCHAR(255) | NULL | Clinic photo |
| is_active | BOOLEAN | DEFAULT TRUE | Active status |
| created_at | TIMESTAMP | NULL | Creation timestamp |
| updated_at | TIMESTAMP | NULL | Update timestamp |

**Indexes:**
- INDEX (`city`)
- INDEX (`is_active`)
- SPATIAL INDEX (`latitude`, `longitude`)

---

#### `doctor_clinics`
**Purpose:** Many-to-many mapping of doctors to clinics.

| Field | Type | Constraints | Description |
|-------|------|-------------|-------------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | Primary key |
| doctor_id | BIGINT UNSIGNED | FK -> doctors.id | Doctor reference |
| clinic_id | BIGINT UNSIGNED | FK -> clinics.id | Clinic reference |
| is_primary | BOOLEAN | DEFAULT FALSE | Primary clinic flag |
| created_at | TIMESTAMP | NULL | Creation timestamp |

---

#### `doctor_availabilities`
**Purpose:** Weekly availability schedule for doctors.

| Field | Type | Constraints | Description |
|-------|------|-------------|-------------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | Primary key |
| doctor_id | BIGINT UNSIGNED | FK -> doctors.id | Doctor reference |
| clinic_id | BIGINT UNSIGNED | FK -> clinics.id, NULL | Clinic (NULL for online) |
| day_of_week | ENUM('Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday') | NOT NULL | Day of week |
| start_time | TIME | NOT NULL | Start time |
| end_time | TIME | NOT NULL | End time |
| slot_duration | INT | DEFAULT 30 | Slot duration (minutes) |
| is_active | BOOLEAN | DEFAULT TRUE | Schedule active |
| created_at | TIMESTAMP | NULL | Creation timestamp |
| updated_at | TIMESTAMP | NULL | Update timestamp |

**Indexes:**
- INDEX (`doctor_id`, `day_of_week`)

---

#### `doctor_services`
**Purpose:** Services offered by doctors with custom pricing.

| Field | Type | Constraints | Description |
|-------|------|-------------|-------------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | Primary key |
| doctor_id | BIGINT UNSIGNED | FK -> doctors.id | Doctor reference |
| name | VARCHAR(255) | NOT NULL | Service name |
| description | TEXT | NULL | Service description |
| duration_minutes | INT | DEFAULT 30 | Duration in minutes |
| price | DECIMAL(10,2) | NOT NULL | Service price |
| is_active | BOOLEAN | DEFAULT TRUE | Active status |
| created_at | TIMESTAMP | NULL | Creation timestamp |
| updated_at | TIMESTAMP | NULL | Update timestamp |

---

### 3. PATIENT MODULE

#### `patients`
**Purpose:** Extended profile for patient users.

| Field | Type | Constraints | Description |
|-------|------|-------------|-------------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | Primary key |
| user_id | BIGINT UNSIGNED | FK -> users.id, UNIQUE | User reference |
| patient_id | VARCHAR(20) | UNIQUE | Display ID (e.g., P0001) |
| date_of_birth | DATE | NULL | Birth date |
| gender | ENUM('male','female','other') | NULL | Gender |
| blood_group | ENUM('A+','A-','B+','B-','AB+','AB-','O+','O-') | NULL | Blood group |
| height | DECIMAL(5,2) | NULL | Height in cm |
| weight | DECIMAL(5,2) | NULL | Weight in kg |
| address | TEXT | NULL | Residential address |
| city | VARCHAR(100) | NULL | City |
| state | VARCHAR(100) | NULL | State |
| zip_code | VARCHAR(20) | NULL | Postal code |
| emergency_contact_name | VARCHAR(255) | NULL | Emergency contact |
| emergency_contact_phone | VARCHAR(20) | NULL | Emergency phone |
| created_at | TIMESTAMP | NULL | Creation timestamp |
| updated_at | TIMESTAMP | NULL | Update timestamp |

**Indexes:**
- UNIQUE KEY (`user_id`)
- UNIQUE KEY (`patient_id`)

---

#### `dependents`
**Purpose:** Family members linked to patient account.

| Field | Type | Constraints | Description |
|-------|------|-------------|-------------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | Primary key |
| patient_id | BIGINT UNSIGNED | FK -> patients.id | Parent patient |
| name | VARCHAR(255) | NOT NULL | Dependent name |
| relationship | VARCHAR(50) | NULL | Relationship type |
| date_of_birth | DATE | NULL | Birth date |
| gender | ENUM('male','female','other') | NULL | Gender |
| blood_group | ENUM('A+','A-','B+','B-','AB+','AB-','O+','O-') | NULL | Blood group |
| profile_image | VARCHAR(255) | NULL | Photo path |
| created_at | TIMESTAMP | NULL | Creation timestamp |
| updated_at | TIMESTAMP | NULL | Update timestamp |

---

#### `patient_medical_history`
**Purpose:** Chronic conditions, allergies, past surgeries.

| Field | Type | Constraints | Description |
|-------|------|-------------|-------------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | Primary key |
| patient_id | BIGINT UNSIGNED | FK -> patients.id | Patient reference |
| type | ENUM('allergy','chronic_condition','surgery','medication','family_history') | NOT NULL | Record type |
| title | VARCHAR(255) | NOT NULL | Condition/allergy name |
| description | TEXT | NULL | Additional details |
| diagnosed_date | DATE | NULL | Diagnosis date |
| created_at | TIMESTAMP | NULL | Creation timestamp |
| updated_at | TIMESTAMP | NULL | Update timestamp |

---

#### `medical_records`
**Purpose:** Uploaded lab reports, X-rays, documents.

| Field | Type | Constraints | Description |
|-------|------|-------------|-------------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | Primary key |
| patient_id | BIGINT UNSIGNED | FK -> patients.id | Patient reference |
| doctor_id | BIGINT UNSIGNED | FK -> doctors.id, NULL | Uploaded by doctor |
| appointment_id | BIGINT UNSIGNED | FK -> appointments.id, NULL | Related appointment |
| title | VARCHAR(255) | NOT NULL | Document title |
| type | VARCHAR(100) | NULL | Report type |
| description | TEXT | NULL | Description |
| file_path | VARCHAR(255) | NOT NULL | File storage path |
| file_type | VARCHAR(50) | NULL | MIME type |
| file_size | INT | NULL | Size in bytes |
| record_date | DATE | NULL | Report date |
| created_at | TIMESTAMP | NULL | Upload timestamp |
| updated_at | TIMESTAMP | NULL | Update timestamp |

---

### 4. APPOINTMENTS & CONSULTATIONS

#### `appointments`
**Purpose:** Core appointment booking records.

| Field | Type | Constraints | Description |
|-------|------|-------------|-------------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | Primary key |
| appointment_number | VARCHAR(20) | UNIQUE | Display ID (e.g., APT0001) |
| doctor_id | BIGINT UNSIGNED | FK -> doctors.id | Doctor reference |
| patient_id | BIGINT UNSIGNED | FK -> patients.id | Patient reference |
| dependent_id | BIGINT UNSIGNED | FK -> dependents.id, NULL | If for dependent |
| clinic_id | BIGINT UNSIGNED | FK -> clinics.id, NULL | Clinic (NULL for virtual) |
| appointment_date | DATE | NOT NULL | Appointment date |
| appointment_time | TIME | NOT NULL | Start time |
| end_time | TIME | NULL | End time |
| type | ENUM('clinic','video','audio','chat','home') | NOT NULL | Consultation type |
| status | ENUM('pending','confirmed','in_progress','completed','cancelled','no_show') | DEFAULT 'pending' | Status |
| amount | DECIMAL(10,2) | NOT NULL | Total amount |
| booking_date | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Booking timestamp |
| reason | TEXT | NULL | Visit reason |
| symptoms | TEXT | NULL | Patient symptoms |
| notes | TEXT | NULL | Additional notes |
| cancelled_by | ENUM('patient','doctor','admin') | NULL | Cancellation actor |
| cancelled_at | TIMESTAMP | NULL | Cancellation time |
| cancellation_reason | TEXT | NULL | Cancellation reason |
| created_at | TIMESTAMP | NULL | Creation timestamp |
| updated_at | TIMESTAMP | NULL | Update timestamp |

**Indexes:**
- UNIQUE KEY (`appointment_number`)
- INDEX (`doctor_id`, `appointment_date`)
- INDEX (`patient_id`, `status`)
- INDEX (`status`, `appointment_date`)

---

#### `appointment_services`
**Purpose:** Many-to-many mapping of appointments to services.

| Field | Type | Constraints | Description |
|-------|------|-------------|-------------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | Primary key |
| appointment_id | BIGINT UNSIGNED | FK -> appointments.id | Appointment reference |
| service_id | BIGINT UNSIGNED | FK -> doctor_services.id | Service reference |
| price | DECIMAL(10,2) | NOT NULL | Service price |
| created_at | TIMESTAMP | NULL | Creation timestamp |

---

#### `prescriptions`
**Purpose:** Doctor-issued prescriptions.

| Field | Type | Constraints | Description |
|-------|------|-------------|-------------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | Primary key |
| prescription_number | VARCHAR(20) | UNIQUE | Display ID |
| appointment_id | BIGINT UNSIGNED | FK -> appointments.id | Related appointment |
| doctor_id | BIGINT UNSIGNED | FK -> doctors.id | Prescribing doctor |
| patient_id | BIGINT UNSIGNED | FK -> patients.id | Patient reference |
| diagnosis | TEXT | NULL | Diagnosis |
| notes | TEXT | NULL | Doctor's notes |
| prescribed_date | DATE | NOT NULL | Issue date |
| valid_until | DATE | NULL | Expiry date |
| created_at | TIMESTAMP | NULL | Creation timestamp |
| updated_at | TIMESTAMP | NULL | Update timestamp |

---

#### `prescription_items`
**Purpose:** Individual medications in a prescription.

| Field | Type | Constraints | Description |
|-------|------|-------------|-------------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | Primary key |
| prescription_id | BIGINT UNSIGNED | FK -> prescriptions.id | Prescription reference |
| drug_name | VARCHAR(255) | NOT NULL | Medicine name |
| dosage | VARCHAR(100) | NULL | Dosage (e.g., 500mg) |
| frequency | VARCHAR(100) | NULL | Frequency (e.g., 1-0-1) |
| duration | VARCHAR(50) | NULL | Duration (e.g., 7 days) |
| quantity | INT | NULL | Total quantity |
| instructions | TEXT | NULL | Special instructions |
| created_at | TIMESTAMP | NULL | Creation timestamp |
| updated_at | TIMESTAMP | NULL | Update timestamp |

---

#### `consultation_notes`
**Purpose:** Doctor's private notes during consultation.

| Field | Type | Constraints | Description |
|-------|------|-------------|-------------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | Primary key |
| appointment_id | BIGINT UNSIGNED | FK -> appointments.id | Appointment reference |
| doctor_id | BIGINT UNSIGNED | FK -> doctors.id | Doctor reference |
| vital_signs | JSON | NULL | BP, temp, pulse, etc. |
| examination_findings | TEXT | NULL | Physical exam notes |
| diagnosis | TEXT | NULL | Diagnosis |
| treatment_plan | TEXT | NULL | Treatment recommendations |
| follow_up_date | DATE | NULL | Next visit date |
| created_at | TIMESTAMP | NULL | Creation timestamp |
| updated_at | TIMESTAMP | NULL | Update timestamp |

---

#### `video_sessions`
**Purpose:** Metadata for video consultations.

| Field | Type | Constraints | Description |
|-------|------|-------------|-------------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | Primary key |
| appointment_id | BIGINT UNSIGNED | FK -> appointments.id | Appointment reference |
| session_id | VARCHAR(255) | NULL | Video platform session ID |
| room_id | VARCHAR(255) | NULL | Video room ID |
| started_at | TIMESTAMP | NULL | Session start time |
| ended_at | TIMESTAMP | NULL | Session end time |
| duration_seconds | INT | NULL | Total duration |
| recording_url | VARCHAR(255) | NULL | Recording path |
| created_at | TIMESTAMP | NULL | Creation timestamp |
| updated_at | TIMESTAMP | NULL | Update timestamp |

---

### 5. PHARMACY MODULE

#### `pharmacies`
**Purpose:** Pharmacy store profiles.

| Field | Type | Constraints | Description |
|-------|------|-------------|-------------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | Primary key |
| user_id | BIGINT UNSIGNED | FK -> users.id, UNIQUE | User reference |
| pharmacy_name | VARCHAR(255) | NOT NULL | Store name |
| license_number | VARCHAR(100) | NULL | Pharmacy license |
| address | TEXT | NOT NULL | Full address |
| city | VARCHAR(100) | NULL | City |
| state | VARCHAR(100) | NULL | State |
| zip_code | VARCHAR(20) | NULL | Postal code |
| phone | VARCHAR(20) | NULL | Contact phone |
| email | VARCHAR(255) | NULL | Contact email |
| opening_hours | TEXT | NULL | Business hours |
| is_verified | BOOLEAN | DEFAULT FALSE | Verification status |
| is_active | BOOLEAN | DEFAULT TRUE | Active status |
| created_at | TIMESTAMP | NULL | Creation timestamp |
| updated_at | TIMESTAMP | NULL | Update timestamp |

---

#### `product_categories`
**Purpose:** Drug/product categories.

| Field | Type | Constraints | Description |
|-------|------|-------------|-------------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | Primary key |
| name | VARCHAR(100) | NOT NULL, UNIQUE | Category name |
| slug | VARCHAR(100) | NOT NULL, UNIQUE | URL-friendly slug |
| image | VARCHAR(255) | NULL | Category icon |
| description | TEXT | NULL | Description |
| parent_id | BIGINT UNSIGNED | FK -> product_categories.id, NULL | Parent category |
| is_active | BOOLEAN | DEFAULT TRUE | Active status |
| created_at | TIMESTAMP | NULL | Creation timestamp |
| updated_at | TIMESTAMP | NULL | Update timestamp |

---

#### `products`
**Purpose:** Pharmacy inventory items.

| Field | Type | Constraints | Description |
|-------|------|-------------|-------------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | Primary key |
| pharmacy_id | BIGINT UNSIGNED | FK -> pharmacies.id | Pharmacy reference |
| category_id | BIGINT UNSIGNED | FK -> product_categories.id | Category reference |
| sku | VARCHAR(50) | UNIQUE | Product SKU |
| name | VARCHAR(255) | NOT NULL | Product name |
| generic_name | VARCHAR(255) | NULL | Generic name |
| manufacturer | VARCHAR(255) | NULL | Manufacturer |
| description | TEXT | NULL | Product description |
| price | DECIMAL(10,2) | NOT NULL | Unit price |
| cost_price | DECIMAL(10,2) | NULL | Cost price |
| quantity | INT | DEFAULT 0 | Stock quantity |
| min_stock_level | INT | DEFAULT 0 | Reorder level |
| discount_percent | INT | DEFAULT 0 | Discount percentage |
| requires_prescription | BOOLEAN | DEFAULT FALSE | Prescription required |
| dosage_form | VARCHAR(100) | NULL | Form (tablet, syrup, etc.) |
| strength | VARCHAR(50) | NULL | Strength (e.g., 500mg) |
| expiry_date | DATE | NULL | Expiration date |
| is_active | BOOLEAN | DEFAULT TRUE | Active status |
| created_at | TIMESTAMP | NULL | Creation timestamp |
| updated_at | TIMESTAMP | NULL | Update timestamp |

**Indexes:**
- UNIQUE KEY (`sku`)
- INDEX (`pharmacy_id`, `quantity`)
- INDEX (`expiry_date`)

---

#### `product_images`
**Purpose:** Product photos.

| Field | Type | Constraints | Description |
|-------|------|-------------|-------------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | Primary key |
| product_id | BIGINT UNSIGNED | FK -> products.id | Product reference |
| image_path | VARCHAR(255) | NOT NULL | Image file path |
| is_primary | BOOLEAN | DEFAULT FALSE | Primary image flag |
| display_order | INT | DEFAULT 0 | Sort order |
| created_at | TIMESTAMP | NULL | Creation timestamp |

---

#### `orders`
**Purpose:** Pharmacy customer orders.

| Field | Type | Constraints | Description |
|-------|------|-------------|-------------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | Primary key |
| order_number | VARCHAR(20) | UNIQUE | Display ID |
| patient_id | BIGINT UNSIGNED | FK -> patients.id | Customer reference |
| pharmacy_id | BIGINT UNSIGNED | FK -> pharmacies.id | Pharmacy reference |
| prescription_id | BIGINT UNSIGNED | FK -> prescriptions.id, NULL | Related prescription |
| subtotal | DECIMAL(10,2) | NOT NULL | Subtotal amount |
| tax_amount | DECIMAL(10,2) | DEFAULT 0.00 | Tax amount |
| delivery_fee | DECIMAL(10,2) | DEFAULT 0.00 | Delivery charge |
| discount_amount | DECIMAL(10,2) | DEFAULT 0.00 | Discount applied |
| total_amount | DECIMAL(10,2) | NOT NULL | Total amount |
| status | ENUM('pending','confirmed','processing','ready','shipped','delivered','cancelled') | DEFAULT 'pending' | Order status |
| payment_status | ENUM('unpaid','paid','refunded') | DEFAULT 'unpaid' | Payment status |
| delivery_type | ENUM('pickup','delivery') | DEFAULT 'delivery' | Delivery method |
| shipping_address | TEXT | NULL | Delivery address |
| notes | TEXT | NULL | Order notes |
| created_at | TIMESTAMP | NULL | Order timestamp |
| updated_at | TIMESTAMP | NULL | Update timestamp |

**Indexes:**
- UNIQUE KEY (`order_number`)
- INDEX (`patient_id`, `status`)
- INDEX (`pharmacy_id`, `status`)

---

#### `order_items`
**Purpose:** Line items in pharmacy orders.

| Field | Type | Constraints | Description |
|-------|------|-------------|-------------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | Primary key |
| order_id | BIGINT UNSIGNED | FK -> orders.id | Order reference |
| product_id | BIGINT UNSIGNED | FK -> products.id | Product reference |
| quantity | INT | NOT NULL | Quantity ordered |
| unit_price | DECIMAL(10,2) | NOT NULL | Price per unit |
| subtotal | DECIMAL(10,2) | NOT NULL | Line item total |
| created_at | TIMESTAMP | NULL | Creation timestamp |

---

### 6. FINANCIAL MODULE

#### `invoices`
**Purpose:** Invoices for appointments.

| Field | Type | Constraints | Description |
|-------|------|-------------|-------------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | Primary key |
| invoice_number | VARCHAR(20) | UNIQUE | Display ID |
| appointment_id | BIGINT UNSIGNED | FK -> appointments.id | Appointment reference |
| doctor_id | BIGINT UNSIGNED | FK -> doctors.id | Doctor reference |
| patient_id | BIGINT UNSIGNED | FK -> patients.id | Patient reference |
| subtotal | DECIMAL(10,2) | NOT NULL | Subtotal amount |
| tax_amount | DECIMAL(10,2) | DEFAULT 0.00 | Tax amount |
| discount_amount | DECIMAL(10,2) | DEFAULT 0.00 | Discount amount |
| total_amount | DECIMAL(10,2) | NOT NULL | Total amount |
| status | ENUM('unpaid','paid','partially_paid','cancelled') | DEFAULT 'unpaid' | Payment status |
| issued_at | DATE | NOT NULL | Issue date |
| due_date | DATE | NULL | Payment due date |
| paid_at | TIMESTAMP | NULL | Payment timestamp |
| created_at | TIMESTAMP | NULL | Creation timestamp |
| updated_at | TIMESTAMP | NULL | Update timestamp |

---

#### `payments`
**Purpose:** Payment transaction records.

| Field | Type | Constraints | Description |
|-------|------|-------------|-------------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | Primary key |
| payment_reference | VARCHAR(50) | UNIQUE | Payment reference |
| invoice_id | BIGINT UNSIGNED | FK -> invoices.id, NULL | Invoice reference |
| order_id | BIGINT UNSIGNED | FK -> orders.id, NULL | Order reference |
| user_id | BIGINT UNSIGNED | FK -> users.id | Payer reference |
| amount | DECIMAL(10,2) | NOT NULL | Payment amount |
| payment_method | ENUM('card','mpesa','paypal','cash','bank_transfer') | NOT NULL | Payment method |
| transaction_id | VARCHAR(255) | NULL | Gateway transaction ID |
| status | ENUM('pending','success','failed','refunded') | DEFAULT 'pending' | Payment status |
| payment_date | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Payment timestamp |
| gateway_response | JSON | NULL | Gateway response data |
| created_at | TIMESTAMP | NULL | Creation timestamp |
| updated_at | TIMESTAMP | NULL | Update timestamp |

**Indexes:**
- UNIQUE KEY (`payment_reference`)
- INDEX (`transaction_id`)
- INDEX (`status`)

---

#### `doctor_earnings`
**Purpose:** Doctor payout tracking.

| Field | Type | Constraints | Description |
|-------|------|-------------|-------------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | Primary key |
| doctor_id | BIGINT UNSIGNED | FK -> doctors.id | Doctor reference |
| appointment_id | BIGINT UNSIGNED | FK -> appointments.id | Appointment reference |
| gross_amount | DECIMAL(10,2) | NOT NULL | Gross earning |
| commission_percent | DECIMAL(5,2) | NOT NULL | Platform commission % |
| commission_amount | DECIMAL(10,2) | NOT NULL | Commission deducted |
| net_amount | DECIMAL(10,2) | NOT NULL | Net payout |
| status | ENUM('pending','paid','on_hold') | DEFAULT 'pending' | Payout status |
| paid_at | TIMESTAMP | NULL | Payout timestamp |
| created_at | TIMESTAMP | NULL | Creation timestamp |
| updated_at | TIMESTAMP | NULL | Update timestamp |

---

### 7. COMMUNICATION MODULE

#### `chats`
**Purpose:** Real-time messaging between users.

| Field | Type | Constraints | Description |
|-------|------|-------------|-------------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | Primary key |
| sender_id | BIGINT UNSIGNED | FK -> users.id | Sender reference |
| receiver_id | BIGINT UNSIGNED | FK -> users.id | Receiver reference |
| appointment_id | BIGINT UNSIGNED | FK -> appointments.id, NULL | Related appointment |
| message | TEXT | NULL | Message text |
| is_read | BOOLEAN | DEFAULT FALSE | Read status |
| read_at | TIMESTAMP | NULL | Read timestamp |
| created_at | TIMESTAMP | NULL | Send timestamp |
| updated_at | TIMESTAMP | NULL | Update timestamp |

**Indexes:**
- INDEX (`sender_id`, `receiver_id`)
- INDEX (`is_read`)

---

#### `reviews`
**Purpose:** Doctor reviews and ratings.

| Field | Type | Constraints | Description |
|-------|------|-------------|-------------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | Primary key |
| doctor_id | BIGINT UNSIGNED | FK -> doctors.id | Doctor reference |
| patient_id | BIGINT UNSIGNED | FK -> patients.id | Patient reference |
| appointment_id | BIGINT UNSIGNED | FK -> appointments.id | Appointment reference |
| rating | TINYINT | NOT NULL | Rating (1-5) |
| comment | TEXT | NULL | Review text |
| is_verified | BOOLEAN | DEFAULT FALSE | Verified review |
| status | ENUM('pending','approved','rejected') | DEFAULT 'pending' | Moderation status |
| created_at | TIMESTAMP | NULL | Review timestamp |
| updated_at | TIMESTAMP | NULL | Update timestamp |

**Indexes:**
- INDEX (`doctor_id`, `status`)
- UNIQUE KEY (`appointment_id`)

---

#### `notifications`
**Purpose:** System notifications to users.

| Field | Type | Constraints | Description |
|-------|------|-------------|-------------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | Primary key |
| user_id | BIGINT UNSIGNED | FK -> users.id | User reference |
| title | VARCHAR(255) | NOT NULL | Notification title |
| message | TEXT | NOT NULL | Notification body |
| type | VARCHAR(50) | NOT NULL | Notification type |
| data | JSON | NULL | Additional data |
| is_read | BOOLEAN | DEFAULT FALSE | Read status |
| read_at | TIMESTAMP | NULL | Read timestamp |
| created_at | TIMESTAMP | NULL | Creation timestamp |

**Indexes:**
- INDEX (`user_id`, `is_read`)
- INDEX (`type`)

---

### 8. AUDIT & SYSTEM

#### `audit_logs`
**Purpose:** Complete audit trail for all system actions.

| Field | Type | Constraints | Description |
|-------|------|-------------|-------------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | Primary key |
| user_id | BIGINT UNSIGNED | FK -> users.id, NULL | User performing action |
| event | VARCHAR(100) | NOT NULL | Event name |
| auditable_type | VARCHAR(100) | NULL | Model class |
| auditable_id | BIGINT UNSIGNED | NULL | Model ID |
| old_values | JSON | NULL | Previous values |
| new_values | JSON | NULL | New values |
| url | VARCHAR(255) | NULL | Request URL |
| ip_address | VARCHAR(45) | NULL | User IP |
| user_agent | TEXT | NULL | Browser user agent |
| created_at | TIMESTAMP | NULL | Event timestamp |

**Indexes:**
- INDEX (`user_id`)
- INDEX (`auditable_type`, `auditable_id`)
- INDEX (`event`)
- INDEX (`created_at`)

---

#### `activity_logs`
**Purpose:** User activity tracking.

| Field | Type | Constraints | Description |
|-------|------|-------------|-------------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | Primary key |
| user_id | BIGINT UNSIGNED | FK -> users.id | User reference |
| description | TEXT | NOT NULL | Activity description |
| properties | JSON | NULL | Activity metadata |
| created_at | TIMESTAMP | NULL | Activity timestamp |

---

#### `settings`
**Purpose:** System configuration key-value store.

| Field | Type | Constraints | Description |
|-------|------|-------------|-------------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | Primary key |
| key | VARCHAR(100) | NOT NULL, UNIQUE | Setting key |
| value | TEXT | NULL | Setting value |
| type | ENUM('string','integer','boolean','json') | DEFAULT 'string' | Value type |
| description | TEXT | NULL | Setting description |
| created_at | TIMESTAMP | NULL | Creation timestamp |
| updated_at | TIMESTAMP | NULL | Update timestamp |

---

## 🔗 Database Relationships

### 1. Users & Roles
- **users** → **user_roles** (1:Many) - A user can have multiple roles
- **roles** → **user_roles** (1:Many) - A role can be assigned to multiple users

### 2. Doctor Relationships
- **users** → **doctors** (1:1) - One user can be one doctor
- **doctors** → **specializations** (Many:1) - Doctor has primary specialty
- **doctors** → **doctor_clinics** (1:Many) - Doctor can work at multiple clinics
- **clinics** → **doctor_clinics** (1:Many) - Clinic can have multiple doctors
- **doctors** → **doctor_availabilities** (1:Many) - Doctor has multiple schedule slots
- **doctors** → **doctor_services** (1:Many) - Doctor offers multiple services

### 3. Patient Relationships
- **users** → **patients** (1:1) - One user can be one patient
- **patients** → **dependents** (1:Many) - Patient can have multiple dependents
- **patients** → **medical_records** (1:Many) - Patient has multiple records
- **patients** → **patient_medical_history** (1:Many) - Patient has medical history entries

### 4. Appointment Relationships
- **doctors** → **appointments** (1:Many) - Doctor has many appointments
- **patients** → **appointments** (1:Many) - Patient has many appointments
- **appointments** → **prescriptions** (1:1) - Appointment may have one prescription
- **prescriptions** → **prescription_items** (1:Many) - Prescription has multiple items
- **appointments** → **consultation_notes** (1:1) - Appointment has consultation notes
- **appointments** → **video_sessions** (1:1) - Appointment may have video session
- **appointments** → **invoices** (1:1) - Appointment generates one invoice

### 5. Pharmacy Relationships
- **users** → **pharmacies** (1:1) - One user can be one pharmacy
- **pharmacies** → **products** (1:Many) - Pharmacy has many products
- **products** → **product_categories** (Many:1) - Product belongs to category
- **products** → **product_images** (1:Many) - Product has multiple images
- **patients** → **orders** (1:Many) - Patient places multiple orders
- **pharmacies** → **orders** (1:Many) - Pharmacy receives multiple orders
- **orders** → **order_items** (1:Many) - Order contains multiple items
- **prescriptions** → **orders** (1:1) - Prescription can generate order

### 6. Financial Relationships
- **appointments** → **invoices** (1:1) - Appointment has one invoice
- **invoices** → **payments** (1:Many) - Invoice can have multiple payments
- **orders** → **payments** (1:Many) - Order can have multiple payments
- **doctors** → **doctor_earnings** (1:Many) - Doctor has multiple earning records

### 7. Communication Relationships
- **users** → **chats** (as sender) (1:Many) - User sends many messages
- **users** → **chats** (as receiver) (1:Many) - User receives many messages
- **doctors** → **reviews** (1:Many) - Doctor receives many reviews
- **patients** → **reviews** (1:Many) - Patient writes many reviews
- **users** → **notifications** (1:Many) - User receives many notifications

### 8. Audit Relationships
- **users** → **audit_logs** (1:Many) - User generates audit entries
- **users** → **activity_logs** (1:Many) - User has activity logs

---

## 📈 Relationship Diagram (Textual)

```
USERS (Central Hub)
├── Has One: DOCTOR
├── Has One: PATIENT  
├── Has One: PHARMACY
├── Has Many: USER_ROLES
├── Has Many: CHATS (as sender)
├── Has Many: CHATS (as receiver)
├── Has Many: NOTIFICATIONS
├── Has Many: AUDIT_LOGS
└── Has Many: ACTIVITY_LOGS

DOCTORS
├── Belongs To: USER
├── Belongs To: SPECIALIZATION (primary)
├── Has Many Through: CLINICS (via doctor_clinics)
├── Has Many: DOCTOR_AVAILABILITIES
├── Has Many: DOCTOR_SERVICES
├── Has Many: APPOINTMENTS
├── Has Many: PRESCRIPTIONS
├── Has Many: REVIEWS
└── Has Many: DOCTOR_EARNINGS

PATIENTS
├── Belongs To: USER
├── Has Many: DEPENDENTS
├── Has Many: APPOINTMENTS
├── Has Many: MEDICAL_RECORDS
├── Has Many: PATIENT_MEDICAL_HISTORY
├── Has Many: PRESCRIPTIONS
├── Has Many: ORDERS
└── Has Many: REVIEWS

APPOINTMENTS
├── Belongs To: DOCTOR
├── Belongs To: PATIENT
├── Belongs To: CLINIC (nullable)
├── Has One: PRESCRIPTION
├── Has One: INVOICE
├── Has One: CONSULTATION_NOTES
├── Has One: VIDEO_SESSION
└── Has Many Through: SERVICES (via appointment_services)

PHARMACIES
├── Belongs To: USER
├── Has Many: PRODUCTS
└── Has Many: ORDERS

PRODUCTS
├── Belongs To: PHARMACY
├── Belongs To: PRODUCT_CATEGORY
└── Has Many: PRODUCT_IMAGES

ORDERS
├── Belongs To: PATIENT
├── Belongs To: PHARMACY
├── Belongs To: PRESCRIPTION (nullable)
├── Has Many: ORDER_ITEMS
└── Has Many: PAYMENTS

PRESCRIPTIONS
├── Belongs To: APPOINTMENT
├── Belongs To: DOCTOR
├── Belongs To: PATIENT
└── Has Many: PRESCRIPTION_ITEMS

INVOICES
├── Belongs To: APPOINTMENT
├── Belongs To: DOCTOR
├── Belongs To: PATIENT
└── Has Many: PAYMENTS
```

---

## ⚙️ Additional Considerations

### 1. User Roles & Permissions
- **Role-Based Access Control (RBAC)**: Implemented via `roles`, `permissions`, and `role_permissions` tables
- **Multiple Roles**: Users can have multiple roles (e.g., a doctor who is also an admin)
- **Dynamic Permissions**: Permissions can be assigned/revoked without code changes

### 2. Audit Logging
- **Complete Audit Trail**: `audit_logs` table tracks all CRUD operations
- **Field-Level Tracking**: Stores old and new values for changed fields
- **User Attribution**: Links each change to the user who made it
- **IP & User Agent**: Tracks where changes originated

### 3. Notifications
- **Multi-Channel**: System designed for email, SMS, and in-app notifications
- **Type-Based**: Categorized notifications (appointment_reminder, payment_success, etc.)
- **Read Tracking**: Tracks when notifications are read
- **Email/SMS Logs**: Separate tables for tracking sent communications

### 4. Payments & Financial
- **Multiple Payment Methods**: Supports cards, M-Pesa, PayPal, cash
- **Transaction Tracking**: Each payment linked to gateway transaction ID
- **Refund Support**: Payment status includes refunded state
- **Doctor Earnings**: Automatic commission calculation and payout tracking
- **Invoice Management**: Complete billing cycle from issuance to payment

### 5. Data Integrity
- **Foreign Key Constraints**: All relationships enforced at database level
- **Soft Deletes**: Important tables use `deleted_at` for data recovery
- **Unique Constraints**: Display IDs (P0001, APT0001) are unique
- **Indexes**: Strategic indexes on frequently queried fields

### 6. Scalability Considerations
- **Indexed Queries**: All foreign keys and status fields indexed
- **JSON Fields**: Used for flexible/evolving data (vital signs, settings)
- **Partitioning Ready**: Date-based tables can be partitioned by month/year
- **Caching Strategy**: Frequently accessed data (doctors, specializations) cacheable

### 7. Security
- **Password Hashing**: User passwords stored with bcrypt/argon2
- **Email/Phone Verification**: Tracks verification status
- **Status Management**: User accounts can be suspended/banned
- **Prescription Verification**: Tracks which products require prescriptions
- **License Verification**: Doctors and pharmacies require license numbers

### 8. Real-Time Features
- **Chat System**: Message table with read receipts
- **Video Sessions**: Metadata for video consultation platforms
- **Availability Tracking**: Real-time doctor availability status

---

## 🚀 Implementation Notes

### Laravel Migration Order
1. Core tables: `users`, `roles`, `permissions`
2. Lookup tables: `specializations`, `product_categories`
3. Profile tables: `doctors`, `patients`, `pharmacies`
4. Transactional tables: `appointments`, `orders`, `prescriptions`
5. Relationship tables: `doctor_clinics`, `appointment_services`
6. Financial tables: `invoices`, `payments`, `doctor_earnings`
7. Communication tables: `chats`, `reviews`, `notifications`
8. Audit tables: `audit_logs`, `activity_logs`

### Recommended Indexes
```sql
-- Performance optimization indexes
CREATE INDEX idx_appointments_doctor_date ON appointments(doctor_id, appointment_date);
CREATE INDEX idx_appointments_status_date ON appointments(status, appointment_date);
CREATE INDEX idx_products_pharmacy_stock ON products(pharmacy_id, quantity);
CREATE INDEX idx_chats_unread ON chats(receiver_id, is_read);
CREATE INDEX idx_payments_status ON payments(status, payment_date);
```

### Sample Enum Values
```php
// Appointment Types
['clinic', 'video', 'audio', 'chat', 'home']

// Appointment Status
['pending', 'confirmed', 'in_progress', 'completed', 'cancelled', 'no_show']

// Payment Methods
['card', 'mpesa', 'paypal', 'cash', 'bank_transfer']

// User Roles
['super_admin', 'doctor', 'patient', 'pharmacy']
```

---

## 📊 Database Statistics (Estimated)

| Category | Tables | Relationships |
|----------|--------|---------------|
| Auth & Users | 6 | 8 |
| Doctor Module | 9 | 12 |
| Patient Module | 5 | 7 |
| Appointments | 6 | 10 |
| Pharmacy | 8 | 9 |
| Financial | 5 | 8 |
| Communication | 6 | 6 |
| Audit & System | 4 | 4 |
| **TOTAL** | **54** | **64** |

---

## ✅ Schema Validation Checklist

- [x] Multi-role authentication (Doctor, Patient, Pharmacy, Admin)
- [x] Doctor profiles with specializations and clinics
- [x] Patient profiles with dependents and medical history
- [x] Appointment booking with multiple consultation types
- [x] Prescription management with items
- [x] Pharmacy inventory with categories
- [x] Order management with fulfillment tracking
- [x] Invoice and payment processing
- [x] Doctor earnings and commission tracking
- [x] Real-time chat system
- [x] Review and rating system
- [x] Notification system
- [x] Complete audit logging
- [x] Activity tracking
- [x] Email/SMS logging
- [x] Video consultation support
- [x] Medical records management
- [x] Multi-payment gateway support
- [x] Data integrity with foreign keys
- [x] Performance optimization with indexes

---

**Schema Version:** 1.0  
**Last Updated:** 2025-11-26  
**Author:** Database Design Team  
**Status:** Ready for Implementation
