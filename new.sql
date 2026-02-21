/*
SQLyog Community v13.3.0 (64 bit)
MySQL - 12.0.2-MariaDB : Database - ekta_cms
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
CREATE DATABASE /*!32312 IF NOT EXISTS*/`ekta_cms` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_uca1400_ai_ci */;

USE `ekta_cms`;

/*Table structure for table `contacts` */

DROP TABLE IF EXISTS `contacts`;

CREATE TABLE `contacts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `submitted_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

/*Data for the table `contacts` */

/*Table structure for table `content` */

DROP TABLE IF EXISTS `content`;

CREATE TABLE `content` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nepali_content` text DEFAULT NULL,
  `english_content` text DEFAULT NULL,
  `related` varchar(100) DEFAULT NULL COMMENT 'e.g. hero_title, footer_text',
  `page` varchar(50) DEFAULT NULL COMMENT 'e.g. index, about, contact',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=98 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `content` */

insert  into `content`(`id`,`nepali_content`,`english_content`,`related`,`page`) values 
(1,'समुदायहरू जोड्दै। अवसरहरू सिर्जना गर्दै।','CONNECTING COMMUNITIES. CREATING OPPORTUNITIES','hero_title','index'),
(2,'सामूहिक वृद्धि र विकासका लागि आफ्ना सीपहरू र स्रोतहरूको लाभ उठाउनुहोस्।','Leverage your skills and resources for collective growth and development.','hero_subtitle','index'),
(3,'सदस्य बन्नुहोस्','Become a Member','hero_cta1','index'),
(4,'सेवाहरू हेर्नुहोस्','View Services','hero_cta2','index'),
(5,'१०,०९०+','10,090+','stats_members','index'),
(6,'कुल सदस्यहरू','Total Members','stats_members_label','index'),
(7,'₨ १४६ करोड','₨ 1.46 Billion','stats_savings','index'),
(8,'कुल बचत','Total Savings','stats_savings_label','index'),
(9,'₨ ११० करोड','₨ 1.10 Billion','stats_loans','index'),
(10,'ऋण वितरण','Loan Distribution','stats_loans_label','index'),
(11,'२४+','24+','stats_experience','index'),
(12,'वर्षको अनुभव','Years of Experience','stats_experience_label','index'),
(13,'हाम्रा सेवाहरू','Our Services','services_title','index'),
(14,'बचत सेवाहरू','Savings Services','services_savings_title','index'),
(15,'नियमित बचत - ५% वार्षिक ब्याज','Regular Savings - 5% Annual Interest','services_regular_savings','index'),
(16,'बाल बचत - ५.५% वार्षिक ब्याज','Child Savings - 5.5% Annual Interest','services_child_savings','index'),
(17,'ज्येष्ठ नागरिक बचत - ४.५% वार्षिक ब्याज','Senior Citizen Savings - 4.5% Annual Interest','services_senior_savings','index'),
(18,'व्यापार बचत - ७% वार्षिक ब्याज','Business Savings - 7% Annual Interest','services_business_savings','index'),
(19,'ऋण सेवाहरू','Loan Services','services_loans_title','index'),
(20,'गृह ऋण - १०% वार्षिक ब्याज','Home Loan - 10% Annual Interest','services_home_loan','index'),
(21,'शिक्षा ऋण - ९.५% वार्षिक ब्याज','Education Loan - 9.5% Annual Interest','services_education_loan','index'),
(22,'व्यापार ऋण - १०% वार्षिक ब्याज','Business Loan - 10% Annual Interest','services_business_loan','index'),
(23,'कृषि ऋण - ९.५% वार्षिक ब्याज','Agriculture Loan - 9.5% Annual Interest','services_agriculture_loan','index'),
(24,'सहज ऋण - ८.५% वार्षिक ब्याज','Easy Loan - 8.5% Annual Interest','services_easy_loan','index'),
(25,'सदस्यता','Membership','membership_title','index'),
(26,'लाभहरू','Benefits','membership_benefits_title','index'),
(27,'बचतमा उच्च ब्याज दरहरू','High interest rates on savings','membership_benefit1','index'),
(28,'वार्षिक लाभांन वितरण','Annual dividend distribution','membership_benefit2','index'),
(29,'स्वास्थ्य बीमा सदस्यहरूका लागि','Health insurance for members','membership_benefit3','index'),
(30,'शैक्षिक छात्रवृत्तिहरू','Educational scholarships','membership_benefit4','index'),
(31,'वित्तीय साक्षरता प्रशिक्षण','Financial literacy training','membership_benefit5','index'),
(32,'सहज ऋण स्वीकृति','Easy loan approval','membership_benefit6','index'),
(33,'कसरी सदस्य बन्ने','How to Join','membership_how_to_join_title','index'),
(34,'सदस्यता फारम भर्नुहोस्','Fill membership form','membership_step1','index'),
(35,'न्यूनतम शेयर खरिद गर्नुहोस्','Purchase minimum shares','membership_step2','index'),
(36,'समिति स्वीकृति प्रक्रिया','Committee approval process','membership_step3','index'),
(37,'सबै सेवाहरू प्रयोग गर्न सुरु गर्नुहोस्','Start using all services','membership_step4','index'),
(38,'आवश्यक कागजातहरू','Required Documents','membership_documents_title','index'),
(39,'नागरिकता प्रमाणपत्रको प्रतिलिपि','Citizenship certificate copy','membership_doc1','index'),
(40,'२ पासपोर्ट साइज फोटोहरू','2 passport size photos','membership_doc2','index'),
(41,'शेयर रकम','Share amount','membership_doc3','index'),
(42,'सिफारिस पत्र (आवश्यक भएमा)','Recommendation letter (if required)','membership_doc4','index'),
(43,'समाचार र सूचनाहरू','News & Notices','news_title','index'),
(44,'ग्यालरी','Gallery','gallery_title','index'),
(45,'सम्पर्क गर्नुहोस्','Contact Us','contact_title','index'),
(46,'हामीलाई सम्पर्क गर्नुहोस्','Get in Touch','form_title','contact'),
(47,'नाम','Name','name_label','contact'),
(48,'इमेल','Email','email_label','contact'),
(49,'फोन','Phone','phone_label','contact'),
(50,'विषय','Subject','subject_label','contact'),
(51,'सन्देश','Message','message_label','contact'),
(52,'पठाउनुहोस्','Send','submit','contact'),
(53,'कार्यालय समय','Office Hours','office_hours_title','contact'),
(54,'सोमबार - शुक्रबार: ८ बजे - ५ बजे<br>शनिबार: ८ बजे - १२ बजे','Sunday - Friday: 8 AM - 5 PM<br>Saturday: 8 AM - 12 PM','office_hours','contact'),
(55,'एकता बहुउद्देश्यीय सहकारी संस्था लिमिटेड','Ekta Multipurpose Co-Operative Limited','page_title','about'),
(56,'समुदायलाई जोड्दै, अवसर सृजना गर्दै','Connecting Communities, Creating Opportunities','page_subtitle','about'),
(57,'स्थापना: २०८०-०७-२३ | दर्ता: प्रसौनी-०५, प्रस्तोका, बारा','Established on 2080-07-23 | Registered at Prasauni-05, Prastoka, Bara','established_info','about'),
(58,'हाम्रो यात्रा','Our Journey','intro_label','about'),
(59,'विश्वास, पारदर्शिता र आधुनिक वित्तीय अभ्यासमा निर्मित','Built on Trust, Transparency, and Modern Financial Practices','intro_title','about'),
(60,'एकता बहुउद्देश्यीय सहकारी संस्था लिमिटेड २०८०-०७-२३ मा हाम्रा सदस्यहरूलाई सेवा, सशक्तिकरण र सँगै बृद्धि गर्ने स्पष्ट उद्देश्यका साथ स्थापित भएको थियो। प्रसौनी-०५, प्रस्तोका, बारामा दर्ता भएको हाम्रो सहकारी विश्वास, पारदर्शिता र आधुनिक वित्तीय अभ्यासमा आधारित छ।','Ekta Multipurpose Co-Operative Limited was established on 2080-07-23 with a clear mission to serve, empower, and grow together with our members. Registered at Prasauni-05, Prastoka, Bara, our cooperative is built on trust, transparency, and modern financial practices.','intro_text1','about'),
(61,'सुरुदेखि नै, हामीले भरपर्दो र प्रविधि-संचालित सहकारी निर्माणमा ध्यान केन्द्रित गरेका छौं। एकताले स्थापनादेखि नै कोर बैंकिङ सिस्टम (CBS) लागू गरेको छ, जसले सबै लेनदेनहरू सुरक्षित, पारदर्शी र हाम्रा सदस्यहरूका लागि कुशल बनाएको छ।','From the very beginning, we have focused on building a reliable and technology-driven cooperative. Ekta has implemented a Core Banking System (CBS) from its establishment, making all transactions secure, transparent, and efficient for our members.','intro_text2','about'),
(62,'हामी को हौं','Who We Are','who_label','about'),
(63,'सदस्य-केन्द्रित वित्तीय संस्था','A Member-Focused Financial Institution','who_title','about'),
(64,'एकता बहुउद्देश्यीय सहकारी संस्था लिमिटेड समुदाय भित्र आर्थिक स्थिरता र आत्मनिर्भरता प्रवर्द्धन गर्न समर्पित सदस्य-केन्द्रित वित्तीय संस्था हो। हामी विश्वास गर्छौं कि सहकारीले दैनिक वित्तीय गतिविधिहरूलाई सरल, द्रुत र पहुँचयोग्य बनाउनुपर्छ।','Ekta Multipurpose Co-Operative Limited is a member-focused financial institution dedicated to promoting economic stability and self-reliance within the community. We believe a cooperative should make daily financial activities simple, fast, and accessible.','who_text1','about'),
(65,'डिजिटल प्रणाली र सदस्य-मैत्री सेवाहरूको साथ, हामी सुनिश्चित गर्दछौं कि हाम्रा सदस्यहरूले विभिन्न वित्तीय आवश्यकताहरूको लागि धेरै ठाउँमा जानुपर्दैन।','With digital systems and member-friendly services, we ensure that our members do not need to visit multiple places for different financial needs.','who_text2','about'),
(66,'हाम्रा उद्देश्यहरू','Our Objectives','objectives_label','about'),
(67,'रणनीतिक लक्ष्यहरू मार्फत समुदायलाई सशक्त बनाउँदै','Empowering Communities Through Strategic Goals','objectives_title','about'),
(68,'हामी केन्द्रित पहलहरू मार्फत आत्मनिर्भर समाज सृजना गर्न प्रतिबद्ध छौं','We are committed to creating a self-reliant society through focused initiatives','objectives_subtitle','about'),
(69,'सशक्तिकरण र आत्मनिर्भरता','Empowerment and Self-Reliance','obj1_title','about'),
(70,'हाम्रा सदस्यहरूको व्यक्तिगत र सामूहिक क्षमता बलियो बनाएर आत्मनिर्भर र स्वतन्त्र समाज निर्माणमा योगदान गर्ने।','To contribute to the creation of a self-reliant and independent society by strengthening the individual and collective capacity of our members.','obj1_text','about'),
(71,'आर्थिक विकास र पूँजी उपयोग','Economic Growth and Capital Utilization','obj2_title','about'),
(72,'सदस्यहरूको वास्तविक आवश्यकता र आय-उत्पादन क्षमता पहिचान गरी उत्पादनशील र आय-उन्मुख क्षेत्रहरूमा लगानीलाई प्रोत्साहित गर्ने, छरिएको राष्ट्रिय पूँजीको उचित उपयोग सुनिश्चित गर्दै।','To identify the real needs and income-generating potential of members and encourage investment in productive and income-oriented sectors, ensuring proper utilization of scattered national capital.','obj2_text','about'),
(73,'समुदाय सेवा र सहकारी मूल्यहरू','Community Service and Cooperative Values','obj3_title','about'),
(74,'सदस्यहरूको दैनिक जीवनमा सहयोग गर्ने र समाज भित्र सहकारी संस्थाहरूको वास्तविक मूल्य र महत्त्व प्रदर्शन गर्ने सेवा-उन्मुख कार्यक्रमहरू सञ्चालन गर्ने।','To operate service-oriented programs that support members in their daily lives and demonstrate the true value and importance of cooperative institutions within society.','obj3_text','about'),
(75,'हाम्रो प्रतिबद्धता','Our Commitment','commitment_label','about'),
(76,'छिटो, भरपर्दो र सुरक्षित वित्तीय सेवाहरू','Fast, Reliable, and Secure Financial Services','commitment_title','about'),
(77,'एकता बहुउद्देश्यीय सहकारी संस्था लिमिटेडमा, हामी छिटो, भरपर्दो र सुरक्षित वित्तीय सेवाहरू प्रदान गर्न प्रतिबद्ध छौं। हाम्रो लक्ष्य सरल छ:','At Ekta Multipurpose Co-Operative Limited, we are committed to providing fast, reliable, and secure financial services. Our goal is simple:','commitment_text1','about'),
(78,'प्रत्येक सदस्यको लागि वित्तीय सेवाहरूलाई सजिलो, पहुँचयोग्य र विश्वसनीय बनाउनु।','Make financial services easy, accessible, and trustworthy for every member.','commitment_highlight','about'),
(79,'एकताको साथ, तपाईंलाई आफ्नो वित्तीय आवश्यकताहरूको लागि अरू कतै जानु पर्दैन। सबै कुरा एउटै विश्वसनीय सहकारी अन्तर्गत उपलब्ध छ।','With Ekta, you do not need to go anywhere else for your financial needs. Everything is available under one trusted cooperative.','commitment_text2','about'),
(80,'तुरुन्त स्थानान्तरण','Instant Transfers','feature1_title','about'),
(81,'नेपालभरिका कुनै पनि बैंकमा एक मिनेटभित्र पैसा स्थानान्तरण गर्नुहोस्','Transfer money to any bank across Nepal within a minute','feature1_text','about'),
(82,'बिल भुक्तानी','Bill Payments','feature2_title','about'),
(83,'उपयोगिता बिल, बीमा प्रिमियम र अन्य','Utility bills, insurance premiums, and more','feature2_text','about'),
(84,'मोबाइल बैंकिङ','Mobile Banking','feature3_title','about'),
(85,'जुनसुकै ठाउँमा, जुनसुकै समय आफ्नो खाता पहुँच गर्नुहोस्','Access your account anywhere, anytime','feature3_text','about'),
(86,'सुरक्षित र पारदर्शी','Secure & Transparent','feature4_title','about'),
(87,'पूर्ण लेनदेन सुरक्षाको साथ CBS-सक्षम','CBS-enabled with complete transaction security','feature4_text','about'),
(88,'अध्यक्षबाट','From the Chairperson','chairman_label','about'),
(89,'अध्यक्षको सन्देश','Message from the Chairperson','chairman_heading','about'),
(90,'हाम्रा सम्मानित सदस्यहरू, शुभचिन्तकहरू र समुदायलाई न्यानो अभिवादन।\r\n\r\nएकता बहुउद्देश्यीय सहकारी संस्था लिमिटेड एउटा बलियो विश्वासका साथ स्थापित भएको थियो कि सहकारी केवल एक वित्तीय संस्था मात्र होइन, तर विश्वास, सहयोग र सामूहिक प्रगतिमा निर्मित साझा मञ्च हो।\r\n\r\nसुरुदेखि नै, हामीले पारदर्शिता, प्रविधि र सेवा-उन्मुख मूल्यहरूलाई प्राथमिकता दिएका छौं। यस दृष्टिकोण अनुरूप, एकताले स्थापनादेखि नै कोर बैंकिङ सिस्टम (CBS) लागू गर्यो र डिजिटल सेवाहरू, मोबाइल बैंकिङ र आधुनिक भुक्तानी प्रणालीहरू अपनायो। यी पहलहरूले हामीलाई हाम्रा सदस्यहरूलाई सुरक्षित, द्रुत र भरपर्दो वित्तीय सेवाहरू प्रदान गर्न मद्दत गरेको छ।\r\n\r\nआजको द्रुत-गतिको जीवनमा, सुविधा र समय दक्षता आवश्यक छ। यसलाई ध्यानमा राख्दै, एकताले नेपालभरिको कुनै पनि बैंक वा वित्तीय संस्थामा एक मिनेटमा पैसा स्थानान्तरण गर्ने, उपयोगिता बिल भुक्तानी, बीमा प्रिमियम भुक्तानी र अन्य दैनिक वित्तीय सेवाहरूको सुविधा प्रदान गर्दछ। हाम्रो उद्देश्य सदस्यहरूलाई उनीहरूको वित्तीय आवश्यकताहरूको लागि अरू कतै जानुपर्ने आवश्यकता नरहोस् भन्ने सुनिश्चित गर्नु हो।\r\n\r\nएकता बहुउद्देश्यीय सहकारी संस्था लिमिटेडको अध्यक्षको रूपमा, म हाम्रा सदस्यहरूको विश्वासलाई हाम्रो सबैभन्दा ठूलो सम्पत्ति मान्दछु। हामी सहकारी सिद्धान्तहरू, नैतिक अभ्यासहरू र जिम्मेवार व्यवस्थापनलाई कायम राख्न प्रतिबद्ध रहन्छौं जबकि हाम्रा सदस्यहरूको आर्थिक सशक्तिकरण र समुदायको समग्र विकासमा निरन्तर काम गरिरहेका छौं।\r\n\r\nम हाम्रा सबै सदस्यहरू, कर्मचारीहरू र शुभचिन्तकहरूलाई एकतामा निरन्तर समर्थन र विश्वासको लागि हार्दिक धन्यवाद दिन चाहन्छु।\r\n\r\nआउनुहोस्, हामी बलियो सदस्यहरू, सशक्त समुदायहरू र दिगो विकासको भविष्यतर्फ सँगै अघि बढौं।','Warm greetings to all our respected members, well-lovers, and the community.\\n\\nEkta Multipurpose Co-Operative Limited was established with a strong belief that a cooperative is not merely a financial institution, but a shared platform built on trust, cooperation, and collective progress.\\n\\nFrom the very beginning, we have prioritized transparency, technology, and service-oriented values. In line with this vision, Ekta implemented a Core Banking System (CBS) from its establishment and adopted digital services, mobile banking, and modern payment systems. These initiatives have helped us deliver secure, fast, and reliable financial services to our members.\\n\\nIn today\'s fast-paced life, convenience and time efficiency are essential. Keeping this in mind, Ekta provides facilities to transfer money to any bank or financial institution across Nepal within a minute, along with utility bill payments, insurance premium payments, and other daily financial services. Our aim is to ensure that members do not need to go elsewhere for their financial needs.\\n\\nAs the Chairperson of Ekta Multipurpose Co-Operative Limited, I consider the trust of our members to be our greatest asset. We remain committed to upholding cooperative principles, ethical practices, and responsible management while continuously working towards the economic empowerment of our members and the overall development of the community.\\n\\nI would like to sincerely thank all our members, employees, and well-wishers for their continuous support and confidence in Ekta.\\n\\nLet us move forward together towards a future of strong members, empowered communities, and sustainable growth.','chairman_message','about'),
(91,'प्रियंका शाह','Priyanka Shah','chairman_name','about'),
(92,'अध्यक्ष','Chairperson','chairman_position','about'),
(93,'एकता बहुउद्देश्यीय सहकारी संस्था लिमिटेड','Ekta Multipurpose Co-Operative Limited','chairman_org','about'),
(94,'हाम्रो सहकारी परिवारमा सामेल हुन तयार हुनुहुन्छ?','Ready to Join Our Cooperative Family?','cta_title','about'),
(95,'समुदाय-संचालित वित्तीय सेवाहरूको शक्ति अनुभव गर्नुहोस्','Experience the power of community-driven financial services','cta_subtitle','about'),
(96,'आज नै सदस्य बन्नुहोस्','Become a Member Today','cta_button','about'),
(97,'प्रसौनी गाउँपालिका भरि','All over Prasauni Rural Municipality','working_area','about');

/*Table structure for table `gallery` */

DROP TABLE IF EXISTS `gallery`;

CREATE TABLE `gallery` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title_ne` varchar(255) DEFAULT NULL,
  `title_en` varchar(255) DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `uploaded_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

/*Data for the table `gallery` */

/*Table structure for table `kyc_applications` */

DROP TABLE IF EXISTS `kyc_applications`;

CREATE TABLE `kyc_applications` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `citizen_number` varchar(50) DEFAULT NULL,
  `mobile` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `district` varchar(100) DEFAULT NULL,
  `municipality` varchar(100) DEFAULT NULL,
  `ward_no` varchar(10) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'pending',
  `submitted_at` datetime DEFAULT current_timestamp(),
  `full_data` text DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

/*Data for the table `kyc_applications` */

/*Table structure for table `members` */

DROP TABLE IF EXISTS `members`;

CREATE TABLE `members` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `citizen_number` varchar(50) DEFAULT NULL,
  `mobile` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `district` varchar(100) DEFAULT NULL,
  `municipality` varchar(100) DEFAULT NULL,
  `ward_no` varchar(10) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `membership_number` varchar(50) DEFAULT NULL,
  `joined_date` datetime DEFAULT current_timestamp(),
  `status` varchar(20) DEFAULT 'active',
  PRIMARY KEY (`id`),
  UNIQUE KEY `membership_number` (`membership_number`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

/*Data for the table `members` */

/*Table structure for table `news` */

DROP TABLE IF EXISTS `news`;

CREATE TABLE `news` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title_ne` varchar(255) DEFAULT NULL,
  `title_en` varchar(255) DEFAULT NULL,
  `content_ne` text DEFAULT NULL,
  `content_en` text DEFAULT NULL,
  `date_posted` datetime DEFAULT current_timestamp(),
  `image` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

