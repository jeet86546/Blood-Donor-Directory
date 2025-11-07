<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Chat</title>
    <style>
    .card-header {
        font-weight: bold;
        font-size: 1.25rem;
    }

    .message-sent {
        display: flex;
        justify-content: flex-end;
    }

    .message-received {
        display: flex;
        justify-content: flex-start;
    }

    .message-bubble {
        max-width: 75%;
        padding: 10px;
        margin: 10px;
        border-radius: 20px;
        word-wrap: break-word;
    }

    .message-bubble-sent {
        background-color: #dc3545;
        color: #fff;
    }

    .message-bubble-received {
        background-color: #f8f9fa;
        color: #212529;
    }

    .card-footer form {
        display: flex;
        margin-bottom: 0;
    }

    .card-footer form input[type="text"] {
        flex: 1;
        margin-right: 1rem;
    }

    .card-footer form button[type="submit"] {
        width: 6rem;
    }

    .card-body {

        display: flex;
        flex-direction: column-reverse;
        overflow-y: auto;
        height: 400px;
    }

    .card-body::-webkit-scrollbar {
        width: 10px;
    }

    .card-body::-webkit-scrollbar-thumb {
        border-radius: 30px;
        /* background: -webkit-gradient(linear,left top,left bottom,from(#ff8a00),to(#da1b60)); */
        background-color: rgb(220 53 69);
        box-shadow: inset 2px 2px 2px rgba(255, 255, 255, .25), inset -2px -2px 2px rgba(0, 0, 0, .25);
    }

    .card-body::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }

    ul.list-unstyled {
        display: flex;
        flex-direction: column-reverse;
    }
    </style>
</head>

<body>

    <?php   
    ob_start();
    include ('include/header.php');
    include './include/_db.php';

    if(isset($_SESSION['userid']) && !empty($_SESSION['userid'])) {
    if(isset($_SESSION['toUserId']) && !empty($_SESSION['toUserId'])) {
    $id = $_SESSION['userid'];

    //reciver id 
    $sql = "SELECT * FROM `users` where `U_id` ='". $_SESSION['toUserId']."'";
    $result = mysqli_query($conn, $sql);
	$row = mysqli_fetch_assoc($result); 

    //sender means your id 
    $sql_me = "SELECT * FROM `users` where `U_id` ='". $_SESSION['userid']."'";
    $result_me = mysqli_query($conn, $sql_me);
	$row_me = mysqli_fetch_assoc($result_me);
    
    echo '<input type="text" value='.$_SESSION['userid'].' id="fromUser" hidden/>';
    echo '<input type="text" value='.$_SESSION['toUserId'].' id="toUser" hidden/>';
    
}else{
    header("Location: /donatetheblood/index.php?s");
    ob_end_flush();
}
}else{
    
    header("Location: /donatetheblood/index.php?a");
    ob_end_flush();
}
  ?>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css"
        integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <div class="container">
        <div class="row" style="justify-content: center; margin-top: 30px;">
            <div class="col-md-9">
                <div class="card">
                    <div class="card-header bg-danger text-white">
                        <span>Chatting with <?php if(isset($row['U_email'])){ echo $row['U_email'];} ?></span>
                        <span class="ml-auto text-white-50">(Donor)</span>
                    </div>
                    <div class="card-body" id="card-body">
                        <!-- Sender PHP -->

                        <?php
                        if(isset($_SESSION['userid']) && isset($_SESSION['toUserId'])){
                            $sql_chat = "SELECT * FROM `chat` WHERE (`FromUser` = '".$_SESSION["userid"]."' AND `ToUser` = '".$_SESSION["toUserId"]."') OR (`FromUser` = '".$_SESSION["toUserId"]."' AND `ToUser` = '".$_SESSION["userid"]."') ORDER BY `message_id` DESC";

                            $result_chat = mysqli_query($conn, $sql_chat);
                            if ($result_chat->num_rows > 0) {
                            while ($row_chat = mysqli_fetch_array($result_chat)) {

                                if($row_chat['FromUser'] ==$_SESSION["userid"]){
                                    echo '<li class="message-sent" id="">
                                    <div class="message-bubble message-bubble-sent">
                                    '.$row_chat['message'].'
                                    </div>
                                    </li>';
                                }else{
                                    echo '<ul class="list-unstyled">
                                    <li class="message-received">
                                <div class="message-bubble message-bubble-received">
                                    '.$row_chat['message'].'
                                </div>
                            </li> ';
                                }
                                    
                                    
                                }
                            }
                        }
                        ?>


                    </div>
                    <div class="card-footer">
                        <div class="input-group">
                            <input type="text" id="message" class="form-control" placeholder="Type your message..."
                                required style="margin-right: 10px;" />
                            <button type="submit" id="send" class="btn btn-danger">Send</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

<script type="text/javascript">
$(document).ready(function() {
    $('#send').on("click", function() {
        if ($("#message").val().trim() == '') {
            return;
        }
        $.ajax({
            url: 'insertchatmessage.php',
            method: 'POST',
            data: {
                fromUser: $("#fromUser").val(),
                toUser: $("#toUser").val(),
                message: $("#message").val()

            },
            dataType: "text",
            success: function(data) {
                // $("#card-body").html(data);
                $("#message").val("");

            }
        })
        setInterval(function() {
            $.ajax({
                url: 'realTimeChat.php',
                type: 'POST',
                data: {
                    fromUser: $("#fromUser").val(),
                    toUser: $("#toUser").val(),
                },
                dataType: "text",
                success: function(data) {
                    $("#card-body").html(data);
                }
            });
        }, 700);
    });
});
</script>

</script>

</html>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>