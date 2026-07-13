<?php
include "Food.php";
include "foods.php";
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>🍽 ระบบเมนูอาหาร</title>

<link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Prompt',sans-serif;
}

body{
    background:#f5f5f5;
}

/* Banner */

.banner{
    background:linear-gradient(135deg,#ff6b35,#ff9800);
    color:#fff;
    text-align:center;
    padding:50px 20px;
}

.banner h1{
    font-size:42px;
}

.banner p{
    margin-top:10px;
    font-size:18px;
}

/* Count */

.count{
    width:90%;
    margin:30px auto;
    background:#fff;
    padding:18px;
    border-radius:15px;
    text-align:center;
    font-size:22px;
    color:#ff5722;
    font-weight:bold;
    box-shadow:0 5px 15px rgba(0,0,0,.15);
}

/* Grid */

.container{
    width:90%;
    margin:auto;
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(350px,1fr));
    gap:25px;
}

/* Card */

.card{
    background:#fff;
    border-radius:18px;
    overflow:hidden;
    box-shadow:0 8px 20px rgba(0,0,0,.15);
    transition:.3s;
}

.card:hover{
    transform:translateY(-8px);
}

.header{
    background:linear-gradient(90deg,#ff5722,#ff9800);
    color:#fff;
    text-align:center;
    padding:18px;
}

.header h2{
    font-size:26px;
}

.header span{
    display:inline-block;
    margin-top:10px;
    background:#fff;
    color:#ff5722;
    padding:6px 15px;
    border-radius:20px;
}

table{
    width:100%;
    border-collapse:collapse;
}

td{
    padding:12px;
    border-bottom:1px solid #eee;
}

td:last-child{
    text-align:right;
    color:#2e7d32;
    font-weight:bold;
}

.footer{
    background:#fafafa;
    padding:12px;
    text-align:center;
    color:#666;
}

/* Recommended */

.recommend{
    width:90%;
    margin:50px auto;
    background:#fff;
    border-radius:20px;
    padding:30px;
    box-shadow:0 10px 20px rgba(0,0,0,.15);
}

.recommend h2{
    text-align:center;
    color:#ff5722;
    margin-bottom:20px;
}

.menu-list{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:10px;
}

.item{
    background:#fff8f2;
    padding:12px;
    border-radius:10px;
    border-left:5px solid #ff9800;
}

.item:hover{
    background:#ffe0b2;
}

@media(max-width:768px){

.banner h1{
    font-size:32px;
}

.container{
    width:95%;
    grid-template-columns:1fr;
}

.menu-list{
    grid-template-columns:1fr;
}

}

</style>

</head>

<body>

<div class="banner">
    <h1>🍽 ระบบเมนูอาหาร</h1>
    <p>สูตรอาหาร 6 เมนู พร้อมเมนูแนะนำ 100 เมนู</p>
</div>

<div class="count">
    📋 สูตรอาหารทั้งหมด <?php echo count($foods); ?> เมนู
</div>

<div class="container">

<?php
foreach($foods as $food){
    $food->displayFood();
}
?>

</div>

<div class="recommend">

<h2>🍜 เมนูแนะนำ 100 เมนู</h2>

<div class="menu-list">

<?php

foreach($recommend as $i=>$menu){

echo "<div class='item'>";

echo ($i+1).". ".$menu;

echo "</div>";

}

?>

</div>

</div>

</body>
</html>