<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Core\Auth;use App\Core\Controller;use App\Core\ImageUploader;use App\Core\PostWorkflow;use App\Core\Validator;use App\Models\Category;use App\Models\Post;use App\Models\Tag;use InvalidArgumentException;

final class PostController
extends Controller
{
    public function index():void{$m=new Post();$this->view('posts.index',['title'=>'Bài viết','posts'=>$m->listForUser(Auth::id()??0,Auth::hasRole('ADMIN')),'prefix'=>$this->prefix()]);}
    public function create():void{$this->form();}
    public function edit(string $id):void{$post=$this->owned((int)$id);if(!Auth::hasRole('ADMIN')&&!PostWorkflow::authorCanEdit($post['status']))$this->forbidden();$this->form($post);}
    public function store():never{$this->save();}
    public function update(string $id):never{$post=$this->owned((int)$id);if(!Auth::hasRole('ADMIN')&&!PostWorkflow::authorCanEdit($post['status']))$this->forbidden();$this->save((int)$id,$post);}
    public function destroy(string $id):never{$post=$this->owned((int)$id);if(!Auth::hasRole('ADMIN')&&!PostWorkflow::authorCanEdit($post['status']))$this->forbidden();(new Post())->delete((int)$id);(new ImageUploader())->delete($post['thumbnail']);flash('success','Đã xóa bài viết.');$this->redirect($this->prefix());}
    public function submit(string $id):never{$post=$this->owned((int)$id);if(Auth::hasRole('ADMIN')||!PostWorkflow::authorCanSubmit($post['status'])||!(new Post())->submitForReview((int)$id,Auth::id()??0))$this->forbidden();flash('success','Bài viết đã được gửi sang trạng thái chờ duyệt.');$this->redirect('author/posts');}
    private function form(?array $post=null):void{$this->view('posts.form',['title'=>($post?'Sửa':'Viết').' bài','post'=>$post,'categories'=>(new Category())->active(),'tags'=>(new Tag())->all(),'selectedTags'=>$post?(new Post())->tagIds((int)$post['id']):[],'prefix'=>$this->prefix()]);}
    private function save(?int $id=null,?array $existing=null):never
    {
        $title=trim((string)($_POST['title']??''));$categoryId=(int)($_POST['category_id']??0);$summary=trim((string)($_POST['summary']??''));$content=plain_text_content($_POST['content']??'');
        $v=(new Validator())->required('title',$title,'Tiêu đề không được để trống.')->max('title',$title,255,'Tiêu đề tối đa 255 ký tự.')->required('summary',$summary,'Mô tả ngắn không được để trống.')->max('summary',$summary,2000,'Mô tả ngắn tối đa 2.000 ký tự.')->required('content',$content,'Nội dung không được để trống.');$errors=$v->errors();if(!(new Category())->findActiveById($categoryId))$errors['category_id']='Chuyên mục không tồn tại hoặc đã bị vô hiệu hóa.';if($errors){with_form_errors($errors,$_POST);$this->redirect($this->formPath($id));}
        $uploader=new ImageUploader();$new=null;try{$new=$uploader->store($_FILES['thumbnail']??null);}catch(InvalidArgumentException $e){with_form_errors(['thumbnail'=>$e->getMessage()],$_POST);$this->redirect($this->formPath($id));}
        $m=new Post();$slugInput=(string)($_POST['slug']??'');$slug=$m->uniqueSlug($slugInput!==''?$slugInput:$title,$id);$tags=(new Tag())->validIds((array)($_POST['tags']??[]));$thumbnail=$new??($existing['thumbnail']??null);$data=['category_id'=>$categoryId,'title'=>$title,'slug'=>$slug,'summary'=>$summary,'content'=>$content,'thumbnail'=>$thumbnail];
        try{if($id)$m->update($id,$data,$tags);else$m->create(['user_id'=>Auth::id(),'status'=>'DRAFT']+$data,$tags);}catch(\Throwable $e){$uploader->delete($new);throw$e;}if($new&&$existing)$uploader->delete($existing['thumbnail']);flash('success',$id?'Đã cập nhật bài viết.':'Đã lưu bài nháp.');$this->redirect($this->prefix());
    }
    private function formPath(?int $id):string{return $this->prefix().'/'.($id?"$id/edit":'create');}
    private function owned(int $id):array{$post=(new Post())->find($id);if(!$post){render_error(404,'Không tìm thấy bài');exit;}if(!Auth::hasRole('ADMIN')&&(int)$post['user_id']!==Auth::id())$this->forbidden();return$post;}
    private function forbidden():never{render_error(403,'Không có quyền');exit;}
    private function prefix():string{return Auth::hasRole('ADMIN')?'admin/posts':'author/posts';}
}
