<?php
session_start();
if (!isset($_SESSION['checked']) || $_SESSION['checked'] !== 1) {
    header("Location: login.php");
    exit();
}
$perms = json_decode($_SESSION['permissions'] ?? '[]', true);
$is_admin = ($_SESSION['status'] === 'ຜູ້ບໍລິຫານ');
if (!$is_admin && !in_array('messages', $perms)) {
    header("Location: login.php");
    exit();
}
require_once 'config/db.php';

$success_message = '';
$error_message = '';

// Handle Delete Action
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    try {
        $del_stmt = $pdo->prepare("DELETE FROM contact_messages WHERE id = ?");
        $del_stmt->execute([$id]);
        $success_message = "ລຶບຂໍ້ຄວາມສຳເລັດແລ້ວ!";
    } catch (Exception $e) {
        $error_message = "Error deleting message: " . $e->getMessage();
    }
}

// Handle Mark as Read Action
if (isset($_GET['action']) && $_GET['action'] === 'read' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    try {
        $up_stmt = $pdo->prepare("UPDATE contact_messages SET status = 'read' WHERE id = ?");
        $up_stmt->execute([$id]);
        $success_message = "ໝາຍວ່າອ່ານແລ້ວສຳເລັດ!";
    } catch (Exception $e) {
        $error_message = "Error updating status: " . $e->getMessage();
    }
}

if (isset($_GET['success'])) {
    $success_message = $_GET['success'];
}

// Pagination setup
$limit = 10;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

// Calculate total messages for pagination
$total_messages = $pdo->query("SELECT COUNT(*) FROM contact_messages")->fetchColumn() ?: 0;
$total_pages = ceil($total_messages / $limit);

// Fetch contact messages with pagination
$msg_stmt = $pdo->prepare("SELECT * FROM contact_messages ORDER BY id DESC LIMIT ? OFFSET ?");
$msg_stmt->bindValue(1, $limit, PDO::PARAM_INT);
$msg_stmt->bindValue(2, $offset, PDO::PARAM_INT);
$msg_stmt->execute();
$messages_list = $msg_stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="la">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ຂໍ້ຄວາມຕິດຕໍ່ | Admin Panel</title>
    <!-- AdminLTE CSS & FontAwesome -->
    <link rel="stylesheet" href="dist/css/adminlte.min.css">
    <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
    <!-- Noto Sans Lao -->
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Lao:wght@400;500;700&display=swap" rel="stylesheet">
    <script src="plugins/jquery/jquery.min.js"></script>
    <script src="sweetalert/dist/sweetalert2.all.min.js"></script>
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
        .btn-round {
            border-radius: 30px;
        }
        .unread-row {
            background-color: #f0fdf4 !important;
            font-weight: 700;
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
    </style>
</head>
<body>

    <div class="container-fluid">
        <div class="row mb-3">
            <div class="col-sm-12">
                <h1 class="m-0 text-dark"><i class="fas fa-envelope mr-2 text-success"></i> ຂໍ້ຄວາມຕິດຕໍ່ຈາກລູກຄ້າ (Client Inquiries)</h1>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card card-outline card-success">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-inbox"></i> ກ່ອງຂໍ້ຄວາມທັງໝົດ</h3>
                    </div>
                    <div class="card-body p-0 table-responsive">
                        <table class="table table-hover table-striped m-0">
                            <thead>
                                <tr>
                                    <th style="width: 50px;">ສະຖານະ</th>
                                    <th>ຊື່ຜູ້ຕິດຕໍ່</th>
                                    <th>ອີເມວ</th>
                                    <th>ຫົວຂໍ້</th>
                                    <th>ເນື້ອຫາຂໍ້ຄວາມ</th>
                                    <th>ວັນທີສົ່ງ</th>
                                    <th style="width: 150px; text-align: center;">ຈັດການ</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($messages_list)): ?>
                                    <tr>
                                        <td colspan="7" class="text-center text-muted p-5">ບໍ່ມີຂໍ້ຄວາມຕິດຕໍ່ເຂົ້າມາເທື່ອ</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($messages_list as $msg): ?>
                                        <tr class="<?php echo $msg['status'] === 'unread' ? 'unread-row' : ''; ?>">
                                            <td class="text-center">
                                                <?php if ($msg['status'] === 'unread'): ?>
                                                    <span class="badge badge-success">ໃໝ່</span>
                                                <?php else: ?>
                                                    <span class="badge badge-secondary">ອ່ານແລ້ວ</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?php echo htmlspecialchars($msg['name']); ?></td>
                                            <td><a href="mailto:<?php echo htmlspecialchars($msg['email']); ?>"><?php echo htmlspecialchars($msg['email']); ?></a></td>
                                            <td><strong><?php echo htmlspecialchars($msg['subject']); ?></strong></td>
                                            <td style="max-width: 300px; word-break: break-all;"><?php echo nl2br(htmlspecialchars($msg['message'])); ?></td>
                                            <td><?php echo date('d/m/Y H:i', strtotime($msg['created_at'])); ?></td>
                                            <td class="text-center">
                                                <?php if ($msg['status'] === 'unread'): ?>
                                                    <a href="admin_messages.php?action=read&id=<?php echo $msg['id']; ?>" class="btn btn-success btn-sm btn-round mr-1" title="ໝາຍວ່າອ່ານແລ້ວ">
                                                        <i class="fas fa-check"></i>
                                                    </a>
                                                <?php endif; ?>
                                                <button class="btn btn-danger btn-sm btn-round" onclick="confirmDelete(<?php echo $msg['id']; ?>)" title="ລຶບຂໍ້ຄວາມ">
                                                    <i class="fas fa-trash"></i>
                                                </button>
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

    <!-- Bootstrap & AdminLTE Scripts -->
    <script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="dist/js/adminlte.min.js"></script>

    <script>
        // Delete Alert Confirmation
        function confirmDelete(id) {
            Swal.fire({
                title: 'ທ່ານແນ່ໃຈບໍ່?',
                text: "ຕ້ອງການລຶບຂໍ້ຄວາມຕິດຕໍ່ນີ້ແທ້ຫຼືບໍ່?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'ຕົກລົງ, ລຶບເລີຍ!',
                cancelButtonText: 'ຍົກເລີກ'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'admin_messages.php?action=delete&id=' + id;
                }
            });
        }
    </script>

    <!-- SweetAlert Success/Error Messages -->
    <?php if (!empty($success_message)): ?>
        <script>
            Swal.fire({
                icon: 'success',
                title: 'ສຳເລັດ!',
                text: '<?php echo htmlspecialchars($success_message); ?>',
                confirmButtonColor: '#28a745',
                confirmButtonText: 'ຕົກລົງ'
            });
        </script>
    <?php endif; ?>

    <?php if (!empty($error_message)): ?>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'ເກີດຂໍ້ຜິດພາດ!',
                text: '<?php echo htmlspecialchars($error_message); ?>',
                confirmButtonColor: '#dc3545',
                confirmButtonText: 'ຕົກລົງ'
            });
        </script>
    <?php endif; ?>

</body>
</html>
