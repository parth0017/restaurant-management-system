<?php
require_once __DIR__ . '/../includes/auth.php';
require_login('admin');
?>
<?php
    $wname = $_GET['name'];

    include __DIR__ . '/../config/database.php';
		// if($db)
		// 	echo "Database selected successfully";
		// else
		// 	echo "Database not selected";

			$qry="delete from waiter where wname='$wname'";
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