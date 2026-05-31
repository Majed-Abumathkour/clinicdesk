<?php

namespace core;

class Paginator
{
    public function __construct(
        private int $totalItems,
        private int $perPage,
        private int $currentPage
    ) {
        $this->perPage = max(1, $this->perPage);
        $this->currentPage = max(1, $this->currentPage);
    }

    public function offset(): int
    {
        return ($this->currentPage - 1) * $this->perPage;
    }

    public function totalPages(): int
    {
        return (int) max(1, ceil($this->totalItems / $this->perPage));
    }

    public function hasPrev(): bool
    {
        return $this->currentPage > 1;
    }

    public function hasNext(): bool
    {
        return $this->currentPage < $this->totalPages();
    }

    public function prevPage(): int
    {
        return max(1, $this->currentPage - 1);
    }

    public function nextPage(): int
    {
        return min($this->totalPages(), $this->currentPage + 1);
    }

    public function currentPage(): int
    {
        return $this->currentPage;
    }
}

