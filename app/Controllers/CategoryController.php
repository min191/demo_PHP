<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Core\Controller;
use App\Core\Validator;
use App\Models\Category;

final class CategoryController extends Controller
{
    public function index(): void { $this->view('admin.resources.index',['title'=>'Chuyên mục','resource'=>'categories','label'=>'Chuyên mục','items'=>(new Category())->all()]); }
    public function create(): void { $this->form(); }
    public function edit(string $id): void { $item=(new Category())->find((int)$id);if(!$item){$this->notFound();return;}$this->form($item); }
    public function store(): never { $this->save(); }
    public function update(string $id): never { $this->save((int)$id); }
    public function destroy(string $id): never { if(!(new Category())->delete((int)$id))flash('error','Không thể xóa chuyên mục đang có bài viết.');else flash('success','Đã xóa chuyên mục.');$this->redirect('admin/categories'); }
    private function form(?array $item=null): void { $this->view('admin.resources.form',['title'=>($item?'Sửa':'Thêm').' chuyên mục','resource'=>'categories','label'=>'Chuyên mục','item'=>$item]); }
    private function save(?int $id=null): never { $name=trim((string)($_POST['name']??''));$slugInput=(string)($_POST['slug']??'');$slug=slugify($slugInput!==''?$slugInput:$name);$description=trim((string)($_POST['description']??''));$status=(string)($_POST['status']??'ACTIVE');$v=(new Validator())->required('name',$name,'Tên chuyên mục không được để trống.')->max('name',$name,100,'Tên tối đa 100 ký tự.')->in('status',$status,['ACTIVE','INACTIVE'],'Trạng thái không hợp lệ.');$m=new Category();$errors=$v->errors();if($m->slugExists($slug,$id))$errors['slug']='Slug đã tồn tại.';if($errors){with_form_errors($errors,$_POST);$this->redirect('admin/categories/'.($id?"$id/edit":'create'));}$data=compact('name','slug','description','status');$id?$m->update($id,$data):$m->create($data);flash('success',$id?'Đã cập nhật chuyên mục.':'Đã thêm chuyên mục.');$this->redirect('admin/categories'); }
    private function notFound(): void { render_error(404,'Không tìm thấy chuyên mục'); }
}
