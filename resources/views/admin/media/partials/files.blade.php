<div class="files-grid" id="files-grid">
    <!-- Files will be loaded here -->
</div>

<script>
let currentPath = 'media';
let currentSort = 'name-asc';
let allFiles = [];
let selectedFile = null;

document.addEventListener('DOMContentLoaded', function() {
    loadFiles('media');

    document.getElementById('search-files').addEventListener('input', function() {
        filterFiles();
    });

    document.getElementById('sort-files').addEventListener('change', function() {
        currentSort = this.value;
        loadFiles(currentPath);
    });
});

function loadFiles(path) {
    currentPath = path;
    const sortBy = document.getElementById('sort-files').value;
    
    fetch(`{{ route('media.getFiles') }}?path=${encodeURIComponent(path)}&sort=${sortBy}`)
        .then(response => response.json())
        .then(data => {
            allFiles = data.files || [];
            renderFiles();
            updatePathDisplay(path);
        })
        .catch(error => console.error('Error loading files:', error));
}

function renderFiles() {
    const grid = document.getElementById('files-grid');
    grid.innerHTML = '';

    if (allFiles.length === 0) {
        grid.innerHTML = '<div class="col-12 text-center text-muted py-5">No files in this folder</div>';
        return;
    }

    allFiles.forEach(file => {
        const fileItem = createFileElement(file);
        grid.appendChild(fileItem);
    });
}

function createFileElement(file) {
    const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    const fileItem = document.createElement('div');
    fileItem.className = 'file-item';
    fileItem.setAttribute('data-path', file.path);
    fileItem.setAttribute('data-name', file.name);

    let thumbnail = '';
    if (file.isImage) {
        thumbnail = `<img src="${esc(file.url)}" alt="${esc(file.name)}" class="file-thumbnail">`;
    } else {
        const icon = getFileIcon(file.extension);
        thumbnail = `<div class="file-icon">${icon}</div>`;
    }

    fileItem.innerHTML = `
        ${thumbnail}
        <div class="file-name" title="${esc(file.name)}">${esc(file.name)}</div>
        <small class="text-muted">${esc(file.sizeFormatted)}</small>
    `;

    fileItem.addEventListener('click', function() {
        selectFile(file, fileItem);
    });

    return fileItem;
}

function selectFile(file, element) {
    document.querySelectorAll('.file-item').forEach(item => item.classList.remove('selected'));
    element.classList.add('selected');
    selectedFile = file;
    
    // Update preview panel
    showPreview(file);
}

function filterFiles() {
    const searchTerm = document.getElementById('search-files').value.toLowerCase();
    const filtered = allFiles.filter(file => file.name.toLowerCase().includes(searchTerm));
    
    const grid = document.getElementById('files-grid');
    grid.innerHTML = '';

    if (filtered.length === 0) {
        grid.innerHTML = '<div class="col-12 text-center text-muted py-5">No matching files</div>';
        return;
    }

    filtered.forEach(file => {
        const fileItem = createFileElement(file);
        grid.appendChild(fileItem);
    });
}

function getFileIcon(extension) {
    const iconMap = {
        'pdf': '📄',
        'doc': '📄',
        'docx': '📄',
        'xlsx': '📊',
        'xls': '📊',
        'ppt': '🎯',
        'pptx': '🎯',
        'zip': '🗂️',
        'rar': '🗂️',
        'mp4': '🎬',
        'avi': '🎬',
        'mov': '🎬',
        'mp3': '🎵',
        'wav': '🎵',
        'txt': '📝',
        'csv': '📋',
    };

    return iconMap[extension] || '📎';
}

function showPreview(file) {
    const previewPanel = document.getElementById('preview-panel');
    if (previewPanel) {
        updatePreview(file);
    }
}

function updatePathDisplay(path) {
    const pathDisplay = document.getElementById('current-path');
    if (pathDisplay) {
        pathDisplay.textContent = 'Path: ' + path;
    }
}
</script>
