<?php

namespace App\Services;

use Intervention\Image\Facades\Image;
use thiagoalessio\TesseractOCR\TesseractOCR;
use Exception;

class ArabicTextProcessor
{
    /**
     * معالجة النص العربي وإصلاح المشاكل
     */
    public function processArabicText($text)
    {
        if (!is_string($text)) {
            return $text;
        }

        // الخطوة 1: إصلاح الترميز
        $text = $this->fixEncoding($text);
        
        // الخطوة 2: جمع الحروف المقطعة
        $text = $this->joinBrokenArabic($text);
        
        // الخطوة 3: إصلاح الانعكاس
        $text = $this->fixTextDirection($text);
        
        // الخطوة 4: تنظيف النص
        $text = $this->cleanArabicText($text);
        
        return $text;
    }

    /**
     * إصلاح مشاكل الترميز
     */
    private function fixEncoding($text)
    {
        // تحويل إلى UTF-8 إذا لم يكن
        if (mb_detect_encoding($text, 'UTF-8', true) === false) {
            $text = mb_convert_encoding($text, 'UTF-8', 'auto');
        }
        
        return $text;
    }

    /**
     * جمع الحروف العربية المقطعة
     */
    private function joinBrokenArabic($text)
    {
        // نمط للكلمات المقطعة (حرف عربي منفرد محاط بمسافات أو حدود)
        $pattern = '/(?<!\p{Arabic})([\p{Arabic}])(?!\p{Arabic})/u';
        
        // استبدال الحروف المنفردة بمجموعات محتملة
        $text = preg_replace_callback($pattern, function($matches) {
            return $this->fixBrokenCharacter($matches[1]);
        }, $text);
        
        return $text;
    }

    /**
     * محاولة إصلاح الحرف المنفرد
     */
    private function fixBrokenCharacter($char)
    {
        // قائمة بالحروف الشائعة التي قد تكون جزءًا من كلمة
        $commonChars = [
            'ا', 'ب', 'ت', 'ث', 'ج', 'ح', 'خ', 'د', 'ذ', 'ر',
            'ز', 'س', 'ش', 'ص', 'ض', 'ط', 'ظ', 'ع', 'غ', 'ف',
            'ق', 'ك', 'ل', 'م', 'ن', 'ه', 'و', 'ي' ,'ء' ,'ئ','ؤ' ,'ى' ,'أ'
        ];
        
        if (in_array($char, $commonChars)) {
            return $char;
        }
        
        return ' ' . $char . ' ';
    }

    /**
     * إصلاح اتجاه النص المعكوس
     */
    private function fixTextDirection($text)
    {
        // تقسيم النص إلى سطور
        $lines = explode("\n", $text);
        $fixedLines = [];
        
        foreach ($lines as $line) {
            // تقسيم السطر إلى كلمات
            $words = preg_split('/\s+/', $line, -1, PREG_SPLIT_NO_EMPTY);
            
            if (count($words) > 0) {
                // عكس ترتيب الكلمات للسطر
                $reversedWords = array_reverse($words);
                $fixedLine = implode(' ', $reversedWords);
                $fixedLines[] = $fixedLine;
            } else {
                $fixedLines[] = $line;
            }
        }
        
        return implode("\n", $fixedLines);
    }

    /**
     * تنظيف النص العربي
     */
    private function cleanArabicText($text)
    {
        // إزالة الأحرف غير المرغوب فيها مع الحفاظ على العربية والأرقام وعلامات الترقيم
        $text = preg_replace('/[^\p{Arabic}\s\.\,\-\d\:\؛\؟\!\(\)]/u', '', $text);
        
        // إزالة المسافات الزائدة
        $text = preg_replace('/\s+/', ' ', $text);
        
        return trim($text);
    }

    /**
     * استخدام OCR لاستخراج النص من الصور إذا لزم الأمر
     */
    public function extractTextWithOCR($imagePath)
    {
        try {
            $text = (new TesseractOCR($imagePath))
                ->lang('ara')
                ->psm(6)
                ->run();
            
            return $this->processArabicText($text);
            
        } catch (Exception $e) {
            throw new Exception("فشل OCR: " . $e->getMessage());
        }
    }
}