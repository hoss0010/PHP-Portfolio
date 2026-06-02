<?php

namespace App\Repositories;

use App\Models\Dashboard;
use App\Models\Faq;
use Framework\Database;

class FaqRepository implements FaqRepositoryInterface
{
    private Database $database;
    public function __construct(Database $database)
    {
        $this->database = $database;
    }
    public function all(): array
    {
        $stmt = $this->database->run("SELECT * FROM faq")->fetchAll(\PDO::FETCH_OBJ);
        $faqinfo = [];
        foreach ($stmt as $row) {
            $faq = $this->fromDbRow($row);
            $faqinfo[] = $faq;
        }
        return $faqinfo;
    }
    public function find(int $id): ?Faq
    {
        $stmt = $this->database->run("SELECT * FROM faq WHERE id = :id", ["id" => $id])->fetch();
        if (!$stmt) {
            return null;
        }
        $faq = $this->fromDbRow($stmt);
        return $faq;
    }
    public function insert(Faq $faq): Faq|null
    {
        $stmt = $this->database->run(
            "INSERT INTO faq (question, answer) VALUES (:question, :answer)",
            [
                "question" => $faq->question,
                "answer" => $faq->answer
            ]
        );
        if ($stmt->rowCount() === 0) {
            return null;
        }
        $faq->id = $this->database->getLastID();
        return $faq;
    }
    public function update(Faq $faq): ?bool
    {
        $stmt = $this->database->run(
            "UPDATE faq SET question = :question, answer = :answer WHERE id = :id",
            [
                "id" => $faq->id,
                "question" => $faq->question,
                "answer" => $faq->answer
            ]
        );
        return $stmt->rowCount() === 0;
    }
    public function delete(Faq $faq): ?bool
    {
        $stmt = $this->database->run("DELETE FROM faq WHERE id = :id", ["id" => $faq->id]);

        return $stmt->rowCount() > 0;
    }
    private function fromDbRow(mixed $row): Faq
    {
        $faq = new Faq();
        $faq->id = $row->id;
        $faq->question = $row->question;
        $faq->answer = $row->answer;
        return $faq;
    }
}
