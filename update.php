<?php
	require("db/db.php");
	
	if(isset($_REQUEST['edt']))
	{
		$id=$_REQUEST['edt'];
		$sel="select * from reg where rid='$id'";
		$qq=$con->query($sel);
		$ed=$qq->fetch_object();

		if(isset($_REQUEST['upd_sub']))
		{
			$u=$_REQUEST['unm'];
			$p=$_REQUEST['pass'];
			$g=$_REQUEST['gen'];
			$ch=$_REQUEST['ch'];
			$im=implode(",",$ch);
			$co=$_REQUEST['cou'];

			$upd="update reg set uname='$u',pass='$p',gender='$g',hobby='$im',countryid='$co' where rid='$id'";
			$con->query($upd);
			header("location:home.php");
		}
	}


?>
<!DOCTYPE html>
<html>
<head>
	<title>Update Form</title>
</head>
<body>
<h1 align="center">Update Form</h1>
<h3 align="center"></h3>
<form method="post">
	<table border="1" align="center">
		<tr>
			<td>Username :</td>
			<td><input type="text" name="unm" value="<?php echo $ed->uname; ?>"></td>
		</tr>
		<tr>
			<td>Password :</td>
			<td><input type="password" name="pass" value="<?php echo $ed->pass; ?>"></td>
		</tr>
		<tr>
			<td>Gender :</td>
			<td><input type="radio" name="gen" <?php 
			if($ed->gender=="Male")
			{
				echo "checked='checked'";
			}
			 ?> value="Male">Male
			<input type="radio" name="gen" <?php 
			if($ed->gender=="Female")
			{
				echo "checked='checked'";
			}
			 ?> value="Female">Female</td>
		</tr>
		<tr>
			<td>Hobby :</td>
			<?php
			$hb=$ed->hobby;
			$ex=explode(",",$hb);
			?>
			<td><input type="checkbox" name="ch[]"
			<?php
				if(in_array("Cricket",$ex))
				{
					echo "checked='checked'";
				}
			?>
			 value="Cricket">Cricket
			<input type="checkbox" name="ch[]"
				<?php
				if(in_array("Chess",$ex))
				{
					echo "checked='checked'";
				}
			?>
			 value="Chess">Chess</td>
		</tr>
		<tr>
			<td>Country :</td>
			<td><select name="cou">
				<?php
					$sel="select * from country";
					$qq=$con->query($sel);
					while($ff=$qq->fetch_object())
					{
						if($ed->countryid==$ff->cid)
						{
				?>
				<option selected value="<?php echo $ff->cid; ?>"><?php echo $ff->cname; ?></option>
				<?php
						}
						else
						{
							?>
							<option value="<?php echo $ff->cid; ?>"><?php echo $ff->cname; ?></option>
							<?php
						}
					}
				?>
			</select></td>
		</tr>
		<tr>
			<td colspan="2" align="center"><input type="submit" name="upd_sub" value="Send"></td>
		</tr>
	</table>
</form>
</body>
</html>