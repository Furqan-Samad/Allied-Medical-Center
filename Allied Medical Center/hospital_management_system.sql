-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 11, 2026 at 02:22 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `hospital_management_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `admissions`
--

CREATE TABLE `admissions` (
  `admission_id` int(11) NOT NULL,
  `admission_number` varchar(20) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `bed_id` int(11) NOT NULL,
  `admission_date` datetime NOT NULL,
  `discharge_date` datetime DEFAULT NULL,
  `admission_type` enum('Emergency','Scheduled','Walk-in') NOT NULL,
  `diagnosis` text DEFAULT NULL,
  `status` enum('Active','Discharged','Transferred') DEFAULT 'Active',
  `notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ambulances`
--

CREATE TABLE `ambulances` (
  `ambulance_id` int(11) NOT NULL,
  `vehicle_number` varchar(20) NOT NULL,
  `driver_name` varchar(100) DEFAULT NULL,
  `driver_phone` varchar(20) DEFAULT NULL,
  `is_available` tinyint(1) DEFAULT 1,
  `location` varchar(200) DEFAULT NULL,
  `last_maintenance` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `appointment_id` int(11) NOT NULL,
  `appointment_number` varchar(20) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `appointment_date` date NOT NULL,
  `appointment_time` time NOT NULL,
  `status` enum('Scheduled','Completed','Cancelled','No-Show') DEFAULT 'Scheduled',
  `symptoms` text DEFAULT NULL,
  `diagnosis` text DEFAULT NULL,
  `prescription` text DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `token_number` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`appointment_id`, `appointment_number`, `patient_id`, `doctor_id`, `appointment_date`, `appointment_time`, `status`, `symptoms`, `diagnosis`, `prescription`, `notes`, `token_number`, `created_at`, `updated_at`) VALUES
(1, 'APT20260509915', 2, 2, '2026-05-23', '11:00:00', 'Scheduled', '', NULL, NULL, '', 1, '2026-05-09 07:13:39', '2026-05-09 07:13:39'),
(2, 'APT20260509745', 2, 2, '2026-05-13', '10:00:00', 'Scheduled', 'none', NULL, NULL, 'none', NULL, '2026-05-09 07:54:09', '2026-05-09 07:54:09'),
(3, 'APT20260509729', 1, 1, '2026-05-09', '10:00:00', 'Scheduled', NULL, NULL, NULL, NULL, NULL, '2026-05-09 08:50:19', '2026-05-09 08:50:19');

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `log_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `entity_type` varchar(50) DEFAULT NULL,
  `entity_id` int(11) DEFAULT NULL,
  `old_value` text DEFAULT NULL,
  `new_value` text DEFAULT NULL,
  `ip_address` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `audit_logs`
--

INSERT INTO `audit_logs` (`log_id`, `user_id`, `action`, `entity_type`, `entity_id`, `old_value`, `new_value`, `ip_address`, `created_at`) VALUES
(1, 1, 'User logged out', 'Authentication', NULL, NULL, NULL, '::1', '2026-05-08 19:17:03'),
(2, 1, 'User logged out', 'Authentication', NULL, NULL, NULL, '::1', '2026-05-08 23:09:33'),
(3, 1, 'Added new patient', 'Patient', 0, NULL, NULL, '::1', '2026-05-09 07:12:42'),
(4, 1, 'Booked appointment', 'Appointment', 1, NULL, NULL, '::1', '2026-05-09 07:13:39'),
(5, 1, 'User logged out', 'Authentication', NULL, NULL, NULL, '::1', '2026-05-09 09:56:37'),
(6, 1, 'User logged out', 'Authentication', NULL, NULL, NULL, '::1', '2026-05-09 09:58:12'),
(7, 2, 'User logged out', 'Authentication', NULL, NULL, NULL, '::1', '2026-05-09 10:14:03'),
(8, 19, 'User logged out', 'Authentication', NULL, NULL, NULL, '::1', '2026-05-09 10:18:52'),
(9, 19, 'User logged out', 'Authentication', NULL, NULL, NULL, '::1', '2026-05-09 10:19:04'),
(10, 20, 'User logged out', 'Authentication', NULL, NULL, NULL, '::1', '2026-05-09 10:21:44'),
(11, 18, 'User logged out', 'Authentication', NULL, NULL, NULL, '::1', '2026-05-09 10:36:51'),
(12, 17, 'User logged out', 'Authentication', NULL, NULL, NULL, '::1', '2026-05-09 10:37:36'),
(13, 18, 'User logged out', 'Authentication', NULL, NULL, NULL, '::1', '2026-05-09 10:37:51'),
(14, 18, 'User logged out', 'Authentication', NULL, NULL, NULL, '::1', '2026-05-09 10:38:22'),
(15, 1, 'User logged out', 'Authentication', NULL, NULL, NULL, '::1', '2026-05-09 10:39:25'),
(16, 1, 'User logged out', 'Authentication', NULL, NULL, NULL, '::1', '2026-05-09 10:44:19'),
(17, 1, 'User logged out', 'Authentication', NULL, NULL, NULL, '::1', '2026-05-09 10:46:56'),
(18, 1, 'User logged out', 'Authentication', NULL, NULL, NULL, '::1', '2026-05-09 10:55:46'),
(19, 2, 'User logged out', 'Authentication', NULL, NULL, NULL, '::1', '2026-05-09 10:56:31'),
(20, 18, 'User logged out', 'Authentication', NULL, NULL, NULL, '::1', '2026-05-09 10:58:26'),
(21, 20, 'User logged out', 'Authentication', NULL, NULL, NULL, '::1', '2026-05-09 11:24:08'),
(22, 7, 'User logged out', 'Authentication', NULL, NULL, NULL, '::1', '2026-05-09 11:30:34'),
(23, 1, 'Added new laboratory test', 'LaboratoryTest', 3, NULL, NULL, '::1', '2026-05-09 12:21:52');

