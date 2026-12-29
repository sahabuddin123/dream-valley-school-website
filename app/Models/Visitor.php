<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Visitor extends Model
{
    use HasFactory;

    protected $fillable = ['ip_address', 'user_agent', 'visited_at', 'page_path'];

    protected $casts = [
        'visited_at' => 'datetime',
    ];

    /**
     * Get total number of visitors (unique by IP)
     */
    public static function getTotalVisitors()
    {
        return self::distinct('ip_address')->count('ip_address');
    }

    /**
     * Get visitors this month (unique by IP)
     */
    public static function getThisMonthVisitors()
    {
        $start = Carbon::now()->startOfMonth();
        $end = Carbon::now()->endOfMonth();
        
        return self::whereBetween('visited_at', [$start, $end])
            ->distinct('ip_address')
            ->count('ip_address');
    }

    /**
     * Get visitors today (unique by IP)
     */
    public static function getTodayVisitors()
    {
        $start = Carbon::today()->startOfDay();
        $end = Carbon::today()->endOfDay();
        
        return self::whereBetween('visited_at', [$start, $end])
            ->distinct('ip_address')
            ->count('ip_address');
    }

    /**
     * Get visitor stats
     */
    public static function getStats()
    {
        return [
            'total_visitors' => self::getTotalVisitors(),
            'this_month' => self::getThisMonthVisitors(),
            'today' => self::getTodayVisitors(),
        ];
    }
}
