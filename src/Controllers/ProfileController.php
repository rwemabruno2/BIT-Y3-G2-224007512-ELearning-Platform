<?php
class ProfileController
{
    public function edit()
    {
        requireLogin();
        $userId = (int) currentUser()['user_id'];
        $userModel = new User();
        $record = $userModel->findWithPassword($userId);
        if ($record === null) {
            notFound();
        }

        $input = ['username' => $record['username'], 'email' => $record['email']];
        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            requireCsrf();
            $input = ['username' => trim(postString('username')), 'email' => trim(postString('email'))];
            $newPassword = postString('new_password');
            $confirmation = postString('password_confirmation');
            $currentPassword = postString('current_password');
            $errors = Validator::user([
                'username' => $input['username'],
                'email' => $input['email'],
                'role' => $record['role'],
                'password' => $newPassword,
            ], false);

            if ($currentPassword === '') {
                $errors['current_password'] = 'Enter your current password to save account changes.';
            } elseif (!password_verify($currentPassword, $record['password_hash'])) {
                $errors['current_password'] = 'The current password is incorrect.';
            }
            if ($newPassword !== $confirmation) {
                $errors['password_confirmation'] = 'The new password confirmation does not match.';
            }
            if (!$errors && $userModel->usernameOrEmailExists($input['username'], $input['email'], $userId)) {
                $errors['username'] = 'That username or email is already in use.';
            }
            if (!$errors) {
                $userModel->updateCredentials($userId, $input, $newPassword);
                $_SESSION['user']['username'] = $input['username'];
                $_SESSION['user']['email'] = $input['email'];
                flash('success', 'Your account details have been updated.');
                redirect('profile');
            }
        }

        render('profile/edit', [
            'pageTitle' => 'Account settings',
            'input' => $input,
            'errors' => $errors,
            'role' => $record['role'],
        ]);
    }
}
