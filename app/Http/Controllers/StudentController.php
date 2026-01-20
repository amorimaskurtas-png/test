<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Grade;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::withCount(['submissions', 'grades'])
            ->withAvg('grades', 'total_score')
            ->latest()
            ->paginate(20);

        return view('students.index', compact('students'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|string|unique:students,student_id',
            'full_name' => 'required|string|max:255',
            'group' => 'nullable|string|max:50',
            'faculty' => 'nullable|string|max:255',
            'course' => 'nullable|integer|min:1|max:6',
            'email' => 'nullable|email',
            'phone' => 'nullable|string|max:20',
        ]);

        Student::create($validated);

        return redirect()->route('teacher.students.index')
            ->with('success', 'Talaba muvaffaqiyatli qo\'shildi!');
    }

    public function show(Student $student)
    {
        $student->load(['grades.exam', 'submissions.exam']);
        
        $stats = [
            'total_exams' => $student->grades->count(),
            'average_score' => $student->grades->avg('total_score'),
            'highest_score' => $student->grades->max('total_score'),
            'lowest_score' => $student->grades->min('total_score'),
            'pass_rate' => $this->calculateStudentPassRate($student),
        ];

        return view('students.show', compact('student', 'stats'));
    }

    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'student_id' => 'required|string|unique:students,student_id,' . $student->id,
            'full_name' => 'required|string|max:255',
            'group' => 'nullable|string|max:50',
            'faculty' => 'nullable|string|max:255',
            'course' => 'nullable|integer|min:1|max:6',
            'email' => 'nullable|email',
            'phone' => 'nullable|string|max:20',
        ]);

        $student->update($validated);

        return redirect()->route('teacher.students.show', $student)
            ->with('success', 'Talaba ma\'lumotlari yangilandi!');
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('teacher.students.index')
            ->with('success', 'Talaba o\'chirildi!');
    }

    /**
     * Ko'plab talabalarni import qilish
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,txt|max:5120',
        ]);

        $file = $request->file('file');
        $rows = array_map('str_getcsv', file($file->getPathname()));
        $header = array_shift($rows);

        $imported = 0;
        $errors = [];

        foreach ($rows as $index => $row) {
            try {
                $data = array_combine($header, $row);
                
                Student::updateOrCreate(
                    ['student_id' => $data['student_id'] ?? $data['id']],
                    [
                        'full_name' => $data['full_name'] ?? $data['name'] ?? $data['ism'],
                        'group' => $data['group'] ?? $data['guruh'] ?? null,
                        'faculty' => $data['faculty'] ?? $data['fakultet'] ?? null,
                        'course' => $data['course'] ?? $data['kurs'] ?? null,
                    ]
                );
                $imported++;
            } catch (\Exception $e) {
                $errors[] = "Qator " . ($index + 2) . ": " . $e->getMessage();
            }
        }

        return back()
            ->with('success', "{$imported} ta talaba import qilindi!")
            ->with('import_errors', $errors);
    }

    private function calculateStudentPassRate(Student $student): float
    {
        $total = $student->grades->count();
        if ($total === 0) return 0;
        
        $passed = $student->grades->where('percentage', '>=', 60)->count();
        return round(($passed / $total) * 100, 1);
    }
}
