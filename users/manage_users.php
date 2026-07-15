<?php
session_start();
if (!isset($_SESSION['checked']) || $_SESSION['checked'] !== 1 || $_SESSION['status'] !== 'ຜູ້ບໍລິຫານ') {
    header("Location: ../login.php");
    exit();
}
require_once '../config/db.php';

$success_message = '';
$error_message = '';

// Handle Add User
if (isset($_POST['add_user'])) {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $fname = trim($_POST['fname'] ?? '');
    $lname = trim($_POST['lname'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $status = $_POST['status'] ?? 'ພະນັກງານ';
    $address = trim($_POST['address'] ?? '');

    if (empty($username) || empty($password) || empty($fname) || empty($lname)) {
        $error_message = "ກະລຸນາຕື່ມຂໍ້ມູນທີ່ຈຳເປັນໃຫ້ຄົບຖ້ວນ!";
    } else {
        try {
            // Check if username already exists
            $check_stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = ?");
            $check_stmt->execute([$username]);
            if ($check_stmt->fetchColumn() > 0) {
                $error_message = "ຊື່ຜູ້ໃຊ້ນີ້ມີໃນລະບົບແລ້ວ!";
            } else {
                // Profile Image Upload
                $profile_img = 'default.png';
                if (isset($_FILES['profile_img']) && $_FILES['profile_img']['error'] === UPLOAD_ERR_OK) {
                    $file_tmp = $_FILES['profile_img']['tmp_name'];
                    $file_name = $_FILES['profile_img']['name'];
                    $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
                    if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])) {
                        $new_name = 'user_' . time() . '.' . $ext;
                        if (move_uploaded_file($file_tmp, '../assets/img/' . $new_name)) {
                            $profile_img = $new_name;
                        }
                    }
                }

                // Hash password
                $hashed_password = password_hash($password, PASSWORD_BCRYPT);
                // Default permissions
                $default_perms = json_encode(['news', 'gallery']);

                $insert_stmt = $pdo->prepare("INSERT INTO users (username, password, fname, lname, phone, email, status, address, profile_img, permissions) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $insert_stmt->execute([$username, $hashed_password, $fname, $lname, $phone, $email, $status, $address, $profile_img, $default_perms]);
                $success_message = "ເພີ່ມຜູ້ໃຊ້ໃໝ່ສຳເລັດແລ້ວ!";
            }
        } catch (Exception $e) {
            $error_message = "Error: " . $e->getMessage();
        }
    }
}

// Handle Edit User
if (isset($_POST['edit_user'])) {
    $user_id = intval($_POST['user_id'] ?? 0);
    $fname = trim($_POST['fname'] ?? '');
    $lname = trim($_POST['lname'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $status = $_POST['status'] ?? 'ພະນັກງານ';
    $address = trim($_POST['address'] ?? '');
    $new_password = $_POST['new_password'] ?? '';

    if (empty($fname) || empty($lname)) {
        $error_message = "ຊື່ ແລະ ນາມສະກຸນ ບໍ່ສາມາດປະຫວ່າງໄດ້!";
    } else {
        try {
            // Fetch current img
            $curr_stmt = $pdo->prepare("SELECT profile_img FROM users WHERE user_id = ?");
            $curr_stmt->execute([$user_id]);
            $profile_img = $curr_stmt->fetchColumn() ?: 'default.png';

            // New Image Upload
            if (isset($_FILES['profile_img']) && $_FILES['profile_img']['error'] === UPLOAD_ERR_OK) {
                $file_tmp = $_FILES['profile_img']['tmp_name'];
                $file_name = $_FILES['profile_img']['name'];
                $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
                if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])) {
                    $new_name = 'user_' . time() . '.' . $ext;
                    if (move_uploaded_file($file_tmp, '../assets/img/' . $new_name)) {
                        $profile_img = $new_name;
                    }
                }
            }

            if (!empty($new_password)) {
                $hashed_password = password_hash($new_password, PASSWORD_BCRYPT);
                $up_stmt = $pdo->prepare("UPDATE users SET fname = ?, lname = ?, phone = ?, email = ?, status = ?, address = ?, profile_img = ?, password = ? WHERE user_id = ?");
                $up_stmt->execute([$fname, $lname, $phone, $email, $status, $address, $profile_img, $hashed_password, $user_id]);
            } else {
                $up_stmt = $pdo->prepare("UPDATE users SET fname = ?, lname = ?, phone = ?, email = ?, status = ?, address = ?, profile_img = ? WHERE user_id = ?");
                $up_stmt->execute([$fname, $lname, $phone, $email, $status, $address, $profile_img, $user_id]);
            }
            $success_message = "ແກ້ໄຂຂໍ້ມູນຜູ້ໃຊ້ສຳເລັດແລ້ວ!";
        } catch (Exception $e) {
            $error_message = "Error: " . $e->getMessage();
        }
    }
}

