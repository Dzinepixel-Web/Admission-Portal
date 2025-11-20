/*
SQLyog Community v13.3.0 (64 bit)
MySQL - 5.7.35 : Database - cgu_registration
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
CREATE DATABASE /*!32312 IF NOT EXISTS*/`cgu_registration` /*!40100 DEFAULT CHARACTER SET latin1 */;

USE `cgu_registration`;

/*Table structure for table `cr_branch` */

DROP TABLE IF EXISTS `cr_branch`;

CREATE TABLE `cr_branch` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `course_id` int(11) NOT NULL,
  `name` text,
  `duration` varchar(100) DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=32 DEFAULT CHARSET=latin1;

/*Data for the table `cr_branch` */

insert  into `cr_branch`(`id`,`course_id`,`name`,`duration`,`status`) values 
(1,1,'Computer Science and Engineering','4',1),
(2,1,'Mechanical Engineering','4',1),
(3,1,'Civil Engineering','4',1),
(4,1,'Electrical Engineering','4',1),
(5,1,'Electrical and Electronics Engineering','4',1),
(6,1,'Electronics and Communication Engineering','4',1),
(7,2,'Computer Science and Engineering(LE)','3',1),
(8,2,'Mechanical Engineering(LE)','3',1),
(9,2,'Civil Engineering(LE)','3',1),
(10,2,'Electrical Engineering(LE)','3',1),
(11,2,'Electrical and Electronics Engineering(LE)','3',1),
(12,2,'Electronics and Communication Engineering(LE)','3',1),
(13,3,'Bachelor In Business Administartion','3',1),
(14,4,'Bachelor of Computer Applications','3',1),
(15,5,'Mechanical Engineering','2',1),
(16,5,'Electrical Engineering','2',1),
(17,5,'Computer Science Engineering','2',1),
(18,5,'Electronics and Communication Engineering','2',1),
(19,6,'Master of Computer Applications','2',1),
(20,7,'General Management','2',1),
(21,7,'Retail Management','2',1),
(22,7,'Logistic & Supply Chain Management','2',1),
(23,8,'Computer Science and Engineering','3',1),
(24,8,'Mechanical Engineering','3',1),
(25,8,'Civil Engineering','3',1),
(26,8,'Electrical Engineering','3',1),
(27,9,'Computer Science and Engineering(LE)','2',1),
(28,9,'Mechanical Engineering(LE)','2',1),
(29,9,'Civil Engineering(LE)','2',1),
(30,9,'Electrical Engineering','2',1),
(31,1,'Some','4',1);

/*Table structure for table `cr_callback` */

DROP TABLE IF EXISTS `cr_callback`;

