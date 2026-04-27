<?php
require_once ROOT_PATH . '/models/User.php';
require_once ROOT_PATH . '/models/Tenant.php';

class AuthController {

    public function loginPage(): void {
        if (Auth::check()) {
            Auth::redirectToDashboard();
        }
        $flash = getFlash();
        require ROOT_PATH . '/views/auth/login.php';
    }

    public function login(): void {
        if (Auth::check()) Auth::redirectToDashboard();

        verifyCsrf();
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (!$email || !$password) {
            flash('error', 'Email dan password wajib diisi.');
            Response::redirect('/auth/login');
        }

        $user = User::findByEmail($email);

        if (!$user || !password_verify($password, $user['password_hash'])) {
            flash('error', 'Email atau password salah.');
            Response::redirect('/auth/login');
        }

        if ($user['status'] === STATUS_SUSPENDED) {
            flash('error', 'Akun Anda telah dibekukan. Hubungi administrator.');
            Response::redirect('/auth/login');
        }
        if ($user['status'] === STATUS_INACTIVE) {
            flash('error', 'Akun Anda belum aktif. Hubungi administrator.');
            Response::redirect('/auth/login');
        }
        if ($user['deleted_at']) {
            flash('error', 'Akun tidak ditemukan.');
            Response::redirect('/auth/login');
        }

        Auth::login($user);
        logActivity($user['id'], 'LOGIN', 'auth', null, 'User login berhasil');
        Auth::redirectToDashboard();
    }

    public function registerPage(): void {
        if (Auth::check()) Auth::redirectToDashboard();
        $flash = getFlash();
        require ROOT_PATH . '/views/auth/register.php';
    }

    public function register(): void {
        if (Auth::check()) Auth::redirectToDashboard();

        verifyCsrf();
        $name    = trim($_POST['name'] ?? '');
        $email   = trim($_POST['email'] ?? '');
        $phone   = trim($_POST['phone'] ?? '');
        $orgName = trim($_POST['org_name'] ?? '');
        $address = trim($_POST['address'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm  = $_POST['password_confirm'] ?? '';

        // Validation
        $errors = [];
        if (!$name)    $errors[] = 'Nama lengkap wajib diisi.';
        if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email tidak valid.';
        if (!$phone)   $errors[] = 'Nomor telepon wajib diisi.';
        if (!$orgName) $errors[] = 'Nama organisasi/usaha wajib diisi.';
        if (!$address) $errors[] = 'Alamat wajib diisi.';
        if (strlen($password) < 8) $errors[] = 'Password minimal 8 karakter.';
        if ($password !== $confirm) $errors[] = 'Konfirmasi password tidak cocok.';
        if (User::findByEmail($email)) $errors[] = 'Email sudah terdaftar.';

        if (!empty($errors)) {
            flash('error', implode('<br>', $errors));
            Response::redirect('/auth/register');
        }

        Database::beginTransaction();
        try {
            $userId   = uuid4();
            $tenantId = uuid4();

            User::create([
                'id'            => $userId,
                'name'          => $name,
                'email'         => $email,
                'password_hash' => password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]),
                'role'          => ROLE_TENANT,
                'status'        => STATUS_ACTIVE,
            ]);

            Tenant::create([
                'id'                  => $tenantId,
                'user_id'             => $userId,
                'organization_name'   => $orgName,
                'contact_person'      => $name,
                'contact_phone'       => $phone,
                'address'             => $address,
                'registration_status' => TENANT_PENDING,
            ]);

            Database::commit();

            flash('success', 'Pendaftaran berhasil! Akun Anda sedang menunggu verifikasi dari Admin.');
            Response::redirect('/auth/login');
        } catch (Exception $e) {
            Database::rollback();
            flash('error', 'Terjadi kesalahan. Silakan coba lagi.');
            Response::redirect('/auth/register');
        }
    }

    public function logout(): void {
        if (Auth::check()) {
            $user = Auth::user();
            logActivity($user['id'], 'LOGOUT', 'auth', null, 'User logout');
        }
        Auth::logout();
        flash('success', 'Anda berhasil keluar.');
        Response::redirect('/auth/login');
    }
}
