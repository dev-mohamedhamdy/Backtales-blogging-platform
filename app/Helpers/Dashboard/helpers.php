<?php

use App\Models\Dashboard\Admins\Admin;
use App\Models\Dashboard\Categories\Category;

// Check if there is at least one admin with the role 'owner'
if (!function_exists('has_owner')) {
    function has_owner(){
        return Admin::where('role', 'owner')->exists();
    }
}

if (! function_exists('categories_levels')) {

    /**
     * Assign levels (5 to 1) to all categories based on their number of posts.
     * - The top 20% categories with the most posts get level 5
     * - The next 20% get level 4, and so on down to level 1
     * - If all categories have 0 posts, all categories are assigned level 1
     *
     * @return array<string, int>  Array where key = category name, value = level number
     */
    function categories_levels(): array
    {
        // Load all categories with their related posts
        $categories = Category::with('posts')->get();

        if ($categories->isEmpty()) {
            return []; // return empty array if no categories exist
        }

        // Check if all categories have 0 posts
        $allZero = $categories->every(fn($cat) => $cat->posts->count() === 0);
        if ($allZero) {
            // All categories get level 1
            return $categories->pluck(1, 'name')->toArray();
        }

        // Sort categories descending by number of posts
        $categories = $categories->sortByDesc(fn($cat) => $cat->posts->count())->values();

        $total = $categories->count();
        $perLevel = max(1, ceil($total * 0.20)); // 20% per level

        $result = [];

        // Assign levels: 5 → 1 based on index in sorted list
        foreach ($categories as $index => $category) {
            if ($index < $perLevel) {
                $level = 5;
            } elseif ($index < $perLevel * 2) {
                $level = 4;
            } elseif ($index < $perLevel * 3) {
                $level = 3;
            } elseif ($index < $perLevel * 4) {
                $level = 2;
            } else {
                $level = 1;
            }

            // Save category name => level
            $result[$category->name] = $level;
        }

        return $result; // return the final array
    }
}

if (! function_exists('avatar_url')) {

    /**
     * Get the avatar image URL for a given record.
     *
     * This helper checks if the record has a profile and a custom avatar.
     * If an avatar exists, it returns the stored avatar path.
     * Otherwise, it falls back to a default avatar based on gender,
     * or a generic default image if gender is not defined.
     *
     * @param  mixed   $record  The model instance that may have a related profile
     * @param  string  $driver  The storage driver/folder name (e.g. web, dashboard)
     * @return string           The full URL to the avatar image
     */
    function avatar_url($record, $driver) {
        // Return the user's avatar only if the record exists, the profile is loaded,
        // and the avatar value is a valid absolute URL.
        if($record && $record->profile && filter_var($record->profile->avatar, FILTER_VALIDATE_URL) !== false ){
            return $record->profile->avatar;
        }
        return trim(
            // If the record has a profile and a custom avatar, use it
            $record && $record->profile && $record->profile->avatar
                ? asset('storage/' . $driver . '/assets/images/avatar/' . $record->profile->avatar)

                // Otherwise, use a default avatar based on gender
                : asset(
                    'assets/images/avatar/default/' .
                    (
                        optional($record?->profile)->gender === 'male'
                            ? 'male.jpg'          // Default avatar for male
                            : (
                                optional($record?->profile)->gender === 'female'
                                    ? 'female.jpg' // Default avatar for female
                                    : 'default-avatar.png' // Generic default avatar
                            )
                    )
                )
        );
    }

// Check if the function 'number_short' does not already exist to avoid redeclaration errors
if (!function_exists('number_short')) {

    /**
     * Convert a large number into a shortened format with suffixes.
     *
     * Examples:
     *  - 1500 becomes "1.5k"
     *  - 2000000 becomes "2M"
     *
     * @param int|float $num The number to shorten
     * @return string|int Shortened number with suffix or original number if below 1000
     */
    function number_short($num) {
        // If number is 1 million or more, divide by 1,000,000 and append 'M'
        $m = request()->is('en/*') ? 'M' : ' مليون';
        $k = request()->is('en/*') ? 'K' : ' الف';
        if ($num >= 1000000) {
            return round($num / 1000000, 1) . $m;
        } 
        // If number is 1 thousand or more, divide by 1,000 and append 'k'
        elseif ($num >= 1000) {
            return round($num / 1000, 1) . $k;
        }
        // Return the original number if less than 1000
        return $num;
    }
}

if (!function_exists('translateMonthsToArabic')) {
    function translateMonthsToArabic(array $monthsEn): array {
        $monthsAr = [
            "Jan" => "يناير",
            "Feb" => "فبراير",
            "Mar" => "مارس",
            "Apr" => "أبريل",
            "May" => "مايو",
            "Jun" => "يونيو",
            "Jul" => "يوليو",
            "Aug" => "أغسطس",
            "Sep" => "سبتمبر",
            "Oct" => "أكتوبر",
            "Nov" => "نوفمبر",
            "Dec" => "ديسمبر",
        ];

        return array_map(function ($value) use ($monthsAr) {
            if (preg_match('/^([A-Za-z]{3})-(\d{4})$/', $value, $matches)) {
                $monthEn = $matches[1];
                $year = $matches[2];

                $monthAr = $monthsAr[$monthEn] ?? $monthEn;
                return $monthAr . '-' . $year;
            }

            return $monthsAr[$value] ?? $value;
        }, $monthsEn);
    }
}

}
