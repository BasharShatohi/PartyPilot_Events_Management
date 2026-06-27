<h1>create new tool</h1>
<form action="{{route('store.tools')}}" method="post">
     @csrf
    <input type="text" name="name_tool" placeholder="name tools"><br><br>
    <button type="submit">submit</button></form>