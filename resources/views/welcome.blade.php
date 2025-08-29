@include('bs')
@include('toastr')

<style>
  .error{
    color: red;
  }
</style>

<div class="card">
  <div class="card-body d-flex justify-content-end gap-2">
<a href="{{ route('user.login') }}" class="btn btn-primary">Login</a>

<button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#exampleModal">Register</button>
  </div>
</div>

<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">User Register</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
       <form action="" id="userForm" method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label for="exampleInputEmail1">Name</label>
                <input type="text" class="form-control" id="name" name="name" placeholder="Enter Name">
                <span id="n" class="error"></span>
            </div>
            <div class="form-group">
                <label for="exampleInputPassword1">Email</label>
                <input type="email" class="form-control" id="email" name="email" placeholder="Enter Email">
                 <span id="e" class="error"></span>
            </div>
            <div class="form-group">
                <label for="exampleInputPassword1">Password</label>
                <input type="password" class="form-control" id="password" name="password" placeholder="Enter Password">
                 <span id="p" class="error"></span>
            </div>
            <button type="submit" id="submitbtn" class="btn btn-primary">Submit</button>
       </form>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="exampleModal1" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Edit User</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
         <form action=""  method="post" enctype="multipart/form-data">
            <input type="hidden" name="idd" id="idd">
            <div class="form-group">
                <label for="exampleInputEmail1">Name</label>
                <input type="text" class="form-control" id="name1" name="name1">
            </div>
            <div class="form-group">
                <label for="exampleInputPassword1">Email</label>
                <input type="email" class="form-control" id="email1" name="email1">
            </div>
            <div class="form-group">
                <label for="exampleInputPassword1">Old password</label>
                <input type="password" class="form-control" id="password1" name="password1">
            </div>
            <div class="form-group">
                <label for="exampleInputPassword1">New password</label>
                <input type="password" class="form-control" id="newpass" name="newpass">
            </div>
            <button type="submit" id="updatebtn" class="btn btn-primary">Update</button>
       </form>
      </div>
    </div>
  </div>
</div>

<div class="container">
    <div class="card mt-5">
        <div class="card-body">
            <table class="table table-bordered" id="datat">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th width="100px">Action</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
    </div>
</div>
 <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<!-- Toastr CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

<!-- Toastr JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

 <link href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.0.1/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <script src="https://cdn.datatables.net/1.11.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.4/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function(){
    $("#submitbtn").click(function(e){
    e.preventDefault();
    let isVaild = true;
    $('.error').text('');
    var name= $("#name").val();
    var email =$("#email").val();
    var password =$("#password").val();
    if (!name) {
      $('#n').text('Name is Require');
      isVaild = false;
    }
    if (!email) {
      $('#e').text('email is Require');
      isVaild = false;
    }
    if (!password) {
      $('#p').text('password is Require');
      isVaild = false;
    }
    if (!isVaild) {
      return;
    }
    $.ajax({
        url: "{{ route('user.create') }}",
        method: 'post',   
        data: {
            "_token": "{{ csrf_token() }}",
            name: name,
            email: email,
            password: password
        },
        success: function(response) {
                if(response.status == 200){
                    toastr.success(response.message);
                    $("#userForm")[0].reset();
                    location.reload()
                } else {
                    toastr.error("Something went wrong");
                }
            },
            error: function(xhr){
                toastr.error("Server Error");
            }
    });
});
}); 
</script>

<script>
  $(function () {
    var table = $("#datat").DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('user.userlisting') }}",
        columns: [
            {data: 'name', name: 'name'},
            {data: 'email', name: 'email'},
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ]
    });
        
  });
</script>

<script>
    $(document).ready(function(){
     $(document).on("click",".editbtn",function(e){
        e.preventDefault();
      var id=$(this).data('id');
      var name=$(this).data('name');
      var email=$(this).data('email');
       $("#idd").val(id);
       $("#name1").val(name);
       $("#email1").val(email);
       $("#exampleModal1").modal("show");
  });
});
</script>

<script>
    $(document).ready(function(){
        $("#updatebtn").click(function(e){
        e.preventDefault();
         var id=$("#idd").val();
         var name=$("#name1").val();
         var email=$("#email1").val();
         var password=$("#password1").val();
         var newpassword=$("#newpass").val();
         $.ajax({
         url: "{{ route('user.update') }}", 
        method: 'post',   
        data: {
            "_token": "{{ csrf_token() }}",
            id: id,
            name: name,
            email: email,
            password: password,
            newpassword: newpassword
        },
      success: function(response) {
                if(response.status == 200){
                    toastr.success(response.message);
                    location.reload();
                } else {
                    toastr.error(response.message);
                }
            },
            error: function(xhr){
                toastr.error("Server Error: " + xhr.status + " " + xhr.statusText);
            }
    });
        
     });
    });

</script>

<script>
    $(document).ready(function(){
        $(document).on("click",".deletebtn",function(e){
            e.preventDefault();
            var id = $(this).data('id');
           Swal.fire({
              title: "Are you sure?",
              text: "You won't be able to revert this!",
              icon: "warning",
              showCancelButton: true,
              confirmButtonColor: "#3085d6",
              cancelButtonColor: "#d33",
              confirmButtonText: "Yes, delete it!"
            }).then((result) => {
              if (result.isConfirmed) {
                  $.ajax({
                      url: "{{ route('user.delete') }}", 
                      method: 'post',   
                      data: {
                          "_token": "{{ csrf_token() }}",
                          id: id,
                      },
                    success: function(response) {
                            if (response.status === 200) {
                              Swal.fire({
                                title: "Deleted!",
                                text: "Your file has been deleted.",
                                icon: "success"
                              });
                            }  
                            location.reload();
                     },
                        
                  });
                
              }
            });
        });
    });
</script>

