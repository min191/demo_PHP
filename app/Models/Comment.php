<?php
declare(strict_types=1);
namespace App\Models;
use App\Core\Model;

final class Comment extends Model
{
    public function visibleForPost(int $postId): array
    {
        $s = $this->db->prepare("SELECT c.id,c.content,c.created_at,COALESCE(u.full_name,c.guest_name) author FROM comments c LEFT JOIN users u ON u.id=c.user_id WHERE c.post_id=:post_id AND c.status='VISIBLE' ORDER BY c.created_at ASC");
        $s->execute(['post_id' => $postId]);
        return $s->fetchAll();
    }
    public function create(array $data): void
    {
        $s = $this->db->prepare("INSERT INTO comments(post_id,user_id,guest_name,guest_email,content,status) VALUES(:post_id,:user_id,:guest_name,:guest_email,:content,'PENDING')");
        $s->execute($data);
    }
    public function all(?string $status = null): array
    {
        $sql = "SELECT c.id,c.content,c.status,c.created_at,c.guest_name,c.guest_email,u.full_name user_name,p.title post_title,p.slug post_slug FROM comments c JOIN posts p ON p.id=c.post_id LEFT JOIN users u ON u.id=c.user_id";
        $params = [];
        if ($status) {
            $sql .= ' WHERE c.status=:status';
            $params['status'] = $status;
        }
        $sql .= ' ORDER BY c.created_at DESC LIMIT 200';
        $s = $this->db->prepare($sql);
        $s->execute($params);
        return $s->fetchAll();
    }
    public function updateStatus(int $id, string $status): bool
    {
        $s = $this->db->prepare('UPDATE comments SET status=:status WHERE id=:id');
        $s->execute(['status' => $status, 'id' => $id]);
        return $s->rowCount() === 1;
    }
    public function delete(int $id): bool
    {
        $s = $this->db->prepare('DELETE FROM comments WHERE id=:id');
        $s->execute(['id' => $id]);
        return $s->rowCount() === 1;
    }
}
