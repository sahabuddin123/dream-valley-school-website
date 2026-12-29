<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Visitor;
use Illuminate\Http\Request;

class VisitorStatsController extends Controller
{
    public function index()
    {
        $stats = Visitor::getStats();
        $recentVisitors = Visitor::orderBy('visited_at', 'desc')->take(50)->get();
        
        return view('admin.visitor-stats.index', compact('stats', 'recentVisitors'));
    }
}
