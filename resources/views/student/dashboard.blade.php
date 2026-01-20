@extends('layouts.app')

@section('title', __('messages.student_panel'))

@section('content')
<div class="container" style="max-width: 1400px; margin: 0 auto; padding: 30px;">
    <!-- Header Card -->
    <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 20px; padding: 40px; margin-bottom: 30px; box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3); color: white;">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px;">
            <div>
                <h1 style="font-size: 36px; font-weight: 800; margin-bottom: 10px; text-shadow: 0 2px 10px rgba(0,0,0,0.2);">
                    {{ __('messages.welcome') }}, {{ Auth::user()->name }}! 👋
                </h1>
                <div style="display: flex; gap: 20px; flex-wrap: wrap; margin-top: 15px;">
                    <p style="background: rgba(255,255,255,0.2); padding: 8px 16px; border-radius: 8px; margin: 0; font-size: 14px;">
                        <strong>Student ID:</strong> {{ Auth::user()->student->student_id }}
                    </p>
                    @if(Auth::user()->student->group)
                        <p style="background: rgba(255,255,255,0.2); padding: 8px 16px; border-radius: 8px; margin: 0; font-size: 14px;">
                            <strong>{{ __('messages.group') }}:</strong> {{ Auth::user()->student->group }}
                        </p>
                    @endif
                </div>
            </div>
            <div style="display: flex; gap: 15px; flex-wrap: wrap;">
                <a href="{{ route('student.all-results') }}"
                   style="background: white; color: #667eea; padding: 14px 28px; border-radius: 10px; text-decoration: none; font-weight: 700; display: inline-flex; align-items: center; gap: 8px; transition: transform 0.2s; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                    <svg style="width: 20px; height: 20px;" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/>
                        <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"/>
                    </svg>
                    {{ __('messages.all_results') }}
                </a>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div style="background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%); border-left: 4px solid #10b981; color: #065f46; padding: 20px; border-radius: 12px; margin-bottom: 25px; display: flex; align-items: center; gap: 12px; box-shadow: 0 4px 15px rgba(16, 185, 129, 0.2);">
            <svg style="width: 24px; height: 24px; flex-shrink: 0;" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
            </svg>
            <span style="font-weight: 600;">{{ session('success') }}</span>
        </div>
    @endif

    <!-- Statistics Cards -->
    @php
        $totalSubmissions = $allSubmissions->count();
        $completedSubmissions = $allSubmissions->where('status', 'completed')->count();
        $averageScore = $allSubmissions->where('status', 'completed')->where('grade')->avg('grade.total_score') ?? 0;
        $submittedExamIds = $allSubmissions->pluck('exam_id')->toArray();
        $totalExams = \App\Models\Exam::where('status', 'active')->count();
    @endphp

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 40px;">
        <div style="background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%); border-radius: 16px; padding: 24px; box-shadow: 0 4px 15px rgba(0,0,0,0.08);">
            <div style="display: flex; justify-content: space-between; align-items: start;">
                <div>
                    <p style="color: #3b82f6; font-size: 14px; font-weight: 600; margin: 0 0 8px 0; text-transform: uppercase;">{{ __('messages.total_exams') }}</p>
                    <h3 style="font-size: 36px; font-weight: 800; color: #1e40af; margin: 0;">{{ $totalExams }}</h3>
                </div>
                <div style="background: white; padding: 12px; border-radius: 12px;">
                    <svg style="width: 28px; height: 28px; color: #3b82f6;" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0014.5 4c-1.255 0-2.443.29-3.5.804V12a1 1 0 11-2 0V4.804z"/>
                    </svg>
                </div>
            </div>
        </div>

        <div style="background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%); border-radius: 16px; padding: 24px; box-shadow: 0 4px 15px rgba(0,0,0,0.08);">
            <div style="display: flex; justify-content: space-between; align-items: start;">
                <div>
                    <p style="color: #10b981; font-size: 14px; font-weight: 600; margin: 0 0 8px 0; text-transform: uppercase;">{{ __('messages.submitted') }}</p>
                    <h3 style="font-size: 36px; font-weight: 800; color: #065f46; margin: 0;">{{ $totalSubmissions }}</h3>
                </div>
                <div style="background: white; padding: 12px; border-radius: 12px;">
                    <svg style="width: 28px; height: 28px; color: #10b981;" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                </div>
            </div>
        </div>

        <div style="background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%); border-radius: 16px; padding: 24px; box-shadow: 0 4px 15px rgba(0,0,0,0.08);">
            <div style="display: flex; justify-content: space-between; align-items: start;">
                <div>
                    <p style="color: #f59e0b; font-size: 14px; font-weight: 600; margin: 0 0 8px 0; text-transform: uppercase;">{{ __('messages.completed') }}</p>
                    <h3 style="font-size: 36px; font-weight: 800; color: #92400e; margin: 0;">{{ $completedSubmissions }}</h3>
                </div>
                <div style="background: white; padding: 12px; border-radius: 12px;">
                    <svg style="width: 28px; height: 28px; color: #f59e0b;" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/>
                        <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm9.707 5.707a1 1 0 00-1.414-1.414L9 12.586l-1.293-1.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                </div>
            </div>
        </div>

        <div style="background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 100%); border-radius: 16px; padding: 24px; box-shadow: 0 4px 15px rgba(0,0,0,0.08);">
            <div style="display: flex; justify-content: space-between; align-items: start;">
                <div>
                    <p style="color: #6366f1; font-size: 14px; font-weight: 600; margin: 0 0 8px 0; text-transform: uppercase;">{{ __('messages.avg_score') }}</p>
                    <h3 style="font-size: 36px; font-weight: 800; color: #3730a3; margin: 0;">{{ number_format($averageScore, 1) }}%</h3>
                </div>
                <div style="background: white; padding: 12px; border-radius: 12px;">
                    <svg style="width: 28px; height: 28px; color: #6366f1;" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M2 11a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 01-1 1H3a1 1 0 01-1-1v-5zM8 7a1 1 0 011-1h2a1 1 0 011 1v9a1 1 0 01-1 1H9a1 1 0 01-1-1V7zM14 4a1 1 0 011-1h2a1 1 0 011 1v12a1 1 0 01-1 1h-2a1 1 0 01-1-1V4z"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Mavjud Imtihonlar -->
    <h2 style="font-size: 28px; font-weight: 700; color: #1e293b; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
        <svg style="width: 32px; height: 32px; color: #667eea;" fill="currentColor" viewBox="0 0 20 20">
            <path d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0014.5 4c-1.255 0-2.443.29-3.5.804V12a1 1 0 11-2 0V4.804z"/>
        </svg>
        {{ __('messages.available_exams') }}
    </h2>
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(340px, 1fr)); gap: 24px; margin-bottom: 50px;">
        @forelse($exams as $exam)
            @php
                $isSubmitted = in_array($exam->id, $submittedExamIds);
                $submission = $submissions->where('exam_id', $exam->id)->first();
            @endphp
            <div style="background: white; border-radius: 16px; padding: 28px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); transition: transform 0.2s, box-shadow 0.2s; border: 2px solid {{ $isSubmitted ? '#10b981' : '#e2e8f0' }}; position: relative; overflow: hidden;">
                <!-- Status Badge -->
                @if($isSubmitted)
                    <div style="position: absolute; top: 0; right: 0; background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; padding: 8px 20px; border-bottom-left-radius: 12px; font-size: 12px; font-weight: 700; display: flex; align-items: center; gap: 6px;">
                        <svg style="width: 16px; height: 16px;" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        {{ strtoupper(__('messages.submitted_status')) }}
                    </div>
                @endif

                <div style="margin-top: {{ $isSubmitted ? '30px' : '0' }};">
                    <h3 style="font-size: 22px; font-weight: 700; color: #1e293b; margin-bottom: 12px; line-height: 1.3;">{{ $exam->name }}</h3>

                    <div style="display: flex; flex-direction: column; gap: 8px; margin-bottom: 20px;">
                        <p style="color: #64748b; margin: 0; font-size: 14px; display: flex; align-items: center; gap: 8px;">
                            <svg style="width: 16px; height: 16px; color: #667eea;" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0zM6 18a1 1 0 001-1v-2.065a8.935 8.935 0 00-2-.712V17a1 1 0 001 1z"/>
                            </svg>
                            <strong>{{ __('messages.subject') }}:</strong> {{ $exam->subject }}
                        </p>
                        <p style="color: #64748b; margin: 0; font-size: 14px; display: flex; align-items: center; gap: 8px;">
                            <svg style="width: 16px; height: 16px; color: #667eea;" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-3a1 1 0 00-.867.5 1 1 0 11-1.731-1A3 3 0 0113 8a3.001 3.001 0 01-2 2.83V11a1 1 0 11-2 0v-1a1 1 0 011-1 1 1 0 100-2zm0 8a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"/>
                            </svg>
                            <strong>{{ __('messages.questions') }}:</strong> {{ $exam->total_questions }} {{ __('messages.questions_count') }}
                        </p>
                    </div>

                    @if($exam->description)
                        <p style="color: #475569; margin: 0 0 20px 0; font-size: 14px; line-height: 1.6;">{{ Str::limit($exam->description, 100) }}</p>
                    @endif

                    @if($isSubmitted && $submission)
                        <div style="background: #f8fafc; padding: 16px; border-radius: 10px; margin-bottom: 16px;">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                                <span style="font-size: 13px; color: #64748b; font-weight: 600;">{{ __('messages.status') }}:</span>
                                @if($submission->status === 'completed')
                                    <span style="color: #10b981; font-weight: 700; font-size: 13px;">✓ {{ __('messages.checked') }}</span>
                                @elseif($submission->status === 'processing' || $submission->status === 'grading')
                                    <span style="color: #f59e0b; font-weight: 700; font-size: 13px;">⏳ {{ __('messages.checking') }}...</span>
                                @else
                                    <span style="color: #64748b; font-weight: 700; font-size: 13px;">⏱ {{ __('messages.waiting') }}</span>
                                @endif
                            </div>
                            @if($submission->grade)
                                <div style="display: flex; justify-content: space-between; align-items: center;">
                                    <span style="font-size: 13px; color: #64748b; font-weight: 600;">{{ __('messages.score') }}:</span>
                                    <span style="font-size: 20px; font-weight: 800; color: {{ $submission->grade->total_score >= 60 ? '#10b981' : '#ef4444' }};">
                                        {{ number_format($submission->grade->total_score, 1) }}%
                                    </span>
                                </div>
                            @endif
                        </div>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                            <a href="{{ route('student.results', $submission->id) }}"
                               style="display: flex; align-items: center; justify-content: center; gap: 6px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 12px; border-radius: 10px; text-decoration: none; font-weight: 700; text-align: center; transition: transform 0.2s;">
                                <svg style="width: 18px; height: 18px;" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/>
                                    <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"/>
                                </svg>
                                {{ __('messages.view_details') }}
                            </a>
                            <a href="{{ route('student.upload.form', $exam->id) }}"
                               style="display: flex; align-items: center; justify-content: center; gap: 6px; background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white; padding: 12px; border-radius: 10px; text-decoration: none; font-weight: 700; text-align: center; transition: transform 0.2s;">
                                <svg style="width: 18px; height: 18px;" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.666A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z" clip-rule="evenodd"/>
                                </svg>
                                {{ __('messages.resubmit_short') }}
                            </a>
                        </div>
                    @else
                        <a href="{{ route('student.upload.form', $exam->id) }}"
                           style="display: block; background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; padding: 14px; border-radius: 10px; text-decoration: none; font-weight: 700; text-align: center; transition: transform 0.2s; display: flex; align-items: center; justify-content: center; gap: 8px;">
                            <svg style="width: 20px; height: 20px;" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM6.293 6.707a1 1 0 010-1.414l3-3a1 1 0 011.414 0l3 3a1 1 0 01-1.414 1.414L11 5.414V13a1 1 0 11-2 0V5.414L7.707 6.707a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                            </svg>
                            {{ __('messages.upload_answers') }}
                        </a>
                    @endif
                </div>
            </div>
        @empty
            <div style="grid-column: 1 / -1; text-align: center; padding: 60px 20px; background: #f8fafc; border-radius: 16px;">
                <svg style="width: 64px; height: 64px; color: #cbd5e1; margin: 0 auto 20px;" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0014.5 4c-1.255 0-2.443.29-3.5.804V12a1 1 0 11-2 0V4.804z"/>
                </svg>
                <p style="color: #64748b; font-size: 18px; margin: 0;">{{ __('messages.no_active_exams') }}</p>
            </div>
        @endforelse
    </div>

    {{-- Exam Pagination --}}
    @if($exams->hasPages())
        <div style="margin-bottom: 50px; display: flex; justify-content: center; align-items: center; gap: 8px;">
            @if ($exams->onFirstPage())
                <span style="padding: 10px 16px; border-radius: 10px; background: #f1f5f9; color: #94a3b8; cursor: not-allowed; display: inline-flex; align-items: center; gap: 6px; font-weight: 600;">
                    <svg style="width: 16px; height: 16px;" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd"/>
                    </svg>
                    {{ __('messages.previous') }}
                </span>
            @else
                <a href="{{ $exams->appends(['submission_page' => request('submission_page')])->previousPageUrl() }}"
                   style="padding: 10px 16px; border-radius: 10px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; font-weight: 600; transition: transform 0.2s; box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);">
                    <svg style="width: 16px; height: 16px;" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd"/>
                    </svg>
                    {{ __('messages.previous') }}
                </a>
            @endif

            @foreach ($exams->appends(['submission_page' => request('submission_page')])->getUrlRange(1, $exams->lastPage()) as $page => $url)
                @if ($page == $exams->currentPage())
                    <span style="width: 40px; height: 40px; border-radius: 10px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; display: inline-flex; align-items: center; justify-content: center; font-weight: 700; box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);">
                        {{ $page }}
                    </span>
                @else
                    <a href="{{ $url }}"
                       style="width: 40px; height: 40px; border-radius: 10px; background: white; border: 2px solid #e2e8f0; color: #64748b; text-decoration: none; display: inline-flex; align-items: center; justify-content: center; font-weight: 600; transition: all 0.2s;">
                        {{ $page }}
                    </a>
                @endif
            @endforeach

            @if ($exams->hasMorePages())
                <a href="{{ $exams->appends(['submission_page' => request('submission_page')])->nextPageUrl() }}"
                   style="padding: 10px 16px; border-radius: 10px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; font-weight: 600; transition: transform 0.2s; box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);">
                    {{ __('messages.next') }}
                    <svg style="width: 16px; height: 16px;" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                    </svg>
                </a>
            @else
                <span style="padding: 10px 16px; border-radius: 10px; background: #f1f5f9; color: #94a3b8; cursor: not-allowed; display: inline-flex; align-items: center; gap: 6px; font-weight: 600;">
                    {{ __('messages.next') }}
                    <svg style="width: 16px; height: 16px;" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                    </svg>
                </span>
            @endif
        </div>
    @endif

    <!-- So'nggi Natijalar -->
    <h2 style="font-size: 28px; font-weight: 700; color: #1e293b; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
        <svg style="width: 32px; height: 32px; color: #667eea;" fill="currentColor" viewBox="0 0 20 20">
            <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/>
            <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"/>
        </svg>
        {{ __('messages.recent_results') }}
    </h2>
    <div style="background: white; border-radius: 16px; padding: 0; box-shadow: 0 4px 20px rgba(0,0,0,0.08); overflow: hidden;">
        @forelse($submissions as $submission)
            <div style="padding: 24px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; gap: 20px; transition: background 0.2s;">
                <div style="flex: 1;">
                    <h4 style="font-size: 18px; font-weight: 700; color: #1e293b; margin: 0 0 8px 0;">{{ $submission->exam->name }}</h4>
                    <div style="display: flex; gap: 16px; flex-wrap: wrap;">
                        <p style="color: #64748b; font-size: 14px; margin: 0; display: flex; align-items: center; gap: 6px;">
                            <svg style="width: 16px; height: 16px;" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                            </svg>
                            {{ $submission->created_at->format('d.m.Y H:i') }}
                        </p>
                        <p style="margin: 0; font-size: 14px;">
                            @if($submission->status === 'completed')
                                <span style="background: #d1fae5; color: #065f46; padding: 4px 12px; border-radius: 12px; font-weight: 700; font-size: 12px;">✓ {{ __('messages.checked') }}</span>
                            @elseif($submission->status === 'processing' || $submission->status === 'grading')
                                <span style="background: #fef3c7; color: #92400e; padding: 4px 12px; border-radius: 12px; font-weight: 700; font-size: 12px;">⏳ {{ __('messages.checking') }}</span>
                            @else
                                <span style="background: #e0e7ff; color: #3730a3; padding: 4px 12px; border-radius: 12px; font-weight: 700; font-size: 12px;">⏱ {{ __('messages.waiting') }}</span>
                            @endif
                        </p>
                    </div>
                </div>
                <div style="display: flex; align-items: center; gap: 20px;">
                    @if($submission->grade)
                        <div style="text-align: right;">
                            <div style="font-size: 32px; font-weight: 800; color: {{ $submission->grade->total_score >= 60 ? '#10b981' : '#ef4444' }};">
                                {{ number_format($submission->grade->total_score, 1) }}<span style="font-size: 20px;">%</span>
                            </div>
                            <div style="font-size: 12px; color: #64748b; font-weight: 600;">{{ $submission->grade->letter_grade }} {{ __('messages.grade') }}</div>
                        </div>
                    @endif
                    <a href="{{ route('student.results', $submission->id) }}"
                       style="background: #667eea; color: white; padding: 12px 24px; border-radius: 10px; text-decoration: none; font-weight: 700; white-space: nowrap; transition: transform 0.2s;">
                        {{ __('messages.view_details') }} →
                    </a>
                </div>
            </div>
        @empty
            <div style="text-align: center; padding: 60px 20px;">
                <svg style="width: 64px; height: 64px; color: #cbd5e1; margin: 0 auto 20px;" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/>
                    <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"/>
                </svg>
                <p style="color: #64748b; font-size: 16px; margin: 0;">{{ __('messages.no_submissions_yet') }}</p>
            </div>
        @endforelse
    </div>

    {{-- Submissions Pagination --}}
    @if($submissions->hasPages())
        <div style="margin-top: 30px; display: flex; justify-content: center; align-items: center; gap: 8px;">
            @if ($submissions->onFirstPage())
                <span style="padding: 10px 16px; border-radius: 10px; background: #f1f5f9; color: #94a3b8; cursor: not-allowed; display: inline-flex; align-items: center; gap: 6px; font-weight: 600;">
                    <svg style="width: 16px; height: 16px;" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd"/>
                    </svg>
                    {{ __('messages.previous') }}
                </span>
            @else
                <a href="{{ $submissions->appends(['exam_page' => request('exam_page')])->previousPageUrl() }}"
                   style="padding: 10px 16px; border-radius: 10px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; font-weight: 600; transition: transform 0.2s; box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);">
                    <svg style="width: 16px; height: 16px;" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd"/>
                    </svg>
                    {{ __('messages.previous') }}
                </a>
            @endif

            @foreach ($submissions->appends(['exam_page' => request('exam_page')])->getUrlRange(1, $submissions->lastPage()) as $page => $url)
                @if ($page == $submissions->currentPage())
                    <span style="width: 40px; height: 40px; border-radius: 10px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; display: inline-flex; align-items: center; justify-content: center; font-weight: 700; box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);">
                        {{ $page }}
                    </span>
                @else
                    <a href="{{ $url }}"
                       style="width: 40px; height: 40px; border-radius: 10px; background: white; border: 2px solid #e2e8f0; color: #64748b; text-decoration: none; display: inline-flex; align-items: center; justify-content: center; font-weight: 600; transition: all 0.2s;">
                        {{ $page }}
                    </a>
                @endif
            @endforeach

            @if ($submissions->hasMorePages())
                <a href="{{ $submissions->appends(['exam_page' => request('exam_page')])->nextPageUrl() }}"
                   style="padding: 10px 16px; border-radius: 10px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; font-weight: 600; transition: transform 0.2s; box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);">
                    {{ __('messages.next') }}
                    <svg style="width: 16px; height: 16px;" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                    </svg>
                </a>
            @else
                <span style="padding: 10px 16px; border-radius: 10px; background: #f1f5f9; color: #94a3b8; cursor: not-allowed; display: inline-flex; align-items: center; gap: 6px; font-weight: 600;">
                    {{ __('messages.next') }}
                    <svg style="width: 16px; height: 16px;" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                    </svg>
                </span>
            @endif
        </div>
    @endif
</div>

<style>
    a[href]:hover {
        transform: translateY(-2px);
    }
    a[href*="page="]:hover {
        border-color: #667eea !important;
        color: #667eea !important;
    }
</style>

<script>
    // Save scroll position before pagination
    document.addEventListener('DOMContentLoaded', function() {
        // Restore scroll position after page load
        const scrollPos = sessionStorage.getItem('dashboardScrollPos');
        if (scrollPos) {
            window.scrollTo(0, parseInt(scrollPos));
            sessionStorage.removeItem('dashboardScrollPos');
        }

        // Save scroll position when clicking pagination links
        const paginationLinks = document.querySelectorAll('a[href*="exam_page"], a[href*="submission_page"]');
        paginationLinks.forEach(link => {
            link.addEventListener('click', function() {
                sessionStorage.setItem('dashboardScrollPos', window.scrollY);
            });
        });
    });
</script>
@endsection
