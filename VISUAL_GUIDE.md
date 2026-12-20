# 🎯 Job Guarantee Courses - Visual Guide & Workflow

## 📊 Application Architecture

```
┌─────────────────────────────────────────────────────────────────┐
│                     MAKECARRIER APPLICATION                      │
└─────────────────────────────────────────────────────────────────┘

┌──────────────────────────────────────────────────────────────────┐
│                        ADMIN PANEL (Protected)                   │
├──────────────────────────────────────────────────────────────────┤
│                                                                  │
│  Admin Menu > Job Guarantee Courses                             │
│                                                                  │
│  ┌─────────────────────────────────────────────────────────┐   │
│  │ List View (admin/job-guarantee-course/index)            │   │
│  │ ├─ Course 1 │ Edit │ View │ Delete                      │   │
│  │ ├─ Course 2 │ Edit │ View │ Delete                      │   │
│  │ └─ Course 3 │ Edit │ View │ Delete                      │   │
│  │ [+ Add New Course]                                      │   │
│  └─────────────────────────────────────────────────────────┘   │
│                           ↓                                      │
│  ┌─────────────────────────────────────────────────────────┐   │
│  │ Create/Edit Form                                        │   │
│  │ ├─ Name, Duration, Description                          │   │
│  │ ├─ Features List (textarea)                             │   │
│  │ ├─ Salary Range (min/max)                               │   │
│  │ ├─ Fees (online/offline)                                │   │
│  │ ├─ Image Upload                                         │   │
│  │ ├─ Refund Policy                                        │   │
│  │ ├─ SEO Fields                                           │   │
│  │ └─ [Create/Update] [Cancel]                             │   │
│  └─────────────────────────────────────────────────────────┘   │
│                                                                  │
└──────────────────────────────────────────────────────────────────┘

┌──────────────────────────────────────────────────────────────────┐
│                      DATABASE (job_guarantee_courses)            │
├──────────────────────────────────────────────────────────────────┤
│                                                                  │
│  id │ name  │ slug  │ fees │ status │ created_at │ updated_at  │
│  ─────────────────────────────────────────────────────────────  │
│  1  │ Java  │ java  │ 4500 │ 1      │ 2025-11-14 │ 2025-11-14  │
│  2  │ Linux │ linux │ 4500 │ 1      │ 2025-11-14 │ 2025-11-14  │
│  3  │ .NET  │ dotnet│ 5000 │ 1      │ 2025-11-14 │ 2025-11-14  │
│                                                                  │
└──────────────────────────────────────────────────────────────────┘

┌──────────────────────────────────────────────────────────────────┐
│                    FRONTEND (Public Facing)                      │
├──────────────────────────────────────────────────────────────────┤
│                                                                  │
│  Homepage (/)                                                   │
│  ├─ [Slider/Banner]                                             │
│  ├─ [About Section]                                             │
│  ├─ [Why Choose Us]                                             │
│  ├─ [Featured Courses]                                          │
│  │                                                              │
│  ├─ 🎓 JOB GUARANTEE COURSES (New Section)                     │
│  │  ┌─────────────┬─────────────┬─────────────┐               │
│  │  │  Course 1   │  Course 2   │  Course 3   │               │
│  │  │  [Image]    │  [Image]    │  [Image]    │               │
│  │  │  Name       │  Name       │  Name       │               │
│  │  │  Duration   │  Duration   │  Duration   │               │
│  │  │  Salary     │  Salary     │  Salary     │               │
│  │  │  Fees       │  Fees       │  Fees       │               │
│  │  │  Badges     │  Badges     │  Badges     │               │
│  │  │ [Register]  │ [Register]  │ [Register]  │               │
│  │  └─────────────┴─────────────┴─────────────┘               │
│  │                                                              │
│  ├─ [Other Sections]                                            │
│  └─ [Footer]                                                    │
│                                                                  │
│  Course Detail Page (/job-guarantee-course/{slug})              │
│  ├─ [Header with course name & badges]                         │
│  ├─ [Course image]                                              │
│  ├─ [Description]                                               │
│  ├─ [Features List]                                             │
│  ├─ [Salary Card]                                               │
│  ├─ [Duration Card]                                             │
│  ├─ [Pricing Cards]                                             │
│  ├─ [Registration Modal Button]                                │
│  └─ [Related Courses]                                           │
│                                                                  │
│  Registration Modal                                             │
│  ├─ [Form Fields: Name, Email, Phone, Mode]                   │
│  ├─ [Message textarea]                                         │
│  └─ [Submit Button]                                            │
│                                                                  │
└──────────────────────────────────────────────────────────────────┘

┌──────────────────────────────────────────────────────────────────┐
│                     ENQUIRY SYSTEM (Admin)                       │
├──────────────────────────────────────────────────────────────────┤
│                                                                  │
│  Admin > Enquiry Management                                     │
│  ├─ View all course registrations                               │
│  ├─ Filter by course name                                       │
│  ├─ Mark as contacted/solved                                    │
│  └─ Track follow-ups                                            │
│                                                                  │
└──────────────────────────────────────────────────────────────────┘
```

