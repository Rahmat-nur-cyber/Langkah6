<?php
 $dbhost = "localhost";
 $dbuser = "root";
 $dbpass = "";
 $dbname = "db_seminar";
 //Membuat koneksi 
 $conn = mysqli_connect($dbhost,$dbuser,$dbpass,$dbname);
 
 if(mysqli_connect_errno()){
 echo "Koneksi gagal: ".mysqli_connect_error();
 }
 //query mengambil data dari tabel
 $sql = "SELECT * FROM Peserta";
 $result = mysqli_query($conn, $sql);
62
 //menampilkan data
 echo "<table>";
 echo "<tr>";
 echo "<th>Nama Peserta</th>";
 echo "<th>No HP</th>";
 echo "<th>Email</th>";
 echo "</tr>";
 while($row=mysqli_fetch_array($result)){
 echo "<tr>";
 echo "<td>$row[nama]</td>";
 echo "<td>$row[noHP]</td>";
 echo "<td>$row[email]</td>";
 echo "</tr>";
 }
 echo "</table>";
 mysqli_close($conn);
?>