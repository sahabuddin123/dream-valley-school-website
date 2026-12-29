<div class="modal fade" id="mediaLibraryModal" tabindex="-1" aria-labelledby="mediaLibraryLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="mediaLibraryLabel">Media Library</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" style="height: 600px;">
                <div class="row h-100">
                    <!-- Folders Sidebar -->
                    <div class="col-md-3 border-end" style="overflow-y: auto;">
                        <h6 class="mb-3">Folders</h6>
                        <div id="mediaFolders">
                            <div class="text-center py-4 text-muted">
                                <i class="bi bi-folder2"></i> Loading...
                            </div>
                        </div>
                    </div>

                    <!-- Files Grid -->
                    <div class="col-md-9 d-flex flex-column">
                        <div class="mb-3">
                            <input type="text" class="form-control form-control-sm" id="mediaSearch" placeholder="Search files...">
                        </div>
                        <div id="mediaFiles" class="flex-grow-1" style="overflow-y: auto;">
                            <div class="text-center py-5 text-muted">
                                <i class="bi bi-file-earmark" style="font-size: 2rem;"></i>
                                <p class="mt-2">Select a folder</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="mediaSelectBtn" disabled>Select</button>
            </div>
        </div>
    </div>
</div>

<script>
// Global Media Library Popup State
let mediaPopupState = {
    currentPath: 'media',
    selectedFile: null,
    callbackInputId: null,
    allFiles: []
};

/**
 * Global function to open media library popup
 * @param {string|null} inputId - Optional input element ID to set the selected file URL
 */
window.openMediaPopup = function(inputId = null) {
    mediaPopupState.callbackInputId = inputId;
    mediaPopupState.selectedFile = null;
    
    const modal = new bootstrap.Modal(document.getElementById('mediaLibraryModal'));
    loadMediaFolders();
    loadMediaFiles();
    modal.show();
};

/**
 * Global callback function for when a file is selected
 * Override this function to handle file selection in your application
 * @param {string} url - The file URL
 * @param {string} fileName - The file name
 */
window.mediaCallback = function(url, fileName) {
    if (mediaPopupState.callbackInputId) {
        const input = document.getElementById(mediaPopupState.callbackInputId);
        if (input) {
            input.value = url;
            // Trigger change event
            input.dispatchEvent(new Event('change', { bubbles: true }));
        }
    }
    new bootstrap.Modal(document.getElementById('mediaLibraryModal')).hide();
};

function escCompMedia(s) {
    return String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
}

/**
 * Load folders for current path
 */
function loadMediaFolders() {
    const path = mediaPopupState.currentPath;
    
    fetch(`{{ route('admin.media.folders') }}?path=${encodeURIComponent(path)}`, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            const container = document.getElementById('mediaFolders');
            container.innerHTML = '';
            if (!data.data || data.data.length === 0) {
                container.innerHTML = '<p class="text-muted text-center py-3">No subfolders</p>';
                return;
            }
            data.data.forEach(folder => {
                const el = document.createElement('div');
                el.className = 'list-group-item list-group-item-action';
                el.style.cursor = 'pointer';
                el.innerHTML = '<i class="bi bi-folder"></i> ' + escCompMedia(folder.name);
                el.addEventListener('click', () => selectMediaFolder(folder.path));
                container.appendChild(el);
            });
        }
    })
    .catch(err => console.error('Error loading folders:', err));
}

/**
 * Load files for current path
 */
function loadMediaFiles() {
    const path = mediaPopupState.currentPath;
    
    fetch(`{{ route('admin.media.files') }}?path=${encodeURIComponent(path)}&sort=name-asc`, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            mediaPopupState.allFiles = data.data;
            renderMediaFiles(data.data);
        }
    })
    .catch(err => console.error('Error loading files:', err));
}

/**
 * Render files in grid
 */
