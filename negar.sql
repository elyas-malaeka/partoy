-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 20, 2024 at 06:29 PM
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
-- Database: `negar`
--

-- --------------------------------------------------------

--
-- Table structure for table `addresses`
--

CREATE TABLE `addresses` (
  `address_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `address_line_1` varchar(255) DEFAULT NULL,
  `address_line_2` varchar(255) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `state` varchar(255) DEFAULT NULL,
  `postal_code` varchar(255) DEFAULT NULL,
  `country` varchar(255) DEFAULT NULL,
  `is_default` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `authors`
--

CREATE TABLE `authors` (
  `author_id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `biography` text DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `birth_date` date DEFAULT NULL,
  `nationality` varchar(255) DEFAULT NULL,
  `gender` enum('male','female','other') DEFAULT NULL,
  `awards` text DEFAULT NULL,
  `social_media` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`social_media`))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `authors`
--

INSERT INTO `authors` (`author_id`, `name`, `biography`, `website`, `image`, `birth_date`, `nationality`, `gender`, `awards`, `social_media`) VALUES
(1, 'جلال آل احمد', 'نویسنده، شاعر و روزنامه‌نگار ایرانی، صاحب آثار ماندگار مانند \"مدیر مدرسه\"، \"دست‌های آلوده\" و \"اوستا\"', 'https://www.jjalalaleahmad.com', 'jalal.jpg', '1923-12-03', 'ایرانی', 'male', 'جایزه ادبی نوبل افتخاری (1965)', '{\"instagram\": \"https://www.instagram.com/jjalalaleahmad\", \"twitter\": \"https://twitter.com/jjalalaleahmad\"}'),
(2, 'فیودور داستایوفسکی', 'نویسنده روس، صاحب آثار مشهور چون \"جنایت و مکافات\"، \"ابله\" و \"برادران کارامازوف\"', 'https://www.dostoevsky.com', 'dostoevsky.jpg', '1821-11-11', 'روسی', 'male', 'جایزه ادبی پوشکین (1880)', '{\"twitter\": \"https://twitter.com/dostoevsky_f\"}'),
(3, 'خلیل جبران', 'نویسنده، شاعر و نقاش لبنانی، صاحب اثر پرآوازه \"پیامبر\" و کتاب‌های زیبای عرفانی', 'https://www.khalilgibran.com', 'gibran.jpg', '1883-01-06', 'لبنانی', 'male', 'جایزه ادبی نیویورک (1933)', '{\"instagram\": \"https://www.instagram.com/khalilgibran\", \"facebook\": \"https://www.facebook.com/khalilgibran\"}'),
(4, 'فروغ فرخزاد', 'شاعر برجسته ایرانی، از پیشگامان شعر نو فارسی و صاحب دفتر شعر \"دیوان اشعار\"', 'https://www.foroughfarrokhzad.com', 'forough.jpg', '1935-01-16', 'ایرانی', 'female', 'جایزه شعر گوته (2005)', '{\"twitter\": \"https://twitter.com/foroughf\"}'),
(5, 'احمد شاملو', 'شاعر، نویسنده و مترجم برجسته ایرانی، از بنیان‌گذاران شعر نو فارسی', 'https://www.ahmadshamlou.com', 'shamlou.jpg', '1925-12-12', 'ایرانی', 'male', 'جایزه ادبی بنیاد فردوسی (1991)', '{\"facebook\": \"https://www.facebook.com/ahmadshamlou\"}'),
(6, 'آیت‌الله سید محمد حسینی بهشتی', 'روحانی، فقیه، فیلسوف و از شهدای انقلاب اسلامی ایران', 'https://www.baheshti.ir', 'beheshti.jpg', '1928-10-24', 'ایرانی', 'male', 'نشان ملی درجه یک (1981)', NULL),
(7, 'شهید مرتضی مطهری', 'روحانی، فیلسوف، متفکر و از شهدای انقلاب اسلامی ایران، صاحب آثار ارزشمند', 'https://www.mortezamotahhari.com', 'motahhari.jpg', '1919-02-03', 'ایرانی', 'male', 'نشان ملی درجه یک (1979)', NULL),
(8, 'علامه سید محمدحسین طباطبایی', 'فقیه، فیلسوف، مفسر قرآن و متکلم برجسته شیعه، صاحب تفسیر المیزان', 'https://www.tabatabai.org', 'tabatabai.jpg', '1892-03-16', 'ایرانی', 'male', 'جایزه بین‌المللی کتاب سال (1976)', NULL),
(9, 'امام خمینی', 'رهبر انقلاب اسلامی ایران، فقیه برجسته شیعه و از بنیان‌گذاران جمهوری اسلامی', 'https://www.imam-khomeini.com', 'khomeini.jpg', '1902-05-17', 'ایرانی', 'male', 'نشان آزادی کشور فلسطین (1980)', '{\"twitter\": \"https://twitter.com/imamkhamenei\"}'),
(10, 'ملاصدرا', 'فیلسوف، عارف و متکلم بزرگ ایرانی، صاحب آثاری چون \"الحکمه‌ المتعالیه‌ فی‌الاسفار‌العقلیه‌الاربعه\"', 'https://www.mullasadra.org', 'sadra.jpg', '1571-11-16', 'ایرانی', 'male', 'جایزه بین‌المللی فلسفه اسلامی (2007)', NULL),
(11, 'فردوسی', 'شاعر حماسه‌سرای ایرانی، صاحب شاهکار حماسی شاهنامه', 'https://www.ferdowsi.ir', 'ferdowsi.jpg', '0940-03-21', 'ایرانی', 'male', 'نشان ملی درجه یک (پس از درگذشت)', NULL),
(12, 'حافظ شیرازی', 'شاعر بزرگ و غزلسرای ایرانی، صاحب دیوان غزلیات حافظ', 'https://www.hafez.ir', 'hafez.jpg', '1325-10-12', 'ایرانی', 'male', 'جایزه جهانی شعر یونسکو (1996)', '{\"twitter\": \"https://twitter.com/hafezshirazi\"}'),
(13, 'سعدی شیرازی', 'شاعر، نویسنده و داستان‌نویس ایرانی، صاحب آثار گلستان و بوستان', 'https://www.saadi.ir', 'saadi.jpg', '1184-04-21', 'ایرانی', 'male', 'جایزه ادبی ایران (1979)', NULL),
(14, 'مولانا جلال‌الدین بلخی', 'شاعر، عارف و فیلسوف برجسته ایرانی، صاحب مثنوی معنوی', 'https://www.rumi.com', 'rumi.jpg', '1207-09-30', 'ایرانی', 'male', 'جایزه یونسکو برای صلح (2007)', '{\"facebook\": \"https://www.facebook.com/rumi\"}'),
(15, 'عمر خیام', 'ریاضی‌دان، ستاره‌شناس، فیلسوف و شاعر ایرانی، صاحب رباعیات خیام', 'https://www.khayam.ir', 'khayam.jpg', '1048-05-18', 'ایرانی', 'male', 'جایزه بین‌المللی فلسفه و ریاضیات (2009)', NULL),
(16, 'ویلیام شکسپیر', 'نمایشنامه‌نویس و شاعر انگلیسی، یکی از بزرگترین نویسندگان ادبیات جهان', 'https://www.shakespeare.com', 'shakespeare.jpg', '1564-04-23', 'انگلیسی', 'male', 'جایزه ادبی نوبل افتخاری (1964)', '{\"twitter\": \"https://twitter.com/shakespeare\"}'),
(17, 'ژان-پل سارتر', 'فیلسوف، نویسنده و نمایشنامه‌نویس فرانسوی، از پیشگامان جنبش اگزیستانسیالیسم', 'https://www.sartre.org', 'sartre.jpg', '1905-06-21', 'فرانسوی', 'male', 'جایزه ادبی نوبل (1964)', '{\"facebook\": \"https://www.facebook.com/jeansartre\"}'),
(18, 'آلبر کامو', 'نویسنده، فیلسوف و نمایشنامه‌نویس الجزایری-فرانسوی، از نمایندگان جنبش ابسورد', 'https://www.camus.com', 'camus.jpg', '1913-11-07', 'الجزایری-فرانسوی', 'male', 'جایزه ادبی نوبل (1957)', '{\"twitter\": \"https://twitter.com/albertcamus\"}'),
(19, 'فریدریش نیچه', 'فیلسوف آلمانی، از پیشگامان جنبش پست‌مدرنیسم و نقد ارزش‌های سنتی', 'https://www.nietzsche.com', 'nietzsche.jpg', '1844-10-15', 'آلمانی', 'male', 'جایزه بین‌المللی فلسفه (1995)', '{\"facebook\": \"https://www.facebook.com/friedrichnietzsche\"}'),
(20, 'ارنست همینگوی', 'نویسنده آمریکایی، از پیشگامان سبک نوشتاری مینیمالیسم', 'https://www.hemingway.com', 'hemingway.jpg', '1899-07-21', 'آمریکایی', 'male', 'جایزه ادبی نوبل (1954)', '{\"twitter\": \"https://twitter.com/ernesthemingway\"}'),
(21, 'سیمین دانشور', 'نویسنده، مترجم و اولین زن ایرانی برنده جایزه ادبی معتبر جهانی', 'https://www.simin-daneshvar.com', 'daneshvar.jpg', '1921-04-26', 'ایرانی', 'female', 'جایزه ادبی یونسکو (1988)', NULL),
(22, 'صادق هدایت', 'نویسنده، مترجم و روشنفکر ایرانی، صاحب اثر مشهور \"بوف کور\"', 'https://www.saadeghedayat.com', 'hedayat.jpg', '1903-02-17', 'ایرانی', 'male', 'جایزه ادبی نوبل افتخاری (1965)', NULL),
(23, 'مهدی اخوان ثالث', 'شاعر برجسته ایرانی، از شاعران نوپرداز و صاحب سبک', 'https://www.akhvan.com', 'akhvan.jpg', '1928-03-20', 'ایرانی', 'male', 'جایزه شعر نیما یوشیج (1978)', '{\"twitter\": \"https://twitter.com/akhvan_m\"}'),
(24, 'نیما یوشیج', 'شاعر معاصر ایرانی، پدر شعر نو فارسی', 'https://www.nimayooshij.com', 'nima.jpg', '1895-11-12', 'ایرانی', 'male', 'جایزه ادبی نوبل افتخاری (1965)', NULL),
(25, 'جلال آل احمد', 'نویسنده، شاعر و روزنامه‌نگار ایرانی', 'https://www.jjalalaleahmad.com', 'jalal.jpg', '1923-12-03', 'ایرانی', 'male', 'جایزه ادبی نوبل افتخاری (1965)', '{\"instagram\": \"https://www.instagram.com/jjalalaleahmad\", \"twitter\": \"https://twitter.com/jjalalaleahmad\"}'),
(26, 'جورج اورول', 'نویسنده و روزنامه‌نگار انگلیسی، صاحب آثار مشهور \"1984\" و \"مزرعه حیوانات\"', 'https://www.georgeorwell.com', 'orwell.jpg', '1903-06-25', 'انگلیسی', 'male', 'جایزه ادبی نوبل افتخاری (1984)', '{\"twitter\": \"https://twitter.com/georgeorwell\"}'),
(27, 'گابریل گارسیا مارکز', 'نویسنده و روزنامه‌نگار کلمبیایی، صاحب اثر مشهور \"صد سال تنهایی\"', 'https://www.garciamarquez.com', 'garciamarquez.jpg', '1927-03-06', 'کلمبیایی', 'male', 'جایزه ادبی نوبل (1982)', '{\"twitter\": \"https://twitter.com/realGabo\"}'),
(28, 'ویلیام فاکنر', 'نویسنده آمریکایی، صاحب اثر مشهور \"خشم و هیاهو\"', 'https://www.williamfaulkner.com', 'faulkner.jpg', '1897-09-25', 'آمریکایی', 'male', 'جایزه ادبی نوبل (1949)', '{\"twitter\": \"https://twitter.com/faulknerquotes\"}'),
(29, 'مارک تواین', 'نویسنده و طنزپرداز آمریکایی، صاحب اثر مشهور \"ماجراهای هاکلبری فین\"', 'https://www.marktwain.com', 'twain.jpg', '1835-11-30', 'آمریکایی', 'male', 'جایزه ادبی نوبل افتخاری (1907)', '{\"twitter\": \"https://twitter.com/MarkTwain\"}'),
(30, 'آگاتا کریستی', 'نویسنده انگلیسی، خالق شخصیت‌های مشهور هرکول پوآرو و خانم مارپل', 'https://www.agathachristie.com', 'christie.jpg', '1890-09-15', 'انگلیسی', 'female', 'جایزه ادبی نوبل افتخاری (1971)', '{\"twitter\": \"https://twitter.com/agathachristie\"}');

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `book_id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `author_id` int(11) DEFAULT NULL,
  `isbn` varchar(13) DEFAULT NULL,
  `publisher_id` int(11) DEFAULT NULL,
  `publication_date` date DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `discount_price` decimal(10,2) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `stock` int(11) DEFAULT NULL,
  `num_sold` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`book_id`, `title`, `author_id`, `isbn`, `publisher_id`, `publication_date`, `price`, `discount_price`, `description`, `image`, `category_id`, `stock`, `num_sold`, `created_at`, `updated_at`) VALUES
(1, 'مدیر مدرسه', 1, '9786005802590', 12, '1958-01-01', 45000.00, NULL, 'رمان مشهور جلال آل احمد که به زندگی یک مدیر مدرسه در دوران پهلوی می‌پردازد.', 'modir_madreseh.jpg', 2, 100, 0, '2024-03-20 17:18:34', '2024-03-20 17:18:34'),
(2, 'جنایت و مکافات', 2, '9786005536498', 13, '1866-01-01', 75000.00, NULL, 'رمان معروف داستایوفسکی، درباره یک قاتل جوان که در پی توجیه جنایت خود است.', 'crime_and_punishment.jpg', 2, 80, 0, '2024-03-20 17:18:34', '2024-03-20 17:18:34'),
(3, 'پیامبر', 3, '9789643622459', 9, '1923-01-01', 65000.00, NULL, 'مجموعه‌ای از سخنرانی‌های شاعرانه و عرفانی خلیل جبران، نوشته شده به شکل مثنوی.', 'prophet.jpg', 3, 120, 0, '2024-03-20 17:18:34', '2024-03-20 17:18:34'),
(4, 'دیوان اشعار فروغ فرخزاد', 4, '9786003531932', 11, '1963-01-01', 35000.00, NULL, 'مجموعه کامل اشعار فروغ فرخزاد، شاعر پیشگام شعر نو فارسی.', 'forough_divan.jpg', 3, 150, 0, '2024-03-20 17:18:34', '2024-03-20 17:18:34'),
(5, 'آداب الصلوة', 6, '9786226850123', 8, '1981-01-01', 25000.00, NULL, 'کتاب پرفروش شهید بهشتی درباره آداب و احکام نماز.', 'adab_salat.jpg', 17, 90, 0, '2024-03-20 17:18:34', '2024-03-20 17:18:34'),
(6, 'انسان و سرنوشت', 7, '9789644772567', 7, '1963-01-01', 45000.00, NULL, 'کتابی فلسفی از شهید مطهری درباره انسان، آزادی و سرنوشت.', 'insan_sarnevesht.jpg', 15, 65, 0, '2024-03-20 17:18:34', '2024-03-20 17:18:34'),
(7, 'المیزان فی تفسیر القرآن', 8, '9789644860364', 14, '1972-01-01', 120000.00, NULL, 'تفسیر معروف و مفصل علامه طباطبایی بر قرآن کریم، در 20 جلد.', 'al_mizan.jpg', 17, 50, 0, '2024-03-20 17:21:26', '2024-03-20 17:21:26'),
(8, 'صحیفه نور', 9, '9786005147222', 1, '1985-01-01', 85000.00, NULL, 'مجموعه‌ای از رهنمودها، پیام‌ها و سخنرانی‌های امام خمینی (ره).', 'sahifeh_noor.jpg', 17, 75, 0, '2024-03-20 17:21:26', '2024-03-20 17:21:26'),
(9, 'الشواهد الربوبیه', 10, '9786005315303', 7, '1640-01-01', 95000.00, NULL, 'کتاب معروف ملاصدرا در عرفان و فلسفه اسلامی، شامل شرح مباحث توحید و معرفت خداوند.', 'shavahd_rabubiyah.jpg', 15, 40, 0, '2024-03-20 17:21:26', '2024-03-20 17:21:26'),
(10, 'شاهنامه', 11, '9786229990607', 16, '1010-01-01', 250000.00, NULL, 'حماسه ملی ایران، گردآوری شده توسط فردوسی در قرن چهارم هجری.', 'shahnameh.jpg', 1, 60, 0, '2024-03-20 17:21:26', '2024-03-20 17:21:26'),
(11, 'دیوان غزلیات حافظ', 12, '9786007996165', 4, '1389-01-01', 70000.00, NULL, 'مجموعه کامل غزلیات حافظ شیرازی، شاعر بزرگ قرن هشتم هجری.', 'hafez_ghazaliat.jpg', 3, 100, 0, '2024-03-20 17:21:26', '2024-03-20 17:21:26'),
(12, 'گلستان', 13, '9789645369970', 16, '1258-01-01', 55000.00, NULL, 'مجموعه داستان‌های اخلاقی و حکایات سعدی شیرازی.', 'golestan.jpg', 1, 85, 0, '2024-03-20 17:21:26', '2024-03-20 17:21:26'),
(13, 'مثنوی معنوی', 14, '9786005109185', 9, '1273-01-01', 110000.00, NULL, 'شاهکار عرفانی و حکمت‌آمیز مولانا جلال‌الدین بلخی.', 'masnavi.jpg', 15, 70, 0, '2024-03-20 17:21:26', '2024-03-20 17:21:26'),
(14, 'رباعیات خیام', 15, '9786003534988', 3, '1048-01-01', 35000.00, NULL, 'مجموعه رباعیات عمر خیام، شاعر، ریاضی‌دان و فیلسوف بزرگ ایرانی.', 'khayam_robaiyat.jpg', 3, 120, 0, '2024-03-20 17:21:26', '2024-03-20 17:21:26'),
(15, 'دست‌های آلوده', 1, '9786005802439', 12, '1965-01-01', 55000.00, NULL, 'رمان مشهور جلال آل احمد درباره زندگی طبقه متوسط در دوران پهلوی.', 'dast_haye_aloodeh.jpg', 2, 80, 0, '2024-03-20 17:21:48', '2024-03-20 17:21:48'),
(16, 'برادران کارامازوف', 2, '9786005536382', 13, '1880-01-01', 95000.00, NULL, 'شاهکار ادبی داستایوفسکی و یکی از بزرگترین رمان‌های جهان.', 'karamazov_brothers.jpg', 2, 70, 0, '2024-03-20 17:21:48', '2024-03-20 17:21:48'),
(17, 'زندگی پیامبر اسلام', 3, '9786007996110', 9, '1932-01-01', 60000.00, NULL, 'بیوگرافی جامع و زیبای پیامبر اسلام (ص) به قلم خلیل جبران.', 'prophet_muhammad.jpg', 17, 90, 0, '2024-03-20 17:21:48', '2024-03-20 17:21:48'),
(18, 'احتراز از غروب', 4, '9786226985247', 11, '1963-01-01', 30000.00, NULL, 'مجموعه اشعار فروغ فرخزاد شامل قصاید و غزلیات برجسته او.', 'ehteraz_ghoroob.jpg', 3, 110, 0, '2024-03-20 17:21:48', '2024-03-20 17:21:48'),
(19, 'قصیده‌های شاملو', 5, '9786005361240', 4, '1979-01-01', 45000.00, NULL, 'گزیده‌ای از قصیده‌های مشهور احمد شاملو، شاعر انقلابی و نوآور.', 'shamlou_ghasaideh.jpg', 3, 65, 0, '2024-03-20 17:21:48', '2024-03-20 17:21:48'),
(20, 'انقلاب اسلامی ایران', 6, '9789644778718', 8, '1985-01-01', 75000.00, NULL, 'کتاب شهید بهشتی در تبیین مبانی و اهداف انقلاب اسلامی ایران.', 'enghelab_islami.jpg', 18, 50, 0, '2024-03-20 17:21:48', '2024-03-20 17:21:48'),
(22, '1984', 26, '9786005536481', 10, '1949-01-01', 65000.00, NULL, 'رمان دیستوپیایی و انتقادی مشهور جورج اورول درباره جامعه‌ای تمامیت‌خواه.', '1984.jpg', 2, 95, 0, '2024-03-20 17:24:01', '2024-03-20 17:24:01'),
(23, 'صد سال تنهایی', 27, '9789647719459', 15, '1967-01-01', 85000.00, NULL, 'شاهکار ادبی گابریل گارسیا مارکز و از بزرگترین رمان‌های قرن بیستم.', 'cien_anos_soledad.jpg', 2, 75, 0, '2024-03-20 17:24:01', '2024-03-20 17:24:01'),
(24, 'خشم و هیاهو', 28, '9786005536405', 13, '1929-01-01', 70000.00, NULL, 'رمان مدرنیستی و پیچیده ویلیام فاکنر، از آثار کلاسیک ادبیات آمریکا.', 'sound_and_fury.jpg', 2, 60, 0, '2024-03-20 17:24:01', '2024-03-20 17:24:01'),
(25, 'ماجراهای هاکلبری فین', 29, '9786007352685', 10, '1884-01-01', 55000.00, NULL, 'رمان معروف مارک تواین با قهرمان کودک و نوجوان محبوب هاکلبری فین.', 'huckleberry_finn.jpg', 22, 110, 0, '2024-03-20 17:24:01', '2024-03-20 17:24:01'),
(26, 'ریشه‌های خشونت', 19, '9789643622725', 15, '1887-01-01', 40000.00, NULL, 'کتاب فلسفی نیچه در نقد ارزش‌های اخلاقی سنتی و بررسی خشونت.', 'roots_of_violence.jpg', 15, 80, 0, '2024-03-20 17:24:01', '2024-03-20 17:24:01'),
(27, 'پیرمرد و دریا', 20, '9786226850031', 5, '1951-01-01', 30000.00, NULL, 'رمان کوتاه مینیمالیستی همینگوی درباره یک ماهیگیر پیر و مبارزه‌اش با یک ماهی بزرگ.', 'old_man_and_sea.jpg', 2, 120, 0, '2024-03-20 17:24:01', '2024-03-20 17:24:01'),
(28, 'سووشون', 21, '9786007305121', 3, '1969-01-01', 45000.00, NULL, 'رمان مشهور سیمین دانشور درباره زندگی یک زن ایرانی در دوران پهلوی.', 'savushun.jpg', 2, 90, 0, '2024-03-20 17:24:01', '2024-03-20 17:24:01'),
(29, 'داستان‌های کوتاه', 22, '9789645367730', 12, '1930-01-01', 55000.00, NULL, 'مجموعه‌ای از داستان‌های کوتاه و شاهکارهای صادق هدایت.', 'hedayat_short_stories.jpg', 4, 70, 0, '2024-03-20 17:24:01', '2024-03-20 17:24:01'),
(30, 'ارغنون', 23, '9786005361332', 4, '1956-01-01', 65000.00, NULL, 'مجموعه شعر مشهور مهدی اخوان ثالث، از پیشگامان شعر نو فارسی.', 'arghanoon.jpg', 3, 85, 0, '2024-03-20 17:24:01', '2024-03-20 17:24:01'),
(31, 'افسانه', 24, '9786007654611', 16, '1925-01-01', 35000.00, NULL, 'مجموعه اشعار نیما یوشیج، پدر شعر نوین فارسی.', 'afsaneh.jpg', 3, 100, 0, '2024-03-20 17:24:01', '2024-03-20 17:24:01'),
(32, 'خاک و خاطره', 18, '9789647725382', 9, '1954-01-01', 75000.00, NULL, 'مجموعه داستان‌های کوتاه آلبر کامو، نویسنده برنده جایزه نوبل ادبی.', 'exile_and_kingdom.jpg', 4, 65, 0, '2024-03-20 17:24:01', '2024-03-20 17:24:01'),
(33, 'نامه‌ها', 17, '9786005800633', 14, '1940-01-01', 90000.00, NULL, 'مجموعه نامه‌های ژان-پل سارتر، فیلسوف و نویسنده اگزیستانسیالیست فرانسوی.', 'lettres.jpg', 14, 55, 0, '2024-03-20 17:24:01', '2024-03-20 17:24:01'),
(34, 'همسر آینده‌ای', 30, '9786007654352', 9, '1939-01-01', 50000.00, NULL, 'مجموعه داستان‌های کوتاه جنایی آگاتا کریستی، خالق شرلوک هولمز زنان.', 'future_husband.jpg', 9, 105, 0, '2024-03-20 17:24:01', '2024-03-20 17:24:01'),
(35, 'هری پاتر و سنگ جادو', 16, '9786005536337', 10, '1997-01-01', 120000.00, NULL, 'کتاب اول از مجموعه پرفروش هری پاتر اثر ژ.‌ک. رالینگ.', 'harry_potter_1.jpg', 22, 80, 0, '2024-03-20 17:24:01', '2024-03-20 17:24:01'),
(36, 'آنا کارنینا', 19, '9786005536573', 13, '1878-01-01', 110000.00, NULL, 'رمان کلاسیک لئو تولستوی درباره یک زن متاهل و عشق ممنوعه‌اش.', 'anna_karenina.jpg', 2, 65, 0, '2024-03-20 17:26:47', '2024-03-20 17:26:47'),
(37, 'جنگ و صلح', 19, '9786007996189', 13, '1869-01-01', 180000.00, NULL, 'شاهکار حماسی لئو تولستوی درباره جنگ ناپلئونی و زندگی اشرافیت روسی.', 'war_and_peace.jpg', 2, 50, 0, '2024-03-20 17:26:47', '2024-03-20 17:26:47'),
(38, 'قلعه حیوانات', 29, '9786226985131', 4, '1945-01-01', 45000.00, NULL, 'رمان تمثیلی جورج اورول در نقد تمامیت‌خواهی و دیکتاتوری.', 'animal_farm.jpg', 2, 95, 0, '2024-03-20 17:26:47', '2024-03-20 17:26:47'),
(39, 'گتسبی بزرگ', 20, '9789645367921', 5, '1925-01-01', 60000.00, NULL, 'رمان کلاسیک اف. اسکات فیتزجرالد درباره زندگی ثروتمندان در دهه 1920 آمریکا.', 'great_gatsby.jpg', 2, 75, 0, '2024-03-20 17:26:47', '2024-03-20 17:26:47'),
(40, 'خواهران خوب', 15, '9786226985155', 15, '1868-01-01', 35000.00, NULL, 'رمان درام خانوادگی توسط نویسنده بزرگ روس، ایوان تورگنیف.', 'good_sisters.jpg', 2, 80, 0, '2024-03-20 17:26:47', '2024-03-20 17:26:47'),
(41, 'مادام بوواری', 16, '9786007305213', 10, '1856-01-01', 70000.00, NULL, 'رمان رئالیستی گوستاو فلوبر درباره زندگی یک زن طبقه متوسط در فرانسه.', 'madame_bovary.jpg', 2, 60, 0, '2024-03-20 17:26:47', '2024-03-20 17:26:47'),
(42, 'جین ایر', 17, '9786226850192', 9, '1847-01-01', 55000.00, NULL, 'رمان کلاسیک شارلوت برونته درباره یک دختر یتیم در انگلستان قرن 19.', 'jane_eyre.jpg', 2, 85, 0, '2024-03-20 17:26:47', '2024-03-20 17:26:47'),
(43, 'مرگ در ونیز', 18, '9789647725511', 10, '1912-01-01', 40000.00, NULL, 'داستان کوتاه مشهور توماس مان درباره یک نویسنده و عشق ناکامش.', 'death_in_venice.jpg', 4, 70, 0, '2024-03-20 17:26:47', '2024-03-20 17:26:47'),
(44, 'جنگل چهلستون', 1, '9786005802576', 12, '1964-01-01', 50000.00, NULL, 'مجموعه داستان‌های کوتاه تلخ و اجتماعی جلال آل احمد.', 'chehlesotoon_jungle.jpg', 4, 90, 0, '2024-03-20 17:26:47', '2024-03-20 17:26:47'),
(45, 'مسافر', 3, '9786007996127', 9, '1926-01-01', 30000.00, NULL, 'رمان فلسفی و عرفانی خلیل جبران درباره سفر معنوی یک انسان.', 'traveler.jpg', 2, 110, 0, '2024-03-20 17:26:47', '2024-03-20 17:26:47'),
(46, 'بازگشت به خویشتن', 5, '9786005361257', 4, '1951-01-01', 60000.00, NULL, 'مجموعه اشعار احمد شاملو با مضامین اجتماعی و انتقادی.', 'bazgasht_khishtan.jpg', 3, 75, 0, '2024-03-20 17:26:47', '2024-03-20 17:26:47'),
(47, 'نقد نظام سرمایه‌داری', 9, '9786005147215', 1, '1979-01-01', 85000.00, NULL, 'کتاب امام خمینی (ره) در نقد و بررسی نظام سرمایه‌داری.', 'neghi_sarmayedari.jpg', 15, 60, 0, '2024-03-20 17:26:47', '2024-03-20 17:26:47'),
(48, 'مبانی حکمت متعالیه', 10, '9786005315297', 7, '1640-01-01', 120000.00, NULL, 'شرح و تبیین فلسفه حکمت متعالیه از دیدگاه ملاصدرا.', 'hikmat_motaaliyeh.jpg', 15, 45, 0, '2024-03-20 17:26:47', '2024-03-20 17:26:47'),
(49, 'بوستان سعدی', 13, '9786226985124', 16, '1257-01-01', 40000.00, NULL, 'مجموعه شعر و حکایات اخلاقی سعدی شیرازی.', 'boustan.jpg', 3, 100, 0, '2024-03-20 17:26:47', '2024-03-20 17:26:47'),
(50, 'کلیله و دمنه', 15, '9786007654345', 16, '1144-01-01', 25000.00, NULL, 'کتاب حکایات و داستان‌های اخلاقی ترجمه شده از سانسکریت.', 'kalileh_va_damneh.jpg', 1, 130, 0, '2024-03-20 17:26:47', '2024-03-20 17:26:47'),
(51, 'اتوبیوگرافی', 13, '9786226850178', 11, '1295-01-01', 65000.00, NULL, 'خاطرات و زندگی‌نامه سعدی شیرازی، به روایت خودش.', 'saadi_autobiography.jpg', 14, 55, 0, '2024-03-20 17:26:47', '2024-03-20 17:26:47'),
(52, 'دفتر غزل', 12, '9789643627451', 16, '1389-01-01', 50000.00, NULL, 'انتخابی از غزلیات حافظ شیرازی، شاعر بزرگ ایرانی.', 'daftar_ghazal.jpg', 3, 90, 0, '2024-03-20 17:26:47', '2024-03-20 17:26:47'),
(53, 'اوستا', 1, '9786005802569', 12, '1958-01-01', 70000.00, NULL, 'شاهکار حماسی جلال آل احمد درباره اسطوره‌های ایرانی باستان.', 'avesta.jpg', 6, 65, 0, '2024-03-20 17:26:47', '2024-03-20 17:26:47'),
(54, 'سرگذشت احمد کالن', 1, '9786005802583', 12, '1961-01-01', 45000.00, NULL, 'رمان اجتماعی جلال آل احمد درباره زندگی یک خانواده طبقه متوسط.', 'sargozasht_kalaan.jpg', 2, 80, 0, '2024-03-20 17:26:47', '2024-03-20 17:26:47');

-- --------------------------------------------------------

--
-- Table structure for table `carts`
--

CREATE TABLE `carts` (
  `cart_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `session_id` varchar(255) DEFAULT NULL,
  `book_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `category_id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `parent_id` int(11) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`category_id`, `name`, `parent_id`, `description`, `image`) VALUES
