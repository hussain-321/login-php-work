<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
    <h1 class='text-center mt-3'>User's Data</h1>
    <div class="container">
        <div class="row">
            <div class="col-8 mx-auto">

            <table class='table table-bordered table-hover table-striped'>
                <tr>
                    <th>id</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Password</th>
                    <th>Age</th>
                    <th>City</th>
                    <th>Gender</th>
                    <th colspan='2' class='text-center'>Action</th>
                </tr>

                <?php

        include "connection.php"; 

             $fetch_data   = mysqli_query($con, "SELECT * FROM register");
             foreach($fetch_data as $value){
                ?>
                <tr>
                <td><?php echo $value['id'];?></td>
                <td><?php echo $value['Name'];?></td>
                <td><?php echo $value['Email'];?></td>
                <td><?php echo $value['Password'];?></td>
                <td><?php echo $value['Age'];?></td>
                <td><?php echo $value['City'];?></td>
                <td><?php echo $value['Gender'];?></td>
                <td><button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#edit<?php echo $value['id'];?>">
  Edit
</button></td>

<!-- update Modal -->
<div class="modal fade" id="edit<?php echo $value['id'];?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="code.php" method='post'>
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Modal title</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
      
              <input type="hidden" name='id' class='form-control mt-3' value='<?php echo $value['id'];?>'>

              <input type="text" name='name' class='form-control mt-3' placeholder="Enter your name" value='<?php echo $value['Name'];?>'>

              <input type="email" name='email' class='form-control mt-3'placeholder="Enter your email" value='<?php echo $value['Email'];?>' >

              <input type="text" name='pass' class='form-control mt-3' placeholder="Enter your password" value='<?php echo $value['Password'];?>'>

              <input type="number" name='age' class='form-control mt-3' placeholder="Enter your age" value='<?php echo $value['Age'];?>'>

              <input type="text" name='city' class='form-control mt-3' placeholder="Enter your city" value='<?php echo $value['City'];?>'>
           
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-success" name='update'>Update</button>
      </div>
      </form>
    </div>
  </div>
</div>

                <td><button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#delete<?php echo $value['id'];?>">
  Delete
</button></td>


              
<!--Delete Modal -->
<div class="modal fade" id="delete<?php echo $value['id'];?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">

    <form action="code.php" method="post">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Modal title</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
              Do you really want to delete this?
              <input type="hidden" name='id' class='form-control' name="id" value='<?php echo $value['id'];?>'>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-danger" name='delete'>Delete</button>
      </div>

      </form>
    </div>
  </div>
</div>


                </tr>
                <?php
             }
?>

            </table>
            <a href="register.php" class='btn btn-success mt-3'>Back to register</a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>