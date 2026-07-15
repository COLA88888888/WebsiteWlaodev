<?php
session_start();

// Language Selection Logic
if (isset($_GET['lang'])) {
    $_SESSION['lang'] = $_GET['lang'];
}
$current_lang = $_SESSION['lang'] ?? 'la';

// Include the appropriate language file
$lang_file = "lang/{$current_lang}.php";
if (file_exists($lang_file)) {
    include $lang_file;
} else {
    include "lang/la.php";
}

$flags = [
    'la' => ['src' => 'assets/img/flags/Laos.png', 'alt' => 'Lao'],
    'en' => ['src' => 'assets/img/flags/uk.png', 'alt' => 'English'],
    'cn' => ['src' => 'assets/img/flags/China.png', 'alt' => 'Chinese'],
];
$active_flag = $flags[$current_lang] ?? $flags['la'];

require_once 'config/session_check.php';

// Security: Only allow 'ຜູ້ບໍລິຫານ' (Admin) to access this page
if ($_SESSION['status'] !== 'ຜູ້ບໍລິຫານ') {
    header("Location: menu_user.php");
    exit();
}

$perms = json_decode($_SESSION['permissions'] ?? '[]', true);
$is_admin = ($_SESSION['status'] === 'ຜູ້ບໍລິຫານ');

// Fetch WLaoDev branding settings
require_once 'config/db.php';
try {
    $hotel_logo = 'assets/img/logo/logo_1779081881.png';
    if (!file_exists($hotel_logo)) {
        $hotel_logo = 'assets/img/image.jpg';
    }
    $hotel_name = 'WLaoDev Admin';
    
    // Calculate package days remaining
    $pkg_name = $hotel_settings['package_name'] ?? '';
    if (empty($pkg_name)) {
        $pkg_name = $lang['package_status_undefined'] ?? 'ບໍ່ທັນກຳນົດເທື່ອ';
    }
    
    $pkg_expires = $hotel_settings['package_expires'] ?? '';
    if (empty($pkg_expires) || $pkg_expires === '0000-00-00') {
        $pkg_status_text = $lang['package_status_undefined'] ?? 'ບໍ່ທັນກຳນົດເທື່ອ';
        $days_remaining = 99999;
    } else {
        $today = new DateTime(date('Y-m-d'));
        $expiry = new DateTime($pkg_expires);
        $interval = $today->diff($expiry);
        $days_remaining = (int)$interval->format('%r%a');
        if ($days_remaining < 0) {
            $days_remaining = 0;
        }
        $pkg_status_text = sprintf($lang['package_status_remaining'] ?? 'ເຫຼືອ %s ວັນ', $days_remaining);
    }
} catch (Exception $e) {
    $hotel_logo = 'assets/img/image.jpg';
    $hotel_name = 'ລະບົບໂຮງແຮມ';
    $pkg_name = $lang['package_status_undefined'] ?? 'ບໍ່ທັນກຳນົດເທື່ອ';
    $pkg_status_text = $lang['package_status_undefined'] ?? 'ບໍ່ທັນກຳນົດເທື່ອ';
    $days_remaining = 99999;
}
?>
<html>
<head>
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Lao+Looped:wght@400;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/menu_layout.css?v=<?= time(); ?>">

  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo htmlspecialchars($hotel_name); ?></title>
  <link rel="shortcut icon" href="<?php echo $hotel_logo; ?>" type="image/x-icon">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <!-- Tempusdominus Bootstrap 4 -->
  <link rel="stylesheet" href="plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
  <!-- iCheck -->
  <link rel="stylesheet" href="plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="dist/css/adminlte.min.css">
  <!-- overlayScrollbars -->
  <link rel="stylesheet" href="plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
  <!-- Daterange picker -->
  <link rel="stylesheet" href="plugins/daterangepicker/daterangepicker.css">
  <script src="sweetalert/dist/sweetalert2.all.min.js"></script>		
  <script src="plugins/jquery/jquery.min.js"></script>