/*Data for the table `news` */

insert  into `news`(`id`,`title_ne`,`title_en`,`content_ne`,`content_en`,`date_posted`,`image`) values 
(1,'प्रथम वार्षिक साधारण सभा र कार्यक्षेत्र विस्तार निर्णय','First Annual General Meeting and Working Area Expansion Decision','एकता बहुउद्देश्यीय सहकारी संस्था लि. ले आफ्नो पहिलो वर्ष सफलतापूर्वक पार गरेको छ। हालै सम्पन्न बैठकले ग्राहकहरूको मागलाई मध्यनजर गर्दै हाल रहेको कार्यक्षेत्र लगायत प्रसौनी गाउँपालिका भरी कार्यक्षेत्र विस्तार गर्ने निर्णय सर्वसम्मतिले पारित गरेको छ। साथै, आर्थिक वर्ष २०८१/०८२ को वार्षिक प्रतिवेदन पनि अध्यक्षबाट अनुमोदन गरिएको छ।','Ekta Multipurpose Cooperative Ltd. has successfully completed its first year. The recent meeting unanimously passed the decision to expand its working area to cover the entire Prasauni Rural Municipality, keeping in mind the demands of the customers. Additionally, the annual report for the fiscal year 2081/082 has been approved by the Chairperson.','2026-02-07 16:33:21',NULL);

