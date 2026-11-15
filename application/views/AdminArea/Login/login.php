<body>
    <div class="card login-card">
        <div class="card-body">

            <div class="text-center">
                <div class="login-logo" style="--logo-url:url('<?= base_url("assets/images/". $identitas->logo_masjid) ?>'); width:100%;"></div>
            </div>

            <form action="<?= base_url('AdminArea/login_process'); ?>" method="POST">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" class="form-control" name="username" required>
                    <small class="text-danger"><?= form_error('username'); ?></small>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" class="form-control" name="password" required>
                    <small class="text-danger"><?= form_error('password'); ?></small>
                </div>

                <button type="submit" class="btn btn-login w-100">Login</button>
            </form>

        </div>
    </div>
