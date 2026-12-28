<?php
// Add Student Result Form Template
?>
<?php include 'header.php'; ?>

<div class="container" style="margin-top:130px;">
  <h2 class="text-center mb-3">Add Student Result</h2>
  <p class="text-center text-muted mb-4">You can add student results from here</p>

  <?php
  if (isset($msg)) echo $msg;
  ?>

  <form action="" method="POST" enctype="multipart/form-data">

    <fieldset class="border p-3 mb-4">
      <legend class="w-auto px-2">Student Information</legend>
      <div class="row">
        <div class="col-md-3 mb-3">
          <label>Enrollment No:</label>
          <input type="text" name="enrollmentno" class="form-control" required>
        </div>
        <div class="col-md-3 mb-3">
          <label>Roll No:</label>
          <input type="text" name="rollno" class="form-control" required>
        </div>
        <div class="col-md-3 mb-3">
          <label>Name:</label>
          <input type="text" name="name" class="form-control" required>
        </div>
        <div class="col-md-3 mb-3">
          <label>Father's Name:</label>
          <input type="text" name="fname" class="form-control">
        </div>
        <div class="col-md-3 mb-3">
          <label>Mother's Name:</label>
          <input type="text" name="mname" class="form-control">
        </div>
        <div class="col-md-3 mb-3">
          <label>Date of Birth:</label>
          <input type="text" name="dob" class="form-control" placeholder="DD/MM/YYYY">
        </div>
        <div class="col-md-3 mb-3">
          <label>Course:</label>
          <input type="text" name="course" class="form-control">
        </div>
        <div class="col-md-3 mb-3">
          <label>Session:</label>
          <input type="text" name="session" class="form-control" placeholder="Feb/March">
        </div>
        <div class="col-md-3 mb-3">
          <label>Year:</label>
          <input type="text" name="year" class="form-control">
        </div>
      </div>
    </fieldset>

    <fieldset class="border p-3 mb-4">
      <legend class="w-auto px-2">Subjects & Marks</legend>
      <div class="table-responsive">
        <table class="table table-bordered table-striped">
          <thead class="table-dark text-center">
            <tr>
              <th>Subject</th>
              <th>Theory</th>
              <th>Practical</th>
              <th>Total</th>
            </tr>
          </thead>
          <tbody>
            <?php for ($i=1; $i<=8; $i++) { ?>
            <tr class="text-center">
              <td><input type="text" name="subject<?php echo $i; ?>" class="form-control"></td>
              <td><input type="number" name="theory<?php echo $i; ?>" class="form-control"></td>
              <td><input type="number" name="prac<?php echo $i; ?>" class="form-control"></td>
              <td><input type="number" name="subtotal<?php echo $i; ?>" class="form-control"></td>
            </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
    </fieldset>

    <fieldset class="border p-3 mb-4">
      <legend class="w-auto px-2">Result Summary</legend>
      <div class="row">
        <div class="col-md-3 mb-3">
          <label>Total Marks:</label>
          <input type="number" name="total" class="form-control">
        </div>
        <div class="col-md-3 mb-3">
          <label>GPA:</label>
          <input type="text" name="gpa" class="form-control">
        </div>
        <div class="col-md-3 mb-3">
          <label>Result:</label>
          <select name="result" class="form-control">
            <option value="">Select</option>
            <option value="QUALIFIED">QUALIFIED</option>
            <option value="FAIL">FAIL</option>
            <option value="COMPARTMENT">COMPARTMENT</option>
          </select>
        </div>
      </div>
    </fieldset>

    <div class="text-center">
      <input type="submit" name="add_result" value="Submit Result" class="btn btn-success btn-lg">
    </div>
  </form>
</div>

<?php include 'footer.php'; ?>
