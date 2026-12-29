<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MediaFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaController extends Controller
{
    protected $disk = 'public';
    protected $mediaRoot = 'media';
    protected $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'pdf', 'doc', 'docx', 'xls', 'xlsx', 'mp4'];
    protected $allowedMimes = [
        'image/jpeg', 'image/png', 'image/gif', 'image/webp',
        'application/pdf',
        'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'application/vnd.ms-excel', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'video/mp4',
    ];

    /**
     * Display media library index
     */
    public function index()
    {
        return view('admin.media.index');
    }

    /**
     * Get all folders recursively
     */
    public function getFolders(Request $request)
    {
        try {
            $path = $request->query('path', $this->mediaRoot);
            
            // Ensure path is within media directory
            if (!$this->isPathValid($path)) {
                return response()->json(['error' => 'Invalid path'], 403);
            }

            if (!Storage::disk($this->disk)->exists($path)) {
                return response()->json(['folders' => []]);
            }

            $folders = [];
            $contents = Storage::disk($this->disk)->directories($path);

            foreach ($contents as $folder) {
                $folderName = basename($folder);
                $fullPath = storage_path('app/' . $this->disk . '/' . $folder);
                $folders[] = [
                    'name' => $folderName,
                    'path' => $folder,
                    'relativePath' => str_replace('\\', '/', $folder),
                    'timestamp' => filemtime($fullPath) ?: time(),
                ];
            }

            // Sort folders alphabetically
            usort($folders, function ($a, $b) {
                return strcmp($a['name'], $b['name']);
            });

            return response()->json(['folders' => $folders]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Get files in folder
     */
    public function getFiles(Request $request)
    {
        try {
            $path = $request->query('path', $this->mediaRoot);
            $sort = $request->query('sort', 'name-asc'); // name-asc, name-desc, date-desc

            // Ensure path is within media directory
            if (!$this->isPathValid($path)) {
                return response()->json(['error' => 'Invalid path'], 403);
            }

            if (!Storage::disk($this->disk)->exists($path)) {
                return response()->json(['files' => []]);
            }

            $files = [];
            $contents = Storage::disk($this->disk)->files($path);

            foreach ($contents as $file) {
                $fileName = basename($file);
                $filePath = str_replace('\\', '/', $file);
                $size = Storage::disk($this->disk)->size($file);
                $extension = pathinfo($fileName, PATHINFO_EXTENSION);
                $fullPath = storage_path('app/' . $this->disk . '/' . $filePath);
                $mimeType = mime_content_type($fullPath) ?: 'application/octet-stream';
                $lastModified = filemtime($fullPath) ?: time();

                $files[] = [
                    'name' => $fileName,
                    'path' => $filePath,
                    'url' => asset('storage/' . $filePath) . '?v=' . $lastModified,
                    'size' => $size,
                    'sizeFormatted' => $this->formatBytes($size),
                    'extension' => strtolower($extension),
                    'mimeType' => $mimeType,
                    'timestamp' => $lastModified,
                    'isImage' => strpos($mimeType, 'image/') === 0,
                ];
            }

            // Sort files
            usort($files, function ($a, $b) use ($sort) {
                switch ($sort) {
                    case 'name-desc':
                        return strcmp($b['name'], $a['name']);
                    case 'date-desc':
                        return $b['timestamp'] - $a['timestamp'];
                    case 'date-asc':
                        return $a['timestamp'] - $b['timestamp'];
                    default: // name-asc
                        return strcmp($a['name'], $b['name']);
                }
            });

            return response()->json(['files' => $files]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Create new folder
     */
    public function createFolder(Request $request)
    {
        try {
            $request->validate([
                'folderName' => 'required|string|max:255|regex:/^[a-zA-Z0-9_\-]+$/',
                'path' => 'required|string',
            ]);

            $parentPath = $request->input('path');
            $folderName = $request->input('folderName');

            if (!$this->isPathValid($parentPath)) {
                return response()->json(['error' => 'Invalid path'], 403);
            }

            $newFolderPath = $parentPath . '/' . $folderName;

            if (Storage::disk($this->disk)->exists($newFolderPath)) {
                return response()->json(['error' => 'Folder already exists'], 409);
            }

            Storage::disk($this->disk)->makeDirectory($newFolderPath);

            return response()->json([
                'success' => true,
                'message' => 'Folder created successfully',
                'folder' => [
                    'name' => $folderName,
                    'path' => $newFolderPath,
                    'relativePath' => str_replace('\\', '/', $newFolderPath),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Rename folder
     */
    public function renameFolder(Request $request)
    {
        try {
            $request->validate([
                'oldPath' => 'required|string',
                'newName' => 'required|string|max:255|regex:/^[a-zA-Z0-9_\-]+$/',
            ]);

            $oldPath = $request->input('oldPath');
            $newName = $request->input('newName');

            if (!$this->isPathValid($oldPath)) {
                return response()->json(['error' => 'Invalid path'], 403);
            }

            if (!Storage::disk($this->disk)->exists($oldPath)) {
                return response()->json(['error' => 'Folder not found'], 404);
            }

            $parentPath = dirname($oldPath);
            $newPath = $parentPath . '/' . $newName;

            if (Storage::disk($this->disk)->exists($newPath)) {
                return response()->json(['error' => 'Folder name already exists'], 409);
            }

            // Move directory
            Storage::disk($this->disk)->move($oldPath, $newPath);

            return response()->json([
                'success' => true,
                'message' => 'Folder renamed successfully',
                'newPath' => str_replace('\\', '/', $newPath),
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Delete folder
     */
    public function deleteFolder(Request $request)
    {
        try {
            $request->validate([
                'path' => 'required|string',
            ]);

            $path = $request->input('path');

            if (!$this->isPathValid($path)) {
                return response()->json(['error' => 'Invalid path'], 403);
            }

            if (!Storage::disk($this->disk)->exists($path)) {
                return response()->json(['error' => 'Folder not found'], 404);
            }

            // Prevent deleting root media folder
            if ($path === $this->mediaRoot) {
                return response()->json(['error' => 'Cannot delete root media folder'], 403);
            }

            Storage::disk($this->disk)->deleteDirectory($path);

            return response()->json([
                'success' => true,
                'message' => 'Folder deleted successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Upload file
     */
    public function uploadFile(Request $request)
    {
        try {
            $request->validate([
                'file' => 'required|file|mimes:jpg,jpeg,png,gif,webp,pdf,doc,docx,xls,xlsx,mp4|max:51200', // 50MB
                'path' => 'required|string',
            ]);

            $path = $request->input('path');

            if (!$this->isPathValid($path)) {
                return response()->json(['error' => 'Invalid path'], 403);
            }

            if (!Storage::disk($this->disk)->exists($path)) {
                Storage::disk($this->disk)->makeDirectory($path);
            }

            $file = $request->file('file');
            $ext = strtolower($file->extension() ?: $file->getClientOriginalExtension());
            if (!in_array($ext, $this->allowedExtensions, true)) {
                return response()->json(['error' => 'File type not allowed'], 422);
            }
            $base = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'file';
            $fileName = time() . '_' . $base . '_' . Str::random(6) . '.' . $ext;
            $filePath = $path . '/' . $fileName;

            $file->storeAs($path, $fileName, $this->disk);

            $fullPath = storage_path('app/' . $this->disk . '/' . str_replace('\\', '/', $filePath));
            $mimeType = $file->getMimeType() ?: mime_content_type($fullPath);

            // Save to MediaFile model
            MediaFile::create([
                'name' => basename($file->getClientOriginalName()),
                'file_name' => $fileName,
                'path' => str_replace('\\', '/', $filePath),
                'extension' => $ext,
                'mime' => $mimeType,
                'size' => $file->getSize(),
                'folder_path' => $path !== $this->mediaRoot ? str_replace($this->mediaRoot . '/', '', $path) : null,
                'uploaded_by' => auth()->id(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'File uploaded successfully',
                'file' => [
                    'name' => $fileName,
                    'path' => str_replace('\\', '/', $filePath),
                    'url' => asset('storage/' . str_replace('\\', '/', $filePath)),
                    'size' => $file->getSize(),
                    'sizeFormatted' => $this->formatBytes($file->getSize()),
                    'extension' => $ext,
                    'mimeType' => $mimeType,
                    'isImage' => strpos($mimeType, 'image/') === 0,
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Upload file from URL (SSRF & file-type hardened)
     */
    public function uploadFromUrl(Request $request)
    {
        try {
            $request->validate([
                'url' => 'required|url|max:2048',
                'path' => 'required|string',
            ]);

            $url = $request->input('url');
            $path = $request->input('path');

            if (!$this->isPathValid($path)) {
                return response()->json(['error' => 'Invalid path'], 403);
            }

            // SSRF protection: only public HTTP(S) hosts
            $parsed = parse_url($url);
            $scheme = strtolower($parsed['scheme'] ?? '');
            $host = $parsed['host'] ?? '';
            if (!in_array($scheme, ['http', 'https'], true) || $host === '') {
                return response()->json(['error' => 'Only HTTP/HTTPS URLs are allowed'], 422);
            }
            $ips = gethostbynamel($host) ?: [];
            if (empty($ips)) {
                return response()->json(['error' => 'Unable to resolve host'], 422);
            }
            foreach ($ips as $ip) {
                if (!filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                    return response()->json(['error' => 'Private or reserved URLs are not allowed'], 403);
                }
            }

            if (!Storage::disk($this->disk)->exists($path)) {
                Storage::disk($this->disk)->makeDirectory($path);
            }

            $context = stream_context_create([
                'http' => [
                    'timeout' => 10,
                    'follow_location' => 0,
                    'user_agent' => 'DreamValleyMediaFetcher/1.0',
                ],
            ]);
            $fileContent = @file_get_contents($url, false, $context, 0, 20 * 1024 * 1024 + 1);
            if ($fileContent === false || strlen($fileContent) === 0) {
                return response()->json(['error' => 'Could not download file from URL'], 400);
            }
            if (strlen($fileContent) > 20 * 1024 * 1024) {
                return response()->json(['error' => 'File exceeds 20MB limit'], 422);
            }

            $finfo = new \finfo(FILEINFO_MIME_TYPE);
            $mimeType = $finfo->buffer($fileContent) ?: 'application/octet-stream';
            $mimeToExt = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/gif' => 'gif',
                'image/webp' => 'webp',
                'application/pdf' => 'pdf',
            ];
            if (!isset($mimeToExt[$mimeType])) {
                return response()->json(['error' => 'Downloaded file type is not allowed'], 422);
            }

            $ext = $mimeToExt[$mimeType];
            $rawName = basename((string) parse_url($url, PHP_URL_PATH));
            $base = Str::slug(pathinfo($rawName, PATHINFO_FILENAME)) ?: 'remote';
            $fileName = time() . '_' . $base . '_' . Str::random(6) . '.' . $ext;

            $filePath = $path . '/' . $fileName;
            Storage::disk($this->disk)->put(str_replace('\\', '/', $filePath), $fileContent, 'public');

            // Save to MediaFile model
            MediaFile::create([
                'name' => $base . '.' . $ext,
                'file_name' => $fileName,
                'path' => str_replace('\\', '/', $filePath),
                'extension' => $ext,
                'mime' => $mimeType,
                'size' => strlen($fileContent),
                'folder_path' => $path !== $this->mediaRoot ? str_replace($this->mediaRoot . '/', '', $path) : null,
                'uploaded_by' => auth()->id(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'File uploaded from URL successfully',
                'file' => [
                    'name' => $fileName,
                    'path' => str_replace('\\', '/', $filePath),
                    'url' => asset('storage/' . str_replace('\\', '/', $filePath)),
                    'size' => strlen($fileContent),
                    'sizeFormatted' => $this->formatBytes(strlen($fileContent)),
                    'extension' => $ext,
                    'mimeType' => $mimeType,
                    'isImage' => strpos($mimeType, 'image/') === 0,
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Rename file
     */
    public function renameFile(Request $request)
    {
        try {
            $request->validate([
                'oldPath' => 'required|string',
                'newName' => 'required|string|max:200|regex:/^[a-zA-Z0-9_\-\s]+$/',
            ]);

            $oldPath = $request->input('oldPath');
            $newName = trim($request->input('newName'));

            if (!$this->isPathValid($oldPath)) {
                return response()->json(['error' => 'Invalid path'], 403);
            }

            if (!Storage::disk($this->disk)->exists($oldPath)) {
                return response()->json(['error' => 'File not found'], 404);
            }

            $parentPath = dirname($oldPath);
            $extension = strtolower(pathinfo($oldPath, PATHINFO_EXTENSION));
            if (!in_array($extension, $this->allowedExtensions, true)) {
                return response()->json(['error' => 'File type not allowed'], 422);
            }
            $newFileName = basename($newName) . '.' . $extension;
            $newPath = $parentPath . '/' . $newFileName;

            if (!$this->isPathValid($newPath)) {
                return response()->json(['error' => 'Invalid destination path'], 403);
            }

            if (Storage::disk($this->disk)->exists($newPath)) {
                return response()->json(['error' => 'File name already exists'], 409);
            }

            Storage::disk($this->disk)->move($oldPath, $newPath);

            // Update MediaFile record
            MediaFile::where('path', str_replace('\\', '/', $oldPath))->update([
                'name' => $newName,
                'file_name' => $newFileName,
                'path' => str_replace('\\', '/', $newPath),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'File renamed successfully',
                'newPath' => str_replace('\\', '/', $newPath),
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Delete file
     */
    public function deleteFile(Request $request)
    {
        try {
            $request->validate([
                'path' => 'required|string',
            ]);

            $path = $request->input('path');

            if (!$this->isPathValid($path)) {
                return response()->json(['error' => 'Invalid path'], 403);
            }

            if (!Storage::disk($this->disk)->exists($path)) {
                return response()->json(['error' => 'File not found'], 404);
            }

            Storage::disk($this->disk)->delete($path);

            // Delete from MediaFile model
            MediaFile::where('path', str_replace('\\', '/', $path))->delete();

            return response()->json([
                'success' => true,
                'message' => 'File deleted successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Download file
     */
    public function downloadFile(Request $request)
    {
        try {
            $request->validate([
                'path' => 'required|string',
            ]);

            $path = $request->input('path');

            if (!$this->isPathValid($path)) {
                return response()->json(['error' => 'Invalid path'], 403);
            }

            if (!Storage::disk($this->disk)->exists($path)) {
                return response()->json(['error' => 'File not found'], 404);
            }

            $fullPath = storage_path('app/' . $this->disk . '/' . $path);
            return response()->download($fullPath);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Validate if path is within media directory
     */
    protected function isPathValid($path)
    {
        if (!is_string($path) || $path === '' || str_contains($path, "\0") || str_contains($path, '\\') || str_contains($path, '..')) {
            return false;
        }
        return $path === $this->mediaRoot || str_starts_with($path, $this->mediaRoot . '/');
    }

    /**
     * Format bytes to human-readable format
     */
    protected function formatBytes($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= (1 << (10 * $pow));

        return round($bytes, $precision) . ' ' . $units[$pow];
    }
}
