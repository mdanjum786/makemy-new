# Job Guarantee Courses Module - Documentation

## Overview
This module provides a complete Job Guarantee Courses management system with both admin panel functionality and dynamic frontend display.

## Features

✅ **Admin Panel Management**
- Full CRUD operations (Create, Read, Update, Delete)
- Course image upload with validation
- SEO optimization fields
- Placement guarantee tracking
- Refund policy management
- Feature list management (one per line)

✅ **Frontend Display**
- Dynamic grid view on homepage
- Individual course detail pages
- Course registration form with modal
- Responsive design
- Related courses suggestion
- Salary range display
- Duration and pricing information

## Installation & Setup

### 1. Run Database Migration

```bash
php artisan migrate
```

This will create the `job_guarantee_courses` table with all necessary fields.

### 2. Create Required Directory

```bash
mkdir -p public/assets/images/job-guarantee-courses
chmod 755 public/assets/images/job-guarantee-courses
```

### 3. Add Menu Item to Admin Dashboard (Optional)

Add this link to your admin navigation menu:
```html
<li class="nav-item">
    <a href="{{ route('admin.job-guarantee-course.index') }}" class="nav-link">
        <i class="fas fa-graduation-cap"></i>
        <p>Job Guarantee Courses</p>
    </a>
</li>
```

## Database Schema

```sql
CREATE TABLE job_guarantee_courses (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) UNIQUE NOT NULL,
    slug VARCHAR(255) UNIQUE NOT NULL,
    description LONGTEXT,
    features JSON,
    duration_days INT,
    salary_range_min DECIMAL(10, 2),
    salary_range_max DECIMAL(10, 2),
    fees DECIMAL(10, 2),
    online_fees DECIMAL(10, 2),
    offline_fees DECIMAL(10, 2),
    is_refundable BOOLEAN DEFAULT TRUE,
    refund_condition TEXT,
    target_audience TEXT,
    placement_guarantee BOOLEAN DEFAULT TRUE,
    feature_image VARCHAR(255),
    status BOOLEAN DEFAULT TRUE,
    sort_order INT DEFAULT 0,
    meta_title VARCHAR(255),
    meta_keywords VARCHAR(255),
    meta_description TEXT,
    soft_deletes,
    timestamps
);
```

## Admin Panel Usage

### Access the Admin Panel
Navigate to: `http://your-domain/admin/job-guarantee-course`

### Create a New Course

1. Click "Add New Course" button
2. Fill in the required fields:
   - **Course Name** (required, unique)
   - **Duration** (in days)
   - **Description** (detailed course overview)
   - **Features** (one feature per line)
   - **Salary Range** (minimum and maximum)
   - **Fees Information** (general, online, offline)
   - **Refund Condition** (refund policy text)
   - **Target Audience** (e.g., "Fresher / Experience")
   - **Feature Image** (course image - JPG, PNG, GIF max 2MB)
   - **Checkboxes**:
     - ✓ 100% Refundable Course
     - ✓ 100% Placement Guarantee
     - ✓ Active
   - **Sort Order** (lower number appears first)
3. Click "Create Course" to save

### Edit Course
1. Click the edit icon in the course list
2. Modify the desired fields
3. Click "Update Course"

### View Course Details
1. Click the view icon to see full course information
2. Includes all metadata and features

### Delete Course
1. Click the delete icon and confirm
2. Course is soft-deleted (can be restored from database if needed)

## Frontend Features

### Homepage Display
The job guarantee courses are displayed in a grid layout on the homepage (`/`):
- 3-column responsive grid
- Course image, name, and key details
- Salary range, fees, duration
- Placement guarantee and refund badges
- "Register Now" button

### Course Detail Page
Access via: `/job-guarantee-course/{slug}`

Features:
- Full course description
- All course features in a checklist format
- Refund policy section
- Expected salary range display
- Course duration
- Pricing information (online/offline)
- Registration form modal
- Related courses recommendation

### Registration Form
Users can register through:
1. Modal popup on course detail page
2. Collects: Name, Email, Phone, Training Mode (Online/Offline), Message
3. Data saved as enquiry for admin follow-up
4. Automatic confirmation message

## API Endpoints

