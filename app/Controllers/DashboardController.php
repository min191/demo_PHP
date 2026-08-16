<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Models\Post;
use App\Models\Dashboard;

final class DashboardController extends Controller
{
    public function author(): void { $posts=new Post();$id=Auth::id()??0;$this->view('author.dashboard',['title'=>'Dashboard tác giả','stats'=>$posts->authorStats($id),'recentPosts'=>$posts->recentForAuthor($id)]); }
    public function editor(): void { $posts=new Post();$this->view('editor.dashboard',['title'=>'Dashboard biên tập','pendingCount'=>$posts->pendingCount(),'pendingPosts'=>$posts->pending(5)]); }
    public function admin(): void { $dashboard=new Dashboard();$this->view('dashboard.index',['title'=>'Dashboard quản trị','role'=>'ADMIN','label'=>'Quản trị viên','stats'=>$dashboard->adminStats(),'monthly'=>$dashboard->monthlyPosts(),'recentPosts'=>$dashboard->recentPosts(),'recentComments'=>$dashboard->recentComments()]); }

    private function render(string $label, string $role): void
    {
        $this->view('dashboard.index', ['title' => 'Dashboard', 'label' => $label, 'role' => $role]);
    }
}
