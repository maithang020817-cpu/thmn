<?php
class CategoryModel
{
    private $conn;
    private $table_name = "category";

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function getCategories()
    {
        $stmt = $this->conn->prepare("SELECT id, name, description FROM " . $this->table_name . " ORDER BY id ASC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function getCategoryById($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM " . $this->table_name . " WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    public function create($name, $description)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO " . $this->table_name . " (name, description) VALUES (:name, :description)"
        );
        return $stmt->execute([
            ':name'        => htmlspecialchars(strip_tags($name)),
            ':description' => htmlspecialchars(strip_tags($description)),
        ]);
    }

    public function update($id, $name, $description)
    {
        $stmt = $this->conn->prepare(
            "UPDATE " . $this->table_name . " SET name=:name, description=:description WHERE id=:id"
        );
        return $stmt->execute([
            ':name'        => htmlspecialchars(strip_tags($name)),
            ':description' => htmlspecialchars(strip_tags($description)),
            ':id'          => $id,
        ]);
    }

    public function delete($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM " . $this->table_name . " WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
?>
