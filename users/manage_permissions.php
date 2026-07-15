<?php
session_start();
if (!isset($_SESSION['checked']) || $_SESSION['checked'] !== 1 || $_SESSION['status'] !== 'ຜູ້ບໍລິຫານ') {
    header("Location: ../login.php");
    exit();
}
require_once '../config/db.php';

$success_message = '';
$error_message = '';

// Handle Permissions Update
if (isset($_POST['save_permissions'])) {
    try {
        $pdo->beginTransaction();
        
        // Fetch all users to update their permissions
        $all_users = $pdo->query("SELECT user_id, status FROM users")->fetchAll(PDO::FETCH_ASSOC);
        
        foreach ($all_users as $u) {
            $uid = $u['user_id'];
            
            // Admins always have all permissions, but we can set them anyway
            $user_perms = [];
            if (isset($_POST['perms'][$uid]) && is_array($_POST['perms'][$uid])) {
                $user_perms = $_POST['perms'][$uid];
            }
            
            $json_perms = json_encode($user_perms);
            
            $up_stmt = $pdo->prepare("UPDATE users SET permissions = ? WHERE user_id = ?");
            $up_stmt->execute([$json_perms, $uid]);
        }
        
        $pdo->commit();
        $success_message = "ອັບເດດສິດການໃຊ້ງານສຳເລັດແລ້ວ!";
    } catch (Exception $e) {
        $pdo->rollBack();
        $error_message = "Error: " . $e->getMessage();
    }
}

