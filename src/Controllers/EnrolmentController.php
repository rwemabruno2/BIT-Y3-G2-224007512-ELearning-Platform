<?php
class EnrolmentController
{
    public function index()
    {
        requireLogin();
        $user = currentUser();
        $enrolments = $user['role'] === 'admin'
            ? (new Enrolment())->all()
            : (new Enrolment())->byStudent($user['user_id']);
        render('enrolments/index', ['pageTitle' => 'My learning', 'enrolments' => $enrolments]);
    }

    public function store()
    {
        requireRole(['student']);
        postOnly();
        requireCsrf();
        $courseId = positiveId(isset($_POST['course_id']) ? $_POST['course_id'] : null);
        if ((new Course())->find($courseId) === null) {
            notFound();
        }
        $model = new Enrolment();
        if ($model->findForStudentAndCourse(currentUser()['user_id'], $courseId) !== null) {
            flash('error', 'You are already enrolled in this course.');
        } else {
            try {
                $model->create(currentUser()['user_id'], $courseId);
                flash('success', 'You are enrolled. Your progress starts at 0%.');
            } catch (PDOException $exception) {
                if ($exception->getCode() !== '23000') {
                    throw $exception;
                }
                flash('error', 'You are already enrolled in this course.');
            }
        }
        redirect('course', ['id' => $courseId]);
    }

    public function edit()
    {
        requireLogin();
        $id = positiveId(isset($_GET['id']) ? $_GET['id'] : null);
        $model = new Enrolment();
        $enrolment = $model->find($id);
        if ($enrolment === null) {
            notFound();
        }
        if (currentUser()['role'] !== 'admin' && (int) $enrolment['student_id'] !== (int) currentUser()['user_id']) {
            http_response_code(403);
            render('error', ['pageTitle' => 'Access denied', 'message' => 'You can only update your own learning progress.']);
            return;
        }
        $input = ['progress_pct' => (string) $enrolment['progress_pct']];
        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            requireCsrf();
            $input['progress_pct'] = postString('progress_pct');
            $errors = Validator::enrolment($input);
            if (!$errors) {
                $model->updateProgress($id, (int) $input['progress_pct']);
                flash('success', 'Learning progress updated.');
                redirect('enrolments');
            }
        }
        render('enrolments/form', ['pageTitle' => 'Update progress', 'enrolment' => $enrolment, 'input' => $input, 'errors' => $errors]);
    }

    public function delete()
    {
        requireLogin();
        postOnly();
        requireCsrf();
        $id = positiveId(isset($_POST['id']) ? $_POST['id'] : null);
        $model = new Enrolment();
        $enrolment = $model->find($id);
        if ($enrolment === null) {
            notFound();
        }
        if (currentUser()['role'] !== 'admin' && (int) $enrolment['student_id'] !== (int) currentUser()['user_id']) {
            http_response_code(403);
            render('error', ['pageTitle' => 'Access denied', 'message' => 'You cannot delete another student’s enrolment.']);
            return;
        }
        $model->delete($id);
        flash('success', 'Enrolment removed.');
        redirect('enrolments');
    }
}
