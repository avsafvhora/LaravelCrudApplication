@extends('layouts.main')

@section('title', 'ProductPage')

@section('content')
    @push('after-styles')
        <link href="{{ asset('assets/css/datatables.min.css') }}" rel='stylesheet'>
    @endpush

    <div class="my-5 d-flex justify-content-end me-2">
        <a href="{{ route('Product.create') }}" class="btn btn-secondary">Add Product</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class='container mt-5 text-center'>
        <table id='productTable' class='table table-borderd'>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Price</th>
                    <th>StockQuantity</th>
                    <th>Sku</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            </tbody>
        </table>
    </div>
@endsection
@push('after-scripts')
    <script src="{{ asset('assets/js/datatables.min.js') }}"></script>
    <script>
        // var dataTableUrl = "{{ route('Product.list') }}"; 
        $(document).ready(function() {
            var table = $('#productTable').DataTable({
                autoWidth: false,
                processing: true,
                responsive: true,
                serverSide: true,
                language: {
                    "processing": '<b> Processing... </b>',
                },

                lengthMenu: [
                    [10, 25, 50, 100, -1],
                    [10, 25, 50, 100, 'Show all']
                ],
                pageLength: 10,
                ajax: {
                    url: "{{ route('Product.list') }}",
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                },
                columns: [{
                        data: 'name', width:"10%"
                    },
                    {
                        data: 'description', width:"40%"
                    },
                    {
                        data: 'price', width:"10%"
                    },
                    {
                        data: 'stock_quantity', width:"5%"
                    },
                    {
                        data: 'sku', width:"10%"
                    },
                    {
                        data: 'is_active', width:"5%"
                    },
                    {
                        data: 'action',  name:'action', class:"action text-center"
                    }

                ],
                order: [],
                searchDelay: 500,
                columnDefs: [{
                    'targets': 'action',
                    'orderable': false
                }],
                fixedHeaders: true,
            });
        });
    </script>
@endpush
