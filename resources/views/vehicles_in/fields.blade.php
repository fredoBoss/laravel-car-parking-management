<form action="{{ route('vehiclesIn.store') }}" class="forms-sample" method="POST">
    @csrf
    <div class="row">

    <div class="col-md-4">
    <div class="form-group">
        <label for="exampleInputName1">Select Vehicle</label>
        <input type="text" id="vehicleSearchInput" class="form-control" placeholder="Search for a vehicle">
        <input type="hidden" name="vehicle_id" id="selectedVehicleId" value="{{ isset($vehiclesIn) ? $vehiclesIn->vehicle_id : '' }}">
        @if (isset($vehiclesIn))
            <input type="hidden" name="vehiclesIn_id" value="{{ $vehiclesIn->id }}">
        @endif
        <div id="searchResults" class="dropdown-menu" aria-labelledby="dropdownMenuButton"></div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        $('#vehicleSearchInput').on('input', function() {
            var searchQuery = $(this).val();

            if (searchQuery.length >= 3) {
                $.ajax({
                    url: '/search-vehicles', // Modify this URL to your actual search endpoint
                    type: 'POST', // Change to POST
                    data: {
                        _token: '{{ csrf_token() }}', // Include the CSRF token
                        q: searchQuery
                    },
                    dataType: 'json',
                    success: function(data) {
                        var resultsContainer = $('#searchResults');
                        resultsContainer.empty();

                        data.forEach(function(vehicle) {
                            var option = $('<div class="search-result-option" data-id="' + vehicle.id + '">' + vehicle.name + ' - ' + vehicle.plat_number + '</div>');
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
            var vehicleId = $(this).data('id');
            var vehicleText = $(this).text();

            $('#selectedVehicleId').val(vehicleId);
            $('#vehicleSearchInput').val(vehicleText);
            $('#searchResults').empty().hide(); // Clear and hide the dropdown
        });

        // Hide the dropdown when clicking outside
        $(document).on('click', function(event) {
            if (!$(event.target).closest('.form-group').length) {
                $('#searchResults').empty().hide();
            }
        });
    });
</script>


      
        <div class="col-md-4">
    <label for="exampleInputName1">Select Parking Area</label>
    <select name="parking_area" class="form-control">
        @foreach (getParkingareas() as $parking_area)
            <option value="@php
                 $s = $parking_area;
                
                 echo $s;
            @endphp" @if (isset($vehiclesIn))
                {{ $vehiclesIn->parking_area == $parking_area ? 'selected' : '' }}
            @endif>
                {{ $parking_area }}
            </option>
        @endforeach
    </select>
</div>

<div class="col-md-4" style="display:block;">
    <div class="form-group">
        <label for="exampleInputEmail3">Parking Number</label>
        <select name="parking_number" class="form-control" id="parkingNumber">
            @for ($i = 1; $i <= 10; $i++)
                <option value="{{ $i }}" disabled>{{ $i }}</option>
            @endfor
        </select>
    </div>
</div>

<script>



    document.addEventListener("DOMContentLoaded", function () {
   
        const parkingAreaSelect = document.querySelector("[name='parking_area']");
        const parkingNumberSelect = document.getElementById("parkingNumber");
        
        // 
        // Define the $parkingNumber array with values to exclude
        const excludedParkingNumbers = @json($parkingnum);
        console.log(excludedParkingNumbers);
        
   
        // Function to update the parking number dropdown
        function updateParkingNumber() {
            const selectedOption = parkingAreaSelect.options[parkingAreaSelect.selectedIndex];
            const parkingAreaValue = selectedOption.value;

            const xd = parkingAreaValue.split(' -')[0];
            
      
            // Calculate the available slots per block (limit to 10)
            const blockNumber = parkingAreaValue.split('-')[1];
            const availableSlots = Math.min(10, parseInt(blockNumber)); // Limit to 10 slots
            
            // Clear existing options
            parkingNumberSelect.innerHTML = '';
            
            // Populate the dropdown with available slots
            for (let i = 1; i <= availableSlots; i++) {
                const optionValue = xd + " " + i;
           
                // Check if the option value is in the excludedParkingNumbers array
                if (!excludedParkingNumbers.some(item => item.parking_number === optionValue)) {
                    const option = document.createElement('option');
                    option.value = optionValue;
                    option.textContent = optionValue;
                    parkingNumberSelect.appendChild(option);
                }
            }

            
        }
        
        // Initial update based on the selected option
        updateParkingNumber();
        
        // Listen for changes in the parking area dropdown
        parkingAreaSelect.addEventListener("change", updateParkingNumber);


    });
</script>


        
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label for="exampleInputEmail3">Parking Duration</label>
                <input type="number" name="duration" value="{{ isset($vehicle) ? $vehicle->duration : '' }}"
                    class="form-control" id="exampleInputEmail3" placeholder="Parking Duration">
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <label for="exampleInputEmail3">Parking Charges</label>
                <input type="number" min="1" name="packing_charge" value="20" 
                    class="form-control" id="exampleInputEmail3" placeholder="Parking Charges" style="pointer-events:none;">
            </div>
        </div>
    </div>
    <button type="submit" class="btn btn-primary mr-2">Submit</button>
    <button class="btn btn-light">Cancel</button>
</form>