/*Table structure for table `settings` */

DROP TABLE IF EXISTS `settings`;

CREATE TABLE `settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `key_name` varchar(50) DEFAULT NULL,
  `value` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `key_name` (`key_name`)
) ENGINE=InnoDB AUTO_INCREMENT=39 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

/*Data for the table `settings` */

insert  into `settings`(`id`,`key_name`,`value`) values 
(1,'phone','9802592640, 980-2595892, 980-2596563'),
(2,'email','ektamultipurpose80@gmail.com'),
(3,'address_ne','प्रसौनी-५, प्रस्तोका, बारा'),
(4,'address_en','Prasauni-5, Prastoka, Bara, Nepal'),
(5,'org_name_ne','एकता बहुउद्देश्यीय सहकारी संस्था लि.'),
(6,'org_name_en','Ekta Multipurpose Co-Operative Ltd.'),
(7,'tagline_ne','समुदायहरू जोड्दै। अवसरहरू सिर्जना गर्दै।'),
(8,'tagline_en','CONNECTING COMMUNITIES. CREATING OPPORTUNITIES'),
(33,'popup_notice_status','enabled'),
(37,'popup_notice_image','uploads/notices/699331983e0f0.jpg');

/*Table structure for table `teams` */

DROP TABLE IF EXISTS `teams`;

CREATE TABLE `teams` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name_ne` varchar(255) DEFAULT NULL,
  `name_en` varchar(255) DEFAULT NULL,
  `position_ne` varchar(255) DEFAULT NULL,
  `position_en` varchar(255) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `type` varchar(50) DEFAULT 'board',
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `display_order` int(11) DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

/*Data for the table `teams` */

/*Table structure for table `users` */

DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` varchar(20) DEFAULT 'admin',
  `reset_token` varchar(100) DEFAULT NULL,
  `token_expiry` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

/*Data for the table `users` */

insert  into `users`(`id`,`username`,`email`,`password`,`role`,`reset_token`,`token_expiry`) values 
(1,'admin','admin@example.com','$2y$12$/Fy0y4YhvTYPHBD1ywvWF.N9gmreRy2yTboSCN/0uPIeSYdod2w3i','admin',NULL,NULL);

/*Table structure for table `videos` */

DROP TABLE IF EXISTS `videos`;

CREATE TABLE `videos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) DEFAULT NULL,
  `video_url` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

/*Data for the table `videos` */

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
