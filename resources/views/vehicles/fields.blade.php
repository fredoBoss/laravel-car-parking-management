<form action="{{ route('vehicles.store') }}" class="forms-sample" method="POST">
    @csrf
    <div class="row">
        <div class="col-md-4">
            <div class="form-group">
                <label for="exampleInputEmail3">Registration Number</label>
                <input type="text" name="registration_number"
                    value="{{ isset($vehicle) ? $vehicle->registration_number : '' }}" class="form-control"
                    id="exampleInputEmail3" readonly placeholder="Registration Number Auto">
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="exampleInputName1">Category</label>
                <select name="category_id" class="form-control">
                    <option value="">Select</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @if (isset($vehicle))
                            {{ $vehicle->category_id == $category->id ? 'selected' : '' }}
                    @endif>
                    {{ $category->name }}</option>
                    @endforeach
                </select>
                @if (isset($vehicle))
                    <input type="hidden" name="vehicle_id" value="{{ $vehicle->id }}">
                @endif
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="exampleInputName1">Customer Name</label>
                <div class="dropdown">
                    <input type="text" id="customerSearchInput" class="form-control" placeholder="Search for a customer">
                    <input type="hidden" name="customer_id" id="selectedCustomerId" value="{{ isset($vehicle) ? $vehicle->customer_id : '' }}">
                    <div id="searchResults" class="dropdown-menu" aria-labelledby="dropdownMenuButton"></div>
                </div>
            </div>
        </div>

        <style>
            .dropdown-menu {
                display: none;
                position: absolute;
                background-color: white;
                border: 1px solid #ccc;
                z-index: 9999;
            }

            .search-result-option {
                padding: 8px;
                cursor: pointer;
            }

            .search-result-option:hover {
                background-color: #f5f5f5;
            }
        </style>

        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script>
            $(document).ready(function() {
                $('#customerSearchInput').on('input', function() {
                    var searchQuery = $(this).val();

                    if (searchQuery.length >= 3) {
                        $.ajax({
                            url: '/search-customers', // Modify this URL to your actual search endpoint
                            type: 'POST', // Change to POST
                            data: {
                                _token: '{{ csrf_token() }}', // Include the CSRF token
                                q: searchQuery
                            },
                            dataType: 'json',
                            success: function(data) {
                                var resultsContainer = $('#searchResults');
                                resultsContainer.empty();

                                data.forEach(function(customer) {
                                    var option = $('<div class="search-result-option" data-id="' + customer.id + '">' + customer.name + '</div>');
                                    resultsContainer.append(option);
                                });

                                resultsContainer.show(); // Display the dropdown
                            }
                        });
                    } else {
                        $('#searchResults').empty().hide(); // Clear and hide the dropdown
                    }
                });

                $(document).on('click', '.search-result-option', function() {
                    var customerId = $(this).data('id');
                    var customerName = $(this).text();

                    $('#selectedCustomerId').val(customerId);
                    $('#customerSearchInput').val(customerName);
                    $('#searchResults').empty().hide(); // Clear and hide the dropdown
                });

                // Hide the dropdown when clicking outside
                $(document).on('click', function(event) {
                    if (!$(event.target).closest('.dropdown').length) {
                        $('#searchResults').empty().hide();
                    }
                });
            });
        </script>

    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label for="exampleInputEmail3">Vehicle Name</label>
                <input type="text" name="name" value="{{ isset($vehicle) ? $vehicle->name : '' }}"
                    class="form-control" id="exampleInputEmail3" placeholder="Vehicle Name">
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="exampleInputEmail3">Vehicle Plat Number</label>
                <input type="text" name="plat_number" value="{{ isset($vehicle) ? $vehicle->plat_number : '' }}"
                    class="form-control" id="exampleInputEmail3" placeholder="Vehicle Plat Number">
            </div>
        </div>
    </div>
    <div class="row">

        <div class="col-md-3">
            <div class="form-group">
                <label for="exampleInputEmail3">Vehicle Status</label>
                <select name="status" class="form-control">
                    @foreach (getVehicleStatus() as $key =>  $status)
                        <option value="{{ $key }}" @if (isset($vehicle))
                            {{ $vehicle->status == $key ? 'selected' : '' }}
                    @endif>
                    {{ $status }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
    <button type="submit" class="btn btn-primary mr-2">Submit</button>
    <button class="btn btn-light">Cancel</button>
</form>