CREATE TABLE `cr_callback` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `applicant_name` text,
  `applicant_email_id` text,
  `applicant_country` varchar(100) DEFAULT NULL,
  `applicant_phone_no` varchar(15) DEFAULT NULL,
  `applicant_course` text,
  `applicant_state` int(111) DEFAULT NULL,
  `course_branch` int(111) DEFAULT NULL,
  `create_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `logpassword` text,
  `app_status` varchar(1) DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=latin1;

/*Data for the table `cr_callback` */

insert  into `cr_callback`(`id`,`applicant_name`,`applicant_email_id`,`applicant_country`,`applicant_phone_no`,`applicant_course`,`applicant_state`,`course_branch`,`create_date`,`logpassword`,`app_status`) values 
(1,'Chittaranjan Mohanta','chittaranjan@dzinepixel.com','99','7751833893','6',19,19,'2025-10-27 10:46:26','X8RaIN','1'),
(2,'Kumar Bapi','chittaranjanmohanta67@gmail.com','99','7751833893','4',19,14,'2025-10-27 11:51:57','oEFaz4','1'),
(3,'Chittaranjan Mohanta','chpranjan@gmai.com','99','7751833893','4',19,14,'2025-10-27 13:00:43','3EXGlG','1'),
(4,'Cheenmoy Prakash','cheenmoy@gmail.com','99','8847853679','7',19,20,'2025-10-27 13:19:44','Qk2hM3','1'),
(5,'Manas','pohaki4488@wacold.com','99','0000000000','4',19,14,'2025-11-04 11:11:17','xtAKq1','1');

/*Table structure for table `cr_country` */

DROP TABLE IF EXISTS `cr_country`;

CREATE TABLE `cr_country` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `iso` varchar(5) DEFAULT NULL,
  `name` text,
  `nicename` text,
  `iso3` varchar(10) DEFAULT NULL,
  `numcode` varchar(20) DEFAULT NULL,
  `phonecode` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=252 DEFAULT CHARSET=latin1;

/*Data for the table `cr_country` */

insert  into `cr_country`(`id`,`iso`,`name`,`nicename`,`iso3`,`numcode`,`phonecode`) values 
(1,'AF','AFGHANISTAN','Afghanistan','AFG','4',93),
(2,'AL','ALBANIA','Albania','ALB','8',355),
(3,'DZ','ALGERIA','Algeria','DZA','12',213),
(4,'AS','AMERICAN SAMOA','American Samoa','ASM','16',1684),
(5,'AD','ANDORRA','Andorra','AND','20',376),
(6,'AO','ANGOLA','Angola','AGO','24',244),
(7,'AI','ANGUILLA','Anguilla','AIA','660',1264),
(8,'AQ','ANTARCTICA','Antarctica','ATA','10',0),
(9,'AG','ANTIGUA AND BARBUDA','Antigua and Barbuda','ATG','28',1268),
(10,'AR','ARGENTINA','Argentina','ARG','32',54),
(11,'AM','ARMENIA','Armenia','ARM','51',374),
(12,'AW','ARUBA','Aruba','ABW','533',297),
(13,'AU','AUSTRALIA','Australia','AUS','36',61),
(14,'AT','AUSTRIA','Austria','AUT','40',43),
(15,'AZ','AZERBAIJAN','Azerbaijan','AZE','31',994),
(16,'BS','BAHAMAS','Bahamas','BHS','44',1242),
(17,'BH','BAHRAIN','Bahrain','BHR','48',973),
(18,'BD','BANGLADESH','Bangladesh','BGD','50',880),
(19,'BB','BARBADOS','Barbados','BRB','52',1246),
(20,'BY','BELARUS','Belarus','BLR','112',375),
(21,'BE','BELGIUM','Belgium','BEL','56',32),
(22,'BZ','BELIZE','Belize','BLZ','84',501),
(23,'BJ','BENIN','Benin','BEN','204',229),
(24,'BM','BERMUDA','Bermuda','BMU','60',1441),
(25,'BT','BHUTAN','Bhutan','BTN','64',975),
(26,'BO','BOLIVIA','Bolivia','BOL','68',591),
(27,'BA','BOSNIA AND HERZEGOVINA','Bosnia and Herzegovina','BIH','70',387),
(28,'BW','BOTSWANA','Botswana','BWA','72',267),
(29,'BV','BOUVET ISLAND','Bouvet Island','BVT','74',0),
(30,'BR','BRAZIL','Brazil','BRA','76',55),
(31,'IO','BRITISH INDIAN OCEAN TERRITORY','British Indian Ocean Territory','IOT','86',246),
(32,'BN','BRUNEI DARUSSALAM','Brunei Darussalam','BRN','96',673),
(33,'BG','BULGARIA','Bulgaria','BGR','100',359),
(34,'BF','BURKINA FASO','Burkina Faso','BFA','854',226),
(35,'BI','BURUNDI','Burundi','BDI','108',257),
(36,'KH','CAMBODIA','Cambodia','KHM','116',855),
(37,'CM','CAMEROON','Cameroon','CMR','120',237),
(38,'CA','CANADA','Canada','CAN','124',1),
(39,'CV','CAPE VERDE','Cape Verde','CPV','132',238),
(40,'KY','CAYMAN ISLANDS','Cayman Islands','CYM','136',1345),
(41,'CF','CENTRAL AFRICAN REPUBLIC','Central African Republic','CAF','140',236),
(42,'TD','CHAD','Chad','TCD','148',235),
(43,'CL','CHILE','Chile','CHL','152',56),
(44,'CN','CHINA','China','CHN','156',86),
(45,'CX','CHRISTMAS ISLAND','Christmas Island','CXR','162',61),
(46,'CC','COCOS (KEELING) ISLANDS','Cocos (Keeling) Islands',NULL,NULL,672),
(47,'CO','COLOMBIA','Colombia','COL','170',57),
(48,'KM','COMOROS','Comoros','COM','174',269),
(49,'CG','CONGO','Congo','COG','178',242),
(50,'CD','CONGO, THE DEMOCRATIC REPUBLIC OF THE','Congo, the Democratic Republic of the','COD','180',243),
(51,'CK','COOK ISLANDS','Cook Islands','COK','184',682),
(52,'CR','COSTA RICA','Costa Rica','CRI','188',506),
(53,'CI','COTE D\'IVOIRE','Cote D\'Ivoire','CIV','384',225),
(54,'HR','CROATIA','Croatia','HRV','191',385),
(55,'CU','CUBA','Cuba','CUB','192',53),
(56,'CY','CYPRUS','Cyprus','CYP','196',357),
(57,'CZ','CZECHIA','Czech Republic','CZE','203',420),
(58,'DK','DENMARK','Denmark','DNK','208',45),
(59,'DJ','DJIBOUTI','Djibouti','DJI','262',253),
(60,'DM','DOMINICA','Dominica','DMA','212',1767),
(61,'DO','DOMINICAN REPUBLIC','Dominican Republic','DOM','214',1),
(62,'EC','ECUADOR','Ecuador','ECU','218',593),
(63,'EG','EGYPT','Egypt','EGY','818',20),
(64,'SV','EL SALVADOR','El Salvador','SLV','222',503),
(65,'GQ','EQUATORIAL GUINEA','Equatorial Guinea','GNQ','226',240),
(66,'ER','ERITREA','Eritrea','ERI','232',291),
(67,'EE','ESTONIA','Estonia','EST','233',372),
(68,'ET','ETHIOPIA','Ethiopia','ETH','231',251),
(69,'FK','FALKLAND ISLANDS (MALVINAS)','Falkland Islands (Malvinas)','FLK','238',500),
(70,'FO','FAROE ISLANDS','Faroe Islands','FRO','234',298),
(71,'FJ','FIJI','Fiji','FJI','242',679),
(72,'FI','FINLAND','Finland','FIN','246',358),
(73,'FR','FRANCE','France','FRA','250',33),
(74,'GF','FRENCH GUIANA','French Guiana','GUF','254',594),
(75,'PF','FRENCH POLYNESIA','French Polynesia','PYF','258',689),
(76,'TF','FRENCH SOUTHERN TERRITORIES','French Southern Territories','ATF','260',0),
(77,'GA','GABON','Gabon','GAB','266',241),
(78,'GM','GAMBIA','Gambia','GMB','270',220),
(79,'GE','GEORGIA','Georgia','GEO','268',995),
(80,'DE','GERMANY','Germany','DEU','276',49),
(81,'GH','GHANA','Ghana','GHA','288',233),
(82,'GI','GIBRALTAR','Gibraltar','GIB','292',350),
(83,'GR','GREECE','Greece','GRC','300',30),
(84,'GL','GREENLAND','Greenland','GRL','304',299),
(85,'GD','GRENADA','Grenada','GRD','308',1473),
(86,'GP','GUADELOUPE','Guadeloupe','GLP','312',590),
(87,'GU','GUAM','Guam','GUM','316',1671),
(88,'GT','GUATEMALA','Guatemala','GTM','320',502),
(89,'GN','GUINEA','Guinea','GIN','324',224),
(90,'GW','GUINEA-BISSAU','Guinea-Bissau','GNB','624',245),
(91,'GY','GUYANA','Guyana','GUY','328',592),
(92,'HT','HAITI','Haiti','HTI','332',509),
(93,'HM','HEARD ISLAND AND MCDONALD ISLANDS','Heard Island and Mcdonald Islands','HMD','334',0),
(94,'VA','HOLY SEE (VATICAN CITY STATE)','Holy See (Vatican City State)','VAT','336',39),
(95,'HN','HONDURAS','Honduras','HND','340',504),
(96,'HK','HONG KONG','Hong Kong','HKG','344',852),
(97,'HU','HUNGARY','Hungary','HUN','348',36),
(98,'IS','ICELAND','Iceland','ISL','352',354),
(99,'IN','INDIA','India','IND','356',91),
(100,'ID','INDONESIA','Indonesia','IDN','360',62),
(101,'IR','IRAN, ISLAMIC REPUBLIC OF','Iran, Islamic Republic of','IRN','364',98),
(102,'IQ','IRAQ','Iraq','IRQ','368',964),
(103,'IE','IRELAND','Ireland','IRL','372',353),
(104,'IL','ISRAEL','Israel','ISR','376',972),
(105,'IT','ITALY','Italy','ITA','380',39),
(106,'JM','JAMAICA','Jamaica','JAM','388',1876),
(107,'JP','JAPAN','Japan','JPN','392',81),
(108,'JO','JORDAN','Jordan','JOR','400',962),
(109,'KZ','KAZAKHSTAN','Kazakhstan','KAZ','398',7),
(110,'KE','KENYA','Kenya','KEN','404',254),
(111,'KI','KIRIBATI','Kiribati','KIR','296',686),
(112,'KP','KOREA, DEMOCRATIC PEOPLE\'S REPUBLIC OF','Korea, Democratic People\'s Republic of','PRK','408',850),
(113,'KR','KOREA, REPUBLIC OF','Korea, Republic of','KOR','410',82),
(114,'KW','KUWAIT','Kuwait','KWT','414',965),
(115,'KG','KYRGYZSTAN','Kyrgyzstan','KGZ','417',996),
(116,'LA','LAO PEOPLE\'S DEMOCRATIC REPUBLIC','Lao People\'s Democratic Republic','LAO','418',856),
(117,'LV','LATVIA','Latvia','LVA','428',371),
(118,'LB','LEBANON','Lebanon','LBN','422',961),
(119,'LS','LESOTHO','Lesotho','LSO','426',266),
(120,'LR','LIBERIA','Liberia','LBR','430',231),
(121,'LY','LIBYAN ARAB JAMAHIRIYA','Libyan Arab Jamahiriya','LBY','434',218),
(122,'LI','LIECHTENSTEIN','Liechtenstein','LIE','438',423),
(123,'LT','LITHUANIA','Lithuania','LTU','440',370),
(124,'LU','LUXEMBOURG','Luxembourg','LUX','442',352),
(125,'MO','MACAO','Macao','MAC','446',853),
(126,'MK','NORTH MACEDONIA','North Macedonia','MKD','807',389),
(127,'MG','MADAGASCAR','Madagascar','MDG','450',261),
(128,'MW','MALAWI','Malawi','MWI','454',265),
(129,'MY','MALAYSIA','Malaysia','MYS','458',60),
(130,'MV','MALDIVES','Maldives','MDV','462',960),
(131,'ML','MALI','Mali','MLI','466',223),
(132,'MT','MALTA','Malta','MLT','470',356),
(133,'MH','MARSHALL ISLANDS','Marshall Islands','MHL','584',692),
(134,'MQ','MARTINIQUE','Martinique','MTQ','474',596),
(135,'MR','MAURITANIA','Mauritania','MRT','478',222),
(136,'MU','MAURITIUS','Mauritius','MUS','480',230),
(137,'YT','MAYOTTE','Mayotte','MYT','175',269),
(138,'MX','MEXICO','Mexico','MEX','484',52),
(139,'FM','MICRONESIA, FEDERATED STATES OF','Micronesia, Federated States of','FSM','583',691),
(140,'MD','MOLDOVA, REPUBLIC OF','Moldova, Republic of','MDA','498',373),
(141,'MC','MONACO','Monaco','MCO','492',377),
(142,'MN','MONGOLIA','Mongolia','MNG','496',976),
(143,'MS','MONTSERRAT','Montserrat','MSR','500',1664),
(144,'MA','MOROCCO','Morocco','MAR','504',212),
(145,'MZ','MOZAMBIQUE','Mozambique','MOZ','508',258),
(146,'MM','MYANMAR','Myanmar','MMR','104',95),
(147,'NA','NAMIBIA','Namibia','NAM','516',264),
(148,'NR','NAURU','Nauru','NRU','520',674),
(149,'NP','NEPAL','Nepal','NPL','524',977),
(150,'NL','NETHERLANDS','Netherlands','NLD','528',31),
(151,'AN','NETHERLANDS ANTILLES','Netherlands Antilles','ANT','530',599),
(152,'NC','NEW CALEDONIA','New Caledonia','NCL','540',687),
(153,'NZ','NEW ZEALAND','New Zealand','NZL','554',64),
(154,'NI','NICARAGUA','Nicaragua','NIC','558',505),
(155,'NE','NIGER','Niger','NER','562',227),
(156,'NG','NIGERIA','Nigeria','NGA','566',234),
(157,'NU','NIUE','Niue','NIU','570',683),
(158,'NF','NORFOLK ISLAND','Norfolk Island','NFK','574',672),
(159,'MP','NORTHERN MARIANA ISLANDS','Northern Mariana Islands','MNP','580',1670),
(160,'NO','NORWAY','Norway','NOR','578',47),
(161,'OM','OMAN','Oman','OMN','512',968),
(162,'PK','PAKISTAN','Pakistan','PAK','586',92),
(163,'PW','PALAU','Palau','PLW','585',680),
(164,'PS','PALESTINIAN TERRITORY, OCCUPIED','Palestinian Territory, Occupied',NULL,NULL,970),
(165,'PA','PANAMA','Panama','PAN','591',507),
(166,'PG','PAPUA NEW GUINEA','Papua New Guinea','PNG','598',675),
(167,'PY','PARAGUAY','Paraguay','PRY','600',595),
(168,'PE','PERU','Peru','PER','604',51),
(169,'PH','PHILIPPINES','Philippines','PHL','608',63),
(170,'PN','PITCAIRN','Pitcairn','PCN','612',0),
(171,'PL','POLAND','Poland','POL','616',48),
(172,'PT','PORTUGAL','Portugal','PRT','620',351),
(173,'PR','PUERTO RICO','Puerto Rico','PRI','630',1787),
(174,'QA','QATAR','Qatar','QAT','634',974),
(175,'RE','REUNION','Reunion','REU','638',262),
(176,'RO','ROMANIA','Romania','ROU','642',40),
(177,'RU','RUSSIAN FEDERATION','Russian Federation','RUS','643',7),
(178,'RW','RWANDA','Rwanda','RWA','646',250),
(179,'SH','SAINT HELENA','Saint Helena','SHN','654',290),
(180,'KN','SAINT KITTS AND NEVIS','Saint Kitts and Nevis','KNA','659',1869),
(181,'LC','SAINT LUCIA','Saint Lucia','LCA','662',1758),
(182,'PM','SAINT PIERRE AND MIQUELON','Saint Pierre and Miquelon','SPM','666',508),
(183,'VC','SAINT VINCENT AND THE GRENADINES','Saint Vincent and the Grenadines','VCT','670',1784),
(184,'WS','SAMOA','Samoa','WSM','882',684),
(185,'SM','SAN MARINO','San Marino','SMR','674',378),
(186,'ST','SAO TOME AND PRINCIPE','Sao Tome and Principe','STP','678',239),
(187,'SA','SAUDI ARABIA','Saudi Arabia','SAU','682',966),
(188,'SN','SENEGAL','Senegal','SEN','686',221),
(189,'RS','SERBIA','Serbia','SRB','688',381),
(190,'SC','SEYCHELLES','Seychelles','SYC','690',248),
(191,'SL','SIERRA LEONE','Sierra Leone','SLE','694',232),
(192,'SG','SINGAPORE','Singapore','SGP','702',65),
(193,'SK','SLOVAKIA','Slovakia','SVK','703',421),
(194,'SI','SLOVENIA','Slovenia','SVN','705',386),
(195,'SB','SOLOMON ISLANDS','Solomon Islands','SLB','90',677),
(196,'SO','SOMALIA','Somalia','SOM','706',252),
(197,'ZA','SOUTH AFRICA','South Africa','ZAF','710',27),
(198,'GS','SOUTH GEORGIA AND THE SOUTH SANDWICH ISLANDS','South Georgia and the South Sandwich Islands','SGS','239',0),
(199,'ES','SPAIN','Spain','ESP','724',34),
(200,'LK','SRI LANKA','Sri Lanka','LKA','144',94),
(201,'SD','SUDAN','Sudan','SDN','736',249),
(202,'SR','SURINAME','Suriname','SUR','740',597),
(203,'SJ','SVALBARD AND JAN MAYEN','Svalbard and Jan Mayen','SJM','744',47),
(204,'SZ','SWAZILAND','Swaziland','SWZ','748',268),
(205,'SE','SWEDEN','Sweden','SWE','752',46),
(206,'CH','SWITZERLAND','Switzerland','CHE','756',41),
(207,'SY','SYRIAN ARAB REPUBLIC','Syrian Arab Republic','SYR','760',963),
(208,'TW','TAIWAN, PROVINCE OF CHINA','Taiwan, Province of China','TWN','158',886),
(209,'TJ','TAJIKISTAN','Tajikistan','TJK','762',992),
(210,'TZ','TANZANIA, UNITED REPUBLIC OF','Tanzania, United Republic of','TZA','834',255),
(211,'TH','THAILAND','Thailand','THA','764',66),
(212,'TL','TIMOR-LESTE','Timor-Leste','TLS','626',670),
(213,'TG','TOGO','Togo','TGO','768',228),
(214,'TK','TOKELAU','Tokelau','TKL','772',690),
(215,'TO','TONGA','Tonga','TON','776',676),
(216,'TT','TRINIDAD AND TOBAGO','Trinidad and Tobago','TTO','780',1868),
(217,'TN','TUNISIA','Tunisia','TUN','788',216),
(218,'TR','TÜRKIYE','Türkiye, The Republic of','TUR','792',90),
(219,'TM','TURKMENISTAN','Turkmenistan','TKM','795',993),
(220,'TC','TURKS AND CAICOS ISLANDS','Turks and Caicos Islands','TCA','796',1649),
(221,'TV','TUVALU','Tuvalu','TUV','798',688),
(222,'UG','UGANDA','Uganda','UGA','800',256),
(223,'UA','UKRAINE','Ukraine','UKR','804',380),
(224,'AE','UNITED ARAB EMIRATES','United Arab Emirates','ARE','784',971),
(225,'GB','UNITED KINGDOM','United Kingdom','GBR','826',44),
(226,'US','UNITED STATES','United States','USA','840',1),
(227,'UM','UNITED STATES MINOR OUTLYING ISLANDS','United States Minor Outlying Islands','UMI','581',1),
(228,'UY','URUGUAY','Uruguay','URY','858',598),
(229,'UZ','UZBEKISTAN','Uzbekistan','UZB','860',998),
(230,'VU','VANUATU','Vanuatu','VUT','548',678),
(231,'VE','VENEZUELA','Venezuela','VEN','862',58),
(232,'VN','VIET NAM','Viet Nam','VNM','704',84),
(233,'VG','VIRGIN ISLANDS, BRITISH','Virgin Islands, British','VGB','92',1284),
(234,'VI','VIRGIN ISLANDS, U.S.','Virgin Islands, U.s.','VIR','850',1340),
(235,'WF','WALLIS AND FUTUNA','Wallis and Futuna','WLF','876',681),
(236,'EH','WESTERN SAHARA','Western Sahara','ESH','732',212),
(237,'YE','YEMEN','Yemen','YEM','887',967),
(238,'ZM','ZAMBIA','Zambia','ZMB','894',260),
(239,'ZW','ZIMBABWE','Zimbabwe','ZWE','716',263),
(240,'ME','MONTENEGRO','Montenegro','MNE','499',382),
(241,'XK','KOSOVO','Kosovo','XKX','0',383),
(242,'AX','ALAND ISLANDS','Aland Islands','ALA','248',358),
(243,'BQ','BONAIRE, SINT EUSTATIUS AND SABA','Bonaire, Sint Eustatius and Saba','BES','535',599),
(244,'CW','CURACAO','Curacao','CUW','531',599),
(245,'GG','GUERNSEY','Guernsey','GGY','831',44),
(246,'IM','ISLE OF MAN','Isle of Man','IMN','833',44),
(247,'JE','JERSEY','Jersey','JEY','832',44),
(248,'BL','SAINT BARTHELEMY','Saint Barthelemy','BLM','652',590),
(249,'MF','SAINT MARTIN','Saint Martin','MAF','663',590),
(250,'SX','SINT MAARTEN','Sint Maarten','SXM','534',1),
(251,'SS','SOUTH SUDAN','South Sudan','SSD','728',211);

/*Table structure for table `cr_course` */

DROP TABLE IF EXISTS `cr_course`;

CREATE TABLE `cr_course` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(200) DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT '1',
  `session` varchar(100) DEFAULT NULL,
  `amount` varchar(111) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=latin1;

/*Data for the table `cr_course` */

insert  into `cr_course`(`id`,`name`,`status`,`session`,`amount`) values 
(1,'B.Tech',1,'2025-2029','4,00,000'),
(2,'B.Tech LE',1,'2025-2028','4,00,000'),
(3,'BBA',1,'2025-2028','4,00,000'),
(4,'BCA',1,'2025-2028','4,00,000'),
(5,'M.Tech',1,'2025-2028','4,00,000'),
(6,'MCA',1,'2025-2028','4,00,000'),
(7,'MBA',1,'2025-2028','4,00,000'),
(8,'Diploma',1,'2025-2028','4,00,000'),
(9,'Diploma LE',1,'2025-2028','4,00,000');

/*Table structure for table `cr_state` */

DROP TABLE IF EXISTS `cr_state`;

CREATE TABLE `cr_state` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `country_id` int(11) DEFAULT NULL,
  `name` text,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=35 DEFAULT CHARSET=latin1;

/*Data for the table `cr_state` */

insert  into `cr_state`(`id`,`country_id`,`name`) values 
(1,99,'Andhra Pradesh'),
(2,99,'Arunachal Pradesh'),
(3,99,'Assam'),
(4,99,'Bihar'),
(5,99,'Chhattisgarh'),
(6,99,'Goa'),
(7,99,'Gujarat'),
(8,99,'Haryana'),
(9,99,'Himachal Pradesh'),
(10,99,'Jharkhand'),
(11,99,'Karnataka'),
(12,99,'Kerala'),
(13,99,'Madhya Pradesh'),
(14,99,'Maharashtra'),
(15,99,'Manipur'),
(16,99,'Meghalaya'),
(17,99,'Mizoram'),
(18,99,'Nagaland'),
(19,99,'Odisha'),
(20,99,'Punjab'),
(21,99,'Rajasthan'),
(22,99,'Sikkim'),
(23,99,'Tamil Nadu'),
(24,99,'Telangana'),
(25,99,'Tripura'),
(26,99,'Uttar Pradesh'),
(27,99,'Uttarakhand'),
(28,99,'West Bengal'),
(29,99,'Andaman and Nicobar Islands'),
(30,99,'Chandigarh'),
(31,99,'Dadra and Nagar Haveli and Daman and Diu'),
(32,99,'Lakshadweep'),
(33,99,'Delhi'),
(34,99,'Puducherry');

/*Table structure for table `student_admission_form` */

DROP TABLE IF EXISTS `student_admission_form`;

CREATE TABLE `student_admission_form` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `course_id` varchar(100) DEFAULT NULL,
  `program_type` varchar(100) DEFAULT NULL,
  `session_year` varchar(100) DEFAULT NULL,
  `course_amount` varchar(50) DEFAULT NULL,
  `first_name` varchar(100) DEFAULT NULL,
  `middle_name` varchar(100) DEFAULT NULL,
  `last_name` varchar(100) DEFAULT NULL,
  `email_address` varchar(200) DEFAULT NULL,
  `phone_number` varchar(15) DEFAULT NULL,
  `upload_photo` text,
  `upload_signature` text,
  `select_gender` varchar(100) DEFAULT NULL,
  `date_of_birth` varchar(50) DEFAULT NULL,
  `aadhaar_no` varchar(20) DEFAULT NULL,
  `select_religion` varchar(100) DEFAULT NULL,
  `select_category` varchar(200) DEFAULT NULL,
  `select_belongs_to_ph` varchar(200) DEFAULT NULL,
  `select_nationality` varchar(200) DEFAULT NULL,
  `refered_by` varchar(200) DEFAULT NULL,
  `father_name` varchar(100) DEFAULT NULL,
  `father_profession` varchar(100) DEFAULT NULL,
  `father_phone_no` varchar(15) DEFAULT NULL,
  `father_dob` varchar(200) DEFAULT NULL,
  `father_aadhaar_no` varchar(12) DEFAULT NULL,
  `father_annual_income` varchar(30) DEFAULT NULL,
  `father_mail_id` varchar(200) DEFAULT NULL,
  `mother_name` varchar(30) DEFAULT NULL,
  `mother_profession` varchar(50) DEFAULT NULL,
  `mother_phone_no` varchar(15) DEFAULT NULL,
  `mother_dob` varchar(20) DEFAULT NULL,
  `mother_aadhaar_no` varchar(12) DEFAULT NULL,
  `mother_annual_income` varchar(20) DEFAULT NULL,
  `mother_mail_id` varchar(200) DEFAULT NULL,
  `per_c_o` varchar(50) DEFAULT NULL,
  `per_postal_code` varchar(20) DEFAULT NULL,
  `per_city` varchar(100) DEFAULT NULL,
  `per_locality` varchar(100) DEFAULT NULL,
  `per_district` varchar(100) DEFAULT NULL,
  `per_state` varchar(50) DEFAULT NULL,
  `per_address` varchar(250) DEFAULT NULL,
  `same_as_address` varchar(11) DEFAULT NULL,
  `pre_c_o` varchar(100) DEFAULT NULL,
  `pre_postal_code` varchar(100) DEFAULT NULL,
  `pre_city` varchar(100) DEFAULT NULL,
  `pre_locality` varchar(100) DEFAULT NULL,
  `pre_district` varchar(100) DEFAULT NULL,
  `pre_state` varchar(100) DEFAULT NULL,
  `pre_address` varchar(250) DEFAULT NULL,
  `tenth_name_of_the_examination` varchar(200) DEFAULT NULL,
  `tenth_year_of_Passing` varchar(200) DEFAULT NULL,
  `tenth_board_university` varchar(200) DEFAULT NULL,
  `tenth_secured_mark` varchar(50) DEFAULT NULL,
  `tenth_maximum_mark` varchar(200) DEFAULT NULL,
  `tenth_percentage` varchar(200) DEFAULT NULL,
  `tenth_upload` text,
  `creation_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `hig_name_of_the_examination` varchar(255) DEFAULT NULL,
  `hig_year_of_Passing` varchar(255) DEFAULT NULL,
  `hig_board_university` varchar(255) DEFAULT NULL,
  `hig_secured_mark` varchar(100) DEFAULT NULL,
  `hig_maximum_mark` varchar(100) DEFAULT NULL,
  `hig_percentage` varchar(100) DEFAULT NULL,
  `hig_upload` text,
  `exam_name` text,
  `year_of_passing` text,
  `board_university` text,
  `secured_mark` text,
  `max_mark` text,
  `percentage` text,
  `document` text,
  `applicant_id` varchar(100) DEFAULT NULL,
  `userpassword` text,
  `blood_group` varchar(5) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=latin1;

