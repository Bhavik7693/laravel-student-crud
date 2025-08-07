@extends('layouts.app')


@section('content')
    <div class="max-w-2xl mx-auto p-4 bg-white rounded shadow">
        <h1 class="text-xl font-bold mb-4">Add Product</h1>
        <form id="productForm" method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="mb-4">
                <label>Name</label>
                <input type="text" name="name" class="w-full border p-2" required>
            </div>
            <div class="mb-4">
                <label>Description</label>
                <textarea name="description" class="w-full border p-2" required></textarea>
            </div>
            <div class="mb-4">
                <label>Price</label>
                <input type="number" name="price" step="0.01" class="w-full border p-2" required>
            </div>
            <div class="mb-4">
                <label>Upload Image</label>
                <input type="file" name="images[]" accept=".jpg,.jpeg,.png" multiple class="w-full border p-2"
                    required></textarea>
            </div>
            <button type="submit" class="bg-blue-500 text-black px-4 py-2">Submit</button>
        </form>
        
    <div class="toast-container position-fixed bottom-0 end-0 p-3">
        <div id="toastSuccess" class="toast toast-success" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header">
                <i class="bi bi-circle me-2"></i>
                <strong class="me-auto">swagat hai aapka</strong> <small>Demo App</small>
                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body">Hello, {{ Auth::user()->name }}! Welcome To My Site.</div>
        </div>
    </div>
        <script>

            document.getElementById('productForm').addEventListener('submit', function (e) {
                const files = document.getElementById('images').files;

                for (let i = 0; i < files.length; i++) {
                    const file = files[i];
                    if (file.size > 2 * 1024 * 1024) {
                        alert(`❌ "${file.name}" is larger than 2MB.`);
                        e.preventDefault();
                        return;
                    }

                    const allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];
                    if (!allowedTypes.includes(file.type)) {
                        alert(`❌ "${file.name}" must be JPG or PNG.`);
                        e.preventDefault();
                        return;
                    }
                }
            });
        </script>

    </div>
@endsection
<!--begin::Body-->
<div class="card-body">

    {{-- <button type="button" class="btn btn-success mb-2" data-bs-toggle="toast" data-bs-target="toastSuccess">
        Show success toast
    </button> --}}

    @if (session('login_success'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const toastEl = document.getElementById('toastSuccess');
                if (toastEl) {
                    const toast = new bootstrap.Toast(toastEl, { delay: 4000 });
                    toast.show();
                }
            });
        </script>
    @endif

</div>