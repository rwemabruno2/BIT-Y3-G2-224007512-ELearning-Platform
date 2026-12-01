<?php
class Lesson
{
    private $db;

    public function __construct()
    {
        $this->db = Database::connection();
    }

    public function byCourse($courseId)
    {
        $stmt = $this->db->prepare('SELECT * FROM lessons WHERE course_id = :course_id ORDER BY order_no, lesson_id');
        $stmt->execute(['course_id' => $courseId]);
        return $stmt->fetchAll();
    }

    public function find($id)
    {
        $stmt = $this->db->prepare('SELECT * FROM lessons WHERE lesson_id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function orderExists($courseId, $orderNo, $excludeId = null)
    {
        $sql = 'SELECT COUNT(*) FROM lessons WHERE course_id = :course_id AND order_no = :order_no';
        $params = ['course_id' => $courseId, 'order_no' => $orderNo];
        if ($excludeId !== null) {
            $sql .= ' AND lesson_id <> :exclude_id';
            $params['exclude_id'] = $excludeId;
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function create($courseId, array $data)
    {
        $stmt = $this->db->prepare('INSERT INTO lessons (course_id, title, content, order_no) VALUES (:course_id, :title, :content, :order_no)');
        $stmt->execute(['course_id' => $courseId, 'title' => trim($data['title']), 'content' => trim($data['content']), 'order_no' => $data['order_no']]);
        return (int) $this->db->lastInsertId();
    }

    public function update($id, array $data)
    {
        $stmt = $this->db->prepare('UPDATE lessons SET title = :title, content = :content, order_no = :order_no WHERE lesson_id = :id');
        $stmt->execute(['title' => trim($data['title']), 'content' => trim($data['content']), 'order_no' => $data['order_no'], 'id' => $id]);
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare('DELETE FROM lessons WHERE lesson_id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->rowCount() > 0;
    }
}
