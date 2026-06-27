
<head>
<meta charset="UTF-8" />
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</head>


<h1>update file customer </h1>

<form action="{{route('plan.update',$plan->id)}}" method="post">


@method('PUT')

@csrf

<div class="form-floating mb-3">
  <input type="text" class="form-control" name="name" value="{{$plan->name}}">

  <label for="floatingInput">Email address</label>
</div>
<div class="form-floating">
  <input type="text" class="form-control" name="info" value="{{$plan->info}}">

  <label for="floatingPassword">Password</label>
</div>
<button type="submit">update</button>

</form>



