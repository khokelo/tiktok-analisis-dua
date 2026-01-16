<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Upload;
use App\Jobs\ProcessTiktokSalesData;

class UploadController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:upload files');
    }

    public function showUploadForm()
    {
        return view('upload');
    }

    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,txt|max:2048',
        ]);

        $file = $request->file('file');
        $fileName = time() . '_' . $file->getClientOriginalName();
        $filePath = $file->storeAs('uploads', $fileName);

        $upload = Upload::create([
            'user_id' => auth()->id(),
            'file_path' => $filePath,
            'status' => 'pending',
        ]);

        ProcessTiktokSalesData::dispatch($upload);

        return redirect()->back()->with('success', 'File uploaded successfully. It will be processed shortly.');
    }
}
