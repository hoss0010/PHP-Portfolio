<?php

namespace App\Repositories;

use App\models\Faq;

interface FaqRepositoryInterface
{
    /**
     * @return Faq[]
     */
    public function all(): array;
    public function insert(Faq $faq): Faq|null;
}
