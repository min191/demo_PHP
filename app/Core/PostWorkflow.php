<?php
declare(strict_types=1);
namespace App\Core;

final class PostWorkflow
{
    public const DRAFT='DRAFT'; public const PENDING='PENDING'; public const PUBLISHED='PUBLISHED'; public const REJECTED='REJECTED';
    public static function authorCanEdit(string $status): bool { return in_array($status,[self::DRAFT,self::REJECTED],true); }
    public static function authorCanSubmit(string $status): bool { return self::authorCanEdit($status); }
    public static function editorCanReview(string $status): bool { return $status===self::PENDING; }
}
