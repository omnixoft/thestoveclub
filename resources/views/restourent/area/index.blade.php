@extends('layouts.app')

@section('content')
<div class="content-body">
    <div class="container-fluid">

        <div class="card">
            <div class="card-header">
                <h4>Areas Management</h4>
                <button class="btn btn-primary" onclick="openModal()">Create Area</button>
            </div>

            <div class="card-body">
                <table class="table text-center" id="example3">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>City</th>
                            <th>Area</th>
                            <th>surrent location</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($areas as $area)
                        <tr>
                            <td>{{ $area->id }}</td>
                            <td>{{ $area->city->name ?? '' }}</td>
                            <td>{{ $area->name }}</td>
                                <td>{{ $area->latitude }} and {{ $area->longitude }}</td>
                            <td>
                                <button class="btn btn-sm btn-primary edit-btn" 
                                    data-id="{{ $area->id }}" 
                                    data-city="{{ $area->city_id }}" 
                                    data-name="{{ $area->name }}" 
                                    data-lat="{{ $area->latitude }}" 
                                    data-lng="{{ $area->longitude }}">
                                    Edit
                                </button>
                                <!--<a href="{{ route('delete.Area',$area->id) }}" class="btn btn-sm btn-danger"   data-method="GET" >Delete</a>-->
                                  <a href="javascript:void(0)" class="btn btn-sm btn-danger "
                                                   data-url="{{ route('delete.Area',$area->id) }}"
                                                   data-msg="Are you sure you want to delete this Area?"
                                                     data-method="GET" 
                                                   onclick="logoutAndDeleteFunction(this)">
                                                    <!--<i class="fa fa-trash"></i>-->
                                                    delete
                                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

{{-- MODAL --}}
<div class="modal fade" id="areaModal">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Area Form</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form class="myform" action="{{ route('store.Area') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <input type="hidden" name="edit_id" id="edit_id">

                    <div class="mb-2">
                        <label>City</label>
                        <select name="city_id" id="city_id" class="form-control" required>
                            <option value="">Select City</option>
                            @foreach($cities as $city)
                                <option value="{{ $city->id }}">{{ $city->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-2">
                        <label>Area Name</label>
                        <input type="text" name="name" id="area_name" class="form-control" required>
                    </div>

                    <div class="mb-2">
                        <label>Search Location (e.g. Qasimabad, Hyderabad)</label>
                        <input type="text" id="locationSearch" class="form-control" placeholder="Search location...">
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <label>Latitude</label>
                            <input type="text" name="latitude" id="latitude" class="form-control" readonly>
                        </div>
                        <div class="col-md-6">
                            <label>Longitude</label>
                            <input type="text" name="longitude" id="longitude" class="form-control" readonly>
                        </div>
                    </div>

                    <div class="mt-3">
                        <label>Select on Map</label>
                        <div id="map" style="height:400px; border: 1px solid #ccc; border-radius:10px;"></div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>

        </div>
    </div>
</div>
@endsection

@section('scripts')

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('public/assets/mycode.js') }}"></script>
<script>
    
      $(document).on('submit', '.myform', function(e) {
            e.preventDefault();
            var formdata = new FormData(this);
            var url = $(this).attr('action');
            $(this).find(':submit').attr('disabled', true).text('Processing...');
            myAjax(url, formdata, 'POST'); 
        });

let map;
let marker;

// Stop form submission on Enter key in search box
$(document).on('keydown', '#locationSearch', function(e){
    if(e.key === "Enter") {
        e.preventDefault();
        triggerSearch();
    }
});

function initMap() {
    if (map) {
        map.remove();
    }

    // Default view: Hyderabad, Sindh
    map = L.map('map').setView([25.3960, 68.3578], 13);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap'
    }).addTo(map);

    // Click on map to pick location
    map.on('click', function(e) {
        updateMarker(e.latlng.lat, e.latlng.lng);
    });

    setTimeout(() => {
        map.invalidateSize();
    }, 400);
}

function updateMarker(lat, lng) {
    $('#latitude').val(lat);
    $('#longitude').val(lng);

    if (marker) {
        marker.setLatLng([lat, lng]);
    } else {
        marker = L.marker([lat, lng]).addTo(map);
    }
    map.setView([lat, lng], 15);
}

// Search Logic
let searchTimeout;
$('#locationSearch').on('input', function () {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(triggerSearch, 800);
});

function triggerSearch() {
    let query = $('#locationSearch').val().trim();
    if (query.length < 3) return;

    // We add "Pakistan" to help the search engine narrow it down
    let url = `https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}&countrycodes=pk&limit=1`;

    fetch(url)
    .then(res => res.json())
    .then(data => {
        if (data.length > 0) {
            let place = data[0];
            let lat = parseFloat(place.lat);
            let lon = parseFloat(place.lon);
            updateMarker(lat, lon);
            
            // Optional: Show popup of what was found
            marker.bindPopup(place.display_name).openPopup();
        }
    })
    .catch(err => console.error("Search Error:", err));
}

function openModal() {
    $('.myform')[0].reset();
    $('#edit_id').val('');
    if(marker) map.removeLayer(marker);
    marker = null;
    $("#areaModal").modal("show");
}

$('#areaModal').on('shown.bs.modal', function () {
    initMap();
});

$(document).on('click', '.edit-btn', function() {
    let id = $(this).data('id');
    let city = $(this).data('city');
    let name = $(this).data('name');
    let lat = $(this).data('lat');
    let lng = $(this).data('lng');

    $('#edit_id').val(id);
    $('#city_id').val(city);
    $('#area_name').val(name);
    $('#latitude').val(lat);
    $('#longitude').val(lng);

    $("#areaModal").modal("show");

    // Give some time for modal to show before updating marker
    setTimeout(() => {
        if (lat && lng) {
            updateMarker(lat, lng);
        }
    }, 600);
});
</script>
@endsection