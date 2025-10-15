<?php

require_once "Model.php";

class Book extends Model
{
    private $table_name = "book";

    public function create($category_id, $title, $author, $year, $qty)
    {
        try {
            $conn = $this->connect();
            $sql = "INSERT INTO $this->table_name (category_id, title, author, year, qty) VALUES (:category_id, :title, :author, :year, :qty)";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':category_id', $category_id);
            $stmt->bindParam(':title', $title);
            $stmt->bindParam(':author', $author);
            $stmt->bindParam(':year', $year);
            $stmt->bindParam(':qty', $qty);
            return $stmt->execute();
        } catch (\Throwable $e) {
            // If table missing or other DB error, return false and let controller handle redirect
            error_log("Book::create error: " . $e->getMessage());
            return false;
        }
    }

    public function getAll()
    {
        try {
            $conn = $this->connect();
            $sql = "SELECT b.id, b.title, b.author, b.year, b.qty, c.category_name FROM $this->table_name b JOIN category c ON b.category_id = c.id ORDER BY b.id DESC";
            $stmt = $conn->query($sql);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (\Throwable $e) {
            // Table might not exist yet — return empty array so view renders without fatal error
            error_log("Book::getAll error: " . $e->getMessage());
            return [];
        }
    }

    public function delete($id)
    {
        try {
            $conn = $this->connect();
            $sql = "DELETE FROM $this->table_name WHERE id = :id";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':id', $id);
            return $stmt->execute();
        } catch (\Throwable $e) {
            error_log("Book::delete error: " . $e->getMessage());
            return false;
        }
    }
}