</head>
<body class="hold-transition sidebar-mini sidebar-no-expand layout-fixed">

<div class="wrapper">

  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-dark">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="Homepage.php" target="frame" class="nav-link"><b><?php echo $lang['home']; ?></b></a>
      </li>
      <li class="nav-item">
        <a href="index.php" class="nav-link btn btn-success btn-sm text-white px-3 ml-2" style="border-radius: 20px; line-height: 1.5; font-size: 13px;">
          <i class="fas fa-globe mr-1"></i> ໄປໜ້າເວັບໄຊຫຼັກ (Go to Site)
        </a>
      </li>
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
      <!-- Package Info Badge (PC Only) -->
      <li class="nav-item d-none d-md-flex align-items-center mr-3">
          <span style="color: #ffffff; font-size: 13px; font-weight: 700; display: inline-flex; align-items: center; gap: 6px;">
              <i class="fas fa-circle animate-pulse" style="font-size: 11px; color: #2ecc71;"></i>
              <span><?php echo $lang['package_usage'] ?? 'ເເພັກເກັດນຳໃຊ້'; ?>: <?php echo $pkg_status_text; ?></span>
          </span>
      </li>
      <!-- Notifications Dropdown -->
      <li class="nav-item dropdown">
        <a class="nav-link" data-toggle="dropdown" href="#">
          <i class="far fa-bell"></i>
          <span class="badge badge-danger navbar-badge" id="notiCount">0</span>
        </a>
        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right shadow-lg border-0" style="border-radius: 12px; overflow: hidden;">
          <span class="dropdown-item dropdown-header bg-light font-weight-bold"><?php echo $lang['notifications']; ?></span>
          <div class="dropdown-divider"></div>
          <div id="notiList" style="max-height: 300px; overflow-y: auto;">
             <a href="#" class="dropdown-item text-center py-4 text-muted">
               <i class="fas fa-bell-slash mb-2 d-block fa-2x opacity-2"></i>
               <span><?php echo $lang['no_notifications']; ?></span>
             </a>
          </div>
        </div>
      </li>

      <li class="nav-item d-none d-sm-inline-block">
        <a class="nav-link" data-widget="fullscreen" href="#" role="button">
          <i class="fas fa-expand-arrows-alt"></i>
        </a>
      </li>



      <li class="dropdown dropdown-user">
          <a class="nav-link dropdown-toggle link " data-toggle="dropdown">
            <?php 
              $session_img = !empty($_SESSION['profile_img']) ? $_SESSION['profile_img'] : 'default.png';
              $nav_img_path = 'assets/img/' . $session_img;
              if (!file_exists($nav_img_path)) {
                $nav_img_path = 'UserImg/default.png';
              }
            ?>
            <img src="<?php echo $nav_img_path; ?>" height="30px" width="30px" class="rounded-circle mr-sm-2" style="object-fit: cover; border: 1px solid rgba(255,255,255,0.5);">
            <span class="d-none d-sm-inline-block"><?php echo $_SESSION['fname']; ?></span>
          </a>
          <ul class="dropdown-menu dropdown-menu-right shadow-lg border-0" style="width: 220px; border-radius: 12px; margin-top: 10px;">
              <li class="dropdown-header text-center p-3 border-bottom mb-2 bg-light" style="border-top-left-radius: 12px; border-top-right-radius: 12px;">
                  <img src="<?php echo $nav_img_path; ?>" class="rounded-circle shadow-sm mb-2" style="width: 60px; height: 60px; object-fit: cover; border: 3px solid #fff;">
                  <div class="font-weight-bold text-dark"><?php echo $_SESSION['fname'] . ' ' . $_SESSION['lname']; ?></div>
                  <small class="text-primary font-weight-bold"><i class="fas fa-id-badge"></i> <?php echo $_SESSION['status']; ?></small>
              </li>
              <a class="dropdown-item py-2" href="javascript:void(0);" onclick="confirmLogout()">
                  <i class="fa fa-power-off mr-2 text-danger"></i> <?php echo $lang['logout']; ?>
              </a>
          </ul>
      </li>
    </ul>
  </nav>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
  <aside class="main-sidebar elevation-4">
    <!-- Brand Logo -->
    <a href="menu_admin.php" class="brand-link text-center" style="padding: 14px 10px; height: auto; display: block; border-bottom: 1px solid #4b545c;">
      <img src="<?php echo $hotel_logo; ?>?v=<?= time(); ?>" alt="Hotel Logo" class="elevation-3" style="width: 80px; height: 80px; object-fit: cover; margin: 0 auto; opacity: 1; border-radius: 5px;">
      <span class="brand-text font-weight-light d-block mt-2" style="font-size: 15px;"><b><?php echo htmlspecialchars($hotel_name); ?></b></span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar Menu -->
      <nav class="mt-2 pb-5">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="true">
        
          <li class="nav-header text-uppercase" style="color: rgba(255,255,255,0.6); font-size: 0.75rem; letter-spacing: 1px;">ແຜງຄວບຄຸມ</li>
          <li class="nav-item">
            <a href="Homepage.php" target="frame" class="nav-link active">
              <i class="nav-icon fas fa-chart-line text-success"></i>
              <p>ໜ້າຫຼັກ (Dashboard)</p>
            </a>
          </li>

          <li class="nav-header text-uppercase" style="color: rgba(255,255,255,0.5); font-size: 0.7rem; letter-spacing: 1.5px; padding-top: 20px;">ຈັດການເວັບໄຊຣ໌ (CMS)</li>
          <li class="nav-item">
            <a href="admin_news.php" target="frame" class="nav-link">
              <i class="nav-icon fas fa-newspaper text-warning"></i>
              <p>ຈັດການຂ່າວສານ & ຜົນງານ</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="admin_gallery.php" target="frame" class="nav-link">
              <i class="nav-icon fas fa-images text-info"></i>
              <p>ຈັດການຮູບພາບ</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="admin_clients.php" target="frame" class="nav-link">
              <i class="nav-icon fas fa-handshake text-warning"></i>
              <p>ຈັດການລູກຄ້າ</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="admin_messages.php" target="frame" class="nav-link">
              <i class="nav-icon fas fa-envelope text-primary"></i>
              <p>ຂໍ້ຄວາມຕິດຕໍ່</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="admin_visitors.php" target="frame" class="nav-link">
              <i class="nav-icon fas fa-users text-success"></i>
              <p>ປະຫວັດຜູ້ເຂົ້າຊົມ</p>
            </a>
          </li>

          <li class="nav-header text-uppercase" style="color: rgba(255,255,255,0.5); font-size: 0.7rem; letter-spacing: 1.5px; padding-top: 20px;">ຈັດການລະບົບ</li>
          <?php if($is_admin || in_array('users', $perms)): ?>
          <li class="nav-item">
            <a href="users/manage_users.php" target="frame" class="nav-link">
              <i class="nav-icon fas fa-users-cog text-muted"></i>
              <p>ຈັດການຜູ້ໃຊ້</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="users/manage_permissions.php" target="frame" class="nav-link">
              <i class="nav-icon fas fa-user-shield text-danger"></i>
              <p>ກຳນົດສິດການໃຊ້ງານ</p>
            </a>
          </li>
          <?php endif; ?>
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
	<?php 
    $iframe_src = 'Homepage.php'; 
  ?>
	<iframe width="100%" height="100%" frameborder="0" name="frame" src="<?php echo $iframe_src; ?>"></iframe>
  </div>

