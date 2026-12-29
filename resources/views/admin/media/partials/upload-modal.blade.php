<div class="modal fade" id="uploadModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Upload Files</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <!-- Drag & Drop Area -->
                <div id="drop-zone" class="border-2 border-dashed rounded p-5 text-center mb-3 drag-zone">
                    <i class="bi bi-cloud-arrow-up" style="font-size: 2rem;"></i>
                    <p class="mt-3">Drag files here or click to select</p>
                    <input type="file" id="file-input" multiple style="display: none;">
                </div>

                <!-- Upload Tab Switcher -->
                <ul class="nav nav-tabs mb-3" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="local-tab" data-bs-toggle="tab" data-bs-target="#local-upload" type="button">
                            Local Upload
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="url-tab" data-bs-toggle="tab" data-bs-target="#url-upload" type="button">
                            From URL
                        </button>
                    </li>
                </ul>

                <!-- Local Upload -->
                <div class="tab-content">
                    <div class="tab-pane fade show active" id="local-upload">
                        <form id="local-upload-form">
                            <div class="mb-3">
                                <label for="file-input-form" class="form-label">Select Files</label>
                                <input type="file" class="form-control" id="file-input-form" multiple>
                            </div>
                            <div id="upload-progress" style="display: none;">
                                <p class="small text-muted mb-2">Uploading...</p>
                                <div class="progress" style="height: 20px;">
                                    <div class="progress-bar" id="progress-bar" role="progressbar" style="width: 0%;"></div>
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- URL Upload -->
                    <div class="tab-pane fade" id="url-upload">
                        <form id="url-upload-form">
                            <div class="mb-3">
                                <label for="file-url" class="form-label">File URL</label>
                                <input type="url" class="form-control" id="file-url" placeholder="https://example.com/file.pdf">
                            </div>
                            <div id="url-upload-progress" style="display: none;">
                                <p class="small text-muted mb-2">Downloading...</p>
                                <div class="progress" style="height: 20px;">
                                    <div class="progress-bar" id="url-progress-bar" role="progressbar" style="width: 0%;"></div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Upload Status Messages -->
                <div id="upload-messages" class="mt-3"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="btn-upload-files">Upload Files</button>
                <button type="button" class="btn btn-primary" id="btn-upload-url" style="display: none;">Download & Upload</button>
            </div>
        </div>
    </div>
</div>

<script>
let selectedFiles = [];

document.addEventListener('DOMContentLoaded', function() {
    setupDragDrop();
    setupUploadHandlers();
});

function setupDragDrop() {
    const dropZone = document.getElementById('drop-zone');
    const fileInput = document.getElementById('file-input');
    const fileInputForm = document.getElementById('file-input-form');

    // Click to select files
    dropZone.addEventListener('click', () => fileInput.click());
    
    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        dropZone.addEventListener(eventName, preventDefaults, false);
    });

    function preventDefaults(e) {
        e.preventDefault();
        e.stopPropagation();
    }

    ['dragenter', 'dragover'].forEach(eventName => {
        dropZone.addEventListener(eventName, highlight, false);
    });

    ['dragleave', 'drop'].forEach(eventName => {
        dropZone.addEventListener(eventName, unhighlight, false);
    });

    function highlight(e) {
        dropZone.classList.add('drag-over');
    }

    function unhighlight(e) {
        dropZone.classList.remove('drag-over');
    }

    // Handle dropped files
    dropZone.addEventListener('drop', handleDrop, false);
    fileInput.addEventListener('change', handleFileSelect);
    fileInputForm.addEventListener('change', handleFileSelect);
}

function handleDrop(e) {
    const dt = e.dataTransfer;
    const files = dt.files;
    selectedFiles = Array.from(files);
    updateFileList();
}

function handleFileSelect(e) {
    selectedFiles = Array.from(e.target.files);
    updateFileList();
}

function updateFileList() {
    const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    const messages = document.getElementById('upload-messages');
    messages.innerHTML = '';
    
    if (selectedFiles.length > 0) {
        let html = '<div class="alert alert-info"><strong>Files ready to upload:</strong><ul class="mb-0 mt-2">';
        selectedFiles.forEach(file => {
            html += `<li>${esc(file.name)} (${esc(formatBytes(file.size))})</li>`;
        });
        html += '</ul></div>';
        messages.innerHTML = html;
    }
}

