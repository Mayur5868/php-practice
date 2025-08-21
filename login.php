<?php
require("db/db.php");

// print_r($_COOKIE);

$data = array(
	"image/1.jpg" => "123",
	"image/2.jpg" => "234",
	"image/3.jpg" => "345",
	"image/4.jpg" => "456"
);
$aa = array_rand($data, 1);


if (isset($_REQUEST['log_sub'])) {
	$u = $_REQUEST['unm'];
	$p = $_REQUEST['pass'];

	$mg = $_REQUEST['imgc'];
	$ct = $_REQUEST['ctch'];


	$data = array("Enter your Username..!!" => $u, "Enter Your Password..!!" => $p);
		$i = 0;
		foreach ($data as $dk => $dv) {
			if (empty($dv)) {
				$i++;
				echo $dk;
				echo "<br>";
			}
		}
	if ($ss = array_search($ct, $data)) {
		
		if ($ss == $mg) {
			
			$data = array("Enter your Username..!!" => $u, "Enter Your Password..!!" => $p);

		}
		if ($i == 0) {

			$sel = "select * from reg where uname='$u' and pass='$p'";
			$qq = $con->query($sel);
			$nm = $qq->num_rows;
			if ($nm > 0) {
				$ff = $qq->fetch_object();
				$nmm = $ff->status;
				if ($nmm == "Active") {

					$ch = $_REQUEST['ch'];
					if (isset($ch)) {
						setcookie("user", $u, time() + 3600);
						setcookie("pass", $p, time() + 3600);
					}

					session_start();
					$_SESSION['user'] = $ff->uname;
					$_SESSION['userid'] = $ff->rid;



					header("location:home.php");
				} else {
					$msg = "You are Blocked..!!";
				}
			} else {
				$msg = "Wrong username and Password..!!";
			}
		}
	} else {
		$msg = "wrong captcha..!!";
	}
}

?>
<!DOCTYPE html>
<html>

<head>
	<title>Register Form</title>
</head>

<body>
	<h1 align="center">Login Form</h1>
	<h3 align="right"><a href="reg.php">Register Here</a></h3>
	<h3 align="center">
		<?php
		if (isset($msg)) {
			echo $msg;
		}
		?>
	</h3>
	<form method="post">
		<table border="1" align="center">
			<tr>
				<td>Username :</td>
				<td><input type="text" name="unm" value="<?php
															if (isset($_COOKIE['user'])) {
																echo $_COOKIE['user'];
															}
															?>"></td>
			</tr>
			<tr>
				<td>Password :</td>
				<td><input type="password" name="pass" value="<?php
																if (isset($_COOKIE['pass'])) {
																	echo $_COOKIE['pass'];
																}
																?>"></td>
			</tr>
			<tr>
				<td>Captcha code :</td>
				<td>

					<img src="<?php print_r($aa); ?>" height="50px" width="100px">
					<input type="hidden" name="imgc" value="<?php print_r($aa); ?>">
				</td>
			</tr>

			<tr>
				<td colspan="2" align="center"><input type="text" name="ctch" placeholder="Captcha code here.."></td>
			</tr>
			<tr>
				<td colspan="2" align="center"><input type="checkbox" name="ch" value="1">Remember me..!!</td>
			</tr>
			<tr>
				<td colspan="2" align="center"><input type="submit" name="log_sub" value="Send"></td>
			</tr>
		</table>
	</form>
</body>

</html>