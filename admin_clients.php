<?php
session_start();
if (!isset($_SESSION['checked']) || $_SESSION['checked'] !== 1) {
    header("Location: login.php");
    exit();
}
$perms = json_decode($_SESSION['permissions'] ?? '[]', true);
$is_admin = ($_SESSION['status'] === 'ຜູ້ບໍລິຫານ');
if (!$is_admin && !in_array('gallery', $perms)) {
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
        $stmt = $pdo->prepare("SELECT logo FROM site_clients WHERE id = ?");
        $stmt->execute([$id]);
        $client = $stmt->fetch();
        if ($client) {
            $file_path = 'uploads/' . $client['logo'];
            if (!empty($client['logo']) && file_exists($file_path)) {
                unlink($file_path);
            }
            $del_stmt = $pdo->prepare("DELETE FROM site_clients WHERE id = ?");
            $del_stmt->execute([$id]);
            $success_message = "ລຶບລູກຄ້າສຳເລັດແລ້ວ!";
        }
    } catch (Exception $e) {
        $error_message = "Error deleting: " . $e->getMessage();
    }
}

// Handle Add Action
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_client'])) {
    $name = trim($_POST['name'] ?? '');
    
    if (empty($name)) {
        $error_message = "ກະລຸນາປ້ອນຊື່ລູກຄ້າ!";
    } else {
        $logo_name = '';
        $upload_ok = true;
        
        // Handle file upload
        if (isset($_FILES['client_logo']) && $_FILES['client_logo']['error'] === UPLOAD_ERR_OK) {
            $file_tmp = $_FILES['client_logo']['tmp_name'];
            $file_orig_name = $_FILES['client_logo']['name'];
            $file_ext = strtolower(pathinfo($file_orig_name, PATHINFO_EXTENSION));
            $allowed_exts = ['jpg', 'jpeg', 'png', 'gif'];
            
            if (!in_array($file_ext, $allowed_exts)) {
                $error_message = "ອະນຸຍາດສະເພາະໄຟລ໌ຮູບພາບ JPG, JPEG, PNG, GIF ເທົັ້ນັ້ນ!";
                $upload_ok = false;
            } else {
                $logo_name = 'client_' . time() . '_' . rand(1000, 9999) . '.' . $file_ext;
                if (!move_uploaded_file($file_tmp, 'uploads/' . $logo_name)) {
                    $error_message = "ບໍ່ສາມາດອັບໂຫຼດຮູບພາບໄດ້!";
                    $upload_ok = false;
                }
            }
        }
        
        if ($upload_ok) {
            try {
                $ins_stmt = $pdo->prepare("INSERT INTO site_clients (name, logo) VALUES (?, ?)");
                $ins_stmt->execute([$name, $logo_name]);
                $success_message = "ເພີ່ມລູກຄ້າສຳເລັດ!";
            } catch (Exception $e) {
                $error_message = "Error inserting: " . $e->getMessage();
            }
        }
    }
}

// Fetch all clients
// Pagination setup
$limit = 10;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

// Calculate total clients for pagination
$total_clients = $pdo->query("SELECT COUNT(*) FROM site_clients")->fetchColumn() ?: 0;
$total_pages = ceil($total_clients / $limit);

