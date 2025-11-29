<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\GroupTaskModel as GroupTask;
class GroupTaskController extends Controller
{
    public function index()
    {
        try {
            $data = GroupTask::all();
            return response()->json([
                'success' => true,
                'message' => 'List data group task berhasil diambil',
                'data' => $data
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal mengambil data group task.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'title_group' => 'required|string',
                'description' => 'nullable|string',
                'start_time' => 'required|date',
                'end_time' => 'nullable|date',
                'status' => 'required|in:Pending,On Progress,Success',
                'priority' => 'required|integer',
                'user_id' => 'required|exists:users,id',
            ], [
                'title_group.required' => 'Nama group wajib diisi.',
                'title_group.string' => 'Nama group harus berupa teks.',

                'description.string' => 'Deskripsi harus berupa teks.',

                'start_time.required' => 'Waktu mulai wajib diisi.',
                'start_time.date' => 'Format waktu mulai tidak valid.',

                'end_time.date' => 'Format waktu selesai tidak valid.',

                'status.required' => 'Status wajib dipilih.',
                'status.in' => 'Status hanya boleh: Pending, On Progress, atau Success.',

                'priority.required' => 'Prioritas wajib diisi.',
                'priority.integer' => 'Prioritas harus berupa angka.'
            ]);

            $data = GroupTask::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Group task berhasil dibuat.',
                'data' => $data
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat group task.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $data = GroupTask::findOrFail($id);

            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Group task tidak ditemukan.',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'title_group' => 'sometimes|required|string',
                'description' => 'sometimes|nullable|string',
                'start_time' => 'sometimes|required|date',
                'end_time' => 'sometimes|nullable|date',
                'status' => 'sometimes|required|in:Pending,On Progress,Success',
                'priority' => 'sometimes|required|integer'
            ], [
                'title_group.required' => 'Nama group wajib diisi ketika diupdate.',
                'title_group.string' => 'Nama group harus berupa teks.',

                'description.string' => 'Deskripsi harus berupa teks.',

                'start_time.required' => 'Waktu mulai wajib diisi ketika diupdate.',
                'start_time.date' => 'Format waktu mulai tidak valid.',

                'end_time.date' => 'Format waktu selesai tidak valid.',

                'status.required' => 'Status wajib dipilih ketika diupdate.',
                'status.in' => 'Status hanya boleh: Pending, On Progress, atau Success.',

                'priority.required' => 'Prioritas wajib diisi ketika diupdate.',
                'priority.integer' => 'Prioritas harus berupa angka.'
            ]);

            $data = GroupTask::findOrFail($id);
            $data->update($validated);

            return response()->json([
                'message' => 'Group task berhasil diperbarui.',
                'data' => $data
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal memperbarui group task.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $data = GroupTask::findOrFail($id);
            $data->delete();

            return response()->json([
                'message' => 'Group task berhasil dihapus.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal menghapus group task.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
