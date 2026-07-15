<?php
session_start();
require_once 'config/db.php';

// Visitor tracking logic
try {
    $visitor_ip = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';
    $visit_date = date('Y-m-d');
    
    $v_stmt = $pdo->prepare("INSERT IGNORE INTO site_visitors (ip_address, visit_date, user_agent) VALUES (?, ?, ?)");
    $v_stmt->execute([$visitor_ip, $visit_date, $user_agent]);
    
    $total_visitors = $pdo->query("SELECT COUNT(*) FROM site_visitors")->fetchColumn() ?: 0;
} catch (Exception $e) {
    $total_visitors = 0;
}

// Fetch dynamic gallery items
try {
    $gallery_stmt = $pdo->query("SELECT * FROM site_gallery ORDER BY id DESC");
    $gallery_items = $gallery_stmt->fetchAll();
} catch (Exception $e) {
    $gallery_items = [];
}

// Fetch dynamic news items
try {
    $news_stmt = $pdo->query("SELECT * FROM site_news ORDER BY id DESC");
    $news_items = $news_stmt->fetchAll();
} catch (Exception $e) {
    $news_items = [];
}

// Fetch dynamic clients
try {
    $clients_stmt = $pdo->query("SELECT * FROM site_clients ORDER BY id ASC");
    $clients_items = $clients_stmt->fetchAll();
} catch (Exception $e) {
    $clients_items = [];
}

// Language selection logic
if (isset($_GET['lang'])) {
    $_SESSION['lang'] = $_GET['lang'];
}
$current_lang = $_SESSION['lang'] ?? 'la';
$lang_file = "lang/{$current_lang}.php";
if (file_exists($lang_file)) {
    include $lang_file;
} else {
    include "lang/la.php";
}

// Flags data
$flags = [
    'la' => ['src' => 'assets/img/flags/Laos.png', 'text' => 'ລາວ'],
    'en' => ['src' => 'assets/img/flags/uk.png', 'text' => 'EN'],
    'cn' => ['src' => 'assets/img/flags/China.png', 'text' => '中文'],
];

// Determine dashboard redirect path if logged in
$dashboard_link = '#';
if (isset($_SESSION['checked']) && $_SESSION['checked'] === 1) {
    $dashboard_link = ($_SESSION['status'] === 'ຜູ້ບໍລິຫານ') ? 'menu_admin.php' : 'menu_user.php';
}

// Contact Form submission logic
$contact_success = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contact_submit'])) {
    $contact_name = trim($_POST['contact_name'] ?? '');
    $contact_email = trim($_POST['contact_email'] ?? '');
    $contact_subject = trim($_POST['contact_subject'] ?? '');
    $contact_message = trim($_POST['contact_message'] ?? '');
    
    if (!empty($contact_name) && !empty($contact_email) && !empty($contact_message)) {
        try {
            $c_stmt = $pdo->prepare("INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
            $c_stmt->execute([$contact_name, $contact_email, $contact_subject, $contact_message]);
            $contact_success = true;
            
            // Send email notification to company support
            $to_email = 'lakhamtha@gmail.com';
            $email_subject = "WLaoDev: " . $contact_subject;
            $email_body = "
                <html>
                <head>
                    <title>ມີຂໍ້ຄວາມຕິດຕໍ່ໃໝ່</title>
                </head>
                <body style='font-family: Arial, sans-serif; line-height: 1.6; color: #333;'>
                    <div style='max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; border-radius: 10px; background-color: #f9f9f9;'>
                        <h2 style='color: #28a745; border-bottom: 2px solid #28a745; padding-bottom: 10px;'>ມີຂໍ້ຄວາມຕິດຕໍ່ໃໝ່ເຂົ້າມາ</h2>
                        <p><strong>ຊື່ຜູ້ຕິດຕໍ່:</strong> {$contact_name}</p>
                        <p><strong>ອີເມວ:</strong> {$contact_email}</p>
                        <p><strong>ຫົວຂໍ້:</strong> {$contact_subject}</p>
                        <p><strong>ຂໍ້ຄວາມ:</strong></p>
                        <div style='background: #fff; padding: 15px; border-left: 4px solid #28a745; margin-bottom: 15px; border-radius: 4px;'>
                            " . nl2br(htmlspecialchars($contact_message)) . "
                        </div>
                        <p style='font-size: 11px; color: #888; border-top: 1px solid #eee; padding-top: 10px;'>ຂໍ້ຄວາມນີ້ສົ່ງມາຈາກແບບຟອມຕິດຕໍ່ໜ້າເວັບໄຊຣ໌ WLaoDev</p>
                    </div>
                </body>
                </html>
            ";
            
            // Send mail using PHPMailer SMTP
            require_once __DIR__ . '/config/mail.php';
            sendEmailNotification($to_email, $email_subject, $email_body);
        } catch (Exception $e) {
            // Fail silently
        }
    }
}
?>
<!DOCTYPE html>
<html lang="<?php echo $current_lang; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WLaoDev | <?php echo htmlspecialchars($lang['landing_home'] ?? 'ໜ້າຫຼັກ'); ?></title>
    <!-- Google Font: Noto Sans Lao Looped & Source Sans Pro -->
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Lao+Looped:wght@400;500;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
    <!-- Bootstrap 4 (from AdminLTE styles / CDN) -->
    <link rel="stylesheet" href="dist/css/adminlte.min.css">
    <!-- Custom Landing Style -->
    <link rel="stylesheet" href="assets/css/pages/landing.css?v=<?= time(); ?>">
    <!-- AOS Library for Scroll Animations -->
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css">
    <!-- SweetAlert2 -->
    <script src="sweetalert/dist/sweetalert2.all.min.js"></script>
