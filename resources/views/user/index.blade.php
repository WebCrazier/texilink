@extends('home')

@section('content')
    <!-- Modal for Adding User -->
    <div class="modal fade" id="usercreate" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel1">Add User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('user-store') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="row mb-4">
                            <div class="col">
                                <label for="nameBasic" class="form-label">Name</label>
                                <input type="text" name="name" id="nameBasic" class="form-control" placeholder="Enter Name" required />
                            </div>
                        </div>
                        <div class="row g-4">
                            <div class="col mb-0">
                                <label for="emailBasic" class="form-label">Email</label>
                                <input type="email" id="emailBasic" class="form-control" name="email" placeholder="xxxx@xxx.xx" required />
                            </div>
                            <div class="col mb-0">
                                <label for="role" class="form-label">Role</label>
                                <select name="role" id="role" class="form-control" required>
                                    <option value="super_admin">Super Administrator</option>
                                    <option value="admin">Administrator</option>
                                    <option value="taxi_operator">Taxi Operator</option>
                                    <option value="driver">Driver</option>
                                    <option value="driver_assistant">Driver Assistant</option>
                                    <option value="rank_marshal">Rank Marshal</option>
                                    <option value="route_patrol">Route Patrol Officer</option>
                                    <option value="hlokomela">Law Enforcement (Hlokomela)</option>
                                </select>
                            </div>
                        </div>
                        <div class="row g-2 mt-3">
                            <div class="col-md-6">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" id="password" name="password" class="form-control" placeholder="Enter password" required />
                            </div>
                            <div class="col-md-6">
                                <label for="avatar" class="form-label">Avatar</label>
                                <input type="file" name="avatar" class="form-control" placeholder="Select User image">
                            </div>
                            <!-- Permissions Checkboxes -->
                            <div class="col-md-6">
                                <label for="avatar" class="form-label">
                                    <input type="checkbox" name="dashboard" value="yes">
                                    Dashboard
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label for="avatar" class="form-label">
                                    <input type="checkbox" name="user_list" value="yes">
                                    User list
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label for="avatar" class="form-label">
                                    <input type="checkbox" name="employee" value="yes">
                                    Employee
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label for="avatar" class="form-label">
                                    <input type="checkbox" name="association" value="yes">
                                    Association
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label for="avatar" class="form-label">
                                    <input type="checkbox" name="owner" value="yes">
                                    Owner
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label for="avatar" class="form-label">
                                    <input type="checkbox" name="vehicles" value="yes">
                                    Vehicles
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label for="avatar" class="form-label">
                                    <input type="checkbox" name="route_modules" value="yes">
                                    Route Modules
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label for="avatar" class="form-label">
                                    <input type="checkbox" name="rank_modules" value="yes">
                                    Rank Modules
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label for="avatar" class="form-label">
                                    <input type="checkbox" name="fee_type" value="yes">
                                    Fee Type
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label for="avatar" class="form-label">
                                    <input type="checkbox" name="association_fee_list" value="yes">
                                    Association Fee List
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label for="avatar" class="form-label">
                                    <input type="checkbox" name="provinces_and_cities" value="yes">
                                    Provinces and Cities
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Create User</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Table to Display User Data -->
    <div class="row">
        <div class="card">
            <div class="card-header flex-column flex-md-row">
                <div class="dt-action-buttons text-end pt-6 pt-md-0">
                    <div class="dt-buttons btn-group">
                        <button class="btn btn-secondary create-new btn-primary waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#usercreate" tabindex="0" aria-controls="DataTables_Table_0" type="button">
                            <span>
                                <i class="ti ti-plus me-sm-1"></i>
                                <span class="d-none d-sm-inline-block">Add New Record</span>
                            </span>
                        </button>
                    </div>
                </div>
            </div>
            <div class="card-datatable table-responsive">
                <table class="dt-responsive table">
                    <thead>
                        <tr>
                            <th>Id</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Date</th>
                            <th>Role</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $index => $user)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td><i class="ti ti-user ti-md text-danger me-4"></i><span class="fw-medium">{{ $user->name }}</span></td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->created_at->format('M d, Y') }}</td>
                                <td><span class="badge bg-label-primary me-1">{{ $user->role }}</span></td>
                                <td>
                                    <div class="dropdown">
                                        <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                            <i class="ti ti-dots-vertical"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item waves-effect" data-bs-toggle="modal" data-bs-target="#useredit{{ $user->id }}"><i class="ti ti-pencil me-1"></i> Edit</a>
                                            <a class="dropdown-item waves-effect" href="{{ route('user-delete', ['id' => $user->id]) }}"><i class="ti ti-trash me-1"></i> Delete</a>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <!-- Update Modal -->
                            <div class="modal fade" id="useredit{{ $user->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalLabel1">Edit User</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <form action="{{ route('user-update', ['id' => $user->id]) }}" method="post" enctype="multipart/form-data">
                                            @csrf
                                            <div class="modal-body">
                                                <div class="row">
                                                    <div class="col mb-4">
                                                        <label for="nameBasic" class="form-label">Name</label>
                                                        <input type="text" value="{{ $user->name }}" name="name" class="form-control" placeholder="Enter Name" />
                                                    </div>
                                                </div>
                                                <div class="row g-4">
                                                    <div class="col mb-0">
                                                        <label for="emailBasic" class="form-label">Email</label>
                                                        <input type="email" class="form-control" name="email" value="{{ $user->email }}" placeholder="xxxx@xxx.xx" />
                                                    </div>
                                                    <div class="col-md-6 mb-0">
                                                        <label for="role" class="form-label">Role</label>
                                                        <select name="role" class="form-control">
                                                            <option value="super_admin" {{ $user->role == 'super_admin' ? 'selected' : '' }}>Super Administrator</option>
                                                            <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Administrator</option>
                                                            <option value="taxi_operator" {{ $user->role == 'taxi_operator' ? 'selected' : '' }}>Taxi Operator</option>
                                                            <option value="driver" {{ $user->role == 'driver' ? 'selected' : '' }}>Driver</option>
                                                            <option value="driver_assistant" {{ $user->role == 'driver_assistant' ? 'selected' : '' }}>Driver Assistant</option>
                                                            <option value="rank_marshal" {{ $user->role == 'rank_marshal' ? 'selected' : '' }}>Rank Marshal</option>
                                                            <option value="route_patrol" {{ $user->role == 'route_patrol' ? 'selected' : '' }}>Route Patrol Officer</option>
                                                            <option value="hlokomela" {{ $user->role == 'hlokomela' ? 'selected' : '' }}>Law Enforcement (Hlokomela)</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="row g-2 mt-3">
                                                    <div class="col-md-6">
                                                        <label for="password" class="form-label">Password</label>
                                                        <input type="password" id="password" name="password" class="form-control" placeholder="Enter new password (leave blank to keep current)" />
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label for="avatar" class="form-label">Avatar</label>
                                                        <input type="file" name="avatar" class="form-control" placeholder="Select User image">
                                                    </div>
                                                    @foreach (['dashboard', 'user_list', 'employee', 'fee_type', 'association_fee_list','provinces_and_cities', 'association', 'owner', 'vehicles', 'route_modules', 'rank_modules'] as $permission)
                                                    <div class="col-md-6">
                                                        <label for="{{ $permission }}" class="form-label">
                                                            <input type="checkbox" name="{{ $permission }}" {{ $user->$permission == 'yes' ? 'checked' : '' }} value="yes">
                                                            {{ ucfirst(str_replace('_', ' ', $permission)) }}
                                                        </label>
                                                    </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Close</button>
                                                <button type="submit" class="btn btn-primary">Update User</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@section('script')
<script src="public/assets/js/tables-datatables-advanced.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const roleSelect = document.getElementById('role');
        const checkboxes = document.querySelectorAll('.permission-checkbox');

        function togglePermissions() {
            if (roleSelect.value === 'super_admin') {
                checkboxes.forEach(checkbox => {
                    checkbox.checked = true;
                    checkbox.parentElement.parentElement.style.display = 'none';
                });
            } else {
                checkboxes.forEach(checkbox => {
                    checkbox.checked = false;
                    checkbox.parentElement.parentElement.style.display = 'block';
                });
            }
        }

        roleSelect.addEventListener('change', togglePermissions);
        togglePermissions();
    });
</script>
@endsection
