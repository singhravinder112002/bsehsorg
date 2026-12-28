<?php include'header.php';?>
<div class="container" style="margin-top:130px;">
  <h2>Result List</h2>
  <p>You can Edit , View and Delete Result from action section:</p>            
  <table class="table table-striped">
    <thead>
      <tr>
        <th>Serial No</th>
        <th>Roll No</th>
        <th>Name</th>
        <th>Father Name</th>
        <th>Class</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
<?php
$obj->sql("SELECT * FROM results order by id desc");
$result = $obj->getResult();
foreach($result as $r){ ?>
      <tr>
        <td><?php echo $r['id']; ?></td>
        <td><?php echo $r['rollno']; ?></td>
        <td><?php echo $r['name']; ?></td>
        <td><?php echo $r['fname']; ?></td>
        <td><?php echo $r['course']; ?>-<?php echo $r['year']; ?></td>
        <td>
            <a href="../view_result.php?rollno=<?php echo $r['rollno']; ?>" class="btn btn-primary btn-sm">View</a>
            <!--<a href="" class="btn btn-success btn-sm">Edit</a>-->
            <a class="btn btn-danger btn-sm" data-target="#myModal<?php echo $r['id']; ?>" data-toggle="modal" >Delete</a>
            <div class="modal" id="myModal<?php echo $r['id']; ?>">
    <div class="modal-dialog">
      <div class="modal-content">
      
        <!-- Modal Header -->
        <div class="modal-header">
          <h4 class="modal-title">Delete Result</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <!-- Modal body -->
        <div class="modal-body">
          <h5>Are you want to sure delete result?</h5>
          <form action="" method="POST">
              <input type="hidden" name="id" value="<?php echo $r['id']; ?>">
              <input type="submit" name="result_delete" value="Confirm Delete" class="btn btn-danger btn-sm">
          </form>
        </div>

      </div>
    </div>
  </div>
        </td>
      </tr>
<?php } ?>
    </tbody>
  </table>
</div>
<?php include'footer.php';?>
