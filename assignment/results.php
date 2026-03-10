<head>
<title>FORM - View details</title>
</head>
<body>
</head>
<body>



<?php
include_once('connect.php');
$email=$_POST['email'];

echo '<br/>';
//check whether the user exists on the database.
$check=mysql_query("SELECT * FROM userdetails WHERE email='$email'");
		@$confirm=mysql_num_rows($check);
		if(!$confirm==1){
			echo 'User not found';
		}
		else 
		{
			$result=mysql_fetch_assoc($check);
		$fullname=$result['fullname'];
		$email=$result['email'];
		$gender=$result['gender'];
		$foods=$result['foods'];
		$quote=$result['quote'];
		$education=$result['education'];
		$time=$result['time'];
				
		echo " <h3 style='color:blue;'>User Details are as follows:</h3>";	
		echo " <p><b>FULL NAME:</b> $fullname </p>";	
		echo "<p> <b>EMAIL:</b> $email </p>";	
		echo "<p> <b>GENDER:</b> $gender </p>";	
		echo "<p> <b>COMMENT:</b> $quote </p>";	
		echo "<p> <b>EDUCATION LEVEL:</b> $education </p>";	
		echo "<p> <b>FAVORITE TIME:</b> $time </p>";
		
		};
	
?>
<br/>
<a href="search.php">Search your details</a>
<br/>
<a href="form.php">Form to fill your details</a>
<br/>
<a href="index.html">View my personal information</a>
</body>

</body>
</html>