---

## 🔄 User Flow Diagram

### Admin Creating a Course

```
Admin Login
    ↓
Navigate to Job Guarantee Courses
    ↓
Click "Add New Course"
    ↓
Fill Course Form
├─ Basic Info (name, duration, target audience)
├─ Description & Features
├─ Salary Range
├─ Pricing (online/offline)
├─ Upload Image
├─ Refund Policy
└─ SEO Fields
    ↓
Click "Create Course"
    ↓
Slug Auto-Generated
    ↓
Image Saved to: public/assets/images/job-guarantee-courses/
    ↓
Course Saved to Database
    ↓
Admin Dashboard Shows New Course ✅
    ↓
Course Appears on Homepage ✅
    ↓
Course Accessible via /job-guarantee-course/{slug} ✅
```

### User Registering for a Course

```
User Visits Homepage (/)
    ↓
Scrolls to "Job Guarantee Courses"
    ↓
Sees Course Grid (3 columns)
    ↓
Clicks on a Course Card
    ↓
Directed to /job-guarantee-course/{slug}
    ↓
Views Full Course Details
├─ Description
├─ Features
├─ Salary Range
├─ Pricing
├─ Refund Policy
└─ Related Courses
    ↓
Clicks "Register Now"
    ↓
Registration Modal Opens
    ↓
Fills in Form
├─ Name
├─ Email
├─ Phone
├─ Training Mode (Online/Offline)
└─ Optional Message
    ↓
Clicks "Complete Registration"
    ↓
AJAX Submits Form
    ↓
Data Saved as Enquiry
    ↓
User Sees Success Message ✅
    ↓
Admin Receives Notification
    ↓
Admin Follows Up with User ✅
```

---

## 📱 Screen Layouts

### Desktop Homepage (1200px+)

```
┌──────────────────────────────────────────────────────────┐
│  NAVBAR                                                  │
├──────────────────────────────────────────────────────────┤
│  [Slider/Banner]                                         │
├──────────────────────────────────────────────────────────┤
│  [About Section] [Why Choose Us]                         │
├──────────────────────────────────────────────────────────┤
│                                                          │
│  JOB GUARANTEE COURSES WE OFFER                         │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐  │
│  │              │  │              │  │              │  │
│  │   [Image]    │  │   [Image]    │  │   [Image]    │  │
│  │              │  │              │  │              │  │
│  │  Course 1    │  │  Course 2    │  │  Course 3    │  │
│  │  Info...     │  │  Info...     │  │  Info...     │  │
│  │  [Register]  │  │  [Register]  │  │  [Register]  │  │
│  │              │  │              │  │              │  │
│  └──────────────┘  └──────────────┘  └──────────────┘  │
│                                                          │
├──────────────────────────────────────────────────────────┤
│  [Courses] [Blog] [Partners]                            │
├──────────────────────────────────────────────────────────┤
│  FOOTER                                                  │
└──────────────────────────────────────────────────────────┘
```

### Tablet Homepage (768px)

