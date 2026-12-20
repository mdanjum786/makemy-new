# 🚀 Job Guarantee Courses - Quick Start Guide

## Installation Complete! ✅

Your Job Guarantee Courses module is now fully installed and ready to use.

---

## 🎯 Quick Start (5 Minutes)

### Step 1: Login to Admin Panel
```
URL: http://your-domain/admin
(Enter your admin credentials)
```

### Step 2: Navigate to Job Guarantee Courses
```
Menu: Job Guarantee Courses
URL: http://your-domain/admin/job-guarantee-course
```

### Step 3: Create Your First Course
Click **"Add New Course"** button and fill in:
- Course Name (e.g., "System Administrator Bootcamp")
- Duration (e.g., 90)
- Description (what students will learn)
- Features (one per line)
- Salary Range (min: 300000, max: 850000)
- Online Fees (e.g., 4500)
- Upload an image
- Save!

### Step 4: View on Homepage
Visit your homepage: `http://your-domain/`
Scroll to "Job Guarantee Courses We Offer" section
Your course now appears in a beautiful grid! 🎉

---

## 📝 Form Field Guide

| Field | Required | Notes |
|-------|----------|-------|
| Course Name | ✅ | Must be unique |
| Duration (Days) | ⭕ | In days (e.g., 60) |
| Description | ⭕ | Full course overview |
| Features | ⭕ | One feature per line |
| Min Salary | ⭕ | In INR (e.g., 300000) |
| Max Salary | ⭕ | In INR (e.g., 850000) |
| Online Fees | ⭕ | In INR (e.g., 4500) |
| Offline Fees | ⭕ | Leave blank if free |
| Refund Condition | ⭕ | Refund policy text |
| Feature Image | ⭕ | JPG, PNG, GIF (max 2MB) |
| Checkboxes | ⭕ | Placement guarantee, Refundable, Active |

✅ = Required | ⭕ = Optional

---

## 📖 Example Course Data

### Course 1: System Administrator
```
Name: System Administrator / VMware Administrator
Duration: 90 days
Target Audience: Fresher / Experience
Salary Range: ₹3,00,000 - ₹8,50,000
Online Fees: ₹4,500
Offline Fees: Free
Features:
- Esxi Server Setup & Management
- ITIL Process Implementation
- Virtualization & Cloud Concepts
- Window Server Administration
- Real-world Live Projects
- 100% Job Placement Support
```

### Course 2: Linux Admin
```
Name: Linux Admin / IAM Support Engineer
Duration: 75 days
Target Audience: Fresher / Experience
Salary Range: ₹2,80,000 - ₹7,50,000
Online Fees: ₹4,500
Offline Fees: Free
Features:
- Linux System Administration
- IAM (Identity & Access Management)
- Security Implementation
- System Automation
- Real Project Experience
- 100% Placement Guarantee
```

---

## 🌐 Frontend URLs

| Page | URL |
|------|-----|
| Home (with courses) | `/` |
| Course Details | `/job-guarantee-course/{course-slug}` |
| Register Course | Modal on detail page |

**Example:** 
- Course detail: `/job-guarantee-course/system-administrator-vmware-administrator`
- Form submission: `/job-guarantee-course/register`

---

## 👨‍💼 Admin Panel Features

### Dashboard
- **List View:** See all courses with status, salary, fees
- **Quick Stats:** See placement guarantee and refund status
- **Pagination:** 15 courses per page
- **Search:** Sort by name, duration, fees

### Create/Edit
- Rich form with validation
- Image upload with preview
- SEO fields (Meta title, keywords, description)
- Sort order control
- Status toggle (Active/Inactive)

### View
- Full course details
- All pricing information
- Feature list with checkmarks
- Salary range display
- Placement & refund info

---

## 🎨 Frontend Features

### Homepage Section
- **Grid Layout:** 3 columns on desktop, responsive on mobile
- **Course Cards:** Image, name, salary, fees, duration
- **Badges:** Placement guarantee, refundable status
- **CTA Button:** "Register Now" button on each course

### Course Detail Page
- **Header:** Course name, badges, description
- **Sidebar:** Salary range, duration, pricing
- **Features:** Complete feature list with checkmarks
- **Refund Policy:** Full refund condition display
- **Registration:** Modal popup form
- **Related Courses:** Suggested courses section

---

## 💬 Registration Form

When users click "Register Now":
1. Modal popup appears
2. They enter: Name, Email, Phone
3. Select training mode: Online/Offline
4. Optional message field
5. Form saves as an "Enquiry" for admin review
6. Admin receives notification and can follow up

---

## 🔍 View Registrations

To see course registrations:
1. Go to Admin → Enquiry Management
2. Filter by Course Interest
3. View all pending registrations
4. Mark as contacted or solved

---

## 🛠️ Common Tasks

### Make a Course Inactive
1. Edit course
2. Uncheck "Active" checkbox
3. Save
→ Course won't show on homepage

### Change Course Fees
1. Edit course
2. Update "Online Fees" or "Offline Fees"
3. Save
→ Updated automatically on frontend

### Delete a Course
1. Click delete icon in list
2. Confirm deletion
3. Course is soft-deleted (can be restored if needed)

### Change Display Order
1. Edit course
2. Change "Sort Order" value (lower = appears first)
3. Save

---

## 📱 Mobile Responsive

The module is fully responsive:
- Desktop: 3-column grid
- Tablet: 2-column layout  
- Mobile: 1-column stacked
- All forms are touch-friendly

---

## 🔒 Security

✅ All forms have CSRF protection
✅ Images are validated (type & size)
✅ Only admins can manage courses
✅ Input validation on all fields
✅ Database protection with Eloquent ORM

---

## ❓ FAQ

**Q: Can I change course slug after creating?**
A: No, slug auto-generates from name. Delete and recreate if needed.

**Q: What image sizes work best?**
A: 500x400px works great (any aspect ratio acceptable)

**Q: Can I offer courses for free?**
A: Yes! Leave fees fields empty or set to 0

**Q: Do registrations send email?**
A: Currently saved as enquiry. Email feature can be added.

**Q: Can I delete course after registrations?**
A: Yes, data is soft-deleted. Registrations remain in Enquiry system.

---

## 📞 Support

For issues or questions:
1. Check README.md for detailed documentation
2. Review IMPLEMENTATION_SUMMARY.md for features
3. Inspect admin form validation messages
4. Check browser console for JavaScript errors

---

## 🎓 Next Steps

1. ✅ Create 3-5 sample courses
2. ✅ Upload high-quality course images
3. ✅ Customize refund policies
4. ✅ Set appropriate salary ranges
5. ✅ Test registration form
6. ✅ Verify homepage display
7. ✅ Share link with team

---

## 🚀 You're All Set!

Your Job Guarantee Courses module is **production-ready**!

1. **Admin Panel:** `/admin/job-guarantee-course`
2. **Frontend:** `/ (homepage)`
3. **Documentation:** `JOB_GUARANTEE_COURSES_README.md`

Happy Course Creating! 🎉

---

**Created:** November 14, 2025
**Status:** ✅ Ready to Use
