@extends('admin.layouts.vali')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <h1 class="mb-4">Media Library Usage Examples</h1>

            <!-- Example 1: Simple Image Picker -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Example 1: Simple Image Picker</h5>
                </div>
                <div class="card-body">
                    <p>Click the button to open the media library and select an image.</p>
                    
                    <div class="mb-3">
                        <label class="form-label">Featured Image</label>
                        <div class="input-group">
                            <input type="text" id="example1_image" class="form-control" placeholder="Click button to select image" readonly>
                            <button class="btn btn-primary" type="button" onclick="openMediaPopup('example1_image')">
                                <i class="bi bi-image"></i> Select Image
                            </button>
                        </div>
                    </div>

                    <div id="example1_preview" class="mt-3"></div>
                </div>
            </div>

            <!-- Example 2: Multiple Media Inputs -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Example 2: Multiple Media Inputs</h5>
                </div>
                <div class="card-body">
                    <p>Open the media library multiple times to select different files.</p>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Image 1</label>
                            <div class="input-group">
                                <input type="text" id="example2_image1" class="form-control" readonly>
                                <button class="btn btn-outline-secondary" onclick="openMediaPopup('example2_image1')">Select</button>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Image 2</label>
                            <div class="input-group">
                                <input type="text" id="example2_image2" class="form-control" readonly>
                                <button class="btn btn-outline-secondary" onclick="openMediaPopup('example2_image2')">Select</button>
                            </div>
                        </div>
                    </div>

                    <div id="example2_preview" class="row mt-3"></div>
                </div>
            </div>

            <!-- Example 3: Custom Callback -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Example 3: Custom Callback (Advanced)</h5>
                </div>
                <div class="card-body">
                    <p>Use custom callback to handle selected file without input field.</p>

                    <button class="btn btn-success" onclick="openCustomMediaPicker()">
                        <i class="bi bi-cloud-download"></i> Pick File
                    </button>

                    <div id="example3_result" class="alert alert-info mt-3" style="display: none;"></div>
                </div>
            </div>

            <!-- Example 4: With Preview -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Example 4: With Live Preview</h5>
                </div>
                <div class="card-body">
                    <p>Select an image and see it preview in real-time.</p>

                    <div class="mb-3">
                        <label class="form-label">Select Photo</label>
                        <div class="input-group">
                            <input type="text" id="example4_image" class="form-control" readonly>
                            <button class="btn btn-primary" onclick="openMediaPopup('example4_image')">Browse</button>
                        </div>
                    </div>

                    <div id="example4_preview" class="mt-3 text-center">
                        <p class="text-muted">No image selected</p>
                    </div>
                </div>
            </div>

            <!-- Example 5: Document Upload -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Example 5: Document Selection</h5>
                </div>
                <div class="card-body">
                    <p>Select a document file (PDF, Word, etc.)</p>

                    <div class="mb-3">
                        <label class="form-label">Attachment</label>
                        <div class="input-group">
                            <input type="text" id="example5_document" class="form-control" readonly>
                            <button class="btn btn-secondary" onclick="openMediaPopup('example5_document')">
                                <i class="bi bi-file-earmark"></i> Select
                            </button>
                        </div>
                    </div>

                    <div id="example5_info" class="alert alert-secondary mt-3" style="display: none;"></div>
                </div>
            </div>

            <!-- Link to Admin -->
            <div class="card">
                <div class="card-body">
                    <p class="mb-0">
                        <a href="{{ route('media.index') }}" class="btn btn-link">
                            <i class="bi bi-arrow-right"></i> Go to Full Media Library Admin
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Include Media Library Component -->
<x-media-library />

<style>
    .preview-box {
        background: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 0.5rem;
        padding: 1rem;
    }

    .preview-image {
        max-width: 100%;
        max-height: 300px;
        border-radius: 0.5rem;
    }
</style>

<script>
// Example 1: Simple Preview
document.getElementById('example1_image')?.addEventListener('change', function() {
    if (this.value) {
        const preview = `
            <div class="preview-box">
                <img src="${this.value}" alt="preview" class="preview-image">
                <p class="text-muted mt-2 mb-0"><small>URL: ${this.value}</small></p>
            </div>
        `;
        document.getElementById('example1_preview').innerHTML = preview;
    }
});

// Example 2: Multiple Previews
document.getElementById('example2_image1')?.addEventListener('change', updateExample2);
document.getElementById('example2_image2')?.addEventListener('change', updateExample2);

function updateExample2() {
    const preview = document.getElementById('example2_preview');
    preview.innerHTML = '';

    const img1 = document.getElementById('example2_image1')?.value;
    const img2 = document.getElementById('example2_image2')?.value;

    if (img1) {
        preview.innerHTML += `
            <div class="col-md-6 mb-3">
                <div class="preview-box">
                    <img src="${img1}" alt="Image 1" class="preview-image">
                </div>
            </div>
        `;
    }

    if (img2) {
        preview.innerHTML += `
            <div class="col-md-6 mb-3">
                <div class="preview-box">
                    <img src="${img2}" alt="Image 2" class="preview-image">
                </div>
            </div>
        `;
    }
}

// Example 3: Custom Callback
function openCustomMediaPicker() {
    // Override callback temporarily
    const originalCallback = window.mediaCallback;
    
    window.mediaCallback = function(url, fileName) {
        console.log('Custom callback received:', fileName, url);
        
        const resultDiv = document.getElementById('example3_result');
        resultDiv.innerHTML = `
            <strong>File Selected:</strong><br>
            Name: ${fileName}<br>
            URL: <a href="${url}" target="_blank">${url}</a>
        `;
        resultDiv.style.display = 'block';
        
        // Restore original callback
        window.mediaCallback = originalCallback;
    };

    openMediaPopup();
}

// Example 4: Live Preview
document.getElementById('example4_image')?.addEventListener('change', function() {
    if (this.value) {
        const preview = document.getElementById('example4_preview');
        preview.innerHTML = `<img src="${this.value}" alt="preview" class="preview-image" style="max-height: 400px;">`;
    }
});

// Example 5: Document Info
document.getElementById('example5_document')?.addEventListener('change', function() {
    if (this.value) {
        const fileName = this.value.split('/').pop();
        const ext = fileName.split('.').pop().toUpperCase();
        
        const info = document.getElementById('example5_info');
        info.innerHTML = `
            <strong>Document Selected:</strong><br>
            Name: ${fileName}<br>
            Type: ${ext}<br>
            URL: <a href="${this.value}" download>${this.value}</a>
        `;
        info.style.display = 'block';
    }
});
</script>
@endsection
