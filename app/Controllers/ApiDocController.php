<?php
class ApiDocController extends Controller
{
    public function index(): void
    {
        $this->requireAuth();
        $endpoints = [
            ['method' => 'GET', 'path' => '/api/qr?text=...', 'desc' => 'Generate QR code image (returns data URI)'],
            ['method' => 'POST', 'path' => '/api/login', 'desc' => 'Authenticate with {email, password}'],
            ['method' => 'GET', 'path' => '/api/societies', 'desc' => 'List all societies'],
            ['method' => 'POST', 'path' => '/api/societies', 'desc' => 'Create a society'],
            ['method' => 'GET', 'path' => '/api/flats', 'desc' => 'List all flats'],
            ['method' => 'GET', 'path' => '/api/visitors', 'desc' => 'List visitors'],
            ['method' => 'POST', 'path' => '/api/visitors', 'desc' => 'Register a visitor entry'],
            ['method' => 'GET', 'path' => '/api/dashboard', 'desc' => 'Dashboard summary statistics'],
            ['method' => 'GET', 'path' => '/api/docs', 'desc' => 'Machine-readable API documentation'],
        ];
        $this->view('apidoc/index', ['title' => 'API Documentation', 'endpoints' => $endpoints]);
    }
}
