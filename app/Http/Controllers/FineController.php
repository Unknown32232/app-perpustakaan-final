<?php
// File: app/Http/Controllers/FineController.php
namespace App\Http\Controllers;

use App\Models\Fine;
use Illuminate\Support\Facades\DB;

class FineController extends Controller
{
    public function index()
    {
        $fines = Fine::with(['loan.member', 'loan.loanItems.book', 'penerima'])
            ->latest('id')
            ->paginate(10);

        return view('fines.index', compact('fines'));
    }

    public function bayar(Fine $fine)
    {
        DB::transaction(function () use ($fine) {
            $fine = Fine::lockForUpdate()->findOrFail($fine->id);

            if ($fine->status === 'lunas') {
                return; // jangan dibayar dua kali
            }

            $fine->update([
                'status' => 'lunas',
                'tanggal_bayar' => now()->toDateString(),
                'dibayar_oleh' => auth()->id(),
            ]);
        });

        return redirect()->route('fines.index')
            ->with('success', 'Denda berhasil dibayar.');
    }
}