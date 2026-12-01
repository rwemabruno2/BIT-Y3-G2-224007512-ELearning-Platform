<?php
class Course
{
    private $db;

    public function __construct()
    {
        $this->db = Database::connection();
    }

    public function all($search = '')
    {
        $sql = 'SELECT c.course_id, c.instructor_id, c.title, c.description, c.price, c.created_at, u.username AS instructor_name,
                       (SELECT COUNT(*) FROM lessons l WHERE l.course_id = c.course_id) AS lesson_count
                FROM courses c JOIN users u ON u.user_id = c.instructor_id';
        $params = [];
        if ($search !== '') {
            $sql .= ' WHERE c.title LIKE :title_search OR c.description LIKE :description_search OR u.username LIKE :username_search';
            $searchTerm = '%' . $search . '%';
            $params = ['title_search' => $searchTerm, 'description_search' => $searchTerm, 'username_search' => $searchTerm];
        }
        $sql .= ' ORDER BY c.created_at DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function find($id)
    {
        $stmt = $this->db->prepare('SELECT c.*, u.username AS instructor_name FROM courses c JOIN users u ON u.user_id = c.instructor_id WHERE c.course_id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function create($instructorId, array $data)
    {
        $stmt = $this->db->prepare('INSERT INTO courses (instructor_id, title, description, price) VALUES (:instructor_id, :title, :description, :price)');
        $stmt->execute(['instructor_id' => $instructorId, 'title' => trim($data['title']), 'description' => trim($data['description']), 'price' => $data['price']]);
        return (int) $this->db->lastInsertId();
    }

    public function update($id, array $data)
    {
        $stmt = $this->db->prepare('UPDATE courses SET title = :title, description = :description, price = :price WHERE course_id = :id');
        $stmt->execute(['title' => trim($data['title']), 'description' => trim($data['description']), 'price' => $data['price'], 'id' => $id]);
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare('DELETE FROM courses WHERE course_id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->rowCount() > 0;
    }
}
