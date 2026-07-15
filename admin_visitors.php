<?php
session_start();
if (!isset($_SESSION['checked']) || $_SESSION['checked'] !== 1) {
    header("Location: login.php");
    exit();
}
$perms = json_decode($_SESSION['permissions'] ?? '[]', true);
$is_admin = ($_SESSION['status'] === 'ຜູ້ບໍລິຫານ');
if (!$is_admin && !in_array('visitors', $perms)) {
    header("Location: login.php");
    exit();
}
require_once 'config/db.php';

// Calculate total views / records
$total_views = $pdo->query("SELECT COUNT(*) FROM site_visitors")->fetchColumn() ?: 0;

// Calculate unique visitors (by IP overall)
$unique_ips = $pdo->query("SELECT COUNT(DISTINCT ip_address) FROM site_visitors")->fetchColumn() ?: 0;

// Visitor list today
$today_date = date('Y-m-d');
$today_visitors = $pdo->prepare("SELECT COUNT(*) FROM site_visitors WHERE visit_date = ?");
$today_visitors->execute([$today_date]);
$today_count = $today_visitors->fetchColumn() ?: 0;

// Fetch last 30 days daily stats
$stats_query = $pdo->query("SELECT visit_date, COUNT(*) as views FROM site_visitors GROUP BY visit_date ORDER BY visit_date DESC LIMIT 30");
$daily_stats = $stats_query->fetchAll();

// Pagination setup
$limit = 15;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

// Calculate total records for pagination
$total_records = $pdo->query("SELECT COUNT(*) FROM site_visitors")->fetchColumn() ?: 0;
$total_pages = ceil($total_records / $limit);

// Fetch recent visitor log entries with pagination
$log_stmt = $pdo->prepare("SELECT * FROM site_visitors ORDER BY id DESC LIMIT ? OFFSET ?");
$log_stmt->bindValue(1, $limit, PDO::PARAM_INT);
$log_stmt->bindValue(2, $offset, PDO::PARAM_INT);
$log_stmt->execute();
$visitor_logs = $log_stmt->fetchAll();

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
    } elseif (preg_match('/msie|trident/i', $ua)) {
        $browser = 'IE';
    }
    
    return "$device ($browser)";
}
?>
<!DOCTYPE html>
<html lang="la">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ປະຫວັດຜູ້ເຂົ້າຊົມ | Admin Panel</title>
    <!-- AdminLTE CSS & FontAwesome -->
    <link rel="stylesheet" href="dist/css/adminlte.min.css">
    <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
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
        .info-box {
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.04);
        }
        .info-box-icon {
            border-top-left-radius: 12px;
            border-bottom-left-radius: 12px;
        }
    
        .pagination .page-item.active .page-link {
            background-color: #2ecc71 !important;
            border-color: #2ecc71 !important;
            color: #fff !important;
        }
        .pagination .page-link {
            color: #2ecc71 !important;
        }
        .pagination .page-item.disabled .page-link {
            color: #6c757d !important;
        }
        .card {
            border-radius: 4px !important;
        }
        .info-box { border-radius: 4px !important; }
    </style>
