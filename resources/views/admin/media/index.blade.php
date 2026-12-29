@extends('admin.layouts.vali')

@section('title', 'Media Library')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col">
            <h1 class="h3 d-inline-block">Media Library</h1>
        </div>
        <div class="col-auto">
            <button class="btn btn-primary" onclick="openUploadModal()">
                <i class="bi bi-cloud-upload"></i> Upload
            </button>
        </div>
    </div>

    <div class="row">
        <!-- Folders Sidebar -->
        <div class="col-lg-3 mb-4">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">Folders</h6>
                </div>
                <div class="card-body p-0">
                    <div id="foldersList" style="max-height: 600px; overflow-y: auto;">
                        <div class="text-center py-4 text-muted">
                            <i class="bi bi-folder2"></i> Loading...
                        </div>
                    </div>
                </div>
                <div class="card-footer border-top">
                    <button class="btn btn-sm btn-outline-secondary w-100" onclick="showCreateFolderModal()">
                        <i class="bi bi-plus"></i> New Folder
                    </button>
                </div>
            </div>
        </div>

        <!-- Files Area -->
        <div class="col-lg-9 mb-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-0 d-inline-block">Files</h6>
                        <small class="text-muted" id="fileCount"> (0 files)</small>
                    </div>
                    <div>
                        <select class="form-select form-select-sm" style="width: auto;" onchange="sortFiles(this.value)">
                            <option value="name-asc">Sort: Name (A-Z)</option>
                            <option value="name-desc">Sort: Name (Z-A)</option>
                            <option value="date-desc">Sort: Newest First</option>
                            <option value="date-asc">Sort: Oldest First</option>
                            <option value="size-desc">Sort: Largest First</option>
                            <option value="size-asc">Sort: Smallest First</option>
                        </select>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-8">
                            <input type="text" class="form-control" id="searchInput" placeholder="Search files..." onkeyup="filterFiles()">
                        </div>
                    </div>

                    <div id="filesGrid" class="row g-3" style="min-height: 400px;">
                        <div class="col-12 text-center py-5 text-muted">
                            <i class="bi bi-file-earmark" style="font-size: 3rem;"></i>
                            <p class="mt-3">Select a folder or upload files to get started</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Preview Modal -->
    <div class="modal fade" id="previewModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="previewTitle">File Preview</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="previewContent">
                    <!-- Preview content loaded here -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" onclick="downloadSelectedFile()">
                        <i class="bi bi-download"></i> Download
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Upload Modal -->
    <div class="modal fade" id="uploadModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title">Upload Files</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <ul class="nav nav-tabs mb-3" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="local-tab" data-bs-toggle="tab" data-bs-target="#localTab" type="button">Local Upload</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="url-tab" data-bs-toggle="tab" data-bs-target="#urlTab" type="button">From URL</button>
                        </li>
                    </ul>

                    <!-- Local Upload -->
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="localTab">
                            <div class="border-2 border-dashed p-4 text-center rounded" id="dropZone" style="border: 2px dashed #dee2e6; cursor: pointer;">
                                <i class="bi bi-cloud-upload" style="font-size: 2rem; color: #6c757d;"></i>
                                <p class="mt-3 mb-2">Drag and drop files here or click to browse</p>
                                <small class="text-muted">Maximum file size: 100MB</small>
                                <input type="file" id="fileInput" class="d-none" multiple>
                            </div>
                            <div id="uploadProgress" class="mt-3" style="display: none;">
                                <div class="progress">
                                    <div class="progress-bar progress-bar-striped progress-bar-animated" id="progressBar" role="progressbar" style="width: 0%"></div>
                                </div>
                                <small id="progressText" class="text-muted">Uploading...</small>
                            </div>
                        </div>

                        <!-- URL Upload -->
                        <div class="tab-pane fade" id="urlTab">
                            <div class="mb-3">
                                <label class="form-label">File URL</label>
                                <input type="url" class="form-control" id="urlInput" placeholder="https://example.com/image.jpg">
                            </div>
                            <button class="btn btn-primary w-100" onclick="uploadFromUrl()">Upload from URL</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Create Folder Modal -->
    <div class="modal fade" id="createFolderModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title">Create New Folder</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Folder Name</label>
                        <input type="text" class="form-control" id="folderNameInput" placeholder="e.g., my-folder">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="createFolder()">Create</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
