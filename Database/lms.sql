-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 26, 2025 at 04:06 AM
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
-- Database: `lms`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `admin_id` int(11) NOT NULL,
  `admin_name` varchar(255) NOT NULL,
  `admin_email` varchar(255) NOT NULL,
  `admin_pass` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`admin_id`, `admin_name`, `admin_email`, `admin_pass`) VALUES
(1, 'Admin Kumar', 'admin@gmail.com', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `assignment`
--

CREATE TABLE `assignment` (
  `assignment_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `due_date` date DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `assignment`
--

INSERT INTO `assignment` (`assignment_id`, `course_id`, `title`, `description`, `due_date`, `created_at`) VALUES
(9, 1, 'Assignment Test', 'Assignment Test', NULL, '2025-04-22 14:54:53'),
(11, 6, 'Assignment Title: Building Your First PHP Webpage', 'Objective:\r\nTo help students get familiar with the basics of PHP syntax, file structure, and server-side scripting by creating a simple dynamic webpage.\r\n\r\nDescription:\r\nIn this assignment, you are required to create a basic PHP webpage that includes the following elements:\r\n\r\nA form that collects the user\'s name and favorite programming language.\r\n\r\nPHP code to process the form and display a personalized greeting message.\r\n\r\nUse of at least two PHP variables, one if statement, and one loop (for or while).\r\n\r\nProper HTML structure (head, body, etc.).\r\n\r\nInstructions:\r\n\r\nSave your file as assignment1.php.\r\n\r\nUse only core PHP and HTML (no frameworks required).\r\n\r\nEnsure your code is well-indented and commented.\r\n\r\nTake a screenshot of your final output and submit it along with your PHP file.\r\n\r\nSubmission:\r\nPlease upload a ZIP file that contains:\r\n\r\nThe assignment1.php file\r\n\r\nA screenshot of your working webpage (screenshot.png or .jpg)', NULL, '2025-04-25 23:57:38');

-- --------------------------------------------------------

--
-- Table structure for table `course`
--

CREATE TABLE `course` (
  `course_id` int(11) NOT NULL,
  `course_name` text NOT NULL,
  `course_desc` text NOT NULL,
  `course_author` varchar(255) NOT NULL,
  `course_img` text NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `has_quiz` tinyint(1) DEFAULT 0,
  `has_assignment` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `course`
--

INSERT INTO `course` (`course_id`, `course_name`, `course_desc`, `course_author`, `course_img`, `category`, `has_quiz`, `has_assignment`) VALUES
(1, 'C# for Beginners', 'Learn C# from scratch with hands-on projects.', 'John Doee', '../image/courseimg/csharp1.jpg', 'C#', 0, 1),
(2, 'Mastering C# OOP', 'Object-oriented programming in C# explained clearly.', 'Jane Smith', '../image/courseimg/csharp2.jpg', 'C#', 0, 0),
(3, 'C# with Windows Forms', 'Build desktop apps using Windows Forms and C#.', 'Ali Khan', '../image/courseimg/csharp3.jpg', 'C#', 0, 0),
(4, 'C# ASP.NET Basics', 'Learn web development with C# and ASP.NET.', 'Sarah Lee', '../image/courseimg/csharp4.jpg', 'C#', 0, 0),
(5, 'C# Intermediate Projects', 'Apply your C# knowledge in practical projects.', 'David Kim', '../image/courseimg/csharp5.jpg', 'C#', 0, 0),
(6, 'PHP for Beginners', 'A beginner friendly guide to learn PHP.', 'Linda Ray', '../image/courseimg/php1.jpg', 'PHP', 1, 1),
(7, 'Build CMS with PHP', 'Create a content management system using PHP and MySQL.', 'Alex Turner', '../image/courseimg/php2.jpg', 'PHP', 0, 0),
(8, 'PHP OOP Masterclass', 'Learn object-oriented programming in PHP.', 'Michael Chen', '../image/courseimg/php3.jpg', 'PHP', 0, 0),
(9, 'PHP with Laravel', 'Start developing web apps with Laravel framework.', 'Sara Singh', '../image/courseimg/php4.jpg', 'PHP', 0, 0),
(10, 'PHP and MySQL', 'Learn backend development with PHP and MySQL.', 'Daniel Hoang', '../image/courseimg/php5.jpg', 'PHP', 0, 0),
(11, 'Python for Everybody', 'Introductory course to Python with real-world examples.', 'Tim Cook', '../image/courseimg/python1.jpg', 'Python', 0, 0),
(12, 'Python Data Analysis', 'Use Python libraries like Pandas and NumPy.', 'Amelia Fox', '../image/courseimg/python2.jpg', 'Python', 0, 0),
(13, 'Web Dev with Django', 'Build web apps using Python and Django.', 'Ravi Mehta', '../image/courseimg/python3.jpg', 'Python', 0, 0),
(14, 'Python for Automation', 'Automate tasks using Python scripts.', 'Tina Nguyen', '../image/courseimg/python4.jpg', 'Python', 0, 0),
(15, 'Python OOP Projects', 'Learn object-oriented programming with Python projects.', 'Ethan Wood', '../image/courseimg/python5.jpg', 'Python', 0, 0),
(16, 'Java Programming Basics', 'Start learning Java from the ground up.', 'Sunil Patel', '../image/courseimg/java1.jpg', 'Java', 0, 0),
(17, 'Java with Spring Boot', 'Learn Java backend development with Spring Boot.', 'Ashley Brown', '../image/courseimg/java2.jpg', 'Java', 0, 0),
(18, 'Android Development with Java', 'Create Android apps using Java.', 'Rachel Green', '../image/courseimg/java3.jpg', 'Java', 0, 0),
(19, 'Java OOP Essentials', 'Master Java classes, objects, and more.', 'Tommy Tran', '../image/courseimg/java4.jpg', 'Java', 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `course_progress`
--

CREATE TABLE `course_progress` (
  `progress_id` int(11) NOT NULL,
  `stu_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `status` enum('not_started','in_progress','completed') NOT NULL,
  `completion_date` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `course_progress`
--

INSERT INTO `course_progress` (`progress_id`, `stu_id`, `course_id`, `status`, `completion_date`) VALUES
(4, 183, 13, 'completed', NULL),
(5, 183, 1, 'completed', NULL),
(6, 183, 18, 'completed', NULL),
(7, 183, 9, 'completed', NULL),
(9, 183, 17, 'not_started', NULL),
(12, 171, 6, 'completed', NULL),
(13, 171, 1, 'not_started', NULL),
(15, 171, 8, 'not_started', NULL),
(16, 171, 19, 'not_started', NULL),
(17, 184, 1, 'not_started', NULL),
(18, 185, 1, 'not_started', NULL),
(19, 183, 19, 'completed', NULL),
(21, 183, 19, 'not_started', NULL),
(26, 183, 6, 'completed', NULL),
(31, 185, 6, 'completed', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `course_rq`
--

CREATE TABLE `course_rq` (
  `rq_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `stu_id` int(11) NOT NULL,
  `rq_status` varchar(255) NOT NULL,
  `rq_date` date NOT NULL DEFAULT curdate()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `course_rq`
--

INSERT INTO `course_rq` (`rq_id`, `course_id`, `stu_id`, `rq_status`, `rq_date`) VALUES
(354, 13, 183, 'approved', '2025-04-18'),
(355, 1, 183, 'approved', '2025-04-19'),
(356, 18, 183, 'approved', '2025-04-20'),
(357, 9, 183, 'approved', '2025-04-20'),
(358, 17, 183, 'approved', '2025-04-20'),
(362, 6, 171, 'approved', '2025-04-20'),
(490, 1, 171, 'approved', '2025-04-20'),
(491, 19, 171, 'approved', '2025-04-20'),
(492, 18, 171, 'rejected', '2025-04-20'),
(493, 10, 171, 'approved', '2025-04-20'),
(495, 8, 171, 'approved', '2025-04-22'),
(496, 14, 171, 'approved', '2025-04-22'),
(497, 17, 171, 'approved', '2025-04-22'),
(498, 1, 184, 'approved', '2025-04-22'),
(499, 1, 185, 'approved', '2025-04-22'),
(501, 19, 183, 'approved', '2025-04-24'),
(503, 6, 183, 'approved', '2025-04-25'),
(504, 6, 185, 'approved', '2025-04-25');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `f_id` int(11) NOT NULL,
  `f_content` text NOT NULL,
  `stu_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`f_id`, `f_content`, `stu_id`) VALUES
(1, 'The video tutorials were very clear and easy to follow.', 171),
(2, 'I learned how to build a full-stack app from scratch. Amazing course!', 172),
(3, 'Great explanations and real-world projects. Helped me land an internship.', 173),
(4, 'The design and pace of the lessons made learning fun and effective.', 174),
(5, 'Best course platform for learning web development from zero.', 176),
(6, 'Interactive coding exercises were super helpful for practicing.', 178),
(7, 'good course\r\n', 183);

-- --------------------------------------------------------

--
-- Table structure for table `lesson`
--

CREATE TABLE `lesson` (
  `lesson_id` int(11) NOT NULL,
  `lesson_name` text NOT NULL,
  `lesson_desc` text NOT NULL,
  `lesson_link` text NOT NULL,
  `course_id` int(11) NOT NULL,
  `course_name` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `lesson`
--

INSERT INTO `lesson` (`lesson_id`, `lesson_name`, `lesson_desc`, `lesson_link`, `course_id`, `course_name`) VALUES
(200, 'Getting Started with C#', 'Introduction to C# syntax and structure.', '../lessonvid/vid.mp4', 1, 'C# for Beginners'),
(201, 'Variables and Data Types', 'Understanding types and variables in C#.', '../lessonvid/csharp2.mp4', 1, 'C# for Beginners'),
(202, 'Conditionals and Loops', 'Using if-statements and loops in C#.', '../lessonvid/csharp3.mp4', 1, 'C# for Beginners'),
(203, 'Classes and Objects', 'Create and use classes and objects.', '../lessonvid/csharp4.mp4', 2, 'Mastering C# OOP'),
(204, 'Encapsulation and Inheritance', 'Learn core OOP concepts in C#.', '../lessonvid/csharp5.mp4', 2, 'Mastering C# OOP'),
(205, 'Polymorphism in C#', 'Understand runtime and compile-time polymorphism.', '../lessonvid/csharp6.mp4', 2, 'Mastering C# OOP'),
(206, 'Interfaces and Abstract Classes', 'Deep dive into advanced OOP with interfaces.', '../lessonvid/csharp7.mp4', 2, 'Mastering C# OOP'),
(207, 'Introduction to Windows Forms', 'Learn the basics of Windows Forms.', '../lessonvid/csharp8.mp4', 3, 'C# with Windows Forms'),
(208, 'Designing a Simple UI', 'Drag-and-drop controls in Visual Studio.', '../lessonvid/csharp9.mp4', 3, 'C# with Windows Forms'),
(209, 'ASP.NET Introduction', 'Overview of ASP.NET MVC and WebForms.', '../lessonvid/csharp10.mp4', 4, 'C# ASP.NET Basics'),
(210, 'Building a Web Page with C#', 'Create a basic web page with server-side logic.', '../lessonvid/csharp11.mp4', 4, 'C# ASP.NET Basics'),
(211, 'Form Handling in ASP.NET', 'Receive and process form data in web apps.', '../lessonvid/csharp12.mp4', 4, 'C# ASP.NET Basics'),
(212, 'Create a To-Do App', 'Build a simple task manager in C#.', '../lessonvid/csharp13.mp4', 5, 'Desktop C# Projects'),
(213, 'File I/O in Windows Forms', 'Read/write files using WinForms.', '../lessonvid/csharp14.mp4', 5, 'Desktop C# Projects'),
(214, 'Using DatagridView', 'Display and manage tabular data.', '../lessonvid/csharp15.mp4', 5, 'Desktop C# Projects'),
(215, 'Intro to PHP Syntax', 'Learn basic syntax rules in PHP.', '../lessonvid/php1.mp4', 6, 'PHP for Beginners'),
(216, 'Variables and Data Types', 'Understanding variables and data types in PHP.', '../lessonvid/php2.mp4', 6, 'PHP for Beginners'),
(217, 'Basic PHP Operators', 'Arithmetic and logical operators in PHP.', '../lessonvid/php3.mp4', 6, 'PHP for Beginners'),
(218, 'Setting up your CMS Project', 'Creating project folder and initializing files.', '../lessonvid/php4.mp4', 7, 'Build CMS with PHP'),
(219, 'Building the Admin Panel', 'Create a simple admin dashboard.', '../lessonvid/php5.mp4', 7, 'Build CMS with PHP'),
(220, 'Managing Posts with PHP', 'Add, edit, delete blog posts.', '../lessonvid/php6.mp4', 7, 'Build CMS with PHP'),
(221, 'User Authentication', 'Create login and registration system.', '../lessonvid/php7.mp4', 7, 'Build CMS with PHP'),
(222, 'Classes and Objects', 'Understand how to define and use classes in PHP.', '../lessonvid/php8.mp4', 8, 'PHP OOP Masterclass'),
(223, 'Constructors and Destructors', 'Lifecycle of a PHP object.', '../lessonvid/php9.mp4', 8, 'PHP OOP Masterclass'),
(224, 'Inheritance in PHP', 'Learn how to reuse code with inheritance.', '../lessonvid/php10.mp4', 8, 'PHP OOP Masterclass'),
(225, 'Installing Laravel', 'Install Laravel via Composer.', '../lessonvid/php11.mp4', 9, 'PHP with Laravel'),
(226, 'Routing Basics', 'Set up routes and controllers.', '../lessonvid/php12.mp4', 9, 'PHP with Laravel'),
(227, 'Connecting PHP with MySQL', 'Create database connection using PDO.', '../lessonvid/php13.mp4', 10, 'PHP and MySQL'),
(228, 'Executing SQL Queries', 'Use PHP to run SELECT, INSERT, UPDATE.', '../lessonvid/php14.mp4', 10, 'PHP and MySQL'),
(229, 'Building a Login Form', 'Simple user login using PHP and MySQL.', '../lessonvid/php15.mp4', 10, 'PHP and MySQL'),
(230, 'Installing Python', 'How to install Python and set up your environment.', '../lessonvid/python1.mp4', 11, 'Python for Everybody'),
(231, 'First Python Program', 'Write and run your first Python script.', '../lessonvid/python2.mp4', 11, 'Python for Everybody'),
(232, 'Conditionals and Loops', 'Control flow using if, for, while.', '../lessonvid/python3.mp4', 11, 'Python for Everybody'),
(233, 'Intro to Pandas', 'Getting started with Pandas library.', '../lessonvid/python4.mp4', 12, 'Python Data Analysis'),
(234, 'Cleaning Data with Pandas', 'Remove nulls, duplicates, and format data.', '../lessonvid/python5.mp4', 12, 'Python Data Analysis'),
(235, 'Using NumPy for Analysis', 'Efficient numerical computations using NumPy.', '../lessonvid/python6.mp4', 12, 'Python Data Analysis'),
(236, 'Basic Visualization with Matplotlib', 'Create plots and graphs from data.', '../lessonvid/python7.mp4', 12, 'Python Data Analysis'),
(237, 'Setting up Django Project', 'Create a Django project and app.', '../lessonvid/python8.mp4', 13, 'Web Dev with Django'),
(238, 'Django Models and Migrations', 'Define and migrate database models.', '../lessonvid/python9.mp4', 13, 'Web Dev with Django'),
(239, 'URL Routing and Views', 'Map URLs to views in Django.', '../lessonvid/python10.mp4', 13, 'Web Dev with Django'),
(240, 'Automating Files with Python', 'Use Python to rename and move files.', '../lessonvid/python11.mp4', 14, 'Python for Automation'),
(241, 'Web Scraping Basics', 'Extract data from websites using BeautifulSoup.', '../lessonvid/python12.mp4', 14, 'Python for Automation'),
(242, 'Scheduling Tasks', 'Run scripts on schedule with Python.', '../lessonvid/python13.mp4', 14, 'Python for Automation'),
(243, 'Project Setup with Classes', 'Create base classes for a Python project.', '../lessonvid/python14.mp4', 15, 'Python OOP Projects'),
(244, 'Building a Simple Game', 'Use OOP to build a CLI game.', '../lessonvid/python15.mp4', 15, 'Python OOP Projects'),
(245, 'Installing JDK and IDE', 'How to install Java Development Kit and use IntelliJ or Eclipse.', '../lessonvid/java1.mp4', 16, 'Java Programming Basics'),
(246, 'Hello World in Java', 'Your first Java program and basic syntax.', '../lessonvid/java2.mp4', 16, 'Java Programming Basics'),
(247, 'Java Variables and Data Types', 'Understand data types, variables, and casting.', '../lessonvid/java3.mp4', 16, 'Java Programming Basics'),
(248, 'Spring Boot Project Setup', 'Create a Spring Boot application.', '../lessonvid/java4.mp4', 17, 'Java with Spring Boot'),
(249, 'REST API with Spring Boot', 'Build your first RESTful API in Java.', '../lessonvid/java5.mp4', 17, 'Java with Spring Boot'),
(250, 'Connecting to Database', 'Use JPA and Hibernate with Spring Boot.', '../lessonvid/java6.mp4', 17, 'Java with Spring Boot'),
(251, 'Spring Boot Security Basics', 'Add simple authentication to your app.', '../lessonvid/java7.mp4', 17, 'Java with Spring Boot'),
(252, 'Setup Android Studio', 'Install and configure Android Studio.', '../lessonvid/java8.mp4', 18, 'Android Development with Java'),
(253, 'Your First Android App', 'Build a basic mobile app in Java.', '../lessonvid/java9.mp4', 18, 'Android Development with Java'),
(254, 'Using Activities and Intents', 'Navigate between screens with intents.', '../lessonvid/java10.mp4', 18, 'Android Development with Java'),
(255, 'Classes and Objects in Java', 'Learn how to define and use classes.', '../lessonvid/java11.mp4', 19, 'Java OOP Essentials'),
(256, 'Inheritance and Polymorphism', 'Understand OOP principles in Java.', '../lessonvid/java12.mp4', 19, 'Java OOP Essentials'),
(257, 'Encapsulation and Abstraction', 'Write clean and maintainable OOP code.', '../lessonvid/java13.mp4', 19, 'Java OOP Essentials'),
(258, 'Interfaces and Abstract Classes', 'Advanced OOP concepts for reusability.', '../lessonvid/java14.mp4', 19, 'Java OOP Essentials'),
(259, 'Building a Calculator App', 'Create a simple calculator using Java Swing.', '../lessonvid/java15.mp4', 20, 'Java Projects for Beginners'),
(260, 'To-Do List Project', 'Build a console-based to-do list manager.', '../lessonvid/java16.mp4', 20, 'Java Projects for Beginners'),
(261, 'one', 'đâsdasdasd', '../lessonvid/League of Legends (TM) Client 2025-03-27 16-25-48.mp4', 29, 'dffd'),
(262, 'sgdsdgsd', 'sdgsdgsdg', '../lessonvid/League of Legends (TM) Client 2025-03-27 16-25-48.mp4', 29, 'dffd'),
(263, 'ádasdas', 'đâsdasdasda', '../lessonvid/League of Legends (TM) Client 2025-03-27 16-25-48.mp4', 30, 'dffd'),
(264, 'ádasdas', 'đâsdasdasda', '../lessonvid/League of Legends (TM) Client 2025-03-27 16-25-48.mp4', 31, 'trỵh'),
(265, 'fasfasfas', 'fasfasfasf', '../lessonvid/League of Legends (TM) Client 2025-03-27 16-25-48.mp4', 31, 'trỵh'),
(266, 'two', 'ắdgdfg', '../lessonvid/117922-713330876_small.mp4', 37, '321'),
(267, 'ádasdas', 'đâsdasda', '../lessonvid/117922-713330876_small.mp4', 37, '321'),
(268, 'ưeqfwef', 'qưewef', '../lessonvid/117922-713330876_small.mp4', 39, 'SDFdsega'),
(269, 'qềwffe', 'qwefwef', '../lessonvid/', 39, 'SDFdsega');

-- --------------------------------------------------------

--
-- Table structure for table `lesson_progress`
--

CREATE TABLE `lesson_progress` (
  `progress_id` int(11) NOT NULL,
  `stu_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `lesson_id` int(11) NOT NULL,
  `status` enum('not_started','in_progress','completed') NOT NULL,
  `completion_date` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `lesson_progress`
--

INSERT INTO `lesson_progress` (`progress_id`, `stu_id`, `course_id`, `lesson_id`, `status`, `completion_date`) VALUES
(6, 183, 13, 237, 'completed', '2025-04-25 18:01:21'),
(7, 183, 13, 238, 'completed', '2025-04-25 18:01:23'),
(8, 183, 13, 239, 'completed', '2025-04-25 18:01:24'),
(9, 183, 1, 200, 'completed', '2025-04-19 15:12:02'),
(10, 183, 1, 201, 'completed', '2025-04-19 15:12:04'),
(11, 183, 1, 202, 'completed', '2025-04-19 15:12:06'),
(12, 183, 18, 252, 'completed', '2025-04-25 23:23:57'),
(14, 183, 18, 254, 'completed', '2025-04-25 23:23:54'),
(15, 183, 9, 225, 'completed', '2025-04-20 04:43:14'),
(16, 183, 9, 226, 'completed', '2025-04-20 04:43:16'),
(17, 183, 29, 261, 'completed', '2025-04-20 14:01:43'),
(18, 183, 29, 262, 'completed', '2025-04-20 14:02:05'),
(19, 183, 17, 248, 'completed', '2025-04-24 21:35:24'),
(20, 183, 17, 249, 'completed', '2025-04-24 21:35:26'),
(21, 183, 17, 250, 'completed', '2025-04-24 21:35:27'),
(22, 183, 17, 251, 'completed', '2025-04-24 21:35:29'),
(23, 183, 30, 263, 'completed', '2025-04-20 18:09:50'),
(24, 183, 31, 264, 'completed', '2025-04-20 18:44:43'),
(25, 183, 31, 265, 'completed', '2025-04-20 18:44:45'),
(26, 171, 6, 215, 'completed', '2025-04-20 19:54:29'),
(27, 171, 6, 216, 'completed', '2025-04-20 19:54:32'),
(28, 171, 6, 217, 'completed', '2025-04-20 19:54:33'),
(29, 171, 1, 200, 'completed', '2025-04-20 19:57:22'),
(30, 171, 1, 201, 'completed', '2025-04-20 19:57:24'),
(31, 171, 1, 202, 'completed', '2025-04-20 19:57:25'),
(32, 171, 8, 222, 'completed', '2025-04-22 10:06:04'),
(33, 171, 8, 223, 'not_started', NULL),
(34, 171, 8, 224, 'not_started', NULL),
(35, 171, 19, 255, 'not_started', NULL),
(36, 171, 19, 256, 'not_started', NULL),
(37, 171, 19, 257, 'not_started', NULL),
(38, 171, 19, 258, 'not_started', NULL),
(39, 184, 1, 200, 'completed', '2025-04-22 14:43:38'),
(40, 184, 1, 201, 'completed', '2025-04-22 14:43:40'),
(41, 184, 1, 202, 'completed', '2025-04-22 14:43:41'),
(42, 185, 1, 200, 'completed', '2025-04-22 14:52:30'),
(43, 185, 1, 201, 'completed', '2025-04-22 14:52:31'),
(44, 185, 1, 202, 'completed', '2025-04-22 14:52:35'),
(45, 183, 19, 255, 'completed', '2025-04-24 20:49:16'),
(46, 183, 19, 256, 'completed', '2025-04-24 20:49:17'),
(47, 183, 19, 257, 'completed', '2025-04-24 20:49:19'),
(48, 183, 19, 258, 'completed', '2025-04-24 20:49:20'),
(49, 183, 37, 266, 'completed', '2025-04-24 21:39:26'),
(50, 183, 37, 267, 'completed', '2025-04-24 21:39:30'),
(51, 183, 19, 255, 'not_started', NULL),
(52, 183, 19, 256, 'not_started', NULL),
(53, 183, 19, 257, 'not_started', NULL),
(54, 183, 19, 258, 'not_started', NULL),
(55, 183, 39, 268, 'completed', '2025-04-24 23:49:55'),
(56, 183, 39, 269, 'completed', '2025-04-24 23:49:56'),
(57, 185, 6, 215, 'completed', '2025-04-26 00:09:44'),
(58, 185, 6, 216, 'completed', '2025-04-26 00:09:53'),
(59, 185, 6, 217, 'completed', '2025-04-26 00:10:00'),
(63, 183, 6, 215, 'completed', '2025-04-26 00:49:24'),
(64, 183, 6, 216, 'completed', '2025-04-26 00:52:02'),
(65, 183, 6, 217, 'completed', '2025-04-26 00:52:05');

-- --------------------------------------------------------

--
-- Table structure for table `quiz`
--

CREATE TABLE `quiz` (
  `quiz_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `quiz_title` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `quiz`
--

INSERT INTO `quiz` (`quiz_id`, `course_id`, `quiz_title`, `created_at`) VALUES
(44, 6, 'PHP for Beginners – Quiz', '2025-04-25 23:57:38');

-- --------------------------------------------------------

--
-- Table structure for table `quiz_answer`
--

CREATE TABLE `quiz_answer` (
  `answer_id` int(11) NOT NULL,
  `question_id` int(11) NOT NULL,
  `answer_text` text NOT NULL,
  `is_correct` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `quiz_answer`
--

INSERT INTO `quiz_answer` (`answer_id`, `question_id`, `answer_text`, `is_correct`) VALUES
(233, 68, 'Personal Hypertext Processor', 0),
(234, 68, 'Private Hosting Protocol', 0),
(235, 68, 'PHP: Hypertext Preprocessor ', 1),
(236, 68, 'Programming Hyper Protocol', 0),
(237, 69, '&', 0),
(238, 69, '$', 1),
(239, 69, '#', 0),
(240, 70, 'With a colon :', 0),
(241, 70, 'With a period .', 0),
(242, 70, 'With a semicolon ;', 1),
(243, 70, 'With a comma ,', 0),
(244, 71, 'print()', 1),
(245, 71, 'display()', 0),
(246, 71, 'show()', 0),
(247, 71, 'text()', 0),
(248, 72, 'String', 0),
(249, 72, 'Integer', 0),
(250, 72, 'Float', 0),
(251, 72, 'Character', 1);

-- --------------------------------------------------------

--
-- Table structure for table `quiz_question`
--

CREATE TABLE `quiz_question` (
  `question_id` int(11) NOT NULL,
  `quiz_id` int(11) NOT NULL,
  `question_text` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `quiz_question`
--

INSERT INTO `quiz_question` (`question_id`, `quiz_id`, `question_text`) VALUES
(68, 44, 'What does PHP stand for?'),
(69, 44, 'Which symbol is used to declare a variable in PHP?'),
(70, 44, 'How do you end a statement in PHP?'),
(71, 44, 'Which of the following functions is used to output text in PHP?'),
(72, 44, 'Which of these data types is NOT supported in PHP?');

-- --------------------------------------------------------

--
-- Table structure for table `student`
--

CREATE TABLE `student` (
  `stu_id` int(11) NOT NULL,
  `stu_name` varchar(255) NOT NULL,
  `stu_email` varchar(255) NOT NULL,
  `stu_pass` varchar(255) NOT NULL,
  `stu_occ` varchar(255) NOT NULL,
  `stu_img` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `student`
--

INSERT INTO `student` (`stu_id`, `stu_name`, `stu_email`, `stu_pass`, `stu_occ`, `stu_img`) VALUES
(171, 'Captain Marvel', 'cap@example.com', '12345', '   Web Designer', '../image/stu/student2.jpg'),
(172, 'Ant Man', 'ant@example.com', '123456', ' Web Developer', '../image/stu/student4.jpg'),
(173, ' Dr Strange', 'doc@example.com', '123456', ' Web Developer', '../image/stu/student1.jpg'),
(174, 'Scarlet Witch', 'witch@example.com', '123456', 'Web Designer', '../image/stu/student3.jpg'),
(176, ' Shaktiman', 'shaktiman@ischool.com', '123456', 'Software ENgg', '../image/stu/skatiman.jpg'),
(178, ' Mario', 'mario@ischool.com', '1234567', ' Web Dev', '../image/stu/mario.jpg'),
(183, '  huy', 'huyrex2004@gmail.com', '123456', '  ', '../image/stu/Screenshot 2024-03-03 145449.png'),
(184, 'quan', 'quan@gmail.com', '123456', '', ''),
(185, 'hung', 'hung@gmail.com', '123456', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `student_assignment_submission`
--

CREATE TABLE `student_assignment_submission` (
  `submission_id` int(11) NOT NULL,
  `assignment_id` int(11) NOT NULL,
  `stu_id` int(11) NOT NULL,
  `file_link` text DEFAULT NULL,
  `submitted_at` datetime DEFAULT current_timestamp(),
  `grade` float DEFAULT NULL,
  `feedback` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `student_assignment_submission`
--

INSERT INTO `student_assignment_submission` (`submission_id`, `assignment_id`, `stu_id`, `file_link`, `submitted_at`, `grade`, `feedback`) VALUES
(10, 11, 183, '../uploads/assignments/assign_680bcea3025749.72706898.zip', '2025-04-26 01:04:19', NULL, NULL),
(11, 11, 185, '../uploads/assignments/assign_680c3ddc75cb12.99131750.sql', '2025-04-26 08:58:52', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `student_quiz_answer`
--

CREATE TABLE `student_quiz_answer` (
  `id` int(11) NOT NULL,
  `stu_id` int(11) NOT NULL,
  `quiz_id` int(11) NOT NULL,
  `question_id` int(11) NOT NULL,
  `answer_id` int(11) NOT NULL,
  `submitted_at` datetime DEFAULT current_timestamp(),
  `is_correct` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `student_quiz_result`
--

CREATE TABLE `student_quiz_result` (
  `result_id` int(11) NOT NULL,
  `quiz_id` int(11) NOT NULL,
  `stu_id` int(11) NOT NULL,
  `score` float NOT NULL,
  `attempt_date` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `assignment`
--
ALTER TABLE `assignment`
  ADD PRIMARY KEY (`assignment_id`),
  ADD KEY `course_id` (`course_id`);

--
-- Indexes for table `course`
--
ALTER TABLE `course`
  ADD PRIMARY KEY (`course_id`);

--
-- Indexes for table `course_progress`
--
ALTER TABLE `course_progress`
  ADD PRIMARY KEY (`progress_id`),
  ADD KEY `stu_id` (`stu_id`),
  ADD KEY `course_id` (`course_id`);

--
-- Indexes for table `course_rq`
--
ALTER TABLE `course_rq`
  ADD PRIMARY KEY (`rq_id`),
  ADD KEY `course_id` (`course_id`),
  ADD KEY `stu_id` (`stu_id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`f_id`),
  ADD KEY `fk_feedback_student` (`stu_id`);

--
-- Indexes for table `lesson`
--
ALTER TABLE `lesson`
  ADD PRIMARY KEY (`lesson_id`);

--
-- Indexes for table `lesson_progress`
--
ALTER TABLE `lesson_progress`
  ADD PRIMARY KEY (`progress_id`),
  ADD KEY `stu_id` (`stu_id`),
  ADD KEY `lesson_id` (`lesson_id`);

--
-- Indexes for table `quiz`
--
ALTER TABLE `quiz`
  ADD PRIMARY KEY (`quiz_id`),
  ADD KEY `course_id` (`course_id`);

--
-- Indexes for table `quiz_answer`
--
ALTER TABLE `quiz_answer`
  ADD PRIMARY KEY (`answer_id`),
  ADD KEY `question_id` (`question_id`);

--
-- Indexes for table `quiz_question`
--
ALTER TABLE `quiz_question`
  ADD PRIMARY KEY (`question_id`),
  ADD KEY `quiz_id` (`quiz_id`);

--
-- Indexes for table `student`
--
ALTER TABLE `student`
  ADD PRIMARY KEY (`stu_id`);

--
-- Indexes for table `student_assignment_submission`
--
ALTER TABLE `student_assignment_submission`
  ADD PRIMARY KEY (`submission_id`),
  ADD KEY `assignment_id` (`assignment_id`),
  ADD KEY `fk_stu_id` (`stu_id`);

--
-- Indexes for table `student_quiz_answer`
--
ALTER TABLE `student_quiz_answer`
  ADD PRIMARY KEY (`id`),
  ADD KEY `stu_id` (`stu_id`),
  ADD KEY `quiz_id` (`quiz_id`),
  ADD KEY `question_id` (`question_id`),
  ADD KEY `answer_id` (`answer_id`);

--
-- Indexes for table `student_quiz_result`
--
ALTER TABLE `student_quiz_result`
  ADD PRIMARY KEY (`result_id`),
  ADD KEY `quiz_id` (`quiz_id`),
  ADD KEY `stu_id` (`stu_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `assignment`
--
ALTER TABLE `assignment`
  MODIFY `assignment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `course`
--
ALTER TABLE `course`
  MODIFY `course_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `course_progress`
--
ALTER TABLE `course_progress`
  MODIFY `progress_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `course_rq`
--
ALTER TABLE `course_rq`
  MODIFY `rq_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=505;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `f_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `lesson`
--
ALTER TABLE `lesson`
  MODIFY `lesson_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=270;

--
-- AUTO_INCREMENT for table `lesson_progress`
--
ALTER TABLE `lesson_progress`
  MODIFY `progress_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=66;

--
-- AUTO_INCREMENT for table `quiz`
--
ALTER TABLE `quiz`
  MODIFY `quiz_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `quiz_answer`
--
ALTER TABLE `quiz_answer`
  MODIFY `answer_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=252;

--
-- AUTO_INCREMENT for table `quiz_question`
--
ALTER TABLE `quiz_question`
  MODIFY `question_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=73;

--
-- AUTO_INCREMENT for table `student`
--
ALTER TABLE `student`
  MODIFY `stu_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=186;

--
-- AUTO_INCREMENT for table `student_assignment_submission`
--
ALTER TABLE `student_assignment_submission`
  MODIFY `submission_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `student_quiz_answer`
--
ALTER TABLE `student_quiz_answer`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `student_quiz_result`
--
ALTER TABLE `student_quiz_result`
  MODIFY `result_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `assignment`
--
ALTER TABLE `assignment`
  ADD CONSTRAINT `assignment_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `course` (`course_id`) ON DELETE CASCADE;

--
-- Constraints for table `course_progress`
--
ALTER TABLE `course_progress`
  ADD CONSTRAINT `course_progress_ibfk_1` FOREIGN KEY (`stu_id`) REFERENCES `student` (`stu_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `course_progress_ibfk_2` FOREIGN KEY (`course_id`) REFERENCES `course` (`course_id`) ON DELETE CASCADE;

--
-- Constraints for table `course_rq`
--
ALTER TABLE `course_rq`
  ADD CONSTRAINT `course_rq_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `course` (`course_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `course_rq_ibfk_2` FOREIGN KEY (`stu_id`) REFERENCES `student` (`stu_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `feedback`
--
ALTER TABLE `feedback`
  ADD CONSTRAINT `fk_feedback_student` FOREIGN KEY (`stu_id`) REFERENCES `student` (`stu_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `lesson_progress`
--
ALTER TABLE `lesson_progress`
  ADD CONSTRAINT `lesson_progress_ibfk_1` FOREIGN KEY (`stu_id`) REFERENCES `student` (`stu_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `lesson_progress_ibfk_2` FOREIGN KEY (`lesson_id`) REFERENCES `lesson` (`lesson_id`) ON DELETE CASCADE;

--
-- Constraints for table `quiz`
--
ALTER TABLE `quiz`
  ADD CONSTRAINT `quiz_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `course` (`course_id`) ON DELETE CASCADE;

--
-- Constraints for table `quiz_answer`
--
ALTER TABLE `quiz_answer`
  ADD CONSTRAINT `quiz_answer_ibfk_1` FOREIGN KEY (`question_id`) REFERENCES `quiz_question` (`question_id`) ON DELETE CASCADE;

--
-- Constraints for table `quiz_question`
--
ALTER TABLE `quiz_question`
  ADD CONSTRAINT `quiz_question_ibfk_1` FOREIGN KEY (`quiz_id`) REFERENCES `quiz` (`quiz_id`) ON DELETE CASCADE;

--
-- Constraints for table `student_assignment_submission`
--
ALTER TABLE `student_assignment_submission`
  ADD CONSTRAINT `fk_stu_id` FOREIGN KEY (`stu_id`) REFERENCES `student` (`stu_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `student_assignment_submission_ibfk_1` FOREIGN KEY (`assignment_id`) REFERENCES `assignment` (`assignment_id`) ON DELETE CASCADE;

--
-- Constraints for table `student_quiz_answer`
--
ALTER TABLE `student_quiz_answer`
  ADD CONSTRAINT `student_quiz_answer_ibfk_1` FOREIGN KEY (`stu_id`) REFERENCES `student` (`stu_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `student_quiz_answer_ibfk_2` FOREIGN KEY (`quiz_id`) REFERENCES `quiz` (`quiz_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `student_quiz_answer_ibfk_3` FOREIGN KEY (`question_id`) REFERENCES `quiz_question` (`question_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `student_quiz_answer_ibfk_4` FOREIGN KEY (`answer_id`) REFERENCES `quiz_answer` (`answer_id`) ON DELETE CASCADE;

--
-- Constraints for table `student_quiz_result`
--
ALTER TABLE `student_quiz_result`
  ADD CONSTRAINT `student_quiz_result_ibfk_1` FOREIGN KEY (`quiz_id`) REFERENCES `quiz` (`quiz_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `student_quiz_result_ibfk_2` FOREIGN KEY (`stu_id`) REFERENCES `course_progress` (`stu_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
