<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProductImage;
use Illuminate\Support\Facades\Storage;

class ProductImageController extends Controller
{
    public function replace(Request $request, ProductImage $image)
{
    // Correct validation with array
    $request->validate([
        'image' => ['required', 'file', 'max:2048', 'mimetypes:image/jpeg,image/png,image/jpg', 'mimes:jpg,jpeg,png'],
    ]);

    // Extra protection against SVG or incorrect mime types
    if ($request->hasFile('image')) {
        $mime = $request->file('image')->getMimeType();
        if (str_contains($mime, 'svg')) {
            return response()->json([
                'success' => false,
                'message' => '❌ SVG images are not allowed.'
            ], 422);
        }
    }

    // Delete old image if it exists
    if ($image->image_path && Storage::disk('public')->exists($image->image_path)) {
        Storage::disk('public')->delete($image->image_path);
    }

    // Store new image
    $newPath = $request->file('image')->store('product_images', 'public');
    $image->update(['image_path' => $newPath]);

    return response()->json([
        'success' => true,
        'new_image_url' => asset('storage/' . $newPath),
    ]);
}

}
