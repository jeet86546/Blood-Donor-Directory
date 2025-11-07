<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>ChatList</title>
    <style>
    .user-item {
        padding: 10px;
        font-size: 1.2rem;
    }
    .card-header {
        font-weight: bold;
        font-size: 1.25rem;
    }

    .chatlist::-webkit-scrollbar {
        width: 10px;
        background-color: #f1f1f1;
    }

    .chatlist::-webkit-scrollbar-thumb {
        border-radius: 30px;
        background-color: rgb(220 53 69);
        box-shadow: inset 2px 2px 2px rgba(255, 255, 255, 0.25),
            inset -2px -2px 2px rgba(0, 0, 0, 0.25);
    }

    .user-item {
        text-decoration: none;
        color: black;
        text-transform: capitalize;
    }

    .user-item:hover {
        background-color: #c82333;
        color: #fff;
        cursor: pointer;
    }

    .chatlist {
        max-height: 400px;
        overflow-y: scroll;
    }

    .row {
        padding: 10px;
    }

    .col-md-7 {
        padding: 10px;
    }
    </style>
</head>

<body>

    <?php   
    ob_start();
    include ('include/header.php');
    include './include/_db.php';
    if(!isset($_SESSION['userid'])){
        {
            header("Location: index.php");
            ob_end_flush();
        }
    }
    if(isset($_GET['toUser'])){
        $_SESSION['toUserId'] = $_GET['toUser'];
        header("Location: chatbox.php?id=".$_GET['toUser']);
        ob_end_flush();
    }

    
    
  ?>
    <div class="container">
        <div class="row justify-content-center mt-4 mb-4">
            <div class="col-md-7">
                <div class="card">
                    <div class="card-header bg-danger text-white">My Chats</div>
                    <ul class="list-group list-group-flush chatlist">
                        <?php 
                    if(isset($_SESSION['userid']) && !empty($_SESSION['userid'])) {
                        $id = $_SESSION['userid'];
                    
                        $sql_chat= " SELECT users.U_name,users.U_id, chat.FromUser FROM users INNER JOIN chat ON users.U_id=chat.FromUser  WHERE chat.ToUser ='".$_SESSION["userid"]."';";
                        $result_chat = mysqli_query($conn, $sql_chat);
                        if ($result_chat->num_rows > 0) {
                        while ($row_chat = mysqli_fetch_array($result_chat)) {
                            echo '<a class="list-group-item user-item"  href="?toUser='.$row_chat['U_id'].'">'.$row_chat['U_name'].'</a>';
                            }
                        }
                    }
                    ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</body>

</html>