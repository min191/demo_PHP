<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Core\Controller;
use App\Models\Post;

final class ApiPostController extends Controller
{
    public function search(): never { $q=trim((string)($_GET['q']??''));if(mb_strlen($q)<2)$this->json(['success'=>true,'data'=>[]]);if(mb_strlen($q)>80)$this->json(['success'=>false,'message'=>'Từ khóa tối đa 80 ký tự.'],422);$items=(new Post())->quickSearch($q);foreach($items as &$item){$item['url']=url('post/'.$item['slug']);$item['thumbnail_url']=$item['thumbnail']?url('public/uploads/'.$item['thumbnail']):asset('images/placeholder.svg');unset($item['thumbnail']);}$this->json(['success'=>true,'data'=>$items]); }
}
