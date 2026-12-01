<?php
class User
{
    private $db;

    public function __construct()
    {
        $this->db = Database::connection();
    }

    public function all()
    {
        return $this->db->query('SELECT user_id, username, email, role, created_at FROM users ORDER BY created_at DESC')->fetchAll();
    }

    public function find($id)
    {
        $stmt = $this->db->prepare('SELECT user_id, username, email, role, created_at FROM users WHERE user_id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function findWithPassword($id)
    {
        $stmt = $this->db->prepare('SELECT user_id, username, email, password_hash, role FROM users WHERE user_id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function findForLogin($identity)
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE email = :email OR username = :username LIMIT 1');
        $stmt->execute(['email' => $identity, 'username' => $identity]);
        return $stmt->fetch() ?: null;
    }

    public function usernameOrEmailExists($username, $email, $excludeId = null)
    {
        $sql = 'SELECT COUNT(*) FROM users WHERE (username = :username OR email = :email)';
        $params = ['username' => $username, 'email' => $email];
        if ($excludeId !== null) {
            $sql .= ' AND user_id <> :exclude_id';
            $params['exclude_id'] = $excludeId;
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function create(array $data)
    {
        $stmt = $this->db->prepare('INSERT INTO users (username, email, password_hash, role) VALUES (:username, :email, :password_hash, :role)');
        $stmt->execute([
            'username' => trim($data['username']),
            'email' => trim($data['email']),
            'password_hash' => password_hash($data['password'], PASSWORD_DEFAULT),
            'role' => $data['role'],
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update($id, array $data)
    {
        if ($data['password'] !== '') {
            $stmt = $this->db->prepare('UPDATE users SET username = :username, email = :email, role = :role, password_hash = :password_hash WHERE user_id = :id');
            $params = [
                'username' => trim($data['username']),
                'email' => trim($data['email']),
                'role' => $data['role'],
                'password_hash' => password_hash($data['password'], PASSWORD_DEFAULT),
                'id' => $id,
            ];
        } else {
            $stmt = $this->db->prepare('UPDATE users SET username = :username, email = :email, role = :role WHERE user_id = :id');
            $params = ['username' => trim($data['username']), 'email' => trim($data['email']), 'role' => $data['role'], 'id' => $id];
        }
        $stmt->execute($params);
    }

    public function updateCredentials($id, array $data, $newPassword)
    {
        if ($newPassword !== '') {
            $stmt = $this->db->prepare('UPDATE users SET username = :username, email = :email, password_hash = :password_hash WHERE user_id = :id');
            $params = [
                'username' => trim($data['username']),
                'email' => trim($data['email']),
                'password_hash' => password_hash($newPassword, PASSWORD_DEFAULT),
                'id' => $id,
            ];
        } else {
            $stmt = $this->db->prepare('UPDATE users SET username = :username, email = :email WHERE user_id = :id');
            $params = ['username' => trim($data['username']), 'email' => trim($data['email']), 'id' => $id];
        }
        $stmt->execute($params);
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare('DELETE FROM users WHERE user_id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->rowCount() > 0;
    }
}
