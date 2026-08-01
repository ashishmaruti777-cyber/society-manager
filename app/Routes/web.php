<?php

// --- Auth routes (public) ---
$router->get('/login', [AuthController::class, 'loginForm']);
$router->post('/login', [AuthController::class, 'login']);
$router->get('/logout', [AuthController::class, 'logout']);
$router->get('/forgot', [AuthController::class, 'forgotForm']);
$router->post('/forgot', [AuthController::class, 'forgot']);
$router->post('/reset', [AuthController::class, 'reset']);
$router->get('/otp-login', [AuthController::class, 'otpLoginForm']);
$router->post('/otp-login', [AuthController::class, 'otpLogin']);

// --- Protected routes ---
$router->get('/dashboard', [DashboardController::class, 'index'], [AuthMiddleware::class]);

// Societies
$router->get('/societies', [SocietyController::class, 'index'], [AuthMiddleware::class]);
$router->get('/societies/create', [SocietyController::class, 'create'], [AuthMiddleware::class]);
$router->post('/societies/store', [SocietyController::class, 'store'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->get('/societies/edit/{id}', [SocietyController::class, 'edit'], [AuthMiddleware::class]);
$router->post('/societies/update', [SocietyController::class, 'update'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->get('/societies/delete/{id}', [SocietyController::class, 'delete'], [AuthMiddleware::class, CsrfMiddleware::class]);

// Blocks / Towers
$router->get('/blocks', [BlockController::class, 'index'], [AuthMiddleware::class]);
$router->post('/blocks/store', [BlockController::class, 'store'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->get('/blocks/edit/{id}', [BlockController::class, 'edit'], [AuthMiddleware::class]);
$router->post('/blocks/update/{id}', [BlockController::class, 'update'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->get('/blocks/delete/{id}', [BlockController::class, 'delete'], [AuthMiddleware::class]);

// Floors
$router->get('/floors', [FloorController::class, 'index'], [AuthMiddleware::class]);
$router->post('/floors/store', [FloorController::class, 'store'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->get('/floors/edit/{id}', [FloorController::class, 'edit'], [AuthMiddleware::class]);
$router->post('/floors/update/{id}', [FloorController::class, 'update'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->get('/floors/delete/{id}', [FloorController::class, 'delete'], [AuthMiddleware::class]);

// Flats
$router->get('/flats', [FlatController::class, 'index'], [AuthMiddleware::class]);
$router->post('/flats/store', [FlatController::class, 'store'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->get('/flats/edit/{id}', [FlatController::class, 'edit'], [AuthMiddleware::class]);
$router->post('/flats/update/{id}', [FlatController::class, 'update'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->get('/flats/delete/{id}', [FlatController::class, 'delete'], [AuthMiddleware::class]);

// Residents
$router->get('/residents', [ResidentController::class, 'index'], [AuthMiddleware::class]);
$router->post('/residents/store', [ResidentController::class, 'store'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->get('/residents/edit/{id}', [ResidentController::class, 'edit'], [AuthMiddleware::class]);
$router->post('/residents/update/{id}', [ResidentController::class, 'update'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->get('/residents/delete/{id}', [ResidentController::class, 'delete'], [AuthMiddleware::class, CsrfMiddleware::class]);

// Staff
$router->get('/staff', [StaffController::class, 'index'], [AuthMiddleware::class]);
$router->post('/staff/store', [StaffController::class, 'store'], [AuthMiddleware::class, CsrfMiddleware::class]);

// Visitors
$router->get('/visitors', [VisitorController::class, 'index'], [AuthMiddleware::class]);
$router->post('/visitors/store', [VisitorController::class, 'store'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->get('/visitors/exit/{id}', [VisitorController::class, 'exitVisitor'], [AuthMiddleware::class]);

// Vehicles
$router->get('/vehicles', [VehicleController::class, 'index'], [AuthMiddleware::class]);
$router->post('/vehicles/store', [VehicleController::class, 'store'], [AuthMiddleware::class, CsrfMiddleware::class]);

// Complaints
$router->get('/complaints', [ComplaintController::class, 'index'], [AuthMiddleware::class]);
$router->post('/complaints/store', [ComplaintController::class, 'store'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/complaints/update', [ComplaintController::class, 'update'], [AuthMiddleware::class, CsrfMiddleware::class]);

// Finance
$router->get('/finance', [FinanceController::class, 'index'], [AuthMiddleware::class]);
$router->post('/finance/bill/generate', [FinanceController::class, 'generateBills'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/finance/payment', [FinanceController::class, 'recordPayment'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->get('/finance/receipt/{id}', [FinanceController::class, 'paymentReceipt'], [AuthMiddleware::class]);

// Notices
$router->get('/notices', [NoticeController::class, 'index'], [AuthMiddleware::class]);
$router->post('/notices/store', [NoticeController::class, 'store'], [AuthMiddleware::class, CsrfMiddleware::class]);

// Bookings
$router->get('/bookings', [BookingController::class, 'index'], [AuthMiddleware::class]);
$router->post('/bookings/store', [BookingController::class, 'store'], [AuthMiddleware::class, CsrfMiddleware::class]);

// Documents
$router->get('/documents', [DocumentController::class, 'index'], [AuthMiddleware::class]);
$router->post('/documents/upload', [DocumentController::class, 'upload'], [AuthMiddleware::class, CsrfMiddleware::class]);

// Reports
$router->get('/reports', [ReportController::class, 'index'], [AuthMiddleware::class]);
$router->get('/reports/export/{type}', [ReportController::class, 'export'], [AuthMiddleware::class]);

// Backup
$router->get('/backup', [BackupController::class, 'index'], [AuthMiddleware::class]);
$router->post('/backup/run', [BackupController::class, 'run'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/backup/auto-save', [BackupController::class, 'saveAuto'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->get('/backup/download/{file}', [BackupController::class, 'download'], [AuthMiddleware::class]);
$router->post('/backup/delete', [BackupController::class, 'delete'], [AuthMiddleware::class, CsrfMiddleware::class]);

// Users & Roles
$router->get('/users', [UserController::class, 'index'], [AuthMiddleware::class]);
$router->post('/users/store', [UserController::class, 'store'], [AuthMiddleware::class, CsrfMiddleware::class]);

// Settings
$router->get('/settings', [SettingController::class, 'index'], [AuthMiddleware::class]);
$router->post('/settings/save', [SettingController::class, 'save'], [AuthMiddleware::class, CsrfMiddleware::class]);

// API docs (HTML)
$router->get('/api-docs', [ApiDocController::class, 'index'], [AuthMiddleware::class]);