### Frontend Routes
```
GET  /job-guarantee-course/{slug}           → course_detail page
POST /job-guarantee-course/register         → save registration
```

### Admin Routes
```
GET    /admin/job-guarantee-course           → list all courses
GET    /admin/job-guarantee-course/create    → create form
POST   /admin/job-guarantee-course           → store new course
GET    /admin/job-guarantee-course/{id}      → show details
GET    /admin/job-guarantee-course/{id}/edit → edit form
PUT    /admin/job-guarantee-course/{id}      → update course
DELETE /admin/job-guarantee-course/{id}      → delete course
GET    /admin/job-guarantee-course/{id}/restore → restore deleted
```

## Model Relationships

### JobGuaranteeCourse Model

```php
// Scopes
JobGuaranteeCourse::active()        // Get active courses only
JobGuaranteeCourse::ordered()       // Sort by order and date

// Accessors
$course->formatted_salary_range     // Returns formatted salary
$course->formatted_online_fees      // Returns formatted online fee
$course->formatted_offline_fees     // Returns formatted offline fee
```

## Customization

### Add to Navigation Menu
Edit your admin layout file and add:
```html
<a href="{{ route('admin.job-guarantee-course.index') }}" class="nav-link">
    <i class="fas fa-graduation-cap"></i> Job Guarantee Courses
</a>
```

### Customize Styling
The frontend uses Bootstrap 5 classes. Edit `resources/views/front/job-guarantee-course-detail.blade.php` to customize colors and layout.

### Add Email Notifications
Uncomment in `FrontController.php` job_guarantee_course_register method:
```php
Mail::to($validated['email'])->send(new CourseRegistrationConfirmation($validated));
```

Create the mail class:
```bash
php artisan make:mail CourseRegistrationConfirmation
```

## Sample Data for Testing

### Admin Create Form Sample:
- **Name:** System Administrator / VMware Administrator
- **Duration:** 90 days
- **Salary Range:** ₹3,00,000 - ₹8,50,000
- **Online Fees:** ₹4,500
- **Offline Fees:** Free
- **Features:**
  - Esxi Server Setup & Management
  - ITIL Process Implementation
  - Virtualization & Cloud Concepts
  - Window Server Administration
  - Linux System Administration
  - Real-world Live Projects
  - 100% Job Placement Support

## Troubleshooting

### Issue: Image not uploading
**Solution:** Ensure the directory exists and is writable:
```bash
mkdir -p public/assets/images/job-guarantee-courses
chmod 755 public/assets/images/job-guarantee-courses
```

### Issue: Routes not working
**Solution:** Clear route cache:
```bash
php artisan route:clear
php artisan cache:clear
```

### Issue: Slug not auto-generating
**Solution:** The `cviebrock/eloquent-sluggable` package is required. If not installed:
```bash
composer require cviebrock/eloquent-sluggable
```

## File Structure

```
app/
├── Models/
│   └── JobGuaranteeCourse.php
├── Http/Controllers/
│   ├── Admin/
│   │   └── JobGuaranteeCourseController.php
│   └── FrontController.php

resources/views/
├── admin/job-guarantee-course/
│   ├── index.blade.php
│   ├── create.blade.php
│   ├── edit.blade.php
│   └── show.blade.php
└── front/
    └── job-guarantee-course-detail.blade.php

database/migrations/
└── 2024_11_14_000000_create_job_guarantee_courses_table.php

routes/
└── web.php (updated with routes)

public/assets/images/
└── job-guarantee-courses/
```

## Performance Tips

1. **Pagination:** The admin list is paginated to 15 items per page
2. **Eager Loading:** Use `with()` clauses when querying related data
3. **Caching:** Consider caching the featured courses:
   ```php
   $courses = Cache::remember('job_guarantee_courses', 3600, function() {
       return JobGuaranteeCourse::active()->ordered()->get();
   });
   ```

## Security Considerations

1. ✅ CSRF Protection on all forms
2. ✅ Input validation on both frontend and backend
3. ✅ Admin routes protected with `admin.auth` middleware
4. ✅ Image upload validation (MIME type and size)
5. ✅ SQL injection prevention (using Eloquent ORM)

## Support & Updates

For any issues or feature requests, please contact the development team.

---

**Last Updated:** November 14, 2025
**Version:** 1.0.0