</div>
<!-- ./wrapper -->

<!-- jQuery -->
<script src="plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- overlayScrollbars -->
<script src="plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
<!-- AdminLTE App -->
<script src="dist/js/adminlte.js"></script>
<!-- Notification Sound -->
<audio id="notiSound" src="https://assets.mixkit.co/active_storage/sfx/2868/2868-preview.mp3" preload="auto"></audio>

<script>
  $(function() {
    // ===== Notifications Logic =====
    let lastNotiCount = 0;
    let lastOrderId = 0;
    let lastMaxTime = '';

    function fetchNotifications() {
      $.ajax({
        url: 'fetch_notifications.php',
        method: 'GET',
        dataType: 'json',
        success: function(data) {
          if (data.error) return;

          $('#notiCount').text(data.count);
          
          if (data.count > 0) {
            $('#notiCount').show();
            let html = '';
            data.items.forEach(item => {
              html += `
                <a href="${item.link}" target="frame" class="dropdown-item">
                  <i class="${item.icon} mr-2 ${item.color}"></i>
                  <span class="text-sm font-weight-bold">${item.title}</span>
                  <div class="text-muted text-xs">${item.text}</div>
                </a>
                <div class="dropdown-divider"></div>
              `;
            });
            $('#notiList').html(html);

            // Trigger sound if count increased OR new ID OR new timestamp
            if (data.count > lastNotiCount || 
                (data.latest_order_id > 0 && data.latest_order_id > lastOrderId) ||
                (data.max_time && data.max_time !== lastMaxTime)) {
              
              let sound = document.getElementById('notiSound');
              sound.pause();
              sound.currentTime = 0;
              sound.play().catch(e => console.log("Sound play blocked"));
            }
          } else {
            $('#notiCount').hide();
            $('#notiList').html(`
              <a href="#" class="dropdown-item text-center py-4 text-muted">
                <i class="fas fa-bell-slash mb-2 d-block fa-2x opacity-2"></i>
                <span><?php echo $lang['no_notifications'] ?? 'ບໍ່ມີການແຈ້ງເຕືອນໃໝ່'; ?></span>
              </a>
            `);
          }
          lastNotiCount = data.count;
          lastOrderId = data.latest_order_id || 0;
          lastMaxTime = data.max_time || '';
        }
      });
    }

    // Initial fetch and set interval
    fetchNotifications();
    setInterval(fetchNotifications, 5000); // Every 5 seconds

    // ===== Active Menu Highlight =====
    var $navLinks = $('.nav-sidebar .nav-link[target="frame"]');
    
    // Clear active on full page load, then highlight based on iframe src
    sessionStorage.removeItem('activeMenu');
    // Default: highlight ດາດສ໌ບອດ
    $navLinks.each(function() {
      if ($(this).attr('href') === 'Homepage.php') {
        $(this).addClass('active');
      }
    });

    // Listen for iframe load to sync active menu
    $('iframe[name="frame"]').on('load', function() {
      try {
        var iframePath = this.contentWindow.location.pathname;
        var iframeSearch = this.contentWindow.location.search;
        // Get the relative path after the project folder, or just use the full pathname to check
        if (iframePath !== 'about:blank' && iframePath !== '' && iframePath !== '/') {
          $navLinks.removeClass('active');
          $('.nav-sidebar .nav-item > .nav-link').removeClass('active');
          
          var matched = false;
          $navLinks.each(function() {
            var href = $(this).attr('href');
            if (href && href !== '#' && iframePath.indexOf(href.split('?')[0]) !== -1) {
              $(this).addClass('active');
              var $parentLi = $(this).closest('.nav-treeview').closest('.nav-item');
              if ($parentLi.length) {
                $parentLi.children('.nav-link').addClass('active');
                $parentLi.addClass('menu-open');
              }
              matched = true;
            }
          });
        }
      } catch(e) { /* cross-origin */ }
    });

    // Click handler for all sidebar links that target the iframe
    $navLinks.on('click', function() {
      var $clicked = $(this);
      $navLinks.removeClass('active');
      $('.nav-sidebar .nav-item > .nav-link').removeClass('active');
      $clicked.addClass('active');
      
      var $parentLi = $clicked.closest('.nav-treeview').closest('.nav-item');
      if ($parentLi.length) {
        $parentLi.children('.nav-link').addClass('active');
      }

      // Auto-close sidebar on small screens
      if ($(window).width() <= 991) {
        setTimeout(function() {
          $('body').removeClass('sidebar-open');
          $('body').addClass('sidebar-collapse sidebar-closed');
          $('#sidebar-overlay').remove();
          $('.sidebar-overlay').remove();
        }, 150);
      }
    });

    // Language dropdown switch
    $('.lang-dropdown-item').on('click', function(e) {
      e.preventDefault();
      var lang = $(this).data('lang');
      window.location.href = '?lang=' + lang;
    });
  });
