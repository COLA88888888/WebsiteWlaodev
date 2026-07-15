<?php
session_start();
if (!isset($_SESSION['checked']) || $_SESSION['checked'] !== 1 || $_SESSION['status'] !== 'ຜູ້ບໍລິຫານ') {
    header("Location: login.php");
    exit();
}
require_once 'config/db.php';

// Language selection logic
$current_lang = $_SESSION['lang'] ?? 'la';
$lang_file = "lang/{$current_lang}.php";
if (file_exists($lang_file)) {
    include $lang_file;
} else {
    include "lang/la.php";
}

try {
    // 1. Stats Metrics
    $total_visitors = $pdo->query("SELECT COUNT(*) FROM site_visitors")->fetchColumn() ?: 0;
    $today_visitors = $pdo->prepare("SELECT COUNT(*) FROM site_visitors WHERE visit_date = ?");
    $today_visitors->execute([date('Y-m-d')]);
    $today_visitors_count = $today_visitors->fetchColumn() ?: 0;
    
    $total_news = $pdo->query("SELECT COUNT(*) FROM site_news")->fetchColumn() ?: 0;
    $total_gallery = $pdo->query("SELECT COUNT(*) FROM site_gallery")->fetchColumn() ?: 0;
    
    $total_messages = $pdo->query("SELECT COUNT(*) FROM contact_messages")->fetchColumn() ?: 0;
    $unread_messages = $pdo->query("SELECT COUNT(*) FROM contact_messages WHERE status = 'unread'")->fetchColumn() ?: 0;
    
    // 2. Fetch recent inquiries (last 5 items)
    $inquiries = $pdo->query("SELECT * FROM contact_messages ORDER BY id DESC LIMIT 5")->fetchAll();
    
    // 3. Fetch recent visitors (last 5 items)
    $visitors = $pdo->query("SELECT * FROM site_visitors ORDER BY id DESC LIMIT 5")->fetchAll();
    
} catch (Exception $e) {
    $total_visitors = $today_visitors_count = $total_news = $total_gallery = $total_messages = $unread_messages = 0;
    $inquiries = [];
    $visitors = [];
}

// Simple Helper function to parse user agent
function parseUserAgent($ua) {
    if (empty($ua)) return 'Unknown';
    if (preg_match('/mobile/i', $ua)) {
        $device = 'Mobile';
    } else {
        $device = 'Desktop';
    }
    
    $browser = 'Other';
    if (preg_match('/chrome|crios/i', $ua)) {
        $browser = 'Chrome';
    } elseif (preg_match('/safari/i', $ua)) {
        $browser = 'Safari';
    } elseif (preg_match('/firefox/i', $ua)) {
        $browser = 'Firefox';
    } elseif (preg_match('/edge/i', $ua)) {
        $browser = 'Edge';
    }
    return "$device ($browser)";
}
?>
<!DOCTYPE html>
<html lang="la">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WLaoDev Dashboard</title>
    <!-- AdminLTE CSS & FontAwesome -->
    <link rel="stylesheet" href="dist/css/adminlte.min.css">
    <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
    <!-- Noto Sans Lao -->
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Lao:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Noto Sans Lao', sans-serif;
            background-color: #f4f6f9;
            padding: 20px;
        }
        .card {
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }
        .small-box {
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }
    </style>
