<?php
/**
 * Authentication middleware for protected routes.
 */
class AuthMiddleware
{
    public function handle(): void
    {
        Auth::startSession();
        if (!Auth::check()) {
            if (str_starts_with($_SERVER['REQUEST_URI'] ?? '', '/api/')) {
                http_response_code(401);
                header('Content-Type: application/json');
                echo json_encode(['error' => 'Unauthorized']);
                exit;
            }
            Helpers::redirect(Helpers::baseUrl('login'));
        }
    }
}

/**
 * CSRF protection middleware for state-changing requests.
 */
class CsrfMiddleware
{
    public function handle(): void
    {
        if (in_array($_SERVER['REQUEST_METHOD'], ['POST', 'PUT', 'DELETE', 'PATCH'], true)) {
            $token = $_POST['csrf_token'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
            if (!Helpers::verifyCsrf($token)) {
                http_response_code(419);
                if (str_starts_with($_SERVER['REQUEST_URI'] ?? '', '/api/')) {
                    header('Content-Type: application/json');
                    echo json_encode(['error' => 'CSRF token mismatch']);
                } else {
                    echo "CSRF token mismatch.";
                }
                exit;
            }
        }
    }
}
