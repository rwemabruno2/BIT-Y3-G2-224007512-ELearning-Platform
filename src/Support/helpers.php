<?php
function h($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function getString($key)
{
    return isset($_GET[$key]) && is_string($_GET[$key]) ? $_GET[$key] : '';
}

function postString($key)
{
    return isset($_POST[$key]) && is_string($_POST[$key]) ? $_POST[$key] : '';
}

function url($route, array $parameters = [])
{
    return '?' . http_build_query(array_merge(['route' => $route], $parameters));
}

function redirect($route, array $parameters = [])
{
    header('Location: ' . url($route, $parameters), true, 303);
    exit;
}

function render($view, array $data = [])
{
    $viewPath = __DIR__ . '/../Views/' . $view . '.php';
    if (!is_file($viewPath)) {
        throw new RuntimeException('View not found: ' . $view);
    }

    extract($data, EXTR_SKIP);
    ob_start();
    require $viewPath;
    $content = ob_get_clean();
    $pageTitle = isset($pageTitle) ? $pageTitle : 'LearnSpace';
    require __DIR__ . '/../Views/layout.php';
}

function flash($type, $message)
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function takeFlashes()
{
    $messages = isset($_SESSION['flash']) ? $_SESSION['flash'] : [];
    unset($_SESSION['flash']);
    return $messages;
}

function csrfToken()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function validCsrf()
{
    return isset($_SESSION['csrf_token'], $_POST['csrf_token'])
        && is_string($_POST['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $_POST['csrf_token']);
}

function csrfField()
{
    return '<input type="hidden" name="csrf_token" value="' . h(csrfToken()) . '">';
}

function fieldError(array $errors, $field)
{
    return isset($errors[$field]) ? '<span class="field-error">' . h($errors[$field]) . '</span>' : '';
}

function currentUser()
{
    return isset($_SESSION['user']) ? $_SESSION['user'] : null;
}

function requireLogin()
{
    $sessionUser = currentUser();
    if ($sessionUser === null) {
        flash('error', 'Please sign in to continue.');
        redirect('login');
    }

    $user = (new User())->find($sessionUser['user_id']);
    if ($user === null) {
        unset($_SESSION['user']);
        session_regenerate_id(true);
        flash('error', 'Your account is no longer available. Please sign in again.');
        redirect('login');
    }

    $_SESSION['user'] = [
        'user_id' => (int) $user['user_id'],
        'username' => $user['username'],
        'email' => $user['email'],
        'role' => $user['role'],
    ];
}

function requireRole(array $roles)
{
    requireLogin();
    if (!in_array(currentUser()['role'], $roles, true)) {
        http_response_code(403);
        render('error', ['pageTitle' => 'Access denied', 'message' => 'You do not have permission to perform this action.']);
        exit;
    }
}

function postOnly()
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        header('Allow: POST');
        render('error', ['pageTitle' => 'Method not allowed', 'message' => 'This action requires a POST request.']);
        exit;
    }
}

function requireCsrf()
{
    if (!validCsrf()) {
        http_response_code(403);
        render('error', ['pageTitle' => 'Request rejected', 'message' => 'The form expired or its security token was invalid. Please go back and try again.']);
        exit;
    }
}

function positiveId($value)
{
    $id = is_string($value) || is_int($value)
        ? filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])
        : false;
    if ($id === false) {
        http_response_code(404);
        render('error', ['pageTitle' => 'Not found', 'message' => 'The requested record was not found.']);
        exit;
    }
    return (int) $id;
}

function notFound()
{
    http_response_code(404);
    render('error', ['pageTitle' => 'Not found', 'message' => 'The requested record was not found.']);
    exit;
}

function canManageCourse(array $course)
{
    $user = currentUser();
    return $user !== null && ($user['role'] === 'admin' || (int) $course['instructor_id'] === (int) $user['user_id']);
}
