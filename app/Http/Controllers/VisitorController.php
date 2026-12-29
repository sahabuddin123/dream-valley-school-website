<?php

namespace App\Http\Controllers;

use App\Models\Visitor;
use Illuminate\Http\Request;

class VisitorController extends Controller
{
    /**
     * Record a visitor and return stats
     */
    public function track(Request $request)
    {
        $validated = $request->validate([
            'page_path' => 'nullable|string|max:255',
        ]);

        // Get client IP address
        $ip = $request->ip();
        $userAgent = mb_substr((string) $request->userAgent(), 0, 255);
        $pagePath = $validated['page_path'] ?? mb_substr($request->path(), 0, 255);

        // Record the visitor
        Visitor::create([
            'ip_address' => $ip,
            'user_agent' => $userAgent,
            'page_path' => $pagePath,
            'visited_at' => now(),
        ]);

        // Return stats
        $stats = Visitor::getStats();

        return response()->json($stats);
    }

    /**
     * Get visitor stats without recording
     */
    public function getStats()
    {
        $stats = Visitor::getStats();
        return response()->json($stats);
    }
}
