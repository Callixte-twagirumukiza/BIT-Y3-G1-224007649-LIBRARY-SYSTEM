<?php

declare(strict_types=1);

$config = require dirname(__DIR__) . '/config/app.php';

require_once __DIR__ . '/helpers/functions.php';
require_once __DIR__ . '/errors.php';

prepare_session();

require_once __DIR__ . '/models/base_model.php';
require_once __DIR__ . '/models/user.php';
require_once __DIR__ . '/models/student.php';
require_once __DIR__ . '/models/book.php';
require_once __DIR__ . '/models/borrowing.php';
require_once __DIR__ . '/models/dashboard_model.php';
require_once __DIR__ . '/controllers/base_controller.php';
require_once __DIR__ . '/controllers/test_controller.php';
require_once __DIR__ . '/controllers/auth_controller.php';
require_once __DIR__ . '/controllers/registration_controller.php';
require_once __DIR__ . '/controllers/student_controller.php';
require_once __DIR__ . '/controllers/student_portal_controller.php';
require_once __DIR__ . '/controllers/book_controller.php';
require_once __DIR__ . '/controllers/borrowing_controller.php';
require_once __DIR__ . '/controllers/dashboard_controller.php';
require_once __DIR__ . '/controllers/api_controller.php';
require_once __DIR__ . '/services/autoservice.php';
require_once __DIR__ . '/services/student_registration_service.php';
require_once __DIR__ . '/services/studentservice.php';
require_once __DIR__ . '/services/bookservice.php';
require_once __DIR__ . '/services/borrowingservice.php';
require_once __DIR__ . '/middleware/automiddleware.php';
require_once __DIR__ . '/routing.php';
