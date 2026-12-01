<?php
class LessonController
{
    public function create()
    {
        requireRole(['admin', 'instructor']);
        $courseId = positiveId(isset($_GET['course_id']) ? $_GET['course_id'] : null);
        $course = (new Course())->find($courseId);
        if ($course === null) {
            notFound();
        }
        if (!canManageCourse($course)) {
            http_response_code(403);
            render('error', ['pageTitle' => 'Access denied', 'message' => 'You cannot add lessons to another instructor’s course.']);
            return;
        }
        $input = ['title' => '', 'content' => '', 'order_no' => (string) (count((new Lesson())->byCourse($courseId)) + 1)];
        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            requireCsrf();
            $input = $this->lessonInput();
            $errors = Validator::lesson($input);
            if (!$errors && (new Lesson())->orderExists($courseId, $input['order_no'])) {
                $errors['order_no'] = 'That order number is already used in this course.';
            }
            if (!$errors) {
                (new Lesson())->create($courseId, $input);
                flash('success', 'Lesson created.');
                redirect('course', ['id' => $courseId]);
            }
        }
        render('lessons/form', ['pageTitle' => 'Add lesson', 'input' => $input, 'errors' => $errors, 'course' => $course, 'formAction' => 'lesson-new', 'isEdit' => false]);
    }

    public function edit()
    {
        requireRole(['admin', 'instructor']);
        $id = positiveId(isset($_GET['id']) ? $_GET['id'] : null);
        $lessonModel = new Lesson();
        $lesson = $lessonModel->find($id);
        if ($lesson === null) {
            notFound();
        }
        $course = (new Course())->find($lesson['course_id']);
        if ($course === null || !canManageCourse($course)) {
            http_response_code(403);
            render('error', ['pageTitle' => 'Access denied', 'message' => 'You cannot edit this lesson.']);
            return;
        }
        $input = ['title' => $lesson['title'], 'content' => $lesson['content'], 'order_no' => $lesson['order_no']];
        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            requireCsrf();
            $input = $this->lessonInput();
            $errors = Validator::lesson($input);
            if (!$errors && $lessonModel->orderExists($lesson['course_id'], $input['order_no'], $id)) {
                $errors['order_no'] = 'That order number is already used in this course.';
            }
            if (!$errors) {
                $lessonModel->update($id, $input);
                flash('success', 'Lesson updated.');
                redirect('course', ['id' => $lesson['course_id']]);
            }
        }
        render('lessons/form', ['pageTitle' => 'Edit lesson', 'input' => $input, 'errors' => $errors, 'course' => $course, 'formAction' => 'lesson-edit', 'recordId' => $id, 'isEdit' => true]);
    }

    public function delete()
    {
        requireRole(['admin', 'instructor']);
        postOnly();
        requireCsrf();
        $id = positiveId(isset($_POST['id']) ? $_POST['id'] : null);
        $lessonModel = new Lesson();
        $lesson = $lessonModel->find($id);
        if ($lesson === null) {
            notFound();
        }
        $course = (new Course())->find($lesson['course_id']);
        if ($course === null || !canManageCourse($course)) {
            http_response_code(403);
            render('error', ['pageTitle' => 'Access denied', 'message' => 'You cannot delete this lesson.']);
            return;
        }
        $lessonModel->delete($id);
        flash('success', 'Lesson deleted.');
        redirect('course', ['id' => $lesson['course_id']]);
    }

    private function lessonInput()
    {
        return [
            'title' => trim(postString('title')),
            'content' => trim(postString('content')),
            'order_no' => postString('order_no'),
        ];
    }
}