function renderMediaFiles(files) {
    const grid = document.getElementById('mediaFiles');
    grid.innerHTML = '';
    
    if (files.length === 0) {
        grid.innerHTML = '<div class="text-center py-5 text-muted"><i class="bi bi-file-earmark" style="font-size: 2rem;"></i><p class="mt-2">No files in this folder</p></div>';
        return;
    }

    files.forEach(file => {
        const el = document.createElement('div');
        el.className = 'mb-2 p-2 border rounded cursor-pointer media-file-item';
        el.style.cssText = 'cursor: pointer; transition: all 0.2s; background: white;';
        el.innerHTML = `
            <div class="d-flex align-items-center">
                <div style="width: 60px; height: 60px; background: #f8f9fa; border-radius: 4px; display: flex; align-items: center; justify-content: center; margin-right: 10px;">
                    ${getMediaFileIcon(String(file.mime || ''))}
                </div>
                <div style="flex-grow: 1; min-width: 0;">
                    <div style="font-weight: 500; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="${escCompMedia(file.name)}">${escCompMedia(file.name)}</div>
                    <small class="text-muted">${escCompMedia(formatMediaBytes(file.size))}</small>
                </div>
            </div>
        `;
        el.addEventListener('click', (e) => selectMediaFile(file.path, file.name, file.url, file.mime, e.currentTarget));
        grid.appendChild(el);
    });
}

/**
 * Select a file
 */
function selectMediaFile(path, name, url, mime, targetEl) {
    mediaPopupState.selectedFile = { path, name, url, mime };
    
    // Highlight selected item
    document.querySelectorAll('.media-file-item').forEach(el => {
        el.style.background = 'white';
        el.style.borderColor = '#dee2e6';
    });
    
    if (targetEl) {
        targetEl.style.background = '#e7f3ff';
        targetEl.style.borderColor = '#0d6efd';
    }
    
    // Enable select button
    document.getElementById('mediaSelectBtn').disabled = false;
}

/**
 * Select folder and load its files
 */
function selectMediaFolder(path) {
    mediaPopupState.currentPath = path;
    mediaPopupState.selectedFile = null;
    document.getElementById('mediaSelectBtn').disabled = true;
    loadMediaFolders();
    loadMediaFiles();
}

/**
 * Get icon for file based on MIME type
 */
function getMediaFileIcon(mime) {
    if (mime.startsWith('image/')) return '<i class="bi bi-image" style="font-size: 1.5rem; color: #6c757d;"></i>';
    if (mime.startsWith('video/')) return '<i class="bi bi-play-circle" style="font-size: 1.5rem; color: #6c757d;"></i>';
    if (mime.startsWith('audio/')) return '<i class="bi bi-music-note" style="font-size: 1.5rem; color: #6c757d;"></i>';
    if (mime.includes('pdf')) return '<i class="bi bi-file-pdf" style="font-size: 1.5rem; color: #dc3545;"></i>';
    if (mime.includes('word') || mime.includes('document')) return '<i class="bi bi-file-word" style="font-size: 1.5rem; color: #0066cc;"></i>';
    if (mime.includes('sheet') || mime.includes('excel')) return '<i class="bi bi-file-excel" style="font-size: 1.5rem; color: #198754;"></i>';
    if (mime.includes('presentation')) return '<i class="bi bi-file-pptx" style="font-size: 1.5rem; color: #fd7e14;"></i>';
    return '<i class="bi bi-file-earmark" style="font-size: 1.5rem; color: #6c757d;"></i>';
}

/**
 * Format bytes to human readable
 */
function formatMediaBytes(bytes) {
    if (bytes === 0) return '0 B';
    const k = 1024;
    const sizes = ['B', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
}

/**
 * Handle file search
 */
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('mediaSearch');
    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            const query = this.value.toLowerCase();
            const filtered = mediaPopupState.allFiles.filter(f => f.name.toLowerCase().includes(query));
            renderMediaFiles(filtered);
        });
    }

    // Handle select button click
    const selectBtn = document.getElementById('mediaSelectBtn');
    if (selectBtn) {
        selectBtn.addEventListener('click', function() {
            if (mediaPopupState.selectedFile) {
                window.mediaCallback(mediaPopupState.selectedFile.url, mediaPopupState.selectedFile.name);
            }
        });
    }
});

// Handle modal reset on hide
document.addEventListener('hidden.bs.modal', function(e) {
    if (e.target.id === 'mediaLibraryModal') {
        mediaPopupState.currentPath = 'media';
        mediaPopupState.selectedFile = null;
        document.getElementById('mediaSelectBtn').disabled = true;
        document.getElementById('mediaSearch').value = '';
    }
});
</script>

