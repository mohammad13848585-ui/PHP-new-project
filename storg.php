<?php

class NewsStorage
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function byCategory(string $category): array
    {
        $sql = "SELECT * FROM news
                WHERE category = :category
                ORDER BY created_at DESC";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'category' => $category
        ]);

        return $stmt->fetchAll();
    }
}