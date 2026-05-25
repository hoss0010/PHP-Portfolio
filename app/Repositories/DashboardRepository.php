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
        $stmt = $this->database->run("SELECT * From dashboard order by semester")->fetchAll();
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
            "INSERT INTO dashboard (semester, course, exam, EC, grade) VALUES (:semester, :course, :exam, :EC, :grade)",
            [
            'semester' => $dashboard->semester,
            'course' => $dashboard->course,
            'exam' => $dashboard->exam,
            'EC' => $dashboard->EC,
            'grade' => $dashboard->grade
            ]
        );
        if ($stmt->rowCount() === 0) {
            return null;
        }
        $dashboard->id = $this->database->getLastID();
        return $dashboard;
    }
    public function update(Dashboard $dashboard): ?bool
    {
        $stmt = $this->database->run(
            "UPDATE dashboard SET semester = :semester, 
                                       course = :course,
                                        exam = :exam, 
                                        EC = :EC, 
                                        grade =:grade WHERE id = :id",
            [
                "id" => $dashboard->id,
                "semester" => $dashboard->semester,
                "course" => $dashboard->course,
                "exam" => $dashboard->exam,
                "EC" => $dashboard->EC,
                "grade" => $dashboard->grade,
            ]
        );
        return $stmt->rowCount() === 0;
    }
    public function delete(Dashboard $dashboard): ?bool
    {
        $stmt = $this->database->run("DELETE FROM dashboard WHERE id = :id", ["id" => $dashboard->id]);

        return $stmt->rowCount() > 0;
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
    public function totalCredits(): float
    {
        $stmt = $this->database
            ->run("
            SELECT SUM(EC) as totalEC
            FROM dashboard
        ")
            ->fetch();

        return (float)($stmt->totalEC ?? 0);
    }
    public function achievedEC(): float
    {
        $stmt = $this->database->run("
            SELECT SUM(EC) as totalEC 
            FROM dashboard 
            WHERE grade = 'Passed'
        ")->fetch();

        return (float)($stmt->totalEC ?? 0);
    }
    public function countCourses(): int
    {
        $stmt = $this->database->run("SELECT COUNT(*) as total FROM dashboard")->fetch();

        return (int)$stmt->total;
    }
    public function totalSemesters(): int
    {
        $stmt = $this->database
            ->run("
            SELECT COUNT(DISTINCT semester) as totalSemesters
            FROM dashboard
        ")
            ->fetch();

        return (int)$stmt->totalSemesters;
    }
}