</head>
<body>

    <div class="container-fluid">
        <!-- Content Header -->
        <div class="row mb-4">
            <div class="col-sm-12">
                <h1 class="m-0 text-dark font-weight-bold">
                    <i class="fas fa-tachometer-alt mr-2 text-success"></i> 
                    ແຜງຄວບຄຸມເວັບໄຊຣ໌ WLaoDev (Website CMS Dashboard)
                </h1>
                <p class="text-muted mt-1">ຍິນດີຕ້ອນຮັບກັບເຂົ້າສູ່ລະບົບ, ຜູ້ບໍລິຫານເວັບໄຊ. ນີ້ຄືພາບລວມສະຖິຕິ ແລະ ກິດຈະກຳຫຼ້າສຸດຂອງເວັບໄຊ.</p>
            </div>
        </div>

        <!-- Metrics Grid -->
        <div class="row">
            <!-- Box 1: Total Visitors -->
            <div class="col-lg-3 col-6">
                <div class="small-box bg-success text-white">
                    <div class="inner p-3">
                        <h3 class="font-weight-bold"><?php echo number_format($total_visitors); ?></h3>
                        <p>ຜູ້ເຂົ້າຊົມທັງໝົດ (Unique Views)</p>
                    </div>
                    <div class="icon" style="top: 10px; right: 10px;">
                        <i class="ion ion-android-people" style="font-size: 70px; opacity: 0.15;"></i>
                    </div>
                    <a href="admin_visitors.php" class="small-box-footer py-2 d-block text-center text-white" style="background: rgba(0,0,0,0.1); text-decoration: none;">
                        ເບິ່ງລາຍລະອຽດ <i class="fas fa-arrow-circle-right ml-1"></i>
                    </a>
                </div>
            </div>

            <!-- Box 2: Today's Visitors -->
            <div class="col-lg-3 col-6">
                <div class="small-box bg-info text-white">
                    <div class="inner p-3">
                        <h3 class="font-weight-bold"><?php echo number_format($today_visitors_count); ?></h3>
                        <p>ຜູ້ເຂົ້າຊົມມື້ນີ້ (Today Views)</p>
                    </div>
                    <div class="icon" style="top: 10px; right: 10px;">
                        <i class="ion ion-android-calendar" style="font-size: 70px; opacity: 0.15;"></i>
                    </div>
                    <a href="admin_visitors.php" class="small-box-footer py-2 d-block text-center text-white" style="background: rgba(0,0,0,0.1); text-decoration: none;">
                        ເບິ່ງລາຍລະອຽດ <i class="fas fa-arrow-circle-right ml-1"></i>
                    </a>
                </div>
            </div>

            <!-- Box 3: Total News -->
            <div class="col-lg-3 col-6">
                <div class="small-box bg-warning text-white">
                    <div class="inner p-3">
                        <h3 class="font-weight-bold"><?php echo number_format($total_news); ?></h3>
                        <p>ຂ່າວສານທີ່ເຜີຍແຜ່ (News Posts)</p>
                    </div>
                    <div class="icon" style="top: 10px; right: 10px;">
                        <i class="ion ion-document-text" style="font-size: 70px; opacity: 0.15;"></i>
                    </div>
                    <a href="admin_news.php" class="small-box-footer py-2 d-block text-center text-white" style="background: rgba(0,0,0,0.1); text-decoration: none;">
                        ຈັດການຂ່າວສານ <i class="fas fa-arrow-circle-right ml-1"></i>
                    </a>
                </div>
            </div>

            <!-- Box 4: Client Inquiries -->
            <div class="col-lg-3 col-6">
                <div class="small-box bg-danger text-white">
                    <div class="inner p-3">
                        <h3 class="font-weight-bold"><?php echo number_format($unread_messages); ?> / <?php echo number_format($total_messages); ?></h3>
                        <p>ຂໍ້ຄວາມຕິດຕໍ່ໃໝ່ / ທັງໝົດ</p>
                    </div>
                    <div class="icon" style="top: 10px; right: 10px;">
                        <i class="ion ion-email" style="font-size: 70px; opacity: 0.15;"></i>
                    </div>
                    <a href="admin_messages.php" class="small-box-footer py-2 d-block text-center text-white" style="background: rgba(0,0,0,0.1); text-decoration: none;">
                        ເປີດກ່ອງຂໍ້ຄວາມ <i class="fas fa-arrow-circle-right ml-1"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Recent Logs & Messages -->
        <div class="row mt-4">
            <!-- Left: Recent Contact Messages -->
            <div class="col-md-6">
                <div class="card card-outline card-success">
                    <div class="card-header border-0">
                        <h3 class="card-title font-weight-bold"><i class="fas fa-envelope mr-1 text-success"></i> ຂໍ້ຄວາມຕິດຕໍ່ຫຼ້າສຸດ</h3>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-striped table-valign-middle m-0">
                                <thead>
                                    <tr>
                                        <th>ຜູ້ສົ່ງ</th>
                                        <th>ຫົວຂໍ້</th>
                                        <th>ວັນທີ</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($inquiries)): ?>
                                        <tr>
                                            <td colspan="3" class="text-center text-muted p-4">ບໍ່ມີຂໍ້ຄວາມຕິດຕໍ່ເຂົ້າມາເທື່ອ</td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($inquiries as $inq): ?>
                                            <tr>
                                                <td>
                                                    <strong><?php echo htmlspecialchars($inq['name']); ?></strong>
                                                    <?php if ($inq['status'] === 'unread'): ?>
                                                        <span class="badge badge-success ml-1">ໃໝ່</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td><?php echo htmlspecialchars($inq['subject']); ?></td>
                                                <td><small class="text-muted"><?php echo date('d/m/Y H:i', strtotime($inq['created_at'])); ?></small></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: Recent Visitors -->
            <div class="col-md-6">
                <div class="card card-outline card-success">
                    <div class="card-header border-0">
                        <h3 class="card-title font-weight-bold"><i class="fas fa-users mr-1 text-success"></i> ຜູ້ເຂົ້າຊົມເວັບໄຊຫຼ້າສຸດ</h3>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-striped table-valign-middle m-0">
                                <thead>
                                    <tr>
                                        <th>IP Address</th>
                                        <th>ບຣາວເຊີ / ອຸປະກອນ</th>
                                        <th>ວັນທີ/ເວລາ</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($visitors)): ?>
                                        <tr>
                                            <td colspan="3" class="text-center text-muted p-4">ບໍ່ມີປະຫວັດການເຂົ້າຊົມ</td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($visitors as $v): ?>
                                            <tr>
                                                <td><span class="badge badge-secondary px-2 py-1"><?php echo htmlspecialchars($v['ip_address']); ?></span></td>
                                                <td><small><?php echo parseUserAgent($v['user_agent']); ?></small></td>
                                                <td><small class="text-muted"><?php echo date('d/m/Y H:i:s', strtotime($v['created_at'])); ?></small></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
