<?php
if(isset($_POST['admitcard_delete'])){
        $id=$_POST['id'];
        $obj->delete("admitcard","id=$id");
        $obj->getResult();

        // $obj->delete("results_marks","result_id=$id");
        // $obj->getResult();

    echo "<h1>Records Delete successfully Please Wait.</h1>";
    echo'<script>location.replace("")</script>';	    
}
?>

<?php
if(isset($_POST['result_delete'])){
        $id=$_POST['id'];
        $obj->delete("results","id=$id");
        $obj->getResult();

        // $obj->delete("result","result_id=$id");
        // $obj->getResult();

    echo "<h1>Records Delete successfully Please Wait.</h1>";
    echo'<script>location.replace("")</script>';	    
}
?>