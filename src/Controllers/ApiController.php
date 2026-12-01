<?php
class ApiController
{
    public function courseSearch()
    {
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store');
        if (isset($_GET['search']) && !is_string($_GET['search'])) {
            http_response_code(400);
            echo json_encode(['message' => 'Search must be a text value.']);
            return;
        }
        $search = trim(getString('search'));
        if (strlen($search) > 100) {
            http_response_code(400);
            echo json_encode(['message' => 'Search must be 100 characters or fewer.']);
            return;
        }
        $courses = (new Course())->all($search);
        echo json_encode(['data' => $courses, 'meta' => ['count' => count($courses)]]);
    }
}
