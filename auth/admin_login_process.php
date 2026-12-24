<?php 
Session_start();

$uname = $_POST["aname"];
$pass = $_POST["pwd"];
// echo $uname;
// echo $pass;
include __DIR__ . '/../config/database.php';
$query="select * from admin where aid='$uname'and apassword='$pass';";
$cmd=mysqli_query($con,$query);
$num=mysqli_num_rows($cmd);
if($num==0){
    echo "Please Enter Correct Email Or Password";
}
while($row=mysqli_fetch_array($cmd))
{
    $pwd=$row['apassword'];
    $name=$row['aname'];
?>
<?php 
if($pass==$pwd){
	$_SESSION['name']=$name;
	header("location:../admin/dashboard.php?un=".$_SESSION['name']);
}
else{	
	echo "Please enter correct password";
}
?>

<?php } ?>