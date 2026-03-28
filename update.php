<html>
<head>
	<title>Edit Customer Details</title>
  <link rel="stylesheet" href="updatecss.css">
</head>
<body>
<?php
if(isset($_POST['update'])) { 

	$artist_id = $_POST['artist_id'];
	
	$conn = mysqli_connect("localhost","root","");
	if (!$conn) {
		die("Connection failed: " . mysqli_connect_error());
	}
	
	$db = mysqli_select_db($conn,"test");

	$qry = "SELECT * FROM artist WHERE artist_id = $artist_id";
	$result = mysqli_query($conn,$qry);

	if(mysqli_num_rows($result)==1) {
		$row = mysqli_fetch_array($result);
?>
<div class="center-container">
    <div class="registration-container">
    <h2>Registration Form</h2>
	<form action="update.php" method="post">
		<input type="hidden" name="artist_id" value="<?php echo $artist_id; ?>">
        <div class="form-group">
            <label for="artist_name">Artist Name:</label>
            <input type="text" name="artist_name" value="<?php echo $row['artist_name']; ?>">
        </div>
		<div class="form-group">
			<label for="artwork_name">Artwork Name:</label>
			<input type="text" name="artwork_name" value="<?php echo $row['artwork_name']; ?>">
		</div>
		<div class="form-group">
			<label for="theme">Theme:</label>
			<input type="text" name="theme" value="<?php echo $row['theme']; ?>">
		</div>
		<div class="form-group">
			<label for="aprxcost">Approximate Cost:</label>
			<input type="text" name="aprxcost" value="<?php echo $row['approx_cost']; ?>">
		</div>
		<input type="submit" name="update_submit" value="update_submit">
	</form>
	</div>
</div>
<?php
	}else{
		echo "No artist found with ID: $artist_id";
	}
	mysqli_close($conn);
}

	if(isset($_POST['update_submit'])) {
		$artist_id = $_POST['artist_id'];
        $artist_name = $_POST['artist_name'];
        $artwork_name = $_POST['artwork_name'];
        $theme = $_POST['theme'];
        $aprxcost = $_POST['aprxcost'];


		$conn = mysqli_connect("localhost","root","");
		$db = mysqli_select_db($conn,"test");
	
		$update = "UPDATE artist SET 
		artist_name='$artist_name',
		artwork_name='$artwork_name',
		theme='$theme',
		approx_cost='$aprxcost' WHERE artist_id=$artist_id";

		$result = mysqli_query($conn,$update);
		if($result) {
			echo '<div class="message-container">';
      echo 'Data updated successfully!';
      echo '</div>';
		}
    else{
      echo '<div class="message-container">';
      echo 'error in updating data!';
      echo '</div>';
    }
		mysqli_close($conn);
	}

?>

<button class="btn-primary home-button" onclick="window.location.href='home.php'">Go to Home</button>
</body>
</html>
