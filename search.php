<?php
$conn = mysqli_connect("localhost","root","","library");

if(!$conn){
   die("connection failed");
}
?>

<h2>Search Book</h2>

<form method="post">
  Enter Book Title:
  <input type="text" name="title" required>
  <input type="submit" name="search" value="search">
</form>

<?php
if(isset($_POST['search'])){
  $title=$_POST['title'];
  $sql="SELECT * FROM books WHERE title LIKE '%$title%'";
  $result=mysqli_query($conn,$sql);
  echo "<h2>book search results</h2>";
if(mysqli_num_rows($result)>0){
  echo"<table border='1' cellpadding='10'>";
echo "<tr>
<th>Accession No</th>
<th>Title</th>
<th>Authors</th>
<th>Edition</th>
<th>Publisher</th>
</tr>";

while($row=mysqli_fetch_assoc($result)){

echo "<tr>";
echo "<td>">$row['accession']."</td>";
echo "<td>">$row['title']."</td>";
echo "<td>">$row['authors']."</td>";
echo "<td>">$row['edition']."</td>";
echo "<td>">$row['publisher']."</td>";
echo "</tr>";
}
echo "</table>";
}else{
     echo "no books found!";
}
}
mysqli_close($conn);
?>
</body>
</html>



