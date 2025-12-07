@extends('Dashboard.layoutAdmin')
@section('title', 'Show Product')
@section('content')

<style>
    body{
        font-family: "MuseoModerno", sans-serif;
    }
    .table-container {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }

        .badge-status {
            padding: 8px 12px;
            border-radius: 10px;
        }
        .badge-paid { background: #d1f5e4; color: #0c8f4b; }
        .badge-pending { background: #ffe9c7; color: #d68311; }
        .badge-cancel { background: #ffd3d3; color: #cc1f1f; }
</style>

<div class="table-container">
    <div class="mb-2">
        <button id="btnCreateProduct" class="btn btn-primary">Upload Product</button>
    </div>
        <!-- <h4 class="mb-3">Orders</h4> -->
        <div class="modal fade" id="editProductModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-sm" style="max-width: 360px;">
                <form id="editProductForm" method="POST" action="" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Edit Product</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-1" style="max-height:50vh; overflow-y:auto;">
                            <div class="mb-1">
                                <label class="form-label" style="font-size:12px">Name</label>
                                <input type="text" name="Pro_name" id="ep_name" class="form-control form-control-sm" required>
                            </div>
                            <div class="mb-1">
                                <label class="form-label" style="font-size:12px">Description</label>
                                <textarea name="Pro_description" id="ep_desc" class="form-control form-control-sm" rows="2"></textarea>
                            </div>
                            <div class="mb-1">
                                <label class="form-label" style="font-size:12px">Category</label>
                                <select name="Pro_category" id="ep_cat" class="form-select form-select-sm" required>
                                    <option disabled selected>Select Category</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->Cat_id }}">{{ $cat->Cat_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="row g-1 mb-1">
                                <div class="col">
                                    <label class="form-label" style="font-size:12px">Color</label>
                                    <input type="text" name="Pro_color" id="ep_color" class="form-control form-control-sm">
                                </div>
                                <div class="col">
                                    <label class="form-label" style="font-size:12px">Size</label>
                                    <input type="text" name="Pro_size" id="ep_size" class="form-control form-control-sm">
                                </div>
                            </div>
                            <div class="row g-1 mb-1">
                                <div class="col">
                                    <label class="form-label" style="font-size:12px">Price</label>
                                    <input type="number" step="0.01" name="Pro_price" id="ep_price" class="form-control form-control-sm" required>
                                </div>
                                <div class="col">
                                    <label class="form-label" style="font-size:12px">Date</label>
                                    <input type="date" name="Pro_date" id="ep_date" class="form-control form-control-sm" required>
                                </div>
                            </div>
                            <div class="mb-1">
                                <label class="form-label" style="font-size:12px">Image</label>
                                <input type="file" name="Pro_image" id="ep_image" class="form-control form-control-sm">
                                <img id="ep_preview" src="" class="mt-2 rounded" style="width:48px; height:48px; object-fit:cover; display:none;">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary btn-sm">Save</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="modal fade" id="createProductModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-sm" style="max-width: 360px;">
                <form id="createProductForm" method="POST" action="{{ route('dashboard.product.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">create Product</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-1" style="max-height:50vh; overflow-y:auto;">
                            <div class="mb-1">
                                <label class="form-label" style="font-size:12px">Name</label>
                                <input type="text" name="Pro_name" id="cp_name" class="form-control form-control-sm" required>
                            </div>
                            <div class="mb-1">
                                <label class="form-label" style="font-size:12px">Description</label>
                                <textarea name="Pro_description" id="cp_desc" class="form-control form-control-sm" rows="2"></textarea>
                            </div>
                            <div class="mb-1">
                                <label class="form-label" style="font-size:12px">Category</label>
                                <select name="Pro_category" id="cp_cat" class="form-select form-select-sm" required>
                                    <option disabled selected>Select Category</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->Cat_id }}">{{ $cat->Cat_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="row g-1 mb-1">
                                <div class="col">
                                    <label class="form-label" style="font-size:12px">Color</label>
                                    <input type="text" name="Pro_color" id="cp_color" class="form-control form-control-sm">
                                </div>
                                <div class="col">
                                    <label class="form-label" style="font-size:12px">Size</label>
                                    <input type="text" name="Pro_size" id="cp_size" class="form-control form-control-sm">
                                </div>
                            </div>
                            <div class="row g-1 mb-1">
                                <div class="col">
                                    <label class="form-label" style="font-size:12px">Price</label>
                                    <input type="number" step="0.01" name="Pro_price" id="cp_price" class="form-control form-control-sm" required>
                                </div>
                                <div class="col">
                                    <label class="form-label" style="font-size:12px">Date</label>
                                    <input type="date" name="Pro_date" id="cp_date" class="form-control form-control-sm" required>
                                </div>
                            </div>
                            <div class="mb-1">
                                <label class="form-label" style="font-size:12px">Image</label>
                                <input type="file" name="Pro_image" id="cp_image" class="form-control form-control-sm">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary btn-sm">Save</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        <div style="max-height: 300px; overflow-y: auto;">
            <table class="table align-middle">
                <thead class="table-light" style="position: sticky; top: 0; z-index: 1;">
                <tr>
                    <th>No</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Color</th>
                    <th>Size</th>
                    <th>Price</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
                </thead>

                <tbody>
                        @foreach($products as $p)
                        <tr>
                            <td>{{ $p->Pro_id }}</td>

                            <td>
                                <img src="/uploads/products/{{ $p->Pro_image }}" 
                                    width="60" height="60" 
                                    class="rounded"
                                    style="object-fit: cover;">
                            </td>

                            <td>{{ $p->Pro_name }}</td>
                            <td>{{ $p->Pro_category }}</td>
                            <td>{{ $p->Pro_color ?? 'N/A' }}</td>
                            <td>{{ $p->Pro_size ?? 'N/A' }}</td>

                            <td>${{ number_format($p->Pro_price, 2) }}</td>

                            <td>{{ $p->Pro_date }}</td>

                            <td>
                                <a href="#" class="btn btn-sm btn-primary btn-edit-product"
                                data-update-url="{{ route('product.update', $p->Pro_id) }}"
                                data-name="{{ $p->Pro_name }}"
                                data-desc="{{ $p->Pro_description }}"
                                data-cat="{{ $p->Pro_category }}"
                                data-color="{{ $p->Pro_color }}"
                                data-size="{{ $p->Pro_size }}"
                                data-price="{{ $p->Pro_price }}"
                                data-date="{{ $p->Pro_date }}"
                                data-image="/uploads/products/{{ $p->Pro_image }}"
                                >Edit</a>
                                <form action="{{ route('product.delete', $p->Pro_id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.querySelectorAll('.btn-edit-product').forEach(function(btn){
    btn.addEventListener('click', function(e){
        e.preventDefault();
        const form = document.getElementById('editProductForm');
        form.action = this.dataset.updateUrl;
        document.getElementById('ep_name').value = this.dataset.name || '';
        document.getElementById('ep_desc').value = this.dataset.desc || '';
        document.getElementById('ep_cat').value = this.dataset.cat || '';
        document.getElementById('ep_color').value = this.dataset.color || '';
        document.getElementById('ep_size').value = this.dataset.size || '';
        document.getElementById('ep_price').value = this.dataset.price || '';
        document.getElementById('ep_date').value = this.dataset.date || '';
        const preview = document.getElementById('ep_preview');
        if (this.dataset.image) {
            preview.src = this.dataset.image;
            preview.style.display = 'block';
        } else {
            preview.style.display = 'none';
        }
        const modal = new bootstrap.Modal(document.getElementById('editProductModal'));
        modal.show();
    });
});

document.getElementById('btnCreateProduct').addEventListener('click', function(){
    document.getElementById('createProductForm').reset();
    const modal = new bootstrap.Modal(document.getElementById('createProductModal'));
    modal.show();
});
</script>
@endsection
