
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
.btn-action {
    width: 100px; /* عرض ثابت للأزرار */
    height: 40px; /* ارتفاع ثابت للأزرار */
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 14px; /* حجم الخط */
    padding: 0; /* إلغاء الحشو الافتراضي */
    margin: 0 5px; /* مسافة بين الأزرار */
}

.btn-action.btn-danger {
    background-color: #dc3545; /* اللون الأحمر لزر الحذف */
    border-color: #dc3545;
}

.btn-action.btn-info {
    background-color: #17a2b8; /* اللون الأزرق لزر التعديل */
    border-color: #17a2b8;
}

.btn-action:hover {
    opacity: 0.9; /* تأثير التمرير فوق الأزرار */
}
.center-button {
    display: flex;
    justify-content: center;
    margin-top: 20px;
}



</style>
</head>
<body class="body">
<div class="container">

<h1 class="my-4">Planner List</h1>
  <table class="table table-striped " >
  <thead>
    <tr class="table-dark">
        <th scope="col" class="h-50">id</th>
        <th scope="col">id_type</th>
        <th scope="col">name</th>
        <th scope="col">email</th>
{{--        <th scope="col">password</th>--}}
        <th scope="col">phone</th>
        <th scope="col">actions</th>
    </tr>
  </thead>

  <tbody>
    @foreach($planner as $plans)
    <tr>
{{--show planner--}}
        <th scope="row">{{$plans->id}}</th>
        <td>{{$plans->id_type}}</td>
        <td>{{$plans->name}}</td>
        <td>{{$plans->email}}</td>
{{--        <td>{{$plans->password}}</td>--}}
        <td>{{$plans->phone}}</td>
        <td>
            {{--delete planner --}}
            <div class="btn-group" role="group" aria-label="Basic mixed styles example">
                <form action="{{ route('deletePlanner', $plans->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this planner?');">

                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-action">Delete</button>
                </form>

                <button type="submit" class="btn btn-info btn-action" data-bs-toggle="modal" data-bs-target="#editModal" data-id="{{ $plans->id }}" data-id_type="{{$plans->id_type}}" data-name="{{ $plans->name }}" data-email="{{ $plans->email }}" data-phone="{{ $plans->phone }}" data-password="{{ $plans->password }}">Edit</button>

        </div>
      </td>
    </tr>
   @endforeach
  </tbody>
</table>

{{--add planner --}}
  <div class="center-button">
      <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addPlannerModal">Add Planner</button>
  </div>
  <div class="modal fade" id="addPlannerModal" tabindex="-1" aria-labelledby="addPlannerModalLabel" aria-hidden="true">
      <div class="modal-dialog">
          <div class="modal-content">
              <div class="modal-header">
                  <h5 class="modal-title" id="addPlannerModalLabel">Add Planner</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                  <form id="addPlannerForm" action="{{ route('registerPlanner') }}" method="POST">
                      @csrf
                      <div class="mb-3">
                          <label for="name" class="form-label">Name</label>
                          <input type="text" class="form-control" id="name" name="name" required>
                      </div>
                      <div class="mb-3">
                          <label for="email" class="form-label">Email</label>
                          <input type="email" class="form-control" id="email" name="email" required>
                      </div>
                      <div class="mb-3">
                          <label for="phone" class="form-label">Phone</label>
                          <input type="text" class="form-control" id="phone" name="phone" required>
                      </div>
                      <div class="mb-3">
                          <label for="password" class="form-label">Password</label>
                          <input type="password" class="form-control" id="password" name="password" required>
                      </div>
                      <div class="mb-3">
                          <label for="password_confirmation" class="form-label">Confirm Password</label>
                          <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                      </div>
                      <div class="mb-3">
                          <label for="id_type" class="form-label">ID Type</label>
                          <input type="text" class="form-control" id="id_type" name="id_type" required>
                      </div>
                      <button type="submit" class="btn btn-primary">Add Planner</button>
                  </form>
              </div>
          </div>
      </div>
  </div>



  </form><div class="mvb">
<img src="/images/h10.jpg" ></div>














{{--  update planner--}}

  <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
      <div class="modal-dialog">
          <div class="modal-content">
              <div class="modal-header">
                  <h5 class="modal-title" id="editModalLabel">Edit Planner</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                  <form id="editForm" action="{{ route('updatePlanner') }}" method="POST">
                      @csrf
                      @method('POST')
                      <input type="hidden" name="id" id="editId">
                      <div class="mb-3">
                          <label for="editIdType" class="form-label">ID Type</label>
                          <input type="text" class="form-control" id="editIdType" name="id_type" required>
                      </div>
                      <div class="mb-3">
                          <label for="editName" class="form-label">Name</label>
                          <input type="text" class="form-control" id="editName" name="name" required>
                      </div>
                      <div class="mb-3">
                          <label for="editEmail" class="form-label">Email</label>
                          <input type="email" class="form-control" id="editEmail" name="email" required>
                      </div>
                      <div class="mb-3">
                          <label for="editPhone" class="form-label">Phone</label>
                          <input type="text" class="form-control" id="editPhone" name="phone" required>
                      </div>
                      <div class="mb-3">
                          <label for="editPassword" class="form-label">Password</label>
                          <input type="password" class="form-control" id="editPassword" name="password" required>
                      </div>

                      <button type="submit" class="btn btn-primary">Save changes</button>
                  </form>
              </div>
          </div>
      </div>
  </div>

  <script>
      document.addEventListener('DOMContentLoaded', function () {
          var editModal = document.getElementById('editModal');
          editModal.addEventListener('show.bs.modal', function (event) {
              var button = event.relatedTarget; // الزر الذي فتح النموذج
              var id = button.getAttribute('data-id');
              var id_type = button.getAttribute('data-id_type');
              var name = button.getAttribute('data-name');
              var email = button.getAttribute('data-email');
              var phone = button.getAttribute('data-phone');
              var password = button.getAttribute('data-password');

              var modalTitle = editModal.querySelector('.modal-title');
              var editId = document.getElementById('editId');
              var editIdType = document.getElementById('editIdType');
              var editName = document.getElementById('editName');
              var editEmail = document.getElementById('editEmail');
              var editPhone = document.getElementById('editPhone');
              var editPassword = document.getElementById('editPassword');


              editId.value = id;
              editIdType.value = id_type;
              editName.value = name;
              editEmail.value = email;
              editPhone.value = phone;
              editPassword.value = password;

          });
      });
  </script>


</div>

</body>


