<?php

namespace App\Repositories;

use App\Models\Blog;

interface BlogRepositoryInterface
{
    /**
     * @return Blog[]
     */
    public function all(): array;

    public function find(int $id): ?Blog;

    public function insert(Blog $blog): ?Blog;

    public function update(Blog $blog): ?bool;

    public function delete(Blog $blog): ?bool;
}
