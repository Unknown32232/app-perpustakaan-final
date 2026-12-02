<?php
// File: app/Services/LoanService.php
namespace App\Services;

use App\Models\Book;
use App\Models\Loan;
use App\Models\Fine;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class LoanService
{
    public function create(array $data, int $userId): Loan
    {
        return DB::transaction(function () use ($data, $userId) {
            $bookIds = array_unique($data['book_ids']);

            // lockForUpdate: kunci baris buku supaya 2 petugas tidak
            // memperebutkan stok terakhir secara bersamaan
            $books = Book::whereIn('id', $bookIds)->lockForUpdate()->get();

            foreach ($books as $book) {
                if ($book->stok < 1) {
                    throw ValidationException::withMessages([
                        'book_ids' => "Stok buku \"{$book->judul}\" habis.",
                    ]);
                }
            }

            $loan = Loan::create([
                'member_id' => $data['member_id'],
                'user_id' => $userId,
                'tanggal_pinjam' => $data['tanggal_pinjam'],
                'tanggal_kembali' => $data['tanggal_kembali'],
            ]);

            foreach ($books as $book) {
                $loan->loanItems()->create(['book_id' => $book->id]);
                $book->decrement('stok');
            }

            return $loan;
        });
    }

    public function returnLoan(Loan $loan): Loan
    {
        return DB::transaction(function () use ($loan) {
            $loan = Loan::with('loanItems')->lockForUpdate()->findOrFail($loan->id);

            if ($loan->status === 'dikembalikan') {
                return $loan; // sudah dikembalikan, jangan tambah stok dua kali
            }

            foreach ($loan->loanItems as $item) {
                Book::whereKey($item->book_id)->increment('stok');
            }

            $loan->update([
                'status' => 'dikembalikan',
                'tanggal_dikembalikan' => now()->toDateString(),
            ]);
            
            // Hitung keterlambatan: tanggal hari ini dibanding tanggal_kembali
            $jatuhTempo = Carbon::parse($loan->tanggal_kembali)->startOfDay();
            $hariTerlambat = (int) $jatuhTempo->diffInDays(now()->startOfDay(), false);

            if ($hariTerlambat > 0) {
                $tarif = config('perpustakaan.denda_per_hari');

                Fine::create([
                    'loan_id' => $loan->id,
                    'jumlah_hari' => $hariTerlambat,
                    'tarif_per_hari' => $tarif,
                    'total' => $hariTerlambat * $tarif,
                ]);
            }
            return $loan;
        });
    }
}