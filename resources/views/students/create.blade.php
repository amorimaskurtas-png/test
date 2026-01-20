@extends('layouts.app')

@section('title', 'Yangi talaba')
@section('header', 'Yangi talaba qo\'shish')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('teacher.students.store') }}" method="POST">
            @csrf

            <div class="grid grid-2">
                <div class="form-group">
                    <label class="form-label" for="student_id">Talaba ID *</label>
                    <input type="text" name="student_id" id="student_id" class="form-control" 
                           value="{{ old('student_id') }}" required placeholder="12345">
                </div>

                <div class="form-group">
                    <label class="form-label" for="full_name">F.I.O *</label>
                    <input type="text" name="full_name" id="full_name" class="form-control" 
                           value="{{ old('full_name') }}" required placeholder="Ismoilov Jasur Karimovich">
                </div>
            </div>

            <div class="grid grid-2">
                <div class="form-group">
                    <label class="form-label" for="group">Guruh</label>
                    <input type="text" name="group" id="group" class="form-control" 
                           value="{{ old('group') }}" placeholder="101-A">
                </div>

                <div class="form-group">
                    <label class="form-label" for="course">Kurs</label>
                    <select name="course" id="course" class="form-control">
                        <option value="">Tanlang...</option>
                        @for($i = 1; $i <= 6; $i++)
                            <option value="{{ $i }}" {{ old('course') == $i ? 'selected' : '' }}>{{ $i }}-kurs</option>
                        @endfor
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="faculty">Fakultet</label>
                <select name="faculty" id="faculty" class="form-control">
                    <option value="">Tanlang...</option>
                    <option value="Davolash fakulteti" {{ old('faculty') == 'Davolash fakulteti' ? 'selected' : '' }}>Davolash fakulteti</option>
                    <option value="Pediatriya fakulteti" {{ old('faculty') == 'Pediatriya fakulteti' ? 'selected' : '' }}>Pediatriya fakulteti</option>
                    <option value="Stomatologiya fakulteti" {{ old('faculty') == 'Stomatologiya fakulteti' ? 'selected' : '' }}>Stomatologiya fakulteti</option>
                    <option value="Farmatsevtika fakulteti" {{ old('faculty') == 'Farmatsevtika fakulteti' ? 'selected' : '' }}>Farmatsevtika fakulteti</option>
                    <option value="Tibbiy-profilaktika fakulteti" {{ old('faculty') == 'Tibbiy-profilaktika fakulteti' ? 'selected' : '' }}>Tibbiy-profilaktika fakulteti</option>
                    <option value="Oliy hamshiralik fakulteti" {{ old('faculty') == 'Oliy hamshiralik fakulteti' ? 'selected' : '' }}>Oliy hamshiralik fakulteti</option>
                </select>
            </div>

            <div class="grid grid-2">
                <div class="form-group">
                    <label class="form-label" for="email">Email</label>
                    <input type="email" name="email" id="email" class="form-control" 
                           value="{{ old('email') }}" placeholder="talaba@email.com">
                </div>

                <div class="form-group">
                    <label class="form-label" for="phone">Telefon</label>
                    <input type="text" name="phone" id="phone" class="form-control" 
                           value="{{ old('phone') }}" placeholder="+998 90 123 45 67">
                </div>
            </div>

            <div class="flex justify-between mt-4">
                <a href="{{ route('teacher.students.index') }}" class="btn btn-outline">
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
