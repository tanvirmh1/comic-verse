<?php
// app/Models/User.php
class User extends Model {
    protected $table = 'users';

    public function findByEmail($email) {
        return $this->db->fetchOne("SELECT * FROM users WHERE email = ?", [$email]);
    }

    public function create($email, $password, $role = 'client') {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $this->db->query(
            "INSERT INTO users (email, password, role) VALUES (?, ?, ?)",
            [$email, $hash, $role]
        );
        return $this->db->lastInsertId();
    }

    public function verify($email, $password) {
        $user = $this->findByEmail($email);
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }
}