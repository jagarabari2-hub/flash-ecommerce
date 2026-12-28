-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 23, 2026 at 02:36 PM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `flash_ecom`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(10) UNSIGNED NOT NULL,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Table structure for table `admin_login_attempts`
--

CREATE TABLE `admin_login_attempts` (
  `id` int(10) UNSIGNED NOT NULL,
  `username` varchar(50) NOT NULL,
  `ip` varchar(45) NOT NULL,
  `attempted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `image` varchar(500) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `image`) VALUES
(1, 'Electronics', 'https://images.unsplash.com/photo-1519389950473-47ba0277781c?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D'),
(2, 'Fashion', 'https://images.unsplash.com/photo-1529139574466-a303027c1d8b?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D'),
(3, 'Home & Garden', 'https://images.unsplash.com/photo-1632230152731-72dc4351d893?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D'),
(4, 'Books', 'https://plus.unsplash.com/premium_photo-1677567996070-68fa4181775a?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D'),
(5, 'Sports', 'https://media.istockphoto.com/id/949190756/photo/various-sport-equipments-on-grass.webp?a=1&b=1&s=612x612&w=0&k=20&c=l4jxu6unLiyRzE9lhT5xTobPRshiywDPrz33n-RqqUI='),
(6, 'Beauty', 'https://plus.unsplash.com/premium_photo-1684407616442-8d5a1b7c978e?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D'),
(7, 'Toys', 'https://images.unsplash.com/photo-1558060370-d644479cb6f7?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D'),
(8, 'Automotive', 'https://images.unsplash.com/photo-1567789884554-0b844b597180?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D'),
(9, 'Pet Supplies', 'https://images.unsplash.com/photo-1589924648735-e4ddb20adeee?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D'),
(10, 'Kitchen', 'https://images.unsplash.com/photo-1617228069096-4638a7ffc906?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D'),
(11, 'Furniture', 'https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D'),
(12, 'Gaming', 'https://images.unsplash.com/photo-1616588589676-62b3bd4ff6d2?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D'),
(13, 'Office Supplies', 'https://images.unsplash.com/photo-1654931800100-2ecf6eee7c64?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D'),
(14, 'Travel', 'https://images.unsplash.com/photo-1501785888041-af3ef285b470?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D'),
(15, 'Fitness', 'https://images.unsplash.com/photo-1571902943202-507ec2618e8f?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D'),
(16, 'Music', 'https://images.unsplash.com/photo-1511379938547-c1f69419868d?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D');

-- --------------------------------------------------------

--
-- Table structure for table `login_attempts`
--

CREATE TABLE `login_attempts` (
  `id` int(10) UNSIGNED NOT NULL,
  `email` varchar(190) NOT NULL,
  `ip` varchar(45) NOT NULL,
  `attempted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `address` varchar(300) NOT NULL,
  `city` varchar(80) NOT NULL,
  `postal_code` varchar(10) NOT NULL,
  `payment_method` enum('cod') NOT NULL DEFAULT 'cod',
  `subtotal` decimal(10,2) NOT NULL,
  `shipping` decimal(10,2) NOT NULL,
  `tax` decimal(10,2) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `status` enum('pending','shipped','delivered','cancelled') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(10) UNSIGNED NOT NULL,
  `order_id` int(10) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED DEFAULT NULL,
  `name` varchar(150) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `quantity` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(10) UNSIGNED NOT NULL,
  `category_id` int(10) UNSIGNED NOT NULL,
  `name` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int(10) UNSIGNED NOT NULL DEFAULT 50,
  `image` varchar(500) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `name`, `description`, `price`, `stock`, `image`, `created_at`) VALUES
