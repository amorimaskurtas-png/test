@extends('layouts.app')

@section('title', 'Javoblar kaliti')
@section('header', 'Javoblar kaliti - ' . $exam->name)

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-key"></i> Har bir savol uchun to'g'ri javob va kalit so'zlarni kiriting
        </h3>
    </div>
    <div class="card-body">
        <form action="{{ route('teacher.exams.answer-key.save', $exam) }}" method="POST">
            @csrf

            <div id="answersContainer">
                @php
                    $answerKey = $exam->answer_key ?? [];
                @endphp
                
                @for($i = 0; $i < $exam->total_questions; $i++)
                    <div class="answer-item" style="background: var(--light); padding: 20px; border-radius: 8px; margin-bottom: 16px;">
                        <div class="flex items-center justify-between mb-4">
                            <h4 style="margin: 0;">
                                <span class="badge badge-primary" style="font-size: 14px;">Savol {{ $i + 1 }}</span>
                            </h4>
                            <div class="form-group mb-0" style="width: 100px;">
                                <input type="number" name="answers[{{ $i }}][points]" class="form-control" 
                                       value="{{ $answerKey[$i]['points'] ?? 10 }}" min="0" placeholder="Ball">
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">To'g'ri javob</label>
                            <textarea name="answers[{{ $i }}][correct_answer]" class="form-control" rows="3" 
                                      placeholder="To'g'ri javob matnini kiriting">{{ $answerKey[$i]['correct_answer'] ?? '' }}</textarea>
                        </div>
                        
                        <div class="form-group mb-0">
                            <label class="form-label">Kalit so'zlar <span style="color: var(--secondary);">(vergul bilan ajrating)</span></label>
                            <input type="text" name="answers[{{ $i }}][keywords]" class="form-control" 
                                   value="{{ isset($answerKey[$i]['keywords']) ? (is_array($answerKey[$i]['keywords']) ? implode(', ', $answerKey[$i]['keywords']) : $answerKey[$i]['keywords']) : '' }}"
                                   placeholder="miokard, infarkt, nekroz, tromboz">
                            <small style="color: var(--secondary);">AI javobda shu so'zlarni qidiradi</small>
                        </div>
                    </div>
                @endfor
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
