# PHASE 2 — MVC Core

## Mục tiêu

Dựng nền tảng PHP MVC thuần có thể chạy và mở rộng an toàn cho các phase sau.

## Thành phần

- `index.php`, `public/index.php`: front controllers.
- `bootstrap/app.php`: autoload, config, session, routes, exception handler.
- `app/Core/Router.php`: GET/POST routes, dynamic parameters, 404.
- `Database.php`: PDO singleton, prepared statements thật (`ATTR_EMULATE_PREPARES=false`).
- `Controller.php`, `Model.php`, `View.php`: base MVC.
- `Config.php` và helpers: env, config, escaping, URL, asset.
- `HomeController`: trang kiểm tra HTML và JSON health endpoint.

## Cây thư mục liên quan

```text
app/
  Controllers/HomeController.php
  Core/{Config,Controller,Database,Model,Router,View}.php
  Views/{home,layouts,errors}/
  helpers/functions.php
bootstrap/app.php
config/{app,database}.php
public/{index.php,.htaccess,assets,uploads}/
routes/web.php
```

## Cách test

1. Copy `.env.example` thành `.env` và sửa cấu hình local nếu cần.
2. Mở `http://localhost/Project/Final/`: nhận trang “HNMU News đã sẵn sàng”.
3. Mở `/health`: nhận JSON có `success: true`.
4. Mở một URL không tồn tại: nhận trang 404 và HTTP 404.
5. Chạy `php tests/phase2.php` và PHP lint toàn dự án.
