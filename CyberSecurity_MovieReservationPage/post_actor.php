<?php
    echo "<pre>";
    print_r($_POST); // 무엇이 들어왔는지 출력
    echo "</pre>";
    
    // 지금 $_POST가 비어있다면, 아래 exit를 주석 해제해서 확인하세요
    // exit; 

    include './dbconn.php';
    // ... 나머지 코드
?>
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
    echo $query;
    mysqli_query($connect, $query);

    echo"
    <script>
    location.href='./main.php';
    </script>
    ";

 ?>
