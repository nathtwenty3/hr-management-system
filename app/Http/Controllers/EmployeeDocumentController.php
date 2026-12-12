<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeeDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class EmployeeDocumentController extends Controller
{
    private string $disk = 'employee_documents';

    public function index(Request $request, Employee $employee)
    {
        $documents = $employee->documents()
        ->latest()
        ->paginate(10);

        \Session::put('documents_url', $request->fullUrl());

        return view('employees.documents.index', compact(
            'employee',
            'documents'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Employee $employee)
    {
        return view('employees.documents.create', compact('employee'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'document_type' => ['required', 'string', 'max:100'],
            'document_name' => ['required', 'string', 'max:255'],
            'document' => [
                'required',
                'file',
                'mimes:pdf,jpg,jpeg,png,webp',
                'max:10240',
            ],
            'description' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'document.required' => 'Please select a file to upload.',
            'document.mimes' => 'Only PDF, JPG, JPEG, PNG, and WEBP files are allowed.',
            'document.max' => 'The file is too large. The maximum allowed size is 10MB.',
            'document.uploaded' => 'The file failed to upload. Please check your file size.',
        ]);

        $file = $request->file('document');

        $filePath = $file->store(
            (string) $employee->id,
            $this->disk
        );

        $employee->documents()->create([
            'document_type' => $validated['document_type'],
            'document_name' => $validated['document_name'],
            'original_file_name' => $file->getClientOriginalName(),
            'file_path' => $filePath,
            'file_size' => $file->getSize(),
            'description' => $validated['description'] ?? null,
            'is_active' => $request->boolean('is_active', true),
            'uploaded_by' => auth()->id(),
        ]);

        // return redirect()
        //     ->route('employees.documents.index', $employee)
        //     ->with('success', 'Document uploaded successfully.');

        return $this->redirectAfterSave('Document uploaded successfully.', $employee);
    }

    /**
     * Display the specified resource.
     */
    public function show(EmployeeDocument $document)
    {
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Employee $employee, EmployeeDocument $document)
    {
        // $document = $this->findEmployeeDocument($employee, $document);

        return view('employees.documents.edit', compact(
            'employee',
            'document'
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Employee $employee, EmployeeDocument $document)
    {
        $document = $this->findEmployeeDocument($employee, $document);

        $validated = $request->validate([
            'document_type' => ['required', 'string', 'max:100'],
            'document_name' => ['required', 'string', 'max:255'],
            'document' => [
                'nullable',
                'file',
                'mimes:pdf,jpg,jpeg,png,webp',
                'max:10240',
            ],
            'description' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $document->update([
            'document_type' => $validated['document_type'],
            'document_name' => $validated['document_name'],
            'description' => $validated['description'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        if ($request->hasFile('document')) {
            $file = $request->file('document');

            $newPath = $file->store(
                (string) $employee->id,
                $this->disk
            );

            $oldPath = $document->file_path;

            $document->update([
                'file_path' => $newPath,
                'original_file_name' => $file->getClientOriginalName(),
                'mime_type' => $file->getMimeType(),
                'file_size' => $file->getSize(),
            ]);

            \Storage::disk($this->disk)->delete($oldPath);
        }

        return $this->redirectAfterSave('Document updated successfully.', $employee);
    }

    // public function download(Employee $employee, EmployeeDocument $document)
    // {
    //     $document = $this->findEmployeeDocument($employee, $document);

    //     // 1. Get the absolute path
    //     $path = Storage::disk($this->disk)->path($document->file_path);

    //     // 2. Check if file exists
    //     if (!File::exists($path)) {
    //         abort(404, 'File does not exist on the server.');
    //     }

    //     // 3. Get the real MIME type of the file (e.g., application/pdf, image/jpeg)
    //     $mime = File::mimeType($path);

    //     // 4. Force the download with explicit headers
    //     return response()->download(
    //         $path,
    //         $document->original_file_name,
    //         [
    //             'Content-Type' => $mime,
    //             'Content-Length' => File::size($path), // Forces IDM to see the file size
    //             'Cache-Control' => 'no-cache, must-revalidate',
    //         ]
    //     );
    // }

    public function download(Employee $employee, EmployeeDocument $document): StreamedResponse
    {
        $document = $this->findEmployeeDocument($employee, $document);

        if (!Storage::disk($this->disk)->exists($document->file_path)) {
            abort(404, 'File does not exist on the server.');
        }

        return Storage::disk($this->disk)->download(
            $document->file_path,
            $document->original_file_name
        );
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Employee $employee, EmployeeDocument $document)
    {
        $document = $this->findEmployeeDocument($employee, $document);

        Storage::disk($this->disk)->delete($document->file_path);

        $document->delete();

        return $this->redirectAfterSave('Document deleted successfully.', $employee);
    }

    private function redirectAfterSave(string $message, Employee $employee)
    {
        return redirect(session('documents_url', route('employees.documents.index', $employee)))
            ->with('success', $message);
    }

    private function findEmployeeDocument(
        Employee $employee,
        EmployeeDocument $document
    ): EmployeeDocument {
        return $employee->documents()
            ->whereKey($document->id)
            ->firstOrFail();
    }
}
