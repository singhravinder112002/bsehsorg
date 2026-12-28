<?php


function success_update() {
    echo "<h1>Records Edit Successfully Please Wait.</h1>";
    echo'<script>location.replace("")</script>';	    
}

if(isset($_POST['edit_designation'])){
    $id=$_POST['id'];
    $name=$_POST['name'];
	$obj->update('designation',['name'=>$name],"id=$id");
//	print_r($obj->getResult());
    success_update();
}
if(isset($_POST['edit_department'])){
    $id=$_POST['id'];
    $name=$_POST['name'];
	$obj->update('department',['name'=>$name],"id=$id");
//	print_r($obj->getResult());
    success_update();
}
if(isset($_POST['edit_salary_grade'])){
    $id=$_POST['id'];
    $name=$_POST['name'];
    $type=$_POST['type'];
	$obj->update('salary_grade',['name'=>$name,'type'=>$type],"id=$id");
//	print_r($obj->getResult());
    success_update();
}
if(isset($_POST['edit_staff'])){
    $id=$_POST['id'];
    $name        = $_POST['name'];
    $dob         = $_POST['dob'];
    $number      = $_POST['number'];
    $email       = $_POST['email'];
    $designation = $_POST['designation'];
    $department  = $_POST['department'];
    $remark      = $_POST['remark'];
    $pass        = $_POST['pass'];
    $active      = $_POST['active'];
	$obj->update('staff',["name"=>$name,"dob"=>$dob,"number"=>$number,"email"=>$email,"designation"=>$designation,"department"=>$department,"remark"=>$remark,"active"=>"YES","active"=>$active],"id=$id");
    echo "<h1>Records Edit Successfully Please Wait.</h1>";
    echo'<script>location.replace("staff.php")</script>';	    

}
if(isset($_POST['edit_dp'])){
    $id=$_POST['id'];
	$filename    = $_FILES["file"]["name"]; 
	$tempname    = $_FILES["file"]["tmp_name"];
    $file        = $id.$filename;
	$folder      = "assets/file/dp/".$file; 
	$obj->update('staff',["dp"=>$file],"id=$id");
    if($obj->getResult()){
     		if (move_uploaded_file($tempname, $folder)) { success_update(); }
    }
}
if(isset($_POST['edit_visitor'])){
$id=$_POST['id'];
$timeout= $_POST['timeout'];
	$obj->update('visitors',['timeout'=>$timeout],"id=$id");
//	print_r($obj->getResult());
    success_update();
}
if(isset($_POST['edit_salary'])){
$count = $_POST['grade'];         
for($i=0;$i<count($count);$i++){
$grade=$_POST['grade'][$i];
$value=$_POST['value'][$i];
$type=$_POST['type'][$i];
$id=$_POST['id'][$i];
	$obj->update('salary',["grade"=>$grade,"type"=>$type,"value"=>$value],"id=$id");
}
    echo "<h1>Records Edit successfully Please Wait.</h1>";
    echo'<script>location.replace("mark-salary.php")</script>';	    

}
if(isset($_POST['edit_expenses'])){
$id=$_POST['id'];
$name=$_POST['name'];
$category=$_POST['category'];
$amount=$_POST['amount'];
$expenseby=$_POST['expenseby'];
$department=$_POST['department'];
$date=$_POST['date'];
$detail=$_POST['detail'];
$obj->update ('expenses',['name'=>$name,'category'=>$category,'amount'=>$amount,'expenseby'=>$expenseby,'department'=>$department,'date'=>$date,'detail'=>$detail],"id=$id");
if ($obj->getResult()){success_update();}
}
if(isset($_POST['edit_customers'])){
    $id=$_POST['id'];
    $cname=$_POST['cname'];
    $name=$_POST['name'];
    $cn=$_POST['cn'];
    $wn=$_POST['wn'];
    $email=$_POST['email'];
    $type=$_POST['type'];
    $code="";
    if($type=='Active'){
        $obj->sql("SELECT * FROM customers WHERE cid='$cid' AND type='Active' ORDER BY code DESC LIMIT 1");
        $result=$obj->getResult();
        if($result){ 
	        foreach ($result as list("code"=>$code)) { $code=$code+1;}
        }else{$code="10001";}
    }

	$obj->update('customers',["cname"=>$cname,"name"=>$name,"cn"=>$cn,"wn"=>$wn,"email"=>$email,"type"=>$type],"id=$id");
    if ($obj->getResult()){success_update();}
}
if(isset($_POST['edit_client'])){
    $cname=$_POST['cname'];
    $name=$_POST['name'];
    $dist=$_POST['dist'];
    $state=$_POST['state'];
    $sale=$_POST['sale'];
    $avg=$_POST['avg'];
    $bdm=$_POST['bdm'];
    $complaint=$_POST['complaint'];
    $remark=$_POST['remark'];
	$obj->update('client',["cname"=>$cname,"name"=>$name,"dist"=>$dist,"state"=>$state,"sale"=>$sale,"avg"=>$avg,"bdm"=>$bdm,"complaint"=>$complaint,"remark"=>$remark],"id=$id");
    if ($obj->getResult()){success_insert();}
}
if(isset($_POST['edit_lead'])){
    $name=$_POST['name'];
    $city=$_POST['city'];
    $state=$_POST['state'];
    $cn=$_POST['cn'];
    $email=$_POST['email'];
    $date=$_POST['date'];
    $remark=$_POST['remark'];
	$obj->update('leads',["name"=>$name,"city"=>$city,"state"=>$state,"cn"=>$cn,"email"=>$email,"date"=>$date,"remark"=>$remark],"id=$id");
    if ($obj->getResult()){success_insert();}
}

