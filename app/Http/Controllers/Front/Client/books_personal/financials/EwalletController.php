<?php

namespace App\Http\Controllers\Front\Client\books_personal\financials;

use App\Model\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use Illuminate\Support\Facades\Input;
use Validator;
use Cookie;
use App\Models\Client\AssesseeEwalletInfo;
use App\Models\Client\EwalletDocument;
use App\Models\Client\EwalletStatement;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class EwalletController extends Controller {

//     public function __construct() {
        
// 		$this->middleware('auth:web');
//     }
	
    // Calculate financial year:
    private function getFinancialYear($date_str) {
        $date = Carbon::parse($date_str);
        $year = $date->year;
        if ($date->month >= 4) {
            return $year . ' - ' . ($year + 1);
        } else {
            return ($year - 1) . ' - ' . $year;
        }
    }

    public function index()
    {
        $wallets = AssesseeEwalletInfo::with('statements.documents')->get();
        return view('clients.books_personal.financials.e_wallet.index', compact('wallets'));
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'wallet_name'          => 'required|string|max:255',
            'linked_mobile'        => 'required|string|max:20',
            'from'                 => 'nullable|date',
            'to'                   => 'nullable|date|after_or_equal:from',
            'association_optional' => 'nullable|string|max:255',
        ]);

        $ewallet = new AssesseeEwalletInfo();
        $ewallet->assessee_id = auth()->id() ?? 1;
        $ewallet->wallet_name = $validated['wallet_name'];
        $ewallet->linked_mobile = $validated['linked_mobile'];
        $ewallet->from_date = $validated['from'] ?? null;
        $ewallet->to_date = $validated['to'] ?? null;
        $ewallet->association_optional = $validated['association_optional'] ?? null;
        $ewallet->is_active = 1;
        $ewallet->save();

        return redirect()
            ->back()
            ->with('success', 'E-Wallet information added successfully!');
    }
    
    public function update(Request $request, $ewallet_sys_id)
    {
        $validated = $request->validate([
            'wallet_name'          => 'required|string|max:255',
            'linked_mobile'        => 'required|string|max:20',
            'from'                 => 'nullable|string',
            'to'                   => 'nullable|string',
            'association_optional' => 'nullable|string|max:255',
        ]);
    
        $wallet = AssesseeEwalletInfo::where('ewallet_sys_id', $ewallet_sys_id)->firstOrFail();
    
        $from_date = $validated['from'] 
            ? Carbon::createFromFormat('d/m/Y', $validated['from'])->format('Y-m-d')
            : null;
    
        $to_date = $validated['to']
            ? Carbon::createFromFormat('d/m/Y', $validated['to'])->format('Y-m-d')
            : null;
    
        $wallet->wallet_name = $validated['wallet_name'];
        $wallet->linked_mobile = $validated['linked_mobile'];
        $wallet->from_date = $from_date;
        $wallet->to_date = $to_date;
        $wallet->association_optional = $validated['association_optional'];
        $wallet->save();
    
        return redirect()->route('financials.ewallet.view', [
            'ewallet_sys_id' => $ewallet_sys_id,
            'assessee_id' => $wallet->assessee_id
        ])->with('success', 'E-Wallet updated successfully!');
    }


    public function Edit($ewallet_sys_id, $assessee_id)
    {
        $wallet = AssesseeEwalletInfo::where('ewallet_sys_id', $ewallet_sys_id)
            ->where('assessee_id', $assessee_id)
            ->firstOrFail();
    
        return view('clients.books_personal.financials.e_wallet.edit', compact('wallet'));
    }


    public function viewTransactions($ewallet_sys_id)
    {
        $wallet = AssesseeEwalletInfo::with(['statements.documents'])
                    ->where('ewallet_sys_id', $ewallet_sys_id)
                    ->firstOrFail();

        $to_date = $wallet->to_date ? Carbon::parse($wallet->to_date) : null;
        $default_fy = $to_date ? $this->getFinancialYear($to_date->toDateString()) : '2025 - 26';
        $fin_year = request('fin_year', $default_fy);

        $fy_parts = explode(' - ', $fin_year);
        $fy_start_year = (int) $fy_parts[0];
        $fy_start = Carbon::create($fy_start_year, 4, 1);
        $fy_end = $fy_start->copy()->addYear()->subDay();

        $wallet_start = $wallet->from_date ? Carbon::parse($wallet->from_date) : null;
        $wallet_end = $wallet->to_date ? Carbon::parse($wallet->to_date) : null;

        $period_start = $fy_start->copy();
        if ($wallet_start && $wallet_start->gt($period_start)) {
            $period_start = $wallet_start;
        }

        $period_end = $fy_end->copy();
        if ($wallet_end && $wallet_end->lt($period_end)) {
            $period_end = $wallet_end;
        }

        $potential_months = [];
        if (!$period_start->gt($period_end)) {
            $fy_month_order = ['April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December', 'January', 'February', 'March'];
            $month_num_map = [
                'January' => 1, 'February' => 2, 'March' => 3, 'April' => 4, 'May' => 5, 'June' => 6,
                'July' => 7, 'August' => 8, 'September' => 9, 'October' => 10, 'November' => 11, 'December' => 12
            ];

            foreach ($fy_month_order as $month_name) {
                $month_num = $month_num_map[$month_name];
                $month_year = ($month_num >= 4) ? $fy_start_year : $fy_start_year + 1;
                $month_start = Carbon::create($month_year, $month_num, 1);
                $month_end = $month_start->copy()->endOfMonth();

                if ($month_start->lte($period_end) && $month_end->gte($period_start)) {
                    $potential_months[] = $month_name;
                }
            }
        }

        // Get existing statements for this wallet and financial year
        $existing_statements = EwalletStatement::where('ewallet_sys_id', $ewallet_sys_id)
            ->where('financial_year', $fin_year)
            ->pluck('period')
            ->toArray();

        $covered_months = [];
        foreach ($existing_statements as $period_string) {
            $months = array_map('trim', explode(',', $period_string));
            $covered_months = array_merge($covered_months, $months);
        }
        $covered_months = array_unique(array_filter($covered_months));

        // Filter out covered months
        $available_months = array_diff($potential_months, $covered_months);
        $available_months = array_values($available_months); // Reindex
    
        return view('clients.books_personal.financials.e_wallet.ewallet_statements', compact(
            'wallet',
            'ewallet_sys_id',
            'fin_year',
            'available_months'
        ));
    }


    public function storeStatement(Request $request)
    {
        $validated = $request->validate([
            'ewallet_sys_id' => 'required|integer',
            'fin_year' => 'required|string|max:20',
            'period' => 'required|array|min:1',
            'period.*.name' => 'required|string',
            'userfile' => 'nullable|array',
            'userfile.*' => 'file|mimes:jpg,png,xls,xlsx,csv,pdf,txt|max:5120',
        ]);
    
        $periodNames = array_column($validated['period'], 'name');
        $periodString = implode(', ', array_unique($periodNames));
    
        $statement = EwalletStatement::create([
            'ewallet_sys_id' => $validated['ewallet_sys_id'],
            'financial_year' => $validated['fin_year'],
            'period' => $periodString,
        ]);
    
        if ($request->hasFile('userfile')) {
            foreach ($request->file('userfile') as $file) {
                $filename = time() . '_' . uniqid() . '_' . $file->getClientOriginalName();
    
                $path = $file->storeAs('e_wallet_docs', $filename, 'public');

                EwalletDocument::create([
                    'statement_id' => $statement->statement_id,
                    'document_name' => $filename,
                    'document_path' => $path,
                ]);
            }
        }
    
        return redirect()->back()->with('success', 'Statement(s) added successfully!');
    }

    public function updateStatement(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'period' => 'required|array|min:1',
                'period.*.name' => 'required|string|max:50'
            ]);
        
            $periodList = collect($validated['period'])->pluck('name')->map('trim')->unique()->implode(', ');
        
            $statement = EwalletStatement::findOrFail($id);
            $statement->update(['period' => $periodList]);
        
            return response()->json(['success' => true, 'message' => 'Statement updated successfully!']);
        } catch (\Exception $e) {
            Log::error('Update Statement Error: ' . $e->getMessage());
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    public function addStatementDocument(Request $request)
    {
        try {
            $validated = $request->validate([
                'ewallet_statement_id' => 'required|integer|exists:ewallet_statements,statement_id',
                'userfile' => 'required|array|min:1',
                'userfile.*' => 'file|mimes:jpg,png,jpeg,xls,xlsx,csv,pdf,txt|max:2048',
            ]);

            $uploadCount = 0;
            $errors = [];
            foreach ($request->file('userfile') as $index => $file) {
                if ($file->isValid()) {
                    $originalName = $file->getClientOriginalName();
                    $extension = $file->getClientOriginalExtension();
                    $filename = time() . '_' . uniqid() . '.' . $extension;
                    $path = $file->storeAs('ewallet_docs', $filename, 'public');

                    EwalletDocument::create([
                        'statement_id' => $validated['ewallet_statement_id'],
                        'document_name' => $originalName,
                        'document_path' => $path,
                    ]);
                    $uploadCount++;
                } else {
                    $errors[] = 'File ' . ($index + 1) . ': ' . $file->getErrorMessage();
                }
            }

            if ($uploadCount > 0) {
                $message = $uploadCount . ' document(s) uploaded successfully!';
                if (!empty($errors)) {
                    $message .= ' Errors: ' . implode('; ', $errors);
                }
                return response()->json(['success' => true, 'message' => $message]);
            } else {
                return response()->json(['success' => false, 'error' => empty($errors) ? 'No valid files uploaded.' : implode('; ', $errors)]);
            }
        } catch (\Exception $e) {
            Log::error('Add Document Error: ' . $e->getMessage());
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
    public function getDocuments($statement_id)
    {
        try {
            $documents = EwalletDocument::where('statement_id', $statement_id)->get();
        
            return response()->json([
                'status' => true,
                'documents' => $documents->map(function($doc) {
                    return [
                        'document_id' => $doc->document_id,
                        'document_name' => $doc->document_name,
                        'document_path' => $doc->document_path,
                    ];
                })
            ]);
        } catch (\Exception $e) {
            Log::error('Get Documents Error: ' . $e->getMessage());
            return response()->json(['status' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function deleteDocument($id)
    {
        try {
            $doc = EwalletDocument::findOrFail($id);
        
            if (Storage::disk('public')->exists($doc->document_path)) {
                Storage::disk('public')->delete($doc->document_path);
            }
        
            $doc->delete();
        
            return response()->json(['status' => true, 'message' => 'Document deleted successfully!']);
        } catch (\Exception $e) {
            Log::error('Delete Document Error: ' . $e->getMessage());
            return response()->json(['status' => false, 'message' => $e->getMessage()], 500);
        }
    }

}