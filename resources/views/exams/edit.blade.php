@extends('layouts.app')

@section('title', 'Imtihonni tahrirlash')
@section('header', 'Imtihonni tahrirlash')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('teacher.exams.update', $exam) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-2">
                <div class="form-group">
                    <label class="form-label" for="name">Imtihon nomi *</label>
                    <input type="text" name="name" id="name" class="form-control" 
                           value="{{ old('name', $exam->name) }}" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="subject">Fan *</label>
                    <select name="subject" id="subject" class="form-control" required>
                        <option value="Anatomiya" {{ $exam->subject == 'Anatomiya' ? 'selected' : '' }}>Anatomiya</option>
                        <option value="Fiziologiya" {{ $exam->subject == 'Fiziologiya' ? 'selected' : '' }}>Fiziologiya</option>
                        <option value="Biokimyo" {{ $exam->subject == 'Biokimyo' ? 'selected' : '' }}>Biokimyo</option>
                        <option value="Farmakologiya" {{ $exam->subject == 'Farmakologiya' ? 'selected' : '' }}>Farmakologiya</option>
                        <option value="Patologik anatomiya" {{ $exam->subject == 'Patologik anatomiya' ? 'selected' : '' }}>Patologik anatomiya</option>
                        <option value="Patologik fiziologiya" {{ $exam->subject == 'Patologik fiziologiya' ? 'selected' : '' }}>Patologik fiziologiya</option>
                        <option value="Mikrobiologiya" {{ $exam->subject == 'Mikrobiologiya' ? 'selected' : '' }}>Mikrobiologiya</option>
                        <option value="Gistologiya" {{ $exam->subject == 'Gistologiya' ? 'selected' : '' }}>Gistologiya</option>
                        <option value="Ichki kasalliklar" {{ $exam->subject == 'Ichki kasalliklar' ? 'selected' : '' }}>Ichki kasalliklar</option>
                        <option value="Jarrohlik" {{ $exam->subject == 'Jarrohlik' ? 'selected' : '' }}>Jarrohlik</option>
                        <option value="Akusherlik va ginekologiya" {{ $exam->subject == 'Akusherlik va ginekologiya' ? 'selected' : '' }}>Akusherlik va ginekologiya</option>
                        <option value="Pediatriya" {{ $exam->subject == 'Pediatriya' ? 'selected' : '' }}>Pediatriya</option>
                        <option value="Nevrologiya" {{ $exam->subject == 'Nevrologiya' ? 'selected' : '' }}>Nevrologiya</option>
                        <option value="Psixiatriya" {{ $exam->subject == 'Psixiatriya' ? 'selected' : '' }}>Psixiatriya</option>
                        <option value="Boshqa" {{ $exam->subject == 'Boshqa' ? 'selected' : '' }}>Boshqa</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="description">Tavsif</label>
                <textarea name="description" id="description" class="form-control" rows="3">{{ old('description', $exam->description) }}</textarea>
            </div>

            <div class="grid grid-2">
                <div class="form-group">
                    <label class="form-label" for="total_questions">Savollar soni *</label>
                    <input type="number" name="total_questions" id="total_questions" class="form-control" 
                           value="{{ old('total_questions', $exam->total_questions) }}" min="1" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="max_score">Maksimal ball *</label>
                    <input type="number" name="max_score" id="max_score" class="form-control" 
                           value="{{ old('max_score', $exam->max_score) }}" min="1" required>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="status">Holat *</label>
                <select name="status" id="status" class="form-control" required>
                    <option value="draft" {{ $exam->status == 'draft' ? 'selected' : '' }}>Qoralama</option>
                    <option value="active" {{ $exam->status == 'active' ? 'selected' : '' }}>Faol</option>
                    <option value="completed" {{ $exam->status == 'completed' ? 'selected' : '' }}>Tugallangan</option>
                </select>
            </div>

            <div class="flex justify-between mt-4">
                <a href="{{ route('teacher.exams.show', $exam) }}" class="btn btn-outline">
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
