@extends('layouts.app')

@section('title', 'Baholar')
@section('header', 'Barcha baholar')

@section('header-actions')
<a href="{{ route('teacher.grades.statistics') }}" class="btn btn-outline">
    <i class="fas fa-chart-pie"></i> Statistika
</a>
@endsection

@section('content')
<div class="card">
    <div class="card-body" style="padding: 0;">
        @if($grades->count() > 0)
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Sana</th>
                            <th>Talaba</th>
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
                        @foreach($grades as $grade)
                            <tr>
                                <td>{{ $grade->created_at->format('d.m.Y H:i') }}</td>
                                <td>
                                    <a href="{{ route('teacher.students.show', $grade->student) }}" style="color: var(--primary); text-decoration: none;">
                                        {{ $grade->student->full_name }}
                                    </a>
                                    <div style="font-size: 12px; color: var(--secondary);">
                                        {{ $grade->student->student_id }}
                                    </div>
                                </td>
                                <td>
                                    <a href="{{ route('teacher.exams.show', $grade->exam) }}" style="color: var(--primary); text-decoration: none;">
                                        {{ Str::limit($grade->exam->name, 25) }}
                                    </a>
                                </td>
                                <td>{{ $grade->exam->subject }}</td>
                                <td>
                                    <strong>{{ $grade->total_score }}</strong>
                                    <span style="color: var(--secondary);">/ {{ $grade->exam->max_score }}</span>
                                </td>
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
                                        <i class="fas fa-eye"></i> Ko'rish
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div style="padding: 20px;">
                {{ $grades->links() }}
            </div>
        @else
            <div class="empty-state">
                <i class="fas fa-star empty-state-icon"></i>
                <h3>Baholar yo'q</h3>
                <p>Talabalarning javoblarini baholang</p>
            </div>
        @endif
    </div>
</div>
@endsection
