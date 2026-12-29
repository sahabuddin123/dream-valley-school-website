<div id="folders-list" class="list-group list-group-flush">
    <div class="list-group-item folder-item active" data-path="media" data-name="All Files">
        <i class="bi bi-folder"></i>
        <span class="ms-2">All Files</span>
    </div>
</div>

<div class="mt-3 p-3 border-top">
    <button class="btn btn-sm btn-outline-secondary w-100" id="btn-create-folder">
        <i class="bi bi-folder-plus"></i> New Folder
    </button>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    loadFolders('media');

    document.getElementById('btn-create-folder').addEventListener('click', function() {
        const folderName = prompt('Enter folder name (letters, numbers, dashes, underscores only):');
        if (folderName) {
            createFolder(folderName);
        }
    });
});

function loadFolders(currentPath) {
    fetch(`{{ route('media.getFolders') }}?path=${encodeURIComponent(currentPath)}`)
        .then(response => response.json())
        .then(data => {
            const foldersList = document.getElementById('folders-list');
            
            // Keep the "All Files" item
            const allFilesItem = foldersList.querySelector('[data-path="media"]');
            foldersList.innerHTML = '';
            foldersList.appendChild(allFilesItem);

            // Add subfolders
            const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
            if (data.folders && data.folders.length > 0) {
                data.folders.forEach(folder => {
                    const folderItem = document.createElement('div');
                    folderItem.className = 'list-group-item folder-item';
                    folderItem.innerHTML = `
                        <div class="d-flex justify-content-between align-items-center">
                            <span>
                                <i class="bi bi-folder"></i>
                                <span class="ms-2">${esc(folder.name)}</span>
                            </span>
                            <div class="btn-group btn-group-sm">
                                <button class="btn btn-outline-secondary btn-rename-folder" data-path="${esc(folder.path)}" title="Rename">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button class="btn btn-outline-danger btn-delete-folder" data-path="${esc(folder.path)}" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    `;
                    
                    folderItem.addEventListener('click', function(e) {
                        if (!e.target.closest('.btn')) {
                            document.querySelectorAll('.folder-item').forEach(f => f.classList.remove('active'));
                            folderItem.classList.add('active');
                            loadFiles(folder.path);
                        }
                    });

                    foldersList.appendChild(folderItem);
                });
            }

            // Attach rename/delete handlers
            attachFolderHandlers();
        })
        .catch(error => console.error('Error loading folders:', error));
}

function createFolder(folderName) {
    const activePath = document.querySelector('.folder-item.active')?.getAttribute('data-path') || 'media';
    
    fetch(`{{ route('media.createFolder') }}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({
            folderName: folderName,
            path: activePath
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            loadFolders(activePath);
            alert('Folder created successfully');
        } else {
            alert('Error: ' + data.error);
        }
    })
    .catch(error => console.error('Error creating folder:', error));
}

function attachFolderHandlers() {
    document.querySelectorAll('.btn-rename-folder').forEach(btn => {
        btn.addEventListener('click', function() {
            const path = this.getAttribute('data-path');
            const newName = prompt('Enter new folder name:');
            if (newName) {
                renameFolder(path, newName);
            }
        });
    });

    document.querySelectorAll('.btn-delete-folder').forEach(btn => {
        btn.addEventListener('click', function() {
            if (confirm('Are you sure you want to delete this folder and all its contents?')) {
                deleteFolder(this.getAttribute('data-path'));
            }
        });
    });
}

function renameFolder(oldPath, newName) {
    fetch(`{{ route('media.renameFolder') }}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({
            oldPath: oldPath,
            newName: newName
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const currentPath = document.querySelector('.folder-item.active')?.getAttribute('data-path') || 'media';
            loadFolders(currentPath);
            alert('Folder renamed successfully');
        } else {
            alert('Error: ' + data.error);
        }
    })
    .catch(error => console.error('Error renaming folder:', error));
}

function deleteFolder(path) {
    fetch(`{{ route('media.deleteFolder') }}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({
            path: path
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            loadFolders('media');
            loadFiles('media');
            alert('Folder deleted successfully');
        } else {
            alert('Error: ' + data.error);
        }
    })
    .catch(error => console.error('Error deleting folder:', error));
}
</script>
