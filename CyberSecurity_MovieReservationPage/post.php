<?php

//    error_reporting(E_ALL);
//    ini_set("display_errors", 1); 

    include './dbconn.php';

    $member_id=$_POST['member_id'];
    $name=$_POST['name'];
    $pwd=$_POST['pwd'];
    $gender=$_POST['gender'];
    $count=$_POST['count'];

    $query="INSERT into members (member_id, name, pwd, gender, film_count) 
            VALUES ($member_id, '$name', '$pwd', '$gender', $count)";
    //echo $query;
    mysqli_query($connect, $query);

    echo"
    <script>
    alert('회원가입이 완료되었습니다.');
    location.href='./main.php';
    </script>
    ";

?>
