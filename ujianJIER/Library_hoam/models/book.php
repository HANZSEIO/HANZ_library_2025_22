<?php

require_once "Model.php";

class Book extends Model
{
    private $table_name = "books";

    public function getAll()
    {
        $query = $this->connect()->query("
            SELECT books.*, categories.category_name 
            FROM books
            JOIN categories ON books.category_id = categories.id
            ORDER BY books.id DESC
        ");
        return $query->fetchAll();
    }

    public function find($id)
    {
        $query = $this->connect()->prepare("SELECT * FROM $this->table_name WHERE id = ?");
        $query->execute([$id]);
        return $query->fetch();
    }

    public function store($title, $author, $year, $stock, $category_id)
    {
        $query = $this->connect()->prepare("
            INSERT INTO $this->table_name (title, author, year, stock, category_id)
            VALUES (?, ?, ?, ?, ?)
        ");
        $query->execute([$title, $author, $year, $stock, $category_id]);
    }

    public function updateBook($id, $title, $author, $year, $stock, $category_id)
    {
        $query = $this->connect()->prepare("
            UPDATE $this->table_name 
            SET title = ?, author = ?, year = ?, stock = ?, category_id = ? 
            WHERE id = ?
        ");
        $query->execute([$title, $author, $year, $stock, $category_id, $id]);
    }

    public function deleteBook($id)
    {
        $query = $this->connect()->prepare("DELETE FROM $this->table_name WHERE id = ?");
        $query->execute([$id]);
    }
}