// Fetch clients with pagination
$clients_stmt = $pdo->prepare("SELECT * FROM site_clients ORDER BY id DESC LIMIT ? OFFSET ?");
$clients_stmt->bindValue(1, $limit, PDO::PARAM_INT);
$clients_stmt->bindValue(2, $offset, PDO::PARAM_INT);
$clients_stmt->execute();
$clients_list = $clients_stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="la">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ຈັດການລູກຄ້າ | Admin Panel</title>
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
        .client-logo-preview {
            width: 60px;
            height: 60px;
            object-fit: contain;
            border: 1px solid #ddd;
            border-radius: 6px;
            background: #fff;
            padding: 2px;
        }
        .btn-round {
            border-radius: 30px;
        }
        .client-initials {
            width: 60px;
            height: 60px;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: #fff;
            background: linear-gradient(135deg, #28a745, #218838);
            font-size: 20px;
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
                <h1 class="m-0 text-dark"><i class="fas fa-handshake mr-2 text-success"></i> ຈັດການລູກຄ້າທີ່ໃຊ້ບໍລິການ (Client Management)</h1>
            </div>
        </div>

        <div class="row">
            <!-- Left Side: Clients List -->
            <div class="col-lg-7">
                <div class="card card-outline card-success">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-list"></i> ລາຍຊື່ລູກຄ້າທັງໝົດ</h3>
                    </div>
                    <div class="card-body p-0 table-responsive" style="max-height: 550px; overflow-y: auto;">
                        <table class="table table-hover table-striped m-0">
                            <thead>
                                <tr>
                                    <th style="width: 80px; text-align: center;">ໂລໂກ້</th>
                                    <th>ຊື່ລູກຄ້າ / ບໍລິສັດ</th>
                                    <th>ວັນທີບັນທຶກ</th>
                                    <th style="width: 100px; text-align: center;">ຈັດການ</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($clients_list)): ?>
                                    <tr>
                                        <td colspan="4" class="text-center text-muted p-5">ບໍ່ມີຂໍ້ມູນລູກຄ້າເທື່ອ</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($clients_list as $c): 
                                        $logo_path = 'uploads/' . $c['logo'];
                                        $has_logo = !empty($c['logo']) && file_exists($logo_path);
                                    ?>
                                        <tr>
                                            <td class="text-center">
                                                <?php if ($has_logo): ?>
                                                    <img src="<?php echo $logo_path; ?>" class="client-logo-preview" alt="Logo">
                                                <?php else: 
                                                    // Generate initials for initials badge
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
                                                ?>
                                                    <div class="client-initials"><?php echo htmlspecialchars($initials); ?></div>
                                                <?php endif; ?>
                                            </td>
                                            <td><strong><?php echo htmlspecialchars($c['name']); ?></strong></td>
                                            <td><?php echo date('d/m/Y H:i', strtotime($c['created_at'])); ?></td>
                                            <td class="text-center">
                                                <button class="btn btn-danger btn-sm btn-round" onclick="confirmDelete(<?php echo $c['id']; ?>)" title="ລຶບ">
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

            <!-- Right Side: Add Form -->
            <div class="col-lg-5">
                <div class="card card-success card-outline">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-plus"></i> ເພີ່ມລູກຄ້າໃໝ່
                        </h3>
                    </div>
                    <form method="POST" enctype="multipart/form-data">
                        <div class="card-body">
                            <div class="form-group">
                                <label>ຊື່ລູກຄ້າ / ບໍລິສັດ <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control" placeholder="ປ້ອນຊື່ລູກຄ້າ ຫຼື ຊື່ຮ້ານ" required>
                            </div>
                            
                            <div class="form-group">
                                <label>ໂລໂກ້ລູກຄ້າ (ປ່ອຍວ່າງໄດ້ - ລະບົບຈະສ້າງໂລໂກ້ຕົວອັກສອນອັດຕະໂນມັດ)</label>
                                <div class="custom-file">
                                    <input type="file" name="client_logo" class="custom-file-input" id="customFile">
                                    <label class="custom-file-label" for="customFile">ເລືອກໄຟລ໌ຮູບພາບ...</label>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer text-right">
                            <button type="submit" name="save_client" class="btn btn-success btn-round px-4">
                                <i class="fas fa-save mr-1"></i> ບັນທຶກຂໍ້ມູນ
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap & AdminLTE Scripts -->
    <script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="dist/js/adminlte.min.js"></script>

    <script>
        // Filename label logic
        $(".custom-file-input").on("change", function() {
            var fileName = $(this).val().split("\\").pop();
            $(this).siblings(".custom-file-label").addClass("selected").html(fileName);
        });

        // Delete Alert Confirmation
        function confirmDelete(id) {
            Swal.fire({
                title: 'ທ່ານແນ່ໃຈບໍ່?',
                text: "ຕ້ອງການລຶບລູກຄ້ານີ້ແທ້ຫຼືບໍ່?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'ຕົກລົງ, ລຶບເລີຍ!',
                cancelButtonText: 'ຍົກເລີກ'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'admin_clients.php?action=delete&id=' + id;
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
