<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\upload;

class UploadController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png|max:2048',
        ]);

        $path = $request->file('file')->store('upload', 'public');

        upload::create([
            'filename' => $request->file('file')->getClientOriginalName(),
            'filepath' => $path,
            'user_id' => auth()->id(),
        ]);

        return back()->with('success','file berhasil diUpload');
    }

    public function destroy(Upload $upload)
    {
        if($upload->user_id !== auth()->id() && !auth()->user()->isAdmin()){
            abort(403,'anda tidak berhak menghapus file ini.');
        }

        \Storage::delete('public/' . $upload->filepath);
        $upload->delete();

        return back()->with('success', 'File berhasil dihapus');
    }
}
