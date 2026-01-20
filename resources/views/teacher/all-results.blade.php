@extends('layouts.app')

@section('title', 'Barcha Natijalar')

@section('content')
<div class="container" style="max-width: 1400px; margin: 0 auto; padding: 30px;">
    <div style="background: white; border-radius: 16px; padding: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <a href="{{ route('teacher.dashboard') }}" style="color: #667eea; text-decoration: none; margin-bottom: 20px; display: inline-block;">
            ← Dashboard
        </a>

        <h1 style="font-size: 28px; margin-bottom: 30px;">Barcha Natijalar</h1>

        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                        <th style="padding: 15px; text-align: left; font-weight: 600;">ID</th>
                        <th style="padding: 15px; text-align: left; font-weight: 600;">Talaba</th>
                        <th style="padding: 15px; text-align: left; font-weight: 600;">Imtihon</th>
                        <th style="padding: 15px; text-align: left; font-weight: 600;">Ball</th>
                        <th style="padding: 15px; text-align: left; font-weight: 600;">To'g'ri / Jami</th>
                        <th style="padding: 15px; text-align: left; font-weight: 600;">Sana</th>
                        <th style="padding: 15px; text-align: left; font-weight: 600;">Amallar</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($results as $result)
                        <tr style="border-bottom: 1px solid #e2e8f0;">
                            <td style="padding: 15px; color: #64748b;">{{ $result->id }}</td>
                            <td style="padding: 15px;">
                                <div style="font-weight: 600;">{{ $result->student->full_name }}</div>
                                <div style="font-size: 13px; color: #64748b;">{{ $result->student->student_id }}</div>
                            </td>
                            <td style="padding: 15px;">{{ $result->exam->title }}</td>
                            <td style="padding: 15px;">
                                <div style="font-size: 24px; font-weight: 700; color: {{ $result->total_score >= 60 ? '#10b981' : '#ef4444' }}">
                                    {{ number_format($result->total_score, 1) }}%
                                </div>
                            </td>
                            <td style="padding: 15px;">{{ $result->correct_answers }} / {{ $result->total_questions }}</td>
                            <td style="padding: 15px; color: #64748b;">{{ $result->created_at->format('d.m.Y H:i') }}</td>
                            <td style="padding: 15px;">
                                <a href="{{ route('teacher.student-results', $result->student_id) }}"
                                   style="color: #667eea; text-decoration: none; font-weight: 600;">
                                    Batafsil
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="padding: 30px; text-align: center; color: #64748b;">
                                Natijalar topilmadi
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 30px;">
            {{ $results->links() }}
        </div>
    </div>
</div>
@endsection
