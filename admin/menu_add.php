<?php
require_once __DIR__ . '/../includes/auth.php';
require_login('admin');
?>
<?php
    $name = $_POST['name'];
    $price = $_POST['price'];
    $img=$_FILES['image']['name'];
	$cat=$_POST['catagory'];

    include __DIR__ . '/../config/database.php';
		if($db)
			echo "Database selected successfully";
		else
			echo "Database not selected";

			$qry="insert into menu values ('$name','$price','$img','$cat')";
	   		$cmd=mysqli_query($con, $qry);
			if($cmd)
			{
                ?>
                <script>
                    alert("Item Added Successful");
                </script>
                <?php
				move_uploaded_file($_FILES["image"]["tmp_name"], "../uploads/menu/".$_FILES["image"]["name"]);
                header("location:menu.php");
            }
			else
			{
				echo "Record not";
			}

?>