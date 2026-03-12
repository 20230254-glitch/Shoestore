<?php
require_once __DIR__ . '/../app/core/bootstrap.php';
require_once ROOT_PATH . '/app/controllers/OrderController.php';
(new OrderController())->index();
