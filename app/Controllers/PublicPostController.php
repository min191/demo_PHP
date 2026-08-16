<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Core\Controller;
use App\Models\Category;
use App\Models\Post;
use App\Models\Comment;

final class PublicPostController extends Controller
{
    public function category(string $slug): void { $categories=new Category();$category=$categories->findActiveBySlug($slug);if(!$category){$this->notFound();return;}$page=max(1,(int)($_GET['page']??1));$model=new Post();$posts=$model->publicPaginate($page,8,(int)$category['id']);$this->view('public.list',['title'=>$category['name'],'heading'=>$category['name'],'description'=>$category['description'],'paginator'=>$posts,'navigationCategories'=>$categories->activeWithSlug(),'query'=>[],'pageType'=>'category']+$model->publicSidebarData()); }
    public function show(string $slug): void { $categories=new Category();$model=new Post();$post=$model->publicBySlug($slug);if(!$post){$this->notFound();return;}if($model->incrementViewCount((int)$post['id'])){$post['view_count']=(int)$post['view_count']+1;}$this->view('public.show',['title'=>$post['title'],'post'=>$post,'related'=>$model->related((int)$post['id'],(int)$post['category_id']),'comments'=>(new Comment())->visibleForPost((int)$post['id']),'topViewed'=>$model->topViewed(5),'navigationCategories'=>$categories->activeWithSlug()]); }
    public function search(): void { $q=trim((string)($_GET['q']??''));$page=max(1,(int)($_GET['page']??1));$categories=new Category();$model=new Post();$posts=$model->publicPaginate($page,8,null,$q);$this->view('public.list',['title'=>'Tìm kiếm','heading'=>'Kết quả tìm kiếm','description'=>$posts->total.' kết quả'.($q!==''?' cho “'.$q.'”':''),'paginator'=>$posts,'navigationCategories'=>$categories->activeWithSlug(),'query'=>['q'=>$q],'searchQuery'=>$q,'pageType'=>'search']+$model->publicSidebarData()); }
    private function notFound(): void { render_error(404,'Không tìm thấy bài viết'); }
}
