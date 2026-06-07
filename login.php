<?php 
include 'template/header.php'; 
?>

<div class="login-wrapper w-100 d-flex align-items-center justify-content-center">
    <div class="card login-card p-4">
        <div class="card-body text-center">
            
           
    <div class="relative z-10 flex justify-center mb-2">
        <div class="w-10 h-10 md:w-24 md:h-24  flex items-center justify-center">
            <img src="img/favicon.ico" alt="Logo romsdash">
        </div>
    </div>
            <p class="login-subtitle mb-4">Dashboard Admin</p>

            <form action="proses_login.php" method="POST">
                <div class="mb-3 text-start">
                    <label class="form-label fw-bold small">Username</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                        <input type="text" class="form-control custom-input" name="username" placeholder="Masukkan Username" required>
                    </div>
                </div>

                <div class="mb-3 text-start">
                    <label class="form-label fw-bold small">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                        <input type="password" class="form-control custom-input" name="password" placeholder="Masukkan Password" required>
                    </div>
                </div>

                <button type="submit" class="btn w-100 fw-bold mb-3 login-btn-primary">
                    Login <i class="fas fa-sign-in-alt ms-1"></i>
                </button>

                <div class="divider small fw-bold">OR</div>

                <button type="button" class="btn btn-google w-100 mb-4 shadow-sm">
                    <img src="img/google-color.svg" alt="Google" class="google-icon">
                    Login with Google Account
                </button>

                <p class="small mb-4 text-dim">
                    Belum punya akun? <a href="register.php" class="register-link text-decoration-none">Daftar di sini</a>
                </p>

            </form>

            <p class="small text-dim mb-0">© 2026 ROMS-DASH. All rights reserved.</p>
        </div>
    </div>
</div>

<?php 
include 'template/footer.php'; 
?>