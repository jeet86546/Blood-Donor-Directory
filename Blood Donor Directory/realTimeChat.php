<?php
session_start();
include './include/_db.php';
$fromUser = $_POST['fromUser'];
$toUser = $_POST['toUser'];
// $message = $_POST['message'];    


$sql_chat = "SELECT * FROM `chat` WHERE (`FromUser` = '".$fromUser."' AND `ToUser` = '".$toUser."') OR (`FromUser` = '".$toUser."' AND `ToUser` = '".$fromUser."') ORDER BY `message_id` DESC";

                            $result_chat = mysqli_query($conn, $sql_chat);
                            if ($result_chat->num_rows > 0) {
                            while ($row_chat = mysqli_fetch_array($result_chat)) {

                                if($row_chat['FromUser'] ==$_SESSION["userid"]){
                                    echo '<li class="message-sent">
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
?>