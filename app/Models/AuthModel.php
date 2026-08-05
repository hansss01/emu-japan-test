<?php

class AuthModel extends Model
{
    // ==========================================
    // HELPER & SECURITY
    // ==========================================

    public function hashPassword(string $password): string
    {
        return password_hash($password, PASSWORD_BCRYPT);
    }

    public function verifyPassword(string $password, string $hashedPassword): bool
    {
        return password_verify($password, $hashedPassword);
    }

    public function isEmailExist(string $email): bool
    {
        return $this->findByEmail($email) !== null;
    }

    public function isUsernameExist(string $username): bool
    {
        return $this->findByUsername($username) !== null;
    }

    // ==========================================
    // FINDER METHODS
    // ==========================================

    public function findById(int $id)
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function findByEmail(string $email)
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function findByUsername(string $username)
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function findByGoogleId(string $googleId)
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE google_id = ?");
        $stmt->bind_param("s", $googleId);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // ==========================================
    // AUTHENTICATION LOGIC
    // ==========================================

    public function register(array $data)
    {
        $email    = trim($data['email']);
        $username = trim($data['username']);

        if ($this->isEmailExist($email)) {
            return ['status' => false, 'message' => 'EMAIL_EXISTS'];
        }

        if ($this->isUsernameExist($username)) {
            return ['status' => false, 'message' => 'USERNAME_EXISTS'];
        }

        $rawOtp        = (string) random_int(100000, 999999);
        $hashedOtp     = hash('sha256', $rawOtp);
        $passwordHash  = $this->hashPassword($data['password']);
        
        $name          = $data['name'];
        $avatar        = !empty($data['avatar']) ? $data['avatar'] : 'default-avatar.png';
        $age           = !empty($data['age']) ? (int)$data['age'] : 0;
        $level_id      = !empty($data['level_id']) ? (int)$data['level_id'] : 1;
        $role          = 'user';
        $is_verified   = 0;
        $auth_provider = 'local';

        // Kadarsa OTP set 15 menit dari sekarang
        $otpExpiresAt  = date('Y-m-d H:i:s', strtotime('+15 minutes'));

        $stmt = $this->db->prepare("
            INSERT INTO users 
            (username, name, email, password, avatar, age, level_id, role, is_verified, verification_code, verification_expires_at, auth_provider, created_at, updated_at) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())
        ");

        $stmt->bind_param(
            "sssssiisisss",
            $username,
            $name,
            $email,
            $passwordHash,
            $avatar,
            $age,
            $level_id,
            $role,
            $is_verified,
            $hashedOtp,
            $otpExpiresAt,
            $auth_provider
        );

        try {
            $success  = $stmt->execute();
            $insertId = $stmt->insert_id;

            return [
                'status'    => $success,
                'message'   => $success ? 'SUCCESS' : 'INSERT_FAILED',
                'insert_id' => $insertId,
                'otp'       => $rawOtp // Mengembalikan OTP mentah untuk dikirim via Email
            ];
        } catch (\mysqli_sql_exception $e) {
            // Menangani duplicate key dari database
            if ($e->getCode() === 1062) {
                return ['status' => false, 'message' => 'DUPLICATE_ENTRY'];
            }
            throw $e;
        }
    }

    public function login(string $email, string $password)
    {
        $user = $this->findByEmail($email);

        if (!$user) {
            return false;
        }

        if (!$this->verifyPassword($password, $user['password'])) {
            return false;
        }

        if (!$user['is_verified']) {
            return 'unverified';
        }

        if (isset($user['status']) && $user['status'] !== 'active') {
            return 'blocked';
        }

        return $user;
    }

    public function loginGoogle(string $googleId)
    {
        $user = $this->findByGoogleId($googleId);

        if (!$user) {
            return false;
        }

        return $user;
    }

