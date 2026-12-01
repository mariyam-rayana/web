<?php
$conn=mysqli_connect("localhost","root","","college");
if(!$conn){
  die("connection failed:" .mysqli_connect_error());
}
$sql="SELECT * FROM students";
$result=mysqli_query($conn,$sql);
echo"<h2>student details</h2>";
echo"<table border='1' cellpadding='10'>";
echo"<tr>
     <th>id</th>
     <th>Name</th>
     <th>department</th>
     <th>mark</th>
     </tr>";
while($row=mysqli_fetch_assoc($result))
{
echo"<tr>";
echo"<td>".$row['id']."</td>";
echo"<td>".$row['name']."</td>";
echo"<td>".$row['department']."</td>";
echo"<td>".$row['mark']."</td>";
echo"</tr>";
}
echo"</table>";
 
mysqli_close($conn);
?>