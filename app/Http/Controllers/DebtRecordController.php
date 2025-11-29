<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\debtRecord as DebtRecord;
class DebtRecordController extends Controller
{
    public function index()
    {
        try {
            $data = DebtRecord::all();

            return response()->json([
                'message' => 'Data debt record berhasil diambil',
                'data' => $data
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Terjadi kesalahan saat mengambil data',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string',
                'amount' => 'required|numeric',
                'due_date' => 'nullable|date',
                'note' => 'nullable|string',
                'status' => 'required|in:Belum Lunas,Lunas',
            ], [
                'name.required' => 'Nama wajib diisi.',
                'amount.required' => 'Jumlah nominal wajib diisi.',
                'amount.numeric' => 'Jumlah nominal harus berupa angka.',
                'due_date.date' => 'Format tanggal jatuh tempo tidak valid.',
                'status.required' => 'Status wajib dipilih.',
                'status.in' => 'Status hanya boleh Belum Lunas atau Lunas.',
            ]);

            $data = DebtRecord::create($validated);

            return response()->json([
                'message' => 'Debt record berhasil dibuat',
                'data' => $data
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal membuat debt record',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $data = DebtRecord::find($id);

            if (!$data) {
                return response()->json(['message' => 'Debt record tidak ditemukan'], 404);
            }

            return response()->json([
                'message' => 'Debt record berhasil ditemukan',
                'data' => $data
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Terjadi kesalahan saat mengambil data',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'name' => 'nullable|string',
                'amount' => 'nullable|numeric',
                'due_date' => 'nullable|date',
                'note' => 'nullable|string',
                'status' => 'nullable|in:Belum Lunas,Lunas',
            ], [
                'amount.numeric' => 'Jumlah nominal harus berupa angka.',
                'due_date.date' => 'Format tanggal jatuh tempo tidak valid.',
                'status.in' => 'Status hanya boleh Belum Lunas atau Lunas.',
            ]);

            $data = DebtRecord::find($id);

            if (!$data) {
                return response()->json(['message' => 'Debt record tidak ditemukan'], 404);
            }

            $data->update($validated);

            return response()->json([
                'message' => 'Debt record berhasil diperbarui',
                'data' => $data
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal memperbarui debt record',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $data = DebtRecord::find($id);

            if (!$data) {
                return response()->json(['message' => 'Debt record tidak ditemukan'], 404);
            }

            $data->delete();

            return response()->json(['message' => 'Debt record berhasil dihapus'], 200);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal menghapus debt record',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
