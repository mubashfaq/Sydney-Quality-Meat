@extends('layouts.admin_app')

@section('content')
    <div class="container mt-3 p-3 rounded-3" style="background-color: rgb(248, 247, 245)">

        <h2 class="m-3">Products</h2>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Category</th>
                    <th>Image</th>
                    <th>Stock Status</th>
                    @can('user-edit')
                        <th>Actions</th>
                    @endcan
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $product)
                    <tr id="product-row-{{ $product->id }}">
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->price }}</td>
                        <td>{{ $product->category->category_name }}</td>
                        <td><img src="{{ asset('storage/' . $product->image) }}" width="50px"></td>
                        <td class="current-stock">{{ $product->stock }}</td>
                        <td>
                            <select id="stock-{{ $product->id }}" class="form-select form-select-sm"
                                onchange="updateStock({{ $product->id }}, this.value)">
                                <option disabled selected>Change status…</option>
                                <option value="out_of_stock" @selected($product->stock == 'out_of_stock')>
                                    OUT OF STOCK
                                </option>
                                <option value="in_stock" @selected($product->stock == 'in_stock')>
                                    IN STOCK
                                </option>
                            </select>
                        </td>
                        @can('user-edit')
                            <td class="d-flex">
                                <form action="{{ route('productDelete', $product->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm" type="submit">Delete</button>
                                </form>
                                <a href="{{ route('productEdit', $product->id) }}"
                                    class="btn btn-warning btn-sm ms-2">Update</a>
                            </td>
                        @endcan
                    </tr>
                @endforeach
            </tbody>
        </table>
        {{ $products->links('pagination::bootstrap-5') }}
    </div>
    <script>
        // Set CSRF header for all AJAX requests
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        function updateStock(productId, stockValue) {
            // optional: disable the select while waiting
            $('#stock-' + productId).prop('disabled', true);

            $.post("{{ route('updateStock') }}", {
                    product_id: productId,
                    stock: stockValue
                })
                .done(function(response) {
                    if (response.success) {
                        // update the “Current Stock” cell text
                        $('#product-row-' + productId + ' .current-stock')
                            .text(response.stock);

                        // re-select the correct option (in case you want to reuse the select)
                        $('#stock-' + productId).val(response.stock);

                        // notify the user
                        // alert(response.message);
                    } else {
                        alert('Update failed.');
                    }
                })
                .fail(function(xhr) {
                    console.error('Error details:', xhr.responseText);
                    if (xhr.status === 419) {
                        alert('Session expired. Please refresh and try again.');
                    } else {
                        alert('An error occurred. Check console for details.');
                    }
                })
                .always(function() {
                    // re-enable the select
                    $('#stock-' + productId).prop('disabled', false);
                });
        }
    </script>
@endsection
