<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function index(): View
    {
        $tasks = Task::all();

        return view('tasks.index', compact('tasks'));
    }

    public function store(Request $request): RedirectResponse
    {
        // Status tugas baru mengikuti nilai default di database.
        Task::create($this->validateTask($request));

        return redirect()->route('tasks.index')->with('success', 'Tugas berhasil ditambahkan.');
    }

    public function edit(int $id): View
    {
        $task = Task::findOrFail($id);

        return view('tasks.edit', compact('task'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $task = Task::findOrFail($id);
        $task->update($this->validateTask($request, true));

        return redirect()->route('tasks.index')->with('success', 'Tugas berhasil diperbarui.');
    }

    public function delete(int $id): RedirectResponse
    {
        Task::findOrFail($id)->delete();

        return redirect()->route('tasks.index')->with('success', 'Tugas berhasil dihapus.');
    }

    private function validateTask(Request $request, bool $editing = false): array
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', function ($attribute, $value, $fail) {
                if (is_string($value) && strlen($value) > 65535) {
                    $fail('Deskripsi melebihi kapasitas kolom teks.');
                }
            }],
        ];

        if ($editing) {
            $rules['status'] = ['required', 'string', 'in:pending,completed'];
        }

        return $request->validate($rules, [
            'required' => ':attribute wajib diisi.',
            'string' => ':attribute harus berupa teks.',
            'max' => ':attribute maksimal :max karakter.',
            'status.in' => 'Pilih Pending atau Completed.',
        ], ['name' => 'Nama tugas', 'description' => 'Deskripsi', 'status' => 'Status']);
    }
}
