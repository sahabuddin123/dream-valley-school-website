<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Gate;
use Illuminate\Pagination\LengthAwarePaginator;

class FileManagerController extends Controller
{
    public function __construct()
    {
        // Require admin/superadmin role via existing role middleware
        $this->middleware('role:superadmin,admin');
    }

    public function index(Request $request)
    {
        // Reuse browse UI
        return $this->browse($request);
    }

    /**
     * Upload file (used by CKEditor upload)
     */
    public function upload(Request $request)
    {
        if (! Gate::allows('manage-filemanager')) {
            abort(403);
        }

        $request->validate([
            'upload' => 'required|file|mimes:jpg,jpeg,png,gif,webp,pdf,doc,docx|max:51200'
        ]);

        $file = $request->file('upload');
        $path = $file->store('uploads/filemanager', 'public');
        $url = Storage::url($path);

        return response()->json([
            'uploaded' => 1,
            'fileName' => basename($path),
            'url' => $url
        ]);
    }

    /**
     * Browse files for CKEditor popup with search & pagination
     */
    public function browse(Request $request)
    {
        if (! Gate::allows('manage-filemanager')) {
            abort(403);
        }

        $allFiles = Storage::disk('public')->files('uploads/filemanager');

        $search = trim($request->input('q', ''));
        if ($search !== '') {
            $allFiles = array_filter($allFiles, function ($f) use ($search) {
                return stripos(basename($f), $search) !== false;
            });
        }

        // sort by modified time desc
        usort($allFiles, function ($a, $b) {
            return Storage::disk('public')->lastModified($b) <=> Storage::disk('public')->lastModified($a);
        });

        $page = max(1, (int)$request->input('page', 1));
        $perPage = 12;
        $total = count($allFiles);
        $sliced = array_slice($allFiles, ($page - 1) * $perPage, $perPage);

        $paginator = new LengthAwarePaginator($sliced, $total, $perPage, $page, [
            'path' => $request->url(),
            'query' => $request->query(),
        ]);

        $funcNum = $request->input('CKEditorFuncNum');
        return view('admin.filemanager.browse', [
            'files' => $paginator,
            'funcNum' => $funcNum,
            'search' => $search
        ]);
    }

    /**
     * Delete file (admin)
     */
    public function delete(Request $request)
    {
        if (! Gate::allows('manage-filemanager')) {
            abort(403);
        }

        $request->validate(['file' => 'required|string']);
        $file = ltrim(str_replace('\\', '/', $request->input('file')), '/');
        if (str_contains($file, '..') || !str_starts_with($file, 'uploads/filemanager/')) {
            return back()->with('error', 'Invalid file path');
        }
        if (Storage::disk('public')->exists($file)) {
            Storage::disk('public')->delete($file);
            return back()->with('success', 'File deleted');
        }
        return back()->with('error', 'File not found');
    }
}
