@extends('layouts.app')
@section('title', 'New Support / Feedback Submission')

@section('content')
<div class="page-header">
    <div>
        <h1><i class="bi bi-plus-circle me-2"></i>New Submission</h1>
        <p><a href="{{ route('support.index') }}" class="text-muted">Support & Feedback</a> / Create</p>
    </div>
    <a href="{{ route('support.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">Submit Doubt, Complaint, Request, or Feedback to District Admin</h6>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('support.store') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Category <span class="required-star">*</span></label>
                            <select name="category" class="form-select @error('category') is-invalid @enderror" required>
                                @foreach(\App\Models\SupportTicket::CATEGORIES as $cat)
                                    <option value="{{ $cat }}" {{ old('category') === $cat ? 'selected' : '' }}>
                                        {{ $cat }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Priority <span class="required-star">*</span></label>
                            <select name="priority" class="form-select @error('priority') is-invalid @enderror" required>
                                @foreach(\App\Models\SupportTicket::PRIORITIES as $prio)
                                    <option value="{{ $prio }}" {{ old('priority', 'Medium') === $prio ? 'selected' : '' }}>
                                        {{ $prio }}
                                    </option>
                                @endforeach
                            </select>
                            @error('priority')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Subject / Title <span class="required-star">*</span></label>
                        <input type="text" name="subject" class="form-control @error('subject') is-invalid @enderror"
                            value="{{ old('subject') }}"
                            placeholder="Brief summary of your doubt, complaint, request, or feedback..."
                            required>
                        @error('subject')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Detailed Description <span class="required-star">*</span></label>
                        <textarea name="description" rows="5" class="form-control @error('description') is-invalid @enderror"
                            placeholder="Provide complete details so the District Admin can address your submission effectively..."
                            required>{{ old('description') }}</textarea>
                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="form-label mb-0">
                                <i class="bi bi-paperclip me-1"></i>Supporting Documents / Images
                            </label>
                            <button type="button" id="addMoreAttachmentBtn" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-plus-lg me-1"></i>Add More
                            </button>
                        </div>

                        <div id="attachmentsContainer">
                            <div class="input-group mb-2 attachment-row">
                                <input type="file" name="attachments[]"
                                    class="form-control @error('attachments') is-invalid @enderror @error('attachments.*') is-invalid @enderror"
                                    accept=".jpg,.jpeg,.png,.gif,.webp,.pdf,.doc,.docx,.xls,.xlsx,.csv,.txt,.zip">
                                <button type="button" class="btn btn-outline-danger remove-attachment-btn" title="Remove" style="display: none;">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>

                        <div class="form-text">
                            Click <strong>+ Add More</strong> to attach additional files one by one (up to 10 files, max 10 MB each — Images, PDF, Word, Excel, CSV, TXT, ZIP).
                        </div>
                        @error('attachments')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        @error('attachments.*')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn-primary-custom">
                            <i class="bi bi-send"></i> Submit to District Admin
                        </button>
                        <a href="{{ route('support.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const container  = document.getElementById('attachmentsContainer');
        const addMoreBtn = document.getElementById('addMoreAttachmentBtn');
        const maxFiles   = 10;

        function updateRemoveButtons() {
            if (!container) return;
            const rows = container.querySelectorAll('.attachment-row');
            rows.forEach(function(row) {
                const removeBtn = row.querySelector('.remove-attachment-btn');
                if (removeBtn) {
                    removeBtn.style.display = rows.length > 1 ? 'inline-flex' : 'none';
                }
            });
            if (addMoreBtn) {
                addMoreBtn.disabled = rows.length >= maxFiles;
            }
        }

        if (addMoreBtn && container) {
            addMoreBtn.addEventListener('click', function() {
                const rows = container.querySelectorAll('.attachment-row');
                if (rows.length >= maxFiles) {
                    Swal.fire({
                        title: 'Maximum Limit Reached',
                        text: 'You can attach up to 10 supporting files.',
                        icon: 'info',
                        confirmButtonColor: '#1a3a6b'
                    });
                    return;
                }

                const div = document.createElement('div');
                div.className = 'input-group mb-2 attachment-row';
                div.innerHTML = `
                    <input type="file" name="attachments[]" class="form-control"
                        accept=".jpg,.jpeg,.png,.gif,.webp,.pdf,.doc,.docx,.xls,.xlsx,.csv,.txt,.zip">
                    <button type="button" class="btn btn-outline-danger remove-attachment-btn" title="Remove">
                        <i class="bi bi-trash"></i>
                    </button>
                `;
                container.appendChild(div);
                updateRemoveButtons();
            });

            container.addEventListener('click', function(e) {
                const removeBtn = e.target.closest('.remove-attachment-btn');
                if (removeBtn) {
                    const rows = container.querySelectorAll('.attachment-row');
                    if (rows.length > 1) {
                        removeBtn.closest('.attachment-row').remove();
                        updateRemoveButtons();
                    }
                }
            });

            updateRemoveButtons();
        }
    });
</script>
@endpush
@endsection