// Fetch all users
$users = $pdo->query("SELECT * FROM users ORDER BY user_id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="la">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ກຳນົດສິດການໃຊ້ງານ | WLaoDev Admin</title>
    <!-- AdminLTE & FontAwesome -->
    <link rel="stylesheet" href="../dist/css/adminlte.min.css">
    <link rel="stylesheet" href="../plugins/fontawesome-free/css/all.min.css">
    <!-- Noto Sans Lao -->
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Lao:wght@400;500;700&display=swap" rel="stylesheet">
    <script src="../plugins/jquery/jquery.min.js"></script>
    <script src="../sweetalert/dist/sweetalert2.all.min.js"></script>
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
        .user-avatar {
            width: 35px;
            height: 35px;
            object-fit: cover;
            border-radius: 50%;
        }
        .btn-round {
            border-radius: 30px;
        }
        .custom-control-label {
            cursor: pointer;
        }
    </style>
</head>
<body>

    <div class="container-fluid">
        <!-- Content Header -->
        <div class="row mb-3">
            <div class="col-sm-12">
                <h1 class="m-0 text-dark"><i class="fas fa-user-shield mr-2 text-success"></i> ກຳນົດສິດການໃຊ້ງານ (Permission Matrix)</h1>
                <p class="text-muted mt-1">ກຳນົດສິດການເຂົ້າເຖິງເມນູ ແລະ ການແກ້ໄຂຂໍ້ມູນຕ່າງໆ ໃຫ້ແກ່ບັນຊີພະນັກງານແຕ່ລະຄົນ.</p>
            </div>
        </div>

        <!-- Permissions Table Form -->
        <form action="manage_permissions.php" method="POST">
            <div class="row">
                <div class="col-12">
                    <div class="card card-outline card-success">
                        <div class="card-header d-flex align-items-center justify-content-between">
                            <h3 class="card-title m-0"><i class="fas fa-matrix"></i> ຕາຕະລາງສິດທິຜູ້ໃຊ້</h3>
                            <div class="card-tools ml-auto">
                                <button type="submit" name="save_permissions" class="btn btn-success btn-round px-4">
                                    <i class="fas fa-save mr-1"></i> ບັນທຶກສິດທິທັງໝົດ
                                </button>
                            </div>
                        </div>
                        <div class="card-body p-0 table-responsive">
                            <table class="table table-hover table-striped m-0">
                                <thead>
                                    <tr>
                                        <th style="width: 60px; text-align: center;">ຮູບພາບ</th>
                                        <th>ຊື່ຜູ້ໃຊ້</th>
                                        <th>ຊື່ ແລະ ນາມສະກຸນ</th>
                                        <th>ບົດບາດ</th>
                                        <th style="text-align: center; width: 180px;">ຈັດການຂ່າວສານ (`news`)</th>
                                        <th style="text-align: center; width: 180px;">ຈັດການຮູບພາບ (`gallery`)</th>
                                        <th style="text-align: center; width: 180px;">ຂໍ້ຄວາມຕິດຕໍ່ (`messages`)</th>
                                        <th style="text-align: center; width: 180px;">ປະຫວັດຜູ້ເຂົ້າຊົມ (`visitors`)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($users as $u): 
                                        $u_perms = json_decode($u['permissions'] ?? '[]', true);
                                        if (!is_array($u_perms)) {
                                            $u_perms = [];
                                        }
                                        $u_img = !empty($u['profile_img']) ? '../assets/img/' . $u['profile_img'] : '../assets/img/default.png';
                                        if (!file_exists($u_img)) {
                                            $u_img = '../UserImg/default.png';
                                        }
                                        $is_u_admin = ($u['status'] === 'ຜູ້ບໍລິຫານ');
                                    ?>
                                        <tr>
                                            <td class="text-center">
                                                <img src="<?php echo $u_img; ?>" class="user-avatar" alt="Avatar">
                                            </td>
                                            <td><strong><?php echo htmlspecialchars($u['username']); ?></strong></td>
                                            <td><?php echo htmlspecialchars($u['fname'] . ' ' . $u['lname']); ?></td>
                                            <td>
                                                <?php if ($is_u_admin): ?>
                                                    <span class="badge badge-danger">ຜູ້ບໍລິຫານ</span>
                                                <?php else: ?>
                                                    <span class="badge badge-success">ພະນັກງານ</span>
                                                <?php endif; ?>
                                            </td>
                                            
                                            <!-- Permission Checkboxes -->
                                            <td class="text-center">
                                                <div class="custom-control custom-checkbox">
                                                    <input class="custom-control-input" type="checkbox" 
                                                           id="chk_news_<?php echo $u['user_id']; ?>" 
                                                           name="perms[<?php echo $u['user_id']; ?>][]" 
                                                           value="news" 
                                                           <?php echo ($is_u_admin || in_array('news', $u_perms)) ? 'checked' : ''; ?>
                                                           <?php echo $is_u_admin ? 'disabled' : ''; ?>>
                                                    <label for="chk_news_<?php echo $u['user_id']; ?>" class="custom-control-label"></label>
                                                </div>
                                            </td>
                                            
                                            <td class="text-center">
                                                <div class="custom-control custom-checkbox">
                                                    <input class="custom-control-input" type="checkbox" 
                                                           id="chk_gallery_<?php echo $u['user_id']; ?>" 
                                                           name="perms[<?php echo $u['user_id']; ?>][]" 
                                                           value="gallery" 
                                                           <?php echo ($is_u_admin || in_array('gallery', $u_perms)) ? 'checked' : ''; ?>
                                                           <?php echo $is_u_admin ? 'disabled' : ''; ?>>
                                                    <label for="chk_gallery_<?php echo $u['user_id']; ?>" class="custom-control-label"></label>
                                                </div>
                                            </td>

                                            <td class="text-center">
                                                <div class="custom-control custom-checkbox">
                                                    <input class="custom-control-input" type="checkbox" 
                                                           id="chk_messages_<?php echo $u['user_id']; ?>" 
                                                           name="perms[<?php echo $u['user_id']; ?>][]" 
                                                           value="messages" 
                                                           <?php echo ($is_u_admin || in_array('messages', $u_perms)) ? 'checked' : ''; ?>
                                                           <?php echo $is_u_admin ? 'disabled' : ''; ?>>
                                                    <label for="chk_messages_<?php echo $u['user_id']; ?>" class="custom-control-label"></label>
                                                </div>
                                            </td>

                                            <td class="text-center">
                                                <div class="custom-control custom-checkbox">
                                                    <input class="custom-control-input" type="checkbox" 
                                                           id="chk_visitors_<?php echo $u['user_id']; ?>" 
                                                           name="perms[<?php echo $u['user_id']; ?>][]" 
                                                           value="visitors" 
                                                           <?php echo ($is_u_admin || in_array('visitors', $u_perms)) ? 'checked' : ''; ?>
                                                           <?php echo $is_u_admin ? 'disabled' : ''; ?>>
                                                    <label for="chk_visitors_<?php echo $u['user_id']; ?>" class="custom-control-label"></label>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- BS Custom File Input -->
    <script src="../plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="../dist/js/adminlte.min.js"></script>

    <!-- SweetAlert notifications -->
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
