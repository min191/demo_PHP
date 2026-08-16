<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Core\Controller;
use App\Models\Comment;

final class AdminCommentController extends Controller
{
    public function index(): void
    {
        $status = (string) ($_GET['status'] ?? '');
        if (!in_array($status, ['PENDING', 'VISIBLE', 'HIDDEN'], true))
            $status = '';
        $this->view('admin.comments.index', ['title' => 'Quản lý bình luận', 'comments' => (new Comment())->all($status ?: null), 'status' => $status]);
    }
    public function approve(string $id): never
    {
        $this->moderate((int) $id, 'VISIBLE', 'Đã duyệt bình luận.');
    }
    public function hide(string $id): never
    {
        $this->moderate((int) $id, 'HIDDEN', 'Đã ẩn bình luận.');
    }
    public function destroy(string $id): never
    {
        if (!(new Comment())->delete((int) $id))
            $this->notFound();
        flash('success', 'Đã xóa bình luận.');
        $this->redirect('admin/comments');
    }
    private function moderate(int $id, string $status, string $message): never
    {
        if (!(new Comment())->updateStatus($id, $status))
            $this->notFound();
        flash('success', $message);
        $this->redirect('admin/comments');
    }
    private function notFound(): never
    {
        render_error(404, 'Không tìm thấy bình luận');
        exit;
    }
}
