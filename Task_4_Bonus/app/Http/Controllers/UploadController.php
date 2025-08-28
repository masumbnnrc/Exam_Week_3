<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;

class UploadController extends Controller
{
    // Upload form
    public function create()
    {
        return view('upload.form');
    }

    // Handle upload
    public function store(Request $request)
    {
        // 1) Validate file
        $validated = $request->validate([
            'document' => 'required|file|max:5120', // max 5MB
        ], [
            'document.required' => 'একটি ফাইল নির্বাচন করুন।',
            'document.file' => 'সঠিক ফাইল দিন।',
            'document.max' => 'ফাইলের আকার 5MB এর কম হতে হবে।',
        ]);

        // 2) Save to storage/app/public/uploads
        $file = $request->file('document');
        $uniqueName = now()->format('Ymd_His') . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('uploads', $uniqueName, 'public'); // returns "uploads/xxx.ext"

        // 3) Cookie set (valid for 60 minutes)
        $cookie = cookie('file_uploaded', 'true', 60);

        // 4) Redirect to success page with session data + cookie
        return redirect()
            ->route('upload.success')
            ->with('file_path', $path)
            ->with('original_name', $file->getClientOriginalName())
            ->cookie($cookie);
    }

    // Success page
    public function success(Request $request)
    {
        $fileUploaded = $request->cookie('file_uploaded') === 'true';
        $filePath = session('file_path');
        $originalName = session('original_name');

        return view('upload.success', compact('fileUploaded', 'filePath', 'originalName'));
    }
}
