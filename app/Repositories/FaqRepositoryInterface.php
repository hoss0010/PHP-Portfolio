<?php

namespace App\Repositories;

use App\models\Faq;

interface FaqRepositoryInterface
{
    /**
     * @return Faq[]
     */
    public function all(): array;
    public function find(int $id): ?Faq;
    public function insert(Faq $faq): Faq|null;
    public function update(Faq $faq): ?bool;
    public function delete(Faq $faq): ?bool;
}
