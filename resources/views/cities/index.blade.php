@extends('home')

@section('content')
    <!-- Modal for Adding a New Provincial Body -->
    <div class="modal fade" id="addProvincialBodyModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel1">Add Provincial & City</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('cities-store') }}" method="post">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-4">
                            <label for="name" class="form-label">City Name</label>
                            <input type="text" name="name" id="name" class="form-control" placeholder="Enter Body Name" required />
                            @error('name')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-4">
                            <label for="province" class="form-label">Province</label>
                            <select class="form-control" name="province" id="province" required>
                                <option value="KwaZulu-Natal KZN">KwaZulu-Natal KZN</option>
                                <option value="Eastern Cape EC">Eastern Cape EC</option>
                                <option value="Gauteng GP">Gauteng GP</option>
                                <option value="North West NW">North West NW</option>
                                <option value="Mpumalanga MP">Mpumalanga MP</option>
                                <option value="Limpopo LP">Limpopo LP</option>
                                <option value="Western Cape WC">Western Cape WC</option>
                                <option value="Northern Cape NC">Northern Cape NC</option>
                                <option value="Free State FS">Free State FS</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Create Provincial & City</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Table to Display Provincial Bodies -->
    <div class="row">
        <div class="card">
            <div class="card-header flex-column flex-md-row">
                <div class="dt-action-buttons text-end pt-6 pt-md-0">
                    <div class="dt-buttons btn-group">
                        <button class="btn btn-secondary create-new btn-primary waves-effect waves-light" data-bs-toggle="modal"
                                data-bs-target="#addProvincialBodyModal" tabindex="0" aria-controls="DataTables_Table_0" type="button">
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
                        <th>City Name</th>
                        <th>Province</th>
                        <th>Date Created</th>
                        <th>Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($provincialBodies as $provincialBody)
                        <tr>
                            <td>{{ $provincialBody->id }}</td>
                            <td>{{ $provincialBody->name }}</td>
                            <td>{{ $provincialBody->province }}</td>
                            <td>{{ $provincialBody->created_at->format('M d, Y') }}</td>
                            <td>
                                <div class="dropdown">
                                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                        <i class="ti ti-dots-vertical"></i>
                                    </button>
                                    <div class="dropdown-menu">
                                        <a class="dropdown-item waves-effect" data-bs-toggle="modal"
                                           data-bs-target="#editProvincialBodyModal{{ $provincialBody->id }}"><i class="ti ti-pencil me-1"></i> Edit</a>
                                        <a class="dropdown-item waves-effect" href="{{ route('cities-delete', ['id' => $provincialBody->id]) }}"><i class="ti ti-trash me-1"></i> Delete</a>
                                    </div>
                                </div>
                            </td>
                        </tr>

                        <!-- Modal for Editing Provincial Body -->
                        <div class="modal fade" id="editProvincialBodyModal{{ $provincialBody->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel1">Update Provincial & City</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form action="{{ route('cities-update', ['id' => $provincialBody->id]) }}" method="post">
                                        @csrf
                                        <div class="modal-body">
                                            <div class="mb-4">
                                                <label for="name" class="form-label">City Name</label>
                                                <input type="text" name="name" value="{{ $provincialBody->name }}" id="name" class="form-control" required />
                                            </div>
                                            <div class="mb-4">
                                                <label for="province" class="form-label">Province</label>
                                                <select class="form-control" name="province" id="province" required>
                                                    <option value="KwaZulu-Natal KZN" {{ $provincialBody->province == 'KwaZulu-Natal KZN' ? 'selected' : '' }}>KwaZulu-Natal KZN</option>
                                                    <option value="Eastern Cape EC" {{ $provincialBody->province == 'Eastern Cape EC' ? 'selected' : '' }}>Eastern Cape EC</option>
                                                    <option value="Gauteng GP" {{ $provincialBody->province == 'Gauteng GP' ? 'selected' : '' }}>Gauteng GP</option>
                                                    <option value="North West NW" {{ $provincialBody->province == 'North West NW' ? 'selected' : '' }}>North West NW</option>
                                                    <option value="Mpumalanga MP" {{ $provincialBody->province == 'Mpumalanga MP' ? 'selected' : '' }}>Mpumalanga MP</option>
                                                    <option value="Limpopo LP" {{ $provincialBody->province == 'Limpopo LP' ? 'selected' : '' }}>Limpopo LP</option>
                                                    <option value="Western Cape WC" {{ $provincialBody->province == 'Western Cape WC' ? 'selected' : '' }}>Western Cape WC</option>
                                                    <option value="Northern Cape NC" {{ $provincialBody->province == 'Northern Cape NC' ? 'selected' : '' }}>Northern Cape NC</option>
                                                    <option value="Free State FS" {{ $provincialBody->province == 'Free State FS' ? 'selected' : '' }}>Free State FS</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Close</button>
                                            <button type="submit" class="btn btn-primary">Update Provincial & City</button>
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