</head>
<body>
    <!-- Global Constellation Background Canvas -->
    <canvas id="hero-particles"></canvas>

    <!-- Header / Navigation Bar -->
    <nav class="navbar navbar-expand-xl navbar-landing fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <img src="assets/img/logo/logo_1779081881.png?v=<?= time(); ?>" alt="WLaoDev Logo" onerror="this.src='assets/img/image.jpg'">
                <span>WLaoDev</span>
            </a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon" style="display: flex; align-items: center; justify-content: center;"><i class="fas fa-bars"></i></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <div class="d-lg-none text-right w-100 mb-3 close-menu-btn-container">
                    <button type="button" class="close-menu-btn" style="background: none; border: none; font-size: 1.5rem; color: #333; cursor: pointer; padding: 5px 10px;">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <ul class="navbar-nav ml-auto align-items-center">
                    <li class="nav-item active">
                        <a class="nav-link" href="#home"><?php echo htmlspecialchars($lang['landing_home'] ?? 'ໜ້າຫຼັກ'); ?></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about"><?php echo htmlspecialchars($lang['landing_about'] ?? 'ກ່ຽວກັບ'); ?></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#services"><?php echo htmlspecialchars($lang['landing_services'] ?? 'ບໍລິການຂອງພວກເຮົາ'); ?></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#news"><?php echo htmlspecialchars($lang['landing_news'] ?? 'ຂ່າວສານ'); ?></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#gallery"><?php echo htmlspecialchars($lang['landing_gallery'] ?? 'ຮູບພາບ'); ?></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact"><?php echo htmlspecialchars($lang['landing_contact'] ?? 'ຕິດຕໍ່'); ?></a>
                    </li>

                    <!-- Language Selector Dropdown -->
                    <li class="nav-item dropdown mx-2">
                        <a class="nav-link dropdown-toggle" href="#" id="langDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <img src="<?php echo $flags[$current_lang]['src']; ?>" alt="<?php echo $current_lang; ?>" style="width: 20px; border-radius: 2px;">
                        </a>
                        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="langDropdown">
                            <?php foreach ($flags as $code => $flag): ?>
                                <a class="dropdown-item d-flex align-items-center" href="?lang=<?php echo $code; ?>">
                                    <img src="<?php echo $flag['src']; ?>" alt="<?php echo $flag['text']; ?>" style="width: 20px; margin-right: 10px;">
                                    <?php echo $flag['text']; ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </li>

                    <!-- Auth Button -->
                    <li class="nav-item ml-2">
                        <?php if (isset($_SESSION['checked']) && $_SESSION['checked'] === 1): ?>
                            <a class="nav-link btn-dashboard-nav" href="<?php echo $dashboard_link; ?>">
                                <i class="fas fa-desktop mr-1"></i> <?php echo htmlspecialchars($lang['landing_dashboard'] ?? 'ໄປຫາແຜງຄວບຄຸມ'); ?>
                            </a>
                        <?php else: ?>
                            <a class="nav-link btn-login-nav" href="login.php">
                                <i class="fas fa-sign-in-alt mr-1"></i> <?php echo htmlspecialchars($lang['landing_login'] ?? 'ເຂົ້າສູ່ລະບົບ'); ?>
                            </a>
                        <?php endif; ?>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section Slider -->
    <div id="home" class="carousel slide hero-slider" data-ride="carousel" data-interval="5000">
        <ol class="carousel-indicators">
            <li data-target="#home" data-slide-to="0" class="active"></li>
            <li data-target="#home" data-slide-to="1"></li>
            <li data-target="#home" data-slide-to="2"></li>
        </ol>
        <div class="carousel-inner">
            <!-- Slide 1 -->
            <div class="carousel-item active" style="background-image: url('assets/img/coding_development.jpg');">
                <div class="carousel-caption d-none d-md-block">
                    <h2><?php echo htmlspecialchars($lang['hero_title_1'] ?? 'ພັດທະນາລະບົບ POS ແລະ ເວັບໄຊ'); ?></h2>
                    <p><?php echo htmlspecialchars($lang['hero_desc_1'] ?? 'ຮັບຂຽນໂປຣແກຣມ, ລະບົບຮ້ານອາຫານ, ຮ້ານຄ້າ, ຄາເຟ ແລະ Software House ມືອາຊີບ'); ?></p>
                    <a href="#contact" class="btn btn-success btn-lg rounded-pill px-4"><?php echo htmlspecialchars($lang['btn_contact'] ?? 'ຕິດຕໍ່ສອບຖາມ'); ?></a>
                </div>
            </div>
            <!-- Slide 2 -->
            <div class="carousel-item" style="background-image: url('assets/img/restaurant_pos.jpg');">
                <div class="carousel-caption d-none d-md-block">
                    <h2><?php echo htmlspecialchars($lang['hero_title_2'] ?? 'ລະບົບຈັດການຮ້ານອາຫານ & ຄາເຟ'); ?></h2>
                    <p><?php echo htmlspecialchars($lang['hero_desc_2'] ?? 'ບໍລິຫານຈັດການໂຕະ, ຮັບອໍເດີຜ່ານແທັບເລັດ, ຕັດສະຕັອກສິນຄ້າ ແລະ ລາຍງານການຂາຍແບບ Real-time'); ?></p>
                    <a href="#services" class="btn btn-success btn-lg rounded-pill px-4"><?php echo htmlspecialchars($lang['btn_more'] ?? 'ເບິ່ງລາຍລະອຽດ'); ?></a>
                </div>
            </div>
            <!-- Slide 3 -->
            <div class="carousel-item" style="background-image: url('assets/img/hotel_system.jpg');">
                <div class="carousel-caption d-none d-md-block">
                    <h2><?php echo htmlspecialchars($lang['hero_title_3'] ?? 'ພັດທະນາ Mobile Application'); ?></h2>
                    <p><?php echo htmlspecialchars($lang['hero_desc_3'] ?? 'ອອກແບບ ແລະ ພັດທະນາແອັບພລິເຄຊັນເທິງມືຖື (iOS & Android) ທີ່ຕອບໂຈດທຸລະກິດ ແລະ ເພີ່ມຄວາມສະດວກສະບາຍ'); ?></p>
                    <a href="#contact" class="btn btn-success btn-lg rounded-pill px-4"><?php echo htmlspecialchars($lang['btn_contact'] ?? 'ຕິດຕໍ່ສອບຖາມ'); ?></a>
                </div>
            </div>
        </div>
        <a class="carousel-control-prev" href="#home" role="button" data-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="sr-only">Previous</span>
        </a>
        <a class="carousel-control-next" href="#home" role="button" data-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="sr-only">Next</span>
        </a>
    </div>

    <!-- About Us & News & Social Section -->
    <section id="about" class="section-padding bg-light">
        <div class="container">
            <div class="row">
                <!-- Left Column: Welcome & News -->
                <div class="col-lg-8 mb-4">
                    <!-- Welcome Card -->
                    <div class="card welcome-card border-0 shadow-sm p-4 mb-4" data-aos="fade-up" data-aos-delay="0">
                        <span class="badge-tag-green">WELCOME</span>
                        <h2 class="welcome-title mt-2"><?php echo htmlspecialchars($lang['about_title'] ?? 'ຍິນດີຕ້ອນຮັບສູ່ LaoDev'); ?></h2>
                        <p class="welcome-desc mt-3">
                            <?php echo htmlspecialchars($lang['about_desc'] ?? 'ພວກເຮົາເປັນບໍລິສັດທີ່ໃຫ້ບໍລິການດ້ານເຕັກໂນໂລຢີ ໂດຍມີຄວາມຊຳນານໃນການພັດທະນາເວັບໄຊ, ລະບົບຊອບແວ ແລະ ລະບົບ POS ສຳລັບທຸລະກິດທຸກປະເພດ ພວກເຮົາມີຈຳໜ່າຍອຸປະກອນ POS ຄົບວົງຈອນ ເຊັ່ນ ເຄື່ອງພິມໃບບິນ (Xprinter), ເຄື່ອງສະແກນບາໂຄດ, ຈໍສຳຜັດ, ຄອມພິວເຕີ ແລະ ອຸປະກອນເຄືອຂ່າຍ ພ້ອມທັງບໍລິການຕິດຕັ້ງ, ຝຶກອົບຮົມ ແລະ ບໍລິການຫຼັງການຂາຍ ເພື່ອໃຫ້ລູກຄ້າໃຊ້ງານໄດ້ຢ່າງໝັ້ນໃຈ ເປົ້າໝາຍຂອງພວກເຮົາ ແມ່ນການສ້າງລະບົບທີ່ມີຄຸນນະພາບ ແລະ ຊ່ວຍໃຫ້ທຸລະກິດຂອງທ່ານເຕີບໃຫຍ່ໄດ້ຢ່າງຍືນຍົງ'); ?>
                        </p>
                    </div>

                    <!-- News Card -->
                    <div id="news" class="card news-card border-0 shadow-sm p-4" data-aos="fade-up" data-aos-delay="100">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <span class="badge-tag-green">NEWS</span>
                                <h3 class="news-title-header mt-1 mb-0">ຂ່າວສານລ່າສຸດ</h3>
                            </div>
                            <a href="news_detail.php" class="btn btn-gradient-green rounded-pill btn-sm px-3">ເບິ່ງທັງໝົດ</a>
                        </div>
                        
                        <!-- News List -->
                        <div class="news-list-container">
                            <?php if (!empty($news_items)): ?>
                                <?php 
                                $count = 0;
                                foreach ($news_items as $item): 
                                    if ($count >= 3) break;
                                    $title = !empty($item['title_' . $current_lang]) ? $item['title_' . $current_lang] : $item['title_la'];
                                    $content = !empty($item['content_' . $current_lang]) ? $item['content_' . $current_lang] : $item['content_la'];
                                    $img_path = 'uploads/' . $item['image'];
                                    $date = date('d/m/Y', strtotime($item['created_at']));
                                ?>
                                    <div class="horizontal-news-item">
                                        <div class="horizontal-news-img-wrapper" onclick="openGalleryModal(this)" data-img="<?php echo htmlspecialchars($img_path); ?>" data-title="<?php echo htmlspecialchars($title); ?>">
                                            <img src="<?php echo htmlspecialchars($img_path); ?>" alt="<?php echo htmlspecialchars($title); ?>" onerror="this.src='assets/img/image.jpg'">
                                        </div>
                                        <div class="horizontal-news-info">
                                            <div>
                                                <div class="horizontal-news-date"><i class="far fa-calendar-alt mr-1"></i> <?php echo htmlspecialchars($date); ?></div>
                                                <h4 class="horizontal-news-title"><?php echo htmlspecialchars($title); ?></h4>
                                                <p class="horizontal-news-excerpt"><?php echo htmlspecialchars($content); ?></p>
                                            </div>
                                            <div>
                                                <a href="news_detail.php?id=<?php echo htmlspecialchars($item['id']); ?>" class="btn btn-success btn-sm rounded-pill px-3">ອ່ານເພີ່ມເຕີມ</a>
                                            </div>
                                        </div>
                                    </div>
                                <?php 
                                    $count++;
                                endforeach; 
                                ?>
                            <?php else: ?>
                                <!-- Fallback items -->
                                <div class="horizontal-news-item">
                                    <div class="horizontal-news-img-wrapper" onclick="openGalleryModal(this)" data-img="assets/img/hotel_system.jpg" data-title="ລະບົບສາງຂາຍສິນຄ້າ">
                                        <img src="assets/img/hotel_system.jpg" alt="ລະບົບສາງຂາຍສິນຄ້າ">
                                    </div>
                                    <div class="horizontal-news-info">
                                        <div>
                                            <div class="horizontal-news-date"><i class="far fa-calendar-alt mr-1"></i> 29/04/2026</div>
                                            <h4 class="horizontal-news-title">ລະບົບສາງຂາຍສິນຄ້າ</h4>
                                            <p class="horizontal-news-excerpt">🍺 ຄວາມສາມາດລະບົບສາງ ແລະ ຂາຍເບຍ (Beer Warehouse & Distribution System) ລະບົບອອກແບບສໍາລັບຮ້ານຂາຍສົ່ງເບຍ, ຕົວແທນຈໍາໜ່າຍ, ສາງສິນຄ້າ ແລະ ລົດສົ່ງເບຍ ເພື່ອຄວບຄຸມ ...</p>
                                        </div>
                                        <div>
                                            <a href="news_detail.php?id=mock_warehouse" class="btn btn-success btn-sm rounded-pill px-3">ອ່ານເພີ່ມເຕີມ</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="horizontal-news-item">
                                    <div class="horizontal-news-img-wrapper" onclick="openGalleryModal(this)" data-img="assets/img/restaurant_pos.jpg" data-title="ລະບົບ POS ຮ້ານອາຫານໃໝ່">
                                        <img src="assets/img/restaurant_pos.jpg" alt="ລະບົບ POS ຮ້ານອາຫານໃໝ່">
                                    </div>
                                    <div class="horizontal-news-info">
                                        <div>
                                            <div class="horizontal-news-date"><i class="far fa-calendar-alt mr-1"></i> 15/04/2026</div>
                                            <h4 class="horizontal-news-title">ລະບົບ POS ຮ້ານອາຫານໃໝ່</h4>
                                            <p class="horizontal-news-excerpt">ລະບົບ POS ທີ່ມາພ້ອມກັບຟັງຊັນຮັບອໍເດີຜ່ານແທັບເລັດ ແລະ ເຊື່ອມຕໍ່ຫາເຮືອນຄົວໂດຍກົງ, ຕັດສະຕັອກແບບ Real-time.</p>
                                        </div>
                                        <div>
                                            <a href="news_detail.php?id=mock_minimart" class="btn btn-success btn-sm rounded-pill px-3">ອ່ານເພີ່ມເຕີມ</a>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Social Facebook Page -->
                <div class="col-lg-4 mb-4">
                    <div class="card social-card border-0 shadow-sm p-4" data-aos="fade-up" data-aos-delay="200">
                        <span class="badge-tag-green">SOCIAL</span>
                        <h3 class="social-title mt-2 mb-3">ຕິດຕາມພວກເຮົາ</h3>
                        <div id="fb-container" class="fb-page-container d-flex justify-content-center bg-white border rounded overflow-hidden" style="height: 500px; border-color: #e9ebee !important; border-radius: 4px !important; width: 100%;">
                            <!-- Real Facebook Page Plugin Widget with dynamic width loading -->
                            <iframe id="fb-iframe" src="" width="100%" height="100%" style="border:none;overflow:hidden;min-height:500px;" scrolling="yes" frameborder="0" allowfullscreen="true" allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share"></iframe>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="section-padding services-section">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <h2 class="section-title center"><?php echo htmlspecialchars($lang['services_title'] ?? 'ບໍລິການຂອງພວກເຮົາ'); ?></h2>
                <p class="text-muted mt-3"><?php echo htmlspecialchars($lang['services_subtitle'] ?? 'ພວກເຮົາສະໜອງໂຊລູຊັນທີ່ຕອບໂຈດທຸກຄວາມຕ້ອງການຂອງທຸລະກິດທ່ານ'); ?></p>
            </div>
            <div class="row">
                <!-- Service 1: Website Development -->
                <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="0">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-desktop"></i>
                        </div>
                        <h4><?php echo htmlspecialchars($lang['service_title_1'] ?? 'Website Development'); ?></h4>
                        <p><?php echo htmlspecialchars($lang['service_desc_1'] ?? 'ພັດທະນາເວັບໄຊບໍລິສັດ, ຮ້ານຄ້າ, E-Commerce ແລະ Web Application'); ?></p>
                    </div>
                </div>
                <!-- Service 2: POS System -->
                <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="150">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                        <h4><?php echo htmlspecialchars($lang['service_title_2'] ?? 'POS System'); ?></h4>
                        <p><?php echo htmlspecialchars($lang['service_desc_2'] ?? 'ລະບົບ POS ສຳລັບຮ້ານອາຫານ, ຄາເຟ, ມິນິມາດ ແລະ ຮ້ານຄ້າທົ່ວໄປ'); ?></p>
                    </div>
                </div>
                <!-- Service 3: Mobile Application -->
                <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                        <h4><?php echo htmlspecialchars($lang['service_title_3'] ?? 'Mobile Application'); ?></h4>
                        <p><?php echo htmlspecialchars($lang['service_desc_3'] ?? 'ພັດທະນາ Android ແລະ iOS Application ຕາມຄວາມຕ້ອງການ'); ?></p>
                    </div>
                </div>
                <!-- Service 4: Cloud & Hosting -->
                <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="0">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-cloud"></i>
                        </div>
                        <h4><?php echo htmlspecialchars($lang['service_title_4'] ?? 'Cloud & Hosting'); ?></h4>
                        <p><?php echo htmlspecialchars($lang['service_desc_4'] ?? 'ບໍລິການ Hosting, VPS, Domain ແລະ Cloud Server'); ?></p>
                    </div>
                </div>
                <!-- Service 5: Accounting System -->
                <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="150">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h4><?php echo htmlspecialchars($lang['service_title_5'] ?? 'Accounting System'); ?></h4>
                        <p><?php echo htmlspecialchars($lang['service_desc_5'] ?? 'ລະບົບບັນຊີ, ລະບົບສາງ ແລະ ERP ສຳລັບທຸລະກິດ'); ?></p>
                    </div>
                </div>
                <!-- Service 6: IT Consulting -->
                <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h4><?php echo htmlspecialchars($lang['service_title_6'] ?? 'IT Consulting'); ?></h4>
                        <p><?php echo htmlspecialchars($lang['service_desc_6'] ?? 'ໃຫ້ຄຳປຶກສາດ້ານ IT, Network, Security ແລະ Digital Transformation'); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Gallery / Portfolio Section -->
    <section id="gallery" class="section-padding">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <h2 class="section-title center"><?php echo htmlspecialchars($lang['landing_gallery'] ?? 'ຜົນງານຮູບພາບ'); ?></h2>
                <p class="text-muted mt-3">Explore some of our recently delivered software modules and dashboard systems.</p>
            </div>
            <div class="row">
                <?php if (!empty($gallery_items)): ?>
                    <?php 
                    $delay = 1;
                    foreach ($gallery_items as $item): 
                        $title = !empty($item['title_' . $current_lang]) ? $item['title_' . $current_lang] : $item['title_la'];
                        $img_path = 'uploads/' . $item['image'];
                    ?>
                        <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="<?php echo ($delay - 1) * 150; ?>">
                            <div class="portfolio-card" onclick="openGalleryModal(this)" data-img="<?php echo htmlspecialchars($img_path); ?>" data-title="<?php echo htmlspecialchars($title); ?>">
                                <img src="<?php echo htmlspecialchars($img_path); ?>" class="portfolio-img" alt="<?php echo htmlspecialchars($title); ?>" onerror="this.src='assets/img/image.jpg'">
                                <div class="portfolio-overlay">
                                    <h5><?php echo htmlspecialchars($title); ?></h5>
                                </div>
                            </div>
                        </div>
                    <?php 
                        $delay = ($delay % 3) + 1; // cycle 1, 2, 3
                    endforeach; 
                    ?>
                <?php else: ?>
                    <!-- Default Fallback items -->
                    <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="0">
                        <div class="portfolio-card" onclick="openGalleryModal(this)" data-img="assets/img/coding_development.jpg" data-title="Software Development">
                            <img src="assets/img/coding_development.jpg" class="portfolio-img" alt="Coding">
                            <div class="portfolio-overlay">
                                <h5>Software Development</h5>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 reveal reveal-delay-2 mb-4">
                        <div class="portfolio-card" onclick="openGalleryModal(this)" data-img="assets/img/restaurant_pos.jpg" data-title="Restaurant POS">
                            <img src="assets/img/restaurant_pos.jpg" class="portfolio-img" alt="Restaurant POS">
                            <div class="portfolio-overlay">
                                <h5>Restaurant POS</h5>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 reveal reveal-delay-3 mb-4">
                        <div class="portfolio-card" onclick="openGalleryModal(this)" data-img="assets/img/hotel_system.jpg" data-title="Hotel Reservation">
                            <img src="assets/img/hotel_system.jpg" class="portfolio-img" alt="Hotel Reservation">
                            <div class="portfolio-overlay">
                                <h5>Hotel Reservation</h5>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- News Section Merged into About & News Section Above -->

    <!-- Clients Section -->
    <section id="clients" class="section-padding bg-light" style="padding: 60px 0; border-top: 1px solid rgba(0,0,0,0.03); border-bottom: 1px solid rgba(0,0,0,0.03);">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <h2 class="section-title center"><?php echo htmlspecialchars($lang['clients_title'] ?? 'ລູກຄ້າທີ່ໃຊ້ບໍລິການພວກເຮົາ'); ?></h2>
                <p class="text-muted mt-3"><?php echo htmlspecialchars($lang['clients_subtitle'] ?? 'ຄວາມໄວ້ວາງໃຈຈາກລູກຄ້າ ແລະ ຄູ່ຄ້າທາງທຸລະກິດຂອງພວກເຮົາ'); ?></p>
            </div>
            
            <div class="row justify-content-center">
                <?php if (empty($clients_items)): ?>
                    <div class="col-12 text-center text-muted py-4">ບໍ່ມີຂໍ້ມູນລູກຄ້າເທື່ອ</div>
                <?php else: ?>
                    <?php 
                    $delay = 1;
                    foreach ($clients_items as $c): 
                        $logo_path = 'uploads/' . $c['logo'];
                        $has_logo = !empty($c['logo']) && file_exists($logo_path);
                    ?>
                        <div class="col-lg-2 col-md-3 col-sm-4 col-6 mb-4" data-aos="fade-up" data-aos-delay="<?php echo ($delay - 1) * 50; ?>">
                            <div class="client-card text-center p-3 h-100 d-flex flex-column align-items-center justify-content-center bg-white shadow-sm" style="border-radius: 4px; border: 1px solid rgba(0,0,0,0.05); min-height: 150px;">
                                <div class="client-logo-wrapper mb-3 d-flex align-items-center justify-content-center" style="height: 70px; width: 100%;">
                                    <?php if ($has_logo): ?>
                                        <img src="<?php echo $logo_path; ?>" alt="<?php echo htmlspecialchars($c['name']); ?>" style="max-height: 70px; max-width: 100%; object-fit: contain;">
                                    <?php else: 
                                        $words = preg_split('/[\s&]+/', $c['name']);
                                        $initials = '';
                                        foreach ($words as $w) {
                                            if (preg_match('/^[a-zA-Z]/', $w)) {
                                                $initials .= strtoupper($w[0]);
                                            }
                                        }
                                        if (empty($initials)) {
                                            $initials = mb_substr($c['name'], 0, 2);
                                        }
                                        $initials = mb_substr($initials, 0, 2);
                                        
                                        // Dynamic color logic based on ID for visual variety
                                        $colors = [
                                            'linear-gradient(135deg, #28a745, #218838)',
                                            'linear-gradient(135deg, #17a2b8, #117a8b)',
                                            'linear-gradient(135deg, #007bff, #0056b3)',
                                            'linear-gradient(135deg, #6f42c1, #5a32a3)',
                                            'linear-gradient(135deg, #e83e8c, #c82333)',
                                            'linear-gradient(135deg, #fd7e14, #d35400)'
                                        ];
                                        $bg_gradient = $colors[$c['id'] % count($colors)];
                                    ?>
                                        <div class="client-initials-avatar d-flex align-items-center justify-content-center font-weight-bold text-white shadow-sm" style="width: 60px; height: 60px; border-radius: 50%; background: <?php echo $bg_gradient; ?>; font-size: 18px; letter-spacing: 1px;">
                                            <?php echo htmlspecialchars($initials); ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <h6 class="client-name text-dark font-weight-bold mb-0" style="font-size: 13px; line-height: 1.3; overflow: hidden; text-overflow: ellipsis; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;"><?php echo htmlspecialchars($c['name']); ?></h6>
                            </div>
                        </div>
                    <?php 
                        $delay = ($delay % 4) + 1; // Cycle delays 1-4
                    endforeach; 
                    ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="section-padding">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <h2 class="section-title center"><?php echo htmlspecialchars($lang['contact_title'] ?? 'ຕິດຕໍ່ຫາພວກເຮົາ'); ?></h2>
                <p class="text-muted mt-3"><?php echo htmlspecialchars($lang['contact_subtitle'] ?? 'ສົ່ງຂໍ້ຄວາມຫາພວກເຮົາ ທີມງານຈະຕິດຕໍ່ກັບຫາທ່ານໂດຍໄວທີ່ສຸດ'); ?></p>
            </div>
            <div class="row">
                <div class="col-lg-5 mb-4 mb-lg-0" data-aos="fade-right">
                    <div class="contact-info-box">
                        <div class="contact-item">
                            <div class="contact-item-icon">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div>
                                <h5><?php echo htmlspecialchars($lang['contact_address_label'] ?? 'ທີ່ຢູ່ບໍລິສັດ'); ?></h5>
                                <p><?php echo htmlspecialchars($lang['contact_address_val'] ?? 'ບ້ານ ໂນນຄໍ້ເໜືອ, ເມືອງ ຈັນທະບູລີ, ນະຄອນຫຼວງວຽງຈັນ'); ?></p>
                            </div>
                        </div>
                        <div class="contact-item">
                            <div class="contact-item-icon">
                                <i class="fas fa-phone-alt"></i>
                            </div>
                            <div>
                                <h5><?php echo htmlspecialchars($lang['contact_phone_label'] ?? 'ເບີໂທລະສັບ'); ?></h5>
                                <p><?php echo htmlspecialchars($lang['contact_phone_val'] ?? '+856 20 55 949 007'); ?></p>
                            </div>
                        </div>
                        <div class="contact-item">
                            <div class="contact-item-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div>
                                <h5><?php echo htmlspecialchars($lang['contact_email_label'] ?? 'ອີເມວຕິດຕໍ່'); ?></h5>
                                <p><?php echo htmlspecialchars($lang['contact_email_val'] ?? 'support@laodev.la'); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7" data-aos="fade-left" data-aos-delay="150">
                    <div class="contact-form-box">
                        <form method="POST" action="">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <input type="text" class="form-control" name="contact_name" placeholder="<?php echo htmlspecialchars($lang['name'] ?? 'ຊື່ຂອງທ່ານ'); ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <input type="email" class="form-control" name="contact_email" placeholder="<?php echo htmlspecialchars($lang['email'] ?? 'ອີເມວຕິດຕໍ່'); ?>" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <input type="text" class="form-control" name="contact_subject" placeholder="<?php echo htmlspecialchars($lang['subject'] ?? 'ຫົວຂໍ້'); ?>" required>
                            </div>
                            <div class="mb-3">
                                <textarea class="form-control" name="contact_message" rows="5" placeholder="<?php echo htmlspecialchars($lang['message'] ?? 'ຂໍ້ຄວາມ'); ?>" required></textarea>
                            </div>
                            <button type="submit" name="contact_submit" class="btn btn-success btn-lg px-4 rounded-pill">
                                <i class="fas fa-paper-plane mr-2"></i> <?php echo htmlspecialchars($lang['send_message'] ?? 'ສົ່ງຂໍ້ຄວາມ'); ?>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Floating WhatsApp Button -->
    <a href="https://wa.me/8562055949007" class="whatsapp-float" target="_blank">
        <i class="fab fa-whatsapp"></i>
    </a>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5 class="text-white">WLaoDev</h5>
                    <p class="mt-3">Transforming business logic into reliable digital systems. Leading IT outsourcing agency in Laos PDR.</p>
                </div>
                <div class="col-md-4 mb-4">
                    <h5>Quick Links</h5>
                    <ul class="footer-links">
                        <li><a href="#home"><?php echo htmlspecialchars($lang['landing_home'] ?? 'ໜ้าຫຼັກ'); ?></a></li>
                        <li><a href="#about"><?php echo htmlspecialchars($lang['landing_about'] ?? 'ກ່ຽວກັບພວກເຮົາ'); ?></a></li>
                        <li><a href="#services"><?php echo htmlspecialchars($lang['landing_services'] ?? 'ບໍລິການຂອງພວກເຮົາ'); ?></a></li>
                        <li><a href="#contact"><?php echo htmlspecialchars($lang['landing_contact'] ?? 'ຕິດຕໍ່ພວກເຮົາ'); ?></a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-4">
                    <h5>Latest Product</h5>
                    <p>Hotel & Resort Management Suite (v2.1). Accessible for administrators and clerks.</p>
                    <a href="login.php" class="btn btn-outline-success btn-sm mt-2"><?php echo htmlspecialchars($lang['landing_login'] ?? 'ເຂົ້າສູ່ລະບົບ'); ?></a>
                </div>
            </div>
            <div class="footer-bottom text-center">
                <p>&copy; <?php echo date('Y'); ?> WLaoDev Software House. All Rights Reserved.</p>
                <p class="mt-2 text-muted" style="font-size: 13px;">
                    <i class="fas fa-users mr-1"></i> ຈຳນວນຜູ້ເຂົ້າຊົມທັງໝົດ: <span class="badge badge-success px-2 py-1" style="font-size: 12px; font-weight: 700; border-radius: 4px;"><?php echo number_format($total_visitors); ?></span> ຄົນ
                </p>
            </div>
        </div>
    </footer>

    <!-- Gallery Image Modal Viewer (Lightbox) -->
    <div class="modal fade" id="galleryModal" tabindex="-1" role="dialog" aria-hidden="true" style="z-index: 9999;">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content border-0" style="background: transparent; box-shadow: none;">
                <div class="modal-header border-0 p-0 mb-2 justify-content-end">
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close" style="font-size: 2.5rem; opacity: 0.8; outline: none; border: none; background: none; cursor: pointer;">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body p-0 text-center">
                    <img id="galleryModalImg" src="" alt="View Image" class="img-fluid" style="border-radius: 12px; max-height: 80vh; object-fit: contain; box-shadow: 0 10px 40px rgba(0,0,0,0.5); width: auto;">
                    <div id="galleryModalCaption" class="text-white mt-3 font-weight-bold" style="font-size: 1.15rem; text-shadow: 1px 1px 4px rgba(0,0,0,0.8);"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 4 dependencies (jQuery, Popper, Bootstrap JS) -->
    <script src="plugins/jquery/jquery.min.js"></script>
    <!-- Bootstrap bundle includes Popper.js -->
    <script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- AOS Library JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <!-- Scroll Reveal Script & AOS Initialization -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize AOS
            AOS.init({
                duration: 1000,
                once: false,
                easing: 'ease-out-cubic',
                offset: 80
            });
            
            // Auto close mobile off-canvas menu on nav-link click
            $('.navbar-nav .nav-link:not(.dropdown-toggle)').on('click', function(){
                $('.navbar-collapse').removeClass('show');
            });
            
            // Close mobile off-canvas menu on close button click
            $('.close-menu-btn').on('click', function(){
                $('.navbar-collapse').removeClass('show');
            });
            
            // Close mobile off-canvas menu when clicking outside the navbar
            $(document).on('click', function(event) {
                if (!$(event.target).closest('.navbar-landing').length) {
                    $('.navbar-collapse').removeClass('show');
                }
            });

            // Lightbox Modal open function
            window.openGalleryModal = function(element) {
                var imgSrc = $(element).data('img');
                var title = $(element).data('title');
                $('#galleryModalImg').attr('src', imgSrc);
                $('#galleryModalCaption').text(title);
                $('#galleryModal').modal('show');
            };

            // Obsolete News Modals removed - redirected to news_detail.php
            
            // Dynamically load Facebook Iframe to ensure 100% responsiveness on all screen sizes
            function loadFacebookIframe() {
                var container = document.getElementById('fb-container');
                if (!container) return;
                
                var containerWidth = container.offsetWidth;
                // Facebook Page Plugin limits width from 180px to 500px
                var width = Math.min(Math.max(containerWidth, 180), 500);
                
                var iframe = document.getElementById('fb-iframe');
                if (!iframe) return;
                
                var newSrc = "https://www.facebook.com/plugins/page.php?href=https%3A%2F%2Fwww.facebook.com%2Fprofile.php%3Fid%3D100067585680024&tabs=timeline&width=" + width + "&height=500&small_header=false&adapt_container_width=true&hide_cover=false&show_facepile=true&appId";
                
                if (iframe.getAttribute('src') !== newSrc) {
                    iframe.setAttribute('src', newSrc);
                }
            }
            
            // Initial load
            loadFacebookIframe();
            
            // Debounced reload on window resize
            var fbResizeTimeout;
            window.addEventListener('resize', function() {
                clearTimeout(fbResizeTimeout);
                fbResizeTimeout = setTimeout(loadFacebookIframe, 300);
            });

            // --- Global Node-based Particle Constellation Effect ---
            var canvas = document.getElementById("hero-particles");
            if (canvas) {
                var ctx = canvas.getContext("2d");
                
                function resizeCanvas() {
                    canvas.width = window.innerWidth;
                    canvas.height = window.innerHeight;
                }
                resizeCanvas();
                window.addEventListener("resize", resizeCanvas);
                
                var mouse = { x: null, y: null };
                window.addEventListener("mousemove", function(e) {
                    mouse.x = e.clientX;
                    mouse.y = e.clientY;
                });
                window.addEventListener("mouseout", function() {
                    mouse.x = null;
                    mouse.y = null;
                });
                
                var particles = [];
                var particleCount = 80;
                var colors = ["rgba(46, 204, 113, ", "rgba(0, 123, 255, "];
                
                function createParticles() {
                    particles = [];
                    for (var i = 0; i < particleCount; i++) {
                        var colorBase = colors[Math.floor(Math.random() * colors.length)];
                        particles.push({
                            x: Math.random() * canvas.width,
                            y: Math.random() * canvas.height,
                            vx: (Math.random() - 0.5) * 0.7,
                            vy: (Math.random() - 0.5) * 0.7,
                            radius: Math.random() * 2 + 1,
                            colorBase: colorBase
                        });
                    }
                }
                createParticles();
                window.addEventListener("resize", createParticles);
                
                function animate() {
                    ctx.clearRect(0, 0, canvas.width, canvas.height);
                    
                    for (var i = 0; i < particles.length; i++) {
                        var p = particles[i];
                        p.x += p.vx;
                        p.y += p.vy;
                        
                        if (p.x < 0 || p.x > canvas.width) p.vx *= -1;
                        if (p.y < 0 || p.y > canvas.height) p.vy *= -1;
                        
                        ctx.beginPath();
                        ctx.arc(p.x, p.y, p.radius, 0, Math.PI * 2);
                        ctx.fillStyle = p.colorBase + "0.65)";
                        ctx.fill();
                    }
                    
                    var connectionDist = 115;
                    for (var i = 0; i < particles.length; i++) {
                        var p1 = particles[i];
                        for (var j = i + 1; j < particles.length; j++) {
                            var p2 = particles[j];
                            var dx = p1.x - p2.x;
                            var dy = p1.y - p2.y;
                            var dist = Math.sqrt(dx * dx + dy * dy);
                            
                            if (dist < connectionDist) {
                                var alpha = (1 - (dist / connectionDist)) * 0.22;
                                ctx.beginPath();
                                ctx.moveTo(p1.x, p1.y);
                                ctx.lineTo(p2.x, p2.y);
                                ctx.strokeStyle = "rgba(46, 204, 113, " + alpha + ")";
                                ctx.lineWidth = 0.8;
                                ctx.stroke();
                            }
                        }
                        
                        if (mouse.x !== null && mouse.y !== null) {
                            var dx = p1.x - mouse.x;
                            var dy = p1.y - mouse.y;
                            var dist = Math.sqrt(dx * dx + dy * dy);
                            if (dist < 150) {
                                var alpha = (1 - (dist / 150)) * 0.4;
                                ctx.beginPath();
                                ctx.moveTo(p1.x, p1.y);
                                ctx.lineTo(mouse.x, mouse.y);
                                ctx.strokeStyle = "rgba(0, 123, 255, " + alpha + ")";
                                ctx.lineWidth = 1.0;
                                ctx.stroke();
                            }
                        }
                    }
                    requestAnimationFrame(animate);
                }
                animate();
            }
        });
    </script>

    <!-- SweetAlert feedback on contact submit -->
    <?php if ($contact_success): ?>
        <script>
            Swal.fire({
                icon: 'success',
                title: '<?php echo htmlspecialchars($lang['contact_title'] ?? 'ຕິດຕໍ່ຫາພວກເຮົາ'); ?>',
                text: '<?php echo $current_lang === 'la' ? "ຂອບໃຈທີ່ຕິດຕໍ່ພວກເຮົາ, ທີມງານຈະຕິດຕໍ່ກັບຫາທ່ານໂດຍໄວ!" : ($current_lang === 'cn' ? "感谢您的联系，我们的团队会尽快回复您！" : "Thank you for contacting us, our team will get back to you shortly!"); ?>',
                confirmButtonColor: '#28a745',
                confirmButtonText: '<?php echo htmlspecialchars($lang['ok'] ?? 'ຕົກລົງ'); ?>'
            });
        </script>
    <?php endif; ?>
</body>
</html>
