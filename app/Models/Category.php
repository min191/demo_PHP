<?php
declare(strict_types=1);
namespace App\Models;
use App\Core\Model;

final class Category extends Model
{
    public function all(): array
    {
        return $this->db->query('SELECT * FROM categories ORDER BY name')->fetchAll();
    }
    public function active(): array
    {
        $s = $this->db->prepare('SELECT id,name FROM categories WHERE status=:status ORDER BY name');
        $s->execute(['status' => 'ACTIVE']);
        return $s->fetchAll();
    }
    public function activeWithSlug(): array
    {
        $s = $this->db->prepare('SELECT id,name,slug FROM categories WHERE status=:status ORDER BY name');
        $s->execute(['status' => 'ACTIVE']);
        return $s->fetchAll();
    }
    public function findActiveBySlug(string $slug): ?array
    {
        $s = $this->db->prepare('SELECT * FROM categories WHERE slug=:slug AND status=:status LIMIT 1');
        $s->execute(['slug' => $slug, 'status' => 'ACTIVE']);
        return $s->fetch() ?: null;
    }
    public function findActiveById(int $id): ?array
    {
        $s = $this->db->prepare('SELECT * FROM categories WHERE id=:id AND status=:status LIMIT 1');
        $s->execute(['id' => $id, 'status' => 'ACTIVE']);
        return $s->fetch() ?: null;
    }
    public function find(int $id): ?array
    {
        $s = $this->db->prepare('SELECT * FROM categories WHERE id=:id');
        $s->execute(['id' => $id]);
        return $s->fetch() ?: null;
    }
    public function slugExists(string $slug, ?int $except = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM categories WHERE slug=:slug' . ($except ? ' AND id<>:id' : '');
        $s = $this->db->prepare($sql);
        $p = ['slug' => $slug];
        if ($except)
            $p['id'] = $except;
        $s->execute($p);
        return (bool) $s->fetchColumn();
    }
    public function create(array $d): void
    {
        $s = $this->db->prepare('INSERT INTO categories(name,slug,description,status) VALUES(:name,:slug,:description,:status)');
        $s->execute($d);
    }
    public function update(int $id, array $d): void
    {
        $d['id'] = $id;
        $s = $this->db->prepare('UPDATE categories SET name=:name,slug=:slug,description=:description,status=:status WHERE id=:id');
        $s->execute($d);
    }
    public function delete(int $id): bool
    {
        $s = $this->db->prepare('SELECT COUNT(*) FROM posts WHERE category_id=:id');
        $s->execute(['id' => $id]);
        if ((int) $s->fetchColumn() > 0)
            return false;
        $s = $this->db->prepare('DELETE FROM categories WHERE id=:id');
        return $s->execute(['id' => $id]);
    }
}
