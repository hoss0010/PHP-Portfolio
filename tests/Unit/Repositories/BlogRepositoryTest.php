<?php

namespace Unit\Repositories;

use App\Models\Blog;
use App\Repositories\BlogRepository;
use Framework\Database;
use PDOStatement;
use PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

#[AllowMockObjectsWithoutExpectations]
class BlogRepositoryTest extends TestCase
{
    private Database&MockObject $database;

    private BlogRepository $repository;

    protected function setUp(): void
    {
        parent::setUp();

        $this->database = $this->createMock(Database::class);

        $this->repository = new BlogRepository(
            $this->database
        );
    }

    public function testFindReturnsNullWhenBlogDoesNotExist(): void
    {
        $statement = $this->createMock(PDOStatement::class);

        $statement
            ->method('fetch')
            ->willReturn(false);

        $this->database
            ->expects($this->once())
            ->method('run')
            ->willReturn($statement);

        $result = $this->repository->find(999);

        $this->assertNull($result);
    }

    public function testFindReturnsBlogWhenBlogExists(): void
    {
        $statement = $this->createMock(PDOStatement::class);

        $row = (object)[
            'id' => 1,
            'title' => 'Blog Title',
            'description' => 'Description',
            'image' => 'image.jpg',
            'category' => 'Tech',
            'publish_date' => '2026-06-04'
        ];

        $statement
            ->method('fetch')
            ->willReturn($row);

        $this->database
            ->expects($this->once())
            ->method('run')
            ->willReturn($statement);

        $blog = $this->repository->find(1);

        $this->assertInstanceOf(Blog::class, $blog);
        $this->assertSame(1, $blog->id);
        $this->assertSame('Blog Title', $blog->title);
    }

    public function testAllReturnsBlogs(): void
    {
        $statement = $this->createMock(PDOStatement::class);

        $rows = [
            (object)[
                'id' => 1,
                'title' => 'Blog 1',
                'description' => 'Desc 1',
                'image' => '1.jpg',
                'category' => 'Tech',
                'publish_date' => '2026-06-04'
            ],
            (object)[
                'id' => 2,
                'title' => 'Blog 2',
                'description' => 'Desc 2',
                'image' => '2.jpg',
                'category' => 'News',
                'publish_date' => '2026-06-05'
            ]
        ];

        $statement
            ->method('fetchAll')
            ->willReturn($rows);

        $this->database
            ->expects($this->once())
            ->method('run')
            ->willReturn($statement);

        $blogs = $this->repository->all();

        $this->assertCount(2, $blogs);
        $this->assertInstanceOf(Blog::class, $blogs[0]);
        $this->assertSame('Blog 1', $blogs[0]->title);
    }

    public function testInsertReturnsNullWhenInsertFails(): void
    {
        $statement = $this->createMock(PDOStatement::class);

        $statement
            ->method('rowCount')
            ->willReturn(0);

        $this->database
            ->expects($this->once())
            ->method('run')
            ->willReturn($statement);

        $blog = new Blog();
        $blog->title = 'Test';
        $blog->description = 'Description';
        $blog->image = 'image.jpg';
        $blog->category = 'Tech';
        $blog->publish_date = '2026-06-04';

        $result = $this->repository->insert($blog);

        $this->assertNull($result);
    }

    public function testInsertReturnsBlogWhenInsertSucceeds(): void
    {
        $statement = $this->createMock(PDOStatement::class);

        $statement
            ->method('rowCount')
            ->willReturn(1);

        $this->database
            ->expects($this->once())
            ->method('run')
            ->willReturn($statement);

        $this->database
            ->expects($this->once())
            ->method('getLastID')
            ->willReturn(5);

        $blog = new Blog();
        $blog->title = 'Blog';
        $blog->description = 'Description';
        $blog->image = 'image.jpg';
        $blog->category = 'Tech';
        $blog->publish_date = '2026-06-04';

        $result = $this->repository->insert($blog);

        $this->assertInstanceOf(Blog::class, $result);
        $this->assertSame(5, $result->id);
    }

    public function testUpdateReturnsFalseWhenNoRowsUpdated(): void
    {
        $statement = $this->createMock(PDOStatement::class);

        $statement
            ->method('rowCount')
            ->willReturn(0);

        $this->database
            ->method('run')
            ->willReturn($statement);

        $blog = new Blog();
        $blog->id = 1;
        $blog->title = 'Blog';
        $blog->description = 'Description';
        $blog->image = 'image.jpg';
        $blog->category = 'Tech';
        $blog->publish_date = '2026-06-04';

        $this->assertFalse(
            $this->repository->update($blog)
        );
    }

    public function testUpdateReturnsTrueWhenRowsUpdated(): void
    {
        $statement = $this->createMock(PDOStatement::class);

        $statement
            ->method('rowCount')
            ->willReturn(1);

        $this->database
            ->method('run')
            ->willReturn($statement);

        $blog = new Blog();
        $blog->id = 1;
        $blog->title = 'Blog';
        $blog->description = 'Description';
        $blog->image = 'image.jpg';
        $blog->category = 'Tech';
        $blog->publish_date = '2026-06-04';

        $this->assertTrue(
            $this->repository->update($blog)
        );
    }

    public function testDeleteReturnsTrueWhenDeleted(): void
    {
        $statement = $this->createMock(PDOStatement::class);

        $statement
            ->method('rowCount')
            ->willReturn(1);

        $this->database
            ->method('run')
            ->willReturn($statement);

        $blog = new Blog();
        $blog->id = 1;

        $this->assertTrue(
            $this->repository->delete($blog)
        );
    }

    public function testDeleteReturnsFalseWhenNothingDeleted(): void
    {
        $statement = $this->createMock(PDOStatement::class);

        $statement
            ->method('rowCount')
            ->willReturn(0);

        $this->database
            ->method('run')
            ->willReturn($statement);

        $blog = new Blog();
        $blog->id = 1;

        $this->assertFalse(
            $this->repository->delete($blog)
        );
    }
}