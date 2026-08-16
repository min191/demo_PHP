<?php
declare(strict_types=1);
namespace App\Core;

final class Paginator
{
    public function __construct(public readonly array $items,public readonly int $total,public readonly int $page,public readonly int $perPage){}
    public function lastPage(): int { return max(1,(int)ceil($this->total/$this->perPage)); }
    public function hasPrevious(): bool { return $this->page>1; }
    public function hasNext(): bool { return $this->page<$this->lastPage(); }
}
