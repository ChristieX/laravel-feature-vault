<x-layout>
    <x-slot name="Title">Home</x-slot>
    <x-slot name="Main">

        <div class="container">
            <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">

                @csrf

                <!-- Product Name -->
                <div class="mb-3">
                    <label for="name" class="form-label">Product Name</label>
                    <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}"
                        >
                        <span class="text-danger fw-bold">@error('name'){{$message}}@enderror</span>
                    </div>
                    
                    <!-- Quantity -->
                    <div class="mb-3">
                        <label for="quantity" class="form-label">Quantity</label>
                        <input type="number" class="form-control" id="quantity" name="quantity"
                        value="{{ old('quantity') }}"  min="0">
                        <span class="text-danger fw-bold">@error('quantity'){{$message}}@enderror</span>
                    </div>
                    
                <!-- Price -->
                <div class="mb-3">
                    <label for="price" class="form-label">Price (₹)</label>
                    <input type="number" class="form-control" id="price" name="price" value="{{ old('price') }}"
                         step="0.01" min="0">
                        <span class="text-danger fw-bold">@error('price'){{$message}}@enderror</span>
                    </div>
                    
                    {{-- category --}}
                    <div class="mb-3">
                    <label for="category_id">Category</label>
                    <select name="category_id" class="form-control" >
                        <option value="select" disabled selected>Select an option...</option>
                        @foreach ($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>


                <!-- Default Image -->
                <div class="mb-3">
                    <label for="default_image" class="form-label">Default Product Image</label>
                    <input type="file" class="form-control" id="default_image" name="default_image"
                     >
                    <span class="text-danger fw-bold">@error('default_image'){{$message}}@enderror</span>
                </div>
                
                <!-- Additional Images -->
                <div class="mb-3">
                    <label for="additional_images" class="form-label">Additional Product Images</label>
                    <input type="file" class="form-control" id="additional_images" name="additional_images[]"
                    multiple>
                    <small class="form-text text-muted">Optional: You can upload multiple extra images.</small>
                    <span class="text-danger fw-bold">@error('additional_images'){{$message}}@enderror</span>
                </div>

                <!-- Submit -->
                <button type="submit" class="btn btn-primary">Add Product</button>
            </form>
        </div>


    </x-slot>
</x-layout>
