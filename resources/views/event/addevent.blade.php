<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <title>Locations List</title>
    <style>
        .table {
            margin-top: 20px;
        }
        .form-container {
            margin-bottom: 30px;
        }
        .btn-group .btn {
            width: 100px; /* تحديد العرض المطلوب للأزرار */
            height: 40px; /* تحديد الارتفاع المطلوب للأزرار */
            display: flex;
            align-items: center; /* توسيط النص عمودياً */
            justify-content: center; /* توسيط النص أفقياً */
        }
        .btn-action {
            width: 100px;
            height: 40px;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 10px;
        }
        .btn-group {
            margin-right: -80px;
        }
    </style>
</head>
<body>
<div class="container">

<h1 class="my-4">Locations List</h1>

<!-- Table to display locations -->
<table class="table table-striped">
    <thead>
    <tr class="table-dark">
        <th scope="col">ID</th>
        <th scope="col">Name</th>
        <th scope="col">Location</th>
        <th scope="col">Phone</th>
        <th scope="col">Price</th>
        <th scope="col">Options</th>
    </tr>
    </thead>
    <tbody>
    @foreach($locations as $location)
        <tr>
            <th scope="row">{{ $location->id }}</th>
            <td>{{ $location->name }}</td>
            <td>{{ $location->location }}</td>
            <td>{{ $location->phone }}</td>
            <td>{{ $location->price }}</td>
            <td>
{{--                <div class="btn-group" role="group" aria-label="Basic mixed styles example">--}}
{{--                    <!-- Form to delete a location -->--}}
{{--                    <form action="{{ route('deleteLocation', $location->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this location?');">--}}
{{--                        @csrf--}}
{{--                        @method('DELETE')--}}
{{--                        <button type="submit" class="btn btn-danger btn-action">Delete</button>--}}
{{--                    </form>--}}

                <button type="button" class="btn btn-primary btn-action" data-bs-toggle="modal" data-bs-target="#editLocationModal"
                        data-id="{{ $location->id }}"
                        data-name="{{ $location->name }}"
                        data-location="{{ $location->location }}"
                        data-phone="{{ $location->phone }}"
                        data-price="{{ $location->price }}">
                Edit
                </button>
{{--                </div>--}}
            </td>
        </tr>
    @endforeach
    </tbody>
</table>

<div class="container form-container">
    <h2>Add a New Location</h2>
    <form id="addLocationForm" method="POST" action="{{ route('addLocation') }}">
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input type="text" class="form-control" id="name" name="name" required>
        </div>
        <div class="mb-3">
            <label for="location" class="form-label">Location</label>
            <input type="text" class="form-control" id="location" name="location" required>
        </div>
        <div class="mb-3">
            <label for="phone" class="form-label">Phone</label>
            <input type="text" class="form-control" id="phone" name="phone" required>
        </div>
        <div class="mb-3">
            <label for="price" class="form-label">Price</label>
            <input type="number" class="form-control" id="price" name="price" required>
        </div>
        <button type="submit" class="btn btn-primary">Add Location</button>
    </form>
</div>

<div class="modal fade" id="editLocationModal" tabindex="-1" aria-labelledby="editLocationModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editLocationModalLabel">Edit Location</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="editLocationForm" action="{{ route('updateLocation') }}" method="POST">
                    @csrf
                    @method('POST')
                    <input type="hidden" name="id" id="editLocationId">
                    <div class="mb-3">
                        <label for="editLocationName" class="form-label">Name</label>
                        <input type="text" class="form-control" id="editLocationName" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="editLocationLocation" class="form-label">Location</label>
                        <input type="text" class="form-control" id="editLocationLocation" name="location" required>
                    </div>
                    <div class="mb-3">
                        <label for="editLocationPhone" class="form-label">Phone</label>
                        <input type="text" class="form-control" id="editLocationPhone" name="phone" required>
                    </div>
                    <div class="mb-3">
                        <label for="editLocationPrice" class="form-label">Price</label>
                        <input type="number" class="form-control" id="editLocationPrice" name="price" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Save changes</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var editModal = document.getElementById('editLocationModal');
        editModal.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget;
            var id = button.getAttribute('data-id');
            var name = button.getAttribute('data-name');
            var location = button.getAttribute('data-location');
            var phone = button.getAttribute('data-phone');
            var price = button.getAttribute('data-price');

            var editId = document.getElementById('editLocationId');
            var editName = document.getElementById('editLocationName');
            var editLocation = document.getElementById('editLocationLocation');
            var editPhone = document.getElementById('editLocationPhone');
            var editPrice = document.getElementById('editLocationPrice');

            editId.value = id;
            editName.value = name;
            editLocation.value = location;
            editPhone.value = phone;
            editPrice.value = price;
        });
    });
</script>
    </div>
</body>
</html>
