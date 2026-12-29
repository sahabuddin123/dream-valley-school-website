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
                    'url' => asset('storage/' . $filePath),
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
                'file' => 'required|file|max:102400', // 100MB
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
            $fileName = time() . '_' . str_replace(' ', '_', $file->getClientOriginalName());
            $filePath = $path . '/' . $fileName;

            $file->storeAs($path, $fileName, $this->disk);

            $fullPath = storage_path('app/' . $this->disk . '/' . str_replace('\\', '/', $filePath));
            $mimeType = $file->getMimeType() ?: mime_content_type($fullPath);

            // Save to MediaFile model
            MediaFile::create([
                'name' => $file->getClientOriginalName(),
                'file_name' => $fileName,
                'path' => str_replace('\\', '/', $filePath),
                'extension' => strtolower($file->getClientOriginalExtension()),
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
                    'extension' => strtolower($file->getClientOriginalExtension()),
                    'mimeType' => $mimeType,
                    'isImage' => strpos($mimeType, 'image/') === 0,
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Upload file from URL
     */
    public function uploadFromUrl(Request $request)
    {
        try {
            $request->validate([
                'url' => 'required|url',
                'path' => 'required|string',
            ]);

            $url = $request->input('url');
            $path = $request->input('path');

            if (!$this->isPathValid($path)) {
                return response()->json(['error' => 'Invalid path'], 403);
            }

            if (!Storage::disk($this->disk)->exists($path)) {
                Storage::disk($this->disk)->makeDirectory($path);
            }

            // Download file
            $fileContent = @file_get_contents($url);
            if ($fileContent === false) {
                return response()->json(['error' => 'Could not download file from URL'], 400);
            }

            $fileName = basename(parse_url($url, PHP_URL_PATH));
            if (empty($fileName) || strpos($fileName, '.') === false) {
                $fileName = time() . '_file';
            } else {
                $fileName = time() . '_' . $fileName;
            }

            $filePath = $path . '/' . $fileName;
            Storage::disk($this->disk)->put(str_replace('\\', '/', $filePath), $fileContent, 'public');

            $fullPath = storage_path('app/' . $this->disk . '/' . str_replace('\\', '/', $filePath));
            $mimeType = mime_content_type($fullPath) ?: 'application/octet-stream';

            // Save to MediaFile model
            MediaFile::create([
                'name' => basename(parse_url($url, PHP_URL_PATH)),
                'file_name' => $fileName,
                'path' => str_replace('\\', '/', $filePath),
                'extension' => strtolower(pathinfo($fileName, PATHINFO_EXTENSION)),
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
                    'extension' => strtolower(pathinfo($fileName, PATHINFO_EXTENSION)),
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
                'newName' => 'required|string|max:255',
            ]);

            $oldPath = $request->input('oldPath');
            $newName = $request->input('newName');

            if (!$this->isPathValid($oldPath)) {
                return response()->json(['error' => 'Invalid path'], 403);
            }

            if (!Storage::disk($this->disk)->exists($oldPath)) {
                return response()->json(['error' => 'File not found'], 404);
            }

            $parentPath = dirname($oldPath);
            $extension = pathinfo($oldPath, PATHINFO_EXTENSION);
            $newFileName = $newName . '.' . $extension;
            $newPath = $parentPath . '/' . $newFileName;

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
        return strpos($path, '..') === false && strpos($path, $this->mediaRoot) === 0;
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