function setupUploadHandlers() {
    document.getElementById('btn-upload-files').addEventListener('click', uploadLocalFiles);
    document.getElementById('btn-upload-url').addEventListener('click', uploadFromUrl);
    
    document.getElementById('local-tab').addEventListener('click', function() {
        document.getElementById('btn-upload-files').style.display = 'block';
        document.getElementById('btn-upload-url').style.display = 'none';
    });
    
    document.getElementById('url-tab').addEventListener('click', function() {
        document.getElementById('btn-upload-files').style.display = 'none';
        document.getElementById('btn-upload-url').style.display = 'block';
    });
}

function uploadLocalFiles() {
    if (selectedFiles.length === 0) {
        alert('Please select at least one file');
        return;
    }

    const currentPath = window.currentMediaPath || 'media';
    const progressDiv = document.getElementById('upload-progress');
    const progressBar = document.getElementById('progress-bar');
    const messages = document.getElementById('upload-messages');
    
    progressDiv.style.display = 'block';
    messages.innerHTML = '';

    let uploaded = 0;
    let failed = 0;

    selectedFiles.forEach((file, index) => {
        const formData = new FormData();
        formData.append('file', file);
        formData.append('path', currentPath);

        fetch(`{{ route('media.uploadFile') }}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                uploaded++;
            } else {
                failed++;
                console.error('Upload error:', data.error);
            }
            
            const progress = Math.round(((index + 1) / selectedFiles.length) * 100);
            progressBar.style.width = progress + '%';

            if (index === selectedFiles.length - 1) {
                setTimeout(() => {
                    progressDiv.style.display = 'none';
                    loadFiles(currentPath);
                    selectedFiles = [];
                    document.getElementById('file-input').value = '';
                    document.getElementById('file-input-form').value = '';
                    messages.innerHTML = `<div class="alert alert-success">Successfully uploaded ${uploaded} file(s)${failed > 0 ? `, ${failed} failed` : ''}</div>`;
                }, 1000);
            }
        })
        .catch(error => {
            console.error('Upload error:', error);
            failed++;
        });
    });
}

function uploadFromUrl() {
    const url = document.getElementById('file-url').value;
    if (!url) {
        alert('Please enter a URL');
        return;
    }

    const currentPath = window.currentMediaPath || 'media';
    const progressDiv = document.getElementById('url-upload-progress');
    const progressBar = document.getElementById('url-progress-bar');
    const messages = document.getElementById('upload-messages');

    progressDiv.style.display = 'block';
    progressBar.style.width = '50%';
    messages.innerHTML = '';

    fetch(`{{ route('media.uploadFromUrl') }}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({
            url: url,
            path: currentPath
        })
    })
    .then(response => response.json())
    .then(data => {
        progressBar.style.width = '100%';
        setTimeout(() => {
            progressDiv.style.display = 'none';
            if (data.success) {
                loadFiles(currentPath);
                document.getElementById('file-url').value = '';
                messages.innerHTML = '<div class="alert alert-success">File uploaded successfully!</div>';
            } else {
                const errDiv = document.createElement('div');
                errDiv.className = 'alert alert-danger';
                errDiv.textContent = 'Error: ' + (data.error || 'Upload failed');
                messages.textContent = '';
                messages.appendChild(errDiv);
            }
        }, 1000);
    })
    .catch(error => {
        console.error('Upload error:', error);
        progressDiv.style.display = 'none';
        messages.innerHTML = '<div class="alert alert-danger">Upload failed</div>';
    });
}

function formatBytes(bytes) {
    const units = ['B', 'KB', 'MB', 'GB'];
    let size = bytes;
    let unitIndex = 0;
    
    while (size >= 1024 && unitIndex < units.length - 1) {
        size /= 1024;
        unitIndex++;
    }
    
    return Math.round(size * 100) / 100 + ' ' + units[unitIndex];
}
</script>

<style>
.drag-zone {
    border-width: 2px !important;
    transition: all 0.3s ease;
    cursor: pointer;
    background-color: #f8f9fa;
}

.drag-over {
    background-color: #e7f3ff !important;
    border-color: #0d6efd !important;
}
</style>