let currentPath = 'media';
let allFiles = [];
let selectedFile = null;

document.addEventListener('DOMContentLoaded', function() {
    loadFolders();
    loadFiles();

    // Drag and drop
    const dropZone = document.getElementById('dropZone');
    const fileInput = document.getElementById('fileInput');
    
    if (dropZone) {
        dropZone.addEventListener('dragover', e => {
            e.preventDefault();
            dropZone.style.backgroundColor = '#f8f9fa';
        });
        dropZone.addEventListener('dragleave', () => {
            dropZone.style.backgroundColor = '';
        });
        dropZone.addEventListener('drop', e => {
            e.preventDefault();
            dropZone.style.backgroundColor = '';
            const files = Array.from(e.dataTransfer.files);
            uploadLocalFiles(files);
        });
        dropZone.addEventListener('click', () => {
            if (fileInput) fileInput.click();
        });
    }

    if (fileInput) {
        fileInput.addEventListener('change', e => {
            uploadLocalFiles(Array.from(e.target.files));
        });
    }
    });

function escMediaHtml(str) {
    return String(str ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
}

function loadFolders() {
    const foldersList = document.getElementById('foldersList');
    if (!foldersList) return;
    
    fetch(`{{ route('admin.media.folders') }}?path=${encodeURIComponent(currentPath || 'media')}`, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(r => r.json())
    .then(data => {
        if (data.success && foldersList) {
            foldersList.innerHTML = '';
            if (!data.data || data.data.length === 0) {
                foldersList.innerHTML = '<p class="text-muted p-3 mb-0">No subfolders</p>';
                return;
            }
            data.data.forEach(folder => {
                const el = document.createElement('div');
                el.className = 'list-group-item list-group-item-action cursor-pointer';
                el.innerHTML = '<i class="bi bi-folder"></i> ' + escMediaHtml(folder.name);
                el.addEventListener('click', () => navigateToFolder(folder.path));
                foldersList.appendChild(el);
            });
        }
    })
    .catch(err => console.error('Error loading folders:', err));
}

function loadFiles() {
    const filesGrid = document.getElementById('filesGrid');
    const fileCount = document.getElementById('fileCount');
    if (!filesGrid) return;
    
    fetch(`{{ route('admin.media.files') }}?path=${encodeURIComponent(currentPath || 'media')}&sort=name-asc`, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            allFiles = data.data || [];
            renderFiles(allFiles);
            if (fileCount) {
                fileCount.textContent = ` (${allFiles.length} file${allFiles.length !== 1 ? 's' : ''})`;
            }
        }
    })
    .catch(err => console.error('Error loading files:', err));
}

function renderFiles(files) {
    const grid = document.getElementById('filesGrid');
    if (!grid || !files) return;
    
    grid.innerHTML = '';
    if (files.length === 0) {
        grid.innerHTML = '<div class="col-12 text-center py-5 text-muted"><i class="bi bi-file-earmark" style="font-size: 3rem;"></i><p class="mt-3">No files in this folder</p></div>';
        return;
    }

    files.forEach(file => {
        const col = document.createElement('div');
        col.className = 'col-md-4 col-lg-3';
        const card = document.createElement('div');
        card.className = 'card h-100 cursor-pointer';
        card.innerHTML = `<div class="card-body text-center">${getFileIcon(String(file.mime || ''))}<h6 class="card-title mt-2 text-truncate" title="${escMediaHtml(file.name)}">${escMediaHtml(file.name)}</h6><small class="text-muted">${escMediaHtml(formatBytes(file.size))}</small></div>`;
        card.addEventListener('click', () => selectFile(file.path, file.name, file.url, file.mime));
        col.appendChild(card);
        grid.appendChild(col);
    });
}