if(isset($_POST['edit_article'])){
    $id=$_POST['id'];
    $name=$_POST['name'];
    $type=$_POST['type'];
    $cost=$_POST['cost'];
    $duration=$_POST['duration'];
    $detail=$_POST['detail'];
	$obj->update('article',["name"=>$name,"type"=>$type,"cost"=>$cost,"duration"=>$duration,"detail"=>$detail]);
    if ($obj->getResult()){success_update();}
}
if(isset($_POST['edit_vendors'])){
    $id=$_POST['id'];
    $cname=$_POST['cname'];
    $name=$_POST['name'];
    $cn=$_POST['cn'];
    $wn=$_POST['wn'];
    $email=$_POST['email'];
    $address=$_POST['address'];
    $tags=$_POST['tags'];
	$obj->update('vendors',["cname"=>$cname,"name"=>$name,"cn"=>$cn,"wn"=>$wn,"email"=>$email,"address"=>$address,"tags"=>$tags],"id=$id");
    if ($obj->getResult()){success_update();}
}
if(isset($_POST['edit_collection'])){
$id=$_POST['id'];
$title=$_POST['title'];
$category=$_POST['category'];
$amount=$_POST['amount'];
$cname=$_POST['cname'];
$name=$_POST['name'];
$cn=$_POST['cn'];
$wn=$_POST['wn'];
$email=$_POST['email'];
$address=$_POST['address'];
$date=$_POST['date'];
$detail=$_POST['detail'];
	$obj->update('update',['title'=>$title,'category'=>$category,'amount'=>$amount,'cname'=>$cname,'name'=>$name,'cn'=>$cn,'wn'=>$wn,'email'=>$email,'address'=>$address,'date'=>$date,'detail'=>$detail],"id=$id");
    if ($obj->getResult()){success_update();}
}
if(isset($_POST['renew_purchase'])){
$id=$_POST['id'];
$rdate=$_POST['rdate'];
	$obj->update('purchase',['rdate'=>$rdate],"id=$id");
    if ($obj->getResult()){success_update();}
}
if(isset($_POST['renew_sales'])){
$id=$_POST['id'];
$rdate=$_POST['rdate'];
	$obj->update('sales',['rdate'=>$rdate],"id=$id");
    if ($obj->getResult()){success_update();}
}
if(isset($_POST['edit_talecaller_category'])){
    $id=$_POST['id'];
    $name=$_POST['name'];
	$obj->update('telecaller_category',['name'=>$name],"id=$id");
    success_update();
}

if(isset($_POST['update_telecaller'])){
$id=$_POST['id'];
$pid=$_POST['pid'];
$remark=$_POST['remark'];
$date=date("d-m-Y");
$obj->sql("SELECT * FROM telecaller_process WHERE id='$id'");
$result = $obj->getResult();
if($result){
	foreach ($result as list("name"=>$name,"cn"=>$cn,"wn"=>$wn,"location"=>$location,"reg_date"=>$reg_date,"lid"=>$lid)){
    $obj->insert ('telecaller_process',['cid'=>$cid,'name'=>$name,'cn'=>$cn,'wn'=>$wn,'location'=>$location,'remark'=>$remark,'last_update'=>$date,'reg_date'=>$reg_date,'operateby'=>$operateby,'status'=>"OPEN",'pid'=>$pid,'lid'=>$lid]);
    if($obj->getResult()){ 
        $obj->update ('telecaller_process',['status'=>"CLOSE",'operateby'=>$userid],"id=$id");
        if ($obj->getResult()){success_update();}
        }

}
}
}

?>