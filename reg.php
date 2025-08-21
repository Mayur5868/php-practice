<?php
	require("db/db.php");

	if(isset($_REQUEST['data_sub']))
	{
		$u=$_REQUEST['unm'];
		$p=$_REQUEST['pass'];
		@$g=$_REQUEST['gen'];
		@$ch=$_REQUEST['ch'];
		@$im=implode(",",$ch);
		$co=$_REQUEST['cou'];

$data=array("Plzz fill username"=>$u,"Plzz Fill Password"=>$p,
	"Plzz Select Gender"=>$g,"Plzz select Hobby"=>$im,
	"Plzz select Country"=>$co);

	$i=0;
	
	foreach($data as $dk=>$dv)
	{
		if(empty($dv))
		{
			$i++;
			echo $dk;
			echo "<br>";
		}
	}

	if($i==0)
	{

		$ins="insert into reg(uname,pass,gender,hobby,countryid)
		 values('$u','$p','$g','$im','$co')";

		$qq=$con->query($ins);

		if($qq==true)
		{
			$msg="Succefully Inserted..!!";
		}
		else
		{
			$msg="Something Is Wrong..!!";
		}
	}


	}

?>
<!DOCTYPE html>
<html>
<head>
	<title>Register Form</title>
</head>
<body>
<h1 align="center">Register Form</h1>
<h3 align="right"><a href="login.php">Login Here</a></h3>
<h3 align="center"><?php
if(isset($msg))
{
	echo $msg;
}
?></h3>
<form method="post">
	<table border="1" align="center">
		<tr>
			<td>Username :</td>
			<td><input type="text" name="unm"></td>
		</tr>
		<tr>
			<td>Password :</td>
			<td><input type="password" name="pass"></td>
		</tr>
		<tr>
			<td>Gender :</td>
			<td><input type="radio" name="gen" value="Male">Male
			<input type="radio" name="gen" value="Female">Female</td>
		</tr>
		<tr>
			<td>Hobby :</td>
			<td><input type="checkbox" name="ch[]" value="Cricket">Cricket
			<input type="checkbox" name="ch[]" value="Chess">Chess</td>
		</tr>
		<tr>
			<td>Country :</td>
			<td><select name="cou">
				<?php
					$sel="select * from country";
					$qq=$con->query($sel);
					while($ff=$qq->fetch_object())
					{

				?>
				<option value="<?php echo $ff->cid; ?>"><?php echo $ff->cname; ?></option>
				<?php
					}
				?>
			</select></td>
		</tr>
		<tr>
			<td colspan="2" align="center"><input type="submit" name="data_sub" value="Send"></td>
		</tr>
	</table>
</form>
</body>
</html>