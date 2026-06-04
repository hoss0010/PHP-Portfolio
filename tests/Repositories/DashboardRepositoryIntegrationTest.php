<?php

namespace Repositories;

use App\Models\Dashboard;
use App\Repositories\DashboardRepository;
use Framework\Database;
use PHPUnit\Framework\TestCase;

class DashboardRepositoryIntegrationTest extends TestCase
{
    private Database $database;
    private DashboardRepository $repository;

    protected function setUp(): void
    {
        parent::setUp();

        $this->database = new Database(':memory:');

        $this->database->run("
            CREATE TABLE dashboard (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                semester INTEGER NOT NULL,
                course TEXT NOT NULL,
                exam TEXT NOT NULL,
                EC REAL NOT NULL,
                grade TEXT NOT NULL
            )
        ");

        $this->repository = new DashboardRepository(
            $this->database
        );
    }

    public function testInsertAndFind(): void
    {
        $dashboard = new Dashboard();
        $dashboard->semester = 1;
        $dashboard->course = 'Programming';
        $dashboard->exam = 'Final Exam';
        $dashboard->EC = 5;
        $dashboard->grade = 'Passed';

        $inserted = $this->repository->insert($dashboard);

        $this->assertNotNull($inserted);
        $this->assertGreaterThan(0, $inserted->id);

        $found = $this->repository->find($inserted->id);

        $this->assertNotNull($found);
        $this->assertSame('Programming', $found->course);
        $this->assertSame('Passed', $found->grade);
    }

    public function testUpdate(): void
    {
        $dashboard = new Dashboard();
        $dashboard->semester = 1;
        $dashboard->course = 'Programming';
        $dashboard->exam = 'Final Exam';
        $dashboard->EC = 5;
        $dashboard->grade = 'Passed';

        $dashboard = $this->repository->insert($dashboard);

        $this->assertNotNull($dashboard);

        $dashboard->course = 'Advanced Programming';

        $this->repository->update($dashboard);

        $updated = $this->repository->find($dashboard->id);

        $this->assertNotNull($updated);

        $this->assertSame(
            'Advanced Programming',
            $updated->course
        );
    }

    public function testDelete(): void
    {
        $dashboard = new Dashboard();
        $dashboard->semester = 1;
        $dashboard->course = 'Programming';
        $dashboard->exam = 'Final Exam';
        $dashboard->EC = 5;
        $dashboard->grade = 'Passed';

        $dashboard = $this->repository->insert($dashboard);

        $this->assertNotNull($dashboard);

        $deleted = $this->repository->delete($dashboard);

        $this->assertTrue($deleted);

        $this->assertNull(
            $this->repository->find($dashboard->id)
        );
    }

    public function testStatisticsMethods(): void
    {
        $course1 = new Dashboard();
        $course1->semester = 1;
        $course1->course = 'PHP';
        $course1->exam = 'Exam';
        $course1->EC = 5;
        $course1->grade = 'Passed';

        $course2 = new Dashboard();
        $course2->semester = 2;
        $course2->course = 'Java';
        $course2->exam = 'Exam';
        $course2->EC = 10;
        $course2->grade = 'Failed';

        $this->repository->insert($course1);
        $this->repository->insert($course2);

        $this->assertSame(
            2,
            $this->repository->countCourses()
        );

        $this->assertSame(
            15.0,
            $this->repository->totalCredits()
        );

        $this->assertSame(
            5.0,
            $this->repository->achievedEC()
        );

        $this->assertSame(
            2,
            $this->repository->totalSemesters()
        );
    }
}
