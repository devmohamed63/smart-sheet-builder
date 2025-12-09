<?php

namespace App\Http\Controllers;

use App\Models\Sheet;
use App\Exports\SheetExport;
use App\Imports\SheetImport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;

class SheetController extends Controller
{
    /**
     * Display a listing of all sheets.
     */
    public function index(Request $request)
    {
        $query = Sheet::where('user_id', Auth::id())
            ->select('id', 'title', 'description', 'created_at', 'updated_at', 'user_id'); // Select only needed columns
        
        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('id', 'like', "%{$search}%");
            });
        }
        
        // Sorting
        $sortBy = $request->get('sort_by', 'updated_at');
        $sortOrder = $request->get('sort_order', 'desc');
        
        if ($sortBy === 'title') {
            $query->orderBy('title', $sortOrder);
        } elseif ($sortBy === 'created_at') {
            $query->orderBy('created_at', $sortOrder);
        } else {
            $query->orderBy('updated_at', $sortOrder);
        }
        
        $perPage = min($request->get('per_page', 10), 100); // Limit max per page
        $sheets = $query->paginate($perPage)->withQueryString();
        return view('sheets.index', compact('sheets'));
    }

    /**
     * Show the form for creating a new sheet.
     */
    public function create()
    {
        return view('sheets.create');
    }

    /**
     * Show the form for importing an Excel file.
     */
    public function showImportForm()
    {
        return view('sheets.import');
    }

    /**
     * Import an Excel file and create a new sheet.
     */
    public function import(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'file' => 'required|mimes:xlsx,xls,csv|max:10240', // 10MB max
            'title' => 'nullable|string|max:255',
            'direction' => 'required|in:rtl,ltr',
        ]);

        if ($validator->fails()) {
            return redirect()->route('sheets.import')
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $file = $request->file('file');
            $import = new SheetImport();
            $data = Excel::toArray($import, $file);
            
            if (empty($data) || empty($data[0])) {
                return redirect()->route('sheets.import')
                    ->withErrors(['file' => 'The Excel file is empty or could not be read.'])
                    ->withInput();
            }

            $sheetData = $data[0];
            
            if (empty($sheetData)) {
                return redirect()->route('sheets.import')
                    ->withErrors(['file' => 'The Excel file is empty.'])
                    ->withInput();
            }
            
            // Get headers from first row
            $firstRow = $sheetData[0];
            $columns = [];
            
            // Extract column names from first row
            foreach ($firstRow as $key => $value) {
                $columnName = is_string($value) ? trim($value) : (string)($value ?? '');
                if (!empty($columnName)) {
                    $columns[] = $columnName;
                } else {
                    // If column name is empty, use a default name
                    $columns[] = 'Column ' . (count($columns) + 1);
                }
            }

            if (empty($columns)) {
                return redirect()->route('sheets.import')
                    ->withErrors(['file' => 'No valid columns found in the Excel file.'])
                    ->withInput();
            }

            // Process data rows (skip first row as it's the header)
            $processedData = [];
            for ($i = 1; $i < count($sheetData); $i++) {
                $row = $sheetData[$i];
                $rowData = [];
                $hasData = false;
                
                // Ensure row is an array
                if (!is_array($row)) {
                    $row = [$row];
                }
                
                // Process each column
                foreach ($columns as $index => $column) {
                    $value = $row[$index] ?? '';
                    // Convert value to string and trim
                    $value = is_null($value) ? '' : (string)$value;
                    $value = trim($value);
                    $rowData[] = $value;
                    
                    if (!empty($value)) {
                        $hasData = true;
                    }
                }
                
                // Only add row if it has at least one non-empty cell
                if ($hasData) {
                    $processedData[] = $rowData;
                }
            }

            // Create the sheet
            $sheet = Sheet::create([
                'user_id' => Auth::id(),
                'title' => $request->title ?: pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME),
                'description' => 'Imported from ' . $file->getClientOriginalName(),
                'direction' => $request->direction,
                'columns' => $columns,
                'data' => $processedData,
            ]);

            return redirect()->route('sheets.index')
                ->with('success', 'Excel file imported successfully!');
                
        } catch (\Exception $e) {
            return redirect()->route('sheets.import')
                ->withErrors(['file' => 'Error importing file: ' . $e->getMessage()])
                ->withInput();
        }
    }

    /**
     * Build the data entry form based on columns and rows.
     */
    public function build(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'nullable|string|max:255',
            'direction' => 'required|in:rtl,ltr',
            'columns' => 'required|array|min:1',
            'columns.*' => 'required|string|max:255',
            'rows' => 'required|integer|min:1|max:1000',
        ]);

        if ($validator->fails()) {
            return redirect()->route('sheets.create')
                ->withErrors($validator)
                ->withInput();
        }

        // Clean and filter columns
        $columns = array_filter(array_map('trim', $request->columns));
        
        if (empty($columns)) {
            return redirect()->route('sheets.create')
                ->withErrors(['columns' => 'At least one column is required.'])
                ->withInput();
        }

        $title = $request->title;
        $description = $request->description;
        $direction = $request->direction;
        $rows = (int) $request->rows;

        return view('sheets.build', compact('title', 'description', 'direction', 'columns', 'rows'));
    }

    /**
     * Store a newly created sheet in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:1000',
            'direction' => 'required|in:rtl,ltr',
            'columns' => 'required|array|min:1',
            'columns.*' => 'required|string|max:255',
            'data' => 'nullable|array',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Clean empty rows (remove rows where all cells are empty)
        $data = $request->data ?? [];
        $cleanedData = [];
        
        foreach ($data as $row) {
            $rowValues = array_values($row);
            // Check if row has at least one non-empty value
            if (!empty(array_filter($rowValues, function($value) {
                return trim($value) !== '';
            }))) {
                $cleanedData[] = $row;
            }
        }

        $sheet = Sheet::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'description' => $request->description,
            'direction' => $request->direction,
            'columns' => $request->columns,
            'data' => $cleanedData,
        ]);

        return redirect()->route('sheets.index')
            ->with('success', 'Sheet created successfully! You can now edit or export it.');
    }

    /**
     * Display the specified sheet.
     */
    public function show($id)
    {
        $sheet = Sheet::where('user_id', Auth::id())->findOrFail($id);
        return view('sheets.show', compact('sheet'));
    }

    /**
     * Show the form for editing the specified sheet.
     */
    public function edit($id)
    {
        $sheet = Sheet::where('user_id', Auth::id())->findOrFail($id);
        return view('sheets.edit', compact('sheet'));
    }

    /**
     * Update the specified sheet in storage.
     */
    public function update(Request $request, $id)
    {
        $sheet = Sheet::where('user_id', Auth::id())->findOrFail($id);

        $validator = Validator::make($request->all(), [
            'title' => 'nullable|string|max:255',
            'direction' => 'required|in:rtl,ltr',
            'columns' => 'required|array|min:1',
            'columns.*' => 'required|string|max:255',
            'data' => 'nullable|array',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Clean empty rows
        $data = $request->data ?? [];
        $cleanedData = [];
        
        foreach ($data as $row) {
            $rowValues = array_values($row);
            if (!empty(array_filter($rowValues, function($value) {
                return trim($value) !== '';
            }))) {
                $cleanedData[] = $row;
            }
        }

        $sheet->update([
            'title' => $request->title,
            'direction' => $request->direction,
            'columns' => $request->columns,
            'data' => $cleanedData,
        ]);

        return redirect()->route('sheets.edit', $sheet->id)
            ->with('success', 'Sheet updated successfully!');
    }

    /**
     * Auto-save the specified sheet (AJAX endpoint).
     */
    public function autosave(Request $request, $id)
    {
        $sheet = Sheet::where('user_id', Auth::id())->findOrFail($id);

        $validator = Validator::make($request->all(), [
            'title' => 'nullable|string|max:255',
            'direction' => 'required|in:rtl,ltr',
            'columns' => 'required|array|min:1',
            'columns.*' => 'required|string|max:255',
            'data' => 'nullable|array',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        // Clean empty rows
        $data = $request->data ?? [];
        $cleanedData = [];
        
        foreach ($data as $row) {
            $rowValues = array_values($row);
            if (!empty(array_filter($rowValues, function($value) {
                return trim($value) !== '';
            }))) {
                $cleanedData[] = $row;
            }
        }

        $sheet->update([
            'title' => $request->title,
            'direction' => $request->direction,
            'columns' => $request->columns,
            'data' => $cleanedData,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Auto-saved successfully',
            'updated_at' => $sheet->updated_at->format('M d, Y H:i')
        ]);
    }

    /**
     * Export the specified sheet to Excel.
     */
    public function export($id)
    {
        $sheet = Sheet::where('user_id', Auth::id())->findOrFail($id);
        
        // Create a clean filename from the sheet title
        $title = $sheet->title ?: 'Sheet_' . $sheet->id;
        $cleanTitle = $this->sanitizeFilename($title);
        $fileName = $cleanTitle . '_' . date('Y-m-d_His') . '.xlsx';
        
        return Excel::download(new SheetExport($sheet), $fileName);
    }

    /**
     * Remove the specified sheet from storage.
     */
    public function destroy($id)
    {
        $sheet = Sheet::where('user_id', Auth::id())->findOrFail($id);
        $sheet->delete();

        return redirect()->route('sheets.index')
            ->with('success', 'Sheet deleted successfully!');
    }

    /**
     * Duplicate/Copy a sheet.
     */
    public function duplicate($id)
    {
        $originalSheet = Sheet::where('user_id', Auth::id())->findOrFail($id);
        
        $newSheet = Sheet::create([
            'user_id' => Auth::id(),
            'title' => ($originalSheet->title ?: 'Untitled') . ' (Copy)',
            'description' => $originalSheet->description,
            'direction' => $originalSheet->direction,
            'columns' => $originalSheet->columns,
            'data' => $originalSheet->data,
        ]);

        return redirect()->route('sheets.index')
            ->with('success', 'Sheet duplicated successfully!');
    }

    /**
     * Bulk delete sheets.
     */
    public function bulkDelete(Request $request)
    {
        $request->validate([
            'sheet_ids' => 'required|array',
            'sheet_ids.*' => 'exists:sheets,id',
        ]);

        $deletedCount = Sheet::where('user_id', Auth::id())
            ->whereIn('id', $request->sheet_ids)
            ->delete();

        return redirect()->route('sheets.index')
            ->with('success', "{$deletedCount} sheet(s) deleted successfully!");
    }

    /**
     * Export sheet to CSV.
     */
    public function exportCsv($id)
    {
        $sheet = Sheet::where('user_id', Auth::id())->findOrFail($id);
        
        // Create a clean filename from the sheet title
        $title = $sheet->title ?: 'Sheet_' . $sheet->id;
        $cleanTitle = $this->sanitizeFilename($title);
        $fileName = $cleanTitle . '_' . date('Y-m-d_His') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
        ];

        $columns = $sheet->columns ?? [];
        $data = $sheet->data ?? [];
        $direction = $sheet->direction ?? 'rtl';
        $originalColumns = $columns;

        // Reverse if RTL
        if ($direction === 'rtl') {
            $columns = array_reverse($columns);
        }

        $callback = function() use ($columns, $data, $direction, $originalColumns) {
            $file = fopen('php://output', 'w');
            
            // Add BOM for UTF-8
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Write headers
            fputcsv($file, $columns);
            
            // Write data
            foreach ($data as $row) {
                $formattedRow = [];
                foreach ($originalColumns as $index => $column) {
                    $formattedRow[] = $row[$index] ?? '';
                }
                
                if ($direction === 'rtl') {
                    $formattedRow = array_reverse($formattedRow);
                }
                
                fputcsv($file, $formattedRow);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Sanitize filename to remove invalid characters
     */
    private function sanitizeFilename($filename)
    {
        // Remove or replace invalid characters for filenames
        $filename = str_replace(['/', '\\', ':', '*', '?', '"', '<', '>', '|'], '_', $filename);
        
        // Remove extra spaces and trim
        $filename = trim(preg_replace('/\s+/', '_', $filename));
        
        // Limit length to avoid filesystem issues
        if (strlen($filename) > 100) {
            $filename = mb_substr($filename, 0, 100, 'UTF-8');
        }
        
        // Ensure filename is not empty
        if (empty($filename)) {
            $filename = 'Untitled_Sheet';
        }
        
        return $filename;
    }
}
