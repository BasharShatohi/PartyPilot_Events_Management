<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        .table {
            position: relative;
        }
        img {
            display: block;
            margin-left: auto;
            margin-right: auto;
            width: 50%; /* Or any specific width */
        }
    </style>
</head>
<body class="body">
<div class="container">

<h1 class="my-4">User List</h1>
<table class="table table-striped">
    <thead class="table-dark">
    <tr>
        <th scope="col">ID</th>
        <th scope="col">Name</th>
        <th scope="col">Email</th>
        <th scope="col">Phone</th>
        <th scope="col">Pocket</th>
        <th scope="col">State</th>
        <th scope="col">Options</th>
    </tr>
    </thead>
    <tbody>
    @foreach($users as $user)
        <tr id="user-row-{{ $user->id }}">
            <th scope="row">{{ $user->id }}</th>
            <td>{{ $user->name }}</td>
            <td>{{ $user->email }}</td>
            <td>{{ $user->phone }}</td>
            <td id="user-pocket-{{ $user->id }}">{{ $user->pocket }}</td>
            <td id="user-state-{{ $user->id }}">{{ $user->state }}</td>
            <td>
                @if($user->state === 'allowed')
                    <button class="btn btn-danger btn-block-user" data-user-id="{{ $user->id }}">
                        Block
                    </button>
                @else
                    <button class="btn btn-success btn-unblock-user" data-user-id="{{ $user->id }}">
                        Unblock
                    </button>
            @endif
            <!-- زر إضافة Pocket -->
                <button class="btn btn-primary btn-add-pocket" data-user-id="{{ $user->id }}">
                    Add Pocket
                </button>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
<div class="mvb">
    <img src="/images/h10.jpg">
</div>

<!-- نافذة منبثقة لإدخال المبلغ -->
<div class="modal fade" id="addPocketModal" tabindex="-1" aria-labelledby="addPocketModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addPocketModalLabel">Add Pocket</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="add-pocket-form">
                    <div class="mb-3">
                        <label for="pocketAmount" class="form-label">Amount</label>
                        <input type="number" class="form-control" id="pocketAmount" name="pocket" min="0" required>
                    </div>
                    <input type="hidden" id="userId" name="id_user">
                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        var userId;

        // عند الضغط على زر "Add Pocket"
        $('.btn-add-pocket').click(function() {
            userId = $(this).data('user-id');
            $('#userId').val(userId);
            $('#addPocketModal').modal('show');
        });

        // عند إرسال الفورم لإضافة المبلغ
        $('#add-pocket-form').submit(function(event) {
            event.preventDefault();

            $.ajax({
                url: "{{ route('addPocket') }}",
                type: "POST",
                data: {
                    id_user: $('#userId').val(),
                    pocket: $('#pocketAmount').val(),
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    $('#user-pocket-' + userId).text(response.pocket);
                    $('#addPocketModal').modal('hide');
                    alert(response.message);
                },
                error: function(xhr) {
                    alert('Failed to add pocket. Please try again.');
                }
            });
        });

        // Set up AJAX request for blocking users
        $('.btn-block-user').click(function() {
            var userId = $(this).data('user-id');

            $.ajax({
                url: "{{ route('blockUser') }}",
                type: "POST",
                data: {
                    id: userId,
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    $('#user-state-' + userId).text('not allowed');
                    $('#user-row-' + userId + ' .btn-block-user').prop('disabled', true).text('Blocked');
                    $('#user-row-' + userId + ' .btn-unblock-user').show(); // Show unblock button
                    alert('User has been blocked successfully.');
                },
                error: function(xhr) {
                    alert('Failed to block user. Please try again.');
                }
            });
        });

        // Set up AJAX request for unblocking users
        $('.btn-unblock-user').click(function() {
            var userId = $(this).data('user-id');

            $.ajax({
                url: "{{ route('unblockUser') }}",
                type: "POST",
                data: {
                    id: userId,
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    $('#user-state-' + userId).text('allowed');
                    $('#user-row-' + userId + ' .btn-unblock-user').prop('disabled', true).text('Unblocked');
                    $('#user-row-' + userId + ' .btn-block-user').show(); // Show block button
                    alert('User has been unblocked successfully.');
                },
                error: function(xhr) {
                    alert('Failed to unblock user. Please try again.');
                }
            });
        });
    });
</script>
</div>
</body>
</html>
