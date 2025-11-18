<?php
// Test script to simulate job application submission
// This will help identify the exact error

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "Testing Job Application Submission\n";
echo "==================================\n\n";

// Create test data
$testData = [
    'job_id' => '1',
    'job_title' => 'Test Job Position',
    'applicant_name' => 'Test User',
    'applicant_email' => 'test@example.com',
    'applicant_phone' => '1234567890',
    'source_url' => 'http://test.com'
];

// Create a test file
$testFileName = sys_get_temp_dir() . '/test_resume.pdf';
file_put_contents($testFileName, 'Test PDF content');

// Simulate file upload
$_FILES['resume'] = [
    'name' => 'test_resume.pdf',
    'type' => 'application/pdf',
    'tmp_name' => $testFileName,
    'error' => UPLOAD_ERR_OK,
    'size' => filesize($testFileName)
];

// Simulate POST data
$_POST = $testData;
$_SERVER['REQUEST_METHOD'] = 'POST';

echo "Test data prepared:\n";
print_r($_POST);
echo "\nFile info:\n";
print_r($_FILES['resume']);

echo "\n\nAttempting to include job-application.php...\n";
echo "==================================\n\n";

try {
    ob_start();
    include 'api/job-application.php';
    $output = ob_get_clean();
    
    echo "Output from job-application.php:\n";
    echo $output;
    
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . "\n";
    echo "Line: " . $e->getLine() . "\n";
    echo "Trace:\n" . $e->getTraceAsString() . "\n";
}

// Cleanup
if (file_exists($testFileName)) {
    unlink($testFileName);
}
?>
