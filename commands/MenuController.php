<?php

namespace app\commands;
use yii\console\Controller;
use app\models\Menu;

class MenuController extends Controller {

    public function actionSyncmenu() {
        \Yii::$app->db->createCommand()->truncateTable('menu')->execute();
        \Yii::$app->db->createCommand("
       
INSERT INTO `menu` (`id`, `name`, `url`, `controller`, `action`, `icon`, `position`, `status`, `level`, `parent_id`, `role_list`, `role_list_disp`, `menu_disp`, `type`, `created_by`, `created_on`, `updated_by`, `updated_on`) VALUES
(1, 'Dashboard', '/dashboard/index', 'dashboard', 'index', 'fa fa-home', 10, 1, 1, NULL, 'index', 1, 1, 'others', NULL, '2017-11-28 17:30:00', '1', '2025-01-28 00:55:43'),
(2, 'Admin', '#', 'company-info,role,users', 'index', 'fa fa-wrench', 882, 1, 1, NULL, 'index,create,update,delete', 1, 1, 'others', NULL, '2017-11-28 17:30:00', '1', '2021-11-19 08:30:00'),
(14, 'User Settings', '#', 'admin,role,permission,userdepartment,usergroup', '-', 'fa fa-user', 290, 1, 2, 2, 'index,create,update,delete', 0, 0, 'others', NULL, '2017-11-28 17:30:00', '1', '2021-01-03 05:00:00'),
(16, 'Roles', '/rbac/role/index', 'rbac', 'role', 'fa fa-users', 310, 0, 3, 14, 'calendar,create,update,delete', 0, 1, 'others', NULL, '2017-11-28 17:30:00', '1', '2018-03-01 09:30:00'),
(17, 'Manage Roles', '/role/index', 'role', 'index', 'fa fa-lock', 320, 1, 2, 2, 'index', 1, 0, 'others', NULL, '2017-11-28 17:30:00', '16', '2025-07-30 18:30:00'),
(23, 'Menu Management', '/menu/index', 'menu', 'index', 'fa fa-bars', 350, 0, 2, 2, 'index,create,update', 1, 1, 'others', '1', '2017-12-09 17:30:00', '1', '2021-02-09 01:00:00'),
(84, 'School Information', 'company-info/update', 'company-info', 'update', 'fa fa-file-text-o', 360, 1, 2, 2, 'update', 1, 1, 'others', '1', '2020-12-03 22:00:00', '1', '2025-01-30 06:31:26'),
(122, 'Fees Master', '#', 'grade,fees-type,fees-structure,special-program-names,special-program-fees-category', 'index', 'fa fa-database', 60, 1, 2, 195, '', 1, 1, 'others', '1', '2021-06-09 22:30:00', '1', '2025-01-29 12:03:58'),
(124, 'Users', 'users/index', 'users', 'index', 'fa fa-users', 99, 1, 2, 2, 'index,create,update,delete', 1, 1, 'others', '1', '2021-07-08 20:30:00', '1', '2022-07-16 08:02:27'),
(129, 'Grade Names', 'grade/index', 'grade', 'index', 'fa fa-language', 769, 1, 3, 122, 'index,create,update,delete', 1, 1, 'others', '1', '2021-07-09 02:00:00', '1', '2025-01-29 12:04:25'),
(130, 'Fees Type', 'fees-type/index', 'fees-type', 'index', 'fa fa-window-restore', 892, 1, 3, 122, 'index,create,update,delete', 1, 1, 'others', '1', '2021-11-05 03:00:00', '1', '2025-01-29 12:04:48'),
(146, 'Enquiry', 'enquiry/index', 'enquiry', 'index', 'fa fa-users', 70, 1, 2, 193, 'index,create,update,delete,view,create-sibling,update-sibling', 1, 1, 'others', '1', '2022-02-05 06:55:22', '60', '2025-05-19 13:00:00'),
(147, 'Student Information', 'students-information/index', 'students-information', 'index', 'fa fa-address-book-o', 65, 1, 2, 194, 'index,create,update,delete,view,transaction-history,change-status', 1, 1, 'others', '1', '2022-02-05 06:55:45', '60', '2025-05-19 13:00:00'),
(149, 'Data Master', '#', 'blood-group,reference-type,academic-year,section,expense-category,designation,item', 'index', 'fa fa-database', 50, 1, 2, 195, 'index', 1, 1, 'others', '1', '2022-03-05 17:18:54', '1', '2025-01-29 03:47:05'),
(150, 'Blood Group', 'blood-group/index', 'blood-group', 'index', 'fa fa-asterisk', 900, 1, 3, 149, 'index,create,update,delete', 1, 1, 'others', '1', '2022-03-05 17:20:38', '1', '2025-01-29 04:00:28'),
(151, 'Fees Structure', 'fees-structure/index', 'fees-structure', 'index', 'fa fa-book', 912, 1, 3, 122, 'index,create,update,delete', 1, 1, 'others', '1', '2022-03-06 11:27:00', '1', '2025-01-29 12:05:00'),
(152, 'Academic Year', 'academic-year/index', 'academic-year', 'index', 'fa fa-address-card-o', 922, 1, 2, 2, 'index,create,update,delete', 1, 0, 'others', '1', '2022-03-06 17:30:44', '16', '2025-07-30 18:30:00'),
(153, 'Reference', 'reference-type/index', 'reference-type', 'index', 'fa fa-linkedin-square', 932, 1, 3, 149, 'index,create,update,delete', 1, 1, 'others', '1', '2022-03-08 18:48:48', '1', '2025-01-29 12:02:17'),
(154, 'Accounts', 'accounts/transaction', 'accounts,cash,pettycash,capital,loan,creditors', 'transaction', 'fa fa-calculator', 880, 1, 1, NULL, 'transaction,get-transaction-history,internal-expense-history', 1, 1, 'others', '1', '2022-03-17 12:27:18', '60', '2025-05-19 13:00:00'),
(155, 'Transaction', 'accounts/transaction', 'accounts', 'transaction', 'fa fa-exchange', 942, 1, 2, 154, 'transaction,get-transaction-history,internal-expense-history,internalexpenseexport,export,transactionhistoryexport', 1, 1, 'others', '1', '2022-03-17 12:28:44', '2', '2025-08-17 18:30:00'),
(156, 'Section', 'section/index', 'section', 'index', 'fa fa-life-ring', 952, 1, 3, 149, 'index,create,update,delete', 1, 1, 'others', '1', '2022-03-17 19:43:36', '1', '2025-01-29 12:02:33'),
(157, 'Expense Category', 'expense-category/index', 'expense-category', 'index', 'fa fa-share-square-o', 962, 1, 3, 149, 'index,create,update,delete', 1, 1, 'others', '1', '2022-03-17 19:46:01', '1', '2025-01-29 12:03:04'),
(158, 'Cash In Hand', 'cash/index', 'cash', 'index', 'fa fa-money', 972, 1, 2, 154, 'index', 1, 1, 'others', '1', '2022-03-17 22:28:45', '1', '2022-03-17 22:28:45'),
(159, 'Pettycash', 'pettycash/index', 'pettycash', 'index', 'fa fa-shopping-bag', 982, 1, 2, 154, 'index,get-pettycash-transaction-history,transactionhistoryexport,pettycash-internal-expense-history', 1, 1, 'others', '1', '2022-03-25 21:58:40', '2', '2025-08-17 18:30:00'),
(160, 'Payment', 'payments/index', 'payments', 'index', 'fa fa-money', 67, 1, 2, 194, 'index,create,pdf,get-fees-details,get-fees-type', 1, 1, 'others', '1', '2022-04-07 04:16:57', '60', '2025-05-19 13:00:00'),
(161, 'Parties', 'parties/index', 'parties', 'index', 'fa fa-user', 80, 1, 3, 176, 'index,create,update,delete', 1, 1, 'others', '1', '2022-04-10 04:51:57', '1', '2025-01-29 12:07:04'),
(164, 'Bank Account', 'bank-account/index', 'bank-account', 'index', 'fa fa-credit-card', 70, 1, 3, 176, 'index,create,update,delete', 1, 1, 'others', '1', '2022-07-10 23:24:55', '1', '2025-01-29 12:06:50'),
(166, 'Designation', 'designation/index', 'designation', 'index', 'fa fa-tags', 961, 1, 3, 149, 'index,create,update,delete', 1, 1, 'others', '1', '2022-07-30 12:41:53', '1', '2025-01-29 12:02:49'),
(167, 'Follow Up', 'enquiry-followup/index', 'enquiry-followup', 'index', 'fa fa-address-card', 100, 1, 2, 193, 'index,update,history,update-status,update-status-sibling', 1, 1, 'others', '1', '2022-12-06 12:16:59', '60', '2025-05-19 13:00:00'),
(168, 'SP Student', 'special-program-students-information/index', 'special-program-students-information', 'index', 'fa fa-address-book-o', 120, 1, 2, 194, 'index,create,update,delete,view', 1, 1, 'others', '1', '2023-01-06 08:46:11', '1', '2025-01-30 06:16:29'),
(169, 'Special Program Name', 'special-program-names/index', 'special-program-names', 'index', 'fa fa-th-large', 992, 1, 3, 122, 'index,create,update,delete', 1, 1, 'others', '1', '2023-01-06 09:47:06', '1', '2025-01-30 06:16:40'),
(170, 'SP Payment', 'special-program-payments/index', 'special-program-payments', 'index', 'fa fa-money', 131, 1, 2, 194, 'index,create,pdf', 1, 1, 'others', '1', '2023-01-07 12:47:56', '1', '2025-01-30 06:16:50'),
(171, 'SP Fees Category', 'special-program-fees-category/index', 'special-program-fees-category', 'index', 'fa fa-snowflake-o', 1002, 1, 3, 122, 'index,create,update,delete', 1, 1, 'others', '1', '2023-01-08 07:51:20', '1', '2025-01-29 12:05:50'),
(173, 'Capital', 'capital/index', 'capital', 'index', 'fa fa-handshake-o', 1022, 1, 2, 154, 'index,create,get-transaction-details', 1, 1, 'others', '1', '2023-05-27 14:41:30', '60', '2025-05-19 13:00:00'),
(174, 'Loan', 'loan/index', 'loan', 'index', 'fa fa-gg-circle', 1032, 1, 2, 154, 'index,create,get-transaction-details', 1, 1, 'others', '1', '2023-05-27 14:42:59', '1', '2024-11-27 17:39:37'),
(175, 'Creditors', 'creditors/index', 'creditors', 'index', 'fa fa-reply', 1042, 1, 2, 154, 'index,get-transaction-details', 1, 1, 'others', '1', '2023-05-27 14:43:31', '60', '2025-05-19 13:00:00'),
(176, 'Contact Master', '#', 'parties,suppliers,bank-account', 'index', 'fa fa-address-card', 63, 1, 2, 195, '', 1, 1, 'others', '1', '2023-05-28 14:18:49', '1', '2025-01-29 12:06:21'),
(177, 'Suppliers', 'suppliers/index', 'suppliers', 'index', 'fa fa-users', 1062, 1, 3, 176, 'index,create,update,delete', 1, 1, 'others', '1', '2023-05-28 14:19:56', '1', '2025-01-29 12:07:23'),
(178, 'Reports', '#', 'report', 'student-details', 'fa fa-bar-chart-o', 870, 1, 1, NULL, 'student details', 1, 1, 'others', '1', '2023-06-02 06:53:52', '1', '2023-09-29 12:44:44'),
(179, 'Student Details', 'report/student-details', 'report', 'student-details', 'fa fa-users', 1072, 1, 2, 178, 'student-details,export', 1, 1, 'others', '1', '2023-06-02 07:03:46', '2', '2025-08-17 18:30:00'),
(180, 'Fees Collection', 'report/fees-collection-report', 'report', 'fees-collection-report', 'fa fa-money', 1082, 1, 2, 178, 'fees-collection-report', 1, 0, 'others', '1', '2023-07-19 23:34:34', '1', '2023-09-30 14:03:39'),
(182, 'Item', 'item/index', 'item', 'index', 'fa fa-map-o ftlayer', 1102, 1, 3, 149, 'index,create,update', 1, 1, 'others', '1', '2023-07-22 00:22:03', '1', '2025-01-29 12:03:20'),
(183, 'Material Purchase', 'material-purchase/index', 'material-purchase', 'index', 'fa fa-shopping-cart', 135, 1, 2, 185, 'index,create,update,view,payment', 1, 1, 'others', '1', '2023-07-22 00:22:54', '1', '2023-10-01 23:18:42'),
(184, 'Stock Out ', 'stockout/index', 'stockout', 'index', 'fa fa-database', 140, 1, 2, 185, 'index,create,update,view,get-student-details', 1, 1, 'others', '1', '2023-07-22 00:23:40', '1', '2023-10-01 23:20:03'),
(185, 'Stock Maintanance', '#', 'stock-maintanance,stockout,material-purchase', 'index', 'fa fa-database', 145, 1, 1, NULL, 'index', 1, 1, 'others', '1', '2023-07-22 00:24:39', '1', '2023-10-01 17:32:02'),
(187, 'Staff', 'employees/index', 'employees', 'index', 'fa fa-users', 69, 1, 1, NULL, 'index,create,update,delete,relieved-employees,view,update-salary,salary-payment', 1, 1, 'others', '1', '2023-09-14 21:13:49', '60', '2025-05-19 13:00:00'),
(188, 'All Student Details', 'report/all-students-details', 'report', 'all-students-details', 'fa fa-users', 1073, 1, 2, 178, 'all-students-details,student-detail-view', 1, 1, 'others', '1', '2023-09-19 03:13:33', '1', '2024-10-19 03:56:03'),
(189, 'Payment Details', 'report/payment-details', 'report', 'payment-details', 'fa fa-cubes', 1112, 1, 2, 178, 'payment-details,export-payment-details', 1, 1, 'others', '1', '2023-09-27 12:22:37', '2', '2025-08-17 18:30:00'),
(190, 'Available Stock', 'stock-maintanance/index', 'stock-maintanance', 'index', 'fa fa-briefcase', 1122, 1, 2, 185, 'index', 1, 1, 'others', '1', '2023-10-01 17:30:43', '1', '2023-10-01 17:30:43'),
(192, 'Student Promotion', 'student-promotion/index', 'student-promotion', 'index', 'fa fa-graduation-cap', 193, 1, 1, NULL, 'index', 1, 1, 'others', '1', '2024-09-09 23:32:28', '1', '2024-09-09 23:32:58'),
(193, 'Student Enquiry', '#', 'enquiry,enquiry-followup', 'index', 'fa fa-address-book', 70, 1, 1, NULL, 'index', 1, 1, 'others', '1', '2025-01-28 01:05:41', '1', '2025-01-30 06:14:48'),
(194, 'Student', '#', 'students-information,payments,special-program-students-information,special-program-payments', 'index', 'fa fa-user-circle', 65, 1, 1, NULL, 'index', 1, 1, 'others', '1', '2025-01-28 01:12:25', '1', '2025-01-30 06:14:35'),
(195, 'Settings', '#', 'blood-group,reference-type,academic-year,section,expense-category,designation,item,grade,fees-type,fees-structure,special-program-names,special-program-fees-category,parties,suppliers,bank-account', 'index', 'fa fa-money', 1132, 1, 1, NULL, 'index', 1, 1, 'others', '1', '2025-01-29 03:46:34', '1', '2025-01-30 05:54:12'),
(196, 'Exam', 'exam/index', 'exam', 'index', 'fa fa-book', 1142, 1, 3, 149, 'index,create,update,delete', 1, 1, 'others', '58', '2025-03-11 20:30:00', '58', '2025-03-11 20:30:00'),
(197, 'Certificate', 'renewal/index', 'renewal', 'index', 'fa fa-calendar', 1152, 1, 2, 195, 'index,create,update,delete', 1, 1, 'others', '58', '2025-03-11 20:30:00', '58', '2025-03-16 20:30:00'),
(198, 'Subject', 'subject/index', 'subject', 'index', 'fa fa-address-book', 1162, 1, 2, 199, 'index,create,update,delete', 1, 1, 'others', '58', '2025-03-13 20:30:00', '58', '2025-03-13 20:30:00'),
(199, 'Time Table', '#', 'subject,subject-allocation,class-timing,time-table,view-time-table', '#', 'fa fa-clock-o', 1172, 1, 1, NULL, 'index', 1, 1, 'others', '58', '2025-03-13 20:30:00', '2', '2025-08-10 18:30:00'),
(200, 'Class Timing', 'class-timing/index', 'class-timing', 'index', 'fa fa-clock-o', 1182, 1, 2, 199, 'index,create,update,delete', 1, 1, 'others', '58', '2025-03-13 20:30:00', '58', '2025-03-13 20:30:00'),
(201, 'Subject Allocation', 'subject-allocation/index', 'subject-allocation', 'index', 'fa fa-bookmark', 1192, 1, 2, 199, 'index,create,update,delete', 1, 1, 'others', '58', '2025-03-13 20:30:00', '58', '2025-03-13 20:30:00'),
(202, 'Time Slots', 'time-table/index', 'time-table', 'index', 'fa fa-calendar-times-o', 1202, 1, 2, 199, 'index,create,update,delete', 1, 1, 'others', '58', '2025-03-13 20:30:00', '58', '2025-03-13 20:30:00'),
(203, 'View Time Table', 'view-time-table/index', 'view-time-table', 'index', 'fa fa-calendar', 1212, 1, 2, 199, 'index', 1, 1, 'others', '58', '2025-03-13 20:30:00', '58', '2025-03-13 20:30:00');




        

        





        

--
-- Indexes for dumped tables
--

--
-- Indexes for table `menu`
--
ALTER TABLE `menu`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `menu`
--
ALTER TABLE `menu`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=172;





        












--
-- Indexes for dumped tables
--

--
-- Indexes for table `menu`
--
ALTER TABLE `menu`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `menu`
--
ALTER TABLE `menu`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=136;


        
        --
        -- Indexes for dumped tables
        --
        
        --
        -- Indexes for table `menu`
        --
        ALTER TABLE `menu`
          ADD PRIMARY KEY (`id`);
        
        --
        -- AUTO_INCREMENT for dumped tables
        --
        
        --
        -- AUTO_INCREMENT for table `menu`
        --
        ALTER TABLE `menu`
          MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=114;



        
")->execute();
    }

}
