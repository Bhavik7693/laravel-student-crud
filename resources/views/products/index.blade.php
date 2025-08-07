@extends('layouts.app')

@section('content')
  <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
  <h3 class="card-title mb-2 mb-md-0">Product Table</h3>

  <form action="{{ route('products.index') }}" method="GET" class="row g-2 mb-3">
  <div class="col-md-3">
    <input type="text" name="name" class="form-control rounded-pill" placeholder="Search by Name" value="{{ request('name') }}">
  </div>

  <div class="col-md-3">
    <input type="text" name="description" class="form-control rounded-pill" placeholder="Search by Description" value="{{ request('description') }}">
  </div>

  <div class="col-md-2">
    <input type="number" name="min_price" class="form-control rounded-pill" placeholder="Min Price" value="{{ request('min_price') }}">
  </div>

  <div class="col-md-2">
    <input type="number" name="max_price" class="form-control rounded-pill" placeholder="Max Price" value="{{ request('max_price') }}">
  </div>

  <div class="col-md-2">
    <button type="submit" class="btn btn-outline-success w-100 rounded-pill">Search</button>
  </div>
  <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 9999">
  <div id="toastImageSuccess" class="toast align-items-center text-bg-success border-0" role="alert"
    aria-live="assertive" aria-atomic="true">
    <div class="d-flex">
      <div class="toast-body">
        ✅ Image replaced successfully!
      </div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"
        aria-label="Close"></button>
    </div>
  </div>
</div>

</form>
@if(request()->anyFilled(['name', 'description', 'min_price', 'max_price']))
  <div class="alert alert-light">
    <strong>Filtered by:</strong>
    @if(request('name')) Name: <code>{{ request('name') }}</code> @endif
    @if(request('description')) Description: <code>{{ request('description') }}</code> @endif
    @if(request('min_price')) Min Price: ₹<code>{{ request('min_price') }}</code> @endif
    @if(request('max_price')) Max Price: ₹<code>{{ request('max_price') }}</code> @endif
    <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-secondary ms-3">Clear Filters</a>
  </div>
@endif


