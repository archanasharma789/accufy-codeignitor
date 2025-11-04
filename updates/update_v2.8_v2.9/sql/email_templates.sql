-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:8889
-- Generation Time: Jul 06, 2025 at 08:20 AM
-- Server version: 5.7.39
-- PHP Version: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `accufy_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `email_templates`
--

CREATE TABLE `email_templates` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT '0',
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `subject` text,
  `body` text,
  `variables` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `email_templates`
--

INSERT INTO `email_templates` (`id`, `user_id`, `title`, `slug`, `subject`, `body`, `variables`) VALUES
(1, 0, 'Email Verification', 'verification', 'Email verification', '<p>Hello {{user_name}},</p>\r\n\r\n<p>Click the below link to complete your email verification {{verify_link}} .</p><p>Thanks</p><p>The {{site_name}} team</p>\r\n', '{{user_name}}, {{verify_link}},{{site_name}}'),
(2, 0, 'Forgot Password', 'forgot-password', 'Recover password', '<p>Hello {{user_name}},</p>\r\n\r\n<p>We have reset your password, Please use this  {{recovery_password}}  code to login your account</p><p><br></p>\r\n', '{{user_name}}, {{recovery_password}}'),
(4, 0, 'Subscription Expire Reminder', 'subscription-expire-reminder', 'Subscription Expire reminder', '<p>Hello {{user_name}},</p>\r\n\r\n<p>Your {{site_name}} {{billing_type}}  account will expired on {{expire_date}} . You can continue to use by renew you plan. Till the upgrade, you can still continue all actions.</p>\r\n\r\n<p> </p>\r\n', '{{user_name}}, {{site_name}}, {{expire_date}}'),
(5, 0, 'New Role Invitation', 'new-role-invitation', 'Role management ivitation', '<p>{{business_name}}  has invited you to collaborate in    {{site_name}} .</p><p>Click the below link to join.</p><p>{{invitation_link}}</p>\r\n\r\n<p> </p>\r\n', '{{business_name}}, {{site_name}}, {{invitation_link}}'),
(6, 0, 'Invoice Seen Confirmation', 'invoice-seen-confirmation', 'Invoice Seen Confirmation', '<p>Invoice - {{invoice_number}} , just received an anonymous view at  {{seen_date}<strong>} </strong> </p>\r\n', '{{invoice_number}}, {{seen_date}}'),
(7, 0, 'Contact Message', 'contact-message', 'Appointment Confirmation', '<p>{{message_sender}} Sent a message ,</p>\r\n\r\n<p>{{message}}</p><p>Email sent from: {{senders_email}}</p>\r\n', '{{message_sender}}, {{senders_email}},{{message}}'),
(8, 0, 'Send Receipt To Customer', 'send-receipt-customer', 'Payment Receipt for Invoice', '<p>Dear {{customer_name}}, </p><p>Thank you for your payment for Invoice {{invoice_number}}. Please find your receipt link here <span xss=removed>{{receipt_link}}</span></p>\r\n', '{{customer_name}}, {{invoice_number}}, {{receipt_link}}');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `email_templates`
--
ALTER TABLE `email_templates`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `email_templates`
--
ALTER TABLE `email_templates`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
