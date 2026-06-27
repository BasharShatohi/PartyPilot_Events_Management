
<head>
<meta charset="UTF-8" />
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script> 
<style>
.table{
   position: relative;
   /* top: 100px; } */
   /* .body{
    background-color:;
   */}
</style>
</head>
<body class="body">
 <table class="table table-striped " >
  <thead>
    <tr class="table-dark">
      <th scope="col" class="h-50">id</th>
      <th scope="col">name event</th>
      <th scope="col">options</th>
      
    </tr>
  </thead>

  <tbody>
    @foreach($event as $events)
    <tr>
      <th scope="row">{{$events->id}}</th> 
      <td>{{$events->name_event}}</td>
    
    
    </tr>
   @endforeach
  </tbody>
</table> 



</body>
<img src="/images/h10.jpg" >

