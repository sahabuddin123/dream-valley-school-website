<div id="preview-panel" class="p-3">
    <h6 class="mb-3">Preview</h6>
    <div id="preview-content">
        <p class="text-muted text-center">Select a file to preview</p>
    </div>
</div>

<script>
function updatePreview(file) {
    const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    const previewContent = document.getElementById('preview-content');
    
    let preview = '';

    if (file.isImage) {
        preview = `
            <div class="text-center mb-3">
                <img src="${esc(file.url)}" alt="${esc(file.name)}" style="max-width: 100%; border-radius: 0.5rem;">
            </div>
        `;
    } else {
        preview = `
            <div class="text-center mb-3">
                <div style="font-size: 3rem; margin-bottom: 1rem;">
                    ${getFileIcon(file.extension)}
                </div>
            </div>
        `;
    }

    preview += `
        <div class="card">
            <div class="card-body">
                <small>
                    <div class="mb-2"><strong>Name:</strong><br><span class="text-break">${esc(file.name)}</span></div>
                    <div class="mb-2"><strong>Size:</strong> ${esc(file.sizeFormatted)}</div>
                    <div class="mb-2"><strong>Type:</strong> ${esc(String(file.extension || '').toUpperCase())}</div>
                    <div class="mb-2"><strong>MIME:</strong> ${esc(file.mimeType)}</div>
                    <div><strong>Uploaded:</strong> ${esc(new Date(file.timestamp * 1000).toLocaleString())}</div>
                </small>
            </div>
        </div>

        <div class="mt-3 d-grid gap-2">
            <a href="${esc(file.url)}" download class="btn btn-sm btn-secondary">
                <i class="bi bi-download"></i> Download
            </a>
            <button class="btn btn-sm btn-outline-primary js-copy-file-url">
                <i class="bi bi-files"></i> Copy URL
            </button>
            <button class="btn btn-sm btn-outline-secondary" onclick="renameSelectedFile()">
                <i class="bi bi-pencil"></i> Rename
            </button>
            <button class="btn btn-sm btn-outline-danger" onclick="deleteSelectedFile()">
                <i class="bi bi-trash"></i> Delete
            </button>
        </div>
    `;

    previewContent.innerHTML = preview;
    previewContent.querySelector('.js-copy-file-url')?.addEventListener('click', () => copyFileUrl(file.url));
}

function copyFileUrl(url) {
    navigator.clipboard.writeText(url).then(() => {
        alert('URL copied to clipboard!');
    }).catch(() => {
        alert('Failed to copy URL');
    });
}

function renameSelectedFile() {
    if (!selectedFile) return;

    const newName = prompt('Enter new file name:', selectedFile.name);
    if (newName) {
        fetch(`{{ route('media.renameFile') }}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                oldPath: selectedFile.path,
                newName: newName.replace(/\.[^.]+$/, '') // Remove extension if provided
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                loadFiles(currentPath);
                alert('File renamed successfully');
            } else {
                alert('Error: ' + data.error);
            }
        })
        .catch(error => console.error('Error renaming file:', error));
    }
}

function deleteSelectedFile() {
    if (!selectedFile) return;

    if (confirm('Are you sure you want to delete this file?')) {
        fetch(`{{ route('media.deleteFile') }}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                path: selectedFile.path
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                loadFiles(currentPath);
                selectedFile = null;
                const previewContent = document.getElementById('preview-content');
                if (previewContent) {
                    previewContent.innerHTML = '<p class="text-muted text-center">Select a file to preview</p>';
                }
                alert('File deleted successfully');
            } else {
                alert('Error: ' + data.error);
            }
        })
        .catch(error => console.error('Error deleting file:', error));
    }
}
</script>