(1, 1, 'Wireless Headphones Pro', 'Noise-cancelling wireless headphones with 30-hour battery life and Bluetooth 5.0.', 2499.00, 50, 'https://tse1.mm.bing.net/th?q=Wireless+Headphones+Pro+product&w=640&h=480&c=7&rs=1&p=0', '2026-12-06 10:54:39'),
(2, 1, 'USB-C Fast Charger', 'USB-C charger with up to 65W power delivery. Compact and travel-friendly.', 599.00, 50, 'https://tse1.mm.bing.net/th?q=USB-C+Fast+Charger+product&w=640&h=480&c=7&rs=1&p=0', '2026-12-06 10:54:39'),
(3, 1, 'Smart Phone Stand', 'Adjustable aluminium phone stand for video calls and streaming. Fits all phone sizes.', 299.00, 50, 'https://tse1.mm.bing.net/th?q=Smart+Phone+Stand+product&w=640&h=480&c=7&rs=1&p=0', '2026-12-06 10:54:39'),
(4, 1, 'Portable Power Bank 20000mAh', 'Fast-charging power bank with USB-A and USB-C ports and an LED battery display.', 1299.00, 50, 'https://tse1.mm.bing.net/th?q=Portable+Power+Bank+20000mAh+product&w=640&h=480&c=7&rs=1&p=0', '2026-12-06 10:54:39'),
(5, 2, 'Cotton T-Shirt Pack', 'Pack of 3 t-shirts in 100% cotton. Comfortable and durable for everyday wear.', 799.00, 50, 'https://tse1.mm.bing.net/th?q=Cotton+T-Shirt+Pack+product&w=640&h=480&c=7&rs=1&p=0', '2026-12-06 10:54:39'),
(6, 2, 'Formal Dress Shirt', 'Cotton-blend formal shirt for office and formal occasions. Easy to maintain.', 1299.00, 50, 'https://tse1.mm.bing.net/th?q=Formal+Dress+Shirt+product&w=640&h=480&c=7&rs=1&p=0', '2026-12-06 10:54:39'),
(7, 2, 'Running Sports Shoes', 'Lightweight, breathable running shoes with cushioning for long distances.', 3499.00, 50, 'https://tse1.mm.bing.net/th?q=Running+Sports+Shoes+product&w=640&h=480&c=7&rs=1&p=0', '2026-12-06 10:54:39'),
(8, 2, 'Winter Jacket', 'Water-resistant outer layer with a soft fleece lining for cold weather.', 2999.00, 50, 'https://tse1.mm.bing.net/th?q=Winter+Jacket+product&w=640&h=480&c=7&rs=1&p=0', '2026-12-06 10:54:39'),
(9, 3, 'LED Table Lamp', 'LED lamp with adjustable brightness and colour temperature for study or work.', 899.00, 50, 'https://tse1.mm.bing.net/th?q=LED+Table+Lamp+product&w=640&h=480&c=7&rs=1&p=0', '2026-12-06 10:54:39'),
(10, 3, 'Indoor Plant Pot Set', 'Set of 5 ceramic plant pots with drainage holes.', 1599.00, 50, 'https://tse1.mm.bing.net/th?q=Indoor+Plant+Pot+Set+product&w=640&h=480&c=7&rs=1&p=0', '2026-12-06 10:54:39'),
(11, 3, 'Wall Clock Modern Design', 'Minimalist wall clock with a silent, battery-operated mechanism.', 749.00, 50, 'https://tse1.mm.bing.net/th?q=Wall+Clock+Modern+Design+product&w=640&h=480&c=7&rs=1&p=0', '2026-12-06 10:54:39'),
(12, 3, 'Door Mat Rubber', 'Non-slip rubber door mat. Weather-resistant and easy to clean.', 349.00, 50, 'https://tse1.mm.bing.net/th?q=Door+Mat+Rubber+product&w=640&h=480&c=7&rs=1&p=0', '2026-12-06 10:54:39'),
(13, 4, 'Programming in Python', 'A guide to Python for beginners and intermediate learners, with practical projects.', 599.00, 50, 'https://tse1.mm.bing.net/th?q=Programming+in+Python+product&w=640&h=480&c=7&rs=1&p=0', '2026-12-06 10:54:39'),
(14, 4, 'The Art of Web Design', 'Web design principles covering UI/UX, responsive layouts and modern frameworks.', 699.00, 50, 'https://tse1.mm.bing.net/th?q=The+Art+of+Web+Design+product&w=640&h=480&c=7&rs=1&p=0', '2026-12-06 10:54:39'),
(15, 4, 'Business Strategy Guide', 'Strategies for building a business, with real-world case studies.', 549.00, 50, 'https://tse1.mm.bing.net/th?q=Business+Strategy+Guide+product&w=640&h=480&c=7&rs=1&p=0', '2026-12-06 10:54:39'),
(16, 4, 'Digital Marketing Handbook', 'A guide to digital marketing, including SEO and social media strategy.', 799.00, 50, 'https://tse1.mm.bing.net/th?q=Digital+Marketing+Handbook+product&w=640&h=480&c=7&rs=1&p=0', '2026-12-06 10:54:39'),
(17, 5, 'Yoga Mat Premium', 'Non-slip yoga mat in eco-friendly material, with a carrying strap.', 1199.00, 50, 'https://tse1.mm.bing.net/th?q=Yoga+Mat+Premium+product&w=640&h=480&c=7&rs=1&p=0', '2026-12-06 10:54:39'),
(18, 5, 'Dumbbells Set 20kg', 'Adjustable dumbbell set with comfortable grip handles for home gyms.', 2299.00, 50, 'https://tse1.mm.bing.net/th?q=Dumbbells+Set+20kg+product&w=640&h=480&c=7&rs=1&p=0', '2026-12-06 10:54:39'),
(19, 5, 'Resistance Bands Set', 'Set of 5 resistance bands, colour-coded by resistance level.', 449.00, 50, 'https://tse1.mm.bing.net/th?q=Resistance+Bands+Set+product&w=640&h=480&c=7&rs=1&p=0', '2026-12-06 10:54:39'),
(20, 5, 'Fitness Tracker Watch', 'Fitness tracker with heart-rate monitor and sleep tracking. Water-resistant.', 1899.00, 50, 'https://tse1.mm.bing.net/th?q=Fitness+Tracker+Watch+product&w=640&h=480&c=7&rs=1&p=0', '2026-12-06 10:54:39'),
(21, 6, 'Face Wash 100ml', 'Gentle face wash for all skin types, made with natural ingredients.', 299.00, 50, 'https://tse1.mm.bing.net/th?q=Face+Wash+100ml+product&w=640&h=480&c=7&rs=1&p=0', '2026-12-06 10:54:39'),
(22, 6, 'Moisturizer Cream 50g', 'Lightweight daily moisturizer with SPF 30.', 499.00, 50, 'https://images.unsplash.com/photo-1629732047847-50219e9c5aef?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D', '2026-12-06 10:54:39'),
(23, 6, 'Sunscreen SPF 50 100ml', 'Water-resistant daily sunscreen, suitable for sensitive skin.', 399.00, 50, 'https://media.istockphoto.com/id/2158380584/photo/hands-showing-sunscreen-tube-with-splash-on-blue-background.webp?a=1&b=1&s=612x612&w=0&k=20&c=ilC3DcfCCalg-FjCE0MNZjRAbSUKV1xqtaRK8Kz1xSM=', '2026-12-06 10:54:39'),
(24, 6, 'Hair Oil Premium 200ml', 'Nourishing hair oil made from natural ingredients.', 349.00, 50, 'https://images.unsplash.com/photo-1635870224276-01b0fa69d78c?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D', '2026-12-06 10:54:39'),
(25, 7, 'Building Blocks Set 500 Pieces', '500 colourful interlocking blocks in a storage box. Encourages creative play.', 899.00, 50, 'https://media.istockphoto.com/id/1340512105/photo/top-view-pile-of-many-various-colorful-rainbow-colored-stackable-plastic-toy-bricks-childhood.webp?a=1&b=1&s=612x612&w=0&k=20&c=UnVtiEyNlPmy5x-bPynjxgxomiI-EU8C4k4A7f-lMsg=', '2026-12-06 10:54:39'),
(26, 7, 'Remote Control Car', 'Rechargeable 2.4GHz remote control car with rubber tyres for indoor and outdoor play.', 1299.00, 50, 'https://images.unsplash.com/photo-1758964087156-0eac97044f84?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D', '2026-12-06 10:54:39'),
(27, 7, 'Wooden Puzzle Board', 'Wooden jigsaw puzzle board with large pieces, easy for small hands.', 449.00, 50, 'https://plus.unsplash.com/premium_photo-1726783362305-0582cc6dceef?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D', '2026-12-06 10:54:39'),
(28, 7, 'Plush Teddy Bear', 'Soft 30cm plush teddy bear, made from skin-friendly fabric.', 599.00, 50, 'https://images.unsplash.com/photo-1648311203209-da34f7d0d800?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D', '2026-12-06 10:54:39'),
(29, 8, 'Car Phone Holder', 'Dashboard and windshield phone holder with a strong suction base and 360 degree rotation.', 349.00, 50, 'https://media.istockphoto.com/id/1300473320/photo/car-holder-for-smartphone-on-white-background.webp?a=1&b=1&s=612x612&w=0&k=20&c=GgkSBGtfehjIbHc4hi4I8VvqNdRh0O_RuNorF83divg=', '2026-12-06 10:54:39'),
(30, 8, 'Portable Tyre Inflator', 'Digital 12V tyre inflator with auto shut-off. Works for cars and bikes.', 1499.00, 50, 'https://media.istockphoto.com/id/2238463758/photo/compact-portable-black-air-compressor-with-a-digital-display-and-various-inflation-adapters.webp?a=1&b=1&s=612x612&w=0&k=20&c=s02EHTO3cnI-bV68QU3UlDo1uDjhoIJmLi5EYnknmCM=', '2026-12-06 10:54:39'),
(31, 8, 'Car Seat Cover Set', 'Full set of breathable seat covers that fit most hatchbacks and sedans.', 2199.00, 50, 'https://media.istockphoto.com/id/1219767799/photo/car-seat-cover.jpg?s=612x612&w=0&k=20&c=sJdv_-gcADUkTuiKa6Fv0XytIGOImS883o7seVBQZK4=', '2026-12-06 10:54:39'),
(32, 8, 'Microfibre Cleaning Cloth Pack', 'Pack of 6 lint-free microfibre cloths for washing and polishing.', 299.00, 50, 'https://media.istockphoto.com/id/948076106/photo/stacked-dusters-in-bright-colors.webp?a=1&b=1&s=612x612&w=0&k=20&c=EgGfmcriENkZY4_wDaXykiS2VQg5ABZsgbby5EE9l10=', '2026-12-06 10:54:39'),
(33, 9, 'Dog Chew Toy Set', 'Set of 4 durable rubber chew toys for small and medium dogs.', 399.00, 50, 'https://media.istockphoto.com/id/2194361868/photo/pet-playful-items-including-a-toy-ball-a-rubber-ring-and-chew-bones-for-dogs.webp?a=1&b=1&s=612x612&w=0&k=20&c=Z39qJK3ykVxQPMKyaNRbyVGtNELQ1Sy0jXkLLNPDfyI=', '2026-12-06 10:54:39'),
(34, 9, 'Cat Scratching Post', 'Sisal-wrapped scratching post with a stable base and a hanging toy.', 999.00, 50, 'https://media.istockphoto.com/id/1472838978/photo/scratching-post-for-cats-using-natural-fibers.webp?a=1&b=1&s=612x612&w=0&k=20&c=1oELLml3abOzGpfcmERdwLUE9RSkAqDS9rYoiPC4qMQ=', '2026-12-06 10:54:39'),
(35, 9, 'Stainless Steel Pet Bowl', 'Rust-free stainless steel bowl with a non-slip rubber base.', 299.00, 50, 'https://media.istockphoto.com/id/2227655211/photo/empty-clean-steel-bowl-for-cat-or-dog-food-isolated-on-white-background.webp?a=1&b=1&s=612x612&w=0&k=20&c=sdY661K47xFWvloAdA3KaRVdrkG-q6Ur9OKuQq7I5ps=', '2026-12-06 10:54:39'),
(36, 9, 'Adjustable Pet Collar', 'Soft nylon collar with a quick-release buckle and a name-tag ring.', 249.00, 50, 'https://images.unsplash.com/photo-1766944759008-2a4a8f12d4fe?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D', '2026-12-06 10:54:39'),
(37, 10, 'Non-Stick Frying Pan', '26cm non-stick frying pan with a heat-resistant handle. Works on gas and induction.', 899.00, 50, 'https://images.unsplash.com/photo-1688399027614-71fb9c6630aa?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D', '2026-12-06 10:54:39'),
(38, 10, 'Stainless Steel Knife Set', '5-piece kitchen knife set with a wooden block and sharp stainless steel blades.', 1499.00, 50, 'https://media.istockphoto.com/id/1171494648/photo/knife-isolated-on-white-background.jpg?s=612x612&w=0&k=20&c=zp8GWXMkh-lFv2HPKIv91b_pwF8s9xfg5YkUgLiNsfc=', '2026-12-06 10:54:39'),
(39, 10, 'Glass Food Storage Set', 'Set of 5 airtight glass containers with lids. Oven and microwave safe.', 1099.00, 50, 'https://images.unsplash.com/photo-1713939419239-75a0203cbea7?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D', '2026-12-06 10:54:39'),
(40, 10, 'Electric Kettle 1.5L', 'Stainless steel electric kettle with auto shut-off and boil-dry protection.', 799.00, 50, 'https://images.unsplash.com/photo-1559761340-1e6a341f0b51?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D', '2026-12-06 10:54:39'),
(41, 11, 'Ergonomic Office Chair', 'Mesh-back office chair with lumbar support, adjustable height and armrests.', 6999.00, 49, 'https://images.unsplash.com/photo-1790363140499-98c24fc643cd?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D', '2026-12-06 10:54:39'),
(42, 11, 'Wooden Study Table', 'Sturdy engineered-wood study table with a spacious top and a side drawer.', 5499.00, 50, 'https://plus.unsplash.com/premium_photo-1720884611740-f5e807d7c77e?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D', '2026-12-06 10:54:39'),
(43, 11, '3-Tier Bookshelf', 'Open 3-tier bookshelf for books, plants and decor. Easy to assemble.', 2999.00, 50, 'https://images.unsplash.com/photo-1762606368623-81bb2d5f5778?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D', '2026-12-06 10:54:39'),
(44, 11, 'Bedside Table', 'Compact bedside table with one drawer and an open shelf.', 1999.00, 50, 'https://images.unsplash.com/photo-1752062003907-331dc20be406?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D', '2026-12-06 10:54:39'),
(45, 12, 'Wireless Game Controller', 'Rechargeable Bluetooth controller with vibration feedback for PC and mobile.', 1999.00, 49, 'https://images.unsplash.com/photo-1631896928983-2c94ea6f97e8?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D', '2026-12-06 10:54:39'),
(46, 12, 'Mechanical Gaming Keyboard', 'Mechanical keyboard with RGB backlight and tactile switches.', 3499.00, 49, 'https://media.istockphoto.com/id/1313504623/photo/rainbow-keyboard-gaming-keyboard-with-rgb-light-backlit-keyboard-in-a-dark-room-copy-space.webp?a=1&b=1&s=612x612&w=0&k=20&c=yFmYuxcCUcpFqbTcq6pRf9NRuew4TCqrKC0ml3F114I=', '2026-12-06 10:54:39'),
(47, 12, 'RGB Gaming Mouse', 'Ergonomic gaming mouse with adjustable DPI and programmable buttons.', 1299.00, 49, 'https://images.unsplash.com/photo-1629429408209-1f912961dbd8?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D', '2026-12-06 10:54:39'),
(48, 12, 'Large Mouse Pad XL', 'Extended mouse pad with a smooth surface and anti-slip rubber base.', 599.00, 50, 'https://images.unsplash.com/photo-1707858023897-a64ca9cc94e9?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D', '2026-12-06 10:54:39'),
(49, 13, 'A4 Notebook Pack of 5', 'Five ruled A4 notebooks with 120 pages each and a sturdy cover.', 399.00, 50, 'https://images.unsplash.com/photo-1631543763678-6e529a1b8c9d?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D', '2026-12-06 10:54:39'),
(50, 13, 'Gel Pen Set of 20', 'Twenty smooth-writing gel pens in assorted colours.', 249.00, 50, 'https://media.istockphoto.com/id/1457041914/photo/a-set-of-gel-pens.webp?a=1&b=1&s=612x612&w=0&k=20&c=vEigJRNnOPezABQqsIHdPNoPWrypEL_tFe87PoU8Ta0=', '2026-12-06 10:54:39'),
(51, 13, 'Desk Organizer', 'Multi-compartment desk organizer for pens, notes and small items.', 699.00, 50, 'https://images.unsplash.com/photo-1496128959656-addf33ffc2d5?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D', '2026-12-06 10:54:39'),
(52, 13, 'Stapler with Staples', 'Metal desk stapler that handles up to 25 sheets, supplied with staples.', 199.00, 50, 'https://images.unsplash.com/photo-1559743341-7fef133c7c6a?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D', '2026-12-06 10:54:39'),
(53, 14, 'Cabin Luggage Trolley Bag', 'Lightweight hard-shell cabin trolley with 360 degree wheels and a combination lock.', 3299.00, 50, 'https://media.istockphoto.com/id/1857726539/photo/travel-suitcase.webp?a=1&b=1&s=612x612&w=0&k=20&c=yyzffj23h4oWJy1R9LBrEXxy-vn_pbQeB70_Td5coC0=', '2026-12-06 10:54:39'),
(54, 14, 'Travel Neck Pillow', 'Memory-foam neck pillow with a washable cover and a carry pouch.', 499.00, 50, 'https://media.istockphoto.com/id/1215197972/photo/several-ergonomic-pillows-for-comfort-during-massage.webp?a=1&b=1&s=612x612&w=0&k=20&c=aJkWyPV1tYNMJu4A7Sy9sFPYQTunjZMfl9BBckPadXE=', '2026-12-06 10:54:39'),
(55, 14, 'Packing Cubes Set', 'Set of 4 zippered packing cubes to keep your luggage organised.', 699.00, 50, 'https://media.istockphoto.com/id/2275585784/photo/brown-packing-cubes-isolated-on-white-storage-organizer.webp?a=1&b=1&s=612x612&w=0&k=20&c=n286M4d86UIykENMZMVchJ-U1vO3OoGZhxSzFaUCejk=', '2026-12-06 10:54:39'),
(56, 14, 'Waterproof Backpack 40L', 'Water-resistant 40L backpack with a padded laptop sleeve and padded straps.', 1899.00, 50, 'https://images.unsplash.com/photo-1778717204895-c0047ebb717a?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D', '2026-12-06 10:54:39'),
(57, 15, 'Adjustable Skipping Rope', 'Speed skipping rope with ball bearings, adjustable length and foam handles.', 299.00, 50, 'https://images.unsplash.com/photo-1516876345887-6dd74f80787a?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D', '2026-12-06 10:54:39'),
(58, 15, 'Foam Roller', 'High-density foam roller for muscle recovery and stretching.', 799.00, 49, 'https://media.istockphoto.com/id/1476493286/photo/pilates-physiotherapy-and-massage-woman-with-foam-roller-on-floor-for-leg-tension-and-support.jpg?s=612x612&w=0&k=20&c=a-f9qERo21VDJf9ohPu1LQGuD1EjhaJdeDoK9hzn_o0=', '2026-12-06 10:54:39'),
(59, 15, 'Push-Up Bars Pair', 'Non-slip push-up bars with cushioned grips to reduce wrist strain.', 499.00, 49, 'https://media.istockphoto.com/id/1016013404/photo/equipment-for-push-ups-and-for-fitness-on-a-white-background-handhold-for-push-ups-isolated.webp?a=1&b=1&s=612x612&w=0&k=20&c=mxPdQ3JiE1K2JdFRA32d1q9tnnDK66p4Dm-7-LtBUtI=', '2026-12-06 10:54:39'),
(60, 15, 'Ab Roller Wheel', 'Ab roller wheel with a wide track and comfortable handles, plus a knee mat.', 599.00, 49, 'https://media.istockphoto.com/id/1189749942/photo/sports-woman-is-doing-ab-roller-exercise-while-working-out-at-gym.webp?a=1&b=1&s=612x612&w=0&k=20&c=ANWujhf4G4k50R1rEG_iJiEwg-64YLM6HiXnIlidoGw=', '2026-12-06 10:54:39'),
(61, 16, 'Bluetooth Speaker', 'Portable Bluetooth speaker with deep bass and up to 10 hours of playtime.', 1999.00, 50, 'https://images.unsplash.com/photo-1589003077984-894e133dabab?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D', '2026-12-06 10:54:39'),
(62, 16, 'Acoustic Guitar Beginner', 'Full-size 6-string acoustic guitar with a gig bag, picks and spare strings.', 4999.00, 50, 'https://images.unsplash.com/photo-1558098329-a11cff621064?q=80&w=1380&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D', '2026-12-06 10:54:39'),
(63, 16, 'Ukulele Soprano', 'Soprano ukulele in basswood with a soft carry bag.', 2499.00, 5, 'https://images.unsplash.com/photo-1696265546337-11fa9d708610?q=80&w=387&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D', '2026-12-06 10:54:39'),
(64, 16, 'In-Ear Earphones with Mic', 'Wired in-ear earphones with a built-in mic and a tangle-free cable.', 499.00, 50, 'https://images.unsplash.com/photo-1667450922216-85ede917a73e?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D', '2026-12-06 10:54:39');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `email` varchar(190) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_admins_username` (`username`);

--
-- Indexes for table `admin_login_attempts`
--
ALTER TABLE `admin_login_attempts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_admin_attempts` (`ip`,`username`,`attempted_at`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `login_attempts`
--
ALTER TABLE `login_attempts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_attempts_email` (`email`,`attempted_at`),
  ADD KEY `idx_attempts_ip` (`ip`,`attempted_at`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_orders_user` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_items_order` (`order_id`),
  ADD KEY `fk_items_product` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_products_category` (`category_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_users_email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `admin_login_attempts`
--
ALTER TABLE `admin_login_attempts`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `login_attempts`
--
ALTER TABLE `login_attempts`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=65;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `fk_items_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_items_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `fk_products_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
