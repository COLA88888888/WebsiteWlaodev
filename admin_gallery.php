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
        $stmt = $pdo->prepare("SELECT image FROM site_gallery WHERE id = ?");
        $stmt->execute([$id]);
        $item = $stmt->fetch();
        if ($item) {
            $file_path = 'uploads/' . $item['image'];
            if (file_exists($file_path)) {
                unlink($file_path);
            }
            $del_stmt = $pdo->prepare("DELETE FROM site_gallery WHERE id = ?");
            $del_stmt->execute([$id]);
            $success_message = "ລຶບຮູບພາບອອກຈາກແກເລີຣີສຳເລັດ!";
        }
    } catch (Exception $e) {
        $error_message = "Error deleting image: " . $e->getMessage();
    }
}

// Handle Add Action
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upload_gallery'])) {
    $title_la = trim($_POST['title_la'] ?? '');
    $title_en = trim($_POST['title_en'] ?? '');
    $title_cn = trim($_POST['title_cn'] ?? '');
    
    if (empty($title_la)) {
        $error_message = "ກະລຸນາປ້ອນຄຳອະທິບາຍຮູບພາບພາສາລາວ!";
    } else {
        $image_name = '';
        $upload_ok = true;
        
        if (isset($_FILES['gallery_image']) && $_FILES['gallery_image']['error'] === UPLOAD_ERR_OK) {
            $file_tmp = $_FILES['gallery_image']['tmp_name'];
            $file_orig_name = $_FILES['gallery_image']['name'];
            $file_ext = strtolower(pathinfo($file_orig_name, PATHINFO_EXTENSION));
            $allowed_exts = ['jpg', 'jpeg', 'png', 'gif'];
            
            if (!in_array($file_ext, $allowed_exts)) {
                $error_message = "ອະນຸຍາດສະເພາະໄຟລ໌ຮູບພາບ JPG, JPEG, PNG, GIF ເທົ່ານັ້ນ!";
                $upload_ok = false;
            } else {
                $image_name = 'gal_' . time() . '_' . rand(1000, 9999) . '.' . $file_ext;
                if (!move_uploaded_file($file_tmp, 'uploads/' . $image_name)) {
                    $error_message = "ບໍ່ສາມາດອັບໂຫຼດຮູບພາບໄດ້!";
                    $upload_ok = false;
                }
            }
        } else {
            $error_message = "ກະລຸນາເລືອກໄຟລ໌ຮູບພາບເພື່ອອັບໂຫຼດ!";
            $upload_ok = false;
        }
        
        if ($upload_ok) {
            try {
                $ins_stmt = $pdo->prepare("INSERT INTO site_gallery (title_la, title_en, title_cn, image) VALUES (?, ?, ?, ?)");
                $ins_stmt->execute([$title_la, $title_en, $title_cn, $image_name]);
                $success_message = "ອັບໂຫຼດຮູບພາບສຳເລັດ!";
                
                header("Location: admin_gallery.php?success=" . urlencode($success_message));
                exit();
            } catch (Exception $e) {
                $error_message = "Database Error: " . $e->getMessage();
            }
        }
    }
}

if (isset($_GET['success'])) {
    $success_message = $_GET['success'];
}

// Fetch all gallery items
// Pagination setup
$limit = 12; // 12 items per page for a nice grid
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

// Calculate total gallery items for pagination
$total_gallery = $pdo->query("SELECT COUNT(*) FROM site_gallery")->fetchColumn() ?: 0;
$total_pages = ceil($total_gallery / $limit);

