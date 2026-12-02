<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Member;
use App\Models\Book;
use App\Models\User;
use App\Services\LoanService;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class LoanController extends Controller
{
    public function index()
    {
        $loans = Loan::with(['member', 'user', 'loanItems.book'])->paginate(10);

        return view('loans.index', compact('loans'));
    }

    public function report(Request $request)
    {
        $body = ['data' => [], 'meta' => null];

        try {
            $response = Http::get(config('services.internal_api.base_url').'/api/loans', [
                'page' => $request->query('page', 1),
            ]);

            if ($response->successful()) {
                $body = $response->json();
            }
        } catch (ConnectionException $e) {
            // Server internal API (port 8011) tidak bisa dihubungi - tabel laporan tampil kosong.
        }

        return view('loans.report', [
            'loans' => $body['data'] ?? [],
            'meta' => $body['meta'] ?? null,
        ]);
    }

   // File: app/Http/Controllers/LoanController.php
    public function create()
    {
        $members = Member::all();
        $books = Book::all();

        return view('loans.create', compact('members', 'books'));
    }

    // File: app/Http/Controllers/LoanController.php
    public function store(Request $request, LoanService $loans)
    {
        $validated = $request->validate([
            'member_id' => 'required|integer|exists:members,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
            'book_ids' => 'required|array|min:1',
            'book_ids.*' => 'integer|exists:books,id',
        ]);

        $loans->create($validated, auth()->id());

        return redirect()->route('loans.index')
            ->with('success', 'Transaksi peminjaman berhasil dibuat.');
    }

    public function show(string $id)
    {
        $loan = Loan::with(['member', 'user', 'loanItems.book'])->findOrFail($id);

        return view('loans.show', compact('loan'));
    }

    public function edit(string $id)
    {
        $loan = Loan::with(['member', 'user', 'loanItems.book'])->findOrFail($id);

        return view('loans.edit', compact('loan'));
    }

    public function update(Request $request, string $id, LoanService $loans)
    {
        $loan = Loan::findOrFail($id);

        $validated = $request->validate([
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
            'status' => 'required|in:dipinjam,dikembalikan,terlambat',
        ], [
            'tanggal_kembali.required' => 'Tanggal kembali wajib diisi.',
            'tanggal_kembali.after_or_equal' => 'Tanggal kembali tidak boleh sebelum tanggal pinjam.',
        ]);

        if ($loan->status === 'dikembalikan') {
            // Sudah dikembalikan: stok sudah balik, status tidak boleh diubah lagi
            $validated['status'] = 'dikembalikan';
        } elseif ($validated['status'] === 'dikembalikan') {
            // Diubah jadi dikembalikan lewat form edit: wajib lewat service supaya stok bertambah
            $loans->returnLoan($loan);
            $loan->refresh();
        }

        $loan->update($validated);

        return redirect()->route('loans.index')
            ->with('success', 'Transaksi peminjaman berhasil diperbarui.');
    }

    public function destroy(string $id, LoanService $loans)
    {
        $loan = Loan::findOrFail($id);

        DB::transaction(function () use ($loan, $loans) {
            $loans->returnLoan($loan);        // kembalikan stok kalau belum dikembalikan
            $loan->loanItems()->delete();
            $loan->delete(); 
        });

        return redirect()->route('loans.index')
            ->with('success', 'Transaksi peminjaman berhasil dihapus.');
    }

    public function kembalikan(string $id, LoanService $loans)
    {
        $loan = Loan::findOrFail($id);

        if ($loan->status === 'dikembalikan') {
            return redirect()->route('loans.index')
                ->with('success', 'Transaksi ini sudah dikembalikan sebelumnya.');
        }

        $loan = $loans->returnLoan($loan);
        $fine = $loan->fine;

        $pesan = $fine
            ? "Buku dikembalikan. Terlambat {$fine->jumlah_hari} hari, denda Rp ".number_format($fine->total, 0, ',', '.').'.'
            : 'Buku berhasil dikembalikan.';

        return redirect()->route('loans.index')->with('success', $pesan);
    }
}