<html>
    <head>
    <link rel="stylesheet" href="artistcss.css">
    </head>
</html>

<?php
  $artist_id=$_POST['artist_id'];
  $artist_name=$_POST['artist_name'];
  $artwork_name=$_POST['artwork_name'];
  $theme=$_POST['theme'];
  $aprxcost=$_POST['aprxcost'];

  $con = mysqli_connect("localhost", "root", "", "test");
  if (!$con) {
      die("Connection failed: " . mysqli_connect_error());
  }
  $create_table="CREATE TABLE IF NOT EXISTS artist(
    artist_id INT AUTO_INCREMENT PRIMARY KEY,
    artist_name VARCHAR(20),
    artwork_name VARCHAR(20),
    theme VARCHAR(20),
    approx_cost INT
    )";

  mysqli_query($con,$create_table);

  $insert="INSERT INTO artist(artist_name,artwork_name,theme,approx_cost) VALUES('$artist_name','$artwork_name','$theme','$aprxcost')";
  mysqli_query($con,$insert);

  $select="SELECT * FROM artist";
  $result=mysqli_query($con,$select);

  echo "<table border='1'>
        <tr>
            <th>artist_id</th>  
            <th>artist_name</th>  
            <th>artwork_name</th>
            <th>theme</th>
            <th>approx_cost</th>
        </tr> ";
while($row=mysqli_fetch_assoc($result))
{
    echo "<tr>";
    echo "<td>".$row['artist_id']."</td>";
    echo "<td>".$row['artist_name']."</td>";
    echo "<td>".$row['artwork_name']."</td>";
    echo "<td>".$row['theme']."</td>";
    echo "<td>".$row['approx_cost']."</td>";
    echo "</tr>";
}
echo "</table>";

mysqli_close($con);

?>
<form action="update.php" method="post">
    <label for="artist_id">Enter Artist ID to Update:</label>
    <input type="text" name="artist_id" id="artist_id" required>
    <input type="submit" name="update" value="update">
</form>

<form action="delete.php" method="post">
    <label for="artist_id">Enter Artist ID to Delete:</label>
    <input type="text" name="artist_id" id="artist_id" required>
    <input type="submit" name="delete" value="delete">
</form>

<button class="btn-primary home-button" onclick="window.location.href='home.php'">Go to Home</button>

