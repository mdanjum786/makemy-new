<?php
use App\Models\Config;
use Carbon\Carbon;
if (!function_exists('config_data')) {
    function config_data() {
        return Config::first();
    }
}
function timeAgo($dateTime) {
    $now = Carbon::now();
    $createdAt = Carbon::parse($dateTime);
    
    if ($createdAt->isToday()) {
        return 'Today';
    } elseif ($createdAt->isYesterday()) {
        return 'Yesterday';
    }

    $diffInDays = $now->diffInDays($createdAt);

    if ($diffInDays < 30) {
        return $diffInDays . ' day' . ($diffInDays > 1 ? 's' : '') . ' ago';
    } elseif ($diffInDays < 365) {
        $diffInMonths = $createdAt->diffInMonths($now);
        return $diffInMonths . ' month' . ($diffInMonths > 1 ? 's' : '') . ' ago';
    } else {
        $diffInYears = $createdAt->diffInYears($now);
        return $diffInYears . ' year' . ($diffInYears > 1 ? 's' : '') . ' ago';
    }
}