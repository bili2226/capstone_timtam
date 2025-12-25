<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sparepart;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        $totalSpareparts = Sparepart::count();
        $totalStock = Sparepart::sum('stock');
        
        // Calculate total value: sum(stock * price)
        $totalValue = Sparepart::all()->sum(function($item) {
            return $item->stock * $item->price;
        });

        // Group by category for breakdown
        $categories = Sparepart::select('category', DB::raw('count(*) as count'))
            ->groupBy('category')
            ->get();

        return view('reports.index', compact('totalSpareparts', 'totalStock', 'totalValue', 'categories'));
    }
    public function exportWord(Request $request)
    {
        // ---------------------------------------------------------
        // Check System Requirements
        // ---------------------------------------------------------
        if (!class_exists('ZipArchive')) {
            return back()->withErrors(['error' => 'Extension PHP "Zip" belum aktif. Mohon aktifkan "extension=zip" di php.ini Anda.']);
        }
        if (!extension_loaded('gd')) {
            return back()->withErrors(['error' => 'Extension PHP "GD" belum aktif. Mohon aktifkan "extension=gd" di php.ini Anda agar gambar grafik muncul.']);
        }

        $totalSpareparts = Sparepart::count();
        $totalStock = Sparepart::sum('stock');
        
        // Calculate total value
        $totalValue = Sparepart::all()->sum(function($item) {
            return $item->stock * $item->price;
        });

        // Group by category
        $categories = Sparepart::select('category', DB::raw('count(*) as count'))
            ->groupBy('category')
            ->get();
            
        // ---------------------------------------------------------
        // Create PHPWord Object
        // ---------------------------------------------------------
        $phpWord = new \PhpOffice\PhpWord\PhpWord();
        $section = $phpWord->addSection();

        // 1. Title
        $section->addText('Laporan Inventaris', ['size' => 16, 'bold' => true], ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]);
        $section->addText('Dibuat Pada: ' . date('d F Y'), ['size' => 10, 'italic' => true], ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]);
        $section->addTextBreak(1);

        // 2. Summary Table
        $section->addText('Ringkasan Inventaris', ['size' => 12, 'bold' => true]);
        $tableStyle = ['borderSize' => 6, 'borderColor' => '000000', 'cellMargin' => 80];
        $phpWord->addTableStyle('SummaryTable', $tableStyle);
        $table = $section->addTable('SummaryTable');
        
        $table->addRow();
        $table->addCell(5000)->addText('Total Item Sparepart');
        $table->addCell(4000)->addText((string)$totalSpareparts);
        
        $table->addRow();
        $table->addCell(5000)->addText('Total Stok');
        $table->addCell(4000)->addText((string)$totalStock);

        $table->addRow();
        $table->addCell(5000)->addText('Nilai Inventaris');
        $table->addCell(4000)->addText('Rp ' . number_format($totalValue, 0, ',', '.'));
        
        $section->addTextBreak(1);

        // 3. Chart Image
        $section->addText('Grafik Kategori', ['size' => 12, 'bold' => true]);
        
        if ($request->filled('chart_image')) {
            try {
                $base64 = $request->input('chart_image');
                $image_parts = explode(";base64,", $base64);
                $image_base64 = base64_decode($image_parts[1]);
                
                // Temp file for PHPWord to read (it needs a physical file path)
                $tempFile = sys_get_temp_dir() . '/chart_' . uniqid() . '.png';
                file_put_contents($tempFile, $image_base64);
                
                // Add Image
                $section->addImage($tempFile, [
                    'width' => 450,
                    'height' => 250,
                    'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER
                ]);
                
            } catch (\Exception $e) {
                $section->addText('Gagal memuat gambar grafik: ' . $e->getMessage(), ['color' => 'FF0000']);
            }
        }

        $section->addTextBreak(1);

        // 4. Categories Table
        $section->addText('Detail Kategori', ['size' => 12, 'bold' => true]);
        $tablecat = $section->addTable('SummaryTable');
        
        // Header
        $tablecat->addRow();
        $tablecat->addCell(5000, ['bgColor' => 'f2f2f2'])->addText('Kategori', ['bold' => true]);
        $tablecat->addCell(4000, ['bgColor' => 'f2f2f2'])->addText('Jumlah Item', ['bold' => true]);

        foreach ($categories as $cat) {
            $tablecat->addRow();
            $tablecat->addCell(5000)->addText($cat->category);
            $tablecat->addCell(4000)->addText((string)$cat->count);
        }

        // Save
        $objWriter = \PhpOffice\PhpWord\IOFactory::createWriter($phpWord, 'Word2007');
        $fileName = 'Laporan_Inventaris_'.date('Y-m-d').'.docx';
        $tempDoc = sys_get_temp_dir() . '/' . $fileName;
        $objWriter->save($tempDoc);

        return response()->download($tempDoc, $fileName)->deleteFileAfterSend(true);
    }
}
