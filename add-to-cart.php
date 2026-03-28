<html>
    <head>
    <link rel="stylesheet" href="addtocartcss.css">
    </head>
</html>


<?php
session_start();

$con = mysqli_connect("localhost", "root", "", "test");
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $artwork_name = $_POST['artwork_name'];
    $cost = $_POST['cost'];
    
    $username = $_SESSION['username'];
    $pwd= $_SESSION['pwd'];

    $insert = "INSERT INTO art_login (username, pwd) VALUES ('$username','$pwd')";
    mysqli_query($con, $insert);

    
    $select = "SELECT * FROM art_login";
    $result = mysqli_query($con, $select);

    echo "<table border='1'>
            <tr>
                <th>Name</th>
                <th>Password</th>
            </tr>";
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>" . $row['username'] . "</td>";
        echo "<td>" . $row['pwd'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";

echo "<br>";
echo "<br>";


$create_table= "CREATE TABLE IF NOT EXISTS art_orders(
    id INT AUTO_INCREMENT PRIMARY KEY,
    artwork_name VARCHAR(40),
    username VARCHAR(20),
    cost INT
    )";
mysqli_query($con,$create_table);

$insert= "INSERT INTO art_orders(artwork_name,username,cost)VALUES('$artwork_name', '$username', '$cost')";
mysqli_query($con,$insert);

$select="SELECT * FROM art_orders";
$result=mysqli_query($con,$select);

echo "<table border='1'>
        <tr>
            <th>id</th>    
            <th>artwork_name</th>
            <th>username</th>
            <th>cost</th>
        </tr> ";
while($row=mysqli_fetch_assoc($result))
{
    echo "<tr>";
    echo "<td>".$row['id']."</td>";
    echo "<td>".$row['artwork_name']."</td>";
    echo "<td>".$row['username']."</td>";
    echo "<td>".$row['cost']."</td>";
    echo "</tr>";
}
echo "</table>";

mysqli_close($con);

}
else
{
    echo "sorry";
}
?>

<button class="btn-primary home-button" onclick="window.location.href='home.php' ">Go to Home</button>
<button class="btn-primary home-button" onclick="window.location.href='gallery.php'">Go back to Gallery</button>