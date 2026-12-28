<?php include'header.php';?>
<div class="container" style="margin-top:130px;">
  <h2>Admit Card List</h2>
  <p>You can Edit , View and Delete Admit Card from action section:</p><br/>
  
      <form action="" method="POST" enctype="multipart/form-data" class="row" style="border:1px solid black;border-radius:10px;padding: 10px;">
      <div class="col-12">
          <h4>Add Admit Card</h4>
      </div>

      <div class="col-4">
        <label for="enrollment">Enrollment Number:</label><br />
        <input type="text" id="enrollment" name="enrollment" required /><br /><br />
      </div>
      <div class="col-4">
        <label for="file">Upload File (PDF FORMAT):</label><br />
        <input type="file" id="file" name="file" accept=".pdf" required /><br /><br />
      </div>

      <div class="col-2">
        <label for="file">Submit</label><br />
        <input type="submit" value="Submit" name="add_admit_card">
      </div>
    </form>
  
  
  
  
  <table class="table table-striped">
    <thead>
      <tr>
        <th>Serial No</th>
        <th>ENROLLMENT NO</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
<?php
$obj->sql("SELECT * FROM admitcard order by id desc");
$result = $obj->getResult();
foreach($result as $r){ ?>
      <tr>
        <td><?php echo $r['id']; ?></td>
        <td><?php echo $r['enrollment']; ?></td>
        <td>
            <a href="../assets/admitcard/<?php echo $r['file']; ?>" target="_blank" class="btn btn-primary btn-sm">View</a>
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
              <input type="submit" name="admitcard_delete" value="Confirm Delete" class="btn btn-danger btn-sm">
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
