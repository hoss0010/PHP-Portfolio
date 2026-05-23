<?php

namespace App\Repositories;

use App\models\Blog;
use Framework\Database;

class BlogRepository implements BlogRepositoryInterface
{
    private Database $database;

    public function __construct(Database $database)
    {
        $this->database = $database;
    }
    public function all(): array
    {
        $stmt = $this->database->run("SELECT * FROM blog")->fetchAll(\PDO::FETCH_OBJ);

        $blogs = [];

        foreach ($stmt as $row) {
            $blogs[] = $this->fromDbRow($row);
        }

        return $blogs;
    }

    public function find(int $id): ?Blog
    {
        $stmt = $this->database->run("SELECT * FROM blog WHERE id = :id", ["id" => $id])->fetch(\PDO::FETCH_OBJ);

        if (!$stmt) {
            return null;
        }

        return $this->fromDbRow($stmt);
    }

    public function insert(Blog $blog): ?Blog
    {
        $stmt = $this->database->run(
            "INSERT INTO blog (title, description, image, category, publish_date) VALUES 
                                                                         (:title, 
                                                                          :description, 
                                                                          :image, 
                                                                          :category, 
                                                                          :publish_date)",
            [
                "title" => $blog->title,
                "description" => $blog->description,
                "image" => $blog->image,
                "category" => $blog->category,
                "publish_date" => $blog->publish_date
            ]
        );

        if ($stmt->rowCount() === 0) {
            return null;
        }

        $blog->id = $this->database->getLastID();

        return $blog;
    }

    public function update(Blog $blog): ?bool
    {
        $stmt = $this->database->run(
            "UPDATE blog SET
                title = :title,
                description = :description,
                image = :image,
                category = :category,
                publish_date = :publish_date
            WHERE id = :id",
            [
                "id" => $blog->id,
                "title" => $blog->title,
                "description" => $blog->description,
                "image" => $blog->image,
                "category" => $blog->category,
                "publish_date" => $blog->publish_date
            ]
        );

        return $stmt->rowCount() > 0;
    }

    public function delete(Blog $blog): ?bool
    {
        $stmt = $this->database->run("DELETE FROM blog WHERE id = :id", ["id" => $blog->id]);

        return $stmt->rowCount() > 0;
    }

    private function fromDbRow(mixed $row): Blog
    {
        $blog = new Blog();

        $blog->id = $row->id;
        $blog->title = $row->title;
        $blog->description = $row->description;
        $blog->image = $row->image;
        $blog->category = $row->category;
        $blog->publish_date = $row->publish_date;

        return $blog;
    }
}
