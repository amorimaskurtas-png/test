@extends('layouts.app')

@section('title', 'O\'qituvchi Dashboard')

@section('content')
<div class="container" style="max-width: 1400px; margin: 0 auto; padding: 30px;">
    <div style="background: white; border-radius: 16px; padding: 30px; margin-bottom: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h1 style="font-size: 28px; margin-bottom: 10px;">O'qituvchi Paneli</h1>
                <p style="color: #64748b;">{{ Auth::user()->name }}</p>
            </div>
            <div>
                <a href="{{ route('teacher.exams.index') }}"
                   style="background: #3b82f6; color: white; padding: 12px 24px; border-radius: 8px; text-decoration: none; margin-right: 10px; display: inline-block;">
                    Imtihonlar
                </a>
                <a href="{{ route('teacher.students.index') }}"
                   style="background: #8b5cf6; color: white; padding: 12px 24px; border-radius: 8px; text-decoration: none; margin-right: 10px; display: inline-block;">
                    Talabalar
                </a>
                <a href="{{ route('teacher.all-results') }}"
                   style="background: #667eea; color: white; padding: 12px 24px; border-radius: 8px; text-decoration: none; margin-right: 10px; display: inline-block;">
                    Natijalar
                </a>
                <a href="{{ route('teacher.statistics') }}"
                   style="background: #10b981; color: white; padding: 12px 24px; border-radius: 8px; text-decoration: none; margin-right: 10px; display: inline-block;">
                    Statistika
                </a>
                {{-- <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                    @csrf
                    <button type="submit" style="background: #ef4444; color: white; padding: 12px 24px; border: none; border-radius: 8px; cursor: pointer;">
                        Chiqish
                    </button>
                </form> --}}
            </div>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 40px;">
        <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 12px; padding: 25px; color: white;">
            <div style="font-size: 36px; font-weight: 700; margin-bottom: 10px;">{{ $totalExams }}</div>
            <div style="font-size: 16px; opacity: 0.9;">Jami Imtihonlar</div>
        </div>

        <div style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); border-radius: 12px; padding: 25px; color: white;">
            <div style="font-size: 36px; font-weight: 700; margin-bottom: 10px;">{{ $totalStudents }}</div>
            <div style="font-size: 16px; opacity: 0.9;">Jami Talabalar</div>
        </div>

        <div style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); border-radius: 12px; padding: 25px; color: white;">
            <div style="font-size: 36px; font-weight: 700; margin-bottom: 10px;">{{ $totalSubmissions }}</div>
            <div style="font-size: 16px; opacity: 0.9;">Jami Topshiriqlar</div>
        </div>

        <div style="background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%); border-radius: 12px; padding: 25px; color: white;">
            <div style="font-size: 36px; font-weight: 700; margin-bottom: 10px;">{{ number_format($averageScore ?? 0, 1) }}%</div>
            <div style="font-size: 16px; opacity: 0.9;">O'rtacha Ball</div>
        </div>
    </div>

    <h2 style="font-size: 24px; margin-bottom: 20px;">So'nggi Topshiriqlar</h2>
    <div style="background: white; border-radius: 12px; padding: 25px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                    <th style="padding: 15px; text-align: left; font-weight: 600;">Talaba</th>
                    <th style="padding: 15px; text-align: left; font-weight: 600;">Imtihon</th>
                    <th style="padding: 15px; text-align: left; font-weight: 600;">Holat</th>
                    <th style="padding: 15px; text-align: left; font-weight: 600;">Ball</th>
                    <th style="padding: 15px; text-align: left; font-weight: 600;">Sana</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentSubmissions as $submission)
                    <tr style="border-bottom: 1px solid #e2e8f0;">
                        <td style="padding: 15px;">{{ $submission->student->full_name }}</td>
                        <td style="padding: 15px;">{{ $submission->exam->title }}</td>
                        <td style="padding: 15px;">
                            @if($submission->status === 'completed')
                                <span style="background: #d1fae5; color: #065f46; padding: 5px 12px; border-radius: 12px; font-size: 12px; font-weight: 600;">
                                    Bajarilgan
                                </span>
                            @elseif($submission->status === 'processing' || $submission->status === 'grading')
                                <span style="background: #fef3c7; color: #92400e; padding: 5px 12px; border-radius: 12px; font-size: 12px; font-weight: 600;">
                                    Tekshirilmoqda
                                </span>
                            @else
                                <span style="background: #e0e7ff; color: #3730a3; padding: 5px 12px; border-radius: 12px; font-size: 12px; font-weight: 600;">
                                    Kutilmoqda
                                </span>
                            @endif
                        </td>
                        <td style="padding: 15px;">
                            @if($submission->grade)
                                <strong style="color: #667eea; font-size: 18px;">{{ number_format($submission->grade->total_score, 1) }}%</strong>
                            @else
                                <span style="color: #94a3b8;">-</span>
                            @endif
                        </td>
                        <td style="padding: 15px; color: #64748b;">{{ $submission->created_at->format('d.m.Y H:i') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="padding: 30px; text-align: center; color: #64748b;">
                            Hali topshiriqlar yo'q
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
