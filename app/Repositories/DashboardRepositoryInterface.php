<?php

namespace App\Repositories;

use App\models\Dashboard;
use App\models\Faq;

interface DashboardRepositoryInterface
{
    /**
     * @return Dashboard[]
     */
    public function all(): array;
    public function find(int $id): ?Dashboard;
    public function insert(Dashboard $dashboard): Dashboard|null;
}
