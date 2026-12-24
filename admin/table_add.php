<?php
require_once __DIR__ . '/../includes/auth.php';
require_login('admin');
?>
<?php
    // $tbl_no = $_POST['tbl_no'];
    $cap = $_POST['cap'];

    include __DIR__ . '/../config/database.php';
	$qry="Select * from tbl";
	$cmd=mysqli_query($con, $qry);
	$num =mysqli_num_rows($cmd);
	
	$tmp=$num +1;
	$tn="T".$tmp;

	$qry="insert into tbl values ('$tn','$cap')";
	$cmd=mysqli_query($con, $qry);
	if($cmd)
	{
		header("location:system.php");
	}
	else
	{
		echo "Record not inserted"; 
	}
	

?>