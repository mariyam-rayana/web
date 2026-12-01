<?php
$conn = mysqli_connect("localhost","root","","library");

if(!$conn){
   die("connection failed");
}
if(isset($_POST['submit'])){

 $acc=$_POST['acc'];
 $title=$_POST['title'];
 $authors=$_POST['authors'];
 $edition=$_POST['edition'];
 $publisher=$_POST['publisher'];

$sql="INSERT INTO books VALUES
('$acc','$title','$authors','$edition','$publisher')";

if(mysqli_query($conn,$sql)){
  echo "book inserted successfully!";
}else{
  echo "error inserting book";
}
}
?>

<h2> book information </h2>
<form method="post">
   Accession Number:
   <input type="text" name="acc" required><br><br>

   Title:
   <input type="text" name="title" required><br><br>

   Authors:
   <input type="text" name="authors" required><br><br>

   Edition:
   <input type="text" name="edition" required><br><br>

   Publisher:
   <input type="text" name="publisher" required><br><br>

<input type="submit" name="submit" value="Save Book">
</form>

<br>
<a href="search.php">Search Book</a>
</body>
</html>
 



 