<?php
	require("db/db.php");
	session_start();


// Single Delete code

	if(isset($_REQUEST['del']))
	{	
		$id=$_REQUEST['del'];
		$del="delete from reg where rid='$id'";
		$con->query($del);
		header("location:home.php");
	}


//edit multiple delete code

	if(isset($_REQUEST['sts']))
	{
		$id=$_REQUEST['sts'];
		$sel="select status from reg where rid='$id'";
		$qq=$con->query($sel);
		$fr=$qq->fetch_object();
		$stt=$fr->status;

		if($stt=="Active")
		{
			$upd="update reg set status='Block' where rid='$id'";
			$con->query($upd);
		}
		else
		{
			$upd="update reg set status='Active' where rid='$id'";
			$con->query($upd);
		}
		header("location:home.php");
	}







//multiple delete code

	if(isset($_REQUEST['mul']))
	{
		$ch=$_REQUEST['hh'];
		foreach($ch as $cv)
		{
			$del="delete from reg where rid='$cv'";
			$con->query($del);
		}
	}

?>
<!DOCTYPE html>
<html>
<head>
	<title>Homepage</title>
</head>
<body>
<h1 align="center">Welcome Homepage</h1>
	<h3 align="center"><?php 
	if(isset($_SESSION['user']))
	{
		echo "Welcome ".$_SESSION['user']; 
	}
	else
	{
		header("location:login.php");
	}
	 ?></h3>
	 <h3 align="right"><a href="logout.php">Logout</a></h3>
<form method="post">

	 <table border="1" align="center">
	 <tr>
	 	<td colspan="9"><input style="width:450px;" type="text" name="srch"></td>
	 	<td><input type="submit" name="serch_sub" value="Search"></td>
	 </tr>
	 	<tr>
	 		<td>#</td>
	 		<td>no.</td>
	 		<td>name</td>
	 		<td>password</td>
	 		<td>Gender</td>
	 		<td>Hobby</td>
	 		<td>Country</td>
	 		<td colspan="2" align="center">Action</td>
	 		<td>Status</td>
	 	</tr>
	 	<?php

	 		if(isset($_REQUEST['serch_sub']))
	 		{
	 			$sr=$_REQUEST['srch'];
	 			$sel="select * from reg join country on reg.countryid=country.cid where uname like '%$sr%' or pass like '%$sr%' or gender like '%$sr%' or hobby like '%$sr%' or cname like '%$sr%'";
	 			$qq=$con->query($sel);
	 			while($ff=$qq->fetch_object())
	 		{
	 	?>
	 	<tr>
	 		<td><input type="checkbox" name="hh[]" value="<?php echo $ff->rid; ?>"></td>
	 		<td><?php echo $ff->rid; ?></td>
	 		<td><?php echo $ff->uname; ?></td>
	 		<td><?php echo $ff->pass; ?></td>
	 		<td><?php echo $ff->gender; ?></td>
	 		<td><?php echo $ff->hobby; ?></td>
	 		<td><?php echo $ff->cname; ?></td>
	 		<td><a href="home.php?del=<?php echo $ff->rid; ?>">Delete</a></td>
	 		<td><a href="update.php?edt=<?php echo $ff->rid; ?>">Edit</a></td>
	 		<td><a href="home.php?sts=<?php echo $ff->rid; ?>"><?php echo $ff->status; ?></a></td>
	 	</tr>
	 	<?php
	 		}

	 		}
	 		else
	 		{

	 		//$sel="select * from reg join country on reg.countryid=country.cid where rid='".$_SESSION['userid']."'";
	 		$sel="select * from reg join country on reg.countryid=country.cid";
	 		$qq=$con->query($sel);
	 		while($ff=$qq->fetch_object())
	 		{
	 	?>
	 	<tr>
	 		<td><input type="checkbox" name="hh[]" value="<?php echo $ff->rid; ?>"></td>
	 		<td><?php echo $ff->rid; ?></td>
	 		<td><?php echo $ff->uname; ?></td>
	 		<td><?php echo $ff->pass; ?></td>
	 		<td><?php echo $ff->gender; ?></td>
	 		<td><?php echo $ff->hobby; ?></td>
	 		<td><?php echo $ff->cname; ?></td>
	 		<td><a href="home.php?del=<?php echo $ff->rid; ?>">Delete</a></td>
	 		<td><a href="update.php?edt=<?php echo $ff->rid; ?>">Edit</a></td>
	 		<td><a href="home.php?sts=<?php echo $ff->rid; ?>"><?php echo $ff->status; ?></a></td>
	 	</tr>
	 	<?php
	 		}

	 	}
	 	?>
	 	<tr>
	 		<td align="center" colspan="10"><input type="submit" name="mul" value="Delete"></td>
	 	</tr>
	 </table>
	 </form>
</body>
</html>