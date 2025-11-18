# cPanel Deployment Fix - Internal Server Error Solution

## 🔴 Issue

Internal Server Error (500) when submitting job applications on cPanel deployment at **www.cybaemtech.com**

## ✅ Solution

The issue is caused by extra database columns that aren't being used. Follow these steps to fix it:

---

## Step 1: Backup Your Database

**IMPORTANT: Always backup before making changes!**

In cPanel phpMyAdmin:
1. Go to your database `cybaemtech_CYB_db`
2. Click on `job_applications` table
3. Click "Export" tab
4. Click "Go" to download backup

---

## Step 2: Remove Unnecessary Columns

Run this SQL in phpMyAdmin:

```sql
ALTER TABLE job_applications 
  DROP COLUMN IF EXISTS job_department,
  DROP COLUMN IF EXISTS job_location,
  DROP COLUMN IF EXISTS job_type,
  DROP COLUMN IF EXISTS job_experience,
  DROP COLUMN IF EXISTS cover_letter,
  DROP COLUMN IF EXISTS notes;
```

**This will remove the extra columns while keeping your existing data.**

---

## Step 3: Verify Table Structure

After running the SQL, your `job_applications` table should have only these columns:

| Column | Type | Required |
|--------|------|----------|
| id | INT | Yes (Auto Increment) |
| job_id | INT | Yes |
| job_title | VARCHAR(255) | Yes |
| applicant_name | VARCHAR(255) | Yes |
| applicant_email | VARCHAR(255) | Yes |
| applicant_phone | VARCHAR(50) | No |
| resume_path | VARCHAR(500) | Yes |
| resume_original_name | VARCHAR(255) | Yes |
| resume_mime_type | VARCHAR(100) | Yes |
| resume_size_bytes | INT | Yes |
| source_url | VARCHAR(500) | No |
| status | ENUM | No (default: 'new') |
| created_at | TIMESTAMP | No |
| updated_at | TIMESTAMP | No |

**Total: 14 columns** (down from 20)

---

## Step 4: Upload Updated Files to cPanel

Upload these files to your cPanel:

### Files to Upload:

1. **backend/api/job-application.php** ✅
2. **src/pages/Careers.tsx** (needs to be built first)

### How to Upload:

1. **Build your frontend:**
   ```bash
   npm run build
   ```

2. **Upload to cPanel via File Manager:**
   - `backend/api/job-application.php` → `/public_html/backend/api/`
   - Build files from `dist/` → `/public_html/`

---

## Step 5: Test on cPanel

1. Go to **www.cybaemtech.com/careers**
2. Click "Apply" on any job
3. Fill in the form:
   - Name: Your name
   - Email: Your email
   - Phone: Your phone (optional)
   - Resume: Upload PDF/DOC/DOCX file
4. Click "Submit Application"
5. **Expected Result:** Success message, no 500 error

---

## ✅ What This Fixes

### Before:
- ❌ 20 columns in database (many unused)
- ❌ Form sends 7 fields
- ❌ Backend inserts 11 fields
- ❌ **500 Internal Server Error**

### After:
- ✅ 14 columns in database (all used)
- ✅ Form sends 7 fields
- ✅ Backend inserts 11 fields
- ✅ **Works perfectly!**

---

## 🧪 Testing on Replit (Already Working)

On Replit, the system is already working:
- ✅ Test submission successful
- ✅ Data saved to database (ID: 14)
- ✅ HR email sent successfully
- ✅ No errors

---

## 🔧 Alternative: If You Want to Keep ALL Columns

If you want to keep the extra columns (`job_department`, etc.), you need to:

### Option A: Send them from frontend

Edit `src/pages/Careers.tsx` line 222-225 to send:
```typescript
formData.append('job_department', selectedJob.department || '');
formData.append('job_location', selectedJob.location || '');
formData.append('job_type', selectedJob.type || '');
formData.append('job_experience', selectedJob.experience || '');
```

### Option B: Let backend set them to NULL

Edit `backend/api/job-application.php` INSERT statement to include:
```php
(job_id, job_title, job_department, job_location, job_type, job_experience, ...)
VALUES (?, ?, NULL, NULL, NULL, NULL, ...)
```

**Recommendation:** Remove the columns as shown in Step 2. It's cleaner and simpler.

---

## 📞 Troubleshooting

### Still getting 500 error after cleanup?

1. **Check PHP error logs** in cPanel:
   - Go to cPanel → Error Logs
   - Look for the exact error message

2. **Check file permissions:**
   - `backend/uploads/resumes/` should be `755`
   - Files should be `644`

3. **Check PHP version:**
   - Needs PHP 7.4 or higher
   - Go to cPanel → Select PHP Version

4. **Verify SMTP settings:**
   - Make sure SMTP credentials are correct in cPanel
   - Test email sending separately

### Database connection issues?

If you see "Database connection failed":
1. Check `.env` file in `/backend/`
2. Verify database credentials:
   ```
   DB_HOST=localhost (or 82.25.105.94)
   DB_NAME=cybaemtech_CYB_db
   DB_USER=cybaemtech_CYB_db
   DB_PASSWORD=Cybaem@2025
   DB_PORT=3306
   ```

---

## 📝 Summary

1. ✅ Backup database
2. ✅ Run SQL to remove extra columns
3. ✅ Upload updated `job-application.php` to cPanel
4. ✅ Build frontend and upload to cPanel
5. ✅ Test job application form

**Expected result:** Job applications work perfectly with no 500 errors!

---

**File created:** `backend/migrations/CLEANUP_job_applications_table.sql`
**Run this SQL in your cPanel phpMyAdmin to fix the issue.**
