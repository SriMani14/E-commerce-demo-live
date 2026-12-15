
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

-- --------------------------------------------------------

--
-- Table structure for table `eadmin`
--

CREATE TABLE `eadmin` (
  `product_id` int NOT NULL,
  `pname` varchar(100) DEFAULT NULL,
  `pdiscription` text,
  `category` varchar(225) DEFAULT NULL,
  `subcategory` varchar(225) DEFAULT NULL,
  `pbrand` varchar(100) DEFAULT NULL,
  `pprice` int DEFAULT NULL,
  `pdiscount` int DEFAULT NULL,
  `image` varchar(225) DEFAULT NULL,
  `quantity` int DEFAULT NULL,
  `sales_quantity` int DEFAULT NULL,
  `pdate` date DEFAULT NULL,
  `pupdate` varchar(225) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `eadmin`
--

INSERT INTO `eadmin` (`product_id`, `pname`, `pdiscription`, `category`, `subcategory`, `pbrand`, `pprice`, `pdiscount`, `image`, `quantity`, `sales_quantity`, `pdate`, `pupdate`) VALUES
(2, 'cameras', 'Capture life’s moments in stunning clarity with this 24MP DSLR camera. Features 4K video recording, Wi-Fi connectivity, and interchangeable lenses for professional-grade photography', 'Electronics', 'Cameras', 'Apple', 45000, 6, 'ce2886c2c9e9_1762938651.jpg', 3, 5, '2025-02-02', '2025-11-19'),
(3, 'Samsung Galaxy S23', 'Ultra HD 50-inch Smart LED TV with HDR10+, built-in streaming apps, Dolby Audio, and multiple HDMI ports. Bring cinema-quality entertainment to your living room.', 'Home & Kitchen', 'Smart-TV', 'Samsung', 32000, 10, '5dc7109011fe_1763186697.jpg', 8, 16, '2025-02-03', '2025-12-06'),
(4, 'Dell Inspiron 15', 'Powerful laptop for everyday use', 'Electronics', 'Laptops', 'Hp', 55000, 10, 'inspiron15.jpg', 9, 14, '2025-05-01', '2025-12-22'),
(18, 'redmi', 'Sleek Mi smartphone with 6.5-inch AMOLED display, 128GB storage, 48MP AI triple camera, and long-lasting 5000mAh battery. Smart and stylish', 'Electronics', 'mobiles', 'mi', 15000, 10, '4bde17fc3a2b_1763187675.jpg', 0, 10, '2025-05-04', '2025-11-17'),
(20, 'iron box', '“Efficient steam iron with anti-drip technology, ceramic soleplate, and adjustable temperature settings. Smooth and crease-free ironing for all fabrics.”', 'Electronics', 'iron box', 'petthi', 2000, 10, '13601acec5b0_1763354303.jpg', 1, 13, '2025-11-17', '2025-12-06'),
(21, 'HP Laptop', '“Powerful and portable 15.6-inch laptop with Intel i7 processor, 16GB RAM, and 512GB SSD. Perfect for work, gaming, and creative projects.”', 'Electronics', 'Laptops', 'dell', 30000, 10, '4c4a5a7e3c3b_1763354364.jpg', 6, 5, '2025-11-17', '2025-11-25'),
(22, 'Daikin FTKF Series (FTKF50TV16U)', ' A popular inverter split AC known for powerful cooling, low noise, and excellent energy efficiency. Great for medium-sized rooms and very durable.', 'Air conditioner', 'AC', ' Daikin', 41000, 10, '93d7c210108f_1764045867.jpg', 7, 10, '2025-11-25', '2025-11-25'),
(23, 'LG Dual Inverter Split AC (LS-Q18HNZA)', ' This model offers fast cooling, low electricity consumption, and smart features like Wi-Fi control through the LG ThinQ app. It also has a 5-star energy rating.', 'Air conditioner', 'AC', 'LG', 40000, 5, '7f98b75358e0_1764045919.jpg', 10, 0, '2025-11-25', '2025-11-25'),
(24, 'Samsung Wind-Free™ Inverter AC (AR18CY5AKWK)', ' Designed with Wind-Free™ micro-holes for gentle, even cooling without harsh airflow. It includes AI Auto Cooling and high energy efficiency.', 'Air conditioner', 'AC', 'Samsung', 50000, 10, '51bfab11eab7_1764045971.jpg', 10, 0, '2025-11-25', '2025-11-25'),
(25, 'Mitsubishi Electric MSZ-GL Series (MSZ-GL24VGD)', ' A premium split AC offering quiet operation, long lifespan, and strong cooling even in very hot climates. Known for high-quality build and reliability.', 'Air conditioner', 'AC', 'Mitsubishi Electric', 30000, 8, 'bb9a1737a6df_1764046032.jpg', 9, 1, '2025-11-25', '2025-11-25'),
(26, '1. Drill Machine Tool Kit Box', 'A hammer drill for more demanding drilling (e.g. masonry), bundled with hand tools in a tool case.', 'Automotive And Tools', 'Machine  And Tool-Kit-Box', 'INGCO 115‑Pc Drill + Tool Kit', 10000, 5, '09994236b6fc_1764047162.jpg', 6, 4, '2025-11-25', '2025-11-25'),
(27, 'Welding / Grinder Machine', 'A German brand with a strong reputation in professional-grade power tools, especially grinder', 'Automotive And Tools', 'Machine  And Tool-Kit-Box', 'Bosch', 15000, 3, '1350cdc6c7cd_1764047305.jpg', 15, 10, '2025-11-25', '2025-11-25'),
(28, '3. VMC (Vertical Machining Center) ', 'Also very strong in cutting tools (end mills, drills) for CNC; known for high-quality carbide tools. ', 'Automotive And Tools', 'Machine  And Tool-Kit-Box', 'Mitsubishi Materials', 8000, 5, '6556e977154c_1764047429.jpg', 15, 10, '2025-11-25', '2025-11-25'),
(29, 'Tool Box', 'A basic, rugged plastic toolbox from Stanley. Good for common hand tools. Lightweight but sturdy enough to be carried around for DIY or repair work.', 'Automotive And Tools', 'Machine  And Tool-Kit-Box', 'Bosch', 5000, 3, 'e892ac6efae8_1764047538.jpg', 3, 12, '2025-11-25', '2025-11-25'),
(30, 'Himalaya Purifying Neem Face Wash', 'Soap-free herbal face wash made with neem and turmeric. Helps cleanse impurities, has antibacterial properties (because of neem) and is good for acne-prone skin. ', 'Beauty & Health', 'Skin, Hair and Soap', 'Himalaya', 100, 2, '02ffc681ad01_1764048395.jpg', 10, 5, '2025-11-25', '2025-12-06'),
(31, 'Oil Shampoo', 'Designed to repair and nourish damaged hair. Uses argan oil that’s known for its hair-repairing, smoothing properties.', 'Beauty & Health', 'Skin, Hair and Soap', 'Naturals', 50, 5, 'e5b0d0c57781_1764048609.jpg', 15, 0, '2025-11-25', '2025-12-06'),
(32, 'Soap', 'Smaller bar but same neem + turmeric formula. Purifies skin and is suitable for regular use. ', 'Beauty & Health', 'Skin, Hair and Soap', 'Dettail', 50, 5, '6c274b7d9c35_1764048702.jpg', 15, 0, '2025-11-25', '2025-11-25'),
(33, 'Face wash', 'A face wash is a liquid or gel-based cleanser designed specifically for the delicate skin on your face.', 'Beauty & Health', 'Skin, Hair and Soap', 'Himalaya', 150, 5, '682b5f661786_1764048874.jpg', 15, 0, '2025-11-25', '2025-11-25'),
(34, 'Fan', 'A fan is a device that moves air using rotating blades powered by an electric motor. ', 'Home & Kitchen', 'Home appliance', 'Crompton', 2500, 10, '77465e2d5f44_1764049244.jpg', 10, 5, '2025-11-25', '2025-11-25'),
(35, 'Induction stove', 'Induction stoves (or cooktops) use electromagnetic induction to generate heat. ', 'Home & Kitchen', 'Kitchen Machines', 'Prestige', 2000, 5, 'da803e650df8_1764049359.jpg', 10, 5, '2025-11-25', '2025-12-06'),
(36, 'Mixer‑Grinder', 'Safety features: many mixers have overload protection (so the motor stops if overloaded), lid locking so jar doesn’t open while running, and non-slip bases. ', 'Home & Kitchen', 'Kitchen Machines', 'Preethi', 5000, 10, 'f248353568f7_1764050458.jpg', 9, 6, '2025-11-25', '2025-11-25'),
(37, 'Grinder', 'Proper disc type matters: cutting wheels, grinding discs, wire brush wheels, polishing pads — pick the right one for the job. ', 'Home & Kitchen', 'Kitchen Machines', 'Preethi', 5000, 10, 'a3d6c1434597_1764050562.jpg', 10, 5, '2025-11-25', '2025-11-25'),
(38, 'Samsung Stylish Grande Single Door Refrigerator', 'A refrigerator (or “fridge”) is an appliance that provides a thermally insulated compartment and a cooling mechanism (a “heat pump”) to keep its inside colder than the ambient room. ', 'Refrigerator', 'Refrigrator', 'LG', 5000, 10, '0b58657b93d2_1764050930.jpg', 10, 5, '2025-11-25', '2025-12-06'),
(39, 'Whirlpool 235 L Frost‑Free Double Door Refrigerator ', 'Compressor: Compresses low-pressure refrigerant gas into a high-pressure, high-temperature gas.  American Home Shield +1  Condenser Coils: The hot gas moves to the coils (usually on the back of the fridge), where it releases heat to the ambient air and condenses into a liquid.  American Home Shield', 'Refrigerator', 'Refrigrator', 'Samsung', 30000, 5, '91c8d9903c80_1764051096.jpg', 10, 5, '2025-11-25', '2025-11-25'),
(40, 'Haier 355 L 3‑Star Double Door Refrigerator', 'Compressor: The “heart” of the fridge; pumps the refrigerant.  Danfoss +1  Condenser Coils / Fins: Help dissipate heat out of the hot refrigerant.  fantasticfridges.com', 'Refrigerator', 'Refrigrator', 'Haier', 45000, 5, '921f370fc0f8_1764051209.jpg', 9, 6, '2025-11-25', '2025-11-25'),
(41, 'Samsung 236 L 2‑Star Frost-Free Double Door Refrigerator', 'Good mid-size fridge, frost-free, energy efficient.', 'Refrigerator', 'Refrigrator', 'Samsung', 25000, 10, '13156e2c88f6_1764051278.jpg', 10, 5, '2025-11-25', '2025-12-06'),
(42, 'Hear Phones', '40mm Driver Wireless BT Headphone with Mic, 24Hrs* Playtime, Amazing Sound with Massive Bass', 'Audio And  Video', 'Audio and Video', 'Boat', 2000, 5, '0b8b8ab2224a_1764052772.jpg', 7, 8, '2025-11-25', '2025-11-25'),
(43, 'Speaker', 'Sound Quality: Provides clear and powerful audio output, often with adjustable bass and treble settings.', 'Audio And  Video', 'Audio and Video', 'Boat', 5000, 10, 'c258b4223bca_1764052859.jpg', 10, 5, '2025-11-25', '2025-11-25'),
(44, 'Books ', 'peace book', 'Book', 'Bookes', 'peace book', 300, 5, '60d55dd391c7_1764053072.jpg', 10, 15, '2025-11-25', '2025-11-25'),
(45, 'my peace Books ', 'my peace book', 'Book', 'Bookes', 'inner peace book', 300, 5, 'e40a09c498b6_1764053176.jpg', 8, 7, '2025-11-25', '2025-11-25'),
(46, 'natural peace book', 'natural peace book', 'Book', 'Bookes', 'natural peace book', 500, 5, 'b6ae02b6d18a_1764053116.jpg', 10, 5, '2025-11-25', '2025-11-25'),
(47, 'Book ', 'Phycology of money', 'Book', 'Bookes', 'itc', 200, 10, 'c7fe49e85ffc_1764234700.png', 9, 6, '2025-11-27', '2025-11-27'),
(48, 'LG Split AC', '1.5 Ton Split Air Conditioner', 'Air conditioner', 'AC', 'LG', 45000, 10, '592040003804_1764837247.jpg', 5, 12, '2025-12-03', '2025-12-04'),
(49, 'Samsung Smart TV', '55 inch 4K UHD TV', 'Home & Kitchen', 'Smart-TV', 'Samsung', 65000, 15, '92f9c0c181cb_1764837200.png', 3, 12, '2025-12-03', '2025-12-06'),
(50, 'Canon EOS 1500D', 'DSLR Camera with 18-55mm lens', 'Electronics', 'Cameras', 'Canon', 40000, 12, '5c52783fdc6e_1764837142.jpg', 3, 13, '2025-12-03', '2025-12-06'),
(53, 'TV ', 'Samsang', 'Home & Kitchen', 'Home appliance', 'abc', 25000, 5, '6947a53037a8_1765025600.jpg', 9, 6, '2025-12-06', '2025-12-06');

-- --------------------------------------------------------

--
-- Table structure for table `eadmin_order`
--

CREATE TABLE `eadmin_order` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `email` varchar(255) NOT NULL,
  `billing_address` varchar(500) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `postal_code` varchar(20) DEFAULT NULL,
  `country` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `eadmin_order`
--

INSERT INTO `eadmin_order` (`id`, `user_id`, `email`, `billing_address`, `city`, `state`, `postal_code`, `country`, `phone`, `created_at`, `updated_at`) VALUES
(11, 2, 'karthick@gmail.com', '456 Elm Avenue', 'Coimbatore', 'Tamil Nadu', '641001', 'India', '+91-9876543211', '2025-11-20 09:40:53', '2025-11-20 09:40:53'),
(13, 1, 'ajith@gmail.com', '123 Main Street', 'Chennai', 'Tamil Nadu', '600001', 'India', '+91-9876543210', '2025-11-20 10:09:40', '2025-11-20 10:09:40'),
(14, 3, 'harish@gmail.com', 'ab', 'abc', 'abc', '608008', 'india', '1234567890', '2025-11-20 12:34:36', '2025-11-20 12:34:36'),
(23, 4, '', 'abc', 'abc', 'abc', '123', 'india', '3456789012', '2025-11-21 05:29:24', '2025-11-21 05:29:24'),
(25, 1, 'ajith@gmail.com', '123 Main Street', 'madurai', 'Tamil Nadu', 'abc', 'india', '+91-9876543210', '2025-11-21 07:15:01', '2025-11-21 07:15:01'),
(33, 1, 'ajith@gmail.com', '123 Main Street', 'madurai', 'Tamil Nadu', 'abc', 'india', '+91-9876543210', '2025-11-26 06:30:12', '2025-11-26 06:30:12'),
(34, 3, 'harish@gmail.com', 'ab', 'abc', 'abc', '608008', 'india', '1234567890', '2025-11-26 10:50:42', '2025-11-26 10:50:42'),
(35, 4, '', 'abc', 'abc', 'abc', '123', 'india', '3456789012', '2025-11-26 11:32:06', '2025-11-26 11:32:06'),
(36, 4, 'malavan@gmail.com', 'abc', 'abc', 'abc', '123', 'india', '3456789012', '2025-11-27 09:47:22', '2025-11-27 09:47:22'),
(37, 2, 'karthick@gmail.com', '456 Elm Avenue', 'Coimbatore', 'Tamil Nadu', '641001', 'India', '+91-9876543211', '2025-11-27 11:27:04', '2025-11-27 11:27:04'),
(38, 4, 'malavan@gmail.com', 'abc', 'abc', 'abc', '123', 'india', '3456789012', '2025-11-28 11:39:02', '2025-11-28 11:39:02'),
(39, 5, 'ravi@gmail.com', '12', 'Main st', 'puducherry', '123456', 'India', '7894561238', '2025-11-28 12:53:52', '2025-11-28 12:53:52'),
(40, 1, 'ajith@gmail.com', '123 Main Street', 'madurai', 'Tamil Nadu', 'abc', 'india', '+91-9876543210', '2025-11-29 09:39:08', '2025-11-29 09:39:08'),
(41, 1, 'ajith@gmail.com', '123 Main Street', 'madurai', 'Tamil Nadu', 'abc', 'india', '+91-9876543210', '2025-11-29 10:16:39', '2025-11-29 10:16:39'),
(42, 5, 'ravi@gmail.com', '12', 'Main st', 'puducherry', '123456', 'India', '7894561238', '2025-11-29 11:05:25', '2025-11-29 11:05:25'),
(47, 1, 'ajith@gmail.com', '123 Main Street', 'madurai', 'Tamil Nadu', 'abc', 'india', '+91-9876543210', '2025-12-01 11:56:46', '2025-12-01 11:56:46'),
(48, 1, 'ajith@gmail.com', '123 Main Street', 'madurai', 'Tamil Nadu', 'abc', 'india', '+91-9876543210', '2025-12-01 12:10:48', '2025-12-01 12:10:48'),
(56, 1, 'ajith@gmail.com', '123 Main Street', 'madurai', 'Tamil Nadu', 'abc', 'india', '+91-9876543210', '2025-12-03 04:38:25', '2025-12-03 04:38:25'),
(57, 1, 'ajith@gmail.com', '123 Main Street', 'madurai', 'Tamil Nadu', 'abc', 'india', '+91-9876543210', '2025-12-03 04:47:10', '2025-12-03 04:47:10'),
(58, 1, 'ajith@gmail.com', '123 Main Street', 'madurai', 'Tamil Nadu', 'abc', 'india', '+91-9876543210', '2025-12-03 04:49:57', '2025-12-03 04:49:57'),
(59, 1, 'ajith@gmail.com', '123 Main Street', 'madurai', 'Tamil Nadu', 'abc', 'india', '+91-9876543210', '2025-12-03 05:02:15', '2025-12-03 05:02:15'),
(60, 5, 'ravi@gmail.com', '12', 'Main st', 'puducherry', '123456', 'India', '7894561238', '2025-12-03 06:04:09', '2025-12-03 06:04:09'),
(61, 5, 'ravi@gmail.com', '12', 'Main st', 'puducherry', '123456', 'India', '7894561238', '2025-12-03 06:05:55', '2025-12-03 06:05:55'),
(62, 2, 'karthick@gmail.com', '456 Elm Avenue', 'Coimbatore', 'Tamil Nadu', '641001', 'India', '+91-9876543211', '2025-12-04 07:18:28', '2025-12-04 07:18:28'),
(63, 3, 'harish@gmail.com', 'ab', 'abc', 'abc', '608008', 'india', '1234567890', '2025-12-04 08:37:32', '2025-12-04 08:37:32'),
(64, 1, 'ajith@gmail.com', '123 Main Street', 'madurai', 'Tamil Nadu', 'abc', 'india', '+91-9876543210', '2025-12-05 08:43:40', '2025-12-05 08:43:40'),
(65, 8, 'vasu@yopmail.com', '1111', '111', '11', '111', '11', '111111111', '2025-12-09 10:50:48', '2025-12-09 10:50:48'),
(66, 9, 'sri@gmail.com', 'abc', 'abc', 'abc', '605000', 'abc', '1234567890', '2025-12-09 11:56:41', '2025-12-09 11:56:41'),
(67, 9, 'sri@gmail.com', 'abc', 'abc', 'abc', '605000', 'abc', '1234567890', '2025-12-10 04:54:20', '2025-12-10 04:54:20'),
(68, 9, 'sri@gmail.com', 'abc', 'abc', 'abc', '605000', 'abc', '1234567890', '2025-12-10 07:14:54', '2025-12-10 07:14:54'),
(69, 9, 'sri@gmail.com', 'abc', 'abc', 'abc', '605000', 'abc', '1234567890', '2025-12-10 08:50:06', '2025-12-10 08:50:06'),
(70, 11, 'sri10@gmail.com', 'bbb', 'bbb', 'bbb', '123456', 'bbb', '9874123657', '2025-12-10 08:54:33', '2025-12-10 08:54:33'),
(71, 9, 'sri@gmail.com', 'abc', 'abc', 'abc', '605000', 'abc', '1234567890', '2025-12-10 09:00:37', '2025-12-10 09:00:37'),
(72, 11, 'sri10@gmail.com', 'bbb', 'bbb', 'bbb', '123456', 'bbb', '9874123657', '2025-12-10 09:01:33', '2025-12-10 09:01:33'),
(73, 11, 'sri10@gmail.com', 'bbb', 'bbb', 'bbb', '123456', 'bbb', '9874123657', '2025-12-10 11:36:21', '2025-12-10 11:36:21'),
(74, 11, 'sri10@gmail.com', 'bbb', 'bbb', 'bbb', '123456', 'bbb', '9874123657', '2025-12-10 11:36:29', '2025-12-10 11:36:29'),
(75, 11, 'sri10@gmail.com', 'bbb', 'bbb', 'bbb', '123456', 'bbb', '9874123657', '2025-12-10 11:37:40', '2025-12-10 11:37:40'),
(76, 11, 'sri10@gmail.com', 'bbb', 'bbb', 'bbb', '123456', 'bbb', '9874123657', '2025-12-10 11:37:43', '2025-12-10 11:37:43'),
(77, 11, 'sri10@gmail.com', 'bbb', 'bbb', 'bbb', '123456', 'bbb', '9874123657', '2025-12-10 11:42:15', '2025-12-10 11:42:15'),
(78, 11, 'sri10@gmail.com', 'bbb', 'bbb', 'bbb', '123456', 'bbb', '9874123657', '2025-12-10 11:42:18', '2025-12-10 11:42:18'),
(79, 11, 'sri10@gmail.com', 'bbb', 'bbb', 'bbb', '123456', 'bbb', '9874123657', '2025-12-10 11:43:17', '2025-12-10 11:43:17'),
(80, 11, 'sri10@gmail.com', 'bbb', 'bbb', 'bbb', '123456', 'bbb', '9874123657', '2025-12-10 11:43:19', '2025-12-10 11:43:19'),
(81, 11, 'sri10@gmail.com', 'bbb', 'bbb', 'bbb', '123456', 'bbb', '9874123657', '2025-12-10 11:45:45', '2025-12-10 11:45:45'),
(82, 11, 'sri10@gmail.com', 'bbb', 'bbb', 'bbb', '123456', 'bbb', '9874123657', '2025-12-10 11:53:17', '2025-12-10 11:53:17'),
(83, 9, 'sri@gmail.com', 'abc', 'abc', 'abc', '605000', 'abc', '1234567890', '2025-12-10 12:10:00', '2025-12-10 12:10:00'),
(84, 9, 'sri@gmail.com', 'abc', 'abc', 'abc', '605000', 'abc', '1234567890', '2025-12-10 12:15:07', '2025-12-10 12:15:07'),
(85, 9, 'sri@gmail.com', 'abc', 'abc', 'abc', '605000', 'abc', '1234567890', '2025-12-10 12:18:10', '2025-12-10 12:18:10'),
(86, 5, 'ravi@gmail.com', '12', 'Main st', 'puducherry', '123456', 'India', '7894561238', '2025-12-11 13:04:54', '2025-12-11 13:04:54'),
(87, 1, 'ajith@gmail.com', '123 Main Street', 'madurai', 'Tamil Nadu', 'abc', 'india', '+91-9876543210', '2025-12-16 06:52:45', '2025-12-16 06:52:45'),
(88, 1, 'ajith@gmail.com', '123 Main Street', 'madurai', 'Tamil Nadu', 'abc', 'india', '+91-9876543210', '2025-12-16 06:58:52', '2025-12-16 06:58:52'),
(89, 1, 'ajith@gmail.com', '123 Main Street', 'madurai', 'Tamil Nadu', 'abc', 'india', '+91-9876543210', '2025-12-16 08:52:01', '2025-12-16 08:52:01'),
(90, 9, 'sri@gmail.com', 'abc', 'abc', 'abc', '605000', 'abc', '1234567890', '2025-12-16 09:15:42', '2025-12-16 09:15:42'),
(91, 9, 'sri@gmail.com', 'abc', 'abc', 'abc', '605000', 'abc', '1234567890', '2025-12-16 09:17:01', '2025-12-16 09:17:01'),
(92, 9, 'sri@gmail.com', 'abc', 'abc', 'abc', '605000', 'abc', '1234567890', '2025-12-16 09:39:37', '2025-12-16 09:39:37'),
(93, 9, 'sri@gmail.com', 'abc', 'abc', 'abc', '605000', 'abc', '1234567890', '2025-12-16 09:41:10', '2025-12-16 09:41:10'),
(94, 9, 'sri@gmail.com', 'abc', 'abc', 'abc', '605000', 'abc', '1234567890', '2025-12-17 09:49:21', '2025-12-17 09:49:21'),
(95, 5, 'ravi@gmail.com', '12', 'Main st', 'puducherry', '123456', 'India', '7894561238', '2025-12-17 10:41:12', '2025-12-17 10:41:12'),
(96, 9, 'sri@gmail.com', 'abc', 'abc', 'abc', '605000', 'abc', '1234567890', '2025-12-19 07:08:27', '2025-12-19 07:08:27'),
(97, 11, 'sri10@gmail.com', 'bbb', 'bbb', 'bbb', '123456', 'bbb', '9874123657', '2025-12-19 09:26:54', '2025-12-19 09:26:54'),
(98, 8, 'vasu@yopmail.com', '1111', '111', '11', '111', '11', '111111111', '2025-12-19 10:15:01', '2025-12-19 10:15:01'),
(99, 2, 'karthick@gmail.com', '456 Elm Avenue', 'Coimbatore', 'Tamil Nadu', '641001', 'India', '+91-9876543211', '2025-12-22 06:44:02', '2025-12-22 06:44:02'),
(100, 2, 'karthick@gmail.com', '456 Elm Avenue', 'Coimbatore', 'Tamil Nadu', '641001', 'India', '+91-9876543211', '2025-12-22 06:44:56', '2025-12-22 06:44:56'),
(101, 2, 'karthick@gmail.com', '456 Elm Avenue', 'Coimbatore', 'Tamil Nadu', '641001', 'India', '+91-9876543211', '2025-12-29 08:42:39', '2025-12-29 08:42:39'),
(102, 2, 'karthick@gmail.com', '456 Elm Avenue', 'Coimbatore', 'Tamil Nadu', '641001', 'India', '+91-9876543211', '2025-12-29 08:51:55', '2025-12-29 08:51:55'),
(103, 2, 'karthick@gmail.com', '456 Elm Avenue', 'Coimbatore', 'Tamil Nadu', '641001', 'India', '+91-9876543211', '2025-12-29 08:57:17', '2025-12-29 08:57:17'),
(104, 5, 'ravi@gmail.com', '12', 'Main st', 'puducherry', '123456', 'India', '7894561238', '2025-12-29 10:25:20', '2025-12-29 10:25:20'),
(105, 2, 'karthick@gmail.com', '456 Elm Avenue', 'Coimbatore', 'Tamil Nadu', '641001', 'India', '+91-9876543211', '2025-12-29 10:36:58', '2025-12-29 10:36:58'),
(106, 2, 'karthick@gmail.com', '456 Elm Avenue', 'Coimbatore', 'Tamil Nadu', '641001', 'India', '+91-9876543211', '2025-12-29 10:46:24', '2025-12-29 10:46:24'),
(107, 2, 'karthick@gmail.com', '456 Elm Avenue', 'Coimbatore', 'Tamil Nadu', '641001', 'India', '+91-9876543211', '2025-12-30 06:08:58', '2025-12-30 06:08:58'),
(108, 5, 'ravi@gmail.com', '12', 'Main st', 'puducherry', '123456', 'India', '7894561238', '2025-12-30 06:15:26', '2025-12-30 06:15:26'),
(109, 1, 'ajith@gmail.com', '123 Main Street', 'madurai', 'Tamil Nadu', 'abc', 'india', '+91-9876543210', '2026-01-03 04:48:51', '2026-01-03 04:48:51'),
(110, 1, 'ajith@gmail.com', '123 Main Street', 'madurai', 'Tamil Nadu', 'abc', 'india', '+91-9876543210', '2026-01-23 11:00:25', '2026-01-23 11:00:25'),
(111, 1, 'ajith@gmail.com', '123 Main Street', 'madurai', 'Tamil Nadu', 'abc', 'india', '+91-9876543210', '2026-01-28 11:00:56', '2026-01-28 11:00:56');

-- --------------------------------------------------------

--
-- Table structure for table `ecategory`
--

CREATE TABLE `ecategory` (
  `id` int NOT NULL,
  `category` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ecategory`
--

INSERT INTO `ecategory` (`id`, `category`) VALUES
(28, 'Air conditioner'),
(49, 'Audio And  Video'),
(27, 'Automotive And Tools'),
(4, 'Beauty & Health'),
(50, 'Book'),
(1, 'Electronics'),
(3, 'Home & Kitchen'),
(48, 'Refrigerator');

-- --------------------------------------------------------

--
-- Table structure for table `ecoupons`
--

CREATE TABLE `ecoupons` (
  `id` int UNSIGNED NOT NULL,
  `code` varchar(50) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `discount_type` enum('percentage','fixed') NOT NULL DEFAULT 'percentage',
  `discount_value` decimal(10,2) NOT NULL,
  `min_order_amount` decimal(10,2) DEFAULT '0.00',
  `start_date` date NOT NULL,
  `expiry_date` date NOT NULL,
  `max_usage` int UNSIGNED DEFAULT NULL,
  `used_count` int UNSIGNED DEFAULT '0',
  `status` enum('active','inactive') NOT NULL DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ecoupons`
--

INSERT INTO `ecoupons` (`id`, `code`, `description`, `discount_type`, `discount_value`, `min_order_amount`, `start_date`, `expiry_date`, `max_usage`, `used_count`, `status`) VALUES
(1, 'WELCOME10', '10% off for new users', 'percentage', 10.00, 1000.00, '2025-12-01', '2026-12-31', 100, 15, 'active'),
(2, 'FESTIVE50', 'Flat 50 Rs discount on orders above 500', 'fixed', 500.00, 5000.00, '2025-12-01', '2026-01-31', 200, 0, 'active'),
(3, 'NEWYEAR25', '15% off for New Year', 'percentage', 15.00, 3000.00, '2025-12-20', '2026-01-04', 50, 1, 'active'),
(4, 'SUPER100', 'Flat 100 Rs discount on orders above 1000', 'fixed', 100.00, 10000.00, '2025-12-01', '2026-12-31', 50, 0, 'active'),
(5, 'EXPIRED10', 'Expired coupon example', 'percentage', 20.00, 10000.00, '2024-01-01', '2025-12-01', 100, 0, 'inactive');

-- --------------------------------------------------------

--
-- Table structure for table `eorder_summary`
--

CREATE TABLE `eorder_summary` (
  `order_id` int NOT NULL,
  `user_id` int NOT NULL,
  `total_items` int NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `total_discount` decimal(10,2) NOT NULL,
  `coupon_amount` int DEFAULT NULL,
  `coupon_id` int DEFAULT NULL,
  `final_price` decimal(10,2) NOT NULL,
  `price_status` varchar(20) NOT NULL DEFAULT 'pending',
  `order_date` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `eorder_summary`
--

INSERT INTO `eorder_summary` (`order_id`, `user_id`, `total_items`, `total_price`, `total_discount`, `coupon_amount`, `coupon_id`, `final_price`, `price_status`, `order_date`) VALUES
(11, 2, 2, 77000.00, 5900.00, 0, NULL, 71100.00, 'pending', '2025-11-20 15:10:53'),
(13, 1, 0, 0.00, 0.00, 0, NULL, 0.00, 'Pending', '2025-11-20 15:39:40'),
(14, 3, 2, 87000.00, 8700.00, 0, NULL, 78300.00, 'Pending', '2025-11-20 18:04:36'),
(23, 4, 1, 45000.00, 2700.00, 0, NULL, 42300.00, 'Pending', '2025-11-21 10:59:24'),
(25, 1, 2, 4000.00, 400.00, 0, NULL, 3600.00, 'Pending', '2025-11-21 12:45:01'),
(33, 1, 1, 50.00, 2.00, 0, NULL, 48.00, 'Paid', '2025-11-26 12:00:12'),
(34, 3, 3, 35500.00, 3525.00, 0, NULL, 31975.00, 'Paid', '2025-11-26 16:20:43'),
(35, 4, 1, 50000.00, 5000.00, 0, NULL, 45000.00, 'Paid', '2025-11-26 17:02:06'),
(36, 4, 1, 200.00, 20.00, 0, NULL, 180.00, 'Pending', '2025-11-27 15:17:22'),
(37, 2, 2, 85000.00, 8500.00, 0, NULL, 76500.00, 'Paid', '2025-11-27 16:57:05'),
(38, 4, 1, 2000.00, 200.00, 0, NULL, 1800.00, 'Paid', '2025-11-28 17:09:02'),
(39, 5, 2, 10000.00, 300.00, 0, NULL, 9700.00, 'Paid', '2025-11-28 18:23:52'),
(40, 1, 0, 0.00, 0.00, 0, NULL, 0.00, 'Pending', '2025-11-29 15:09:09'),
(41, 1, 0, 0.00, 0.00, 0, NULL, 0.00, 'Pending', '2025-11-29 15:46:39'),
(42, 5, 2, 82000.00, 8200.00, 0, NULL, 73800.00, 'Pending', '2025-11-29 16:35:25'),
(47, 1, 2, 60000.00, 4200.00, 5580, 1, 55800.00, 'Paid', '2025-12-01 17:26:47'),
(56, 1, 1, 32000.00, 3200.00, 0, NULL, 28800.00, 'Pending', '2025-12-03 10:08:25'),
(57, 1, 1, 45000.00, 2700.00, 0, NULL, 42300.00, 'Pending', '2025-12-03 10:17:10'),
(58, 1, 1, 10000.00, 500.00, 0, NULL, 9500.00, 'Pending', '2025-12-03 10:19:57'),
(59, 1, 1, 5000.00, 150.00, 485, 1, 4365.00, 'Pending', '2025-12-03 10:32:15'),
(60, 5, 0, 0.00, 0.00, 0, NULL, 0.00, 'Pending', '2025-12-03 11:34:09'),
(61, 5, 3, 30000.00, 1500.00, 2850, 1, 25650.00, 'Pending', '2025-12-03 11:35:55'),
(62, 2, 2, 73000.00, 7300.00, 6570, NULL, 59130.00, 'Pending', '2025-12-04 12:48:29'),
(63, 3, 1, 40000.00, 4800.00, 0, NULL, 35200.00, 'Pending', '2025-12-04 14:07:32'),
(64, 1, 0, 0.00, 0.00, 0, NULL, 0.00, 'Pending', '2025-12-05 14:13:41'),
(65, 8, 5, 124300.00, 10615.00, 0, NULL, 113685.00, 'Paid', '2025-12-09 16:20:49'),
(66, 9, 0, 0.00, 0.00, 0, NULL, 0.00, 'Pending', '2025-12-09 17:26:42'),
(67, 9, 0, 0.00, 0.00, 0, NULL, 0.00, 'Pending', '2025-12-10 10:24:21'),
(68, 9, 0, 0.00, 0.00, 0, NULL, 0.00, 'Pending', '2025-12-10 12:44:55'),
(69, 9, 0, 0.00, 0.00, 0, NULL, 0.00, 'Pending', '2025-12-10 14:20:06'),
(70, 11, 0, 0.00, 0.00, 0, NULL, 0.00, 'Pending', '2025-12-10 14:24:34'),
(71, 9, 0, 0.00, 0.00, 0, NULL, 0.00, 'Pending', '2025-12-10 14:30:37'),
(72, 11, 0, 0.00, 0.00, 0, NULL, 0.00, 'Pending', '2025-12-10 14:31:34'),
(81, 11, 0, 0.00, 0.00, 0, NULL, 0.00, 'Pending', '2025-12-10 17:15:46'),
(82, 11, 0, 0.00, 0.00, 0, NULL, 0.00, 'Pending', '2025-12-10 17:23:17'),
(83, 9, 0, 0.00, 0.00, 0, NULL, 0.00, 'Pending', '2025-12-10 17:40:00'),
(84, 9, 0, 0.00, 0.00, 0, NULL, 0.00, 'Pending', '2025-12-10 17:45:07'),
(85, 9, 0, 0.00, 0.00, 0, NULL, 0.00, 'Pending', '2025-12-10 17:48:11'),
(86, 5, 4, 51000.00, 3000.00, 0, NULL, 48000.00, 'Pending', '2025-12-11 18:34:55'),
(87, 1, 0, 0.00, 0.00, 0, NULL, 0.00, 'Pending', '2025-12-16 12:22:46'),
(88, 1, 0, 0.00, 0.00, 0, NULL, 0.00, 'Pending', '2025-12-16 12:28:52'),
(89, 1, 1, 90000.00, 5400.00, 0, NULL, 84600.00, 'Pending', '2025-12-16 14:22:01'),
(90, 9, 0, 0.00, 0.00, 0, NULL, 0.00, 'Pending', '2025-12-16 14:45:42'),
(91, 9, 0, 0.00, 0.00, 0, NULL, 0.00, 'Pending', '2025-12-16 14:47:01'),
(92, 9, 0, 0.00, 0.00, 0, NULL, 0.00, 'Pending', '2025-12-16 15:09:38'),
(93, 9, 20, 230000.00, 8500.00, 0, NULL, 221500.00, 'Paid', '2025-12-16 15:11:10'),
(94, 9, 5, 275000.00, 27500.00, 0, NULL, 247500.00, 'Pending', '2025-12-17 15:19:21'),
(95, 5, 2, 4000.00, 400.00, 0, NULL, 3600.00, 'Pending', '2025-12-17 16:11:12'),
(96, 9, 0, 0.00, 0.00, 0, NULL, 0.00, 'Pending', '2025-12-19 12:38:28'),
(97, 11, 3, 125000.00, 12500.00, 0, NULL, 112500.00, 'Paid', '2025-12-19 14:56:54'),
(98, 8, 1, 45000.00, 2700.00, 0, NULL, 42300.00, 'Pending', '2025-12-19 15:45:01'),
(99, 2, 0, 0.00, 0.00, 0, NULL, 0.00, 'Pending', '2025-12-22 12:14:02'),
(100, 2, 5, 195000.00, 19500.00, 26325, 3, 149175.00, 'Pending', '2025-12-22 12:14:56'),
(102, 2, 2, 57000.00, 5700.00, 5130, 1, 46170.00, 'Pending', '2025-12-29 14:21:55'),
(103, 2, 0, 0.00, 0.00, 0, 1, 0.00, 'Pending', '2025-12-29 14:27:17'),
(104, 5, 1, 30000.00, 2400.00, 3000, 1, 24600.00, 'Pending', '2025-12-29 15:55:20'),
(105, 2, 1, 45000.00, 2700.00, 4230, 1, 38070.00, 'Pending', '2025-12-29 16:06:59'),
(106, 2, 3, 187000.00, 16900.00, 17010, 1, 153090.00, 'Pending', '2025-12-29 16:16:24'),
(107, 2, 1, 50000.00, 2750.00, 0, NULL, 47250.00, 'Pending', '2025-12-30 11:38:58'),
(108, 5, 1, 30000.00, 3000.00, 2700, 1, 24300.00, 'Paid', '2025-12-30 11:45:26'),
(109, 1, 0, 0.00, 0.00, 0, NULL, 0.00, 'Pending', '2026-01-03 10:18:51'),
(110, 1, 0, 0.00, 0.00, 0, 1, 0.00, 'Pending', '2026-01-23 16:30:26'),
(111, 1, 2, 57000.00, 5700.00, 5130, 1, 46170.00, 'Paid', '2026-01-28 16:30:57');

-- --------------------------------------------------------

--
-- Table structure for table `eproduct_reviews`
--

CREATE TABLE `eproduct_reviews` (
  `id` int NOT NULL,
  `product_id` int NOT NULL,
  `user_id` int NOT NULL,
  `rating` int NOT NULL,
  `review` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `eproduct_reviews`
--

INSERT INTO `eproduct_reviews` (`id`, `product_id`, `user_id`, `rating`, `review`, `created_at`) VALUES
(1, 2, 1, 5, 'Excellent product! Very good quality and fast delivery.', '2025-12-18 09:59:45'),
(2, 2, 2, 4, 'Nice product, worth the price but packaging could be better.', '2025-12-18 09:59:45'),
(82, 2, 9, 4, 'Nice to use', '2025-12-19 05:05:25'),
(83, 2, 5, 3, 'Testing', '2025-12-19 06:14:42'),
(84, 2, 9, 4, 'test', '2025-12-19 06:27:00'),
(85, 2, 9, 4, 'test2', '2025-12-19 06:27:00'),
(86, 2, 9, 1, 'test3', '2025-12-19 06:27:52'),
(87, 2, 9, 5, 'test4', '2025-12-19 06:29:47'),
(96, 4, 11, 5, 'very smoothly work', '2025-12-19 09:20:31'),
(97, 4, 1, 4, 'fast to use', '2025-12-29 06:03:10'),
(98, 4, 1, 3, 'nice processors', '2025-12-29 06:04:19'),
(99, 4, 1, 2, '', '2025-12-29 06:04:52'),
(100, 4, 1, 3, '', '2025-12-29 06:09:35'),
(101, 4, 1, 5, '', '2025-12-29 06:12:22'),
(102, 4, 1, 5, '', '2025-12-29 06:12:39'),
(103, 4, 0, 3, '', '2025-12-29 06:23:02'),
(104, 2, 1, 5, 'good', '2026-01-23 10:59:32');

-- --------------------------------------------------------

--
-- Table structure for table `esubcategory`
--

CREATE TABLE `esubcategory` (
  `id` int NOT NULL,
  `category_id` int DEFAULT NULL,
  `subcategory` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `esubcategory`
--

INSERT INTO `esubcategory` (`id`, `category_id`, `subcategory`) VALUES
(3, 1, 'Cameras'),
(4, 3, 'Smart-TV'),
(41, 1, 'mobiles'),
(42, 1, 'iron box'),
(47, 28, 'AC'),
(48, 1, 'Laptops'),
(49, 27, 'Machine  And Tool-Kit-Box'),
(50, 4, 'Skin, Hair and Soap'),
(51, 3, 'Kitchen Machines'),
(52, 3, 'Home appliance'),
(53, 48, 'Refrigrator'),
(54, 49, 'Audio and Video'),
(55, 50, 'Bookes'),
(56, 48, 'LG');

-- --------------------------------------------------------

--
-- Table structure for table `euser_cart`
--

CREATE TABLE `euser_cart` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `product_id` int NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `product_image` varchar(255) DEFAULT NULL,
  `quantity` int NOT NULL DEFAULT '1',
  `price` decimal(10,2) NOT NULL,
  `discount` decimal(5,2) DEFAULT '0.00',
  `discount_price` decimal(10,0) DEFAULT NULL,
  `total_price` decimal(10,0) DEFAULT NULL,
  `added_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `euser_cart`
--

INSERT INTO `euser_cart` (`id`, `user_id`, `product_id`, `product_name`, `product_image`, `quantity`, `price`, `discount`, `discount_price`, `total_price`, `added_at`) VALUES
(103, 4, 3, 'Samsung Galaxy S23', 'uploads/5dc7109011fe_1763186697.jpg', 2, 32000.00, 10.00, 6400, 57600, '2025-11-28 11:39:34'),
(108, 4, 22, 'Daikin FTKF Series (FTKF50TV16U)', 'uploads/93d7c210108f_1764045867.jpg', 1, 41000.00, 10.00, 4100, 36900, '2025-11-28 12:02:07'),
(137, 3, 50, 'Canon EOS 1500D', 'uploads/5c52783fdc6e_1764837142.jpg', 1, 40000.00, 12.00, 4800, 35200, '2025-12-04 09:00:15'),
(159, 10, 2, 'cameras', 'uploads/ce2886c2c9e9_1762938651.jpg', 1, 45000.00, 6.00, 2700, 42300, '2025-12-09 12:12:38'),
(246, 2, 2, 'cameras', 'uploads/ce2886c2c9e9_1762938651.jpg', 1, 45000.00, 6.00, 2700, 42300, '2025-12-30 10:26:18'),
(247, 2, 3, 'Samsung Galaxy S23', 'uploads/5dc7109011fe_1763186697.jpg', 1, 32000.00, 10.00, 3200, 28800, '2025-12-30 10:26:29'),
(248, 2, 4, 'Dell Inspiron 15', 'uploads/inspiron15.jpg', 1, 55000.00, 10.00, 5500, 49500, '2025-12-30 10:26:38'),
(256, 1, 22, 'Daikin FTKF Series (FTKF50TV16U)', 'uploads/93d7c210108f_1764045867.jpg', 1, 41000.00, 10.00, 4100, 36900, '2026-05-16 05:10:43'),
(257, 16, 2, 'cameras', 'uploads/ce2886c2c9e9_1762938651.jpg', 2, 45000.00, 6.00, 5400, 84600, '2026-12-14 11:36:24'),
(258, 16, 3, 'Samsung Galaxy S23', 'uploads/5dc7109011fe_1763186697.jpg', 1, 32000.00, 10.00, 3200, 28800, '2026-12-14 11:36:33');

-- --------------------------------------------------------

--
-- Table structure for table `euser_details`
--

CREATE TABLE `euser_details` (
  `user_id` int NOT NULL,
  `user_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `card_number` varchar(20) NOT NULL,
  `billing_address` varchar(255) DEFAULT NULL,
  `city` varchar(50) DEFAULT NULL,
  `state` varchar(50) DEFAULT NULL,
  `postal_code` varchar(20) DEFAULT NULL,
  `country` varchar(50) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `euser_details`
--

INSERT INTO `euser_details` (`user_id`, `user_name`, `password`, `email`, `card_number`, `billing_address`, `city`, `state`, `postal_code`, `country`, `phone`, `created_at`, `updated_at`) VALUES
(1, 'ajith', '123', 'ajith@gmail.com', '12345678901236', '123 Main Street', 'madurai', 'Tamil Nadu', 'abc', 'india', '+91-9876543210', '2025-11-17 08:51:49', '2025-12-16 06:22:34'),
(2, 'karthick', '123', 'karthick@gmail.com', '5500000000000004', '456 Elm Avenue', 'Coimbatore', 'Tamil Nadu', '641001', 'India', '+91-9876543211', '2025-11-17 08:51:49', '2025-11-18 08:54:24'),
(3, 'harish', '123', 'harish@gmail.com', '12345678901234', 'ab', 'abc', 'abc', '608008', 'india', '1234567890', '2025-11-18 10:18:28', '2025-11-20 06:36:18'),
(4, 'malavan', '123', 'malavan@gmail.com', '1234567890', 'abc', 'abc', 'abc', '123', 'india', '3456789012', '2025-12-01 04:49:55', '2025-12-02 09:42:03'),
(5, 'Ravi', 'test', 'ravi@gmail.com', '1234456789123', '12', 'Main st', 'puducherry', '123456', 'India', '7894561238', '2025-11-28 12:50:38', '2025-11-28 12:53:34'),
(8, 'vasu', '123', 'vasu@yopmail.com', '123', '1111', '111', '11', '111', '11', '111111111', '2025-12-09 10:45:32', '2025-12-09 10:50:40'),
(9, 'sri', '123', 'sri@gmail.com', '1234567890', 'abc', 'abc', 'abc', '605000', 'abc', '1234567890', '2025-12-09 11:45:38', '2025-12-17 11:25:29'),
(10, 'vasu1', '123', 'vasu1@yopmail.com', '111', '', '', '', '', '', '', '2025-12-09 12:11:16', '2025-12-09 12:11:16'),
(11, 'srimani', '123', 'sri10@gmail.com', '123123123', 'bbb', 'bbb', 'bbb', '123456', 'bbb', '9874123657', '2025-12-10 07:08:27', '2025-12-10 08:54:24'),
(14, 'KABILAN', '$2y$10$f7g3vZl8rlmKp8.wXE0O6.qlN5ClRcwLWyYao43CQwqgq/kLo/JcO', 'kabilan@gmail', '1234567890', 'asd', 'asd', 'asd', '123', 'sad', '9876543210', '2026-05-16 05:07:43', '2026-05-16 05:07:43'),
(15, 'srimax', '$2y$10$NbVPMF8R5Oh3ZSPql5EAVuSXCn2Zf1hpgotGQBkyebkkM7Wh14o5m', 'srimani12@gmail.com', '', '', '', '', '', '', '', '2026-12-14 11:33:36', '2026-12-14 11:33:36'),
(16, 'srimax12', '1234', 'srimax@gmail.com', '', '', '', '', '', '', '', '2026-12-14 11:34:18', '2026-12-14 11:35:24');

-- --------------------------------------------------------

--
-- Table structure for table `euser_favorites`
--

CREATE TABLE `euser_favorites` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `product_id` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `euser_favorites`
--

INSERT INTO `euser_favorites` (`id`, `user_id`, `product_id`, `created_at`) VALUES
(9, 1, 2, '2025-12-17 09:30:09'),
(14, 8, 2, '2025-12-17 10:14:40'),
(22, 9, 2, '2025-12-18 08:42:49'),
(23, 9, 3, '2025-12-18 08:42:53'),
(24, 11, 2, '2025-12-19 09:19:37'),
(25, 11, 3, '2025-12-19 09:19:40'),
(29, 1, 4, '2025-12-20 11:31:15'),
(30, 2, 2, '2025-12-22 06:59:11'),
(32, 2, 3, '2025-12-22 06:59:28'),
(33, 1, 18, '2025-12-22 09:40:24'),
(36, 1, 21, '2025-12-22 10:26:49'),
(38, 1, 3, '2026-01-02 05:18:16');

-- --------------------------------------------------------

--
-- Table structure for table `euser_order`
--

CREATE TABLE `euser_order` (
  `id` int NOT NULL,
  `order_id` int NOT NULL,
  `user_id` int NOT NULL,
  `product_id` int NOT NULL,
  `product_name` varchar(255) DEFAULT NULL,
  `product_image` varchar(255) DEFAULT NULL,
  `quantity` int NOT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `discount` decimal(5,2) DEFAULT NULL,
  `discount_price` decimal(10,2) DEFAULT NULL,
  `total_price` decimal(10,2) DEFAULT NULL,
  `status` enum('pending','delivered','rejected') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'pending',
  `order_date` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `euser_order`
--

INSERT INTO `euser_order` (`id`, `order_id`, `user_id`, `product_id`, `product_name`, `product_image`, `quantity`, `price`, `discount`, `discount_price`, `total_price`, `status`, `order_date`) VALUES
(25, 13, 1, 2, 'cameras', 'uploads/ce2886c2c9e9_1762938651.jpg', 1, 45000.00, 6.00, 2700.00, 42300.00, 'rejected', '2025-11-20 15:39:40'),
(26, 13, 1, 3, 'Samsung Galaxy S23', 'uploads/5dc7109011fe_1763186697.jpg', 1, 32000.00, 10.00, 3200.00, 28800.00, 'rejected', '2025-11-20 15:39:40'),
(27, 14, 3, 3, 'Samsung Galaxy S23', 'uploads/5dc7109011fe_1763186697.jpg', 1, 32000.00, 10.00, 3200.00, 28800.00, 'delivered', '2025-11-20 18:04:36'),
(28, 14, 3, 4, 'Dell Inspiron 15', 'uploads/inspiron15.jpg', 1, 55000.00, 10.00, 5500.00, 49500.00, 'pending', '2025-11-20 18:04:36'),
(38, 23, 4, 2, 'cameras', 'uploads/ce2886c2c9e9_1762938651.jpg', 1, 45000.00, 6.00, 2700.00, 42300.00, 'pending', '2025-11-21 10:59:24'),
(40, 25, 1, 20, 'iron box', 'uploads/13601acec5b0_1763354303.jpg', 2, 2000.00, 10.00, 400.00, 3600.00, 'pending', '2025-11-21 12:45:01'),
(48, 33, 1, 31, 'Oil Shampoo', 'uploads/e5b0d0c57781_1764048609.jpg', 1, 50.00, 5.00, 2.00, 48.00, 'pending', '2025-11-26 12:00:12'),
(49, 34, 3, 43, 'Speaker', 'uploads/c258b4223bca_1764052859.jpg', 1, 5000.00, 10.00, 500.00, 4500.00, 'delivered', '2025-11-26 16:20:42'),
(50, 34, 3, 46, 'natural peace book', 'uploads/b6ae02b6d18a_1764053116.jpg', 1, 500.00, 5.00, 25.00, 475.00, 'delivered', '2025-11-26 16:20:42'),
(51, 34, 3, 21, 'HP Laptop', 'uploads/4c4a5a7e3c3b_1763354364.jpg', 1, 30000.00, 10.00, 3000.00, 27000.00, 'delivered', '2025-11-26 16:20:43'),
(52, 35, 4, 38, 'Samsung Stylish Grande Single Door Refrigerator', 'uploads/0b58657b93d2_1764050930.jpg', 1, 50000.00, 10.00, 5000.00, 45000.00, 'delivered', '2025-11-26 17:02:06'),
(53, 36, 4, 47, 'Book', 'uploads/c7fe49e85ffc_1764234700.png', 1, 200.00, 10.00, 20.00, 180.00, 'pending', '2025-11-27 15:17:22'),
(54, 37, 2, 21, 'HP Laptop', 'uploads/4c4a5a7e3c3b_1763354364.jpg', 1, 30000.00, 10.00, 3000.00, 27000.00, 'delivered', '2025-11-27 16:57:04'),
(55, 37, 2, 4, 'Dell Inspiron 15', 'uploads/inspiron15.jpg', 1, 55000.00, 10.00, 5500.00, 49500.00, 'delivered', '2025-11-27 16:57:05'),
(56, 38, 4, 20, 'iron box', 'uploads/13601acec5b0_1763354303.jpg', 1, 2000.00, 10.00, 200.00, 1800.00, 'delivered', '2025-11-28 17:09:02'),
(57, 39, 5, 29, 'Tool Box', 'uploads/e892ac6efae8_1764047538.jpg', 2, 5000.00, 3.00, 300.00, 9700.00, 'delivered', '2025-11-28 18:23:52'),
(58, 40, 1, 20, 'iron box', 'uploads/13601acec5b0_1763354303.jpg', 1, 2000.00, 10.00, 200.00, 1800.00, 'rejected', '2025-11-29 15:09:09'),
(59, 40, 1, 2, 'cameras', 'uploads/ce2886c2c9e9_1762938651.jpg', 1, 45000.00, 6.00, 2700.00, 42300.00, 'rejected', '2025-11-29 15:09:09'),
(60, 40, 1, 31, 'Oil Shampoo', 'uploads/e5b0d0c57781_1764048609.jpg', 2, 50.00, 5.00, 5.00, 95.00, 'rejected', '2025-11-29 15:09:09'),
(61, 41, 1, 2, 'cameras', 'uploads/ce2886c2c9e9_1762938651.jpg', 1, 45000.00, 6.00, 2700.00, 42300.00, 'rejected', '2025-11-29 15:46:39'),
(62, 41, 1, 3, 'Samsung Galaxy S23', 'uploads/5dc7109011fe_1763186697.jpg', 1, 32000.00, 10.00, 3200.00, 28800.00, 'rejected', '2025-11-29 15:46:39'),
(63, 41, 1, 4, 'Dell Inspiron 15', 'uploads/inspiron15.jpg', 1, 55000.00, 10.00, 5500.00, 49500.00, 'rejected', '2025-11-29 15:46:39'),
(64, 42, 5, 22, 'Daikin FTKF Series (FTKF50TV16U)', 'uploads/93d7c210108f_1764045867.jpg', 2, 41000.00, 10.00, 8200.00, 73800.00, 'pending', '2025-11-29 16:35:25'),
(73, 47, 1, 18, 'redmi', 'uploads/4bde17fc3a2b_1763187675.jpg', 1, 15000.00, 10.00, 1500.00, 13500.00, 'pending', '2025-12-01 17:26:46'),
(74, 47, 1, 2, 'cameras', 'uploads/ce2886c2c9e9_1762938651.jpg', 1, 45000.00, 6.00, 2700.00, 42300.00, 'delivered', '2025-12-01 17:26:47'),
(86, 59, 1, 29, 'Tool Box', 'uploads/e892ac6efae8_1764047538.jpg', 1, 5000.00, 3.00, 150.00, 4850.00, 'pending', '2025-12-03 10:32:15'),
(87, 60, 5, 26, '1. Drill Machine Tool Kit Box', 'uploads/09994236b6fc_1764047162.jpg', 3, 10000.00, 5.00, 1500.00, 28500.00, 'rejected', '2025-12-03 11:34:09'),
(88, 61, 5, 26, '1. Drill Machine Tool Kit Box', 'uploads/09994236b6fc_1764047162.jpg', 3, 10000.00, 5.00, 1500.00, 28500.00, 'pending', '2025-12-03 11:35:55'),
(89, 62, 2, 22, 'Daikin FTKF Series (FTKF50TV16U)', 'uploads/93d7c210108f_1764045867.jpg', 1, 41000.00, 10.00, 4100.00, 36900.00, 'pending', '2025-12-04 12:48:28'),
(90, 62, 2, 3, 'Samsung Galaxy S23', 'uploads/5dc7109011fe_1763186697.jpg', 1, 32000.00, 10.00, 3200.00, 28800.00, 'pending', '2025-12-04 12:48:29'),
(91, 63, 3, 50, 'Canon EOS 1500D', 'uploads/5c52783fdc6e_1764837142.jpg', 1, 40000.00, 12.00, 4800.00, 35200.00, 'pending', '2025-12-04 14:07:32'),
(92, 64, 1, 2, 'cameras', 'uploads/ce2886c2c9e9_1762938651.jpg', 1, 45000.00, 6.00, 2700.00, 42300.00, 'rejected', '2025-12-05 14:13:41'),
(93, 65, 8, 3, 'Samsung Galaxy S23', 'uploads/5dc7109011fe_1763186697.jpg', 2, 32000.00, 10.00, 6400.00, 57600.00, 'delivered', '2025-12-09 16:20:48'),
(94, 65, 8, 2, 'cameras', 'uploads/ce2886c2c9e9_1762938651.jpg', 1, 45000.00, 6.00, 2700.00, 42300.00, 'delivered', '2025-12-09 16:20:49'),
(95, 65, 8, 45, 'my peace Books', 'uploads/e40a09c498b6_1764053176.jpg', 1, 300.00, 5.00, 15.00, 285.00, 'delivered', '2025-12-09 16:20:49'),
(96, 65, 8, 18, 'redmi', 'uploads/4bde17fc3a2b_1763187675.jpg', 1, 15000.00, 10.00, 1500.00, 13500.00, 'delivered', '2025-12-09 16:20:49'),
(97, 66, 9, 53, 'TV', 'uploads/6947a53037a8_1765025600.jpg', 1, 25000.00, 5.00, 1250.00, 23750.00, 'rejected', '2025-12-09 17:26:41'),
(98, 66, 9, 50, 'Canon EOS 1500D', 'uploads/5c52783fdc6e_1764837142.jpg', 1, 40000.00, 12.00, 4800.00, 35200.00, 'rejected', '2025-12-09 17:26:42'),
(99, 67, 9, 34, 'Fan', 'uploads/77465e2d5f44_1764049244.jpg', 1, 2500.00, 10.00, 250.00, 2250.00, 'rejected', '2025-12-10 10:24:21'),
(100, 67, 9, 30, 'Himalaya Purifying Neem Face Wash', 'uploads/02ffc681ad01_1764048395.jpg', 1, 100.00, 2.00, 2.00, 98.00, 'rejected', '2025-12-10 10:24:21'),
(101, 68, 9, 44, 'Books ', 'uploads/60d55dd391c7_1764053072.jpg', 10, 300.00, 5.00, 150.00, 2850.00, 'rejected', '2025-12-10 12:44:55'),
(102, 69, 9, 44, 'Books ', 'uploads/60d55dd391c7_1764053072.jpg', 10, 300.00, 5.00, 150.00, 2850.00, 'rejected', '2025-12-10 14:20:06'),
(103, 70, 11, 44, 'Books ', 'uploads/60d55dd391c7_1764053072.jpg', 10, 300.00, 5.00, 150.00, 2850.00, 'rejected', '2025-12-10 14:24:33'),
(104, 71, 9, 44, 'Books ', 'uploads/60d55dd391c7_1764053072.jpg', 10, 300.00, 5.00, 150.00, 2850.00, 'rejected', '2025-12-10 14:30:37'),
(105, 72, 11, 44, 'Books ', 'uploads/60d55dd391c7_1764053072.jpg', 10, 300.00, 5.00, 150.00, 2850.00, 'rejected', '2025-12-10 14:31:33'),
(106, 81, 11, 27, 'Welding / Grinder Machine', 'uploads/1350cdc6c7cd_1764047305.jpg', 10, 15000.00, 3.00, 4500.00, 145500.00, 'rejected', '2025-12-10 17:15:46'),
(107, 82, 11, 27, 'Welding / Grinder Machine', 'uploads/1350cdc6c7cd_1764047305.jpg', 10, 15000.00, 3.00, 4500.00, 145500.00, 'rejected', '2025-12-10 17:23:17'),
(108, 83, 9, 27, 'Welding / Grinder Machine', 'uploads/1350cdc6c7cd_1764047305.jpg', 10, 15000.00, 3.00, 4500.00, 145500.00, 'rejected', '2025-12-10 17:40:00'),
(109, 84, 9, 4, 'Dell Inspiron 15', 'uploads/inspiron15.jpg', 1, 55000.00, 10.00, 5500.00, 49500.00, 'rejected', '2025-12-10 17:45:07'),
(110, 85, 9, 27, 'Welding / Grinder Machine', 'uploads/1350cdc6c7cd_1764047305.jpg', 10, 15000.00, 3.00, 4500.00, 145500.00, 'rejected', '2025-12-10 17:48:11'),
(111, 85, 9, 28, '3. VMC (Vertical Machining Center) ', 'uploads/6556e977154c_1764047429.jpg', 10, 8000.00, 5.00, 4000.00, 76000.00, 'rejected', '2025-12-10 17:48:11'),
(112, 86, 5, 42, 'Hear Phones', 'uploads/0b8b8ab2224a_1764052772.jpg', 3, 2000.00, 5.00, 300.00, 5700.00, 'pending', '2025-12-11 18:34:55'),
(113, 86, 5, 2, 'cameras', 'uploads/ce2886c2c9e9_1762938651.jpg', 1, 45000.00, 6.00, 2700.00, 42300.00, 'pending', '2025-12-11 18:34:55'),
(114, 87, 1, 2, 'cameras', 'uploads/ce2886c2c9e9_1762938651.jpg', 1, 45000.00, 6.00, 2700.00, 42300.00, 'rejected', '2025-12-16 12:22:45'),
(115, 87, 1, 4, 'Dell Inspiron 15', 'uploads/inspiron15.jpg', 1, 55000.00, 10.00, 5500.00, 49500.00, 'rejected', '2025-12-16 12:22:46'),
(116, 88, 1, 2, 'cameras', 'uploads/ce2886c2c9e9_1762938651.jpg', 1, 45000.00, 6.00, 2700.00, 42300.00, 'rejected', '2025-12-16 12:28:52'),
(117, 89, 1, 2, 'cameras', 'uploads/ce2886c2c9e9_1762938651.jpg', 2, 45000.00, 6.00, 5400.00, 84600.00, 'delivered', '2025-12-16 14:22:01'),
(118, 90, 9, 28, '3. VMC (Vertical Machining Center) ', 'uploads/6556e977154c_1764047429.jpg', 10, 8000.00, 5.00, 4000.00, 76000.00, 'rejected', '2025-12-16 14:45:42'),
(119, 90, 9, 27, 'Welding / Grinder Machine', 'uploads/1350cdc6c7cd_1764047305.jpg', 10, 15000.00, 3.00, 4500.00, 145500.00, 'rejected', '2025-12-16 14:45:42'),
(120, 91, 9, 28, '3. VMC (Vertical Machining Center) ', 'uploads/6556e977154c_1764047429.jpg', 10, 8000.00, 5.00, 4000.00, 76000.00, 'rejected', '2025-12-16 14:47:01'),
(121, 91, 9, 27, 'Welding / Grinder Machine', 'uploads/1350cdc6c7cd_1764047305.jpg', 10, 15000.00, 3.00, 4500.00, 145500.00, 'rejected', '2025-12-16 14:47:01'),
(122, 92, 9, 27, 'Welding / Grinder Machine', 'uploads/1350cdc6c7cd_1764047305.jpg', 10, 15000.00, 3.00, 4500.00, 145500.00, 'rejected', '2025-12-16 15:09:37'),
(123, 92, 9, 28, '3. VMC (Vertical Machining Center) ', 'uploads/6556e977154c_1764047429.jpg', 10, 8000.00, 5.00, 4000.00, 76000.00, 'rejected', '2025-12-16 15:09:38'),
(124, 93, 9, 27, 'Welding / Grinder Machine', 'uploads/1350cdc6c7cd_1764047305.jpg', 10, 15000.00, 3.00, 4500.00, 145500.00, 'delivered', '2025-12-16 15:11:10'),
(125, 93, 9, 28, '3. VMC (Vertical Machining Center) ', 'uploads/6556e977154c_1764047429.jpg', 10, 8000.00, 5.00, 4000.00, 76000.00, 'delivered', '2025-12-16 15:11:10'),
(126, 94, 9, 4, 'Dell Inspiron 15', 'uploads/inspiron15.jpg', 5, 55000.00, 10.00, 27500.00, 247500.00, 'pending', '2025-12-17 15:19:21'),
(127, 95, 5, 20, 'iron box', 'uploads/13601acec5b0_1763354303.jpg', 2, 2000.00, 10.00, 400.00, 3600.00, 'pending', '2025-12-17 16:11:12'),
(128, 96, 9, 18, 'redmi', 'uploads/4bde17fc3a2b_1763187675.jpg', 1, 15000.00, 10.00, 1500.00, 13500.00, 'rejected', '2025-12-19 12:38:28'),
(129, 97, 11, 4, 'Dell Inspiron 15', 'uploads/inspiron15.jpg', 2, 55000.00, 10.00, 11000.00, 99000.00, 'delivered', '2025-12-19 14:56:54'),
(130, 97, 11, 18, 'redmi', 'uploads/4bde17fc3a2b_1763187675.jpg', 1, 15000.00, 10.00, 1500.00, 13500.00, 'delivered', '2025-12-19 14:56:54'),
(131, 98, 8, 2, 'cameras', 'uploads/ce2886c2c9e9_1762938651.jpg', 1, 45000.00, 6.00, 2700.00, 42300.00, 'pending', '2025-12-19 15:45:01'),
(132, 99, 2, 4, 'Dell Inspiron 15', 'uploads/inspiron15.jpg', 3, 55000.00, 10.00, 16500.00, 148500.00, 'rejected', '2025-12-22 12:14:02'),
(133, 99, 2, 18, 'redmi', 'uploads/4bde17fc3a2b_1763187675.jpg', 2, 15000.00, 10.00, 3000.00, 27000.00, 'rejected', '2025-12-22 12:14:02'),
(134, 100, 2, 4, 'Dell Inspiron 15', 'uploads/inspiron15.jpg', 3, 55000.00, 10.00, 16500.00, 148500.00, 'delivered', '2025-12-22 12:14:56'),
(135, 100, 2, 18, 'redmi', 'uploads/4bde17fc3a2b_1763187675.jpg', 2, 15000.00, 10.00, 3000.00, 27000.00, 'delivered', '2025-12-22 12:14:56'),
(138, 102, 2, 4, 'Dell Inspiron 15', 'uploads/inspiron15.jpg', 1, 55000.00, 10.00, 5500.00, 49500.00, 'delivered', '2025-12-29 14:21:55'),
(139, 102, 2, 20, 'iron box', 'uploads/13601acec5b0_1763354303.jpg', 1, 2000.00, 10.00, 200.00, 1800.00, 'delivered', '2025-12-29 14:21:55'),
(140, 103, 2, 2, 'cameras', 'uploads/ce2886c2c9e9_1762938651.jpg', 1, 45000.00, 6.00, 2700.00, 42300.00, 'rejected', '2025-12-29 14:27:17'),
(141, 103, 2, 3, 'Samsung Galaxy S23', 'uploads/5dc7109011fe_1763186697.jpg', 1, 32000.00, 10.00, 3200.00, 28800.00, 'rejected', '2025-12-29 14:27:17'),
(142, 104, 5, 22, 'Daikin FTKF Series (FTKF50TV16U)', 'uploads/93d7c210108f_1764045867.jpg', 1, 41000.00, 10.00, 4100.00, 36900.00, 'rejected', '2025-12-29 15:55:20'),
(143, 104, 5, 25, 'Mitsubishi Electric MSZ-GL Series (MSZ-GL24VGD)', 'uploads/bb9a1737a6df_1764046032.jpg', 1, 30000.00, 8.00, 2400.00, 27600.00, 'pending', '2025-12-29 15:55:20'),
(144, 105, 2, 2, 'cameras', 'uploads/ce2886c2c9e9_1762938651.jpg', 1, 45000.00, 6.00, 2700.00, 42300.00, 'pending', '2025-12-29 16:06:58'),
(145, 105, 2, 3, 'Samsung Galaxy S23', 'uploads/5dc7109011fe_1763186697.jpg', 1, 32000.00, 10.00, 3200.00, 28800.00, 'rejected', '2025-12-29 16:06:58'),
(146, 106, 2, 2, 'cameras', 'uploads/ce2886c2c9e9_1762938651.jpg', 1, 45000.00, 6.00, 2700.00, 42300.00, 'pending', '2025-12-29 16:16:24'),
(147, 106, 2, 3, 'Samsung Galaxy S23', 'uploads/5dc7109011fe_1763186697.jpg', 1, 32000.00, 10.00, 3200.00, 28800.00, 'pending', '2025-12-29 16:16:24'),
(148, 106, 2, 4, 'Dell Inspiron 15', 'uploads/inspiron15.jpg', 2, 55000.00, 10.00, 11000.00, 99000.00, 'pending', '2025-12-29 16:16:24'),
(149, 107, 2, 36, 'Mixer‑Grinder', 'uploads/f248353568f7_1764050458.jpg', 1, 5000.00, 10.00, 500.00, 4500.00, 'pending', '2025-12-30 11:38:58'),
(150, 107, 2, 40, 'Haier 355 L 3‑Star Double Door Refrigerator', 'uploads/921f370fc0f8_1764051209.jpg', 1, 45000.00, 5.00, 2250.00, 42750.00, 'pending', '2025-12-30 11:38:58'),
(151, 107, 2, 48, 'LG Split AC', 'uploads/592040003804_1764837247.jpg', 2, 45000.00, 10.00, 9000.00, 81000.00, 'rejected', '2025-12-30 11:38:58'),
(152, 108, 5, 2, 'cameras', 'uploads/ce2886c2c9e9_1762938651.jpg', 1, 45000.00, 6.00, 2700.00, 42300.00, 'rejected', '2025-12-30 11:45:26'),
(153, 108, 5, 3, 'Samsung Galaxy S23', 'uploads/5dc7109011fe_1763186697.jpg', 2, 32000.00, 10.00, 6400.00, 57600.00, 'rejected', '2025-12-30 11:45:26'),
(154, 108, 5, 21, 'HP Laptop', 'uploads/4c4a5a7e3c3b_1763354364.jpg', 1, 30000.00, 10.00, 3000.00, 27000.00, 'delivered', '2025-12-30 11:45:26'),
(155, 109, 1, 20, 'iron box', 'uploads/13601acec5b0_1763354303.jpg', 3, 2000.00, 10.00, 600.00, 5400.00, 'rejected', '2026-01-03 10:18:51'),
(156, 109, 1, 21, 'HP Laptop', 'uploads/4c4a5a7e3c3b_1763354364.jpg', 1, 30000.00, 10.00, 3000.00, 27000.00, 'rejected', '2026-01-03 10:18:51'),
(157, 109, 1, 22, 'Daikin FTKF Series (FTKF50TV16U)', 'uploads/93d7c210108f_1764045867.jpg', 7, 41000.00, 10.00, 28700.00, 258300.00, 'rejected', '2026-01-03 10:18:51'),
(158, 110, 1, 3, 'Samsung Galaxy S23', 'uploads/5dc7109011fe_1763186697.jpg', 1, 32000.00, 10.00, 3200.00, 28800.00, 'rejected', '2026-01-23 16:30:25'),
(159, 110, 1, 2, 'cameras', 'uploads/ce2886c2c9e9_1762938651.jpg', 1, 45000.00, 6.00, 2700.00, 42300.00, 'rejected', '2026-01-23 16:30:25'),
(160, 110, 1, 20, 'iron box', 'uploads/13601acec5b0_1763354303.jpg', 1, 2000.00, 10.00, 200.00, 1800.00, 'rejected', '2026-01-23 16:30:26'),
(161, 111, 1, 20, 'iron box', 'uploads/13601acec5b0_1763354303.jpg', 1, 2000.00, 10.00, 200.00, 1800.00, 'delivered', '2026-01-28 16:30:57'),
(162, 111, 1, 4, 'Dell Inspiron 15', 'uploads/inspiron15.jpg', 1, 55000.00, 10.00, 5500.00, 49500.00, 'delivered', '2026-01-28 16:30:57');

--
-- Indexes for table `eadmin`
--
ALTER TABLE `eadmin`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `eadmin_order`
--
ALTER TABLE `eadmin_order`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ecategory`
--
ALTER TABLE `ecategory`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `category` (`category`);

--
-- Indexes for table `ecoupons`
--
ALTER TABLE `ecoupons`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`);

--
-- Indexes for table `eorder_summary`
--
ALTER TABLE `eorder_summary`
  ADD PRIMARY KEY (`order_id`);

--
-- Indexes for table `eproduct_reviews`
--
ALTER TABLE `eproduct_reviews`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `esubcategory`
--
ALTER TABLE `esubcategory`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `euser_cart`
--
ALTER TABLE `euser_cart`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `euser_details`
--
ALTER TABLE `euser_details`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `euser_favorites`
--
ALTER TABLE `euser_favorites`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `euser_order`
--
ALTER TABLE `euser_order`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for table `eadmin`
--
ALTER TABLE `eadmin`
  MODIFY `product_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT for table `eadmin_order`
--
ALTER TABLE `eadmin_order`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=112;

--
-- AUTO_INCREMENT for table `ecategory`
--
ALTER TABLE `ecategory`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `ecoupons`
--
ALTER TABLE `ecoupons`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `eproduct_reviews`
--
ALTER TABLE `eproduct_reviews`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=105;

--
-- AUTO_INCREMENT for table `esubcategory`
--
ALTER TABLE `esubcategory`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT for table `euser_cart`
--
ALTER TABLE `euser_cart`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=259;

--
-- AUTO_INCREMENT for table `euser_details`
--
ALTER TABLE `euser_details`
  MODIFY `user_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `euser_favorites`
--
ALTER TABLE `euser_favorites`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `euser_order`
--
ALTER TABLE `euser_order`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=163;

--
-- Constraints for table `esubcategory`
--
ALTER TABLE `esubcategory`
  ADD CONSTRAINT `esubcategory_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `ecategory` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
