<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;
use App\Core\Paginator;
use PDO;

final class User extends Model
{
    public function paginate(int $page, int $perPage, string $search = '', string $role = '', string $status = ''): Paginator
    {
        $page = max(1, $page);
        $where = [];
        $params = [];
        if ($search !== '') {
            $where[] = '(full_name LIKE :name_search OR email LIKE :email_search)';
            $params['name_search'] = '%' . $search . '%';
            $params['email_search'] = '%' . $search . '%';
        }
        if ($role !== '') {
            $where[] = 'role=:role';
            $params['role'] = $role;
        }
        if ($status !== '') {
            $where[] = 'status=:status';
            $params['status'] = $status;
        }
        $condition = $where ? ' WHERE ' . implode(' AND ', $where) : '';
        $count = $this->db->prepare('SELECT COUNT(*) FROM users' . $condition);
        $count->execute($params);
        $total = (int) $count->fetchColumn();
        $s = $this->db->prepare('SELECT id,full_name,email,role,status,avatar,created_at FROM users' . $condition . ' ORDER BY created_at DESC LIMIT :limit OFFSET :offset');
        foreach ($params as $key => $value)
            $s->bindValue(':' . $key, $value);
        $s->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $s->bindValue(':offset', ($page - 1) * $perPage, PDO::PARAM_INT);
        $s->execute();
        return new Paginator($s->fetchAll(), $total, $page, $perPage);
    }
    public function find(int $id): ?array
    {
        $s = $this->db->prepare('SELECT id,full_name,email,role,status,avatar,created_at FROM users WHERE id=:id');
        $s->execute(['id' => $id]);
        return $s->fetch() ?: null;
    }
    public function emailExists(string $email, ?int $except = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM users WHERE email=:email' . ($except ? ' AND id<>:id' : '');
        $s = $this->db->prepare($sql);
        $params = ['email' => mb_strtolower($email)];
        if ($except)
            $params['id'] = $except;
        $s->execute($params);
        return (bool) $s->fetchColumn();
    }
    public function create(array $data): void
    {
        $s = $this->db->prepare('INSERT INTO users(full_name,email,password,role,status) VALUES(:full_name,:email,:password,:role,:status)');
        $s->execute($data);
    }
    public function update(int $id, array $data): void
    {
        $data['id'] = $id;
        $password = $data['password'] ?? null;
        unset($data['password']);
        $sql = 'UPDATE users SET full_name=:full_name,email=:email,role=:role,status=:status';
        if ($password) {
            $sql .= ',password=:password';
            $data['password'] = $password;
        }
        $sql .= ' WHERE id=:id';
        $s = $this->db->prepare($sql);
        $s->execute($data);
    }
    public function adminCount(): int
    {
        return (int) $this->db->query("SELECT COUNT(*) FROM users WHERE role='ADMIN'")->fetchColumn();
    }
    public function hasPosts(int $id): bool
    {
        $s = $this->db->prepare('SELECT COUNT(*) FROM posts WHERE user_id=:id');
        $s->execute(['id' => $id]);
        return (bool) $s->fetchColumn();
    }
    public function delete(int $id): bool
    {
        $s = $this->db->prepare('DELETE FROM users WHERE id=:id');
        $s->execute(['id' => $id]);
        return $s->rowCount() === 1;
    }
    public function findActiveByEmail(string $email): ?array
    {
        $statement = $this->db->prepare(
            'SELECT id, full_name, email, password, role, status, avatar
             FROM users WHERE email = :email AND status = :status LIMIT 1'
        );
        $statement->execute(['email' => mb_strtolower(trim($email)), 'status' => 'ACTIVE']);
        return $statement->fetch() ?: null;
    }

    public function findActiveById(int $id): ?array
    {
        $statement = $this->db->prepare(
            'SELECT id, full_name, email, role, status, avatar
             FROM users WHERE id = :id AND status = :status LIMIT 1'
        );
        $statement->execute(['id' => $id, 'status' => 'ACTIVE']);
        return $statement->fetch() ?: null;
    }
}
