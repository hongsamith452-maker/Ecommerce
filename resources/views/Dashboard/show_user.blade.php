@extends('Dashboard.layoutAdmin')
@section('title', 'Dashboard')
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
        <h4 class="mb-3">User List</h4>
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @php($users = $users ?? [])
        @php($userEdit = $userEdit ?? null)
        @php($totalItems = $totalItems ?? 0)
        @if(empty($users))
            <div class="alert alert-info">No users found.</div>
        @endif

        <div class="modal fade" id="editUserModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <form id="editUserForm" method="POST" action="">
                    @csrf
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Edit User</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">Name</label>
                                <input type="text" id="editName" name="Name" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Username</label>
                                <input type="text" id="editUsername" name="Username" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Type</label>
                                <select id="editType" name="Type" class="form-select">
                                    <option value="customer">Customer</option>
                                    <option value="admin">Admin</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">New Password (optional)</label>
                                <input type="password" id="editPassword" name="Password" class="form-control">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Save</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

       <div style="max-height: 300px; overflow-y: auto;">
            <table class="table align-middle">
                <thead class="table-light" style="position: sticky; top: 0; z-index: 1;">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Username</th>
                        <th>Type</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $p)
                    <tr>
                        <td>{{ $p->User_id }}</td>
                        <td>{{ $p->Name }}</td>
                        <td>{{ $p->Username }}</td>
                        <td>{{ $p->Type ?? 'N/A' }}</td>
                        <td>
                            <a href="#" class="btn btn-sm btn-primary btn-edit-user"
                            data-id="{{ $p->User_id }}"
                            data-name="{{ $p->Name }}"
                            data-username="{{ $p->Username }}"
                            data-type="{{ $p->Type }}"
                            data-update-url="{{ route('user.update', $p->User_id) }}">
                            Edit
                            </a>
                            <form action="{{ route('user.delete', $p->User_id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this user?')">Delete</button>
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
document.querySelectorAll('.btn-edit-user').forEach(function(btn){
    btn.addEventListener('click', function(e){
        e.preventDefault();
        const id = this.dataset.id;
        const name = this.dataset.name;
        const username = this.dataset.username;
        const type = this.dataset.type;
        const form = document.getElementById('editUserForm');
        form.action = this.dataset.updateUrl;
        document.getElementById('editName').value = name || '';
        document.getElementById('editUsername').value = username || '';
        document.getElementById('editType').value = type || 'customer';
        document.getElementById('editPassword').value = '';
        const modalEl = document.getElementById('editUserModal');
        const modal = new bootstrap.Modal(modalEl);
        modal.show();
    });
});
</script>

@endsection
