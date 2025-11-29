<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\transactionModel as Transaction;
class TransactionController extends Controller
{
    public function index()
    {
        try {
            $data = Transaction::with(['category', 'user'])->get();

            return response()->json([
                'message' => 'Data transaksi berhasil diambil',
                'data' => $data
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Terjadi kesalahan saat mengambil data transaksi',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'user_id'       => 'required|exists:users,id',
                'type'          => 'required|in:pemasukan,pengeluaran',
                'categories_id' => 'required|exists:categories,id',
                'amount'        => 'required|numeric|min:0',
                'date'          => 'required|date',
                'note'          => 'nullable|string',
            ], [
                'user_id.required'        => 'User wajib diisi.',
                'user_id.exists'          => 'User tidak ditemukan.',

                'type.required'           => 'Jenis transaksi wajib diisi.',
                'type.in'                 => 'Jenis transaksi hanya boleh pemasukan atau pengeluaran.',

                'categories_id.required'  => 'Kategori wajib diisi.',
                'categories_id.exists'    => 'Kategori tidak ditemukan.',

                'amount.required'         => 'Nominal wajib diisi.',
                'amount.numeric'          => 'Nominal harus berupa angka.',
                'amount.min'              => 'Nominal tidak boleh negatif.',

                'date.required'           => 'Tanggal transaksi wajib diisi.',
                'date.date'               => 'Format tanggal tidak valid.',
            ]);

            $data = Transaction::create($validated);

            return response()->json([
                'message' => 'Transaksi berhasil dibuat',
                'data' => $data
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal membuat transaksi',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $data = Transaction::with(['category', 'user'])->find($id);

            if (!$data) {
                return response()->json(['message' => 'Transaksi tidak ditemukan'], 404);
            }

            return response()->json([
                'message' => 'Transaksi berhasil ditemukan',
                'data' => $data
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Kesalahan saat mengambil transaksi',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'user_id'       => 'nullable|exists:users,id',
                'type'          => 'nullable|in:pemasukan,pengeluaran',
                'categories_id' => 'nullable|exists:categories,id',
                'amount'        => 'nullable|numeric|min:0',
                'date'          => 'nullable|date',
                'note'          => 'nullable|string',
            ], [
                'user_id.exists'          => 'User tidak ditemukan.',
                'type.in'                 => 'Jenis transaksi hanya boleh pemasukan atau pengeluaran.',
                'categories_id.exists'    => 'Kategori tidak ditemukan.',
                'amount.numeric'          => 'Nominal harus berupa angka.',
                'amount.min'              => 'Nominal tidak boleh negatif.',
                'date.date'               => 'Format tanggal tidak valid.',
            ]);

            $data = Transaction::find($id);

            if (!$data) {
                return response()->json(['message' => 'Transaksi tidak ditemukan'], 404);
            }

            $data->update($validated);

            return response()->json([
                'message' => 'Transaksi berhasil diperbarui',
                'data' => $data
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal memperbarui transaksi',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $data = Transaction::find($id);

            if (!$data) {
                return response()->json(['message' => 'Transaksi tidak ditemukan'], 404);
            }

            $data->delete();

            return response()->json(['message' => 'Transaksi berhasil dihapus'], 200);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal menghapus transaksi',
                'error' => $e->getMessage()
            ], 500);
        }
    }

}