/*Data for the table `student_admission_form` */

insert  into `student_admission_form`(`id`,`course_id`,`program_type`,`session_year`,`course_amount`,`first_name`,`middle_name`,`last_name`,`email_address`,`phone_number`,`upload_photo`,`upload_signature`,`select_gender`,`date_of_birth`,`aadhaar_no`,`select_religion`,`select_category`,`select_belongs_to_ph`,`select_nationality`,`refered_by`,`father_name`,`father_profession`,`father_phone_no`,`father_dob`,`father_aadhaar_no`,`father_annual_income`,`father_mail_id`,`mother_name`,`mother_profession`,`mother_phone_no`,`mother_dob`,`mother_aadhaar_no`,`mother_annual_income`,`mother_mail_id`,`per_c_o`,`per_postal_code`,`per_city`,`per_locality`,`per_district`,`per_state`,`per_address`,`same_as_address`,`pre_c_o`,`pre_postal_code`,`pre_city`,`pre_locality`,`pre_district`,`pre_state`,`pre_address`,`tenth_name_of_the_examination`,`tenth_year_of_Passing`,`tenth_board_university`,`tenth_secured_mark`,`tenth_maximum_mark`,`tenth_percentage`,`tenth_upload`,`creation_date`,`hig_name_of_the_examination`,`hig_year_of_Passing`,`hig_board_university`,`hig_secured_mark`,`hig_maximum_mark`,`hig_percentage`,`hig_upload`,`exam_name`,`year_of_passing`,`board_university`,`secured_mark`,`max_mark`,`percentage`,`document`,`applicant_id`,`userpassword`,`blood_group`) values 
(1,'6','19','2025-2029','','Chittaranjan','','Mohanta','chittaranjan@dzinepixel.com','7751833893','1761562496_sig.jpg','1761562496_sig.jpg','Male','1998-10-08','111111111111','Hindu','OBC','No','Indian','test','K Mohanta','farmmer','7751833893','1945-10-17','111111111111','2323','chpranjan@gmail.com','L Mohanta','farmmer','7751833893','1955-10-16','111111111111','2323','chpranjan@gmail.com','','755026','Baragadia','dddd','Jajapur','Odisha','dddd','on','','755026','Baragadia','dddd','Jajapur','Odisha','dddd',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-27 10:46:45',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'x7vR5k','O+'),
(2,'4','14','2025-2029','','Kumar','','Bapi','chittaranjanmohanta67@gmail.com','7751833893','1761566046_avatar.png','1761566046_sig.jpg','Male','1998-10-17','111111111111','Hindu','OBC','No','Indian','2','k Mohanta','farmmer','7751833893','1945-10-15','222222222222','2344','chpranjan@gmail.com','m Name','Farmmer','7751833893','1966-10-17','222222222222','23535','chpranjan@gmail.com','','751024','K I I T','Test','Khorda','Odisha','Bbsr','on','','751024','K I I T','Test','Khorda','Odisha','Bbsr',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-27 11:52:20',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'OiI3JE','O+'),
(3,'4','14',NULL,NULL,NULL,NULL,NULL,'chpranjan@gmai.com',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-27 13:02:00',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'MZR1cY',NULL),
(4,'7','20',NULL,NULL,NULL,NULL,NULL,'cheenmoy@gmail.com',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-10-27 13:20:45',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'q0UOuJ',NULL),
(5,'4','14',NULL,NULL,NULL,NULL,NULL,'pohaki4488@wacold.com',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-11-04 11:13:31',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'zRoEQF',NULL);

/*Table structure for table `user_education` */

DROP TABLE IF EXISTS `user_education`;

CREATE TABLE `user_education` (
  `ed_id` int(11) NOT NULL AUTO_INCREMENT,
  `exam_name` text,
  `year_of_passing` text,
  `board_university` text,
  `secured_mark` text,
  `max_mark` text,
  `percentage` text,
  `document` text,
  `applicant_id` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`ed_id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=latin1;

/*Data for the table `user_education` */

insert  into `user_education`(`ed_id`,`exam_name`,`year_of_passing`,`board_university`,`secured_mark`,`max_mark`,`percentage`,`document`,`applicant_id`) values 
(1,'10th','2013','BSE','300','600','50.00','1761562902_sample.pdf','1'),
(2,'12th','2015','CHSE','300','600','50.00','1761562902_sample.pdf','1'),
(3,'Graduation','2018','Utkal','1800','1000','60.00','1761562902_sample.pdf','1'),
(4,'10th','2013','BSE','400','600','66.67','1761566208_sample.pdf','2'),
(5,'12th','2015','CHSE','400','600','66.67','1761566208_sample.pdf','2');

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
