<html>
    <head><title>新增使用者</title></head>
    <body>
<?php        
    error_reporting(0);//關閉錯誤訊息
    session_start();//開session(可使用登入)
    if (!$_SESSION["id"]) {
        echo "請登入帳號";
        echo "<meta http-equiv=REFRESH content='3, url=2.login.html'>";//三秒跳轉
    }
    //製作新增使用者表單
            /*
            表單交到15 ，用post方式。
            帳號欄位回傳id、
            密碼欄位回傳pwd到後端。
            新增按鈕(將值回傳)、清除按鈕。
            */ 
    else{    
        echo "
            <form action=15.user_add.php method=post>
                帳號：<input type=text name=id><br>
                密碼：<input type=text name=pwd><p></p>
                <input type=submit value=新增> <input type=reset value=清除>
            </form>
        ";
    }
?>
    </body>
</html>