
<head>
<meta charset="UTF-8" />
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>  
</head>


<h1>create new file planner </h1>

<form action="{{route('plan.store')}}" method="post">
@csrf





<div class="form-floating mb-3">
  <input type="text" class="form-control" name="name" placeholder="text">

  <label for="floatingInput">name planner</label>
</div>
<div class="form-floating">
  <input type="password" class="form-control" name="info" placeholder="Password">

  <label for="floatingPassword">info</label>
</div>
<button type="submit">submit</button>

</form>
<!-- <img src="/images/h10.jpg" > -->



