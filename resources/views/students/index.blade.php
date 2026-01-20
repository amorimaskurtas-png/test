@extends('layouts.app')

@section('title', 'Talabalar')
@section('header', 'Talabalar')

@section('header-actions')
<div class="flex gap-2">
    <button class="btn btn-outline" onclick="document.getElementById('importModal').classList.add('show')">
        <i class="fas fa-file-import"></i> Import
    </button>
    <a href="{{ route('teacher.students.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Yangi talaba
    </a>
</div>
@endsection

@section('content')
<div class="card">
    <div class="card-body" style="padding: 0;">
        @if($students->count() > 0)
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>F.I.O</th>
                            <th>Guruh</th>
                            <th>Fakultet</th>
                            <th>Kurs</th>
                            <th>Imtihonlar</th>
                            <th>O'rtacha ball</th>
                            <th>Amallar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($students as $student)
                            <tr>
                                <td>{{ $student->student_id }}</td>
                                <td>
                                    <a href="{{ route('teacher.students.show', $student) }}" style="color: var(--primary); text-decoration: none; font-weight: 500;">
                                        {{ $student->full_name }}
                                    </a>
                                </td>
                                <td>{{ $student->group ?? '-' }}</td>
                                <td>{{ $student->faculty ?? '-' }}</td>
                                <td>{{ $student->course ?? '-' }}</td>
                                <td>
                                    <span class="badge badge-info">{{ $student->grades_count }}</span>
                                </td>
                                <td>
                                    @if($student->grades_avg_total_score)
                                        <strong>{{ number_format($student->grades_avg_total_score, 1) }}</strong>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    <div class="flex gap-2">
                                        <a href="{{ route('teacher.students.show', $student) }}" class="btn btn-sm btn-outline">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('teacher.students.edit', $student) }}" class="btn btn-sm btn-outline">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('teacher.students.destroy', $student) }}" method="POST" style="display: inline;"
                                              onsubmit="return confirm('O\'chirmoqchimisiz?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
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
                {{ $students->links() }}
            </div>
        @else
            <div class="empty-state">
                <i class="fas fa-user-graduate empty-state-icon"></i>
                <h3>Talabalar yo'q</h3>
                <p>Talabalarni qo'shing yoki CSV fayldan import qiling</p>
                <div class="flex gap-2 justify-center">
                    <button class="btn btn-outline" onclick="document.getElementById('importModal').classList.add('show')">
                        <i class="fas fa-file-import"></i> Import
                    </button>
                    <a href="{{ route('teacher.students.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Yangi talaba
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>

<!-- Import Modal -->
<div class="modal-backdrop" id="importModal">
    <div class="modal">
        <div class="modal-header">
            <h3 class="modal-title">Talabalarni import qilish</h3>
            <button class="modal-close" onclick="document.getElementById('importModal').classList.remove('show')">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form action="{{ route('teacher.students.import') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="modal-body">
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i>
                    <div>
                        <strong>CSV fayl formati:</strong><br>
                        student_id, full_name, group, faculty, course
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">CSV fayl</label>
                    <input type="file" name="file" class="form-control" accept=".csv,.txt" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="document.getElementById('importModal').classList.remove('show')">
                    Bekor qilish
                </button>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-upload"></i> Import
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
