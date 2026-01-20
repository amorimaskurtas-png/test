@extends('layouts.app')

@section('title', __('messages.upload_exam_answers'))

@section('content')
<div class="container" style="max-width: 900px; margin: 0 auto; padding: 30px;">
    <div style="background: white; border-radius: 20px; padding: 40px; box-shadow: 0 4px 30px rgba(0,0,0,0.1);">
        <!-- Header -->
        <div style="margin-bottom: 30px;">
            <a href="{{ route('student.dashboard') }}" style="color: #667eea; text-decoration: none; display: inline-flex; align-items: center; font-weight: 600; transition: color 0.2s; margin-bottom: 20px;">
                <svg style="width: 20px; height: 20px; margin-right: 8px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                {{ __('messages.dashboard') }}
            </a>
        </div>

        <!-- Exam Info Card -->
        <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 16px; padding: 30px; margin-bottom: 30px; color: white;">
            <div style="display: flex; align-items: start; gap: 20px;">
                <div style="background: rgba(255,255,255,0.2); padding: 16px; border-radius: 12px; flex-shrink: 0;">
                    <svg style="width: 40px; height: 40px;" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0014.5 4c-1.255 0-2.443.29-3.5.804V12a1 1 0 11-2 0V4.804z"/>
                    </svg>
                </div>
                <div style="flex: 1;">
                    <h1 style="font-size: 28px; font-weight: 800; margin: 0 0 15px 0; text-shadow: 0 2px 10px rgba(0,0,0,0.2);">{{ $exam->name }}</h1>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 12px;">
                        <div style="background: rgba(255,255,255,0.15); padding: 12px 16px; border-radius: 10px;">
                            <p style="font-size: 12px; margin: 0 0 4px 0; opacity: 0.9;">{{ __('messages.subject') }}</p>
                            <p style="font-size: 16px; font-weight: 700; margin: 0;">{{ $exam->subject }}</p>
                        </div>
                        <div style="background: rgba(255,255,255,0.15); padding: 12px 16px; border-radius: 10px;">
                            <p style="font-size: 12px; margin: 0 0 4px 0; opacity: 0.9;">{{ __('messages.total_questions') }}</p>
                            <p style="font-size: 16px; font-weight: 700; margin: 0;">{{ $exam->total_questions }} {{ __('messages.questions_count') }}</p>
                        </div>
                        <div style="background: rgba(255,255,255,0.15); padding: 12px 16px; border-radius: 10px;">
                            <p style="font-size: 12px; margin: 0 0 4px 0; opacity: 0.9;">{{ __('messages.score') }}</p>
                            <p style="font-size: 16px; font-weight: 700; margin: 0;">{{ $exam->max_score }} {{ __('messages.score') }}</p>
                        </div>
                    </div>
                    @if($exam->description)
                        <p style="margin: 15px 0 0 0; font-size: 14px; line-height: 1.6; opacity: 0.95;">{{ $exam->description }}</p>
                    @endif
                </div>
            </div>
        </div>

        @if($existingSubmission)
            <div style="background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%); border-left: 4px solid #f59e0b; padding: 20px; border-radius: 12px; margin-bottom: 25px; display: flex; align-items: start; gap: 15px;">
                <svg style="width: 24px; height: 24px; color: #92400e; flex-shrink: 0; margin-top: 2px;" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                </svg>
                <div>
                    <strong style="color: #92400e; font-size: 16px; display: block; margin-bottom: 5px;">{{ __('messages.already_submitted') }}</strong>
                    <p style="color: #78350f; margin: 0; line-height: 1.6;">
                        {{ __('messages.submit_new_answer') }}
                    </p>
                </div>
            </div>
        @endif

        @if($errors->any())
            <div style="background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%); border-left: 4px solid #dc2626; color: #7f1d1d; padding: 20px; border-radius: 12px; margin-bottom: 25px;">
                <div style="display: flex; align-items: start; gap: 12px;">
                    <svg style="width: 24px; height: 24px; flex-shrink: 0; margin-top: 2px;" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                    </svg>
                    <div>
                        <strong style="display: block; margin-bottom: 8px; font-size: 16px;">{{ __('messages.error') }}:</strong>
                        @foreach($errors->all() as $error)
                            <p style="margin: 4px 0;">• {{ $error }}</p>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

        <!-- Upload Form -->
        <form method="POST" action="{{ route('student.upload', $exam->id) }}" enctype="multipart/form-data">
            @csrf

            <!-- Instructions Card -->
            <div style="background: #f8fafc; border: 2px dashed #cbd5e1; border-radius: 16px; padding: 25px; margin-bottom: 30px;">
                <h3 style="font-size: 18px; font-weight: 700; color: #1e293b; margin: 0 0 15px 0; display: flex; align-items: center; gap: 10px;">
                    <svg style="width: 24px; height: 24px; color: #667eea;" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                    </svg>
                    {{ __('messages.file_requirements') }}
                </h3>
                <ul style="margin: 0; padding-left: 20px; color: #475569; line-height: 1.8;">
                    <li>{{ __('messages.description') }} ({{ __('messages.question_number') }} 1, {{ __('messages.question_number') }} 2...)</li>
                    <li>{{ __('messages.total_questions') }}: {{ $exam->total_questions }} {{ __('messages.questions_count') }}</li>
                    <li>{{ __('messages.explanation') }}</li>
                    <li>{{ __('messages.please_wait') }}</li>
                </ul>
            </div>

            <!-- File Upload Area -->
            <div style="margin-bottom: 30px;">
                <label for="file" style="display: block; margin-bottom: 15px; font-weight: 700; color: #1e293b; font-size: 16px; display: flex; align-items: center; gap: 8px;">
                    <svg style="width: 20px; height: 20px; color: #667eea;" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8 4a3 3 0 00-3 3v4a5 5 0 0010 0V7a1 1 0 112 0v4a7 7 0 11-14 0V7a5 5 0 0110 0v4a3 3 0 11-6 0V7a1 1 0 012 0v4a1 1 0 102 0V7a3 3 0 00-3-3z" clip-rule="evenodd"/>
                    </svg>
                    {{ __('messages.upload_file') }}
                </label>

                <div style="position: relative;">
                    <input type="file"
                           id="file"
                           name="file"
                           required
                           accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"
                           style="display: none;"
                           onchange="updateFileName(this)">

                    <label for="file" id="file-upload-label" style="display: flex; flex-direction: column; align-items: center; justify-content: center; min-height: 200px; border: 3px dashed #cbd5e1; border-radius: 16px; cursor: pointer; transition: all 0.3s; background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);">
                        <div style="text-align: center; padding: 20px;">
                            <svg id="upload-icon" style="width: 64px; height: 64px; color: #94a3b8; margin: 0 auto 20px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                            </svg>
                            <p id="file-name" style="font-size: 16px; font-weight: 600; color: #1e293b; margin: 0 0 8px 0;">
                                {{ __('messages.choose_file_upload') }}
                            </p>
                            <p style="font-size: 14px; color: #64748b; margin: 0;">
                                {{ __('messages.file_types') }}
                            </p>
                            <p style="font-size: 13px; color: #94a3b8; margin: 8px 0 0 0;">
                                {{ __('messages.max_size') }}
                            </p>
                        </div>
                    </label>
                </div>

                <!-- Supported formats -->
                <div style="margin-top: 15px; display: flex; gap: 10px; flex-wrap: wrap; justify-content: center;">
                    <span style="background: #eff6ff; color: #1e40af; padding: 6px 12px; border-radius: 8px; font-size: 12px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px;">
                        <svg style="width: 16px; height: 16px;" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd"/>
                        </svg>
                        PDF
                    </span>
                    <span style="background: #dbeafe; color: #1e40af; padding: 6px 12px; border-radius: 8px; font-size: 12px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px;">
                        <svg style="width: 16px; height: 16px;" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd"/>
                        </svg>
                        DOC/DOCX
                    </span>
                    <span style="background: #e0e7ff; color: #3730a3; padding: 6px 12px; border-radius: 8px; font-size: 12px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px;">
                        <svg style="width: 16px; height: 16px;" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"/>
                        </svg>
                        JPG/PNG
                    </span>
                </div>
            </div>

            <!-- Submit Button -->
            <button type="submit"
                    style="width: 100%; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 18px; border: none; border-radius: 12px; font-size: 18px; font-weight: 700; cursor: pointer; transition: transform 0.2s, box-shadow 0.2s; box-shadow: 0 4px 20px rgba(102, 126, 234, 0.4); display: flex; align-items: center; justify-content: center; gap: 10px;"
                    onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 25px rgba(102, 126, 234, 0.5)';"
                    onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 20px rgba(102, 126, 234, 0.4)';">
                <svg style="width: 24px; height: 24px;" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-8.707l-3-3a1 1 0 00-1.414 0l-3 3a1 1 0 001.414 1.414L9 9.414V13a1 1 0 102 0V9.414l1.293 1.293a1 1 0 001.414-1.414z" clip-rule="evenodd"/>
                </svg>
                {{ __('messages.upload_new_file') }}
            </button>

            <p style="text-align: center; color: #64748b; font-size: 14px; margin: 15px 0 0 0;">
                {{ __('messages.file_uploaded') }} ⚡
            </p>
        </form>
    </div>
