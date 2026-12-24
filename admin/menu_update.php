<?php
require_once __DIR__ . '/../includes/auth.php';
require_login('admin');
?>
<?php
    $name = $_POST['name'];
    $price = $_POST['price'];
    $img=$_FILES['image']['name'];
	$cat = $_POST['catagory'];

    include __DIR__ . '/../config/database.php';
		if($db)
			echo "Database selected successfully";
		else
			echo "Database not selected";

			$qry="update menu set item_name='$name', price='$price', img='$img',categories='$cat' where item_name='$name'";
	   		$cmd=mysqli_query($con, $qry);
			if($cmd)
			{
                ?>
                <script>
                    alert("Item Updated Successful");
                </script>
                <?php
				move_uploaded_file($_FILES["image"]["name"], "../uploads/menu/".$_FILES["image"]["name"]);
                header("location:menu.php");
            }
			else
			{
				echo "Record not";
			}

?>