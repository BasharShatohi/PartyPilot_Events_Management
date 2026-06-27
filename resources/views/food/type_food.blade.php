
  

<head>
<meta charset="UTF-8" />
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script> 
<style>
.table{
   position: relative;
  }

  img{
    display: block;
  margin-left: auto;
  margin-right: auto;
  width: 50%; }


</style>
</head>
<body class="body">
  <table class="table table-striped " >
  <thead>
    <tr class="table-dark">
      <th scope="col" class="h-50">id</th>
      <th scope="col">name food</th>
      <th scope="col">classify food</th>
      <th>option</th>
    </tr>
  </thead>

  <tbody>
    @foreach($food as $foods)
    <tr>
      <th scope="row">{{$foods->id}}</th> 
      <td>{{$foods->name_food}}</td>
      <td>{{$foods->classify_food}}</td>
     <td>
      <a class="btn btn-danger" href="{{route('food.delete',$foods->id)}}" role="button">delete</a> 
     </td>
 
   
    @csrf
      

  
</div></td>
    </tr>
   @endforeach
  </tbody>
</table> 

<form action="{{route('foodx')}}">
<div>
  <button type="submit" class="text-bg-light w-100 h-aout" >
    <h1>add food</h1>
  </button>
</div>
</form><div class="mvb"> 
<img src="/images/h10.jpg" ></div> 


</body>


 



  
  