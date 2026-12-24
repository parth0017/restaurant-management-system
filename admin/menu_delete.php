<?php
require_once __DIR__ . '/../includes/auth.php';
require_login('admin');
?>
<?php
    $name = $_GET['name'];
    // $price = $_POST['price'];
    // $img=$_FILES['image']['name'];

    include __DIR__ . '/../config/database.php';
		if($db)
			echo "Database selected successfully";
		else
			echo "Database not selected";

			$qry="delete from menu where item_name='$name'";
	   		$cmd=mysqli_query($con, $qry);
			if($cmd)
			{
                ?>
                <script>
                    alert("Item deleted Successful");
                </script>
                <?php
                header("location:menu.php");
            }
			else
			{
				echo "Record not";
			}

?>