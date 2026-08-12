<?php include 'logic.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/style.css?v=21">
</head>
<body class="login-body">

<div class="login-card">
    <h2 class="login-title">Login</h2>
    
    <?php if(!empty($error_msg) || isset($_GET['error'])): ?>
        <div style="background:#ffebee; color:#c62828; padding:10px; border-radius:10px; font-size:13px; margin-bottom:15px; text-align:left;">
            <i class="fas fa-exclamation-circle"></i> 
            <?php echo !empty($error_msg) ? $error_msg : "Invalid OTP or Request."; ?>
        </div>
    <?php endif; ?>
    
    <?php if(isset($_GET['success']) && $_GET['success'] == 'password_reset'): ?>
        <div style="background:#e8f5e9; color:#2e7d32; padding:10px; border-radius:10px; font-size:13px; margin-bottom:15px; text-align:left;">
            <i class="fas fa-check-circle"></i> Password Reset Successfully! Please Login.
        </div>
    <?php endif; ?>

    <div class="role-toggle-container">
        <button type="button" class="role-btn active" id="btn-admin" onclick="setRole('admin')">Admin</button>
        <button type="button" class="role-btn" id="btn-student" onclick="setRole('student')">Student</button>
    </div>

    <form method="POST">
        <input type="hidden" name="role" id="roleInput" value="admin">
        
        <div class="input-group-custom">
            <i class="fas fa-user"></i> <input type="email" name="email" placeholder="Username / Email" required>
        </div>
        <div class="input-group-custom">
            <i class="fas fa-lock"></i> <input type="password" name="password" placeholder="Password" required>
        </div>
        
        <div class="text-end mb-3">
            <a href="#" data-bs-toggle="modal" data-bs-target="#forgotPasswordModal" class="text-decoration-none" style="font-size: 13px; color: #666;">Forgot Password?</a>
        </div>

        <button type="submit" name="login" class="btn-login">LOG IN</button>
    </form>
</div>

<div class="modal fade" id="forgotPasswordModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold text-primary">Reset Password</h5>
                <a href="index.php" class="btn-close"></a>
            </div>
            <div class="modal-body pb-4">
                
                <?php 
                $step = isset($_GET['reset_step']) ? $_GET['reset_step'] : 1;
                $email_val = isset($_GET['email']) ? $_GET['email'] : '';
                $role_val = isset($_GET['role']) ? $_GET['role'] : '';
                $otp_val = isset($_GET['otp']) ? $_GET['otp'] : '';
                ?>

                <?php if($step == 1): ?>
                <form method="POST">
                    <p class="text-muted small mb-3">Enter your registered email address to receive an OTP.</p>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Select Role</label>
                        <select name="reset_role" class="form-select form-control-custom">
                            <option value="student">Student</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Email Address</label>
                        <input type="email" name="reset_email" class="form-control form-control-custom" required>
                    </div>
                    <button type="submit" name="send_otp" class="btn btn-gradient w-100">Send OTP</button>
                </form>
                <?php endif; ?>

                <?php if($step == 2): ?>
                <form method="POST">
                    <div class="alert alert-success small">
                        <i class="fas fa-envelope-open-text me-1"></i> 
                        Use this One-Time Password to verify your identity:<br>
                        <span class="d-block text-center mt-2" style="font-size: 20px; font-weight: bold; letter-spacing: 2px; color: #198754;">
                            <?php echo isset($_GET['test_otp']) ? $_GET['test_otp'] : 'Error'; ?>
                        </span>
                    </div>
                    
                    <input type="hidden" name="verify_email" value="<?php echo $email_val; ?>">
                    <input type="hidden" name="verify_role" value="<?php echo $role_val; ?>">
                    
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Enter 6-Digit OTP</label>
                        <input type="text" name="otp_code" class="form-control form-control-custom text-center fw-bold letter-spacing-2" maxlength="6" placeholder="Enter code above" required>
                    </div>
                    <button type="submit" name="verify_otp" class="btn btn-success w-100">Verify & Continue</button>
                </form>
                <?php endif; ?>

                <?php if($step == 3): ?>
                <form method="POST">
                    <p class="text-muted small mb-3">Identity Verified! Please set your new password.</p>
                    <input type="hidden" name="final_email" value="<?php echo $email_val; ?>">
                    <input type="hidden" name="final_role" value="<?php echo $role_val; ?>">
                    <input type="hidden" name="final_otp" value="<?php echo $otp_val; ?>">

                    <div class="mb-3">
                        <label class="form-label small fw-bold">New Password</label>
                        <input type="text" name="new_password" class="form-control form-control-custom" required>
                    </div>
                    <button type="submit" name="reset_password_final" class="btn btn-primary w-100">Reset Password</button>
                </form>
                <?php endif; ?>

            </div>
        </div>
    </div>
</div>

<script src="assets/login.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<?php if(isset($_GET['reset_step'])): ?>
<script>
    var myModal = new bootstrap.Modal(document.getElementById('forgotPasswordModal'));
    myModal.show();
</script>
<?php endif; ?>

</body>
</html>