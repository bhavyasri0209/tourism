<?php
include "db.php";

if(isset($_POST['username']) && isset($_POST['password'])){

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";

$result = $conn->query($sql);

if($result->num_rows > 0){

header("Location: site.html");
exit();

}
else{

echo "<script>
alert('Invalid Username or Password');
window.location.href='index.html';
</script>";

}

}

$conn->close();
?>