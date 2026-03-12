<?php
if (!defined('ROOT_PATH')) require_once __DIR__ . '/../../config/app.php';

abstract class Controller {
    protected function redirect($url, $statusCode = 302) {
        if (strpos($url, 'http') !== 0) {
            $url = BASE_URL . '/' . ltrim($url, '/');
        }
        header('Location: ' . $url, true, $statusCode);
        exit;
    }
}
