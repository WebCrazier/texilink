@extends('home')

@section('content')
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <!-- Modal for Adding a New Association Fee -->
    <div class="modal fade" id="associationfeecreate" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add Association Fee</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('association-fee-store') }}" method="post">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-4">
                            <label for="association_id" class="form-label">Association</label>
                            <select name="association_id" class="form-control" required>
                                <option value="">Select Association</option>
                                @foreach($associations as $association)
                                    <option value="{{ $association->id }}">{{ $association->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-4">
                            <label for="fee_type_id" class="form-label">Fee Type</label>
                            <select name="fee_type_id" class="form-control" required>
                                <option value="">Select Fee Type</option>
                                @foreach($feeTypes as $feeType)
                                    <option value="{{ $feeType->id }}">{{ $feeType->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-4">
                            <label for="amount" class="form-label">Amount</label>
                            <input type="number" name="amount" id="amount" class="form-control" step="0.01" required />
                        </div>
                        <div class="mb-4">
                            <label for="payment_frequency" class="form-label">Payment Frequency</label>
                            <select name="payment_frequency" class="form-control" required>
                                <option value="daily">Daily</option>
                                <option value="weekly">Weekly</option>
                                <option value="monthly">Monthly</option>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label for="start_date" class="form-label">Start Date</label>
                            <input type="date" name="start_date" class="form-control" required />
                        </div>
                        <div class="mb-4">
                            <label for="last_generated_date" class="form-label">Last Generated Date</label>
                            <input type="date" name="last_generated_date" class="form-control" />
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Create Association Fee</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Table to Display Association Fees -->
    <div class="row">
        <div class="card">
            <div class="card-header flex-column flex-md-row">
                <div class="dt-action-buttons text-end pt-6 pt-md-0">
                    <div class="dt-buttons btn-group">
                        <button class="btn btn-secondary create-new btn-primary" data-bs-toggle="modal" data-bs-target="#associationfeecreate" type="button">
                            <span>
                                <i class="ti ti-plus me-sm-1"></i>
                                <span class="d-none d-sm-inline-block ">Add New Association Fee</span>
                            </span>
                        </button>
                        <a href="{{ route('association-fee-report', ['associationId' => $association->id]) }}" class="btn btn-secondary ms-2">
                            <span>
                                <i class="ti ti-file-download me-sm-1"></i>
                                <span class="d-none d-sm-inline-block">Download Report</span>
                            </span>
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-datatable table-responsive">
                <table class=" table">
                    <thead>
                    <tr>
                        <th>Id</th>
                        <th>Association</th>
                        <th>Fee Type</th>
                        <th>Amount</th>
                        <th>Payment Frequency</th>
                        <th>Start Date</th>
                        <th>Last Generated Date</th>
                        <th>Payment Status</th>
                        <th>Paid At</th> <!-- New column for Paid At -->
                        <th>Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($associationFees as $associationFee)
                        <tr>
                            <td>{{ $associationFee->id }}</td>
                            <td>{{ $associationFee->association->name }}</td>
                            <td>{{ $associationFee->feeType->name }}</td>
                            <td>{{ $associationFee->amount }}</td>
                            <td>{{ ucfirst($associationFee->payment_frequency) }}</td>
                            <td>{{ \Carbon\Carbon::parse($associationFee->start_date)->format('Y-m-d') }}</td>
                            <td>{{ $associationFee->last_generated_date ? \Carbon\Carbon::parse($associationFee->last_generated_date)->format('Y-m-d') : '-' }}</td>
                            <td>
                                <button class="btn btn-{{ $associationFee->payment_status == 'paid' ? 'success' : 'warning' }} pay-btn" data-bs-toggle="modal" data-bs-target="#paymentModal{{ $associationFee->id }}">
                                    {{ ucfirst($associationFee->payment_status) }}
                                </button>
                            </td>
                            <td>
                                {{ $associationFee->paid_at ? \Carbon\Carbon::parse($associationFee->paid_at)->format('Y-m-d H:i:s') : '-' }} <!-- Display Paid At -->
                            </td>
                            <td>
                                <div class="dropdown">
                                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                        <i class="ti ti-dots-vertical"></i>
                                    </button>
                                    <div class="dropdown-menu">
                                        <button class="dropdown-item" data-bs-toggle="modal" data-bs-target="#associationfeeedit{{ $associationFee->id }}">
                                            <i class="ti ti-pencil me-1"></i> Edit
                                        </button>
                                        <button class="dropdown-item" data-bs-toggle="modal" data-bs-target="#associationfeeshow{{ $associationFee->id }}">
                                            <i class="ti ti-eye me-1"></i> View
                                        </button>
                                        <form action="{{ route('association-fee-delete', ['id' => $associationFee->id]) }}" method="post" style="display:inline;">
                                            @csrf
                                            <button type="submit" class="dropdown-item">
                                                <i class="ti ti-trash me-1"></i> Delete
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </td>
                        </tr>

                        <!-- Modal for Payment -->
                        <div class="modal fade" id="paymentModal{{ $associationFee->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Pay Association Fee</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <form id="payment-form{{ $associationFee->id }}" method="POST" action="{{ route('association-fee-pay', ['id' => $associationFee->id]) }}">
                                            @csrf
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="payment_method" value="hand" id="paymentMethodHand{{ $associationFee->id }}">
                                                <label class="form-check-label" for="paymentMethodHand{{ $associationFee->id }}">Payment with Hand</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="payment_method" value="bank" id="paymentMethodBank{{ $associationFee->id }}">
                                                <label class="form-check-label" for="paymentMethodBank{{ $associationFee->id }}">Payment in Bank</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="payment_method" value="other" id="paymentMethodOther{{ $associationFee->id }}">
                                                <label class="form-check-label" for="paymentMethodOther{{ $associationFee->id }}">Other Method</label>
                                            </div>
                                            <button type="submit" class="btn btn-primary mt-4">Pay</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Modal for Editing Association Fee -->
                        <div class="modal fade" id="associationfeeedit{{ $associationFee->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Update Association Fee</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form action="{{ route('association-fee-update', ['id' => $associationFee->id]) }}" method="post">
                                        @csrf
                                        <div class="modal-body">
                                            <div class="mb-4">
                                                <label for="association_id" class="form-label">Association</label>
                                                <select name="association_id" class="form-control" required>
                                                    @foreach($associations as $association)
                                                        <option value="{{ $association->id }}" @if($association->id == $associationFee->association_id) selected @endif>
                                                            {{ $association->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="mb-4">
                                                <label for="fee_type_id" class="form-label">Fee Type</label>
                                                <select name="fee_type_id" class="form-control" required>
                                                    @foreach($feeTypes as $feeType)
                                                        <option value="{{ $feeType->id }}" @if($feeType->id == $associationFee->fee_type_id) selected @endif>
                                                            {{ $feeType->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="mb-4">
                                                <label for="amount" class="form-label">Amount</label>
                                                <input type="number" name="amount" id="amount" class="form-control" value="{{ $associationFee->amount }}" step="0.01" required />
                                            </div>
                                            <div class="mb-4">
                                                <label for="payment_frequency" class="form-label">Payment Frequency</label>
                                                <select name="payment_frequency" class="form-control" required>
                                                    <option value="daily" @if($associationFee->payment_frequency == 'daily') selected @endif>Daily</option>
                                                    <option value="weekly" @if($associationFee->payment_frequency == 'weekly') selected @endif>Weekly</option>
                                                    <option value="monthly" @if($associationFee->payment_frequency == 'monthly') selected @endif>Monthly</option>
                                                </select>
                                            </div>
                                            <div class="mb-4">
                                                <label for="start_date" class="form-label">Start Date</label>
                                                <input type="date" name="start_date" class="form-control" value="{{ $associationFee->start_date }}" required />
                                            </div>
                                            <div class="mb-4">
                                                <label for="last_generated_date" class="form-label">Last Generated Date</label>
                                                <input type="date" name="last_generated_date" class="form-control" value="{{ $associationFee->last_generated_date }}" />
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            <button type="submit" class="btn btn-primary">Update Association Fee</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Modal for Viewing Association Fee -->
                        <div class="modal fade" id="associationfeeshow{{ $associationFee->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">View Association Fee Details</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <p><strong>Association:</strong> {{ $associationFee->association->name }}</p>
                                        <p><strong>Fee Type:</strong> {{ $associationFee->feeType->name }}</p>
                                        <p><strong>Amount:</strong> {{ $associationFee->amount }}</p>
                                        <p><strong>Payment Frequency:</strong> {{ ucfirst($associationFee->payment_frequency) }}</p>
                                        <p><strong>Start Date:</strong> {{ \Carbon\Carbon::parse($associationFee->start_date)->format('Y-m-d') }}</p>
                                        <p><strong>Last Generated Date:</strong> {{ $associationFee->last_generated_date ? \Carbon\Carbon::parse($associationFee->last_generated_date)->format('Y-m-d') : '-' }}</p>
                                        <p><strong>Payment Status:</strong> {{ ucfirst($associationFee->payment_status) }}</p>
                                        <p><strong>Paid At:</strong> {{ $associationFee->paid_at ? \Carbon\Carbon::parse($associationFee->paid_at)->format('Y-m-d H:i:s') : '-' }}</p> <!-- Display Paid At -->
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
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
