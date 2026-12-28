<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml"><head><meta http-equiv="Content-Type" content="text/html; charset=UTF-8"><title>

</title>
    <script src="./PrintResult_files/jquery.js.download"></script>

    
    <script src="./PrintResult_files/bootstrap-datepicker.js.download"></script>
    <script src="./PrintResult_files/bootstrap.js.download"></script>
    <link href="./PrintResult_files/bootstrap.css" rel="stylesheet"><link href="./PrintResult_files/master-style.css" rel="stylesheet"><link href="./PrintResult_files/master_responsive.css" rel="stylesheet"><link rel="stylesheet" href="./PrintResult_files/jquery-ui.css">
    <script src="./PrintResult_files/jquery-1.12.4.js.download"></script>
    <script src="./PrintResult_files/jquery-ui.js.download"></script>


    <style>
        Fix {
            width: 110px;
            text-align: center;
        }
    </style>
</head>
<body style="background-color: whitesmoke">

<?php
$conn = new mysqli("localhost", "bsehsorg_board", "Rahul@007", "bsehsorg_board");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$msg="";
if (isset($_GET['rollno'])) {
    $rollno = $conn->real_escape_string($_GET['rollno']);

    $query = "SELECT * FROM results WHERE rollno ='$rollno'";
    $result = $conn->query($query);
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
?>

<div id="pnlDetail">
  <span id="lblMsg" style="color: Red; font-size: Large; font-weight: bold;"></span>

  <div class="print-custom" style="width: 100%; height: 50%; padding: 0; margin: 0;">
    <div class="page">
      <img id="Image1" src="./PrintResult_files/Header_For_Result2024New.jpg" style="width: 100%;" />

      <center>
        <table style="width: 100%; line-height: 16px;" align="center">
          <tbody>
            <tr>
              <td></td>
              <td>
                <h4 style="margin: 5px 50px 5px 0; text-align: center; font-weight: bold;">
                  <?php echo $row["course"];?> <?php echo $row["session"];?> - <?php echo $row["year"];?>
                </h4>
              </td>
            </tr>
          </tbody>
        </table>
      </center>

      <fieldset>
        <table style="width: 100%; line-height: 16px; font-size: large;" border="1" class="table table-bordered">
          <tbody>
            <tr><td style="font-weight: bold;">Enrollment No.</td><td><span id="lblEnrollmentNo" style="font-weight: bold;"><?php echo $row["enrollmentno"];?></span></td></tr>
            <tr><td style="font-weight: bold;">Roll No.</td><td><span id="lblRollNo" style="font-weight: bold;"><?php echo $row["rollno"];?></span></td></tr>
            <tr><td style="font-weight: bold;">Name</td><td><span id="lblName" style="font-weight: bold;"><?php echo $row["name"];?></span></td></tr>
            <tr><td style="font-weight: bold;">Father's Name</td><td><span id="lblFName" style="font-weight: bold;"><?php echo $row["fname"];?></span></td></tr>
            <tr><td style="font-weight: bold;">Mother's Name</td><td><span id="lblMName" style="font-weight: bold;"><?php echo $row["mname"];?></span></td></tr>
            <tr><td style="font-weight: bold;">Date Of Birth</td><td><span id="lblDOB" style="font-weight: bold;"><?php echo $row["dob"];?></span></td></tr>
          </tbody>
        </table>
      </fieldset>

      <br />
      <fieldset>
        <legend style="text-align: center">Detail of Marks</legend>
        <table border="1" class="Fix table table-bordered" style="width: 100%; font-size: large;">
          <tbody>
            <tr>
              <td><b>Subject</b></td><td><b>Theory</b></td><td><b>Practical</b></td><td><b>Total</b></td>
            </tr>
                            <?php for($i=1;$i<=8;$i++){ 
                            if($row["subject$i"]!=''){
                            ?>
                              <tr>
                                <td style="text-align: left;"><?php echo $row["subject$i"];?> </td>
                                <td><?php echo $row["theory$i"];?></td>
                                <td><?php echo $row["prac$i"];?></td>
                                <td><?php echo $row["subtotal$i"];?></td>
                              </tr>
                            <?php }} ?>

          </tbody>
        </table>
      </fieldset>

      <br />
      <fieldset>
        <legend style="text-align: center">Result</legend>
        <table border="1" class="Fix table table-bordered" style="width: 100%; font-size: large;">
          <tbody>
            <tr>
              <td><b>Total Marks</b></td>
              <td><b><?php echo $row["total"];?></b> <span>(GPA :</span> <span><?php echo $row["gpa"];?></span>)</td>
            </tr>
            <tr>
              <td><b>Result</b></td>
              <td><span style="color: Red; font-size: larger; font-weight: bold;"><?php echo $row["result"];?></span></td>
            </tr>
          </tbody>
        </table>
      </fieldset>

      <div>
        <p><strong>DISCLAIMER:</strong> HBSE is not responsible for any inadvertent error that might have crept in the results being published through this Website. These cannot be treated as original marksheets.</p>
      </div>

      <img id="Image2" src="./PrintResult_files/Footer_For_Result.jpg" style="height: 140px; width: 100%;" />
    </div>
  </div>
</div>


        &nbsp;

    <div style="text-align: center;">
        <input type="submit" name="btnPrint" value="Print" id="btnPrint" class="form-control btn btn-danger mrt3 mbtm2" style="height:34px;width:60px;">
        <input type="submit" name="btnBack" value="Search Another Result" id="btnBack" class="form-control btn btn-primary mrt3 mbtm2" style="height:34px;width:200px;">
    </div>
<?php }} ?>


</body></html>