<?php

namespace App\Services;

class CvGeneratorService
{
    /**
     * Generate a professional A4 CV / Resume in pure PDF 1.4 (zero external dependencies).
     */
    public static function generatePdf(array $data): string
    {
        $name = self::cleanText($data['name'] ?? 'Amir Hassen Yimer');
        $tagline = self::cleanText($data['tagline'] ?? 'Full-Stack Software Engineer | 4th-Year Software Engineering Student');
        $email = self::cleanText($data['email'] ?? 'amirhassen2025@gmail.com');
        $github = self::cleanText($data['github'] ?? 'github.com/amirhassen-dev');
        $linkedin = self::cleanText($data['linkedin'] ?? 'linkedin.com/in/amir-hassen-yimer-2bb470369');
        $location = self::cleanText($data['location'] ?? 'Dessie, Ethiopia');
        $bio = self::cleanText($data['bio'] ?? 'I am a 4th-year Software Engineering student at Wollo University with over 1 year of hands-on experience designing, building, and deploying full-stack software with Laravel, Vue, React, FastAPI, and Flutter.');
        $skills = $data['skills'] ?? ['Laravel 11', 'PHP', 'Python', 'FastAPI', 'Vue 3', 'React 18', 'Flutter', 'MySQL', 'Docker'];
        $experiences = $data['experiences'] ?? [];
        $education = $data['education'] ?? [];

        // Page geometry: A4 (595.28 x 841.89 pt)
        $w = 595.28;
        $h = 841.89;
        $left = 40.0;
        $right = $w - 40.0;
        $contentW = $right - $left;

        $stream = "";

        // Background Accent / Top Header Accent Bar
        $stream .= "0.024 0.714 0.831 rg\n"; // Cyan color
        $stream .= sprintf("%.2f %.2f %.2f %.2f re f\n", $left, $h - 28.0, $contentW, 4.0);

        // Header: Developer Name
        $y = $h - 60.0;
        $stream .= "0.06 0.09 0.16 rg\n"; // Dark slate
        $stream .= "BT /F1 22 Tf\n";
        $stream .= sprintf("%.2f %.2f Td (%s) Tj\n", $left, $y, self::escapePdf($name));
        $stream .= "ET\n";

        // Tagline / Role
        $y -= 16.0;
        $stream .= "0.024 0.600 0.700 rg\n"; // Cyan-dark
        $stream .= "BT /F1 10 Tf\n";
        $stream .= sprintf("%.2f %.2f Td (%s) Tj\n", $left, $y, self::escapePdf(strtoupper($tagline)));
        $stream .= "ET\n";

        // Contact Info Line
        $y -= 15.0;
        $contactStr = sprintf("%s  |  %s  |  %s  |  %s", $location, $email, $github, $linkedin);
        $stream .= "0.35 0.40 0.50 rg\n"; // Slate grey
        $stream .= "BT /F2 7.5 Tf\n";
        $stream .= sprintf("%.2f %.2f Td (%s) Tj\n", $left, $y, self::escapePdf($contactStr));
        $stream .= "ET\n";

        // Thin divider
        $y -= 10.0;
        $stream .= "0.85 0.88 0.92 RG 0.75 w\n";
        $stream .= sprintf("%.2f %.2f m %.2f %.2f l S\n", $left, $y, $right, $y);

        // Section: Professional Summary
        $y -= 18.0;
        $stream .= self::drawSectionHeader($left, $y, "PROFESSIONAL SUMMARY");
        $y -= 14.0;
        $bioLines = self::wrapText($bio, 95);
        $stream .= "0.20 0.24 0.32 rg\n";
        $stream .= "BT /F2 9 Tf 13 TL\n";
        $stream .= sprintf("%.2f %.2f Td\n", $left, $y);
        foreach ($bioLines as $idx => $line) {
            $stream .= sprintf("(%s) %s\n", self::escapePdf($line), $idx === 0 ? "Tj" : "'");
        }
        $stream .= "ET\n";
        $y -= (count($bioLines) * 13.0) + 8.0;

        // Section: Technical Expertise
        $stream .= self::drawSectionHeader($left, $y, "CORE TECHNICAL EXPERTISE");
        $y -= 14.0;
        $skillChunks = array_chunk($skills, 4);
        $stream .= "0.15 0.18 0.25 rg\n";
        $stream .= "BT /F2 8.5 Tf 12 TL\n";
        $stream .= sprintf("%.2f %.2f Td\n", $left, $y);
        foreach ($skillChunks as $idx => $chunk) {
            $chunkLine = "[*]  " . implode("   |   [*]  ", $chunk);
            $stream .= sprintf("(%s) %s\n", self::escapePdf($chunkLine), $idx === 0 ? "Tj" : "'");
        }
        $stream .= "ET\n";
        $y -= (count($skillChunks) * 12.0) + 8.0;

        // Section: Career Experience
        if (!empty($experiences)) {
            $stream .= self::drawSectionHeader($left, $y, "PROFESSIONAL WORK EXPERIENCE");
            $y -= 16.0;

            foreach ($experiences as $exp) {
                if ($y < 120.0) break; // Avoid bottom clipping

                $role = self::cleanText($exp['role_title'] ?? 'Software Engineer');
                $company = self::cleanText($exp['institution'] ?? 'Tech Enterprise');
                $period = self::cleanText($exp['period'] ?? 'Recent');
                $desc = self::cleanText($exp['description'] ?? '');

                // Role & Period
                $stream .= "0.08 0.12 0.20 rg\n";
                $stream .= "BT /F1 9.5 Tf\n";
                $stream .= sprintf("%.2f %.2f Td (%s - %s) Tj\n", $left, $y, self::escapePdf($role), self::escapePdf($company));
                $stream .= "ET\n";

                // Period on Right
                $stream .= "0.40 0.45 0.55 rg\n";
                $stream .= "BT /F3 8.5 Tf\n";
                $stream .= sprintf("%.2f %.2f Td (%s) Tj\n", $right - 100.0, $y, self::escapePdf($period));
                $stream .= "ET\n";

                $y -= 12.0;

                if (!empty($desc)) {
                    $paragraphs = array_filter(array_map('trim', explode("\n", $desc)));
                    foreach ($paragraphs as $para) {
                        $descLines = self::wrapText(ltrim($para, "-* "), 96);
                        $stream .= "0.28 0.32 0.40 rg\n";
                        $stream .= "BT /F2 8.5 Tf 11.5 TL\n";
                        $stream .= sprintf("%.2f %.2f Td\n", $left + 8.0, $y);
                        foreach ($descLines as $lIdx => $dLine) {
                            $bullet = ($lIdx === 0) ? "- " : "  ";
                            $stream .= sprintf("(%s%s) %s\n", $bullet, self::escapePdf($dLine), $lIdx === 0 ? "Tj" : "'");
                        }
                        $stream .= "ET\n";
                        $y -= (count($descLines) * 11.5) + 3.0;
                    }
                    $y -= 3.0;
                } else {
                    $y -= 6.0;
                }
            }
        }

        // Section: Education
        if (!empty($education) && $y > 100.0) {
            $stream .= self::drawSectionHeader($left, $y, "EDUCATION & QUALIFICATIONS");
            $y -= 15.0;

            foreach ($education as $edu) {
                if ($y < 70.0) break;

                $degree = self::cleanText($edu['role_title'] ?? 'Computer Science');
                $school = self::cleanText($edu['institution'] ?? 'University');
                $period = self::cleanText($edu['period'] ?? '');
                $desc = self::cleanText($edu['description'] ?? '');

                $stream .= "0.08 0.12 0.20 rg\n";
                $stream .= "BT /F1 9.5 Tf\n";
                $stream .= sprintf("%.2f %.2f Td (%s - %s) Tj\n", $left, $y, self::escapePdf($degree), self::escapePdf($school));
                $stream .= "ET\n";

                if (!empty($period)) {
                    $stream .= "0.40 0.45 0.55 rg\n";
                    $stream .= "BT /F3 8.5 Tf\n";
                    $stream .= sprintf("%.2f %.2f Td (%s) Tj\n", $right - 90.0, $y, self::escapePdf($period));
                    $stream .= "ET\n";
                }

                $y -= 12.0;

                if (!empty($desc)) {
                    $descLines = self::wrapText($desc, 98);
                    $stream .= "0.28 0.32 0.40 rg\n";
                    $stream .= "BT /F2 8.5 Tf 11 TL\n";
                    $stream .= sprintf("%.2f %.2f Td\n", $left + 8.0, $y);
                    foreach ($descLines as $lIdx => $dLine) {
                        $stream .= sprintf("(%s) %s\n", self::escapePdf($dLine), $lIdx === 0 ? "Tj" : "'");
                    }
                    $stream .= "ET\n";
                    $y -= (count($descLines) * 11.0) + 4.0;
                }
            }
        }

        // Footer Banner
        $stream .= "0.85 0.88 0.92 RG 0.5 w\n";
        $stream .= sprintf("%.2f 32.00 m %.2f 32.00 l S\n", $left, $right);
        $stream .= "0.45 0.50 0.60 rg\n";
        $stream .= "BT /F2 7.5 Tf\n";
        $stream .= sprintf("%.2f 22.00 Td (Verified Portfolio Resume  |  Generated automatically from verified MySQL database architecture) Tj\n", $left);
        $stream .= "ET\n";

        // Assemble PDF 1.4 Object Graph
        $objs = [];
        $objs[1] = "<</Type/Catalog/Pages 2 0 R>>";
        $objs[2] = "<</Type/Pages/Kids[3 0 R]/Count 1>>";
        $objs[3] = sprintf("<</Type/Page/Parent 2 0 R/MediaBox[0 0 %.2f %.2f]/Resources<</Font<</F1 4 0 R/F2 5 0 R/F3 6 0 R>>>>/Contents 7 0 R>>", $w, $h);
        $objs[4] = "<</Type/Font/Subtype/Type1/BaseFont/Helvetica-Bold/Encoding/WinAnsiEncoding>>";
        $objs[5] = "<</Type/Font/Subtype/Type1/BaseFont/Helvetica/Encoding/WinAnsiEncoding>>";
        $objs[6] = "<</Type/Font/Subtype/Type1/BaseFont/Helvetica-Oblique/Encoding/WinAnsiEncoding>>";
        $objs[7] = sprintf("<</Length %d>>\nstream\n%sendstream", strlen($stream), $stream);

        $out = "%PDF-1.4\n";
        $offsets = [];
        for ($i = 1; $i <= 7; $i++) {
            $offsets[$i] = strlen($out);
            $out .= sprintf("%d 0 obj\n%s\nendobj\n", $i, $objs[$i]);
        }

        $xrefOffset = strlen($out);
        $out .= "xref\n0 8\n";
        $out .= "0000000000 65535 f \n";
        for ($i = 1; $i <= 7; $i++) {
            $out .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }

        $out .= "trailer\n<</Size 8/Root 1 0 R>>\n";
        $out .= "startxref\n" . $xrefOffset . "\n%%EOF\n";

        return $out;
    }

