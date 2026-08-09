@extends('home')

@section('content')
    <!-- Modal for Adding a New Route Module -->
    <div class="modal fade" id="routesmodules" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel1">Add Routes Modules</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('routes-modules-store') }}" method="post">
                    @csrf
                    <div class="modal-body">
                        <div class="row mb-3">
                            <div class="col mb-0">
                                <label for="association_id" class="form-label">Select Associations</label>
                                <select class="form-control" name="association_id" id="association_id" required>
                                    @foreach($associations as $association)
                                        <option value="{{ $association->id }}">{{ $association->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label for="route_number" class="form-label">Route Number</label>
                            <input type="text" name="route_number" id="route_number" class="form-control" placeholder="Enter Route Number" required />
                            @error('route_number')
                            <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-4">
                            <label for="start_point" class="form-label">Start Point</label>
                            <input type="text" id="start_point" name="start_point" class="form-control" placeholder="Enter Start Point" required />
                            @error('start_point')
                            <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-4">
                            <label for="start_point_link" class="form-label">Start Point Link</label>
                            <input type="url" id="start_point_link" name="start_point_link" class="form-control" placeholder="Enter Start Point Link" required />
                            @error('start_point_link')
                            <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-4">
                            <label for="end_point" class="form-label">End Point</label>
                            <input type="text" id="end_point" name="end_point" class="form-control" placeholder="Enter End Point" required />
                        </div>
                        <div class="mb-4">
                            <label for="end_point_link" class="form-label">End Point Link</label>
                            <input type="url" id="end_point_link" name="end_point_link" class="form-control" placeholder="Enter End Point Link" required />
                        </div>
                        <div class="mb-4">
                            <label for="description" class="form-label">Description</label>
                            <textarea id="description" name="description" class="form-control" placeholder="Enter Description"></textarea>
                        </div>
                        <div class="row g-4 mb-3">
                            <div class="col mb-0">
                                <label for="special_route_permission" class="form-label">Special Route Permission</label>
                                <input type="checkbox" id="special_route_permission" value="1" name="special_route_permission" class="form-check-input"  />
                            </div>
                            <div class="col mb-0">
                                <label for="long_distance" class="form-label">Long Distance</label>
                                <input type="checkbox" id="long_distance" value="1" name="long_distance" class="form-check-input"  />
                            </div>
                        </div>
                        {{-- <div class="mb-4">
                            <label for="take_off_register" class="form-label">Take Off Register</label>
                            <input type="text" id="take_off_register" name="take_off_register" class="form-control" placeholder="Enter Take Off Register" required />
                        </div> --}}
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Create Route Module</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Table to Display Route Modules -->
    <div class="row">
        <div class="card">
            <div class="card-header flex-column flex-md-row">
                <div class="dt-action-buttons text-end pt-6 pt-md-0">
                    <div class="dt-buttons btn-group">
                        <button class="btn btn-secondary create-new btn-primary waves-effect waves-light" data-bs-toggle="modal"
                                data-bs-target="#routesmodules" tabindex="0" aria-controls="DataTables_Table_0" type="button">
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
                        <th>Route Number</th>
                        <th>Start Point Link</th>
                        <th>Date</th>
                        <th>Special Route Permission</th>
                        <th>Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($routeModules as $routeModule)
                        <tr>
                            <td>{{ $routeModule->id }}</td>
                            <td>
{{--                                <i class="ti ti-user ti-md text-danger me-4"></i>--}}
                                <span class="fw-medium">{{ $routeModule->route_number }}</span>
                            </td>
                            <td>{{ $routeModule->start_point_link }}</td>
                            <td>{{ $routeModule->created_at->format('M d, Y') }}</td>
                            <td><span class="badge bg-label-primary me-1">{{ $routeModule->special_route_permission ? 'Yes' : 'No' }}</span></td>
                            <td>
                                <div class="dropdown">
                                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                        <i class="ti ti-dots-vertical"></i>
                                    </button>
                                    <div class="dropdown-menu">
                                        <a class="dropdown-item waves-effect" data-bs-toggle="modal"
                                           data-bs-target="#associationedit{{ $routeModule->id }}"><i class="ti ti-pencil me-1"></i> Edit</a>

                                        <a class="dropdown-item waves-effect" data-bs-toggle="modal"
                                           data-bs-target="#routemodulesview{{ $routeModule->id }}"><i class="fa-regular fa-eye me-1"></i> View</a>

                                        <a class="dropdown-item waves-effect" href="{{ route('routes-modules-delete', ['id' => $routeModule->id]) }}"><i class="ti ti-trash me-1"></i> Delete</a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <!-- Modal for Editing Routes Modules -->
                        <div class="modal fade" id="associationedit{{ $routeModule->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel1">Update Routes Modules</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form action="{{ route('routes-modules-update', ['id' => $routeModule->id]) }}" method="post">
                                        @csrf
                                        <div class="modal-body">
                                            <div class="row mb-3">
                                                <div class="col mb-0">
                                                    <label for="association_id" class="form-label">Select Routes</label>
                                                    <select class="form-control" name="association_id" id="association_id" required>
                                                        @foreach($associations as $association)
                                                            <option value="{{ $association->id }}">{{ $association->name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="mb-4">
                                                <label for="route_number" class="form-label">Route Number</label>
                                                <input type="text" name="route_number" value="{{ $routeModule->route_number }}" id="route_number" class="form-control" placeholder="Enter Route Number" required />
                                                @error('route_number')
                                                <div class="text-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <div class="mb-4">
                                                <label for="start_point" class="form-label">Start Point</label>
                                                <input type="text" id="start_point" value="{{ $routeModule->start_point }}" name="start_point" class="form-control" placeholder="Enter Start Point" required />
                                                @error('start_point')
                                                <div class="text-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <div class="mb-4">
                                                <label for="start_point_link" class="form-label">Start Point Link</label>
                                                <input type="url" id="start_point_link" value="{{ $routeModule->start_point_link }}" name="start_point_link" class="form-control" placeholder="Enter Start Point Link" required />
                                                @error('start_point_link')
                                                <div class="text-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <div class="mb-4">
                                                <label for="end_point" class="form-label">End Point</label>
                                                <input type="text" id="end_point" value="{{ $routeModule->end_point }}" name="end_point" class="form-control" placeholder="Enter End Point" required />
                                            </div>
                                            <div class="mb-4">
                                                <label for="end_point_link" class="form-label">End Point Link</label>
                                                <input type="url" id="end_point_link" value="{{ $routeModule->end_point_link }}" name="end_point_link" class="form-control" placeholder="Enter End Point Link" required />
                                            </div>
                                            <div class="mb-4">
                                                <label for="description" class="form-label">Description</label>
                                                <textarea id="description" name="description" class="form-control" placeholder="Enter Description">{{ $routeModule->description }}</textarea>
                                            </div>
                                            <div class="row g-4 mb-3">
                                                <div class="col mb-0">
                                                    <label for="special_route_permission" class="form-label">Special Route Permission</label>
                                                    <input type="checkbox" id="special_route_permission" value="1" name="special_route_permission" {{ $routeModule->special_route_permission ? 'checked' : '' }} class="form-check-input" required />
                                                </div>
                                                <div class="col mb-0">
                                                    <label for="long_distance" class="form-label">Long Distance</label>
                                                    <input type="checkbox" id="long_distance" value="1" name="long_distance" {{ $routeModule->long_distance ? 'checked' : '' }} class="form-check-input" required />
                                                </div>
                                            </div>
                                            {{-- <div class="mb-4">
                                                <label for="take_off_register" class="form-label">Take Off Register</label>
                                                <input type="text" id="take_off_register" value="{{ $routeModule->take_off_register }}" name="take_off_register" class="form-control" placeholder="Enter Take Off Register" required />
                                            </div> --}}
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Close</button>
                                            <button type="submit" class="btn btn-primary">Update Route Module</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Modal for Viewing Route Modules -->
                        <div class="modal fade" id="routemodulesview{{ $routeModule->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel1">View Route Module</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-4">
                                            <label for="module_id" class="form-label">ID</label>
                                            <input type="text" id="module_id" class="form-control" value="{{ $routeModule->id }}" readonly />
                                        </div>
                                        <div class="mb-4">
                                            <label for="route_number" class="form-label">Route Number</label>
                                            <input type="text" id="route_number" name="route_number" class="form-control" value="{{ $routeModule->route_number }}" required readonly  />
                                        </div>
                                        <div class="mb-4">
                                            <label for="start_point" class="form-label">Start Point</label>
                                            <input type="text" id="start_point" name="start_point" class="form-control" value="{{ $routeModule->start_point }}" required readonly  />
                                        </div>
                                        <div class="mb-4">
                                            <label for="start_point_link" class="form-label">Start Point Link</label>
                                            <input type="url" id="start_point_link" name="start_point_link" class="form-control" value="{{ $routeModule->start_point_link }}" required readonly  />
                                        </div>
                                        <div class="mb-4">
                                            <label for="end_point" class="form-label">End Point</label>
                                            <input type="text" id="end_point" name="end_point" class="form-control" value="{{ $routeModule->end_point }}" readonly  />
                                        </div>
                                        <div class="mb-4">
                                            <label for="end_point_link" class="form-label">End Point Link</label>
                                            <input type="url" id="end_point_link" name="end_point_link" class="form-control" value="{{ $routeModule->end_point_link }}"  readonly  />
                                        </div>
                                        <div class="mb-4">
                                            <label for="description" class="form-label">Description</label>
                                            <textarea id="description" name="description" class="form-control" required>{{ $routeModule->description }}</textarea>
                                        </div>
                                        <div class="row g-4 mb-3">
                                            <div class="col mb-0">
                                                <label for="special_route_permission" class="form-label">Special Route Permission</label>
                                                <input type="checkbox" id="special_route_permission" name="special_route_permission" value="1" {{ $routeModule->special_route_permission ? 'checked' : '' }} class="form-check-input" readonly  />
                                            </div>
                                            <div class="col mb-0">
                                                <label for="long_distance" class="form-label">Long Distance</label>
                                                <input type="checkbox" id="long_distance" name="long_distance" value="1" {{ $routeModule->long_distance ? 'checked' : '' }} class="form-check-input" readonly  />
                                            </div>
                                        </div>
                                        {{-- <div class="mb-4">
                                            <label for="take_off_register" class="form-label">Take Off Register</label>
                                            <input type="text" id="take_off_register" name="take_off_register" class="form-control" value="{{ $routeModule->take_off_register }}" readonly />
                                        </div> --}}
                                        <div class="mb-4">
                                            <label for="created_at" class="form-label">Created At</label>
                                            <input type="text" id="created_at" class="form-control" value="{{ $routeModule->created_at->format('M d, Y H:i:s') }}" readonly />
                                        </div>
                                        <div class="mb-4">
                                            <label for="updated_at" class="form-label">Updated At</label>
                                            <input type="text" id="updated_at" class="form-control" value="{{ $routeModule->updated_at->format('M d, Y H:i:s') }}" readonly />
                                        </div>
                                    </div>

                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Close</button>
                                    </div>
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
