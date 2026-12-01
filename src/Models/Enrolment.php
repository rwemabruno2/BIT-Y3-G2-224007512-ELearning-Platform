<?php
class Enrolment
{
    private $db;

    public function __construct()
    {
        $this->db = Database::connection();
    }

    public function all()
    {
        $sql = 'SELECT e.*, c.title AS course_title, u.username AS student_name
                FROM enrolments e JOIN courses c ON c.course_id = e.course_id
                JOIN users u ON u.user_id = e.student_id ORDER BY e.enrolled_at DESC';
        return $this->db->query($sql)->fetchAll();
    }

    public function byStudent($studentId)
    {
        $stmt = $this->db->prepare('SELECT e.*, c.title AS course_title FROM enrolments e JOIN courses c ON c.course_id = e.course_id WHERE e.student_id = :student_id ORDER BY e.enrolled_at DESC');
        $stmt->execute(['student_id' => $studentId]);
        return $stmt->fetchAll();
    }

    public function find($id)
    {
        $stmt = $this->db->prepare('SELECT e.*, c.title AS course_title, u.username AS student_name FROM enrolments e JOIN courses c ON c.course_id = e.course_id JOIN users u ON u.user_id = e.student_id WHERE e.enrolment_id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function findForStudentAndCourse($studentId, $courseId)
    {
        $stmt = $this->db->prepare('SELECT * FROM enrolments WHERE student_id = :student_id AND course_id = :course_id');
        $stmt->execute(['student_id' => $studentId, 'course_id' => $courseId]);
        return $stmt->fetch() ?: null;
    }

    public function create($studentId, $courseId)
    {
        $stmt = $this->db->prepare('INSERT INTO enrolments (course_id, student_id) VALUES (:course_id, :student_id)');
        $stmt->execute(['course_id' => $courseId, 'student_id' => $studentId]);
        return (int) $this->db->lastInsertId();
    }

    public function updateProgress($id, $progress)
    {
        $stmt = $this->db->prepare('UPDATE enrolments SET progress_pct = :progress_pct WHERE enrolment_id = :id');
        $stmt->execute(['progress_pct' => $progress, 'id' => $id]);
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare('DELETE FROM enrolments WHERE enrolment_id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->rowCount() > 0;
    }
}
