@extends('layouts.app')

@section('title', 'Yangi imtihon')
@section('header', 'Yangi imtihon yaratish')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('teacher.exams.store') }}" method="POST">
            @csrf

            <div class="grid grid-2">
                <div class="form-group">
                    <label class="form-label" for="name">Imtihon nomi *</label>
                    <input type="text" name="name" id="name" class="form-control" 
                           value="{{ old('name') }}" required placeholder="Masalan: Anatomiya yakuniy imtihon">
                </div>

                <div class="form-group">
                    <label class="form-label" for="subject">Fan *</label>
                    <select name="subject" id="subject" class="form-control" required>
                        <option value="">Tanlang...</option>
                        <option value="Anatomiya" {{ old('subject') == 'Anatomiya' ? 'selected' : '' }}>Anatomiya</option>
                        <option value="Fiziologiya" {{ old('subject') == 'Fiziologiya' ? 'selected' : '' }}>Fiziologiya</option>
                        <option value="Biokimyo" {{ old('subject') == 'Biokimyo' ? 'selected' : '' }}>Biokimyo</option>
                        <option value="Farmakologiya" {{ old('subject') == 'Farmakologiya' ? 'selected' : '' }}>Farmakologiya</option>
                        <option value="Patologik anatomiya" {{ old('subject') == 'Patologik anatomiya' ? 'selected' : '' }}>Patologik anatomiya</option>
                        <option value="Patologik fiziologiya" {{ old('subject') == 'Patologik fiziologiya' ? 'selected' : '' }}>Patologik fiziologiya</option>
                        <option value="Mikrobiologiya" {{ old('subject') == 'Mikrobiologiya' ? 'selected' : '' }}>Mikrobiologiya</option>
                        <option value="Gistologiya" {{ old('subject') == 'Gistologiya' ? 'selected' : '' }}>Gistologiya</option>
                        <option value="Ichki kasalliklar" {{ old('subject') == 'Ichki kasalliklar' ? 'selected' : '' }}>Ichki kasalliklar</option>
                        <option value="Jarrohlik" {{ old('subject') == 'Jarrohlik' ? 'selected' : '' }}>Jarrohlik</option>
                        <option value="Akusherlik va ginekologiya" {{ old('subject') == 'Akusherlik va ginekologiya' ? 'selected' : '' }}>Akusherlik va ginekologiya</option>
                        <option value="Pediatriya" {{ old('subject') == 'Pediatriya' ? 'selected' : '' }}>Pediatriya</option>
                        <option value="Nevrologiya" {{ old('subject') == 'Nevrologiya' ? 'selected' : '' }}>Nevrologiya</option>
                        <option value="Psixiatriya" {{ old('subject') == 'Psixiatriya' ? 'selected' : '' }}>Psixiatriya</option>
                        <option value="Boshqa" {{ old('subject') == 'Boshqa' ? 'selected' : '' }}>Boshqa</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="description">Tavsif</label>
                <textarea name="description" id="description" class="form-control" rows="3"
                          placeholder="Imtihon haqida qo'shimcha ma'lumot">{{ old('description') }}</textarea>
            </div>

            <div class="grid grid-2">
                <div class="form-group">
                    <label class="form-label" for="total_questions">Savollar soni *</label>
                    <input type="number" name="total_questions" id="total_questions" class="form-control" 
                           value="{{ old('total_questions', 10) }}" min="1" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="max_score">Maksimal ball *</label>
                    <input type="number" name="max_score" id="max_score" class="form-control" 
                           value="{{ old('max_score', 100) }}" min="1" required>
                </div>
            </div>

            <!-- Javoblar kaliti -->
            <div class="card mt-4" style="background: var(--light);">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-key"></i> Javoblar kaliti (ixtiyoriy)
                    </h3>
                    <button type="button" class="btn btn-sm btn-outline" onclick="addAnswerKey()">
                        <i class="fas fa-plus"></i> Qo'shish
                    </button>
                </div>
                <div class="card-body">
                    <p class="text-secondary mb-4">Har bir savol uchun to'g'ri javob va kalit so'zlarni kiriting. Bu AI'ga aniqroq baholash imkonini beradi.</p>
                    
                    <div id="answerKeyContainer">
                        <!-- Dinamik qo'shiladi -->
                    </div>
                </div>
            </div>

            <div class="flex justify-between mt-4">
                <a href="{{ route('teacher.exams.index') }}" class="btn btn-outline">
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

@push('scripts')
<script>
let answerCount = 0;

function addAnswerKey() {
    answerCount++;
    const container = document.getElementById('answerKeyContainer');
    
    const html = `
        <div class="answer-key-item" id="answer-${answerCount}" style="background: white; padding: 16px; border-radius: 8px; margin-bottom: 12px;">
            <div class="flex items-center justify-between mb-2">
                <strong>Savol ${answerCount}</strong>
                <button type="button" class="btn btn-sm btn-danger" onclick="removeAnswerKey(${answerCount})">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="grid grid-2 gap-4">
                <div class="form-group mb-0">
                    <label class="form-label">To'g'ri javob</label>
                    <textarea name="answer_key[${answerCount-1}][correct_answer]" class="form-control" rows="2" 
                              placeholder="To'g'ri javob matni"></textarea>
                </div>
                <div class="form-group mb-0">
                    <label class="form-label">Kalit so'zlar (vergul bilan)</label>
                    <input type="text" name="answer_key[${answerCount-1}][keywords]" class="form-control" 
                           placeholder="kalit1, kalit2, kalit3">
                    <input type="hidden" name="answer_key[${answerCount-1}][points]" value="10">
                </div>
            </div>
        </div>
    `;
    
    container.insertAdjacentHTML('beforeend', html);
}

function removeAnswerKey(id) {
    document.getElementById('answer-' + id).remove();
}

// Savollar soniga qarab avtomatik qo'shish
document.getElementById('total_questions').addEventListener('change', function() {
    const count = parseInt(this.value) || 0;
    const container = document.getElementById('answerKeyContainer');
    
    if (container.children.length === 0 && count > 0) {
        if (confirm(`${count} ta savol uchun javoblar kalitini yaratmoqchimisiz?`)) {
            for (let i = 0; i < count; i++) {
                addAnswerKey();
            }
        }
    }
});
</script>
@endpush
