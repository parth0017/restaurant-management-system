<?php 
session_start();
$id=$_POST["fname"];
$pass=$_POST["pwd"];

echo $id;
echo $pass;
include __DIR__ . '/../config/database.php';
$query="select * from waiter";
$cmd=mysqli_query($con,$query);
$num=mysqli_num_rows($cmd);
if($num==0){
    echo "Please enter correct id";
    
}
while($row=mysqli_fetch_array($cmd)){
    $pwd=$row["wpassword"];
    $name=$row["wname"];
?>
<?php 
if($pass==$pwd){
    $_SESSION['wname']=$name;
    header("location:../waiter/dashboard.php?na=".$_SESSION['name']);
}
else{
    echo "Please enter correct password";
}
?>
<?php } ?>