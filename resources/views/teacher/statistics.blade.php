@extends('layouts.app')

@section('title', 'Statistika')

@section('content')
<div class="container" style="max-width: 1400px; margin: 0 auto; padding: 30px;">
    <div style="background: white; border-radius: 16px; padding: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 30px;">
        <a href="{{ route('teacher.dashboard') }}" style="color: #667eea; text-decoration: none; margin-bottom: 20px; display: inline-block;">
            ← Dashboard
        </a>

        <h1 style="font-size: 28px; margin-bottom: 30px;">Statistika</h1>

        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 40px;">
            <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 12px; padding: 25px; color: white;">
                <div style="font-size: 36px; font-weight: 700; margin-bottom: 10px;">{{ $totalStudents }}</div>
                <div style="font-size: 16px; opacity: 0.9;">Jami Talabalar</div>
            </div>

            <div style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); border-radius: 12px; padding: 25px; color: white;">
                <div style="font-size: 36px; font-weight: 700; margin-bottom: 10px;">{{ $totalExams }}</div>
                <div style="font-size: 16px; opacity: 0.9;">Jami Imtihonlar</div>
            </div>

            <div style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); border-radius: 12px; padding: 25px; color: white;">
                <div style="font-size: 36px; font-weight: 700; margin-bottom: 10px;">{{ $totalSubmissions }}</div>
                <div style="font-size: 16px; opacity: 0.9;">Jami Topshiriqlar</div>
            </div>
        </div>

        <h2 style="font-size: 24px; margin-bottom: 20px;">Baho Taqsimoti</h2>
        <div style="background: #f8fafc; border-radius: 12px; padding: 25px; margin-bottom: 30px;">
            @foreach($scoreDistribution as $dist)
                <div style="margin-bottom: 15px;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                        <span style="font-weight: 600;">{{ $dist->grade_category }}</span>
                        <span style="color: #64748b;">{{ $dist->count }} talaba</span>
                    </div>
                    <div style="background: #e2e8f0; border-radius: 8px; height: 8px; overflow: hidden;">
                        <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); height: 100%; width: {{ ($dist->count / max($totalSubmissions, 1)) * 100 }}%;"></div>
                    </div>
                </div>
            @endforeach
        </div>

        <h2 style="font-size: 24px; margin-bottom: 20px;">Top 10 Talabalar</h2>
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                        <th style="padding: 15px; text-align: left; font-weight: 600;">#</th>
                        <th style="padding: 15px; text-align: left; font-weight: 600;">Talaba</th>
                        <th style="padding: 15px; text-align: left; font-weight: 600;">Student ID</th>
                        <th style="padding: 15px; text-align: left; font-weight: 600;">Guruh</th>
                        <th style="padding: 15px; text-align: left; font-weight: 600;">O'rtacha Ball</th>
                        <th style="padding: 15px; text-align: left; font-weight: 600;">Amallar</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($topStudents as $index => $item)
                        <tr style="border-bottom: 1px solid #e2e8f0;">
                            <td style="padding: 15px;">
                                @if($index === 0)
                                    <span style="font-size: 24px;">🥇</span>
                                @elseif($index === 1)
                                    <span style="font-size: 24px;">🥈</span>
                                @elseif($index === 2)
                                    <span style="font-size: 24px;">🥉</span>
                                @else
                                    {{ $index + 1 }}
                                @endif
                            </td>
                            <td style="padding: 15px; font-weight: 600;">{{ $item->student->full_name }}</td>
                            <td style="padding: 15px; color: #64748b;">{{ $item->student->student_id }}</td>
                            <td style="padding: 15px; color: #64748b;">{{ $item->student->group ?? 'N/A' }}</td>
                            <td style="padding: 15px;">
                                <div style="font-size: 22px; font-weight: 700; color: #10b981;">
                                    {{ number_format($item->avg_score, 1) }}%
                                </div>
                            </td>
                            <td style="padding: 15px;">
                                <a href="{{ route('teacher.student-results', $item->student_id) }}"
                                   style="color: #667eea; text-decoration: none; font-weight: 600;">
                                    Batafsil
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="padding: 30px; text-align: center; color: #64748b;">
                                Talabalar topilmadi
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
