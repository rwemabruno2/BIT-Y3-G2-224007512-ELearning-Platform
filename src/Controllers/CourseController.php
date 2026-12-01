<?php
class CourseController
{
    public function index()
    {
        $search = trim(getString('search'));
        if (strlen($search) > 100) {
            $search = substr($search, 0, 100);
        }
        render('courses/index', ['pageTitle' => 'Explore courses', 'courses' => (new Course())->all($search), 'search' => $search]);
    }

    public function show()
    {
        $id = positiveId(isset($_GET['id']) ? $_GET['id'] : null);
        $courseModel = new Course();
        $course = $courseModel->find($id);
        if ($course === null) {
            notFound();
        }

        $user = currentUser();
        $enrolment = $user !== null && $user['role'] === 'student'
            ? (new Enrolment())->findForStudentAndCourse($user['user_id'], $id)
            : null;
        $canAccess = $user !== null && (canManageCourse($course) || $enrolment !== null);
        $lessons = (new Lesson())->byCourse($id);
        render('courses/show', [
            'pageTitle' => $course['title'],
            'course' => $course,
            'lessons' => $lessons,
            'enrolment' => $enrolment,
            'canAccess' => $canAccess,
        ]);
    }

    public function create()
    {
        requireRole(['admin', 'instructor']);
        $input = ['title' => '', 'description' => '', 'price' => '0.00'];
        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            requireCsrf();
            $input = $this->courseInput();
            $errors = Validator::course($input);
            if (!$errors) {
                $courseId = (new Course())->create(currentUser()['user_id'], $input);
                flash('success', 'Course created.');
                redirect('course', ['id' => $courseId]);
            }
        }
        render('courses/form', ['pageTitle' => 'Create course', 'input' => $input, 'errors' => $errors, 'formAction' => 'course-new', 'isEdit' => false]);
    }

    public function edit()
    {
        requireLogin();
        $id = positiveId(isset($_GET['id']) ? $_GET['id'] : null);
        $courseModel = new Course();
        $course = $courseModel->find($id);
        if ($course === null) {
            notFound();
        }
        if (!canManageCourse($course)) {
            http_response_code(403);
            render('error', ['pageTitle' => 'Access denied', 'message' => 'You cannot edit another instructor’s course.']);
            return;
        }
        $input = ['title' => $course['title'], 'description' => $course['description'], 'price' => $course['price']];
        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            requireCsrf();
            $input = $this->courseInput();
            $errors = Validator::course($input);
            if (!$errors) {
                $courseModel->update($id, $input);
                flash('success', 'Course updated.');
                redirect('course', ['id' => $id]);
            }
        }
        render('courses/form', ['pageTitle' => 'Edit course', 'input' => $input, 'errors' => $errors, 'formAction' => 'course-edit', 'recordId' => $id, 'isEdit' => true]);
    }

    public function delete()
    {
        requireLogin();
        postOnly();
        requireCsrf();
        $id = positiveId(isset($_POST['id']) ? $_POST['id'] : null);
        $course = (new Course())->find($id);
        if ($course === null) {
            notFound();
        }
        if (!canManageCourse($course)) {
            http_response_code(403);
            render('error', ['pageTitle' => 'Access denied', 'message' => 'You cannot delete another instructor’s course.']);
            return;
        }
        try {
            (new Course())->delete($id);
            flash('success', 'Course and its lessons and enrolments were deleted.');
        } catch (PDOException $exception) {
            if ($exception->getCode() !== '23000') {
                throw $exception;
            }
            flash('error', 'The course could not be deleted because it is still referenced.');
        }
        redirect('courses');
    }

    private function courseInput()
    {
        return [
            'title' => trim(postString('title')),
            'description' => trim(postString('description')),
            'price' => postString('price'),
        ];
    }
}