function getFileIcon(mime) {
    if (mime.startsWith('image/')) return '<i class="bi bi-image" style="font-size: 2rem; color: #6c757d;"></i>';
    if (mime.startsWith('video/')) return '<i class="bi bi-play-circle" style="font-size: 2rem; color: #6c757d;"></i>';
    if (mime.startsWith('audio/')) return '<i class="bi bi-music-note" style="font-size: 2rem; color: #6c757d;"></i>';
    if (mime.includes('pdf')) return '<i class="bi bi-file-pdf" style="font-size: 2rem; color: #dc3545;"></i>';
    if (mime.includes('word') || mime.includes('document')) return '<i class="bi bi-file-word" style="font-size: 2rem; color: #0066cc;"></i>';
    return '<i class="bi bi-file-earmark" style="font-size: 2rem; color: #6c757d;"></i>';
}

function selectFile(path, name, url, mime) {
    selectedFile = { path, name, url, mime };
    const previewContent = document.getElementById('previewContent');
    const previewTitle = document.getElementById('previewTitle');
    const previewModal = document.getElementById('previewModal');
    
    if (!previewContent || !previewTitle || !previewModal) {
        console.error('Preview elements not found');
        return;
    }
    
    const safeUrl = escMediaHtml(url);
    const safeName = escMediaHtml(name);
    const safeMime = escMediaHtml(mime);
    let preview = '';

    if (String(mime).startsWith('image/')) {
        preview = `<img src="${safeUrl}" class="img-fluid" style="max-height: 400px;">`;
    } else if (String(mime).startsWith('video/')) {
        preview = `<video controls style="width: 100%; max-height: 400px;"><source src="${safeUrl}" type="${safeMime}"></video>`;
    } else {
        preview = `<div class="text-center py-5"><i class="bi bi-file-earmark" style="font-size: 4rem; color: #6c757d;"></i><p class="mt-3">${safeName}</p><p class="text-muted">${safeMime}</p></div>`;
    }

    previewContent.innerHTML = `
        ${preview}
        <div class="mt-3">
            <p><strong>Name:</strong> ${safeName}</p>
            <p><strong>URL:</strong> <code>${safeUrl}</code></p>
            <p><strong>Type:</strong> ${safeMime}</p>
            <div class="btn-group w-100" role="group">
                <button type="button" class="btn btn-outline-secondary js-copy-url">Copy URL</button>
                <button type="button" class="btn btn-outline-secondary js-rename-file">Rename</button>
                <button type="button" class="btn btn-outline-danger js-delete-file">Delete</button>
            </div>
        </div>
    `;
    previewContent.querySelector('.js-copy-url')?.addEventListener('click', () => copyToClipboard(url));
    previewContent.querySelector('.js-rename-file')?.addEventListener('click', () => renameFile());
    previewContent.querySelector('.js-delete-file')?.addEventListener('click', () => deleteFile());
    previewTitle.textContent = name;
    if (typeof bootstrap !== 'undefined') {
        new bootstrap.Modal(previewModal).show();
    }
}

function filterFiles() {
    const query = document.getElementById('searchInput').value.toLowerCase();
    const filtered = allFiles.filter(f => f.name.toLowerCase().includes(query));
    renderFiles(filtered);
}

function sortFiles(sort) {
    fetch(`{{ route('admin.media.files') }}?path=${encodeURIComponent(currentPath)}&sort=${sort}`, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            allFiles = data.data;
            renderFiles(allFiles);
        }
    });
}

