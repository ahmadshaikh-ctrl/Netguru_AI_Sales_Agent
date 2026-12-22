-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 22, 2026 at 10:09 AM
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
-- Database: `netguru_sales`
--

-- --------------------------------------------------------

--
-- Table structure for table `ai_actions`
--

CREATE TABLE `ai_actions` (
  `ai_action_id` int(11) NOT NULL,
  `action_type` varchar(30) NOT NULL,
  `target_table` varchar(50) DEFAULT NULL,
  `target_id` int(11) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'executed',
  `requires_approval` tinyint(1) DEFAULT 0,
  `executed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `requested_by_rep_id` int(11) NOT NULL,
  `approved_by_rep_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ai_actions`
--

INSERT INTO `ai_actions` (`ai_action_id`, `action_type`, `target_table`, `target_id`, `status`, `requires_approval`, `executed_at`, `requested_by_rep_id`, `approved_by_rep_id`) VALUES
(1, 'retrieve', 'customers', 1, 'executed', 0, '2026-09-01 04:15:00', 3, NULL),
(2, 'summarize', 'conversations', 1, 'executed', 0, '2026-09-01 04:17:00', 3, NULL),
(3, 'create_task', 'follow_up_tasks', 2, 'executed', 0, '2026-09-03 06:00:00', 4, NULL),
(4, 'update_record', 'opportunities', 1, 'approved', 1, '2026-09-10 09:30:00', 3, 2),
(5, 'send_proposal', 'opportunities', 2, 'approved', 1, '2026-09-12 05:00:00', 4, 2),
(6, 'send_proposal', 'opportunities', 6, 'approved', 1, '2026-10-12 11:45:00', 4, 1),
(7, 'update_record', 'customers', 6, 'rejected', 1, '2026-10-05 08:20:00', 6, 1),
(8, 'retrieve', 'leads', 5, 'executed', 0, '2026-10-06 03:50:00', 5, NULL),
(9, 'summarize', 'conversations', 5, 'executed', 0, '2026-10-06 03:55:00', 5, NULL),
(10, 'create_task', 'follow_up_tasks', 5, 'executed', 0, '2026-10-07 10:10:00', 6, NULL),
(11, 'update_record', 'opportunities', 7, 'approved', 1, '2026-10-13 04:30:00', 5, 1),
(12, 'update_record', 'opportunities', 4, 'approved', 1, '2026-09-30 12:00:00', 5, 2),
(13, 'retrieve', 'customers', 7, 'executed', 0, '2026-10-13 05:05:00', 5, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `companies`
--

CREATE TABLE `companies` (
  `company_id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `industry` varchar(80) DEFAULT NULL,
  `website` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `companies`
--

INSERT INTO `companies` (`company_id`, `name`, `industry`, `website`) VALUES
(1, 'Northwind Bank', 'Finance', 'https://www.northwindbank.com'),
(2, 'BrightCare Health', 'Healthcare', 'https://www.brightcare.com'),
(3, 'Atlas Logistics', 'Logistics', 'https://www.atlaslogistics.com'),
(4, 'Stellar Retail', 'Retail', 'https://www.stellarretail.com'),
(5, 'EduSpark', 'Education', 'https://www.eduspark.io'),
(6, 'Quantum Energy', 'Energy', 'https://www.quantumenergy.com'),
(7, 'Pixel Media', 'Media', 'https://www.pixelmedia.co'),
(8, 'GreenLeaf Foods', 'Food & Beverage', 'https://www.greenleaffoods.com');

-- --------------------------------------------------------

--
-- Table structure for table `conversations`
--

CREATE TABLE `conversations` (
  `conversation_id` int(11) NOT NULL,
  `channel` varchar(20) NOT NULL,
  `summary` text DEFAULT NULL,
  `started_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `customer_id` int(11) DEFAULT NULL,
  `lead_id` int(11) DEFAULT NULL,
  `rep_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `conversations`
--

INSERT INTO `conversations` (`conversation_id`, `channel`, `summary`, `started_at`, `customer_id`, `lead_id`, `rep_id`) VALUES
(1, 'slack', 'Discussed scope and timeline for the mobile banking app redesign. Client wants biometric login included.', '2026-09-01 04:00:00', 1, NULL, 3),
(2, 'email', 'Sent chatbot proposal. Emily asked about multilingual support and pricing tiers.', '2026-09-12 05:10:00', 2, NULL, 4),
(3, 'call', 'Intro call about cloud migration. Lukas needs an AWS vs Azure comparison.', '2026-09-18 10:00:00', 3, NULL, 3),
(4, 'slack', 'Final contract details for the e-commerce rebuild confirmed. Kickoff planned for October.', '2026-09-29 06:00:00', 4, NULL, 5),
(5, 'email', 'Michael is interested in an LMS integration and requested case studies.', '2026-10-05 03:30:00', NULL, 5, 5),
(6, 'call', 'Aisha asked about AI use cases in the energy sector. Follow-up demo needed.', '2026-10-08 07:00:00', NULL, 6, 6),
(7, 'slack', 'Chen raised concerns about downtime during legacy migration. Needs a phased plan.', '2026-10-01 04:40:00', 7, NULL, 5),
(8, 'email', 'CONFIDENTIAL: Pricing and NDA terms for the ML recommendation engine.', '2026-10-02 08:15:00', 6, NULL, 4),
(9, 'slack', 'Jonas attended the webinar and asked for a streaming platform consultation.', '2026-10-10 05:00:00', NULL, 7, 3);

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `customer_id` int(11) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `is_confidential` tinyint(1) DEFAULT 0,
  `company_id` int(11) NOT NULL,
  `owner_rep_id` int(11) NOT NULL,
  `lead_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`customer_id`, `first_name`, `last_name`, `email`, `phone`, `is_confidential`, `company_id`, `owner_rep_id`, `lead_id`) VALUES
(1, 'Hassan', 'Raza', 'hassan.raza@northwindbank.com', '+92-300-1112233', 0, 1, 3, 1),
(2, 'Emily', 'Carter', 'emily.carter@brightcare.com', '+1-415-555-0101', 0, 2, 4, 2),
(3, 'Lukas', 'Novak', 'lukas.novak@atlaslogistics.com', '+420-777-123456', 0, 3, 3, 3),
(4, 'Sofia', 'Rossi', 'sofia.rossi@stellarretail.com', '+39-02-5550123', 0, 4, 5, 4),
(5, 'James', 'Miller', 'james.miller@eduspark.io', '+1-212-555-0155', 0, 5, 6, NULL),
(6, 'Nadia', 'Hussain', 'nadia.hussain@quantumenergy.com', '+92-300-7776655', 1, 6, 4, NULL),
(7, 'Chen', 'Wei', 'chen.wei@pixelmedia.co', '+86-10-5550122', 0, 7, 5, NULL),
(8, 'Anna', 'Kowalski', 'anna.kowalski@brightcare.com', '+48-22-5550166', 1, 2, 6, NULL),
(9, 'Michael', 'Brown', 'michael.brown@eduspark.io', '+1-212-555-0188', 0, 5, 5, 5),
(10, 'Aisha', 'Malik', 'aisha.malik@quantumenergy.com', '+92-321-4445566', 0, 1, 6, 6),
(11, 'Saif', 'Shaikh', 'safii@gmail.com', '03115599146', 0, 7, 4, NULL),
(12, 'Safeer', 'Rajput', 'safenix16@gmail.com', '03147714121', 1, 3, 2, NULL),
(13, 'Jonas', 'Berg', 'jonas.berg@pixelmedia.co', '+49-30-5550199', 0, 7, 3, 7);

-- --------------------------------------------------------

--
-- Table structure for table `follow_up_tasks`
--

CREATE TABLE `follow_up_tasks` (
  `task_id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `due_date` date DEFAULT NULL,
  `status` varchar(20) DEFAULT 'pending',
  `created_by` varchar(10) DEFAULT 'rep',
  `assigned_rep_id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `follow_up_tasks`
--

INSERT INTO `follow_up_tasks` (`task_id`, `title`, `due_date`, `status`, `created_by`, `assigned_rep_id`, `customer_id`) VALUES
(1, 'Send biometric login effort estimate', '2026-09-03', 'done', 'rep', 3, 1),
(2, 'Follow up on chatbot proposal feedback', '2026-09-20', 'done', 'ai', 4, 2),
(3, 'Prepare AWS vs Azure cost comparison', '2026-10-17', 'done', 'rep', 3, 3),
(4, 'Schedule project kickoff with client team', '2026-10-15', 'pending', 'ai', 5, 4),
(5, 'Send LMS integration case studies', '2026-10-07', 'done', 'ai', 6, 5),
(6, 'Share volume discount options', '2026-10-14', 'pending', 'rep', 4, 6),
(7, 'Draft phased migration plan', '2026-10-15', 'pending', 'ai', 5, 7),
(8, 'Collect patient portal requirements', '2026-10-24', 'done', 'rep', 6, 8),
(9, 'Send contract renewal reminder', '2026-09-25', 'pending', 'rep', 3, 1),
(10, 'Request testimonial after audit', '2026-08-01', 'pending', 'rep', 3, 1);

-- --------------------------------------------------------

--
-- Table structure for table `leads`
--

CREATE TABLE `leads` (
  `lead_id` int(11) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `source` varchar(50) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'new',
  `assigned_rep_id` int(11) NOT NULL,
  `company_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `leads`
--

INSERT INTO `leads` (`lead_id`, `first_name`, `last_name`, `email`, `phone`, `source`, `status`, `assigned_rep_id`, `company_id`) VALUES
(1, 'Hassan', 'Raza', 'hassan.raza@northwindbank.com', '+92-300-1112233', 'website', 'converted', 3, 1),
(2, 'Emily', 'Carter', 'emily.carter@brightcare.com', '+1-415-555-0101', 'referral', 'converted', 4, 2),
(3, 'Lukas', 'Novak', 'lukas.novak@atlaslogistics.com', '+420-777-123456', 'linkedin', 'converted', 3, 3),
(4, 'Sofia', 'Rossi', 'sofia.rossi@stellarretail.com', '+39-02-5550123', 'conference', 'converted', 5, 4),
(5, 'Michael', 'Brown', 'michael.brown@eduspark.io', '+1-212-555-0188', 'website', 'converted', 5, 5),
(6, 'Aisha', 'Malik', 'aisha.malik@quantumenergy.com', '+92-321-4445566', 'linkedin', 'converted', 6, 6),
(7, 'Jonas', 'Berg', 'jonas.berg@pixelmedia.co', '+49-30-5550199', 'webinar', 'converted', 3, 7),
(8, 'Laura', 'Garcia', 'laura.garcia@greenleaffoods.com', '+34-91-5550144', 'cold_email', 'new', 4, 8),
(9, 'Kevin', 'O\'Neil', 'kevin.oneil@gmail.com', NULL, 'website', 'new', 6, NULL),
(10, 'Fatima', 'Zahra', 'fatima.zahra@startupx.io', '+92-333-9988776', 'referral', 'disqualified', 5, NULL),
(11, 'David', 'Kim', 'david.kim@northwindbank.com', '+82-2-5550177', 'conference', 'qualified', 3, 1),
(12, 'Elena', 'Petrova', 'elena.petrova@atlaslogistics.com', NULL, 'linkedin', 'new', 4, 3);

-- --------------------------------------------------------

--
-- Table structure for table `meetings`
--

CREATE TABLE `meetings` (
  `meeting_id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `scheduled_at` datetime NOT NULL,
  `status` varchar(20) DEFAULT 'scheduled',
  `customer_id` int(11) NOT NULL,
  `rep_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `meetings`
--

INSERT INTO `meetings` (`meeting_id`, `title`, `scheduled_at`, `status`, `customer_id`, `rep_id`) VALUES
(1, 'Mobile App Scope Review', '2026-09-05 14:00:00', 'completed', 1, 3),
(2, 'Chatbot Proposal Walkthrough', '2026-09-15 11:00:00', 'completed', 2, 4),
(3, 'Cloud Migration Discovery', '2026-10-20 10:00:00', 'scheduled', 3, 3),
(4, 'E-commerce Project Kickoff', '2026-10-22 09:30:00', 'cancelled', 4, 5),
(5, 'Analytics Dashboard Final Pitch', '2026-08-10 16:00:00', 'completed', 5, 6),
(6, 'ML Engine Pricing Discussion', '2026-10-18 15:00:00', 'scheduled', 6, 4),
(7, 'Legacy Migration Phase Planning', '2026-10-16 13:00:00', 'scheduled', 7, 5),
(8, 'Patient Portal Requirements', '2026-10-25 11:30:00', 'scheduled', 8, 6);

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `message_id` int(11) NOT NULL,
  `sender_type` varchar(20) NOT NULL,
  `content` text NOT NULL,
  `sent_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `conversation_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`message_id`, `sender_type`, `content`, `sent_at`, `conversation_id`) VALUES
(1, 'customer', 'Hi Maria, can we include biometric login in the new app?', '2026-09-01 04:00:00', 1),
(2, 'rep', 'Yes, it is possible. I will confirm the effort estimate today.', '2026-09-01 04:05:00', 1),
(3, 'ai', 'Summary: Customer requested biometric login. Related opportunity: Mobile Banking App Redesign (negotiation).', '2026-09-01 04:17:00', 1),
(4, 'rep', 'Hi Emily, attached is our AI chatbot proposal for your review.', '2026-09-12 05:10:00', 2),
(5, 'customer', 'Thanks! Does the bot support Spanish and German as well?', '2026-09-13 03:45:00', 2),
(6, 'rep', 'Yes, multilingual support is included in the Pro tier.', '2026-09-13 04:30:00', 2),
(7, 'rep', 'Thanks for your time, Lukas. Here is the outline we discussed.', '2026-09-18 10:45:00', 3),
(8, 'customer', 'Please prepare a cost comparison between AWS and Azure.', '2026-09-19 05:00:00', 3),
(9, 'customer', 'Contract signed and returned. Excited to get started!', '2026-09-29 06:00:00', 4),
(10, 'rep', 'Great news Sofia, our team will schedule the kickoff meeting.', '2026-09-29 06:10:00', 4),
(11, 'ai', 'Opportunity \"E-commerce Platform Rebuild\" moved to WON after manager approval.', '2026-09-30 12:05:00', 4),
(12, 'rep', 'Hi Michael, sharing two LMS case studies as requested.', '2026-10-05 03:30:00', 5),
(13, 'customer', 'Thank you, we will review them with our CTO this week.', '2026-10-05 09:20:00', 5),
(14, 'ai', 'Summary: Lead is qualified and interested in LMS integration. Suggested action: schedule a discovery call.', '2026-10-06 03:55:00', 5),
(15, 'rep', 'Hi Aisha, thanks for the call. I will arrange a demo next week.', '2026-10-08 07:30:00', 6),
(16, 'customer', 'Our main concern is downtime during the migration.', '2026-10-01 04:40:00', 7),
(17, 'rep', 'We will propose a phased rollout with zero-downtime cutover.', '2026-10-01 04:50:00', 7),
(18, 'rep', 'Nadia, attaching the NDA and the draft pricing sheet.', '2026-10-02 08:15:00', 8),
(19, 'customer', 'NDA signed. Pricing looks acceptable but we need volume discounts.', '2026-10-03 05:30:00', 8),
(20, 'ai', 'Proposal for ML Recommendation Engine is pending manager approval.', '2026-10-12 11:46:00', 8),
(21, 'customer', 'Hello, we are looking for help building a streaming platform.', '2026-10-10 05:00:00', 9),
(22, 'rep', 'Happy to help Jonas, let us set up an intro call.', '2026-10-10 05:20:00', 9),
(23, 'rep', 'hey', '2026-12-10 17:00:45', 9);

-- --------------------------------------------------------

--
-- Table structure for table `opportunities`
--

CREATE TABLE `opportunities` (
  `opportunity_id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `estimated_value` decimal(12,2) DEFAULT NULL,
  `stage` varchar(20) DEFAULT 'prospecting',
  `expected_close_date` date DEFAULT NULL,
  `customer_id` int(11) NOT NULL,
  `rep_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `opportunities`
--

INSERT INTO `opportunities` (`opportunity_id`, `name`, `estimated_value`, `stage`, `expected_close_date`, `customer_id`, `rep_id`) VALUES
(1, 'Mobile Banking App Redesign', 85000.00, 'negotiation', '2026-11-30', 1, 3),
(2, 'AI Support Chatbot', 45000.00, 'won', '2026-12-15', 2, 4),
(3, 'Cloud Migration Program', 120000.00, 'prospecting', '2027-01-31', 3, 3),
(4, 'E-commerce Platform Rebuild', 200000.00, 'won', '2026-09-30', 4, 5),
(5, 'Data Analytics Dashboard', 30000.00, 'lost', '2026-08-15', 5, 6),
(6, 'ML Recommendation Engine', 95000.00, 'won', '2026-12-20', 6, 4),
(7, 'Legacy System Modernization', 150000.00, 'negotiation', '2026-11-20', 7, 5),
(8, 'Digital Transformation Audit', 18000.00, 'won', '2026-07-10', 1, 3),
(9, 'Patient Portal Development', 110000.00, 'prospecting', '2027-02-28', 8, 6),
(10, 'AI Sales Forecasting', 60000.00, 'proposal', '2027-01-15', 2, 4);

-- --------------------------------------------------------

--
-- Table structure for table `opportunity_history`
--

CREATE TABLE `opportunity_history` (
  `history_id` int(11) NOT NULL,
  `old_stage` varchar(20) DEFAULT NULL,
  `new_stage` varchar(20) DEFAULT NULL,
  `changed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `opportunity_id` int(11) NOT NULL,
  `changed_by_rep_id` int(11) DEFAULT NULL,
  `ai_action_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `opportunity_history`
--

INSERT INTO `opportunity_history` (`history_id`, `old_stage`, `new_stage`, `changed_at`, `opportunity_id`, `changed_by_rep_id`, `ai_action_id`) VALUES
(1, NULL, 'prospecting', '2026-08-01 05:00:00', 1, 3, NULL),
(2, 'prospecting', 'proposal', '2026-08-20 06:30:00', 1, 3, NULL),
(3, 'proposal', 'negotiation', '2026-09-10 09:35:00', 1, 3, 4),
(4, 'prospecting', 'proposal', '2026-09-12 05:05:00', 2, 4, 5),
(5, 'prospecting', 'proposal', '2026-07-15 04:00:00', 4, 5, NULL),
(6, 'proposal', 'negotiation', '2026-08-25 07:00:00', 4, 5, NULL),
(7, 'negotiation', 'won', '2026-09-30 12:05:00', 4, 5, 12),
(8, 'prospecting', 'proposal', '2026-07-20 05:30:00', 5, 6, NULL),
(9, 'proposal', 'lost', '2026-08-15 11:00:00', 5, 6, NULL),
(10, 'proposal', 'negotiation', '2026-10-01 04:45:00', 7, 5, NULL),
(11, 'prospecting', 'won', '2026-07-10 10:00:00', 8, 3, NULL),
(12, 'prospecting', 'proposal', '2026-10-02 08:00:00', 6, 4, NULL),
(13, 'proposal', 'won', '2026-12-07 16:48:37', 2, 1, NULL),
(14, 'proposal', 'won', '2026-12-10 04:00:26', 6, 1, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `sales_reps`
--

CREATE TABLE `sales_reps` (
  `rep_id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `slack_user_id` varchar(30) DEFAULT NULL,
  `role` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sales_reps`
--

INSERT INTO `sales_reps` (`rep_id`, `full_name`, `email`, `slack_user_id`, `role`) VALUES
(1, 'Ayesha Khan', 'ayesha.khan@netguru.com', 'U01ADMIN01', 'admin'),
(2, 'Daniel Wright', 'daniel.wright@netguru.com', 'U02MNGR02', 'manager'),
(3, 'Maria Lopez', 'maria.lopez@netguru.com', 'U03REP003', 'rep'),
(4, 'Omar Farooq', 'omar.farooq@netguru.com', 'U04REP004', 'rep'),
(5, 'Priya Sharma', 'priya.sharma@netguru.com', 'U05REP005', 'rep'),
(6, 'Tom Becker', 'tom.becker@netguru.com', NULL, 'rep');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `ai_actions`
--
ALTER TABLE `ai_actions`
  ADD PRIMARY KEY (`ai_action_id`),
  ADD KEY `requested_by_rep_id` (`requested_by_rep_id`),
  ADD KEY `approved_by_rep_id` (`approved_by_rep_id`);

--
-- Indexes for table `companies`
--
ALTER TABLE `companies`
  ADD PRIMARY KEY (`company_id`);

--
-- Indexes for table `conversations`
--
ALTER TABLE `conversations`
  ADD PRIMARY KEY (`conversation_id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `lead_id` (`lead_id`),
  ADD KEY `rep_id` (`rep_id`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`customer_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `lead_id` (`lead_id`),
  ADD KEY `company_id` (`company_id`),
  ADD KEY `owner_rep_id` (`owner_rep_id`);

--
-- Indexes for table `follow_up_tasks`
--
ALTER TABLE `follow_up_tasks`
  ADD PRIMARY KEY (`task_id`),
  ADD KEY `assigned_rep_id` (`assigned_rep_id`),
  ADD KEY `customer_id` (`customer_id`);

--
-- Indexes for table `leads`
--
ALTER TABLE `leads`
  ADD PRIMARY KEY (`lead_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `assigned_rep_id` (`assigned_rep_id`),
  ADD KEY `company_id` (`company_id`);

--
-- Indexes for table `meetings`
--
ALTER TABLE `meetings`
  ADD PRIMARY KEY (`meeting_id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `rep_id` (`rep_id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`message_id`),
  ADD KEY `conversation_id` (`conversation_id`);

--
-- Indexes for table `opportunities`
--
ALTER TABLE `opportunities`
  ADD PRIMARY KEY (`opportunity_id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `rep_id` (`rep_id`);

--
-- Indexes for table `opportunity_history`
--
ALTER TABLE `opportunity_history`
  ADD PRIMARY KEY (`history_id`),
  ADD KEY `opportunity_id` (`opportunity_id`),
  ADD KEY `changed_by_rep_id` (`changed_by_rep_id`),
  ADD KEY `ai_action_id` (`ai_action_id`);

--
-- Indexes for table `sales_reps`
--
ALTER TABLE `sales_reps`
  ADD PRIMARY KEY (`rep_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `slack_user_id` (`slack_user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `ai_actions`
--
ALTER TABLE `ai_actions`
  MODIFY `ai_action_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `companies`
--
ALTER TABLE `companies`
  MODIFY `company_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `conversations`
--
ALTER TABLE `conversations`
  MODIFY `conversation_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `customer_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `follow_up_tasks`
--
ALTER TABLE `follow_up_tasks`
  MODIFY `task_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `leads`
--
ALTER TABLE `leads`
  MODIFY `lead_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `meetings`
--
ALTER TABLE `meetings`
  MODIFY `meeting_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `message_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `opportunities`
--
ALTER TABLE `opportunities`
  MODIFY `opportunity_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `opportunity_history`
--
ALTER TABLE `opportunity_history`
  MODIFY `history_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `sales_reps`
--
ALTER TABLE `sales_reps`
  MODIFY `rep_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `ai_actions`
--
ALTER TABLE `ai_actions`
  ADD CONSTRAINT `ai_actions_ibfk_1` FOREIGN KEY (`requested_by_rep_id`) REFERENCES `sales_reps` (`rep_id`),
  ADD CONSTRAINT `ai_actions_ibfk_2` FOREIGN KEY (`approved_by_rep_id`) REFERENCES `sales_reps` (`rep_id`);

--
-- Constraints for table `conversations`
--
ALTER TABLE `conversations`
  ADD CONSTRAINT `conversations_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`customer_id`),
  ADD CONSTRAINT `conversations_ibfk_2` FOREIGN KEY (`lead_id`) REFERENCES `leads` (`lead_id`),
  ADD CONSTRAINT `conversations_ibfk_3` FOREIGN KEY (`rep_id`) REFERENCES `sales_reps` (`rep_id`);

--
-- Constraints for table `customers`
--
ALTER TABLE `customers`
  ADD CONSTRAINT `customers_ibfk_1` FOREIGN KEY (`company_id`) REFERENCES `companies` (`company_id`),
  ADD CONSTRAINT `customers_ibfk_2` FOREIGN KEY (`owner_rep_id`) REFERENCES `sales_reps` (`rep_id`),
  ADD CONSTRAINT `customers_ibfk_3` FOREIGN KEY (`lead_id`) REFERENCES `leads` (`lead_id`);

--
-- Constraints for table `follow_up_tasks`
--
ALTER TABLE `follow_up_tasks`
  ADD CONSTRAINT `follow_up_tasks_ibfk_1` FOREIGN KEY (`assigned_rep_id`) REFERENCES `sales_reps` (`rep_id`),
  ADD CONSTRAINT `follow_up_tasks_ibfk_2` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`customer_id`);

--
-- Constraints for table `leads`
--
ALTER TABLE `leads`
  ADD CONSTRAINT `leads_ibfk_1` FOREIGN KEY (`assigned_rep_id`) REFERENCES `sales_reps` (`rep_id`),
  ADD CONSTRAINT `leads_ibfk_2` FOREIGN KEY (`company_id`) REFERENCES `companies` (`company_id`);

--
-- Constraints for table `meetings`
--
ALTER TABLE `meetings`
  ADD CONSTRAINT `meetings_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`customer_id`),
  ADD CONSTRAINT `meetings_ibfk_2` FOREIGN KEY (`rep_id`) REFERENCES `sales_reps` (`rep_id`);

--
-- Constraints for table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_ibfk_1` FOREIGN KEY (`conversation_id`) REFERENCES `conversations` (`conversation_id`) ON DELETE CASCADE;

--
-- Constraints for table `opportunities`
--
ALTER TABLE `opportunities`
  ADD CONSTRAINT `opportunities_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`customer_id`),
  ADD CONSTRAINT `opportunities_ibfk_2` FOREIGN KEY (`rep_id`) REFERENCES `sales_reps` (`rep_id`);

--
-- Constraints for table `opportunity_history`
--
ALTER TABLE `opportunity_history`
  ADD CONSTRAINT `opportunity_history_ibfk_1` FOREIGN KEY (`opportunity_id`) REFERENCES `opportunities` (`opportunity_id`),
  ADD CONSTRAINT `opportunity_history_ibfk_2` FOREIGN KEY (`changed_by_rep_id`) REFERENCES `sales_reps` (`rep_id`),
  ADD CONSTRAINT `opportunity_history_ibfk_3` FOREIGN KEY (`ai_action_id`) REFERENCES `ai_actions` (`ai_action_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