</head>
<body>

    <div class="container-fluid">
        <div class="row mb-3">
            <div class="col-sm-12">
                <h1 class="m-0 text-dark"><i class="fas fa-users mr-2 text-success"></i> ສະຖິຕິ ແລະ ປະຫວັດຜູ້ເຂົ້າຊົມ (Visitor Statistics)</h1>
            </div>
        </div>

        <!-- Info Boxes -->
        <div class="row">
            <!-- Box 1: Total Views -->
            <div class="col-md-4 col-sm-6 col-12">
                <div class="info-box bg-white">
                    <span class="info-box-icon bg-info elevation-1"><i class="fas fa-eye"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text text-muted">ຍອດເບິ່ງທັງໝົດ (Unique Views)</span>
                        <span class="info-box-number text-dark" style="font-size: 24px; font-weight: 700;"><?php echo number_format($total_views); ?> <small>ເທື່ອ</small></span>
                    </div>
                </div>
            </div>
            <!-- Box 2: Unique IPs -->
            <div class="col-md-4 col-sm-6 col-12">
                <div class="info-box bg-white">
                    <span class="info-box-icon bg-success elevation-1"><i class="fas fa-network-wired"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text text-muted">ຜູ້ຊົມບໍ່ຊ້ຳກັນ (Unique IPs)</span>
                        <span class="info-box-number text-dark" style="font-size: 24px; font-weight: 700;"><?php echo number_format($unique_ips); ?> <small>ຄົນ</small></span>
                    </div>
                </div>
            </div>
            <!-- Box 3: Visitors Today -->
            <div class="col-md-4 col-sm-6 col-12">
                <div class="info-box bg-white">
                    <span class="info-box-icon bg-warning elevation-1 text-white"><i class="fas fa-calendar-day"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text text-muted">ຜູ້ເຂົ້າຊົມມື້ນີ້</span>
                        <span class="info-box-number text-dark" style="font-size: 24px; font-weight: 700;"><?php echo number_format($today_count); ?> <small>ຄົນ</small></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-3">
            <!-- Left Side: Daily Visitor Statistics -->
            <div class="col-md-4">
                <div class="card card-outline card-success">
                    <div class="card-header">
                        <h3 class="card-title font-weight-bold"><i class="fas fa-chart-barmr-1"></i> ສະຖິຕິລາຍວັນ (30 ວັນຫຼ້າສຸດ)</h3>
                    </div>
                    <div class="card-body p-0" style="max-height: 500px; overflow-y: auto;">
                        <table class="table table-sm table-striped m-0">
                            <thead>
                                <tr>
                                    <th>ວັນທີ</th>
                                    <th class="text-right">ຈຳນວນຜູ້ເຂົ້າຊົມ</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($daily_stats)): ?>
                                    <tr>
                                        <td colspan="2" class="text-center text-muted p-4">ບໍ່ມີຂໍ້ມູນ</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($daily_stats as $stat): ?>
                                        <tr>
                                            <td><strong><?php echo date('d/m/Y', strtotime($stat['visit_date'])); ?></strong></td>
                                            <td class="text-right text-success font-weight-bold"><?php echo number_format($stat['views']); ?> ຄົນ</td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Right Side: Detailed Visitor Log (Last 100 entries) -->
            <div class="col-md-8">
                <div class="card card-outline card-success">
                    <div class="card-header">
                        <h3 class="card-title font-weight-bold"><i class="fas fa-list-ul mr-1"></i> ລາຍລະອຽດຜູ້ເຂົ້າຊົມຫຼ້າສຸດ (100 ລາຍການ)</h3>
                    </div>
                    <div class="card-body p-0" style="max-height: 500px; overflow-y: auto;">
                        <table class="table table-hover table-striped m-0">
                            <thead>
                                <tr>
                                    <th>ວັນທີ/ເວລາ</th>
                                    <th>IP Address</th>
                                    <th>ອຸປະກອນ & ບຣາວເຊີ</th>
                                    <th>User Agent</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($visitor_logs)): ?>
                                    <tr>
                                        <td colspan="4" class="text-center text-muted p-4">ບໍ່ມີປະຫວັດການເຂົ້າຊົມ</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($visitor_logs as $log): ?>
                                        <tr>
                                            <td style="font-size: 13px;"><?php echo date('d/m/Y H:i:s', strtotime($log['created_at'])); ?></td>
                                            <td><span class="badge badge-success px-2 py-1"><?php echo htmlspecialchars($log['ip_address']); ?></span></td>
                                            <td style="font-size: 13px;"><?php echo parseUserAgent($log['user_agent']); ?></td>
                                            <td style="font-size: 11px; max-width: 250px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="<?php echo htmlspecialchars($log['user_agent']); ?>">
                                                <?php echo htmlspecialchars($log['user_agent']); ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php if ($total_pages > 1): ?>
                    <div class="card-footer clearfix bg-white border-top">
                        <ul class="pagination pagination-sm m-0 float-right">
                            <li class="page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
                                <a class="page-link" href="?page=<?php echo $page - 1; ?>">&laquo; ຍ້ອນກັບ</a>
                            </li>
                            <?php
                            $start_loop = max(1, $page - 2);
                            $end_loop = min($total_pages, $page + 2);
                            for ($i = $start_loop; $i <= $end_loop; $i++):
                            ?>
                                <li class="page-item <?php echo $page == $i ? 'active' : ''; ?>">
                                    <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                                </li>
                            <?php endfor; ?>
                            <li class="page-item <?php echo $page >= $total_pages ? 'disabled' : ''; ?>">
                                <a class="page-link" href="?page=<?php echo $page + 1; ?>">ຖັດໄປ &raquo;</a>
                            </li>
                        </ul>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