    private static function drawSectionHeader(float $left, float $y, string $title): string
    {
        $s = "";
        // Section Title
        $s .= "0.024 0.600 0.700 rg\n";
        $s .= "BT /F1 10.5 Tf\n";
        $s .= sprintf("%.2f %.2f Td (%s) Tj\n", $left, $y, self::escapePdf($title));
        $s .= "ET\n";
        // Accent Underline
        $yLine = $y - 3.5;
        $s .= "0.024 0.714 0.831 RG 1.5 w\n";
        $s .= sprintf("%.2f %.2f m %.2f %.2f l S\n", $left, $yLine, $left + 140.0, $yLine);
        $s .= "0.88 0.90 0.94 RG 0.5 w\n";
        $s .= sprintf("%.2f %.2f m 555.28 %.2f l S\n", $left + 142.0, $yLine, $yLine);
        return $s;
    }

    private static function escapePdf(string $text): string
    {
        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $text);
    }

    private static function cleanText(string $text): string
    {
        // Convert non-ASCII or fancy characters to clean ASCII printable characters for PDF Standard 14 fonts
        $text = str_replace(["\r\n", "\r"], "\n", $text);
        $text = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text);
        $text = preg_replace('/[^\x20-\x7E\n]/', ' ', $text);
        return trim($text);
    }

    private static function wrapText(string $text, int $maxChars = 90): array
    {
        $words = preg_split('/\s+/', $text);
        $lines = [];
        $current = '';

        foreach ($words as $word) {
            if ($word === '') continue;
            if ($current === '') {
                $current = $word;
            } elseif (strlen($current . ' ' . $word) <= $maxChars) {
                $current .= ' ' . $word;
            } else {
                $lines[] = $current;
                $current = $word;
            }
        }

        if ($current !== '') {
            $lines[] = $current;
        }

        return $lines;
    }
}