```
┌──────────────────────────────────────────┐
│  NAVBAR (Hamburger Menu)                 │
├──────────────────────────────────────────┤
│  [Slider/Banner]                         │
├──────────────────────────────────────────┤
│                                          │
│  JOB GUARANTEE COURSES                  │
│  ┌──────────────┐  ┌──────────────┐    │
│  │              │  │              │    │
│  │  [Image]     │  │  [Image]     │    │
│  │  Course 1    │  │  Course 2    │    │
│  │  [Register]  │  │  [Register]  │    │
│  │              │  │              │    │
│  └──────────────┘  └──────────────┘    │
│                                          │
│  ┌──────────────┐                       │
│  │              │                       │
│  │  [Image]     │                       │
│  │  Course 3    │                       │
│  │  [Register]  │                       │
│  │              │                       │
│  └──────────────┘                       │
│                                          │
├──────────────────────────────────────────┤
│  [Courses] [Blog]                        │
├──────────────────────────────────────────┤
│  FOOTER                                  │
└──────────────────────────────────────────┘
```

### Mobile Homepage (320px)

```
┌────────────────────┐
│  NAVBAR (Menu)     │
├────────────────────┤
│  [Slider/Banner]   │
├────────────────────┤
│                    │
│  JOB GUARANTEE     │
│  COURSES           │
│                    │
│  ┌──────────────┐  │
│  │              │  │
│  │  [Image]     │  │
│  │  Course 1    │  │
│  │  Salary      │  │
│  │  Fees        │  │
│  │ [Register]   │  │
│  │              │  │
│  └──────────────┘  │
│                    │
│  ┌──────────────┐  │
│  │              │  │
│  │  [Image]     │  │
│  │  Course 2    │  │
│  │  [Register]  │  │
│  │              │  │
│  └──────────────┘  │
│                    │
│  ┌──────────────┐  │
│  │              │  │
│  │  [Image]     │  │
│  │  Course 3    │  │
│  │  [Register]  │  │
│  │              │  │
│  └──────────────┘  │
│                    │
├────────────────────┤
│  [Courses]         │
├────────────────────┤
│  FOOTER            │
└────────────────────┘
```

---

## 🔗 URL Mapping

```
FRONTEND URLs:
├─ / (Homepage with courses)
│  └─ /job-guarantee-course/{slug} (Course detail)
│     └─ Registration Modal (AJAX POST to /job-guarantee-course/register)
│
ADMIN URLs:
├─ /admin/job-guarantee-course (List)
├─ /admin/job-guarantee-course/create (Create form)
├─ /admin/job-guarantee-course/{id} (Show details)
├─ /admin/job-guarantee-course/{id}/edit (Edit form)
├─ /admin/job-guarantee-course/{id} (Update - PUT)
├─ /admin/job-guarantee-course/{id} (Delete - DELETE)
└─ /admin/job-guarantee-course/{id}/restore (Restore)
```

---

## 💾 Data Flow

```
USER INTERACTION:
┌─────────────────┐
│  User visits    │
│  /homepage      │
└────────┬────────┘
         ↓
┌─────────────────────────────────────┐
│ FrontController::index()            │
│ - Fetch active courses from DB      │
│ - Pass to home.blade.php            │
└────────┬────────────────────────────┘
         ↓
┌─────────────────────────────────────┐
│ home.blade.php                      │
│ - Loop through $jobGuaranteeCourses │
│ - Display in 3-column grid          │
│ - Show course card details          │
└────────┬────────────────────────────┘
         ↓
┌─────────────────┐
│  User clicks    │
│  "Register Now" │
└────────┬────────┘
         ↓
┌─────────────────────────────────────┐
│ job-guarantee-course-detail.blade.php│
│ - Display full course details       │
│ - Show registration modal           │
└────────┬────────────────────────────┘
         ↓
┌─────────────────┐
│  User fills     │
│  registration   │
│  form & submits │
└────────┬────────┘
         ↓
┌──────────────────────────────────────┐
│ AJAX POST to /job-guarantee-course/  │
│ job_guarantee_course_register()      │
├──────────────────────────────────────┤
│ - Validate form data                 │
│ - Create Enquiry record              │
│ - Save to database                   │
│ - Return JSON response               │
└────────┬─────────────────────────────┘
         ↓
┌─────────────────────────────────────┐
│ SweetAlert2 Success Message          │
│ "Registration successful!"           │
└────────┬────────────────────────────┘
         ↓
┌──────────────────────────────────────┐
│ Admin Panel > Enquiry Management     │
│ - New registration appears           │
│ - Admin can follow up                │
└──────────────────────────────────────┘
```

