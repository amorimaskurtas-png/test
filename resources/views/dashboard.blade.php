@extends('layouts.app')

@section('title', 'Bosh sahifa')
@section('header', 'Bosh sahifa')

@section('content')
<!-- Stats Grid -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon primary">
            <i class="fas fa-file-alt"></i>
        </div>
        <div class="stat-content">
            <h3>{{ $stats['total_exams'] }}</h3>
            <p>Jami imtihonlar</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon success">
            <i class="fas fa-user-graduate"></i>
        </div>
        <div class="stat-content">
            <h3>{{ $stats['total_students'] }}</h3>
            <p>Jami talabalar</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon info">
            <i class="fas fa-check-circle"></i>
        </div>
        <div class="stat-content">
            <h3>{{ $stats['graded_submissions'] }}</h3>
            <p>Baholangan javoblar</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon warning">
            <i class="fas fa-clock"></i>
        </div>
        <div class="stat-content">
            <h3>{{ $stats['pending_submissions'] }}</h3>
            <p>Kutilmoqda</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon success">
            <i class="fas fa-chart-line"></i>
        </div>
        <div class="stat-content">
            <h3>{{ number_format($stats['average_score'], 1) }}</h3>
            <p>O'rtacha ball</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon primary">
            <i class="fas fa-percentage"></i>
        </div>
        <div class="stat-content">
            <h3>{{ $stats['pass_rate'] }}%</h3>
            <p>O'tish darajasi</p>
        </div>
    </div>
</div>

<div class="grid grid-2">
    <!-- Baholar taqsimoti -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-chart-pie"></i> Baholar taqsimoti
            </h3>
        </div>
        <div class="card-body">
            <canvas id="gradeChart" height="250"></canvas>
        </div>
    </div>

    <!-- So'nggi baholar -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-history"></i> So'nggi baholar
            </h3>
            <a href="{{ route('teacher.grades.index') }}" class="btn btn-sm btn-outline">
                Barchasini ko'rish
            </a>
        </div>
        <div class="card-body" style="padding: 0;">
            @if($recentGrades->count() > 0)
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Talaba</th>
                                <th>Imtihon</th>
                                <th>Ball</th>
                                <th>Baho</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentGrades as $grade)
                                <tr>
                                    <td>{{ $grade->student->full_name }}</td>
                                    <td>{{ Str::limit($grade->exam->name, 20) }}</td>
                                    <td>{{ $grade->total_score }}</td>
                                    <td>
                                        <span class="grade-badge grade-{{ $grade->letter_grade }}">
                                            {{ $grade->letter_grade }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty-state">
                    <i class="fas fa-inbox empty-state-icon"></i>
                    <p>Hali baholar yo'q</p>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Aktiv jarayonlar -->
@if($activeBatches->count() > 0)
<div class="card mt-4">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-spinner fa-spin"></i> Aktiv baholash jarayonlari
        </h3>
    </div>
    <div class="card-body">
        @foreach($activeBatches as $batch)
            <div class="flex items-center justify-between mb-4" id="batch-{{ $batch->batch_id }}">
                <div>
                    <strong>{{ $batch->exam->name }}</strong>
                    <span class="badge badge-info">{{ $batch->processed_count }}/{{ $batch->total_submissions }}</span>
                </div>
                <div style="width: 300px;">
                    <div class="progress">
                        <div class="progress-bar" style="width: {{ $batch->getProgressPercentage() }}%"></div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endif

<!-- So'nggi imtihonlar -->
<div class="card mt-4">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-file-alt"></i> So'nggi imtihonlar
        </h3>
        <a href="{{ route('teacher.exams.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Yangi imtihon
        </a>
    </div>
    <div class="card-body" style="padding: 0;">
        @if($recentExams->count() > 0)
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Nomi</th>
                            <th>Fan</th>
                            <th>Savollar</th>
                            <th>Javoblar</th>
                            <th>Holat</th>
                            <th>Amallar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentExams as $exam)
                            <tr>
                                <td>
                                    <a href="{{ route('teacher.exams.show', $exam) }}" style="color: var(--primary); text-decoration: none; font-weight: 500;">
                                        {{ $exam->name }}
                                    </a>
                                </td>
                                <td>{{ $exam->subject }}</td>
                                <td>{{ $exam->total_questions }}</td>
                                <td>{{ $exam->submissions_count ?? 0 }}</td>
                                <td>
                                    @if($exam->status === 'active')
                                        <span class="badge badge-success">Faol</span>
                                    @elseif($exam->status === 'completed')
                                        <span class="badge badge-secondary">Tugallangan</span>
                                    @else
                                        <span class="badge badge-warning">Qoralama</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('teacher.exams.show', $exam) }}" class="btn btn-sm btn-outline">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state">
                <i class="fas fa-file-alt empty-state-icon"></i>
                <h3>Imtihonlar yo'q</h3>
                <p>Birinchi imtihonni yarating</p>
                <a href="{{ route('teacher.exams.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Yangi imtihon
                </a>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
// Baholar diagrammasi
const ctx = document.getElementById('gradeChart').getContext('2d');
new Chart(ctx, {
    type: 'doughnut',
    data: {
        labels: ['A (90-100)', 'B (80-89)', 'C (70-79)', 'D (60-69)', 'F (0-59)'],
        datasets: [{
            data: [
                {{ $gradeDistribution['A'] }},
                {{ $gradeDistribution['B'] }},
                {{ $gradeDistribution['C'] }},
                {{ $gradeDistribution['D'] }},
                {{ $gradeDistribution['F'] }}
            ],
            backgroundColor: [
                '#10b981',
                '#06b6d4',
                '#f59e0b',
                '#64748b',
                '#ef4444'
            ],
            borderWidth: 0
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'right'
            }
        }
    }
});

// Aktiv batch'larni yangilash
@if($activeBatches->count() > 0)
setInterval(function() {
    @foreach($activeBatches as $batch)
    fetch('/api/v1/batches/{{ $batch->batch_id }}/status')
        .then(res => res.json())
        .then(data => {
            const el = document.getElementById('batch-{{ $batch->batch_id }}');
            if (el && data.success) {
                el.querySelector('.badge').textContent = data.processed + '/' + data.total;
                el.querySelector('.progress-bar').style.width = data.progress + '%';
                
                if (data.status === 'completed') {
                    location.reload();
                }
            }
        });
    @endforeach
}, 3000);
@endif
</script>
@endpush
