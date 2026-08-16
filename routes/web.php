<?php

declare(strict_types=1);

use App\Controllers\HomeController;
use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\CategoryController;
use App\Controllers\TagController;
use App\Controllers\PostController;
use App\Controllers\EditorPostController;
use App\Controllers\PublicPostController;
use App\Controllers\CommentController;
use App\Controllers\AdminCommentController;
use App\Controllers\ApiPostController;
use App\Controllers\ApiCommentController;
use App\Controllers\AdminUserController;
use App\Middleware\AuthMiddleware;
use App\Middleware\CsrfMiddleware;
use App\Middleware\GuestMiddleware;
use App\Middleware\RoleMiddleware;

$router->get('/', [HomeController::class, 'index']);
$router->get('/health', [HomeController::class, 'health']);
$router->get('/category/{slug}',[PublicPostController::class,'category']);
$router->get('/post/{slug}',[PublicPostController::class,'show']);
$router->get('/search',[PublicPostController::class,'search']);
$router->post('/post/{id}/comment',[CommentController::class,'store'],[new CsrfMiddleware()]);
$router->get('/api/posts/search',[ApiPostController::class,'search']);
$router->post('/api/comments/{id}/status',[ApiCommentController::class,'status']);
$router->get('/login', [AuthController::class, 'create'], [new GuestMiddleware()]);
$router->post('/login', [AuthController::class, 'store'], [new GuestMiddleware(), new CsrfMiddleware()]);
$router->post('/logout', [AuthController::class, 'destroy'], [new AuthMiddleware(), new CsrfMiddleware()]);

$router->get('/author/dashboard', [DashboardController::class, 'author'], [new RoleMiddleware(['AUTHOR', 'ADMIN'])]);
$router->get('/editor/dashboard', [DashboardController::class, 'editor'], [new RoleMiddleware(['EDITOR', 'ADMIN'])]);
$router->get('/admin/dashboard', [DashboardController::class, 'admin'], [new RoleMiddleware(['ADMIN'])]);

$admin = [new RoleMiddleware(['ADMIN'])];
$adminWrite = [new RoleMiddleware(['ADMIN']), new CsrfMiddleware()];
$router->get('/admin/users',[AdminUserController::class,'index'],$admin);
$router->get('/admin/users/create',[AdminUserController::class,'create'],$admin);
$router->post('/admin/users',[AdminUserController::class,'store'],$adminWrite);
$router->get('/admin/users/{id}/edit',[AdminUserController::class,'edit'],$admin);
$router->post('/admin/users/{id}/update',[AdminUserController::class,'update'],$adminWrite);
$router->post('/admin/users/{id}/delete',[AdminUserController::class,'destroy'],$adminWrite);
foreach ([['categories', CategoryController::class], ['tags', TagController::class]] as [$resource, $controller]) {
    $router->get("/admin/$resource", [$controller, 'index'], $admin);
    $router->get("/admin/$resource/create", [$controller, 'create'], $admin);
    $router->post("/admin/$resource", [$controller, 'store'], $adminWrite);
    $router->get("/admin/$resource/{id}/edit", [$controller, 'edit'], $admin);
    $router->post("/admin/$resource/{id}/update", [$controller, 'update'], $adminWrite);
    $router->post("/admin/$resource/{id}/delete", [$controller, 'destroy'], $adminWrite);
}

$author = [new RoleMiddleware(['AUTHOR', 'ADMIN'])];
$authorWrite = [new RoleMiddleware(['AUTHOR', 'ADMIN']), new CsrfMiddleware()];
foreach (['author', 'admin'] as $area) {
    $access = $area === 'admin' ? $admin : $author;
    $write = $area === 'admin' ? $adminWrite : $authorWrite;
    $router->get("/$area/posts", [PostController::class, 'index'], $access);
    $router->get("/$area/posts/create", [PostController::class, 'create'], $access);
    $router->post("/$area/posts", [PostController::class, 'store'], $write);
    $router->get("/$area/posts/{id}/edit", [PostController::class, 'edit'], $access);
    $router->post("/$area/posts/{id}/update", [PostController::class, 'update'], $write);
    $router->post("/$area/posts/{id}/delete", [PostController::class, 'destroy'], $write);
}
$router->post('/author/posts/{id}/submit', [PostController::class, 'submit'], $authorWrite);

$editor = [new RoleMiddleware(['EDITOR','ADMIN'])];
$editorWrite = [new RoleMiddleware(['EDITOR','ADMIN']),new CsrfMiddleware()];
$router->get('/editor/posts/pending',[EditorPostController::class,'index'],$editor);
$router->get('/editor/posts/{id}',[EditorPostController::class,'show'],$editor);
$router->post('/editor/posts/{id}/approve',[EditorPostController::class,'approve'],$editorWrite);
$router->post('/editor/posts/{id}/reject',[EditorPostController::class,'reject'],$editorWrite);

$router->get('/admin/comments',[AdminCommentController::class,'index'],$admin);
$router->post('/admin/comments/{id}/approve',[AdminCommentController::class,'approve'],$adminWrite);
$router->post('/admin/comments/{id}/hide',[AdminCommentController::class,'hide'],$adminWrite);
$router->post('/admin/comments/{id}/delete',[AdminCommentController::class,'destroy'],$adminWrite);
