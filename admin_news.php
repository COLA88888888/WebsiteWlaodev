<?php
session_start();
if (!isset($_SESSION['checked']) || $_SESSION['checked'] !== 1) {
    header("Location: login.php");
    exit();
}
$perms = json_decode($_SESSION['permissions'] ?? '[]', true);
$is_admin = ($_SESSION['status'] === 'ຜູ້ບໍລິຫານ');
if (!$is_admin && !in_array('news', $perms)) {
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
        $stmt = $pdo->prepare("SELECT image FROM site_news WHERE id = ?");
        $stmt->execute([$id]);
        $news = $stmt->fetch();
        if ($news) {
            $file_path = 'uploads/' . $news['image'];
            if (file_exists($file_path)) {
                unlink($file_path);
            }
            $del_stmt = $pdo->prepare("DELETE FROM site_news WHERE id = ?");
            $del_stmt->execute([$id]);
            $success_message = "ລຶບຂ່າວສານສຳເລັດແລ້ວ!";
        }
    } catch (Exception $e) {
        $error_message = "Error deleting: " . $e->getMessage();
    }
}

// Handle Add/Edit Action
$edit_news = null;
if (isset($_GET['action']) && $_GET['action'] === 'edit' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $pdo->prepare("SELECT * FROM site_news WHERE id = ?");
    $stmt->execute([$id]);
    $edit_news = $stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_news'])) {
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $title_la = trim($_POST['title_la'] ?? '');
    $title_en = trim($_POST['title_en'] ?? '');
    $title_cn = trim($_POST['title_cn'] ?? '');
    $content_la = trim($_POST['content_la'] ?? '');
    $content_en = trim($_POST['content_en'] ?? '');
    $content_cn = trim($_POST['content_cn'] ?? '');
    
    if (empty($title_la) || empty($content_la)) {
        $error_message = "ກະລຸນາປ້ອນຫົວຂໍ້ ແລະ ເນື້ອຫາຂ່າວສານພາສາລາວ!";
    } else {
        $image_name = '';
        $upload_ok = true;
        
        // Handle file upload
        if (isset($_FILES['news_image']) && $_FILES['news_image']['error'] === UPLOAD_ERR_OK) {
            $file_tmp = $_FILES['news_image']['tmp_name'];
            $file_orig_name = $_FILES['news_image']['name'];
            $file_ext = strtolower(pathinfo($file_orig_name, PATHINFO_EXTENSION));
            $allowed_exts = ['jpg', 'jpeg', 'png', 'gif'];
            
            if (!in_array($file_ext, $allowed_exts)) {
                $error_message = "ອະນຸຍາດສະເພາະໄຟລ໌ຮູບພາບ JPG, JPEG, PNG, GIF ເທົ່ານັ້ນ!";
                $upload_ok = false;
            } else {
                $image_name = 'news_' . time() . '_' . rand(1000, 9999) . '.' . $file_ext;
                if (!move_uploaded_file($file_tmp, 'uploads/' . $image_name)) {
                    $error_message = "ບໍ່ສາມາດອັບໂຫຼດຮູບພາບໄດ້!";
                    $upload_ok = false;
                } else {
                    // Delete old image if editing
                    if ($id > 0) {
                        $stmt = $pdo->prepare("SELECT image FROM site_news WHERE id = ?");
                        $stmt->execute([$id]);
                        $old = $stmt->fetch();
                        if ($old && file_exists('uploads/' . $old['image'])) {
                            unlink('uploads/' . $old['image']);
                        }
                    }
                }
            }
        } elseif ($id === 0) {
            $error_message = "ກະລຸນາເລືອກຮູບພາບຂ່າວສານ!";
            $upload_ok = false;
        }
        
        if ($upload_ok) {
            try {
                if ($id > 0) {
                    // Update
                    if (!empty($image_name)) {
                        $up_stmt = $pdo->prepare("UPDATE site_news SET title_la = ?, title_en = ?, title_cn = ?, content_la = ?, content_en = ?, content_cn = ?, image = ? WHERE id = ?");
                        $up_stmt->execute([$title_la, $title_en, $title_cn, $content_la, $content_en, $content_cn, $image_name, $id]);
                    } else {
                        $up_stmt = $pdo->prepare("UPDATE site_news SET title_la = ?, title_en = ?, title_cn = ?, content_la = ?, content_en = ?, content_cn = ? WHERE id = ?");
                        $up_stmt->execute([$title_la, $title_en, $title_cn, $content_la, $content_en, $content_cn, $id]);
                    }
                    $success_message = "ແກ້ໄຂຂ່າວສານສຳເລັດ!";
                } else {
                    // Insert
                    $ins_stmt = $pdo->prepare("INSERT INTO site_news (title_la, title_en, title_cn, content_la, content_en, content_cn, image) VALUES (?, ?, ?, ?, ?, ?, ?)");
                    $ins_stmt->execute([$title_la, $title_en, $title_cn, $content_la, $content_en, $content_cn, $image_name]);
                    $success_message = "ເພີ່ມຂ່າວສານສຳເລັດ!";
                }
                // Redirect to avoid form resubmission
                header("Location: admin_news.php?success=" . urlencode($success_message));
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

// Fetch all news
// Pagination setup
$limit = 10;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

// Calculate total news items for pagination
$total_news = $pdo->query("SELECT COUNT(*) FROM site_news")->fetchColumn() ?: 0;
$total_pages = ceil($total_news / $limit);

// Fetch news items with pagination
$news_stmt = $pdo->prepare("SELECT * FROM site_news ORDER BY id DESC LIMIT ? OFFSET ?");
$news_stmt->bindValue(1, $limit, PDO::PARAM_INT);
$news_stmt->bindValue(2, $offset, PDO::PARAM_INT);
$news_stmt->execute();
$news_list = $news_stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="la">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ຈັດການຂ່າວສານ & ຜົນງານ | Admin Panel</title>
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
                <h1 class="m-0 text-dark"><i class="fas fa-newspaper mr-2 text-success"></i> ຈັດການຂ່າວສານ & ຜົນງານ (News & Portfolio)</h1>
            </div>
        </div>

        <div class="row">
            <!-- Left Side: News List -->
            <div class="col-lg-7">
                <div class="card card-outline card-success">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-list"></i> ລາຍການຂ່າວສານ & ຜົນງານທັງໝົດ</h3>
                    </div>
                    <div class="card-body p-0 table-responsive" style="max-height: 550px; overflow-y: auto;">
                        <table class="table table-hover table-striped m-0">
                            <thead>
                                <tr>
                                    <th style="width: 80px;">ຮູບພາບ</th>
                                    <th>ຫົວຂໍ້ຂ່າວ (ພາສາລາວ)</th>
                                    <th>ວັນທີສ້າງ</th>
                                    <th style="width: 120px; text-align: center;">ຈັດການ</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($news_list)): ?>
                                    <tr>
                                        <td colspan="4" class="text-center text-muted p-4">ບໍ່ມີຂໍ້ມູນຂ່າວສານໃນຖານຂໍ້ມູນ</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($news_list as $news): ?>
                                        <tr>
                                            <td>
                                                <img src="uploads/<?php echo htmlspecialchars($news['image']); ?>" alt="News Image" class="img-thumbnail" style="width: 60px; height: 60px; object-fit: cover;">
                                            </td>
                                            <td>
                                                <strong><?php echo htmlspecialchars($news['title_la']); ?></strong>
                                                <?php if (!empty($news['title_en'])): ?>
                                                    <br><small class="text-muted">EN: <?php echo htmlspecialchars($news['title_en']); ?></small>
                                                <?php endif; ?>
                                            </td>
                                            <td><?php echo date('d/m/Y H:i', strtotime($news['created_at'])); ?></td>
                                            <td class="text-center">
                                                <a href="admin_news.php?action=edit&id=<?php echo $news['id']; ?>" class="btn btn-warning btn-sm btn-round mr-1" title="ແກ້ໄຂ">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <button class="btn btn-danger btn-sm btn-round" onclick="confirmDelete(<?php echo $news['id']; ?>)" title="ລຶບ">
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

            <!-- Right Side: Add/Edit Form -->
            <div class="col-lg-5">
                <div class="card card-success card-outline">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas <?php echo $edit_news ? 'fa-edit' : 'fa-plus'; ?>"></i> 
                            <?php echo $edit_news ? 'ແກ້ໄຂຂໍ້ມູນ' : 'ເພີ່ມຂໍ້ມູນໃໝ່'; ?>
                        </h3>
                        <?php if ($edit_news): ?>
                            <div class="card-tools">
                                <a href="admin_news.php" class="btn btn-tool text-danger"><i class="fas fa-times-circle"></i> ຍົກເລີກ</a>
                            </div>
                        <?php endif; ?>
                    </div>
                    <form method="POST" enctype="multipart/form-data">
                        <div class="card-body">
                            <input type="hidden" name="id" value="<?php echo $edit_news ? $edit_news['id'] : 0; ?>">
                            
                            <!-- Language Tabs -->
                            <div class="card card-primary card-outline card-outline-tabs">
                                <div class="card-header p-0 border-bottom-0">
                                    <ul class="nav nav-tabs" id="custom-tabs-four-tab" role="tablist">
                                        <li class="nav-item">
                                            <a class="nav-link active" id="tab-lao" data-toggle="pill" href="#content-lao" role="tab">Lao</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" id="tab-eng" data-toggle="pill" href="#content-eng" role="tab">English</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" id="tab-chi" data-toggle="pill" href="#content-chi" role="tab">Chinese</a>
                                        </li>
                                    </ul>
                                </div>
                                <div class="card-body">
                                    <div class="tab-content">
                                        <!-- Lao Panel (Required) -->
                                        <div class="tab-pane fade show active" id="content-lao" role="tabpanel">
                                            <div class="form-group">
                                                <label>ຫົວຂໍ້ຂ່າວ (ພາສາລາວ) <span class="text-danger">*</span></label>
                                                <input type="text" name="title_la" class="form-control" placeholder="ປ້ອນຫົວຂໍ້ຂ່າວ..." value="<?php echo $edit_news ? htmlspecialchars($edit_news['title_la']) : ''; ?>" required>
                                            </div>
                                            <div class="form-group">
                                                <label>ເນື້ອຫາຂ່າວສານ (ພາສາລາວ) <span class="text-danger">*</span></label>
                                                <textarea name="content_la" class="form-control" rows="4" placeholder="ປ້ອນລາຍລະອຽດຂ່າວສານ..." required><?php echo $edit_news ? htmlspecialchars($edit_news['content_la']) : ''; ?></textarea>
                                            </div>
                                        </div>
                                        <!-- English Panel -->
                                        <div class="tab-pane fade" id="content-eng" role="tabpanel">
                                            <div class="form-group">
                                                <label>News Title (English)</label>
                                                <input type="text" name="title_en" class="form-control" placeholder="Enter English Title..." value="<?php echo $edit_news ? htmlspecialchars($edit_news['title_en'] ?? '') : ''; ?>">
                                            </div>
                                            <div class="form-group">
                                                <label>News Content (English)</label>
                                                <textarea name="content_en" class="form-control" rows="4" placeholder="Enter English Content..."><?php echo $edit_news ? htmlspecialchars($edit_news['content_en'] ?? '') : ''; ?></textarea>
                                            </div>
                                        </div>
                                        <!-- Chinese Panel -->
                                        <div class="tab-pane fade" id="content-chi" role="tabpanel">
                                            <div class="form-group">
                                                <label>新闻标题 (Chinese)</label>
                                                <input type="text" name="title_cn" class="form-control" placeholder="输入中文标题..." value="<?php echo $edit_news ? htmlspecialchars($edit_news['title_cn'] ?? '') : ''; ?>">
                                            </div>
                                            <div class="form-group">
                                                <label>新闻内容 (Chinese)</label>
                                                <textarea name="content_cn" class="form-control" rows="4" placeholder="输入中文内容..."><?php echo $edit_news ? htmlspecialchars($edit_news['content_cn'] ?? '') : ''; ?></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Image Upload -->
                            <div class="form-group">
                                <label>ຮູບພາບຂ່າວສານ <span class="text-danger"><?php echo $edit_news ? '' : '*'; ?></span></label>
                                <?php if ($edit_news && !empty($edit_news['image'])): ?>
                                    <div class="mb-2">
                                        <img src="uploads/<?php echo htmlspecialchars($edit_news['image']); ?>" alt="Current Image" style="max-width: 150px; border-radius: 8px;">
                                        <br><small class="text-muted">ຮູບພາບປັດຈຸບັນ (ປ່ອຍຫວ່າງຫາກບໍ່ຕ້ອງການປ່ຽນ)</small>
                                    </div>
                                <?php endif; ?>
                                <div class="custom-file">
                                    <input type="file" name="news_image" class="custom-file-input" id="newsImage" <?php echo $edit_news ? '' : 'required'; ?> accept="image/*">
                                    <label class="custom-file-label" for="newsImage">ເລືອກໄຟລ໌ຮູບພາບ...</label>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer">
                            <button type="submit" name="save_news" class="btn btn-success btn-round px-4">
                                <i class="fas fa-save mr-1"></i> ບັນທຶກຂ່າວສານ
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
                text: "ຕ້ອງການລຶບຂ່າວສານນີ້ອອກຈາກເວັບໄຊແທ້ຫຼືບໍ່?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'ຕົກລົງ, ລຶບເລີຍ!',
                cancelButtonText: 'ຍົກເລີກ'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'admin_news.php?action=delete&id=' + id;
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
