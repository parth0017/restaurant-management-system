<?php 
session_start();
$id=$_POST["fname"];
$pass=$_POST["pwd"];

// echo $id;
// echo $pass;
include __DIR__ . '/../config/database.php';
$query="select * from chef where chef_id='$id'";
$cmd=mysqli_query($con,$query);
$num=mysqli_num_rows($cmd);
if($num==0){
    echo "Please enter correct id";
    
}
while($row=mysqli_fetch_array($cmd)){
    $pwd=$row["chef_password"];
    $name=$row["chef_name"];
?>
<?php 
if($pass==$pwd){
    $_SESSION['cname']=$name;
    header("location:../chef/dashboard.php");
    
}
else{
    echo "Please enter correct password";
}
?>
<?php } ?>