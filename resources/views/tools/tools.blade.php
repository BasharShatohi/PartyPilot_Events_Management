<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Equipment List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</head>
<body>
<div class="container">
    <h1 class="my-4">Equipment List</h1>
    <table class="table table-striped table-bordered">
        <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Type of Equipment</th>
            <th>Type of Party Equipment</th>
            <th>Name</th>
            <th>Price</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        @foreach($equipment as $equip)
            <tr>
                <td>{{ $equip->id }}</td>
                <td>{{ $equip->id_type_equipment }}</td>
                <td>{{ $equip->id_type_party_equipment }}</td>
                <td>{{ $equip->name }}</td>
                <td>{{ $equip->price }}</td>
                <td>
                    <!-- زر تعديل -->
                    <button class="btn btn-warning btn-sm edit-btn" data-id="{{ $equip->id }}" data-id_type_equipment="{{ $equip->id_type_equipment }}" data-id_type_party_equipment="{{ $equip->id_type_party_equipment }}" data-name="{{ $equip->name }}" data-price="{{ $equip->price }}">Edit</button>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <h2>Add New Equipment</h2>
    <form action="{{ route('addEquipment') }}" method="post">
        @csrf
        <div class="mb-3">
            <label for="id_type_equipment" class="form-label">Type of Equipment</label>
            <select class="form-select" id="id_type_equipment" name="id_type_equipment" required>
                @foreach($typeEquipments as $typeEquipment)
                    <option value="{{ $typeEquipment->id }}">{{ $typeEquipment->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="id_type_party_equipment" class="form-label">Type of Party Equipment</label>
            <select class="form-select" id="id_type_party_equipment" name="id_type_party_equipment" required>
                @foreach($typePartyEquipments as $typePartyEquipment)
                    <option value="{{ $typePartyEquipment->id }}">{{ $typePartyEquipment->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="name" class="form-label">Name of Equipment</label>
            <input type="text" class="form-control" id="name" name="name" placeholder="Name of the equipment" required>
        </div>

        <div class="mb-3">
            <label for="price" class="form-label">Price</label>
            <input type="number" class="form-control" id="price" name="price" placeholder="Price of the equipment" required>
        </div>

        <button type="submit" class="btn btn-primary">Add Equipment</button>
    </form>

    <!-- Modal للتعديل -->
    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="editEquipmentForm">
                    @csrf
                    <input type="hidden" id="edit_equipment_id" name="id">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editModalLabel">Edit Equipment</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="edit_id_type_equipment" class="form-label">Type of Equipment</label>
                            <select class="form-select" id="edit_id_type_equipment" name="id_type_equipment" required>
                                @foreach($typeEquipments as $typeEquipment)
                                    <option value="{{ $typeEquipment->id }}">{{ $typeEquipment->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="edit_id_type_party_equipment" class="form-label">Type of Party Equipment</label>
                            <select class="form-select" id="edit_id_type_party_equipment" name="id_type_party_equipment" required>
                                @foreach($typePartyEquipments as $typePartyEquipment)
                                    <option value="{{ $typePartyEquipment->id }}">{{ $typePartyEquipment->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="edit_name" class="form-label">Name of Equipment</label>
                            <input type="text" class="form-control" id="edit_name" name="name" placeholder="Name of the equipment" required>
                        </div>

                        <div class="mb-3">
                            <label for="edit_price" class="form-label">Price</label>
                            <input type="number" class="form-control" id="edit_price" name="price" placeholder="Price of the equipment" required>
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
                const idTypeEquipment = this.dataset.id_type_equipment;
                const idTypePartyEquipment = this.dataset.id_type_party_equipment;
                const name = this.dataset.name;
                const price = this.dataset.price;

                document.getElementById('edit_equipment_id').value = id;
                document.getElementById('edit_id_type_equipment').value = idTypeEquipment;
                document.getElementById('edit_id_type_party_equipment').value = idTypePartyEquipment;
                document.getElementById('edit_name').value = name;
                document.getElementById('edit_price').value = price;

                var editModal = new bootstrap.Modal(document.getElementById('editModal'));
                editModal.show();
            });
        });

        // لعملية تعديل المعدات
        document.getElementById('editEquipmentForm').addEventListener('submit', function(event) {
            event.preventDefault();

            const formData = new FormData(this);

            fetch('{{ route("updateEquipment") }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                }
            })
                .then(response => response.json())
                .then(data => {
                    if (data.message === 'the update process has been done successfully') {
                        location.reload(); // تحديث الصفحة بعد التعديل بنجاح
                    } else {
                        alert('Failed to update equipment');
                    }
                })
                .catch(error => console.error('Error:', error));
        });
    </script>
</div>
</body>
</html>
