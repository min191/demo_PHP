<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Post;
use App\Models\Category;

final class HomeController extends Controller
{
    public function index(): void
    {
        $data=(new Post())->homeData();
        $this->view('home.index',$data+['title'=>'Trang chủ','navigationCategories'=>(new Category())->activeWithSlug()]);
    }

    public function health(): never
    {
        $this->json(['success' => true, 'application' => config('app.name'), 'phase' => 2]);
    }
}
