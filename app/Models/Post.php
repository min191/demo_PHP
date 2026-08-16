<?php
declare(strict_types=1);
namespace App\Models;
use App\Core\Model;
use PDO;
use App\Core\Paginator;

final class Post extends Model
{
    private const PUBLIC_FILTER = "p.status='PUBLISHED' AND p.published_at IS NOT NULL AND p.published_at<=NOW()";
    public function homeData(): array
    {
        $base = 'SELECT p.id,p.title,p.slug,p.summary,p.thumbnail,p.published_at,p.view_count,c.name category,c.slug category_slug,u.full_name author FROM posts p JOIN categories c ON c.id=p.category_id JOIN users u ON u.id=p.user_id WHERE ' . self::PUBLIC_FILTER;
        $featured = $this->db->query($base . ' AND p.is_featured=1 ORDER BY p.published_at DESC LIMIT 4')->fetchAll();
        $latest = $this->db->query($base . ' ORDER BY p.published_at DESC LIMIT 8')->fetchAll();
        $popular = $this->db->query($base . ' ORDER BY p.view_count DESC,p.published_at DESC LIMIT 5')->fetchAll();
        $tags = $this->db->query("SELECT t.name,t.slug,COUNT(*) post_count FROM tags t JOIN post_tags pt ON pt.tag_id=t.id JOIN posts p ON p.id=pt.post_id WHERE " . self::PUBLIC_FILTER . " GROUP BY t.id ORDER BY post_count DESC,t.name LIMIT 12")->fetchAll();
        $categorySections = [];
        $categories = $this->db->query("SELECT c.id,c.name,c.slug,COUNT(p.id) post_count FROM categories c LEFT JOIN posts p ON p.category_id=c.id AND " . self::PUBLIC_FILTER . " WHERE c.status='ACTIVE' GROUP BY c.id ORDER BY post_count DESC,c.name LIMIT 3")->fetchAll();
        $sectionQuery = $this->db->prepare($base . ' AND p.category_id=:category_id ORDER BY p.published_at DESC LIMIT 2');
        foreach ($categories as $category) {
            $sectionQuery->execute(['category_id' => $category['id']]);
            $category['posts'] = $sectionQuery->fetchAll();
            $categorySections[] = $category;
        }
        return compact('featured', 'latest', 'popular', 'tags', 'categorySections', 'categories');
    }
    public function quickSearch(string $query, int $limit = 7): array
    {
        $search = '%' . $query . '%';
        $s = $this->db->prepare('SELECT p.id,p.title,p.slug,p.thumbnail,c.name category FROM posts p JOIN categories c ON c.id=p.category_id WHERE ' . self::PUBLIC_FILTER . ' AND (p.title LIKE :title OR p.summary LIKE :summary) ORDER BY p.published_at DESC LIMIT :limit');
        $s->bindValue(':title', $search);
        $s->bindValue(':summary', $search);
        $s->bindValue(':limit', $limit, PDO::PARAM_INT);
        $s->execute();
        return $s->fetchAll();
    }
    public function publicSidebarData(): array
    {
        $base = 'SELECT p.id,p.title,p.slug,p.view_count FROM posts p WHERE ' . self::PUBLIC_FILTER;
        $popular = $this->db->query($base . ' ORDER BY p.view_count DESC,p.published_at DESC LIMIT 4')->fetchAll();
        $tags = $this->db->query("SELECT t.name,t.slug,COUNT(*) post_count FROM tags t JOIN post_tags pt ON pt.tag_id=t.id JOIN posts p ON p.id=pt.post_id WHERE " . self::PUBLIC_FILTER . " GROUP BY t.id ORDER BY post_count DESC,t.name LIMIT 10")->fetchAll();
        return compact('popular', 'tags');
    }
    public function topViewed(int $limit = 5): array
    {
        $s = $this->db->prepare('SELECT p.id,p.title,p.slug,p.view_count FROM posts p WHERE ' . self::PUBLIC_FILTER . ' ORDER BY p.view_count DESC,p.published_at DESC LIMIT :limit');
        $s->bindValue(':limit', max(1, $limit), PDO::PARAM_INT);
        $s->execute();
        return $s->fetchAll();
    }
    public function publicPaginate(int $page, int $perPage = 8, ?int $categoryId = null, ?string $query = null): Paginator
    {
        $page = max(1, $page);
        $where = [self::PUBLIC_FILTER];
        $params = [];
        if ($categoryId) {
            $where[] = 'p.category_id=:category_id';
            $params['category_id'] = $categoryId;
        }
        if ($query !== null && $query !== '') {
            $where[] = '(p.title LIKE :query_title OR p.summary LIKE :query_summary OR p.content LIKE :query_content)';
            $search = '%' . $query . '%';
            $params['query_title'] = $search;
            $params['query_summary'] = $search;
            $params['query_content'] = $search;
        }
        $whereSql = implode(' AND ', $where);
        $count = $this->db->prepare('SELECT COUNT(*) FROM posts p WHERE ' . $whereSql);
        $count->execute($params);
        $total = (int) $count->fetchColumn();
        $sql = 'SELECT p.id,p.title,p.slug,p.summary,p.thumbnail,p.published_at,p.view_count,c.name category,c.slug category_slug,u.full_name author FROM posts p JOIN categories c ON c.id=p.category_id JOIN users u ON u.id=p.user_id WHERE ' . $whereSql . ' ORDER BY p.published_at DESC LIMIT :limit OFFSET :offset';
        $s = $this->db->prepare($sql);
        foreach ($params as $key => $value)
            $s->bindValue(':' . $key, $value);
        $s->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $s->bindValue(':offset', ($page - 1) * $perPage, PDO::PARAM_INT);
        $s->execute();
        return new Paginator($s->fetchAll(), $total, $page, $perPage);
    }
    public function publicBySlug(string $slug): ?array
    {
        $s = $this->db->prepare('SELECT p.*,c.name category,c.slug category_slug,u.full_name author FROM posts p JOIN categories c ON c.id=p.category_id JOIN users u ON u.id=p.user_id WHERE p.slug=:slug AND ' . self::PUBLIC_FILTER . ' LIMIT 1');
        $s->execute(['slug' => $slug]);
        $post = $s->fetch();
        if (!$post)
            return null;
        $t = $this->db->prepare('SELECT t.name,t.slug FROM tags t JOIN post_tags pt ON pt.tag_id=t.id WHERE pt.post_id=:id ORDER BY t.name');
        $t->execute(['id' => $post['id']]);
        $post['tags'] = $t->fetchAll();
        return $post;
    }
    public function incrementViewCount(int $id): bool
    {
        $s = $this->db->prepare('UPDATE posts p SET p.view_count=p.view_count+1 WHERE p.id=:id AND ' . self::PUBLIC_FILTER);
        $s->execute(['id' => $id]);
        return $s->rowCount() === 1;
    }
    public function publicById(int $id): ?array
    {
        $s = $this->db->prepare('SELECT p.id,p.slug,p.title FROM posts p WHERE p.id=:id AND ' . self::PUBLIC_FILTER . ' LIMIT 1');
        $s->execute(['id' => $id]);
        return $s->fetch() ?: null;
    }
    public function related(int $postId, int $categoryId, int $limit = 3): array
    {
        $s = $this->db->prepare('SELECT p.title,p.slug,p.summary,p.thumbnail,p.published_at FROM posts p WHERE ' . self::PUBLIC_FILTER . ' AND p.category_id=:category_id AND p.id<>:id ORDER BY p.published_at DESC LIMIT :limit');
        $s->bindValue(':category_id', $categoryId, PDO::PARAM_INT);
        $s->bindValue(':id', $postId, PDO::PARAM_INT);
        $s->bindValue(':limit', $limit, PDO::PARAM_INT);
        $s->execute();
        return $s->fetchAll();
    }
    public function authorStats(int $userId): array
    {
        $s = $this->db->prepare("SELECT COUNT(*) total,SUM(status='DRAFT') draft,SUM(status='PENDING') pending,SUM(status='PUBLISHED') published,SUM(status='REJECTED') rejected FROM posts WHERE user_id=:user_id");
        $s->execute(['user_id' => $userId]);
        $r = $s->fetch() ?: [];
        return ['total' => (int) ($r['total'] ?? 0), 'draft' => (int) ($r['draft'] ?? 0), 'pending' => (int) ($r['pending'] ?? 0), 'published' => (int) ($r['published'] ?? 0), 'rejected' => (int) ($r['rejected'] ?? 0)];
    }
    public function recentForAuthor(int $userId, int $limit = 5): array
    {
        $s = $this->db->prepare('SELECT p.id,p.title,p.status,p.rejection_reason,p.updated_at,c.name category FROM posts p JOIN categories c ON c.id=p.category_id WHERE p.user_id=:user_id ORDER BY p.updated_at DESC LIMIT :limit');
        $s->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $s->bindValue(':limit', $limit, PDO::PARAM_INT);
        $s->execute();
        return $s->fetchAll();
    }
    public function pendingCount(): int
    {
        return (int) $this->db->query("SELECT COUNT(*) FROM posts WHERE status='PENDING'")->fetchColumn();
    }
    public function pending(int $limit = 50): array
    {
        $s = $this->db->prepare("SELECT p.id,p.title,p.summary,p.created_at,p.updated_at,c.name category,u.full_name author FROM posts p JOIN categories c ON c.id=p.category_id JOIN users u ON u.id=p.user_id WHERE p.status='PENDING' ORDER BY p.updated_at ASC LIMIT :limit");
        $s->bindValue(':limit', $limit, PDO::PARAM_INT);
        $s->execute();
        return $s->fetchAll();
    }
    public function reviewDetail(int $id): ?array
    {
        $s = $this->db->prepare('SELECT p.*,c.name category,u.full_name author,u.email author_email FROM posts p JOIN categories c ON c.id=p.category_id JOIN users u ON u.id=p.user_id WHERE p.id=:id');
        $s->execute(['id' => $id]);
        $post = $s->fetch();
        if (!$post)
            return null;
        $t = $this->db->prepare('SELECT t.name FROM tags t JOIN post_tags pt ON pt.tag_id=t.id WHERE pt.post_id=:id ORDER BY t.name');
        $t->execute(['id' => $id]);
        $post['tags'] = $t->fetchAll(PDO::FETCH_COLUMN);
        return $post;
    }
    public function listForUser(int $userId, bool $all = false): array
    {
        $sql = 'SELECT p.id,p.title,p.slug,p.status,p.rejection_reason,p.created_at,p.updated_at,c.name category,u.full_name author FROM posts p JOIN categories c ON c.id=p.category_id JOIN users u ON u.id=p.user_id';
        $params = [];
        if (!$all) {
            $sql .= ' WHERE p.user_id=:user_id';
            $params['user_id'] = $userId;
        }
        $sql .= ' ORDER BY p.updated_at DESC';
        $s = $this->db->prepare($sql);
        $s->execute($params);
        return $s->fetchAll();
    }
    public function find(int $id): ?array
    {
        $s = $this->db->prepare('SELECT * FROM posts WHERE id=:id');
        $s->execute(['id' => $id]);
        return $s->fetch() ?: null;
    }
    public function tagIds(int $id): array
    {
        $s = $this->db->prepare('SELECT tag_id FROM post_tags WHERE post_id=:id');
        $s->execute(['id' => $id]);
        return array_map('intval', $s->fetchAll(PDO::FETCH_COLUMN));
    }
    public function uniqueSlug(string $base, ?int $except = null): string
    {
        $base = slugify($base);
        $slug = $base;
        $i = 2;
        while ($this->slugExists($slug, $except)) {
            $slug = $base . '-' . $i++;
        }
        return $slug;
    }
    private function slugExists(string $slug, ?int $except): bool
    {
        $sql = 'SELECT COUNT(*) FROM posts WHERE slug=:slug' . ($except ? ' AND id<>:id' : '');
        $s = $this->db->prepare($sql);
        $p = ['slug' => $slug];
        if ($except)
            $p['id'] = $except;
        $s->execute($p);
        return (bool) $s->fetchColumn();
    }
    public function create(array $data, array $tags): int
    {
        $this->db->beginTransaction();
        try {
            $s = $this->db->prepare('INSERT INTO posts(user_id,category_id,title,slug,summary,content,thumbnail,status) VALUES(:user_id,:category_id,:title,:slug,:summary,:content,:thumbnail,:status)');
            $s->execute($data);
            $id = (int) $this->db->lastInsertId();
            $this->syncTags($id, $tags);
            $this->db->commit();
            return $id;
        } catch (\Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
    public function update(int $id, array $data, array $tags): void
    {
        $this->db->beginTransaction();
        try {
            $data['id'] = $id;
            $s = $this->db->prepare('UPDATE posts SET category_id=:category_id,title=:title,slug=:slug,summary=:summary,content=:content,thumbnail=:thumbnail WHERE id=:id');
            $s->execute($data);
            $this->syncTags($id, $tags);
            $this->db->commit();
        } catch (\Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
    public function delete(int $id): void
    {
        $s = $this->db->prepare('DELETE FROM posts WHERE id=:id');
        $s->execute(['id' => $id]);
    }
    public function submitForReview(int $id, int $userId): bool
    {
        $this->db->beginTransaction();
        try {
            $s = $this->db->prepare("UPDATE posts SET status='PENDING',rejection_reason=NULL WHERE id=:id AND user_id=:user_id AND status IN('DRAFT','REJECTED')");
            $s->execute(['id' => $id, 'user_id' => $userId]);
            if ($s->rowCount() !== 1) {
                $this->db->rollBack();
                return false;
            }
            $log = $this->db->prepare('INSERT INTO activity_logs(user_id,action,entity_type,entity_id,description) VALUES(:user_id,:action,:type,:entity_id,:description)');
            $log->execute(['user_id' => $userId, 'action' => 'SUBMIT_POST', 'type' => 'POST', 'entity_id' => $id, 'description' => 'Tác giả đã gửi bài viết chờ duyệt.']);
            $this->db->commit();
            return true;
        } catch (\Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
    public function publish(int $id, int $editorId): bool
    {
        return $this->reviewTransition($id, $editorId, 'PUBLISHED', null, 'PUBLISH_POST', 'Biên tập viên đã duyệt và xuất bản bài viết.');
    }
    public function reject(int $id, int $editorId, string $reason): bool
    {
        return $this->reviewTransition($id, $editorId, 'REJECTED', $reason, 'REJECT_POST', 'Biên tập viên đã từ chối bài viết.');
    }
    private function reviewTransition(int $id, int $editorId, string $status, ?string $reason, string $action, string $description): bool
    {
        $this->db->beginTransaction();
        try {
            $published = $status === 'PUBLISHED' ? date('Y-m-d H:i:s') : null;
            $s = $this->db->prepare("UPDATE posts SET status=:status,rejection_reason=:reason,published_at=:published_at WHERE id=:id AND status='PENDING'");
            $s->execute(['status' => $status, 'reason' => $reason, 'published_at' => $published, 'id' => $id]);
            if ($s->rowCount() !== 1) {
                $this->db->rollBack();
                return false;
            }
            $log = $this->db->prepare('INSERT INTO activity_logs(user_id,action,entity_type,entity_id,description) VALUES(:user_id,:action,:type,:entity_id,:description)');
            $log->execute(['user_id' => $editorId, 'action' => $action, 'type' => 'POST', 'entity_id' => $id, 'description' => $description]);
            $this->db->commit();
            return true;
        } catch (\Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
    private function syncTags(int $postId, array $tags): void
    {
        $d = $this->db->prepare('DELETE FROM post_tags WHERE post_id=:id');
        $d->execute(['id' => $postId]);
        $i = $this->db->prepare('INSERT INTO post_tags(post_id,tag_id) VALUES(:post_id,:tag_id)');
        foreach (array_unique(array_map('intval', $tags)) as $tag) {
            if ($tag > 0)
                $i->execute(['post_id' => $postId, 'tag_id' => $tag]);
        }
    }
}
