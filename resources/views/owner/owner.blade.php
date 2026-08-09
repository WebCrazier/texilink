@extends('home')
@section('content')
<!-- Modal -->
<div class="modal fade" id="ownerCreate" tabindex="-1" aria-hidden="true">
   <div class="modal-dialog" role="document">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel1">Add Owner</h5>
            <button
               type="button"
               class="btn-close"
               data-bs-dismiss="modal"
               aria-label="Close"></button>
         </div>
         <form action="{{ route('owner-store') }}" method="post">
            @csrf
            <div class="modal-body">
               <div class="row">
                  <div class="col mb-4">
                     <label for="ownerName" class="form-label">Owner/Company Name</label>
                     <input type="text" name="owner_name" id="ownerName" class="form-control" placeholder="Enter Owner/Company Name" />
                  </div>
               </div>
               <div class="row mb-4">
                  <div class="col mb-4">
                     <label for="address" class="form-label">Address</label>
                     <input type="text" name="address" id="address" class="form-control" placeholder="Enter Address" />
                  </div>
               </div>
               <div class="row mb-4">
                  <div class="col mb-4">
                     <label for="contactInfo" class="form-label">Contact Information</label>
                     <input type="text" name="contact_info" id="contactInfo" class="form-control" placeholder="Enter Contact Information" />
                  </div>
               </div>
               <div class="row mb-4">
                  <div class="col">
                     <label for="type" class="form-label">Type</label>
                     <div>
                        <input type="radio" id="individual" name="type" value="individual" class="form-check-input">
                        <label for="individual" class="form-check-label">Individual</label>
                     </div>
                     <div>
                        <input type="radio" id="company" name="type" value="company" class="form-check-input">
                        <label for="company" class="form-check-label">Company</label>
                     </div>
                  </div>
               </div>
            </div>
            <div class="modal-footer">
               <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Close</button>
               <button type="submit" class="btn btn-primary">Create Owner</button>
            </div>
         </form>
      </div>
   </div>
</div>

<div class="row">
   <div class="card">
      <div class="card-header flex-column flex-md-row">
         <div class="dt-action-buttons text-end pt-6 pt-md-0">
            <div class="dt-buttons btn-group">
               <button class="btn btn-secondary create-new btn-primary waves-effect waves-light" data-bs-toggle="modal"
                  data-bs-target="#ownerCreate" tabindex="0" type="button"><span><i class="ti ti-plus me-sm-1"></i> <span class="d-none d-sm-inline-block">Add New Owner</span></span></button>
            </div>
         </div>
      </div>
      <div class="card-datatable table-responsive">
         <table class="dt-responsive table">
            <thead>
               <tr>
                  <th>id</th>
                  <th>Owner/Company Name</th>
                  <th>Address</th>
                  <th>Contact Information</th>
                  <th>Type</th>
                  <th>Action</th>
               </tr>
            </thead>
            <tbody>
               @foreach($owners as $index => $owner)
               <tr>
                  <td>{{ $index+1 }}</td>
                  <td>{{ $owner->owner_name }}</td>
                  <td>{{ $owner->address }}</td>
                  <td>{{ $owner->contact_info }}</td>
                  <td>{{ ucfirst($owner->type) }}</td>
                  <td>
                     <div class="dropdown">
                        <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                        <i class="ti ti-dots-vertical"></i>
                        </button>
                        <div class="dropdown-menu">
                           <a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#ownerEdit{{$owner->id}}"><i class="ti ti-pencil me-1"></i> Edit</a>
                           <a class="dropdown-item" href="{{ route('owner-delete', ['id' => $owner->id]) }}"><i class="ti ti-trash me-1"></i> Delete</a>
                        </div>
                     </div>
                  </td>
               </tr>

               <!-- Update Modal -->
               <div class="modal fade" id="ownerEdit{{$owner->id}}" tabindex="-1" aria-hidden="true">
                  <div class="modal-dialog" role="document">
                     <div class="modal-content">
                        <div class="modal-header">
                           <h5 class="modal-title">Edit Owner</h5>
                           <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="{{ route('owner-update', ['id' => $owner->id]) }}" method="post">
                           @csrf
                           <div class="modal-body">
                              <div class="row">
                                 <div class="col mb-4">
                                    <label for="ownerNameEdit" class="form-label">Owner/Company Name</label>
                                    <input type="text" value="{{$owner->owner_name}}" name="owner_name" id="ownerNameEdit" class="form-control" />
                                 </div>
                              </div>
                              <div class="row mb-4">
                                 <div class="col">
                                    <label for="addressEdit" class="form-label">Address</label>
                                    <input type="text" value="{{$owner->address}}" name="address" id="addressEdit" class="form-control" />
                                 </div>
                              </div>
                              <div class="row mb-4">
                                 <div class="col">
                                    <label for="contactInfoEdit" class="form-label">Contact Information</label>
                                    <input type="text" value="{{$owner->contact_info}}" name="contact_info" id="contactInfoEdit" class="form-control" />
                                 </div>
                              </div>
                              <div class="row mb-4">
                                 <div class="col">
                                    <label for="typeEdit" class="form-label">Type</label>
                                    <div>
                                       <input type="radio" id="individualEdit" name="type" value="individual" {{ $owner->type == 'individual' ? 'checked' : '' }} class="form-check-input">
                                       <label for="individualEdit" class="form-check-label">Individual</label>
                                    </div>
                                    <div>
                                       <input type="radio" id="companyEdit" name="type" value="company" {{ $owner->type == 'company' ? 'checked' : '' }} class="form-check-input">
                                       <label for="companyEdit" class="form-check-label">Company</label>
                                    </div>
                                 </div>
                              </div>
                           </div>
                           <div class="modal-footer">
                              <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Close</button>
                              <button type="submit" class="btn btn-primary">Update Owner</button>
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
