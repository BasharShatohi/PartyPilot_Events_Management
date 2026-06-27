<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Food List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</head>
<body>
<div class="container">
    <h1 class="my-4">Food List</h1>
    <table class="table table-striped table-bordered">
        <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Type of Food</th>
            <th>Type of Party Food</th>
            <th>Name</th>
            <th>Price</th>
            <th>Actions</th>

        </tr>
        </thead>
        <tbody>
        @foreach($foods as $food)
            <tr>
                <td>{{ $food->id }}</td>
                <td>{{ $food->id_type_food }}</td>
                <td>{{ $food->id_type_party_food }}</td>
                <td>{{ $food->name }}</td>
                <td>{{ $food->price }}</td>
                <td>
                    <!-- زر تعديل -->
                    <button class="btn btn-warning btn-sm edit-btn" data-id="{{ $food->id }}" data-id_type_food="{{ $food->id_type_food }}" data-id_type_party_food="{{ $food->id_type_party_food }}" data-name="{{ $food->name }}" data-price="{{ $food->price }}">Edit</button>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

{{--add food--}}
    <h2>Create New Food</h2>
    <form action="{{ route('addFood') }}" method="post">
        @csrf
        <div class="mb-3">
            <label for="id_type_food" class="form-label">Type of Food</label>
            <select class="form-select" id="id_type_food" name="id_type_food" required>
                @foreach($typeFoods as $typeFood)
                    <option value="{{ $typeFood->id }}">{{ $typeFood->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="id_type_party_food" class="form-label">Type of Party Food</label>
            <select class="form-select" id="id_type_party_food" name="id_type_party_food" required>
                @foreach($typePartyFoods as $typePartyFood)
                    <option value="{{ $typePartyFood->id }}">{{ $typePartyFood->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="name" class="form-label">Name of Food</label>
            <input type="text" class="form-control" id="name" name="name" placeholder="Name of the food" required>
        </div>

        <div class="mb-3">
            <label for="price" class="form-label">Price</label>
            <input type="number" class="form-control" id="price" name="price" placeholder="Price of the food" required>
        </div>

        <button type="submit" class="btn btn-primary">Add Food</button>
    </form>


    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="editFoodForm">
                    @csrf
                    <input type="hidden" id="edit_food_id" name="id">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editModalLabel">Edit Food</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="edit_id_type_food" class="form-label">Type of Food</label>
                            <select class="form-select" id="edit_id_type_food" name="id_type_food" required>
                                @foreach($typeFoods as $typeFood)
                                    <option value="{{ $typeFood->id }}">{{ $typeFood->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="edit_id_type_party_food" class="form-label">Type of Party Food</label>
                            <select class="form-select" id="edit_id_type_party_food" name="id_type_party_food" required>
                                @foreach($typePartyFoods as $typePartyFood)
                                    <option value="{{ $typePartyFood->id }}">{{ $typePartyFood->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="edit_name" class="form-label">Name of Food</label>
                            <input type="text" class="form-control" id="edit_name" name="name" placeholder="Name of the food" required>
                        </div>

                        <div class="mb-3">
                            <label for="edit_price" class="form-label">Price</label>
                            <input type="number" class="form-control" id="edit_price" name="price" placeholder="Price of the food" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // لفتح النموذج مع البيانات الحالية
        document.querySelectorAll('.edit-btn').forEach(button => {
            button.addEventListener('click', function() {
                const id = this.dataset.id;
                const idTypeFood = this.dataset.id_type_food;
                const idTypePartyFood = this.dataset.id_type_party_food;
                const name = this.dataset.name;
                const price = this.dataset.price;

                document.getElementById('edit_food_id').value = id;
                document.getElementById('edit_id_type_food').value = idTypeFood;
                document.getElementById('edit_id_type_party_food').value = idTypePartyFood;
                document.getElementById('edit_name').value = name;
                document.getElementById('edit_price').value = price;

                var editModal = new bootstrap.Modal(document.getElementById('editModal'));
                editModal.show();
            });
        });

        // لعملية تعديل الطعام
        document.getElementById('editFoodForm').addEventListener('submit', function(event) {
            event.preventDefault();

            const formData = new FormData(this);

            fetch('{{ route("updateFood") }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                }
            })
                .then(response => response.json())
                .then(data => {
                    if (data.message === 'the food has been updated successfully') {
                        location.reload(); // تحديث الصفحة بعد التعديل بنجاح
                    } else {
                        alert('Failed to update food');
                    }
                })
                .catch(error => console.error('Error:', error));
        });
    </script>





</div>
</body>
</html>
