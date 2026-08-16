<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Models\Comment;

final class ApiCommentController extends Controller
{
    public function status(string $id): never {
        if(!Auth::check())$this->json(['success'=>false,'message'=>'Chưa đăng nhập.'],401);
        if(!Auth::hasRole('ADMIN'))$this->json(['success'=>false,'message'=>'Không có quyền.'],403);
        $token=$_SERVER['HTTP_X_CSRF_TOKEN']??($_POST['_token']??null);if(!Csrf::verify(is_string($token)?$token:null))$this->json(['success'=>false,'message'=>'CSRF token không hợp lệ.'],419);
        $input=json_decode((string)file_get_contents('php://input'),true);$status=(string)($input['status']??($_POST['status']??''));if(!in_array($status,['VISIBLE','HIDDEN'],true))$this->json(['success'=>false,'message'=>'Trạng thái không hợp lệ.'],422);
        if(!(new Comment())->updateStatus((int)$id,$status))$this->json(['success'=>false,'message'=>'Không tìm thấy bình luận.'],404);
        $this->json(['success'=>true,'data'=>['id'=>(int)$id,'status'=>$status]]);
    }
}
