<?php
/**
 * Diagnostic Script for Job Application System
 * Upload this to your cPanel and access it via browser to check system status
 */

header("Content-Type: application/json");
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

$results = [
    "timestamp" => date("Y-m-d H:i:s"),
    "checks" => []
];

// Check 1: PHP Version
$results["checks"]["php_version"] = [
    "status" => version_compare(PHP_VERSION, '7.4.0', '>=') ? "OK" : "FAIL",
    "value" => PHP_VERSION,
    "message" => version_compare(PHP_VERSION, '7.4.0', '>=') ? "PHP version is compatible" : "PHP 7.4+ required"
];

// Check 2: Required PHP Extensions
$required_extensions = ['pdo', 'pdo_mysql', 'fileinfo', 'mbstring'];
$missing_extensions = [];
foreach ($required_extensions as $ext) {
    if (!extension_loaded($ext)) {
        $missing_extensions[] = $ext;
    }
}
$results["checks"]["php_extensions"] = [
    "status" => empty($missing_extensions) ? "OK" : "FAIL",
    "missing" => $missing_extensions,
    "message" => empty($missing_extensions) ? "All required extensions loaded" : "Missing extensions: " . implode(", ", $missing_extensions)
];

// Check 3: Database Connection
try {
    require_once dirname(__DIR__) . '/config/database.php';
    $database = new Database();
    $conn = $database->getConnection();
    
    if ($conn) {
        $results["checks"]["database_connection"] = [
            "status" => "OK",
            "message" => "Database connection successful"
        ];
        
        // Check 4: job_applications table exists
        try {
            // Detect database type
            $driver = $conn->getAttribute(PDO::ATTR_DRIVER_NAME);
            
            if ($driver === 'mysql') {
                $stmt = $conn->query("SHOW TABLES LIKE 'job_applications'");
                $tableExists = $stmt->rowCount() > 0;
            } else {
                // PostgreSQL
                $stmt = $conn->prepare("SELECT EXISTS (SELECT FROM information_schema.tables WHERE table_name = 'job_applications')");
                $stmt->execute();
                $tableExists = $stmt->fetchColumn();
            }
            
            $results["checks"]["job_applications_table"] = [
                "status" => $tableExists ? "OK" : "FAIL",
                "message" => $tableExists ? "Table exists" : "Table 'job_applications' does not exist - please create it"
            ];
            
            if ($tableExists) {
                // Check table structure
                if ($driver === 'mysql') {
                    $stmt = $conn->query("DESCRIBE job_applications");
                    $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
                } else {
                    // PostgreSQL
                    $stmt = $conn->query("SELECT column_name FROM information_schema.columns WHERE table_name = 'job_applications'");
                    $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
                }
                $results["checks"]["table_structure"] = [
                    "status" => "INFO",
                    "columns" => $columns,
                    "database_type" => $driver
                ];
            }
        } catch (PDOException $e) {
            $results["checks"]["job_applications_table"] = [
                "status" => "FAIL",
                "message" => "Error checking table: " . $e->getMessage()
            ];
        }
    } else {
        $results["checks"]["database_connection"] = [
            "status" => "FAIL",
            "message" => "Failed to establish database connection"
        ];
    }
} catch (Exception $e) {
    $results["checks"]["database_connection"] = [
        "status" => "FAIL",
        "message" => "Database error: " . $e->getMessage()
    ];
}

// Check 5: PHPMailer Library
$phpmailer_path = dirname(__DIR__) . '/lib/PHPMailer/PHPMailer.php';
$results["checks"]["phpmailer"] = [
    "status" => file_exists($phpmailer_path) ? "OK" : "FAIL",
    "path" => $phpmailer_path,
    "message" => file_exists($phpmailer_path) ? "PHPMailer found" : "PHPMailer not found - email sending will fail"
];

// Check 6: Upload Directory
$upload_dir = dirname(__DIR__) . '/uploads/resumes/';
$dir_exists = is_dir($upload_dir);
$dir_writable = $dir_exists && is_writable($upload_dir);

$results["checks"]["upload_directory"] = [
    "status" => ($dir_exists && $dir_writable) ? "OK" : "FAIL",
    "path" => $upload_dir,
    "exists" => $dir_exists,
    "writable" => $dir_writable,
    "message" => !$dir_exists ? "Directory does not exist" : (!$dir_writable ? "Directory not writable" : "Directory ready")
];

// Check 7: File Upload Settings
$max_upload = ini_get('upload_max_filesize');
$max_post = ini_get('post_max_size');
$results["checks"]["upload_settings"] = [
    "status" => "INFO",
    "upload_max_filesize" => $max_upload,
    "post_max_size" => $max_post,
    "message" => "Max upload: $max_upload, Max POST: $max_post"
];

// Check 8: Environment Variables
$env_file = dirname(__DIR__) . '/.env';
$results["checks"]["environment"] = [
    "status" => file_exists($env_file) ? "OK" : "WARNING",
    "env_file_exists" => file_exists($env_file),
    "db_host_set" => !empty(getenv('DB_HOST')),
    "db_name_set" => !empty(getenv('DB_NAME')),
    "db_user_set" => !empty(getenv('DB_USER')),
    "message" => file_exists($env_file) ? "Environment file found" : "No .env file - using default environment"
];

// Summary
$failed_checks = 0;
$warnings = 0;
foreach ($results["checks"] as $check) {
    if ($check["status"] === "FAIL") $failed_checks++;
    if ($check["status"] === "WARNING") $warnings++;
}

$results["summary"] = [
    "total_checks" => count($results["checks"]),
    "failed" => $failed_checks,
    "warnings" => $warnings,
    "overall_status" => $failed_checks === 0 ? "READY" : "NEEDS_ATTENTION"
];

echo json_encode($results, JSON_PRETTY_PRINT);
?>
