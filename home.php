<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=div, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playwrite+CU+Guides&family=Tajawal:wght@200;300;400;500;700;800;900&display=swap" rel="stylesheet">
    <title>Document</title>
    <style> 
    
    
    body{
         font-family: "Tajawal", sans-serif;
        background-color: whitesmoke;

        }   
#mother{

width: 100%;
font-size: 20px;


}

main{
 float: left;
 bottom: 1px solid gray;
 padding: 5px;
}
input{
padding: 4px;
border: 2px solid black;
text-align: center;
font-size: 17px;
font-family: "Tajawal", sans-serif;

}
aside{
    text-align: center;
    width: 300px;
    float: right;
    border: 1px solid black;
    padding: 10px;
    font-size: 20px;
    background-color: silver;
    color: white;

}
#tbl{
width: 890px;
font-size: 20px;
text-align:center;

}

#tbl:hover{
background-color: aquamarine;



}

#tbl th{
    background-color:silver;
    font-size: 20px;
    padding: 10px;
    text-align:center;
}

aside button {

width: 190px;
padding: 8px;
margin-top: 7px;
font-size: 17px;
font-family: "Tajawal", sans-serif;
font-weight: bold;


}

</style>
</head>
<body dir="rtl">

  
 <?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'students';
$con = mysqli_connect($host, $user, $pass, $db);

if (!$con) {
    die("فشل الاتصال بقاعدة البيانات: " . mysqli_connect_error());
}

$id = isset($_POST['id']) ? trim($_POST['id']) : '';
$name = isset($_POST['name']) ? trim($_POST['name']) : '';
$address = isset($_POST['address']) ? trim($_POST['address']) : '';

if (isset($_POST['add'])) {
    if ($name !== '' && $address !== '') {
        if ($id !== '') {
            $sqls = "INSERT INTO student (id, name, address) VALUES ('$id', '$name', '$address')";
        } else {
            $sqls = "INSERT INTO student (name, address) VALUES ('$name', '$address')";
        }
        mysqli_query($con, $sqls);
        header("Location: home.php");
        exit;
    }
}

if (isset($_POST['del'])) {
    if ($id !== '') {
        $sqls = "DELETE FROM student WHERE id = '$id'";
        mysqli_query($con, $sqls);
        header("Location: home.php");
        exit;
    } elseif ($name !== '') {
        $sqls = "DELETE FROM student WHERE name = '$name'";
        mysqli_query($con, $sqls);
        header("Location: home.php");
        exit;
    }
}

$res = mysqli_query($con, "SELECT * FROM student");
?>

    <div id="mother">
        <form method="post">
            <aside>
                <div id="div">
                    <img src="https://static.vecteezy.com/system/resources/previews/024/555/721/original/cartoon-cute-student-icon-free-png.png" alt="loge" width="100px">
                    <h3>لوحة المدير</h3>
                    <label>رقم الطالب</label> <br>
                    <input type="text" name="id" id ="id"> <br>
                    <label>اسم الطالب</label><br>
                    <input type="text" name="name" id="name"><br>

                    <label >عنوان الطالب</label> <br>
                    <input type="text" name="address" id="address"><br><br>
                    <button name="add">اضافة طالب</button>
                     <button name="del">حذف الطالب</button>

                </div>
            </aside>
            <main>
                <table id="tbl">
                <tr>
                    <th>الرقم التسلسلي</th>
                    <th>اسم الطالب </th>
                    <th>عنوان الطالب</th>


                </tr>
                <?php
                while ($row = mysqli_fetch_assoc($res)) {
                 echo "<tr>";
                 echo "<td>" . $row['id'] . "</td>";
                 echo "<td>" . $row['name'] . "</td>";
                 echo "<td>" . $row['address'] . "</td>";
                 echo "</tr>";
                 }
                ?>


                </table>
            </main>
        </form>
    </div>
</body>
</html>