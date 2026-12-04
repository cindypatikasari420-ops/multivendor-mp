<x-app-layout>

    @include('vendor.products.form', [
        'product' => $product,
        'isEdit' => true
    ])

</x-app-layout>