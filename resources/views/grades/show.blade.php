@extends('layouts.app')

@section('title', 'Baho tafsilotlari')
@section('header', 'Baho tafsilotlari')

@section('content')
<div class="grid grid-3">
    <!-- Baho kartasi -->
    <div class="card">
        <div class="card-body text-center">
            <div class="grade-badge grade-{{ $grade->letter_grade }}" style="width: 100px; height: 100px; font-size: 40px; margin: 0 auto 20px;">
                {{ $grade->letter_grade }}
            </div>
            <h2 style="font-size: 36px; margin-bottom: 8px;">{{ $grade->total_score }}</h2>
            <p style="color: var(--secondary); font-size: 18px;">{{ $grade->exam->max_score }} balldan</p>
            
            <div class="progress mt-4" style="height: 12px;">
                <div class="progress-bar {{ $grade->isPassing() ? 'success' : 'danger' }}" 
                     style="width: {{ $grade->percentage }}%"></div>
            </div>
            <p class="mt-2" style="font-size: 20px; font-weight: 600;">{{ $grade->percentage }}%</p>
            
            <div class="mt-4">
                @if($grade->isPassing())
                    <span class="badge badge-success" style="font-size: 14px; padding: 8px 16px;">
                        <i class="fas fa-check-circle"></i> O'tdi
                    </span>
                @else
                    <span class="badge badge-danger" style="font-size: 14px; padding: 8px 16px;">
                        <i class="fas fa-times-circle"></i> O'tmadi
                    </span>
                @endif
            </div>
        </div>
    </div>

    <!-- Talaba ma'lumotlari -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-user-graduate"></i> Talaba
            </h3>
        </div>
        <div class="card-body">
            <div style="text-align: center; margin-bottom: 16px;">
                <div style="width: 64px; height: 64px; background: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 12px; color: white; font-size: 24px; font-weight: 600;">
                    {{ substr($grade->student->full_name, 0, 1) }}
                </div>
                <h4>
                    <a href="{{ route('teacher.students.show', $grade->student) }}" style="color: var(--dark); text-decoration: none;">
                        {{ $grade->student->full_name }}
                    </a>
                </h4>
                <p style="color: var(--secondary);">ID: {{ $grade->student->student_id }}</p>
            </div>
            
            <table style="width: 100%;">
                <tr>
                    <td style="padding: 6px 0; color: var(--secondary);">Guruh:</td>
                    <td style="padding: 6px 0;">{{ $grade->student->group ?? '-' }}</td>
                </tr>
                <tr>
                    <td style="padding: 6px 0; color: var(--secondary);">Kurs:</td>
                    <td style="padding: 6px 0;">{{ $grade->student->course ?? '-' }}</td>
                </tr>
            </table>
        </div>
    </div>

    <!-- Imtihon ma'lumotlari -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-file-alt"></i> Imtihon
            </h3>
        </div>
        <div class="card-body">
            <h4>
                <a href="{{ route('teacher.exams.show', $grade->exam) }}" style="color: var(--dark); text-decoration: none;">
                    {{ $grade->exam->name }}
                </a>
            </h4>
            <p style="color: var(--secondary);">{{ $grade->exam->subject }}</p>
            
            <table style="width: 100%; margin-top: 16px;">
                <tr>
                    <td style="padding: 6px 0; color: var(--secondary);">Savollar:</td>
                    <td style="padding: 6px 0;">{{ $grade->exam->total_questions }}</td>
                </tr>
                <tr>
                    <td style="padding: 6px 0; color: var(--secondary);">Max ball:</td>
                    <td style="padding: 6px 0;">{{ $grade->exam->max_score }}</td>
                </tr>
                <tr>
                    <td style="padding: 6px 0; color: var(--secondary);">Baholash vaqti:</td>
                    <td style="padding: 6px 0;">{{ $grade->grading_time_ms ? ($grade->grading_time_ms / 1000) . ' sek' : '-' }}</td>
                </tr>
            </table>
        </div>
    </div>
</div>

