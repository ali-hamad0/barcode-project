<?php
// JSON headers (fine to keep here)
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
  http_response_code(200);
  exit;
}

// DB settings
$DB_HOST = "localhost";
$DB_PORT = 3307;
$DB_NAME = "project_db";
$DB_USER = "root";
$DB_PASS = "NewPass123!";
