@extends('layouts.app')

@section('title', 'Javoblar ro\'yxati')
@section('header', 'Javoblar - ' . $exam->name)

@section('header-actions')
<a href="{{ route('teacher.exams.submissions.create', $exam) }}" class="btn btn-primary">
    <i class="fas fa-upload"></i> Yangi javob yuklash
</a>
@endsection

@section('content')
<!-- Imtihon haqida -->
<div class="alert alert-info mb-4">
    <i class="fas fa-info-circle"></i>
    <strong>{{ $exam->name }}</strong> | 
    Fan: {{ $exam->subject }} | 
    Savollar: {{ $exam->total_questions }} | 
    Max ball: {{ $exam->max_score }}
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-file-alt"></i> Yuklangan javoblar ({{ $submissions->total() }})
        </h3>
        <div class="flex gap-2">
            @if($submissions->where('status', 'pending')->count() > 0)
                <form action="{{ route('teacher.exams.start-grading', $exam) }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn btn-success btn-sm">
                        <i class="fas fa-play"></i> Barchasini baholash
                    </button>
                </form>
            @endif
            <a href="{{ route('teacher.exams.show', $exam) }}" class="btn btn-outline btn-sm">
                <i class="fas fa-arrow-left"></i> Imtihonga qaytish
            </a>
        </div>
    </div>
    <div class="card-body" style="padding: 0;">
        @if($submissions->count() > 0)
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Talaba</th>
                            <th>ID</th>
                            <th>Guruh</th>
                            <th>Fayl</th>
                            <th>Holat</th>
                            <th>Ball</th>
                            <th>Baho</th>
                            <th>Yuklangan</th>
                            <th>Amallar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($submissions as $index => $submission)
                            <tr>
                                <td>{{ $submissions->firstItem() + $index }}</td>
                                <td>
                                    <a href="{{ route('teacher.students.show', $submission->student) }}" style="color: var(--primary); text-decoration: none; font-weight: 500;">
                                        {{ $submission->student->full_name }}
                                    </a>
                                </td>
                                <td>
                                    <code>{{ $submission->student->student_id }}</code>
                                </td>
                                <td>{{ $submission->student->group ?? '-' }}</td>
                                <td>
                                    <span class="badge badge-info">
                                        <i class="fas fa-file"></i> {{ strtoupper($submission->file_type) }}
                                    </span>
                                </td>
                                <td>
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
                                            <i class="fas fa-spinner fa-spin"></i> Ishlanmoqda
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
                                <td>
                                    @if($submission->grade)
                                        <strong>{{ $submission->grade->total_score }}</strong>
                                        <span style="color: var(--secondary);">/ {{ $exam->max_score }}</span>
                                    @else
                                        <span style="color: var(--secondary);">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($submission->grade)
                                        <span class="grade-badge grade-{{ $submission->grade->letter_grade }}">
                                            {{ $submission->grade->letter_grade }}
                                        </span>
                                    @else
                                        <span style="color: var(--secondary);">-</span>
                                    @endif
                                </td>
                                <td>
                                    <small>{{ $submission->created_at->format('d.m.Y H:i') }}</small>
                                </td>
                                <td>
                                    <div class="flex gap-2">
                                        @if($submission->grade)
                                            <a href="{{ route('teacher.grades.show', $submission->grade) }}" class="btn btn-sm btn-success" title="Natijani ko'rish">
                                                <i class="fas fa-star"></i>
                                            </a>
                                        @elseif($submission->status === 'pending')
                                            <form action="{{ route('teacher.exams.submissions.grade', [$exam, $submission]) }}" method="POST" style="display: inline;">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-primary" title="Baholash">
                                                    <i class="fas fa-play"></i>
                                                </button>
                                            </form>
                                        @endif
                                        
                                        <a href="{{ route('teacher.exams.submissions.show', [$exam, $submission]) }}" class="btn btn-sm btn-outline" title="Tafsilotlar">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        
                                        <form action="{{ route('teacher.exams.submissions.destroy', [$exam, $submission]) }}" method="POST" style="display: inline;" onsubmit="return confirm('O\'chirmoqchimisiz?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="O'chirish">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($submissions->hasPages())
                <div style="padding: 20px;">
                    {{ $submissions->links() }}
                </div>
            @endif
        @else
            <div class="empty-state">
                <i class="fas fa-file-upload empty-state-icon"></i>
                <h3>Javoblar yo'q</h3>
                <p>Bu imtihonga hali javob yuklanmagan</p>
                <a href="{{ route('teacher.exams.submissions.create', $exam) }}" class="btn btn-primary">
                    <i class="fas fa-upload"></i> Javob yuklash
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
