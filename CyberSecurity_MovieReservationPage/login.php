<?
// error_reporting(E_ALL); 
// ini_set("display_errors", 1);
  session_start();
  include './dbconn.php';

  $member_id = $_POST['member_id'];
  $pwd = $_POST['pwd'];

  $query="SELECT * from members where member_id = '$member_id' AND pwd = '$pwd'";
  //echo $query;
  $result = mysqli_query($connect, $query);

  $num = mysqli_num_rows($result);

  if (!$num) {
?>
  <script>
    alert('There is no such ID.\nPlease sign up first..');
    location.href='./post.php';
  </script>
<?
  } else {
    $row = mysqli_fetch_assoc($result);
    $_SESSION['member_id'] = $row['member_id'];
    $_SESSION['name'] = $row['name'];
?>
  <script>
    alert('Welcome, <?php echo $_SESSION['name']; ?>!');
    location.href='./main.php'; // 로그인 후 메인 페이지로 이동
  </script>
<?
  }
  mysqli_close($connect);
?>