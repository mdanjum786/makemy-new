<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\LocationController;
use App\Http\Controllers\Admin\RegionController;
use App\Http\Controllers\Admin\DeveloperController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\JobGuaranteeCourseController;
use App\Http\Controllers\Admin\ConfigController;
use App\Http\Controllers\Admin\AddressController;
use App\Http\Controllers\Admin\PrivacyController;
use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\TermController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\CourseCurriculumController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\EnquiryController;
use App\Http\Controllers\Admin\InternshipProgramController;
use App\Http\Controllers\Admin\InternshipEnrollmentController;
use App\Http\Controllers\Admin\CertificateCompanyController;
use App\Http\Controllers\Admin\PageSettingController;
use App\Http\Controllers\Admin\HrCompanyController;
use App\Http\Controllers\Admin\HrDocumentController;
use App\Http\Controllers\Admin\HrPayrollController;
use App\Http\Controllers\Admin\HrTemplateController;
use App\Http\Controllers\FrontController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/contact-us', function () {
    $config_data = \App\Models\Config::first();
    $pageSetting = \App\Models\PageSetting::forPage('contact_us');
    return view('front.contact-us', compact('config_data', 'pageSetting'));
})->name('front.contact');

Route::get('/about-us', function () {
    $config_data = \App\Models\Config::first();
    $pageSetting = \App\Models\PageSetting::forPage('about_us');
    return view('front.about-us', compact('config_data', 'pageSetting'));
})->name('front.about');
// Route::get('/verified-user', function () {
//     return view('front.user.verified-user')->name('front.user.verified-user');
// });
#validateUsername

Route::post('/wishlist', [FrontController::class, 'toggleWishlist'])->name('front.wishlist');
Route::get('/course', [FrontController::class, 'course_list'])->name('front.course.list');
Route::get('/course/{slug}', [FrontController::class, 'course_detail'])->name('front.course.detail');

// Job Guarantee Courses routes
Route::get('/job-guarantee-course/{slug}', [FrontController::class, 'job_guarantee_course_detail'])->name('front.job-guarantee-course.detail');
Route::post('/job-guarantee-course/register', [FrontController::class, 'job_guarantee_course_register'])->name('front.job-guarantee-course.register');

// Blog routes
Route::get('/blog', [FrontController::class, 'blog_list'])->name('front.blog.list');
Route::get('/blog/{slug}', [FrontController::class, 'blog_detail'])->name('front.blog.detail');
Route::post('/property-enquiry', [FrontController::class, 'property_enquiry'])->name('front.property_enquiry');
Route::get('/verified-user',  [FrontController::class, 'verified_user'])->name('front.user.verified-user');
Route::get('/forget-password',  [FrontController::class, 'forget_password'])->name('front.user.forget-password');
Route::get('/privacy-policy',  [FrontController::class, 'privacy_policy'])->name('front.privacy-policy');
Route::get('/term-and-conditions',  [FrontController::class, 'terms'])->name('front.terms');


Route::post('/forget-password-link',  [FrontController::class, 'forget_password_link'])->name('front.forget_password_link');

Route::get('/reset-password/{token}',  [FrontController::class, 'reset_password_form'])->name('front.reset_password_form');

Route::post('/reset-password',  [FrontController::class, 'reset_password'])->name('front.reset-password');


Route::post('/logout',  [AuthController::class, 'logout'])->name('front.logout');
Route::get('/validate-username',[FrontController::class, 'validateUsername'])->name('front.validateUsername');
Route::get('/validate-email',[FrontController::class, 'validateEmail'])->name('front.validateEmail');
Route::get('/verify/{token}',[FrontController::class, 'verifyUserByToken'])->name('front.verifyUserByToken');

Route::get('/',[FrontController::class, 'index'])->name('home');
// Old property pages: their tables no longer exist, so visitors go to the courses instead
Route::redirect('/detail/{slug}', '/course')->name('front.detail');
Route::redirect('/properties', '/course')->name('front.list');

Route::post('auth-user',[FrontController::class, 'userAuth'])->name('front.auth-user');
//propertyList
Route::get('/login',[FrontController::class, 'login'])->name('front.login');
Route::get('/register',[FrontController::class, 'register'])->name('front.register');
Route::post('/user-register',[FrontController::class, 'userRegister'])->name('front.userRegister');


