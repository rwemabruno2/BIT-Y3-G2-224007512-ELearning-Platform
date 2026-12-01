<?php
class UserController
{
    public function index()
    {
        requireRole(['admin']);
        render('users/index', ['pageTitle' => 'Users', 'users' => (new User())->all()]);
    }

    public function create()
    {
        requireRole(['admin']);
        $input = ['username' => '', 'email' => '', 'role' => 'student', 'password' => ''];
        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            requireCsrf();
            $input = $this->userInput();
            $errors = Validator::user($input, true);
            if (!$errors && (new User())->usernameOrEmailExists($input['username'], $input['email'])) {
                $errors['username'] = 'That username or email is already in use.';
            }
            if (!$errors) {
                (new User())->create($input);
                flash('success', 'User created.');
                redirect('users');
            }
        }
        render('users/form', ['pageTitle' => 'Add user', 'input' => $input, 'errors' => $errors, 'formAction' => 'user-new', 'isEdit' => false]);
    }

    public function edit()
    {
        requireRole(['admin']);
        $id = positiveId(isset($_GET['id']) ? $_GET['id'] : null);
        $userModel = new User();
        $record = $userModel->find($id);
        if ($record === null) {
            notFound();
        }
        $input = ['username' => $record['username'], 'email' => $record['email'], 'role' => $record['role'], 'password' => ''];
        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            requireCsrf();
            $input = $this->userInput();
            $errors = Validator::user($input, false);
            if (!$errors && $userModel->usernameOrEmailExists($input['username'], $input['email'], $id)) {
                $errors['username'] = 'That username or email is already in use.';
            }
            if ($id === (int) currentUser()['user_id'] && $input['role'] !== 'admin') {
                $errors['role'] = 'You cannot remove your own administrator role.';
            }
            if (!$errors) {
                $userModel->update($id, $input);
                if ($id === (int) currentUser()['user_id']) {
                    $_SESSION['user']['username'] = $input['username'];
                    $_SESSION['user']['email'] = $input['email'];
                }
                flash('success', 'User updated.');
                redirect('users');
            }
        }
        render('users/form', ['pageTitle' => 'Edit user', 'input' => $input, 'errors' => $errors, 'formAction' => 'user-edit', 'recordId' => $id, 'isEdit' => true]);
    }

    public function delete()
    {
        requireRole(['admin']);
        postOnly();
        requireCsrf();
        $id = positiveId(isset($_POST['id']) ? $_POST['id'] : null);
        if ($id === (int) currentUser()['user_id']) {
            flash('error', 'You cannot delete your own account while signed in.');
            redirect('users');
        }
        try {
            $deleted = (new User())->delete($id);
            flash($deleted ? 'success' : 'error', $deleted ? 'User deleted.' : 'User not found.');
        } catch (PDOException $exception) {
            if ($exception->getCode() !== '23000') {
                throw $exception;
            }
            flash('error', 'This user is referenced by a course or enrolment and cannot be deleted.');
        }
        redirect('users');
    }

    private function userInput()
    {
        return [
            'username' => trim(postString('username')),
            'email' => trim(postString('email')),
            'role' => postString('role'),
            'password' => postString('password'),
        ];
    }
}
