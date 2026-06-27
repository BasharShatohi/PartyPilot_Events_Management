<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <title>Restaurants List</title>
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
            width: 100px; /* نفس العرض لجميع الأزرار */
            height: 40px; /* نفس الارتفاع لجميع الأزرار */
            text-align: center; /* توسيط النص */
            display: flex;
            align-items: center; /* توسيط النص عمودياً */
            justify-content: center; /* توسيط النص أفقياً */
            margin: 0 10px;
        }
        .btn-group {
            margin-right: -80px; /* المسافة بين الأزرار إذا كان ذلك مطلوباً */
        }
    </style>

</head>
<body>
<div class="container">

<h1 class="my-4">Restaurants List</h1>



<!-- Table to display restaurants -->
    <table class="table table-striped">
        <thead>
        <tr class="table-dark">
            <th scope="col">ID</th>
            <th scope="col">Name</th>
            <th scope="col">Location</th>
            <th scope="col">Phone</th>
            <th scope="col">Time Close</th>
            <th scope="col">Options</th>
        </tr>
        </thead>
        <tbody>
        @foreach($restaurants as $restaurant)
            <tr>
                <th scope="row">{{ $restaurant->id }}</th>
                <td>{{ $restaurant->name }}</td>
                <td>{{ $restaurant->location }}</td>
                <td>{{ $restaurant->phone }}</td>
                <td>{{ $restaurant->time_close }}</td>
                <td>

                    <div class="btn-group" role="group" aria-label="Basic mixed styles example">
                        <!-- Form to delete a restaurant -->
                        <form action="{{ route('deleteRestaurant', $restaurant->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this restaurant?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-action">Delete</button>

                        </form>



                    <button type="submit" class="btn btn-primary btn-action" data-bs-toggle="modal" data-bs-target="#editRestaurantModal"
                            data-id="{{ $restaurant->id }}"
                            data-name="{{ $restaurant->name }}"
                            data-location="{{ $restaurant->location }}"
                            data-phone="{{ $restaurant->phone }}"
                            data-time_close="{{ $restaurant->time_close }}">
                        Edit
                    </button>
                    </div>
                </td>
            </tr>

        @endforeach
        </tbody>
    </table>

<!-- Form to add a new restaurant -->
<div class="container form-container">
    <h2>Add a New Restaurant</h2>
    <form id="addRestaurantForm" method="POST" action="{{ route('addRestaurant') }}">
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
            <label for="time_close" class="form-label">Time Close</label>
            <input type="text" class="form-control" id="time_close" name="time_close" required>
        </div>
        <button type="submit" class="btn btn-primary">Add Restaurant</button>
    </form>
</div>

<!-- Modal for Editing Restaurant -->
<div class="modal fade" id="editRestaurantModal" tabindex="-1" aria-labelledby="editRestaurantModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editRestaurantModalLabel">Edit Restaurant</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="editRestaurantForm" action="{{ route('updateRestaurant') }}" method="POST">
                @csrf
                @method('POST') <!-- Use 'PUT' or 'PATCH' if updating via RESTful conventions -->
                    <input type="hidden" name="id" id="editRestaurantId">
                    <div class="mb-3">
                        <label for="editRestaurantName" class="form-label">Name</label>
                        <input type="text" class="form-control" id="editRestaurantName" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="editRestaurantLocation" class="form-label">Location</label>
                        <input type="text" class="form-control" id="editRestaurantLocation" name="location" required>
                    </div>
                    <div class="mb-3">
                        <label for="editRestaurantPhone" class="form-label">Phone</label>
                        <input type="text" class="form-control" id="editRestaurantPhone" name="phone" required>
                    </div>
                    <div class="mb-3">
                        <label for="editRestaurantTimeClose" class="form-label">Time Close</label>
                        <input type="text" class="form-control" id="editRestaurantTimeClose" name="time_close" required>
                    </div>

                    <button type="submit" class="btn btn-primary">Save changes</button>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var editModal = document.getElementById('editRestaurantModal');
        editModal.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget; // الزر الذي فتح النموذج
            var id = button.getAttribute('data-id');
            var name = button.getAttribute('data-name');
            var location = button.getAttribute('data-location');
            var phone = button.getAttribute('data-phone');
            var time_close = button.getAttribute('data-time_close');

            var editId = document.getElementById('editRestaurantId');
            var editName = document.getElementById('editRestaurantName');
            var editLocation = document.getElementById('editRestaurantLocation');
            var editPhone = document.getElementById('editRestaurantPhone');
            var editTimeClose = document.getElementById('editRestaurantTimeClose');

            editId.value = id;
            editName.value = name;
            editLocation.value = location;
            editPhone.value = phone;
            editTimeClose.value = time_close;
        });
    });
</script>




</div>
</body>
