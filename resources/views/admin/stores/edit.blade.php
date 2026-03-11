@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Edit Store</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.stores.update', $store) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label for="seller_id" class="form-label">Select Seller <span class="text-danger">*</span></label>
                            <select class="form-select @error('seller_id') is-invalid @enderror" 
                                    id="seller_id" 
                                    name="seller_id" 
                                    required>
                                <option value="">-- Select Seller --</option>
                                @foreach($sellers as $seller)
                                    <option value="{{ $seller->id }}" {{ old('seller_id', $store->seller_id) == $seller->id ? 'selected' : '' }}>
                                        {{ $seller->name }} ({{ $seller->email }})
                                    </option>
                                @endforeach
                            </select>
                            @error('seller_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="name" class="form-label">Store Name <span class="text-danger">*</span></label>
                            <input type="text" 
                                   class="form-control @error('name') is-invalid @enderror" 
                                   id="name" 
                                   name="name" 
                                   value="{{ old('name', $store->name) }}" 
                                   required 
                                   maxlength="255">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="address" class="form-label">Address</label>
                            <textarea class="form-control @error('address') is-invalid @enderror" 
                                      id="address" 
                                      name="address" 
                                      rows="3" 
                                      maxlength="500">{{ old('address', $store->address) }}</textarea>
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" 
                                       type="checkbox" 
                                       id="is_active" 
                                       name="is_active" 
                                       value="1" 
                                       {{ old('is_active', $store->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">
                                    Store is Active
                                </label>
                            </div>
                            <small class="text-muted">Inactive stores won't be visible to buyers</small>
                        </div>
                        
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle"></i> Update Store
                            </button>
                            <a href="{{ route('admin.stores.index') }}" class="btn btn-secondary">
                                <i class="bi bi-x-circle"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Store Info -->
            <div class="card mt-3">
                <div class="card-body">
                    <h6 class="text-muted mb-2">Store Information</h6>
                    <p class="mb-1"><strong>Total Products:</strong> {{ $store->products()->count() }}</p>
                    <p class="mb-1"><strong>Created:</strong> {{ $store->created_at->format('d M Y H:i') }}</p>
                    <p class="mb-0"><strong>Last Updated:</strong> {{ $store->updated_at->format('d M Y H:i') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
