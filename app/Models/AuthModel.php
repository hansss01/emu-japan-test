<?php
class AuthModel extends Model {
    
    // Cari user berdasarkan email
    public function findByEmail($email) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // Cari user berdasarkan username
    public function findByUsername($username) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE username = ? LIMIT 1");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // Daftarkan user baru dengan data lengkap
    public function register($data) {
        $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
        $token = md5(uniqid(rand(), true)); // Token untuk verifikasi email gratis nantinya
        
        $stmt = $this->db->prepare("
            INSERT INTO users (username, name, email, password, age, jlpt_level, verification_token, created_at) 
            VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
        ");
        
        $stmt->bind_param(
            "ssssiss", 
            $data['username'], 
            $data['name'], 
            $data['email'], 
            $hashedPassword, 
            $data['age'], 
            $data['jlpt_level'], 
            $token
        );
        
        if ($stmt->execute()) {
            return $token; // Mengembalikan token untuk proses kirim email verifikasi
        }
        
        return false;
    }

    // Verifikasi login user
    public function login($emailOrUsername, $password) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ? OR username = ? LIMIT 1");
        $stmt->bind_param("ss", $emailOrUsername, $emailOrUsername);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        
        return false;
    }
}