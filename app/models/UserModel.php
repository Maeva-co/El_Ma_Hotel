<?php
namespace app\models;

use Flight;

class UserModel
{
    private $db;
    private $id;
    private $username;
    private $email;
    private $password;
    private $role_id;
    private $role;

    public function __construct()
    {
        $this->db = Flight::db();
    }

    // Setters
    public function setId($id): void
    {
        $this->id = $id;
    }

    public function setUsername($username): void
    {
        $this->username = $username;
    }

    public function setEmail($email): void
    {
        $this->email = $email;
    }

    public function setPassword($password): void
    {
        $this->password = $password;
    }

    public function setRoleId($role_id): void
    {
        $this->role_id = $role_id;
    }

    // Getters
    public function getId()
    {
        return $this->id;
    }

    public function getUsername()
    {
        return $this->username;
    }

    public function getEmail()
    {
        return $this->email;
    }

    public function getPassword()
    {
        return $this->password;
    }

    public function getRoleId()
    {
        return $this->role_id;
    }

    public function getRole()
    {
        return $this->role;
    }
    public function findByEmail($email)
    {
        $sql = "
            SELECT u.id, u.username, u.email, u.password, u.role_id, r.label AS role
            FROM user AS u
            JOIN role AS r ON r.id = u.role_id
            WHERE u.email = :email
            LIMIT 1
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['email' => $email]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }
    public function verifyPassword($password, $passwordHash): bool
    {
        return password_verify($password, $passwordHash);
    }
    public function createUser($username, $email, $password, $role_id): bool
    {
        $sql = "
            INSERT INTO user (username, email, password, role_id)
            VALUES (:username, :email, :password, :role_id)
        ";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'username' => $username,
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'role_id' => $role_id,
        ]);
    }
    public function getUsers(): array
    {
        $sql = "
            SELECT u.id, u.username, u.email, u.role_id, r.label AS role
            FROM user AS u
            JOIN role AS r ON r.id = u.role_id
            ORDER BY u.id DESC
        ";
        return $this->db->query($sql)->fetchAll(\PDO::FETCH_ASSOC);
    }
}
