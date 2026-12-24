<?php
		$name=$_POST['fname'];
		$city=$_POST['city'];
		$num=$_POST['mobile'];
		$email=$_POST['email'];
		$pass=$_POST['pwd'];

		echo $name." ".$city." ".$num." ".$email." ".$pass;

		include __DIR__ . '/../config/database.php';
		if($db)
			echo "Database selected successfully ";
			//echo "----";
		else
			echo "Database not selected";

		$qry="insert into waiter values ('$email','$pass','$name','$city','$num')";
	   	$cmd=mysqli_query($con,$qry);
		if($cmd)
		{
			header("location:waiter_login.html");	
			//echo "Record insert successfully";
            echo "hii";
		}
		else
		{
			echo "Record not inserted";
		}
	    
?>