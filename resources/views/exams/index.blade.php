@extends('layouts.app')

@section('title', 'Imtihonlar')
@section('header', 'Imtihonlar')

@section('header-actions')
<a href="{{ route('teacher.exams.create') }}" class="btn btn-primary">
    <i class="fas fa-plus"></i> Yangi imtihon
</a>
@endsection

@section('content')
<div class="card">
    <div class="card-body" style="padding: 0;">
        @if($exams->count() > 0)
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Nomi</th>
                            <th>Fan</th>
                            <th>Savollar</th>
                            <th>Max ball</th>
                            <th>Javoblar</th>
                            <th>Baholangan</th>
                            <th>Holat</th>
                            <th>Yaratilgan</th>
                            <th>Amallar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($exams as $exam)
                            <tr>
                                <td>
                                    <a href="{{ route('teacher.exams.show', $exam) }}" style="color: var(--primary); text-decoration: none; font-weight: 500;">
                                        {{ $exam->name }}
                                    </a>
                                </td>
                                <td>{{ $exam->subject }}</td>
                                <td>{{ $exam->total_questions }}</td>
                                <td>{{ $exam->max_score }}</td>
                                <td>
                                    <span class="badge badge-info">{{ $exam->submissions_count }}</span>
                                </td>
                                <td>
                                    <span class="badge badge-success">{{ $exam->grades_count }}</span>
                                </td>
                                <td>
                                    @if($exam->status === 'active')
                                        <span class="badge badge-success">✓ Faol</span>
                                    @elseif($exam->status === 'completed')
                                        <span class="badge badge-secondary">✓ Tugallangan</span>
                                    @else
                                        <span class="badge badge-warning">✏ Qoralama</span>
                                    @endif

                                    @if($exam->status === 'draft')
                                        <form method="POST" action="{{ route('teacher.exams.update-status', $exam) }}" style="display: inline; margin-left: 5px;">
                                            @csrf
                                            <input type="hidden" name="status" value="active">
                                            <button type="submit" class="btn btn-xs" style="background: #10b981; color: white; padding: 4px 8px; font-size: 11px;" title="Faollashtirish">
                                                <i class="fas fa-play"></i>
                                            </button>
                                        </form>
                                    @elseif($exam->status === 'active')
                                        <form method="POST" action="{{ route('teacher.exams.update-status', $exam) }}" style="display: inline; margin-left: 5px;">
                                            @csrf
                                            <input type="hidden" name="status" value="draft">
                                            <button type="submit" class="btn btn-xs" style="background: #f59e0b; color: white; padding: 4px 8px; font-size: 11px;" title="To'xtatish">
                                                <i class="fas fa-pause"></i>
                                            </button>
                                        </form>
                                    @endif
                                </td>
                                <td>{{ $exam->created_at->format('d.m.Y') }}</td>
                                <td>
                                    <div class="flex gap-2">
                                        <a href="{{ route('teacher.exams.show', $exam) }}" class="btn btn-sm btn-outline" title="Ko'rish">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('teacher.exams.edit', $exam) }}" class="btn btn-sm btn-outline" title="Tahrirlash">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('teacher.exams.destroy', $exam) }}" method="POST" style="display: inline;" 
                                              onsubmit="return confirm('Rostdan ham o\'chirmoqchimisiz?')">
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

            <div style="padding: 20px;">
                {{ $exams->links() }}
            </div>
        @else
            <div class="empty-state">
                <i class="fas fa-file-alt empty-state-icon"></i>
                <h3>Imtihonlar yo'q</h3>
                <p>Birinchi imtihonni yarating va talabalarning javoblarini baholashni boshlang</p>
                <a href="{{ route('teacher.exams.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Yangi imtihon
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
