@extends('layouts.app')

@section('title', $student->full_name)
@section('header', $student->full_name)

@section('header-actions')
<a href="{{ route('teacher.students.edit', $student) }}" class="btn btn-outline">
    <i class="fas fa-edit"></i> Tahrirlash
</a>
@endsection

@section('content')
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
            <i class="fas fa-chart-line"></i>
        </div>
        <div class="stat-content">
            <h3>{{ number_format($stats['average_score'] ?? 0, 1) }}</h3>
            <p>O'rtacha ball</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon info">
            <i class="fas fa-trophy"></i>
        </div>
        <div class="stat-content">
            <h3>{{ $stats['highest_score'] ?? 0 }}</h3>
            <p>Eng yuqori</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon warning">
            <i class="fas fa-percentage"></i>
        </div>
        <div class="stat-content">
            <h3>{{ $stats['pass_rate'] }}%</h3>
            <p>O'tish darajasi</p>
        </div>
    </div>
</div>

<div class="grid grid-2">
    <!-- Ma'lumotlar -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-user"></i> Talaba ma'lumotlari
            </h3>
        </div>
        <div class="card-body">
            <table style="width: 100%;">
                <tr>
                    <td style="padding: 10px 0; color: var(--secondary); width: 40%;">ID raqam:</td>
                    <td style="padding: 10px 0; font-weight: 500;">{{ $student->student_id }}</td>
                </tr>
                <tr>
                    <td style="padding: 10px 0; color: var(--secondary);">Guruh:</td>
                    <td style="padding: 10px 0;">{{ $student->group ?? '-' }}</td>
                </tr>
                <tr>
                    <td style="padding: 10px 0; color: var(--secondary);">Fakultet:</td>
                    <td style="padding: 10px 0;">{{ $student->faculty ?? '-' }}</td>
                </tr>
                <tr>
                    <td style="padding: 10px 0; color: var(--secondary);">Kurs:</td>
                    <td style="padding: 10px 0;">{{ $student->course ? $student->course . '-kurs' : '-' }}</td>
                </tr>
                <tr>
                    <td style="padding: 10px 0; color: var(--secondary);">Email:</td>
                    <td style="padding: 10px 0;">{{ $student->email ?? '-' }}</td>
                </tr>
                <tr>
                    <td style="padding: 10px 0; color: var(--secondary);">Telefon:</td>
                    <td style="padding: 10px 0;">{{ $student->phone ?? '-' }}</td>
                </tr>
            </table>
        </div>
    </div>

    <!-- Baholar diagrammasi -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-chart-line"></i> Baholar dinamikasi
            </h3>
        </div>
        <div class="card-body">
            @if($student->grades->count() > 0)
                <canvas id="gradesChart" height="200"></canvas>
            @else
                <div class="empty-state">
                    <i class="fas fa-chart-area empty-state-icon" style="font-size: 48px;"></i>
                    <p>Hali baholar yo'q</p>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Imtihonlar tarixi -->
<div class="card mt-4">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-history"></i> Imtihonlar tarixi
        </h3>
    </div>
    <div class="card-body" style="padding: 0;">
        @if($student->grades->count() > 0)
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Sana</th>
                            <th>Imtihon</th>
                            <th>Fan</th>
                            <th>Ball</th>
                            <th>Foiz</th>
                            <th>Baho</th>
                            <th>Holat</th>
                            <th>Amallar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($student->grades->sortByDesc('created_at') as $grade)
                            <tr>
                                <td>{{ $grade->created_at->format('d.m.Y') }}</td>
                                <td>
                                    <a href="{{ route('teacher.exams.show', $grade->exam) }}" style="color: var(--primary);">
                                        {{ $grade->exam->name }}
                                    </a>
                                </td>
                                <td>{{ $grade->exam->subject }}</td>
                                <td><strong>{{ $grade->total_score }}</strong> / {{ $grade->exam->max_score }}</td>
                                <td>{{ $grade->percentage }}%</td>
                                <td>
                                    <span class="grade-badge grade-{{ $grade->letter_grade }}">
                                        {{ $grade->letter_grade }}
                                    </span>
                                </td>
                                <td>
                                    @if($grade->isPassing())
                                        <span class="badge badge-success">O'tdi</span>
                                    @else
                                        <span class="badge badge-danger">O'tmadi</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('teacher.grades.show', $grade) }}" class="btn btn-sm btn-outline">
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
                <i class="fas fa-inbox empty-state-icon"></i>
                <h3>Imtihonlar yo'q</h3>
                <p>Bu talaba hali imtihon topshirmagan</p>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
@if($student->grades->count() > 0)
<script>
const grades = @json($student->grades->sortBy('created_at')->values());
const ctx = document.getElementById('gradesChart').getContext('2d');

new Chart(ctx, {
    type: 'line',
    data: {
        labels: grades.map(g => g.exam?.name?.substring(0, 15) + '...'),
        datasets: [{
            label: 'Ball',
            data: grades.map(g => g.total_score),
            borderColor: '#2563eb',
            backgroundColor: 'rgba(37, 99, 235, 0.1)',
            fill: true,
            tension: 0.4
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
                max: 100
            }
        }
    }
});
</script>
@endif
@endpush
