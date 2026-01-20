@extends('layouts.app')

@section('title', 'Statistika')
@section('header', 'Umumiy statistika')

@section('content')
<!-- Filtr -->
<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('teacher.grades.statistics') }}" method="GET" class="flex items-center gap-4">
            <div class="form-group mb-0" style="flex: 1;">
                <select name="exam_id" class="form-control" onchange="this.form.submit()">
                    <option value="">Barcha imtihonlar</option>
                    @foreach($exams as $exam)
                        <option value="{{ $exam->id }}" {{ $examId == $exam->id ? 'selected' : '' }}>
                            {{ $exam->name }} ({{ $exam->subject }})
                        </option>
                    @endforeach
                </select>
            </div>
        </form>
    </div>
</div>

<!-- Stats -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon primary">
            <i class="fas fa-users"></i>
        </div>
        <div class="stat-content">
            <h3>{{ $stats['total'] }}</h3>
            <p>Jami baholar</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon success">
            <i class="fas fa-chart-line"></i>
        </div>
        <div class="stat-content">
            <h3>{{ $stats['average'] }}</h3>
            <p>O'rtacha ball</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon info">
            <i class="fas fa-trophy"></i>
        </div>
        <div class="stat-content">
            <h3>{{ $stats['highest'] ?? 0 }}</h3>
            <p>Eng yuqori ball</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon warning">
            <i class="fas fa-arrow-down"></i>
        </div>
        <div class="stat-content">
            <h3>{{ $stats['lowest'] ?? 0 }}</h3>
            <p>Eng past ball</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon success">
            <i class="fas fa-percentage"></i>
        </div>
        <div class="stat-content">
            <h3>{{ $stats['pass_rate'] }}%</h3>
            <p>O'tish darajasi</p>
        </div>
    </div>
</div>

<div class="grid grid-2 mt-4">
    <!-- Baholar taqsimoti -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-chart-pie"></i> Baholar taqsimoti
            </h3>
        </div>
        <div class="card-body">
            <canvas id="distributionChart" height="300"></canvas>
        </div>
    </div>

    <!-- Jadval -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-table"></i> Baho bo'yicha
            </h3>
        </div>
        <div class="card-body" style="padding: 0;">
            <table class="table">
                <thead>
                    <tr>
                        <th>Baho</th>
                        <th>Foiz oralig'i</th>
                        <th>Talabalar soni</th>
                        <th>Ulushi</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $total = array_sum($stats['distribution']);
                    @endphp
                    <tr>
                        <td><span class="grade-badge grade-A">A</span></td>
                        <td>90-100%</td>
                        <td>{{ $stats['distribution']['A'] }}</td>
                        <td>{{ $total > 0 ? round(($stats['distribution']['A'] / $total) * 100, 1) : 0 }}%</td>
                    </tr>
                    <tr>
                        <td><span class="grade-badge grade-B">B</span></td>
                        <td>80-89%</td>
                        <td>{{ $stats['distribution']['B'] }}</td>
                        <td>{{ $total > 0 ? round(($stats['distribution']['B'] / $total) * 100, 1) : 0 }}%</td>
                    </tr>
                    <tr>
                        <td><span class="grade-badge grade-C">C</span></td>
                        <td>70-79%</td>
                        <td>{{ $stats['distribution']['C'] }}</td>
                        <td>{{ $total > 0 ? round(($stats['distribution']['C'] / $total) * 100, 1) : 0 }}%</td>
                    </tr>
                    <tr>
                        <td><span class="grade-badge grade-D">D</span></td>
                        <td>60-69%</td>
                        <td>{{ $stats['distribution']['D'] }}</td>
                        <td>{{ $total > 0 ? round(($stats['distribution']['D'] / $total) * 100, 1) : 0 }}%</td>
                    </tr>
                    <tr>
                        <td><span class="grade-badge grade-F">F</span></td>
                        <td>0-59%</td>
                        <td>{{ $stats['distribution']['F'] }}</td>
                        <td>{{ $total > 0 ? round(($stats['distribution']['F'] / $total) * 100, 1) : 0 }}%</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const distribution = @json($stats['distribution']);

new Chart(document.getElementById('distributionChart'), {
    type: 'doughnut',
    data: {
        labels: ['A (90-100%)', 'B (80-89%)', 'C (70-79%)', 'D (60-69%)', 'F (0-59%)'],
        datasets: [{
            data: [distribution.A, distribution.B, distribution.C, distribution.D, distribution.F],
            backgroundColor: ['#10b981', '#06b6d4', '#f59e0b', '#64748b', '#ef4444'],
            borderWidth: 0
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});
</script>
@endpush
