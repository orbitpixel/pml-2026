<?php
declare(strict_types=1);
namespace App\Core;

final class Paginator
{
    public int $pages; public int $offset;

    public function __construct(public int $total, public int $page, public int $perPage = 15)
    {
        $this->pages = max(1, (int) ceil($total / $perPage));
        $this->page = min(max(1, $page), $this->pages);
        $this->offset = ($this->page - 1) * $perPage;
    }
}
