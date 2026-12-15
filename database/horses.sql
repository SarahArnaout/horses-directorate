-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Dec 15, 2026 at 09:06 AM
-- Server version: 12.3.4-MariaDB-log
-- PHP Version: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `u134026298_horses`
--

-- --------------------------------------------------------

--
-- Table structure for table `approval_requests`
--

CREATE TABLE `approval_requests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `audit_log_id` bigint(20) UNSIGNED NOT NULL,
  `action_code` varchar(80) NOT NULL,
  `entity_type` varchar(100) NOT NULL,
  `entity_id` bigint(20) UNSIGNED DEFAULT NULL,
  `horse_id` bigint(20) UNSIGNED DEFAULT NULL,
  `requested_by` bigint(20) UNSIGNED DEFAULT NULL,
  `department_code` varchar(50) DEFAULT NULL,
  `old_values` longtext DEFAULT NULL,
  `new_values` longtext DEFAULT NULL,
  `status` enum('PENDING','APPROVED','REJECTED') NOT NULL DEFAULT 'PENDING',
  `admin_note` text DEFAULT NULL,
  `reviewed_by` bigint(20) UNSIGNED DEFAULT NULL,
  `requested_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `reviewed_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `approval_requests`
--

INSERT INTO `approval_requests` (`id`, `audit_log_id`, `action_code`, `entity_type`, `entity_id`, `horse_id`, `requested_by`, `department_code`, `old_values`, `new_values`, `status`, `admin_note`, `reviewed_by`, `requested_at`, `reviewed_at`) VALUES
(1, 51, 'CREATE_WAITING_SAMPLE', 'HORSE', 89, 89, 2, 'REGISTRATION_DEPARTMENT', NULL, '{\"arabic_name\":\"خيل\",\"english_name\":\"Khyl\",\"registration_status\":\"WAITING_SAMPLE\",\"father_reference_type\":\"TATTOO\",\"mother_reference_type\":\"SAMPLE\"}', 'APPROVED', NULL, 6, '2026-09-29 12:15:29', '2026-09-29 12:25:46'),
(2, 52, 'COMPLETE_SAMPLE_REGISTRATION', 'HORSE', 89, 89, 1, 'SAMPLES_DEPARTMENT', NULL, '{\"sample_number\":\"12345\",\"parcel_number\":\"12\",\"english_name\":\"Khyl\",\"horse_type\":\"A\",\"father_horse_id\":7,\"mother_horse_id\":87,\"inherited_owner_id\":28,\"inherited_halter_id\":12,\"inherited_breeder_id\":8,\"registration_status\":\"SAMPLE_REGISTERED\"}', 'APPROVED', NULL, 6, '2026-09-29 12:26:25', '2026-10-01 06:32:48'),
(3, 61, 'APPROVE_PEDIGREE_BOOK_RANGE', 'PEDIGREE_BOOK', NULL, NULL, 5, 'PEDIGREE_DEPARTMENT', NULL, '{\"book_version\":\"الإصدار الرابع والعشرون - ٢٠٢٦\",\"tattoo_from\":1000,\"tattoo_to\":1100,\"horses_in_range\":12,\"newly_approved\":11,\"approved_total\":12}', 'APPROVED', NULL, 6, '2026-09-30 10:05:50', '2026-10-01 06:32:53'),
(4, 62, 'HORSE_NAME_CHANGE', 'HORSE', 85, 85, 5, 'PEDIGREE_DEPARTMENT', '{\"arabic_name\":\"مها\",\"english_name\":\"mahaa\",\"governorate_id\":1}', '{\"arabic_name\":\"ريم\",\"english_name\":\"Reem\",\"governorate_id\":1,\"request_date\":\"2026-09-30\",\"receipt_number\":\"100\",\"official_book_number\":\"1\",\"notes\":\"عينة مطابقة\"}', 'APPROVED', NULL, 6, '2026-09-30 20:16:02', '2026-10-01 06:32:52'),
(5, 63, 'UPDATE_LAB_RESULT', 'SAMPLE', 85, 85, 1, 'SAMPLES_DEPARTMENT', '{\"lab_number\":\"2000\",\"laboratory_result\":\"UNDER_TEST\",\"notes\":null,\"lab_result_pdf\":null}', '{\"lab_number\":\"2000\",\"laboratory_result\":\"BOTH_PARENTS_MATCH\",\"notes\":\"\",\"lab_result_pdf\":null}', 'APPROVED', NULL, 6, '2026-09-30 20:54:48', '2026-10-01 06:32:50'),
(6, 64, 'UPDATE_LAB_RESULT', 'SAMPLE', 85, 85, 1, 'SAMPLES_DEPARTMENT', '{\"lab_number\":\"2000\",\"laboratory_result\":\"BOTH_PARENTS_MATCH\",\"notes\":null,\"lab_result_pdf\":null}', '{\"lab_number\":\"2000\",\"laboratory_result\":\"BOTH_PARENTS_MATCH\",\"notes\":\"\",\"lab_result_pdf\":null}', 'APPROVED', NULL, 6, '2026-09-30 20:54:59', '2026-10-01 06:32:50'),
(7, 65, 'APPROVE_PEDIGREE_BOOK_RANGE', 'PEDIGREE_BOOK', NULL, NULL, 5, 'PEDIGREE_DEPARTMENT', NULL, '{\"book_version\":\"الإصدار الرابع والعشرون - ٢٠٢٦\",\"tattoo_from\":1100,\"tattoo_to\":2000,\"horses_in_range\":1,\"newly_approved\":1,\"approved_total\":1}', 'APPROVED', NULL, 6, '2026-10-25 08:44:44', '2026-11-02 10:13:51'),
(8, 66, 'CREATE_LAB_RESEND_BATCH', 'LAB_RESEND_BATCH', 8, NULL, 6, 'ADMIN', NULL, '{\"batch_code\":\"LAB-20261214-000008\",\"lab_name\":\"\",\"replacement_ids\":[2,1],\"count\":2}', 'APPROVED', NULL, 6, '2026-12-14 11:22:39', '2026-12-14 11:22:39'),
(9, 67, 'CREATE_WAITING_SAMPLE', 'HORSE', 90, 90, 2, 'REGISTRATION_DEPARTMENT', NULL, '{\"arabic_name\":\"قمر\",\"english_name\":\"Qmr\",\"registration_status\":\"WAITING_SAMPLE\",\"father_reference_type\":\"TATTOO\",\"mother_reference_type\":\"TATTOO\"}', 'PENDING', NULL, NULL, '2026-12-14 12:33:37', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `articles`
--

CREATE TABLE `articles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `type` enum('NEWS','ARTICLE') NOT NULL DEFAULT 'NEWS',
  `main_title` varchar(220) NOT NULL,
  `subtitle` varchar(300) DEFAULT NULL,
  `slug` varchar(240) NOT NULL,
  `content` longtext NOT NULL,
  `image_url` varchar(500) DEFAULT NULL,
  `meta_title` varchar(220) DEFAULT NULL,
  `meta_description` varchar(320) DEFAULT NULL,
  `status` enum('DRAFT','PUBLISHED') NOT NULL DEFAULT 'DRAFT',
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `published_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `articles`
--

INSERT INTO `articles` (`id`, `type`, `main_title`, `subtitle`, `slug`, `content`, `image_url`, `meta_title`, `meta_description`, `status`, `created_by`, `updated_by`, `published_at`, `created_at`, `updated_at`) VALUES
(1, 'NEWS', 'صحفي ختام رائع ومميز لمهرجان الأمير سلطان العالمي2026م', 'ختام مهرجان الأمير سلطان', 'shfy-khtam-raya-wmmyz-lmhrjan-alamyr-sltan-alaalmy2026m', 'أسدل الستار عن منافسات مهرجان الأمير سلطان العالمي للجواد العربي\" تايتل \"شو\" بحضور صاحب السمو الملكي الأمير خالد بن سلطان بن عبد العزيز وتحت إشراف مركز الملك عبد العزيز للخيل العربية الأصيلة، بعد أيام مليئة بالمنافسة والإبداع، التي جسدت جمال الخيل العربية الأصيلة ومكانتها العالمية، بمشاركة 359 رأس من نخبة الجياد من مختلف الدول.\r\n\r\n\r\nوجاءت النتائج على النحو الآتي: حققت ذهب المهرات عمر السنة المهرة \"ايه العرب\" لمربط العرب ، ونالت الفضة المهرة \"سلطانه العرب\" لمربط العرب ، و البرونز المهرة \"لولو\" عامر ال زايد لمربط عامر ، وفي بطولة الأمهار عمر سنه نال الذهب المهر \"وطن الطريبيل\" لمربط العرب ، وحقق الفضة المهر \"نادر\" عذبه\" لصاحب السمو الملكي الأمير عبد العزيز بن احمد ال سعود ، والبرونز للمهر \"وسام ال زايد\" لسعد ا…\r\n\r\nأسدل الستار عن منافسات مهرجان الأمير سلطان العالمي للجواد العربي\" تايتل \"شو\" بحضور صاحب السمو الملكي الأمير خالد بن سلطان بن عبد العزيز وتحت إشراف مركز الملك عبد العزيز للخيل العربية الأصيلة، بعد أيام مليئة بالمنافسة والإبداع، التي جسدت جمال الخيل العربية الأصيلة ومكانتها العالمية، بمشاركة 359 رأس من نخبة الجياد من مختلف الدول.\r\n\r\n\r\nوجاءت النتائج على النحو الآتي: حققت ذهب المهرات عمر السنة المهرة \"ايه العرب\" لمربط العرب ، ونالت الفضة المهرة \"سلطانه العرب\" لمربط العرب ، و البرونز المهرة \"لولو\" عامر ال زايد لمربط عامر ، وفي بطولة الأمهار عمر سنه نال الذهب المهر \"وطن الطريبيل\" لمربط العرب ، وحقق الفضة المهر \"نادر\" عذبه\" لصاحب السمو الملكي الأمير عبد العزيز بن احمد ال سعود ، والبرونز للمهر \"وسام ال زايد\" لسعد القحطاني ، وفي بطولة المهرات عمر 2-3 سنوات نالت الذهب المهرة \"ملكة نجد لمربط العمرية ، والفضة المهرة \"ا ف مزنه\" لعزام القاسم ، والبرونز المهرة \"اف إن \"براقه\" لمالكها عزام القاسم.\r\n\r\n\r\nوفي بطولة الأمهار 2-3 سنوات حقق الذهب المهر عزام الأمل\" لمربط البداير ، والفضة للمهر \"نبراس ان أي\" لمحمد المحيسن ، نال البرونز المهر \"أي ار غيث\" لوليد الماجد ، وفي بطولة الافراس حققت الذهب الفرس \"أمينة غرناطة\" لمربط الرمز ، وحققت الفضة الفرس أسماء مزنه لمربط اف ار دي ، والبرونزية للفرس\" مودة راية العز\" لمربط العرب التجارية ، وفي بطولة الفحول نال الذهب الفحل \"عمار\" للشيخ حمد بن فلاح ال ثاني ، وحصل على الفضة الفحل \"فويرتي\" لمربط الصياقل ، والبرونز للفحل دي مزيان\" لمربط الشيخ.', 'uploads/articles/1d6473b9f323d0596e4a7bd2.jpg', NULL, NULL, 'PUBLISHED', 7, 7, '2026-09-05 14:50:00', '2026-09-05 11:04:24', '2026-09-07 15:19:42'),
(2, 'NEWS', 'رعاية الخيول أساس الصحة والأداء المتميز', 'برامج الرعاية المتكاملة تسهم في الحفاظ على صحة الخيول ورفع مستوى جاهزيتها', 'raayh-alkhywl-asas-alshh-walada-almtmyz', 'تعدّ العناية بالخيول مسؤولية متكاملة تتطلب الاهتمام المستمر بالصحة والتغذية والنظافة والبيئة المحيطة بها، لما لذلك من أثر مباشر في سلامتها وقدرتها على أداء مختلف الأنشطة بكفاءة.\r\n\r\nوتبدأ الرعاية السليمة من توفير نظام غذائي متوازن يتناسب مع عمر الحصان ووزنه ومستوى نشاطه وحالته الصحية، إلى جانب توفير المياه النظيفة بصورة دائمة. كما تشكل المتابعة البيطرية الدورية جزءاً أساسياً من منظومة الرعاية، حيث تساعد الفحوص المنتظمة وبرامج التحصين والوقاية على اكتشاف المشكلات الصحية في مراحل مبكرة والحد من انتشار الأمراض.\r\n\r\nوتشمل الرعاية أيضاً الاهتمام بنظافة الإسطبلات وتهيئة بيئة آمنة ومناسبة لإقامة الخيول، مع العناية المنتظمة بالحوافر والأسنان والجلد والشعر، ومراقبة أي تغيرات في سلوك الحصان أو شهيته أو حركته.\r\n\r\nوتؤكد مديرية الخيول أهمية اتباع الممارسات الصحيحة في تربية ورعاية الخيول، ورفع مستوى الوعي لدى المربين والعاملين في هذا المجال، بما يسهم في تعزيز صحة الخيول ورفاهيتها والمحافظة عليها.', 'uploads/articles/76caee9fcd8ec10df7a0faf4.jpg', NULL, NULL, 'PUBLISHED', 7, 7, '2026-09-08 12:24:46', '2026-09-07 15:16:26', '2026-09-08 12:31:02'),
(3, 'NEWS', 'الفحوص البيطرية الدورية ودورها في حماية صحة الخيول', 'الكشف المبكر والوقاية المستمرة عنصران أساسيان للحد من الأمراض والمحافظة على سلامة الخيل', 'alfhws-albytryh-aldwryh-wdwrha-fy-hmayh-shh-alkhywl', 'تمثل الرعاية البيطرية الدورية إحدى أهم الوسائل للمحافظة على صحة الخيول والوقاية من المشكلات التي قد تؤثر في سلامتها وأدائها، إذ تتيح المتابعة المنتظمة للطبيب البيطري تقييم الحالة الصحية العامة للحصان والكشف المبكر عن أي مؤشرات غير طبيعية.\r\n\r\nوتتضمن الفحوص الدورية متابعة الحالة الجسدية للحصان، وفحص الأسنان والحوافر والجلد والجهاز التنفسي، إلى جانب تقييم الوزن والحالة الغذائية ومراجعة برامج التحصين ومكافحة الطفيليات وفق الاحتياجات الصحية لكل حصان.\r\n\r\nويكتسب الكشف المبكر أهمية خاصة، لأن بعض الأمراض أو الإصابات قد تبدأ بأعراض بسيطة يصعب ملاحظتها دون متابعة دقيقة، مثل انخفاض الشهية أو تغير مستوى النشاط أو اختلاف نمط الحركة والسلوك. ويساعد التعامل المبكر مع هذه المؤشرات على تقليل المضاعفات وتوفير العلاج المناسب في الوقت الملائم.\r\n\r\nومن هذا المنطلق، تشجع مديرية الخيول المربين والقائمين على الإسطبلات على الالتزام ببرامج الرعاية الوقائية والتواصل مع الأطباء البيطريين عند ملاحظة أي تغير في الحالة الصحية للحصان، بما يعزز منظومة الوقاية ويحافظ على سلامة الخيول.', 'uploads/articles/7d0a802c166762590c8abc85.jpg', NULL, NULL, 'PUBLISHED', 7, 7, '2026-09-06 12:12:00', '2026-09-07 15:17:31', '2026-09-07 15:21:52'),
(5, 'ARTICLE', 'التغذية المتوازنة للخيول مفتاح الصحة والنشاط', 'اختيار الغذاء المناسب وتوفير المياه النظيفة يدعمان صحة الخيل وقدرتها على أداء أنشطتها', 'altghthyh-almtwaznh-llkhywl-mftah-alshh-walnshat-2', 'تلعب التغذية دوراً محورياً في صحة الخيول ونموها وقدرتها على ممارسة الأنشطة المختلفة، ولذلك ينبغي أن يعتمد النظام الغذائي على احتياجات كل حصان بصورة فردية، مع مراعاة العمر والوزن والحالة الصحية ومستوى النشاط.\r\n\r\nوتُعد الأعلاف الخشنة المناسبة، مثل التبن والأعشاب ذات الجودة الجيدة، جزءاً أساسياً من النظام الغذائي للخيول، فيما يمكن إضافة الأعلاف المركزة والمكملات عند الحاجة وبعد تقييم الاحتياجات الفعلية للحصان. كما ينبغي تجنب التغييرات المفاجئة في نوع الغذاء أو كميته، وإجراء أي تعديل بصورة تدريجية للحفاظ على استقرار الجهاز الهضمي.\r\n\r\nولا تقل المياه أهمية عن الغذاء، إذ يجب توفير مياه نظيفة وعذبة باستمرار ومراقبة استهلاك الحصان لها، خصوصاً خلال فترات ارتفاع درجات الحرارة أو زيادة النشاط البدني.\r\n\r\nوتؤكد مديرية الخيول أن الإدارة السليمة للتغذية لا تعتمد على زيادة كمية الأعلاف، وإنما على تحقيق التوازن والجودة والملاءمة مع احتياجات الحصان، مع الاستعانة بالمختصين عند إعداد البرامج الغذائية للحالات التي تتطلب عناية خاصة.', 'uploads/articles/7459ec0ca979f1114a24a58f.jpg', NULL, NULL, 'PUBLISHED', 7, 7, '2026-09-07 11:11:00', '2026-09-07 15:18:54', '2026-09-07 15:19:23'),
(6, 'ARTICLE', 'الإسطبل الصحي بيئة آمنة لرفاهية الخيول', 'النظافة والتهوية والمساحة المناسبة عوامل أساسية لتوفير بيئة سليمة وآمنة للخيول', 'alastbl-alshy-byyh-amnh-lrfahyh-alkhywl', 'يُعد الإسطبل البيئة الرئيسية التي تقضي فيها الخيول جزءاً مهماً من وقتها، ولذلك فإن تصميمه وإدارته بطريقة سليمة ينعكسان بصورة مباشرة على صحة الخيول وراحتها وسلامتها.\r\n\r\nوتبدأ البيئة الصحية بالحفاظ على النظافة اليومية وإزالة المخلفات وتوفير فرشة مناسبة وجافة، إلى جانب ضمان التهوية الجيدة والحد من تراكم الرطوبة والغبار والروائح داخل أماكن الإيواء. كما ينبغي توفير مساحة كافية تسمح للحصان بالحركة والوقوف والاستلقاء بصورة مريحة.\r\n\r\nوتشمل إجراءات السلامة التأكد بصورة دورية من سلامة الأبواب والأسوار والأرضيات ومرافق التغذية والشرب، وعدم وجود أجسام حادة أو أجزاء تالفة قد تتسبب في إصابة الخيول. كما تسهم الإدارة الجيدة لمرافق الإسطبل في تسهيل عمليات التنظيف والرعاية والمتابعة اليومية.\r\n\r\nوتولي مديرية الخيول أهمية كبيرة لنشر الممارسات السليمة في إدارة الإسطبلات، باعتبار أن توفير بيئة نظيفة وآمنة ومريحة يمثل جزءاً أساسياً من مفهوم الرفق بالحيوان والمحافظة على صحة الخيول ورفاهيتها.', 'uploads/articles/4d928ea735741106e65d7d09.jpg', NULL, NULL, 'PUBLISHED', 7, 7, '2026-09-07 15:20:34', '2026-09-07 15:20:34', '2026-09-08 12:31:09');

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `action` varchar(50) NOT NULL,
  `entity_type` varchar(100) NOT NULL,
  `entity_id` bigint(20) UNSIGNED DEFAULT NULL,
  `horse_id` bigint(20) UNSIGNED DEFAULT NULL,
  `old_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`old_values`)),
  `new_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`new_values`)),
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(500) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `audit_logs`
--

INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `entity_type`, `entity_id`, `horse_id`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`) VALUES
(1, 5, 'UPDATE_PEDIGREE_HORSE', 'HORSE', 7, 7, '{\"id\":7,\"arabic_name\":\"نجم الشام\",\"english_name\":\"NajmAlsham\",\"breeder_id\":7,\"halter_id\":7,\"gender\":\"M\",\"color\":\"أشقر\",\"birth_date\":\"2026-02-10\"}', '{\"arabic_name\":\"نجم الشام\",\"english_name\":\"NajmAlsham\",\"breeder_id\":7,\"halter_id\":7,\"gender\":\"M\",\"color\":\"بني\",\"birth_date\":\"2026-02-10\"}', '190.2.151.140', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-26 10:39:57'),
(2, 5, 'UPDATE_PEDIGREE_HORSE', 'HORSE', 14, 14, '{\"id\":14,\"arabic_name\":\"لؤلؤة الغوطة\",\"english_name\":\"LuluGhouta\",\"breeder_id\":8,\"halter_id\":8,\"gender\":\"F\",\"color\":\"أشهب\",\"birth_date\":\"2026-01-05\"}', '{\"arabic_name\":\"لؤلؤة الغوطة\",\"english_name\":\"LuluGhouta\",\"breeder_id\":8,\"halter_id\":8,\"gender\":\"F\",\"color\":\"ابيض\",\"birth_date\":\"2026-01-05\"}', '190.2.151.140', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-26 10:40:38'),
(3, 5, 'UPDATE_PEDIGREE_HORSE', 'HORSE', 21, 21, '{\"id\":21,\"arabic_name\":\"برق حلب\",\"english_name\":\"BarqAleppo\",\"breeder_id\":9,\"halter_id\":9,\"gender\":\"M\",\"color\":\"كميت\",\"birth_date\":\"2025-11-20\"}', '{\"arabic_name\":\"برق حلب\",\"english_name\":\"BarqAleppo\",\"breeder_id\":9,\"halter_id\":9,\"gender\":\"M\",\"color\":\"أسود\",\"birth_date\":\"2025-11-20\"}', '190.2.151.140', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-26 10:41:14'),
(4, 5, 'UPDATE_PEDIGREE_HORSE', 'HORSE', 28, 28, '{\"id\":28,\"arabic_name\":\"ريم العاصي\",\"english_name\":\"ReemOrontes\",\"breeder_id\":10,\"halter_id\":10,\"gender\":\"F\",\"color\":\"أدهم\",\"birth_date\":\"2025-05-15\"}', '{\"arabic_name\":\"ريم العاصي\",\"english_name\":\"ReemOrontes\",\"breeder_id\":10,\"halter_id\":10,\"gender\":\"F\",\"color\":\"رمادي\",\"birth_date\":\"2025-05-15\"}', '190.2.151.140', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-26 10:41:47'),
(5, 5, 'UPDATE_PEDIGREE_HORSE', 'HORSE', 35, 35, '{\"id\":35,\"arabic_name\":\"شهم حماة\",\"english_name\":\"ShahmHama\",\"breeder_id\":11,\"halter_id\":11,\"gender\":\"M\",\"color\":\"أشقر\",\"birth_date\":\"2025-02-12\"}', '{\"arabic_name\":\"شهم حماة\",\"english_name\":\"ShahmHama\",\"breeder_id\":11,\"halter_id\":11,\"gender\":\"M\",\"color\":\"ابض واسود\",\"birth_date\":\"2025-02-12\"}', '190.2.151.140', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-26 10:42:25'),
(6, 5, 'UPDATE_PEDIGREE_HORSE', 'HORSE', 42, 42, '{\"id\":42,\"arabic_name\":\"مها الساحل\",\"english_name\":\"MahaCoast\",\"breeder_id\":12,\"halter_id\":12,\"gender\":\"F\",\"color\":\"أشهب\",\"birth_date\":\"2024-10-01\"}', '{\"arabic_name\":\"مها الساحل\",\"english_name\":\"MahaCoast\",\"breeder_id\":12,\"halter_id\":12,\"gender\":\"F\",\"color\":\"ابيض\",\"birth_date\":\"2024-10-01\"}', '190.2.151.140', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-26 10:42:58'),
(7, 5, 'UPDATE_PEDIGREE_HORSE', 'HORSE', 49, 49, '{\"id\":49,\"arabic_name\":\"سلطان طرطوس\",\"english_name\":\"SultanTartus\",\"breeder_id\":13,\"halter_id\":7,\"gender\":\"M\",\"color\":\"كميت\",\"birth_date\":\"2024-04-18\"}', '{\"arabic_name\":\"سلطان طرطوس\",\"english_name\":\"SultanTartus\",\"breeder_id\":13,\"halter_id\":7,\"gender\":\"M\",\"color\":\"بني\",\"birth_date\":\"2024-04-18\"}', '190.2.151.140', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-26 10:43:30'),
(8, 5, 'UPDATE_PEDIGREE_HORSE', 'HORSE', 56, 56, '{\"id\":56,\"arabic_name\":\"جوهرة حوران\",\"english_name\":\"JawharaHoran\",\"breeder_id\":14,\"halter_id\":8,\"gender\":\"F\",\"color\":\"أدهم\",\"birth_date\":\"2023-11-11\"}', '{\"arabic_name\":\"جوهرة حوران\",\"english_name\":\"JawharaHoran\",\"breeder_id\":14,\"halter_id\":8,\"gender\":\"F\",\"color\":\"أسود\",\"birth_date\":\"2023-11-11\"}', '190.2.151.140', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-26 10:44:04'),
(9, 5, 'UPDATE_PEDIGREE_HORSE', 'HORSE', 70, 70, '{\"id\":70,\"arabic_name\":\"رند الجولان\",\"english_name\":\"RandGolan\",\"breeder_id\":16,\"halter_id\":10,\"gender\":\"F\",\"color\":\"أشهب\",\"birth_date\":\"2021-05-10\"}', '{\"arabic_name\":\"رند الجولان\",\"english_name\":\"RandGolan\",\"breeder_id\":16,\"halter_id\":10,\"gender\":\"F\",\"color\":\"أسود\",\"birth_date\":\"2021-05-10\"}', '190.2.151.140', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-26 10:44:40'),
(10, 5, 'UPDATE_PEDIGREE_HORSE', 'HORSE', 63, 63, '{\"id\":63,\"arabic_name\":\"صقر الجبل\",\"english_name\":\"SaqrJabal\",\"breeder_id\":15,\"halter_id\":9,\"gender\":\"M\",\"color\":\"أشقر\",\"birth_date\":\"2022-12-25\"}', '{\"arabic_name\":\"صقر الجبل\",\"english_name\":\"SaqrJabal\",\"breeder_id\":15,\"halter_id\":9,\"gender\":\"M\",\"color\":\"أبيض واسود\",\"birth_date\":\"2022-12-25\"}', '190.2.151.140', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-26 10:45:37'),
(11, 5, 'UPDATE_PEDIGREE_HORSE', 'HORSE', 77, 77, '{\"id\":77,\"arabic_name\":\"هيثم الزيتون\",\"english_name\":\"HaithamOlive\",\"breeder_id\":17,\"halter_id\":11,\"gender\":\"M\",\"color\":\"كميت\",\"birth_date\":\"2019-08-19\"}', '{\"arabic_name\":\"هيثم الزيتون\",\"english_name\":\"HaithamOlive\",\"breeder_id\":17,\"halter_id\":11,\"gender\":\"M\",\"color\":\"بني غامق\",\"birth_date\":\"2019-08-19\"}', '190.2.151.140', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-26 10:47:23'),
(12, 5, 'UPDATE_PEDIGREE_HORSE', 'HORSE', 84, 84, '{\"id\":84,\"arabic_name\":\"نور الجزيرة\",\"english_name\":\"NoorJazira\",\"breeder_id\":18,\"halter_id\":12,\"gender\":\"F\",\"color\":\"أدهم\",\"birth_date\":\"2016-03-03\"}', '{\"arabic_name\":\"نور الجزيرة\",\"english_name\":\"NoorJazira\",\"breeder_id\":18,\"halter_id\":12,\"gender\":\"F\",\"color\":\"أسود\",\"birth_date\":\"2016-03-03\"}', '190.2.151.140', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-26 10:48:22'),
(13, 7, 'CHANGE_PASSWORD', 'USER', 7, NULL, '{\"password\":\"********\"}', '{\"password_changed\":true}', '185.184.195.97', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', '2026-09-08 09:13:12'),
(14, 1, 'CREATE', 'HORSE', 85, 85, NULL, '{\"arabic_name\":\"مها\",\"english_name\":\"maha\",\"sample_number\":\"1200\",\"father_horse_id\":7,\"mother_horse_id\":14,\"owner_id\":14,\"halter_id\":8}', '175.110.114.80', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', '2026-09-08 12:39:21'),
(15, 1, 'UPDATE_LAB_RESULT', 'SAMPLE', 85, 85, '{\"lab_number\":null,\"laboratory_result\":\"UNDER_TEST\",\"notes\":null}', '{\"lab_number\":\"2000\",\"laboratory_result\":\"BOTH_PARENTS_MATCH\",\"notes\":\"\"}', '175.110.114.80', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', '2026-09-08 12:40:54'),
(16, 1, 'UPDATE_LAB_RESULT', 'SAMPLE', 85, 85, '{\"lab_number\":\"2000\",\"laboratory_result\":\"BOTH_PARENTS_MATCH\",\"notes\":null}', '{\"lab_number\":\"2000\",\"laboratory_result\":\"MOTHER_EXCLUDED\",\"notes\":\"\"}', '175.110.114.80', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', '2026-09-08 12:41:10'),
(17, 1, 'REPLACE_PARENT_SAMPLE', 'HORSE', 85, 85, '{\"parent_type\":\"mother\",\"old_parent_horse_id\":14,\"old_sample_number\":\"SROOT002\"}', '{\"parent_type\":\"mother\",\"new_parent_horse_id\":28,\"new_sample_number\":\"SROOT004\"}', '175.110.114.80', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', '2026-09-08 12:41:35'),
(18, 1, 'CREATE_LAB_RESEND_BATCH', 'LAB_RESEND_BATCH', 1, NULL, NULL, '{\"batch_code\":\"LAB-20260908-000001\",\"lab_name\":\"\",\"replacement_ids\":[1],\"count\":1}', '175.110.114.80', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', '2026-09-08 12:41:48'),
(19, 1, 'UPDATE_LAB_RESULT', 'SAMPLE', 85, 85, '{\"lab_number\":\"2000\",\"laboratory_result\":\"UNDER_TEST\",\"notes\":null}', '{\"lab_number\":\"2000\",\"laboratory_result\":\"BOTH_PARENTS_MATCH\",\"notes\":\"\"}', '175.110.114.80', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', '2026-09-08 12:42:38'),
(20, 1, 'UPDATE_TATTOO', 'HORSE', 85, 85, '{\"tattoo_number\":null,\"ueln\":null,\"tattoo_status\":\"PENDING_TATTOO\"}', '{\"tattoo_number\":\"1013\",\"ueln\":\"76000100001013\",\"tattoo_status\":\"TATTOOED\"}', '175.110.114.80', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', '2026-09-08 12:42:54'),
(21, 2, 'TRANSFER_OWNERSHIP', 'HORSE_OWNERSHIP', 0, 7, '{\"owner_id\":13}', '{\"owner_id\":16,\"ownership_date\":\"2025-02-10\",\"procedure_image\":\"uploads\\/ownership\\/ownership_7_20260908124620_7c0e8bf215.jpg\"}', '175.110.114.80', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', '2026-09-08 12:46:20'),
(22, 5, 'UPDATE_PEDIGREE_HORSE', 'HORSE', 85, 85, '{\"id\":85,\"arabic_name\":\"مها\",\"english_name\":\"maha\",\"breeder_id\":17,\"halter_id\":10,\"gender\":\"F\",\"color\":\"اسود\",\"birth_date\":\"2025-10-10\"}', '{\"arabic_name\":\"مها\",\"english_name\":\"mahaa\",\"breeder_id\":17,\"halter_id\":10,\"gender\":\"F\",\"color\":\"اسود\",\"birth_date\":\"2025-10-10\"}', '175.110.114.80', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', '2026-09-08 12:48:00'),
(23, 1, 'UPDATE_LAB_RESULT', 'SAMPLE', 85, 85, '{\"lab_number\":\"2000\",\"laboratory_result\":\"BOTH_PARENTS_MATCH\",\"notes\":null}', '{\"lab_number\":\"2000\",\"laboratory_result\":\"MOTHER_EXCLUDED\",\"notes\":\"\"}', '46.213.83.233', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', '2026-09-10 10:24:20'),
(24, 1, 'CREATE_LAB_RESEND_BATCH', 'LAB_RESEND_BATCH', 2, NULL, NULL, '{\"batch_code\":\"LAB-20260910-000002\",\"lab_name\":\"\",\"replacement_ids\":[1],\"count\":1}', '46.213.83.233', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', '2026-09-10 10:28:54'),
(25, 1, 'UPDATE_LAB_RESULT', 'SAMPLE', 81, 81, '{\"lab_number\":\"LAB-S-G12-4\",\"laboratory_result\":\"UNDER_TEST\",\"notes\":null}', '{\"lab_number\":\"LAB-S-G12-4\",\"laboratory_result\":\"FATHER_EXCLUDED\",\"notes\":\"\"}', '46.213.83.233', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', '2026-09-10 11:13:47'),
(26, 1, 'CREATE_LAB_RESEND_BATCH', 'LAB_RESEND_BATCH', 3, NULL, NULL, '{\"batch_code\":\"LAB-20260910-000003\",\"lab_name\":\"\",\"replacement_ids\":[1],\"count\":1}', '46.213.83.233', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', '2026-09-10 11:15:17'),
(27, 6, 'TRANSFER_OWNERSHIP', 'HORSE_OWNERSHIP', 0, 85, '{\"owner_id\":16}', '{\"owner_id\":15,\"ownership_date\":\"2026-09-10\",\"procedure_image\":\"uploads\\/ownership\\/ownership_85_20260910151023_a6f148e5b4.jpg\"}', '94.252.234.37', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', '2026-09-10 15:10:23'),
(28, 6, 'UPDATE_LAB_RESULT', 'SAMPLE', 85, 85, '{\"lab_number\":\"2000\",\"laboratory_result\":\"MOTHER_EXCLUDED\",\"notes\":null}', '{\"lab_number\":\"2000\",\"laboratory_result\":\"UNDER_TEST\",\"notes\":\"\"}', '94.252.234.37', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', '2026-09-10 15:13:33'),
(29, 6, 'CREATE_LAB_RESEND_BATCH', 'LAB_RESEND_BATCH', 4, NULL, NULL, '{\"batch_code\":\"LAB-20260910-000004\",\"lab_name\":\"1200\",\"replacement_ids\":[1],\"count\":1}', '94.252.234.37', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', '2026-09-10 15:15:05'),
(30, 6, 'UPDATE_TATTOO', 'HORSE', 85, 85, '{\"tattoo_number\":\"1013\",\"ueln\":\"76000100001013\",\"tattoo_status\":\"TATTOOED\"}', '{\"tattoo_number\":\"1300\",\"ueln\":\"76000100001300\",\"tattoo_status\":\"TATTOOED\"}', '94.252.234.37', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', '2026-09-10 15:16:02'),
(31, 2, 'CREATE_WAITING_SAMPLE', 'HORSE', 86, 86, NULL, '{\"arabic_name\":\"سراب\",\"english_name\":\"Srab\",\"registration_status\":\"WAITING_SAMPLE\",\"father_reference_type\":\"SAMPLE\",\"mother_reference_type\":\"TATTOO\"}', '185.165.242.34', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36 Edg/153.0.0.0', '2026-09-14 10:01:17'),
(32, 1, 'COMPLETE_SAMPLE_REGISTRATION', 'HORSE', 86, 86, NULL, '{\"sample_number\":\"1400\",\"parcel_number\":\"20\",\"english_name\":\"Srab\",\"father_horse_id\":12,\"mother_horse_id\":6,\"inherited_owner_id\":13,\"inherited_halter_id\":7,\"inherited_breeder_id\":7,\"registration_status\":\"SAMPLE_REGISTERED\"}', '185.165.242.34', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36 Edg/153.0.0.0', '2026-09-14 10:24:36'),
(33, 2, 'CREATE_WAITING_SAMPLE', 'HORSE', 87, 87, NULL, '{\"arabic_name\":\"سرااب\",\"english_name\":\"Sraab\",\"registration_status\":\"WAITING_SAMPLE\",\"father_reference_type\":\"SAMPLE\",\"mother_reference_type\":\"TATTOO\"}', '185.165.242.34', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36 Edg/153.0.0.0', '2026-09-14 10:31:47'),
(34, 1, 'COMPLETE_SAMPLE_REGISTRATION', 'HORSE', 87, 87, NULL, '{\"sample_number\":\"1420\",\"parcel_number\":\"20\",\"english_name\":\"Sraab\",\"father_horse_id\":78,\"mother_horse_id\":13,\"inherited_owner_id\":19,\"inherited_halter_id\":8,\"inherited_breeder_id\":8,\"registration_status\":\"SAMPLE_REGISTERED\"}', '185.165.242.34', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36 Edg/153.0.0.0', '2026-09-14 10:33:03'),
(35, 1, 'UPDATE_LAB_RESULT', 'SAMPLE', 81, 81, '{\"lab_number\":\"LAB-S-G12-4\",\"laboratory_result\":\"FATHER_EXCLUDED\",\"notes\":null}', '{\"lab_number\":\"LAB-S-G12-4\",\"laboratory_result\":\"BOTH_PARENTS_MATCH\",\"notes\":\"\"}', '185.165.242.34', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36 Edg/153.0.0.0', '2026-09-14 10:42:52'),
(36, 2, 'UPDATE_TATTOO', 'HORSE', 7, 7, '{\"tattoo_number\":\"1001\",\"ueln\":null,\"tattoo_status\":\"TATTOOED\"}', '{\"tattoo_number\":\"1001\",\"ueln\":\"76000100001001\",\"tattoo_status\":\"TATTOOED\"}', '185.184.195.97', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36 Edg/153.0.0.0', '2026-09-15 07:30:47'),
(37, 2, 'UPDATE_TATTOO', 'HORSE', 14, 14, '{\"tattoo_number\":\"1002\",\"ueln\":null,\"tattoo_status\":\"TATTOOED\"}', '{\"tattoo_number\":\"1002\",\"ueln\":\"76000100001002\",\"tattoo_status\":\"TATTOOED\"}', '185.184.195.97', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36 Edg/153.0.0.0', '2026-09-15 07:30:56'),
(38, 2, 'CREATE_WAITING_SAMPLE', 'HORSE', 88, 88, NULL, '{\"arabic_name\":\"مهاا\",\"english_name\":\"Mhaa\",\"registration_status\":\"WAITING_SAMPLE\",\"father_reference_type\":\"SAMPLE\",\"mother_reference_type\":\"TATTOO\"}', '175.110.114.101', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36 Edg/153.0.0.0', '2026-09-24 10:11:49'),
(39, 1, 'CREATE_LAB_RESEND_BATCH', 'LAB_RESEND_BATCH', 5, NULL, NULL, '{\"batch_code\":\"LAB-20260924-000005\",\"lab_name\":\"\",\"replacement_ids\":[1],\"count\":1}', '175.110.114.101', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36 Edg/153.0.0.0', '2026-09-24 11:03:36'),
(40, 1, 'UPDATE_LAB_RESULT', 'SAMPLE', 87, 87, '{\"lab_number\":null,\"laboratory_result\":\"UNDER_TEST\",\"notes\":null}', '{\"lab_number\":\"1000\",\"laboratory_result\":\"MOTHER_EXCLUDED\",\"notes\":\"\"}', '175.110.114.101', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36 Edg/153.0.0.0', '2026-09-24 11:04:28'),
(41, 1, 'REPLACE_PARENT_SAMPLE', 'HORSE', 87, 87, '{\"parent_type\":\"mother\",\"old_parent_horse_id\":13,\"old_sample_number\":\"S-M02\"}', '{\"parent_type\":\"mother\",\"new_parent_horse_id\":84,\"new_sample_number\":\"SROOT012\"}', '175.110.114.101', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36 Edg/153.0.0.0', '2026-09-24 11:05:25'),
(42, 1, 'CREATE_LAB_RESEND_BATCH', 'LAB_RESEND_BATCH', 6, NULL, NULL, '{\"batch_code\":\"LAB-20260924-000006\",\"lab_name\":\"\",\"replacement_ids\":[2,1],\"count\":2}', '175.110.114.101', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36 Edg/153.0.0.0', '2026-09-24 11:05:46'),
(43, 1, 'UPDATE_LAB_RESULT', 'SAMPLE', 84, 84, '{\"lab_number\":\"LABR012\",\"laboratory_result\":\"UNDER_TEST\",\"notes\":null,\"lab_result_pdf\":null}', '{\"lab_number\":\"LABR012\",\"laboratory_result\":\"MOTHER_EXCLUDED\",\"notes\":\"\",\"lab_result_pdf\":null}', '89.39.107.200', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-09-27 13:32:12'),
(44, 1, 'UPDATE_LAB_RESULT', 'SAMPLE', 84, 84, '{\"lab_number\":\"LABR012\",\"laboratory_result\":\"MOTHER_EXCLUDED\",\"notes\":null,\"lab_result_pdf\":null}', '{\"lab_number\":\"LABR012\",\"laboratory_result\":\"BOTH_PARENTS_MATCH\",\"notes\":\"\",\"lab_result_pdf\":null}', '89.39.107.200', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-09-27 13:34:15'),
(45, 1, 'UPDATE_LAB_RESULT', 'SAMPLE', 78, 78, '{\"lab_number\":\"LAB-S-G12-1\",\"laboratory_result\":\"UNDER_TEST\",\"notes\":null,\"lab_result_pdf\":null}', '{\"lab_number\":\"LAB-S-G12-1\",\"laboratory_result\":\"UNDER_TEST\",\"notes\":\"\",\"lab_result_pdf\":\"uploads\\/lab_results\\/horse_78_sample_78_20260927134438_c6e8ee2de4.pdf\"}', '89.39.107.200', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36', '2026-09-27 13:44:38'),
(46, 5, 'HORSE_NAME_CHANGE', 'HORSE', 7, 7, '{\"arabic_name\":\"نجم الشام\",\"english_name\":\"NajmAlsham\",\"governorate_id\":1}', '{\"arabic_name\":\"نجم\",\"english_name\":\"Najm\",\"governorate_id\":1,\"request_date\":\"2026-09-28\",\"receipt_number\":\"1234\",\"official_book_number\":\"12\",\"notes\":\"\"}', '89.39.107.193', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-09-28 12:24:38'),
(47, 5, 'HORSE_NAME_CHANGE', 'HORSE', 7, 7, '{\"arabic_name\":\"نجم\",\"english_name\":\"Najm\",\"governorate_id\":1}', '{\"arabic_name\":\"نجم\",\"english_name\":\"Najm\",\"governorate_id\":5,\"request_date\":\"2026-09-28\",\"receipt_number\":\"1234\",\"official_book_number\":\"12\",\"notes\":\"\"}', '89.39.107.193', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-09-28 12:24:47'),
(48, 1, 'CREATE_LAB_RESEND_BATCH', 'LAB_RESEND_BATCH', 7, NULL, NULL, '{\"batch_code\":\"LAB-20260928-000007\",\"lab_name\":\"\",\"replacement_ids\":[2],\"count\":1}', '89.39.107.193', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36', '2026-09-28 12:42:15'),
(49, 5, 'APPROVE_PEDIGREE_BOOK_RANGE', 'PEDIGREE_BOOK', NULL, NULL, NULL, '{\"book_version\":\"الإصدار الرابع والعشرون - ٢٠٢٦\",\"tattoo_from\":1001,\"tattoo_to\":1001,\"horses_in_range\":1,\"newly_approved\":1,\"approved_total\":1}', '89.39.107.193', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-09-28 12:55:15'),
(50, 2, 'TRANSFER_OWNERSHIP', 'HORSE_OWNERSHIP', 0, 87, '{\"owner_id\":24}', '{\"owner_id\":28,\"ownership_date\":\"2026-05-05\",\"stable_id\":1,\"governorate_id\":13,\"notes\":\"لايوجد\",\"procedure_image\":\"uploads\\/ownership\\/ownership_87_20260929083628_fbc986b8de.jpg\"}', '109.236.81.182', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-09-29 08:36:28'),
(51, 2, 'CREATE_WAITING_SAMPLE', 'HORSE', 89, 89, NULL, '{\"arabic_name\":\"خيل\",\"english_name\":\"Khyl\",\"registration_status\":\"WAITING_SAMPLE\",\"father_reference_type\":\"TATTOO\",\"mother_reference_type\":\"SAMPLE\"}', '109.236.81.170', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-09-29 12:15:29'),
(52, 1, 'COMPLETE_SAMPLE_REGISTRATION', 'HORSE', 89, 89, NULL, '{\"sample_number\":\"12345\",\"parcel_number\":\"12\",\"english_name\":\"Khyl\",\"horse_type\":\"A\",\"father_horse_id\":7,\"mother_horse_id\":87,\"inherited_owner_id\":28,\"inherited_halter_id\":12,\"inherited_breeder_id\":8,\"registration_status\":\"SAMPLE_REGISTERED\"}', '109.236.81.170', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-09-29 12:26:25'),
(53, 6, 'DISABLE_USER', 'USER', 2, NULL, '{\"is_active\":1}', '{\"is_active\":0}', '5.155.76.135', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.5 Mobile/15E148 Safari/604.1', '2026-09-29 15:24:37'),
(54, 6, 'RESET_USER_PASSWORD', 'USER', 3, NULL, '{\"password\":\"********\"}', '{\"password_reset\":true}', '5.155.76.135', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.5 Mobile/15E148 Safari/604.1', '2026-09-29 15:25:05'),
(55, 6, 'APPROVE_USER', 'USER', 2, NULL, '{\"is_active\":0}', '{\"is_active\":1}', '5.155.76.135', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.5 Mobile/15E148 Safari/604.1', '2026-09-29 15:26:48'),
(56, 6, 'RESET_USER_PASSWORD', 'USER', 2, NULL, '{\"password\":\"********\"}', '{\"password_reset\":true}', '5.155.76.135', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.5 Mobile/15E148 Safari/604.1', '2026-09-29 15:27:21'),
(57, 6, 'RESET_USER_PASSWORD', 'USER', 2, NULL, '{\"password\":\"********\"}', '{\"password_reset\":true}', '5.155.76.135', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.5 Mobile/15E148 Safari/604.1', '2026-09-29 15:27:41'),
(58, 6, 'DISABLE_USER', 'USER', 2, NULL, '{\"is_active\":1}', '{\"is_active\":0}', '5.155.76.135', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.5 Mobile/15E148 Safari/604.1', '2026-09-29 15:28:36'),
(59, 6, 'APPROVE_USER', 'USER', 2, NULL, '{\"is_active\":0}', '{\"is_active\":1}', '5.155.76.135', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.5 Mobile/15E148 Safari/604.1', '2026-09-29 15:30:20'),
(60, 6, 'APPROVE_USER', 'USER', 2, NULL, '{\"is_active\":1}', '{\"is_active\":1}', '5.155.76.135', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.5 Mobile/15E148 Safari/604.1', '2026-09-29 15:30:24'),
(61, 5, 'APPROVE_PEDIGREE_BOOK_RANGE', 'PEDIGREE_BOOK', NULL, NULL, NULL, '{\"book_version\":\"الإصدار الرابع والعشرون - ٢٠٢٦\",\"tattoo_from\":1000,\"tattoo_to\":1100,\"horses_in_range\":12,\"newly_approved\":11,\"approved_total\":12}', '5.155.99.169', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Mobile Safari/537.36', '2026-09-30 10:05:50'),
(62, 5, 'HORSE_NAME_CHANGE', 'HORSE', 85, 85, '{\"arabic_name\":\"مها\",\"english_name\":\"mahaa\",\"governorate_id\":1}', '{\"arabic_name\":\"ريم\",\"english_name\":\"Reem\",\"governorate_id\":1,\"request_date\":\"2026-09-30\",\"receipt_number\":\"100\",\"official_book_number\":\"1\",\"notes\":\"عينة مطابقة\"}', '5.0.14.43', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Mobile Safari/537.36', '2026-09-30 20:16:02'),
(63, 1, 'UPDATE_LAB_RESULT', 'SAMPLE', 85, 85, '{\"lab_number\":\"2000\",\"laboratory_result\":\"UNDER_TEST\",\"notes\":null,\"lab_result_pdf\":null}', '{\"lab_number\":\"2000\",\"laboratory_result\":\"BOTH_PARENTS_MATCH\",\"notes\":\"\",\"lab_result_pdf\":null}', '5.0.14.43', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Mobile Safari/537.36', '2026-09-30 20:54:48'),
(64, 1, 'UPDATE_LAB_RESULT', 'SAMPLE', 85, 85, '{\"lab_number\":\"2000\",\"laboratory_result\":\"BOTH_PARENTS_MATCH\",\"notes\":null,\"lab_result_pdf\":null}', '{\"lab_number\":\"2000\",\"laboratory_result\":\"BOTH_PARENTS_MATCH\",\"notes\":\"\",\"lab_result_pdf\":null}', '5.0.14.43', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Mobile Safari/537.36', '2026-09-30 20:54:59'),
(65, 5, 'APPROVE_PEDIGREE_BOOK_RANGE', 'PEDIGREE_BOOK', NULL, NULL, NULL, '{\"book_version\":\"الإصدار الرابع والعشرون - ٢٠٢٦\",\"tattoo_from\":1100,\"tattoo_to\":2000,\"horses_in_range\":1,\"newly_approved\":1,\"approved_total\":1}', '178.52.159.85', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Mobile Safari/537.36', '2026-10-25 08:44:44'),
(66, 6, 'CREATE_LAB_RESEND_BATCH', 'LAB_RESEND_BATCH', 8, NULL, NULL, '{\"batch_code\":\"LAB-20261214-000008\",\"lab_name\":\"\",\"replacement_ids\":[2,1],\"count\":2}', '46.213.195.211', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-14 11:22:39'),
(67, 2, 'CREATE_WAITING_SAMPLE', 'HORSE', 90, 90, NULL, '{\"arabic_name\":\"قمر\",\"english_name\":\"Qmr\",\"registration_status\":\"WAITING_SAMPLE\",\"father_reference_type\":\"TATTOO\",\"mother_reference_type\":\"TATTOO\"}', '188.160.137.101', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-14 12:33:37');

--
-- Triggers `audit_logs`
--
DELIMITER $$
CREATE TRIGGER `trg_audit_create_approval` AFTER INSERT ON `audit_logs` FOR EACH ROW BEGIN
    DECLARE v_role VARCHAR(50) DEFAULT NULL;
    SELECT r.code INTO v_role
    FROM users u
    LEFT JOIN roles r ON r.id = u.role_id
    WHERE u.id = NEW.user_id
    LIMIT 1;

    -- سجل الموافقة لكل إجراء تشغيلي مهم. إجراءات مدير النظام تعتبر معتمدة مباشرة.
    IF NEW.action IN (
        'CREATE_WAITING_SAMPLE','COMPLETE_SAMPLE_REGISTRATION','UPDATE_LAB_RESULT',
        'REPLACE_PARENT_SAMPLE','CREATE_LAB_RESEND_BATCH','UPDATE_TATTOO',
        'TRANSFER_OWNERSHIP','UPDATE_HORSE','UPDATE_HORSE_NOTES','UPDATE_HORSE_PROFILE',
        'CREATE_HALTER','CREATE_OWNER','UPDATE_OWNER','CREATE_BREEDER','UPDATE_BREEDER',
        'CREATE_PEDIGREE_ANCESTOR','UPDATE_PEDIGREE_ANCESTOR','UPDATE_PEDIGREE_HORSE',
        'HORSE_NAME_CHANGE','APPROVE_PEDIGREE_BOOK_RANGE',
        'CREATE_IMPORT_EXPORT_OPERATION','CREATE_IMPORT_EXPORT_PARTY',
        'CREATE_EVENT','UPDATE_EVENT','DELETE_EVENT',
        'CREATE_ARTICLE','UPDATE_ARTICLE','DELETE_ARTICLE',
        'CREATE_SERVICE','UPDATE_SERVICE','DELETE_SERVICE',
        'CREATE_FAQ','UPDATE_FAQ','DELETE_FAQ',
        'CREATE_LOCATION','UPDATE_LOCATION','DELETE_LOCATION'
    ) THEN
        INSERT INTO approval_requests(
            audit_log_id, action_code, entity_type, entity_id, horse_id,
            requested_by, department_code, old_values, new_values,
            status, reviewed_by, reviewed_at
        ) VALUES (
            NEW.id, NEW.action, NEW.entity_type, NEW.entity_id, NEW.horse_id,
            NEW.user_id, v_role, NEW.old_values, NEW.new_values,
            IF(v_role='ADMIN','APPROVED','PENDING'),
            IF(v_role='ADMIN',NEW.user_id,NULL),
            IF(v_role='ADMIN',NOW(),NULL)
        );
    END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `breeders`
--

CREATE TABLE `breeders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `arabic_name` varchar(150) NOT NULL,
  `english_name` varchar(150) DEFAULT NULL,
  `identity_number` varchar(50) DEFAULT NULL,
  `phone` varchar(40) DEFAULT NULL,
  `address` varchar(500) DEFAULT NULL,
  `identity_image` varchar(500) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `breeders`
--

INSERT INTO `breeders` (`id`, `arabic_name`, `english_name`, `identity_number`, `phone`, `address`, `identity_image`, `created_at`, `updated_at`) VALUES
(1, 'مربط الشام', 'Al Sham Stud', NULL, '0988111111', 'دمشق', 'uploads/breeders/sham.jpg', '2026-08-15 18:53:41', '2026-08-15 18:53:41'),
(2, 'مربط الأصالة', 'Al Asala Stud', NULL, '0988222222', 'ريف دمشق', 'uploads/breeders/asala.jpg', '2026-08-15 18:53:41', '2026-08-15 18:53:41'),
(3, 'سارة 2', 'sarah', NULL, '098898985', 'mazzeh', 'uploads/breeders/breeder_20260818070812_a5ab075d7e.png', '2026-08-18 07:08:12', '2026-08-18 07:08:12'),
(4, 'اختبار', 'test', NULL, '09561548', 'mazzeh-0', 'uploads/breeders/breeder_20260818080702_4770f139d386d139.jpg', '2026-08-18 08:07:02', '2026-08-18 08:21:32'),
(5, 'اختبار 8', 'test78', NULL, '09561548', 'mazzeh', 'uploads/breeders/breeder_20260818082150_8f8356d3700bd062.png', '2026-08-18 08:21:50', '2026-08-18 08:21:50'),
(6, 'محمد أحمد عمران', 'MHD', NULL, '09715651', 'mazzeh', 'uploads/breeders/breeder_20260826063508_15ffcb966b833290.jpg', '2026-08-26 06:35:08', '2026-08-26 06:35:08'),
(7, 'مربط الشام', 'Alsham Stud', NULL, '0944000001', 'دمشق', NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(8, 'مربط الغوطة', 'Ghouta Stud', NULL, '0944000002', 'ريف دمشق', NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(9, 'مربط حلب', 'Aleppo Stud', NULL, '0944000003', 'حلب', NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(10, 'مربط العاصي', 'Orontes Stud', NULL, '0944000004', 'حمص', NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(11, 'مربط النواعير', 'Noria Stud', NULL, '0944000005', 'حماة', NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(12, 'مربط الساحل', 'Coast Stud', NULL, '0944000006', 'اللاذقية', NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(13, 'مربط المتوسط', 'Med Stud', NULL, '0944000007', 'طرطوس', NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(14, 'مربط حوران', 'Horan Stud', NULL, '0944000008', 'درعا', NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(15, 'مربط الجبل', 'Jabal Stud', NULL, '0944000009', 'السويداء', NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(16, 'مربط الجولان', 'Golan Stud', NULL, '0944000010', 'القنيطرة', NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(17, 'مربط الزيتون', 'Olive Stud', NULL, '0944000011', 'إدلب', NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(18, 'مربط الجزيرة', 'Jazira Stud', NULL, '09440100', 'الحسكة', NULL, '2026-08-26 10:24:24', '2026-09-08 12:45:29'),
(19, 'عمر', 'OMAR', '1212121', '095252854', 'mazzeh', NULL, '2026-09-14 11:16:48', '2026-09-14 11:16:48'),
(20, 'عامر', 'Amer', NULL, '09525456', 'mazzeh', NULL, '2026-09-29 08:03:13', '2026-09-29 08:03:13');

-- --------------------------------------------------------

--
-- Table structure for table `directorate_locations`
--

CREATE TABLE `directorate_locations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `governorate_id` tinyint(3) UNSIGNED NOT NULL,
  `place_name` varchar(200) NOT NULL,
  `supervisor_name` varchar(200) NOT NULL,
  `phone` varchar(50) NOT NULL,
  `address` varchar(500) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `status` enum('DRAFT','PUBLISHED') NOT NULL DEFAULT 'PUBLISHED',
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `directorate_locations`
--

INSERT INTO `directorate_locations` (`id`, `governorate_id`, `place_name`, `supervisor_name`, `phone`, `address`, `notes`, `sort_order`, `status`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 1, 'مديرية الخيول المركز الاساسي', 'الدكتور عبد الرزاق', '5410688 (00963-11)', 'دمشق', NULL, 1, 'PUBLISHED', 7, 7, '2026-09-06 10:05:56', '2026-09-06 10:06:02'),
(2, 2, 'مديرية الخيول المركز الاساسي', 'الدكتور عبد الرزاق', '5410688 (00963-11)', 'ريف دمشق', NULL, 2, 'PUBLISHED', 7, 7, '2026-09-06 10:14:31', '2026-09-06 10:14:31'),
(3, 3, 'مديرية الخيول المركز الاساسي', 'الدكتور عبد الرزاق', '5410688 (00963-11)', 'حلب', NULL, 3, 'PUBLISHED', 7, 7, '2026-09-06 10:15:07', '2026-09-06 10:15:07');

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `arabic_name` varchar(200) NOT NULL,
  `english_name` varchar(200) DEFAULT NULL,
  `event_type` varchar(100) DEFAULT NULL,
  `location` varchar(250) DEFAULT NULL,
  `start_date` date NOT NULL,
  `end_date` date DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`id`, `arabic_name`, `english_name`, `event_type`, `location`, `start_date`, `end_date`, `notes`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'مهرجان دمشق للخيول العربية الأصيلة', 'Damascus Arabian Horse Festival', 'مهرجان', 'دمشق - أرض المعارض', '2026-09-15', '2026-09-17', 'فعالية لعرض الخيول العربية الأصيلة ومشاركة عدد من الخيول المسجلة.', NULL, '2026-08-26 10:49:25', '2026-08-26 10:49:25'),
(2, 'بطولة حلب لجمال الخيل', 'Aleppo Arabian Horse Beauty Championship', 'بطولة جمال', 'حلب - المدينة الرياضية', '2026-10-08', '2026-10-10', 'بطولة متخصصة بجمال الخيل العربية الأصيلة وتقييم الصفات الشكلية.', NULL, '2026-08-26 10:49:25', '2026-08-26 10:49:25'),
(3, 'ملتقى الساحل لمربي الخيول', 'Coast Horse Breeders Gathering', 'ملتقى', 'اللاذقية - نادي الفروسية', '2026-11-05', '2026-11-06', 'ملتقى يجمع المربين والمالكين ويعرض عدداً من الخيول المسجلة.', NULL, '2026-08-26 10:49:25', '2026-08-26 10:49:25'),
(4, 'مهرجان حوران للفروسية والخيل', 'Horan Equestrian and Horse Festival', 'مهرجان فروسية', 'درعا - ميدان الفروسية', '2026-12-03', '2026-12-05', 'مهرجان للفروسية وعروض الخيل العربية بمشاركة خيول من السجل الرسمي.', NULL, '2026-08-26 10:49:25', '2026-08-26 10:49:25');

-- --------------------------------------------------------

--
-- Table structure for table `event_horses`
--

CREATE TABLE `event_horses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `event_id` bigint(20) UNSIGNED NOT NULL,
  `horse_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `event_horses`
--

INSERT INTO `event_horses` (`id`, `event_id`, `horse_id`, `created_at`) VALUES
(1, 1, 7, '2026-08-26 10:49:25'),
(2, 1, 14, '2026-08-26 10:49:25'),
(3, 1, 21, '2026-08-26 10:49:25'),
(4, 1, 28, '2026-08-26 10:49:25'),
(8, 2, 28, '2026-08-26 10:49:25'),
(9, 2, 35, '2026-08-26 10:49:25'),
(10, 2, 42, '2026-08-26 10:49:25'),
(11, 2, 49, '2026-08-26 10:49:25'),
(15, 3, 14, '2026-08-26 10:49:25'),
(16, 3, 49, '2026-08-26 10:49:25'),
(17, 3, 56, '2026-08-26 10:49:25'),
(18, 3, 63, '2026-08-26 10:49:25'),
(22, 4, 7, '2026-08-26 10:49:25'),
(23, 4, 70, '2026-08-26 10:49:25'),
(24, 4, 77, '2026-08-26 10:49:25'),
(25, 4, 84, '2026-08-26 10:49:25');

-- --------------------------------------------------------

--
-- Table structure for table `faqs`
--

CREATE TABLE `faqs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `question` varchar(500) NOT NULL,
  `answer` text NOT NULL,
  `status` enum('DRAFT','PUBLISHED') NOT NULL DEFAULT 'DRAFT',
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `faqs`
--

INSERT INTO `faqs` (`id`, `question`, `answer`, `status`, `sort_order`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 'كيف يمكنني تسجيل خيل لدى مديرية الخيول؟', 'يتم تسجيل الخيل من خلال مراجعة الجهة المختصة لدى مديرية الخيول وتقديم البيانات والوثائق المطلوبة، ليتم تدقيقها واستكمال إجراءات التسجيل وأخذ العينة وفق الإجراءات المعتمدة.', 'PUBLISHED', 0, 7, 7, '2026-09-08 09:17:53', '2026-09-08 09:18:14'),
(2, 'ما الوثائق المطلوبة لتسجيل خيل جديد؟', 'تختلف الوثائق المطلوبة بحسب حالة الخيل ونوع التسجيل، وتشمل بشكل عام بيانات مالك الخيل والمعلومات التعريفية الخاصة بالخيل وأي وثائق متعلقة بالأصل أو النسب عند توفرها. يمكن الاطلاع على التفاصيل من خلال قسم خدمات المديرية.', 'PUBLISHED', 1, 7, 7, '2026-09-08 09:18:36', '2026-09-08 09:18:36'),
(3, 'كيف يمكنني الاستعلام عن خيل مسجل؟', 'يمكن البحث عن الخيول المسجلة من خلال صفحة جميع الخيول في الموقع، باستخدام المعلومات المتاحة عن الخيل مثل الاسم أو رقم الوشم أو بيانات البحث المتوفرة في الصفحة.', 'PUBLISHED', 2, 7, 7, '2026-09-08 09:23:37', '2026-09-08 09:23:40'),
(4, 'ما هو رقم UELN الخاص بالخيل؟', 'هو رقم تعريفي دولي فريد للخيل، ويُستخدم لتمييز الخيل ضمن السجلات الرسمية وتوحيد بياناته التعريفية.', 'PUBLISHED', 3, 7, 7, '2026-09-08 09:23:58', '2026-09-08 09:23:58'),
(5, 'كيف يتم التحقق من نسب الخيل؟', 'يتم التحقق من النسب من خلال العينات والفحوص المخبرية ومطابقة بيانات الأب والأم وفق الإجراءات المعتمدة لدى المديرية.', 'PUBLISHED', 4, 7, 7, '2026-09-08 09:24:15', '2026-09-08 09:24:15');

-- --------------------------------------------------------

--
-- Table structure for table `governorates`
--

CREATE TABLE `governorates` (
  `id` tinyint(3) UNSIGNED NOT NULL,
  `name_ar` varchar(100) NOT NULL,
  `name_en` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `governorates`
--

INSERT INTO `governorates` (`id`, `name_ar`, `name_en`) VALUES
(1, 'دمشق', 'Damascus'),
(2, 'ريف دمشق', 'Rif Dimashq'),
(3, 'حلب', 'Aleppo'),
(4, 'حمص', 'Homs'),
(5, 'حماة', 'Hama'),
(6, 'اللاذقية', 'Latakia'),
(7, 'طرطوس', 'Tartus'),
(8, 'إدلب', 'Idlib'),
(9, 'دير الزور', 'Deir ez-Zor'),
(10, 'الرقة', 'Raqqa'),
(11, 'الحسكة', 'Al-Hasakah'),
(12, 'السويداء', 'As-Suwayda'),
(13, 'درعا', 'Daraa'),
(14, 'القنيطرة', 'Quneitra');

-- --------------------------------------------------------

--
-- Table structure for table `halters`
--

CREATE TABLE `halters` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `arabic_name` varchar(150) NOT NULL,
  `english_name` varchar(150) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `halters`
--

INSERT INTO `halters` (`id`, `arabic_name`, `english_name`, `created_at`) VALUES
(7, 'الكحيلان', 'Kuhaylan', '2026-08-26 10:24:24'),
(8, 'الصقلاوي', 'Saqlawi', '2026-08-26 10:24:24'),
(9, 'العبيان', 'Obeyan', '2026-08-26 10:24:24'),
(10, 'الحمداني', 'Hamdani', '2026-08-26 10:24:24'),
(11, 'الهدبان', 'Hadban', '2026-08-26 10:24:24'),
(12, 'المعنقي', 'Muniqi', '2026-08-26 10:24:24');

-- --------------------------------------------------------

--
-- Table structure for table `horses`
--

CREATE TABLE `horses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `parcel_number` varchar(50) DEFAULT NULL,
  `arabic_name` varchar(150) NOT NULL,
  `english_name` varchar(150) NOT NULL,
  `current_sample_id` bigint(20) UNSIGNED DEFAULT NULL,
  `gender` enum('M','F') NOT NULL,
  `birth_date` date NOT NULL,
  `color` varchar(80) NOT NULL,
  `governorate_id` tinyint(3) UNSIGNED NOT NULL,
  `halter_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ueln` varchar(100) DEFAULT NULL,
  `current_owner_id` bigint(20) UNSIGNED DEFAULT NULL,
  `stable_id` bigint(20) UNSIGNED DEFAULT NULL,
  `breeder_id` bigint(20) UNSIGNED DEFAULT NULL,
  `tattoo_number` varchar(100) DEFAULT NULL,
  `father_horse_id` bigint(20) UNSIGNED DEFAULT NULL,
  `mother_horse_id` bigint(20) UNSIGNED DEFAULT NULL,
  `father_sample_number` varchar(50) DEFAULT NULL,
  `father_reference_type` enum('TATTOO','SAMPLE') NOT NULL DEFAULT 'SAMPLE',
  `mother_sample_number` varchar(50) DEFAULT NULL,
  `mother_reference_type` enum('TATTOO','SAMPLE') NOT NULL DEFAULT 'SAMPLE',
  `horse_type` enum('A','B','C') DEFAULT NULL,
  `origin_type` enum('ARABIC','ARABIC_NATIONAL','ARABIC_WAHO','FOREIGN') NOT NULL,
  `registration_status` enum('WAITING_SAMPLE','SAMPLE_REGISTERED') NOT NULL DEFAULT 'SAMPLE_REGISTERED',
  `tattoo_status` enum('PENDING_TATTOO','NOT_TATTOOED','TATTOOED') NOT NULL DEFAULT 'NOT_TATTOOED',
  `is_deceased` tinyint(1) NOT NULL DEFAULT 0,
  `notes` text DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `horses`
--

INSERT INTO `horses` (`id`, `parcel_number`, `arabic_name`, `english_name`, `current_sample_id`, `gender`, `birth_date`, `color`, `governorate_id`, `halter_id`, `ueln`, `current_owner_id`, `stable_id`, `breeder_id`, `tattoo_number`, `father_horse_id`, `mother_horse_id`, `father_sample_number`, `father_reference_type`, `mother_sample_number`, `mother_reference_type`, `horse_type`, `origin_type`, `registration_status`, `tattoo_status`, `is_deceased`, `notes`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 'G0101', 'برق الجد 1', 'GF1A', 1, 'M', '2013-01-10', 'كميت', 1, 7, NULL, 13, NULL, 7, 'G0101', NULL, NULL, NULL, 'SAMPLE', NULL, 'SAMPLE', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'بيانات تجريبية - الجيل الثاني', NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(2, 'G0102', 'نجمة الجدة 1', 'GM1A', 2, 'F', '2012-04-12', 'أشهب', 1, 7, NULL, 13, NULL, 7, 'G0102', NULL, NULL, NULL, 'SAMPLE', NULL, 'SAMPLE', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'بيانات تجريبية - الجيل الثاني', NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(3, 'G0103', 'شاهين الجد 1', 'GF1B', 3, 'M', '2012-08-08', 'أدهم', 1, 7, NULL, 13, NULL, 7, 'G0103', NULL, NULL, NULL, 'SAMPLE', NULL, 'SAMPLE', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'بيانات تجريبية - الجيل الثاني', NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(4, 'G0104', 'وردة الجدة 1', 'GM1B', 4, 'F', '2011-10-18', 'أشقر', 1, 7, NULL, 13, NULL, 7, 'G0104', NULL, NULL, NULL, 'SAMPLE', NULL, 'SAMPLE', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'بيانات تجريبية - الجيل الثاني', NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(5, 'F001', 'سراج الأب 1', 'Sire01', 5, 'M', '2020-03-15', 'كميت', 1, 7, NULL, 13, NULL, 7, 'F001', 1, 2, 'S-G01-1', 'TATTOO', 'S-G01-2', 'TATTOO', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'مطابق للأبوين', NULL, NULL, '2026-08-26 10:24:24', '2026-09-14 09:54:45'),
(6, 'M001', 'مزن الأم 1', 'Dam01', 6, 'F', '2019-06-20', 'أشهب', 1, 7, NULL, 13, NULL, 7, 'M001', 3, 4, 'S-G01-3', 'TATTOO', 'S-G01-4', 'TATTOO', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'مطابق للأبوين', NULL, NULL, '2026-08-26 10:24:24', '2026-09-14 09:54:45'),
(7, 'R0001', 'نجم', 'Najm', 7, 'M', '2026-02-10', 'بني', 5, 7, '76000100001001', 16, NULL, 7, '1001', 5, 6, 'S-F01', 'TATTOO', 'S-M01', 'TATTOO', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'خيل رئيسي تجريبي - مطابق للأبوين', NULL, 5, '2026-08-26 10:24:24', '2026-09-28 12:24:47'),
(8, 'G0201', 'برق الجد 2', 'GF2A', 8, 'M', '2013-01-10', 'كميت', 2, 8, NULL, 14, NULL, 8, 'G0201', NULL, NULL, NULL, 'SAMPLE', NULL, 'SAMPLE', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'بيانات تجريبية - الجيل الثاني', NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(9, 'G0202', 'نجمة الجدة 2', 'GM2A', 9, 'F', '2012-04-12', 'أشهب', 2, 8, NULL, 14, NULL, 8, 'G0202', NULL, NULL, NULL, 'SAMPLE', NULL, 'SAMPLE', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'بيانات تجريبية - الجيل الثاني', NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(10, 'G0203', 'شاهين الجد 2', 'GF2B', 10, 'M', '2012-08-08', 'أدهم', 2, 8, NULL, 14, NULL, 8, 'G0203', NULL, NULL, NULL, 'SAMPLE', NULL, 'SAMPLE', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'بيانات تجريبية - الجيل الثاني', NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(11, 'G0204', 'وردة الجدة 2', 'GM2B', 11, 'F', '2011-10-18', 'أشقر', 2, 8, NULL, 14, NULL, 8, 'G0204', NULL, NULL, NULL, 'SAMPLE', NULL, 'SAMPLE', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'بيانات تجريبية - الجيل الثاني', NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(12, 'F002', 'سراج الأب 2', 'Sire02', 12, 'M', '2020-03-15', 'كميت', 2, 8, NULL, 14, NULL, 8, 'F002', 8, 9, 'S-G02-1', 'TATTOO', 'S-G02-2', 'TATTOO', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'مطابق للأبوين', NULL, NULL, '2026-08-26 10:24:24', '2026-09-14 09:54:45'),
(13, 'M002', 'مزن الأم 2', 'Dam02', 13, 'F', '2019-06-20', 'أشهب', 2, 8, NULL, 14, NULL, 8, 'M002', 10, 11, 'S-G02-3', 'TATTOO', 'S-G02-4', 'TATTOO', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'مطابق للأبوين', NULL, NULL, '2026-08-26 10:24:24', '2026-09-14 09:54:45'),
(14, 'R0002', 'لؤلؤة الغوطة', 'LuluGhouta', 14, 'F', '2026-01-05', 'ابيض', 2, 8, '76000100001002', 14, NULL, 8, '1002', 12, 13, 'S-F02', 'TATTOO', 'S-M02', 'TATTOO', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'خيل رئيسي تجريبي - مطابق للأبوين', NULL, 2, '2026-08-26 10:24:24', '2026-09-15 07:30:56'),
(15, 'G0301', 'برق الجد 3', 'GF3A', 15, 'M', '2012-01-10', 'كميت', 3, 9, NULL, 15, NULL, 9, 'G0301', NULL, NULL, NULL, 'SAMPLE', NULL, 'SAMPLE', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'بيانات تجريبية - الجيل الثاني', NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(16, 'G0302', 'نجمة الجدة 3', 'GM3A', 16, 'F', '2011-04-12', 'أشهب', 3, 9, NULL, 15, NULL, 9, 'G0302', NULL, NULL, NULL, 'SAMPLE', NULL, 'SAMPLE', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'بيانات تجريبية - الجيل الثاني', NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(17, 'G0303', 'شاهين الجد 3', 'GF3B', 17, 'M', '2011-08-08', 'أدهم', 3, 9, NULL, 15, NULL, 9, 'G0303', NULL, NULL, NULL, 'SAMPLE', NULL, 'SAMPLE', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'بيانات تجريبية - الجيل الثاني', NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(18, 'G0304', 'وردة الجدة 3', 'GM3B', 18, 'F', '2010-10-18', 'أشقر', 3, 9, NULL, 15, NULL, 9, 'G0304', NULL, NULL, NULL, 'SAMPLE', NULL, 'SAMPLE', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'بيانات تجريبية - الجيل الثاني', NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(19, 'F003', 'سراج الأب 3', 'Sire03', 19, 'M', '2019-03-15', 'كميت', 3, 9, NULL, 15, NULL, 9, 'F003', 15, 16, 'S-G03-1', 'TATTOO', 'S-G03-2', 'TATTOO', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'مطابق للأبوين', NULL, NULL, '2026-08-26 10:24:24', '2026-09-14 09:54:45'),
(20, 'M003', 'مزن الأم 3', 'Dam03', 20, 'F', '2018-06-20', 'أشهب', 3, 9, NULL, 15, NULL, 9, 'M003', 17, 18, 'S-G03-3', 'TATTOO', 'S-G03-4', 'TATTOO', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'مطابق للأبوين', NULL, NULL, '2026-08-26 10:24:24', '2026-09-14 09:54:45'),
(21, 'R0003', 'برق حلب', 'BarqAleppo', 21, 'M', '2025-11-20', 'أسود', 3, 9, NULL, 15, NULL, 9, '1003', 19, 20, 'S-F03', 'TATTOO', 'S-M03', 'TATTOO', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'خيل رئيسي تجريبي - مطابق للأبوين', NULL, 5, '2026-08-26 10:24:24', '2026-09-14 09:54:45'),
(22, 'G0401', 'برق الجد 4', 'GF4A', 22, 'M', '2012-01-10', 'كميت', 4, 10, NULL, 16, NULL, 10, 'G0401', NULL, NULL, NULL, 'SAMPLE', NULL, 'SAMPLE', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'بيانات تجريبية - الجيل الثاني', NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(23, 'G0402', 'نجمة الجدة 4', 'GM4A', 23, 'F', '2011-04-12', 'أشهب', 4, 10, NULL, 16, NULL, 10, 'G0402', NULL, NULL, NULL, 'SAMPLE', NULL, 'SAMPLE', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'بيانات تجريبية - الجيل الثاني', NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(24, 'G0403', 'شاهين الجد 4', 'GF4B', 24, 'M', '2011-08-08', 'أدهم', 4, 10, NULL, 16, NULL, 10, 'G0403', NULL, NULL, NULL, 'SAMPLE', NULL, 'SAMPLE', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'بيانات تجريبية - الجيل الثاني', NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(25, 'G0404', 'وردة الجدة 4', 'GM4B', 25, 'F', '2010-10-18', 'أشقر', 4, 10, NULL, 16, NULL, 10, 'G0404', NULL, NULL, NULL, 'SAMPLE', NULL, 'SAMPLE', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'بيانات تجريبية - الجيل الثاني', NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(26, 'F004', 'سراج الأب 4', 'Sire04', 26, 'M', '2019-03-15', 'كميت', 4, 10, NULL, 16, NULL, 10, 'F004', 22, 23, 'S-G04-1', 'TATTOO', 'S-G04-2', 'TATTOO', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'مطابق للأبوين', NULL, NULL, '2026-08-26 10:24:24', '2026-09-14 09:54:45'),
(27, 'M004', 'مزن الأم 4', 'Dam04', 27, 'F', '2018-06-20', 'أشهب', 4, 10, NULL, 16, NULL, 10, 'M004', 24, 25, 'S-G04-3', 'TATTOO', 'S-G04-4', 'TATTOO', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'مطابق للأبوين', NULL, NULL, '2026-08-26 10:24:24', '2026-09-14 09:54:45'),
(28, 'R0004', 'ريم العاصي', 'ReemOrontes', 28, 'F', '2025-05-15', 'رمادي', 4, 10, NULL, 16, NULL, 10, '1004', 26, 27, 'S-F04', 'TATTOO', 'S-M04', 'TATTOO', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'خيل رئيسي تجريبي - مطابق للأبوين', NULL, 5, '2026-08-26 10:24:24', '2026-09-14 09:54:45'),
(29, 'G0501', 'برق الجد 5', 'GF5A', 29, 'M', '2012-01-10', 'كميت', 5, 11, NULL, 17, NULL, 11, 'G0501', NULL, NULL, NULL, 'SAMPLE', NULL, 'SAMPLE', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'بيانات تجريبية - الجيل الثاني', NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(30, 'G0502', 'نجمة الجدة 5', 'GM5A', 30, 'F', '2011-04-12', 'أشهب', 5, 11, NULL, 17, NULL, 11, 'G0502', NULL, NULL, NULL, 'SAMPLE', NULL, 'SAMPLE', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'بيانات تجريبية - الجيل الثاني', NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(31, 'G0503', 'شاهين الجد 5', 'GF5B', 31, 'M', '2011-08-08', 'أدهم', 5, 11, NULL, 17, NULL, 11, 'G0503', NULL, NULL, NULL, 'SAMPLE', NULL, 'SAMPLE', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'بيانات تجريبية - الجيل الثاني', NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(32, 'G0504', 'وردة الجدة 5', 'GM5B', 32, 'F', '2010-10-18', 'أشقر', 5, 11, NULL, 17, NULL, 11, 'G0504', NULL, NULL, NULL, 'SAMPLE', NULL, 'SAMPLE', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'بيانات تجريبية - الجيل الثاني', NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(33, 'F005', 'سراج الأب 5', 'Sire05', 33, 'M', '2019-03-15', 'كميت', 5, 11, NULL, 17, NULL, 11, 'F005', 29, 30, 'S-G05-1', 'TATTOO', 'S-G05-2', 'TATTOO', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'مطابق للأبوين', NULL, NULL, '2026-08-26 10:24:24', '2026-09-14 09:54:45'),
(34, 'M005', 'مزن الأم 5', 'Dam05', 34, 'F', '2018-06-20', 'أشهب', 5, 11, NULL, 17, NULL, 11, 'M005', 31, 32, 'S-G05-3', 'TATTOO', 'S-G05-4', 'TATTOO', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'مطابق للأبوين', NULL, NULL, '2026-08-26 10:24:24', '2026-09-14 09:54:45'),
(35, 'R0005', 'شهم حماة', 'ShahmHama', 35, 'M', '2025-02-12', 'ابض واسود', 5, 11, NULL, 17, NULL, 11, '1005', 33, 34, 'S-F05', 'TATTOO', 'S-M05', 'TATTOO', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'خيل رئيسي تجريبي - مطابق للأبوين', NULL, 5, '2026-08-26 10:24:24', '2026-09-14 09:54:45'),
(36, 'G0601', 'برق الجد 6', 'GF6A', 36, 'M', '2011-01-10', 'كميت', 6, 12, NULL, 18, NULL, 12, 'G0601', NULL, NULL, NULL, 'SAMPLE', NULL, 'SAMPLE', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'بيانات تجريبية - الجيل الثاني', NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(37, 'G0602', 'نجمة الجدة 6', 'GM6A', 37, 'F', '2010-04-12', 'أشهب', 6, 12, NULL, 18, NULL, 12, 'G0602', NULL, NULL, NULL, 'SAMPLE', NULL, 'SAMPLE', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'بيانات تجريبية - الجيل الثاني', NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(38, 'G0603', 'شاهين الجد 6', 'GF6B', 38, 'M', '2010-08-08', 'أدهم', 6, 12, NULL, 18, NULL, 12, 'G0603', NULL, NULL, NULL, 'SAMPLE', NULL, 'SAMPLE', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'بيانات تجريبية - الجيل الثاني', NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(39, 'G0604', 'وردة الجدة 6', 'GM6B', 39, 'F', '2009-10-18', 'أشقر', 6, 12, NULL, 18, NULL, 12, 'G0604', NULL, NULL, NULL, 'SAMPLE', NULL, 'SAMPLE', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'بيانات تجريبية - الجيل الثاني', NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(40, 'F006', 'سراج الأب 6', 'Sire06', 40, 'M', '2018-03-15', 'كميت', 6, 12, NULL, 18, NULL, 12, 'F006', 36, 37, 'S-G06-1', 'TATTOO', 'S-G06-2', 'TATTOO', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'مطابق للأبوين', NULL, NULL, '2026-08-26 10:24:24', '2026-09-14 09:54:45'),
(41, 'M006', 'مزن الأم 6', 'Dam06', 41, 'F', '2017-06-20', 'أشهب', 6, 12, NULL, 18, NULL, 12, 'M006', 38, 39, 'S-G06-3', 'TATTOO', 'S-G06-4', 'TATTOO', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'مطابق للأبوين', NULL, NULL, '2026-08-26 10:24:24', '2026-09-14 09:54:45'),
(42, 'R0006', 'مها الساحل', 'MahaCoast', 42, 'F', '2024-10-01', 'ابيض', 6, 12, NULL, 18, NULL, 12, '1006', 40, 41, 'S-F06', 'TATTOO', 'S-M06', 'TATTOO', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'خيل رئيسي تجريبي - مطابق للأبوين', NULL, 5, '2026-08-26 10:24:24', '2026-09-14 09:54:45'),
(43, 'G0701', 'برق الجد 7', 'GF7A', 43, 'M', '2011-01-10', 'كميت', 7, 7, NULL, 19, NULL, 13, 'G0701', NULL, NULL, NULL, 'SAMPLE', NULL, 'SAMPLE', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'بيانات تجريبية - الجيل الثاني', NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(44, 'G0702', 'نجمة الجدة 7', 'GM7A', 44, 'F', '2010-04-12', 'أشهب', 7, 7, NULL, 19, NULL, 13, 'G0702', NULL, NULL, NULL, 'SAMPLE', NULL, 'SAMPLE', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'بيانات تجريبية - الجيل الثاني', NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(45, 'G0703', 'شاهين الجد 7', 'GF7B', 45, 'M', '2010-08-08', 'أدهم', 7, 7, NULL, 19, NULL, 13, 'G0703', NULL, NULL, NULL, 'SAMPLE', NULL, 'SAMPLE', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'بيانات تجريبية - الجيل الثاني', NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(46, 'G0704', 'وردة الجدة 7', 'GM7B', 46, 'F', '2009-10-18', 'أشقر', 7, 7, NULL, 19, NULL, 13, 'G0704', NULL, NULL, NULL, 'SAMPLE', NULL, 'SAMPLE', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'بيانات تجريبية - الجيل الثاني', NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(47, 'F007', 'سراج الأب 7', 'Sire07', 47, 'M', '2018-03-15', 'كميت', 7, 7, NULL, 19, NULL, 13, 'F007', 43, 44, 'S-G07-1', 'TATTOO', 'S-G07-2', 'TATTOO', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'مطابق للأبوين', NULL, NULL, '2026-08-26 10:24:24', '2026-09-14 09:54:45'),
(48, 'M007', 'مزن الأم 7', 'Dam07', 48, 'F', '2017-06-20', 'أشهب', 7, 7, NULL, 19, NULL, 13, 'M007', 45, 46, 'S-G07-3', 'TATTOO', 'S-G07-4', 'TATTOO', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'مطابق للأبوين', NULL, NULL, '2026-08-26 10:24:24', '2026-09-14 09:54:45'),
(49, 'R0007', 'سلطان طرطوس', 'SultanTartus', 49, 'M', '2024-04-18', 'بني', 7, 7, NULL, 19, NULL, 13, '1007', 47, 48, 'S-F07', 'TATTOO', 'S-M07', 'TATTOO', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'خيل رئيسي تجريبي - مطابق للأبوين', NULL, 5, '2026-08-26 10:24:24', '2026-09-14 09:54:45'),
(50, 'G0801', 'برق الجد 8', 'GF8A', 50, 'M', '2010-01-10', 'كميت', 13, 8, NULL, 20, NULL, 14, 'G0801', NULL, NULL, NULL, 'SAMPLE', NULL, 'SAMPLE', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'بيانات تجريبية - الجيل الثاني', NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(51, 'G0802', 'نجمة الجدة 8', 'GM8A', 51, 'F', '2009-04-12', 'أشهب', 13, 8, NULL, 20, NULL, 14, 'G0802', NULL, NULL, NULL, 'SAMPLE', NULL, 'SAMPLE', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'بيانات تجريبية - الجيل الثاني', NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(52, 'G0803', 'شاهين الجد 8', 'GF8B', 52, 'M', '2009-08-08', 'أدهم', 13, 8, NULL, 20, NULL, 14, 'G0803', NULL, NULL, NULL, 'SAMPLE', NULL, 'SAMPLE', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'بيانات تجريبية - الجيل الثاني', NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(53, 'G0804', 'وردة الجدة 8', 'GM8B', 53, 'F', '2008-10-18', 'أشقر', 13, 8, NULL, 20, NULL, 14, 'G0804', NULL, NULL, NULL, 'SAMPLE', NULL, 'SAMPLE', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'بيانات تجريبية - الجيل الثاني', NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(54, 'F008', 'سراج الأب 8', 'Sire08', 54, 'M', '2017-03-15', 'كميت', 13, 8, NULL, 20, NULL, 14, 'F008', 50, 51, 'S-G08-1', 'TATTOO', 'S-G08-2', 'TATTOO', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'مطابق للأبوين', NULL, NULL, '2026-08-26 10:24:24', '2026-09-14 09:54:45'),
(55, 'M008', 'مزن الأم 8', 'Dam08', 55, 'F', '2016-06-20', 'أشهب', 13, 8, NULL, 20, NULL, 14, 'M008', 52, 53, 'S-G08-3', 'TATTOO', 'S-G08-4', 'TATTOO', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'مطابق للأبوين', NULL, NULL, '2026-08-26 10:24:24', '2026-09-14 09:54:45'),
(56, 'R0008', 'جوهرة حوران', 'JawharaHoran', 56, 'F', '2023-11-11', 'أسود', 13, 8, NULL, 20, NULL, 14, '1008', 54, 55, 'S-F08', 'TATTOO', 'S-M08', 'TATTOO', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'خيل رئيسي تجريبي - مطابق للأبوين', NULL, 5, '2026-08-26 10:24:24', '2026-09-14 09:54:45'),
(57, 'G0901', 'برق الجد 9', 'GF9A', 57, 'M', '2009-01-10', 'كميت', 12, 9, NULL, 21, NULL, 15, 'G0901', NULL, NULL, NULL, 'SAMPLE', NULL, 'SAMPLE', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'بيانات تجريبية - الجيل الثاني', NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(58, 'G0902', 'نجمة الجدة 9', 'GM9A', 58, 'F', '2008-04-12', 'أشهب', 12, 9, NULL, 21, NULL, 15, 'G0902', NULL, NULL, NULL, 'SAMPLE', NULL, 'SAMPLE', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'بيانات تجريبية - الجيل الثاني', NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(59, 'G0903', 'شاهين الجد 9', 'GF9B', 59, 'M', '2008-08-08', 'أدهم', 12, 9, NULL, 21, NULL, 15, 'G0903', NULL, NULL, NULL, 'SAMPLE', NULL, 'SAMPLE', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'بيانات تجريبية - الجيل الثاني', NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(60, 'G0904', 'وردة الجدة 9', 'GM9B', 60, 'F', '2007-10-18', 'أشقر', 12, 9, NULL, 21, NULL, 15, 'G0904', NULL, NULL, NULL, 'SAMPLE', NULL, 'SAMPLE', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'بيانات تجريبية - الجيل الثاني', NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:25'),
(61, 'F009', 'سراج الأب 9', 'Sire09', 61, 'M', '2016-03-15', 'كميت', 12, 9, NULL, 21, NULL, 15, 'F009', 57, 58, 'S-G09-1', 'TATTOO', 'S-G09-2', 'TATTOO', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'مطابق للأبوين', NULL, NULL, '2026-08-26 10:24:25', '2026-09-14 09:54:45'),
(62, 'M009', 'مزن الأم 9', 'Dam09', 62, 'F', '2015-06-20', 'أشهب', 12, 9, NULL, 21, NULL, 15, 'M009', 59, 60, 'S-G09-3', 'TATTOO', 'S-G09-4', 'TATTOO', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'مطابق للأبوين', NULL, NULL, '2026-08-26 10:24:25', '2026-09-14 09:54:45'),
(63, 'R0009', 'صقر الجبل', 'SaqrJabal', 63, 'M', '2022-12-25', 'أبيض واسود', 12, 9, NULL, 21, NULL, 15, '1009', 61, 62, 'S-F09', 'TATTOO', 'S-M09', 'TATTOO', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'خيل رئيسي تجريبي - مطابق للأبوين', NULL, 5, '2026-08-26 10:24:25', '2026-09-14 09:54:45'),
(64, 'G1001', 'برق الجد 10', 'GF10A', 64, 'M', '2008-01-10', 'كميت', 14, 10, NULL, 22, NULL, 16, 'G1001', NULL, NULL, NULL, 'SAMPLE', NULL, 'SAMPLE', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'بيانات تجريبية - الجيل الثاني', NULL, NULL, '2026-08-26 10:24:25', '2026-08-26 10:24:25'),
(65, 'G1002', 'نجمة الجدة 10', 'GM10A', 65, 'F', '2007-04-12', 'أشهب', 14, 10, NULL, 22, NULL, 16, 'G1002', NULL, NULL, NULL, 'SAMPLE', NULL, 'SAMPLE', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'بيانات تجريبية - الجيل الثاني', NULL, NULL, '2026-08-26 10:24:25', '2026-08-26 10:24:25'),
(66, 'G1003', 'شاهين الجد 10', 'GF10B', 66, 'M', '2007-08-08', 'أدهم', 14, 10, NULL, 22, NULL, 16, 'G1003', NULL, NULL, NULL, 'SAMPLE', NULL, 'SAMPLE', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'بيانات تجريبية - الجيل الثاني', NULL, NULL, '2026-08-26 10:24:25', '2026-08-26 10:24:25'),
(67, 'G1004', 'وردة الجدة 10', 'GM10B', 67, 'F', '2006-10-18', 'أشقر', 14, 10, NULL, 22, NULL, 16, 'G1004', NULL, NULL, NULL, 'SAMPLE', NULL, 'SAMPLE', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'بيانات تجريبية - الجيل الثاني', NULL, NULL, '2026-08-26 10:24:25', '2026-08-26 10:24:25'),
(68, 'F010', 'سراج الأب 10', 'Sire10', 68, 'M', '2015-03-15', 'كميت', 14, 10, NULL, 22, NULL, 16, 'F010', 64, 65, 'S-G10-1', 'TATTOO', 'S-G10-2', 'TATTOO', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'مطابق للأبوين', NULL, NULL, '2026-08-26 10:24:25', '2026-09-14 09:54:45'),
(69, 'M010', 'مزن الأم 10', 'Dam10', 69, 'F', '2014-06-20', 'أشهب', 14, 10, NULL, 22, NULL, 16, 'M010', 66, 67, 'S-G10-3', 'TATTOO', 'S-G10-4', 'TATTOO', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'مطابق للأبوين', NULL, NULL, '2026-08-26 10:24:25', '2026-09-14 09:54:45'),
(70, 'R0010', 'رند الجولان', 'RandGolan', 70, 'F', '2021-05-10', 'أسود', 14, 10, NULL, 22, NULL, 16, '1010', 68, 69, 'S-F10', 'TATTOO', 'S-M10', 'TATTOO', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'خيل رئيسي تجريبي - مطابق للأبوين', NULL, 5, '2026-08-26 10:24:25', '2026-09-14 09:54:45'),
(71, 'G1101', 'برق الجد 11', 'GF11A', 71, 'M', '2006-01-10', 'كميت', 8, 11, NULL, 23, NULL, 17, 'G1101', NULL, NULL, NULL, 'SAMPLE', NULL, 'SAMPLE', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'بيانات تجريبية - الجيل الثاني', NULL, NULL, '2026-08-26 10:24:25', '2026-08-26 10:24:25'),
(72, 'G1102', 'نجمة الجدة 11', 'GM11A', 72, 'F', '2005-04-12', 'أشهب', 8, 11, NULL, 23, NULL, 17, 'G1102', NULL, NULL, NULL, 'SAMPLE', NULL, 'SAMPLE', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'بيانات تجريبية - الجيل الثاني', NULL, NULL, '2026-08-26 10:24:25', '2026-08-26 10:24:25'),
(73, 'G1103', 'شاهين الجد 11', 'GF11B', 73, 'M', '2005-08-08', 'أدهم', 8, 11, NULL, 23, NULL, 17, 'G1103', NULL, NULL, NULL, 'SAMPLE', NULL, 'SAMPLE', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'بيانات تجريبية - الجيل الثاني', NULL, NULL, '2026-08-26 10:24:25', '2026-08-26 10:24:25'),
(74, 'G1104', 'وردة الجدة 11', 'GM11B', 74, 'F', '2004-10-18', 'أشقر', 8, 11, NULL, 23, NULL, 17, 'G1104', NULL, NULL, NULL, 'SAMPLE', NULL, 'SAMPLE', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'بيانات تجريبية - الجيل الثاني', NULL, NULL, '2026-08-26 10:24:25', '2026-08-26 10:24:25'),
(75, 'F011', 'سراج الأب 11', 'Sire11', 75, 'M', '2013-03-15', 'كميت', 8, 11, NULL, 23, NULL, 17, 'F011', 71, 72, 'S-G11-1', 'TATTOO', 'S-G11-2', 'TATTOO', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'مطابق للأبوين', NULL, NULL, '2026-08-26 10:24:25', '2026-09-14 09:54:45'),
(76, 'M011', 'مزن الأم 11', 'Dam11', 76, 'F', '2012-06-20', 'أشهب', 8, 11, NULL, 23, NULL, 17, 'M011', 73, 74, 'S-G11-3', 'TATTOO', 'S-G11-4', 'TATTOO', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'مطابق للأبوين', NULL, NULL, '2026-08-26 10:24:25', '2026-09-14 09:54:45'),
(77, 'R0011', 'هيثم الزيتون', 'HaithamOlive', 77, 'M', '2019-08-19', 'بني غامق', 8, 11, NULL, 23, NULL, 17, '1011', 75, 76, 'S-F11', 'TATTOO', 'S-M11', 'TATTOO', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'خيل رئيسي تجريبي - مطابق للأبوين', NULL, 5, '2026-08-26 10:24:25', '2026-09-14 09:54:45'),
(78, 'G1201', 'برق الجد 12', 'GF12A', 78, 'M', '2003-01-10', 'كميت', 11, 12, NULL, 24, NULL, 18, 'G1201', NULL, NULL, NULL, 'SAMPLE', NULL, 'SAMPLE', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'بيانات تجريبية - الجيل الثاني', NULL, 1, '2026-08-26 10:24:25', '2026-09-27 13:44:38'),
(79, 'G1202', 'نجمة الجدة 12', 'GM12A', 79, 'F', '2002-04-12', 'أشهب', 11, 12, NULL, 24, NULL, 18, 'G1202', NULL, NULL, NULL, 'SAMPLE', NULL, 'SAMPLE', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'بيانات تجريبية - الجيل الثاني', NULL, NULL, '2026-08-26 10:24:25', '2026-08-26 10:24:25'),
(80, 'G1203', 'شاهين الجد 12', 'GF12B', 80, 'M', '2002-08-08', 'أدهم', 11, 12, NULL, 24, NULL, 18, 'G1203', NULL, NULL, NULL, 'SAMPLE', NULL, 'SAMPLE', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'بيانات تجريبية - الجيل الثاني', NULL, NULL, '2026-08-26 10:24:25', '2026-08-26 10:24:25'),
(81, 'G1204', 'وردة الجدة 12', 'GM12B', 81, 'F', '2001-10-18', 'أشقر', 11, 12, NULL, 24, NULL, 18, 'G1204', NULL, NULL, NULL, 'SAMPLE', NULL, 'SAMPLE', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'بيانات تجريبية - الجيل الثاني', NULL, 1, '2026-08-26 10:24:25', '2026-09-10 11:13:47'),
(82, 'F012', 'سراج الأب 12', 'Sire12', 82, 'M', '2010-03-15', 'كميت', 11, 12, NULL, 24, NULL, 18, 'F012', 78, 79, 'S-G12-1', 'TATTOO', 'S-G12-2', 'TATTOO', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'مطابق للأبوين', NULL, 1, '2026-08-26 10:24:25', '2026-09-27 13:44:38'),
(83, 'M012', 'مزن الأم 12', 'Dam12', 83, 'F', '2009-06-20', 'أشهب', 11, 12, NULL, 24, NULL, 18, 'M012', 80, 81, 'S-G12-3', 'TATTOO', 'S-G12-4', 'TATTOO', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'مطابق للأبوين', NULL, 1, '2026-08-26 10:24:25', '2026-09-14 09:54:45'),
(84, 'R0012', 'نور الجزيرة', 'NoorJazira', 84, 'F', '2016-03-03', 'أسود', 11, 12, NULL, 24, NULL, 18, '1012', 82, 83, 'S-F12', 'TATTOO', 'S-M12', 'TATTOO', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, 'خيل رئيسي تجريبي - مطابق للأبوين', NULL, 1, '2026-08-26 10:24:25', '2026-09-14 09:54:45'),
(85, '10', 'ريم', 'Reem', 85, 'F', '2025-10-10', 'اسود', 1, 10, '76000100001300', 15, NULL, 17, '1300', 7, 28, 'SROOT001', 'TATTOO', 'SROOT004', 'TATTOO', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'TATTOOED', 0, NULL, 1, 1, '2026-09-08 12:39:21', '2026-09-30 20:54:48'),
(86, '20', 'سراب', 'Srab', 86, 'M', '2022-02-10', 'اسود', 2, 7, NULL, 13, NULL, 7, NULL, 12, 6, 'S-F02', 'SAMPLE', NULL, 'TATTOO', 'B', 'ARABIC', 'SAMPLE_REGISTERED', 'NOT_TATTOOED', 0, NULL, 2, 1, '2026-09-14 10:01:17', '2026-09-14 10:24:36'),
(87, '20', 'سرااب', 'Sraab', 87, 'F', '2024-02-10', 'اسود', 13, 12, NULL, 28, 1, 8, NULL, 78, 84, 'S-G12-1', 'SAMPLE', 'SROOT012', 'TATTOO', 'A', 'ARABIC', 'SAMPLE_REGISTERED', 'NOT_TATTOOED', 0, NULL, 2, 2, '2026-09-14 10:31:47', '2026-09-29 08:36:28'),
(88, NULL, 'مهاا', 'Mhaa', NULL, 'F', '2024-11-11', 'أحمر', 1, 8, NULL, 17, NULL, 8, NULL, NULL, 14, NULL, 'SAMPLE', 'SROOT002', 'TATTOO', 'A', 'ARABIC', 'WAITING_SAMPLE', 'NOT_TATTOOED', 0, NULL, 2, 2, '2026-09-24 10:11:49', '2026-09-24 10:11:49'),
(89, '12', 'خيل', 'Khyl', 88, 'M', '2026-01-25', 'أشقر', 4, 12, NULL, 28, 2, 8, NULL, 7, 87, 'SROOT001', 'TATTOO', '1420', 'SAMPLE', 'A', 'ARABIC_NATIONAL', 'SAMPLE_REGISTERED', 'NOT_TATTOOED', 0, NULL, 2, 1, '2026-09-29 12:15:29', '2026-09-29 12:26:25'),
(90, NULL, 'قمر', 'Qmr', NULL, 'M', '2026-12-08', 'أحمر', 13, 8, NULL, 27, 3, 8, NULL, 7, 14, 'SROOT001', 'TATTOO', 'SROOT002', 'TATTOO', NULL, 'ARABIC_NATIONAL', 'WAITING_SAMPLE', 'NOT_TATTOOED', 0, NULL, 2, 2, '2026-12-14 12:33:37', '2026-12-14 12:33:37');

-- --------------------------------------------------------

--
-- Table structure for table `horse_breeders`
--

CREATE TABLE `horse_breeders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `breeder_id` bigint(20) UNSIGNED NOT NULL,
  `horse_id` bigint(20) UNSIGNED NOT NULL,
  `sample_number_snapshot` varchar(50) DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `horse_breeders`
--

INSERT INTO `horse_breeders` (`id`, `breeder_id`, `horse_id`, `sample_number_snapshot`, `created_by`, `created_at`) VALUES
(14, 7, 1, 'S-G01-1', NULL, '2026-08-26 10:24:24'),
(15, 7, 2, 'S-G01-2', NULL, '2026-08-26 10:24:24'),
(16, 7, 3, 'S-G01-3', NULL, '2026-08-26 10:24:24'),
(17, 7, 4, 'S-G01-4', NULL, '2026-08-26 10:24:24'),
(18, 7, 5, 'S-F01', NULL, '2026-08-26 10:24:24'),
(19, 7, 6, 'S-M01', NULL, '2026-08-26 10:24:24'),
(20, 7, 7, '100', NULL, '2026-08-26 10:24:24'),
(21, 8, 8, 'S-G02-1', NULL, '2026-08-26 10:24:24'),
(22, 8, 9, 'S-G02-2', NULL, '2026-08-26 10:24:24'),
(23, 8, 10, 'S-G02-3', NULL, '2026-08-26 10:24:24'),
(24, 8, 11, 'S-G02-4', NULL, '2026-08-26 10:24:24'),
(25, 8, 12, 'S-F02', NULL, '2026-08-26 10:24:24'),
(26, 8, 13, 'S-M02', NULL, '2026-08-26 10:24:24'),
(27, 8, 14, '200', NULL, '2026-08-26 10:24:24'),
(28, 9, 15, 'S-G03-1', NULL, '2026-08-26 10:24:24'),
(29, 9, 16, 'S-G03-2', NULL, '2026-08-26 10:24:24'),
(30, 9, 17, 'S-G03-3', NULL, '2026-08-26 10:24:24'),
(31, 9, 18, 'S-G03-4', NULL, '2026-08-26 10:24:24'),
(32, 9, 19, 'S-F03', NULL, '2026-08-26 10:24:24'),
(33, 9, 20, 'S-M03', NULL, '2026-08-26 10:24:24'),
(34, 9, 21, 'SROOT003', NULL, '2026-08-26 10:24:24'),
(35, 10, 22, 'S-G04-1', NULL, '2026-08-26 10:24:24'),
(36, 10, 23, 'S-G04-2', NULL, '2026-08-26 10:24:24'),
(37, 10, 24, 'S-G04-3', NULL, '2026-08-26 10:24:24'),
(38, 10, 25, 'S-G04-4', NULL, '2026-08-26 10:24:24'),
(39, 10, 26, 'S-F04', NULL, '2026-08-26 10:24:24'),
(40, 10, 27, 'S-M04', NULL, '2026-08-26 10:24:24'),
(41, 10, 28, 'SROOT004', NULL, '2026-08-26 10:24:24'),
(42, 11, 29, 'S-G05-1', NULL, '2026-08-26 10:24:24'),
(43, 11, 30, 'S-G05-2', NULL, '2026-08-26 10:24:24'),
(44, 11, 31, 'S-G05-3', NULL, '2026-08-26 10:24:24'),
(45, 11, 32, 'S-G05-4', NULL, '2026-08-26 10:24:24'),
(46, 11, 33, 'S-F05', NULL, '2026-08-26 10:24:24'),
(47, 11, 34, 'S-M05', NULL, '2026-08-26 10:24:24'),
(48, 11, 35, 'SROOT005', NULL, '2026-08-26 10:24:24'),
(49, 12, 36, 'S-G06-1', NULL, '2026-08-26 10:24:24'),
(50, 12, 37, 'S-G06-2', NULL, '2026-08-26 10:24:24'),
(51, 12, 38, 'S-G06-3', NULL, '2026-08-26 10:24:24'),
(52, 12, 39, 'S-G06-4', NULL, '2026-08-26 10:24:24'),
(53, 12, 40, 'S-F06', NULL, '2026-08-26 10:24:24'),
(54, 12, 41, 'S-M06', NULL, '2026-08-26 10:24:24'),
(55, 12, 42, 'SROOT006', NULL, '2026-08-26 10:24:24'),
(56, 13, 43, 'S-G07-1', NULL, '2026-08-26 10:24:24'),
(57, 13, 44, 'S-G07-2', NULL, '2026-08-26 10:24:24'),
(58, 13, 45, 'S-G07-3', NULL, '2026-08-26 10:24:24'),
(59, 13, 46, 'S-G07-4', NULL, '2026-08-26 10:24:24'),
(60, 13, 47, 'S-F07', NULL, '2026-08-26 10:24:24'),
(61, 13, 48, 'S-M07', NULL, '2026-08-26 10:24:24'),
(62, 13, 49, 'SROOT007', NULL, '2026-08-26 10:24:24'),
(63, 14, 50, 'S-G08-1', NULL, '2026-08-26 10:24:24'),
(64, 14, 51, 'S-G08-2', NULL, '2026-08-26 10:24:24'),
(65, 14, 52, 'S-G08-3', NULL, '2026-08-26 10:24:24'),
(66, 14, 53, 'S-G08-4', NULL, '2026-08-26 10:24:24'),
(67, 14, 54, 'S-F08', NULL, '2026-08-26 10:24:24'),
(68, 14, 55, 'S-M08', NULL, '2026-08-26 10:24:24'),
(69, 14, 56, 'SROOT008', NULL, '2026-08-26 10:24:24'),
(70, 15, 57, 'S-G09-1', NULL, '2026-08-26 10:24:24'),
(71, 15, 58, 'S-G09-2', NULL, '2026-08-26 10:24:24'),
(72, 15, 59, 'S-G09-3', NULL, '2026-08-26 10:24:24'),
(73, 15, 60, 'S-G09-4', NULL, '2026-08-26 10:24:25'),
(74, 15, 61, 'S-F09', NULL, '2026-08-26 10:24:25'),
(75, 15, 62, 'S-M09', NULL, '2026-08-26 10:24:25'),
(76, 15, 63, 'SROOT009', NULL, '2026-08-26 10:24:25'),
(77, 16, 64, 'S-G10-1', NULL, '2026-08-26 10:24:25'),
(78, 16, 65, 'S-G10-2', NULL, '2026-08-26 10:24:25'),
(79, 16, 66, 'S-G10-3', NULL, '2026-08-26 10:24:25'),
(80, 16, 67, 'S-G10-4', NULL, '2026-08-26 10:24:25'),
(81, 16, 68, 'S-F10', NULL, '2026-08-26 10:24:25'),
(82, 16, 69, 'S-M10', NULL, '2026-08-26 10:24:25'),
(83, 16, 70, 'SROOT010', NULL, '2026-08-26 10:24:25'),
(84, 17, 71, 'S-G11-1', NULL, '2026-08-26 10:24:25'),
(85, 17, 72, 'S-G11-2', NULL, '2026-08-26 10:24:25'),
(86, 17, 73, 'S-G11-3', NULL, '2026-08-26 10:24:25'),
(87, 17, 74, 'S-G11-4', NULL, '2026-08-26 10:24:25'),
(88, 17, 75, 'S-F11', NULL, '2026-08-26 10:24:25'),
(89, 17, 76, 'S-M11', NULL, '2026-08-26 10:24:25'),
(90, 17, 77, 'SROOT011', NULL, '2026-08-26 10:24:25'),
(91, 18, 78, 'S-G12-1', NULL, '2026-08-26 10:24:25'),
(92, 18, 79, 'S-G12-2', NULL, '2026-08-26 10:24:25'),
(93, 18, 80, 'S-G12-3', NULL, '2026-08-26 10:24:25'),
(94, 18, 81, 'S-G12-4', NULL, '2026-08-26 10:24:25'),
(95, 18, 82, 'S-F12', NULL, '2026-08-26 10:24:25'),
(96, 18, 83, 'S-M12', NULL, '2026-08-26 10:24:25'),
(97, 18, 84, 'SROOT012', NULL, '2026-08-26 10:24:25'),
(98, 17, 85, '1200', 1, '2026-09-08 12:39:21'),
(99, 7, 86, '1400', 1, '2026-09-14 10:24:36'),
(100, 8, 87, '1420', 1, '2026-09-14 10:33:03'),
(101, 8, 89, '12345', 1, '2026-09-29 12:26:25');

-- --------------------------------------------------------

--
-- Table structure for table `horse_images`
--

CREATE TABLE `horse_images` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `horse_id` bigint(20) UNSIGNED NOT NULL,
  `image_url` varchar(500) NOT NULL,
  `status` tinyint(1) DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `horse_images`
--

INSERT INTO `horse_images` (`id`, `horse_id`, `image_url`, `status`, `created_by`, `created_at`) VALUES
(25, 7, 'uploads/horses/horse_7_282328cedb212e8c.jpg', 1, 5, '2026-08-26 10:39:57'),
(26, 7, 'uploads/horses/horse_7_6045d7dee7cae32a.jpg', 1, 5, '2026-08-26 10:39:57'),
(27, 14, 'uploads/horses/horse_14_f3e99262ca3721c0.jpg', 1, 5, '2026-08-26 10:40:38'),
(28, 14, 'uploads/horses/horse_14_15bdd73003586f47.jpg', 1, 5, '2026-08-26 10:40:38'),
(29, 21, 'uploads/horses/horse_21_e9276139e2453a86.jpg', 1, 5, '2026-08-26 10:41:14'),
(30, 21, 'uploads/horses/horse_21_914778c9aaac0531.jpg', 1, 5, '2026-08-26 10:41:14'),
(31, 28, 'uploads/horses/horse_28_0179f2cdef5b337b.jpg', 1, 5, '2026-08-26 10:41:47'),
(32, 28, 'uploads/horses/horse_28_477f782c613399d8.jpg', 1, 5, '2026-08-26 10:41:47'),
(33, 35, 'uploads/horses/horse_35_d388c65fc372741c.jpg', 1, 5, '2026-08-26 10:42:25'),
(34, 35, 'uploads/horses/horse_35_8661e263935a924d.jpg', 1, 5, '2026-08-26 10:42:25'),
(35, 42, 'uploads/horses/horse_42_5f45ba47a6504c5d.jpg', 1, 5, '2026-08-26 10:42:58'),
(36, 42, 'uploads/horses/horse_42_9098677688a2b184.jpg', 1, 5, '2026-08-26 10:42:58'),
(37, 49, 'uploads/horses/horse_49_17d94e920e199b68.jpg', 1, 5, '2026-08-26 10:43:30'),
(38, 49, 'uploads/horses/horse_49_c1605912818f9c6f.jpg', 1, 5, '2026-08-26 10:43:30'),
(39, 56, 'uploads/horses/horse_56_2664813dc5d73699.jpg', 1, 5, '2026-08-26 10:44:04'),
(40, 56, 'uploads/horses/horse_56_934a6abacec41d47.jpg', 1, 5, '2026-08-26 10:44:04'),
(41, 70, 'uploads/horses/horse_70_479003ad80a009bf.jpg', 1, 5, '2026-08-26 10:44:40'),
(42, 70, 'uploads/horses/horse_70_b25e5aab19669e55.jpg', 1, 5, '2026-08-26 10:44:40'),
(43, 63, 'uploads/horses/horse_63_6a23a4d7541df7bd.jpg', 1, 5, '2026-08-26 10:45:37'),
(44, 63, 'uploads/horses/horse_63_ce35131200e5d927.jpg', 1, 5, '2026-08-26 10:45:37'),
(45, 77, 'uploads/horses/horse_77_298668653c2e553d.jpg', 1, 5, '2026-08-26 10:47:23'),
(46, 77, 'uploads/horses/horse_77_f12531a918a4e2f6.jpg', 1, 5, '2026-08-26 10:47:23'),
(47, 84, 'uploads/horses/horse_84_0cd546ae17ca77cd.jpg', 1, 5, '2026-08-26 10:48:22'),
(48, 84, 'uploads/horses/horse_84_d9be789f0d77eaf6.jpg', 1, 5, '2026-08-26 10:48:22'),
(49, 85, 'uploads/horses/horse_85_0_59a3ea4e90ca37ec.jpg', 0, NULL, '2026-09-08 12:39:21'),
(50, 85, 'uploads/horses/horse_85_1_97377bcf718f3958.jpg', 1, NULL, '2026-09-08 12:39:21'),
(51, 86, 'uploads/horses/horse_86_0_fb460d457400034e.jpg', 0, 2, '2026-09-14 10:01:17'),
(52, 86, 'uploads/horses/horse_86_1_f58fb62d7cb49e32.jpg', 1, 2, '2026-09-14 10:01:17'),
(53, 87, 'uploads/horses/horse_87_0_59a1062a7fcbae64.jpg', 0, 2, '2026-09-14 10:31:47'),
(54, 87, 'uploads/horses/horse_87_1_45b4b0d437477a96.jpg', 1, 2, '2026-09-14 10:31:47'),
(55, 88, 'uploads/horses/horse_88_0_2dbc1be172113f66.jpg', 0, 2, '2026-09-24 10:11:49'),
(56, 88, 'uploads/horses/horse_88_1_d99407bdca2f271b.jpg', 1, 2, '2026-09-24 10:11:49'),
(57, 88, 'uploads/horses/horse_88_1_5ad7c2f8183a0821.jpg', 1, 2, '2026-09-24 10:11:49'),
(58, 89, 'uploads/horses/horse_89_0_99a47d771d5d7fe1.jpg', 0, 2, '2026-09-29 12:15:29'),
(59, 89, 'uploads/horses/horse_89_1_91e84714f1e1e4a4.jpg', 1, 2, '2026-09-29 12:15:29'),
(60, 90, 'uploads/horses/horse_90_0_b71a76dc69c25d50.jpg', 0, 2, '2026-12-14 12:33:37'),
(61, 90, 'uploads/horses/horse_90_1_a8258ee542267419.jpg', 1, 2, '2026-12-14 12:33:37');

-- --------------------------------------------------------

--
-- Table structure for table `horse_name_changes`
--

CREATE TABLE `horse_name_changes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `horse_id` bigint(20) UNSIGNED NOT NULL,
  `tattoo_number` varchar(100) NOT NULL,
  `old_arabic_name` varchar(150) NOT NULL,
  `new_arabic_name` varchar(150) NOT NULL,
  `old_english_name` varchar(17) NOT NULL,
  `new_english_name` varchar(17) NOT NULL,
  `old_governorate_id` tinyint(3) UNSIGNED NOT NULL,
  `new_governorate_id` tinyint(3) UNSIGNED NOT NULL,
  `request_date` date NOT NULL,
  `receipt_number` varchar(100) NOT NULL,
  `official_book_number` varchar(100) NOT NULL,
  `notes` text DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `horse_name_changes`
--

INSERT INTO `horse_name_changes` (`id`, `horse_id`, `tattoo_number`, `old_arabic_name`, `new_arabic_name`, `old_english_name`, `new_english_name`, `old_governorate_id`, `new_governorate_id`, `request_date`, `receipt_number`, `official_book_number`, `notes`, `created_by`, `created_at`) VALUES
(1, 7, '1001', 'نجم الشام', 'نجم', 'NajmAlsham', 'Najm', 1, 1, '2026-09-28', '1234', '12', NULL, 5, '2026-09-28 12:24:38'),
(2, 7, '1001', 'نجم', 'نجم', 'Najm', 'Najm', 1, 5, '2026-09-28', '1234', '12', NULL, 5, '2026-09-28 12:24:47'),
(3, 85, '1300', 'مها', 'ريم', 'mahaa', 'Reem', 1, 1, '2026-09-30', '100', '1', 'عينة مطابقة', 5, '2026-09-30 20:16:02');

-- --------------------------------------------------------

--
-- Table structure for table `horse_ownership_history`
--

CREATE TABLE `horse_ownership_history` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `horse_id` bigint(20) UNSIGNED NOT NULL,
  `owner_id` bigint(20) UNSIGNED NOT NULL,
  `sample_number_snapshot` varchar(50) DEFAULT NULL,
  `tattoo_number_snapshot` varchar(100) DEFAULT NULL,
  `ownership_date` date NOT NULL,
  `ownership_end_date` date DEFAULT NULL,
  `procedure_image` varchar(500) DEFAULT NULL,
  `new_governorate_id` bigint(20) UNSIGNED DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `horse_ownership_history`
--

INSERT INTO `horse_ownership_history` (`id`, `horse_id`, `owner_id`, `sample_number_snapshot`, `tattoo_number_snapshot`, `ownership_date`, `ownership_end_date`, `procedure_image`, `new_governorate_id`, `notes`, `created_by`, `created_at`) VALUES
(18, 1, 13, 'S-G01-1', NULL, '2013-01-10', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:24'),
(19, 2, 13, 'S-G01-2', NULL, '2012-04-12', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:24'),
(20, 3, 13, 'S-G01-3', NULL, '2012-08-08', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:24'),
(21, 4, 13, 'S-G01-4', NULL, '2011-10-18', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:24'),
(22, 5, 13, 'S-F01', NULL, '2020-03-15', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:24'),
(23, 6, 13, 'S-M01', NULL, '2019-06-20', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:24'),
(24, 7, 13, 'SROOT001', NULL, '2026-02-10', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:24'),
(25, 8, 14, 'S-G02-1', NULL, '2013-01-10', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:24'),
(26, 9, 14, 'S-G02-2', NULL, '2012-04-12', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:24'),
(27, 10, 14, 'S-G02-3', NULL, '2012-08-08', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:24'),
(28, 11, 14, 'S-G02-4', NULL, '2011-10-18', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:24'),
(29, 12, 14, 'S-F02', NULL, '2020-03-15', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:24'),
(30, 13, 14, 'S-M02', NULL, '2019-06-20', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:24'),
(31, 14, 14, 'SROOT002', NULL, '2026-01-05', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:24'),
(32, 15, 15, 'S-G03-1', NULL, '2012-01-10', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:24'),
(33, 16, 15, 'S-G03-2', NULL, '2011-04-12', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:24'),
(34, 17, 15, 'S-G03-3', NULL, '2011-08-08', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:24'),
(35, 18, 15, 'S-G03-4', NULL, '2010-10-18', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:24'),
(36, 19, 15, 'S-F03', NULL, '2019-03-15', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:24'),
(37, 20, 15, 'S-M03', NULL, '2018-06-20', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:24'),
(38, 21, 15, 'SROOT003', NULL, '2025-11-20', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:24'),
(39, 22, 16, 'S-G04-1', NULL, '2012-01-10', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:24'),
(40, 23, 16, 'S-G04-2', NULL, '2011-04-12', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:24'),
(41, 24, 16, 'S-G04-3', NULL, '2011-08-08', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:24'),
(42, 25, 16, 'S-G04-4', NULL, '2010-10-18', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:24'),
(43, 26, 16, 'S-F04', NULL, '2019-03-15', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:24'),
(44, 27, 16, 'S-M04', NULL, '2018-06-20', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:24'),
(45, 28, 16, 'SROOT004', NULL, '2025-05-15', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:24'),
(46, 29, 17, 'S-G05-1', NULL, '2012-01-10', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:24'),
(47, 30, 17, 'S-G05-2', NULL, '2011-04-12', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:24'),
(48, 31, 17, 'S-G05-3', NULL, '2011-08-08', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:24'),
(49, 32, 17, 'S-G05-4', NULL, '2010-10-18', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:24'),
(50, 33, 17, 'S-F05', NULL, '2019-03-15', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:24'),
(51, 34, 17, 'S-M05', NULL, '2018-06-20', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:24'),
(52, 35, 17, 'SROOT005', NULL, '2025-02-12', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:24'),
(53, 36, 18, 'S-G06-1', NULL, '2011-01-10', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:24'),
(54, 37, 18, 'S-G06-2', NULL, '2010-04-12', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:24'),
(55, 38, 18, 'S-G06-3', NULL, '2010-08-08', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:24'),
(56, 39, 18, 'S-G06-4', NULL, '2009-10-18', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:24'),
(57, 40, 18, 'S-F06', NULL, '2018-03-15', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:24'),
(58, 41, 18, 'S-M06', NULL, '2017-06-20', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:24'),
(59, 42, 18, 'SROOT006', NULL, '2024-10-01', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:24'),
(60, 43, 19, 'S-G07-1', NULL, '2011-01-10', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:24'),
(61, 44, 19, 'S-G07-2', NULL, '2010-04-12', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:24'),
(62, 45, 19, 'S-G07-3', NULL, '2010-08-08', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:24'),
(63, 46, 19, 'S-G07-4', NULL, '2009-10-18', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:24'),
(64, 47, 19, 'S-F07', NULL, '2018-03-15', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:24'),
(65, 48, 19, 'S-M07', NULL, '2017-06-20', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:24'),
(66, 49, 19, 'SROOT007', NULL, '2024-04-18', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:24'),
(67, 50, 20, 'S-G08-1', NULL, '2010-01-10', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:24'),
(68, 51, 20, 'S-G08-2', NULL, '2009-04-12', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:24'),
(69, 52, 20, 'S-G08-3', NULL, '2009-08-08', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:24'),
(70, 53, 20, 'S-G08-4', NULL, '2008-10-18', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:24'),
(71, 54, 20, 'S-F08', NULL, '2017-03-15', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:24'),
(72, 55, 20, 'S-M08', NULL, '2016-06-20', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:24'),
(73, 56, 20, 'SROOT008', NULL, '2023-11-11', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:24'),
(74, 57, 21, 'S-G09-1', NULL, '2009-01-10', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:24'),
(75, 58, 21, 'S-G09-2', NULL, '2008-04-12', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:24'),
(76, 59, 21, 'S-G09-3', NULL, '2008-08-08', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:24'),
(77, 60, 21, 'S-G09-4', NULL, '2007-10-18', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:25'),
(78, 61, 21, 'S-F09', NULL, '2016-03-15', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:25'),
(79, 62, 21, 'S-M09', NULL, '2015-06-20', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:25'),
(80, 63, 21, 'SROOT009', NULL, '2022-12-25', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:25'),
(81, 64, 22, 'S-G10-1', NULL, '2008-01-10', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:25'),
(82, 65, 22, 'S-G10-2', NULL, '2007-04-12', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:25'),
(83, 66, 22, 'S-G10-3', NULL, '2007-08-08', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:25'),
(84, 67, 22, 'S-G10-4', NULL, '2006-10-18', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:25'),
(85, 68, 22, 'S-F10', NULL, '2015-03-15', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:25'),
(86, 69, 22, 'S-M10', NULL, '2014-06-20', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:25'),
(87, 70, 22, 'SROOT010', NULL, '2021-05-10', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:25'),
(88, 71, 23, 'S-G11-1', NULL, '2006-01-10', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:25'),
(89, 72, 23, 'S-G11-2', NULL, '2005-04-12', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:25'),
(90, 73, 23, 'S-G11-3', NULL, '2005-08-08', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:25'),
(91, 74, 23, 'S-G11-4', NULL, '2004-10-18', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:25'),
(92, 75, 23, 'S-F11', NULL, '2013-03-15', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:25'),
(93, 76, 23, 'S-M11', NULL, '2012-06-20', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:25'),
(94, 77, 23, 'SROOT011', NULL, '2019-08-19', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:25'),
(95, 78, 24, 'S-G12-1', NULL, '2003-01-10', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:25'),
(96, 79, 24, 'S-G12-2', NULL, '2002-04-12', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:25'),
(97, 80, 24, 'S-G12-3', NULL, '2002-08-08', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:25'),
(98, 81, 24, 'S-G12-4', NULL, '2001-10-18', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:25'),
(99, 82, 24, 'S-F12', NULL, '2010-03-15', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:25'),
(100, 83, 24, 'S-M12', NULL, '2009-06-20', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:25'),
(101, 84, 24, 'SROOT012', NULL, '2016-03-03', NULL, NULL, NULL, NULL, NULL, '2026-08-26 10:24:25'),
(102, 85, 14, '1200', NULL, '2025-10-10', NULL, NULL, NULL, NULL, 1, '2026-09-08 12:39:21'),
(103, 7, 16, 'SROOT001', '1001', '2025-02-10', NULL, 'uploads/ownership/ownership_7_20260908124620_7c0e8bf215.jpg', NULL, NULL, 2, '2026-09-08 12:46:20'),
(104, 85, 15, '1200', '1013', '2026-09-10', NULL, 'uploads/ownership/ownership_85_20260910151023_a6f148e5b4.jpg', NULL, NULL, 6, '2026-09-10 15:10:23'),
(105, 86, 13, '1400', NULL, '2022-02-10', NULL, NULL, NULL, NULL, 1, '2026-09-14 10:24:36'),
(106, 87, 19, '1420', NULL, '2024-02-10', NULL, NULL, NULL, NULL, 1, '2026-09-14 10:33:03'),
(107, 87, 28, '1420', NULL, '2026-05-05', NULL, 'uploads/ownership/ownership_87_20260929083628_fbc986b8de.jpg', 13, 'لايوجد', 2, '2026-09-29 08:36:28'),
(108, 89, 28, '12345', NULL, '2026-01-25', NULL, NULL, NULL, NULL, 1, '2026-09-29 12:26:25');

-- --------------------------------------------------------

--
-- Table structure for table `import_export_operations`
--

CREATE TABLE `import_export_operations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `operation_type` enum('IMPORT','EXPORT') NOT NULL,
  `party_id` bigint(20) UNSIGNED NOT NULL,
  `counterparty_name` varchar(200) NOT NULL,
  `source_name` varchar(200) DEFAULT NULL,
  `country_code` varchar(10) NOT NULL,
  `operation_date` date NOT NULL,
  `notes` text DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `import_export_operation_horses`
--

CREATE TABLE `import_export_operation_horses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `operation_id` bigint(20) UNSIGNED NOT NULL,
  `horse_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `import_export_parties`
--

CREATE TABLE `import_export_parties` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `party_type` enum('IMPORTER','EXPORTER') NOT NULL,
  `arabic_name` varchar(150) NOT NULL,
  `english_name` varchar(150) DEFAULT NULL,
  `phone` varchar(40) DEFAULT NULL,
  `address` varchar(500) DEFAULT NULL,
  `identity_image` varchar(500) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `lab_resend_batches`
--

CREATE TABLE `lab_resend_batches` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `batch_code` varchar(50) NOT NULL,
  `lab_name` varchar(200) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `lab_resend_batches`
--

INSERT INTO `lab_resend_batches` (`id`, `batch_code`, `lab_name`, `notes`, `created_by`, `created_at`) VALUES
(1, 'LAB-20260908-000001', NULL, NULL, 1, '2026-09-08 12:41:48'),
(2, 'LAB-20260910-000002', NULL, NULL, 1, '2026-09-10 10:28:54'),
(3, 'LAB-20260910-000003', NULL, NULL, 1, '2026-09-10 11:15:17'),
(4, 'LAB-20260910-000004', '1200', NULL, 6, '2026-09-10 15:15:05'),
(5, 'LAB-20260924-000005', NULL, NULL, 1, '2026-09-24 11:03:36'),
(6, 'LAB-20260924-000006', NULL, NULL, 1, '2026-09-24 11:05:46'),
(7, 'LAB-20260928-000007', NULL, NULL, 1, '2026-09-28 12:42:15'),
(8, 'LAB-20261214-000008', NULL, NULL, 6, '2026-12-14 11:22:39');

-- --------------------------------------------------------

--
-- Table structure for table `lab_resend_items`
--

CREATE TABLE `lab_resend_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `batch_id` bigint(20) UNSIGNED NOT NULL,
  `replacement_id` bigint(20) UNSIGNED NOT NULL,
  `horse_id` bigint(20) UNSIGNED NOT NULL,
  `parent_type` enum('FATHER','MOTHER') NOT NULL,
  `old_sample_number` varchar(50) DEFAULT NULL,
  `new_sample_number` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `lab_resend_items`
--

INSERT INTO `lab_resend_items` (`id`, `batch_id`, `replacement_id`, `horse_id`, `parent_type`, `old_sample_number`, `new_sample_number`, `created_at`) VALUES
(1, 1, 1, 85, 'MOTHER', 'SROOT002', 'SROOT004', '2026-09-08 12:41:48'),
(2, 2, 1, 85, 'MOTHER', 'SROOT002', 'SROOT004', '2026-09-10 10:28:54'),
(3, 3, 1, 85, 'MOTHER', 'SROOT002', 'SROOT004', '2026-09-10 11:15:17'),
(4, 4, 1, 85, 'MOTHER', 'SROOT002', 'SROOT004', '2026-09-10 15:15:05'),
(5, 5, 1, 85, 'MOTHER', 'SROOT002', 'SROOT004', '2026-09-24 11:03:36'),
(6, 6, 1, 85, 'MOTHER', 'SROOT002', 'SROOT004', '2026-09-24 11:05:46'),
(7, 6, 2, 87, 'MOTHER', 'S-M02', 'SROOT012', '2026-09-24 11:05:46'),
(8, 7, 2, 87, 'MOTHER', 'S-M02', 'SROOT012', '2026-09-28 12:42:15'),
(9, 8, 1, 85, 'MOTHER', 'SROOT002', 'SROOT004', '2026-12-14 11:22:39'),
(10, 8, 2, 87, 'MOTHER', 'S-M02', 'SROOT012', '2026-12-14 11:22:39');

-- --------------------------------------------------------

--
-- Table structure for table `owners`
--

CREATE TABLE `owners` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `arabic_name` varchar(150) NOT NULL,
  `english_name` varchar(150) DEFAULT NULL,
  `identity_number` varchar(50) DEFAULT NULL,
  `is_foreign` tinyint(1) NOT NULL DEFAULT 0,
  `phone` varchar(40) DEFAULT NULL,
  `address` varchar(500) DEFAULT NULL,
  `identity_image_front` varchar(500) DEFAULT NULL,
  `identity_image_back` varchar(500) DEFAULT NULL,
  `identity_image` varchar(500) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `owners`
--

INSERT INTO `owners` (`id`, `arabic_name`, `english_name`, `identity_number`, `is_foreign`, `phone`, `address`, `identity_image_front`, `identity_image_back`, `identity_image`, `created_at`, `updated_at`) VALUES
(13, 'أحمد الخطيب', 'Ahmad Alkhateeb', NULL, 0, '0933000001', 'دمشق', NULL, NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(14, 'سامر حمود', 'Samer Hamoud', NULL, 0, '0933000002', 'ريف دمشق', NULL, NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(15, 'مازن العلي', 'Mazen Alali', NULL, 0, '0933000003', 'حلب', NULL, NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(16, 'فادي يوسف', 'Fadi Yousef', NULL, 0, '0933000004', 'حمص', NULL, NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(17, 'رامي حسن', 'Rami Hassan', NULL, 0, '0933000005', 'حماة', NULL, NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(18, 'نزار سليمان', 'Nizar Suleiman', NULL, 0, '0933000006', 'اللاذقية', NULL, NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(19, 'خالد منصور', 'Khaled Mansour', NULL, 0, '0933000007', 'طرطوس', NULL, NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(20, 'وائل الزين', 'Wael Alzein', NULL, 0, '0933000008', 'درعا', NULL, NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(21, 'باسل حمدان', 'Basel Hamdan', NULL, 0, '0933000009', 'السويداء', NULL, NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(22, 'جمال عثمان', 'Jamal Othman', NULL, 0, '0933000010', 'القنيطرة', NULL, NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(23, 'أنس دياب', 'Anas Diab', NULL, 0, '0933000011', 'إدلب', NULL, NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(24, 'مروان شريف', 'Marwan Sharif', NULL, 0, '0933000012', 'الحسكة', NULL, NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(26, 'محمد', 'Mohammed', NULL, 0, '0980381775', 'ادلب-معرتمصري', 'uploads/owners/owner_20260910150646_527fd59cf94c518b.jpg', NULL, 'uploads/owners/owner_20260910150646_527fd59cf94c518b.jpg', '2026-09-10 15:06:46', '2026-09-28 13:09:35'),
(27, 'عمر', 'OMAR', '1212121', 0, '095252854', 'mazzeh', 'uploads/owners/owner_27_front_20260929080408_7398cde9fb782b.jpg', 'uploads/owners/owner_27_back_20260929080408_446ed0bde1fba5.jpg', 'uploads/owners/owner_27_front_20260929080408_7398cde9fb782b.jpg', '2026-09-14 11:16:48', '2026-09-29 08:04:08'),
(28, 'عامر', 'Amer', NULL, 1, '09525456', 'mazzeh', 'uploads/owners/owner_front_20260929080313_0b92ec35e74243.jpg', 'uploads/owners/owner_back_20260929080313_4d695ca4a51345.jpg', 'uploads/owners/owner_front_20260929080313_0b92ec35e74243.jpg', '2026-09-29 08:03:13', '2026-09-29 08:03:13');

-- --------------------------------------------------------

--
-- Table structure for table `owner_stables`
--

CREATE TABLE `owner_stables` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `owner_id` bigint(20) UNSIGNED NOT NULL,
  `trade_name` varchar(200) NOT NULL,
  `location` varchar(500) DEFAULT NULL,
  `seal_image` varchar(500) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `owner_stables`
--

INSERT INTO `owner_stables` (`id`, `owner_id`, `trade_name`, `location`, `seal_image`, `created_at`, `updated_at`) VALUES
(1, 28, 'مربط 1', 'مزة', 'uploads/owners/stable_28_20260929080313_061242fec1a583.jpg', '2026-09-29 08:03:13', '2026-09-29 08:03:13'),
(2, 28, 'مربط 2', 'مزة', 'uploads/owners/stable_28_20260929080313_dee985451c5c68.jpg', '2026-09-29 08:03:13', '2026-09-29 08:03:13'),
(3, 27, 'مربط 1', 'مزة', 'uploads/owners/stable_27_20260929080408_5baddd4c23c3db.jpg', '2026-09-29 08:04:08', '2026-09-29 08:04:08');

-- --------------------------------------------------------

--
-- Table structure for table `pedigree_book_printed_horses`
--

CREATE TABLE `pedigree_book_printed_horses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `horse_id` bigint(20) UNSIGNED NOT NULL,
  `tattoo_number` varchar(100) NOT NULL,
  `book_version` varchar(150) NOT NULL,
  `arabic_name_snapshot` varchar(150) NOT NULL,
  `english_name_snapshot` varchar(17) NOT NULL,
  `governorate_id_snapshot` tinyint(3) UNSIGNED DEFAULT NULL,
  `printed_by` bigint(20) UNSIGNED DEFAULT NULL,
  `printed_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pedigree_book_printed_horses`
--

INSERT INTO `pedigree_book_printed_horses` (`id`, `horse_id`, `tattoo_number`, `book_version`, `arabic_name_snapshot`, `english_name_snapshot`, `governorate_id_snapshot`, `printed_by`, `printed_at`) VALUES
(1, 7, '1001', 'الإصدار الرابع والعشرون - ٢٠٢٦', 'نجم', 'Najm', 5, 5, '2026-09-28 12:55:15'),
(2, 14, '1002', 'الإصدار الرابع والعشرون - ٢٠٢٦', 'لؤلؤة الغوطة', 'LuluGhouta', 2, 5, '2026-09-30 10:05:50'),
(3, 21, '1003', 'الإصدار الرابع والعشرون - ٢٠٢٦', 'برق حلب', 'BarqAleppo', 3, 5, '2026-09-30 10:05:50'),
(4, 28, '1004', 'الإصدار الرابع والعشرون - ٢٠٢٦', 'ريم العاصي', 'ReemOrontes', 4, 5, '2026-09-30 10:05:50'),
(5, 35, '1005', 'الإصدار الرابع والعشرون - ٢٠٢٦', 'شهم حماة', 'ShahmHama', 5, 5, '2026-09-30 10:05:50'),
(6, 42, '1006', 'الإصدار الرابع والعشرون - ٢٠٢٦', 'مها الساحل', 'MahaCoast', 6, 5, '2026-09-30 10:05:50'),
(7, 49, '1007', 'الإصدار الرابع والعشرون - ٢٠٢٦', 'سلطان طرطوس', 'SultanTartus', 7, 5, '2026-09-30 10:05:50'),
(8, 56, '1008', 'الإصدار الرابع والعشرون - ٢٠٢٦', 'جوهرة حوران', 'JawharaHoran', 13, 5, '2026-09-30 10:05:50'),
(9, 63, '1009', 'الإصدار الرابع والعشرون - ٢٠٢٦', 'صقر الجبل', 'SaqrJabal', 12, 5, '2026-09-30 10:05:50'),
(10, 70, '1010', 'الإصدار الرابع والعشرون - ٢٠٢٦', 'رند الجولان', 'RandGolan', 14, 5, '2026-09-30 10:05:50'),
(11, 77, '1011', 'الإصدار الرابع والعشرون - ٢٠٢٦', 'هيثم الزيتون', 'HaithamOlive', 8, 5, '2026-09-30 10:05:50'),
(12, 84, '1012', 'الإصدار الرابع والعشرون - ٢٠٢٦', 'نور الجزيرة', 'NoorJazira', 11, 5, '2026-09-30 10:05:50'),
(13, 85, '1300', 'الإصدار الرابع والعشرون - ٢٠٢٦', 'ريم', 'Reem', 1, 5, '2026-10-25 08:44:44');

-- --------------------------------------------------------

--
-- Table structure for table `pedigree_book_settings`
--

CREATE TABLE `pedigree_book_settings` (
  `id` tinyint(3) UNSIGNED NOT NULL,
  `edition_title` varchar(150) NOT NULL,
  `edition_title_en` varchar(255) DEFAULT NULL,
  `edition_year` varchar(20) NOT NULL,
  `edition_year_en` varchar(20) DEFAULT NULL,
  `introduction_title` varchar(150) NOT NULL,
  `introduction_title_en` varchar(255) DEFAULT NULL,
  `introduction_text` longtext NOT NULL,
  `introduction_text_en` longtext DEFAULT NULL,
  `publication_note` longtext DEFAULT NULL,
  `publication_note_en` text DEFAULT NULL,
  `introduction_image` varchar(255) DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pedigree_book_settings`
--

INSERT INTO `pedigree_book_settings` (`id`, `edition_title`, `edition_title_en`, `edition_year`, `edition_year_en`, `introduction_title`, `introduction_title_en`, `introduction_text`, `introduction_text_en`, `publication_note`, `publication_note_en`, `introduction_image`, `updated_by`, `updated_at`) VALUES
(1, 'الإصدار الرابع والعشرون', 'Twenty-Fourth Edition', '٢٠٢٦', '2026', 'المقدمة', 'Introduction', 'الح\r\nويتضمن هذا الإصدار البيانات المسجلة خلال الفترة المحددة، إضافة إلى المعلومات الإحصائية، وتصنيفات الخيول، وبيانات الاستيراد والتصدير، ومخططات الأنساب.\r\nوقد تم إعداد هذا الكتاب بهدف الحفاظ على دقة السجلات وتسهيل الرجوع إلى المعلومات وتوثيق الأنساب للأجيال القادمة.', 'This edition of the Arabian Thoroughbred Studbook continues the efforts of the Directorate of Horses to document and preserve the pedigrees of officially registered purebred Arabian horses and to update their information in accordance with approved official records.\r\nThis edition includes data recorded during the specified period, along with statistical information, horse classifications, import and export data, and pedigree charts.\r\nThis book has been prepared to maintain the accuracy of records, facilitate access to information, and preserve pedigree documentation for future generations.\r\nThis edition of the Arabian Thoroughbred Studbook continues the efforts of the Directorate of Horses to document and preserve the pedigrees of officially registered purebred Arabian horses and to update their information in accordance with approved official records.\r\nThis edition includes data recorded during the specified period, along with statistical information, horse classifications, import and export data, and pedigree charts.\r\nThis book has been prepared to maintain the accuracy of records, facilitate access to information, and preserve pedigree documentation for future generations.\r\nThis edition of the Arabian Thoroughbred Studbook continues the efforts of the Directorate of Horses to document and preserve the pedigrees of officially registered purebred Arabian horses and to update their information in accordance with approved official records.\r\nThis edition includes data recorded during the specified period, along with statistical information, horse classifications, import and export data, and pedigree charts.\r\nThis book has been prepared to maintain the accuracy of records, facilitate access to information, and preserve pedigree documentation for future generations.', 'تحافظ وزارة الزراعة في الجمهورية العربية السورية\r\nعلى كتاب الأنساب هذا وعلى أصالة الخيول المدرجة\r\nفيه وفق نظام وقواعد المنظمة العالمية للجواد العربي', 'Ministry  of  Agriculture   \r\nIn the Syrian Arab Republic maintains this stud book and the purity \r\nof \r\nthe horses registered in it according to the rules and regulations of \r\nThe World Arabian Horse Organization', 'uploads/pedigree_book/introduction_20260822_184315_9f378069.png', 5, '2026-09-30 20:19:29');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` tinyint(3) UNSIGNED NOT NULL,
  `code` varchar(50) NOT NULL,
  `name_ar` varchar(100) NOT NULL,
  `name_en` varchar(100) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `code`, `name_ar`, `name_en`, `created_at`) VALUES
(1, 'ADMIN', 'مدير النظام', 'Administrator', '2026-08-15 10:54:00'),
(2, 'SAMPLES_DEPARTMENT', 'دائرة العينات', 'Samples Department', '2026-08-15 10:54:00'),
(3, 'REGISTRATION_DEPARTMENT', 'دائرة التسجيل', 'Registration Department', '2026-08-15 10:54:00'),
(4, 'IMPORT_EXPORT_DEPARTMENT', 'دائرة الاستيراد والتصدير', 'Import / Export Department', '2026-08-15 10:54:00'),
(5, 'EVENTS_DEPARTMENT', 'دائرة المهرجانات والفعاليات', 'Events Department', '2026-08-15 10:54:00'),
(6, 'PEDIGREE_DEPARTMENT', 'دائرة الأنساب', '', '2026-08-22 14:09:39'),
(7, 'WEBSITE_ADMIN', 'مدير الموقع', '', '2026-09-05 09:44:08');

-- --------------------------------------------------------

--
-- Table structure for table `samples`
--

CREATE TABLE `samples` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `horse_id` bigint(20) UNSIGNED NOT NULL,
  `sample_number` varchar(50) NOT NULL,
  `lab_number` varchar(100) DEFAULT NULL,
  `direct_laboratory_result` enum('BOTH_PARENTS_MATCH','MOTHER_EXCLUDED','FATHER_EXCLUDED','BOTH_PARENTS_EXCLUDED','UNDER_TEST') NOT NULL DEFAULT 'UNDER_TEST',
  `laboratory_result` enum('BOTH_PARENTS_MATCH','MOTHER_EXCLUDED','FATHER_EXCLUDED','BOTH_PARENTS_EXCLUDED','UNDER_TEST') NOT NULL DEFAULT 'UNDER_TEST',
  `notes` text DEFAULT NULL,
  `lab_result_pdf` varchar(500) DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `samples`
--

INSERT INTO `samples` (`id`, `horse_id`, `sample_number`, `lab_number`, `direct_laboratory_result`, `laboratory_result`, `notes`, `lab_result_pdf`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 1, 'S-G01-1', 'LAB-S-G01-1', 'UNDER_TEST', 'UNDER_TEST', NULL, NULL, NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(2, 2, 'S-G01-2', 'LAB-S-G01-2', 'UNDER_TEST', 'UNDER_TEST', NULL, NULL, NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(3, 3, 'S-G01-3', 'LAB-S-G01-3', 'UNDER_TEST', 'UNDER_TEST', NULL, NULL, NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(4, 4, 'S-G01-4', 'LAB-S-G01-4', 'UNDER_TEST', 'UNDER_TEST', NULL, NULL, NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(5, 5, 'S-F01', 'LAB-S-F01', 'UNDER_TEST', 'BOTH_PARENTS_MATCH', NULL, NULL, NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(6, 6, 'S-M01', 'LAB-S-M01', 'UNDER_TEST', 'BOTH_PARENTS_MATCH', NULL, NULL, NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(7, 7, 'SROOT001', 'LABR001', 'UNDER_TEST', 'BOTH_PARENTS_MATCH', NULL, NULL, NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(8, 8, 'S-G02-1', 'LAB-S-G02-1', 'UNDER_TEST', 'UNDER_TEST', NULL, NULL, NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(9, 9, 'S-G02-2', 'LAB-S-G02-2', 'UNDER_TEST', 'UNDER_TEST', NULL, NULL, NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(10, 10, 'S-G02-3', 'LAB-S-G02-3', 'UNDER_TEST', 'UNDER_TEST', NULL, NULL, NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(11, 11, 'S-G02-4', 'LAB-S-G02-4', 'UNDER_TEST', 'UNDER_TEST', NULL, NULL, NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(12, 12, 'S-F02', 'LAB-S-F02', 'UNDER_TEST', 'BOTH_PARENTS_MATCH', NULL, NULL, NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(13, 13, 'S-M02', 'LAB-S-M02', 'UNDER_TEST', 'BOTH_PARENTS_MATCH', NULL, NULL, NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(14, 14, 'SROOT002', 'LABR002', 'UNDER_TEST', 'BOTH_PARENTS_MATCH', NULL, NULL, NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(15, 15, 'S-G03-1', 'LAB-S-G03-1', 'UNDER_TEST', 'UNDER_TEST', NULL, NULL, NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(16, 16, 'S-G03-2', 'LAB-S-G03-2', 'UNDER_TEST', 'UNDER_TEST', NULL, NULL, NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(17, 17, 'S-G03-3', 'LAB-S-G03-3', 'UNDER_TEST', 'UNDER_TEST', NULL, NULL, NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(18, 18, 'S-G03-4', 'LAB-S-G03-4', 'UNDER_TEST', 'UNDER_TEST', NULL, NULL, NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(19, 19, 'S-F03', 'LAB-S-F03', 'UNDER_TEST', 'BOTH_PARENTS_MATCH', NULL, NULL, NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(20, 20, 'S-M03', 'LAB-S-M03', 'UNDER_TEST', 'BOTH_PARENTS_MATCH', NULL, NULL, NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(21, 21, 'SROOT003', 'LABR003', 'UNDER_TEST', 'BOTH_PARENTS_MATCH', NULL, NULL, NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(22, 22, 'S-G04-1', 'LAB-S-G04-1', 'UNDER_TEST', 'UNDER_TEST', NULL, NULL, NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(23, 23, 'S-G04-2', 'LAB-S-G04-2', 'UNDER_TEST', 'UNDER_TEST', NULL, NULL, NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(24, 24, 'S-G04-3', 'LAB-S-G04-3', 'UNDER_TEST', 'UNDER_TEST', NULL, NULL, NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(25, 25, 'S-G04-4', 'LAB-S-G04-4', 'UNDER_TEST', 'UNDER_TEST', NULL, NULL, NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(26, 26, 'S-F04', 'LAB-S-F04', 'UNDER_TEST', 'BOTH_PARENTS_MATCH', NULL, NULL, NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(27, 27, 'S-M04', 'LAB-S-M04', 'UNDER_TEST', 'BOTH_PARENTS_MATCH', NULL, NULL, NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(28, 28, 'SROOT004', 'LABR004', 'UNDER_TEST', 'BOTH_PARENTS_MATCH', NULL, NULL, NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(29, 29, 'S-G05-1', 'LAB-S-G05-1', 'UNDER_TEST', 'UNDER_TEST', NULL, NULL, NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(30, 30, 'S-G05-2', 'LAB-S-G05-2', 'UNDER_TEST', 'UNDER_TEST', NULL, NULL, NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(31, 31, 'S-G05-3', 'LAB-S-G05-3', 'UNDER_TEST', 'UNDER_TEST', NULL, NULL, NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(32, 32, 'S-G05-4', 'LAB-S-G05-4', 'UNDER_TEST', 'UNDER_TEST', NULL, NULL, NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(33, 33, 'S-F05', 'LAB-S-F05', 'UNDER_TEST', 'BOTH_PARENTS_MATCH', NULL, NULL, NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(34, 34, 'S-M05', 'LAB-S-M05', 'UNDER_TEST', 'BOTH_PARENTS_MATCH', NULL, NULL, NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(35, 35, 'SROOT005', 'LABR005', 'UNDER_TEST', 'BOTH_PARENTS_MATCH', NULL, NULL, NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(36, 36, 'S-G06-1', 'LAB-S-G06-1', 'UNDER_TEST', 'UNDER_TEST', NULL, NULL, NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(37, 37, 'S-G06-2', 'LAB-S-G06-2', 'UNDER_TEST', 'UNDER_TEST', NULL, NULL, NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(38, 38, 'S-G06-3', 'LAB-S-G06-3', 'UNDER_TEST', 'UNDER_TEST', NULL, NULL, NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(39, 39, 'S-G06-4', 'LAB-S-G06-4', 'UNDER_TEST', 'UNDER_TEST', NULL, NULL, NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(40, 40, 'S-F06', 'LAB-S-F06', 'UNDER_TEST', 'BOTH_PARENTS_MATCH', NULL, NULL, NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(41, 41, 'S-M06', 'LAB-S-M06', 'UNDER_TEST', 'BOTH_PARENTS_MATCH', NULL, NULL, NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(42, 42, 'SROOT006', 'LABR006', 'UNDER_TEST', 'BOTH_PARENTS_MATCH', NULL, NULL, NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(43, 43, 'S-G07-1', 'LAB-S-G07-1', 'UNDER_TEST', 'UNDER_TEST', NULL, NULL, NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(44, 44, 'S-G07-2', 'LAB-S-G07-2', 'UNDER_TEST', 'UNDER_TEST', NULL, NULL, NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(45, 45, 'S-G07-3', 'LAB-S-G07-3', 'UNDER_TEST', 'UNDER_TEST', NULL, NULL, NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(46, 46, 'S-G07-4', 'LAB-S-G07-4', 'UNDER_TEST', 'UNDER_TEST', NULL, NULL, NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(47, 47, 'S-F07', 'LAB-S-F07', 'UNDER_TEST', 'BOTH_PARENTS_MATCH', NULL, NULL, NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(48, 48, 'S-M07', 'LAB-S-M07', 'UNDER_TEST', 'BOTH_PARENTS_MATCH', NULL, NULL, NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(49, 49, 'SROOT007', 'LABR007', 'UNDER_TEST', 'BOTH_PARENTS_MATCH', NULL, NULL, NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(50, 50, 'S-G08-1', 'LAB-S-G08-1', 'UNDER_TEST', 'UNDER_TEST', NULL, NULL, NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(51, 51, 'S-G08-2', 'LAB-S-G08-2', 'UNDER_TEST', 'UNDER_TEST', NULL, NULL, NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(52, 52, 'S-G08-3', 'LAB-S-G08-3', 'UNDER_TEST', 'UNDER_TEST', NULL, NULL, NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(53, 53, 'S-G08-4', 'LAB-S-G08-4', 'UNDER_TEST', 'UNDER_TEST', NULL, NULL, NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(54, 54, 'S-F08', 'LAB-S-F08', 'UNDER_TEST', 'BOTH_PARENTS_MATCH', NULL, NULL, NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(55, 55, 'S-M08', 'LAB-S-M08', 'UNDER_TEST', 'BOTH_PARENTS_MATCH', NULL, NULL, NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(56, 56, 'SROOT008', 'LABR008', 'UNDER_TEST', 'BOTH_PARENTS_MATCH', NULL, NULL, NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(57, 57, 'S-G09-1', 'LAB-S-G09-1', 'UNDER_TEST', 'UNDER_TEST', NULL, NULL, NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(58, 58, 'S-G09-2', 'LAB-S-G09-2', 'UNDER_TEST', 'UNDER_TEST', NULL, NULL, NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(59, 59, 'S-G09-3', 'LAB-S-G09-3', 'UNDER_TEST', 'UNDER_TEST', NULL, NULL, NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(60, 60, 'S-G09-4', 'LAB-S-G09-4', 'UNDER_TEST', 'UNDER_TEST', NULL, NULL, NULL, NULL, '2026-08-26 10:24:24', '2026-08-26 10:24:24'),
(61, 61, 'S-F09', 'LAB-S-F09', 'UNDER_TEST', 'BOTH_PARENTS_MATCH', NULL, NULL, NULL, NULL, '2026-08-26 10:24:25', '2026-08-26 10:24:25'),
(62, 62, 'S-M09', 'LAB-S-M09', 'UNDER_TEST', 'BOTH_PARENTS_MATCH', NULL, NULL, NULL, NULL, '2026-08-26 10:24:25', '2026-08-26 10:24:25'),
(63, 63, 'SROOT009', 'LABR009', 'UNDER_TEST', 'BOTH_PARENTS_MATCH', NULL, NULL, NULL, NULL, '2026-08-26 10:24:25', '2026-08-26 10:24:25'),
(64, 64, 'S-G10-1', 'LAB-S-G10-1', 'UNDER_TEST', 'UNDER_TEST', NULL, NULL, NULL, NULL, '2026-08-26 10:24:25', '2026-08-26 10:24:25'),
(65, 65, 'S-G10-2', 'LAB-S-G10-2', 'UNDER_TEST', 'UNDER_TEST', NULL, NULL, NULL, NULL, '2026-08-26 10:24:25', '2026-08-26 10:24:25'),
(66, 66, 'S-G10-3', 'LAB-S-G10-3', 'UNDER_TEST', 'UNDER_TEST', NULL, NULL, NULL, NULL, '2026-08-26 10:24:25', '2026-08-26 10:24:25'),
(67, 67, 'S-G10-4', 'LAB-S-G10-4', 'UNDER_TEST', 'UNDER_TEST', NULL, NULL, NULL, NULL, '2026-08-26 10:24:25', '2026-08-26 10:24:25'),
(68, 68, 'S-F10', 'LAB-S-F10', 'UNDER_TEST', 'BOTH_PARENTS_MATCH', NULL, NULL, NULL, NULL, '2026-08-26 10:24:25', '2026-08-26 10:24:25'),
(69, 69, 'S-M10', 'LAB-S-M10', 'UNDER_TEST', 'BOTH_PARENTS_MATCH', NULL, NULL, NULL, NULL, '2026-08-26 10:24:25', '2026-08-26 10:24:25'),
(70, 70, 'SROOT010', 'LABR010', 'UNDER_TEST', 'BOTH_PARENTS_MATCH', NULL, NULL, NULL, NULL, '2026-08-26 10:24:25', '2026-08-26 10:24:25'),
(71, 71, 'S-G11-1', 'LAB-S-G11-1', 'UNDER_TEST', 'UNDER_TEST', NULL, NULL, NULL, NULL, '2026-08-26 10:24:25', '2026-08-26 10:24:25'),
(72, 72, 'S-G11-2', 'LAB-S-G11-2', 'UNDER_TEST', 'UNDER_TEST', NULL, NULL, NULL, NULL, '2026-08-26 10:24:25', '2026-08-26 10:24:25'),
(73, 73, 'S-G11-3', 'LAB-S-G11-3', 'UNDER_TEST', 'UNDER_TEST', NULL, NULL, NULL, NULL, '2026-08-26 10:24:25', '2026-08-26 10:24:25'),
(74, 74, 'S-G11-4', 'LAB-S-G11-4', 'UNDER_TEST', 'UNDER_TEST', NULL, NULL, NULL, NULL, '2026-08-26 10:24:25', '2026-08-26 10:24:25'),
(75, 75, 'S-F11', 'LAB-S-F11', 'UNDER_TEST', 'BOTH_PARENTS_MATCH', NULL, NULL, NULL, NULL, '2026-08-26 10:24:25', '2026-08-26 10:24:25'),
(76, 76, 'S-M11', 'LAB-S-M11', 'UNDER_TEST', 'BOTH_PARENTS_MATCH', NULL, NULL, NULL, NULL, '2026-08-26 10:24:25', '2026-08-26 10:24:25'),
(77, 77, 'SROOT011', 'LABR011', 'UNDER_TEST', 'BOTH_PARENTS_MATCH', NULL, NULL, NULL, NULL, '2026-08-26 10:24:25', '2026-08-26 10:24:25'),
(78, 78, 'S-G12-1', 'LAB-S-G12-1', 'UNDER_TEST', 'UNDER_TEST', NULL, 'uploads/lab_results/horse_78_sample_78_20260927134438_c6e8ee2de4.pdf', NULL, 1, '2026-08-26 10:24:25', '2026-09-27 13:44:38'),
(79, 79, 'S-G12-2', 'LAB-S-G12-2', 'UNDER_TEST', 'UNDER_TEST', NULL, NULL, NULL, NULL, '2026-08-26 10:24:25', '2026-08-26 10:24:25'),
(80, 80, 'S-G12-3', 'LAB-S-G12-3', 'UNDER_TEST', 'UNDER_TEST', NULL, NULL, NULL, NULL, '2026-08-26 10:24:25', '2026-08-26 10:24:25'),
(81, 81, 'S-G12-4', 'LAB-S-G12-4', 'BOTH_PARENTS_MATCH', 'BOTH_PARENTS_MATCH', NULL, NULL, NULL, 1, '2026-08-26 10:24:25', '2026-09-14 10:42:52'),
(82, 82, 'S-F12', 'LAB-S-F12', 'UNDER_TEST', 'UNDER_TEST', NULL, NULL, NULL, 1, '2026-08-26 10:24:25', '2026-09-27 13:44:38'),
(83, 83, 'S-M12', 'LAB-S-M12', 'UNDER_TEST', 'UNDER_TEST', NULL, NULL, NULL, 1, '2026-08-26 10:24:25', '2026-09-10 11:13:47'),
(84, 84, 'SROOT012', 'LABR012', 'BOTH_PARENTS_MATCH', 'BOTH_PARENTS_MATCH', NULL, NULL, NULL, 1, '2026-08-26 10:24:25', '2026-09-27 13:34:15'),
(85, 85, '1200', '2000', 'BOTH_PARENTS_MATCH', 'BOTH_PARENTS_MATCH', NULL, NULL, 1, 1, '2026-09-08 12:39:21', '2026-09-30 20:54:48'),
(86, 86, '1400', NULL, 'UNDER_TEST', 'UNDER_TEST', NULL, NULL, 1, 1, '2026-09-14 10:24:36', '2026-09-14 10:24:36'),
(87, 87, '1420', '1000', 'MOTHER_EXCLUDED', 'MOTHER_EXCLUDED', NULL, NULL, 1, 1, '2026-09-14 10:33:03', '2026-09-27 13:32:12'),
(88, 89, '12345', NULL, 'UNDER_TEST', 'UNDER_TEST', NULL, NULL, 1, 1, '2026-09-29 12:26:25', '2026-09-29 12:26:25');

-- --------------------------------------------------------

--
-- Table structure for table `sample_replacements`
--

CREATE TABLE `sample_replacements` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `horse_id` bigint(20) UNSIGNED NOT NULL,
  `parent_type` enum('FATHER','MOTHER') NOT NULL,
  `old_parent_horse_id` bigint(20) UNSIGNED DEFAULT NULL,
  `new_parent_horse_id` bigint(20) UNSIGNED NOT NULL,
  `old_sample_number` varchar(50) DEFAULT NULL,
  `new_sample_number` varchar(50) NOT NULL,
  `reason` text DEFAULT NULL,
  `status` enum('PENDING_LAB','COMPLETED','CANCELLED') NOT NULL DEFAULT 'PENDING_LAB',
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `completed_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sample_replacements`
--

INSERT INTO `sample_replacements` (`id`, `horse_id`, `parent_type`, `old_parent_horse_id`, `new_parent_horse_id`, `old_sample_number`, `new_sample_number`, `reason`, `status`, `created_by`, `created_at`, `completed_at`) VALUES
(1, 85, 'MOTHER', 14, 28, 'SROOT002', 'SROOT004', NULL, 'PENDING_LAB', 1, '2026-09-08 12:41:35', NULL),
(2, 87, 'MOTHER', 13, 84, 'S-M02', 'SROOT012', NULL, 'PENDING_LAB', 1, '2026-09-24 11:05:25', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(220) NOT NULL,
  `short_description` varchar(500) DEFAULT NULL,
  `content` longtext NOT NULL,
  `beneficiaries` text DEFAULT NULL,
  `requirements` longtext DEFAULT NULL,
  `documents` longtext DEFAULT NULL,
  `steps` longtext DEFAULT NULL,
  `duration_text` varchar(180) DEFAULT NULL,
  `fees_text` varchar(180) DEFAULT NULL,
  `notes` longtext DEFAULT NULL,
  `icon` varchar(80) DEFAULT NULL,
  `image_url` varchar(500) DEFAULT NULL,
  `slug` varchar(240) NOT NULL,
  `meta_title` varchar(220) DEFAULT NULL,
  `meta_description` varchar(320) DEFAULT NULL,
  `status` enum('DRAFT','PUBLISHED') NOT NULL DEFAULT 'DRAFT',
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `title`, `short_description`, `content`, `beneficiaries`, `requirements`, `documents`, `steps`, `duration_text`, `fees_text`, `notes`, `icon`, `image_url`, `slug`, `meta_title`, `meta_description`, `status`, `sort_order`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 'نقل الملكية', 'نقل ملكية الخيل من شخص الى اخر', 'يمكنك نقل ملكية الخيل من شخص الى شخص اخر في وقت تريده', 'جيمع مالكين الخيول', 'ان يكون الخيل عند المالك منذ سنة \r\nحالة الخيل الطبية في حالة جيدة', 'صورة الهوية \r\nاوراق ملكية الخيل', 'زيارة مركز الاساسي للمديرية في دمشق \r\nاحضار جميع الوثائق المطلوبة', '3 ايام', '50000', '', '', 'uploads/services/7b25597b6d7d6b277129e47e.jpg', 'nql-almlkyh', NULL, NULL, 'PUBLISHED', 2, 7, 7, '2026-09-05 11:07:57', '2026-09-08 11:42:37'),
(2, 'تغير اسم الخيل', 'تغير اسماء الخيول', 'يمكن للمالك تغير اسم الخيل الى اسم اخر', 'جميع المالكين والموليدين', 'الا يكون اسم الخيل الجديد موجود سابقا \r\nالا يكون الخيل قد طبع بكتاب الانساب', 'صورة الهوية \r\nصورة ملكية الخيل', 'احضار جميع الوثائق المطلوبة', '5 ايام', '50000', '', '', 'uploads/services/018fdff7d9a0c470044fbd9e.jpg', 'tghyr-asm-alkhyl', NULL, NULL, 'PUBLISHED', 1, 7, 7, '2026-09-05 11:32:44', '2026-09-08 11:40:36'),
(3, 'توثيق الأنساب', 'ربط معلومات الآباء والأمهات والأجيال وتقديم سجل نسب مترابط لكل خيل.', 'ربط معلومات الآباء والأمهات والأجيال وتقديم سجل نسب مترابط لكل خيل ويمكن ايضا طلب وثيقة انساب لكل خيل وطباعة كتاب الانساب لعدة خيول', 'مالكين جميع الخيول', 'ان يمتلك المالك ملعومات الخيل \r\nويكون الخيل قد وشم', 'صورة الهوية \r\nصورة ملكية الخيل', 'زيارة المقر الرسمي للمديرية الخيول واحضار جميع الوثائق المطلوبة', '3 أيام', '20000', '', '', 'uploads/services/76be259a6f725fbacc032cc5.jpg', 'twthyq-alansab', NULL, NULL, 'PUBLISHED', 2, 7, 7, '2026-09-07 15:26:21', '2026-09-07 15:26:21');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `full_name` varchar(150) NOT NULL,
  `username` varchar(80) NOT NULL,
  `email` varchar(190) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role_id` tinyint(3) UNSIGNED NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 0,
  `last_login_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `username`, `email`, `password_hash`, `role_id`, `is_active`, `last_login_at`, `created_at`, `updated_at`) VALUES
(1, 'nagham', 'nagham', 'nagham12@gmail.com', '$2y$10$Bj/1PvGpsG01C3jj0kQzNeolKKTMSuqvB0e3U2Gjfel4PTZKNYNVu', 2, 1, '2026-12-11 16:24:12', '2026-08-15 12:12:43', '2026-12-11 16:24:12'),
(2, 'Ahmad', 'ahmad', 'ahmad@gmail.com', '$2y$10$cVH3ixwinERH8Wb6BFDFheL1PFHCJ5Rdlf0H7NjE2WbmcaUeeK1wi', 3, 1, '2026-12-14 12:26:46', '2026-08-15 13:59:00', '2026-12-14 12:26:46'),
(3, 'Omar', 'omar', 'omar@gmail.com', '$2y$10$DCYn0NwKa4H/fTcOZGLBu.gCMXoX.bgkGjtuvSRtDLn0wmnurf9Ve', 4, 1, '2026-12-11 14:42:49', '2026-08-15 14:00:07', '2026-12-11 14:42:49'),
(4, 'Mhd', 'mhd', 'mhd@gmail.com', '$2y$10$Cw1xbJ6JxCqBgVdw8xOcu.FTub7Xj8O1VgXtR.P/vpD7tbpex.cPq', 5, 1, '2026-12-11 14:42:38', '2026-08-15 14:01:09', '2026-12-11 14:42:38'),
(5, 'sally', 'sally', 'sally@gmail.com', '$2y$10$iSVD.E7HpmzeRaF95SPNXeBcdP/FndR2OtHi70nvv0p6uj7PDXEja', 6, 1, '2026-12-14 12:36:27', '2026-08-22 14:13:20', '2026-12-14 12:36:27'),
(6, 'admin', 'admin', 'admin@gmail.com', '$2y$10$lw4AvK/DPKSix.a4EyskSeX3dITLhPW/iHSGO40O/AmkralVfpkGe', 1, 1, '2026-12-14 18:15:49', '2026-08-24 10:49:10', '2026-12-14 18:15:49'),
(7, 'admin2', 'admin2', 'admin2@gmail.com', '$2y$10$9PS6AqLn.NpmEPrTerTameLa6vSpZ3uVyaccdI2kOug4/zLlXJksW', 7, 1, '2026-12-14 11:10:17', '2026-09-05 09:49:14', '2026-12-14 11:10:17');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `approval_requests`
--
ALTER TABLE `approval_requests`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_approval_audit` (`audit_log_id`),
  ADD KEY `idx_approval_status` (`status`,`requested_at`),
  ADD KEY `idx_approval_horse` (`horse_id`,`action_code`,`status`),
  ADD KEY `idx_approval_entity` (`entity_type`,`entity_id`,`action_code`,`status`),
  ADD KEY `idx_approval_requester` (`requested_by`);

--
-- Indexes for table `articles`
--
ALTER TABLE `articles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `idx_status_published` (`status`,`published_at`),
  ADD KEY `idx_type` (`type`);

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `horse_id` (`horse_id`);

--
-- Indexes for table `breeders`
--
ALTER TABLE `breeders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `directorate_locations`
--
ALTER TABLE `directorate_locations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_directorate_locations_governorate` (`governorate_id`),
  ADD KEY `idx_directorate_locations_status_sort` (`status`,`sort_order`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`),
  ADD KEY `created_by` (`created_by`);

--
-- Indexes for table `event_horses`
--
ALTER TABLE `event_horses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_event_horse` (`event_id`,`horse_id`),
  ADD KEY `horse_id` (`horse_id`);

--
-- Indexes for table `faqs`
--
ALTER TABLE `faqs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_faqs_status_sort` (`status`,`sort_order`,`id`);

--
-- Indexes for table `governorates`
--
ALTER TABLE `governorates`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name_ar` (`name_ar`);

--
-- Indexes for table `halters`
--
ALTER TABLE `halters`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `arabic_name` (`arabic_name`);

--
-- Indexes for table `horses`
--
ALTER TABLE `horses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `arabic_name` (`arabic_name`),
  ADD UNIQUE KEY `english_name` (`english_name`),
  ADD UNIQUE KEY `ueln` (`ueln`),
  ADD UNIQUE KEY `tattoo_number` (`tattoo_number`),
  ADD KEY `parcel_number` (`parcel_number`),
  ADD KEY `birth_date` (`birth_date`),
  ADD KEY `mother_horse_id` (`mother_horse_id`),
  ADD KEY `father_horse_id` (`father_horse_id`),
  ADD KEY `governorate_id` (`governorate_id`),
  ADD KEY `halter_id` (`halter_id`),
  ADD KEY `current_owner_id` (`current_owner_id`),
  ADD KEY `breeder_id` (`breeder_id`),
  ADD KEY `created_by` (`created_by`),
  ADD KEY `updated_by` (`updated_by`),
  ADD KEY `fk_horses_current_sample` (`current_sample_id`),
  ADD KEY `idx_horses_registration_status` (`registration_status`),
  ADD KEY `idx_horses_stable_id` (`stable_id`);

--
-- Indexes for table `horse_breeders`
--
ALTER TABLE `horse_breeders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_breeder_horse` (`breeder_id`,`horse_id`),
  ADD KEY `horse_id` (`horse_id`),
  ADD KEY `created_by` (`created_by`);

--
-- Indexes for table `horse_images`
--
ALTER TABLE `horse_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `horse_id` (`horse_id`),
  ADD KEY `created_by` (`created_by`);

--
-- Indexes for table `horse_name_changes`
--
ALTER TABLE `horse_name_changes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_name_change_horse` (`horse_id`),
  ADD KEY `idx_name_change_tattoo` (`tattoo_number`),
  ADD KEY `idx_name_change_request_date` (`request_date`),
  ADD KEY `idx_name_change_receipt` (`receipt_number`),
  ADD KEY `idx_name_change_official_book` (`official_book_number`),
  ADD KEY `fk_name_change_old_governorate` (`old_governorate_id`),
  ADD KEY `fk_name_change_new_governorate` (`new_governorate_id`),
  ADD KEY `fk_name_change_created_by` (`created_by`);

--
-- Indexes for table `horse_ownership_history`
--
ALTER TABLE `horse_ownership_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `horse_id` (`horse_id`),
  ADD KEY `owner_id` (`owner_id`),
  ADD KEY `created_by` (`created_by`),
  ADD KEY `idx_ownership_governorate` (`new_governorate_id`);

--
-- Indexes for table `import_export_operations`
--
ALTER TABLE `import_export_operations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `party_id` (`party_id`),
  ADD KEY `created_by` (`created_by`);

--
-- Indexes for table `import_export_operation_horses`
--
ALTER TABLE `import_export_operation_horses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_operation_horse` (`operation_id`,`horse_id`),
  ADD KEY `horse_id` (`horse_id`);

--
-- Indexes for table `import_export_parties`
--
ALTER TABLE `import_export_parties`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lab_resend_batches`
--
ALTER TABLE `lab_resend_batches`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `batch_code` (`batch_code`),
  ADD KEY `idx_lrb_created_at` (`created_at`),
  ADD KEY `fk_lrb_created_by` (`created_by`);

--
-- Indexes for table `lab_resend_items`
--
ALTER TABLE `lab_resend_items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_lri_batch_replacement` (`batch_id`,`replacement_id`),
  ADD KEY `idx_lri_replacement_id` (`replacement_id`),
  ADD KEY `idx_lri_horse_id` (`horse_id`);

--
-- Indexes for table `owners`
--
ALTER TABLE `owners`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `owner_stables`
--
ALTER TABLE `owner_stables`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_owner_stables_owner_id` (`owner_id`);

--
-- Indexes for table `pedigree_book_printed_horses`
--
ALTER TABLE `pedigree_book_printed_horses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_printed_horse_book` (`horse_id`,`book_version`),
  ADD KEY `idx_printed_horse` (`horse_id`),
  ADD KEY `idx_printed_tattoo` (`tattoo_number`),
  ADD KEY `idx_book_version` (`book_version`),
  ADD KEY `fk_printed_governorate` (`governorate_id_snapshot`),
  ADD KEY `fk_printed_by` (`printed_by`);

--
-- Indexes for table `pedigree_book_settings`
--
ALTER TABLE `pedigree_book_settings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_pedigree_book_settings_user` (`updated_by`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`);

--
-- Indexes for table `samples`
--
ALTER TABLE `samples`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sample_number` (`sample_number`),
  ADD KEY `horse_id` (`horse_id`),
  ADD KEY `created_by` (`created_by`),
  ADD KEY `updated_by` (`updated_by`);

--
-- Indexes for table `sample_replacements`
--
ALTER TABLE `sample_replacements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_sr_horse_id` (`horse_id`),
  ADD KEY `idx_sr_parent_type` (`parent_type`),
  ADD KEY `idx_sr_old_sample` (`old_sample_number`),
  ADD KEY `idx_sr_new_sample` (`new_sample_number`),
  ADD KEY `idx_sr_status` (`status`),
  ADD KEY `fk_sr_old_parent` (`old_parent_horse_id`),
  ADD KEY `fk_sr_new_parent` (`new_parent_horse_id`),
  ADD KEY `fk_sr_user` (`created_by`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_services_slug` (`slug`),
  ADD KEY `idx_services_status_order` (`status`,`sort_order`,`id`),
  ADD KEY `fk_services_created_by` (`created_by`),
  ADD KEY `fk_services_updated_by` (`updated_by`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `fk_users_role` (`role_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `approval_requests`
--
ALTER TABLE `approval_requests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `articles`
--
ALTER TABLE `articles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=68;

--
-- AUTO_INCREMENT for table `breeders`
--
ALTER TABLE `breeders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `directorate_locations`
--
ALTER TABLE `directorate_locations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `event_horses`
--
ALTER TABLE `event_horses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT for table `faqs`
--
ALTER TABLE `faqs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `governorates`
--
ALTER TABLE `governorates`
  MODIFY `id` tinyint(3) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `halters`
--
ALTER TABLE `halters`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `horses`
--
ALTER TABLE `horses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=91;

--
-- AUTO_INCREMENT for table `horse_breeders`
--
ALTER TABLE `horse_breeders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=102;

--
-- AUTO_INCREMENT for table `horse_images`
--
ALTER TABLE `horse_images`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;

--
-- AUTO_INCREMENT for table `horse_name_changes`
--
ALTER TABLE `horse_name_changes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `horse_ownership_history`
--
ALTER TABLE `horse_ownership_history`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=109;

--
-- AUTO_INCREMENT for table `import_export_operations`
--
ALTER TABLE `import_export_operations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `import_export_operation_horses`
--
ALTER TABLE `import_export_operation_horses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `import_export_parties`
--
ALTER TABLE `import_export_parties`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `lab_resend_batches`
--
ALTER TABLE `lab_resend_batches`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `lab_resend_items`
--
ALTER TABLE `lab_resend_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `owners`
--
ALTER TABLE `owners`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `owner_stables`
--
ALTER TABLE `owner_stables`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `pedigree_book_printed_horses`
--
ALTER TABLE `pedigree_book_printed_horses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` tinyint(3) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `samples`
--
ALTER TABLE `samples`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=89;

--
-- AUTO_INCREMENT for table `sample_replacements`
--
ALTER TABLE `sample_replacements`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `audit_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `audit_logs_ibfk_2` FOREIGN KEY (`horse_id`) REFERENCES `horses` (`id`);

--
-- Constraints for table `directorate_locations`
--
ALTER TABLE `directorate_locations`
  ADD CONSTRAINT `fk_directorate_locations_governorate` FOREIGN KEY (`governorate_id`) REFERENCES `governorates` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `events`
--
ALTER TABLE `events`
  ADD CONSTRAINT `events_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `event_horses`
--
ALTER TABLE `event_horses`
  ADD CONSTRAINT `event_horses_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `event_horses_ibfk_2` FOREIGN KEY (`horse_id`) REFERENCES `horses` (`id`);

--
-- Constraints for table `horses`
--
ALTER TABLE `horses`
  ADD CONSTRAINT `fk_horses_current_sample` FOREIGN KEY (`current_sample_id`) REFERENCES `samples` (`id`),
  ADD CONSTRAINT `fk_horses_stable` FOREIGN KEY (`stable_id`) REFERENCES `owner_stables` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `horses_ibfk_1` FOREIGN KEY (`governorate_id`) REFERENCES `governorates` (`id`),
  ADD CONSTRAINT `horses_ibfk_2` FOREIGN KEY (`halter_id`) REFERENCES `halters` (`id`),
  ADD CONSTRAINT `horses_ibfk_3` FOREIGN KEY (`current_owner_id`) REFERENCES `owners` (`id`),
  ADD CONSTRAINT `horses_ibfk_4` FOREIGN KEY (`breeder_id`) REFERENCES `breeders` (`id`),
  ADD CONSTRAINT `horses_ibfk_5` FOREIGN KEY (`father_horse_id`) REFERENCES `horses` (`id`),
  ADD CONSTRAINT `horses_ibfk_6` FOREIGN KEY (`mother_horse_id`) REFERENCES `horses` (`id`),
  ADD CONSTRAINT `horses_ibfk_7` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `horses_ibfk_8` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `horse_breeders`
--
ALTER TABLE `horse_breeders`
  ADD CONSTRAINT `horse_breeders_ibfk_1` FOREIGN KEY (`breeder_id`) REFERENCES `breeders` (`id`),
  ADD CONSTRAINT `horse_breeders_ibfk_2` FOREIGN KEY (`horse_id`) REFERENCES `horses` (`id`),
  ADD CONSTRAINT `horse_breeders_ibfk_3` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `horse_images`
--
ALTER TABLE `horse_images`
  ADD CONSTRAINT `horse_images_ibfk_1` FOREIGN KEY (`horse_id`) REFERENCES `horses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `horse_images_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `horse_name_changes`
--
ALTER TABLE `horse_name_changes`
  ADD CONSTRAINT `fk_name_change_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_name_change_horse` FOREIGN KEY (`horse_id`) REFERENCES `horses` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_name_change_new_governorate` FOREIGN KEY (`new_governorate_id`) REFERENCES `governorates` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_name_change_old_governorate` FOREIGN KEY (`old_governorate_id`) REFERENCES `governorates` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `horse_ownership_history`
--
ALTER TABLE `horse_ownership_history`
  ADD CONSTRAINT `horse_ownership_history_ibfk_1` FOREIGN KEY (`horse_id`) REFERENCES `horses` (`id`),
  ADD CONSTRAINT `horse_ownership_history_ibfk_2` FOREIGN KEY (`owner_id`) REFERENCES `owners` (`id`),
  ADD CONSTRAINT `horse_ownership_history_ibfk_3` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `import_export_operations`
--
ALTER TABLE `import_export_operations`
  ADD CONSTRAINT `import_export_operations_ibfk_1` FOREIGN KEY (`party_id`) REFERENCES `import_export_parties` (`id`),
  ADD CONSTRAINT `import_export_operations_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `import_export_operation_horses`
--
ALTER TABLE `import_export_operation_horses`
  ADD CONSTRAINT `import_export_operation_horses_ibfk_1` FOREIGN KEY (`operation_id`) REFERENCES `import_export_operations` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `import_export_operation_horses_ibfk_2` FOREIGN KEY (`horse_id`) REFERENCES `horses` (`id`);

--
-- Constraints for table `lab_resend_batches`
--
ALTER TABLE `lab_resend_batches`
  ADD CONSTRAINT `fk_lrb_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `lab_resend_items`
--
ALTER TABLE `lab_resend_items`
  ADD CONSTRAINT `fk_lri_batch` FOREIGN KEY (`batch_id`) REFERENCES `lab_resend_batches` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_lri_horse` FOREIGN KEY (`horse_id`) REFERENCES `horses` (`id`),
  ADD CONSTRAINT `fk_lri_replacement` FOREIGN KEY (`replacement_id`) REFERENCES `sample_replacements` (`id`);

--
-- Constraints for table `owner_stables`
--
ALTER TABLE `owner_stables`
  ADD CONSTRAINT `fk_owner_stables_owner` FOREIGN KEY (`owner_id`) REFERENCES `owners` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `pedigree_book_printed_horses`
--
ALTER TABLE `pedigree_book_printed_horses`
  ADD CONSTRAINT `fk_printed_by` FOREIGN KEY (`printed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_printed_governorate` FOREIGN KEY (`governorate_id_snapshot`) REFERENCES `governorates` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_printed_horse` FOREIGN KEY (`horse_id`) REFERENCES `horses` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `pedigree_book_settings`
--
ALTER TABLE `pedigree_book_settings`
  ADD CONSTRAINT `fk_pedigree_book_settings_user` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `samples`
--
ALTER TABLE `samples`
  ADD CONSTRAINT `samples_ibfk_1` FOREIGN KEY (`horse_id`) REFERENCES `horses` (`id`),
  ADD CONSTRAINT `samples_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `samples_ibfk_3` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `sample_replacements`
--
ALTER TABLE `sample_replacements`
  ADD CONSTRAINT `fk_sr_horse` FOREIGN KEY (`horse_id`) REFERENCES `horses` (`id`),
  ADD CONSTRAINT `fk_sr_new_parent` FOREIGN KEY (`new_parent_horse_id`) REFERENCES `horses` (`id`),
  ADD CONSTRAINT `fk_sr_old_parent` FOREIGN KEY (`old_parent_horse_id`) REFERENCES `horses` (`id`),
  ADD CONSTRAINT `fk_sr_user` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `services`
--
ALTER TABLE `services`
  ADD CONSTRAINT `fk_services_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_services_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `fk_users_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
