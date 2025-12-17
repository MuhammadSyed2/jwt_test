<?php

namespace App\Http\Controllers;

use App\Jobs\ProcessCsvImport;
use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Storage;

class CsvImportController extends Controller
{
    //
    public function csv_upload_crypto(Request $request)
    {
        $request->validate(['csv_file' => 'required|file|mimes:csv,txt']);
        // dd($request->all());

        $file = $request->file('csv_file');

        // 1. Store the file using the local disk (default)
        // This will put it in storage/app/private/imports/...
        $path = $file->store('imports'); 

        // 2. Use the Storage facade to get the CORRECT absolute path
        // This automatically handles the 'private' folder logic for you
        $absolutePath = \Illuminate\Support\Facades\Storage::path($path);

        // 3. Dispatch the job with the correct path
        ProcessCsvImport::dispatch($absolutePath);
        // dd($request->all());

        return back()->with('success', 'CSV file uploaded successfully! Processing has begun in the background.');
    }
}
