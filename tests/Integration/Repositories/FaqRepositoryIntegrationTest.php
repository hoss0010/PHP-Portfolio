<?php

namespace Integration\Repositories;

use App\Models\Faq;
use App\Repositories\FaqRepository;
use Framework\Database;
use PHPUnit\Framework\TestCase;

class FaqRepositoryIntegrationTest extends TestCase
{
    private FaqRepository $repository;

    protected function setUp(): void
    {
        parent::setUp();

        $database = new Database(':memory:');

        $database->run("
            CREATE TABLE faq (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                question TEXT NOT NULL,
                answer TEXT NOT NULL
            )
        ");

        $this->repository = new FaqRepository($database);
    }

    public function testInsertAndFind(): void
    {
        $faq = new Faq();
        $faq->question = 'What is PHP?';
        $faq->answer = 'A scripting language';

        $inserted = $this->repository->insert($faq);

        $this->assertNotNull($inserted);
        $this->assertGreaterThan(0, $inserted->id);

        $found = $this->repository->find($inserted->id);

        $this->assertNotNull($found);
        $this->assertSame('What is PHP?', $found->question);
        $this->assertSame('A scripting language', $found->answer);
    }

    public function testAll(): void
    {
        $faq1 = new Faq();
        $faq1->question = 'Q1';
        $faq1->answer = 'A1';
        $this->repository->insert($faq1);

        $faq2 = new Faq();
        $faq2->question = 'Q2';
        $faq2->answer = 'A2';
        $this->repository->insert($faq2);

        $all = $this->repository->all();

        $this->assertCount(2, $all);
    }

    public function testUpdate(): void
    {
        $faq = new Faq();
        $faq->question = 'Old Question';
        $faq->answer = 'Old Answer';

        $inserted = $this->repository->insert($faq);

        $this->assertInstanceOf(Faq::class, $inserted);

        $inserted->question = 'New Question';
        $inserted->answer = 'New Answer';

        $this->repository->update($inserted);

        $updated = $this->repository->find($inserted->id);

        $this->assertNotNull($updated);

        $this->assertSame('New Question', $updated->question);
        $this->assertSame('New Answer', $updated->answer);
    }

    public function testDelete(): void
    {
        $faq = new Faq();
        $faq->question = 'To delete';
        $faq->answer = 'To delete';

        $faq = $this->repository->insert($faq);

        $this->assertNotNull($faq);

        $result = $this->repository->delete($faq);

        $this->assertTrue($result);

        $this->assertNull($this->repository->find($faq->id));
    }
}
