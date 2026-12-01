<?php
class AuthController
{
    public function login()
    {
        if (currentUser() !== null) {
            redirect('courses');
        }

        $errors = [];
        $input = ['identity' => '', 'password' => ''];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            requireCsrf();
            $input['identity'] = trim(postString('identity'));
            $input['password'] = postString('password');
            if ($input['identity'] === '' || $input['password'] === '') {
                $errors['form'] = 'Enter your username or email and password.';
            } else {
                $user = (new User())->findForLogin($input['identity']);
                if ($user === null || !password_verify($input['password'], $user['password_hash'])) {
                    $errors['form'] = 'The username/email or password is incorrect.';
                } else {
                    session_regenerate_id(true);
                    $_SESSION['user'] = [
                        'user_id' => (int) $user['user_id'],
                        'username' => $user['username'],
                        'email' => $user['email'],
                        'role' => $user['role'],
                    ];
                    flash('success', 'Welcome back, ' . $user['username'] . '.');
                    redirect('courses');
                }
            }
        }

        render('auth/login', ['pageTitle' => 'Sign in', 'errors' => $errors, 'input' => $input]);
    }

    public function register()
    {
        if (currentUser() !== null) {
            redirect('courses');
        }

        $input = ['username' => '', 'email' => '', 'password' => ''];
        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            requireCsrf();
            $input = [
                'username' => trim(postString('username')),
                'email' => trim(postString('email')),
                'password' => postString('password'),
                'role' => 'student',
            ];
            $errors = Validator::user($input, true);
            if (!$errors && (new User())->usernameOrEmailExists($input['username'], $input['email'])) {
                $errors['username'] = 'That username or email is already registered.';
            }
            if (!$errors) {
                (new User())->create($input);
                flash('success', 'Your student account is ready. Please sign in.');
                redirect('login');
            }
        }

        render('auth/register', ['pageTitle' => 'Create student account', 'errors' => $errors, 'input' => $input]);
    }

    public function logout()
    {
        postOnly();
        requireLogin();
        requireCsrf();
        unset($_SESSION['user']);
        session_regenerate_id(true);
        flash('success', 'You have signed out.');
        redirect('login');
    }
}