</script>
<script>
function confirmLogout() {
    Swal.fire({
        title: '<?php echo $lang['confirm_logout']; ?>',
        text: "<?php echo $lang['logout_question']; ?>",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#007bff',
        cancelButtonColor: '#d33',
        confirmButtonText: '<?php echo $lang['ok']; ?>, <?php echo $lang['logout']; ?>',
        cancelButtonText: '<?php echo $lang['cancel']; ?>'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = 'logout.php';
        }
    })
}

// Block back button after logout
window.addEventListener('pageshow', function (event) {
    if (event.persisted || (typeof window.performance != 'undefined' && window.performance.navigation.type === 2)) {
        window.location.reload();
    }
});

// Auto-logout due to inactivity on the front-end (15 minutes)
(function() {
    var idleTime = 0;
    var idleInterval = setInterval(timerIncrement, 60000); // Check every 1 minute

    // Reset idle timer on main page activity
    $(document).on('mousemove keypress click scroll', function() {
        idleTime = 0;
    });

    // Reset idle timer on iframe activity
    $('iframe[name="frame"]').on('load', function() {
        try {
            var iframeDoc = this.contentDocument || this.contentWindow.document;
            $(iframeDoc).on('mousemove keypress click scroll', function() {
                idleTime = 0;
            });
            
            // Inject responsive styles for control panel content
            var iframeHead = $(iframeDoc).find('head');
            var responsiveStyles = `
                <style>
                    @media (max-width: 768px) {
                        body {
                            padding: 10px !important;
                            font-size: 0.82rem !important;
                        }
                        h1, h2, h3, h4, .h1, .h2, .h3, .h4 {
                            font-size: 1.15rem !important;
                        }
                        .small-box h3 {
                            font-size: 1.3rem !important;
                        }
                        .small-box p {
                            font-size: 0.75rem !important;
                        }
                        .small-box .icon {
                            display: none !important; /* Hide massive icons on mobile */
                        }
                        .table th, .table td {
                            padding: 6px 4px !important;
                            font-size: 0.75rem !important;
                        }
                        .btn {
                            padding: 3px 6px !important;
                            font-size: 0.7rem !important;
                        }
                        .card-title {
                            font-size: 0.85rem !important;
                        }
                        .card-body {
                            padding: 10px !important;
                        }
                        .container-fluid {
                            padding-left: 5px !important;
                            padding-right: 5px !important;
                        }
                        .col-lg-7, .col-lg-5, .col-md-6, .col-sm-6, .col-12 {
                            padding-left: 4px !important;
                            padding-right: 4px !important;
                        }
                        /* Adjust user manager avatar sizes */
                        .client-logo-preview, .client-initials, .user-img-preview {
                            width: 40px !important;
                            height: 40px !important;
                            font-size: 14px !important;
                        }
                    }
                </style>
            `;
            iframeHead.append(responsiveStyles);
        } catch (e) {
            // Bypass cross-origin block if any
        }
    });

    function timerIncrement() {
        idleTime++;
        if (idleTime >= 15) { // 15 minutes
            window.location.href = 'logout.php?timeout=1';
        }
    }
})();
</script>
</body>
</html>
