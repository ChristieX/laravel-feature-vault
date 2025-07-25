<x-layout>
    <x-slot name="Title">All Products</x-slot>
    <x-slot name="Main">

        <div class="container">
            <h2 class="my-4">Product List</h2>

            @if ($products->count())
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>quantity</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($products as $product)
                            <tr onclick="window.location.href='{{ route('products.edit', $product->id) }}'"
                                style="cursor: pointer;">
                                <td>
                                    @if ($product->default_image_url)
                                        <img src="{{ $product->default_image_url }}" alt="Image" width="70">
                                    @else
                                        <span>No image</span>
                                    @endif
                                </td>
                                <td>{{ $product->name }}</td>
                                <td>{{ $product->category->name ?? 'N/A' }}</td>
                                <td>₹{{ $product->price }}</td>
                                <td>{{ $product->quantity }}</td>
                                <td>
                                    <form action="{{ route('products.destroy', $product->id) }}" method="POST"
                                        onsubmit="event.stopPropagation(); return confirm('Are you sure?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach

                    </tbody>
                </table>

                {{-- {{ $products->links() }} --}}
            @else
                <div class="alert alert-info">No products found.</div>
            @endif
        </div>

    </x-slot>
</x-layout>
