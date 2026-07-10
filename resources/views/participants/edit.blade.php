@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Edit Participant Profile</h2>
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

    <form action="{{ route('participants.update', $participant->id) }}" method="POST" id="participantForm">
        @csrf
        @method('PUT')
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
                                <input type="text" name="name" class="form-control" value="{{ old('name', $participant->name) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Gender <span class="text-danger">*</span></label>
                                <select name="gender" class="form-select" required>
                                    <option value="">Select Gender</option>
                                    <option value="Male" {{ old('gender', $participant->gender) == 'Male' ? 'selected' : '' }}>Male</option>
                                    <option value="Female" {{ old('gender', $participant->gender) == 'Female' ? 'selected' : '' }}>Female</option>
                                    <option value="Other" {{ old('gender', $participant->gender) == 'Other' ? 'selected' : '' }}>Other</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Date of Birth <span class="text-danger">*</span></label>
                                <input type="date" name="dob" class="form-control" value="{{ old('dob', $participant->dob) }}" max="{{ date('Y-m-d') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Aadhaar Number <span class="text-danger">*</span></label>
                                <input type="text" name="aadhaar_number" class="form-control" value="{{ old('aadhaar_number', $participant->aadhaar_number) }}" pattern="\d{12}" title="Must be 12 digits" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Mobile Number <span class="text-danger">*</span></label>
                                <input type="text" name="mobile_number" class="form-control" value="{{ old('mobile_number', $participant->mobile_number) }}" pattern="\d{10}" title="Must be 10 digits" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Category <span class="text-danger">*</span></label>
                                <select name="category" class="form-select" required>
                                    <option value="">Select Category</option>
                                    <option value="General" {{ old('category', $participant->category) == 'General' ? 'selected' : '' }}>General</option>
                                    <option value="OBC" {{ old('category', $participant->category) == 'OBC' ? 'selected' : '' }}>OBC</option>
                                    <option value="SC" {{ old('category', $participant->category) == 'SC' ? 'selected' : '' }}>SC</option>
                                    <option value="ST" {{ old('category', $participant->category) == 'ST' ? 'selected' : '' }}>ST</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Educational Qualification <span class="text-danger">*</span></label>
                                <input type="text" name="educational_qualification" class="form-control" value="{{ old('educational_qualification', $participant->educational_qualification) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Current Educational Status <span class="text-danger">*</span></label>
                                <input type="text" name="current_educational_status" class="form-control" value="{{ old('current_educational_status', $participant->current_educational_status) }}" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Address <span class="text-danger">*</span></label>
                                <input type="text" name="address" class="form-control" value="{{ old('address', $participant->address) }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Village/Town <span class="text-danger">*</span></label>
                                <input type="text" name="village" class="form-control" value="{{ old('village', $participant->village) }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Block <span class="text-danger">*</span></label>
                                <input type="text" name="block" class="form-control" value="{{ old('block', $participant->block) }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">District <span class="text-danger">*</span></label>
                                <input type="text" name="district" class="form-control" value="{{ old('district', $participant->district) }}" required>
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
                            <i class="bi bi-info-circle"></i> Retake the photo only if necessary. Leave it as is to keep the existing photo.
                        </div>

                        <!-- Video stream container -->
                        <div class="camera-container bg-dark rounded mb-3 overflow-hidden" style="width: 100%; aspect-ratio: 4/3; position: relative;">
                            <video id="video" autoplay playsinline style="width: 100%; height: 100%; object-fit: cover; display: none;"></video>
                            <img id="photoPreview" src="{{ asset('storage/' . $participant->photo_path) }}" style="display: block; width: 100%; height: 100%; object-fit: cover; position: absolute; top: 0; left: 0;" />
                        </div>
                        
                        <canvas id="canvas" style="display:none;"></canvas>

                        <div class="d-grid gap-2">
                            <button type="button" id="startCameraBtn" class="btn btn-outline-primary">
                                <i class="bi bi-camera"></i> Start Camera to Retake
                            </button>
                            <button type="button" id="captureBtn" class="btn btn-primary" style="display: none;">
                                <i class="bi bi-camera"></i> Capture New Photo
                            </button>
                            <button type="button" id="retakeBtn" class="btn btn-outline-secondary" style="display: none;">
                                <i class="bi bi-arrow-clockwise"></i> Retake Photo
                            </button>
                        </div>
                    </div>
                    <div class="card-footer bg-white border-0 py-3">
                        <div class="d-grid">
                            <button type="submit" class="btn btn-success btn-lg" id="submitBtn">
                                <i class="bi bi-save"></i> Update Draft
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
        const startCameraBtn = document.getElementById('startCameraBtn');
        const captureBtn = document.getElementById('captureBtn');
        const retakeBtn = document.getElementById('retakeBtn');
        const photoDataInput = document.getElementById('photoData');
        const form = document.getElementById('participantForm');
        
        let stream = null;
        let isCameraActive = false;

        // Initialize camera
        async function startCamera() {
            try {
                stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: "user" }, audio: false });
                video.srcObject = stream;
                video.style.display = 'block';
                photoPreview.style.display = 'none';
                startCameraBtn.style.display = 'none';
                captureBtn.style.display = 'block';
                retakeBtn.style.display = 'none';
                isCameraActive = true;
            } catch (err) {
                console.error("Error accessing camera: ", err);
                alert("Could not access the camera. Please allow camera permissions to capture a new photo.");
            }
        }

        startCameraBtn.addEventListener('click', startCamera);

        // Capture photo
        captureBtn.addEventListener('click', function() {
            const context = canvas.getContext('2d');
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            
            context.drawImage(video, 0, 0, canvas.width, canvas.height);
            
            const dataUrl = canvas.toDataURL('image/jpeg', 0.8);
            
            photoPreview.src = dataUrl;
            photoDataInput.value = dataUrl;
            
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

        // Form submission
        form.addEventListener('submit', function(e) {
            // Stop the camera stream when navigating away
            if (stream) {
                stream.getTracks().forEach(track => track.stop());
            }
        });
    });
</script>
@endpush
