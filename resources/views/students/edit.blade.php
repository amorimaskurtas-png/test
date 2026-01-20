@extends('layouts.app')

@section('title', 'Talabani tahrirlash')
@section('header', 'Talabani tahrirlash')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('teacher.students.update', $student) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-2">
                <div class="form-group">
                    <label class="form-label" for="student_id">Talaba ID *</label>
                    <input type="text" name="student_id" id="student_id" class="form-control" 
                           value="{{ old('student_id', $student->student_id) }}" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="full_name">F.I.O *</label>
                    <input type="text" name="full_name" id="full_name" class="form-control" 
                           value="{{ old('full_name', $student->full_name) }}" required>
                </div>
            </div>

            <div class="grid grid-2">
                <div class="form-group">
                    <label class="form-label" for="group">Guruh</label>
                    <input type="text" name="group" id="group" class="form-control" 
                           value="{{ old('group', $student->group) }}">
                </div>

                <div class="form-group">
                    <label class="form-label" for="course">Kurs</label>
                    <select name="course" id="course" class="form-control">
                        <option value="">Tanlang...</option>
                        @for($i = 1; $i <= 6; $i++)
                            <option value="{{ $i }}" {{ old('course', $student->course) == $i ? 'selected' : '' }}>{{ $i }}-kurs</option>
                        @endfor
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="faculty">Fakultet</label>
                <select name="faculty" id="faculty" class="form-control">
                    <option value="">Tanlang...</option>
                    <option value="Davolash fakulteti" {{ old('faculty', $student->faculty) == 'Davolash fakulteti' ? 'selected' : '' }}>Davolash fakulteti</option>
                    <option value="Pediatriya fakulteti" {{ old('faculty', $student->faculty) == 'Pediatriya fakulteti' ? 'selected' : '' }}>Pediatriya fakulteti</option>
                    <option value="Stomatologiya fakulteti" {{ old('faculty', $student->faculty) == 'Stomatologiya fakulteti' ? 'selected' : '' }}>Stomatologiya fakulteti</option>
                    <option value="Farmatsevtika fakulteti" {{ old('faculty', $student->faculty) == 'Farmatsevtika fakulteti' ? 'selected' : '' }}>Farmatsevtika fakulteti</option>
                    <option value="Tibbiy-profilaktika fakulteti" {{ old('faculty', $student->faculty) == 'Tibbiy-profilaktika fakulteti' ? 'selected' : '' }}>Tibbiy-profilaktika fakulteti</option>
                    <option value="Oliy hamshiralik fakulteti" {{ old('faculty', $student->faculty) == 'Oliy hamshiralik fakulteti' ? 'selected' : '' }}>Oliy hamshiralik fakulteti</option>
                </select>
            </div>

            <div class="grid grid-2">
                <div class="form-group">
                    <label class="form-label" for="email">Email</label>
                    <input type="email" name="email" id="email" class="form-control" 
                           value="{{ old('email', $student->email) }}">
                </div>

                <div class="form-group">
                    <label class="form-label" for="phone">Telefon</label>
                    <input type="text" name="phone" id="phone" class="form-control" 
                           value="{{ old('phone', $student->phone) }}">
                </div>
            </div>

            <div class="flex justify-between mt-4">
                <a href="{{ route('teacher.students.show', $student) }}" class="btn btn-outline">
                    <i class="fas fa-arrow-left"></i> Orqaga
                </a>
                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="fas fa-save"></i> Saqlash
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
