<?php
class Validator
{
    public static function user(array $data, $passwordRequired)
    {
        $errors = [];
        $username = trim(isset($data['username']) ? $data['username'] : '');
        $email = trim(isset($data['email']) ? $data['email'] : '');
        $password = isset($data['password']) ? $data['password'] : '';
        $role = isset($data['role']) ? $data['role'] : 'student';

        if (!preg_match('/^[A-Za-z0-9_.-]{3,40}$/', $username)) {
            $errors['username'] = 'Use 3–40 letters, numbers, dots, underscores or hyphens.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254) {
            $errors['email'] = 'Enter a valid email address.';
        }
        if ($passwordRequired && strlen($password) < 8) {
            $errors['password'] = 'Use at least 8 characters.';
        } elseif (!$passwordRequired && $password !== '' && strlen($password) < 8) {
            $errors['password'] = 'Use at least 8 characters or leave this blank to keep the current password.';
        }
        if (!in_array($role, ['admin', 'instructor', 'student'], true)) {
            $errors['role'] = 'Choose a valid role.';
        }
        return $errors;
    }

    public static function course(array $data)
    {
        $errors = [];
        $title = trim(isset($data['title']) ? $data['title'] : '');
        $description = trim(isset($data['description']) ? $data['description'] : '');
        $price = isset($data['price']) ? $data['price'] : '';
        if (strlen($title) < 3 || strlen($title) > 150) {
            $errors['title'] = 'Course title must be between 3 and 150 characters.';
        }
        if ($description === '' || strlen($description) > 10000) {
            $errors['description'] = 'Description is required and must be at most 10,000 characters.';
        }
        if (!is_numeric($price) || (float) $price < 0 || (float) $price > 999999.99) {
            $errors['price'] = 'Enter a price from 0 to 999999.99.';
        }
        return $errors;
    }

    public static function lesson(array $data)
    {
        $errors = [];
        $title = trim(isset($data['title']) ? $data['title'] : '');
        $content = trim(isset($data['content']) ? $data['content'] : '');
        $order = filter_var(isset($data['order_no']) ? $data['order_no'] : null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if (strlen($title) < 2 || strlen($title) > 150) {
            $errors['title'] = 'Lesson title must be between 2 and 150 characters.';
        }
        if ($content === '' || strlen($content) > 20000) {
            $errors['content'] = 'Lesson content is required and must be at most 20,000 characters.';
        }
        if ($order === false) {
            $errors['order_no'] = 'Order must be a positive whole number.';
        }
        return $errors;
    }

    public static function enrolment(array $data)
    {
        $progress = filter_var(isset($data['progress_pct']) ? $data['progress_pct'] : null, FILTER_VALIDATE_INT);
        if ($progress === false || $progress < 0 || $progress > 100) {
            return ['progress_pct' => 'Progress must be a whole number from 0 to 100.'];
        }
        return [];
    }
}
