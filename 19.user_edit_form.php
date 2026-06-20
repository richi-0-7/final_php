<html>
    <head><title>修改使用者</title></head>
    <body>
    <?php
    error_reporting(0);
    session_start();
    if (!$_SESSION["id"]) {
        echo "請登入帳號";
        echo "<meta http-equiv=REFRESH content='3, url=2.login.html'>";
    }
    else{
        #連結資料庫   
        $conn=mysqli_connect("120.105.96.90", "immust", "immustimmust", "immust");
        #查詢mysqli_query(連結線，查詢get方法傳來的id)
        $result=mysqli_query($conn, "select * from user where id='{$_GET['id']}'");
        #抓取資料   
        $row=mysqli_fetch_array($result);
        
        /*
            表單交到20 ，用post方式傳送。
            hidden屬性將id帶到下一頁。
            顯示帳號、和密碼輸入框。
            按下修改按鈕傳送資料
        */ 
        
        echo "
        <form method=post action=20.user_edit.php>
            <input type=hidden name=id value={$row['id']}>
            帳號：{$row['id']}<br> 
            密碼：<input type=text name=pwd value={$row['pwd']}><p></p>
            <input type=submit value=修改>
        </form>
        ";
    }
    ?>
    </body>
</html>