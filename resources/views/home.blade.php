<x-layout>
    <x-slot name="Title">Home</x-slot>
    <x-slot name="Main">
        <div class="mb-4" style="height: 50vh; overflow: hidden;">
            <img src="{{ asset('images/banner.jpg') }}" class="w-100 h-100 object-fit-cover rounded" alt="Banner Image">
        </div>



        <!--  Slider -->
        <div class="container p-0 pb-3">
            <h3 class="mb-3">Browse Categories</h3>
            <div class="d-flex overflow-auto gap-3 pb-3">

                <div class="card border-dark flex-shrink-0 text-center" style="width: 200px;">
                    <a href="{{ route('products.index') }}" class="text-decoration-none text-dark">
                        <img src="{{ asset('storage/categories/all-products.jpg') }}" class="card-img-top"
                            style="width: 100%; height: 150px; object-fit: cover;" alt="View All Products">
                        <div class="card-body p-2">
                            <h6 class="card-title mb-0 fw-bold">All Products</h6>
                        </div>
                    </a>
                </div>
                @foreach ($categories as $category)
                    <div class="card border-dark flex-shrink-0 text-center" style="width: 200px;">
                        {{-- <a href="{{ url('/category/'.$category->slug) }}" class="text-decoration-none text-dark"> --}}
                        <a href="{{ route('categories.show', $category->slug) }}"
                            class="text-decoration-none text-dark ">
                            <img src="{{ asset('storage/' . $category->image_path) }}" class="card-img-top "
                                style="width: 100%; height: 150px; object-fit: cover;" alt="{{ $category->name }}">

                            <div class="card-body p-2">
                                {{-- <pre>{{ $category->image_path }}</pre> --}}
                                <h6 class="card-title mb-0 fw-bold">{{ $category->name }}</h6>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>

    </x-slot>
</x-layout>
