@extends('layouts.app')

@section('title', 'Imtihon Natijalari')

@section('content')
<div class="container" style="max-width: 1400px; margin: 0 auto; padding: 30px;">
    <div style="background: white; border-radius: 16px; padding: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <a href="{{ route('teacher.dashboard') }}" style="color: #667eea; text-decoration: none; margin-bottom: 20px; display: inline-block;">
            ← Dashboard
        </a>

        <h1 style="font-size: 28px; margin-bottom: 10px;">{{ $exam->title }}</h1>
        <p style="color: #64748b; margin-bottom: 30px;">{{ $exam->description }}</p>

        <div style="display: grid; grid-template-columns: repeat(5, 1fr); gap: 20px; margin-bottom: 30px;">
            <div style="background: #eff6ff; border-radius: 12px; padding: 20px; border-left: 4px solid #3b82f6;">
                <div style="font-size: 28px; font-weight: 700; color: #3b82f6; margin-bottom: 5px;">{{ $statistics['total_students'] }}</div>
                <div style="color: #64748b; font-size: 14px;">Talabalar</div>
            </div>

            <div style="background: #f0fdf4; border-radius: 12px; padding: 20px; border-left: 4px solid #10b981;">
                <div style="font-size: 28px; font-weight: 700; color: #10b981; margin-bottom: 5px;">{{ number_format($statistics['average_score'], 1) }}%</div>
                <div style="color: #64748b; font-size: 14px;">O'rtacha</div>
            </div>

            <div style="background: #ecfdf5; border-radius: 12px; padding: 20px; border-left: 4px solid #059669;">
                <div style="font-size: 28px; font-weight: 700; color: #059669; margin-bottom: 5px;">{{ number_format($statistics['highest_score'], 1) }}%</div>
                <div style="color: #64748b; font-size: 14px;">Maksimal</div>
            </div>

            <div style="background: #fef2f2; border-radius: 12px; padding: 20px; border-left: 4px solid #ef4444;">
                <div style="font-size: 28px; font-weight: 700; color: #ef4444; margin-bottom: 5px;">{{ number_format($statistics['lowest_score'], 1) }}%</div>
                <div style="color: #64748b; font-size: 14px;">Minimal</div>
            </div>

            <div style="background: #fef3c7; border-radius: 12px; padding: 20px; border-left: 4px solid #f59e0b;">
                <div style="font-size: 28px; font-weight: 700; color: #f59e0b; margin-bottom: 5px;">{{ number_format($statistics['passing_rate'], 1) }}%</div>
                <div style="color: #64748b; font-size: 14px;">O'tish %</div>
            </div>
        </div>

        <h2 style="font-size: 22px; margin-bottom: 20px;">Barcha Natijalar</h2>

        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                        <th style="padding: 15px; text-align: left; font-weight: 600;">Talaba</th>
                        <th style="padding: 15px; text-align: left; font-weight: 600;">Student ID</th>
                        <th style="padding: 15px; text-align: left; font-weight: 600;">Ball</th>
                        <th style="padding: 15px; text-align: left; font-weight: 600;">To'g'ri / Jami</th>
                        <th style="padding: 15px; text-align: left; font-weight: 600;">Sana</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($results as $result)
                        <tr style="border-bottom: 1px solid #e2e8f0;">
                            <td style="padding: 15px; font-weight: 600;">{{ $result->student->full_name }}</td>
                            <td style="padding: 15px; color: #64748b;">{{ $result->student->student_id }}</td>
                            <td style="padding: 15px;">
                                <div style="font-size: 22px; font-weight: 700; color: {{ $result->total_score >= 60 ? '#10b981' : '#ef4444' }}">
                                    {{ number_format($result->total_score, 1) }}%
                                </div>
                            </td>
                            <td style="padding: 15px;">{{ $result->correct_answers }} / {{ $result->total_questions }}</td>
                            <td style="padding: 15px; color: #64748b;">{{ $result->created_at->format('d.m.Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="padding: 30px; text-align: center; color: #64748b;">
                                Natijalar topilmadi
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
