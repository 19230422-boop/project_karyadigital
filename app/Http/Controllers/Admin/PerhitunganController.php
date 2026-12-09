<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SmartImport;
use App\Services\SmartImportCalculator;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use PhpOffice\PhpSpreadsheet\Exception as SpreadsheetException;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class PerhitunganController extends Controller
{
    public function index()
    {
        $import = SmartImport::with('responses')->latest('id')->first();

        return view('admin.perhitungan.index', [
            'criteria' => SmartImportCalculator::criteria(),
            'alternatives' => SmartImportCalculator::alternatives(),
            'import' => $import,
        ]);
    }

    public function upload(Request $request, SmartImportCalculator $calculator)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls', 'max:10240'],
        ]);

        try {
            $reader = IOFactory::createReaderForFile($request->file('file')->getRealPath());
            $reader->setReadDataOnly(true);
            $spreadsheet = $reader->load($request->file('file')->getRealPath());
            $sheet = $spreadsheet->getSheet(0);
        } catch (SpreadsheetException $exception) {
            throw ValidationException::withMessages([
                'file' => 'File Excel tidak dapat dibaca. Pastikan file .xlsx atau .xls valid.',
            ]);
        }

        $usedManualDetails = false;

        try {
            $respondents = $calculator->readRespondents($sheet);
            $detailedSheet = $spreadsheet->getSheetByName('Perhitungan nilai akhir');
            if ($detailedSheet !== null) {
                $respondents = $calculator->applyDetailedScores($respondents, $detailedSheet);
                $usedManualDetails = true;
            }
        } catch (\InvalidArgumentException $exception) {
            throw ValidationException::withMessages([
                'file' => $exception->getMessage(),
            ]);
        }

        DB::transaction(function () use ($request, $respondents) {
            SmartImport::query()->delete();

            $import = SmartImport::create([
                'filename' => $request->file('file')->getClientOriginalName(),
                'respondent_count' => count($respondents),
            ]);

            foreach ($respondents as $respondent) {
                $import->responses()->create($respondent);
            }
        });

        $message = count($respondents).' responden berhasil diimpor dan dihitung.';
        if ($usedManualDetails) {
            $message .= ' Nilai utilitas dan akhir diambil dari sheet Perhitungan nilai akhir.';
        }

        return redirect()->route('admin.perhitungan.index')->with('success', $message);
    }

    public function reset()
    {
        SmartImport::query()->delete();

        return redirect()->route('admin.perhitungan.index')
            ->with('success', 'Data perhitungan SMART berhasil direset.');
    }

    public function hasil()
    {
        $data = $this->resultData();

        return view('admin.perhitungan.hasil', $data);
    }

    public function pdf()
    {
        $data = $this->resultData();

        if ($data['rankings']->isEmpty()) {
            return redirect()->route('admin.perhitungan.hasil')
                ->with('error', 'Belum ada hasil perhitungan untuk dicetak.');
        }

        return Pdf::loadView('admin.perhitungan.pdf', $data)
            ->setPaper('a4', 'portrait')
            ->download('hasil-perhitungan-smart.pdf');
    }

    public function template()
    {
        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Form Responses 1');
        $sheet->fromArray([[
            'Nama Lengkap Responden',
            'Nastar - C1 Rasa',
            'Nastar - C2 Porsi',
            'Nastar - C3 Bahan',
            'Nastar - C4 Harga',
            'Putri Salju - C1 Rasa',
            'Putri Salju - C2 Porsi',
            'Putri Salju - C3 Bahan',
            'Putri Salju - C4 Harga',
            'Sagu Keju - C1 Rasa',
            'Sagu Keju - C2 Porsi',
            'Sagu Keju - C3 Bahan',
            'Sagu Keju - C4 Harga',
        ]], null, 'A1');
        $sheet->getStyle('A1:M1')->getFont()->setBold(true);
        $sheet->getStyle('A1:M1')->getAlignment()->setWrapText(true);
        $sheet->freezePane('A2');
        $sheet->setAutoFilter('A1:M1');

        return response()->streamDownload(function () use ($spreadsheet) {
            (new Xlsx($spreadsheet))->save('php://output');
        }, 'template-data-smart.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    private function resultData(): array
    {
        $import = SmartImport::with('responses')->latest('id')->first();
        $alternatives = SmartImportCalculator::alternatives();
        $rankings = collect();

        if ($import && $import->responses->isNotEmpty()) {
            $averageScores = SmartImportCalculator::averageScores(
                $import->responses->pluck('scores')->all()
            );

            foreach ($alternatives as $code => $name) {
                $rankings->push([
                    'code' => $code,
                    'name' => $name,
                    'score' => $averageScores[$code],
                ]);
            }

            $rankings = $rankings->sortByDesc('score')->values();
        }

        return compact('import', 'alternatives', 'rankings');
    }
}
