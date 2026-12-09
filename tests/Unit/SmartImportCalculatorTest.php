<?php

namespace Tests\Unit;

use App\Services\SmartImportCalculator;
use InvalidArgumentException;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PHPUnit\Framework\TestCase;

class SmartImportCalculatorTest extends TestCase
{
    public function test_it_converts_likert_text_and_accepts_numeric_values(): void
    {
        $calculator = new SmartImportCalculator;

        $this->assertSame(5, $calculator->convertScore('  + Sangat Baik! ', 2, 2));
        $this->assertSame(2, $calculator->convertScore('Rendah', 2, 3));
        $this->assertSame(4, $calculator->convertScore(4, 2, 4));
    }

    public function test_it_rejects_scores_outside_the_defined_scale(): void
    {
        $calculator = new SmartImportCalculator;

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('baris Excel 8 kolom M');
        $calculator->convertScore('Tidak Tahu', 8, 13);
    }

    public function test_it_reads_the_first_data_row_using_the_13_column_layout(): void
    {
        $sheet = (new Spreadsheet)->getActiveSheet();
        $sheet->fromArray([[
            'Responden 1',
            'Sangat Baik', 'Baik', 'Cukup', 'Rendah',
            5, 4, 3, 2,
            1, 2, 3, 4,
        ]], null, 'A2');

        $respondents = (new SmartImportCalculator)->readRespondents($sheet);

        $this->assertSame('Responden 1', $respondents[0]['respondent_name']);
        $this->assertSame(['C1' => 5, 'C2' => 4, 'C3' => 3, 'C4' => 2], $respondents[0]['ratings']['A1']);
        $this->assertCount(1, $respondents);
    }

    public function test_it_uses_the_manual_detail_sheet_scores_when_present(): void
    {
        $sheet = (new Spreadsheet)->getActiveSheet();
        $sheet->setCellValue('C5', 'Nama Responden');
        $sheet->setCellValue('D5', 'Alternatif');
        $sheet->setCellValue('I5', 'U');

        $rows = [
            ['Kue Nastar', '0,4 x 1 = 0,4', '0,15 x 0 = 0', '0,2 x 0 = 0', '0,25 x 0 = 0', '0,40'],
            ['Kue Putri Salju', '0,4 x 0 = 0', '0,15 x 1 = 0,15', '0,2 x 1 = 0,2', '0,25 x 0 = 0', '0,35'],
            ['Kue Sagu Keju', '0,4 x 1 = 0,4', '0,15 x 0 = 0', '0,2 x 0 = 0', '0,25 x 1 = 0,25', '0,65'],
        ];
        foreach ($rows as $index => [$alternative, $c1, $c2, $c3, $c4, $score]) {
            $row = $index + 6;
            $sheet->setCellValue("C{$row}", 'Tester');
            $sheet->setCellValue("D{$row}", $alternative);
            $sheet->setCellValue("E{$row}", $c1);
            $sheet->setCellValue("F{$row}", $c2);
            $sheet->setCellValue("G{$row}", $c3);
            $sheet->setCellValue("H{$row}", $c4);
            $sheet->setCellValue("I{$row}", $score);
        }

        $respondents = [[
            'respondent_name' => 'Tester',
            'ratings' => [],
            'utilities' => [],
            'scores' => [],
        ]];
        $result = (new SmartImportCalculator)->applyDetailedScores($respondents, $sheet);

        $this->assertSame(0.4, $result[0]['scores']['A1']);
        $this->assertSame(0.35, $result[0]['scores']['A2']);
        $this->assertSame(0.65, $result[0]['scores']['A3']);
        $this->assertSame(1.0, $result[0]['utilities']['A1']['C1']);
    }

    public function test_it_averages_alternative_scores_for_recommendations(): void
    {
        $averages = SmartImportCalculator::averageScores([
            ['A1' => 0.6, 'A2' => 0.7, 'A3' => 0.8],
            ['A1' => 0.8, 'A2' => 0.5, 'A3' => 0.6],
        ]);

        $this->assertSame(0.7, $averages['A1']);
        $this->assertSame(0.6, $averages['A2']);
        $this->assertSame(0.7, $averages['A3']);
    }

    public function test_it_calculates_benefit_and_cost_utilities_with_fixed_weights(): void
    {
        $ratings = [
            'A1' => ['C1' => 1, 'C2' => 1, 'C3' => 1, 'C4' => 1],
            'A2' => ['C1' => 3, 'C2' => 3, 'C3' => 3, 'C4' => 3],
            'A3' => ['C1' => 5, 'C2' => 5, 'C3' => 5, 'C4' => 5],
        ];

        $result = (new SmartImportCalculator)->calculateRespondent($ratings);

        $this->assertSame(0.0, $result['utilities']['A1']['C1']);
        $this->assertSame(0.5, $result['utilities']['A2']['C1']);
        $this->assertSame(1.0, $result['utilities']['A1']['C4']);
        $this->assertSame(0.0, $result['utilities']['A3']['C4']);
        $this->assertEqualsWithDelta(0.25, $result['scores']['A1'], 0.000001);
        $this->assertEqualsWithDelta(0.5, $result['scores']['A2'], 0.000001);
        $this->assertEqualsWithDelta(0.75, $result['scores']['A3'], 0.000001);
    }

    public function test_equal_ratings_for_a_criterion_have_zero_utility(): void
    {
        $ratings = [
            'A1' => ['C1' => 4, 'C2' => 1, 'C3' => 2, 'C4' => 1],
            'A2' => ['C1' => 4, 'C2' => 3, 'C3' => 3, 'C4' => 3],
            'A3' => ['C1' => 4, 'C2' => 5, 'C3' => 5, 'C4' => 5],
        ];

        $result = (new SmartImportCalculator)->calculateRespondent($ratings);

        $this->assertSame(0.0, $result['utilities']['A1']['C1']);
        $this->assertSame(0.0, $result['utilities']['A2']['C1']);
        $this->assertSame(0.0, $result['utilities']['A3']['C1']);
    }
}
