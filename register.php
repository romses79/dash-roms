<?php 
include 'template/header.php'; 
?>

<div class="login-wrapper w-100 d-flex align-items-center justify-content-center">
    <div class="card login-card register-card p-4">
        <div class="card-body">
            
            <div class="relative z-10 flex justify-center mb-2 text-center">
                <div class="w-10 h-10 md:w-24 md:h-24 flex items-center justify-center mx-auto">
                    <img src="img/favicon.ico" alt="Logo romsdash" style="max-height: 40px;">
                </div>
            </div>
            
            <h4 class="mb-4 text-center fw-bold">Register</h4>

            <form action="proses_register.php" method="POST">
                
                <div class="mb-3 text-start">
                    <label class="form-label fw-bold small">Email</label>
                    <input type="email" class="form-control custom-input" name="email" placeholder="bendahara@gmail.com" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3 text-start">
                        <label class="form-label fw-bold small">Firstname</label>
                        <input type="text" class="form-control custom-input" name="firstname" required>
                    </div>
                    <div class="col-md-6 mb-3 text-start">
                        <label class="form-label fw-bold small">Lastname</label>
                        <input type="text" class="form-control custom-input" name="lastname" required>
                    </div>
                </div>

                <div class="form-divider"></div>

                <div class="row">
                    <div class="col-md-6 text-start">
                        <div class="mb-3">
                            <label class="form-label fw-bold small">New Password</label>
                            <input type="password" class="form-control custom-input" name="password" placeholder="••••••••" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Confirm Password</label>
                            <input type="password" class="form-control custom-input" name="confirm_password" required>
                        </div>
                    </div>
                    
                    <div class="col-md-6 text-start d-flex flex-column justify-content-start pt-1">
                        <label class="form-label fw-bold small mb-1">Password requirements</label>
                        <p class="small text-dim mb-2">To create a new password, you have to meet all of the following requirements:</p>
                        <ul class="small text-dim ps-3 mb-0" style="line-height: 1.6;">
                            <li>Minimum 8 character</li>
                            <li>At least one special character</li>
                            <li>At least one number</li>
                            <li>Can't be the same as a previous password</li>
                        </ul>
                    </div>
                </div>

                <button type="submit" class="btn w-100 fw-bold mt-4 mb-3 login-btn-primary py-2">
                    Sign up
                </button>

                <p class="small text-center text-dim mb-0">
                    Sudah punya akun? <a href="login.php" class="register-link text-decoration-none">Login di sini</a>
                </p>

            </form>

            <p class="small text-center text-dim mb-0 mt-4">© 2026 ROMS-DASH. All rights reserved.</p>
        </div>
    </div>
</div>

<?php 
include 'template/footer.php'; 
?>