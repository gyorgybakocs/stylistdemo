<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class ImageUploadController extends Controller
{
    /**
     * Upload and store an image in the private storage.
     *
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|max:10240', // Max 10MB
        ]);

        try {
            $image = $request->file('image');
            $filename = time() . '_' . Str::random(10) . '.' . $image->getClientOriginalExtension();
            $path = Storage::disk('private')->putFileAs('', $image, $filename);
            $fullPath = Storage::disk('private')->path($filename);
            Log::info("Image saved: " . $fullPath);

            return back()->with('success', 'Image uploaded successfully')->with('filename', $filename);

        } catch (\Exception $e) {
            Log::error("Error uploading image: " . $e->getMessage());

            return back()->with('error', 'Error uploading image: ' . $e->getMessage());
        }
    }
}
