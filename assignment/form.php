<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.1//EN" "http://www.w3.org/TR/xhtml11/DTD/xhtml11.dtd">
<html>
<head>
<title>FORM
</title>
<link rel="stylesheet" href="style.css" >
</head>
<body>
<div id="processform">
<?php
require_once ('connect.php');
if(!$connect){
	exit ('Server not found.');
}
else 
if(!$select){
	exit ('Failed to choose to database.');
}
else {
@$fname=$_POST['fname'];
@$lname=$_POST['lname'];
@$fullname=$fname. " ".$lname;
@$email=$_POST['email'];
@$gender=$_POST['gender'];
@$foods=$_POST['food'];
@$foods_string=implode(",", $foods);
@$fquote=$_POST['fquote'];
@$education=$_POST['education'];
@$ftime=$_POST['ftime'];
/*check whether this record exists in the database*/
$check=mysql_query("select * from `userdetails` where email='$email'");
$row=mysql_num_rows($check);
if($row==1)
	echo " ";
else
{
$send=mysql_query("insert into userdetails (fullname,email,gender,foods,quote,education,time) values(
'$fullname',
'$email',
'$gender',
'$foods_string',
'$fquote',
'$education',
'$ftime'
)");	
echo "You have successfully submitted your details. Thank you and welcome.";
	
}
}	

?>
<form action="" method="POST" enctype="text/form-data">
<fieldset >
<legend>Please Fill this Form</legend>
First Name:
<input type="text" name="fname" id="username" placeholder="Enter your First Name" required />
<br/><br/>
Last Name:
<input type="text" name="lname" id="username" placeholder="Enter your Last Name" required />
<br/><br/>
Email:
<input type="email" name="email" id="email" placeholder="Enter your Email" required />
<br/><br/>
Gender:
Male <input type="radio" value="male" name="gender"  />  
Female <input type="radio" value="female" name="gender"  />
<br/><br/>
Please choose your favarite foods:
<br/>
<input type="checkbox" id="" name="foods[]" value="Stake"/> Stake <br/>
<input type="checkbox" id="" name="foods[]" value="Pizza"/> Pizza <br/>
<input type="checkbox" id="" name="foods[]" value="Chicken"/> Chicken <br/>
<input type="checkbox" id="" name="foods[]" value="Rice"/> Rice <br/>

<textarea cols="35" rows="5" name="fquote" required>Enter your favorite quote</textarea>
<br/><br/>
Select a level of your education: 
<select name="education" id="rad">
<option value="PhD">PhD</option>
<option value="Masters">Masters</option>
<option value="Bachelor Degree">Bachelor Degree</option>
<option value="Advanced Diploma">Advanced Diploma</option>
<option value="Ordinary Diploma">Ordinary Diploma</option>
<option value="Certificate">Certificate</option>
</select>
<br/><br/>
Select your favorite time of a day
<select name="ftime" id="rad">
<option value="Morning">Morning</option>
<option value="Midday">Midday</option>
<option value="Night">Night</option>
</select>
<br/><br/>
<input type="submit" value="submit"> &emsp;
<input type="reset" value="Reset">
<hr/> 
</fieldset>
</form>
<a href="search.php">View Your details</a>
</div>
</body>
</html>