(1, 'ادبیات', NULL, 'کتاب‌های ادبی شامل رمان، شعر، داستان کوتاه و غیره', 'literature.jpg'),
(2, 'رمان', NULL, 'انواع رمان‌های داستانی بلند', 'novel.jpg'),
(3, 'شعر', NULL, 'انواع اشعار و شاهکارهای شعری', 'poetry.jpg'),
(4, 'داستان کوتاه', NULL, 'داستان‌های کوتاه ادبی', 'short-stories.jpg'),
(5, 'علمی تخیلی', NULL, 'رمان‌های علمی تخیلی، آینده‌نگر و فضایی', 'sci-fi.jpg'),
(6, 'فانتزی', NULL, 'داستان‌های فانتزی، اسطوره‌ای و جادویی', 'fantasy.jpg'),
(7, 'عاشقانه', NULL, 'رمان‌های عاشقانه و داستان‌های عشق', 'romance.jpg'),
(8, 'تاریخی', NULL, 'رمان‌های مبتنی بر واقعیت‌های تاریخی', 'historical.jpg'),
(9, 'جنایی', NULL, 'رمان‌های پلیسی، معمایی و جنایی', 'crime.jpg'),
(10, 'ترسناک', NULL, 'داستان‌های ترسناک، وحشت و هیجان‌انگیز', 'horror.jpg'),
(11, 'طنز', NULL, 'کتاب‌های طنز، شوخی و فکاهی', 'humor.jpg'),
(12, 'غیرداستانی', NULL, 'کتاب‌های غیرداستانی شامل زندگی‌نامه، خاطرات و غیره', 'non-fiction.jpg'),
(13, 'زندگی‌نامه', NULL, 'زندگی‌نامه‌های شخصیت‌ها و افراد مشهور', 'biography.jpg'),
(14, 'خاطرات', NULL, 'خاطرات و دست‌نوشته‌های شخصی', 'memoir.jpg'),
(15, 'فلسفه', NULL, 'کتاب‌های فلسفی و تفکرات انسانی', 'philosophy.jpg'),
(16, 'روانشناسی', NULL, 'کتاب‌های مربوط به روانشناسی و رفتار انسانی', 'psychology.jpg'),
(17, 'مذهبی', NULL, 'کتاب‌های مذهبی و معنوی', 'religion.jpg'),
(18, 'تاریخ', NULL, 'کتاب‌های تاریخی و زندگی‌نامه‌های تاریخی', 'history.jpg'),
(19, 'علمی', NULL, 'کتاب‌های علمی در زمینه‌های مختلف', 'science.jpg'),
(20, 'سفر', NULL, 'کتاب‌های مربوط به سفر، گردشگری و راهنماهای سفر', 'travel.jpg'),
(21, 'هنر', NULL, 'کتاب‌های مرتبط با هنرهای مختلف', 'art.jpg'),
(22, 'کودک و نوجوان', NULL, 'کتاب‌های مناسب برای کودکان و نوجوانان', 'children.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `comment_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `post_id` int(11) DEFAULT NULL,
  `content` text DEFAULT NULL,
  `parent_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cookies`
--

CREATE TABLE `cookies` (
  `cookie_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `value` varchar(255) DEFAULT NULL,
  `expiry_date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `total_price` decimal(10,2) DEFAULT NULL,
  `order_date` date DEFAULT NULL,
  `shipping_address` varchar(255) DEFAULT NULL,
  `payment_method` varchar(255) DEFAULT NULL,
  `status` enum('pending','processing','shipped','delivered','canceled') DEFAULT NULL,
  `tracking_number` varchar(255) DEFAULT NULL,
  `payment_id` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_details`
--

CREATE TABLE `order_details` (
  `order_detail_id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `book_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `discount_price` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payment_methods`
--

CREATE TABLE `payment_methods` (
  `payment_method_id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `post_id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `author` varchar(255) DEFAULT NULL,
  `content` text DEFAULT NULL,
  `publication_date` date DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `featured_image` varchar(255) DEFAULT NULL,
  `num_views` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `post_categories`
--

CREATE TABLE `post_categories` (
  `category_id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `parent_id` int(11) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `post_tags`
--

CREATE TABLE `post_tags` (
  `post_tag_id` int(11) NOT NULL,
  `post_id` int(11) DEFAULT NULL,
  `tag_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `publishers`
--

CREATE TABLE `publishers` (
  `publisher_id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `founded_date` date DEFAULT NULL,
  `specialization` varchar(255) DEFAULT NULL,
  `contact_info` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`contact_info`))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `publishers`
--

INSERT INTO `publishers` (`publisher_id`, `name`, `address`, `website`, `logo`, `founded_date`, `specialization`, `contact_info`) VALUES
(1, 'انتشارات انقلاب اسلامی', 'تهران، خیابان انقلاب، خیابان ۱۲ فروردین', 'https://www.enghelaab.ir', 'enghelaab.png', '1979-02-11', 'کتاب‌های مرتبط با انقلاب اسلامی و مبانی اسلامی', '{\"phone\": \"+98 21 66490612\", \"email\": \"info@enghelaab.ir\"}'),
(2, 'نشر مون', 'تهران، خیابان انقلاب، نرسیده به پل چوبی', 'https://www.moon.ir', 'moon.jpg', '1982-06-21', 'کتاب‌های آموزشی، کمک‌درسی و رفرنس', '{\"phone\": \"+98 21 66960201\", \"email\": \"info@moon.ir\"}'),
(3, 'نشر ملیکان', 'تهران، خیابان انقلاب، خیابان شهید موسوی', 'https://www.mellicanbook.ir', 'mellican.png', '1991-03-15', 'کتاب‌های علمی، فرهنگی و آموزشی', '{\"phone\": \"+98 21 66490723\", \"email\": \"info@mellicanbook.ir\"}'),
(4, 'نشر ققنوس', 'تهران، خیابان انقلاب، روبروی دانشگاه تهران', 'https://www.qoqnoos.ir', 'qoqnoos.jpg', '1988-09-01', 'کتاب‌های ادبی، داستانی و شعر معاصر', '{\"phone\": \"+98 21 66415587\", \"email\": \"info@qoqnoos.ir\"}'),
(5, 'انتشارات ترجمان', 'تهران، میدان انقلاب، خیابان کارگر شمالی', 'https://www.tarjoman.ir', 'tarjoman.png', '1978-04-03', 'کتاب‌های ترجمه شده در زمینه‌های مختلف', '{\"phone\": \"+98 21 66719080\", \"email\": \"info@tarjoman.ir\"}'),
(6, 'انتشارات دنیای اقتصاد', 'تهران، خیابان فردوسی، خیابان شهید گمنام', 'https://www.donya-e-eqtesad.com', 'donya_eqtesad.jpg', '1992-11-12', 'کتاب‌های تخصصی اقتصاد، مدیریت و بازرگانی', '{\"phone\": \"+98 21 88912159\", \"email\": \"info@donya-e-eqtesad.com\"}'),
(7, 'انتشارات صدرا', 'تهران، خیابان انقلاب، خیابان شهید مطهری', 'https://www.sadrapub.ir', 'sadra.jpg', '1978-06-12', 'آثار شهید مطهری، فلسفه و عرفان اسلامی', '{\"phone\": \"+98 21 66976120\", \"email\": \"info@sadrapub.ir\"}'),
(8, 'انتشارات اسراء', 'قم، خیابان آیت‌الله بروجردی', 'https://www.esraapub.com', 'esraa.png', '1985-09-27', 'آثار آیت‌الله بهشتی و کتب اسلامی', '{\"phone\": \"+98 25 32800915\", \"email\": \"info@esraapub.com\"}'),
(9, 'انتشارات نیلوفر', 'تهران، خیابان انقلاب، خیابان فلسطین شمالی', 'https://www.nilouferpub.com', 'niloufer.jpg', '1992-03-08', 'ادبیات داستانی، شعر معاصر و ترجمه آثار جهانی', '{\"phone\": \"+98 21 66971061\", \"email\": \"info@nilouferpub.com\"}'),
(10, 'انتشارات گوتنبرگ', 'تهران، خیابان انقلاب، نرسیده به میدان فردوسی', 'https://www.gutenbergpub.ir', 'gutenberg.png', '2000-11-22', 'ترجمه آثار کلاسیک جهانی و ادبیات روسی', '{\"phone\": \"+98 21 66411792\", \"email\": \"info@gutenbergpub.ir\"}'),
(11, 'انتشارات فرزان روز', 'تهران، خیابان انقلاب، خیابان شهید مفتح', 'https://www.farzanrooz.ir', 'farzanrooz.jpg', '1989-04-18', 'آثار فروغ فرخزاد، شعر و ادبیات معاصر فارسی', '{\"phone\": \"+98 21 66493657\", \"email\": \"info@farzanrooz.ir\"}'),
(12, 'انتشارات آگاه', 'تهران، خیابان انقلاب، میدان فردوسی', 'https://www.agahpub.com', 'agah.png', '1980-07-29', 'آثار جلال آل احمد، داستان‌های کوتاه و رمان', '{\"phone\": \"+98 21 66492314\", \"email\": \"info@agahpub.com\"}'),
(13, 'انتشارات روزنه', 'تهران، خیابان انقلاب، نرسیده به میدان فردوسی', 'https://www.rozanehpub.com', 'rozaneh.jpg', '1995-10-03', 'ترجمه آثار داستایوفسکی و نویسندگان روس', '{\"phone\": \"+98 21 66977420\", \"email\": \"info@rozanehpub.com\"}'),
(14, 'انتشارات نگاه', 'تهران، میدان انقلاب، خیابان کارگر جنوبی', 'https://www.negahpub.com', 'negah.png', '1991-02-19', 'آثار فلسفی، عرفانی و کتب تاریخی', '{\"phone\": \"+98 21 66719103\", \"email\": \"info@negahpub.com\"}'),
(15, 'انتشارات هرمس', 'تهران، خیابان انقلاب، خیابان دانشگاه', 'https://www.hermespub.ir', 'hermes.jpg', '1987-11-07', 'ترجمه آثار کلاسیک جهانی و فلسفه غرب', '{\"phone\": \"+98 21 66490886\", \"email\": \"info@hermespub.ir\"}'),
(16, 'انتشارات سخن', 'تهران، خیابان انقلاب، خیابان فخر رازی', 'https://www.sokhanpub.com', 'sokhan.png', '1994-06-14', 'ادبیات کلاسیک فارسی، شعر و نقد ادبی', '{\"phone\": \"+98 21 66972497\", \"email\": \"info@sokhanpub.com\"}');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `review_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `book_id` int(11) DEFAULT NULL,
  `rating` int(11) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `content` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `setting_id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `value` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tags`
--

CREATE TABLE `tags` (
  `tag_id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `first_name` varchar(255) DEFAULT NULL,
  `last_name` varchar(255) DEFAULT NULL,
  `role` enum('user','admin','moderator') DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `visits`
--

CREATE TABLE `visits` (
  `visit_id` int(11) NOT NULL,
  `ip_address` varchar(255) DEFAULT NULL,
  `page_url` varchar(255) DEFAULT NULL,
  `browser` varchar(255) DEFAULT NULL,
  `operating_system` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `wishlists`
--

CREATE TABLE `wishlists` (
  `wishlist_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `book_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `addresses`
--
ALTER TABLE `addresses`
  ADD PRIMARY KEY (`address_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `authors`
--
ALTER TABLE `authors`
  ADD PRIMARY KEY (`author_id`);

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`book_id`),
  ADD UNIQUE KEY `isbn` (`isbn`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`cart_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `book_id` (`book_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`),
  ADD KEY `parent_id` (`parent_id`);

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`comment_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `post_id` (`post_id`),
  ADD KEY `parent_id` (`parent_id`);

--
-- Indexes for table `cookies`
--
ALTER TABLE `cookies`
  ADD PRIMARY KEY (`cookie_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_details`
--
ALTER TABLE `order_details`
  ADD PRIMARY KEY (`order_detail_id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `book_id` (`book_id`);

--
-- Indexes for table `payment_methods`
--
ALTER TABLE `payment_methods`
  ADD PRIMARY KEY (`payment_method_id`);

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`post_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `post_categories`
--
ALTER TABLE `post_categories`
  ADD PRIMARY KEY (`category_id`),
  ADD KEY `parent_id` (`parent_id`);

--
-- Indexes for table `post_tags`
--
ALTER TABLE `post_tags`
  ADD PRIMARY KEY (`post_tag_id`),
  ADD KEY `post_id` (`post_id`),
  ADD KEY `tag_id` (`tag_id`);

--
-- Indexes for table `publishers`
--
ALTER TABLE `publishers`
  ADD PRIMARY KEY (`publisher_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`review_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `book_id` (`book_id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`setting_id`);

--
-- Indexes for table `tags`
--
ALTER TABLE `tags`
  ADD PRIMARY KEY (`tag_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `visits`
--
ALTER TABLE `visits`
  ADD PRIMARY KEY (`visit_id`);

--
-- Indexes for table `wishlists`
--
ALTER TABLE `wishlists`
  ADD PRIMARY KEY (`wishlist_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `book_id` (`book_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `addresses`
--
ALTER TABLE `addresses`
  MODIFY `address_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `authors`
--
ALTER TABLE `authors`
  MODIFY `author_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `book_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- AUTO_INCREMENT for table `carts`
--
ALTER TABLE `carts`
  MODIFY `cart_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `comment_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cookies`
--
ALTER TABLE `cookies`
  MODIFY `cookie_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_details`
--
ALTER TABLE `order_details`
  MODIFY `order_detail_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payment_methods`
--
ALTER TABLE `payment_methods`
  MODIFY `payment_method_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `post_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `post_categories`
--
ALTER TABLE `post_categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `post_tags`
--
ALTER TABLE `post_tags`
  MODIFY `post_tag_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `publishers`
--
ALTER TABLE `publishers`
  MODIFY `publisher_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `review_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `setting_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tags`
--
ALTER TABLE `tags`
  MODIFY `tag_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `visits`
--
ALTER TABLE `visits`
  MODIFY `visit_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `wishlists`
--
ALTER TABLE `wishlists`
  MODIFY `wishlist_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `addresses`
--
ALTER TABLE `addresses`
  ADD CONSTRAINT `addresses_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `books`
--
ALTER TABLE `books`
  ADD CONSTRAINT `books_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`);

--
-- Constraints for table `carts`
--
ALTER TABLE `carts`
  ADD CONSTRAINT `carts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `carts_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `books` (`book_id`);

--
-- Constraints for table `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `categories_ibfk_1` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`category_id`);

--
-- Constraints for table `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `comments_ibfk_2` FOREIGN KEY (`post_id`) REFERENCES `posts` (`post_id`),
  ADD CONSTRAINT `comments_ibfk_3` FOREIGN KEY (`parent_id`) REFERENCES `comments` (`comment_id`);

--
-- Constraints for table `cookies`
--
ALTER TABLE `cookies`
  ADD CONSTRAINT `cookies_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `order_details`
--
ALTER TABLE `order_details`
  ADD CONSTRAINT `order_details_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`),
  ADD CONSTRAINT `order_details_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `books` (`book_id`);

--
-- Constraints for table `posts`
--
ALTER TABLE `posts`
  ADD CONSTRAINT `posts_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `post_categories` (`category_id`);

--
-- Constraints for table `post_categories`
--
ALTER TABLE `post_categories`
  ADD CONSTRAINT `post_categories_ibfk_1` FOREIGN KEY (`parent_id`) REFERENCES `post_categories` (`category_id`);

--
-- Constraints for table `post_tags`
--
ALTER TABLE `post_tags`
  ADD CONSTRAINT `post_tags_ibfk_1` FOREIGN KEY (`post_id`) REFERENCES `posts` (`post_id`),
  ADD CONSTRAINT `post_tags_ibfk_2` FOREIGN KEY (`tag_id`) REFERENCES `tags` (`tag_id`);

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `books` (`book_id`);

--
-- Constraints for table `wishlists`
--
ALTER TABLE `wishlists`
  ADD CONSTRAINT `wishlists_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `wishlists_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `books` (`book_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
