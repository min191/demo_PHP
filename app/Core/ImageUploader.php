<?php
declare(strict_types=1);
namespace App\Core;
use InvalidArgumentException;

final class ImageUploader
{
    private const MAX_SIZE=2*1024*1024;
    private const MIME_EXTENSIONS=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];

    public function store(?array $file): ?string
    {
        if(!$file||($file['error']??UPLOAD_ERR_NO_FILE)===UPLOAD_ERR_NO_FILE)return null;
        if(($file['error']??UPLOAD_ERR_NO_FILE)!==UPLOAD_ERR_OK)throw new InvalidArgumentException('Tải thumbnail thất bại.');
        if((int)($file['size']??0)<=0||(int)$file['size']>self::MAX_SIZE)throw new InvalidArgumentException('Thumbnail phải nhỏ hơn hoặc bằng 2 MB.');
        $temporary=(string)($file['tmp_name']??'');
        if(!is_uploaded_file($temporary))throw new InvalidArgumentException('File upload không hợp lệ.');
        $mime=(new \finfo(FILEINFO_MIME_TYPE))->file($temporary);
        if(!isset(self::MIME_EXTENSIONS[$mime]))throw new InvalidArgumentException('Thumbnail chỉ chấp nhận JPG, PNG hoặc WebP.');
        $clientExtension=strtolower(pathinfo((string)($file['name']??''),PATHINFO_EXTENSION));
        $allowedClient=$clientExtension==='jpeg'?'jpg':$clientExtension;
        if($allowedClient!==self::MIME_EXTENSIONS[$mime])throw new InvalidArgumentException('Phần mở rộng thumbnail không khớp nội dung file.');
        $directory=BASE_PATH.'/public/uploads';
        if(!is_dir($directory)&&!mkdir($directory,0775,true)&&!is_dir($directory))throw new InvalidArgumentException('Không thể tạo thư mục upload.');
        do{$filename=bin2hex(random_bytes(20)).'.'.self::MIME_EXTENSIONS[$mime];$target=$directory.'/'.$filename;}while(file_exists($target));
        if(!move_uploaded_file($temporary,$target))throw new InvalidArgumentException('Không thể lưu thumbnail.');
        return $filename;
    }

    public function delete(?string $filename): void
    {
        if(!$filename||!preg_match('/^[a-f0-9]{40}\.(jpg|png|webp)$/',$filename))return;
        $path=BASE_PATH.'/public/uploads/'.$filename;
        if(is_file($path))unlink($path);
    }
}