---

## 🛡️ Security Flow

```
REQUEST COMES IN
    ↓
Middleware Check
├─ CSRF Token Validation
├─ Admin Auth Check (if admin route)
└─ Rate Limiting
    ↓
Controller Method
├─ Input Validation
│  └─ Validate required fields
│  └─ Validate data types
│  └─ Validate file types/sizes
└─ Data Sanitization
    ↓
Database Operation
├─ Prepared Statements (Eloquent)
└─ SQL Injection Prevention
    ↓
File Operations (if image)
├─ MIME Type Check
├─ Size Check (max 2MB)
└─ Secure Storage
    ↓
Response
├─ Success: JSON with data
└─ Error: JSON with error message
```

---

## 📊 Database Relationships

```
┌─────────────────────────────────────┐
│  job_guarantee_courses table        │
├─────────────────────────────────────┤
│ id (PK)                             │
│ name                                │
│ slug                                │
│ description                         │
│ features (JSON)                     │
│ duration_days                       │
│ salary_range_min                    │
│ salary_range_max                    │
│ fees / online_fees / offline_fees   │
│ is_refundable                       │
│ refund_condition                    │
│ target_audience                     │
│ placement_guarantee                 │
│ feature_image                       │
│ status                              │
│ sort_order                          │
│ meta_* (SEO fields)                 │
│ deleted_at (SoftDelete)             │
│ created_at / updated_at             │
└─────────────────────────────────────┘
         ↓ (related to)
┌─────────────────────────────────────┐
│  enquiries table                    │
│  (course registrations stored here) │
├─────────────────────────────────────┤
│ id                                  │
│ name (user name)                    │
│ email                               │
│ contact_no (phone)                  │
│ course_interest (course name)       │
│ enquiry_type: 'course'              │
│ status: 'pending'/'contacted'/...   │
│ msg (form message)                  │
│ priority                            │
│ created_at / updated_at             │
└─────────────────────────────────────┘
```

---

## ✨ Feature Highlights Map

```
ADMIN FEATURES:
├─ 📋 Course Management
│  ├─ Create courses
│  ├─ Edit courses
│  ├─ View details
│  ├─ Delete courses
│  ├─ Restore deleted
│  └─ Pagination (15/page)
│
├─ 🖼️ Image Management
│  ├─ Upload images
│  ├─ Automatic resizing
│  ├─ Safe storage
│  └─ Easy replacement
│
├─ 💰 Pricing Management
│  ├─ General fees
│  ├─ Online fees
│  ├─ Offline fees
│  └─ Automatic formatting
│
├─ 💼 Course Details
│  ├─ Duration tracking
│  ├─ Salary ranges
│  ├─ Feature lists
│  ├─ Refund policies
│  └─ Target audience
│
├─ 🔍 SEO Optimization
│  ├─ Auto slug generation
│  ├─ Meta title
│  ├─ Meta keywords
│  └─ Meta description
│
└─ ✅ Status Management
   ├─ Active/Inactive toggle
   ├─ Sort order control
   └─ Batch operations

FRONTEND FEATURES:
├─ 🎨 Beautiful Display
│  ├─ Responsive grid
│  ├─ Modern cards
│  ├─ Smooth animations
│  └─ Mobile optimized
│
├─ 📱 User Experience
│  ├─ Quick registration
│  ├─ Modal popups
│  ├─ Form validation
│  └─ Success messages
│
├─ 🔗 Navigation
│  ├─ Direct course links
│  ├─ Related suggestions
│  ├─ Back navigation
│  └─ SEO-friendly URLs
│
├─ 💬 Communication
│  ├─ Registration form
│  ├─ Message field
│  ├─ Email capture
│  └─ Phone tracking
│
└─ 📊 Information Display
   ├─ Salary ranges
   ├─ Course duration
   ├─ Pricing tiers
   ├─ Feature lists
   └─ Guarantees & badges
```

---

This visual guide should help understand the complete flow and architecture!

Last Updated: November 14, 2025
