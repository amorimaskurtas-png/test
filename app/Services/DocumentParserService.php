<?php

namespace App\Services;

use PhpOffice\PhpWord\IOFactory as WordIOFactory;
use Smalot\PdfParser\Parser as PdfParser;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Exception;

class DocumentParserService
{
    private PdfParser $pdfParser;

    public function __construct()
    {
        $this->pdfParser = new PdfParser();
    }

    /**
     * Faylni turi bo'yicha parse qilish
     */
    public function parse(string $filePath): array
    {
        $fullPath = Storage::disk('public')->path($filePath);
        
        if (!file_exists($fullPath)) {
            throw new Exception("Fayl topilmadi: {$filePath}");
        }

        $extension = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));

        return match ($extension) {
            'pdf' => $this->parsePdf($fullPath),
            'docx', 'doc' => $this->parseWord($fullPath),
            'txt' => $this->parseText($fullPath),
            default => throw new Exception("Qo'llab-quvvatlanmaydigan fayl turi: {$extension}"),
        };
    }

    /**
     * PDF faylni parse qilish
     */
    public function parsePdf(string $filePath): array
    {
        try {
            $pdf = $this->pdfParser->parseFile($filePath);
            $text = $pdf->getText();
            
            $pages = $pdf->getPages();
            $pageTexts = [];
            foreach ($pages as $index => $page) {
                $pageTexts[$index + 1] = $page->getText();
            }

            return [
                'success' => true,
                'text' => $this->cleanText($text),
                'pages' => $pageTexts,
                'page_count' => count($pages),
                'metadata' => $pdf->getDetails(),
                'parsed_answers' => $this->extractAnswers($text),
            ];

        } catch (Exception $e) {
            Log::error('PDF parsing error', ['error' => $e->getMessage(), 'file' => $filePath]);
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Word faylni parse qilish
     */
    public function parseWord(string $filePath): array
    {
        try {
            $phpWord = WordIOFactory::load($filePath);
            $text = '';
            $sections = [];

            foreach ($phpWord->getSections() as $sectionIndex => $section) {
                $sectionText = '';
                foreach ($section->getElements() as $element) {
                    $sectionText .= $this->extractElementText($element);
                }
                $sections[$sectionIndex + 1] = $sectionText;
                $text .= $sectionText . "\n";
            }

            return [
                'success' => true,
                'text' => $this->cleanText($text),
                'sections' => $sections,
                'section_count' => count($sections),
                'parsed_answers' => $this->extractAnswers($text),
            ];

        } catch (Exception $e) {
            Log::error('Word parsing error', ['error' => $e->getMessage(), 'file' => $filePath]);
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Word elementidan matn olish
     */
    private function extractElementText($element): string
    {
        $text = '';

        if (method_exists($element, 'getText')) {
            $text .= $element->getText() . "\n";
        }

        if (method_exists($element, 'getElements')) {
            foreach ($element->getElements() as $childElement) {
                $text .= $this->extractElementText($childElement);
            }
        }

        // Table elementlarini qayta ishlash
        if ($element instanceof \PhpOffice\PhpWord\Element\Table) {
            foreach ($element->getRows() as $row) {
                $rowText = [];
                foreach ($row->getCells() as $cell) {
                    $cellText = '';
                    foreach ($cell->getElements() as $cellElement) {
                        $cellText .= $this->extractElementText($cellElement);
                    }
                    $rowText[] = trim($cellText);
                }
                $text .= implode(' | ', $rowText) . "\n";
            }
        }

        return $text;
    }

    /**
     * Oddiy text faylni o'qish
     */
    public function parseText(string $filePath): array
    {
        try {
            $text = file_get_contents($filePath);
            
            return [
                'success' => true,
                'text' => $this->cleanText($text),
                'parsed_answers' => $this->extractAnswers($text),
            ];

        } catch (Exception $e) {
            Log::error('Text parsing error', ['error' => $e->getMessage(), 'file' => $filePath]);
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Matnni tozalash
     */
    private function cleanText(string $text): string
    {
        // Ortiqcha bo'sh joylarni olib tashlash
        $text = preg_replace('/\s+/', ' ', $text);
        
        // Satr boshidagi va oxiridagi bo'sh joylarni olib tashlash
        $text = trim($text);
        
        // Yangi qatorlarni to'g'rilash
        $text = preg_replace('/\n\s*\n/', "\n\n", $text);
        
        return $text;
    }

    /**
     * Javoblarni matndan ajratib olish
     * Format: "1. Javob", "1) Javob", "Savol 1: Javob", "1- Javob"
     */
    public function extractAnswers(string $text): array
    {
        $answers = [];
        
        // Turli formatdagi javoblarni qidirish
        $patterns = [
            // 1. Javob matni
            '/(\d+)\.\s*(.+?)(?=\d+\.|$)/s',
            // 1) Javob matni
            '/(\d+)\)\s*(.+?)(?=\d+\)|$)/s',
            // Savol 1: Javob
            '/[Ss]avol\s*(\d+)[:\.]?\s*(.+?)(?=[Ss]avol\s*\d+|$)/s',
            // 1- Javob
            '/(\d+)-\s*(.+?)(?=\d+-|$)/s',
            // Javob 1: text
            '/[Jj]avob\s*(\d+)[:\.]?\s*(.+?)(?=[Jj]avob\s*\d+|$)/s',
        ];

        foreach ($patterns as $pattern) {
            if (preg_match_all($pattern, $text, $matches, PREG_SET_ORDER)) {
                foreach ($matches as $match) {
                    $questionNum = (int) $match[1];
                    $answerText = trim($match[2]);
                    
                    // Bo'sh bo'lmagan javoblarni qo'shish
                    if (!empty($answerText) && !isset($answers[$questionNum])) {
                        $answers[$questionNum] = [
                            'question_number' => $questionNum,
                            'answer_text' => $answerText,
                            'raw_match' => $match[0],
                        ];
                    }
                }
                
                // Agar javoblar topilsa, keyingi patternlarni tekshirmaslik
                if (!empty($answers)) {
                    break;
                }
            }
        }

        // Savollar bo'yicha tartiblash
        ksort($answers);
        
        return array_values($answers);
    }

    /**
     * Talaba ID va ismini matndan olish
     */
    public function extractStudentInfo(string $text): array
    {
        $info = [
            'student_id' => null,
            'full_name' => null,
            'group' => null,
        ];

        // ID raqamini qidirish
        $idPatterns = [
            '/[Ii][Dd][:\s]*(\d+)/',
            '/[Tt]alaba[:\s]*(\d+)/',
            '/[Rr]aqam[:\s]*(\d+)/',
            '/№\s*(\d+)/',
        ];

        foreach ($idPatterns as $pattern) {
            if (preg_match($pattern, $text, $match)) {
                $info['student_id'] = $match[1];
                break;
            }
        }

        // Ismni qidirish
        $namePatterns = [
            '/[Ff]\.?[Ii]\.?[Oo]\.?[:\s]*([A-Za-zА-Яа-яЎўҚқҒғҲҳ\s]+)/u',
            '/[Ii]sm[:\s]*([A-Za-zА-Яа-яЎўҚқҒғҲҳ\s]+)/u',
            '/[Tt]alaba[:\s]*([A-Za-zА-Яа-яЎўҚқҒғҲҳ\s]+)/u',
        ];

        foreach ($namePatterns as $pattern) {
            if (preg_match($pattern, $text, $match)) {
                $info['full_name'] = trim($match[1]);
                break;
            }
        }

        // Guruhni qidirish
        $groupPatterns = [
            '/[Gg]uruh[:\s]*([A-Za-z0-9\-]+)/',
            '/[Gg]roup[:\s]*([A-Za-z0-9\-]+)/',
        ];

        foreach ($groupPatterns as $pattern) {
            if (preg_match($pattern, $text, $match)) {
                $info['group'] = trim($match[1]);
                break;
            }
        }

        return $info;
    }

    /**
     * Javoblarni formatlangan string sifatida olish
     */
    public function formatAnswersForGrading(array $parsedAnswers): string
    {
        if (empty($parsedAnswers)) {
            return "Javoblar topilmadi";
        }

        $formatted = "";
        foreach ($parsedAnswers as $answer) {
            $formatted .= "**Savol {$answer['question_number']}**: {$answer['answer_text']}\n\n";
        }
        
        return $formatted;
    }
}
