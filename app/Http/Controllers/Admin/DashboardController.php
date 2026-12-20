<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Course;
use App\Models\Blog;
use App\Models\Category;
use App\Models\Enquiry;
use App\Models\Partner;
use App\Models\Slider;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(){
        // Get statistics data
        $stats = [
            'total_users' => User::count(),
            'total_courses' => Course::count(),
            'total_blogs' => Blog::count(),
            'total_categories' => Category::count(),
            'total_enquiries' => Enquiry::count(),
            'total_partners' => Partner::count(),
            'total_sliders' => Slider::count(),
            'active_courses' => Course::where('status', 1)->count(),
            'active_blogs' => Blog::where('status', 1)->count(),
            'recent_users' => User::where('created_at', '>=', Carbon::now()->subDays(7))->count(),
            'recent_courses' => Course::where('created_at', '>=', Carbon::now()->subDays(7))->count(),
            'recent_enquiries' => Enquiry::where('created_at', '>=', Carbon::now()->subDays(7))->count(),
        ];

        // Get recent activities
        $recent_users = User::latest()->take(5)->get();
        $recent_courses = Course::latest()->take(5)->get();
        $recent_enquiries = Enquiry::latest()->take(5)->get();
        $recent_blogs = Blog::latest()->take(5)->get();

        // Get monthly data for charts
        $monthly_users = User::selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->whereYear('created_at', date('Y'))
            ->groupBy('month')
            ->pluck('count', 'month')
            ->toArray();

        $monthly_courses = Course::selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->whereYear('created_at', date('Y'))
            ->groupBy('month')
            ->pluck('count', 'month')
            ->toArray();

        return view('admin.dashboard', compact('stats', 'recent_users', 'recent_courses', 'recent_enquiries', 'recent_blogs', 'monthly_users', 'monthly_courses'));
    }
}