<!-- AI Tahlili -->
<div class="grid grid-2 mt-4">
    <!-- Kuchli tomonlar -->
    <div class="card">
        <div class="card-header" style="background: rgba(16, 185, 129, 0.1);">
            <h3 class="card-title" style="color: var(--success);">
                <i class="fas fa-thumbs-up"></i> Kuchli tomonlar
            </h3>
        </div>
        <div class="card-body">
            @if($grade->strengths && count($grade->strengths) > 0)
                <ul style="list-style: none; padding: 0; margin: 0;">
                    @foreach($grade->strengths as $strength)
                        <li style="padding: 10px 0; border-bottom: 1px solid var(--border); display: flex; align-items: flex-start; gap: 10px;">
                            <i class="fas fa-check-circle" style="color: var(--success); margin-top: 3px;"></i>
                            {{ $strength }}
                        </li>
                    @endforeach
                </ul>
            @else
                <p style="color: var(--secondary); text-align: center;">Ma'lumot yo'q</p>
            @endif
        </div>
    </div>

    <!-- Zaif tomonlar -->
    <div class="card">
        <div class="card-header" style="background: rgba(239, 68, 68, 0.1);">
            <h3 class="card-title" style="color: var(--danger);">
                <i class="fas fa-exclamation-triangle"></i> Yaxshilash kerak
            </h3>
        </div>
        <div class="card-body">
            @if($grade->weaknesses && count($grade->weaknesses) > 0)
                <ul style="list-style: none; padding: 0; margin: 0;">
                    @foreach($grade->weaknesses as $weakness)
                        <li style="padding: 10px 0; border-bottom: 1px solid var(--border); display: flex; align-items: flex-start; gap: 10px;">
                            <i class="fas fa-arrow-right" style="color: var(--danger); margin-top: 3px;"></i>
                            {{ $weakness }}
                        </li>
                    @endforeach
                </ul>
            @else
                <p style="color: var(--secondary); text-align: center;">Ma'lumot yo'q</p>
            @endif
        </div>
    </div>
</div>

<!-- Umumiy izoh -->
@if($grade->overall_feedback)
<div class="card mt-4">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-robot"></i> AI ning umumiy izohi
        </h3>
    </div>
    <div class="card-body">
        <p style="line-height: 1.8;">{{ $grade->overall_feedback }}</p>
    </div>
</div>
@endif

<!-- Tavsiyalar -->
@if($grade->recommendations)
<div class="card mt-4">
    <div class="card-header" style="background: rgba(37, 99, 235, 0.1);">
        <h3 class="card-title" style="color: var(--primary);">
            <i class="fas fa-lightbulb"></i> Tavsiyalar
        </h3>
    </div>
    <div class="card-body">
        <p style="line-height: 1.8;">{{ $grade->recommendations }}</p>
    </div>
</div>
@endif

<!-- Har bir savol uchun baho -->
@if($grade->question_scores && count($grade->question_scores) > 0)
<div class="card mt-4">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-list-ol"></i> Savollar bo'yicha tahlil
        </h3>
    </div>
    <div class="card-body" style="padding: 0;">
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th style="width: 80px;">Savol</th>
                        <th style="width: 100px;">Ball</th>
                        <th style="width: 100px;">Holat</th>
                        <th>AI izohi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($grade->question_scores as $qs)
                        <tr>
                            <td>
                                <span class="badge badge-primary">{{ $qs['question_number'] ?? $loop->iteration }}</span>
                            </td>
                            <td>
                                <strong>{{ $qs['earned_points'] ?? 0 }}</strong> / {{ $qs['max_points'] ?? 10 }}
                            </td>
                            <td>
                                @if($qs['is_correct'] ?? false)
                                    <span class="badge badge-success">
                                        <i class="fas fa-check"></i> To'g'ri
                                    </span>
                                @else
                                    <span class="badge badge-danger">
                                        <i class="fas fa-times"></i> Noto'g'ri
                                    </span>
                                @endif
                            </td>
                            <td style="font-size: 14px; color: var(--secondary);">
                                {{ $qs['feedback'] ?? '-' }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

<div class="flex justify-between mt-4">
    <a href="{{ route('teacher.exams.show', $grade->exam) }}" class="btn btn-outline">
        <i class="fas fa-arrow-left"></i> Imtihonga qaytish
    </a>
    
    <div class="flex gap-2">
        <button class="btn btn-outline" onclick="window.print()">
            <i class="fas fa-print"></i> Chop etish
        </button>
    </div>
</div>
@endsection

@push('styles')
<style>
@media print {
    .sidebar, .header, .btn { display: none !important; }
    .main-content { margin: 0 !important; }
    .card { box-shadow: none !important; border: 1px solid #ddd !important; }
}
</style>
@endpush