-- --------------------------------------------------------

--
-- Table structure for table `beds`
--

CREATE TABLE `beds` (
  `bed_id` int(11) NOT NULL,
  `bed_number` varchar(20) NOT NULL,
  `room_id` int(11) NOT NULL,
  `bed_type` enum('General','ICU','Ward') NOT NULL,
  `is_occupied` tinyint(1) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `beds`
--

INSERT INTO `beds` (`bed_id`, `bed_number`, `room_id`, `bed_type`, `is_occupied`, `is_active`) VALUES
(1, 'B101-1', 1, 'General', 0, 1),
(2, 'B102-1', 2, 'General', 0, 1),
(3, 'ICU01-1', 3, 'ICU', 0, 1),
(4, 'b105', 2, 'Ward', 0, 1);

-- --------------------------------------------------------

--
-- Table structure for table `bills`
--

CREATE TABLE `bills` (
  `bill_id` int(11) NOT NULL,
  `bill_number` varchar(20) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `admission_id` int(11) DEFAULT NULL,
  `bill_date` date NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `tax_amount` decimal(10,2) NOT NULL,
  `discount_amount` decimal(10,2) DEFAULT 0.00,
  `total_amount` decimal(10,2) NOT NULL,
  `payment_status` enum('Pending','Partial','Paid') DEFAULT 'Pending',
  `payment_method` varchar(50) DEFAULT NULL,
  `payment_date` datetime DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bills`
--

INSERT INTO `bills` (`bill_id`, `bill_number`, `patient_id`, `admission_id`, `bill_date`, `subtotal`, `tax_amount`, `discount_amount`, `total_amount`, `payment_status`, `payment_method`, `payment_date`, `notes`, `created_by`) VALUES
(1, 'BIL0001', 1, NULL, '2026-05-08', 0.00, 0.00, 768.00, -768.00, 'Pending', NULL, NULL, NULL, 1);

-- --------------------------------------------------------

--
-- Table structure for table `bill_items`
--

CREATE TABLE `bill_items` (
  `bill_item_id` int(11) NOT NULL,
  `bill_id` int(11) NOT NULL,
  `item_description` varchar(200) NOT NULL,
  `quantity` int(11) NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `item_type` varchar(50) DEFAULT 'Other'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `blood_bank`
--

CREATE TABLE `blood_bank` (
  `blood_id` int(11) NOT NULL,
  `blood_group` enum('A+','A-','B+','B-','O+','O-','AB+','AB-') NOT NULL,
  `quantity_units` int(11) DEFAULT 0,
  `expiry_date` date DEFAULT NULL,
  `donation_date` date DEFAULT NULL,
  `donor_name` varchar(100) DEFAULT NULL,
  `donor_phone` varchar(20) DEFAULT NULL,
  `status` enum('Available','Expired','Used') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `dept_id` int(11) NOT NULL,
  `dept_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `location` varchar(200) DEFAULT NULL,
  `contact_phone` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`dept_id`, `dept_name`, `description`, `location`, `contact_phone`, `created_at`) VALUES
(1, 'Cardiology', 'Heart specialist department', 'Floor 2', NULL, '2026-05-08 19:09:05'),
(2, 'Neurology', 'Brain and nervous system', 'Floor 3', NULL, '2026-05-08 19:09:05'),
(3, 'Pediatrics', 'Child healthcare', 'Floor 1', NULL, '2026-05-08 19:09:05'),
(4, 'Orthopedics', 'Bone and joint specialist', 'Floor 2', NULL, '2026-05-08 19:09:05');

-- --------------------------------------------------------

--
-- Table structure for table `doctors`
--

CREATE TABLE `doctors` (
  `doctor_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `doctor_number` varchar(20) NOT NULL,
  `specialization` varchar(100) DEFAULT NULL,
  `qualification` varchar(200) DEFAULT NULL,
  `experience_years` int(11) DEFAULT 0,
  `consultation_fee` decimal(10,2) DEFAULT NULL,
  `dept_id` int(11) DEFAULT NULL,
  `available_days` varchar(100) DEFAULT NULL,
  `available_time` varchar(100) DEFAULT NULL,
  `is_available` tinyint(1) DEFAULT 1,
  `joining_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctors`
--

INSERT INTO `doctors` (`doctor_id`, `user_id`, `doctor_number`, `specialization`, `qualification`, `experience_years`, `consultation_fee`, `dept_id`, `available_days`, `available_time`, `is_available`, `joining_date`) VALUES
(1, 2, 'DOC001', 'Cardiologist', 'MD, Cardiology', 10, 500.00, 1, NULL, NULL, 1, '2020-01-15'),
(2, 4, 'DOC2026002', 'oncologist', 'MBBS FCPS', 6, 1500.00, NULL, NULL, NULL, 1, '2026-05-09'),
(4, 11, 'TEST20260509904', 'Test Specialization', 'Test Qualification', 0, 100.00, NULL, NULL, NULL, 1, '2026-05-09'),
(5, 13, 'DOC2026005', 'dermatologist', 'MBBS FCPS', 8, 1900.00, 4, NULL, NULL, 1, '2026-05-09'),
(6, 15, 'DOC20260509722', 'skins', 'MD', 2, 3333.00, 1, NULL, NULL, 1, '2026-05-09'),
(7, 16, 'DOC2026007', 'skins', 'mbbs', 9, 1100.00, 2, NULL, NULL, 1, '2026-05-09'),
(8, 17, 'DOC202605095892', 'cardiologist', 'mbbs', 3, 1000.00, NULL, NULL, NULL, 1, '2026-05-09');

-- --------------------------------------------------------

--
-- Table structure for table `emergency_calls`
--

CREATE TABLE `emergency_calls` (
  `call_id` int(11) NOT NULL,
  `patient_id` int(11) DEFAULT NULL,
  `call_time` datetime DEFAULT current_timestamp(),
  `ambulance_id` int(11) DEFAULT NULL,
  `pickup_location` text DEFAULT NULL,
  `destination` text DEFAULT NULL,
  `status` enum('Dispatched','En Route','Arrived','Completed') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `insurance_companies`
--

CREATE TABLE `insurance_companies` (
  `insurance_id` int(11) NOT NULL,
  `company_name` varchar(100) NOT NULL,
  `policy_number` varchar(50) DEFAULT NULL,
  `coverage_percent` decimal(5,2) DEFAULT NULL,
  `contact_phone` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `laboratory_tests`
--

CREATE TABLE `laboratory_tests` (
  `test_id` int(11) NOT NULL,
  `test_number` varchar(20) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `test_name` varchar(100) NOT NULL,
  `test_type` varchar(50) DEFAULT NULL,
  `test_date` date NOT NULL,
  `result_date` date DEFAULT NULL,
  `result` text DEFAULT NULL,
  `normal_range` varchar(100) DEFAULT NULL,
  `findings` text DEFAULT NULL,
  `status` enum('Requested','In Progress','Completed','Cancelled') DEFAULT 'Requested',
  `fee` decimal(10,2) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `laboratory_tests`
--

INSERT INTO `laboratory_tests` (`test_id`, `test_number`, `patient_id`, `doctor_id`, `test_name`, `test_type`, `test_date`, `result_date`, `result`, `normal_range`, `findings`, `status`, `fee`, `notes`, `created_at`) VALUES
(1, 'LAB001', 1, 1, 'Complete Blood Count', NULL, '2026-05-09', NULL, NULL, NULL, NULL, 'Requested', 50.00, NULL, '2026-05-08 20:05:03'),
(2, 'LAB20260508176', 1, 1, 'blood sugar', 'Biochemistry', '2026-05-08', '2026-05-09', '{\"Result\":\"\"}', NULL, '', 'Completed', 9000.00, NULL, '2026-05-08 20:05:53'),
(3, 'LAB20260509456', 6, 5, 'Urine Analysis', NULL, '2026-05-09', NULL, NULL, NULL, NULL, 'Requested', 800.00, '', '2026-05-09 12:21:52');

-- --------------------------------------------------------

--
-- Table structure for table `medicines`
--

CREATE TABLE `medicines` (
  `medicine_id` int(11) NOT NULL,
  `medicine_code` varchar(50) NOT NULL,
  `medicine_name` varchar(100) NOT NULL,
  `generic_name` varchar(100) DEFAULT NULL,
  `category` varchar(50) DEFAULT NULL,
  `manufacturer` varchar(100) DEFAULT NULL,
  `unit` varchar(20) DEFAULT NULL,
  `purchase_price` decimal(10,2) DEFAULT NULL,
  `selling_price` decimal(10,2) DEFAULT NULL,
  `current_stock` int(11) DEFAULT 0,
  `reorder_level` int(11) DEFAULT 0,
  `expiry_date` date DEFAULT NULL,
  `requires_prescription` tinyint(1) DEFAULT 1,
  `is_active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `medicines`
--

INSERT INTO `medicines` (`medicine_id`, `medicine_code`, `medicine_name`, `generic_name`, `category`, `manufacturer`, `unit`, `purchase_price`, `selling_price`, `current_stock`, `reorder_level`, `expiry_date`, `requires_prescription`, `is_active`) VALUES
(1, 'MD00001', 'Panadol 500mg', 'Paracetamol', 'Tablet', 'GSK', '5 mg', 2.00, 5.00, 40, 10, '2026-05-27', 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `patients`
--

CREATE TABLE `patients` (
  `patient_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `patient_number` varchar(20) NOT NULL,
  `date_of_birth` date DEFAULT NULL,
  `gender` enum('Male','Female','Other') DEFAULT NULL,
  `blood_group` varchar(5) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `emergency_contact_name` varchar(100) DEFAULT NULL,
  `emergency_contact_phone` varchar(20) DEFAULT NULL,
  `medical_history` text DEFAULT NULL,
  `allergies` text DEFAULT NULL,
  `insurance_provider` varchar(100) DEFAULT NULL,
  `insurance_number` varchar(50) DEFAULT NULL,
  `registered_date` date DEFAULT NULL,
  `insurance_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patients`
--

INSERT INTO `patients` (`patient_id`, `user_id`, `patient_number`, `date_of_birth`, `gender`, `blood_group`, `address`, `emergency_contact_name`, `emergency_contact_phone`, `medical_history`, `allergies`, `insurance_provider`, `insurance_number`, `registered_date`, `insurance_id`) VALUES
(1, 3, 'PAT001', NULL, 'Male', 'A+', '123 Main St, City', 'Jane Doe', '5550101', NULL, NULL, NULL, NULL, '2026-05-09', NULL),
(2, 5, 'PAT002', '2026-05-13', 'Male', 'O-', 'landikas mingora swat', 'Furqan Samad', '03479009368', 'cancer', 'none', NULL, NULL, '2026-05-09', NULL),
(4, 9, 'PAT202605094591', NULL, 'Male', 'A+', 'lahore', 'burhan', '03479009368', NULL, NULL, NULL, NULL, '2026-05-09', NULL),
(5, 10, 'PAT20260509691', NULL, 'Male', 'A+', 'Test Address', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-09', NULL),
(6, 21, 'PAT202605094284', '2026-05-09', 'Female', 'AB+', 'saidu sharif swat', 'Furqan Samad', '03479009368', 'headache', 'none', NULL, NULL, '2026-05-09', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `patient_feedback`
--

CREATE TABLE `patient_feedback` (
  `feedback_id` int(11) NOT NULL,
  `patient_id` int(11) DEFAULT NULL,
  `doctor_id` int(11) DEFAULT NULL,
  `rating` int(11) DEFAULT NULL CHECK (`rating` between 1 and 5),
  `comments` text DEFAULT NULL,
  `feedback_date` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `payment_id` int(11) NOT NULL,
  `payment_number` varchar(20) NOT NULL,
  `bill_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_method` enum('Cash','Credit Card','Debit Card','Online') NOT NULL,
  `payment_date` datetime NOT NULL,
  `transaction_id` varchar(100) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `received_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `role_id` int(11) NOT NULL,
  `role_name` varchar(50) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`role_id`, `role_name`, `description`, `created_at`) VALUES
(1, 'Admin', 'Full system access', '2026-05-08 19:09:05'),
(2, 'Doctor', 'Medical staff access', '2026-05-08 19:09:05'),
(3, 'Receptionist', 'Front desk operations', '2026-05-08 19:09:05'),
(4, 'Pharmacist', 'Pharmacy management', '2026-05-08 19:09:05'),
(5, 'Accountant', 'Financial operations', '2026-05-08 19:09:05');

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

CREATE TABLE `rooms` (
  `room_id` int(11) NOT NULL,
  `room_number` varchar(20) NOT NULL,
  `room_type` enum('General','Private','ICU','Emergency','Operation') NOT NULL,
  `floor_number` int(11) DEFAULT NULL,
  `daily_rate` decimal(10,2) DEFAULT NULL,
  `is_available` tinyint(1) DEFAULT 1,
  `is_active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rooms`
--

INSERT INTO `rooms` (`room_id`, `room_number`, `room_type`, `floor_number`, `daily_rate`, `is_available`, `is_active`) VALUES
(1, 'R101', 'General', 1, 1000.00, 1, 1),
(2, 'R102', 'Private', 1, 2000.00, 1, 1),
(3, 'ICU01', 'ICU', 2, 5000.00, 1, 1),
(4, '8', 'Operation', 1, 9000.00, 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

CREATE TABLE `staff` (
  `staff_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `staff_number` varchar(20) NOT NULL,
  `position` varchar(100) DEFAULT NULL,
  `salary` decimal(10,2) DEFAULT NULL,
  `hire_date` date DEFAULT NULL,
  `shift` varchar(20) DEFAULT NULL,
  `supervisor_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `staff_attendance`
--

CREATE TABLE `staff_attendance` (
  `attendance_id` int(11) NOT NULL,
  `staff_id` int(11) DEFAULT NULL,
  `date` date NOT NULL,
  `check_in` time DEFAULT NULL,
  `check_out` time DEFAULT NULL,
  `overtime_hours` decimal(5,2) DEFAULT NULL,
  `status` enum('Present','Absent','Late','Half Day') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `full_name` varchar(100) NOT NULL,
  `role_id` int(11) NOT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `last_login` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `password_hash`, `email`, `phone`, `full_name`, `role_id`, `is_active`, `last_login`, `created_at`, `updated_at`) VALUES
(1, 'admin', '$2y$10$ufEkmsss/YUPg0543pAy1egiOvt8rFwhslWQqkFMEYOl7P0Yfuq9O', 'admin@hospital.com', '1234567890', 'System Administrator', 1, 1, '2026-05-11 12:16:50', '2026-05-08 19:09:05', '2026-05-11 12:16:50'),
(2, 'dr.smith', '$2y$10$1e6awL7Fve2U/1tr/Nfrj.4h0qVjSYF4QFrjc4Z5NS/lI1zBPhmBq', 'smith@hospital.com', '9876543210', 'Dr. John Smith', 2, 1, '2026-05-09 10:55:57', '2026-05-08 19:09:05', '2026-05-09 10:55:57'),
(3, 'john_doe', '$2y$10$H5KkZPy3kIdrYFUvL.JJEucTlZyekl6eNLud/Lhd8VngsR2K8NDyS', 'john@example.com', '5550100', 'John Doe', 3, 1, NULL, '2026-05-08 19:09:05', '2026-05-08 19:09:05'),
(4, 'dr_furqan_samad88', '$2y$10$DMpnXJhuJpWKQ18X6JIk4Or4ely6MifGsWDkiZmpxjgCVBqDOQkea', 'furqansamad4577@gmail.com', '03479009368', 'Furqan Samad', 2, 1, NULL, '2026-05-09 07:11:28', '2026-05-09 07:11:28'),
(5, 'pat_rohaan_ahmad_khan419', '$2y$10$f/.x9kiINqxuPx4B1lIPluJLT5e2DkNBnIITcVbDiulvW6RaIN.ce', 'Rohaan77@gmail.com', '00000000000', 'Rohaan Ahmad Khan', 3, 1, NULL, '2026-05-09 07:12:42', '2026-05-09 07:12:42'),
(6, 'test123', 'hash123', 'test@test.com', '12345', 'Test User', 1, 1, NULL, '2026-05-09 07:27:56', '2026-05-09 07:27:56'),
(7, 'pat_burhan_samad751', '$2y$10$gHftQxPIrkGehU36fC.UHutKiMXG3jvXp8skdQrzDSSMks7kVfcfG', 'burhansamad4455@hmail.com', '03428958768', 'Burhan Samad', 3, 1, '2026-05-09 11:29:14', '2026-05-09 08:00:05', '2026-05-09 11:29:14'),
(9, 'pat_farhan901', '$2y$10$WPwffvmBaLenZ7yF5oXxDuCZFqC3wJYYvq90wCwTmgoZLWUpk.aHK', 'Fa24BSAI03@ueas.edu.pk', '03479009368', 'farhan', 3, 1, NULL, '2026-05-09 08:04:25', '2026-05-09 08:04:25'),
(10, 'test_patient_38', '$2y$10$1r0h8h4xit85q.H9D7YPjeas3sou1TQHlf2pnQ1nv1EAhPKSs4PXK', 'test@patient.com', '1234567890', 'Test Patient', 3, 1, NULL, '2026-05-09 08:50:10', '2026-05-09 08:50:10'),
(11, 'test_doctor_81', '$2y$10$brnZYAgR6g34zB8hjmFpsemf4g5ITUHEbxNllcuhD/ReXMrq2nIU6', 'test@doctor.com', '1234567890', 'Test Doctor', 2, 1, NULL, '2026-05-09 08:50:13', '2026-05-09 08:50:13'),
(13, 'dr_naqrug_samad47', '$2y$10$ar.dk4HtB3.zcBgiLud6nOVFwkpxeOLyPGHnxiA30joPGMTWmq8m6', 'naqrufsamad4577@gmail.com', '03479009368', 'naqrug Samad', 2, 1, NULL, '2026-05-09 08:55:46', '2026-05-09 08:55:46'),
(15, 'dr_furqan_samad29', '$2y$10$pzKQWVSs2rUVzhvoTh1okut7/O0RXthwc41n2y8bGxG6PZyxgUP0u', 'furqansamad77@gmail.com', '03479009368', 'Furqan Samad', 2, 1, NULL, '2026-05-09 09:08:38', '2026-05-09 09:08:38'),
(16, 'dr_habib92', '$2y$10$eY.0vd4C8Ye7XYBtmHX1lOcR9gcE3c1xFVtPtVl80y5Z0oXNBgD7W', 'habib123@gmail.com', '------------------', 'habib', 2, 1, NULL, '2026-05-09 09:22:04', '2026-05-09 09:22:04'),
(17, 'dr_lala_rukh282', '$2y$10$23m8/9x9nbDPdAX54JifjO1K4Jj53E/ubkxfK/5oVrKo0yOHimuKq', 'lala1234@gmail.com', '111111111111111', 'lala rukh', 2, 1, '2026-05-09 10:37:11', '2026-05-09 09:28:13', '2026-05-09 10:37:11'),
(18, 'reception', '$2y$10$LecWPQKJGqNjNwJmIuE26OZNauSQflpJcWVDj6DnNv5gokXDxfwp.', 'reception@hospital.com', '1112223333', 'Sarah Receptionist', 3, 1, '2026-05-09 10:58:17', '2026-05-09 10:06:18', '2026-05-09 10:58:17'),
(19, 'pharmacist', '$2y$10$JSoINanVVg8G8GYtQ1oiI.JaawW7bJfNMQa.x0OwAzh1b5Al3PDra', 'pharmacy@hospital.com', '4445556666', 'Ali Pharmacist', 4, 1, '2026-05-09 10:18:55', '2026-05-09 10:06:18', '2026-05-09 10:18:55'),
(20, 'accountant', '$2y$10$FcQvUZ3atN5YiuDRNQcJAOKDSm5ReXFe2mqnzlYX1SjnJkZ/xHP22', 'accounts@hospital.com', '7778889999', 'Fatima Accountant', 5, 1, '2026-05-09 11:02:06', '2026-05-09 10:06:18', '2026-05-09 11:02:06'),
(21, 'pat_mahroosha192', '$2y$10$ayLoxtY2a3t5qHOCaXcacOxy6yuvXDjbo2T0p95TbUArblzALwx46', 'abc@gmail.com', '0000000000', 'Mahroosha', 3, 1, NULL, '2026-05-09 12:00:10', '2026-05-09 12:00:10');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admissions`
--
ALTER TABLE `admissions`
  ADD PRIMARY KEY (`admission_id`),
  ADD UNIQUE KEY `admission_number` (`admission_number`),
  ADD KEY `patient_id` (`patient_id`),
  ADD KEY `doctor_id` (`doctor_id`),
  ADD KEY `bed_id` (`bed_id`);

--
-- Indexes for table `ambulances`
--
ALTER TABLE `ambulances`
  ADD PRIMARY KEY (`ambulance_id`),
  ADD UNIQUE KEY `vehicle_number` (`vehicle_number`);

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`appointment_id`),
  ADD UNIQUE KEY `appointment_number` (`appointment_number`),
  ADD KEY `patient_id` (`patient_id`),
  ADD KEY `doctor_id` (`doctor_id`),
  ADD KEY `idx_appointments_date_doctor` (`appointment_date`,`doctor_id`);

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`log_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `beds`
--
ALTER TABLE `beds`
  ADD PRIMARY KEY (`bed_id`),
  ADD UNIQUE KEY `bed_number` (`bed_number`),
  ADD KEY `room_id` (`room_id`);

--
-- Indexes for table `bills`
--
ALTER TABLE `bills`
  ADD PRIMARY KEY (`bill_id`),
  ADD UNIQUE KEY `bill_number` (`bill_number`),
  ADD KEY `created_by` (`created_by`),
  ADD KEY `idx_bills_patient_date` (`patient_id`,`bill_date`);

--
-- Indexes for table `bill_items`
--
ALTER TABLE `bill_items`
  ADD PRIMARY KEY (`bill_item_id`);

--
-- Indexes for table `blood_bank`
--
ALTER TABLE `blood_bank`
  ADD PRIMARY KEY (`blood_id`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`dept_id`),
  ADD UNIQUE KEY `dept_name` (`dept_name`);

--
-- Indexes for table `doctors`
--
ALTER TABLE `doctors`
  ADD PRIMARY KEY (`doctor_id`),
  ADD UNIQUE KEY `doctor_number` (`doctor_number`),
  ADD UNIQUE KEY `user_id` (`user_id`),
  ADD KEY `dept_id` (`dept_id`);

--
-- Indexes for table `emergency_calls`
--
ALTER TABLE `emergency_calls`
  ADD PRIMARY KEY (`call_id`),
  ADD KEY `patient_id` (`patient_id`),
  ADD KEY `ambulance_id` (`ambulance_id`);

--
-- Indexes for table `insurance_companies`
--
ALTER TABLE `insurance_companies`
  ADD PRIMARY KEY (`insurance_id`);

--
-- Indexes for table `laboratory_tests`
--
ALTER TABLE `laboratory_tests`
  ADD PRIMARY KEY (`test_id`),
  ADD UNIQUE KEY `test_number` (`test_number`);

--
-- Indexes for table `medicines`
--
ALTER TABLE `medicines`
  ADD PRIMARY KEY (`medicine_id`),
  ADD UNIQUE KEY `medicine_code` (`medicine_code`),
  ADD KEY `idx_medicines_stock_expiry` (`current_stock`,`expiry_date`);

--
-- Indexes for table `patients`
--
ALTER TABLE `patients`
  ADD PRIMARY KEY (`patient_id`),
  ADD UNIQUE KEY `patient_number` (`patient_number`),
  ADD UNIQUE KEY `user_id` (`user_id`),
  ADD KEY `insurance_id` (`insurance_id`),
  ADD KEY `idx_patients_registered_name` (`registered_date`,`patient_number`);

--
-- Indexes for table `patient_feedback`
--
ALTER TABLE `patient_feedback`
  ADD PRIMARY KEY (`feedback_id`),
  ADD KEY `patient_id` (`patient_id`),
  ADD KEY `doctor_id` (`doctor_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`payment_id`),
  ADD UNIQUE KEY `payment_number` (`payment_number`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`role_id`),
  ADD UNIQUE KEY `role_name` (`role_name`);

--
-- Indexes for table `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`room_id`),
  ADD UNIQUE KEY `room_number` (`room_number`);

--
-- Indexes for table `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`staff_id`),
  ADD UNIQUE KEY `staff_number` (`staff_number`),
  ADD UNIQUE KEY `user_id` (`user_id`),
  ADD KEY `supervisor_id` (`supervisor_id`);

--
-- Indexes for table `staff_attendance`
--
ALTER TABLE `staff_attendance`
  ADD PRIMARY KEY (`attendance_id`),
  ADD UNIQUE KEY `unique_attendance` (`staff_id`,`date`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `role_id` (`role_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admissions`
--
ALTER TABLE `admissions`
  MODIFY `admission_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ambulances`
--
ALTER TABLE `ambulances`
  MODIFY `ambulance_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `appointment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `log_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `beds`
--
ALTER TABLE `beds`
  MODIFY `bed_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `bills`
--
ALTER TABLE `bills`
  MODIFY `bill_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `bill_items`
--
ALTER TABLE `bill_items`
  MODIFY `bill_item_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `blood_bank`
--
ALTER TABLE `blood_bank`
  MODIFY `blood_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `dept_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `doctors`
--
ALTER TABLE `doctors`
  MODIFY `doctor_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `emergency_calls`
--
ALTER TABLE `emergency_calls`
  MODIFY `call_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `insurance_companies`
--
ALTER TABLE `insurance_companies`
  MODIFY `insurance_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `laboratory_tests`
--
ALTER TABLE `laboratory_tests`
  MODIFY `test_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `medicines`
--
ALTER TABLE `medicines`
  MODIFY `medicine_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `patients`
--
ALTER TABLE `patients`
  MODIFY `patient_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `patient_feedback`
--
ALTER TABLE `patient_feedback`
  MODIFY `feedback_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `role_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `rooms`
--
ALTER TABLE `rooms`
  MODIFY `room_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `staff`
--
ALTER TABLE `staff`
  MODIFY `staff_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `staff_attendance`
--
ALTER TABLE `staff_attendance`
  MODIFY `attendance_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `admissions`
--
ALTER TABLE `admissions`
  ADD CONSTRAINT `admissions_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`patient_id`),
  ADD CONSTRAINT `admissions_ibfk_2` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`doctor_id`),
  ADD CONSTRAINT `admissions_ibfk_3` FOREIGN KEY (`bed_id`) REFERENCES `beds` (`bed_id`);

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`patient_id`),
  ADD CONSTRAINT `appointments_ibfk_2` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`doctor_id`);

--
-- Constraints for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `audit_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `beds`
--
ALTER TABLE `beds`
  ADD CONSTRAINT `beds_ibfk_1` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`room_id`);

--
-- Constraints for table `bills`
--
ALTER TABLE `bills`
  ADD CONSTRAINT `bills_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`patient_id`),
  ADD CONSTRAINT `bills_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `doctors`
--
ALTER TABLE `doctors`
  ADD CONSTRAINT `doctors_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `doctors_ibfk_2` FOREIGN KEY (`dept_id`) REFERENCES `departments` (`dept_id`);

--
-- Constraints for table `emergency_calls`
--
ALTER TABLE `emergency_calls`
  ADD CONSTRAINT `emergency_calls_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`patient_id`),
  ADD CONSTRAINT `emergency_calls_ibfk_2` FOREIGN KEY (`ambulance_id`) REFERENCES `ambulances` (`ambulance_id`);

--
-- Constraints for table `patients`
--
ALTER TABLE `patients`
  ADD CONSTRAINT `patients_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `patients_ibfk_2` FOREIGN KEY (`insurance_id`) REFERENCES `insurance_companies` (`insurance_id`),
  ADD CONSTRAINT `patients_ibfk_3` FOREIGN KEY (`insurance_id`) REFERENCES `insurance_companies` (`insurance_id`);

--
-- Constraints for table `patient_feedback`
--
ALTER TABLE `patient_feedback`
  ADD CONSTRAINT `patient_feedback_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`patient_id`),
  ADD CONSTRAINT `patient_feedback_ibfk_2` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`doctor_id`);

--
-- Constraints for table `staff`
--
ALTER TABLE `staff`
  ADD CONSTRAINT `staff_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `staff_ibfk_2` FOREIGN KEY (`supervisor_id`) REFERENCES `staff` (`staff_id`);

--
-- Constraints for table `staff_attendance`
--
ALTER TABLE `staff_attendance`
  ADD CONSTRAINT `staff_attendance_ibfk_1` FOREIGN KEY (`staff_id`) REFERENCES `staff` (`staff_id`);

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`role_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
