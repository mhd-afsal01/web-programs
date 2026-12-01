
<html>
<head>
<title>Book Information</title>

<style>
body {
    font-family: Arial;
    background-color: #f5f5f5;
    padding: 30px;
}

h2 {
    text-align: center;
    color: #333;
}

form {
    background: white;
    padding: 20px;
    width: 350px;
    margin: auto;
    border: 1px solid #ddd;
}

input {
    padding: 8px;
    margin-top: 5px;
}

input[type="text"],
input[type="number"] {
    width: 95%;
}

input[type="submit"] {
    background-color: #333;
    color: white;
    border: none;
    padding: 10px 20px;
    cursor: pointer;
}

table {
    border-collapse: collapse;
    width: 70%;
    margin: 30px auto;
    background: white;
}

th, td {
    border: 1px solid #ccc;
    padding: 10px;
    text-align: center;
}

th {
    background-color: #333;
    color: white;
}
</style>

</head>
<body>

<h2>Book Information</h2>

<form method="post">
Book Number : <input type="number" name="bookno" required><br><br>
Title : <input type="text" name="title" required><br><br>
Edition : <input type="text" name="edition" required><br><br>
Publisher : <input type="text" name="publisher" required><br><br>

<input type="submit" name="submit" value="ADD BOOK">
</form>

<?php
$con = mysqli_connect("localhost", "root", "", "library");

if (isset($_POST['submit']))
{
    $bookno = $_POST['bookno'];
    $title = $_POST['title'];
    $edition = $_POST['edition'];
    $publisher = $_POST['publisher'];

    $sql = "INSERT INTO bookdetails VALUES('$bookno','$title','$edition','$publisher')";
    mysqli_query($con, $sql);

    echo "Book Details Saved Successfully <br><br>";
}

$result = mysqli_query($con, "SELECT * FROM bookdetails");

echo "<table>";
echo "<tr><th>Book No</th><th>Title</th><th>Edition</th><th>Publisher</th></tr>";

while ($row = mysqli_fetch_array($result))
{
    echo "<tr><td>" . $row['bookno'] . "</td>";
    echo "<td>" . $row['title'] . "</td>";
    echo "<td>" . $row['edition'] . "</td>";
    echo "<td>" . $row['publisher'] . "</td></tr>";
}

echo "</table>";
?>

</body>
</html>
