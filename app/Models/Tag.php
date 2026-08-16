<?php
declare(strict_types=1);
namespace App\Models;
use App\Core\Model;

final class Tag extends Model
{
    public function all(): array
    {
        return $this->db->query('SELECT t.*,COUNT(pt.post_id) post_count FROM tags t LEFT JOIN post_tags pt ON pt.tag_id=t.id GROUP BY t.id ORDER BY t.name')->fetchAll();
    }
    public function find(int $id): ?array
    {
        $s = $this->db->prepare('SELECT * FROM tags WHERE id=:id');
        $s->execute(['id' => $id]);
        return $s->fetch() ?: null;
    }
    public function slugExists(string $slug, ?int $except = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM tags WHERE slug=:slug' . ($except ? ' AND id<>:id' : '');
        $s = $this->db->prepare($sql);
        $p = ['slug' => $slug];
        if ($except)
            $p['id'] = $except;
        $s->execute($p);
        return (bool) $s->fetchColumn();
    }
    public function create(array $d): void
    {
        $s = $this->db->prepare('INSERT INTO tags(name,slug) VALUES(:name,:slug)');
        $s->execute($d);
    }
    public function update(int $id, array $d): void
    {
        $d['id'] = $id;
        $s = $this->db->prepare('UPDATE tags SET name=:name,slug=:slug WHERE id=:id');
        $s->execute($d);
    }
    public function delete(int $id): void
    {
        $s = $this->db->prepare('DELETE FROM tags WHERE id=:id');
        $s->execute(['id' => $id]);
    }
    public function validIds(array $ids): array
    {
        $ids = array_values(array_unique(array_filter(array_map('intval', $ids), fn($id) => $id > 0)));
        if (!$ids)
            return [];
        $marks = implode(',', array_fill(0, count($ids), '?'));
        $s = $this->db->prepare("SELECT id FROM tags WHERE id IN ($marks)");
        $s->execute($ids);
        return array_map('intval', $s->fetchAll(\PDO::FETCH_COLUMN));
    }
}