function uploadLocalFiles(files) {
    const formData = new FormData();
    files.forEach(file => formData.append('files[]', file));
    formData.append('path', currentPath);

    document.getElementById('uploadProgress').style.display = 'block';
    let uploaded = 0;

    files.forEach((file, index) => {
        const data = new FormData();
        data.append('file', file);
        data.append('path', currentPath);

        fetch(`{{ route('admin.media.file.upload') }}`, {
            method: 'POST',
            body: data,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(r => r.json())
        .then(result => {
            uploaded++;
            document.getElementById('progressBar').style.width = (uploaded / files.length * 100) + '%';
            if (uploaded === files.length) {
                document.getElementById('uploadProgress').style.display = 'none';
                loadFiles();
                new bootstrap.Modal(document.getElementById('uploadModal')).hide();
            }
        });
    });
}

function uploadFromUrl() {
    const url = document.getElementById('urlInput').value;
    if (!url) {
        alert('Please enter a URL');
        return;
    }

    fetch(`{{ route('admin.media.file.upload_url') }}`, {
        method: 'POST',
        body: JSON.stringify({ url, path: currentPath }),
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json'
        }
    })
    .then(r => r.json())
    .then(result => {
        if (result.success) {
            document.getElementById('urlInput').value = '';
            loadFiles();
            new bootstrap.Modal(document.getElementById('uploadModal')).hide();
        } else {
            alert('Error: ' + result.message);
        }
    });
}

function createFolder() {
    const nameInput = document.getElementById('folderNameInput');
    const name = nameInput ? nameInput.value : '';
    
    if (!name) {
        alert('Please enter a folder name');
        return;
    }

    fetch(`{{ route('admin.media.folder.create') }}`, {
        method: 'POST',
        body: JSON.stringify({ folderName: name, path: currentPath || 'media' }),
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json'
        }
    })
    .then(r => r.json())
    .then(result => {
        if (result.success) {
            if (nameInput) nameInput.value = '';
            loadFolders();
            const modal = document.getElementById('createFolderModal');
            if (modal && typeof bootstrap !== 'undefined') {
                bootstrap.Modal.getInstance(modal)?.hide();
            }
            alert('Folder created successfully!');
        } else {
            alert('Error: ' + (result.message || result.error || 'Unknown error'));
        }
    })
    .catch(err => {
        console.error('Error:', err);
        alert('Failed to create folder: ' + err.message);
    });
}

function navigateToFolder(path) {
    currentPath = path;
    loadFolders();
    loadFiles();
}

function renameFile() {
    if (!selectedFile) return;
    const newName = prompt('New filename:', selectedFile.name);
    if (!newName) return;

    fetch(`{{ route('admin.media.file.rename') }}`, {
        method: 'POST',
        body: JSON.stringify({ old_path: selectedFile.path, new_name: newName }),
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json'
        }
    })
    .then(r => r.json())
    .then(result => {
        if (result.success) {
            new bootstrap.Modal(document.getElementById('previewModal')).hide();
            loadFiles();
        } else {
            alert('Error: ' + result.message);
        }
    });
}

function deleteFile() {
    if (!selectedFile || !confirm('Are you sure?')) return;

    fetch(`{{ route('admin.media.file.delete') }}`, {
        method: 'POST',
        body: JSON.stringify({ path: selectedFile.path }),
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json'
        }
    })
    .then(r => r.json())
    .then(result => {
        if (result.success) {
            new bootstrap.Modal(document.getElementById('previewModal')).hide();
            loadFiles();
        } else {
            alert('Error: ' + result.message);
        }
    });
}

function downloadSelectedFile() {
    if (!selectedFile) return;
    window.location.href = `{{ route('admin.media.file.download') }}?path=${encodeURIComponent(selectedFile.path)}`;
}

function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(() => {
        alert('Copied to clipboard!');
    });
}

function formatBytes(bytes) {
    if (bytes === 0) return '0 B';
    const k = 1024;
    const sizes = ['B', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
}

function openUploadModal() {
    new bootstrap.Modal(document.getElementById('uploadModal')).show();
}

function showCreateFolderModal() {
    new bootstrap.Modal(document.getElementById('createFolderModal')).show();
}
</script>

<style>
.cursor-pointer { cursor: pointer; }
.list-group-item:hover { background-color: #f8f9fa; }
.card { transition: all 0.3s ease; }
.card:hover { box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15); }
</style>
@endsection
