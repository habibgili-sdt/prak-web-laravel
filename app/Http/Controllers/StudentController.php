<?php

namespace App\Http\Controllers;

use App\Models\ProgramStudy;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;



class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $students = Student::with('programStudy')
            ->orderBy('nim')
            ->paginate(2);

        return view('students.index', compact('students'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $programStudies = ProgramStudy::orderBy('name')->get();

        return view('students.create', compact('programStudies'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate($this->aturan(), $this->pesan());

        Student::create($data);

        return redirect()->route('students.index')
            ->with('success', 'Data mahasiswa berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student)
    {
        $programStudies = ProgramStudy::orderBy('name')->get();

        return view('students.edit', compact('student', 'programStudies'));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Student $student)
    {
        $data = $request->validate($this->aturan($student), $this->pesan());

        $student->update($data);

        return redirect()->route('students.index')
            ->with('success', 'Data mahasiswa berhasil diperbarui.');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index')
            ->with('success', 'Data mahasiswa berhasil dihapus.');
    }


    private function aturan(?Student $student = null): array
    {
        return [
            'nim' => [
                'required', 'string', 'max:20',
                Rule::unique('students', 'nim')->ignore($student?->id),
            ],
            'name' => ['required', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:255'],
            'program_study_id' => ['required', 'exists:program_studies,id'],
            'angkatan' => ['required', 'integer', 'between:2000,2100'],
        ];
    }

    private function pesan(): array
    {
        return [
            'nim.required' => 'NIM wajib diisi.',
            'nim.max' => 'NIM maksimal 20 karakter.',
            'nim.unique' => 'NIM sudah dipakai mahasiswa lain.',
            'name.required' => 'Nama wajib diisi.',
            'email.email' => 'Format email belum benar.',
            'program_study_id.required' => 'Program studi wajib dipilih.',
            'program_study_id.exists' => 'Program studi tidak ditemukan.',
            'angkatan.required' => 'Angkatan wajib diisi.',
            'angkatan.integer' => 'Angkatan harus berupa angka.',
            'angkatan.between' => 'Angkatan harus antara 2000 sampai 2100.',
        ];
    }


}