    public function saveGoogleUser(array $data)
    {
        $email    = $data['email'];
        $googleId = $data['google_id'];

        $userByGoogle = $this->findByGoogleId($googleId);
        if ($userByGoogle) {
            return $userByGoogle;
        }

        $existingUser = $this->findByEmail($email);
        if ($existingUser) {
            $stmt = $this->db->prepare("
                UPDATE users 
                SET google_id = ?, is_verified = 1, auth_provider = 'google', updated_at = NOW() 
                WHERE id = ?
            ");
            $stmt->bind_param("si", $googleId, $existingUser['id']);
            $stmt->execute();

            return $this->findById($existingUser['id']);
        }

        $name     = $data['name'] ?? null;
        $baseUser = $data['username'] ?? explode('@', $email)[0];
        $username = $baseUser;
        
        // Memastikan username unik jika sudah dipakai
        $counter = 1;
        while ($this->isUsernameExist($username)) {
            $username = $baseUser . $counter;
            $counter++;
        }

        $avatar         = !empty($data['avatar']) ? $data['avatar'] : 'default-avatar.png';
        $randomPassword = $this->hashPassword(bin2hex(random_bytes(16)));
        $role           = 'user';
        $isVerified     = 1;
        $authProvider   = 'google';

        $stmt = $this->db->prepare("
            INSERT INTO users 
            (google_id, email, name, username, avatar, password, role, is_verified, email_verified_at, auth_provider, created_at, updated_at) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW(), ?, NOW(), NOW())
        ");

        $stmt->bind_param(
            "sssssssis",
            $googleId,
            $email,
            $name,
            $username,
            $avatar,
            $randomPassword,
            $role,
            $isVerified,
            $authProvider
        );

        if ($stmt->execute()) {
            return $this->findById($stmt->insert_id);
        }

        return false;
    }

    // ==========================================
    // VERIFICATION & PROFILE MANAGEMENT
    // ==========================================

    public function verifyEmail(string $email, string $otp): bool
    {
        $user = $this->findByEmail($email);

        if (!$user) {
            return false;
        }

        if ($user['is_verified']) {
            return true;
        }

        // Verifikasi kecocokan hash OTP
        if (!hash_equals($user['verification_code'] ?? '', hash('sha256', $otp))) {
            return false;
        }

        // Cek apakah OTP sudah kadaluarsa (jika kolom tersedia)
        if (isset($user['verification_expires_at']) && strtotime($user['verification_expires_at']) < time()) {
            return false;
        }

        $stmt = $this->db->prepare("
            UPDATE users 
            SET is_verified = 1, verification_code = NULL, verification_expires_at = NULL, remember_token = NULL, email_verified_at = NOW(), updated_at = NOW() 
            WHERE id = ?
        ");
        $stmt->bind_param("i", $user['id']);

        return $stmt->execute();
    }

    public function updateVerificationCode(string $email): string|false
    {
        $user = $this->findByEmail($email);

        if (!$user || $user['is_verified']) {
            return false;
        }

        $newOtp       = (string) random_int(100000, 999999);
        $hashedOtp    = hash('sha256', $newOtp);
        $otpExpiresAt = date('Y-m-d H:i:s', strtotime('+15 minutes'));

        $stmt = $this->db->prepare("
            UPDATE users 
            SET verification_code = ?, verification_expires_at = ?, updated_at = NOW() 
            WHERE id = ?
        ");
        $stmt->bind_param("ssi", $hashedOtp, $otpExpiresAt, $user['id']);

        return $stmt->execute() ? $newOtp : false;
    }

    public function updateProfile(int $userId, array $data): bool
    {
        $currentUser = $this->findById($userId);
        if (!$currentUser) {
            return false;
        }

        $name     = $data['name'] ?? $currentUser['name'];
        $username = $data['username'] ?? $currentUser['username'];
        $age      = !empty($data['age']) ? (int)$data['age'] : (int)$currentUser['age'];
        $level_id = !empty($data['level_id']) ? (int)$data['level_id'] : (int)$currentUser['level_id'];
        $avatar   = !empty($data['avatar']) ? $data['avatar'] : $currentUser['avatar'];

        $stmt = $this->db->prepare("
            UPDATE users 
            SET name = ?, username = ?, age = ?, avatar = ?, level_id = ?, updated_at = NOW() 
            WHERE id = ?
        ");
        
        $stmt->bind_param(
            "ssisii", 
            $name, 
            $username, 
            $age, 
            $avatar, 
            $level_id,
            $userId
        );

        return $stmt->execute();
    }

    public function updatePassword(int $userId, string $newPassword): bool
    {
        $hashedPassword = $this->hashPassword($newPassword);

        $stmt = $this->db->prepare("
            UPDATE users 
            SET password = ?, updated_at = NOW() 
            WHERE id = ?
        ");
        $stmt->bind_param("si", $hashedPassword, $userId);

        return $stmt->execute();
    }

    // ==========================================
    // REMEMBER TOKEN MANAGEMENT
    // ==========================================

    public function updateRememberToken(int $userId, string $token): bool
    {
        // Simpan token dalam bentuk hash sha256
        $hashedToken = hash('sha256', $token);

        $stmt = $this->db->prepare("
            UPDATE users 
            SET remember_token = ?, updated_at = NOW() 
            WHERE id = ?
        ");
        $stmt->bind_param("si", $hashedToken, $userId);

        return $stmt->execute();
    }

    public function clearRememberToken(int $userId): bool
    {
        $stmt = $this->db->prepare("
            UPDATE users 
            SET remember_token = NULL, updated_at = NOW() 
            WHERE id = ?
        ");
        $stmt->bind_param("i", $userId);

        return $stmt->execute();
    }
}