<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class ImageController extends Controller
{
    public function upload(Request $request)
    {
        // Validasi input file
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Cek apakah file ada
        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            // Ambil file yang di-upload
            $file = $request->file('image');

            // Tentukan nama file yang akan disimpan (menggunakan nama asli atau membuat nama unik)
            $filename = time() . '_' . $file->getClientOriginalName();

            $file->storeAs('public/images', $filename);

            // Jika kamu ingin menyimpan path atau URL file di database, kamu bisa melakukannya di sini

            // Mendapatkan URL file yang disimpan
            $fileUrl = Storage::url('images/' . $filename);

            return response()->json([
                'message' => 'File uploaded successfully!',
                'file_url' => $fileUrl
            ]);
        }

        return back()->withErrors(['image' => 'There was an issue with the file upload.']);
    }
}
