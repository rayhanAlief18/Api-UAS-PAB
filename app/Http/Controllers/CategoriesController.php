<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\categoriesModel as Category;
class CategoriesController extends Controller
{
    public function index()
    {
        try {
            $data = Category::all();
            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal mengambil data kategori.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string',
                'description' => 'nullable|string',
                'status' => 'required|in:Active,Inactive',
            ], [
                'name.required' => 'Nama kategori wajib diisi.',
                'name.string' => 'Nama kategori harus berupa teks.',

                'description.string' => 'Deskripsi harus berupa teks.',

                'status.required' => 'Status wajib dipilih.',
                'status.in' => 'Status hanya boleh: Active atau Inactive.',
            ]);

            $data = Category::create($validated);

            return response()->json([
                'message' => 'Kategori berhasil dibuat.',
                'data' => $data,
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal membuat kategori.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $data = Category::findOrFail($id);

            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Kategori tidak ditemukan.',
                'error' => $e->getMessage(),
            ], 404);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'name' => 'sometimes|required|string',
                'description' => 'sometimes|nullable|string',
                'status' => 'sometimes|required|in:Active,Inactive',
            ], [
                'name.required' => 'Nama kategori wajib diisi ketika diupdate.',
                'name.string' => 'Nama kategori harus berupa teks.',

                'description.string' => 'Deskripsi harus berupa teks.',

                'status.required' => 'Status wajib dipilih ketika diupdate.',
                'status.in' => 'Status hanya boleh: Active atau Inactive.',
            ]);

            $data = Category::findOrFail($id);
            $data->update($validated);

            return response()->json([
                'message' => 'Kategori berhasil diperbarui.',
                'data' => $data,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal memperbarui kategori.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $data = Category::findOrFail($id);
            $data->delete();

            return response()->json([
                'message' => 'Kategori berhasil dihapus.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal menghapus kategori.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
