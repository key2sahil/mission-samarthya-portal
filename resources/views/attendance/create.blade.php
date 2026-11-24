@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Submit Attendance</h2>
        <a href="{{ route('attendance.select-session') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>

    <div class="alert alert-warning">
        <i class="bi bi-exclamation-triangle me-2"></i> <strong>Important:</strong> You must capture a live photograph of the class group to submit this attendance. Uploading from your gallery is intentionally disabled.
    </div>

    <form action="{{ route('attendance.store') }}" method="POST" id="attendanceForm">
        @csrf
        <input type="hidden" name="timetable_id" value="{{ $timetable->id }}">
        <input type="hidden" name="batch_id" value="{{ $batch->id }}">
        <input type="hidden" name="photo_data" id="photo_data" required>

        <div class="row">
            <!-- Left Side: Camera Capture -->
            <div class="col-lg-5 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-light">
                        <h5 class="mb-0">Group Photograph</h5>
                    </div>
                    <div class="card-body text-center d-flex flex-column align-items-center justify-content-center">
                        <div class="video-container mb-3 border rounded bg-dark d-flex align-items-center justify-content-center" style="width: 100%; height: 300px; position: relative; overflow: hidden;">
                            <video id="video" autoplay playsinline style="width: 100%; height: 100%; object-fit: cover;"></video>
                            <img id="photo-preview" class="d-none" style="width: 100%; height: 100%; object-fit: cover; position: absolute; top: 0; left: 0; z-index: 10;">
                        </div>
                        
                        <div class="btn-group w-100">
                            <button type="button" id="start-camera" class="btn btn-secondary">
                                <i class="bi bi-camera"></i> Start Camera
                            </button>
                            <button type="button" id="capture" class="btn btn-primary d-none">
                                <i class="bi bi-record-circle"></i> Capture Photo
                            </button>
                            <button type="button" id="retake" class="btn btn-warning d-none">
                                <i class="bi bi-arrow-counterclockwise"></i> Retake
                            </button>
                        </div>
                        <canvas id="canvas" class="d-none"></canvas>
                        
                        @error('photo_data')
                            <span class="text-danger small mt-2 d-block">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Right Side: Participant List -->
            <div class="col-lg-7 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Enrolled Participants</h5>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="selectAll">
                            <label class="form-check-label" for="selectAll">Mark All Present</label>
                        </div>
                    </div>
                    <div class="card-body p-0" style="max-height: 500px; overflow-y: auto;">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0 align-middle">
                                <thead class="table-light sticky-top">
                                    <tr>
                                        <th style="width: 60px;">Present</th>
                                        <th>Participant Name</th>
                                        <th>Aadhaar</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($enrollments as $enrollment)
                                        <tr>
                                            <td class="text-center">
                                                <input class="form-check-input attendance-checkbox" type="checkbox" name="attendance[{{ $enrollment->participant->id }}]" value="1" style="transform: scale(1.5);">
                                            </td>
                                            <td>
                                                <strong>{{ $enrollment->participant->name }}</strong><br>
                                                <small class="text-muted"><i class="bi bi-telephone"></i> {{ $enrollment->participant->mobile_number }}</small>
                                            </td>
                                            <td>{{ 'XXXX-XXXX-' . substr($enrollment->participant->aadhaar_number, -4) }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center py-4 text-muted">
                                                No participants are currently enrolled in this batch.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer bg-light">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="badge bg-success" id="presentCountBadge">0 Present</span>
                                <span class="badge bg-danger" id="absentCountBadge">{{ $enrollments->count() }} Absent</span>
                            </div>
                            <button type="submit" class="btn btn-primary" id="submitBtn" disabled>
                                Submit Attendance
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const video = document.getElementById('video');
        const canvas = document.getElementById('canvas');
        const photoPreview = document.getElementById('photo-preview');
        const startBtn = document.getElementById('start-camera');
        const captureBtn = document.getElementById('capture');
        const retakeBtn = document.getElementById('retake');
        const photoDataInput = document.getElementById('photo_data');
        const submitBtn = document.getElementById('submitBtn');
        let stream = null;

        // Camera Logic
        startBtn.addEventListener('click', async function() {
            try {
                stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' } });
                video.srcObject = stream;
                startBtn.classList.add('d-none');
                captureBtn.classList.remove('d-none');
            } catch (err) {
                alert("Error accessing camera. Please ensure you have granted camera permissions.");
                console.error(err);
            }
        });

        captureBtn.addEventListener('click', function() {
            // Set canvas size to video size
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            // Draw image
            canvas.getContext('2d').drawImage(video, 0, 0, canvas.width, canvas.height);
            // Get base64 data
            let dataUrl = canvas.toDataURL('image/jpeg');
            // Set preview and input
            photoPreview.src = dataUrl;
            photoDataInput.value = dataUrl;
            // UI changes
            photoPreview.classList.remove('d-none');
            captureBtn.classList.add('d-none');
            retakeBtn.classList.remove('d-none');
            // Enable submit button
            submitBtn.disabled = false;
        });

        retakeBtn.addEventListener('click', function() {
            photoPreview.classList.add('d-none');
            photoDataInput.value = '';
            retakeBtn.classList.add('d-none');
            captureBtn.classList.remove('d-none');
            submitBtn.disabled = true;
        });

        // Form Submit check with confirmation alert showing count of present marked
        const attendanceForm = document.getElementById('attendanceForm');
        attendanceForm.addEventListener('submit', function(e) {
            e.preventDefault();

            if (!photoDataInput.value) {
                Swal.fire({
                    title: 'Photo Required',
                    text: 'Please capture a live group photograph before submitting.',
                    icon: 'warning',
                    confirmButtonColor: '#002050'
                });
                return;
            }

            const presentCount = document.querySelectorAll('.attendance-checkbox:checked').length;
            const absentCount = totalParticipants - presentCount;

            confirmSwal(
                e,
                `Are you sure you want to submit attendance<br/> with ${presentCount} Present (${absentCount} Absent out of ${totalParticipants} enrolled)?`,
                attendanceForm
            );
        });
        
        // Attendance Checkbox Logic
        const selectAllCheckbox = document.getElementById('selectAll');
        const attendanceCheckboxes = document.querySelectorAll('.attendance-checkbox');
        const presentBadge = document.getElementById('presentCountBadge');
        const absentBadge = document.getElementById('absentCountBadge');
        const totalParticipants = {{ $enrollments->count() }};
        
        function updateCounts() {
            const presentCount = document.querySelectorAll('.attendance-checkbox:checked').length;
            const absentCount = totalParticipants - presentCount;
            presentBadge.textContent = presentCount + ' Present';
            absentBadge.textContent = absentCount + ' Absent';
            
            selectAllCheckbox.checked = presentCount === totalParticipants && totalParticipants > 0;
        }

        selectAllCheckbox.addEventListener('change', function() {
            const isChecked = this.checked;
            attendanceCheckboxes.forEach(cb => {
                cb.checked = isChecked;
            });
            updateCounts();
        });

        attendanceCheckboxes.forEach(cb => {
            cb.addEventListener('change', updateCounts);
        });
    });
</script>
@endsection
