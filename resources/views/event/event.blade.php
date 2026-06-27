


<head>
<meta charset="UTF-8" />
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
<style>
    .table-container {
        margin-top: 20px;
    }
    .table th, .table td {
        text-align: center;
        vertical-align: middle;
    }
    .center-button {
        display: flex;
        justify-content: center;
        margin-top: 20px;
    }
    .mvb {
        text-align: center;
        margin-top: 20px;
    }
    img {
        display: block;
        margin: 0 auto;
        width: 50%;
    }

</style>
</head>
<body>
<div class="container">

    <h2 class="my-4">Events</h2>
        <table class="table table-striped table-bordered">
            <thead class="table-dark">
            <tr class="table-dark">
                <th scope="col">ID</th>
                <th scope="col">User ID</th>
                <th scope="col">Type ID</th>
                <th scope="col">Planner ID</th>
                <th scope="col">Number of People</th>
                <th scope="col">Budget</th>
                <th scope="col">Location ID</th>
                <th scope="col">Time_Date</th>
{{--                <th scope="col">Date</th>--}}
                <th scope="col">Detail</th>
                <th scope="col">Type Detail</th>
                <th scope="col">Reserved</th>
                <th scope="col">Time Check</th>
                <th scope="col">Date Change</th>
            </tr>
        </thead>
        <tbody>
        @foreach($events as $event)
            <tr>
                <th scope="row">{{$event->id}}</th>
                <td>{{$event->id_user}}</td>
                <td>{{$event->id_type}}</td>
                <td>{{$event->id_planner}}</td>
                <td>{{$event->num_of_people}}</td>
                <td>{{$event->budget}}</td>
                <td>{{$event->id_location}}</td>
                <td>{{$event->time_date}}</td>
{{--                <td>{{$event->date}}</td>--}}
                <td>{{$event->detail}}</td>
                <td>{{$event->type_detail}}</td>
                <td>{{$event->reserved}}</td>
                <td>{{$event->time_check}}</td>
                <td>{{$event->date_change}}</td>
{{--                <td>--}}
{{--                    <a class="btn btn-danger" href="{{ route('event.delete', $event->id) }}" role="button">Delete</a>--}}
{{--                    <a class="btn btn-primary" href="{{ route('event.edit', $event->id) }}" role="button">Edit</a>--}}
{{--                </td>--}}
            </tr>
        @endforeach
        </tbody>
    </table>

    <!-- Add Event Button -->
{{--    <div class="center-button">--}}
{{--        <a class="btn btn-success" href="{{ route('event.insert') }}" role="button">Add Event</a>--}}
{{--    </div>--}}

    <!-- Optional: Add any additional content here -->
    <div class="mvb">
        <img src="/images/h10.jpg" alt="Image">
    </div>

</div>
</body>




