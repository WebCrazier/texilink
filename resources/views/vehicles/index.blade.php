@extends('home')
<style>
    /* Basic form styling */
    .form-group {
        width: 100%;
        max-width: 400px;
        margin: 20px auto;
    }
    .form-label {
        font-weight: bold;
        margin-bottom: 5px;
    }
    /* Card input container */
    #card-element {
        padding: 10px;
        border: 1px solid #ced4da;
        border-radius: 4px;
        font-size: 16px;
        background-color: #f9f9f9;
    }
    #card-errors {
        color: red;
        margin-top: 10px;
        font-size: 14px;
    }
</style>

@section('content')
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <!-- Modal for Adding a New Vehicle -->
    <div class="modal fade" id="vehiclescreate" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel1">Add Vehicle</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('vehicles-store') }}" method="post">
                    @csrf
                    <div class="modal-body">
                        <div class="row mb-3">
                            <div class="col mb-0">
                                <label for="association_id" class="form-label">Select Association</label>
                                <select class="form-control" name="association_id" id="association_id" required>
                                    @foreach($associations as $association)
                                        <option value="{{ $association->id }}">{{ $association->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col mb-0">
                                <label for="owner_id" class="form-label">Select Owner</label>
                                <select class="form-control" name="owner_id" id="owner_id" required>
                                    @foreach($owners as $owner)
                                        <option value="{{ $owner->id }}">{{ $owner->owner_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col">
                                <label for="vehicle_id" class="form-label">Vehicle Id</label>
                                <input type="text" name="vehicle_id" id="vehicle_id" class="form-control" placeholder="Enter Vehicle Id" required />
                            </div>
                        </div>
                        <div class="row mb-4">
                            <div class="col">
                                <label for="make" class="form-label">Make</label>
                                <input type="text" id="make" name="make" class="form-control" placeholder="Enter Make" required />
                            </div>
                        </div>
                        <div class="row mb-4">
                            <div class="col">
                                <label for="model" class="form-label">Model</label>
                                <input type="text" id="model" name="model" class="form-control" placeholder="Enter Model" required />
                            </div>
                        </div>
                        <div class="row mb-4">
                            <div class="col">
                                <label for="color" class="form-label">Color</label>
                                <input type="text" id="color" name="color" class="form-control" placeholder="Enter Color" required />
                            </div>
                        </div>
                        <div class="row mb-4">
                            <div class="col">
                                <label for="number_plate" class="form-label">Number Plate</label>
                                <input type="text" id="number_plate" name="number_plate" class="form-control" placeholder="Enter Number Plate" required />
                            </div>
                        </div>
                        <div class="row mb-4">
                            <div class="col">
                                <label for="vin_number" class="form-label">VIN Number (17 Characters, Uppercase)</label>
                                <input type="text" id="vin_number" name="vin_number" class="form-control" placeholder="Enter VIN Number" required maxlength="17" pattern="^[A-HJ-NPR-Z0-9]{17}$" title="Must be exactly 17 characters long and contain uppercase letters or numbers only." />
                            </div>
                        </div>
                        <div class="row mb-4">
                            <div class="col">
                                <label for="engine_number" class="form-label">Engine Number</label>
                                <input type="text" id="engine_number" name="engine_number" class="form-control" placeholder="Enter Engine Number" required />
                            </div>
                        </div>
                        <div class="row mb-4">
                            <div class="col">
                                <label for="license_disc_expiry" class="form-label">License Disc Expiry</label>
                                <input type="date" id="license_disc_expiry" name="license_disc_expiry" class="form-control" required min="{{ date('Y-m-d') }}" />
                            </div>
                        </div>
                        <div class="row mb-4">
                            <div class="col">
                                <label for="operator_license_expiry" class="form-label">Operator License Expiry</label>
                                <input type="date" id="operator_license_expiry" name="operator_license_expiry" class="form-control" required min="{{ date('Y-m-d') }}" />
                            </div>
                        </div>
                        <div class="row mb-4">
                            <div class="col">
                                <label for="year_model" class="form-label">Year Model</label>
                                <input type="number" id="year_model" name="year_model" class="form-control" placeholder="Enter Year Model" required />
                            </div>
                        </div>
                        <div class="row mb-4">
                            <div class="col">
                                <label for="carry_load_capacity" class="form-label">Carry Load Capacity</label>
                                <input type="number" id="carry_load_capacity" name="carry_load_capacity" class="form-control" placeholder="Enter Carry Load Capacity" required />
                            </div>
                        </div>
                        <div class="row mb-4">
                            <div class="col">
                                <label for="fuel_type" class="form-label">Fuel Type</label>
                                <select id="fuel_type" name="fuel_type" class="form-control" required>
                                    <option value="Petrol">Petrol</option>
                                    <option value="Diesel">Diesel</option>
                                </select>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col">
                                <label for="linked_associations" class="form-label">Linked Associations</label>
                                <input type="text" id="linked_associations" name="linked_associations" class="form-control" placeholder="Enter Linked Associations" required />
                            </div>
                        </div>
                        <!-- Hidden input to set default problem description -->
                        <input type="hidden" name="problem_description" value="In Service">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Create Vehicle</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Table to Display Vehicles Data -->
    <div class="row">
        <div class="card">
            <div class="card-header  d-flex justify-content-end align-items-center  ">
                <div class="dt-action-buttons text-end pt-6 pt-md-0 mx-2">
                    <div class="dt-buttons btn-group">
                        <a href="{{ route('download.invoices') }}" class="btn btn-secondary create-new btn-primary waves-effect waves-light">
            <span>
                <i class="ti ti-download me-sm-1"></i>
                <span class="d-none d-sm-inline-block">Download All Invoices</span>
            </span>
                        </a>
                    </div>
                </div>
                <div class="dt-action-buttons text-end pt-6 pt-md-0 mx-2">
                    <div class="dt-buttons btn-group">
                        <button class="btn btn-secondary create-new btn-primary waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#vehiclescreate" type="button">
                            <span>
                                <i class="ti ti-plus me-sm-1"></i>
                                <span class="d-none d-sm-inline-block">Add New Vehicle</span>
                            </span>
                        </button>
                    </div>
                </div>
            </div>
            <div class="card-datatable table-responsive">
                <table class=" table">
                    <thead>
                    <tr>
                        <th>Id</th>
                        <th>Owner Name</th>
                        <th>Make</th>
                        <th>Model</th>
                        <th>Number Plate</th>
                        <th>VIN Number</th>
                        <th>Status</th>
                        <th>Please CheckOut</th>
                        <th>Status Changed At</th>

                        <th>Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($vehicles as $vehicle)
                        <tr>
                            <td>{{ $vehicle->id }}</td>
                            <td>{{ $vehicle->owner->owner_name }}</td>
                            <td>{{ $vehicle->make }}</td>
                            <td>{{ $vehicle->model }}</td>
                            <td>{{ $vehicle->number_plate }}</td>
                            <td>{{ $vehicle->vin_number }}</td>
                            <td>
                                @if($vehicle->problem_description === 'In Service')
                                    <span class="badge bg-success">{{ $vehicle->problem_description }}</span>
                                @else
                                    <span class="badge bg-danger">{{ $vehicle->problem_description }}</span>
                                @endif
                            </td>
                            <td>
                                @if($vehicle->vehicle_payment === 'cash_on_hand' || $vehicle->vehicle_payment === 'payment_with_bank' || $vehicle->vehicle_payment === 'other_payment')
                                    <span class="badge bg-success" type="button">Checked</span>
                                @else
                                    <span class="badge bg-danger" data-bs-toggle="modal" data-bs-target="#vehiclespayment{{ $vehicle->id }}" type="button">CheckOut!</span>
                                @endif
                            </td>

                            <td>{{ $vehicle->status_changed_at ? \Carbon\Carbon::parse($vehicle->status_changed_at)->format('Y-m-d H:i') : '-' }}</td>

                            <td>
                                <div class="dropdown">
                                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                        <i class="ti ti-dots-vertical"></i>
                                    </button>
                                    <div class="dropdown-menu">
                                        <a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#vehicleedit{{ $vehicle->id }}"><i class="ti ti-pencil me-1"></i> Edit</a>
                                        <a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#vehicleview{{ $vehicle->id }}"><i class="fa-regular fa-eye me-1"></i> View</a>
                                         <form action="{{ route('vehicles-delete', ['id' => $vehicle->id]) }}" method="post" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="dropdown-item"><i class="ti ti-trash me-1"></i> Delete</button>
                                        </form>
                                        <a class="dropdown-item" href="{{ route('vehicles.invoice', ['id' => $vehicle->id]) }}">
                                            <i class="fa-regular fa-file me-1"></i> Invoice
                                        </a>

                                    </div>
                                </div>
                            </td>
                        </tr>

                        <!-- Modal for Editing Vehicle -->
                        <div class="modal fade" id="vehicleedit{{ $vehicle->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel1">Update Vehicle</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form action="{{ route('vehicles-update', ['id' => $vehicle->id]) }}" method="post">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-body">
                                            <div class="row mb-3">
                                                <div class="col mb-0">
                                                    <label for="association_id" class="form-label">Select Association</label>
                                                    <select class="form-control" name="association_id" id="association_id" required>
                                                        @foreach($associations as $association)
                                                            <option value="{{ $association->id }}" @if($association->id == $vehicle->association_id) selected @endif>{{ $association->name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="row mb-3">
                                                <div class="col mb-0">
                                                    <label for="owner_id" class="form-label">Select Owner</label>
                                                    <select class="form-control" name="owner_id" id="owner_id" required>
                                                        @foreach($owners as $owner)
                                                            <option value="{{ $owner->id }}" @if($owner->id == $vehicle->owner_id) selected @endif>{{ $owner->owner_name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="row mb-4">
                                                <div class="col">
                                                    <label for="vehicle_id" class="form-label">Vehicle Id</label>
                                                    <input type="text" name="vehicle_id" value="{{ $vehicle->vehicle_id }}" id="vehicle_id" class="form-control" required />
                                                </div>
                                            </div>
                                            <div class="row mb-4">
                                                <div class="col">
                                                    <label for="make" class="form-label">Make</label>
                                                    <input type="text" id="make" name="make" value="{{ $vehicle->make }}" class="form-control" required />
                                                </div>
                                            </div>
                                            <div class="row mb-4">
                                                <div class="col">
                                                    <label for="model" class="form-label">Model</label>
                                                    <input type="text" id="model" name="model" value="{{ $vehicle->model }}" class="form-control" required />
                                                </div>
                                            </div>
                                            <div class="row mb-4">
                                                <div class="col">
                                                    <label for="color" class="form-label">Color</label>
                                                    <input type="text" id="color" name="color" value="{{ $vehicle->color }}" class="form-control" required />
                                                </div>
                                            </div>
                                            <div class="row mb-4">
                                                <div class="col">
                                                    <label for="number_plate" class="form-label">Number Plate</label>
                                                    <input type="text" id="number_plate" name="number_plate" value="{{ $vehicle->number_plate }}" class="form-control" required />
                                                </div>
                                            </div>
                                            <div class="row mb-4">
                                                <div class="col">
                                                    <label for="vin_number" class="form-label">VIN Number (17 Characters, Uppercase)</label>
                                                    <input type="text" id="vin_number" name="vin_number" value="{{ $vehicle->vin_number }}" class="form-control" required maxlength="17" pattern="^[A-HJ-NPR-Z0-9]{17}$" title="Must be exactly 17 characters long and contain uppercase letters or numbers only." />
                                                </div>
                                            </div>
                                            <div class="row mb-4">
                                                <div class="col">
                                                    <label for="engine_number" class="form-label">Engine Number</label>
                                                    <input type="text" id="engine_number" name="engine_number" value="{{ $vehicle->engine_number }}" class="form-control" required />
                                                </div>
                                            </div>
                                            <div class="row mb-4">
                                                <div class="col">
                                                    <label for="license_disc_expiry" class="form-label">License Disc Expiry</label>
                                                    <input type="date" id="license_disc_expiry" name="license_disc_expiry" value="{{ $vehicle->license_disc_expiry }}" class="form-control" required min="{{ date('Y-m-d') }}" />
                                                </div>
                                            </div>
                                            <div class="row mb-4">
                                                <div class="col">
                                                    <label for="operator_license_expiry" class="form-label">Operator License Expiry</label>
                                                    <input type="date" id="operator_license_expiry" name="operator_license_expiry" value="{{ $vehicle->operator_license_expiry }}" class="form-control" required min="{{ date('Y-m-d') }}" />
                                                </div>
                                            </div>
                                            <div class="row mb-4">
                                                <div class="col">
                                                    <label for="year_model" class="form-label">Year Model</label>
                                                    <input type="number" id="year_model" name="year_model" value="{{ $vehicle->year_model }}"  class="form-control" placeholder="Enter Year Model" required />
                                                </div>
                                            </div>
                                            <div class="row mb-4">
                                                <div class="col">
                                                    <label for="carry_load_capacity" class="form-label">Carry Load Capacity</label>
                                                    <input type="number" id="carry_load_capacity" name="carry_load_capacity" value="{{ $vehicle->carry_load_capacity }}"  class="form-control" placeholder="Enter Carry Load Capacity" required />
                                                </div>
                                            </div>
                                            <div class="row mb-4">
                                                <div class="col">
                                                    <label for="fuel_type" class="form-label">Fuel Type</label>
                                                    <select id="fuel_type" name="fuel_type" class="form-control" value="{{ $vehicle->fuel_type }}" required>
                                                        <option value="Petrol">Petrol</option>
                                                        <option value="Diesel">Diesel</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="row mb-4">
                                                <div class="col">
                                                    <label for="linked_associations" class="form-label">Linked Associations</label>
                                                    <input type="text" id="linked_associations" name="linked_associations" value="{{ $vehicle->linked_associations }}" class="form-control" required />
                                                </div>
                                            </div>
                                            <div class="row mb-4">
                                                <div class="col">
                                                    <label for="problem_description" class="form-label">Problem Description</label>
                                                    <select class="form-control" name="problem_description" id="problem_description">

                                                        @foreach($problems as $problem)
                                                            <option value="{{ $problem }}" @if($vehicle->problem_description == $problem) selected @endif>
                                                                {{ $problem }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Close</button>
                                            <button type="submit" class="btn btn-primary">Update Vehicle</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                         {{--  MOdel for Payment methord or vehicles   --}}
                        <div class="modal fade" id="vehiclespayment{{ $vehicle->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Vehicle CheckOut</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form action="{{ route('vehicles.checkout',['id' => $vehicle->id]) }}" method="post" id="payment-form">
                                        @csrf
                                        <div class="modal-body ">
                                            <div class="row px-2">
                                                    <div class="form-check d-flex align-items-center">
                                                        <input type="radio" class="me-1 form-check-input" value="cash_on_hand" id="vehicle_payment" name="vehicle_payment"  />
                                                        <label for="vehicle_payment" class="form-check-label  ">  Cash On Hand </label>
                                                    </div>
                                                <div class="form-check d-flex align-items-center">
                                                        <input type="radio" class="me-1 form-check-input"  value="payment_with_bank" id="vehicle_payment" name="vehicle_payment"  />
                                                    <label for="vehicle_payment" class="form-check-label  ">Payment With Bank </label>
                                                </div>
                                                <div class="form-check d-flex align-items-center">
                                                        <input type="radio" class="me-1 form-check-input"  value="other_payment" id="vehicle_payment" name="vehicle_payment"  />
                                                    <label for="vehicle_payment" class="form-check-label ">Other</label>
                                            </div>
                                                <!-- Stripe Card Element -->

                                            </div>
                                        </div>
                                        <div class="modal-footer d-flex justify-content-start">
                                            <button type="submit" class="btn btn-primary">pay</button>
                                        </div>
                                    </form>

                                    <!-- Include Stripe JS -->

                                </div>
                            </div>
                        </div>


                        <!-- Modal for Viewing Vehicle -->
                        <div class="modal fade" id="vehicleview{{ $vehicle->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel1">View Vehicle</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label for="owner_name" class="form-label"><strong>Owner Name</strong></label>
                                            <input type="text" id="owner_name" class="form-control" value="{{ $vehicle->owner->owner_name }}" readonly>
                                        </div>

                                        <div class="mb-3">
                                            <label for="make" class="form-label"><strong>Make</strong></label>
                                            <input type="text" id="make" class="form-control" value="{{ $vehicle->make }}" readonly>
                                        </div>

                                        <div class="mb-3">
                                            <label for="model" class="form-label"><strong>Model</strong></label>
                                            <input type="text" id="model" class="form-control" value="{{ $vehicle->model }}" readonly>
                                        </div>

                                        <div class="mb-3">
                                            <label for="color" class="form-label"><strong>Color</strong></label>
                                            <input type="text" id="color" class="form-control" value="{{ $vehicle->color }}" readonly>
                                        </div>

                                        <div class="mb-3">
                                            <label for="number_plate" class="form-label"><strong>Number Plate</strong></label>
                                            <input type="text" id="number_plate" class="form-control" value="{{ $vehicle->number_plate }}" readonly>
                                        </div>

                                        <div class="mb-3">
                                            <label for="vin_number" class="form-label"><strong>VIN Number</strong></label>
                                            <input type="text" id="vin_number" class="form-control" value="{{ $vehicle->vin_number }}" readonly>
                                        </div>

                                        <div class="mb-3">
                                            <label for="engine_number" class="form-label"><strong>Engine Number</strong></label>
                                            <input type="text" id="engine_number" class="form-control" value="{{ $vehicle->engine_number }}" readonly>
                                        </div>

                                        <div class="mb-3">
                                            <label for="license_disc_expiry" class="form-label"><strong>License Disc Expiry</strong></label>
                                            <input type="date" id="license_disc_expiry" class="form-control" value="{{ $vehicle->license_disc_expiry }}" readonly>
                                        </div>

                                        <div class="mb-3">
                                            <label for="operator_license_expiry" class="form-label"><strong>Operator License Expiry</strong></label>
                                            <input type="date" id="operator_license_expiry" class="form-control" value="{{ $vehicle->operator_license_expiry }}" readonly>
                                        </div>
                                        <div class="row mb-4">
                                            <div class="col">
                                                <label for="year_model" class="form-label">Year Model</label>
                                                <input type="number" id="year_model" name="year_model" value="{{ $vehicle->year_model }}" class="form-control" placeholder="Enter Year Model" readonly />
                                            </div>
                                        </div>
                                        <div class="row mb-4">
                                            <div class="col">
                                                <label for="carry_load_capacity" class="form-label">Carry Load Capacity</label>
                                                <input type="number" id="carry_load_capacity" name="carry_load_capacity" value="{{ $vehicle->carry_load_capacity }}"  class="form-control" placeholder="Enter Carry Load Capacity" readonly />
                                            </div>
                                        </div>
                                        <div class="row mb-4">
                                            <div class="col">
                                                <label for="fuel_type" class="form-label">Fuel Type</label>
                                                <select id="fuel_type" name="fuel_type" class="form-control" value="{{ $vehicle->fuel_type }}" readonly>
                                                    <option value="Petrol">Petrol</option>
                                                    <option value="Diesel">Diesel</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label for="linked_associations" class="form-label"><strong>Linked Associations</strong></label>
                                            <input type="text" id="linked_associations" class="form-control" value="{{ $vehicle->linked_associations }}" readonly>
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
