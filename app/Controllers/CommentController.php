<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Core\Auth;
use App\Core\Controller;
use App\Core\Validator;
use App\Models\Comment;
use App\Models\Post;

final class CommentController extends Controller
{
    public function store(string $id): never {
        $post=(new Post())->publicById((int)$id);if(!$post){render_error(404,'Không tìm thấy bài');exit;}
        $content=trim((string)($_POST['content']??''));$guestName=trim((string)($_POST['guest_name']??''));$guestEmail=trim((string)($_POST['guest_email']??''));
        $v=(new Validator())->required('content',$content,'Nội dung bình luận không được để trống.')->max('content',$content,2000,'Bình luận tối đa 2.000 ký tự.');
        if(!Auth::check()){$v->required('guest_name',$guestName,'Tên người gửi không được để trống.')->max('guest_name',$guestName,100,'Tên tối đa 100 ký tự.')->required('guest_email',$guestEmail,'Email không được để trống.')->email('guest_email',$guestEmail,'Email không đúng định dạng.');}
        if($v->fails()){with_form_errors($v->errors(),['content'=>$content,'guest_name'=>$guestName,'guest_email'=>$guestEmail]);$this->redirect('post/'.$post['slug'].'#comments');}
        (new Comment())->create(['post_id'=>(int)$post['id'],'user_id'=>Auth::id(),'guest_name'=>Auth::check()?null:$guestName,'guest_email'=>Auth::check()?null:mb_strtolower($guestEmail),'content'=>$content]);
        flash('comment_success','Bình luận đã được gửi và đang chờ kiểm duyệt.');$this->redirect('post/'.$post['slug'].'#comments');
    }
}
