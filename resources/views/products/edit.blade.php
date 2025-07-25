<style>
    .image-container {
        position: relative;
        display: inline-block;
        margin: 10px;
    }

    .delete-btn {
        position: absolute;
        top: 5px;
        right: 5px;
        background-color: rgba(255, 0, 0, 0.8);
        color: white;
        border: none;
        border-radius: 50%;
        width: 24px;
        height: 24px;
        text-align: center;
        cursor: pointer;
        font-size: 16px;
        line-height: 20px;
    }

    .delete-btn:hover {
        background-color: rgba(255, 0, 0, 1);
    }
</style>
<script>
    function deleteImage(imageId) {
        const imageDiv = document.getElementById('image_' + imageId);
        if (imageDiv) {
            const hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = 'remove_images[]';
            hiddenInput.value = imageId;
            document.querySelector('form').appendChild(hiddenInput);

            imageDiv.remove();
        }
    }
</script>
<x-layout>
    <x-slot name="Title">All Products</x-slot>
    <x-slot name="Main">
        <div class="container">
            <h2>Edit Product</h2>

            <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <input type="hidden" name="category_slug" value="{{ $product->category->slug }}">


                <div class="mb-3">
                    <label for="name" class="form-label">Product Name</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $product->name) }}" required>
                </div>

                <div class="mb-3">
                    <label for="price" class="form-label">Price (₹)</label>
                    <input type="number" name="price" step="0.01" class="form-control" value="{{ old('price', $product->price) }}" required>
                </div>

                <div class="mb-3">
                    <label for="quantity" class="form-label">Stock Quantity</label>
                    <input type="number" name="quantity" class="form-control" value="{{ old('quantity', $product->quantity) }}" required>
                </div>

                <div class="mb-3">
                    <label for="category_id" class="form-label">Category</label>
                    <select name="category_id" class="form-select" required>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                @php
    $hasDefaultImage = $product->images->contains('default_image', true);
@endphp

@foreach ($product->images as $image)
    <div class="image-container" id="image_{{ $image->id }}">
        <button type="button" class="delete-btn" onclick="deleteImage({{ $image->id }})">×</button>

        

        <img src="{{ asset('storage/' . $image->image_path) }}" 
             class="img-thumbnail" 
             width="150" alt="Product Image">

        <div class="text-center mt-1">
            <input type="radio" name="default_image" value="{{ $image->id }}" 
                {{ $image->default_image ? 'checked' : '' }}>
            <small>Default</small>
        </div>
    </div>
@endforeach


{{-- @if (! $hasDefaultImage)
    <div class="mb-3">
        <label for="default_image" class="form-label">Upload Default Image</label>
        <input type="file" class="form-control" id="default_image" name="default_image">
    </div>
@endif --}}

                <div class="mb-3">
                    <label for="images[]" class="form-label">Upload More Images (optional)</label>
                    <input type="file" name="images[]" multiple class="form-control">
                </div>

                <button type="submit" class="btn btn-primary">Update Product</button>
                <a href="{{ route('products.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </x-slot>
</x-layout>
