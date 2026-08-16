<?php
declare(strict_types=1);
namespace App\Models;
use App\Core\Model;

final class Dashboard extends Model
{
    public function adminStats(): array
    {
        return ['users' => (int) $this->db->query('SELECT COUNT(*) FROM users')->fetchColumn(), 'posts' => (int) $this->db->query('SELECT COUNT(*) FROM posts')->fetchColumn(), 'published' => (int) $this->db->query("SELECT COUNT(*) FROM posts WHERE status='PUBLISHED'")->fetchColumn(), 'pending' => (int) $this->db->query("SELECT COUNT(*) FROM posts WHERE status='PENDING'")->fetchColumn(), 'comments' => (int) $this->db->query('SELECT COUNT(*) FROM comments')->fetchColumn()];
    }
    public function monthlyPosts(): array
    {
        return $this->db->query("SELECT DATE_FORMAT(created_at,'%Y-%m') month,COUNT(*) total FROM posts WHERE created_at>=DATE_SUB(CURDATE(),INTERVAL 5 MONTH) GROUP BY DATE_FORMAT(created_at,'%Y-%m') ORDER BY month")->fetchAll();
    }
    public function recentPosts(): array
    {
        return $this->db->query('SELECT p.id,p.title,p.status,p.created_at,u.full_name author FROM posts p JOIN users u ON u.id=p.user_id ORDER BY p.created_at DESC LIMIT 5')->fetchAll();
    }
    public function recentComments(): array
    {
        return $this->db->query('SELECT c.id,c.content,c.status,c.created_at,COALESCE(u.full_name,c.guest_name) author,p.title post_title FROM comments c LEFT JOIN users u ON u.id=c.user_id JOIN posts p ON p.id=c.post_id ORDER BY c.created_at DESC LIMIT 5')->fetchAll();
    }
}