Route::group(['prefix' => 'admin'], function(){
	 Route::get('/',  [LoginController::class, 'index'])->name('admin.login');
	 Route::post('/authenticateUser',  [AuthController::class, 'AuthenticateUser'])->name('admin.authenticateUser');

});

Route::group(['prefix' => 'admin', 'middleware' => 'admin.auth'], function(){


    Route::get('/config',[ConfigController::class, 'config'])->name('admin.config');

    // PDF Property Editor
    Route::get('/pdf-editor', [App\Http\Controllers\Admin\PdfController::class, 'index'])->name('admin.pdf.index');
    Route::post('/pdf-editor/process', [App\Http\Controllers\Admin\PdfController::class, 'process'])->name('admin.pdf.process');
   
    Route::post('/config-update',[ConfigController::class, 'update'])->name('admin.config-update');

    // Announcements management
    Route::get('/announcement', [AnnouncementController::class, 'index'])->name('admin.announcement.index');
    Route::get('/announcement/create', [AnnouncementController::class, 'create'])->name('admin.announcement.create');
    Route::post('/announcement/store', [AnnouncementController::class, 'store'])->name('admin.announcement.store');
    Route::get('/announcement/edit/{id}', [AnnouncementController::class, 'edit'])->name('admin.announcement.edit');
    Route::post('/announcement/update/{id}', [AnnouncementController::class, 'update'])->name('admin.announcement.update');
    Route::delete('/announcement/delete/{id}', [AnnouncementController::class, 'destroy'])->name('admin.announcement.delete');
    Route::post('/announcement/activate/{id}', [AnnouncementController::class, 'activate'])->name('admin.announcement.activate');

    // Addresses management
    Route::get('/address', [AddressController::class, 'index'])->name('admin.address.index');
    Route::get('/address/create', [AddressController::class, 'create'])->name('admin.address.create');
    Route::post('/address/store', [AddressController::class, 'store'])->name('admin.address.store');
    Route::get('/address/edit/{id}', [AddressController::class, 'edit'])->name('admin.address.edit');
    Route::post('/address/update/{id}', [AddressController::class, 'update'])->name('admin.address.update');
    Route::delete('/address/delete/{id}', [AddressController::class, 'destroy'])->name('admin.address.delete');
    Route::post('/address/set-default/{id}', [AddressController::class, 'setDefault'])->name('admin.address.set-default');
    
    // Admin password update route
    Route::post('/password-update',[AuthController::class, 'update_password'])->name('admin.password.update');

    #Privacy policy
     Route::get('/privacy-policy',[PrivacyController::class, 'privacy_policy'])->name('admin.privacy-policy');
     Route::post('/privacy-policy',[PrivacyController::class, 'update_privacy'])->name('admin.update-policy');
     #Term and conditions
     Route::get('/term-and-conditions',[TermController::class, 'term'])->name('admin.term');
     Route::post('/term-and-conditions',[TermController::class, 'update_term'])->name('admin.update-term');
   // Route::get('/config',[ConfigController::class, 'config'])->name('admin.config');
    Route::get('/logout',  [AuthController::class, 'logout'])->name('admin.logout');
    Route::get('/dashboard',  [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/event/add',  [EventController::class, 'add'])->name('admin.event.add');
    Route::post('/event/store',  [EventController::class, 'store'])->name('admin.event.store');
    Route::get('/event',  [EventController::class, 'index'])->name('admin.event');
    Route::get('/event/edit/{id}',  [EventController::class, 'edit'])->name('admin.event.edit');
   
    //category
    Route::get('/category/create',  [CategoryController::class, 'create'])->name('admin.category.add');
    Route::get('/category/edit/{id}',  [CategoryController::class, 'edit'])->name('admin.category.edit');
    Route::get('/category',  [CategoryController::class, 'index'])->name('admin.category.list');
    Route::post('/category/store',  [CategoryController::class, 'store'])->name('admin.category.store');
    Route::post('/category/update',  [CategoryController::class, 'update'])->name('admin.category.update');
    //Location

      //location
      Route::get('/location/create',  [LocationController::class, 'create'])->name('admin.location.add');
      Route::get('/location/edit/{id}',  [LocationController::class, 'edit'])->name('admin.location.edit');
      Route::get('/location',  [LocationController::class, 'index'])->name('admin.location.list');
      Route::post('/location/store',  [LocationController::class, 'store'])->name('admin.location.store');
      Route::post('/location/update',  [LocationController::class, 'update'])->name('admin.location.update');

       //region
       Route::get('/region/create',  [RegionController::class, 'create'])->name('admin.region.add');
       Route::get('/region/edit/{id}',  [RegionController::class, 'edit'])->name('admin.region.edit');
       Route::get('/region',  [RegionController::class, 'index'])->name('admin.region.list');
       Route::post('/region/store',  [RegionController::class, 'store'])->name('admin.region.store');
       Route::post('/region/update',  [RegionController::class, 'update'])->name('admin.region.update');

       //Developer
       Route::get('/developer/create',  [DeveloperController::class, 'create'])->name('admin.developer.add');
       Route::get('/developer/edit/{id}',  [DeveloperController::class, 'edit'])->name('admin.developer.edit');
       Route::get('/developer',  [DeveloperController::class, 'index'])->name('admin.developer.list');
       Route::post('/developer/store',  [DeveloperController::class, 'store'])->name('admin.developer.store');
       Route::post('/developer/update',  [DeveloperController::class, 'update'])->name('admin.developer.update');
     //Amenity (handled by ClientController)
     Route::get('/amenity/create',  [ClientController::class, 'create'])->name('admin.amenity.add');
     Route::get('/amenity/edit/{id}',  [ClientController::class, 'edit'])->name('admin.amenity.edit');
     Route::get('/amenity',  [ClientController::class, 'index'])->name('admin.amenity.list');
     Route::post('/amenity/store',  [ClientController::class, 'store'])->name('admin.amenity.store');
     Route::post('/amenity/update',  [ClientController::class, 'update'])->name('admin.amenity.update');
     
     //Client
     Route::get('/client/create',  [ClientController::class, 'create'])->name('admin.client.add');
     Route::get('/client/edit/{id}',  [ClientController::class, 'edit'])->name('admin.client.edit');
     Route::get('/client',  [ClientController::class, 'index'])->name('admin.client.list');
     Route::post('/client/store',  [ClientController::class, 'store'])->name('admin.client.store');
     Route::post('/client/update',  [ClientController::class, 'update'])->name('admin.client.update');

    //Property
    Route::get('/course/create',  [CourseController::class, 'create'])->name('admin.course.add');
    Route::get('/course/edit/{id}',  [CourseController::class, 'edit'])->name('admin.course.edit');
    Route::get('/course',  [CourseController::class, 'index'])->name('admin.course.list');
    Route::post('/course/store',  [CourseController::class, 'store'])->name('admin.course.store');
    Route::post('/course/update',  [CourseController::class, 'update'])->name('admin.course.update');
    Route::post('/course/update-status',  [CourseController::class, 'update_status'])->name('admin.update-course-status');
    Route::delete('/course/{id}',  [CourseController::class, 'destroy'])->name('admin.course.destroy');
    Route::post('/course/bulk-action',  [CourseController::class, 'bulk_action'])->name('admin.course.bulk-action');

    //Course Curriculum
    Route::resource('course-curriculum', CourseCurriculumController::class)->names('admin.course-curriculum');
    Route::post('/course-curriculum/update-status',  [CourseCurriculumController::class, 'update_status'])->name('admin.course-curriculum.update-status');

    // Job Guarantee Courses Routes
    Route::get('/job-guarantee-course', [JobGuaranteeCourseController::class, 'index'])
         ->name('admin.job-guarantee-course.index');
    Route::get('/job-guarantee-course/create', [JobGuaranteeCourseController::class, 'create'])
         ->name('admin.job-guarantee-course.create');
    Route::post('/job-guarantee-course/store', [JobGuaranteeCourseController::class, 'store'])
         ->name('admin.job-guarantee-course.store');
    Route::get('/job-guarantee-course/show/{id}', [JobGuaranteeCourseController::class, 'show'])
         ->name('admin.job-guarantee-course.show');
    Route::get('/job-guarantee-course/edit/{id}', [JobGuaranteeCourseController::class, 'edit'])
         ->name('admin.job-guarantee-course.edit');
    Route::post('/job-guarantee-course/update/{id}', [JobGuaranteeCourseController::class, 'update'])
         ->name('admin.job-guarantee-course.update');
    Route::delete('/job-guarantee-course/delete/{id}', [JobGuaranteeCourseController::class, 'destroy'])
         ->name('admin.job-guarantee-course.destroy');
    Route::get('/job-guarantee-course/{id}/restore', [JobGuaranteeCourseController::class, 'restore'])
         ->name('admin.job-guarantee-course.restore');


     //Property
    Route::get('/blog/create',  [BlogController::class, 'create'])->name('admin.blog.add');
    Route::get('/blog/edit/{id}',  [BlogController::class, 'edit'])->name('admin.blog.edit');
    Route::get('/blog',  [BlogController::class, 'index'])->name('admin.blog.list');
    Route::post('/blog/store',  [BlogController::class, 'store'])->name('admin.blog.store');
    Route::post('/blog/update',  [BlogController::class, 'update'])->name('admin.blog.update');
    Route::post('/blog/update-status',  [BlogController::class, 'update_status'])->name('admin.update-blog-status');
    Route::delete('/blog/delete/{id}',  [BlogController::class, 'destroy'])->name('admin.blog.delete');

    // Internship Programs
    Route::get('/internship-program', [InternshipProgramController::class, 'index'])->name('admin.internship-program.index');
    Route::get('/internship-program/create', [InternshipProgramController::class, 'create'])->name('admin.internship-program.create');
    Route::post('/internship-program/store', [InternshipProgramController::class, 'store'])->name('admin.internship-program.store');
    Route::get('/internship-program/edit/{id}', [InternshipProgramController::class, 'edit'])->name('admin.internship-program.edit');
    Route::post('/internship-program/update/{id}', [InternshipProgramController::class, 'update'])->name('admin.internship-program.update');
    Route::delete('/internship-program/delete/{id}', [InternshipProgramController::class, 'destroy'])->name('admin.internship-program.destroy');

    // Internship Enrollments (Admin)
    Route::get('/internship-enrollment', [InternshipEnrollmentController::class, 'index'])->name('admin.internship-enrollment.index');
    Route::get('/internship-enrollment/{id}', [InternshipEnrollmentController::class, 'show'])->name('admin.internship-enrollment.show');
    Route::put('/internship-enrollment/{id}', [InternshipEnrollmentController::class, 'update'])->name('admin.internship-enrollment.update');
    Route::post('/internship-enrollment/{id}/generate-certificate', [InternshipEnrollmentController::class, 'generateCertificate'])->name('admin.internship-enrollment.generate-certificate');
    Route::post('/internship-enrollment/{id}/publish-certificate', [InternshipEnrollmentController::class, 'publishCertificate'])->name('admin.internship-enrollment.publish-certificate');
    Route::get('/internship-enrollment/{id}/download-certificate', [InternshipEnrollmentController::class, 'downloadCertificate'])->name('admin.internship-enrollment.download-certificate');
    Route::post('/internship-enrollment/{id}/email-certificate', [InternshipEnrollmentController::class, 'emailCertificate'])->name('admin.internship-enrollment.email-certificate');

    // Certificate Companies
    Route::get('/certificate-company', [CertificateCompanyController::class, 'index'])->name('admin.certificate-company.index');
    Route::get('/certificate-company/create', [CertificateCompanyController::class, 'create'])->name('admin.certificate-company.create');
    Route::post('/certificate-company', [CertificateCompanyController::class, 'store'])->name('admin.certificate-company.store');
    Route::get('/certificate-company/{id}/edit', [CertificateCompanyController::class, 'edit'])->name('admin.certificate-company.edit');
    Route::put('/certificate-company/{id}', [CertificateCompanyController::class, 'update'])->name('admin.certificate-company.update');
    Route::delete('/certificate-company/{id}', [CertificateCompanyController::class, 'destroy'])->name('admin.certificate-company.destroy');

    // HR Companies (letterheads for HR documents)
    Route::get('/hr-company', [HrCompanyController::class, 'index'])->name('admin.hr-company.index');
    Route::get('/hr-company/create', [HrCompanyController::class, 'create'])->name('admin.hr-company.create');
    Route::post('/hr-company', [HrCompanyController::class, 'store'])->name('admin.hr-company.store');
    Route::get('/hr-company/{id}/edit', [HrCompanyController::class, 'edit'])->name('admin.hr-company.edit');
    Route::put('/hr-company/{id}', [HrCompanyController::class, 'update'])->name('admin.hr-company.update');
    Route::delete('/hr-company/{id}', [HrCompanyController::class, 'destroy'])->name('admin.hr-company.destroy');

    // Company document templates (wording per company and document type)
    Route::get('/hr-template', [HrTemplateController::class, 'index'])->name('admin.hr-template.index');
    Route::get('/hr-template/create', [HrTemplateController::class, 'create'])->name('admin.hr-template.create');
    Route::post('/hr-template', [HrTemplateController::class, 'store'])->name('admin.hr-template.store');
    Route::get('/hr-template/{id}/edit', [HrTemplateController::class, 'edit'])->name('admin.hr-template.edit');
    Route::put('/hr-template/{id}', [HrTemplateController::class, 'update'])->name('admin.hr-template.update');
    Route::delete('/hr-template/{id}', [HrTemplateController::class, 'destroy'])->name('admin.hr-template.destroy');
    Route::post('/hr-template/install/{company}', [HrTemplateController::class, 'installStarters'])->name('admin.hr-template.install');

    // Payroll settings (salary split, PF/ESIC/PT, days basis) + calculators
    Route::get('/hr-payroll-settings', [HrPayrollController::class, 'settings'])->name('admin.hr-payroll.settings');
    Route::put('/hr-payroll-settings/{company}', [HrPayrollController::class, 'updateSettings'])->name('admin.hr-payroll.update');
    Route::post('/hr-payroll/split', [HrPayrollController::class, 'split'])->name('admin.hr-payroll.split');
    Route::post('/hr-payroll/slip-preview', [HrPayrollController::class, 'slipPreview'])->name('admin.hr-payroll.slip-preview');

    // HR Documents (offer letter, experience letter, salary structure, salary slip)
    Route::get('/hr-document', [HrDocumentController::class, 'index'])->name('admin.hr-document.index');
    Route::get('/hr-document/create', [HrDocumentController::class, 'create'])->name('admin.hr-document.create');
    Route::get('/hr-document/users', [HrDocumentController::class, 'users'])->name('admin.hr-document.users');
    Route::post('/hr-document', [HrDocumentController::class, 'store'])->name('admin.hr-document.store');
    Route::get('/hr-document/{id}/edit', [HrDocumentController::class, 'edit'])->name('admin.hr-document.edit');
    Route::get('/hr-document/{id}/print', [HrDocumentController::class, 'print'])->name('admin.hr-document.print');
    Route::get('/hr-document/{id}/download/{format}', [HrDocumentController::class, 'download'])
        ->whereIn('format', ['pdf', 'docx'])->name('admin.hr-document.download');
    Route::put('/hr-document/{id}', [HrDocumentController::class, 'update'])->name('admin.hr-document.update');
    Route::delete('/hr-document/{id}', [HrDocumentController::class, 'destroy'])->name('admin.hr-document.destroy');

    // Page Banner Settings
    Route::get('/page-settings', [PageSettingController::class, 'index'])->name('admin.page-settings.index');
    Route::put('/page-settings/{key}', [PageSettingController::class, 'update'])->name('admin.page-settings.update');
    Route::post('/page-settings/{key}/remove-banner', [PageSettingController::class, 'removeBanner'])->name('admin.page-settings.remove-banner');

    //Enquiry Management
    Route::get('/enquiry',  [EnquiryController::class, 'index'])->name('admin.enquiry.list');
    Route::get('/enquiry/{id}',  [EnquiryController::class, 'show'])->name('admin.enquiry.show');
    Route::delete('/enquiry/{id}',  [EnquiryController::class, 'destroy'])->name('admin.enquiry.delete');
    Route::post('/enquiry/update-status',  [EnquiryController::class, 'updateStatus'])->name('admin.enquiry.update-status');

       //Slider
    Route::get('/slider/create',  [SliderController::class, 'create'])->name('admin.slider.add');
    Route::get('/slider/edit/{id}',  [SliderController::class, 'edit'])->name('admin.slider.edit');
    Route::get('/slider',  [SliderController::class, 'index'])->name('admin.slider.list');
    Route::post('/slider/store',  [SliderController::class, 'store'])->name('admin.slider.store');
    Route::post('/slider/update',  [SliderController::class, 'update'])->name('admin.slider.update');
    Route::post('/slider/update-status',  [SliderController::class, 'update_status'])->name('admin.update-slider-status');
  
    //User Management
    Route::get('/user/create',  [UserController::class, 'create'])->name('admin.user.add');
    Route::get('/user/edit/{id}',  [UserController::class, 'edit'])->name('admin.user.edit');
    Route::get('/user',  [UserController::class, 'index'])->name('admin.user.list');
    Route::post('/user/store',  [UserController::class, 'store'])->name('admin.user.store');
    Route::post('/user/update',  [UserController::class, 'update'])->name('admin.user.update');
    Route::post('/user/update-status',  [UserController::class, 'updateStatus'])->name('admin.user.update-status');
    Route::delete('/user/delete/{id}',  [UserController::class, 'destroy'])->name('admin.user.delete');
    Route::post('/user/login-as/{id}',  [UserController::class, 'loginAsUser'])->name('admin.user.login-as');

    //Partners Management
    Route::resource('partners', \App\Http\Controllers\Admin\PartnerController::class)->names([
        'index' => 'admin.partners.index',
        'create' => 'admin.partners.create',
        'store' => 'admin.partners.store',
        'show' => 'admin.partners.show',
        'edit' => 'admin.partners.edit',
        'update' => 'admin.partners.update',
        'destroy' => 'admin.partners.destroy'
    ]);

    //Testimonials Management
    Route::resource('testimonials', \App\Http\Controllers\Admin\TestimonialController::class)->names([
        'index' => 'admin.testimonials.index',
        'create' => 'admin.testimonials.create',
        'store' => 'admin.testimonials.store',
        'show' => 'admin.testimonials.show',
        'edit' => 'admin.testimonials.edit',
        'update' => 'admin.testimonials.update',
        'destroy' => 'admin.testimonials.destroy'
    ]);
    Route::post('/testimonials/{testimonial}/update-status', [\App\Http\Controllers\Admin\TestimonialController::class, 'updateStatus'])->name('admin.testimonials.update-status');
  
});

// Public routes for Join Us form
Route::post('/submit-join-us', [FrontController::class, 'submit_join_us'])->name('front.submit-join-us');
Route::post('/submit-enquiry', [FrontController::class, 'submit_enquiry'])->name('front.submit-enquiry');

// Internship Program Routes
Route::get('/internship-programs', [FrontController::class, 'internship_list'])->name('front.internship.list');
Route::get('/internship-program/{slug}', [FrontController::class, 'internship_detail'])->name('front.internship.detail');
Route::get('/internship-program', [FrontController::class, 'internship'])->name('front.internship');
Route::post('/internship/enquiry', [FrontController::class, 'internship_enquiry'])->name('front.internship.enquiry');
Route::post('/internship/send-otp', [FrontController::class, 'sendOtp'])->name('front.internship.send-otp');
Route::post('/internship/verify-otp', [FrontController::class, 'verifyOtp'])->name('front.internship.verify-otp');

// Internship Payment & Enrollment
Route::get('/internship-pay/{token}', [FrontController::class, 'internship_payment'])->name('front.internship.payment');
Route::post('/internship/create-order', [FrontController::class, 'internship_create_order'])->name('front.internship.create-order');
Route::post('/internship/verify-payment', [FrontController::class, 'internship_verify_payment'])->name('front.internship.verify-payment');
Route::get('/internship/enrollment-success/{enrollmentId}', [FrontController::class, 'internship_enrollment_success'])->name('front.internship.enrollment.success');

Route::group( ['middleware' => 'front.auth'], function(){
  Route::get('/dashboard',  [FrontController::class, 'dashboard'])->name('front.dashboard');
  Route::get('/profile',  [FrontController::class, 'profile'])->name('front.profile');
  Route::post('/update-profile',  [FrontController::class, 'update_profile'])->name('front.update-profile');
  Route::get('/change-password',  [FrontController::class, 'change_password'])->name('front.change-password');
  Route::post('/update-password',  [FrontController::class, 'update_password'])->name('front.update-password');
  Route::get('/resume-upload',  [FrontController::class, 'resume_upload'])->name('front.resume-upload');
  Route::post('/upload-resume',  [FrontController::class, 'upload_resume'])->name('front.upload-resume');
  Route::post('/delete-resume',  [FrontController::class, 'delete_resume'])->name('front.delete-resume');
  Route::get('/enquiry-form',  [FrontController::class, 'enquiry_form'])->name('front.enquiry-form');
  Route::redirect('/wishlist', '/dashboard')->name('front.fav_list');

  // Internship: user dashboard & certificate
  Route::get('/my-internships', [FrontController::class, 'my_internships'])->name('front.internship.my-internships');
  Route::get('/my-internships/{enrollmentId}/certificate', [FrontController::class, 'download_certificate'])->name('front.internship.certificate');
});

// Admin impersonation — return to admin (public, no middleware: session carries the admin ID)
Route::post('/admin-return', [\App\Http\Controllers\Admin\UserController::class, 'returnToAdmin'])->name('admin.user.return-to-admin');
