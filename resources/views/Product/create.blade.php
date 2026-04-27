@extends('layouts.main')

@section('content')

<div class="container my-5">
    <div class="card shadow-sm">
        <div class="card-header bg-secondary text-white">
            <h5 class="mb-0">Create Product</h5>
        </div>

        <div class="card-body">
            {{-- <form action="{{ route('Product.store') }}" method="POST" id="createForm"> --}}
                {{ html()->form('post',route('Product.store'))->class('custom-form')->id('createForm')->open() }}

                <!-- Name -->
                <div class="mb-3">
                    <label class="form-label">Product Name</label>
                    <input type="text" name="name" id="name" 
                        value="{{ old('name')}}" 
                        class="form-control @error('name') is-invalid @enderror">

                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Description -->
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" 
                        class="form-control @error('description') is-invalid @enderror"
                        rows="3">{{ old('description') }}</textarea>

                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Price -->
                <div class="mb-3">
                    <label class="form-label">Price</label>
                    <input type="number" name="price" 
                        value="{{ old('price') }}" 
                        class="form-control @error('price') is-invalid @enderror">

                    @error('price')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Stock -->
                <div class="mb-3">
                    <label class="form-label">Stock Quantity</label>
                    <input type="number" name="stock_quantity" 
                        value="{{ old('stock_quantity') }}" 
                        class="form-control @error('stock_quantity') is-invalid @enderror"">

                    @error('stock_quantity')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- SKU -->
                <div class="mb-3">
                    <label class="form-label">SKU</label>
                    <input type="text" name="sku" id="sku"
                        value="{{ old('sku') }}" 
                        class="form-control @error('sku') is-invalid @enderror"">

                    @error('sku')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Status -->
                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="is_active" class="form-select">
                        <option value="1" {{ old('is_active') == 1 ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ old('is_active') == 0 ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                <!-- Buttons -->
                <div class="d-flex justify-content-end">
                    <a href="{{ route('Product.index') }}" class="btn btn-secondary me-2">Back</a>
                    <button type="submit" class="btn btn-success">Create Product</button>
                </div>
            {{ html()->form()->close() }}
            {{-- </form> --}}
        </div>
    </div>
</div>

@endsection

@push('after-scripts')

<script>
    $(document).ready(function(){

        $('#createForm').validate({
            rules:{
                'name':{
                    required:true,
                    maxlength:255,
                    remote:{
                        url:"{{ route('check-name') }}",
                        type:"POST",
                        data:{
                            _token: $('meta[name="csrf-token"]').attr('content'),
                            name: function(){
                                return $('#name').val()
                            }
                        }
                    }
                },
                'description':{
                    required:true,
                    maxlength:255,
                },
                'price':{
                    required:true,
                    number:true,
                    min:0,
                    max:999999.99,
                },
                stock_quantity:{
                    required:true,
                    min:0,
                    digits:true,
                },
                sku:{
                    required:true,
                    remote:{
                        url:"{{ route('check-sku') }}",
                        type:"POST",
                        data:{
                            _token: $('meta[name="csrf-token"]').attr('content'),
                            sku: function(){
                                return $('#sku').val()
                            } 
                        }
                    }
                },
            },
            messages:{
                name:{
                    required:"The Name field is required.",
                    maxlength:"The name field must not be greater than 255 characters.",
                    remote:"The Name has already been taken."
                },
                description:{
                    required:"The Description field is required.",
                    maxlength:"The description field must not be greater than 255 characters.",
                },
                price:{
                    required:"The price field is required.",
                    number:"The price must be numeric.",
                    min:"The price field must be at least 0.",
                    max:"The price field must not be greater than 999999.99."
                },
                stock_quantity:{
                    required:"The stock quantity field is required.",
                    min:"The stock quantity field must be at least 0.",
                    digit:"Please enter a valid number.",
                },
                sku:{
                    required:"The sku field is required.",
                    remote:"The sku has already been taken."
                }

            },
             errorClass: "text-danger",
            errorElement: "small",
            highlight: function(element) {
                $(element).addClass("is-invalid");
            },
            unhighlight: function(element) {
                $(element).removeClass("is-invalid");
            }
        });
    });

</script>
@endpush