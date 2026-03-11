<?php
// cara mengambil semua data dalam table
// select * from table_name

// cara mengisi table
// insert into table_name values(
// 1, 'Olahraga','Mr Galih','Rabu'
// )

$x = mysqli_connect(
    "localhost",
    "root", 
    "", #password
    "XII_PPLG2", #nama DB
);

echo var_dump($x)  

?>

<html>
    <head>
        <title>PHP MYSQL 1</title>
    </head>
    <body>
        
    </body>
</html>