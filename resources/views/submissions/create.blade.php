@extends('layouts.app')

@section('title', 'Javob yuklash')
@section('header', 'Javob yuklash - ' . $exam->name)

@section('content')
<div class="grid grid-2">
    <!-- Bitta fayl yuklash -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-file-upload"></i> Bitta javob yuklash
            </h3>
        </div>
        <div class="card-body">
            <form action="{{ route('teacher.exams.submissions.store', $exam) }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="form-group">
                    <label class="form-label">Talaba *</label>
                    <select name="student_id" class="form-control" required>
                        <option value="">Talabani tanlang...</option>
                        @foreach($students as $student)
                            <option value="{{ $student->id }}">
                                {{ $student->full_name }} ({{ $student->student_id }}) 
                                @if($student->group) - {{ $student->group }} @endif
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Javob fayli *</label>
                    <div class="file-upload" id="singleUpload">
                        <input type="file" name="file" id="singleFile" accept=".pdf,.doc,.docx,.txt" required style="display: none;">
                        <div class="file-upload-icon">
                            <i class="fas fa-cloud-upload-alt"></i>
                        </div>
                        <h4>Faylni tanlang yoki bu yerga tashlang</h4>
                        <p>PDF, DOC, DOCX, TXT (max 10MB)</p>
                        <div id="singleFileName" style="margin-top: 12px;"></div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-lg" style="width: 100%;">
                    <i class="fas fa-upload"></i> Yuklash
                </button>
            </form>
        </div>
    </div>

    <!-- Ko'plab fayllar yuklash -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-files"></i> Ko'plab javoblarni yuklash
            </h3>
        </div>
        <div class="card-body">
            <form action="{{ route('teacher.exams.submissions.bulk-upload', $exam) }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i>
                    <div>
                        <strong>Fayl nomlash qoidasi:</strong><br>
                        Fayl nomida talaba ID raqami bo'lishi kerak.<br>
                        Masalan: <code>12345_javob.pdf</code> yoki <code>12345.docx</code>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Javob fayllari *</label>
                    <div class="file-upload" id="bulkUpload">
                        <input type="file" name="files[]" id="bulkFiles" accept=".pdf,.doc,.docx,.txt" multiple required style="display: none;">
                        <div class="file-upload-icon">
                            <i class="fas fa-folder-open"></i>
                        </div>
                        <h4>Bir nechta fayl tanlang</h4>
                        <p>PDF, DOC, DOCX, TXT (har biri max 10MB)</p>
                        <div id="bulkFileNames" style="margin-top: 12px;"></div>
                    </div>
                </div>

                <div class="form-group">
                    <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                        <input type="checkbox" name="auto_detect" value="1" checked>
                        <span>Talabalarni avtomatik aniqlash va yaratish</span>
                    </label>
                    <small style="color: var(--secondary); display: block; margin-top: 4px;">
                        Agar talaba topilmasa, fayl nomidan yangi talaba yaratiladi
                    </small>
                </div>

                <button type="submit" class="btn btn-success btn-lg" style="width: 100%;">
                    <i class="fas fa-upload"></i> Barchasini yuklash
                </button>
            </form>
        </div>
    </div>
</div>

@if(session('upload_errors'))
    <div class="card mt-4">
        <div class="card-header">
            <h3 class="card-title text-danger">
                <i class="fas fa-exclamation-triangle"></i> Yuklash xatoliklari
            </h3>
        </div>
        <div class="card-body">
            <ul style="list-style: none; padding: 0;">
                @foreach(session('upload_errors') as $error)
                    <li style="padding: 8px 0; border-bottom: 1px solid var(--border);">
                        <i class="fas fa-times-circle text-danger"></i> {{ $error }}
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
@endif
@endsection

@push('scripts')
<script>
// Single file upload
const singleUpload = document.getElementById('singleUpload');
const singleFile = document.getElementById('singleFile');
const singleFileName = document.getElementById('singleFileName');

singleUpload.addEventListener('click', () => singleFile.click());
singleUpload.addEventListener('dragover', (e) => {
    e.preventDefault();
    singleUpload.classList.add('dragover');
});
singleUpload.addEventListener('dragleave', () => singleUpload.classList.remove('dragover'));
singleUpload.addEventListener('drop', (e) => {
    e.preventDefault();
    singleUpload.classList.remove('dragover');
    singleFile.files = e.dataTransfer.files;
    updateFileName(singleFile, singleFileName);
});
singleFile.addEventListener('change', () => updateFileName(singleFile, singleFileName));

// Bulk file upload
const bulkUpload = document.getElementById('bulkUpload');
const bulkFiles = document.getElementById('bulkFiles');
const bulkFileNames = document.getElementById('bulkFileNames');

bulkUpload.addEventListener('click', () => bulkFiles.click());
bulkUpload.addEventListener('dragover', (e) => {
    e.preventDefault();
    bulkUpload.classList.add('dragover');
});
bulkUpload.addEventListener('dragleave', () => bulkUpload.classList.remove('dragover'));
bulkUpload.addEventListener('drop', (e) => {
    e.preventDefault();
    bulkUpload.classList.remove('dragover');
    bulkFiles.files = e.dataTransfer.files;
    updateFileNames(bulkFiles, bulkFileNames);
});
bulkFiles.addEventListener('change', () => updateFileNames(bulkFiles, bulkFileNames));

function updateFileName(input, display) {
    if (input.files.length > 0) {
        display.innerHTML = `<span class="badge badge-success"><i class="fas fa-file"></i> ${input.files[0].name}</span>`;
    }
}

function updateFileNames(input, display) {
    if (input.files.length > 0) {
        let html = `<span class="badge badge-success"><i class="fas fa-files"></i> ${input.files.length} ta fayl tanlandi</span><br><br>`;
        for (let i = 0; i < Math.min(input.files.length, 5); i++) {
            html += `<small>${input.files[i].name}</small><br>`;
        }
        if (input.files.length > 5) {
            html += `<small>... va yana ${input.files.length - 5} ta</small>`;
        }
        display.innerHTML = html;
    }
}
</script>
@endpush