</div>

<script>
function updateFileName(input) {
    const label = document.getElementById('file-upload-label');
    const fileName = document.getElementById('file-name');
    const uploadIcon = document.getElementById('upload-icon');

    if (input.files && input.files[0]) {
        const file = input.files[0];
        const fileSize = (file.size / (1024 * 1024)).toFixed(2);

        fileName.innerHTML = `<strong>${file.name}</strong><br><span style="font-size: 14px; color: #64748b;">${fileSize} MB</span>`;
        label.style.borderColor = '#10b981';
        label.style.background = 'linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%)';
        uploadIcon.style.color = '#10b981';

        // Change icon to checkmark
        uploadIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>';
    }
}

// Drag and drop functionality
const dropArea = document.getElementById('file-upload-label');
const fileInput = document.getElementById('file');

['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
    dropArea.addEventListener(eventName, preventDefaults, false);
});

function preventDefaults(e) {
    e.preventDefault();
    e.stopPropagation();
}

['dragenter', 'dragover'].forEach(eventName => {
    dropArea.addEventListener(eventName, highlight, false);
});

['dragleave', 'drop'].forEach(eventName => {
    dropArea.addEventListener(eventName, unhighlight, false);
});

function highlight(e) {
    dropArea.style.borderColor = '#667eea';
    dropArea.style.background = 'linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%)';
}

function unhighlight(e) {
    if (!fileInput.files[0]) {
        dropArea.style.borderColor = '#cbd5e1';
        dropArea.style.background = 'linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%)';
    }
}

dropArea.addEventListener('drop', handleDrop, false);

function handleDrop(e) {
    const dt = e.dataTransfer;
    const files = dt.files;
    fileInput.files = files;
    updateFileName(fileInput);
}
</script>
@endsection