// Fetch gallery items with pagination
$gallery_stmt = $pdo->prepare("SELECT * FROM site_gallery ORDER BY id DESC LIMIT ? OFFSET ?");
$gallery_stmt->bindValue(1, $limit, PDO::PARAM_INT);
$gallery_stmt->bindValue(2, $offset, PDO::PARAM_INT);
$gallery_stmt->execute();
$gallery_list = $gallery_stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="la">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ຈັດການຮູບພາບ | Admin Panel</title>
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
        .gallery-item-card {
            transition: all 0.3s ease;
        }
        .gallery-item-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 24px rgba(0,0,0,0.12);
        }
        .gallery-img-container {
            position: relative;
            height: 180px;
            overflow: hidden;
            border-top-left-radius: 12px;
            border-top-right-radius: 12px;
        }
        .gallery-img-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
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
            <div class="col-sm-12 d-flex justify-content-between align-items-center">
                <h1 class="m-0 text-dark"><i class="fas fa-images mr-2 text-success"></i> ຈັດການຮູບພາບ (Gallery Management)</h1>
                <button class="btn btn-success btn-round px-4" data-toggle="modal" data-target="#uploadModal">
                    <i class="fas fa-plus mr-1"></i> ອັບໂຫຼດຮູບພາບໃໝ່
                </button>
            </div>
        </div>

        <!-- Gallery Grid -->
        <div class="row mt-3">
            <?php if (empty($gallery_list)): ?>
                <div class="col-12">
                    <div class="card p-5 text-center text-muted">
                        <i class="fas fa-image fa-3x mb-3 text-secondary"></i>
                        <h4>ບໍ່ມີຮູບພາບໃນແກເລີຣີ</h4>
                        <p>ຄົນທີ່ເຂົ້າຊົມເວັບໄຊຈະເຫັນຮູບພາບເລີ່ມຕົ້ນ (Default). ລອງອັບໂຫຼດຮູບພາບທຳອິດຂອງທ່ານເລີຍ!</p>
                    </div>
                </div>
            <?php else: ?>
                <?php foreach ($gallery_list as $item): ?>
                    <div class="col-sm-6 col-md-4 col-lg-3 mb-4">
                        <div class="card gallery-item-card h-100 border-0 shadow-sm">
                            <div class="gallery-img-container">
                                <img src="uploads/<?php echo htmlspecialchars($item['image']); ?>" alt="Gallery Image">
                            </div>
                            <div class="card-body p-3 d-flex flex-column justify-content-between">
                                <div>
                                    <h6 class="font-weight-bold text-dark mb-1"><?php echo htmlspecialchars($item['title_la']); ?></h6>
                                    <?php if (!empty($item['title_en'])): ?>
                                        <small class="text-muted d-block">EN: <?php echo htmlspecialchars($item['title_en']); ?></small>
                                    <?php endif; ?>
                                </div>
                                <div class="mt-3 text-right">
                                    <button class="btn btn-outline-danger btn-sm btn-round px-3" onclick="confirmDelete(<?php echo $item['id']; ?>)">
                                        <i class="fas fa-trash-alt mr-1"></i> ລຶບຮູບ
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        
        <?php if ($total_pages > 1): ?>
        <div class="row justify-content-center mt-3">
            <ul class="pagination pagination-sm m-0">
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

    <!-- Upload Modal -->
    <div class="modal fade" id="uploadModal" tabindex="-1" role="dialog" aria-labelledby="uploadModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content" style="border-radius: 16px;">
                <div class="modal-header">
                    <h5 class="modal-title font-weight-bold text-success" id="uploadModalLabel"><i class="fas fa-cloud-upload-alt mr-1"></i> ອັບໂຫຼດຮູບພາບໃໝ່</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form method="POST" enctype="multipart/form-data">
                    <div class="modal-body">
                        <div class="form-group">
                            <label>ຄຳອະທິບາຍຮູບພາບ (ພາສາລາວ) <span class="text-danger">*</span></label>
                            <input type="text" name="title_la" class="form-control" placeholder="ຕົວຢ່າງ: ພັດທະນາລະບົບ..." required>
                        </div>
                        <div class="form-group">
                            <label>ຄຳອະທິບາຍຮູບພາບ (ພາສາອັງກິດ)</label>
                            <input type="text" name="title_en" class="form-control" placeholder="Example: System Development...">
                        </div>
                        <div class="form-group">
                            <label>ຄຳອະທິບາຍຮູບພາບ (ພາສາຈີນ)</label>
                            <input type="text" name="title_cn" class="form-control" placeholder="例如：软件开发...">
                        </div>
                        <div class="form-group">
                            <label>ເລືອກຮູບພາບ <span class="text-danger">*</span></label>
                            <div class="custom-file">
                                <input type="file" name="gallery_image" class="custom-file-input" id="galleryImage" required accept="image/*">
                                <label class="custom-file-label" for="galleryImage">ເລືອກໄຟລ໌...</label>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary btn-round px-4" data-dismiss="modal">ຍົກເລີກ</button>
                        <button type="submit" name="upload_gallery" class="btn btn-success btn-round px-4">
                            <i class="fas fa-upload mr-1"></i> ເລີ່ມອັບໂຫຼດ
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap & AdminLTE Scripts -->
    <script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="dist/js/adminlte.min.js"></script>

    <!-- Custom File Input Label Helper -->
    <script>
        $(document).ready(function () {
            // Update label name on file selection
            $('.custom-file-input').on('change', function() {
                let fileName = $(this).val().split('\\').pop();
                $(this).next('.custom-file-label').addClass("selected").html(fileName);
            });
        });

        // Delete Alert Confirmation
        function confirmDelete(id) {
            Swal.fire({
                title: 'ທ່ານແນ່ໃຈບໍ່?',
                text: "ຕ້ອງການລຶບຮູບພາບນີ້ອອກຈາກແກເລີຣີຂອງເວັບໄຊ?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'ຕົກລົງ, ລຶບເລີຍ!',
                cancelButtonText: 'ຍົກເລີກ'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'admin_gallery.php?action=delete&id=' + id;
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
