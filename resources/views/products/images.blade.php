<!DOCTYPE html>
<html>
<head>
    <title>Product Images</title>
</head>
<body>
    <h2>Images for: {{ $product->name }}</h2>

    @if($product->images->count())
        @foreach($product->images as $img)
            <div style="margin-bottom: 15px;">
                <img src="{{ asset('storage/' . $img->image_path) }}" width="300" style="border: 1px solid #ccc; padding: 5px;">
            </div>
        @endforeach
    @else
        <p>No images available.</p>
    @endif
</body>
</html>