// Handle Delete User
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $del_id = intval($_GET['id']);
    // Protect current logged in user from self-deletion
    if ($del_id === intval($_SESSION['user_id'] ?? 0)) {
        $error_message = "ທ່ານບໍ່ສາມາດລຶບບັນຊີຂອງທ່ານເອງໄດ້!";
    } else {
        try {
            $del_stmt = $pdo->prepare("DELETE FROM users WHERE user_id = ?");
            $del_stmt->execute([$del_id]);
            $success_message = "ລຶບຜູ້ໃຊ້ສຳເລັດແລ້ວ!";
        } catch (Exception $e) {
            $error_message = "Error: " . $e->getMessage();
        }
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
    <title>ຈັດການຜູ້ໃຊ້ | WLaoDev Admin</title>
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
            width: 45px;
            height: 45px;
            object-fit: cover;
            border-radius: 50%;
            border: 2px solid #28a745;
        }
        .btn-round {
            border-radius: 30px;
        }
    </style>
</head>
<body>

    <div class="container-fluid">
        <!-- Content Header -->
        <div class="row mb-3">
            <div class="col-sm-6">
                <h1 class="m-0 text-dark"><i class="fas fa-users-cog mr-2 text-success"></i> ຈັດການບັນຊີຜູ້ໃຊ້ (User Management)</h1>
            </div>
            <div class="col-sm-6 text-right">
                <button class="btn btn-success btn-round" data-toggle="modal" data-target="#addUserModal">
                    <i class="fas fa-user-plus mr-1"></i> ເພີ່ມຜູ້ໃຊ້ໃໝ່
                </button>
            </div>
        </div>

        <!-- Users Table -->
        <div class="row">
            <div class="col-12">
                <div class="card card-outline card-success">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-list"></i> ລາຍຊື່ບັນຊີທັງໝົດໃນລະບົບ</h3>
                    </div>
                    <div class="card-body p-0 table-responsive">
                        <table class="table table-hover table-striped m-0">
                            <thead>
                                <tr>
                                    <th style="width: 70px; text-align: center;">ຮູບພາບ</th>
                                    <th>ຊື່ຜູ້ໃຊ້ (Username)</th>
                                    <th>ຊື່ ແລະ ນາມສະກຸນ</th>
                                    <th>ເບີໂທລະສັບ</th>
                                    <th>ອີເມວ</th>
                                    <th>ສະຖານະ</th>
                                    <th style="width: 150px; text-align: center;">ຈັດການ</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($users as $u): 
                                    $u_img = !empty($u['profile_img']) ? '../assets/img/' . $u['profile_img'] : '../assets/img/default.png';
                                    if (!file_exists($u_img)) {
                                        $u_img = '../UserImg/default.png';
                                    }
                                ?>
                                    <tr>
                                        <td class="text-center">
                                            <img src="<?php echo $u_img; ?>" class="user-avatar" alt="Avatar">
                                        </td>
                                        <td><strong><?php echo htmlspecialchars($u['username']); ?></strong></td>
                                        <td><?php echo htmlspecialchars($u['fname'] . ' ' . $u['lname']); ?></td>
                                        <td><?php echo htmlspecialchars($u['phone']); ?></td>
                                        <td><?php echo htmlspecialchars($u['email']); ?></td>
                                        <td>
                                            <?php if ($u['status'] === 'ຜູ້ບໍລິຫານ'): ?>
                                                <span class="badge badge-danger px-3 py-1">ຜູ້ບໍລິຫານ</span>
                                            <?php else: ?>
                                                <span class="badge badge-success px-3 py-1">ພະນັກງານ</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <button class="btn btn-warning btn-sm btn-round mr-1" 
                                                    data-toggle="modal" 
                                                    data-target="#editUserModal"
                                                    data-id="<?php echo $u['user_id']; ?>"
                                                    data-fname="<?php echo htmlspecialchars($u['fname']); ?>"
                                                    data-lname="<?php echo htmlspecialchars($u['lname']); ?>"
                                                    data-phone="<?php echo htmlspecialchars($u['phone']); ?>"
                                                    data-email="<?php echo htmlspecialchars($u['email']); ?>"
                                                    data-status="<?php echo htmlspecialchars($u['status']); ?>"
                                                    data-address="<?php echo htmlspecialchars($u['address']); ?>">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-danger btn-sm btn-round" onclick="confirmDelete(<?php echo $u['user_id']; ?>)">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add User Modal -->
    <div class="modal fade" id="addUserModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <form action="manage_users.php" method="POST" enctype="multipart/form-data">
                <div class="modal-content" style="border-radius: 12px;">
                    <div class="modal-header bg-success text-white" style="border-top-left-radius: 12px; border-top-right-radius: 12px;">
                        <h5 class="modal-title font-weight-bold"><i class="fas fa-user-plus mr-1"></i> ເພີ່ມບັນຊີຜູ້ໃຊ້ໃໝ່</h5>
                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label>ຊື່ຜູ້ໃຊ້ (Username) <span class="text-danger">*</span></label>
                                <input type="text" name="username" class="form-control" placeholder="ໃສ່ຊື່ຜູ້ໃຊ້ສຳລັບ Login" required>
                            </div>
                            <div class="col-md-6 form-group">
                                <label>ລະຫັດຜ່ານ (Password) <span class="text-danger">*</span></label>
                                <input type="password" name="password" class="form-control" placeholder="ໃສ່ລະຫັດຜ່ານ" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label>ຊື່ <span class="text-danger">*</span></label>
                                <input type="text" name="fname" class="form-control" placeholder="ໃສ່ຊື່ແທ້" required>
                            </div>
                            <div class="col-md-6 form-group">
                                <label>ນາມສະກຸນ <span class="text-danger">*</span></label>
                                <input type="text" name="lname" class="form-control" placeholder="ໃສ່ນາມສະກຸນ" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label>ເບີໂທລະສັບ</label>
                                <input type="text" name="phone" class="form-control" placeholder="ໃສ່ເບີໂທ">
                            </div>
                            <div class="col-md-6 form-group">
                                <label>ອີເມວ</label>
                                <input type="email" name="email" class="form-control" placeholder="ໃສ່ອີເມວ">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label>ສະຖານະ/ບົດບາດ <span class="text-danger">*</span></label>
                                <select name="status" class="form-control">
                                    <option value="ພະນັກງານ">ພະນັກງານ (Staff)</option>
                                    <option value="ຜູ້ບໍລິຫານ">ຜູ້ບໍລິຫານ (Admin)</option>
                                </select>
                            </div>
                            <div class="col-md-6 form-group">
                                <label>ຮູບພາບໂປຣຟາຍ</label>
                                <div class="custom-file">
                                    <input type="file" name="profile_img" class="custom-file-input" id="customFile">
                                    <label class="custom-file-label" for="customFile">ເລືອກຮູບພາບ...</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>ທີ່ຢູ່</label>
                            <textarea name="address" class="form-control" rows="3" placeholder="ໃສ່ທີ່ຢູ່ປະຈຸບັນ"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary btn-round px-4" data-dismiss="modal">ຍົກເລີກ</button>
                        <button type="submit" name="add_user" class="btn btn-success btn-round px-4">ບັນທຶກ</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit User Modal -->
    <div class="modal fade" id="editUserModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <form action="manage_users.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="user_id" id="edit_user_id">
                <div class="modal-content" style="border-radius: 12px;">
                    <div class="modal-header bg-warning text-dark" style="border-top-left-radius: 12px; border-top-right-radius: 12px;">
                        <h5 class="modal-title font-weight-bold"><i class="fas fa-user-edit mr-1"></i> ແກ້ໄຂຂໍ້ມູນບັນຊີຜູ້ໃຊ້</h5>
                        <button type="button" class="close text-dark" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label>ຊື່ <span class="text-danger">*</span></label>
                                <input type="text" name="fname" id="edit_fname" class="form-control" required>
                            </div>
                            <div class="col-md-6 form-group">
                                <label>ນາມສະກຸນ <span class="text-danger">*</span></label>
                                <input type="text" name="lname" id="edit_lname" class="form-control" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label>ເບີໂທລະສັບ</label>
                                <input type="text" name="phone" id="edit_phone" class="form-control">
                            </div>
                            <div class="col-md-6 form-group">
                                <label>ອີເມວ</label>
                                <input type="email" name="email" id="edit_email" class="form-control">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label>ສະຖານະ/ບົດບາດ <span class="text-danger">*</span></label>
                                <select name="status" id="edit_status" class="form-control">
                                    <option value="ພະນັກງານ">ພະນັກງານ (Staff)</option>
                                    <option value="ຜູ້ບໍລິຫານ">ຜູ້ບໍລິຫານ (Admin)</option>
                                </select>
                            </div>
                            <div class="col-md-6 form-group">
                                <label>ປ່ຽນຮູບພາບໂປຣຟາຍ</label>
                                <div class="custom-file">
                                    <input type="file" name="profile_img" class="custom-file-input" id="customFile2">
                                    <label class="custom-file-label" for="customFile2">ເລືອກຮູບໃໝ່...</label>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 form-group">
                                <label>ລະຫັດຜ່ານໃໝ່ (ປ່ອຍວ່າງຫາກບໍ່ຕ້ອງການປ່ຽນ)</label>
                                <input type="password" name="new_password" class="form-control" placeholder="ໃສ່ລະຫັດຜ່ານໃໝ່ຫາກຕ້ອງການປ່ຽນ">
                            </div>
                        </div>
                        <div class="form-group">
                            <label>ທີ່ຢູ່</label>
                            <textarea name="address" id="edit_address" class="form-control" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary btn-round px-4" data-dismiss="modal">ຍົກເລີກ</button>
                        <button type="submit" name="edit_user" class="btn btn-warning btn-round px-4 text-dark">ບັນທຶກການແກ້ໄຂ</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- BS Custom File Input -->
    <script src="../plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="../dist/js/adminlte.min.js"></script>

    <script>
        // Filename label logic
        $(".custom-file-input").on("change", function() {
            var fileName = $(this).val().split("\\").pop();
            $(this).siblings(".custom-file-label").addClass("selected").html(fileName);
        });

        // Edit Modal Data Fill
        $('#editUserModal').on('show.bs.modal', function (event) {
            var button = $(event.relatedTarget);
            var id = button.data('id');
            var fname = button.data('fname');
            var lname = button.data('lname');
            var phone = button.data('phone');
            var email = button.data('email');
            var status = button.data('status');
            var address = button.data('address');

            var modal = $(this);
            modal.find('#edit_user_id').val(id);
            modal.find('#edit_fname').val(fname);
            modal.find('#edit_lname').val(lname);
            modal.find('#edit_phone').val(phone);
            modal.find('#edit_email').val(email);
            modal.find('#edit_status').val(status);
            modal.find('#edit_address').val(address);
        });

        // Delete Alert Confirmation
        function confirmDelete(id) {
            Swal.fire({
                title: 'ທ່ານແນ່ໃຈບໍ່?',
                text: "ຕ້ອງການລຶບບັນຊີຜູ້ໃຊ້ນີ້ແທ້ຫຼືບໍ່?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'ຕົກລົງ, ລຶບເລີຍ!',
                cancelButtonText: 'ຍົກເລີກ'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'manage_users.php?action=delete&id=' + id;
                }
            });
        }
    </script>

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
