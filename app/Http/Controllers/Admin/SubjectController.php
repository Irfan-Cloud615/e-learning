<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Subject;

class SubjectController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $query = Subject::query();
        
        if ($search) {
            $query->where('name', 'like', '%' . $search . '%');
        }

        $subjects = $query->orderBy('id_subject', 'desc')->paginate(10);
        return view('admin.subjects', compact('subjects'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:subjects,name'],
        ], [
            'name.required' => 'Nama mata pelajaran wajib diisi.',
            'name.unique' => 'Mata pelajaran ini sudah terdaftar.',
            'name.max' => 'Nama mata pelajaran tidak boleh lebih dari 100 karakter.',
        ]);

        Subject::create([
            'name' => $request->name,
        ]);

        return redirect()->route('admin.subjects')->with('success', 'Mata pelajaran berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        try {
            $request->validate([
                'name' => ['required', 'string', 'max:100', 'unique:subjects,name,' . $id . ',id_subject'],
            ], [
                'name.required' => 'Nama mata pelajaran wajib diisi.',
                'name.unique' => 'Mata pelajaran ini sudah terdaftar.',
                'name.max' => 'Nama mata pelajaran tidak boleh lebih dari 100 karakter.',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            session()->flash('edit_subject_id', $id);
            session()->flash('edit_subject_name', Subject::find($id)->name ?? '');
            throw $e;
        }

        $subject = Subject::findOrFail($id);
        $subject->update([
            'name' => $request->name,
        ]);

        return redirect()->route('admin.subjects')->with('success', 'Mata pelajaran berhasil diubah!');
    }

    public function destroy($id)
    {
        $subject = Subject::findOrFail($id);
        $subject->delete();

        return redirect()->route('admin.subjects')->with('success', 'Mata pelajaran berhasil dihapus!');
    }
}
