<?php

namespace App\Services;

use InvalidArgumentException;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class SmartImportCalculator
{
    private const ALTERNATIVES = [
        'A1' => 'Kue Nastar',
        'A2' => 'Kue Putri Salju',
        'A3' => 'Kue Sagu Keju',
    ];

    private const CRITERIA = [
        'C1' => ['name' => 'Kualitas Rasa', 'weight' => 0.40, 'type' => 'Benefit'],
        'C2' => ['name' => 'Porsi', 'weight' => 0.15, 'type' => 'Benefit'],
        'C3' => ['name' => 'Kualitas Bahan', 'weight' => 0.20, 'type' => 'Benefit'],
        'C4' => ['name' => 'Keterjangkauan Harga', 'weight' => 0.25, 'type' => 'Cost'],
    ];

    public static function alternatives(): array
    {
        return self::ALTERNATIVES;
    }

    public static function criteria(): array
    {
        return self::CRITERIA;
    }

    public static function averageScores(array $respondentScores): array
    {
        if ($respondentScores === []) {
            throw new InvalidArgumentException('Tidak ada nilai responden untuk dirata-ratakan.');
        }

        $averages = array_fill_keys(array_keys(self::ALTERNATIVES), 0.0);
        foreach ($respondentScores as $scores) {
            foreach (array_keys(self::ALTERNATIVES) as $alternativeCode) {
                if (! isset($scores[$alternativeCode]) || ! is_numeric($scores[$alternativeCode])) {
                    throw new InvalidArgumentException(
                        "Nilai akhir untuk alternatif {$alternativeCode} tidak tersedia."
                    );
                }

                $averages[$alternativeCode] += (float) $scores[$alternativeCode];
            }
        }

        foreach ($averages as $alternativeCode => $total) {
            $averages[$alternativeCode] = $total / count($respondentScores);
        }

        return $averages;
    }

    public function readRespondents(Worksheet $sheet): array
    {
        $respondents = [];

        for ($row = 2; $row <= $sheet->getHighestDataRow(); $row++) {
            $cells = $sheet->rangeToArray("A{$row}:M{$row}", null, true, true, false)[0];

            if (collect($cells)->every(fn ($value) => $value === null || trim((string) $value) === '')) {
                continue;
            }

            $name = trim((string) ($cells[0] ?? ''));
            if ($name === '') {
                throw new InvalidArgumentException("Nama responden wajib diisi pada baris Excel {$row} kolom A.");
            }

            $ratings = [];
            foreach (array_keys(self::ALTERNATIVES) as $alternativeIndex => $alternativeCode) {
                $ratings[$alternativeCode] = [];
                foreach (array_keys(self::CRITERIA) as $criterionIndex => $criterionCode) {
                    $columnIndex = 1 + ($alternativeIndex * 4) + $criterionIndex;
                    $ratings[$alternativeCode][$criterionCode] = $this->convertScore(
                        $cells[$columnIndex] ?? null,
                        $row,
                        $columnIndex + 1
                    );
                }
            }

            $calculation = $this->calculateRespondent($ratings);
            $respondents[] = [
                'respondent_name' => $name,
                'ratings' => $ratings,
                'utilities' => $calculation['utilities'],
                'scores' => $calculation['scores'],
            ];
        }

        if ($respondents === []) {
            throw new InvalidArgumentException('File Excel belum memiliki data responden pada baris ke-2 dan seterusnya.');
        }

        return $respondents;
    }

    public function applyDetailedScores(array $respondents, Worksheet $sheet): array
    {
        $headerRow = null;
        for ($row = 1; $row <= min($sheet->getHighestDataRow(), 20); $row++) {
            if (
                $this->normalizeText($sheet->getCell("C{$row}")->getValue()) === 'namaresponden'
                && $this->normalizeText($sheet->getCell("D{$row}")->getValue()) === 'alternatif'
                && $this->normalizeText($sheet->getCell("I{$row}")->getValue()) === 'u'
            ) {
                $headerRow = $row;
                break;
            }
        }

        if ($headerRow === null) {
            throw new InvalidArgumentException('Format sheet Perhitungan nilai akhir tidak sesuai.');
        }

        $firstDataRow = $headerRow + 1;
        $expectedLastRow = $firstDataRow + (count($respondents) * count(self::ALTERNATIVES)) - 1;
        if ($sheet->getHighestDataRow() < $expectedLastRow) {
            throw new InvalidArgumentException('Jumlah rincian pada sheet Perhitungan nilai akhir tidak sesuai dengan jumlah responden.');
        }

        $alternativeCodes = array_keys(self::ALTERNATIVES);
        $criterionCodes = array_keys(self::CRITERIA);
        $contributionColumns = ['E', 'F', 'G', 'H'];

        foreach ($respondents as $respondentIndex => &$respondent) {
            foreach ($alternativeCodes as $alternativeIndex => $alternativeCode) {
                $row = $firstDataRow + ($respondentIndex * count(self::ALTERNATIVES)) + $alternativeIndex;
                $actualAlternative = $this->normalizeText($sheet->getCell("D{$row}")->getValue());
                $expectedAlternative = $this->normalizeText(self::ALTERNATIVES[$alternativeCode]);

                if ($actualAlternative !== $expectedAlternative) {
                    throw new InvalidArgumentException(
                        "Urutan alternatif pada sheet Perhitungan nilai akhir tidak sesuai di baris Excel {$row}."
                    );
                }

                $respondentUtilities = [];
                foreach ($criterionCodes as $criterionIndex => $criterionCode) {
                    $column = $contributionColumns[$criterionIndex];
                    $contribution = $this->parseDecimal(
                        $sheet->getCell("{$column}{$row}")->getValue(),
                        $row,
                        $column
                    );
                    $weight = self::CRITERIA[$criterionCode]['weight'];
                    $utility = $contribution / $weight;

                    if ($utility < 0 || $utility > 1.001) {
                        throw new InvalidArgumentException(
                            "Kontribusi pada baris Excel {$row} kolom {$column} berada di luar rentang SMART."
                        );
                    }

                    $respondentUtilities[$criterionCode] = $utility;
                }

                $score = $this->parseDecimal($sheet->getCell("I{$row}")->getValue(), $row, 'I');
                if ($score < 0 || $score > 1.001) {
                    throw new InvalidArgumentException(
                        "Nilai akhir pada baris Excel {$row} kolom I berada di luar rentang SMART."
                    );
                }

                $respondent['utilities'][$alternativeCode] = $respondentUtilities;
                $respondent['scores'][$alternativeCode] = $score;
            }
        }
        unset($respondent);

        return $respondents;
    }

    public function convertScore(mixed $value, int $row, int $column): int
    {
        $columnName = Coordinate::stringFromColumnIndex($column);

        if (is_numeric($value)) {
            $score = (float) $value;
            if ($score >= 1 && $score <= 5 && floor($score) === $score) {
                return (int) $score;
            }
        } elseif (is_string($value)) {
            $normalized = strtolower(trim($value));
            $normalized = preg_replace('/[^a-z0-9]/', '', $normalized);
            $scores = [
                'sangatbaik' => 5,
                'baik' => 4,
                'cukup' => 3,
                'rendah' => 2,
                'sangatrendah' => 1,
            ];

            if (isset($scores[$normalized])) {
                return $scores[$normalized];
            }
        }

        throw new InvalidArgumentException(
            "Nilai pada baris Excel {$row} kolom {$columnName} tidak valid. Gunakan skala 1-5 atau Sangat Baik, Baik, Cukup, Rendah, Sangat Rendah."
        );
    }

    public function calculateRespondent(array $ratings): array
    {
        $utilities = [];
        $scores = [];

        foreach (array_keys(self::CRITERIA) as $criterionCode) {
            $criterionValues = array_map(
                fn ($alternativeCode) => $ratings[$alternativeCode][$criterionCode],
                array_keys(self::ALTERNATIVES)
            );
            $minimum = min($criterionValues);
            $maximum = max($criterionValues);

            foreach (array_keys(self::ALTERNATIVES) as $alternativeCode) {
                $value = $ratings[$alternativeCode][$criterionCode];
                $utilities[$alternativeCode][$criterionCode] = $maximum === $minimum
                    ? 0.0
                    : (float) (self::CRITERIA[$criterionCode]['type'] === 'Cost'
                        ? ($maximum - $value) / ($maximum - $minimum)
                        : ($value - $minimum) / ($maximum - $minimum));
            }
        }

        foreach (array_keys(self::ALTERNATIVES) as $alternativeCode) {
            $scores[$alternativeCode] = array_sum(array_map(
                fn ($criterionCode) => self::CRITERIA[$criterionCode]['weight']
                    * $utilities[$alternativeCode][$criterionCode],
                array_keys(self::CRITERIA)
            ));
        }

        return compact('utilities', 'scores');
    }

    private function parseDecimal(mixed $value, int $row, string $column): float
    {
        if (is_numeric($value)) {
            return (float) $value;
        }

        $normalized = preg_replace('/\s+/', '', trim((string) $value));
        if (str_contains($normalized, '=')) {
            $parts = explode('=', $normalized);
            $normalized = end($parts);
        }
        $normalized = str_replace(',', '.', $normalized);

        if (! is_numeric($normalized)) {
            throw new InvalidArgumentException(
                "Nilai rincian pada baris Excel {$row} kolom {$column} tidak valid."
            );
        }

        return (float) $normalized;
    }

    private function normalizeText(mixed $value): string
    {
        return preg_replace('/[^a-z0-9]/', '', strtolower(trim((string) $value)));
    }
}
