<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\moneyPlacingModel as MoneyPlacing;
class MoneyPlacingController extends Controller
{
    public function index()
    {
        try {
            $data = MoneyPlacing::all();
            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal mengambil data sumber penempatan uang.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'user_id' => 'required|exists:users,id',
                'name' => 'required|string',
                'description' => 'nullable|string',
                'balance' => 'nullable|numeric|min:0',
                'status' => 'required|in:Active,Inactive',
            ], [
                'user_id.required' => 'User wajib diisi.',
                'user_id.exists' => 'User tidak ditemukan.',

                'name.required' => 'Nama penempatan uang wajib diisi.',
                'name.string' => 'Nama harus berupa teks.',

                'description.string' => 'Deskripsi harus berupa teks.',

                'balance.numeric' => 'Saldo harus berupa angka.',
                'balance.min' => 'Saldo tidak boleh negatif.',

                'status.required' => 'Status wajib dipilih.',
                'status.in' => 'Status hanya boleh: Active atau Inactive.',
            ]);

            // Default balance 0 jika tidak dikirim
            if (!isset($validated['balance'])) {
                $validated['balance'] = 0;
            }

            $data = MoneyPlacing::create($validated);

            return response()->json([
                'message' => 'Sumber penempatan uang berhasil dibuat.',
                'data' => $data
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal membuat sumber penempatan uang.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $data = MoneyPlacing::findOrFail($id);
            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Penempatan uang tidak ditemukan.',
                'error' => $e->getMessage(),
            ], 404);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'user_id' => 'sometimes|required|exists:users,id',
                'name' => 'sometimes|required|string',
                'description' => 'sometimes|nullable|string',
                'balance' => 'sometimes|numeric|min:0',
                'status' => 'sometimes|required|in:Active,Inactive',
            ], [
                'user_id.required' => 'User wajib diisi ketika update.',
                'user_id.exists' => 'User tidak ditemukan.',

                'name.required' => 'Nama penempatan uang wajib diisi ketika diupdate.',
                'name.string' => 'Nama harus berupa teks.',

                'description.string' => 'Deskripsi harus berupa teks.',

                'balance.numeric' => 'Saldo harus berupa angka.',
                'balance.min' => 'Saldo tidak boleh negatif.',

                'status.required' => 'Status wajib dipilih ketika update.',
                'status.in' => 'Status hanya boleh: Active atau Inactive.',
            ]);

            $data = MoneyPlacing::findOrFail($id);
            $data->update($validated);

            return response()->json([
                'message' => 'Penempatan uang berhasil diperbarui.',
                'data' => $data
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal memperbarui penempatan uang.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $data = MoneyPlacing::findOrFail($id);
            $data->delete();

            return response()->json([
                'message' => 'Penempatan uang berhasil dihapus.'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal menghapus penempatan uang.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
