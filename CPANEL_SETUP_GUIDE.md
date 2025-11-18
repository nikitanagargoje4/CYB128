# cPanel Setup Guide for Job Applications

## Step 1: Create the job_applications Table

1. Log into your cPanel
2. Go to **phpMyAdmin**
3. Select your database
4. Click on the **SQL** tab
5. Run this SQL command:

```sql
CREATE TABLE IF NOT EXISTS job_applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    job_id INT NOT NULL,
    job_title VARCHAR(255) NOT NULL,
    applicant_name VARCHAR(255) NOT NULL,
    applicant_email VARCHAR(255) NOT NULL,
    applicant_phone VARCHAR(50) DEFAULT NULL,
    resume_path VARCHAR(500) NOT NULL,
    resume_original_name VARCHAR(255) NOT NULL,
    resume_mime_type VARCHAR(100) NOT NULL,
    resume_size_bytes INT NOT NULL,
    cover_letter TEXT DEFAULT NULL,
    source_url VARCHAR(500) DEFAULT NULL,
    status ENUM('new', 'reviewed', 'archived') DEFAULT 'new',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_job_created (job_id, created_at),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

**Note:** I removed the FOREIGN KEY constraint to avoid errors if the `jobs` table structure is different.

## Step 2: Create Required Directories

Using cPanel File Manager or FTP, create these directories:

1. `backend/uploads/` (if not exists)
2. `backend/uploads/resumes/` (if not exists)

Set permissions to **755** for these directories.

## Step 3: Update Backend Files

Upload these updated files from your Replit project to cPanel:

1. **backend/api/job-application.php** (Fixed version with error handling)
2. **backend/api/contact.php** (Fixed version)

## Step 4: Check Error Logs

After uploading, if you still get errors:

1. In cPanel, go to **Metrics** → **Errors**
2. Check the error log for detailed PHP errors
3. Look for messages about:
   - Database connection failures
   - Missing PHPMailer files
   - File permission errors

## Step 5: Test the Application

1. Go to your careers page
2. Fill out the application form
3. Submit
4. Check the error logs if it fails

## Common Issues and Solutions

### Issue: "Class 'PHPMailer\PHPMailer\PHPMailer' not found"
**Solution:** Make sure the `backend/lib/PHPMailer/` directory exists with all PHPMailer files.

### Issue: "Failed to save resume file"
**Solution:** Check that `backend/uploads/resumes/` exists and has write permissions (755).

### Issue: "Database connection failed"
**Solution:** Verify your `.env` file has correct database credentials:
```
DB_HOST=localhost
DB_NAME=your_database_name
DB_USER=your_database_user
DB_PASSWORD=your_database_password
DB_PORT=3306
```

### Issue: Still getting HTML errors
**Solution:** Make sure you uploaded the LATEST version of `backend/api/job-application.php` which has `ini_set('display_errors', 0)` on line 43.
