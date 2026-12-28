<?php


function success_insert() {
    echo "<h1>Records added successfully Please Wait.</h1>";
    echo'<script>location.replace("results.php")</script>';	    
}


if (isset($_POST['add_result'])) {

    // Main student details
    $data = [
        "enrollmentno" => $_POST['enrollmentno'],
        "rollno"       => $_POST['rollno'],
        "name"         => $_POST['name'],
        "fname"        => $_POST['fname'],
        "mname"        => $_POST['mname'],
        "dob"          => $_POST['dob'],
        "course"       => $_POST['course'],
        "session"      => $_POST['session'],
        "year"         => $_POST['year'],
        "total"        => $_POST['total'],
        "gpa"          => $_POST['gpa'],
        "result"       => $_POST['result']
    ];

    // Subjects loop (1 to 6 only)
    for ($i = 1; $i <= 6; $i++) {
        $data["subject$i"]   = $_POST["subject$i"] ?? '';
        $data["theory$i"]    = $_POST["theory$i"] ?? 0;
        $data["prac$i"]      = $_POST["prac$i"] ?? 0;
        $data["subtotal$i"]  = $_POST["subtotal$i"] ?? 0;
    }

    // Insert into DB
    $obj->insert('results', $data);
    $obj->getResult();

    success_insert(); // Your existing function
}



if(isset($_POST['add_admit_card'])){
    $enrollment = $_POST['enrollment'];

    $filename = $_FILES["file"]["name"];
    $tempname = $_FILES["file"]["tmp_name"];
    $newfilename = $filename;
    $folder = "../assets/admitcard/" . $newfilename;

        // Move uploaded file
        if(move_uploaded_file($tempname, $folder)){
            $obj->insert('admitcard', ["enrollment"=>$enrollment,"file"=>$newfilename]);
            $results = $obj->getResult();
            echo "<h1>Records added successfully Please Wait.</h1>";
            echo'<script>location.replace("admitcard.php")</script>';	    

        } else {
            echo "Failed to move uploaded photo.";
        }
}


?>




?>