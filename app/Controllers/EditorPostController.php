<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Core\Auth;
use App\Core\Controller;
use App\Core\PostWorkflow;
use App\Core\Validator;
use App\Models\Post;

final class EditorPostController extends Controller
{
    public function index(): void { $this->view('editor.posts.index',['title'=>'Bài chờ duyệt','posts'=>(new Post())->pending()]); }
    public function show(string $id): void { $post=$this->pendingPost((int)$id);$this->view('editor.posts.show',['title'=>'Duyệt bài viết','post'=>$post]); }
    public function approve(string $id): never { $post=$this->pendingPost((int)$id);if(!(new Post())->publish((int)$post['id'],Auth::id()??0)){$this->conflict();}flash('success','Bài viết đã được xuất bản.');$this->redirect('editor/posts/pending'); }
    public function reject(string $id): never { $post=$this->pendingPost((int)$id);$reason=trim((string)($_POST['rejection_reason']??''));$v=(new Validator())->required('rejection_reason',$reason,'Lý do từ chối không được để trống.')->max('rejection_reason',$reason,500,'Lý do từ chối tối đa 500 ký tự.');if($v->fails()){with_form_errors($v->errors(),['rejection_reason'=>$reason]);$this->redirect("editor/posts/{$post['id']}");}if(!(new Post())->reject((int)$post['id'],Auth::id()??0,$reason)){$this->conflict();}flash('success','Đã từ chối bài viết và gửi lý do cho tác giả.');$this->redirect('editor/posts/pending'); }
    private function pendingPost(int $id): array { $post=(new Post())->reviewDetail($id);if(!$post){render_error(404,'Không tìm thấy bài');exit;}if(!PostWorkflow::editorCanReview($post['status'])){$this->conflict();}return$post; }
    private function conflict(): never { render_error(409,'Trạng thái không hợp lệ');exit; }
}
