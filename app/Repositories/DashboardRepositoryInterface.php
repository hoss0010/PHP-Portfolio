<?php

namespace App\Repositories;

use App\Models\Dashboard;
use App\Models\Faq;

interface DashboardRepositoryInterface
{
    /**
     * @return Dashboard[]
     */
    public function all(): array;
    public function find(int $id): ?Dashboard;
    public function insert(Dashboard $dashboard): Dashboard|null;
    public function update(Dashboard $dashboard): ?bool;
    public function delete(Dashboard $dashboard): ?bool;
    public function totalCredits(): float;
    public function achievedEC(): float;
    public function countCourses(): int;
    public function totalSemesters(): int;
}
