<?php

namespace App\Repositories;

use App\models\Dashboard;
use App\models\Faq;
use App\Models\Task;
use Framework\Database;

class DashboardRepository implements DashboardRepositoryInterface
{
    private Database $database;
    public function __construct(Database $database)
    {
        $this->database = $database;
    }
    public function all(): array
    {
        $stmt = $this->database->run("SELECT * From dashboard order by course")->fetchAll();
        $dashboardinfo = [];
        foreach ($stmt as $row) {
            $dashboard = $this->fromDbRow($row);
            $dashboardinfo[] = $dashboard;
        }
        return $dashboardinfo;
    }
    public function find(int $id): ?Dashboard
    {
        $stmt = $this->database->run("SELECT * FROM dashboard WHERE id = :id", ["id" => $id])->fetch();
        if (!$stmt) {
            return null;
        }
        $dashboard = $this->fromDbRow($stmt);
        return $dashboard;
    }
    public function insert(Dashboard $dashboard): Dashboard|null
    {
        $stmt = $this->database->run(
            "INSERT INTO dashboard (semester, course, exam, EC, grade) VALUES (:semester, :course, :exam, :grade)",
            [
            'semester' => $dashboard->semester,
            'course' => $dashboard->course,
            'exam' => $dashboard->exam,
            'grade' => $dashboard->grade
            ]
        );
        if ($stmt->rowCount() === 0) {
            return null;
        }
        $dashboard->id = $this->database->getLastID();
        return $dashboard;
    }
    private function fromDbRow(mixed $row): Dashboard
    {
        $dashboard = new Dashboard();
        $dashboard->id = $row->id;
        $dashboard->semester = $row->semester;
        $dashboard->course = $row->course;
        $dashboard->exam = $row->exam;
        $dashboard->EC = $row->EC;
        $dashboard->grade = $row->grade;
        return $dashboard;
    }
}
