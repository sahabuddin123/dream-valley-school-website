<?php

namespace App\Http\Controllers\Admin;

use App\Models\Notice;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class NoticeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:superadmin,admin')->except('index', 'show');
    }

    /**
     * Display a listing of the notices.
     */
    public function index()
    {
        $notices = Notice::with('author')
            ->latest()
            ->paginate(10);

        return view('admin.notices.index', compact('notices'));
    }

    /**
     * Show the form for creating a new notice.
     */
    public function create()
    {
        return view('admin.notices.form', ['notice' => null]);
    }

    /**
     * Store a newly created notice in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'published_at' => 'nullable|date',
            'attachment' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png,zip|max:10240', // Max 10MB
        ]);

        $noticeData = [
            'title' => $validated['title'],
            'content' => $validated['content'],
            'published_at' => $validated['published_at'] ?? null,
            'author_id' => auth()->id(),
        ];

        // Handle file upload
        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $base = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'notice';
            $ext = strtolower($file->extension() ?: 'pdf');
            $filename = time() . '_' . $base . '_' . Str::random(6) . '.' . $ext;
            $path = $file->storeAs('notices', $filename, 'public');
            
            $noticeData['attachment_path'] = $path;
            $noticeData['attachment_original_name'] = basename($file->getClientOriginalName());
            $noticeData['attachment_size'] = $file->getSize();
        }

        Notice::create($noticeData);

        return redirect()->route('admin.notices.index')->with('success', 'Notice created successfully!');
    }

    /**
     * Show the form for editing the specified notice.
     */
    public function edit(Notice $notice)
    {
        return view('admin.notices.form', compact('notice'));
    }

    /**
     * Update the specified notice in storage.
     */
    public function update(Request $request, Notice $notice)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'published_at' => 'nullable|date',
            'attachment' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png,zip|max:10240',
            'remove_attachment' => 'nullable|boolean',
        ]);

        $noticeData = [
            'title' => $validated['title'],
            'content' => $validated['content'],
            'published_at' => $validated['published_at'] ?? null,
        ];

        // Handle file removal
        if ($validated['remove_attachment'] ?? false) {
            $notice->deleteAttachment();
            $noticeData['attachment_path'] = null;
            $noticeData['attachment_original_name'] = null;
            $noticeData['attachment_size'] = null;
        }

        // Handle new file upload
        if ($request->hasFile('attachment')) {
            // Delete old attachment if exists
            $notice->deleteAttachment();

            $file = $request->file('attachment');
            $base = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'notice';
            $ext = strtolower($file->extension() ?: 'pdf');
            $filename = time() . '_' . $base . '_' . Str::random(6) . '.' . $ext;
            $path = $file->storeAs('notices', $filename, 'public');
            
            $noticeData['attachment_path'] = $path;
            $noticeData['attachment_original_name'] = basename($file->getClientOriginalName());
            $noticeData['attachment_size'] = $file->getSize();
        }

        $notice->update($noticeData);

        return redirect()->route('admin.notices.index')->with('success', 'Notice updated successfully!');
    }

    /**
     * Remove the specified notice from storage.
     */
    public function destroy(Notice $notice)
    {
        $notice->deleteAttachment();
        $notice->delete();

        return redirect()->route('admin.notices.index')->with('success', 'Notice deleted successfully!');
    }

    /**
     * Download notice attachment
     */
    public function download(Notice $notice)
    {
        if (!$notice->hasAttachment()) {
            return redirect()->route('admin.notices.index')->with('error', 'No attachment found.');
        }

        if (!Storage::disk('public')->exists($notice->attachment_path)) {
            return redirect()->route('admin.notices.index')->with('error', 'File not found.');
        }

        return Storage::disk('public')->download($notice->attachment_path, $notice->attachment_original_name);
    }
}
