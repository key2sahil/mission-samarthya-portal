@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Register New Participant</h2>
        <a href="{{ route('participants.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to List
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('participants.store') }}" method="POST" id="participantForm">
        @csrf
        <input type="hidden" name="photo_data" id="photoData">

        <div class="row">
            <!-- Left Column: Form Fields -->
            <div class="col-lg-8 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-light">
                        <h5 class="mb-0">Participant Details</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Full Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Gender <span class="text-danger">*</span></label>
                                <select name="gender" class="form-select" required>
                                    <option value="">Select Gender</option>
                                    <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                                    <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                                    <option value="Other" {{ old('gender') == 'Other' ? 'selected' : '' }}>Other</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Date of Birth <span class="text-danger">*</span></label>
                                <input type="date" name="dob" class="form-control" value="{{ old('dob') }}" max="{{ date('Y-m-d') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Aadhaar Number <span class="text-danger">*</span></label>
                                <input type="text" name="aadhaar_number" class="form-control" value="{{ old('aadhaar_number') }}" pattern="\d{12}" title="Must be 12 digits" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Mobile Number <span class="text-danger">*</span></label>
                                <input type="text" name="mobile_number" class="form-control" value="{{ old('mobile_number') }}" pattern="\d{10}" title="Must be 10 digits" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Category <span class="text-danger">*</span></label>
                                <select name="category" class="form-select" required>
                                    <option value="">Select Category</option>
                                    <option value="General" {{ old('category') == 'General' ? 'selected' : '' }}>General</option>
                                    <option value="OBC" {{ old('category') == 'OBC' ? 'selected' : '' }}>OBC</option>
                                    <option value="SC" {{ old('category') == 'SC' ? 'selected' : '' }}>SC</option>
                                    <option value="ST" {{ old('category') == 'ST' ? 'selected' : '' }}>ST</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Educational Qualification <span class="text-danger">*</span></label>
                                <input type="text" name="educational_qualification" class="form-control" value="{{ old('educational_qualification') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Current Educational Status <span class="text-danger">*</span></label>
                                <input type="text" name="current_educational_status" class="form-control" value="{{ old('current_educational_status') }}" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Address <span class="text-danger">*</span></label>
                                <input type="text" name="address" class="form-control" value="{{ old('address') }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Village/Town <span class="text-danger">*</span></label>
                                <input type="text" name="village" class="form-control" value="{{ old('village') }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Block <span class="text-danger">*</span></label>
                                <input type="text" name="block" class="form-control" value="{{ old('block') }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">District <span class="text-danger">*</span></label>
                                <input type="text" name="district" class="form-control" value="{{ old('district') }}" required>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Live Camera Capture -->
            <div class="col-lg-4 mb-4">
                <div class="card shadow-sm sticky-top" style="top: 20px;">
                    <div class="card-header bg-light">
                        <h5 class="mb-0">Live Photo Capture <span class="text-danger">*</span></h5>
                    </div>
                    <div class="card-body text-center">
                        <div class="alert alert-info small text-start">
                            <i class="bi bi-info-circle"></i> Please ensure the participant's face is clearly visible and well-lit. Device uploads are not permitted.
                        </div>

                        <!-- Video stream container -->
                        <div class="camera-container bg-dark rounded mb-3 overflow-hidden" style="width: 100%; aspect-ratio: 4/3; position: relative;">
                            <video id="video" autoplay playsinline style="width: 100%; height: 100%; object-fit: cover;"></video>
                            <img id="photoPreview" style="display: none; width: 100%; height: 100%; object-fit: cover; position: absolute; top: 0; left: 0;" />
                        </div>
                        
                        <canvas id="canvas" style="display:none;"></canvas>

                        <div class="d-grid gap-2">
                            <button type="button" id="captureBtn" class="btn btn-primary">
                                <i class="bi bi-camera"></i> Capture Photo
                            </button>
                            <button type="button" id="retakeBtn" class="btn btn-outline-secondary" style="display: none;">
                                <i class="bi bi-arrow-clockwise"></i> Retake Photo
                            </button>
                        </div>
                    </div>
                    <div class="card-footer bg-white border-0 py-3">
                        <div class="d-grid">
                            <button type="submit" class="btn btn-success btn-lg" id="submitBtn">
                                <i class="bi bi-save"></i> Save as Draft
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const video = document.getElementById('video');
        const canvas = document.getElementById('canvas');
        const photoPreview = document.getElementById('photoPreview');
        const captureBtn = document.getElementById('captureBtn');
        const retakeBtn = document.getElementById('retakeBtn');
        const photoDataInput = document.getElementById('photoData');
        const submitBtn = document.getElementById('submitBtn');
        const form = document.getElementById('participantForm');
        
        let stream = null;

        // Initialize camera
        async function startCamera() {
            try {
                stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: "user" }, audio: false });
                video.srcObject = stream;
                video.style.display = 'block';
                photoPreview.style.display = 'none';
                captureBtn.style.display = 'block';
                retakeBtn.style.display = 'none';
            } catch (err) {
                console.error("Error accessing camera: ", err);
                alert("Could not access the camera. Please allow camera permissions to register a participant.");
            }
        }

        // Start camera on load
        startCamera();

        // Capture photo
        captureBtn.addEventListener('click', function() {
            const context = canvas.getContext('2d');
            // Set canvas dimensions to match video stream
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            
            // Draw current video frame to canvas
            context.drawImage(video, 0, 0, canvas.width, canvas.height);
            
            // Convert to base64 data URL (JPEG format, 0.8 quality)
            const dataUrl = canvas.toDataURL('image/jpeg', 0.8);
            
            // Set preview and input values
            photoPreview.src = dataUrl;
            photoDataInput.value = dataUrl;
            
            // Update UI
            video.style.display = 'none';
            photoPreview.style.display = 'block';
            captureBtn.style.display = 'none';
            retakeBtn.style.display = 'block';
        });

        // Retake photo
        retakeBtn.addEventListener('click', function() {
            photoDataInput.value = '';
            video.style.display = 'block';
            photoPreview.style.display = 'none';
            captureBtn.style.display = 'block';
            retakeBtn.style.display = 'none';
        });

        // Form submission validation
        form.addEventListener('submit', function(e) {
            if (!photoDataInput.value) {
                e.preventDefault();
                alert('Please capture a live photo of the participant before saving.');
                return false;
            }
            // Stop the camera stream when navigating away
            if (stream) {
                stream.getTracks().forEach(track => track.stop());
            }
        });
    });
</script>
@endpush
