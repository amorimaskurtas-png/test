@extends('layouts.app')

@section('title', __('messages.all_results'))

@section('content')
<div class="container" style="max-width: 1400px; margin: 0 auto; padding: 30px;">
    <div style="background: white; border-radius: 16px; padding: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <div style="margin-bottom: 30px;">
            <a href="{{ route('student.dashboard') }}"
               style="color: #667eea; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; padding: 10px 20px; border-radius: 10px; background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%); transition: all 0.2s; border: 2px solid #e0f2fe;">
                <svg style="width: 20px; height: 20px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                <span style="font-weight: 600;">{{ __('messages.dashboard') }}</span>
            </a>
        </div>

        <h1 style="font-size: 28px; margin-bottom: 30px; font-weight: 700; color: #1e293b;">{{ __('messages.my_all_results') }}</h1>

        @if(session('success'))
            <div style="background: #d1fae5; color: #065f46; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                {{ session('success') }}
            </div>
        @endif

        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                        <th style="padding: 15px; text-align: left; font-weight: 600;">{{ __('messages.exam_title') }}</th>
                        <th style="padding: 15px; text-align: left; font-weight: 600;">{{ __('messages.subject') }}</th>
                        <th style="padding: 15px; text-align: left; font-weight: 600;">{{ __('messages.status') }}</th>
                        <th style="padding: 15px; text-align: left; font-weight: 600;">{{ __('messages.score') }}</th>
                        <th style="padding: 15px; text-align: left; font-weight: 600;">{{ __('messages.grade') }}</th>
                        <th style="padding: 15px; text-align: left; font-weight: 600;">{{ __('messages.uploaded_date') }}</th>
                        <th style="padding: 15px; text-align: left; font-weight: 600;">{{ __('messages.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($submissions as $submission)
                        <tr style="border-bottom: 1px solid #e2e8f0;">
                            <td style="padding: 15px; font-weight: 600;">{{ $submission->exam->name }}</td>
                            <td style="padding: 15px; color: #64748b;">{{ $submission->exam->subject }}</td>
                            <td style="padding: 15px;">
                                @if($submission->status === 'completed')
                                    <span style="background: #d1fae5; color: #065f46; padding: 5px 12px; border-radius: 12px; font-size: 12px; font-weight: 600;">
                                        {{ __('messages.checked') }}
                                    </span>
                                @elseif($submission->status === 'processing' || $submission->status === 'grading')
                                    <span style="background: #fef3c7; color: #92400e; padding: 5px 12px; border-radius: 12px; font-size: 12px; font-weight: 600;">
                                        {{ __('messages.checking') }}
                                    </span>
                                @elseif($submission->status === 'failed')
                                    <span style="background: #fee2e2; color: #dc2626; padding: 5px 12px; border-radius: 12px; font-size: 12px; font-weight: 600;">
                                        {{ __('messages.error') }}
                                    </span>
                                @else
                                    <span style="background: #e0e7ff; color: #3730a3; padding: 5px 12px; border-radius: 12px; font-size: 12px; font-weight: 600;">
                                        {{ __('messages.waiting') }}
                                    </span>
                                @endif
                            </td>
                            <td style="padding: 15px;">
                                @if($submission->grade)
                                    <div style="font-size: 20px; font-weight: 700; color: {{ $submission->grade->total_score >= 60 ? '#10b981' : '#ef4444' }};">
                                        {{ number_format($submission->grade->total_score, 1) }}%
                                    </div>
                                @else
                                    <span style="color: #94a3b8;">-</span>
                                @endif
                            </td>
                            <td style="padding: 15px;">
                                @if($submission->grade)
                                    <span style="padding: 5px 12px; border-radius: 12px; font-size: 14px; font-weight: 600;
                                        {{ $submission->grade->letter_grade === 'A' ? 'background: #d1fae5; color: #065f46;' : '' }}
                                        {{ $submission->grade->letter_grade === 'B' ? 'background: #dbeafe; color: #1e40af;' : '' }}
                                        {{ $submission->grade->letter_grade === 'C' ? 'background: #fef3c7; color: #92400e;' : '' }}
                                        {{ $submission->grade->letter_grade === 'D' ? 'background: #fecaca; color: #dc2626;' : '' }}
                                        {{ $submission->grade->letter_grade === 'F' ? 'background: #fee2e2; color: #dc2626;' : '' }}">
                                        {{ $submission->grade->letter_grade }}
                                    </span>
                                @else
                                    <span style="color: #94a3b8;">-</span>
                                @endif
                            </td>
                            <td style="padding: 15px; color: #64748b;">{{ $submission->created_at->format('d.m.Y H:i') }}</td>
                            <td style="padding: 15px;">
                                <div style="display: flex; gap: 10px;">
                                    <a href="{{ route('student.results', $submission->id) }}"
                                       style="background: #667eea; color: white; padding: 8px 16px; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 14px; display: inline-flex; align-items: center; gap: 6px;">
                                        <svg style="width: 16px; height: 16px;" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"/>
                                            <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"/>
                                        </svg>
                                        {{ __('messages.view') }}
                                    </a>
                                    <a href="{{ route('student.upload.form', $submission->exam->id) }}"
                                       style="background: #f59e0b; color: white; padding: 8px 16px; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 14px; display: inline-flex; align-items: center; gap: 6px;">
                                        <svg style="width: 16px; height: 16px;" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.666A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z" clip-rule="evenodd"/>
                                        </svg>
                                        {{ __('messages.resubmit_short') }}
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="padding: 30px; text-align: center; color: #64748b;">
                                {{ __('messages.no_results') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($submissions->hasPages())
            <div style="margin-top: 30px; display: flex; justify-content: center; align-items: center; gap: 8px;">
                {{-- Previous Button --}}
                @if ($submissions->onFirstPage())
                    <span style="padding: 10px 16px; border-radius: 10px; background: #f1f5f9; color: #94a3b8; cursor: not-allowed; display: inline-flex; align-items: center; gap: 6px; font-weight: 600;">
                        <svg style="width: 16px; height: 16px;" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        {{ __('messages.previous') }}
                    </span>
                @else
                    <a href="{{ $submissions->previousPageUrl() }}"
                       style="padding: 10px 16px; border-radius: 10px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; font-weight: 600; transition: transform 0.2s; box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);">
                        <svg style="width: 16px; height: 16px;" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        {{ __('messages.previous') }}
                    </a>
                @endif

                {{-- Page Numbers --}}
                @foreach ($submissions->getUrlRange(1, $submissions->lastPage()) as $page => $url)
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

                {{-- Next Button --}}
                @if ($submissions->hasMorePages())
                    <a href="{{ $submissions->nextPageUrl() }}"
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

            {{-- Pagination Info --}}
            <div style="text-align: center; margin-top: 20px; color: #64748b; font-size: 14px;">
                <strong>{{ $submissions->firstItem() }}</strong> {{ __('messages.showing_from') }} <strong>{{ $submissions->lastItem() }}</strong> {{ __('messages.showing_to') }},
                {{ __('messages.showing_total') }} <strong>{{ $submissions->total() }}</strong> {{ __('messages.showing_results') }}
            </div>
        @endif
    </div>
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
@endsection
