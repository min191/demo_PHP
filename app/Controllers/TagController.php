<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Core\Controller;
use App\Core\Validator;
use App\Models\Tag;

final class TagController extends Controller
{
    public function index(): void { $this->view('admin.resources.index',['title'=>'Thẻ','resource'=>'tags','label'=>'Thẻ','items'=>(new Tag())->all()]); }
    public function create(): void { $this->form(); }
    public function edit(string $id): void { $item=(new Tag())->find((int)$id);if(!$item){render_error(404,'Không tìm thấy thẻ');return;}$this->form($item); }
    public function store(): never { $this->save(); }
    public function update(string $id): never { $this->save((int)$id); }
    public function destroy(string $id): never { (new Tag())->delete((int)$id);flash('success','Đã xóa thẻ.');$this->redirect('admin/tags'); }
    private function form(?array $item=null): void { $this->view('admin.resources.form',['title'=>($item?'Sửa':'Thêm').' thẻ','resource'=>'tags','label'=>'Thẻ','item'=>$item]); }
    private function save(?int $id=null): never { $name=trim((string)($_POST['name']??''));$slugInput=(string)($_POST['slug']??'');$slug=slugify($slugInput!==''?$slugInput:$name);$v=(new Validator())->required('name',$name,'Tên thẻ không được để trống.')->max('name',$name,100,'Tên tối đa 100 ký tự.');$m=new Tag();$errors=$v->errors();if($m->slugExists($slug,$id))$errors['slug']='Slug đã tồn tại.';if($errors){with_form_errors($errors,$_POST);$this->redirect('admin/tags/'.($id?"$id/edit":'create'));}$data=compact('name','slug');$id?$m->update($id,$data):$m->create($data);flash('success',$id?'Đã cập nhật thẻ.':'Đã thêm thẻ.');$this->redirect('admin/tags'); }
}
