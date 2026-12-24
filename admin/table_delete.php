<?php
require_once __DIR__ . '/../includes/auth.php';
require_login('admin');
?>
<?php
    $tbl_no = $_GET['tbl_no'];

    include __DIR__ . '/../config/database.php';
		if($db)
			echo "Database selected successfully";
		else
			echo "Database not selected";

			$qry="delete from tbl where table_no='$tbl_no'";
	   		$cmd=mysqli_query($con, $qry);
			if($cmd)
			{
                header("location:system.php");
            }
			else
			{
				echo "Record not";
			}

?>