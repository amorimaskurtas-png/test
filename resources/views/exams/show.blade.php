@extends('layouts.app')

@section('title', $exam->name)
@section('header', $exam->name)

@section('header-actions')
<div class="flex gap-2">
    <a href="{{ route('teacher.exams.submissions.create', $exam) }}" class="btn btn-primary">
        <i class="fas fa-upload"></i> Javob yuklash
    </a>
    <a href="{{ route('teacher.exams.edit', $exam) }}" class="btn btn-outline">
        <i class="fas fa-edit"></i> Tahrirlash
    </a>
</div>
@endsection

@section('content')
<!-- Status O'zgartirish -->
<div class="card" style="margin-bottom: 20px;">
    <div style="padding: 20px; background: #f8fafc; border-radius: 12px;">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h3 style="font-size: 18px; margin-bottom: 5px;">Imtihon Holati</h3>
                <p style="margin: 0;">
                    <span style="padding: 6px 16px; border-radius: 20px; font-weight: 600; font-size: 14px;
                        {{ $exam->status === 'active' ? 'background: #d1fae5; color: #065f46;' : '' }}
                        {{ $exam->status === 'draft' ? 'background: #e0e7ff; color: #3730a3;' : '' }}
                        {{ $exam->status === 'completed' ? 'background: #e2e8f0; color: #475569;' : '' }}">
                        @if($exam->status === 'active')
                            ✓ Faol (studentlarga ko'rinadi)
                        @elseif($exam->status === 'draft')
                            ✏ Qoralama (studentlarga ko'rinmaydi)
                        @else
                            ✓ Yakunlangan
                        @endif
                    </span>
                </p>
            </div>
            <div style="display: flex; gap: 10px;">
                @if($exam->status !== 'draft')
                    <form method="POST" action="{{ route('teacher.exams.update-status', $exam) }}" style="display: inline;">
                        @csrf
                        <input type="hidden" name="status" value="draft">
                        <button type="submit" style="background: #6366f1; color: white; padding: 10px 20px; border: none; border-radius: 8px; cursor: pointer; font-weight: 600;">
                            <i class="fas fa-pen"></i> Qoralama
                        </button>
                    </form>
                @endif

                @if($exam->status !== 'active')
                    <form method="POST" action="{{ route('teacher.exams.update-status', $exam) }}" style="display: inline;">
                        @csrf
                        <input type="hidden" name="status" value="active">
                        <button type="submit" style="background: #10b981; color: white; padding: 10px 20px; border: none; border-radius: 8px; cursor: pointer; font-weight: 600;">
                            <i class="fas fa-check-circle"></i> Faollashtirish
                        </button>
                    </form>
                @endif

                @if($exam->status !== 'completed')
                    <form method="POST" action="{{ route('teacher.exams.update-status', $exam) }}" style="display: inline;">
                        @csrf
                        <input type="hidden" name="status" value="completed">
                        <button type="submit" style="background: #64748b; color: white; padding: 10px 20px; border: none; border-radius: 8px; cursor: pointer; font-weight: 600;">
                            <i class="fas fa-flag-checkered"></i> Yakunlash
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Statistika -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon primary">
            <i class="fas fa-users"></i>
        </div>
        <div class="stat-content">
            <h3>{{ $statistics['total_students'] }}</h3>
            <p>Jami talabalar</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon success">
            <i class="fas fa-check-circle"></i>
        </div>
        <div class="stat-content">
            <h3>{{ $statistics['graded_count'] }}</h3>
            <p>Baholangan</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon warning">
            <i class="fas fa-clock"></i>
        </div>
        <div class="stat-content">
            <h3>{{ $statistics['pending_count'] ?? 0 }}</h3>
            <p>Kutilmoqda</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon info">
            <i class="fas fa-chart-line"></i>
        </div>
        <div class="stat-content">
            <h3>{{ number_format($statistics['average_score'], 1) }}</h3>
            <p>O'rtacha ball</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon success">
            <i class="fas fa-trophy"></i>
        </div>
        <div class="stat-content">
            <h3>{{ $statistics['highest_score'] ?? 0 }}</h3>
            <p>Eng yuqori ball</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon primary">
            <i class="fas fa-percentage"></i>
        </div>
        <div class="stat-content">
            <h3>{{ $statistics['pass_rate'] }}%</h3>
            <p>O'tish darajasi</p>
        </div>
    </div>
</div>

<div class="grid grid-2">
    <!-- Imtihon ma'lumotlari -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-info-circle"></i> Imtihon ma'lumotlari
            </h3>
        </div>
        <div class="card-body">
            <table style="width: 100%;">
                <tr>
                    <td style="padding: 8px 0; color: var(--secondary);">Fan:</td>
                    <td style="padding: 8px 0; font-weight: 500;">{{ $exam->subject }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: var(--secondary);">Savollar soni:</td>
                    <td style="padding: 8px 0; font-weight: 500;">{{ $exam->total_questions }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: var(--secondary);">Maksimal ball:</td>
                    <td style="padding: 8px 0; font-weight: 500;">{{ $exam->max_score }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: var(--secondary);">Holat:</td>
                    <td style="padding: 8px 0;">
                        @if($exam->status === 'active')
                            <span class="badge badge-success">Faol</span>
                        @elseif($exam->status === 'completed')
                            <span class="badge badge-secondary">Tugallangan</span>
                        @else
                            <span class="badge badge-warning">Qoralama</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: var(--secondary);">Javoblar kaliti:</td>
                    <td style="padding: 8px 0;">
                        @if($exam->answer_key)
                            <span class="badge badge-success">Mavjud</span>
                            <a href="{{ route('teacher.exams.answer-key', $exam) }}" class="btn btn-sm btn-outline" style="margin-left: 8px;">
                                <i class="fas fa-edit"></i>
                            </a>
                        @else
                            <span class="badge badge-warning">Yo'q</span>
                            <a href="{{ route('teacher.exams.answer-key', $exam) }}" class="btn btn-sm btn-primary" style="margin-left: 8px;">
                                <i class="fas fa-plus"></i> Qo'shish
                            </a>
                        @endif
                    </td>
                </tr>
            </table>

            @if($exam->description)
                <div style="margin-top: 16px; padding-top: 16px; border-top: 1px solid var(--border);">
                    <p style="color: var(--secondary); font-size: 14px;">{{ $exam->description }}</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Baholar taqsimoti -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-chart-bar"></i> Baholar taqsimoti
            </h3>
        </div>
        <div class="card-body">
            <canvas id="gradeDistributionChart" height="200"></canvas>
        </div>
    </div>
</div>

<!-- Talabalar javoblari -->
<div class="card mt-4">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-file-alt"></i> Talabalar javoblari
        </h3>
        <div class="flex gap-2">
            @if($exam->submissions->where('status', 'pending')->count() > 0)
                <button type="button" class="btn btn-success" id="startGradingBtn" onclick="startBatchGrading()">
                    <i class="fas fa-play"></i> Barchasini baholash
                </button>
            @endif
            <a href="{{ route('teacher.exams.export', $exam) }}" class="btn btn-outline">
                <i class="fas fa-download"></i> Eksport
            </a>
            <a href="{{ route('teacher.exams.submissions.create', $exam) }}" class="btn btn-primary">
                <i class="fas fa-upload"></i> Yuklash
            </a>
        </div>
    </div>
    <div class="card-body" style="padding: 0;">
        @if($exam->submissions->count() > 0)
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>
                                <input type="checkbox" id="selectAll" onchange="toggleSelectAll()">
                            </th>
                            <th>Talaba</th>
                            <th>Guruh</th>
                            <th>Fayl</th>
                            <th>Holat</th>
                            <th>Ball</th>
                            <th>Baho</th>
                            <th>Amallar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($exam->submissions as $submission)
                            <tr id="submission-{{ $submission->id }}">
                                <td>
                                    <input type="checkbox" class="submission-checkbox" value="{{ $submission->id }}">
                                </td>
                                <td>
                                    <a href="{{ route('teacher.students.show', $submission->student) }}" style="color: var(--primary); text-decoration: none;">
                                        {{ $submission->student->full_name }}
                                    </a>
                                    <div style="font-size: 12px; color: var(--secondary);">
                                        ID: {{ $submission->student->student_id }}
                                    </div>
                                </td>
                                <td>{{ $submission->student->group ?? '-' }}</td>
                                <td>
                                    <span class="badge badge-info">
                                        <i class="fas fa-file"></i> {{ strtoupper($submission->file_type) }}
                                    </span>
                                </td>
                                <td class="status-cell">
                                    @if($submission->status === 'completed')
                                        <span class="badge badge-success">
                                            <i class="fas fa-check"></i> Baholangan
                                        </span>
                                    @elseif($submission->status === 'pending')
                                        <span class="badge badge-warning">
                                            <i class="fas fa-clock"></i> Kutilmoqda
                                        </span>
                                    @elseif($submission->status === 'processing')
                                        <span class="badge badge-info">
                                            <i class="fas fa-spinner fa-spin"></i> Qayta ishlanmoqda
                                        </span>
                                    @elseif($submission->status === 'grading')
                                        <span class="badge badge-primary">
                                            <i class="fas fa-robot fa-spin"></i> AI baholayapti
                                        </span>
                                    @else
                                        <span class="badge badge-danger" title="{{ $submission->error_message }}">
                                            <i class="fas fa-exclamation-triangle"></i> Xatolik
                                        </span>
                                    @endif
                                </td>
                                <td class="score-cell">
                                    @if($submission->grade)
                                        <strong>{{ $submission->grade->total_score }}</strong>
                                        <span style="color: var(--secondary);">/ {{ $exam->max_score }}</span>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="grade-cell">
                                    @if($submission->grade)
                                        <span class="grade-badge grade-{{ $submission->grade->letter_grade }}">
                                            {{ $submission->grade->letter_grade }}
                                        </span>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    <div class="flex gap-2">
                                        @if($submission->grade)
                                            <a href="{{ route('teacher.grades.show', $submission->grade) }}" class="btn btn-sm btn-outline" title="Natijani ko'rish">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <form action="{{ route('teacher.exams.submissions.regrade', [$exam, $submission]) }}" method="POST" style="display: inline;">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline" title="Qayta baholash">
                                                    <i class="fas fa-redo"></i>
                                                </button>
                                            </form>
                                        @elseif($submission->status === 'pending')
                                            <form action="{{ route('teacher.exams.submissions.grade', [$exam, $submission]) }}" method="POST" style="display: inline;">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-success" title="Baholash">
                                                    <i class="fas fa-play"></i>
                                                </button>
                                            </form>
                                        @elseif($submission->status === 'failed')
                                            <form action="{{ route('teacher.exams.submissions.regrade', [$exam, $submission]) }}" method="POST" style="display: inline;">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-warning" title="Qayta urinish">
                                                    <i class="fas fa-redo"></i>
                                                </button>
                                            </form>
                                        @endif
                                        <a href="{{ route('teacher.exams.submissions.show', [$exam, $submission]) }}" class="btn btn-sm btn-outline" title="Tafsilotlar">
                                            <i class="fas fa-info-circle"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state">
                <i class="fas fa-file-upload empty-state-icon"></i>
                <h3>Javoblar yo'q</h3>
                <p>Talabalarning javoblarini yuklang va AI yordamida baholang</p>
                <a href="{{ route('teacher.exams.submissions.create', $exam) }}" class="btn btn-primary">
                    <i class="fas fa-upload"></i> Javob yuklash
                </a>
            </div>
        @endif
    </div>
</div>

<!-- Progress Modal -->
<div class="modal-backdrop" id="progressModal">
    <div class="modal">
        <div class="modal-header">
            <h3 class="modal-title">
                <i class="fas fa-robot"></i> AI Baholash jarayoni
            </h3>
        </div>
        <div class="modal-body text-center">
            <div class="spinner" style="margin: 0 auto 20px;"></div>
            <h4 id="progressText">Baholash boshlandi...</h4>
            <div class="progress mt-4" style="height: 12px;">
                <div class="progress-bar" id="progressBar" style="width: 0%"></div>
            </div>
            <p class="mt-2" id="progressCount">0 / 0 baholandi</p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Baholar diagrammasi
const gradeData = @json($statistics['grade_distribution'] ?? []);
const ctx = document.getElementById('gradeDistributionChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['A', 'B', 'C', 'D', 'F'],
        datasets: [{
            label: 'Talabalar soni',
            data: [gradeData['A'] || 0, gradeData['B'] || 0, gradeData['C'] || 0, gradeData['D'] || 0, gradeData['F'] || 0],
            backgroundColor: ['#10b981', '#06b6d4', '#f59e0b', '#64748b', '#ef4444'],
            borderRadius: 8
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: { stepSize: 1 }
            }
        }
    }
});

// Select all checkboxes
function toggleSelectAll() {
    const checked = document.getElementById('selectAll').checked;
    document.querySelectorAll('.submission-checkbox').forEach(cb => cb.checked = checked);
}

// Batch baholash
function startBatchGrading() {
    const checkboxes = document.querySelectorAll('.submission-checkbox:checked');
    const submissionIds = Array.from(checkboxes).map(cb => cb.value);
    
    // Agar tanlangan bo'lmasa, barcha pending'larni olish
    const btn = document.getElementById('startGradingBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Boshlanmoqda...';

    fetch('{{ route("teacher.exams.start-grading", $exam) }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: JSON.stringify({ submission_ids: submissionIds })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            showProgressModal(data.batch_id, data.total_submissions);
        } else {
            alert('Xatolik: ' + (data.message || 'Noma\'lum xatolik'));
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-play"></i> Barchasini baholash';
        }
    })
    .catch(err => {
        alert('Xatolik yuz berdi');
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-play"></i> Barchasini baholash';
    });
}

function showProgressModal(batchId, total) {
    document.getElementById('progressModal').classList.add('show');
    checkProgress(batchId, total);
}

function checkProgress(batchId, total) {
    fetch(`/api/v1/batches/${batchId}/status`)
        .then(res => res.json())
        .then(data => {
            const progress = data.progress || 0;
            const processed = data.processed || 0;
            
            document.getElementById('progressBar').style.width = progress + '%';
            document.getElementById('progressCount').textContent = `${processed} / ${total} baholandi`;
            document.getElementById('progressText').textContent = `Baholash davom etmoqda... ${progress}%`;

            if (data.status === 'completed') {
                document.getElementById('progressText').textContent = 'Baholash tugallandi!';
                setTimeout(() => location.reload(), 1500);
            } else if (data.status === 'failed') {
                document.getElementById('progressText').textContent = 'Xatolik yuz berdi!';
                document.getElementById('progressBar').classList.add('danger');
            } else {
                setTimeout(() => checkProgress(batchId, total), 2000);
            }
        });
}

// Real-time status yangilash
setInterval(function() {
    document.querySelectorAll('tr[id^="submission-"]').forEach(row => {
        const submissionId = row.id.replace('submission-', '');
        const statusCell = row.querySelector('.status-cell .badge');
        
        if (statusCell && (statusCell.textContent.includes('ishlanmoqda') || statusCell.textContent.includes('baholayapti'))) {
            fetch(`{{ url('exams/' . $exam->id . '/submissions') }}/${submissionId}/status`)
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'completed' && data.grade) {
                        row.querySelector('.score-cell').innerHTML = `<strong>${data.grade.total_score}</strong> <span style="color: var(--secondary);">/ {{ $exam->max_score }}</span>`;
                        row.querySelector('.grade-cell').innerHTML = `<span class="grade-badge grade-${data.grade.letter_grade}">${data.grade.letter_grade}</span>`;
                        statusCell.outerHTML = '<span class="badge badge-success"><i class="fas fa-check"></i> Baholangan</span>';
                    }
                });
        }
    });
}, 5000);
</script>
@endpush