</div>

    <div class="card-body">
      <p class="text-muted">Total Results: {{ $products->total() }}</p>

    <table class="table table-bordered">
      <thead>
      <tr>
        <th>No.</th>
        <th>Name</th>
        <th>Description</th>
        <th>Price (₹)</th>
        <th>Images</th>
        <th>Created At</th>
        <th>Edit</th>
        <th>Delete</th>
      </tr>
      </thead>
      <tbody>
      @foreach ($products as $product)
      <tr class="align-middle" id="row-{{ $product->id }}">
        <td>{{ $loop->iteration }}</td>
        <td>
        <span id="name-{{ $product->id }}">{{ $product->name }}</span>
        <input type="text" class="form-control d-none" id="input-name-{{ $product->id }}"
        value="{{ $product->name }}">
        </td>
        <td>
        <span id="description-{{ $product->id }}">{{ $product->description }}</span>
        <textarea class="form-control d-none"
        id="input-description-{{ $product->id }}">{{ $product->description }}</textarea>
        </td>
        <td>
        <span id="price-{{ $product->id }}">{{ $product->price }}</span>
        <input type="number" class="form-control d-none" id="input-price-{{ $product->id }}"
        value="{{ $product->price }}">
        </td>
        <td style="text-align: center;">
        @forelse ($product->images as $img)
        <div style="position: relative; display: inline-block; margin: 2px;">
        <a href="{{ asset('storage/' . $img->image_path) }}" target="_blank">
        <img src="{{ asset('storage/' . $img->image_path) }}"
        style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px; border: 1px solid #ccc;">
        </a>

        <!-- Hidden file input -->
        <input type="file" class="d-none" id="upload-{{ $img->id }}" accept="image/*"
        onchange="replaceProductImage({{ $img->id }}, this.files[0])" />

        <!-- Hover overlay -->
        <div onclick="document.getElementById('upload-{{ $img->id }}').click()" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%;
      background: rgba(0,0,0,0.6); color: #fff; font-size: 12px;
      display: flex; align-items: center; justify-content: center;
      border-radius: 5px; cursor: pointer; opacity: 0;
      transition: opacity 0.2s;">
        Replace
        </div>
        </div>
      @empty
      <span class="text-muted">No Image</span>
      @endforelse
        </td>
        <style>
        td div:hover div {
        opacity: 1 !important;
        }
        </style>

        <td>{{ $product->created_at->format('d/m/Y') }}</td>
        <td>
        <button class="btn btn-warning btn-sm" onclick="enableEdit({{ $product->id }})"
        id="edit-btn-{{ $product->id }}"><img src="{{ asset('images/edit.svg') }}" alt="Edit" style="width: 20px;"></button>
        <button class="btn btn-success btn-sm d-none" onclick="saveEdit({{ $product->id }})"
        id="save-btn-{{ $product->id }}"><img src="{{ asset('images/save.svg') }}" alt="Edit" style="width: 20px;"></button>
        </td>
        <td>
        <form action="{{ route('products.destroy', $product->id) }}?page={{ request('page', 1) }}" method="POST">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger btn-sm"><img src="{{ asset('images/delete.svg') }}" alt="Edit" style="width: 20px;"></button>
        </form>
        </td>
      </tr>
    @endforeach
      </tbody>
    </table>
    </div>

    <div class="card-footer clearfix">
    {{ $products->links('pagination::bootstrap-5') }}
    </div>
  </div>

  <div id="dynamic-toast-container" class="position-fixed bottom-0 end-0 p-3" style="z-index: 9999;"></div>

  <script>
    function showDynamicToast(title, message, type = 'success') {
    const id = `toast-${Date.now()}`;
    const icon = type === 'success' ? 'check-circle-fill' : type === 'danger' ? 'trash' : 'circle';
    const toastHTML = `
      <div id="${id}" class="toast toast-${type}" role="alert" aria-live="assertive" aria-atomic="true">
      <div class="toast-header">
      <i class="bi bi-${icon} me-2 text-${type}"></i>
      <strong class="me-auto">${title}</strong>
      <small>Now</small>
      <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
      </div>
      <div class="toast-body">${message}</div>
      </div>
      `;
    const container = document.getElementById('dynamic-toast-container');
    container.insertAdjacentHTML('beforeend', toastHTML);
    new bootstrap.Toast(document.getElementById(id), { delay: 4000 }).show();
    }

    function enableEdit(id) {
    ['name', 'description', 'price'].forEach(field => {
      document.getElementById(`${field}-${id}`).style.display = 'none';
      document.getElementById(`input-${field}-${id}`).classList.remove('d-none');
    });
    document.getElementById(`edit-btn-${id}`).classList.add('d-none');
    document.getElementById(`save-btn-${id}`).classList.remove('d-none');
    }

    function saveEdit(id) {
    const name = document.getElementById(`input-name-${id}`).value;
    const description = document.getElementById(`input-description-${id}`).value;
    const price = document.getElementById(`input-price-${id}`).value;

    let url = @json(route('products.update', ['product' => 'REPLACE_ID']));
    url = url.replace('REPLACE_ID', id);

    fetch(url, {
      method: 'PUT',
      headers: {
      'Content-Type': 'application/json',
      'Accept': 'application/json',
      'X-CSRF-TOKEN': '{{ csrf_token() }}'
      },
      body: JSON.stringify({ name, description, price })
    })
      .then(async response => {
      try {
        const data = await response.json();

        if (data.success) {
        showDynamicToast('Product Updated', data.message);
        ['name', 'description', 'price'].forEach(field => {
          document.getElementById(`${field}-${id}`).textContent = eval(field);
          document.getElementById(`input-${field}-${id}`).classList.add('d-none');
          document.getElementById(`${field}-${id}`).style.display = 'inline-block';
        });
        document.getElementById(`save-btn-${id}`).classList.add('d-none');
        document.getElementById(`edit-btn-${id}`).classList.remove('d-none');
        } else {
        alert("Update failed.");
        }
      } catch (err) {
        console.error("Failed to parse JSON:", err);
        alert("Update failed (invalid response).");
      }
      })
      .catch(error => {
      console.error("Network/Server error:", error);
      alert("Something went wrong.");
      });
    }
  </script>

  <script>
    function replaceProductImage(imageId, file) {
    const formData = new FormData();
    formData.append('image', file);
    formData.append('_token', '{{ csrf_token() }}');

    fetch(`/product-images/${imageId}/replace`, {
      method: 'POST',
      body: formData
    })
      .then(async res => {
      const data = await res.json();
      if (data.success) {
        const imgTag = document.querySelector(`#upload-${imageId}`).previousElementSibling.querySelector('img');
        if (imgTag) {
        imgTag.src = data.new_image_url + '?v=' + new Date().getTime();
        }

        const toastEl = document.getElementById('toastImageSuccess');
        const toast = new bootstrap.Toast(toastEl, { delay: 4000 });
        toast.show();
      } else {
        alert('Failed to replace image.');
      }
      })
      .catch(async error => {
      const text = await error.text?.();
      console.error("Upload failed:", text || error);
      alert('Only PNG,JPEG,JPG Images Accept Here.');
      });
    }
  </script>


  @foreach (['product_added' => 'Product added successfully.', 'product_updated' => 'Product updated.', 'product_deleted' => 'Product deleted.'] as $key => $defaultMsg)
    @if (session($key))
    <script>
    document.addEventListener('DOMContentLoaded', function () {
    showDynamicToast("{{ ucwords(str_replace('_', ' ', $key)) }}", "{{ session($key) ?? $defaultMsg }}",
      "{{ $key == 'product_deleted' ? 'danger' : 'success' }}");
    });
    </script>
    @endif
  @endforeach
@endsection

<script>
  if (data.success) {
    const imgTag = document.querySelector(`#upload-${imageId}`).previousElementSibling.querySelector('img');
    imgTag.src = data.new_image_url + '?v=' + new Date().getTime(); // cache-bust

    const toastEl = document.getElementById('toastImageSuccess');
    const toast = new bootstrap.Toast(toastEl, { delay: 4000 });
    toast.show();
  }
</script>
<script type="text/javascript" src="{{ asset('js/jquery.js') }}"></script>