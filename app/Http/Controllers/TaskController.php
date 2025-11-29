<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Exception;
use App\Models\TaskModel as Task;
class TaskController extends Controller
{
    public function index()
    {
        try {
            // $tasks = Task::with('group')->get();
            $tasks = Task::get();
            return response()->json([
                'success' => true,
                'message' => 'List tugas berhasil diambil',
                'data' => $tasks
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil list tugas',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'title' => 'required|string',
                'description' => 'nullable|string',
                'id_group' => 'required|exists:group_tasks,id_group',
                'start_time' => 'required|date',
                'end_time' => 'nullable|date',
                'priority' => 'required|integer',
                'status' => 'required|in:Success,On Progress'
            ], [
                'title.required' => 'Judul task wajib diisi.',
                'title.string' => 'Judul task harus berupa teks.',
            
                'description.string' => 'Deskripsi harus berupa teks.',
            
                'id_group.required' => 'Group task wajib dipilih.',
                'id_group.exists' => 'Group task yang dipilih tidak ditemukan.',
            
                'start_time.required' => 'Waktu mulai wajib diisi.',
                'start_time.date' => 'Format waktu mulai tidak valid.',
            
                'end_time.date' => 'Format waktu selesai tidak valid.',
            
                'priority.required' => 'Prioritas wajib diisi.',
                'priority.integer' => 'Prioritas harus berupa angka.',
            
                'status.required' => 'Status wajib diisi.',
                'status.in' => 'Status hanya boleh bernilai: Success atau On Progress.'
            ]);
            

            $task = Task::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Task berhasil dibuat',
                'data' => $task
            ], 201);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat task',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    public function show($id)
    {
        try {
            $task = Task::with('group')->findOrFail($id);

            return response()->json([
                'success' => true,
                'message' => 'Detail task berhasil diambil',
                'data' => $task
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Task tidak ditemukan',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $task = Task::findOrFail($id);

            $validated = $request->validate([
                'title' => 'required|string',
                'description' => 'nullable|string',
                'id_group' => 'required|exists:group_tasks,id_group',
                'start_time' => 'required|date',
                'end_time' => 'nullable|date',
                'priority' => 'required|integer',
                'status' => 'required|in:Success,On Progress'
            ], [
                'title.required' => 'Judul task wajib diisi.',
                'title.string' => 'Judul task harus berupa teks.',
            
                'description.string' => 'Deskripsi harus berupa teks.',
            
                'id_group.required' => 'Group task wajib dipilih.',
                'id_group.exists' => 'Group task yang dipilih tidak ditemukan.',
            
                'start_time.required' => 'Waktu mulai wajib diisi.',
                'start_time.date' => 'Format waktu mulai tidak valid.',
            
                'end_time.date' => 'Format waktu selesai tidak valid.',
            
                'priority.required' => 'Prioritas wajib diisi.',
                'priority.integer' => 'Prioritas harus berupa angka.',
            
                'status.required' => 'Status wajib diisi.',
                'status.in' => 'Status hanya boleh bernilai: Success atau On Progress.'
            ]);
            

            $task->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Task berhasil diperbarui',
                'data' => $task
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui task',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $task = Task::findOrFail($id);
            $task->delete();

            return response()->json([
                'success' => true,
                'message' => 'Task berhasil dihapus',
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus task',
                'error' => $e->getMessage()
            ], 500);
        }
    }


    

}
