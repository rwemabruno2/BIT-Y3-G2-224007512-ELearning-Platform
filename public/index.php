<?php
error_reporting(E_ALL);
ini_set('display_errors', '0');

$isHttps = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== '' && $_SERVER['HTTPS'] !== 'off';
ini_set('session.use_strict_mode', '1');
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => $isHttps,
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

require __DIR__ . '/../src/Support/helpers.php';
require __DIR__ . '/../src/Support/Database.php';
require __DIR__ . '/../src/Services/Validator.php';
require __DIR__ . '/../src/Models/User.php';
require __DIR__ . '/../src/Models/Course.php';
require __DIR__ . '/../src/Models/Lesson.php';
require __DIR__ . '/../src/Models/Enrolment.php';
require __DIR__ . '/../src/Controllers/AuthController.php';
require __DIR__ . '/../src/Controllers/ProfileController.php';
require __DIR__ . '/../src/Controllers/UserController.php';
require __DIR__ . '/../src/Controllers/CourseController.php';
require __DIR__ . '/../src/Controllers/LessonController.php';
require __DIR__ . '/../src/Controllers/EnrolmentController.php';
require __DIR__ . '/../src/Controllers/ApiController.php';

$routes = [
    'courses' => [CourseController::class, 'index'],
    'course' => [CourseController::class, 'show'],
    'course-new' => [CourseController::class, 'create'],
    'course-edit' => [CourseController::class, 'edit'],
    'course-delete' => [CourseController::class, 'delete'],
    'lesson-new' => [LessonController::class, 'create'],
    'lesson-edit' => [LessonController::class, 'edit'],
    'lesson-delete' => [LessonController::class, 'delete'],
    'enrolments' => [EnrolmentController::class, 'index'],
    'enrolment-store' => [EnrolmentController::class, 'store'],
    'enrolment-edit' => [EnrolmentController::class, 'edit'],
    'enrolment-delete' => [EnrolmentController::class, 'delete'],
    'users' => [UserController::class, 'index'],
    'user-new' => [UserController::class, 'create'],
    'user-edit' => [UserController::class, 'edit'],
    'user-delete' => [UserController::class, 'delete'],
    'login' => [AuthController::class, 'login'],
    'register' => [AuthController::class, 'register'],
    'logout' => [AuthController::class, 'logout'],
    'profile' => [ProfileController::class, 'edit'],
    'api-courses' => [ApiController::class, 'courseSearch'],
];

$route = isset($_GET['route']) ? getString('route') : 'courses';
if (!isset($routes[$route])) {
    notFound();
}

try {
    [$controllerClass, $method] = $routes[$route];
    (new $controllerClass())->$method();
} catch (Throwable $exception) {
    error_log((string) $exception);
    if ($route === 'api-courses') {
        http_response_code(500);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['message' => 'The course search is temporarily unavailable.']);
    } else {
        http_response_code(500);
        render('error', ['pageTitle' => 'Service unavailable', 'message' => 'The request could not be completed. Please try again later.']);
    }
}
