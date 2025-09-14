-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 13, 2023 at 08:38 AM
-- Server version: 10.4.21-MariaDB
-- PHP Version: 8.0.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `saloon`
--

-- --------------------------------------------------------

--
-- Table structure for table `add_busniess_account`
--

CREATE TABLE `add_busniess_account` (
  `BusniessCode` int(11) NOT NULL,
  `Name` varchar(100) NOT NULL,
  `BusniessName` varchar(100) NOT NULL,
  `Phone` varchar(100) NOT NULL,
  `CNIC` varchar(100) NOT NULL,
  `Status` varchar(100) NOT NULL,
  `Address` varchar(100) NOT NULL,
  `Email` varchar(100) NOT NULL,
  `City` varchar(100) NOT NULL,
  `Type` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `add_busniess_account`
--

INSERT INTO `add_busniess_account` (`BusniessCode`, `Name`, `BusniessName`, `Phone`, `CNIC`, `Status`, `Address`, `Email`, `City`, `Type`) VALUES
(1, 'Adnan Zaheerq', 'Adnan Saloon', '0000-0000000', '00000-1111111-0', 'Active', 'abcd', 'adnan123@gmail.com', 'Larkana', 'Gym Management System'),
(2, '', 'Hh', '0900-7860198', '00000-0000000-0', '', 'abcd', 'admin@gmail.com', 'lahoreq', 'lh'),
(3, '', 'Note Books', '0304-9379581', '35202-1111055-5', '', 'sdd', 'l1f17bscso0611@ucp.edu.pk', 'lahore', '4'),
(4, 'muhammd hamza', 'Note Books', '0304-9379581', '00000-1111111-0', '', 'abcd', 'l1f17bscs0611@ucp.edu.pk', 'Karachi', ''),
(5, 'Muhammad Hamza', 'fish', '0302-4067944', '00000-1111111-0', '', 'acd', 'mian.sultan39@gmail.com', 'lahore', ''),
(6, 'muhammd hamza', 'sodia', '0304-9379581', '00000-1111111-0', '', 'abcd_from_lahore', 'sodia12@gmail.com', 'lahore', ''),
(7, 'Eshu', 'Bajwa Store', '0000-0000000', '00000-1111111-0', '', 'bacd', 'eshu12@gmail.com', 'Lahore', 'Gym Management System'),
(8, 'Muhammad Hamza', 'Reckon', '0304-9379581', '00000-1111111-0', '', 'abcdd', 'l1f17bscs0611@ucp.edu.pk', 'Karachi', ''),
(9, 'Muhammad Hamza', 'HAMZA', '0900-7860198', '00000-1111111-0', '', 'abcd_hamza_saloon', 'hjutt628@gmail.com', 'lahore', 'Salon Management System'),
(10, 'Muhammad Hamza', 'HAMZA', '0900-7860198', '00000-1111111-0', '', 'abcd_hamza_saloon', 'hjutt628@gmail.com', 'lahore', 'Salon Management System'),
(11, 'Muhammad Hamza', 'HAMZA', '0900-7860198', '00000-1111111-0', '', 'abcd_hamza_saloon', 'hjutt628@gmail.com', 'lahore', 'Salon Management System'),
(12, 'Hassan', 'Hassan Saloon', '0900-7860198', '00000-1111111-0', '', 'abcd', 'hassan@gmail.com', 'Lahore', 'Gym Management System'),
(13, 'Muhammad Hamza', 'Muhammad_Hamxa_Saloon', '0900-0000000', '00000-1111111-0', '', 'abcd_lahore', 'muhammadhamza@gmail.com', 'Lahore', 'Gym Management System'),
(14, 'Muhammad Hamza', 'Muhammad_Hzama_Saloon', '0900-0000000', '00000-1111111-0', '', 'abcd_lahore_punjab', 'muhammadhamza@gmail.com', 'Lahore', 'Gym Management System'),
(15, 'Ramsha', 'Ramsha_Saloon', '0900-7860198', '00000-1111111-0', '', 'abcd_lahore_saloon', 'ramsha12@gmail.com', 'lahore', 'Salon Management System'),
(16, 'Hamza', 'Notes Book Urdu Bazar', '0304-9379581', '00000-1111111-0', '', 'abcd', 'hamza@gmail.com', 'Lahre', 'Gym Management System'),
(17, 'Ali Baba', 'Tyer Shop', '0900-7860198', '00000-1111111-0', '', 'abcd', 'ali1@gmail.com', 'Lahr', 'Club Management System'),
(18, 'Haris', 'notes_books', '0900-0000000', '00000-1111111-0', '', 'sxdq', 'haris@mail.com', 'lahore', 'Retail Management System'),
(19, 'Mirza Sultan', 'Sultan_Saloon', '0900-0000000', '00000-1111111-0', '', 'Johar town', 'mirzasultan@gmail.com', 'Lahore', ''),
(20, 'Muhammad Hamza', 'Busniess', '0000-0000000', '00000-0000000-0', '', 'abbs', 'hjutt628@gmail.com', 'Lahore', 'Retail Management System'),
(21, 'Haasan', 'Hassan Gym', '0000-0000000', '00000-0000000-0', '', 'abcd', 'hassan@gmail.com', 'Lala Musa', 'Gym Management System'),
(22, 'Fiiza', 'fiza', '0000-0000000', '00000-0000000-0', '', 'abcd', 'fiza12@gmail.com', 'Peshawar', 'Salon Management System'),
(23, 'Haris_Ali', 'Hafiz Haris', '0000-0000000', '00000-0000000-0', '', 'acd', 'hafiz@gmail.com', 'Gujranwala', 'Gym Management System'),
(24, 'Abu Bakar', 'H-Tech Supports', '0900-0000000', '00000-1111111-0', '', 'abcd', 'abu_bakar@gmail.com', 'Lahore', 'Club Management System'),
(25, 'uzaidq', 'uzaid saloon', '0000-0000000', '00000-1111111-0', 'Trial', 'abcs', 'uzaid@gmail.com', 'Lahore', 'Retail Management System'),
(55, 'Fiiza Bukhari', 'Content Writer', '0789-7987987', '35202-9867876-6', '', 'lahore punjab pakistan', 'fizabukhari12@gmail.com', 'Peshawar', 'Salon Management System'),
(56, 'ALi', 'ali', '0326-4027897', '35202-2829303-1', '', 'hasilpure punjab', 'ali_akbar129@gmail.com', 'Hasilpur', 'Retail Management System'),
(57, 'Haris_Ali_kasuri', 'Hafiz Haris', '0304-9597981', '35202-8787162-7', '', 'gujranwala punjab', 'hafizkasuri12@gmail.com', 'Gujranwala', 'Gym Management System'),
(58, 'Ali Hamza', 'HamzaAliSaloon', '0203-9494793', '35202-4847387-3', '', 'lahore', 'alihamza12@gmail.com', 'Gujranwala', 'Retail Management System'),
(59, 'Muhammad Hamza', 'jja ali', '0304-9379581', '0', '', 'abc', 'hjutt628@gmail.com', 'Hyderabad', 'Practice Management System'),
(601, 'Eshu', 'Bajwa Store', '0000-0000000', '00000-1111111-0', '', 'SMC SN', 'eshu1209@gmail.com', 'Lahore', 'Gym Management System'),
(602, 'Abu Bakar', 'H-Tech', '0900-0000000', '00000-1111111-0', '', 'lahore', 'abu_bakar329@gmail.com', 'Lahore', 'Club Management System'),
(603, 'Adnan Zaheerq', 'Adnan pk', '0900-0000000', '00000-1111111-0', '', 'abcd', 'adnan123@gmail.com', 'Larkana', 'Salon Management System'),
(604, 'Adnan Uncle', 'Adnan pk', '0900-0000000', '00000-1111111-0', '', 'abcd', 'adnanz1@gmail.com', 'Faisalabad', 'Salon Management System'),
(605, 'Burhan Baig ', 'Burhan Baig saloon', '0900-0000000', '00000-1111111-0', 'Active', 'abcs', 'burhanbaig@gmail.com', 'Rawalpindi', 'Gym Management System'),
(606, 'Burhan Baig', 'Aliza Saloom', '0000000001', '00000-1111111-0', '', 'abcs', 'burhanbaig@gmail.com', 'Rawalpindi', 'Salon Management System'),
(607, 'Muhammad Hamza', 'Hamza Copis House', '0304-9379581', '35202-1111055-3', 'Active', 'abcde', 'hjutt628@gmail.com', 'Lahore', 'Salon Management System'),
(608, 'Muhammad Hamza', 'Hamza Copis House', '0304-9379581', '35202-1111055-3', 'Active', 'abcde', 'hjutt628@gmail.com', 'Lahore', 'Salon Management System'),
(609, 'Muhammad Hamza', 'Hamza Copis House', '0304-9379581', '35202-1111055-3', 'Active', 'abcde', 'hjutt628@gmail.com', 'Lahore', 'Salon Management System'),
(610, 'Muhammad Hamza', 'Hamza Copis House', '0304-9379581', '35202-1111055-3', 'Active', 'abcde', 'hjutt628@gmail.com', 'Lahore', 'Salon Management System'),
(611, 'Muhammad Hamza', 'Hamza Copis House', '0304-9379581', '35202-1111055-3', 'Active', 'abcde', 'hjutt628@gmail.com', 'Lahore', 'Salon Management System'),
(612, 'Muhammad Hamza', 'Hamza Copis House', '0304-9379581', '35202-1111055-3', 'Active', 'abcde', 'hjutt628@gmail.com', 'Lahore', 'Salon Management System'),
(613, 'Muhammad Hamza', 'Hamza Copis House', '0304-9379581', '35202-1111055-3', 'Active', 'abcde', 'hjutt628@gmail.com', 'Lahore', 'Salon Management System'),
(614, 'Muhammad Hamza', 'Hamza Copis House lahore', '0304-9379581', '35202-1111055-3', 'Active', 'abcde', 'jutthamza527@gmail.com', 'Lahore', 'Salon Management System'),
(615, 'Muhammad Hamza', 'Hamza Copis House lahore', '0304-9379581', '35202-1111055-3', 'Active', 'abcde', 'jutthamza527@gmail.com', 'Lahore', 'Salon Management System'),
(616, 'Muhammad Hamza', 'Hamza Copis House lahore', '0304-9379581', '35202-1111055-3', 'Active', 'abcde', 'jutthamza527@gmail.com', 'Lahore', 'Salon Management System'),
(617, 'Muhammad Hamza', 'Hamza Copis House lahore', '0304-9379581', '35202-1111055-3', 'Active', 'abcde', 'jutthamza527@gmail.com', 'Lahore', 'Salon Management System'),
(618, 'Muhammad Hamza', 'Hamza Copis House lahore', '0304-9379581', '35202-1111055-3', 'Active', 'abcde', 'jutthamza527@gmail.com', 'Lahore', 'Salon Management System'),
(619, 'Muhammad Hamza', 'Hamza Copis House lahore', '0304-9379581', '35202-1111055-3', 'Active', 'abcde', 'jutthamza527@gmail.com', 'Lahore', 'Salon Management System'),
(620, 'Muhammad Ahmed', 'Ahmed Notes Book Karachi', '0900-0000000', '09090-0923983-8', 'Active', 'abcd', 'ahmed_1@gmail.com', 'Karachi', 'Salon Management System'),
(621, 'Mujhaid ', 'Online Daraz Selling ', '0321-9098909', '35202-0909090-9', 'Trial', 'sahiwal punjab', 'mujhaid12@gmail.com', 'Lahore', 'Salon Management System'),
(622, 'Mujhaid ', 'Online Daraz Selling ', '0321-9098909', '35202-0909090-9', 'Trial', 'sahiwal punjab', 'mujhaid12@gmail.com', 'Lahore', 'Salon Management System'),
(623, 'Azah Qadir', 'Amazon Selling', '0898-8898989', '09090-9090909-0', 'Select Status', 'pakistan', 'anzahqadir12@gmail.com', 'Lodhran', 'Gym Management System'),
(624, 'Laiqa Ali', 'Virtual Assistant', '0909-0873748', '12345-6789443-2', 'Select Status', 'lahore punjab pakistan', 'laiqaali350@gmail.com', 'Gujranwala', 'Gym Management System');

-- --------------------------------------------------------

--
-- Table structure for table `add_customers`
--

CREATE TABLE `add_customers` (
  `Status` varchar(255) NOT NULL,
  `CustomerID` int(11) NOT NULL,
  `CustomerName` varchar(100) NOT NULL,
  `Gender` varchar(100) NOT NULL,
  `DateofBirth` varchar(100) NOT NULL,
  `Age` varchar(100) NOT NULL,
  `Phone` varchar(100) NOT NULL,
  `Email` varchar(100) NOT NULL,
  `Cnic` varchar(100) NOT NULL,
  `Address` varchar(1000) NOT NULL,
  `Speciallist` varchar(1000) NOT NULL,
  `Referredby` varchar(100) NOT NULL,
  `Tag` varchar(255) NOT NULL,
  `is_deleted` int(11) NOT NULL,
  `BusniessId` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `add_customers`
--

INSERT INTO `add_customers` (`Status`, `CustomerID`, `CustomerName`, `Gender`, `DateofBirth`, `Age`, `Phone`, `Email`, `Cnic`, `Address`, `Speciallist`, `Referredby`, `Tag`, `is_deleted`, `BusniessId`) VALUES
('', 1, 'Anzah', 'Male', '1999-11-30', '23', '032217738378', 'anzahkhan12@gmail.com', '353038328937923', 'abcd_lahore', 'IT-Supports', 'Muhammad Hamza1', '03484783', 0, 601),
('', 1, 'salaika', 'Female', '1999-11-12', '23', '083883847757', 'salika1234@gmail.com', '3520212345677', 'lahore ucp', 'Coding', 'Hamza', '098797', 0, 624),
('', 16, 'Akbar', 'Male', '2222-01-22', '23', '0900-7860198', 'akbar@gmail.com', '00000-1111111-0', 'abcd', 'web', 'Hamza', '0', 0, 33),
('', 17, 'Zuni', 'Female', '1999-03-01', '21', '0900-7860198', 'zuni12@gmail.com', '00000-1111111-0', 'abcd', 'Saloon', 'Hamza', '321', 0, 37),
('', 18, 'Hamza', 'Male', '1999-04-01', '22', '0900-7860198', 'hamza@gmail.com', '00000-1111111-0', 'abcd', 'web', 'ALi', '23', 0, 30),
('', 19, 'Rizwan', 'Male', '1199-03-01', '65', '0900-7860198', 'rizwan12@gmail.com', '00000-1111111-0', 'abcd', 'Wb', 'Hamza', '34', 0, 41),
('', 20, 'Ali Raza', 'Male', '1999-03-11', '67', '0900-7860198', 'aliraza@gmail.com', '00000-1111111-0', 'abcd', 'web', 'ali', '9', 0, 41),
('', 22, 'Zuni Malik', 'Female', '1999-11-25', '27', '0900-0000000', 'zuni@gmail.com', '00000-1111111-0', 'abcd_lahore_pak', 'Web', 'Hamza', '991', 0, 13),
('', 23, 'Hassan', 'Male', '1998-05-15', '25', '0900-7860198', 'hassan@gmail.com', '00000-1111111-0', 'abcd', 'web', 'hamza', '876', 0, 41),
('', 24, 'Hamza', 'Male', '1999-05-25', '35', '0900-0000000', 'hamza123@gmail.com', '00000-1111111-0', 'abcd', 'Web', 'Ali', '87', 0, 31),
('', 26, 'Hassan', 'Male', '1988-01-02', '25', '0900-7860198', 'hassan@gmail.com', '00000-1111111-0', 'abcd', 'web developemnt', 'HAMXA', '12345', 0, 38),
('', 30, 'Ali', 'Male', '1999-05-30', '35', '0900-0000000', 'ali123@gmail.com', '00000-1111111-0', 'abcd1', 'Web', 'Hamza', '981', 0, 43),
('', 33, 'Uzair', 'Male', '2022-07-25', '24', '0900-0000000', 'uzair@gmail.com', '00000-1111111-0', 'abcd', 'web', 'hamza', '87', 0, 13),
('', 34, 'Hassan Ali', 'Male', '2022-09-07', '23', '0900-0000000', 'hassan12@gmail.com', '00000-1111111-0', 'abcd', 'web', 'hamza', '917', 0, 13),
('', 35, 'Adnan Zaheer', 'Male', '2017-09-04', '54', '0900-0000000', 'adnan@gmail.com', '00000-1111111-0', 'abcd_fasl', 'Php', 'Muhammad Hamza', '80988', 0, 13),
('', 36, 'Uzair', 'Male', '1997-09-23', '25', '0900-0000000', 'uzair@gmail.com', '00000-1111111-0', 'abcd_khanywal', 'sqa', 'hamza1', '12', 0, 13),
('', 37, 'Uzair', 'Male', '1997-09-23', '25', '0900-0000000', 'uzair@gmail.com', '00000-1111111-0', 'abcd_khanywal', 'sqa', 'hamza1', '12', 0, 13),
('', 38, 'Aliza', 'Female', '2022-10-23', '21', '0909-9999999', 'aliza123@gmail.com', '00000-1111111-0', 'pattoki', 'web', 'Hamza', '9090909', 0, 13),
('', 39, 'Shakeela', 'Female', '2022-09-23', '1', '0900-0000000', 'shakeela@gmail.com', '00000-1111111-0', 'avddd', 'web', 'Hamza', '8997', 1, 13),
('', 40, 'Hassan Chopra', 'Male', '1995-09-07', '28', '0900-0000000', 'hassanchopra@gmail.com', '00000-1111111-0', 'abcd', 'web', 'Hamza', '98777', 0, 13),
('', 41, 'Uzair Kham', 'Male', '1999-02-12', '23', '0900-0000000', 'uzair@gmail.com', '00000-1111111-0', 'abcd', 'Sqa', 'Hamza', '877', 0, 602),
('', 42, 'Ayesha', 'Female', '2022-02-03', '19', '0900-0000000', 'ayesha@gmail.com', '00000-1111111-0', 'abcd', 'we', 'Hamza08755', '876655', 0, 602),
('', 43, 'Laiba', 'Female', '2001-02-12', '21', '0900-0000000', 'laiba@gmail.com', '00000-1111111-0', 'abcd_lahore', 'web', 'Hamza', '9877', 1, 13),
('', 43, 'laiqa', 'Female', '2023-01-26', '23', '0900-0000000', 'laiqa@gmail.com', '00000-1111111-0', 'abcd', 'web', 'Haza', 'H-Transplant', 1, 602),
('', 44, 'Uzaid', 'Others', '1999-11-02', '25', '0304-9379581', 'uzaid@gmail.com', '00000-1111111-0', 'abcs', 'web', 'Ali', '898230', 1, 13),
('', 45, 'Ramsha', 'Others', '2022-12-30', '27', '0900-0000000', 'rmash1@gmail.com', '00000-1111111-0', 'abcss', 'Makeup', 'Hamza', 'Hair Transplant', 0, 13),
('', 46, 'iqra ali', 'Female', '2022-12-31', '26', '0000-0000000', 'iqra12@gmail.com', '00000-1111111-0', 'abcd', 'beauty', 'Hamza ali', '98989', 0, 603),
('', 47, 'aroooj', 'Female', '1988-02-05', '35', '0900-7860198', 'arooj132@gmail.com', '00000-1111111-0', 'abcd', 'Web Series', 'Hamza2', 'Hair Color', 0, 13),
('', 48, 'AROOJ Fatima', 'Female', '2023-01-26', '27', '0900-0000000', 'arooj@gmail.com', '00000-1111111-0', 'abcc', 'spa', 'hamza', 'H-Transplant', 1, 13),
('', 49, 'jahngher', 'Male', '1996-01-01', '28', '0000-0000000', 'jahangher@gmail.com', '00000-0000000-0', 'abcd', 'spa', 'Hamza', 'H-Transplant', 0, 13),
('', 50, 'Ammara', 'Female', '2023-05-12', '23', '083924928492', 'ammaramufti12@gmail.com', '88343-4837487-4', 'lahore punjab', 'Nail Paint', 'Hamza', 'Haza289e', 0, 13),
('', 51, 'Ammara', 'Female', '2023-05-12', '23', '083924928492', 'ammaramufti12@gmail.com', '88343-4837487-4', 'lahore punjab', 'Nail Paint', 'Hamza', 'Haza289e', 0, 13),
('', 52, 'hanmza', 'Male', '2023-05-12', '23', '489238492232', 'hamza123@gmail.com', '948294892042042', 'abcd lahore', 'web', 'hamza', 'jwsjd', 0, 13),
('', 53, 'Ahsan', 'Male', '2023-05-12', '23', '0493-0490349', 'Ahsan123@gmil.com', '02049-2048290-4', 'aknak', 'Security', 'Muhammad Hamza ', 'Alpha', 0, 13),
('', 54, 'Ahsan', 'Male', '2023-05-12', '23', '0493-0490349', 'Ahsan123@gmil.com', '02049-2048290-4', 'aknak', 'Security', 'Muhammad Hamza ', 'Alpha', 0, 13),
('', 55, 'Ahsan', 'Male', '2023-05-12', '23', '0493-0490349', 'Ahsan123@gmil.com', '02049-2048290-4', 'aknak', 'Security', 'Muhammad Hamza ', 'Alpha', 0, 13),
('', 56, 'Ahsan', 'Male', '2023-05-12', '23', '0493-0490349', 'Ahsan123@gmil.com', '02049-2048290-4', 'aknak', 'Security', 'Muhammad Hamza ', 'Alpha', 0, 13),
('', 57, 'lisha', 'Female', '2023-05-12', '23', '8928-5902850', 'lisha@gmail.co', '49284-9284298-4', 'abcd', 'spa', 'ali', '0jw8', 0, 13),
('', 58, 'lisha', 'Female', '2023-05-12', '23', '8928-5902850', 'lisha@gmail.co', '49284-9284298-4', 'abcd', 'spa', 'ali', '0jw8', 0, 13),
('', 59, 'lisha', 'Female', '2023-05-12', '23', '8928-5902850', 'lisha@gmail.co', '49284-9284298-4', 'abcd', 'spa', 'ali', '0jw8', 0, 13),
('', 60, 'lisha', 'Female', '2023-05-12', '23', '8928-5902850', 'lisha@gmail.co', '49284-9284298-4', 'abcd', 'spa', 'ali', '0jw8', 0, 13);

-- --------------------------------------------------------

--
-- Table structure for table `add_user`
--

CREATE TABLE `add_user` (
  `ID` int(11) NOT NULL,
  `Name` varchar(50) NOT NULL,
  `Gender` varchar(25) NOT NULL,
  `Phone` varchar(50) NOT NULL,
  `Address` varchar(100) NOT NULL,
  `CNIC` varchar(35) NOT NULL,
  `Email` varchar(50) NOT NULL,
  `Password` varchar(50) NOT NULL,
  `ConfirmPassword` varchar(50) NOT NULL,
  `Role` varchar(50) NOT NULL,
  `SpecialistUser` varchar(50) NOT NULL,
  `is_deleted` int(11) NOT NULL,
  `BusniessId` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `add_user`
--

INSERT INTO `add_user` (`ID`, `Name`, `Gender`, `Phone`, `Address`, `CNIC`, `Email`, `Password`, `ConfirmPassword`, `Role`, `SpecialistUser`, `is_deleted`, `BusniessId`) VALUES
(1, 'Muhammad Hamza', '', '0302-4067944', '', '35202-1111055-5', 'admin@gmail.com', '123456', '123456', 'Super Admin', '', 0, 0),
(1, 'Fiiza Bukhari', 'Male', '0789-7987987', 'lahore punjab pakistan', '35202-9867876-6', 'fizabukhari12@gmail.com', 'Admin1234', 'Admin1234', 'Admin', '', 0, 55),
(1, 'ALi', 'Male', '0326-4027897', 'hasilpure punjab', '35202-2829303-1', 'ali_akbar129@gmail.com', 'Admin1234', 'Admin1234', 'Admin', '', 0, 56),
(1, 'Haris_Ali_kasuri', 'Male', '0304-9597981', 'gujranwala punjab', '35202-8787162-7', 'hafizkasuri12@gmail.com', 'Admin1234', 'Admin1234', 'Admin', '', 0, 57),
(1, 'Ali Hamza', 'Male', '0203-9494793', 'lahore', '35202-4847387-3', 'alihamza12@gmail.com', 'Admin1234', 'Admin1234', 'Super Admin', '', 0, 58),
(1, 'Eshu', 'Male', '0000-0000000', 'SMC SN', '00000-1111111-0', 'eshu1209@gmail.com', 'Admin1234', 'Admin1234', 'Super Admin', '', 0, 601),
(1, 'Abu Bakar', 'Male', '0900-0000000', 'lahore', '00000-1111111-0', 'abu_bakar329@gmail.com', 'Admin1234', 'Admin1234', 'Super Admin', '', 0, 602),
(1, 'Muhammad Hamza', 'Male', '0304-9379581', 'abcde', '35202-1111055-3', 'jutthamza527@gmail.com', 'Admin1234', 'Admin1234', 'Super Admin', '', 0, 619),
(1, 'Muhammad Ahmed', 'Male', '0900-0000000', 'abcd', '09090-0923983-8', 'ahmed_1@gmail.com', 'Admin1234', 'Admin1234', 'Super Admin', '', 0, 620),
(1, 'Mujhaid ', 'Male', '0321-9098909', 'sahiwal punjab', '35202-0909090-9', 'mujhaid12@gmail.com', 'Admin1234', 'Admin1234', 'Admin', '', 0, 621),
(1, 'Mujhaid ', 'Male', '0321-9098909', 'sahiwal punjab', '35202-0909090-9', 'mujhaid12@gmail.com', 'Admin1234', 'Admin1234', 'Admin', '', 0, 622),
(1, 'Azah Qadir', 'Male', '0898-8898989', 'LONDON', '09090-9090909-0', 'anzahqadir12@gmail.com', 'Admin1234', 'Admin1234', 'Admin', '', 0, 623),
(1, 'Laiqa Ali', 'Male', '0909-0873748', '3ah6re', '12345-6789443-2', 'laiqaali350@gmail.com', 'Admin1234', 'Admin1234', 'Admin', '', 0, 624),
(2, 'Ammara Mufti', 'Female', '0304-5885939', 'lahore punjab ', '09343-7483748-3', 'ammaramufti@gmail.com', 'Admin1234', 'Admin1234', 'Specialist', 'Tickets', 0, 601),
(2, 'salu bahi', 'Male', '4284-7284728', 'abcd', '47284-7198471-4', 'salu_bahi@gmail.com', '1234', '1234', 'Speciallist', '', 0, 619),
(2, 'salu80', 'Male', '7129-4712894', 'abcd', '29572-9572895-7', 'salu80@gmail.com', '1234', '1234', 'Speciallist', '', 0, 620),
(3, 'Mehak khan Hassan', 'Female', '0304-2788177', 'lahore cent ', '35203-0849292-8', 'mehakkhanhassan@gmail.com', 'Admin1234', 'Admin1234', 'Receptionlist', 'Appointment', 0, 601),
(3, 'salu81', 'male', '0900-7071721', 'abcd', '09871-977878-1', 'salu81@gmail.com', '1234', '1234', 'Receptionlist', '', 0, 620),
(4, 'salu82', 'male', '0900-878712', 'abcd', '90901-2839293-1', 'salu82@gmail.com', '1234', '1234', 'Accountant', '', 0, 620),
(29, 'Muhammad Hamza', 'mal', '0900-7860198', 'abcd', '00000-1111111-0', 'reckon@reckon.pk', '123', '123', 'Edit User', '', 0, 1),
(30, 'Muhammad Hamza', 'male', '0900-7860198', 'abcd', '00000-1111111-0', 'reckon@reckon.pk', '123', '123', 'View User', '', 0, 1),
(31, 'Shahzaib', 'male', '0900-7860198', 'abcd', '00000-1111111-0', 'reckon@reckon.pk', '123', '123', 'View User', '', 0, 3),
(32, 'Muhammad Hamza', 'male', '0900-7860198', 'abcd', '00000-1111111-0', 'reckon@reckon.pk', '123', '123', 'Edit User', '', 0, 2),
(33, 'Muhammad Hamza', 'male', '0900-7860198', 'acd', '00000-1111111-0', 'hamza@gmail.com', '123', '123', 'Add User', '', 0, 3),
(34, 'Muhammad Hamza', 'male', '0900-7860198', 'abcd', '00000-1111111-0', 'reckon@reckon.pk', '123', '123', 'Add User', '', 0, 1),
(35, 'Muhammad Hamza', 'male', '0900-7860198', 'abvd', '00000-1111111-0', 'zefi@gmail.com', '123', '123', 'View User', '', 0, 3),
(36, 'hamza', 'male', '0900-7860198', 'abcd', '00000-1111111-0', 'hamza@gmail.com', '123', '123', 'Edit User', '', 0, 2),
(37, 'Sultan jalal', 'male', '0900-0000000', 'abcd', '00000-1111111-0', 'sultan@gamil.com', '123', '123', 'Accountant', '', 0, 2),
(38, 'Hassan Ali Mirza', 'male', '0900-7860198', 'abcd', '00000-1111111-0', 'hassan@gmail.com', '123', '123', 'Speciallist', '', 0, 3),
(39, 'Hasseb', 'male', '0900-7860198', 'abcd', '00000-1111111-0', 'hassan@gmail.com', '123', '133', 'Receptionlist', '', 0, 1),
(40, 'Muhammad Hamza', 'male', '0900-7860198', 'Lahore ', '00000-1111111-0', 'hamza@gmail.com', '123', '123', 'Admin', '', 0, 1),
(41, 'Hussnian', 'male', '0900-0000000', 'acd', '00000-1111111-0', 'hussnain@gmail.com', '123', '123', 'Admin', '', 0, 2),
(43, 'Muhammad Hamza', '', '0900-0000000', 'abcd_lahore_punjab', '00000-1111111-0', 'muhammadhamza@gmail.com', '', '', '', '', 0, 32),
(46, 'Afaq', 'male', '0900-7860198', 'abcd', '00000-1111111-0', 'afaq12@gmail.com', '1234', '1234', 'Admin', '', 0, 38),
(47, 'Aliyan', 'Male', '0900-7860198', 'abcd', '00000-1111111-0', 'aliyan12@gmail.com', '1234', '1234', 'Super Admin', '', 0, 38),
(48, 'Hamza Mehboob ali', 'male', '0900-7860198', 'abcd', '00000-1111111-0', 'hamzamehboob@gmail.com', '1234`', '1234', 'Speciallist', '', 0, 38),
(49, 'Akbar Hussnian Sabro', 'male', '0900-7860198', 'abcd', '00000-1111111-0', 'akbar12@gmail.com', '1234', '1234', 'Accountant', '', 0, 38),
(51, 'Muhammad Hamza', 'Male', '0900-7860198', 'abcd_hamza_saloon', '00000-1111111-0', 'hjutt628@gmail.com', 'hamza1234', 'hamza1234', 'Super Admin', '', 0, 20),
(59, 'Muhammad Hamza', 'male', '0900-7860198', 'abcd', '00000-1111111-0', 'hamza@gmail.com', '1234', '1234', 'Admin', '', 0, 20),
(60, 'Hassan_ali', 'Male', '0900-7860198', 'abcd', '00000-1111111-0', 'hassan@gmail.com', 'admin123', 'admin123', 'Admin', '', 0, 30),
(61, 'Fiza', 'female', '0900-7860198', 'abcd', '00000-1111111-0', 'fizza12@gmail.com', '1234', '1234', 'Admin', '', 0, 41),
(62, 'Sultan Jalal ud Din ', 'others', '0900-7860198', 'From Uk', '00000-1111111-0', 'hafsa@gmail.com', '12334', '1234', 'Admin', '', 0, 41),
(63, 'Faiza', 'Female', '0900-0000000', 'abcd', '00000-1111111-0', 'faiza@gmail.com', '1234', '1234', 'Speciallist', '', 0, 2),
(64, 'Moiz', 'Mlae', '0900-0000000', 'abcd_efgh', '00000-1111111-0', 'moiz12@gmail.com', '1234', '1234', 'Speciallist', '', 0, 41),
(65, 'Aleeza', 'female', '0900-0000000', 'abcd', '00000-1111111-0', 'aleeza12@gmail.com', '1234', '1234', 'Accountant', '', 0, 41),
(66, 'muhammd hamza', 'Female', '0304-9379581', 'abcd_from_lahore', '00000-1111111-0', 'sodia12@gmail.com', 'Admin1234', 'Admin1234', 'Super Admin', '', 0, 13),
(69, 'Haseeb', 'male', '0900-0000000', 'abcd', '00000-1111111-0', 'haseeb@gmail.com', '1234', '1234', 'Speciallist', '', 0, 31),
(71, 'Mehmmod Hassan', 'male', '0900-0000000', 'abcdefg', '00000-1111111-0', 'mehmood12@gmail.com', '1234', '1234', 'Speciallist', '', 0, 13),
(82, 'Ali_Akbar', 'male', '0900-0000000', 'abcdd', '00000-1111111-0', 'ali_akbar@gmail.com', '1234', '1234', 'Receptionlist', 'Tickets', 0, 13),
(85, 'Mirza Sultan', 'Male', '0900-0000000', 'abcd', '00000-1111111-0', 'mirzasultan@gmail.com', 'Admin1234', 'Admin1234', 'Admin', '', 0, 43),
(86, 'Akbar', 'Male', '0900-0000000', 'abcd', '00000-1111111-0', 'akbarali1234@gmail.com', '1234', '1234', 'Speciallist', '', 0, 43),
(87, 'hamza', 'male', '0900-0000000', 'abcd', '00000-1111111-0', 'hamza@gmail.com', '12345', '12345', 'Speciallist', '', 0, 43),
(88, 'Hamza', 'Male', '0900-7860198', 'abcd', '00000-1111111-0', 'hamza1234@gmail.com', 'Admin1234', 'Admin1234', 'Admin', '', 0, 44),
(89, 'Muhammad Hamza', 'Male', '0304-9379581', 'abcdd', '00000-1111111-0', 'l1f17bscs0611@ucp.edu.pk', 'Admin1234', 'Admin1234', 'Admin', '', 0, 15),
(90, 'Muhammad Hamza', 'Male', '0302-4067944', 'acd', '00000-1111111-0', 'mian.sultan39@gmail.com', 'Admin1234', 'Admin1234', 'Admin', '', 0, 10),
(91, 'muhammd hamza', 'Male', '0304-9379581', 'abcd', '00000-1111111-0', 'l1f17bscs0611@ucp.edu.pk', 'Admin1234', 'Admin1234', 'Admin', '', 0, 8),
(92, 'Muhammad Hamza', 'Male', '0304-9394949', 'abcde', '00000-0000000-0', 'hjutt628@gmail.com', 'hamza1234', 'hamza1234', 'Admin', '', 0, 0),
(93, 'Mirza Sultan', 'Male', '0900-0000000', 'Johar town', '00000-1111111-0', 'mirzasultan@gmail.com', 'Admin1234', 'Admin1234', 'Admin', '', 0, 43),
(94, 'Ali Baba', 'Male', '0900-7860198', 'abcd', '00000-1111111-0', 'ali1@gmail.com', 'Admin1234', 'Admin1234', 'Admin', '', 0, 38),
(95, 'Hamza', 'Male', '0304-9379581', 'abcd', '00000-1111111-0', 'hamza@gmail.com', 'Admin1234', 'Admin1234', 'Admin', '', 0, 37),
(96, 'Haris', 'Male', '0900-0000000', 'sxdq', '00000-1111111-0', 'haris@mail.com', 'Admin1234', 'Admin1234', 'Admin', '', 0, 42),
(97, 'Muhammad Hamza', 'Male', '0000-0000000', 'abbs', '00000-0000000-0', 'hjutt628@gmail.com', 'hamza1234', 'hamza1234', 'Admin', '', 0, 53),
(98, 'Haasan', 'Male', '0000-0000000', 'abcd', '00000-0000000-0', 'hassan@gmail.com', 'Admin1234', 'Admin1234', 'Admin', '', 0, 54),
(99, 'Fiiza', 'Male', '0000-0000000', 'abcd', '00000-0000000-0', 'fiza12@gmail.com', 'Admin1234', 'Admin1234', 'Admin', '', 0, 55),
(100, 'Haris_Ali', 'Male', '0000-0000000', 'acd', '00000-0000000-0', 'hafiz@gmail.com', 'Admin1234', 'Admin1234', 'Admin', '', 0, 57),
(101, 'Ali Hamza', 'Male', '0000-0000000', 'avvvv', '00000-0000000-0', 'alihamza12@gmail.com', 'Admin1234', 'Admin1234', 'Admin', '', 0, 58),
(102, 'hamza', 'male', '0304-9379581', 'abcde', '00000-1111111-0', 'hjutt628@gmail.com', 'hamza1234', 'hamza1234', 'Admin', 'Tickets', 0, 13),
(104, 'Hamxa', 'male', '0304-9379581', 'abcd_lahore_saloon', '00000-1111111-0', 'hamxa@gmail.com', '12345', '12345', 'Speciallist', '', 0, 8),
(105, 'Adnan Zaheer', 'male', '0900-0000000', 'abcd', '00000-1111111-0', 'adnanz1@gmail.com', '12345', '12345', 'Accountant', 'Appointment', 0, 13),
(106, 'Aliza', 'female', '0900-0000000', 'abcd', '00000-1111111-0', 'aliza12@gmail.com', '12345', '12345', 'Admin', 'Appointment', 0, 13),
(107, 'Eshu', 'Male', '0000-0000000', 'bacd', '00000-1111111-0', 'eshu12@gmail.com', 'Admin1234', 'Admin1234', 'Super Admin', '', 0, 0),
(108, 'Abu Bakar', 'Male', '0900-0000000', 'abcd', '00000-1111111-0', 'abu_bakar@gmail.com', 'Admin1234', 'Admin1234', 'Super Admin', '', 0, 602),
(109, 'Hamza', 'male', '0900-7860198', 'abcd', '00000-1111111-0', 'hamza98@gmail.com', '1234', '1234', 'Speciallist', 'Appointment', 0, 602),
(110, 'Uzair Akbar', 'male', '0900-7860198', 'abcd_lahore', '00000-1111111-0', 'uzair_akbar@gmail.com', 'admin1234', 'admin1234', 'Accountant', 'Tickets', 0, 13),
(110, 'kaka', 'Male', '0976-7897787', 'ACK', '98885-7889755-6', 'kaka@gmail.com', '1234', '1234', 'Speciallist', 'Tickets', 0, 602),
(111, 'Adnan Zaheerq', 'Male', '0000-0000000', 'abcd', '00000-1111111-0', 'adnan123@gmail.com', 'Admin1234', 'Admin1234', 'Admin', '', 0, 0),
(112, 'uzaidq', 'Male', '0000-0000000', 'abcs', '00000-1111111-0', 'uzaid@gmail.com', 'Admin1234', 'Admin1234', 'Admin', '', 0, 0),
(113, 'Adnan Uncle', 'Male', '0900-0000000', 'abcd', '00000-1111111-0', 'adnanz1@gmail.com', 'Admin1234', 'Admin1234', 'Admin', '', 0, 604),
(114, 'Burhan Baig ', 'Male', '0900-0000000', 'abcs', '00000-1111111-0', 'burhanbaig@gmail.com', 'Admin1234', 'Admin1234', 'Admin', '', 0, 0),
(115, 'Adnan Zaheerq', 'Male', '0900-0000000', 'abcd', '00000-1111111-0', 'adnan123@gmail.com', 'Admin1234', 'Admin1234', 'Admin', '', 0, 603),
(116, 'Muhammad Hamza', 'Male', '0000000000', 'abc', '0', 'hjutt628@gmail.com', 'Admin1234', 'Admin1234', 'Admin', '', 0, 59),
(117, 'Burhan Baig', 'Male', '0000000001', 'abcs', '00000-1111111-0', 'burhanbaig@gmail.com', 'Admin1234', 'Admin1234', 'Admin', '', 0, 606),
(118, 'Muhammad Hamza', 'male', '0304-9379581', 'abcd', '00000-1111111-0', 'hamzajutt@gmail.com', 'Admin1234', 'Admin1234', 'Speciallist', '', 0, 603),
(119, 'Muhammad Hamza', 'Male', '0304-9379581', 'abcde', '00000-1111111-0', 'hamzajutt@gmail.com', '1234', '1234', '', '', 0, 13),
(120, 'Muhammad Hamza', 'Male', '0304-9379581', 'abcde', '35202-1111055-4', 'hamzajutt@gmail.com', '1234', '1234', 'Speciallist', '', 0, 13),
(121, 'Muhammad Hamza', 'Male', '0304-9379581', 'abcde', '00000-1111111-0', 'hamzajutt@gmail.com', '1234', '1234', 'Speciallist', '', 0, 13),
(122, 'Muhammad Hamza', 'Male', '0000-0000000', 'abcde', '35202-1111055-3', 'hamzajutt@gmail.com', '1234', '1234', '', '', 0, 13),
(123, 'lala g', 'Male', '0987-6523678', 'abhfgs', '98760-9876098-8', 'lala_a@gmail.com', '1234', '1234', 'Speciallist', 'Appointment', 0, 13),
(124, 'PAPU', 'Male', '0939-4280948', 'abcd', '00723-4927492-9', 'papu@gmail.com', '1234', '1234', 'Receptionlist', 'Tickets', 0, 13),
(125, 'khallli', 'Male', '932945925809', 'wsmfken', '934923593578938', 'khallli@gmail.com', '1234', '1234', 'Receptionlist', 'Tickets', 0, 13),
(126, 'papiii', 'Male', '924893849384', 'djklwjdkw', '923809547953482', 'papppi@gmail.com', '1234', '1234', 'Admin', '', 1, 13),
(127, 'Saliha Sheikh', 'Female', '0928-2075239', 'abcd lahore', '25295-7209480-2', 'saliha_sheikh@gmail.com', '1234', '1234', 'Admin', 'Tickets', 0, 13),
(128, 'Saliha Sheikh uku', 'Female', '0928-2075239', 'abcd lahore', '25295-7209480-2', 'saliha_sheikh_uki@gmail.com', '1234', '1234', 'Admin', 'Tickets', 0, 13),
(129, 'Akram', 'Male', '0597-3537536', 'abcd lahore`', '98300-1381038-1', 'akramsul@gmail.com', '1234', '1234', 'Speciallist', '', 1, 13),
(130, 'shahzad', 'Male', '4027-5037539', 'abcd', '92472-9562956-3', 'shahzad@gmail.com', '1234', '1234', 'Accountant', '', 0, 13),
(131, 'Shaheen', 'Male', '8207-0573057', 'abcd', '09274-9275925-9', 'shaheen@gmail.com', '1234', '1234', 'Specialist', '', 0, 13),
(132, 'subhan ', 'Male', '2975-9246291', 'abcd', '29742-9013710-7', 'subhan@gmail.com', '1234', '1234', 'Receptionlist', '', 0, 13),
(133, 'shahdab', 'Male', '2042-9295729', 'abcd', '10719-4629842-9', 'shahdab@gmail.com', '1234', '1234', 'Receptionlist', '', 0, 13),
(134, 'shreef', 'Male', '8229-7925389', 'abcd', '91742-4892562-8', 'shareff@gmail.com', '1234', '1234', 'Accountant', '', 0, 13),
(135, 'haneef', 'Male', '2659-6285628', 'abcd', '02350-9235709-3', 'haneef@gmail.com', '1234', '1234', 'Accountant', '', 0, 13),
(136, 'azam', 'Male', '4629-5280367', 'cbdd', '01402-9572095-6', 'azam@gmail.com', '1234', '1234', 'Accountant', '', 0, 13),
(137, 'iqbal', 'Male', '2047-2053570', 'abcd', '24792-5729529-5', 'iqbal@gmail.com', '1234', '1234', 'Accountant', '', 0, 13),
(138, 'iqbal1', 'Male', '2472-9572309', 'abcd', '01242-5702840-1', 'iqbal1@gmail.com', '1234', '1234', 'Accountant', '', 0, 13),
(139, 'shah', 'Male', '7525-9387396', 'abvd', '29895-8297537-9', 'shah@gmail.com', '1234', '1234', 'Accountant', '', 0, 13),
(140, 'hasssss', 'Male', '4728-9529852', 'abvcd', '18405-7915689-2', 'has1@gmail.com', '1234', '1234', 'Accountant', '', 0, 13),
(141, 'hassan', 'Male', '0917-4295629', 'abcd', '07304-9573957-3', 'hasss123@gmail.com', '1234', '1234', 'Receptionlist', '', 0, 13),
(142, 'kamal', 'Male', '4729-8562365', 'abcd', '39295-6295628-5', 'kamal@gmail.com', '1234', '1234', 'Receptionlist', '', 0, 13),
(143, 'laika', 'Female', '0237-8925698', 'abcd', '09317-4015629-8', 'laika@gmail.com', '1234', '1234', 'Receptionlist', '', 0, 13),
(144, 'aqeel', 'Male', '2834-2389528', 'abcd', '47294-7921572-9', 'aqeel@gmail.com', '1234', '1234', 'Receptionlist', '', 0, 13),
(145, 'lazia', 'Female', '0472-9479257', 'abcd', '24092-7957209-5', 'lazia@gmail.com', '1234', '1234', 'Receptionlist', '', 0, 13),
(146, 'jack', 'Male', '9810-9410947', 'abcd', '13719-7419471-0', 'jack@gmail.com', '1234', '1234', 'Receptionlist', '', 0, 13),
(147, 'jack', 'Male', '8420-9572095', 'abcd', '10947-1094710-9', 'jack1@gmail.com', '1234', '1234', 'Receptionlist', '', 0, 13),
(148, 'Beck', 'Female', '0971-2097210', 'abcd', '91826-3189461-8', 'back@gmail.com', '1234', '1234', 'Accountant', '', 0, 13),
(149, 'Ali Hassan', 'Male', '0947-9256289', 'abcd', '14896-1948185-6', 'ali_hassan@gmail.com', '1234', '1234', 'Admin', '', 0, 13),
(150, 'Joe', 'Male', '2472-9529572', 'abcd', '19471-9871894-7', 'joe@gmail.com', '1234', '1234', 'Admin', '', 0, 13),
(151, 'sibhga', 'Female', '1247-1894189', 'abcd', '41894-6198571-8', 'sibhga@gmail.com', '1234', '1234', 'Accountant', '', 0, 13),
(152, 'PEACH', 'Female', '0947-1094719', 'abcd', '48918-9461841-9', 'peach@gmail.com', '1234', '1234', 'Receptionlist', '', 0, 13),
(153, 'nati', 'Female', '4202-9472957', 'abcd', '94861-8947198-5', 'nati@gmail.com', '1234', '1234', 'Receptionlist', '', 0, 13),
(154, 'yail', 'Male', '4729-8409480', 'abcd', '09471-9481094-8', 'yail@gmail.com', '1234', '1234', 'Admin', '', 0, 13),
(155, 'natiii', 'Female', '3710-9109481', 'abcd', '09248-2098205-9', 'nati12@gmail.com', '1234', '1234', 'Admin', '', 0, 13),
(156, 'laila', 'Female', '2472-8964289', 'abd', '92472-9729472-9', 'laiala@gmail.com', '1234', '1234', 'Receptionlist', '', 0, 13),
(157, 'jacko', 'Male', '9247-1947109', 'abcd', '10481-0481048-1', 'jacko@gmail.com', '1234', '1234', 'Admin', '', 0, 13),
(158, 'laiqqqq', 'Female', '9209-4710947', 'abcd', '21093-8109383-0', 'laisohdq@gmail.com', '1234', '1234', 'Receptionlist', '', 0, 13),
(159, 'poe', 'Male', '0381-0938109', 'abcs', '10310-9381093-8', 'poe@gmail.com', '1234', '1234', 'Receptionlist', '', 0, 13),
(160, 'Ali lala', 'Male', '8472-4924729', 'abcd', '13817-4184728-1', 'ali_laal@gmail.com', '1234', '1234', 'Admin', '', 0, 13),
(161, 'kalu', 'Male', '9819-3017491', 'abcd', '18390-1309130-9', 'kalu@gmail.com', '1234', '1234', 'Accountant', '', 0, 13),
(162, 'Becky', 'Female', '9749-1461946', 'abcd', '01381-0310371-8', 'becky@gmail.com', '1234', '1234', 'Accountant', '', 0, 13),
(163, 'dura', 'Male', '7492-4792472', 'abcs', '92472-9471901-4', 'dura@gmail.com', '1234', '1234', 'Accountant', '', 0, 13),
(164, 'lado', 'Male', '0809-8080989', 'abcd', '08097-0979797-9', 'ladu@gmail.com', '1234', '1234', 'Accountant', '', 0, 13),
(165, 'lado1', 'Female', '1472-0472471', 'abcd', '01401-7401741-0', 'lado1@gmail.com', '1234', '1234', 'Accountant', '', 0, 13),
(166, 'lali', 'Male', '19318833001', 'abcd', '89257-9287520-9', 'lalik@gmail.com', '1234', '1234', 'Accountant', '', 0, 13),
(167, 'sabit', 'Male', '1402-8419481', 'acbd', '29749-2425729-5', 'sabit@gmail.com', '1234', '1234', 'Admin', '', 0, 13),
(168, 'laiala', 'Female', '0807-1047104', 'abcd', '47297-4297429-5', 'laiala1@gmail.com', '1234', '1234', 'Accountant', '', 0, 13),
(169, 'shabnam', 'Female', '9729-5729572', 'abvd', '10371-4071471-0', 'shabnam@gmail.com', '1234', '1234', 'Admin', '', 0, 13),
(170, 'salu', 'Male', '2420-9572395', 'abcd', '94728-9572985-7', 'salu@gmail.com', '1234', '1234', 'Receptionlist', '', 0, 13),
(171, 'salu1', 'Male', '3194-6189419', 'abcd', '24962-9568178-8', 'salu1@gmail.com', '1234', '1234', 'Admin', '', 0, 13),
(172, 'salu2', 'Male', '0180-9417409', 'abcd', '14174-8971497-1', 'salu2@gmail.com', '1234', '1234', 'Admin', '', 0, 13),
(173, 'salu3', 'Male', '1741-8947198', 'abcd', '01480-1480914-8', 'salu3@gmail.com', '1234', '1234', 'Admin', '', 0, 13),
(174, 'salu4', 'Male', '4729-4712947', 'abcd', '41284-1894718-9', 'salu4@gmail.com', '1234', '1234', 'Accountant', '', 0, 13),
(175, 'salu5', 'Male', '1486-1894618', 'abcd', '14961-9461946-1', 'salu5@gmail.com', '1234', '1234', 'Accountant', '', 0, 13),
(176, 'salu6', 'Male', '1047-1094719', 'abcd', '14619-4619461-9', 'salu6@gmail.com', '1234', '1234', 'Receptionlist', '', 0, 13),
(177, 'salu7', 'Male', '9471-0471047', 'abcd', '19841-8479174-0', 'salu7@gmail.com', '1234', '1234', 'Receptionlist', '', 0, 13),
(178, 'salu8', 'Male', '2289-5298572', 'abcd', '14714-7194719-4', 'salu8@gmail.com', '1234', '1234', 'Receptionlist', '', 0, 13),
(179, 'salu9', 'Male', '8925-7289572', 'abcd', '84289-4701840-1', 'salu9@gmail.com', '1234', '1234', 'Admin', '', 0, 13),
(180, 'salu10', 'Male', '9520-9581095', 'abcd', '92595-8209582-3', 'salu10@gmail.com', '1234', '1234', 'Accountant', '', 0, 13),
(181, 'salu11', 'Male', '0980-8080898', 'abcd', '18120-8012812-0', 'salu11@gmail.com', '1234', '1234', 'Accountant', '', 0, 13),
(182, 'salu12', 'Male', '2472-9471948', 'abcd', '89418-9471947-1', 'salu12@gmail.com', '1234', '1234', 'Accountant', '', 0, 13),
(183, 'salu13', 'Male', '4861-9461461', 'abcd', '89471-9847194-7', 'salu13@gmail.com', '1234', '1234', 'Receptionlist', '', 0, 13),
(184, 'salu14', 'Male', '1874-8912749', 'abcd', '04180-1840184-1', 'salu14@gmail.com', '1234', '1234', 'Receptionlist', '', 0, 13),
(185, 'salu15', 'Male', '6519-6194196', 'abcd', '14781-0481048-1', 'salu15@gmail.com', '1234', '1234', 'Receptionlist', '', 0, 13),
(186, 'salu16', 'Male', '4184-7189741', 'abcd', '52958-2095820-9', 'salu16@gmail.com', '1234', '1234', 'Accountant', '', 0, 13),
(187, 'salu17', 'Male', '8248-9718971', 'abcd', '57209-5729572-9', 'salu17@gmail.com', '1234', '1234', 'Receptionlist', '', 0, 13),
(188, 'salu18', 'Male', '9797-1494197', 'abcd', '47947-1947194-7', 'salu18@gmail.com', '1234', '1234', 'Admin', '', 0, 13),
(189, 'salu19', 'Male', '4472-8947289', 'abcd', '89278-9275289-5', 'salu19@gmail.com', '1234', '1234', 'Admin', '', 0, 13),
(190, 'salu20', 'Male', '8748-9247289', 'abcd', '02740-2472094-7', 'salu20@gmail.com', '1234', '1234', 'Receptionlist', '', 0, 13),
(191, 'salu21', 'Male', '1841-8418974', 'abcd', '84747-1894719-8', 'salu21@gmail.com', '1234', '1234', 'Accountant', '', 0, 13),
(192, 'salu22', 'Male', '2168-1263816', 'abcd', '91873-1739171-9', 'salu22@gmail.com', '1234', '1234', 'Specialist', '', 0, 13),
(193, 'salu23', 'Male', '7927-5979275', 'abcd', '47289-4792847-8', 'salu23@gmail.com', '1234', '1234', 'Accountant', '', 0, 13),
(194, 'salu24', 'Male', '4823-4827482', 'abcd', '84719-8471947-1', 'salu24@gmail.com', '1234', '1234', 'Receptionlist', '', 0, 13),
(195, 'salu25', 'Male', '3472-3895728', 'abcd', '12271-9873197-3', 'salu25@gmail.com', '1234', '1234', 'Receptionlist', '', 0, 13),
(196, 'salu26', 'Male', '7528-9572895', 'abcd', '57289-3572957-2', 'salu26@gmail.com', '1234', '1234', 'Accountant', '', 0, 13),
(197, 'salu27', 'Male', '2385-7289472', 'abcd', '48247-8147189-4', 'salu27@gmail.com', '1234', '1234', 'Accountant', '', 0, 13),
(198, 'salu28', 'Male', '5728-9572938', 'abcd', '47924-7294729-4', 'salu28@gmail.com', '1234', '1234', 'Receptionlist', '', 0, 13),
(199, 'salu29', 'Male', '7628-7468246', 'abcd', '25728-7525729-5', 'salu29@gmail.com', '1234', '1234', 'Receptionlist', '', 0, 13),
(200, 'salu30', 'Male', '2748-9274928', 'abcd', '87194-7194719-7', 'salu30@gmail.com', '1234', '1234', 'Accountant', '', 0, 13),
(201, 'salu31', 'Male', '7429-4714914', 'abcd', '47214-9714917-4', 'salu31@gmail.com', '1234', '1234', 'Admin', '', 0, 13),
(202, 'salu32', 'Male', '8952-9572957', 'abcd', '47249-2749274-2', 'salu32@gmail.com', '1234', '1234', 'Admin', '', 0, 13),
(203, 'salu33', 'Male', '2472-8947128', 'abcd', '25728-9579257-2', 'salu33@gmail.com', '1234', '1234', 'Admin', '', 0, 13),
(204, 'salu34', 'Male', '3857-2895728', 'abcd', '23857-2895729-4', 'salu34@gmail.com', '1234', '1234', 'Admin', '', 0, 13),
(205, 'salu35', 'Male', '7852-8852759', 'abcd', '25792-9572957-2', 'salu35@gmail.com', '1234', '1234', 'Admin', '', 0, 13),
(206, 'salu36', 'Male', '5729-5729572', 'abcd', '25728-9572895-7', 'salu36@gmail.com', '1234', '1234', 'Admin', '', 0, 13),
(207, 'salu37', 'Male', '4872-4828472', 'abcd', '72895-7295729-5', 'salu37@gmail.com', '1234', '1234', 'Admin', '', 0, 13),
(208, 'salu38', 'Male', '2857-2985725', 'abcd', '57929-7529527-5', 'salu38@gmail.com', '1234', '1234', 'Admin', '', 0, 13),
(209, 'salu39', 'Male', '2578-6285256', 'abcd', '25729-5692562-5', 'salu39@gmail.com', '1234', '1234', 'Admin', '', 0, 13),
(210, 'salu40', 'Male', '2587-2857289', 'abcd', '48728-9572957-2', 'salu40@gmail.com', '1234', '1234', 'Admin', '', 0, 13),
(211, 'salu41', 'Male', '4729-4728914', 'abcd', '25728-9652856-2', 'salu41@gmail.com', '1234', '1234', 'Admin', '', 0, 13),
(212, 'salu42', 'Male', '2792-5275275', 'abcd', '74297-4297429-4', 'salu42@gmail.com', '1234', '1234', 'Admin', '', 0, 13),
(213, 'salu43', 'Male', '2472-9572975', 'abcd', '94729-4719471-4', 'salu43@gmail.com', '1234', '1234', 'Admin', '', 0, 13),
(214, 'salu44', 'Male', '358309583095', 'abcd', '853857389739739', 'salu44@gmail.com', '1234', '1234', 'Admin', '', 0, 13),
(215, 'salu45', 'Male', '252095729572', 'abcd', '352975297529572', 'salu45@gmail.com', '1234', '1234', 'Accountant', '', 0, 13),
(216, 'salu46', 'Male', '573985729752', 'abcd', '729752957297529', 'salu46@gmail.com', '1234', '1234', 'Super Admin', '', 0, 13),
(217, 'salu48', 'Male', '8572-5987258', 'abcd', '58725-7289572-9', 'salu48@gmail.com', '1234', '1234', 'Accountant', '', 0, 13),
(218, 'salu49', 'Male', '5395-2958295', 'abcd', '82957-2895728-9', 'salu49@gmail.com', '1234', '1234', 'Receptionlist', '', 0, 13),
(219, 'salu54', 'Male', '8597-9582895', 'abcd', '92857-2895792-8', 'salu54@gmail.com', '1234', '1234', 'Accountant', '', 0, 13),
(220, 'salu55', 'Male', '5782-8589257', 'abcd', '23587-2857289-5', 'salu55@gmail.com', '1234', '1234', 'Accountant', '', 0, 13),
(221, 'salu57', 'Male', '3587-3857389', 'abcd', '58375-8275285-7', 'salu57@gmail.com', '1234', '1234', 'Receptionlist', '', 0, 13),
(222, 'test', 'Male', '0256-2828252', '32134646464+64', '56416-4134164-6', 'sodia15@gmail.com', '12345678', '12345678', 'Receptionlist', '', 0, 13),
(223, 'salu71', 'Male', '2423-5353646', 'abcd', '35364-7455564-7', 'salu71@gmail.com', '1234', '1234', 'Accountant', '', 0, 13),
(224, 'salu73', 'Male', '3872-3895723', 'abcd', '42784-2678526-5', 'salu73@gmail.com', '1234', '1234', 'Accountant', '', 0, 13),
(225, 'salu74', 'Male', '3785-2389752', 'abcd', '47128-9471894-7', 'salu74@gmail.com', '1234', '1234', 'Receptionlist', 'Tickets', 0, 13),
(226, 'salu75', 'Male', '2481-2048104', 'abcd', '20958-0258205-8', 'salu75@gmail.com', '1234', '1234', 'Receptionlist', '', 0, 13),
(227, 'salu76', 'Male', '2974-2957298', 'abcd', '40482-0942842-0', 'salu76@gmail.com', '1234', '1234', 'Receptionlist', '', 0, 13),
(228, 'salu77', 'Male', '1840-9148190', 'ptokki lahore punjab', '48924-1481048-1', 'salu77@gmail.com', '1234', '1234', 'Accountant', 'Tickets', 0, 13),
(229, 'salu79', 'Male', '1472-9471289', 'abcd', '74294-7289472-8', 'salu79@gmail.com', '1234', '1234', 'Receptionlist', '', 0, 13);

-- --------------------------------------------------------

--
-- Table structure for table `appointment`
--

CREATE TABLE `appointment` (
  `id` int(11) NOT NULL,
  `start_date` datetime NOT NULL,
  `end_date` datetime NOT NULL,
  `appointment_date` varchar(255) NOT NULL,
  `appointment_customer_id` int(11) NOT NULL,
  `appointment_customerid_name` varchar(255) NOT NULL,
  `appointment_customer_name` varchar(255) NOT NULL,
  `appointment_specialist_name` varchar(255) NOT NULL,
  `appointment_service_id` int(11) NOT NULL,
  `appointment_service_name` varchar(255) NOT NULL,
  `appointment_comment` varchar(255) NOT NULL,
  `is_deleted` int(11) NOT NULL,
  `BusniessId` int(11) NOT NULL,
  `createdat` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `appointment`
--

INSERT INTO `appointment` (`id`, `start_date`, `end_date`, `appointment_date`, `appointment_customer_id`, `appointment_customerid_name`, `appointment_customer_name`, `appointment_specialist_name`, `appointment_service_id`, `appointment_service_name`, `appointment_comment`, `is_deleted`, `BusniessId`, `createdat`) VALUES
(1, '2023-01-26 17:37:00', '2023-01-26 21:41:00', '2023-01-26', 22, '', 'Adnan Zaheer', 'Adnan Zaheer', 1, 'Hair Color', 'hi', 1, 13, '2023-01-26'),
(1, '2023-05-07 20:31:00', '2023-05-08 20:31:00', '2023-05-07', 1, 'Anzah', 'Mehak khan Hassan', 'Mehak khan Hassan', 1, 'Facial', 'Hello Mehak Khan Hassan please confirm your availbiity', 1, 601, '2023-05-07'),
(1, '2023-01-26 17:43:00', '2023-01-26 21:47:00', '2023-01-26', 43, '', 'Hamza', 'Hamza', 17, 'Cutting', 'hekko', 0, 602, '2023-01-26'),
(2, '2023-01-26 17:44:00', '2023-01-26 22:49:00', '2023-01-26', 42, '', 'Hamza', 'Hamza', 17, 'Cutting', 'hekko', 0, 602, '2023-01-26'),
(3, '2023-01-26 17:45:00', '2023-01-26 21:49:00', '2023-01-26', 41, '', 'Hamza', 'Hamza', 17, 'Cutting', 'hello', 0, 602, '2023-01-26'),
(4, '2023-01-26 17:46:00', '2023-01-27 21:50:00', '2023-01-26', 41, '', 'Hamza', 'Hamza', 17, 'Cutting', 'hekko', 0, 602, '2023-01-26'),
(5, '2023-01-26 17:47:00', '2023-01-30 22:53:00', '2023-01-26', 41, '', 'Hamza', 'Hamza', 17, 'Cutting', 'hello', 0, 602, '2023-01-26'),
(6, '0000-00-00 00:00:00', '0000-00-00 00:00:00', '', 0, '', '', '', 0, '', '', 0, 13, '2022-10-30'),
(16, '0000-00-00 00:00:00', '0000-00-00 00:00:00', '', 0, 'Hassan Ali', '', '', 0, '', '', 0, 13, '2022-11-05'),
(18, '0000-00-00 00:00:00', '0000-00-00 00:00:00', '', 0, 'Hassan Chopra', '', '', 0, '', '', 0, 13, '2022-11-06'),
(19, '0000-00-00 00:00:00', '0000-00-00 00:00:00', '', 0, 'Hassan Ali', '', '', 0, '', '', 0, 13, '2022-11-06'),
(21, '0000-00-00 00:00:00', '0000-00-00 00:00:00', '', 0, '', '', '', 0, '', '', 0, 13, '2022-11-06'),
(22, '2022-10-26 23:10:00', '2022-10-27 23:10:00', '', 22, '', 'Aliza', 'Aliza', 4, '', 'Hello hi', 0, 13, '2022-11-06'),
(23, '2022-10-26 23:10:00', '2022-10-27 23:10:00', '', 22, '', 'Aliza', 'Aliza', 4, '', 'Hello hi', 0, 13, '2022-11-06'),
(24, '0000-00-00 00:00:00', '0000-00-00 00:00:00', '', 22, 'Zuni', 'Aliza', 'Aliza', 4, 'cutting', '', 0, 13, '2022-11-06'),
(25, '0000-00-00 00:00:00', '0000-00-00 00:00:00', '', 22, 'Zuni', 'Aliza', 'Aliza', 1, 'Hair Color', '', 0, 13, '2022-11-06'),
(26, '0000-00-00 00:00:00', '0000-00-00 00:00:00', '', 39, 'Shakeela', 'Aliza', 'Aliza', 4, 'cutting', '', 0, 13, '2022-11-06'),
(32, '2022-11-08 20:36:00', '2022-11-10 00:40:00', '2022-11-08', 39, 'Shakeela', 'Aliza', 'Aliza', 2, 'Nail Polis', 'Hello I need Some Special Message.', 0, 13, '2022-11-08'),
(33, '0000-00-00 00:00:00', '0000-00-00 00:00:00', '', 0, 'Adnan Zaheer', '', '', 0, 'Hair Color', '', 0, 13, '2022-11-12'),
(34, '2022-11-25 20:08:00', '2022-11-25 00:12:00', '2022-11-25', 22, 'Zuni', 'Aliza', 'Aliza', 1, 'Hair Color', 'Hello', 0, 13, '2022-11-25'),
(37, '0000-00-00 00:00:00', '0000-00-00 00:00:00', '', 0, 'Ramsha', '', '', 0, 'cutting', '', 0, 13, '2023-01-05'),
(52, '2023-01-17 12:07:00', '2023-01-17 16:11:00', '2023-01-17', 40, 'Hassan Chopra', 'Aliza', 'Aliza', 18, 'Spa', 'Hello ', 1, 13, '2023-01-17'),
(53, '2023-01-26 17:49:00', '2023-01-31 20:52:00', '2023-01-26', 40, '', 'Adnan Zaheer', 'Adnan Zaheer', 19, 'Makeup', 'hello', 0, 13, '2023-01-26'),
(54, '2023-01-26 17:50:00', '2023-01-29 21:54:00', '2023-01-26', 48, '', 'Aliza', 'Aliza', 6, 'test', 'ho', 0, 13, '2023-01-26'),
(55, '2023-01-29 12:50:00', '2023-01-29 15:54:00', '2023-01-29', 43, '', 'Aliza', 'Aliza', 1, 'Hair Color', 'hi', 0, 13, '2023-01-29'),
(56, '2023-05-07 18:32:00', '2023-05-07 23:37:00', '2023-05-07', 49, 'jahngher', 'lala g', 'lala g', 18, 'Spa', 'Hello ', 0, 13, '2023-05-07'),
(57, '2023-05-09 18:44:00', '2023-05-10 22:48:00', '2023-05-09', 40, 'Hassan Chopra', 'Aliza', 'Aliza', 20, 'full body spa', 'hello aliza please confirm my appointment ', 1, 13, '2023-05-07'),
(58, '2023-05-08 19:01:00', '2023-05-08 23:06:00', '2023-05-07', 22, 'Zuni Malik', 'Adnan Zaheer', 'Adnan Zaheer', 5, 'polish', 'Hello Adnan Zaheer Please Confirm Your Availbility.', 0, 13, '2023-05-07'),
(59, '2023-05-07 19:28:00', '2023-05-07 21:30:00', '2023-05-07', 33, 'Uzair', 'Adnan Zaheer', 'Adnan Zaheer', 3, 'Hair Cut', 'hello hamza', 0, 13, '2023-05-07'),
(60, '2023-05-08 19:30:00', '2023-05-08 22:33:00', '2023-05-08', 45, 'Ramsha', 'lala g', 'lala g', 1, 'Hair Color', 'hello hamza', 0, 13, '2023-05-07');

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(255) NOT NULL,
  `is_deleted` int(11) NOT NULL,
  `BusniessId` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`category_id`, `category_name`, `is_deleted`, `BusniessId`) VALUES
(1, 'Laptop', 1, 13),
(2, 'Mobile', 1, 13),
(3, 'Hardware', 0, 13),
(4, 'Ram', 0, 13),
(5, 'Mouse', 0, 13),
(6, 'LED', 0, 13),
(7, 'Shoes', 0, 13),
(8, 'Samsung Mobile', 0, 13);

-- --------------------------------------------------------

--
-- Table structure for table `consumption`
--

CREATE TABLE `consumption` (
  `consumption_id` int(11) NOT NULL,
  `consumption_item_id` int(11) NOT NULL,
  `consumption_item_no` int(11) NOT NULL,
  `consumption_item` varchar(255) NOT NULL,
  `consumption_batch` varchar(255) NOT NULL,
  `consumption_quantity` int(11) NOT NULL,
  `consumption_type` varchar(155) NOT NULL,
  `consumption_reason` varchar(255) NOT NULL,
  `is_deleted` int(11) NOT NULL,
  `BusniessId` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `consumption`
--

INSERT INTO `consumption` (`consumption_id`, `consumption_item_id`, `consumption_item_no`, `consumption_item`, `consumption_batch`, `consumption_quantity`, `consumption_type`, `consumption_reason`, `is_deleted`, `BusniessId`) VALUES
(9, 1, 1, '28', '2', 5, 'Return', 'hello hamza', 0, 13),
(10, 1, 1, '27', '1', 4, 'Issue', 'has been issued', 0, 13),
(11, 1, 1, '31', '2', 1, 'Sale', '', 0, 13),
(12, 1, 1, '24', '1', 10, 'Return', 'hi', 0, 13),
(13, 1, 1, '24', '10', 10, 'Sale', 'hello from sale', 0, 13),
(14, 1, 1, '23', '', 0, '', '', 0, 13),
(15, 1, 1, '23', '', 0, '', '', 0, 13),
(16, 1, 1, '23', '1', 5, 'Return', 'hi return ho gya', 0, 13);

-- --------------------------------------------------------

--
-- Table structure for table `expenses_category_list`
--

CREATE TABLE `expenses_category_list` (
  `c_id` int(11) NOT NULL,
  `Category` varchar(255) NOT NULL,
  `is_deleted` int(11) NOT NULL,
  `BusniessId` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `expenses_category_list`
--

INSERT INTO `expenses_category_list` (`c_id`, `Category`, `is_deleted`, `BusniessId`) VALUES
(0, 'new car toyota', 0, 13),
(0, 'Online Payments', 0, 602),
(1, 'Utility Bills', 0, 13),
(2, 'Top Ups', 0, 13),
(4, 'Online Payments', 0, 13),
(7, 'CNG', 0, 13),
(8, 'Petrol', 0, 13),
(9, 'test123', 0, 13),
(10, 'test1234', 0, 13),
(11, 'Utility', 0, 602),
(12, 'Stationary', 0, 13),
(12, 'enlish class', 0, 602),
(13, 'New Car Bills', 0, 13),
(13, 'other payments', 0, 602),
(14, 'enlish class', 0, 13),
(15, 'Petrol pump', 0, 13);

-- --------------------------------------------------------

--
-- Table structure for table `expenses_report_list`
--

CREATE TABLE `expenses_report_list` (
  `voucher_id` int(11) NOT NULL,
  `expenses_report_list_id` int(11) NOT NULL,
  `expenses_category` varchar(255) NOT NULL,
  `expenses_sub_category` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  `expenses_amount` decimal(10,0) NOT NULL,
  `expenses_dateTime` date NOT NULL,
  `expenses_type` varchar(255) NOT NULL,
  `expenses_payment_mode` varchar(255) NOT NULL,
  `is_deleted` int(11) NOT NULL,
  `BusniessId` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `expenses_report_list`
--

INSERT INTO `expenses_report_list` (`voucher_id`, `expenses_report_list_id`, `expenses_category`, `expenses_sub_category`, `description`, `expenses_amount`, `expenses_dateTime`, `expenses_type`, `expenses_payment_mode`, `is_deleted`, `BusniessId`) VALUES
(1, 1, 'Array', 'Array', 'Array', '0', '0000-00-00', 'Array', 'Array', 1, 13),
(2, 1, 'Hair Color', 'Hair Color', 'hello', '600', '2022-12-04', 'test', 'test', 0, 13),
(3, 2, 'Hair Cut', 'test', 'hi', '900', '2022-12-04', 'Nail polish', 'Nail polish', 0, 13),
(4, 3, 'test', 'Nail polish', 'hi hamz', '1700', '2022-12-04', 'test', 'test', 0, 13),
(5, 1, 'BillPayment', 'Electricity', 'Done', '2000', '2022-12-04', 'prepaid', 'cash', 0, 13),
(6, 2, 'BillPayment', 'Gas', 'Done', '1000', '2022-12-04', 'paid', 'bank', 0, 13),
(7, 1, 'BillPayment', 'Gas', 'heelo hamza', '899', '2022-12-04', 'payable', '', 0, 13),
(8, 1, 'BillPayment', 'Electricity', 'done', '15000', '2022-12-04', 'paid', 'cash', 0, 13),
(9, 2, 'BillPayment', 'Gas', 'done', '2000', '2022-12-04', 'payable', '', 0, 13),
(10, 1, '', '', '', '0', '0000-00-00', '', '', 1, 13),
(11, 2, '', '', '', '0', '0000-00-00', '', '', 1, 13),
(12, 3, '', '', '', '0', '0000-00-00', '', '', 1, 13),
(13, 4, '', '', '', '0', '0000-00-00', '', '', 1, 13),
(14, 5, '', '', '', '0', '0000-00-00', '', '', 1, 13),
(15, 1, '7', '2', '', '19', '0000-00-00', '', '', 1, 13),
(16, 1, '1', '4', 'hello hamza payment dne', '100', '2022-12-27', 'paid', 'cash', 1, 13),
(17, 1, 'Hair Color', 'Nail Polis', 'Hello Muhammad Hamza', '2000', '2022-12-04', 'Hair Cut', 'test', 0, 13),
(18, 1, '2', '6', 'Mobile load payment', '10000', '2023-01-01', 'prepaid', 'cash', 1, 13),
(20, 1, '2', '6', 'bill pay', '5000', '2023-01-03', 'prepaid', 'cash', 1, 13),
(21, 1, '11', '15', 'hi', '5000', '2023-01-16', 'prepaid', 'cash', 0, 602),
(22, 1, '12', '', 'hi', '10000', '2023-01-19', 'paid', 'bank', 1, 13),
(22, 1, 'Utility', 'gas', 'donr gas bill', '5000', '2023-01-26', 'paid', 'bank', 0, 602),
(23, 1, 'S', '', 'hello', '10000', '2023-01-19', 'prepaid', 'cash', 1, 13),
(24, 1, 'S', '', 'hi', '100', '2023-01-19', 'prepaid', 'cash', 1, 13),
(25, 1, 'Stationary', '', 'hi', '100', '2023-01-19', 'prepaid', 'cash', 0, 13),
(26, 1, 'Stationary', 'register', 'hi', '1000', '2023-01-19', 'prepaid', 'cash', 0, 13),
(27, 1, 'Top Ups', 'Mobile Bill', 'done', '9000', '2023-01-26', 'prepaid', 'cash', 0, 13),
(28, 1, 'Petrol pump', 'Pso', 'bill done', '25000', '2023-01-28', 'paid', 'bank', 0, 13),
(29, 1, 'new car toyota', '2000 cc car', 'done', '1000', '2023-01-28', 'prepaid', 'cash', 0, 13),
(30, 1, '', '', 'DONE', '250000', '2023-02-04', 'prepaid', 'bank', 0, 13);

-- --------------------------------------------------------

--
-- Table structure for table `expenses_subcategory_list`
--

CREATE TABLE `expenses_subcategory_list` (
  `s_id` int(11) NOT NULL,
  `subCategory` varchar(255) NOT NULL,
  `c_id` int(11) NOT NULL,
  `is_deleted` int(11) NOT NULL,
  `BusniessId` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `expenses_subcategory_list`
--

INSERT INTO `expenses_subcategory_list` (`s_id`, `subCategory`, `c_id`, `is_deleted`, `BusniessId`) VALUES
(1, 'bank', 7, 1, 13),
(2, 'bank', 7, 1, 13),
(3, 'Zong load', 5, 0, 13),
(4, 'rickshaw', 1, 1, 13),
(5, 'rickshaw', 1, 1, 13),
(6, 'Mobile Bill', 2, 0, 13),
(7, 'car2', 4, 0, 13),
(8, 'Mobile load', 2, 0, 13),
(9, 'AeroPlane', 8, 0, 13),
(10, 'Ship', 8, 0, 13),
(11, 'rickshaw', 1, 1, 13),
(12, 'test1', 9, 0, 13),
(13, 'test2', 9, 0, 13),
(14, 'test67', 10, 0, 13),
(15, 'gas', 11, 0, 602),
(16, 'Pencil', 12, 0, 13),
(16, 'University fees', 0, 0, 602),
(17, 'pen', 10, 0, 13),
(17, 'online', 12, 0, 602),
(18, 'copy', 12, 0, 13),
(18, 'written', 12, 0, 602),
(19, 'register', 12, 0, 13),
(19, 'online', 13, 0, 602),
(20, '1000 cc car', 0, 0, 13),
(21, '2000 cc car', 0, 0, 13),
(22, 'toyot tires', 13, 0, 13),
(23, 'honda tyers', 13, 0, 13),
(24, 'Pso', 15, 0, 13),
(25, 'Sui gas northan', 7, 0, 13);

-- --------------------------------------------------------

--
-- Table structure for table `general_setting`
--

CREATE TABLE `general_setting` (
  `ID` int(11) NOT NULL,
  `ReckonLogo` varchar(100) NOT NULL,
  `LoginLogo` varchar(100) NOT NULL,
  `DemoLogo` varchar(100) NOT NULL,
  `FaviconLogo` varchar(100) NOT NULL,
  `PrimaryColor` varchar(100) NOT NULL,
  `SecondaryColor` varchar(100) NOT NULL,
  `FontSize` varchar(100) NOT NULL,
  `FontStye` varchar(100) NOT NULL,
  `Phone` varchar(100) NOT NULL,
  `Address` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `general_setting`
--

INSERT INTO `general_setting` (`ID`, `ReckonLogo`, `LoginLogo`, `DemoLogo`, `FaviconLogo`, `PrimaryColor`, `SecondaryColor`, `FontSize`, `FontStye`, `Phone`, `Address`) VALUES
(1, 'Frame 1953.svg', 'Frame 1953.svg', 'Frame 1953.svg', 'MyPic.jpg', '#012041', '#f8f9fa', '16px', 'Times New Roman', '0344-5944533', 'lahore');

-- --------------------------------------------------------

--
-- Table structure for table `id_check`
--

CREATE TABLE `id_check` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `BusniessId` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `id_check`
--

INSERT INTO `id_check` (`id`, `name`, `BusniessId`) VALUES
(1, 'Muhammad Hamza', 13),
(2, 'Muhammad Hamza hamza', 13),
(3, 'muahammad', 602);

-- --------------------------------------------------------

--
-- Table structure for table `image`
--

CREATE TABLE `image` (
  `id` int(11) NOT NULL,
  `filename` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `image`
--

INSERT INTO `image` (`id`, `filename`) VALUES
(1, 'Linkedin-Logo.jpg'),
(2, 'my-pic.jpg'),
(3, 'graduationPic.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `inventory`
--

CREATE TABLE `inventory` (
  `inventory_item_id` int(11) NOT NULL,
  `inventory_id` int(11) NOT NULL,
  `inventory_item_no` int(11) NOT NULL,
  `inventory_item_name_id` int(11) NOT NULL,
  `inventory_item_name` varchar(255) NOT NULL,
  `inventory_category_name` varchar(255) NOT NULL,
  `inventory_batch` int(11) NOT NULL,
  `inventory_cost` int(11) NOT NULL,
  `inventory_quantity` int(11) NOT NULL,
  `inventory_amount` int(11) NOT NULL,
  `inventory_discount` int(11) NOT NULL,
  `inventory_discount_amount_type` varchar(255) NOT NULL,
  `inventory_discount_type` varchar(255) NOT NULL,
  `inventory_tax` int(11) NOT NULL,
  `inventory_tax_amount_type` varchar(255) NOT NULL,
  `inventory_tax_type` varchar(255) NOT NULL,
  `inventory_selling_price` int(11) NOT NULL,
  `inventory_exp_date` varchar(255) NOT NULL,
  `is_deleted` int(11) NOT NULL,
  `BusniessId` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `inventory`
--

INSERT INTO `inventory` (`inventory_item_id`, `inventory_id`, `inventory_item_no`, `inventory_item_name_id`, `inventory_item_name`, `inventory_category_name`, `inventory_batch`, `inventory_cost`, `inventory_quantity`, `inventory_amount`, `inventory_discount`, `inventory_discount_amount_type`, `inventory_discount_type`, `inventory_tax`, `inventory_tax_amount_type`, `inventory_tax_type`, `inventory_selling_price`, `inventory_exp_date`, `is_deleted`, `BusniessId`) VALUES
(32, 23, 2, 0, 'laptop multan', 'Mobile', 2, 2500, 5, 12500, 0, 'va', 'Lump_sum', 0, 'va', 'Lump_sum', 0, '', 1, 13),
(33, 24, 1, 23, 'APPLE Iphone', 'Mobile', 1, 2400, 10, 24000, 10, 'va', 'Lump_sum', 10, 'va', 'Lump_sum', 5000, '2023-04-08', 0, 13),
(34, 25, 1, 23, 'APPLE Iphone', 'Mobile', 2, 25987, 10, 259870, 100, 'va', 'Lump_sum', 2, '%', 'Lump_sum', 10000, '2023-04-08', 0, 13),
(35, 26, 1, 24, 'iphone 7 plus', 'Mobile', 10, 10000, 10, 100000, 2, '%', 'Lump_sum', 30, 'va', 'Lump_sum', 2000, '2023-04-10', 0, 13),
(36, 27, 1, 24, 'iphone 7 plus', 'Mobile', 1, 25000, 10, 250000, 10, 'va', 'individual', 10, 'va', 'individual', 1000, '2023-04-11', 0, 13),
(37, 2, 2, 9, 'Usb', 'Hardware', 2, 2500, 5, 12500, 100, 'va', 'Lump_sum', 10, 'va', 'Lump_sum', 100, '2023-05-12', 0, 13),
(38, 2, 2, 34, 'samsung e12', 'Samsung Mobile', 2, 2500, 5, 12500, 100, 'va', 'Lump_sum', 10, 'va', 'Lump_sum', 100, '2023-05-12', 0, 13),
(38, 29, 1, 33, 'samsung g11', 'Samsung Mobile', 1, 2500, 10, 25000, 10, 'va', 'Lump_sum', 10, 'va', 'Lump_sum', 1000, '2023-04-18', 1, 13),
(39, 29, 2, 34, 'samsung e12', 'Samsung Mobile', 1, 30, 20, 600, 20, '%', 'Lump_sum', 10, 'va', 'Lump_sum', 2000, '2023-04-18', 1, 13),
(41, 28, 1, 33, 'samsung g11', 'Samsung Mobile', 1, 25000, 10, 250000, 10, '%', 'Lump_sum', 10, '%', 'Lump_sum', 12000, '2023-04-11', 0, 13),
(42, 28, 2, 34, 'samsung e12', 'Samsung Mobile', 1, 3000, 10, 30000, 10, 'va', 'Lump_sum', 10, 'va', 'Lump_sum', 40000, '2023-05-12', 0, 13),
(43, 28, 3, 32, 'samsung g9', 'Samsung Mobile', 1, 5000, 10, 50000, 10, 'va', 'Lump_sum', 10, 'va', 'Lump_sum', 100000, '2023-05-12', 0, 13),
(44, 28, 4, 24, 'iphone 7 plus', 'Mobile', 1, 50000, 10, 500000, 10, 'va', 'Lump_sum', 101, 'va', 'Lump_sum', 55000, '2023-05-12', 0, 13);

-- --------------------------------------------------------

--
-- Table structure for table `inventory_item`
--

CREATE TABLE `inventory_item` (
  `inventory_item_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `item_name` varchar(255) NOT NULL,
  `item_category` varchar(255) NOT NULL,
  `item_supplier` varchar(255) NOT NULL,
  `item_manufacturer` varchar(255) NOT NULL,
  `item_type` varchar(255) NOT NULL,
  `item_depreciation_type` varchar(255) NOT NULL,
  `item_price` int(11) NOT NULL,
  `item_reorder_level` int(11) NOT NULL,
  `item_image` varchar(255) NOT NULL,
  `is_deleted` int(11) NOT NULL,
  `BusniessId` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `inventory_item`
--

INSERT INTO `inventory_item` (`inventory_item_id`, `item_id`, `item_name`, `item_category`, `item_supplier`, `item_manufacturer`, `item_type`, `item_depreciation_type`, `item_price`, `item_reorder_level`, `item_image`, `is_deleted`, `BusniessId`) VALUES
(1, 1, 'laptop', 'Hardware', 'Akbar ALI', 'Dell', 'Asset', 'RMB 100', 100000, 10, '0', 0, 13),
(2, 1, 'laptop', 'Hardware', 'Muhammad Hamza', 'Dell', 'Asset', 'RMB 150', 1000001, 10, 'pngtree-subscribe-png-button-red-with-bell-youtube-png-image_2368032.jpg', 0, 13),
(3, 1, 'Laptop', 'Ram', 'HallRoad', 'Dell', 'Inventory', '', 100000, 9, 'pngtree-subscribe-png-button-red-with-bell-youtube-png-image_2368032.jpg', 0, 13),
(3, 2, 'laptop', 'Mouse', 'Hafeez Center', 'Lenovo', 'Asset', 'RMB 50', 100000, 12, 'pngtree-subscribe-png-button-red-with-bell-youtube-png-image_2368032.jpg', 0, 13),
(3, 3, 'laptop', 'LED', 'Gulbergh', 'MacOs', 'Asset', '', 2000000, 22, 'IMG_20190311_210944_343.jpg', 0, 13),
(4, 1, 'laptop', 'Mobile', 'Akbar ALI', 'MacOs', 'Asset', 'RMB 200', 50000, 611, 'IMG_20190311_210944_343.jpg', 0, 13),
(4, 2, 'laptop', 'Ram', 'Sheema', 'Lenovo', 'Inventory', '', 1001, 10, 'pngtree-subscribe-png-button-red-with-bell-youtube-png-image_2368032.jpg', 0, 13),
(5, 1, 'Hard Disk', 'Ram', 'Hafeez Center', 'Lenovo', 'Asset', 'RMB 50', 100, 10, 'pngtree-subscribe-png-button-red-with-bell-youtube-png-image_2368032.jpg', 0, 13),
(6, 2, 'floppy', 'Mouse', 'Hafeez Center', 'Lenovo', 'Inventory', '', 1000, 100, 'IMG_20190311_210944_343.jpg', 0, 13),
(7, 1, 'Keyboard', 'Hardware', 'HallRoad', 'Dell', 'Inventory', '', 5000, 611, 'IMG_20190311_210944_343.jpg', 0, 13),
(8, 1, 'pc', 'Laptop', 'Muhammad Hamza', 'Hp', 'Inventory', '', 1000, 10, '', 1, 13),
(9, 1, 'Usb', 'Hardware', 'HallRoad', 'Dell', 'Inventory', '', 1000, 10, 'IMG_20190311_210944_343.jpg', 0, 13),
(10, 1, 'Charger', 'Hardware', 'Hafeez Center', 'Hp', 'Inventory', '', 101, 10, 'pngtree-subscribe-png-button-red-with-bell-youtube-png-image_2368032.jpg', 0, 13),
(11, 2, 'laptop', 'Mouse', 'Gulbergh', 'Dell', 'Inventory', '', 100000, 10, '', 0, 13),
(12, 1, 'laptop', 'Laptop', 'Ali Hassan', 'Hp', 'Inventory', '', 100, 10, 'pngtree-subscribe-png-button-red-with-bell-youtube-png-image_2368032.jpg', 0, 13),
(13, 2, 'mobile', 'Mobile', 'Ali Hassan', 'Hp', 'Asset', 'RMB 50', 100, 10, '', 0, 13),
(14, 1, 'laprop', 'Mobile', 'Ali Hassan', 'Hp', 'Asset', 'RMB 50', 1000, 10, '', 0, 13),
(15, 1, 'laptop', 'Mobile', 'Ali Hassan', 'Dell', 'Asset', 'RMB 50', 1000, 10, 'I', 0, 13),
(16, 1, 'LAPTOP', 'Mouse', 'Hafeez Center', 'MacOs', 'Inventory', '', 1000, 10, '', 0, 13),
(17, 1, 'laptop', 'LED', 'Sheema', 'MacOs', 'Asset', 'RMB 200', 10000, 109, '', 0, 13),
(18, 1, 'laptop', 'Mobile', 'Hafeez Center', 'Hp', 'Asset', 'RMB 150', 10001, 10, 'Array', 0, 13),
(19, 1, 'laptop', 'Ram', 'Sheema', 'MacOs', 'Asset', 'RMB 200', 1000, 10, '', 0, 13),
(20, 1, 'laptop multan', 'Mobile', 'Ali Hassan', 'Hp', 'Asset', 'RMB 100', 100, 10, '', 0, 13),
(21, 1, 'laptop lahore', 'Hardware', 'Muhammad Hamza', 'Hp', 'Asset', 'RMB 50', 2500, 10, 'IMG_20190311_210944_343.jpg', 0, 13),
(22, 1, 'kbotar', 'Laptop', 'Muhammad Hamza', 'Hp', 'Asset', 'RMB 50', 1000, 100, 'IMG_20190311_210944_343.jpg', 0, 13),
(23, 1, 'APPLE Iphone', 'Mobile', 'Muhammad Hamza', 'MacOs', 'Asset', 'RMB 100', 400000, 10, '', 0, 13),
(24, 1, 'iphone 7 plus', 'Mobile', 'Muhammad Hamza', 'MacOs', 'Asset', 'RMB 100', 10000, 10, '', 0, 13),
(25, 1, 'hamza', '', '', '', '', '', 0, 0, '(', 1, 13),
(26, 1, 'samsung', 'Mobile', 'Ali Hassan', 'Hp', 'Asset', 'RMB 100', 2400, 10, '(', 0, 13),
(27, 1, 'samsung', 'Mobile', 'Ali Hassan', 'Hp', 'Inventory', '', 400, 10, '(', 0, 13),
(28, 1, 'iphone 8 plus', 'Mobile', 'Muhammad Hamza', 'Dell', 'Inventory', '', 2500, 10, '(', 0, 13),
(29, 1, 'iphone 10', 'Mobile', 'Muhammad Hamza', 'MacOs', 'Asset', 'RMB 200', 2500, 10, '(', 0, 13),
(30, 1, 'samsung s10', 'Mobile', 'Muhammad Hamza', 'Dell', 'Asset', 'RMB 100', 2500, 10, '(', 0, 13),
(31, 1, 'samsung g7', 'Samsung Mobile', 'Muhammad Hamza', 'Lenovo', 'Asset', 'RMB 100', 25000, 10, '(', 0, 13),
(32, 1, 'samsung g9', 'Samsung Mobile', 'Muhammad Hamza', 'Lenovo', 'Inventory', '', 2300, 10, '(', 0, 13),
(33, 1, 'samsung g11', 'Samsung Mobile', 'Muhammad Hamza', 'Hp', 'Inventory', '', 129, 10, 'entrance-door-with-a-glass-side-panel.jpg', 0, 13),
(34, 2, 'samsung e12', 'Samsung Mobile', 'Ali Hassan', 'Lenovo', 'Asset', 'RMB 200', 2400, 10, 'Modern-House-Residence-Villa-Main-Entrance-Doors-Luxury-Decorative-Glass-Double-Teak-Wood-Front-Entry-Door-Design.jpg', 0, 13);

-- --------------------------------------------------------

--
-- Table structure for table `inventory_payment`
--

CREATE TABLE `inventory_payment` (
  `inventory_id` int(11) NOT NULL,
  `inventory_grn` int(11) NOT NULL,
  `inventory_supplier_name` varchar(255) NOT NULL,
  `inventory_invoice_no` int(11) NOT NULL,
  `inventory_invoice_date` varchar(255) NOT NULL,
  `inventory_before_tax` int(11) NOT NULL,
  `inventory_total_discount` int(11) NOT NULL,
  `inventory_total_tax` int(11) NOT NULL,
  `inventory_total_after_tax` int(11) NOT NULL,
  `inventory_payment_date` varchar(255) NOT NULL,
  `inventory_payment` int(11) NOT NULL,
  `is_deleted` int(11) NOT NULL,
  `BusniessId` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `inventory_payment`
--

INSERT INTO `inventory_payment` (`inventory_id`, `inventory_grn`, `inventory_supplier_name`, `inventory_invoice_no`, `inventory_invoice_date`, `inventory_before_tax`, `inventory_total_discount`, `inventory_total_tax`, `inventory_total_after_tax`, `inventory_payment_date`, `inventory_payment`, `is_deleted`, `BusniessId`) VALUES
(0, 0, 'Hamza', 0, '', 0, 0, 0, 0, '', 0, 0, 13),
(1, 1, 'Muhammad Hamza', 1, '2023-03-25', 10000, 1000, 10, 9010, '2023-03-25T12:48', 10000, 0, 13),
(2, 2, 'Sheema', 2, '2023-03-25', 25000, 200, 20, 24820, '2023-03-25T12:51', 10000, 0, 13),
(3, 3, '', 3, '2023-03-26', 1500, 10, 150, 1640, '2023-03-26T16:27', 25000, 1, 13),
(4, 4, 'Gulbergh', 4, '2023-03-26', 5000, 10, 10, 5000, '2023-03-26T16:37', 2400, 0, 13),
(5, 5, 'Sheema', 5, '2023-03-26', 125000, 100, 31250, 156150, '2023-03-26T16:56', 100000, 0, 13),
(6, 6, 'Ali Hassan', 6, '2023-03-26', 15000, 10, 10, 15000, '2023-03-26T17:00', 100, 0, 13),
(7, 7, 'Akbar ALI', 7, '2023-03-26', 1250, 35, 73, 1288, '2023-03-26T17:01', 25000, 0, 13),
(8, 8, 'Sheema', 8, '2023-03-26', 46000, 135, 11350, 57215, '2023-03-26T17:03', 10000, 0, 13),
(9, 9, 'Gulbergh', 9, '2023-03-26', 51000, 20, 20, 51000, '2023-03-26T17:20', 276782, 0, 13),
(10, 10, 'Sheema', 10, '2023-03-26', 7096779, 190, 1732698, 8829287, '2023-03-26T17:22', 28942742, 0, 13),
(11, 11, 'Gulbergh', 11, '2023-03-26', 500, 50, 50, 500, '2023-03-26T17:27', 100, 0, 13),
(12, 12, 'Hafeez Center', 12, '2023-03-27', 2500000, 10, 10, 2500000, '2023-03-27T13:53', 2000000, 0, 13),
(13, 13, 'Ali Hassan', 13, '2023-03-27', 37500, 150, 150, 37500, '2023-03-27T13:55', 35000, 0, 13),
(14, 14, 'Hafeez Center', 14, '2023-03-27', 410000, 340, 388, 410048, '2023-03-27T13:56', 400000, 0, 13),
(15, 15, 'Sheema', 15, '2023-03-27', 12000, 1110, 2010, 12900, '2023-03-27T15:42', 13000, 0, 13),
(16, 16, 'HallRoad', 16, '2023-03-27', 11000, 1100, 1100, 11000, '2023-03-27T15:45', 25000, 1, 13),
(17, 17, 'China', 17, '2023-03-27', 1020002, 1957, 831, 1018876, '2023-03-27T17:47', 2000000, 0, 13),
(18, 18, 'China', 18, '2023-03-28', 1215000, 780, 880, 1215100, '2023-03-28T16:03', 1200000, 0, 13),
(19, 19, 'Hafeez Center', 19, '2023-03-28', 7066087, 8750, 920, 7058257, '2023-03-28T16:13', 4455543, 0, 13),
(20, 20, 'China', 20, '2023-03-29', 30000, 100, 100, 30000, '2023-03-29T12:08', 30000, 0, 13),
(21, 21, 'Alina', 21, '2023-04-02', 15000, 100, 100, 15000, '2023-04-02T13:51', 25000, 0, 13),
(22, 22, '', 22, '2023-04-08', 6000, 0, 0, 6000, '', 0, 0, 13),
(23, 23, 'Sheema', 23, '2023-04-08', 12500, 100, 10, 12410, '', 0, 1, 13),
(24, 24, 'Muhammad Hamza', 24, '2023-04-08', 24000, 10, 10, 24000, '2023-04-08T15:31', 22000, 0, 13),
(25, 25, 'Muhammad Hamza', 25, '2023-04-08', 259870, 100, 5197, 264967, '2023-04-08T15:33', 250000, 0, 13),
(26, 26, '', 26, '2023-04-10', 100000, 2000, 30, 98030, '2023-04-10T14:22', 92000, 0, 13),
(27, 27, 'haza', 27, '2023-04-10', 250000, 100, 100, 250000, '2023-04-11T00:10', 200000, 0, 13),
(28, 28, 'Waleed', 28, '2023-04-11', 1250000, 75010, 75101, 1250091, '2023-04-11T12:51', 120000, 0, 13),
(29, 29, '', 29, '2023-04-18', 25600, 130, 20, 25490, '2023-04-18T16:21', 25000, 1, 13),
(30, 30, 'Irtaza', 30, '2023-05-12', 1750000, 20, 20, 1750000, '2023-05-12T16:47', 200000, 0, 13);

-- --------------------------------------------------------

--
-- Table structure for table `invoice_payment`
--

CREATE TABLE `invoice_payment` (
  `payment_invoice_id` int(11) NOT NULL,
  `add_payment_invoice_id` varchar(255) NOT NULL,
  `invoice_created_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `invoice_total_after_tax` decimal(10,0) NOT NULL,
  `invoice_amount_paid` decimal(10,0) NOT NULL,
  `invoice_total_amount_due` decimal(10,0) NOT NULL,
  `invoice_total_balanced` decimal(10,0) NOT NULL,
  `BusniessId` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `invoice_payment`
--

INSERT INTO `invoice_payment` (`payment_invoice_id`, `add_payment_invoice_id`, `invoice_created_date`, `invoice_total_after_tax`, `invoice_amount_paid`, `invoice_total_amount_due`, `invoice_total_balanced`, `BusniessId`) VALUES
(779, '', '2022-11-19 10:46:58', '0', '2000', '1500', '0', 13),
(779, '', '2022-11-19 10:46:58', '0', '2000', '2000', '0', 13),
(780, '', '2022-11-19 14:17:28', '0', '1222', '1222', '212', 13),
(783, '', '0000-00-00 00:00:00', '0', '10000', '10000', '0', 13),
(784, '', '0000-00-00 00:00:00', '0', '12000', '3490', '0', 13),
(785, '', '2022-11-20 10:06:54', '0', '10000', '4940', '0', 13),
(785, '', '2022-11-20 11:34:00', '0', '2000', '2940', '0', 13),
(786, '', '2022-11-20 11:46:26', '0', '10000', '2940', '0', 13),
(0, '', '2022-11-20 11:47:00', '0', '1000', '1940', '0', 13),
(787, '', '2022-11-20 11:49:07', '0', '10000', '4940', '0', 13),
(787, '', '2022-11-20 11:49:00', '0', '2000', '2940', '0', 13),
(788, '', '2022-11-20 11:52:02', '0', '1000', '9400', '0', 13),
(788, '', '2022-11-20 11:52:00', '0', '6000', '3400', '0', 13),
(789, '', '2022-11-20 11:56:59', '0', '10000', '400', '0', 13),
(789, '', '2022-11-20 11:57:00', '0', '300', '100', '0', 13),
(790, '', '2022-11-20 12:02:17', '0', '3000', '2150', '0', 13),
(790, '', '2022-11-20 12:02:00', '0', '2000', '150', '0', 13),
(791, '', '2022-11-20 12:04:06', '0', '1000', '1000', '0', 13),
(791, '', '2022-11-20 12:04:00', '0', '1000', '0', '0', 13),
(792, '', '2022-11-20 12:17:54', '0', '3000', '2150', '0', 13),
(792, '', '2022-11-20 12:39:00', '0', '1000', '1150', '0', 13),
(793, '_0', '2022-11-20 12:46:23', '0', '22000', '4150', '0', 13),
(794, '794_0', '2022-11-20 12:47:34', '0', '13000', '2650', '0', 13),
(795, '795_0', '2022-11-20 12:48:14', '0', '4000', '1090', '0', 13),
(794, '794_1', '2022-11-20 12:48:00', '0', '1500', '1150', '0', 13),
(796, '796_0', '2022-11-20 13:06:13', '0', '4000', '1090', '0', 13),
(797, '797_0', '2022-11-26 07:40:01', '0', '11000', '4650', '0', 13),
(797, '797_1', '2022-11-26 08:00:00', '0', '3000', '1650', '0', 13),
(798, '798_0', '2022-11-26 08:35:50', '0', '10000', '2500', '0', 13),
(798, '798_1', '0000-00-00 00:00:00', '0', '0', '500', '0', 13),
(799, '799_0', '2022-11-26 09:42:26', '0', '5000', '2640', '0', 13),
(799, '799_1', '2022-11-26 09:43:00', '0', '1000', '1640', '0', 13),
(800, '800_0', '2022-11-26 10:10:52', '0', '5000', '5400', '0', 13),
(801, '801_0', '2022-11-26 10:18:09', '0', '10000', '10900', '0', 13),
(802, '802_0', '2022-11-26 10:21:53', '0', '1000', '9400', '0', 13),
(801, '801_1', '2022-11-26 10:22:00', '0', '5000', '5900', '0', 13),
(803, '803_0', '2022-11-26 10:54:57', '0', '10000', '16150', '0', 13),
(803, '803_1', '2022-11-26 11:16:00', '0', '12000', '4150', '0', 13),
(804, '804_0', '2022-11-26 11:26:18', '0', '4000', '5750', '0', 13),
(804, '804_1', '2022-11-26 11:43:00', '0', '2000', '3750', '0', 13),
(805, '805_0', '2022-11-27 07:08:00', '0', '12000', '2600', '0', 13),
(805, '805_1', '2022-11-27 07:42:00', '0', '2000', '600', '0', 13),
(806, '806_0', '2022-11-27 07:47:31', '0', '10000', '5650', '0', 13),
(806, '806_1', '2022-11-27 07:48:00', '0', '3000', '2650', '0', 13),
(807, '807_0', '2022-11-27 08:00:34', '0', '12000', '3650', '0', 13),
(808, '808_0', '2022-11-27 08:26:46', '0', '10000', '5650', '0', 13),
(810, '810_0', '2022-11-27 08:30:35', '0', '3000', '4640', '0', 13),
(810, '810_1', '2022-11-27 08:37:00', '0', '2000', '2640', '0', 13),
(811, '811_0', '2022-11-27 08:46:05', '0', '0', '0', '0', 13),
(812, '812_0', '2022-11-27 08:46:59', '0', '4000', '3640', '0', 13),
(812, '812_1', '2022-11-27 08:47:00', '0', '2000', '1640', '0', 13),
(813, '813_0', '2022-11-27 08:57:27', '0', '10000', '400', '0', 13),
(813, '813_1', '2022-11-27 08:57:00', '0', '400', '0', '0', 13),
(813, '813_1', '2022-11-27 08:57:00', '0', '400', '0', '0', 13),
(813, '813_1', '2022-11-27 08:57:00', '0', '400', '0', '0', 13),
(813, '813_1', '2022-11-27 08:57:00', '0', '400', '0', '0', 13),
(814, '814_0', '2022-11-27 09:15:16', '0', '2000', '3090', '0', 13),
(814, '814_1', '0000-00-00 00:00:00', '0', '0', '15990', '0', 13),
(815, '815_0', '2022-11-27 09:19:25', '0', '10000', '5650', '0', 13),
(816, '816_0', '2022-11-27 09:20:18', '0', '1000', '9400', '0', 13),
(815, '815_1', '2022-11-27 09:20:00', '0', '4000', '1650', '0', 13),
(817, '817_0', '2022-11-27 09:49:31', '0', '12000', '5750', '0', 13),
(817, '817_1', '2022-11-27 09:51:00', '0', '3000', '2750', '0', 13),
(818, '818_0', '2022-11-27 09:54:57', '0', '10000', '400', '0', 13),
(818, '818_1', '2022-11-27 09:55:00', '0', '200', '200', '0', 13),
(818, '818_1', '2022-11-27 09:55:00', '0', '200', '0', '0', 13),
(819, '819_0', '2022-11-27 10:01:09', '0', '10000', '2500', '0', 13),
(819, '819_1', '2022-11-27 10:06:00', '0', '2000', '500', '0', 13),
(820, '820_0', '2022-11-27 10:17:25', '0', '12000', '2600', '0', 13),
(820, '820_1', '2022-11-27 10:23:00', '0', '1200', '1400', '0', 13),
(821, '821_0', '2022-11-27 10:32:48', '0', '12000', '3650', '0', 13),
(821, '821_1', '2022-11-27 10:33:00', '0', '2000', '1650', '0', 13),
(822, '822_0', '2022-11-27 10:43:36', '0', '15000', '650', '0', 13),
(822, '822_1', '2022-11-27 10:47:00', '0', '200', '450', '0', 13),
(823, '823_0', '2022-11-27 11:15:25', '0', '12000', '3650', '0', 13),
(823, '823_1', '2022-11-27 11:21:00', '0', '2000', '1650', '0', 13),
(824, '824_0', '2022-11-27 11:31:04', '0', '10000', '400', '0', 13),
(824, '824_1', '2022-11-27 11:38:00', '0', '200', '200', '0', 13),
(824, '824_2', '2022-11-27 11:38:00', '0', '200', '0', '0', 13),
(825, '825_0', '2022-11-27 11:51:12', '0', '12000', '8150', '0', 13),
(825, '825_1', '0000-00-00 00:00:00', '0', '0', '17900', '0', 13),
(826, '826_0', '2022-11-27 11:53:38', '0', '5000', '4680', '0', 13),
(826, '826_1', '2022-11-27 11:53:00', '0', '2000', '2680', '0', 13),
(826, '826_2', '2022-11-27 11:53:00', '0', '2000', '0', '0', 13),
(827, '827_0', '2022-11-27 11:58:37', '0', '1000', '4090', '0', 13),
(827, '827_1', '2022-11-27 12:04:00', '0', '200', '3890', '0', 13),
(827, '827_2', '2022-11-27 12:04:00', '0', '200', '0', '0', 13),
(828, '828_0', '2022-11-27 12:54:06', '5090', '2000', '3090', '0', 13),
(828, '828_1', '2022-11-27 12:54:00', '5090', '1545', '1545', '0', 13),
(828, '828_2', '2022-11-27 12:56:00', '5090', '1545', '0', '0', 13),
(829, '829_0', '2022-11-27 13:01:32', '12500', '10000', '2500', '0', 13),
(830, '830_0', '2022-11-27 13:09:24', '19850', '12000', '7850', '0', 13),
(829, '829_1', '2022-11-27 13:09:00', '12500', '2000', '500', '0', 13),
(829, '829_2', '2022-11-27 13:10:00', '12500', '2000', '0', '0', 13),
(830, '830_1', '2022-11-27 13:44:00', '19850', '3000', '4850', '0', 13),
(830, '830_2', '2022-11-27 13:45:00', '19850', '3000', '0', '0', 13),
(831, '831_0', '2022-11-27 14:11:24', '7640', '3000', '4640', '0', 13),
(831, '831_1', '2022-11-27 14:11:00', '7640', '2000', '2640', '0', 13),
(831, '831_2', '2022-11-27 14:12:00', '7640', '2640', '0', '0', 13),
(832, '832_0', '2022-12-02 14:09:57', '39770', '10000', '29770', '0', 13),
(832, '832_1', '2022-12-02 14:10:00', '39770', '5000', '24770', '0', 13),
(832, '832_2', '2022-12-02 14:10:00', '39770', '10000', '14770', '0', 13),
(833, '833_0', '2022-12-03 06:39:56', '36650', '20000', '16650', '0', 13),
(833, '833_1', '2022-12-03 06:40:00', '36650', '12000', '4650', '0', 13),
(833, '833_2', '2022-12-03 06:40:00', '36650', '4650', '0', '0', 13),
(834, '834_0', '2022-12-03 06:42:44', '10400', '1000', '9400', '0', 13),
(834, '834_1', '2022-12-03 06:43:00', '10400', '3000', '6400', '0', 13),
(834, '834_2', '2022-12-03 06:43:00', '10400', '6400', '0', '0', 13),
(835, '835_0', '2022-12-03 06:59:55', '26150', '21000', '5150', '0', 13),
(836, '836_0', '2022-12-03 07:25:35', '36650', '20000', '16650', '0', 13),
(836, '836_1', '2022-12-03 07:25:00', '36650', '12000', '4650', '0', 13),
(836, '836_2', '2022-12-03 07:26:00', '36650', '4650', '0', '0', 13),
(837, '837_0', '2022-12-03 09:07:57', '47150', '25000', '22150', '0', 13),
(837, '837_1', '2022-12-03 09:09:00', '47150', '10000', '12150', '0', 13),
(837, '837_2', '2022-12-03 09:16:00', '47150', '12150', '0', '0', 13),
(838, '838_0', '2022-12-03 09:22:15', '31240', '25000', '6240', '0', 13),
(838, '838_1', '2022-12-03 09:23:00', '31240', '3000', '3240', '0', 13),
(838, '838_2', '2022-12-03 09:26:00', '31240', '3240', '0', '0', 13),
(839, '839_0', '2022-12-03 15:12:07', '25480', '22000', '3480', '0', 13),
(840, '840_0', '2022-12-04 07:42:11', '26150', '20000', '6150', '0', 13),
(841, '841_0', '2022-12-04 07:50:41', '36650', '25000', '11650', '0', 13),
(841, '841_1', '2022-12-04 07:51:00', '36650', '2000', '9650', '0', 13),
(842, '842_0', '2022-12-04 07:58:21', '64990', '30000', '34990', '0', 13),
(843, '843_0', '2022-12-04 09:19:01', '0', '0', '0', '0', 13),
(842, '842_1', '2022-12-05 13:52:00', '64990', '30000', '4990', '0', 13),
(842, '842_2', '2022-12-05 13:53:00', '64990', '4990', '0', '0', 13),
(844, '844_0', '2022-12-31 12:49:36', '0', '0', '0', '0', 13),
(845, '845_0', '2022-12-31 14:43:17', '2000', '1000', '1000', '0', 13),
(845, '845_1', '2023-01-01 09:57:00', '2000', '500', '500', '0', 13),
(845, '845_2', '2023-01-01 10:00:00', '2000', '500', '0', '0', 13),
(846, '846_0', '2023-01-01 10:13:31', '17000', '16000', '1000', '0', 13),
(847, '847_0', '2023-01-01 10:50:21', '1010', '1000', '10', '0', 13),
(847, '847_1', '2023-01-01 10:51:00', '1010', '10', '0', '0', 13),
(848, '848_0', '2023-01-03 12:13:07', '12640', '12640', '0', '0', 13),
(849, '849_0', '2023-01-15 10:32:15', '4050', '2000', '2050', '0', 13),
(849, '849_1', '2023-01-15 10:57:00', '4050', '1050', '1000', '0', 13),
(849, '849_2', '2023-01-15 11:00:00', '4050', '1000', '0', '0', 13),
(850, '850_0', '2023-01-15 11:02:19', '6500', '3000', '3500', '0', 13),
(851, '851_0', '2023-01-15 16:48:58', '10100', '1000', '9100', '0', 13),
(852, '852_0', '2023-01-16 11:34:29', '40790', '20000', '20790', '0', 602),
(851, '851_1', '0000-00-00 00:00:00', '11400', '0', '9100', '0', 13),
(853, '853_0', '2023-01-19 09:30:30', '5090', '3000', '2090', '0', 13),
(853, '853_1', '2023-01-18 21:44:08', '5090', '1000', '1090', '0', 13),
(853, '853_2', '2023-01-18 21:45:50', '5090', '1090', '0', '0', 13),
(854, '854_0', '2023-01-19 09:48:07', '7640', '2000', '5640', '0', 13),
(854, '854_1', '2023-01-18 21:50:37', '7640', '3000', '2640', '0', 13),
(854, '854_2', '2023-01-18 22:40:00', '7640', '2640', '0', '0', 13),
(855, '855_0', '2023-01-21 07:52:24', '15150', '12000', '3150', '0', 13),
(855, '855_1', '2023-01-21 07:52:49', '35350', '0', '23350', '0', 13),
(856, '856_0', '2023-01-21 07:59:28', '12740', '10000', '2740', '0', 13),
(856, '856_1', '2023-01-21 07:59:39', '10190', '0', '190', '0', 13),
(857, '857_0', '2023-01-21 08:11:11', '73940', '30000', '43940', '0', 13),
(857, '857_1', '2023-01-20 20:58:50', '73940', '24000', '19940', '0', 13),
(857, '857_2', '2023-01-20 21:02:23', '74450', '0', '20450', '0', 13),
(858, '858_0', '2023-01-21 09:04:42', '20200', '10000', '10200', '0', 13),
(858, '858_1', '2023-01-20 21:04:57', '20200', '2000', '8200', '0', 13),
(858, '858_2', '2023-01-20 21:05:24', '20200', '8200', '0', '0', 13),
(859, '859_0', '2023-01-21 09:39:16', '832500', '50000', '782500', '0', 13),
(859, '859_1', '2023-01-20 21:40:28', '832500', '700000', '82500', '0', 13),
(859, '859_2', '2023-01-20 21:52:08', '865300', '0', '115300', '0', 13),
(860, '860_0', '2023-01-21 10:13:17', '53000', '20000', '33000', '0', 13),
(860, '860_1', '2023-01-20 22:13:30', '53000', '20000', '13000', '0', 13),
(860, '860_2', '2023-01-20 22:13:49', '171500', '0', '131500', '0', 13),
(866, '866_0', '2023-01-25 12:59:39', '5090', '2000', '3090', '0', 13),
(867, '867_0', '2023-01-26 06:39:48', '17740', '12000', '5740', '0', 13),
(867, '867_1', '2023-01-26 06:40:07', '27840', '0', '15840', '0', 13),
(867, '867_2', '2023-01-26 06:40:32', '27840', '0', '3840', '0', 13),
(855, '855_0', '2023-01-27 10:16:24', '20390', '20000', '390', '0', 602),
(878, '878_0', '2023-01-27 10:17:04', '11110', '10000', '1110', '0', 13),
(856, '856_0', '2023-01-27 10:18:34', '135590', '120000', '15590', '0', 602),
(878, '878_1', '2023-01-26 22:21:05', '11110', '1000', '110', '0', 13),
(878, '878_2', '2023-01-26 22:21:22', '11110', '110', '0', '0', 13),
(879, '879_0', '2023-02-04 07:18:36', '10100', '10000', '100', '0', 13),
(879, '879_1', '2023-03-29 07:12:38', '12120', '0', '2120', '0', 13),
(879, '879_2', '2023-05-11 22:31:11', '12120', '0', '2120', '0', 13);

-- --------------------------------------------------------

--
-- Table structure for table `invoice_service_item`
--

CREATE TABLE `invoice_service_item` (
  `service_item_id` int(11) NOT NULL,
  `invoice_id` int(11) NOT NULL,
  `service_no` varchar(50) NOT NULL,
  `service_name` varchar(100) NOT NULL,
  `service_price` decimal(10,0) NOT NULL,
  `service_quantity` int(100) NOT NULL,
  `service_discount` decimal(10,0) NOT NULL,
  `service_discount_type` varchar(50) NOT NULL,
  `service_tax` decimal(10,0) NOT NULL,
  `service_tax_type` varchar(50) NOT NULL,
  `service_final_amount` decimal(10,0) NOT NULL,
  `service_amount_after_tax` decimal(10,0) NOT NULL,
  `refund_quantity` int(11) NOT NULL,
  `refund_quantity_amount` decimal(10,0) NOT NULL,
  `BusniessId` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `invoice_service_item`
--

INSERT INTO `invoice_service_item` (`service_item_id`, `invoice_id`, `service_no`, `service_name`, `service_price`, `service_quantity`, `service_discount`, `service_discount_type`, `service_tax`, `service_tax_type`, `service_final_amount`, `service_amount_after_tax`, `refund_quantity`, `refund_quantity_amount`, `BusniessId`) VALUES
(4370, 0, '', '', '0', 0, '0', '', '0', '', '0', '0', 0, '0', 1),
(4371, 0, '1', 'Hair', '0', 0, '1', '', '0', '', '0', '0', 0, '0', 1),
(4372, 1, '2', 'Color', '12', 0, '2', '', '0', '', '700', '0', 0, '0', 3),
(4373, 0, '1', 'Hair', '500', 0, '2', '', '0', '', '450', '0', 0, '0', 13),
(4374, 0, '2', 'Color', '1000', 0, '2', '', '0', '', '550', '0', 0, '0', 13),
(4375, 0, '3', 'nail', '500', 0, '3', '', '0', '', '1000', '0', 0, '0', 13),
(4376, 0, '', '', '0', 0, '0', '', '0', '', '0', '0', 0, '0', 13),
(4377, 0, '', '', '0', 0, '0', '', '0', '', '0', '0', 0, '0', 13),
(4378, 0, '1', 'Hair', '200', 0, '2', '', '0', '', '100', '0', 0, '0', 13),
(4379, 0, '1', 'Hair Cut', '200', 0, '2', '', '0', '', '150', '0', 0, '0', 13),
(4380, 0, '1', 'hair', '200', 0, '0', '', '0', '', '200', '0', 0, '0', 13),
(4381, 0, '1', 'Hair', '100', 0, '3', '', '0', '', '300', '0', 0, '0', 13),
(4382, 0, '2', 'color', '2', 0, '3', '', '0', '', '0', '0', 0, '0', 13),
(4383, 0, '3', 'remove', '3', 0, '100', '', '0', '', '300', '0', 0, '0', 13),
(4384, 0, '4', 'hair cut', '200', 0, '400', '', '0', '', '80000', '0', 0, '0', 13),
(4385, 0, '1', 'Hair', '1000', 0, '2', '', '0', '', '980', '0', 0, '0', 13),
(4386, 0, '1', 'hair', '100', 0, '2', '', '2', '', '100', '0', 0, '0', 13),
(4387, 0, '2', 'color', '500', 0, '2', '', '4', '', '510', '0', 0, '0', 13),
(4388, 0, '1', 'hair', '1000', 0, '2', '', '3', '', '1009', '0', 0, '0', 13),
(4389, 0, '2', 'color', '5000', 0, '20', '', '5', '', '4200', '0', 0, '0', 13),
(4390, 0, '3', 'facial', '5000', 0, '50', '', '10', '', '2750', '0', 0, '0', 13),
(4391, 0, '', '', '1000', 0, '2', '', '0', '', '1029', '0', 0, '0', 13),
(4392, 0, '1', 'hair', '1000', 0, '2', '', '2', '', '1000', '0', 0, '0', 13),
(4393, 0, '2', 'color', '2000', 0, '2', '', '3', '', '2019', '0', 0, '0', 13),
(4394, 0, '3', 'cutting', '500', 0, '5', '', '2', '', '485', '0', 0, '0', 13),
(4395, 0, '4', 'polish', '1500', 0, '50', '', '20', '', '900', '0', 0, '0', 13),
(4396, 0, '', '', '1000', 0, '2', '', '2', '', '1000', '0', 0, '0', 13),
(4397, 0, '', '', '1000', 0, '2', '', '2', '', '980', '0', 0, '0', 13),
(4398, 0, '', '', '2000', 0, '2', '', '2', '', '1999', '0', 0, '0', 13),
(4399, 0, '', '', '2000', 0, '2', '', '0', '', '2000', '0', 0, '0', 13),
(4400, 0, '', '', '1000', 0, '2', '', '2', '', '1000', '0', 0, '0', 13),
(4401, 0, '', '', '200', 0, '2', '', '2', '', '200', '0', 0, '0', 13),
(4402, 0, '', '', '1599', 0, '6', '', '3', '', '1548', '0', 0, '0', 13),
(4403, 684, '1', 'Hair Color', '1000', 0, '5', '', '2', '', '969', '0', 0, '0', 13),
(4404, 684, '2', 'cutting1', '2000', 0, '5', '', '2', '', '1938', '0', 0, '0', 13),
(4405, 684, '3', 'polish', '3000', 0, '2', '', '3', '', '3028', '0', 0, '0', 13),
(4406, 685, '1', 'hair', '1000', 0, '2', '', '2', '', '1000', '0', 0, '0', 13),
(4407, 685, '2', 'color', '2000', 0, '2', '', '2', '', '1999', '0', 0, '0', 13),
(4408, 686, '1', 'HAIR', '1000', 0, '2', '', '2', '', '1000', '0', 0, '0', 13),
(4409, 687, '1', 'hair', '1000', 0, '2', '', '2', '', '1000', '0', 0, '0', 13),
(4410, 688, '1', 'Hiar', '1000', 0, '2', '', '2', '', '1000', '0', 0, '0', 13),
(4411, 688, '2', 'color', '2000', 0, '2', '', '2', '', '1999', '0', 0, '0', 13),
(4412, 688, '3', 'polish`', '30000', 0, '2', '', '2', '', '29988', '0', 0, '0', 13),
(4416, 0, '1', 'hair', '100', 0, '2', '', '2', '', '100', '0', 0, '0', 13),
(4417, 0, '', '', '0', 0, '0', '', '0', '', '0', '0', 0, '0', 13),
(4418, 0, '', '', '0', 0, '0', '', '0', '', '0', '0', 0, '0', 13),
(4419, 0, '1', 'hair', '1000', 0, '2', '', '2', '', '1000', '0', 0, '0', 13),
(4420, 691, '1', 'hair', '1000', 0, '2', '', '2', '', '1000', '0', 0, '0', 13),
(4421, 691, '2', 'color', '2000', 0, '2', '', '2', '', '1999', '0', 0, '0', 13),
(4422, 692, '1', 'Hair', '1000', 0, '2', '', '2', '', '1000', '0', 0, '0', 13),
(4423, 692, '2', 'color', '2000', 0, '4', '', '5', '', '2016', '0', 0, '0', 13),
(4424, 692, '3', 'polish', '3000', 0, '5', '', '2', '', '2907', '0', 0, '0', 13),
(4425, 692, '4', 'facial', '2500', 0, '10', '', '10', '', '2475', '0', 0, '0', 13),
(4426, 693, '1', 'hair', '1500', 0, '2', '', '3', '', '1514', '0', 0, '0', 13),
(4427, 693, '2', 'color', '500', 0, '2', '', '1', '', '495', '0', 0, '0', 13),
(4428, 694, '1', 'hair', '1000', 0, '10', '', '5', '', '945', '0', 0, '0', 13),
(4429, 694, '2', 'color', '1000', 0, '20', '', '5', '', '840', '0', 0, '0', 13),
(4430, 694, '', '', '0', 0, '0', '', '0', '', '0', '0', 0, '0', 13),
(4431, 694, '', '', '0', 0, '0', '', '0', '', '0', '0', 0, '0', 13),
(4432, 694, '', '', '0', 0, '0', '', '0', '', '0', '0', 0, '0', 13),
(4433, 696, '1', 'hair', '2000', 0, '2', '', '2', '', '1999', '0', 0, '0', 13),
(4434, 696, '2', 'color', '5000', 0, '2', '', '3', '', '5047', '0', 0, '0', 13),
(4435, 697, '', '', '0', 0, '0', '', '0', '', '0', '0', 0, '0', 13),
(4436, 698, '1', 'HAir', '500', 0, '2', '', '5', '', '515', '0', 0, '0', 13),
(4437, 698, '2', 'color', '1000', 0, '2', '', '1', '', '990', '0', 0, '0', 13),
(4438, 698, '3', 'polish', '1500', 0, '10', '', '5', '', '1418', '0', 0, '0', 13),
(4439, 698, '4', 'Facial', '2500', 0, '20', '', '5', '', '2100', '0', 0, '0', 13),
(4440, 698, '5', 'Beared', '2000', 0, '5', '', '4', '', '1976', '0', 0, '0', 13),
(4441, 698, '6', 'skin plosh', '1500', 0, '5', '', '1', '', '1439', '0', 0, '0', 13),
(4442, 699, '1', 'Haie', '1000', 0, '2', '', '2', '', '1000', '0', 0, '0', 13),
(4443, 699, '2', 'color', '1000', 0, '20', '', '10', '', '880', '0', 0, '0', 13),
(4444, 700, '1', 'Hair Cut', '2', 0, '4', '', '5', '', '1000', '0', 0, '0', 13),
(4445, 701, '', 'Select Service Name', '3', 0, '0', '', '0', '', '3000', '0', 0, '0', 13),
(4446, 701, '', '', '3', 0, '0', '', '0', '', '60000', '0', 0, '0', 13),
(4447, 702, '', 'polish', '2', 0, '2', '', '5', '', '4000', '0', 0, '0', 13),
(4448, 703, '1', 'cutting', '5', 0, '100', '', '5', '', '7500', '0', 0, '0', 13),
(4449, 703, '2', 'polish', '10', 0, '2', '', '5', '', '20000', '0', 0, '0', 13),
(4450, 703, '3', 'polish', '40', 0, '2', '', '5', '', '80000', '0', 0, '0', 13),
(4451, 704, '1', 'polish', '10', 0, '2', '', '5', '', '20000', '0', 0, '0', 13),
(4452, 704, '2', 'cutting', '5', 0, '100', '', '50', '', '7500', '0', 0, '0', 13),
(4453, 705, '1', 'cutting', '1500', 0, '100', '', '50', '', '15000', '0', 0, '0', 13),
(4454, 705, '2', 'polish', '2000', 0, '2', '', '5', '', '6000', '0', 0, '0', 13),
(4455, 706, '1', 'polish', '100', 0, '20', '', '20', '', '200', '0', 0, '0', 13),
(4456, 706, '2', 'cutting', '1500', 0, '100', '', '50', '', '7500', '0', 0, '0', 13),
(4457, 707, '1', 'styling', '100', 0, '20', '', '10', '', '1000', '0', 0, '0', 13),
(4458, 708, '1', 'facial', '2500', 0, '200', '', '5', '', '25000', '0', 0, '0', 13),
(4459, 708, '2', 'Hair dryer', '500', 0, '2', '', '10', '', '2500', '0', 0, '0', 13),
(4460, 709, '1', 'facial', '2500', 0, '200', '', '5', '', '2500', '0', 0, '0', 13),
(4461, 709, '2', 'Hair dryer', '500', 0, '2', '', '10', '', '10000', '0', 0, '0', 13),
(4462, 709, '3', 'styling', '100', 0, '20', '', '10', '', '1000', '0', 0, '0', 13),
(4463, 710, '1', 'Hair dryer', '500', 0, '2', '', '10', '', '0', '0', 0, '0', 13),
(4466, 712, '1', 'facial', '2500', 0, '200', '', '5', '', '25000', '0', 0, '0', 13),
(4467, 712, '2', 'Hair dryer', '500', 0, '2', '', '10', '', '2500', '0', 0, '0', 13),
(4468, 713, '1', 'facial', '2500', 0, '200', '', '5', '', '25000', '0', 0, '0', 13),
(4469, 713, '2', 'Hair dryer', '500', 0, '2', '', '10', '', '2500', '0', 0, '0', 13),
(4470, 714, '1', 'facial', '2500', 0, '200', '', '5', '', '12500', '0', 0, '0', 13),
(4471, 714, '2', 'Hair dryer', '500', 0, '2', '', '10', '', '5000', '0', 0, '0', 13),
(4472, 715, '1', '', '0', 0, '0', '', '0', '', '0', '0', 0, '0', 13),
(4473, 716, '1', 'styling', '100', 0, '20', '', '10', '', '1000', '0', 0, '0', 13),
(4474, 716, '2', 'Hair dryer', '500', 0, '2', '', '10', '', '2500', '0', 0, '0', 13),
(4476, 718, '1', '', '0', 0, '0', '', '0', '', '0', '0', 0, '0', 13),
(4477, 722, '1', 'facial', '2500', 0, '200', '', '5', '', '25000', '0', 0, '0', 13),
(4478, 722, '2', 'Hair dryer', '500', 0, '2', '', '10', '', '2500', '0', 0, '0', 13),
(4479, 723, '1', '', '0', 0, '0', '', '0', '', '0', '0', 0, '0', 13),
(4480, 724, '1', 'facial', '2500', 0, '200', '', '5', '', '25000', '0', 0, '0', 13),
(4481, 725, '1', 'facial', '2500', 0, '200', '', '5', '', '25000', '0', 0, '0', 13),
(4482, 725, '2', 'Hair dryer', '500', 0, '2', '', '10', '', '2500', '0', 0, '0', 13),
(4483, 726, '1', 'test', '500', 0, '10', '', '5', '', '5000', '0', 0, '0', 13),
(4484, 727, '1', 'Hair Cut', '500', 0, '20', '', '10', '', '5000', '0', 0, '0', 13),
(4485, 728, '1', 'styling', '100', 0, '20', '', '10', '', '1000', '0', 0, '0', 13),
(4486, 728, '2', 'Hair dryer', '500', 0, '2', '', '10', '', '2500', '0', 0, '0', 13),
(4487, 729, '1', 'styling', '100', 0, '20', '', '10', '', '1000', '0', 0, '0', 13),
(4488, 730, '1', 'Hair Cut', '500', 0, '100', '', '10', '', '5000', '0', 0, '0', 13),
(4489, 731, '1', 'facial', '2500', 0, '200', '', '5', '', '25000', '0', 0, '0', 13),
(4490, 731, '2', 'styling', '100', 0, '20', '', '10', '', '500', '0', 0, '0', 13),
(4491, 731, '3', 'Hair dryer', '500', 0, '2', '', '10', '', '12500', '0', 0, '0', 13),
(4492, 731, '4', 'Nail polish', '1000', 0, '200', '', '2', '', '20000', '0', 0, '0', 13),
(4493, 732, '1', 'Hair Cut', '500', 0, '100', '', '0', '', '500', '0', 0, '0', 13),
(4494, 733, '1', 'polish', '2000', 0, '2', '', '5', '', '20000', '0', 0, '0', 13),
(4495, 734, '1', 'Hair dryer', '500', 0, '2', '', '10', '', '5000', '0', 0, '0', 13),
(4496, 735, '1', 'Hair Cut', '500', 0, '10', '', '50', '', '5000', '0', 0, '0', 13),
(4497, 736, '1', 'facial', '2500', 0, '200', '', '5', '', '25000', '0', 0, '0', 13),
(4498, 737, '1', 'Nail Polis', '10', 0, '10', '', '10', '', '50', '0', 0, '0', 13),
(4499, 738, '1', 'facial', '2500', 0, '200', '', '5', '', '25000', '0', 0, '0', 13),
(4500, 739, '1', 'Hair Cut', '500', 0, '10', '', '5', '', '5000', '0', 0, '0', 13),
(4501, 740, '1', 'cutting', '1500', 0, '100', '', '50', '', '28500', '0', 0, '0', 13),
(4502, 741, '1', 'styling', '100', 0, '20', '', '10', '', '1000', '0', 0, '0', 13),
(4503, 742, '1', 'Nail polish', '1000', 0, '200', '', '2', '', '10000', '0', 0, '0', 13),
(4504, 743, '1', 'styling', '100', 0, '20', '', '10', '', '1000', '0', 0, '0', 13),
(4505, 744, '1', 'styling', '100', 0, '20', '', '10', '', '500', '0', 0, '0', 13),
(4506, 745, '1', 'styling', '100', 0, '20', '', '10', '', '500', '0', 0, '0', 13),
(4507, 746, '1', 'cutting', '1500', 0, '100', '', '50', '', '15000', '0', 0, '0', 13),
(4508, 747, '1', 'styling', '100', 0, '20', '', '10', '', '500', '0', 0, '0', 13),
(4509, 747, '2', 'Hair dryer', '500', 0, '2', '', '10', '', '5000', '0', 0, '0', 13),
(4510, 748, '1', 'styling', '100', 0, '20', '', '10', '', '200', '0', 0, '0', 13),
(4511, 748, '2', 'Hair dryer', '500', 0, '2', '', '10', '', '2500', '0', 0, '0', 13),
(4512, 748, '3', 'facial', '2500', 0, '200', '', '5', '', '2500', '0', 0, '0', 13),
(4513, 748, '4', 'Nail polish', '1000', 0, '200', '', '2', '', '1000', '0', 0, '0', 13),
(4514, 749, '1', 'facial', '2500', 0, '200', '', '5', '', '25000', '0', 0, '0', 13),
(4515, 749, '2', 'Hair dryer', '500', 0, '2', '', '10', '', '2500', '0', 0, '0', 13),
(4516, 749, '3', 'styling', '100', 0, '20', '', '10', '', '200', '0', 0, '0', 13),
(4517, 750, '1', 'facial', '2500', 0, '200', '', '5', '', '25000', '0', 0, '0', 13),
(4518, 750, '2', 'styling', '100', 0, '20', '', '10', '', '500', '0', 0, '0', 13),
(4519, 750, '3', 'Hair dryer', '500', 0, '2', '', '10', '', '2500', '0', 0, '0', 13),
(4520, 751, '1', '', '0', 0, '0', '', '0', '', '0', '0', 0, '0', 13),
(4521, 752, '1', 'Hair dryer', '500', 0, '2', '', '10', '', '5000', '0', 0, '0', 13),
(4522, 753, '1', 'Hair dryer', '500', 0, '2', '', '10', '', '0', '0', 0, '0', 13),
(4523, 754, '1', 'facial', '3000', 10, '10', '%', '5', '5', '30000', '0', 0, '0', 13),
(4524, 754, '2', 'hair color', '1000', 4, '100', '', '0', '', '4000', '0', 0, '0', 13),
(4525, 755, '1', 'hair color', '1000', 4, '100', 'va', '5', '%', '4000', '0', 0, '0', 13),
(4526, 755, '2', 'Hair Cut', '500', 10, '10', '', '10', '', '5000', '0', 0, '0', 13),
(4527, 756, '1', 'cutting', '1500', 2, '100', '', '50', '', '3000', '0', 0, '0', 13),
(4528, 756, '2', 'hair color', '1000', 4, '100', '', '5', '', '4000', '0', 0, '0', 13),
(4536, 757, '1', 'hair color', '1000', 2, '300', 'va', '5', '%', '2000', '0', 0, '0', 13),
(4537, 757, '2', 'facial', '3000', 3, '10', '%', '5', '%', '9000', '0', 0, '0', 13),
(4538, 759, '1', 'Hair Cut', '500', 2, '10', '%', '10', '%', '1000', '0', 0, '0', 13),
(4539, 759, '2', 'facial', '3000', 4, '10', '%', '5', '%', '12000', '0', 0, '0', 13),
(4544, 760, '1', 'facial', '3000', 5, '22', '%', '14', '%', '15000', '13800', 0, '0', 13),
(4545, 760, '2', 'styling', '100', 5, '20', 'va', '15', 'va', '500', '495', 0, '0', 13),
(4548, 761, '1', 'facial', '10', 3000, '20', 'va', '10', '%', '30000', '32980', 0, '0', 13),
(4549, 761, '2', 'styling', '5', 100, '20', 'va', '10', 'va', '500', '490', 0, '0', 13),
(4557, 763, '1', 'facial', '3000', 10, '10', '%', '5', '%', '30000', '28500', 0, '0', 13),
(4558, 763, '2', 'Nail Polis', '500', 10, '10', 'va', '2', '%', '5000', '5090', 0, '0', 13),
(4559, 763, '3', 'Hair Cut', '500', 4, '10', '%', '10', '%', '2000', '2000', 0, '0', 13),
(4560, 763, '4', 'cutting', '1500', 4, '100', 'va', '49', 'va', '6000', '5949', 0, '0', 13),
(4561, 763, '5', 'test', '500', 10, '10', '%', '5', 'va', '5000', '4505', 0, '0', 13),
(4562, 763, '6', 'facial', '3000', 5, '10', '%', '5', '%', '15000', '14250', 0, '0', 13),
(4563, 763, '7', 'styling', '100', 4, '20', 'va', '10', 'va', '400', '390', 0, '0', 13),
(4564, 763, '8', 'hair color', '1000', 4, '100', 'va', '5', '%', '4000', '4100', 0, '0', 13),
(4565, 763, '9', 'hair color', '1000', 1, '100', 'va', '5', '%', '1000', '950', 0, '0', 13),
(4566, 763, '10', 'test', '500', 4, '10', 'va', '5', '%', '2000', '2090', 0, '0', 13),
(4587, 765, '1', 'cutting', '1500', 10, '100', 'va', '50', 'va', '15000', '14950', 0, '0', 13),
(4590, 767, '1', 'polish', '2000', 10, '2', 'va', '5', 'va', '20000', '20003', 0, '0', 13),
(4591, 767, '2', 'cutting', '1500', 10, '100', '%', '50', '%', '15000', '7500', 0, '0', 13),
(4592, 766, '1', 'test', '10', 500, '10', 'va', '5', 'va', '5000', '4995', 0, '0', 13),
(4593, 766, '2', 'test', '10', 500, '10', '%', '5', 'va', '5000', '4505', 0, '0', 13),
(4595, 768, '1', 'cutting', '1', 1500, '100', 'va', '50', 'va', '1500', '1450', 0, '0', 13),
(4596, 768, '2', 'Hair Cut', '500', 10, '10', '%', '10', 'va', '5000', '4510', 0, '0', 13),
(4597, 768, '3', 'test', '500', 4, '10', 'va', '5', 'va', '2000', '1995', 0, '0', 13),
(4598, 769, '1', 'Nail polish', '1000', 10, '200', 'va', '2', '%', '10000', '10000', 0, '0', 13),
(4599, 769, '3', 'test', '500', 1, '10', 'va', '5', '%', '500', '500', 0, '0', 13),
(4600, 769, '4', 'Nail polish', '1000', 10, '200', '', '2', 'va', '10000', '9900', 0, '0', 13),
(4601, 769, '5', 'Nail polish', '0', 0, '0', '', '0', '', '0', '0', 0, '0', 13),
(4602, 770, '1', 'test', '500', 10, '10', 'va', '5', '%', '5000', '5240', 0, '0', 13),
(4603, 770, '2', 'Nail polish', '1000', 10, '200', 'va', '2', '%', '10000', '10000', 0, '0', 13),
(4604, 771, '1', '', '0', 0, '0', 'va', '0', 'va', '0', '0', 0, '0', 13),
(4607, 773, '1', 'Hair Cut', '650', 2, '16', '%', '10', '%', '1300', '1222', 0, '0', 13),
(4608, 773, '2', 'cutting', '1500', 1, '100', 'va', '50', 'va', '1500', '1450', 0, '0', 13),
(4609, 764, '1', 'Hair Color', '2', 1000, '100', 'va', '5', '%', '2000', '2000', 0, '0', 13),
(4610, 764, '2', 'Hair Color', '4', 1000, '100', 'va', '5', '%', '4000', '4100', 0, '0', 13),
(4611, 764, '3', 'Nail Polis', '4', 500, '10', 'va', '2', '%', '2000', '2030', 0, '0', 13),
(4612, 764, '4', 'Nail Polis', '4', 500, '10', 'va', '2', '%', '2000', '2030', 0, '0', 13),
(4613, 764, '5', 'Hair Cut', '5', 500, '10', '%', '10', '%', '2500', '2500', 0, '0', 13),
(4614, 764, '6', 'Hair Cut', '10', 500, '10', '%', '10', '%', '5000', '5000', 0, '0', 13),
(4615, 764, '7', 'Nail Polis', '3', 500, '10', 'va', '2', '%', '1500', '1520', 0, '0', 13),
(4616, 764, '8', 'Nail Polis', '4', 500, '10', 'va', '2', '%', '2000', '2030', 0, '0', 13),
(4617, 764, '9', 'cutting', '4', 1500, '100', '%', '50', '%', '6000', '3000', 0, '0', 13),
(4618, 764, '10', 'cutting', '3', 1500, '100', '%', '50', '%', '4500', '2250', 0, '0', 13),
(4619, 764, '11', 'facial', '1', 3000, '10', 'va', '5', 'va', '3000', '2995', 0, '0', 13),
(4620, 764, '12', 'facial', '1', 3000, '10', '%', '5', '%', '3000', '2850', 0, '0', 13),
(4621, 764, '13', 'styling', '1', 100, '20', '%', '10', '%', '100', '90', 0, '0', 13),
(4622, 764, '14', 'hair color', '2', 1000, '100', 'va', '5', '%', '2000', '2000', 0, '0', 13),
(4623, 764, '15', 'facial', '3', 3000, '10', 'va', '5', 'va', '9000', '8995', 0, '0', 13),
(4624, 764, '16', 'hair color', '4', 1000, '100', '%', '5', '%', '4000', '200', 0, '0', 13),
(4625, 764, '17', 'styling', '1', 100, '20', '%', '10', '%', '100', '90', 0, '0', 13),
(4626, 764, '18', 'cutting', '4', 1500, '100', '', '50', '', '6000', '6000', 0, '0', 13),
(4627, 764, '19', 'Hair Cut', '3', 500, '10', '', '10', '', '1500', '1500', 0, '0', 13),
(4628, 764, '20', 'facial', '20', 3000, '10', '', '5', '', '60000', '60000', 0, '0', 13),
(4630, 774, '1', 'Hair Color', '1', 1000, '100', 'va', '5', '%', '1000', '950', 0, '0', 13),
(4631, 774, '2', 'Hair Cut', '650', 2, '10', '%', '10', '%', '1300', '1300', 0, '0', 13),
(4639, 711, '1', 'Hair dryer', '2', 500, '2', 'va', '10', '', '1000', '1000', 0, '0', 13),
(4640, 711, '2', 'facial', '3', 2500, '200', 'va', '5', '', '7500', '7500', 0, '0', 13),
(4642, 762, '1', 'facial', '3000', 5, '10', '%', '5', '%', '15000', '14250', 0, '0', 13),
(4643, 762, '2', 'hair color', '1000', 4, '100', 'va', '5', '%', '4000', '4100', 0, '0', 13),
(4644, 762, '3', 'Hair Cut', '500', 1, '10', '%', '10', '%', '500', '500', 0, '0', 13),
(4645, 762, '4', 'polish', '2000', 3, '2', 'va', '5', 'va', '6000', '6003', 0, '0', 13),
(4646, 762, '5', 'test', '500', 5, '10', 'va', '5', 'va', '2500', '2495', 0, '0', 13),
(4647, 762, '6', 'polish', '2000', 3, '2', 'va', '5', 'va', '6000', '6003', 0, '0', 13),
(4648, 762, '7', 'facial', '3000', 6, '10', '%', '5', '%', '18000', '17100', 0, '0', 13),
(4649, 762, '8', 'Hair Color', '1000', 10, '100', 'va', '5', '%', '10000', '10400', 0, '0', 13),
(4650, 772, '1', 'Nail polish', '10', 1000, '20', '%', '2', '%', '10000', '8200', 0, '0', 13),
(4651, 772, '2', 'polish', '5', 2000, '2', '%', '5', '%', '10000', '10300', 0, '0', 13),
(4652, 775, '1', 'Hair Cut', '20', 650, '10', '%', '10', 'va', '13000', '11710', 0, '0', 13),
(4653, 776, '1', 'Hair Color', '1000', 2, '100', 'va', '10', '%', '2000', '2100', 0, '0', 13),
(4654, 689, '1', 'hair', '2', 1000, '2', '%', '2', '', '2000', '2000', 0, '0', 13),
(4655, 717, '1', 'styling', '2', 100, '20', '%', '10', '', '200', '200', 0, '0', 13),
(4658, 777, '1', 'Nail Polis', '2', 500, '10', 'va', '2', '%', '1000', '1010', 0, '0', 13),
(4659, 777, '2', 'Hair Color', '2', 1000, '100', 'va', '5', '%', '2000', '2000', 0, '0', 13),
(4662, 778, '1', 'Nail Polis', '2', 500, '10', 'va', '2', '%', '1000', '1010', 0, '0', 13),
(4663, 778, '2', 'Hair Cut', '5', 650, '10', '%', '10', '%', '3250', '3250', 0, '0', 13),
(4664, 778, '3', 'Hair Color', '1000', 2, '100', 'va', '5', '%', '2000', '2000', 0, '0', 13),
(4670, 779, '1', 'Hair Cut', '10', 650, '10', '%', '10', '%', '6500', '6500', 0, '0', 13),
(4672, 780, '1', 'Nail Polis', '2', 500, '10', 'va', '2', '%', '1000', '1010', 0, '0', 13),
(4673, 781, '1', 'Hair Color', '1000', 10, '100', 'va', '5', '%', '10000', '10400', 0, '0', 13),
(4674, 782, '1', 'Hair Color', '1000', 2, '100', 'va', '5', '%', '2000', '2000', 0, '0', 13),
(4675, 783, '1', 'Hair Color', '1000', 10, '100', 'va', '5', '%', '10000', '10400', 0, '0', 13),
(4676, 784, '1', 'Hair Color', '1000', 10, '100', 'va', '5', '%', '10000', '10400', 0, '0', 13),
(4677, 784, '2', 'Nail Polis', '500', 10, '10', 'va', '2', '%', '5000', '5090', 0, '0', 13),
(4681, 785, '1', 'Hair Color', '10', 1000, '100', 'va', '5', '%', '10000', '10400', 0, '0', 13),
(4682, 785, '2', 'Nail Polis', '5', 500, '10', 'va', '2', '%', '2500', '2540', 0, '0', 13),
(4683, 785, '3', 'Hair Color', '2', 1000, '100', 'va', '5', '%', '2000', '2000', 0, '0', 13),
(4686, 786, '1', 'Hair Color', '10', 1000, '100', 'va', '5', '%', '10000', '10400', 0, '0', 13),
(4687, 786, '2', 'Nail Polis', '5', 500, '10', 'va', '2', '%', '2500', '2540', 0, '0', 13),
(4691, 787, '1', 'Hair Color', '10', 1000, '100', 'va', '5', '%', '10000', '10400', 0, '0', 13),
(4692, 787, '2', 'Nail Polis', '5', 500, '10', 'va', '2', '%', '2500', '2540', 0, '0', 13),
(4693, 787, '3', 'Hair Color', '2', 1000, '100', 'va', '5', '%', '2000', '2000', 0, '0', 13),
(4695, 788, '1', 'Hair Color', '10', 1000, '100', 'va', '5', '%', '10000', '10400', 0, '0', 13),
(4697, 789, '1', 'Hair Color', '10', 1000, '100', 'va', '5', '%', '10000', '10400', 0, '0', 13),
(4699, 790, '1', 'Hair Color', '5', 1000, '100', 'va', '5', '%', '5000', '5150', 0, '0', 13),
(4701, 791, '1', 'Hair Color', '2', 1000, '100', 'va', '5', '%', '2000', '2000', 0, '0', 13),
(4703, 792, '1', 'Hair Color', '5', 1000, '100', 'va', '5', '%', '5000', '5150', 0, '0', 13),
(4704, 793, '1', 'Hair Color', '1000', 25, '100', 'va', '5', '%', '25000', '26150', 0, '0', 13),
(4706, 795, '1', 'Nail Polis', '500', 10, '10', 'va', '2', '%', '5000', '5090', 0, '0', 13),
(4707, 794, '1', 'Hair Color', '15', 1000, '100', 'va', '5', '%', '15000', '15650', 0, '0', 13),
(4708, 796, '1', 'Nail Polis', '500', 10, '10', 'va', '2', '%', '5000', '5090', 0, '0', 13),
(4710, 797, '1', 'Hair Color', '15', 1000, '100', 'va', '5', '%', '15000', '15650', 0, '0', 13),
(4712, 798, '1', 'Hair Color', '12', 1000, '100', 'va', '5', '%', '12000', '12500', 0, '0', 13),
(4714, 799, '1', 'Nail Polis', '15', 500, '10', 'va', '2', '%', '7500', '7640', 0, '0', 13),
(4715, 800, '1', 'Hair Color', '1000', 10, '100', 'va', '5', '%', '10000', '10400', 0, '0', 13),
(4717, 802, '1', 'Hair Color', '1000', 10, '100', 'va', '5', '%', '10000', '10400', 0, '0', 13),
(4718, 801, '1', 'Hair Color', '20', 1000, '100', 'va', '5', '%', '20000', '20900', 0, '0', 13),
(4720, 803, '1', 'Hair Color', '25', 1000, '100', 'va', '5', '%', '25000', '26150', 0, '0', 13),
(4722, 804, '1', 'Hair Cut', '15', 650, '10', '%', '10', '%', '9750', '9750', 0, '0', 13),
(4724, 805, '1', 'Hair Color', '14', 1000, '100', 'va', '5', '%', '14000', '14600', 0, '0', 13),
(4726, 806, '1', 'Hair Color', '15', 1000, '100', 'va', '5', '%', '15000', '15650', 0, '0', 13),
(4727, 807, '1', 'Hair Color', '1000', 15, '100', 'va', '5', '%', '15000', '15650', 0, '0', 13),
(4728, 808, '1', 'Hair Color', '1000', 15, '100', 'va', '5', '%', '15000', '15650', 0, '0', 13),
(4730, 810, '1', 'Nail Polis', '15', 500, '10', 'va', '2', '%', '7500', '7640', 0, '0', 13),
(4731, 811, '1', 'Hair Color', '1000', 12, '100', 'va', '5', '%', '12000', '12500', 0, '0', 13),
(4733, 812, '1', 'Nail Polis', '15', 500, '10', 'va', '2', '%', '7500', '7640', 0, '0', 13),
(4735, 813, '1', 'Hair Color', '10', 1000, '100', 'va', '5', '%', '10000', '10400', 0, '0', 13),
(4737, 814, '1', 'Nail Polis', '10', 500, '10', 'va', '2', '%', '5000', '5090', 0, '0', 13),
(4738, 814, '2', 'Hair Color', '1000', 20, '100', 'va', '5', '%', '20000', '20900', 0, '0', 13),
(4740, 816, '1', 'Hair Cut', '650', 16, '10', '%', '10', '%', '10400', '10400', 0, '0', 13),
(4741, 815, '1', 'Hair Color', '15', 1000, '100', 'va', '5', '%', '15000', '15650', 0, '0', 13),
(4743, 817, '1', 'Hair Color', '17', 1000, '100', 'va', '5', '%', '17000', '17750', 0, '0', 13),
(4746, 818, '1', 'Hair Color', '1000', 10, '100', 'va', '5', '%', '10000', '10400', 0, '0', 13),
(4748, 819, '1', 'Hair Color', '12', 1000, '100', 'va', '5', '%', '12000', '12500', 0, '0', 13),
(4750, 820, '1', 'Hair Color', '14', 1000, '100', 'va', '5', '%', '14000', '14600', 0, '0', 13),
(4752, 821, '1', 'Hair Color', '15', 1000, '100', 'va', '5', '%', '15000', '15650', 0, '0', 13),
(4754, 822, '1', 'Hair Color', '15', 1000, '100', 'va', '5', '%', '15000', '15650', 0, '0', 13),
(4756, 823, '1', 'Hair Color', '15', 1000, '100', 'va', '5', '%', '15000', '15650', 0, '0', 13),
(4759, 824, '1', 'Hair Color', '1000', 10, '100', 'va', '5', '%', '10000', '10400', 0, '0', 13),
(4762, 825, '1', 'Hair Color', '10', 1000, '100', 'va', '5', '%', '10000', '10400', 0, '0', 13),
(4763, 825, '2', 'Hair Cut', '15', 650, '10', '%', '10', '%', '9750', '9750', 0, '0', 13),
(4764, 825, '3', 'Hair Cut', '650', 15, '10', '%', '10', '%', '9750', '9750', 0, '0', 13),
(4767, 826, '1', 'Nail Polis', '500', 19, '10', 'va', '2', '%', '9500', '9680', 0, '0', 13),
(4770, 827, '1', 'Nail Polis', '500', 10, '10', 'va', '2', '%', '5000', '5090', 0, '0', 13),
(4773, 828, '1', 'Nail Polis', '500', 10, '10', 'va', '2', '%', '5000', '5090', 0, '0', 13),
(4777, 829, '1', 'Hair Color', '1000', 12, '100', 'va', '5', '%', '12000', '12500', 0, '0', 13),
(4779, 830, '1', 'Hair Color', '1000', 19, '100', 'va', '5', '%', '19000', '19850', 0, '0', 13),
(4782, 831, '1', 'Nail Polis', '500', 15, '10', 'va', '2', '%', '7500', '7640', 0, '0', 13),
(4785, 832, '1', 'Nail Polis', '500', 78, '10', 'va', '2', '%', '39000', '39770', 0, '0', 13),
(4788, 833, '1', 'Hair Color', '1000', 35, '100', 'va', '5', '%', '35000', '36650', 0, '0', 13),
(4792, 835, '1', 'Hair Color', '1000', 25, '100', 'va', '5', '%', '25000', '26150', 0, '0', 13),
(4795, 836, '1', 'Hair Color', '1000', 35, '100', 'va', '5', '%', '35000', '36650', 0, '0', 13),
(4798, 837, '1', 'Hair Color', '1000', 45, '100', 'va', '5', '%', '45000', '47150', 0, '0', 13),
(4805, 834, '1', 'Hair Color', '10', 1000, '100', 'va', '5', '%', '10000', '10400', 0, '0', 13),
(4808, 839, '1', 'Nail Polis', '20', 500, '10', 'va', '2', '%', '10000', '10190', 5, '2500', 13),
(4809, 839, '2', 'Nail Polis', '30', 500, '10', 'va', '2', '%', '15000', '15290', 5, '2500', 13),
(4810, 838, '1', 'Hair Color', '25', 1000, '100', 'va', '5', '%', '25000', '26150', 5, '5000', 13),
(4811, 838, '2', 'Nail Polis', '10', 500, '10', 'va', '2', '%', '5000', '5090', 2, '1000', 13),
(4813, 840, '1', 'Hair Color', '1000', 25, '100', 'va', '5', '%', '25000', '26150', 5, '5000', 13),
(4825, 843, '1', '', '0', 0, '0', 'va', '0', 'va', '0', '0', 0, '0', 13),
(4832, 841, '1', 'Hair Color', '1000', 35, '100', 'va', '5', '%', '35000', '36650', 5, '5000', 13),
(4833, 844, '1', '', '0', 0, '0', 'va', '0', 'va', '0', '0', 0, '0', 13),
(4837, 842, '1', 'Hair Color', '1000', 45, '100', 'va', '5', '%', '45000', '47150', 0, '0', 13),
(4838, 842, '2', 'Nail Polis', '500', 37, '10', 'va', '2', '%', '18500', '18860', 0, '0', 13),
(4839, 690, '1', 'hair', '1000', 10, '2', '%', '2', '', '10000', '10000', 0, '0', 13),
(4840, 690, '', 'colr', '1000', 10, '5', '%', '-2', '', '10000', '10000', 0, '0', 13),
(4842, 845, '1', 'Hair Color', '1000', 2, '100', 'va', '5', '%', '2000', '2000', 0, '0', 13),
(4843, 846, '1', 'Hair Color', '1000', 10, '100', 'va', '6', '%', '10000', '10500', 0, '0', 13),
(4844, 846, '2', 'Hair Cut', '650', 10, '10', '%', '10', '%', '6500', '6500', 0, '0', 13),
(4847, 847, '1', 'Nail Polis', '500', 2, '10', 'va', '2', '%', '1000', '1010', 1, '500', 13),
(4850, 848, '1', 'Hair Color', '1000', 10, '5', '%', '6', '%', '10000', '10100', 2, '2000', 13),
(4851, 848, '2', 'Nail Polis', '500', 5, '10', 'va', '2', '%', '2500', '2540', 2, '1000', 13),
(4856, 849, '1', 'Nail Polis', '500', 4, '10', 'va', '2', '%', '2000', '2030', 0, '0', 13),
(4857, 849, '2', 'Hair Color', '1000', 2, '5', '%', '6', '%', '2000', '2020', 0, '0', 13),
(4861, 850, '1', 'Hair Cut', '650', 10, '10', '%', '10', '%', '6500', '6500', 4, '2600', 13),
(4864, 852, '1', 'Cutting', '2000', 20, '10', 'va', '2', '%', '40000', '40790', 0, '0', 602),
(4865, 851, '1', 'Hair Color', '1000', 10, '5', '%', '6', '%', '10000', '10100', 0, '0', 13),
(4866, 851, '2', 'Hair Cut', '650', 2, '10', '%', '10', '%', '1300', '1300', 0, '0', 13),
(4869, 853, '1', 'Nail Polis', '500', 10, '10', 'va', '2', '%', '5000', '5090', 0, '0', 13),
(4878, 855, '1', 'Hair Color', '1000', 15, '5', '%', '6', '%', '15000', '15150', 0, '0', 13),
(4879, 855, '2', 'Hair Color', '20', 1000, '5', '%', '6', '%', '20000', '20200', 0, '0', 13),
(4880, 854, '1', 'Nail Polis', '500', 15, '10', 'va', '2', '%', '7500', '7640', 4, '2000', 13),
(4881, 854, '2', 'Hair Color', '10', 1000, '5', '%', '6', '%', '10000', '10100', 3, '30', 13),
(4883, 856, '1', 'Nail Polis', '500', 20, '10', 'va', '2', '%', '10000', '10190', 0, '0', 13),
(4884, 856, '2', '', '0', 0, '0', 'va', '0', 'va', '0', '0', 0, '0', 13),
(4888, 857, '1', 'Nail Polis', '500', 146, '10', 'va', '2', '%', '73000', '74450', 0, '0', 13),
(4892, 858, '1', 'Hair Color', '1000', 20, '5', '%', '6', '%', '20000', '20200', 5, '5000', 13),
(4898, 859, '1', 'Makeup', '50000', 14, '500', 'va', '19', '%', '700000', '832500', 0, '0', 13),
(4899, 859, '2', 'Spa', '2', 15000, '200', 'va', '10', '%', '30000', '32800', 0, '0', 13),
(4900, 859, '3', 'Hair Cut', '10', 650, '10', '%', '10', '%', '6500', '6500', 0, '0', 13),
(4908, 860, '1', 'Hair Color', '1000', 20, '5', '%', '6', '%', '20000', '20200', 2, '2000', 13),
(4909, 860, '2', 'Spa', '15000', 2, '200', 'va', '10', '%', '30000', '32800', 1, '15000', 13),
(4910, 860, '3', 'Makeup', '2', 50000, '500', 'va', '19', '%', '100000', '118500', 5, '10', 13),
(4911, 866, '1', 'Nail Polis', '500', 10, '10', 'va', '2', '%', '5000', '5090', 0, '0', 13),
(4917, 867, '1', 'Hair Color', '1000', 10, '5', '%', '6', '%', '10000', '10100', 0, '0', 13),
(4918, 867, '2', 'Nail Polis', '500', 15, '10', 'va', '2', '%', '7500', '7640', 0, '0', 13),
(4919, 867, '3', 'Hair Color', '10', 1000, '5', '%', '6', '%', '10000', '10100', 0, '0', 13),
(4920, 855, '1', 'Cutting', '2000', 10, '10', 'va', '2', '%', '20000', '20390', 0, '0', 602),
(4923, 856, '1', 'spa', '10000', 10, '5', '%', '10', '%', '100000', '105000', 0, '0', 602),
(4924, 856, '2', 'Cutting', '2000', 15, '10', 'va', '2', '%', '30000', '30590', 0, '0', 602),
(4929, 878, '1', 'Hair Color', '1000', 10, '5', '%', '6', '%', '10000', '10100', 2, '2000', 13),
(4930, 878, '2', 'Nail Polis', '500', 2, '10', 'va', '2', '%', '1000', '1010', 1, '500', 13),
(4931, 879, '1', 'Hair Color', '1000', 10, '5', '%', '6', '%', '10000', '10100', 0, '0', 13),
(4932, 879, '1', 'Hair Color', '1000', 12, '5', '%', '6', '%', '12000', '12120', 0, '0', 13),
(4933, 879, '1', 'Hair Color', '1000', 10, '5', '%', '6', '%', '10000', '10100', 0, '0', 13),
(4934, 879, '1', 'Hair Color', '1000', 12, '5', '%', '6', '%', '12000', '12120', 0, '0', 13);

-- --------------------------------------------------------

--
-- Table structure for table `manufacturer`
--

CREATE TABLE `manufacturer` (
  `manufacturer_id` int(11) NOT NULL,
  `manufacturer_name` varchar(255) NOT NULL,
  `is_deleted` int(11) NOT NULL,
  `BusniessId` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `manufacturer`
--

INSERT INTO `manufacturer` (`manufacturer_id`, `manufacturer_name`, `is_deleted`, `BusniessId`) VALUES
(1, 'Dell', 0, 13),
(2, 'Hp', 0, 13),
(3, 'Lenovo', 0, 13),
(4, 'MacOs', 1, 13);

-- --------------------------------------------------------

--
-- Table structure for table `pricing_list`
--

CREATE TABLE `pricing_list` (
  `ID` int(11) NOT NULL,
  `ServiceName` varchar(100) NOT NULL,
  `ServiceTime` varchar(100) NOT NULL,
  `Price` varchar(100) NOT NULL,
  `Discount` varchar(100) NOT NULL,
  `DiscountType` varchar(25) NOT NULL,
  `Tax` varchar(100) NOT NULL,
  `TaxType` varchar(25) NOT NULL,
  `is_deleted` int(11) NOT NULL,
  `BusniessId` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `pricing_list`
--

INSERT INTO `pricing_list` (`ID`, `ServiceName`, `ServiceTime`, `Price`, `Discount`, `DiscountType`, `Tax`, `TaxType`, `is_deleted`, `BusniessId`) VALUES
(1, 'Hair Color', '15:57', '1000', '5', '%', '6', '%', 0, 13),
(1, 'Facial', '20:31', '1000', '5', '%', '2', '%', 0, 601),
(2, 'Nail Polis', '15:58', '500', '10', 'va', '2', '%', 0, 13),
(3, 'Hair Cut', '00:17', '650', '10', '%', '10', '%', 0, 13),
(4, 'cutting', '13:35', '1500', '100', '', '50', '', 0, 13),
(5, 'polish', '14:36', '2000', '2', '', '5', '', 0, 13),
(6, 'test', '12:51', '500', '10', '', '5', '', 1, 13),
(7, 'Nail polish', '04:19', '1000', '200', '', '2', '%', 0, 13),
(17, 'Cutting', '18:33', '2000', '10', 'va', '2', '%', 0, 602),
(18, 'Spa', '21:42', '15000', '200', 'va', '10', '%', 0, 13),
(18, 'spa', '20:12', '10000', '5', '%', '10', '%', 0, 602),
(19, 'Makeup', '21:44', '50000', '500', 'va', '19', '%', 0, 13),
(20, 'full body spa', '20:11', '25000', '5', '%', '10', '%', 0, 13);

-- --------------------------------------------------------

--
-- Table structure for table `request_a_demo`
--

CREATE TABLE `request_a_demo` (
  `ID` int(11) NOT NULL,
  `requesttime` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `Name` varchar(70) NOT NULL,
  `Email` varchar(40) NOT NULL,
  `BusniessName` varchar(100) NOT NULL,
  `City` varchar(50) NOT NULL,
  `Phone` varchar(25) NOT NULL,
  `SoftwareTypes` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `request_a_demo`
--

INSERT INTO `request_a_demo` (`ID`, `requesttime`, `Name`, `Email`, `BusniessName`, `City`, `Phone`, `SoftwareTypes`) VALUES
(55, '2022-08-20 18:25:52', 'Fiiza', 'fiza12@gmail.com', 'fiza', 'Peshawar', '0000-0000000', 'Salon Management System'),
(56, '2023-05-06 11:10:11', 'ALi', 'Ali_akbar129@gmail.com', 'ali', 'Hasilpur', '0326-4027897', 'Retail Management System'),
(57, '2023-05-06 11:26:53', 'Haris_Ali_kasuri', 'hafizkasuri12@gmail.com', 'Hafiz Haris', 'Gujranwala', '0304-9597981', 'Gym Management System'),
(58, '2022-08-22 15:37:04', 'Ali Hamza', 'alihamza12@gmail.com', 'HamzaAliSaloon', 'Gujranwala', '0000-0000000', 'Salon Management System'),
(59, '2022-08-25 17:52:56', 'Muhammad Hamza', 'hjutt628@gmail.com', 'jja', 'Hyderabad', '0000000000', 'Practice Management System'),
(601, '2022-10-18 18:33:13', 'Eshu', 'eshu12@gmail.com', 'Bajwa Store', 'Lahore', '0000-0000000', 'Gym Management System'),
(602, '2022-10-18 18:53:43', 'Abu Bakar', 'abu_bakar@gmail.com', 'H-Tech', 'Lahore', '0900-0000000', 'Club Management System'),
(603, '2022-12-29 13:48:19', 'Adnan Uncle', 'adnanz1@gmail.com', 'Adnan pk', 'Faisalabad', '0900-0000000', 'Salon Management System'),
(604, '2022-12-30 13:18:01', 'Adnan Uncle', 'adnanz1@gmail.com', 'Adnan pk', 'Faisalabad', '03049379581', 'Salon Management System'),
(605, '2022-12-30 13:22:19', 'Aliza', 'aliza1234@gmail.com', 'Aliza Saloom', 'Lahore', '000-000-0000', 'Club Management System'),
(606, '2022-12-30 13:25:14', 'Aliza', 'aliza12345@gmail.com', 'Aliza Saloom', 'Karachi', '0000000001', 'Salon Management System'),
(607, '2023-05-05 13:16:41', 'Nouman Amjad', 'nouman_amjad1@gmail.com', 'H-Tech Supports', 'Lahore', '0900-0093393', 'Club Management System'),
(608, '2023-05-06 15:13:45', 'Aleezay Khan', 'aleezaykhan9009@gmail.com', 'MakeupForGirls', 'Lahore', '0908-9898988', 'Salon Management System');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `role_id` int(11) NOT NULL,
  `role_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`role_id`, `role_name`) VALUES
(1, 'Super Admin'),
(2, 'Admin'),
(3, 'Accountant'),
(4, 'Specialist'),
(5, 'Recptionlist');

-- --------------------------------------------------------

--
-- Table structure for table `roles_has_permission`
--

CREATE TABLE `roles_has_permission` (
  `user_id` int(11) NOT NULL,
  `role_id` int(11) NOT NULL,
  `permission_id` int(11) NOT NULL,
  `permission_name` varchar(255) NOT NULL,
  `permission_desc` varchar(255) NOT NULL,
  `BusniessId` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `roles_has_permission`
--

INSERT INTO `roles_has_permission` (`user_id`, `role_id`, `permission_id`, `permission_name`, `permission_desc`, `BusniessId`) VALUES
(1, 2, 1, 'Dashboard', 'Read', 13),
(1, 2, 1, 'Dashboard', 'Read', 55),
(1, 2, 1, 'Dashboard', 'Read', 624),
(1, 2, 2, 'User', 'Create', 13),
(1, 2, 2, 'User', 'Create', 55),
(1, 2, 2, 'User', 'Create', 624),
(1, 2, 2, 'User', 'Delete', 13),
(1, 2, 2, 'User', 'Delete', 55),
(1, 2, 2, 'User', 'Delete', 624),
(1, 2, 2, 'User', 'Read', 13),
(1, 2, 2, 'User', 'Read', 55),
(1, 2, 2, 'User', 'Read', 624),
(1, 2, 2, 'User', 'Update', 13),
(1, 2, 2, 'User', 'Update', 55),
(1, 2, 2, 'User', 'Update', 624),
(1, 2, 3, 'Customers', 'Create', 13),
(1, 2, 3, 'Customers', 'Create', 55),
(1, 2, 3, 'Customers', 'Create', 624),
(1, 2, 3, 'Customers', 'Delete', 13),
(1, 2, 3, 'Customers', 'Delete', 55),
(1, 2, 3, 'Customers', 'Delete', 624),
(1, 2, 3, 'Customers', 'Read', 13),
(1, 2, 3, 'Customers', 'Read', 55),
(1, 2, 3, 'Customers', 'Read', 624),
(1, 2, 3, 'Customers', 'Update', 13),
(1, 2, 3, 'Customers', 'Update', 55),
(1, 2, 3, 'Customers', 'Update', 624),
(2, 4, 1, 'Dashboard', 'Read', 601),
(2, 4, 1, 'Dashboard', 'Read', 619),
(2, 4, 1, 'User', 'Create', 620),
(2, 4, 1, 'User', 'Read', 620),
(2, 4, 1, 'User', 'Update', 620),
(2, 4, 2, 'User', 'Create', 619),
(2, 4, 2, 'User', 'Delete', 619),
(2, 4, 2, 'User', 'Read', 601),
(2, 4, 2, 'User', 'Read', 619),
(2, 4, 2, 'User', 'Update', 601),
(2, 4, 2, 'User', 'Update', 619),
(2, 4, 3, 'Invoice', 'Create', 619),
(2, 4, 3, 'Invoice', 'Delete', 619),
(2, 4, 3, 'Invoice', 'Read', 619),
(2, 4, 3, 'Invoice', 'Update', 619),
(2, 4, 3, 'Scheduling', 'Read', 601),
(2, 4, 4, 'Customers', 'Delete', 601),
(2, 4, 4, 'Customers', 'Read', 601),
(3, 5, 1, 'Dashboard', 'Create', 601),
(3, 5, 1, 'Dashboard', 'Read', 601),
(10, 3, 1, 'Admin - Busniess Account', 'Create', 13),
(10, 3, 1, 'Admin - Busniess Account', 'Update', 13),
(10, 3, 2, 'Invoice', 'Delete', 13),
(10, 3, 2, 'Invoice', 'Read', 13),
(10, 3, 2, 'Invoice', 'Update', 13),
(10, 3, 3, 'Invoice-Payment Date', 'Create', 13),
(10, 3, 3, 'Invoice-Payment Date', 'Delete', 13),
(10, 3, 3, 'Invoice-Payment Date', 'Read', 13),
(10, 3, 4, 'Customers', 'Read', 13),
(225, 5, 1, 'Account-Expenses', 'Read', 13),
(225, 5, 1, 'Account-Expenses', 'Update', 13),
(225, 5, 2, 'Customers', 'create', 13),
(225, 5, 2, 'Customers', 'Delete', 13),
(225, 5, 2, 'Customers', 'Update', 13),
(225, 5, 3, 'Settings', 'Delete', 13),
(225, 5, 3, 'Settings', 'Read', 13),
(225, 5, 8, 'Invoice', 'Create', 13),
(225, 5, 8, 'Invoice', 'Read', 13),
(225, 5, 10, 'Accounts', 'Read', 13),
(226, 5, 1, 'Customers', 'Read', 13),
(226, 5, 2, 'Scheduling', 'Delete', 13),
(226, 5, 2, 'Scheduling', 'Read', 13),
(226, 5, 3, 'Admin - Busniess Account', 'Read', 13),
(226, 5, 4, 'Admin - Unlock User', 'Read', 13),
(226, 5, 4, 'Admin - Unlock User', 'Update', 13),
(226, 5, 5, 'Expenses', 'Read', 13),
(227, 5, 1, 'Customers', 'Create', 13),
(227, 5, 1, 'Customers', 'Delete', 13),
(227, 5, 1, 'Customers', 'Update', 13),
(227, 5, 2, 'Scheduling', 'Read', 13),
(227, 5, 3, 'Financial-Reports', 'Read', 13),
(227, 5, 4, 'Settings', 'Read', 13),
(227, 5, 5, 'Expenses', 'Delete', 13),
(227, 5, 5, 'Expenses', 'Read', 13),
(227, 5, 5, 'Expenses', 'Update', 13),
(228, 5, 1, 'Dashboard', 'Read', 13),
(228, 5, 1, 'Scheduling', 'Read', 13),
(228, 5, 2, 'User', 'Create', 13),
(228, 5, 2, 'User', 'Read', 13),
(228, 5, 3, 'Customers', 'Read', 13),
(228, 5, 4, 'Accounts', 'Read', 13),
(228, 5, 5, 'Account-Expenses', 'Delete', 13),
(228, 5, 5, 'Account-Expenses', 'Read', 13),
(228, 5, 6, 'Reports', 'Read', 13),
(228, 5, 7, 'Settings', 'Read', 13),
(228, 5, 8, 'Setting - Pricing List', 'Read', 13),
(228, 5, 8, 'Setting - Pricing List', 'Update', 13),
(229, 5, 1, 'User', 'Create', 13),
(229, 5, 1, 'User', 'Read', 13),
(229, 5, 1, 'User', 'Update', 13);

-- --------------------------------------------------------

--
-- Table structure for table `service_order`
--

CREATE TABLE `service_order` (
  `invoice_id` int(11) NOT NULL,
  `service_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `service_receiver_name` varchar(250) NOT NULL,
  `service_total_before_tax` decimal(10,2) NOT NULL,
  `service_total_tax` decimal(10,2) NOT NULL,
  `service_total_discount` varchar(250) NOT NULL,
  `service_total_after_tax` double(10,2) NOT NULL,
  `service_amount_paid` decimal(10,2) NOT NULL,
  `service_total_amount_due` decimal(10,2) NOT NULL,
  `service_total_balance_amount` decimal(10,0) NOT NULL,
  `refund_amount_date` varchar(255) NOT NULL,
  `refund_amount_total` decimal(10,0) NOT NULL,
  `refund_amount_deduction` decimal(10,0) NOT NULL,
  `is_deleted` int(11) NOT NULL,
  `BusniessId` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `service_order`
--

INSERT INTO `service_order` (`invoice_id`, `service_date`, `service_receiver_name`, `service_total_before_tax`, `service_total_tax`, `service_total_discount`, `service_total_after_tax`, `service_amount_paid`, `service_total_amount_due`, `service_total_balance_amount`, `refund_amount_date`, `refund_amount_total`, `refund_amount_deduction`, `is_deleted`, `BusniessId`) VALUES
(2, '2022-08-01 09:03:42', 'abcd', '342400.00', '684800.00', '200', 1027200.00, '45454.00', '981746.00', '0', '', '0', '0', 0, 13),
(682, '2022-08-01 10:13:36', 'ABCD', '750000.00', '7500.00', '1', 757500.00, '20000.00', '737500.00', '0', '', '0', '0', 0, 13),
(683, '2022-08-01 11:54:15', 'XYZ', '1320000.00', '26400.00', '2', 1346400.00, '20000.00', '1326400.00', '0', '', '0', '0', 0, 13),
(684, '2022-08-01 18:56:44', '', '0.00', '0.00', '', 0.00, '0.00', '0.00', '0', '', '0', '0', 1, 13),
(685, '2022-08-01 19:07:33', '', '0.00', '0.00', '', 0.00, '0.00', '0.00', '0', '', '0', '0', 1, 13),
(686, '2022-08-01 19:11:00', '', '0.00', '0.00', '', 0.00, '0.00', '0.00', '0', '', '0', '0', 1, 13),
(687, '2022-08-01 19:16:06', '', '2000.00', '40.00', '20', 2040.00, '2100.00', '60.00', '0', '', '0', '0', 1, 13),
(688, '2022-08-01 19:23:19', '', '32999.00', '646.80', '660', 32986.80, '25000.00', '7986.80', '0', '', '0', '0', 1, 13),
(689, '2022-08-01 19:27:07', 'Jamshed', '2000.00', '0.00', '40', 1960.00, '1000.00', '960.00', '0', '', '0', '0', 0, 13),
(690, '2022-08-01 19:36:49', 'Zuni', '20000.00', '0.00', '700', 19300.00, '17000.00', '2300.00', '0', '', '0', '0', 0, 13),
(691, '2022-08-01 19:41:42', 'Moizz', '3000.00', '58.80', '60', 2998.80, '3000.00', '-1.20', '0', '', '0', '0', 0, 13),
(692, '2022-08-01 19:57:54', 'Hadeed', '8423.00', '397.60', '500', 8397.60, '5000.00', '3397.60', '0', '', '0', '0', 0, 13),
(693, '2022-08-01 19:59:56', 'Jamshed', '2015.00', '49.00', '40', 2009.00, '2010.00', '-1.00', '0', '', '0', '0', 0, 13),
(694, '2022-08-01 20:17:55', 'Moizz', '1945.00', '85.00', '300', 1785.00, '1800.00', '-15.00', '0', '', '0', '0', 0, 13),
(695, '2022-08-02 15:48:21', 'Search Customer Name', '2000.00', '39.20', '40', 1999.20, '2000.00', '-0.80', '0', '', '0', '0', 0, 13),
(696, '2022-08-02 15:50:19', 'Search Customer Name', '7000.00', '186.20', '140', 7046.20, '8000.00', '-953.80', '0', '', '0', '0', 0, 13),
(697, '2022-08-03 16:31:05', 'Search Customer Name', '0.00', '0.00', '', 0.00, '0.00', '0.00', '0', '', '0', '0', 0, 13),
(698, '2022-08-03 16:46:04', 'Hadeed', '8498.00', '292.05', '855', 8437.05, '9000.00', '-562.95', '0', '', '0', '0', 0, 13),
(699, '2022-08-03 17:32:50', 'Moizz', '1999.60', '99.60', '220', 1879.60, '1500.00', '379.60', '0', '', '0', '0', 0, 13),
(700, '2022-08-04 19:23:58', 'Moizz', '0.00', '0.00', '', 0.00, '0.00', '0.00', '0', '', '0', '0', 0, 13),
(701, '2022-08-06 14:14:58', 'Search Customer Name', '0.00', '0.00', '', 0.00, '0.00', '0.00', '0', '', '0', '0', 0, 13),
(702, '2022-08-06 17:37:38', 'Search Customer Name', '0.00', '200.00', '80', 4120.00, '5000.00', '-880.00', '0', '', '0', '0', 0, 13),
(703, '2022-08-06 17:46:16', 'Moizz', '0.00', '5375.00', '2100', 110775.00, '100000.00', '10775.00', '0', '', '0', '0', 0, 13),
(704, '2022-08-06 17:57:19', 'Hadeed', '27500.00', '1050.00', '500', 28050.00, '30000.00', '-1950.00', '0', '', '0', '0', 0, 13),
(705, '2022-08-06 17:59:51', 'Search Customer Name', '21000.00', '55.00', '102', 20953.00, '21000.00', '-47.00', '0', '', '0', '0', 0, 13),
(706, '2022-08-06 18:42:28', 'Search Customer Name', '7700.00', '70.00', '7520', 250.00, '300.00', '-50.00', '0', '', '0', '0', 0, 13),
(707, '2022-08-06 20:06:13', 'Search Customer Name', '1000.00', '10.00', '20', 990.00, '0.00', '-810.00', '0', '', '0', '0', 0, 13),
(708, '2022-08-06 20:37:13', 'Hadeed', '27500.00', '1260.00', '250', 28510.00, '25000.00', '0.00', '0', '', '0', '0', 0, 13),
(709, '2022-08-06 20:46:09', 'Zuni', '13500.00', '145.00', '420', 13225.00, '13000.00', '225.00', '0', '', '0', '0', 0, 13),
(710, '2022-08-06 21:00:10', 'Hadeed', '0.00', '0.00', '', 0.00, '0.00', '0.00', '0', '', '0', '0', 0, 13),
(711, '2022-08-06 21:02:28', 'Hadeed', '8500.00', '0.00', '202', 8298.00, '9000.00', '0.00', '702', '', '0', '0', 0, 13),
(712, '2022-08-07 17:16:16', 'Zuni', '27500.00', '1260.00', '250', 28510.00, '30000.00', '0.00', '0', '', '0', '0', 0, 13),
(713, '2022-08-10 15:58:33', 'Search Name', '27500.00', '1260.00', '250', 28510.00, '25000.00', '3510.00', '0', '', '0', '0', 0, 13),
(714, '2022-08-11 15:45:38', 'Hadeed', '17500.00', '635.00', '300', 17835.00, '15000.00', '2835.00', '0', '', '0', '0', 0, 13),
(715, '2022-08-11 17:30:56', 'Search Name', '0.00', '0.00', '', 0.00, '0.00', '0.00', '0', '', '0', '0', 0, 13),
(716, '2022-08-11 17:32:46', 'Moizz', '3500.00', '20.00', '70', 3450.00, '0.00', '0.00', '0', '', '0', '0', 0, 13),
(717, '2022-08-11 17:33:37', 'Zuni', '200.00', '0.00', '40', 160.00, '300.00', '0.00', '140', '', '0', '0', 0, 13),
(718, '2022-08-11 17:42:12', 'Search Name', '0.00', '0.00', '', 0.00, '0.00', '0.00', '0', '', '0', '0', 0, 13),
(719, '2022-08-11 17:49:51', '', '0.00', '0.00', '', 0.00, '0.00', '0.00', '0', '', '0', '0', 0, 13),
(720, '2022-08-11 18:08:01', 'Moizz', '5000.00', '10.00', '100', 4910.00, '0.00', '0.00', '0', '', '0', '0', 0, 13),
(721, '2022-08-11 18:09:49', 'Hadeed', '30000.00', '1260.00', '300', 30960.00, '25000.00', '5960.00', '0', '', '0', '0', 0, 13),
(722, '2022-08-11 18:15:44', 'Moizz', '27500.00', '1260.00', '250', 28510.00, '15000.00', '13510.00', '0', '', '0', '0', 0, 13),
(723, '2022-08-11 18:16:28', 'Search Name', '0.00', '0.00', '', 0.00, '0.00', '0.00', '0', '', '0', '0', 0, 13),
(724, '2022-08-11 18:20:35', 'Hassan', '25000.00', '1250.00', '200', 26050.00, '0.00', '0.00', '0', '', '0', '0', 0, 13),
(725, '2022-08-11 18:22:01', 'Hassan', '27500.00', '1260.00', '250', 28510.00, '25000.00', '3510.00', '0', '', '0', '0', 0, 13),
(726, '2022-08-11 18:23:27', 'Hassan', '5000.00', '5.00', '10', 4995.00, '2000.00', '2995.00', '0', '', '0', '0', 0, 13),
(727, '2022-08-11 18:26:45', 'Hassan', '5000.00', '10.00', '20', 4990.00, '5000.00', '0.00', '0', '', '0', '0', 0, 13),
(728, '2022-08-11 18:29:16', 'Hassan', '3500.00', '20.00', '70', 3450.00, '10000.00', '-6550.00', '0', '', '0', '0', 0, 13),
(729, '2022-08-11 18:31:26', 'Hassan', '1000.00', '10.00', '20', 990.00, '500.00', '490.00', '0', '', '0', '0', 0, 13),
(730, '2022-08-11 18:32:26', 'Hassan', '5000.00', '10.00', '100', 4910.00, '50000.00', '0.00', '0', '', '0', '0', 0, 13),
(731, '2022-08-11 18:34:59', 'Hassan', '58000.00', '1670.00', '670', 59000.00, '15000.00', '44000.00', '0', '', '0', '0', 0, 13),
(732, '2022-08-11 18:37:34', 'Hadeed', '500.00', '0.00', '100', 400.00, '500.00', '0.00', '0', '', '0', '0', 0, 13),
(733, '2022-08-11 18:38:34', 'Zuni', '20000.00', '5.00', '2', 20003.00, '15000.00', '5003.00', '0', '', '0', '0', 0, 13),
(734, '2022-08-11 18:43:25', 'Zuni', '5000.00', '10.00', '100', 4910.00, '5000.00', '0.00', '0', '', '0', '0', 0, 13),
(735, '2022-08-11 18:50:43', 'Hassan', '5000.00', '50.00', '10', 5040.00, '1000.00', '4040.00', '0', '', '0', '0', 0, 13),
(736, '2022-08-11 18:54:26', 'Moizz', '25000.00', '1250.00', '200', 26050.00, '30000.00', '0.00', '0', '', '0', '0', 0, 13),
(737, '2022-08-11 18:55:13', 'Hassan', '50.00', '5.00', '10', 45.00, '0.00', '0.00', '0', '', '0', '0', 0, 13),
(738, '2022-08-11 18:57:38', 'Zuni', '25000.00', '1250.00', '200', 26050.00, '1000.00', '25050.00', '0', '', '0', '0', 0, 13),
(739, '2022-08-11 18:58:46', 'Hadeed', '5000.00', '5.00', '10', 4995.00, '2000.00', '2995.00', '0', '', '0', '0', 0, 13),
(740, '2022-08-11 19:00:30', 'Hassan', '28500.00', '50.00', '100', 28450.00, '0.00', '0.00', '0', '', '0', '0', 0, 13),
(741, '2022-08-11 19:03:50', 'Hassan', '1000.00', '10.00', '20', 990.00, '500.00', '490.00', '0', '', '0', '0', 0, 13),
(742, '2022-08-11 19:06:00', 'Moizz', '10000.00', '200.00', '200', 10000.00, '10000.00', '0.00', '0', '', '0', '0', 0, 13),
(743, '2022-08-11 19:06:52', 'Moizz', '1000.00', '10.00', '20', 990.00, '990.00', '0.00', '0', '', '0', '0', 0, 13),
(744, '2022-08-11 19:08:38', 'Moizz', '500.00', '10.00', '20', 490.00, '490.00', '0.00', '0', '', '0', '0', 0, 13),
(745, '2022-08-11 19:09:14', 'Hadeed', '500.00', '10.00', '20', 490.00, '500.00', '0.00', '0', '', '0', '0', 0, 13),
(746, '2022-08-11 19:10:48', 'Moizz', '15000.00', '50.00', '100', 14950.00, '14950.00', '0.00', '0', '', '0', '0', 0, 13),
(754, '2022-08-15 16:04:00', 'Hassan', '34000.00', '1700.00', '3100', 32600.00, '15000.00', '17600.00', '0', '', '0', '0', 0, 13),
(755, '2022-08-15 16:07:49', 'Hassan', '9000.00', '700.00', '600', 9100.00, '10000.00', '-900.00', '0', '', '0', '0', 0, 13),
(756, '2022-08-15 16:11:46', 'Hassan', '7000.00', '200.00', '100', 7100.00, '5000.00', '2100.00', '0', '', '0', '0', 0, 13),
(757, '2022-08-15 16:20:35', 'Hadeed', '11000.00', '0.00', '1200', 9800.00, '12000.00', '-1450.00', '-1450', '', '0', '0', 0, 13),
(758, '2022-08-15 16:30:35', 'Hassan', '30000.00', '2700.00', '3100', 29600.00, '30000.00', '-700.00', '-700', '', '0', '0', 0, 13),
(759, '2022-08-15 17:30:15', 'Search Name', '13000.00', '700.00', '1300', 12400.00, '15000.00', '0.00', '-2600', '', '0', '0', 0, 13),
(760, '2022-08-15 17:41:41', 'Hadeed', '15500.00', '2115.00', '3320', 14295.00, '12000.00', '480.00', '0', '', '0', '0', 0, 13),
(761, '2022-08-17 15:21:18', 'Zuni', '30500.00', '3010.00', '40', 33470.00, '20000.00', '13470.00', '-5560', '', '0', '0', 0, 13),
(762, '2022-08-17 17:52:30', 'Muhammad Hamza', '62000.00', '2415.00', '3564', 60851.00, '61000.00', '0.00', '149', '', '0', '0', 0, 13),
(763, '2022-08-17 19:09:20', 'Muhammad Hamza', '70400.00', '2964.00', '5540', 67824.00, '50000.00', '17824.00', '0', '', '0', '0', 0, 13),
(764, '2022-08-17 19:29:48', 'Muhammad Hamza', '120200.00', '6930.00', '15950', 111180.00, '105000.00', '6180.00', '0', '', '0', '0', 0, 13),
(765, '2022-08-22 15:42:50', 'Search Name', '15000.00', '50.00', '100', 14950.00, '200000.00', '0.00', '-185050', '', '0', '0', 0, 13),
(766, '2022-08-25 15:42:09', 'Zuni', '10000.00', '10.00', '510', 9500.00, '5000.00', '4500.00', '0', '', '0', '0', 0, 13),
(767, '2022-08-28 11:48:14', 'Search Name', '35000.00', '7505.00', '15002', 27503.00, '30000.00', '0.00', '2497', '', '0', '0', 0, 13),
(768, '2022-09-07 19:18:50', 'Search Name', '8500.00', '65.00', '610', 7955.00, '1200.00', '6755.00', '0', '', '0', '0', 0, 13),
(769, '2022-09-07 19:21:24', 'Search Name', '20500.00', '300.00', '400', 20400.00, '0.00', '0.00', '0', '', '0', '0', 0, 13),
(770, '2022-09-10 12:29:14', 'Search Name', '15000.00', '450.00', '210', 15240.00, '16000.00', '0.00', '760', '', '0', '0', 0, 13),
(771, '2022-09-17 11:26:54', 'Search Name', '0.00', '0.00', '', 0.00, '0.00', '0.00', '0', '', '0', '0', 0, 13),
(772, '2022-09-23 17:18:20', 'Uzair', '20000.00', '700.00', '2200', 18500.00, '20000.00', '0.00', '1500', '', '0', '0', 0, 13),
(773, '2022-10-31 11:49:58', 'Search Name', '2800.00', '180.00', '308', 2672.00, '1500.00', '1172.00', '0', '', '0', '0', 0, 13),
(774, '2022-11-12 07:14:12', 'Search Name', '2300.00', '180.00', '230', 2250.00, '2500.00', '0.00', '250', '', '0', '0', 0, 13),
(775, '2022-11-12 12:56:31', 'Search Name', '13000.00', '10.00', '1300', 11710.00, '12000.00', '0.00', '290', '', '0', '0', 0, 13),
(776, '2022-11-14 13:05:08', 'Search Name', '2000.00', '200.00', '100', 2100.00, '2500.00', '0.00', '400', '', '0', '0', 0, 13),
(777, '2022-11-19 07:53:15', 'Hassan Ali', '3000.00', '120.00', '110', 3010.00, '2000.00', '410.00', '0', '', '0', '0', 0, 13),
(778, '2022-11-19 08:53:31', 'Zuni', '6250.00', '445.00', '435', 6260.00, '2000.00', '1260.00', '0', '', '0', '0', 0, 13),
(779, '2022-11-19 10:46:58', 'Adnan Zaheer', '6500.00', '650.00', '650', 6500.00, '2000.00', '0.00', '0', '', '0', '0', 0, 13),
(780, '2022-11-19 14:17:28', 'Zuni', '1000.00', '20.00', '10', 1010.00, '1222.00', '0.00', '212', '', '0', '0', 0, 13),
(781, '2022-11-20 07:33:11', 'Search Name', '10000.00', '500.00', '100', 10400.00, '1040.00', '9360.00', '0', '', '0', '0', 0, 13),
(782, '2022-11-20 09:42:30', 'Hassan Ali', '2000.00', '100.00', '100', 2000.00, '1500.00', '500.00', '0', '', '0', '0', 0, 13),
(783, '2022-11-20 09:56:45', 'Laiba', '10000.00', '500.00', '100', 10400.00, '10000.00', '400.00', '0', '', '0', '0', 0, 13),
(784, '2022-11-20 10:03:56', 'Shakeela', '15000.00', '600.00', '110', 15490.00, '12000.00', '3490.00', '0', '', '0', '0', 0, 13),
(785, '2022-11-20 10:06:54', 'Hassan Chopra', '14500.00', '650.00', '210', 14940.00, '10000.00', '2940.00', '0', '', '0', '0', 0, 13),
(786, '2022-11-20 11:46:26', 'Laiba', '12500.00', '550.00', '110', 12940.00, '10000.00', '1940.00', '0', '', '0', '0', 0, 13),
(787, '2022-11-20 11:49:07', 'Shakeela', '14500.00', '650.00', '210', 14940.00, '10000.00', '2940.00', '0', '', '0', '0', 0, 13),
(788, '2022-11-20 11:52:02', 'Aliza', '10000.00', '500.00', '100', 10400.00, '1000.00', '3400.00', '0', '', '0', '0', 0, 13),
(789, '2022-11-20 11:56:59', 'Shakeela', '10000.00', '500.00', '100', 10400.00, '10000.00', '100.00', '0', '', '0', '0', 0, 13),
(790, '2022-11-20 12:02:17', 'Uzair', '5000.00', '250.00', '100', 5150.00, '3000.00', '150.00', '0', '', '0', '0', 0, 13),
(791, '2022-11-20 12:04:06', 'Zuni', '2000.00', '100.00', '100', 2000.00, '1000.00', '0.00', '0', '', '0', '0', 0, 13),
(792, '2022-11-20 12:17:54', 'Laiba', '5000.00', '250.00', '100', 5150.00, '3000.00', '1150.00', '0', '', '0', '0', 0, 13),
(793, '2022-11-20 12:46:23', 'Shakeela', '25000.00', '1250.00', '100', 26150.00, '22000.00', '4150.00', '0', '', '0', '0', 0, 13),
(794, '2022-11-20 12:47:34', 'Laiba', '15000.00', '750.00', '100', 15650.00, '13000.00', '1150.00', '0', '', '0', '0', 0, 13),
(795, '2022-11-20 12:48:14', 'Adnan Zaheer', '5000.00', '100.00', '10', 5090.00, '4000.00', '1090.00', '0', '', '0', '0', 0, 13),
(796, '2022-11-20 13:06:13', 'Shakeela', '5000.00', '100.00', '10', 5090.00, '4000.00', '1090.00', '0', '', '0', '0', 0, 13),
(797, '2022-11-26 07:40:01', 'Laiba', '15000.00', '750.00', '100', 15650.00, '11000.00', '1650.00', '0', '', '0', '0', 0, 13),
(798, '2022-11-26 08:35:50', 'Aliza', '12000.00', '600.00', '100', 12500.00, '10000.00', '500.00', '0', '', '0', '0', 0, 13),
(799, '2022-11-26 09:42:26', 'Adnan Zaheer', '7500.00', '150.00', '10', 7640.00, '5000.00', '1640.00', '0', '', '0', '0', 0, 13),
(800, '2022-11-26 10:10:52', 'Uzair', '10000.00', '500.00', '100', 10400.00, '0.00', '0.00', '0', '', '0', '0', 0, 13),
(801, '2022-11-26 10:18:09', 'Hassan Ali', '20000.00', '1000.00', '100', 20900.00, '10000.00', '5900.00', '0', '', '0', '0', 0, 13),
(802, '2022-11-26 10:21:53', 'Zuni', '10000.00', '500.00', '100', 10400.00, '1000.00', '9400.00', '0', '', '0', '0', 0, 13),
(803, '2022-11-26 10:54:57', 'Shakeela', '25000.00', '1250.00', '100', 26150.00, '10000.00', '4150.00', '0', '', '0', '0', 0, 13),
(804, '2022-11-26 11:26:18', 'Laiba', '9750.00', '975.00', '975', 9750.00, '4000.00', '3750.00', '0', '', '0', '0', 0, 13),
(805, '2022-11-27 07:08:00', 'Hassan Chopra', '14000.00', '700.00', '100', 14600.00, '12000.00', '600.00', '0', '', '0', '0', 0, 13),
(806, '2022-11-27 07:47:31', 'Zuni', '15000.00', '750.00', '100', 15650.00, '10000.00', '2650.00', '0', '', '0', '0', 0, 13),
(807, '2022-11-27 08:00:34', 'Uzair', '15000.00', '750.00', '100', 15650.00, '12000.00', '3650.00', '0', '', '0', '0', 0, 13),
(808, '2022-11-27 08:26:46', 'Zuni', '15000.00', '750.00', '100', 15650.00, '10000.00', '5650.00', '0', '', '0', '0', 0, 13),
(809, '2022-11-27 08:28:28', 'Hassan Ali', '7500.00', '150.00', '10', 7640.00, '3000.00', '4640.00', '0', '', '0', '0', 0, 13),
(810, '2022-11-27 08:30:35', 'Zuni', '7500.00', '150.00', '10', 7640.00, '3000.00', '2640.00', '0', '', '0', '0', 0, 13),
(811, '2022-11-27 08:46:05', 'Adnan Zaheer', '12000.00', '600.00', '100', 12500.00, '0.00', '0.00', '0', '', '0', '0', 0, 13),
(812, '2022-11-27 08:46:59', 'Hassan Ali', '7500.00', '150.00', '10', 7640.00, '4000.00', '1640.00', '0', '', '0', '0', 0, 13),
(813, '2022-11-27 08:57:27', 'Zuni', '10000.00', '500.00', '100', 10400.00, '10000.00', '0.00', '0', '', '0', '0', 0, 13),
(814, '2022-11-27 09:15:16', 'Adnan Zaheer', '25000.00', '1100.00', '110', 25990.00, '10000.00', '15990.00', '0', '', '0', '0', 0, 13),
(815, '2022-11-27 09:19:25', 'Uzair', '15000.00', '750.00', '100', 15650.00, '10000.00', '1650.00', '0', '', '0', '0', 0, 13),
(816, '2022-11-27 09:20:18', 'Adnan Zaheer', '10400.00', '1040.00', '1040', 10400.00, '1000.00', '9400.00', '0', '', '0', '0', 0, 13),
(817, '2022-11-27 09:49:31', 'Zuni', '17000.00', '850.00', '100', 17750.00, '12000.00', '2750.00', '0', '', '0', '0', 0, 13),
(818, '2022-11-27 09:54:57', 'Uzair', '10000.00', '500.00', '100', 10400.00, '10000.00', '0.00', '0', '', '0', '0', 0, 13),
(819, '2022-11-27 10:01:09', 'Hassan Chopra', '12000.00', '600.00', '100', 12500.00, '10000.00', '500.00', '0', '', '0', '0', 0, 13),
(820, '2022-11-27 10:17:25', 'Hassan Ali', '14000.00', '700.00', '100', 14600.00, '12000.00', '1400.00', '0', '', '0', '0', 0, 13),
(821, '2022-11-27 10:32:48', 'Zuni', '15000.00', '750.00', '100', 15650.00, '12000.00', '1650.00', '0', '', '0', '0', 0, 13),
(822, '2022-11-27 10:43:36', 'Uzair', '15000.00', '750.00', '100', 15650.00, '15000.00', '450.00', '0', '', '0', '0', 0, 13),
(823, '2022-11-27 11:15:25', 'Zuni', '15000.00', '750.00', '100', 15650.00, '12000.00', '1650.00', '0', '', '0', '0', 0, 13),
(824, '2022-11-27 11:31:04', 'Zuni', '10000.00', '500.00', '100', 10400.00, '10000.00', '0.00', '0', '', '0', '0', 0, 13),
(825, '2022-11-27 11:51:12', 'Hassan Chopra', '29500.00', '2450.00', '2050', 29900.00, '12000.00', '17900.00', '0', '', '0', '0', 0, 13),
(826, '2022-11-27 11:53:38', 'Uzair', '9500.00', '190.00', '10', 9680.00, '5000.00', '0.00', '0', '', '0', '0', 0, 13),
(827, '2022-11-27 11:58:37', 'Zuni', '5000.00', '100.00', '10', 5090.00, '1000.00', '0.00', '0', '', '0', '0', 0, 13),
(828, '2022-11-27 12:54:06', 'Laiba', '5000.00', '100.00', '10', 5090.00, '2000.00', '0.00', '0', '', '0', '0', 0, 13),
(829, '2022-11-27 13:01:32', 'Adnan Zaheer', '12000.00', '600.00', '100', 12500.00, '10000.00', '0.00', '0', '', '0', '0', 0, 13),
(830, '2022-11-27 13:09:24', 'Hassan Ali', '19000.00', '950.00', '100', 19850.00, '12000.00', '0.00', '0', '', '0', '0', 0, 13),
(831, '2022-11-27 14:11:24', 'Uzair', '7500.00', '150.00', '10', 7640.00, '3000.00', '0.00', '0', '', '0', '0', 0, 13),
(832, '2022-12-02 14:09:57', 'Hassan Chopra', '39000.00', '780.00', '10', 39770.00, '10000.00', '14770.00', '0', '', '0', '0', 0, 13),
(833, '2022-12-03 06:39:56', 'Zuni', '35000.00', '1750.00', '100', 36650.00, '20000.00', '0.00', '0', '', '0', '0', 0, 13),
(834, '2022-12-03 06:42:44', 'Shakeela', '10000.00', '500.00', '100', 10400.00, '7400.00', '0.00', '0', '', '0', '0', 0, 13),
(835, '2022-12-03 06:59:55', 'Hassan Ali', '25000.00', '1250.00', '100', 26150.00, '21000.00', '5150.00', '0', '', '0', '0', 0, 13),
(836, '2022-12-03 07:25:35', 'Hassan Chopra', '35000.00', '1750.00', '100', 36650.00, '20000.00', '0.00', '0', '', '0', '0', 0, 13),
(837, '2022-12-03 09:07:57', 'Laiba', '45000.00', '2250.00', '100', 47150.00, '47150.00', '0.00', '0', '', '0', '0', 0, 13),
(838, '2022-12-03 09:22:15', 'Shakeela', '30000.00', '1350.00', '110', 31240.00, '25000.00', '0.00', '0', '2022-12-04T12:37', '6000', '2000', 0, 13),
(839, '2022-12-03 15:12:07', 'Shakeela', '25000.00', '500.00', '20', 25480.00, '22000.00', '3480.00', '0', '2022-12-04T12:33', '5000', '1500', 0, 13),
(840, '2022-12-04 07:42:11', 'Adnan Zaheer', '25000.00', '1250.00', '100', 26150.00, '20000.00', '6150.00', '0', '2022-12-04T12:43', '5000', '2000', 0, 13),
(841, '2022-12-04 07:50:41', 'Hassan Chopra', '35000.00', '1750.00', '100', 36650.00, '25000.00', '9650.00', '0', '2022-12-04T12:51', '5000', '3000', 0, 13),
(842, '2022-12-04 07:58:21', 'Laiba', '63500.00', '2620.00', '110', 66010.00, '34990.00', '31020.00', '0', '2022-12-04T12:59', '7500', '1000', 0, 13),
(843, '2022-12-04 09:19:01', '', '0.00', '0.00', '', 0.00, '0.00', '0.00', '0', '', '0', '0', 0, 13),
(844, '2022-12-31 12:49:36', 'Search Name', '0.00', '0.00', '', 0.00, '0.00', '0.00', '0', '', '0', '0', 0, 13),
(845, '2022-12-31 14:43:17', 'Zuni Malik', '2000.00', '100.00', '100', 2000.00, '2000.00', '0.00', '0', '', '0', '0', 0, 13),
(846, '2023-01-01 10:13:31', 'Adnan Zaheer', '16500.00', '1250.00', '750', 17000.00, '16000.00', '1000.00', '0', '', '0', '0', 0, 13),
(847, '2023-01-01 10:50:21', 'Search Name', '1000.00', '20.00', '10', 1010.00, '1000.00', '0.00', '0', '2023-01-01T15:53', '500', '100', 0, 13),
(848, '2023-01-03 12:13:07', 'Adnan Zaheer', '12500.00', '650.00', '510', 12640.00, '12640.00', '0.00', '0', '', '3000', '0', 0, 13),
(849, '2023-01-15 10:32:15', 'Ramsha', '4000.00', '160.00', '110', 4050.00, '4050.00', '0.00', '0', '', '0', '0', 0, 13),
(850, '2023-01-15 11:02:19', 'aroooj', '6500.00', '650.00', '650', 6500.00, '3000.00', '3500.00', '0', '', '2600', '0', 0, 13),
(851, '2023-01-15 16:48:58', 'Shakeela', '11300.00', '730.00', '630', 11400.00, '1000.00', '9100.00', '0', '', '2000', '0', 0, 13),
(852, '2023-01-16 11:34:29', 'Uzair Kham', '40000.00', '800.00', '10', 40790.00, '20000.00', '20790.00', '0', '', '0', '0', 0, 602),
(853, '2023-01-19 09:30:30', 'Adnan Zaheer', '5000.00', '100.00', '10', 5090.00, '5090.00', '0.00', '0', '', '0', '0', 0, 13),
(853, '2023-01-27 07:26:59', 'laiqa', '100000.00', '10000.00', '5000', 105000.00, '10000.00', '95000.00', '0', '', '0', '0', 0, 602),
(854, '2023-01-19 09:48:07', 'Hassan Ali', '17500.00', '750.00', '510', 17740.00, '2000.00', '13100.00', '0', '', '2030', '0', 0, 13),
(854, '2023-01-27 10:12:53', 'Ayesha', '20000.00', '400.00', '10', 20390.00, '20000.00', '390.00', '0', '', '0', '0', 0, 602),
(855, '2023-01-21 07:52:24', 'aroooj', '35000.00', '2100.00', '1750', 35350.00, '12000.00', '23350.00', '0', '', '0', '0', 0, 13),
(855, '2023-01-27 10:16:24', 'Ayesha', '20000.00', '400.00', '10', 20390.00, '20000.00', '390.00', '0', '', '0', '0', 0, 602),
(856, '2023-01-21 07:59:28', 'Hassan Ali', '10000.00', '200.00', '10', 10190.00, '10000.00', '190.00', '0', '', '0', '0', 0, 13),
(856, '2023-01-27 10:18:34', 'laiqa', '130000.00', '10600.00', '5010', 135590.00, '120000.00', '15590.00', '0', '', '0', '0', 0, 602),
(857, '2023-01-21 08:11:11', 'Zuni Malik', '73000.00', '1460.00', '10', 74450.00, '54000.00', '20450.00', '0', '2023-01-21T13:59', '2500', '0', 0, 13),
(858, '2023-01-21 09:04:42', 'Hassan Ali', '20000.00', '1200.00', '1000', 20200.00, '10000.00', '2000.00', '0', '2023-01-21T14:06', '5000', '0', 0, 13),
(859, '2023-01-21 09:39:16', 'Uzair', '736500.00', '136650.00', '1350', 871800.00, '50000.00', '821800.00', '0', '2023-01-21T14:43', '500000', '0', 0, 13),
(860, '2023-01-21 10:13:17', 'Zuni Malik', '150000.00', '23200.00', '1700', 171500.00, '20000.00', '151500.00', '0', '', '17010', '0', 0, 13),
(861, '2023-01-25 12:50:57', 'Zuni Malik', '5000.00', '100.00', '10', 5090.00, '3000.00', '2090.00', '0', '', '0', '0', 0, 13),
(862, '2023-01-25 12:51:21', 'Zuni Malik', '5000.00', '100.00', '10', 5090.00, '2000.00', '3090.00', '0', '', '0', '0', 0, 13),
(863, '2023-01-25 12:55:16', 'Zuni Malik', '5000.00', '100.00', '10', 5090.00, '2000.00', '3090.00', '0', '', '0', '0', 0, 13),
(864, '2023-01-25 12:57:51', 'Zuni Malik', '5000.00', '100.00', '10', 5090.00, '2000.00', '3090.00', '0', '', '0', '0', 0, 13),
(865, '2023-01-25 12:57:51', 'Zuni Malik', '5000.00', '100.00', '10', 5090.00, '2000.00', '3090.00', '0', '', '0', '0', 0, 13),
(866, '2023-01-25 12:59:39', 'Zuni Malik', '5000.00', '100.00', '10', 5090.00, '2000.00', '3090.00', '0', '', '0', '0', 0, 13),
(867, '2023-01-26 06:39:48', 'Zuni Malik', '27500.00', '1350.00', '1010', 27840.00, '24000.00', '3840.00', '0', '', '0', '0', 0, 13),
(868, '2023-01-27 07:26:02', 'Zuni Malik', '10000.00', '600.00', '500', 10100.00, '1000.00', '9100.00', '0', '', '0', '0', 0, 13),
(869, '2023-01-27 07:32:44', 'Hassan Ali', '250000.00', '25000.00', '12500', 262500.00, '20000.00', '242500.00', '0', '', '0', '0', 0, 13),
(870, '2023-01-27 07:47:40', 'Laiba', '5000.00', '100.00', '10', 5090.00, '3000.00', '2090.00', '0', '', '0', '0', 0, 13),
(871, '2023-01-27 07:50:42', 'Ramsha', '10000.00', '600.00', '500', 10100.00, '10000.00', '100.00', '0', '', '0', '0', 0, 13),
(872, '2023-01-27 07:54:59', 'AROOJ Fatima', '25000.00', '1500.00', '1250', 25250.00, '20000.00', '5250.00', '0', '', '0', '0', 0, 13),
(873, '2023-01-27 07:56:55', 'AROOJ Fatima', '25000.00', '1500.00', '1250', 25250.00, '20000.00', '5250.00', '0', '', '0', '0', 0, 13),
(874, '2023-01-27 07:58:22', 'AROOJ Fatima', '25000.00', '1500.00', '1250', 25250.00, '20000.00', '5250.00', '0', '', '0', '0', 0, 13),
(875, '2023-01-27 07:58:25', 'AROOJ Fatima', '25000.00', '1500.00', '1250', 25250.00, '20000.00', '5250.00', '0', '', '0', '0', 0, 13),
(876, '2023-01-27 10:10:16', 'Uzaid', '10000.00', '200.00', '10', 10190.00, '10000.00', '190.00', '0', '', '0', '0', 0, 13),
(877, '2023-01-27 10:11:55', 'Uzaid', '10000.00', '200.00', '10', 10190.00, '10000.00', '190.00', '0', '', '0', '0', 0, 13),
(878, '2023-01-27 10:17:04', 'Ramsha', '11000.00', '620.00', '510', 11110.00, '10000.00', '1000.00', '0', '2023-01-27T15:22', '2500', '0', 0, 13),
(879, '2023-02-04 07:18:36', 'jahngher', '12000.00', '720.00', '600', 12120.00, '10000.00', '2120.00', '0', '', '0', '0', 0, 13);

-- --------------------------------------------------------

--
-- Table structure for table `supplier`
--

CREATE TABLE `supplier` (
  `supplier_id` int(11) NOT NULL,
  `supplier_name` varchar(255) NOT NULL,
  `supplier_contact` varchar(255) NOT NULL,
  `supplier_address` varchar(255) NOT NULL,
  `supplier_ntn` varchar(255) NOT NULL,
  `supplier_sla_date` date NOT NULL,
  `supplier_created_date` date NOT NULL,
  `is_deleted` int(11) NOT NULL,
  `BusniessId` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `supplier`
--

INSERT INTO `supplier` (`supplier_id`, `supplier_name`, `supplier_contact`, `supplier_address`, `supplier_ntn`, `supplier_sla_date`, `supplier_created_date`, `is_deleted`, `BusniessId`) VALUES
(1, 'Muhammad Hamza', '090016716371', 'abcd_lahoire', '0611', '2023-03-17', '2023-03-17', 0, 13),
(1, 'AKBAR HUSSAIN', '981037109371', 'ADBAJK', '9042', '2023-03-17', '2023-03-17', 0, 38),
(2, 'Ali Hassan', '09000878787', 'ABCD ', '909', '2023-03-30', '2023-03-17', 0, 13),
(3, 'Akbar ALI', 'q44819048190', 'abcd', '92892', '2023-03-17', '2023-03-17', 0, 13),
(4, 'Sheema', '090909090909', 'pttoki sahiwal', '2526', '2023-03-20', '2023-03-19', 0, 13),
(5, 'HallRoad', '', '', '', '0000-00-00', '0000-00-00', 0, 13),
(6, 'Hafeez Center', '', '', '', '0000-00-00', '0000-00-00', 0, 13),
(7, 'Gulbergh', '0321-3435678', 'abcd lahore', '09811', '2023-03-24', '2023-03-24', 0, 13),
(8, 'China', '090009920290', 'chaina', '9877', '2023-03-27', '2023-03-27', 0, 13),
(9, 'Bagga1', '090000000000', 'abcd', '988', '2023-04-08', '2023-04-08', 1, 13),
(10, 'ateeq', '', '', '', '0000-00-00', '0000-00-00', 0, 13),
(11, 'Irtaza', '0982-8938398', 'Italy', '09080', '2023-05-12', '2023-05-12', 0, 13),
(12, 'Waleed', '9409-5049349', 'abcd lahore', '0928839', '2023-05-12', '2023-05-12', 0, 13),
(13, 'Ammara Mufti', '0284-0928409', 'abcd lahore punjab pakistan', '92492', '2023-05-12', '2023-05-12', 0, 13),
(14, 'Hussnain', '9240-9240928', 'abcd lahore', 'H495h', '2023-05-12', '2023-05-12', 0, 13),
(15, 'Alex', '2848-2498247', 'london', 'nfn843', '2023-05-12', '2023-05-12', 0, 13),
(16, 'Iqra', '8032-8048209', 'failsabad', 'jd8', '2023-05-12', '2023-05-12', 0, 13),
(17, 'Ahsan', '0294-0294029', 'sahiwal', 'Alpha09009', '2023-05-12', '2023-05-12', 0, 13),
(18, 'Ahsan', '0294-0294029', 'sahiwal', 'Alpha09009', '2023-05-12', '2023-05-12', 1, 13),
(19, 'Lisha', '', '', '', '0000-00-00', '0000-00-00', 0, 13),
(20, 'Akram', '0402-9402940', 'kasur', 'nfa90', '2023-05-12', '2023-05-12', 0, 13),
(21, 'Akram', '0402-9402940', 'kasur', 'nfa90', '2023-05-12', '2023-05-12', 0, 13),
(22, 'Akram', '0402-9402940', 'kasur', 'nfa90', '2023-05-12', '2023-05-12', 0, 13),
(23, 'Akram', '0402-9402940', 'kasur', 'nfa90', '2023-05-12', '2023-05-12', 0, 13),
(24, 'Laraish', '', '', '', '0000-00-00', '0000-00-00', 0, 13),
(25, 'Laraish', '', '', '', '0000-00-00', '0000-00-00', 1, 13),
(26, 'Laraish', '', '', '', '0000-00-00', '0000-00-00', 1, 13),
(27, 'Laraish', '', '', '', '0000-00-00', '0000-00-00', 1, 13),
(28, 'kabeer khan', '9482-0948204', 'pttoki', 'nwj99', '2023-05-12', '2023-05-12', 0, 13),
(29, 'kabeer khan', '9482-0948204', 'pttoki', 'nwj99', '2023-05-12', '2023-05-12', 1, 13),
(30, 'kabeer khan', '9482-0948204', 'pttoki', 'nwj99', '2023-05-12', '2023-05-12', 1, 13),
(31, 'kabeer khan', '9482-0948204', 'pttoki', 'nwj99', '2023-05-12', '2023-05-12', 1, 13),
(32, 'iqra batool', '2892-1809184', 'abcd', 'nw883', '2023-05-12', '2023-05-12', 1, 13),
(33, 'iqra batool', '2892-1809184', 'abcd', 'nw883', '2023-05-12', '2023-05-12', 1, 13),
(34, 'iqra batool', '2892-1809184', 'abcd', 'nw883', '2023-05-12', '2023-05-12', 1, 13),
(35, 'iqra batool', '2892-1809184', 'abcd', 'nw883', '2023-05-12', '2023-05-12', 1, 13),
(36, 'iqra batool', '2892-1809184', 'abcd', 'nw883', '2023-05-12', '2023-05-12', 0, 13),
(37, 'iqra batool', '2892-1809184', 'abcd', 'nw883', '2023-05-12', '2023-05-12', 0, 13),
(38, 'zuni', '8402-9840294', 'ana', 'jjf99', '2023-05-12', '2023-05-12', 0, 13),
(39, 'zuni', '8402-9840294', 'ana', 'jjf99', '2023-05-12', '2023-05-12', 1, 13),
(40, 'zuni', '8402-9840294', 'ana', 'jjf99', '2023-05-12', '2023-05-12', 1, 13),
(41, 'zuni', '8402-9840294', 'ana', 'jjf99', '2023-05-12', '2023-05-12', 1, 13),
(42, 'Muskan', '0304-9404949', 'lahore`', 'kqdlk', '2023-05-12', '2023-05-12', 0, 13),
(43, 'ali 1', '0403-4929492', 'jn', 'fmk0', '2023-05-12', '2023-05-12', 0, 13),
(44, 'ali 1', '0403-4929492', 'jn', 'fmk0', '2023-05-12', '2023-05-12', 0, 13),
(45, 'lala rustam khan', '0908-8287817', 'abcd ', 'jkn99', '2023-05-12', '2023-05-12', 0, 13);

-- --------------------------------------------------------

--
-- Table structure for table `ticket`
--

CREATE TABLE `ticket` (
  `id` int(11) NOT NULL,
  `token_id` int(10) NOT NULL,
  `token_date` varchar(50) NOT NULL,
  `ticket_date` varchar(50) NOT NULL,
  `ticket_customer_id` int(50) NOT NULL,
  `ticket_customer_name` varchar(50) NOT NULL,
  `ticket_specialist_name` varchar(50) NOT NULL,
  `ticket_service_id` int(50) NOT NULL,
  `ticket_status` varchar(255) NOT NULL,
  `ticket_comment` varchar(50) NOT NULL,
  `is_deleted` int(11) NOT NULL,
  `BusniessId` int(11) NOT NULL,
  `createdat` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `ticket`
--

INSERT INTO `ticket` (`id`, `token_id`, `token_date`, `ticket_date`, `ticket_customer_id`, `ticket_customer_name`, `ticket_specialist_name`, `ticket_service_id`, `ticket_status`, `ticket_comment`, `is_deleted`, `BusniessId`, `createdat`) VALUES
(1, 1, '1 2023-01-26', '2023-01-26', 43, 'kaka', 'kaka', 17, 'inprocess', 'hi', 0, 602, '2023-01-26'),
(2, 2, '2 2023-01-26', '2023-01-26', 42, 'kaka', 'kaka', 17, 'waiting', 'hi', 0, 602, '2023-01-26'),
(42, 23, '', '', 22, 'Mehmmod Hassan', 'Mehmmod Hassan', 1, '', 'Hello HAMZA', 0, 0, '0000-00-00'),
(43, 1, '', '', 33, 'Mehmmod Hassan', 'Mehmmod Hassan', 2, '', 'Hey', 0, 0, '0000-00-00'),
(44, 4, '', '', 34, 'Mehmmod Hassan', 'Mehmmod Hassan', 3, '', 'Hello sie!\r\nHow are you i need urgent service.', 0, 0, '0000-00-00'),
(47, 28, '', '', 35, 'Mehmmod Hassan', 'Mehmmod Hassan', 3, '', 'hamza', 0, 0, '0000-00-00'),
(48, 32, '', '', 22, 'Mehmmod Hassan', 'Mehmmod Hassan', 4, '', 'hi', 0, 0, '0000-00-00'),
(49, 2, '', '', 22, 'Mehmmod Hassan', 'Mehmmod Hassan', 4, '', '', 0, 0, '0000-00-00'),
(50, 7, '', '', 35, 'Mehmmod Hassan', 'Mehmmod Hassan', 1, '', '', 0, 0, '0000-00-00'),
(51, 9, '', '', 22, 'Mehmmod Hassan', 'Mehmmod Hassan', 1, '', '', 0, 0, '0000-00-00'),
(52, 13, '', '', 34, 'Mehmmod Hassan', 'Mehmmod Hassan', 1, '', '', 0, 0, '0000-00-00'),
(53, 20, '', '', 33, 'Mehmmod Hassan', 'Mehmmod Hassan', 1, '', '', 0, 0, '0000-00-00'),
(54, 3, '', '', 33, 'hamza', 'hamza', 1, '', 'hi', 0, 0, '0000-00-00'),
(55, 17, '2039', '', 35, 'hamza', 'hamza', 6, '', 'hi im from lahore', 0, 0, '2022-10-08'),
(56, 16, '2022-10-08', '', 35, 'hamza', 'hamza', 1, '', '', 0, 0, '2022-10-08'),
(57, 15, '15 2022-10-09', '', 22, 'hamza', 'hamza', 5, '', '', 0, 0, '2022-10-08'),
(58, 5, '5 2022-10-08', '', 22, 'hamza', 'hamza', 4, '', 'Hello', 0, 0, '2022-10-08'),
(59, 50, '50 2022-10-27', '2022-10-27', 35, 'hamza', 'hamza', 1, '', 'Hi.', 0, 0, '2022-10-15'),
(60, 6, '6 2022-10-27', '2022-10-27', 34, 'hamza', 'hamza', 2, '', 'hello', 0, 0, '2022-10-15'),
(61, 11, '11 2022-10-29', '2022-10-29', 36, 'hamza', 'Mehmmod Hassan', 6, '', 'hi', 0, 0, '2022-10-15'),
(62, 10, '10 2022-10-27', '2022-10-27', 33, 'Mehmmod Hassan', 'Mehmmod Hassan', 1, '', '', 0, 0, '2022-10-15'),
(63, 46, '46 2022-10-27', '2022-10-27', 22, 'hamza', 'hamza', 6, '', 'hello', 0, 0, '2022-10-15'),
(64, 1, '1 2022-10-27', '2022-10-27', 33, 'Mehmmod Hassan', 'Mehmmod Hassan', 1, '', '', 0, 0, '2022-10-15'),
(65, 3, '3 2022-10-27', '2022-10-27', 22, 'hamza', 'hamza', 1, '', '', 0, 0, '2022-10-15'),
(66, 8, '8 2022-10-28', '2022-10-28', 33, 'hamza', 'hamza', 4, '', '', 0, 13, '2022-10-15'),
(67, 2, '2 2022-10-27', '2022-10-27', 34, 'hamza', 'hamza', 4, '', '', 0, 0, '2022-10-15'),
(68, 1, '1 2022-10-15', '2022-10-15', 22, 'Mehmmod Hassan', 'Mehmmod Hassan', 1, '', '', 0, 0, '2022-10-15'),
(69, 1, '1 2022-10-16', '2022-10-16', 22, 'Mehmmod Hassan', 'Mehmmod Hassan', 1, '', '', 0, 0, '2022-10-15'),
(70, 3, '3 2022-10-15', '2022-10-15', 34, 'hamza', 'hamza', 4, '', '', 0, 0, '2022-10-15'),
(71, 4, '4 2022-10-16', '2022-10-16', 34, 'hamza', 'hamza', 1, '', '', 0, 0, '2022-10-16'),
(72, 1, '1 2022-10-23', '2022-10-23', 33, 'Mehmmod Hassan', 'Mehmmod Hassan', 1, '', 'Hi', 0, 13, '2022-10-23'),
(73, 3, '3 2022-10-23', '2022-10-23', 34, 'hamza', 'hamza', 4, '', 'Hello', 0, 13, '2022-10-23'),
(74, 2, '2 2022-10-23', '2022-10-23', 22, 'Mehmmod Hassan', 'Mehmmod Hassan', 5, '', 'Hello', 0, 13, '2022-10-23'),
(75, 5, '5 2022-10-24', '2022-10-24', 34, 'Mehmmod Hassan', 'Mehmmod Hassan', 1, '', 'hELLO', 0, 13, '2022-10-23'),
(76, 8, '8 2022-10-23', '2022-10-23', 38, 'Ali_Akbar', 'Ali_Akbar', 4, '', '', 0, 13, '2022-10-23'),
(77, 1, '1 2022-10-28', '2022-10-28', 38, 'Ali_Akbar', 'Ali_Akbar', 5, '', '', 0, 13, '2022-10-28'),
(78, 1, '1 ', '', 0, 'Mehmmod Hassan', 'Mehmmod Hassan', 1, '', '', 0, 13, '2022-10-28'),
(79, 1, '1 ', '', 0, 'Mehmmod Hassan', 'Mehmmod Hassan', 1, '', '', 0, 13, '2022-10-29'),
(80, 11, '11 ', '', 0, 'Mehmmod Hassan', 'Mehmmod Hassan', 1, '', '', 0, 13, '2022-10-29'),
(81, 1, '1 2022-10-29', '2022-10-29', 34, 'Ali_Akbar', 'Ali_Akbar', 1, '', '', 0, 13, '2022-10-29'),
(82, 1, '1 2022-11-22', '2022-11-22', 39, 'Mehmmod Hassan', 'Mehmmod Hassan', 1, '', 'Hello', 0, 13, '2022-11-22'),
(83, 4, '4 2022-11-22', '2022-11-22', 40, 'Ali_Akbar', 'Ali_Akbar', 3, '', 'Hello', 0, 13, '2022-11-22'),
(84, 7, '7 2022-11-22', '2022-11-22', 40, 'hamza', 'hamza', 4, '', 'Hi.', 0, 13, '2022-11-22'),
(85, 2, '2 2022-11-25', '2022-11-25', 22, 'Mehmmod Hassan', 'Mehmmod Hassan', 2, '', 'Heloo', 0, 13, '2022-11-25'),
(86, 1, '1 2022-12-21', '2022-12-21', 34, 'Ali_Akbar', 'Ali_Akbar', 7, '', 'Hello', 0, 13, '2022-12-21'),
(87, 50, '50 2022-12-31', '2022-12-31', 45, 'hamza', 'hamza', 4, '', 'Hi', 0, 13, '2022-12-31'),
(88, 2, '2 2023-01-01', '2023-01-01', 22, 'Ali_Akbar', 'Ali_Akbar', 1, '', '', 0, 13, '2023-01-01'),
(89, 2, '2 2023-01-15', '2023-01-15', 33, 'hamza', 'hamza', 3, '', 'hi', 0, 13, '2023-01-15'),
(90, 1, '1 2023-01-15', '2023-01-15', 35, 'hamza', 'hamza', 5, 'completed', '', 0, 13, '2023-01-15'),
(91, 4, '4 2023-01-15', '2023-01-15', 37, 'hamza', 'hamza', 6, 'inprocess', 'hello', 0, 13, '2023-01-15'),
(92, 6, '6 2023-01-15', '2023-01-15', 45, 'hamza', 'hamza', 3, 'waiting', 'hello', 0, 13, '2023-01-15'),
(93, 7, '7 2023-01-15', '2023-01-15', 39, 'hamza', 'hamza', 7, 'noshow', 'hello', 0, 13, '2023-01-15'),
(94, 9, '9 2023-01-15', '2023-01-15', 37, 'hamza', 'hamza', 5, '', 'hello', 0, 13, '2023-01-15'),
(95, 10, '10 2023-01-15', '2023-01-15', 43, 'hamza', 'hamza', 4, 'inprocess', '', 0, 13, '2023-01-15'),
(96, 11, '11 2023-01-15', '2023-01-15', 38, 'hamza', 'hamza', 5, 'noshow', 'hi', 0, 13, '2023-01-15'),
(98, 1, ' 2023-01-16', '2023-01-16', 34, 'hamza', 'hamza', 3, 'completed', 'hello Hassan Ali kesy ho ap?', 0, 13, '2023-01-16'),
(99, 5, ' 2023-01-16', '2023-01-16', 39, 'hamza', 'hamza', 4, 'noshow', 'hi', 0, 13, '2023-01-16'),
(100, 2, ' 2023-01-16', '2023-01-16', 39, 'hamza', 'hamza', 4, 'inprocess', 'hello shakeela', 0, 13, '2023-01-16'),
(101, 7, ' 2023-01-16', '2023-01-16', 40, 'hamza', 'hamza', 5, 'waiting', 'hello', 0, 13, '2023-01-16'),
(102, 8, '8 2023-01-16', '2023-01-16', 47, 'hamza', 'hamza', 6, 'noshow', 'hello hamza', 0, 13, '2023-01-16'),
(103, 6, '6 2023-01-16', '2023-01-16', 38, 'hamza', 'hamza', 6, 'inprocess', 'hello', 0, 13, '2023-01-16'),
(104, 2, '2 2023-01-17', '2023-01-17', 40, 'hamza', 'hamza', 5, 'waiting', 'hello', 0, 13, '2023-01-17'),
(105, 5, '5 2023-01-17', '2023-01-17', 44, 'hamza', 'hamza', 18, 'noshow', 'jel', 0, 13, '2023-01-17'),
(106, 4, '4 2023-01-17', '2023-01-17', 39, 'hamza', 'hamza', 18, 'completed', 'hello', 0, 13, '2023-01-17'),
(107, 3, '3 2023-01-17', '2023-01-17', 40, 'hamza', 'hamza', 6, 'inprocess', 'hello', 0, 13, '2023-01-17'),
(108, 1, '1 2023-01-18', '2023-01-18', 35, 'hamza', 'hamza', 6, 'completed', 'hi', 0, 13, '2023-01-18'),
(109, 2, '2 2023-01-18', '2023-01-18', 47, 'hamza', 'hamza', 1, 'waiting', 'hi', 0, 13, '2023-01-18'),
(110, 1, '1 2023-01-19', '2023-01-19', 35, 'hamza', 'hamza', 5, 'waiting', 'hi', 0, 13, '2023-01-19'),
(111, 2, '2 2023-01-19', '2023-01-19', 22, 'hamza', 'hamza', 4, 'completed', 'jl', 0, 13, '2023-01-19'),
(112, 3, '3 2023-01-19', '2023-01-19', 39, 'hamza', 'hamza', 5, 'inprocess', 'hi', 0, 13, '2023-01-19'),
(113, 4, '4 2023-01-19', '2023-01-19', 22, 'hamza', 'hamza', 1, 'noshow', 'hi', 0, 13, '2023-01-19'),
(114, 5, '5 2023-01-19', '2023-01-19', 47, 'hamza', 'hamza', 5, 'waiting', 'hi', 0, 13, '2023-01-19'),
(115, 6, '6 2023-01-19', '2023-01-19', 45, 'hamza', 'hamza', 5, 'inprocess', 'gi', 0, 13, '2023-01-19'),
(116, 7, '7 2023-01-19', '2023-01-19', 44, 'hamza', 'hamza', 7, 'completed', 'gi', 0, 13, '2023-01-19'),
(117, 8, '8 2023-01-19', '2023-01-19', 40, 'hamza', 'hamza', 6, 'noshow', 'hi', 0, 13, '2023-01-19'),
(118, 11, '11 2023-01-19', '2023-01-19', 40, 'hamza', 'hamza', 5, 'inprocess', 'hi', 0, 13, '2023-01-19'),
(119, 2, '2 2023-01-25', '2023-01-25', 35, 'hamza', 'hamza', 6, 'completed', 'hi', 0, 13, '2023-01-25'),
(120, 4, '4 2023-01-25', '2023-01-25', 39, 'hamza', 'hamza', 7, 'noshow', 'hello', 0, 13, '2023-01-25'),
(121, 1, '1 2023-01-26', '2023-01-26', 37, 'hamza', 'hamza', 5, 'inprocess', 'hi', 0, 13, '2023-01-26'),
(122, 3, '3 2023-01-26', '2023-01-26', 47, 'hamza', 'hamza', 18, 'inprocess', 'hi', 0, 13, '2023-01-26'),
(123, 1, '1 2023-01-29', '2023-01-29', 40, 'hamza', 'hamza', 1, 'inprocess', 'hi', 0, 13, '2023-01-29'),
(124, 3, '3 2023-01-29', '2023-01-29', 38, 'PAPU', 'PAPU', 3, 'completed', 'Hello', 0, 13, '2023-01-29'),
(125, 5, '5 2023-01-29', '2023-01-29', 45, 'khallli', 'khallli', 18, 'noshow', 'hi', 0, 13, '2023-01-29'),
(126, 7, '7 2023-01-29', '2023-01-29', 22, 'Ali_Akbar', 'Ali_Akbar', 2, 'waiting', 'hi', 0, 13, '2023-01-29'),
(127, 9, '9 2023-01-29', '2023-01-29', 47, 'Uzair Akbar', 'Uzair Akbar', 19, 'noshow', 'hi', 0, 13, '2023-01-29'),
(128, 1, '1 2023-02-04', '2023-02-04', 49, 'Uzair Akbar', 'Uzair Akbar', 7, 'waiting', 'HI', 0, 13, '2023-02-04'),
(129, 2, '2 2023-05-07', '2023-05-07', 45, 'PAPU', 'Saliha Sheikh uku', 7, 'waiting', 'Hello', 0, 13, '2023-05-07');

-- --------------------------------------------------------

--
-- Table structure for table `unlockuser`
--

CREATE TABLE `unlockuser` (
  `id` int(11) NOT NULL,
  `email` varchar(50) NOT NULL,
  `resetpassword` int(50) NOT NULL,
  `confirmpassword` int(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `unlockuser`
--

INSERT INTO `unlockuser` (`id`, `email`, `resetpassword`, `confirmpassword`) VALUES
(1, 'hjutt628@gmail.com', 1234, 1234),
(2, 'hjutt628@gmail.com', 1234, 1234),
(3, 'hjutt628@gmail.com', 1234, 1234),
(4, 'hjutt628@gmail.com', 12345, 12345),
(5, 'sodia12@gmail.com', 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `user_has_role`
--

CREATE TABLE `user_has_role` (
  `user_id` int(11) NOT NULL,
  `role_id` int(11) NOT NULL,
  `BusniessId` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `user_has_role`
--

INSERT INTO `user_has_role` (`user_id`, `role_id`, `BusniessId`) VALUES
(168, 3, 13),
(169, 2, 13),
(171, 2, 13),
(172, 2, 13),
(173, 2, 13),
(174, 3, 13),
(175, 3, 13),
(179, 2, 13),
(180, 3, 13),
(181, 3, 13),
(182, 3, 13),
(186, 3, 13),
(188, 2, 13),
(189, 2, 13),
(191, 3, 13),
(192, 4, 13),
(193, 3, 13),
(195, 5, 13),
(196, 3, 13),
(197, 3, 13),
(198, 5, 13),
(199, 5, 13),
(200, 3, 13),
(201, 2, 13),
(202, 2, 13),
(203, 2, 13),
(204, 2, 13),
(205, 2, 13),
(206, 2, 13),
(207, 2, 13),
(208, 2, 13),
(209, 2, 13),
(210, 2, 13),
(211, 2, 13),
(212, 2, 13),
(213, 2, 13),
(214, 2, 13),
(215, 3, 13),
(216, 2, 13),
(217, 3, 13),
(218, 5, 13),
(219, 3, 13),
(220, 3, 13),
(222, 5, 13),
(223, 3, 13),
(224, 3, 13),
(225, 5, 13),
(226, 5, 13),
(227, 5, 13),
(228, 5, 13),
(2, 4, 619),
(229, 5, 13),
(2, 4, 620),
(2, 4, 601),
(1, 2, 13),
(1, 2, 13),
(1, 2, 13),
(1, 2, 624),
(1, 2, 55),
(3, 5, 601);

-- --------------------------------------------------------

--
-- Table structure for table `user_login_form`
--

CREATE TABLE `user_login_form` (
  `ID` int(11) NOT NULL,
  `Email` varchar(100) NOT NULL,
  `Password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `user_login_form`
--

INSERT INTO `user_login_form` (`ID`, `Email`, `Password`) VALUES
(1, 'admin@gmail.com', '1234'),
(2, 'admin@gmail.com', '1234'),
(3, 'admin@gmail.com', '1234'),
(5, '', ''),
(6, '', ''),
(7, '', ''),
(8, '', ''),
(9, '', ''),
(10, '', ''),
(11, '', ''),
(12, '', ''),
(13, '', ''),
(14, '', ''),
(15, 'jutthamza527@gmail.com', '1234'),
(16, '', ''),
(17, '', ''),
(18, 'hjutt628@gmail.com', '123457'),
(19, 'hjutt628@gmail.com', '123457'),
(20, 'jutthamza527@gmail.com', 'lk1234677'),
(21, 'hamza@gmail.com', '090jik'),
(22, 'admin@gmail.com', 'plpkkok'),
(23, 'l1f17bscs0611@ucp.edu.pk', '109334riij'),
(24, 'admin@gmail.com', '090078601'),
(25, 'ALI@gmail.com', '12344556'),
(26, '', ''),
(27, '', ''),
(28, '', ''),
(29, '', '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `add_busniess_account`
--
ALTER TABLE `add_busniess_account`
  ADD PRIMARY KEY (`BusniessCode`);

--
-- Indexes for table `add_customers`
--
ALTER TABLE `add_customers`
  ADD PRIMARY KEY (`CustomerID`,`BusniessId`);

--
-- Indexes for table `add_user`
--
ALTER TABLE `add_user`
  ADD PRIMARY KEY (`ID`,`BusniessId`);

--
-- Indexes for table `appointment`
--
ALTER TABLE `appointment`
  ADD PRIMARY KEY (`id`,`BusniessId`);

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`category_id`,`category_name`,`BusniessId`);

--
-- Indexes for table `consumption`
--
ALTER TABLE `consumption`
  ADD PRIMARY KEY (`consumption_id`,`consumption_item_id`,`consumption_item_no`,`BusniessId`);

--
-- Indexes for table `expenses_category_list`
--
ALTER TABLE `expenses_category_list`
  ADD PRIMARY KEY (`c_id`,`BusniessId`);

--
-- Indexes for table `expenses_report_list`
--
ALTER TABLE `expenses_report_list`
  ADD PRIMARY KEY (`voucher_id`,`BusniessId`);

--
-- Indexes for table `expenses_subcategory_list`
--
ALTER TABLE `expenses_subcategory_list`
  ADD PRIMARY KEY (`s_id`,`BusniessId`);

--
-- Indexes for table `general_setting`
--
ALTER TABLE `general_setting`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `id_check`
--
ALTER TABLE `id_check`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `image`
--
ALTER TABLE `image`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `inventory`
--
ALTER TABLE `inventory`
  ADD PRIMARY KEY (`inventory_item_id`,`inventory_id`,`inventory_item_no`,`BusniessId`);

--
-- Indexes for table `inventory_item`
--
ALTER TABLE `inventory_item`
  ADD PRIMARY KEY (`inventory_item_id`,`item_id`,`item_name`,`item_supplier`,`item_manufacturer`,`BusniessId`);

--
-- Indexes for table `inventory_payment`
--
ALTER TABLE `inventory_payment`
  ADD PRIMARY KEY (`inventory_id`,`inventory_grn`,`inventory_invoice_no`,`BusniessId`);

--
-- Indexes for table `invoice_service_item`
--
ALTER TABLE `invoice_service_item`
  ADD PRIMARY KEY (`service_item_id`);

--
-- Indexes for table `manufacturer`
--
ALTER TABLE `manufacturer`
  ADD PRIMARY KEY (`manufacturer_id`,`manufacturer_name`,`BusniessId`);

--
-- Indexes for table `pricing_list`
--
ALTER TABLE `pricing_list`
  ADD PRIMARY KEY (`ID`,`BusniessId`);

--
-- Indexes for table `request_a_demo`
--
ALTER TABLE `request_a_demo`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`role_id`);

--
-- Indexes for table `roles_has_permission`
--
ALTER TABLE `roles_has_permission`
  ADD PRIMARY KEY (`user_id`,`role_id`,`permission_id`,`permission_name`,`permission_desc`,`BusniessId`),
  ADD KEY `role_id` (`role_id`);

--
-- Indexes for table `service_order`
--
ALTER TABLE `service_order`
  ADD PRIMARY KEY (`invoice_id`,`BusniessId`);

--
-- Indexes for table `supplier`
--
ALTER TABLE `supplier`
  ADD PRIMARY KEY (`supplier_id`,`BusniessId`);

--
-- Indexes for table `ticket`
--
ALTER TABLE `ticket`
  ADD PRIMARY KEY (`id`,`BusniessId`);

--
-- Indexes for table `unlockuser`
--
ALTER TABLE `unlockuser`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_has_role`
--
ALTER TABLE `user_has_role`
  ADD KEY `user_id` (`user_id`),
  ADD KEY `role_id` (`role_id`);

--
-- Indexes for table `user_login_form`
--
ALTER TABLE `user_login_form`
  ADD PRIMARY KEY (`ID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `add_busniess_account`
--
ALTER TABLE `add_busniess_account`
  MODIFY `BusniessCode` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=625;

--
-- AUTO_INCREMENT for table `general_setting`
--
ALTER TABLE `general_setting`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `id_check`
--
ALTER TABLE `id_check`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `image`
--
ALTER TABLE `image`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `invoice_service_item`
--
ALTER TABLE `invoice_service_item`
  MODIFY `service_item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4935;

--
-- AUTO_INCREMENT for table `request_a_demo`
--
ALTER TABLE `request_a_demo`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=609;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `role_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `unlockuser`
--
ALTER TABLE `unlockuser`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `user_login_form`
--
ALTER TABLE `user_login_form`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `roles_has_permission`
--
ALTER TABLE `roles_has_permission`
  ADD CONSTRAINT `roles_has_permission_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`role_id`);

--
-- Constraints for table `user_has_role`
--
ALTER TABLE `user_has_role`
  ADD CONSTRAINT `user_has_role_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `add_user` (`ID`),
  ADD CONSTRAINT `user_has_role_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `add_user` (`ID`),
  ADD CONSTRAINT `user_has_role_ibfk_3` FOREIGN KEY (`user_id`) REFERENCES `add_user` (`ID`),
  ADD CONSTRAINT `user_has_role_ibfk_4` FOREIGN KEY (`role_id`) REFERENCES `roles` (`role_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
