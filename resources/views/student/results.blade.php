@extends('layouts.app')

@section('title', __('messages.my_results'))

@section('content')
<div class="container" style="max-width: 1200px; margin: 0 auto; padding: 30px;">
    <div style="background: white; border-radius: 16px; padding: 30px; box-shadow: 0 4px 20px rgba(0,0,0,0.08);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 15px;">
            <a href="{{ route('student.dashboard') }}" style="color: #667eea; text-decoration: none; display: inline-flex; align-items: center; font-weight: 500; transition: color 0.2s;">
                <svg style="width: 20px; height: 20px; margin-right: 5px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                {{ __('messages.dashboard') }}
            </a>

            <a href="{{ route('student.upload.form', $submission->exam->id) }}"
               style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white; padding: 10px 24px; border-radius: 10px; text-decoration: none; font-weight: 700; display: inline-flex; align-items: center; gap: 8px; transition: transform 0.2s; box-shadow: 0 4px 15px rgba(245, 158, 11, 0.3);">
                <svg style="width: 18px; height: 18px;" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.666A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z" clip-rule="evenodd"/>
                </svg>
                {{ __('messages.resubmit_exam') }}
            </a>
        </div>

        <div style="padding-bottom: 20px; border-bottom: 2px solid #e2e8f0;">
            <h1 style="font-size: 32px; font-weight: 700; color: #1e293b; margin-bottom: 8px;">{{ $submission->exam->name }}</h1>
            <div style="display: flex; gap: 20px; flex-wrap: wrap;">
                <p style="color: #64748b; font-size: 14px; margin: 0;">
                    <strong>{{ __('messages.subject') }}:</strong> {{ $submission->exam->subject }}
                </p>
                <p style="color: #64748b; font-size: 14px; margin: 0;">
                    <strong>{{ __('messages.uploaded') }}:</strong> {{ $submission->created_at->format('d.m.Y H:i') }}
                </p>
            </div>
        </div>

        @if($submission->status === 'processing' || $submission->status === 'grading')
            <div style="background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%); border-radius: 12px; padding: 30px; margin-top: 30px; text-align: center;">
                <div style="font-size: 48px; margin-bottom: 15px;">⏳</div>
                <h3 style="font-size: 22px; margin-bottom: 10px; color: #92400e;">{{ __('messages.checking') }}...</h3>
                <p style="color: #78350f; margin-bottom: 20px;">{{ __('messages.please_wait') }}</p>
                <button onclick="location.reload()"
                        style="background: #f59e0b; color: white; padding: 12px 32px; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 16px; transition: transform 0.2s;">
                    🔄 {{ __('messages.refresh_page') }}
                </button>
            </div>
        @elseif($submission->status === 'failed')
            <div style="background: #fee2e2; border-left: 4px solid #dc2626; border-radius: 12px; padding: 30px; margin-top: 30px;">
                <h3 style="font-size: 20px; margin-bottom: 10px; color: #dc2626;">❌ {{ __('messages.error') }}</h3>
                <p style="color: #7f1d1d;">{{ $submission->error_message }}</p>
            </div>
        @elseif($submission->grade)
            <!-- Ball Kartasi -->
            <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 16px; padding: 40px; margin: 30px 0; text-align: center; box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);">
                <div style="display: inline-block; background: rgba(255,255,255,0.2); padding: 15px 30px; border-radius: 12px; margin-bottom: 20px;">
                    <p style="font-size: 16px; margin: 0; opacity: 0.9;">{{ __('messages.exam_results') }}</p>
                </div>
                <div style="font-size: 72px; font-weight: 800; margin: 20px 0; text-shadow: 0 4px 10px rgba(0,0,0,0.2);">
                    {{ number_format($submission->grade->total_score, 1) }}<span style="font-size: 48px;">%</span>
                </div>
                <div style="display: inline-flex; gap: 30px; background: rgba(255,255,255,0.15); padding: 15px 30px; border-radius: 12px;">
                    <div>
                        <p style="font-size: 14px; margin: 0; opacity: 0.9;">{{ __('messages.correct_answers') }}</p>
                        <p style="font-size: 24px; font-weight: 700; margin: 5px 0 0 0;">{{ $submission->grade->correct_answers }} / {{ $submission->grade->total_questions }}</p>
                    </div>
                    <div style="border-left: 1px solid rgba(255,255,255,0.3);"></div>
                    <div>
                        <p style="font-size: 14px; margin: 0; opacity: 0.9;">{{ __('messages.letter_grade') }}</p>
                        <p style="font-size: 24px; font-weight: 700; margin: 5px 0 0 0;">{{ $submission->grade->letter_grade }}</p>
                    </div>
                </div>
            </div>

            <!-- Har bir savol bo'yicha natijalar -->
            <h3 style="font-size: 24px; font-weight: 700; color: #1e293b; margin: 40px 0 20px 0;">📝 {{ __('messages.question_breakdown') }}</h3>

            @if($submission->grade->detailed_scores)
                @php
                    // Extracted text'dan savollarni ajratib olish
                    $extractedText = $submission->extracted_text ?? '';
                    preg_match_all('/(\d+)-savol[:\s]+(.*?)(?=\d+-savol|\Z)/s', $extractedText, $matches, PREG_SET_ORDER);
                    $fullAnswers = [];
                    foreach ($matches as $match) {
                        $qNum = (int)$match[1];
                        $fullAnswers[$qNum] = trim($match[2]);
                    }
                @endphp

                @foreach($submission->grade->detailed_scores as $index => $detail)
                    @php
                        $questionNum = $detail['question_number'] ?? ($index + 1);
                        $isCorrect = $detail['is_correct'] ?? false;
                        // To'liq javobni olish
                        $studentAnswer = $fullAnswers[$questionNum] ?? null;

                        // Agar to'liq javob topilmasa, parsed_answers'dan olish
                        if (!$studentAnswer && $submission->parsed_answers && isset($submission->parsed_answers[$questionNum - 1])) {
                            $studentAnswer = $submission->parsed_answers[$questionNum - 1]['answer_text'] ?? null;
                        }
                    @endphp

                    <div style="background: {{ $isCorrect ? '#f0fdf4' : '#fef2f2' }}; border-left: 4px solid {{ $isCorrect ? '#10b981' : '#ef4444' }}; border-radius: 12px; padding: 24px; margin-bottom: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
                        <!-- Savol sarlavhasi -->
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; padding-bottom: 15px; border-bottom: 2px solid {{ $isCorrect ? '#d1fae5' : '#fee2e2' }};">
                            <h4 style="font-size: 18px; font-weight: 700; color: #1e293b; margin: 0;">
                                📌 {{ __('messages.question_number') }} {{ $questionNum }}
                            </h4>
                            <div style="display: flex; align-items: center; gap: 15px;">
                                @if(isset($detail['earned_points']))
                                    <span style="background: white; padding: 8px 16px; border-radius: 8px; font-weight: 700; font-size: 16px; color: {{ $isCorrect ? '#10b981' : '#ef4444' }};">
                                        {{ $detail['earned_points'] }} / {{ $detail['max_points'] ?? 10 }} {{ __('messages.score') }}
                                    </span>
                                @endif
                                <span style="background: {{ $isCorrect ? '#10b981' : '#ef4444' }}; color: white; padding: 8px 20px; border-radius: 20px; font-weight: 700; font-size: 14px; display: inline-flex; align-items: center; gap: 5px;">
                                    {{ $isCorrect ? '✓ ' . __('messages.correct') : '✗ ' . __('messages.incorrect') }}
                                </span>
                            </div>
                        </div>

                        <!-- Student javobi -->
                        @if($studentAnswer)
                            <div style="background: white; padding: 20px; border-radius: 10px; margin-bottom: 15px;">
                                <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 12px;">
                                    <svg style="width: 20px; height: 20px; color: #667eea;" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"/>
                                    </svg>
                                    <strong style="color: #1e293b; font-size: 15px;">{{ __('messages.your_answer') }}:</strong>
                                </div>
                                <p style="color: #334155; line-height: 1.8; margin: 0; white-space: pre-wrap; font-size: 15px;">{{ $studentAnswer }}</p>
                            </div>
                        @endif

                        <!-- AI izohi -->
                        @if(isset($detail['feedback']))
                            <div style="background: white; padding: 20px; border-radius: 10px; border-left: 3px solid #3b82f6;">
                                <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 12px;">
                                    <svg style="width: 20px; height: 20px; color: #3b82f6;" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                    </svg>
                                    <strong style="color: #1e293b; font-size: 15px;">{{ __('messages.explanation') }}:</strong>
                                </div>
                                <p style="color: #475569; line-height: 1.8; margin: 0; font-size: 15px;">{{ $detail['feedback'] }}</p>
                            </div>
                        @endif
                    </div>
                @endforeach
            @endif

            <!-- Umumiy fikr va tavsiyalar -->
            <div style="margin-top: 40px;">
                @if($submission->grade->overall_feedback)
                    <div style="background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%); border-left: 4px solid #3b82f6; padding: 24px; margin-bottom: 20px; border-radius: 12px;">
                        <h3 style="font-size: 18px; margin-bottom: 12px; color: #1e40af; display: flex; align-items: center; gap: 8px;">
                            <svg style="width: 24px; height: 24px;" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M2 5a2 2 0 012-2h7a2 2 0 012 2v4a2 2 0 01-2 2H9l-3 3v-3H4a2 2 0 01-2-2V5z"/>
                                <path d="M15 7v2a4 4 0 01-4 4H9.828l-1.766 1.767c.28.149.599.233.938.233h2l3 3v-3h2a2 2 0 002-2V9a2 2 0 00-2-2h-1z"/>
                            </svg>
                            {{ __('messages.detailed_results') }}
                        </h3>
                        <p style="color: #1e3a8a; line-height: 1.8; margin: 0; font-size: 15px;">{{ $submission->grade->overall_feedback }}</p>
                    </div>
                @endif

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">
                    @if($submission->grade->strengths && count($submission->grade->strengths) > 0)
                        <div style="background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%); border-left: 4px solid #10b981; padding: 24px; border-radius: 12px;">
                            <h3 style="font-size: 18px; margin-bottom: 15px; color: #065f46; display: flex; align-items: center; gap: 8px;">
                                <span style="font-size: 24px;">✓</span>
                                {{ __('messages.correct_answers') }}
                            </h3>
                            <ul style="margin: 0; padding-left: 20px; list-style: none;">
                                @foreach($submission->grade->strengths as $strength)
                                    <li style="color: #047857; margin-bottom: 8px; position: relative; padding-left: 8px; line-height: 1.6;">
                                        <span style="position: absolute; left: -12px; color: #10b981;">•</span>
                                        {{ $strength }}
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if($submission->grade->weaknesses && count($submission->grade->weaknesses) > 0)
                        <div style="background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%); border-left: 4px solid #ef4444; padding: 24px; border-radius: 12px;">
                            <h3 style="font-size: 18px; margin-bottom: 15px; color: #7f1d1d; display: flex; align-items: center; gap: 8px;">
                                <span style="font-size: 24px;">!</span>
                                {{ __('messages.error') }}
                            </h3>
                            <ul style="margin: 0; padding-left: 20px; list-style: none;">
                                @foreach($submission->grade->weaknesses as $weakness)
                                    <li style="color: #991b1b; margin-bottom: 8px; position: relative; padding-left: 8px; line-height: 1.6;">
                                        <span style="position: absolute; left: -12px; color: #ef4444;">•</span>
                                        {{ $weakness }}
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>

                @if($submission->grade->recommendations)
                    <div style="background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%); border-left: 4px solid #f59e0b; padding: 24px; margin-top: 20px; border-radius: 12px;">
                        <h3 style="font-size: 18px; margin-bottom: 12px; color: #92400e; display: flex; align-items: center; gap: 8px;">
                            <span style="font-size: 24px;">💡</span>
                            {{ __('messages.description') }}
                        </h3>
                        <p style="color: #78350f; line-height: 1.8; margin: 0; font-size: 15px;">{{ $submission->grade->recommendations }}</p>
                    </div>
                @endif
            </div>
        @else
            <div style="background: #fef3c7; border-left: 4px solid #f59e0b; padding: 24px; border-radius: 12px; margin-top: 30px; text-align: center;">
                <p style="color: #92400e; font-size: 16px; margin: 0;">⏱️ {{ __('messages.please_wait') }}</p>
            </div>
        @endif
    </div>
</div>
@endsection
