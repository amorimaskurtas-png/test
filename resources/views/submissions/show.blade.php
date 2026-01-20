@extends('layouts.app')

@section('title', 'Javob tafsilotlari')
@section('header', 'Javob tafsilotlari')

@section('content')
<div class="grid grid-2">
    <!-- Talaba va status ma'lumotlari -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-user-graduate"></i> Talaba ma'lumotlari
            </h3>
        </div>
        <div class="card-body">
            <table style="width: 100%;">
                <tr>
                    <td style="padding: 8px 0; color: var(--secondary);">F.I.O:</td>
                    <td style="padding: 8px 0; font-weight: 500;">
                        <a href="{{ route('teacher.students.show', $submission->student) }}" style="color: var(--primary);">
                            {{ $submission->student->full_name }}
                        </a>
                    </td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: var(--secondary);">ID:</td>
                    <td style="padding: 8px 0;">{{ $submission->student->student_id }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: var(--secondary);">Guruh:</td>
                    <td style="padding: 8px 0;">{{ $submission->student->group ?? '-' }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: var(--secondary);">Imtihon:</td>
                    <td style="padding: 8px 0;">
                        <a href="{{ route('teacher.exams.show', $exam) }}" style="color: var(--primary);">
                            {{ $exam->name }}
                        </a>
                    </td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: var(--secondary);">Holat:</td>
                    <td style="padding: 8px 0;">
                        @if($submission->status === 'completed')
                            <span class="badge badge-success">Baholangan</span>
                        @elseif($submission->status === 'pending')
                            <span class="badge badge-warning">Kutilmoqda</span>
                        @elseif($submission->status === 'processing')
                            <span class="badge badge-info">Qayta ishlanmoqda</span>
                        @elseif($submission->status === 'grading')
                            <span class="badge badge-primary">AI baholayapti</span>
                        @else
                            <span class="badge badge-danger">Xatolik</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: var(--secondary);">Fayl:</td>
                    <td style="padding: 8px 0;">
                        <a href="{{ Storage::url($submission->file_path) }}" target="_blank" class="btn btn-sm btn-outline">
                            <i class="fas fa-download"></i> {{ strtoupper($submission->file_type) }} faylni yuklab olish
                        </a>
                    </td>
                </tr>
            </table>

            @if($submission->error_message)
                <div class="alert alert-danger mt-4">
                    <i class="fas fa-exclamation-triangle"></i>
                    {{ $submission->error_message }}
                </div>
            @endif
        </div>
    </div>

    <!-- Baho -->
    @if($submission->grade)
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-star"></i> Baho
                </h3>
                <a href="{{ route('teacher.grades.show', $submission->grade) }}" class="btn btn-sm btn-primary">
                    To'liq ko'rish
                </a>
            </div>
            <div class="card-body text-center">
                <div class="grade-badge grade-{{ $submission->grade->letter_grade }}" style="width: 80px; height: 80px; font-size: 32px; margin: 0 auto 16px;">
                    {{ $submission->grade->letter_grade }}
                </div>
                <h2 style="margin-bottom: 8px;">{{ $submission->grade->total_score }} / {{ $exam->max_score }}</h2>
                <p style="color: var(--secondary);">{{ $submission->grade->percentage }}%</p>
                
                <div class="progress mt-4" style="height: 12px;">
                    <div class="progress-bar {{ $submission->grade->isPassing() ? 'success' : 'danger' }}" 
                         style="width: {{ $submission->grade->percentage }}%"></div>
                </div>
                <p class="mt-2">
                    @if($submission->grade->isPassing())
                        <span class="badge badge-success">O'tdi</span>
                    @else
                        <span class="badge badge-danger">O'tmadi</span>
                    @endif
                </p>
            </div>
        </div>
    @else
        <div class="card">
            <div class="card-body text-center">
                <i class="fas fa-clock" style="font-size: 48px; color: var(--secondary); margin-bottom: 16px;"></i>
                <h3>Baholanmagan</h3>
                <p style="color: var(--secondary);">Bu javob hali baholanmagan</p>
                
                @if($submission->status === 'pending')
                    <form action="{{ route('teacher.exams.submissions.grade', [$exam, $submission]) }}" method="POST" class="mt-4">
                        @csrf
                        <button type="submit" class="btn btn-success btn-lg">
                            <i class="fas fa-play"></i> Hozir baholash
                        </button>
                    </form>
                @endif
            </div>
        </div>
    @endif
</div>

<!-- Ajratilgan javoblar -->
@if($submission->parsed_answers)
    <div class="card mt-4">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-list-ol"></i> Ajratilgan javoblar
            </h3>
        </div>
        <div class="card-body">
            @foreach($submission->parsed_answers as $answer)
                <div style="background: var(--light); padding: 16px; border-radius: 8px; margin-bottom: 12px;">
                    <div class="flex items-center justify-between mb-2">
                        <span class="badge badge-primary">Savol {{ $answer['question_number'] }}</span>
                        @if($submission->grade && isset($submission->grade->question_scores[$loop->index]))
                            @php $qs = $submission->grade->question_scores[$loop->index]; @endphp
                            <span class="badge {{ $qs['is_correct'] ? 'badge-success' : 'badge-danger' }}">
                                {{ $qs['earned_points'] ?? 0 }} / {{ $qs['max_points'] ?? 10 }} ball
                            </span>
                        @endif
                    </div>
                    <p style="margin: 0;">{{ $answer['answer_text'] }}</p>
                    
                    @if($submission->grade && isset($submission->grade->question_scores[$loop->index]['feedback']))
                        <div style="margin-top: 12px; padding-top: 12px; border-top: 1px solid var(--border);">
                            <small style="color: var(--secondary);">
                                <i class="fas fa-robot"></i> AI izohi: {{ $submission->grade->question_scores[$loop->index]['feedback'] }}
                            </small>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
@endif

<!-- Asl matn -->
@if($submission->extracted_text)
    <div class="card mt-4">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-file-alt"></i> Fayldan olingan matn
            </h3>
            <button class="btn btn-sm btn-outline" onclick="toggleText()">
                <i class="fas fa-eye"></i> Ko'rsatish/Yashirish
            </button>
        </div>
        <div class="card-body" id="extractedText" style="display: none;">
            <pre style="white-space: pre-wrap; font-family: inherit; margin: 0;">{{ $submission->extracted_text }}</pre>
        </div>
    </div>
@endif

<div class="flex justify-between mt-4">
    <a href="{{ route('teacher.exams.show', $exam) }}" class="btn btn-outline">
        <i class="fas fa-arrow-left"></i> Orqaga
    </a>
    
    <div class="flex gap-2">
        @if($submission->grade)
            <form action="{{ route('teacher.exams.submissions.regrade', [$exam, $submission]) }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-warning">
                    <i class="fas fa-redo"></i> Qayta baholash
                </button>
            </form>
        @endif
        <form action="{{ route('teacher.exams.submissions.destroy', [$exam, $submission]) }}" method="POST" 
              onsubmit="return confirm('Rostdan ham o\'chirmoqchimisiz?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">
                <i class="fas fa-trash"></i> O'chirish
            </button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function toggleText() {
    const el = document.getElementById('extractedText');
    el.style.display = el.style.display === 'none' ? 'block' : 'none';
}
</script>
@endpush
