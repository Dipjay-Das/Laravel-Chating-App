<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>chats</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #111;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            width: 99%;
            height: 99vh;
            display: flex;
            background: #202C33;
            border-radius: 10px;
            overflow: hidden;
        }

        /* LEFT PANEL */
        .left-panel {
            width: 30%;
            background: #111B21;
            border-right: 1px solid #333;
            display: flex;
            flex-direction: column;
        }

        .top-bar {
            padding: 15px;
            color: #fff;
            font-size: 20px;
        }

        /* Search Bar */
        .search-box {
            padding: 10px;
        }

        .search-box input {
            width: 100%;
            padding: 10px;
            background: #202C33;
            border: none;
            border-radius: 8px;
            color: #fff;
        }

        /* Chat list */
        .chat-list {
            overflow-y: auto;
        }

        .chat-item {
            display: flex;
            align-items: center;
            padding: 12px;
            border-bottom: 1px solid #222;
            cursor: pointer;
        }

        .avatar {
            width: 45px;
            height: 45px;
            background: #3a3a3a;
            border-radius: 50%;
            margin-right: 10px;
        }

        .avatar img {
            width: 100%;
            height: 100%;
            border-radius: 50%;
        }

        .chat-info {
            flex-grow: 1;
            color: #ddd;
        }

        .chat-msg {
            font-size: 13px;
            color: #aaa;
        }
      .chat-msg a{
            color: white;
            text-decoration: none;
        }
        .chat-time {
            font-size: 11px;
            color: #777;
        }

        /* RIGHT PANEL */
        .right-panel {
            width: 70%;
            display: flex;
            flex-direction: column;
        }

        .right-header {
            height: 60px;
            background: #202C33;
            border-bottom: 1px solid #333;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px;
        }

        .user-info {
            display: flex;
            align-items: center;
            color: #fff;
        }

        .avatar.small {
            width: 40px;
            height: 40px;
        }

        .user-name {
            margin-left: 10px;
            font-size: 18px;
        }

        .right-icons span {
            color: #ccc;
            margin-left: 15px;
            cursor: pointer;
        }

        /* Chat Area */
        .chat-area {
            flex-grow: 1;
            background: url("/image-2.jpg");
            background-size: cover;
            padding: 20px;
            overflow-y: auto;        }

        /* Message Bubbles */
        .msg {
            padding: 10px 14px;
            border-radius: 8px;
            margin-bottom: 12px;
            font-size: 14px;
            width: fit-content;
        }

        .sent {
            background: #005C4B;
            color: white;
            margin-left: auto;
        }

        .received {
            background: #202C33;
            color: #fff;
        }

        /* BOTTOM MESSAGE BOX */
        .msg-box {
            padding: 15px;
            background: #202C33;
            border-top: 1px solid #333;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .msg-box input {
            flex-grow: 1;
            padding: 12px;
            border-radius: 8px;
            background: #111B21;
            border: none;
            color: #fff;
            font-size: 14px;
            outline: none;
        }

        .send-btn {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            border: none;
            background: #00A884;
            color: white;
            font-size: 20px;
            cursor: pointer;
        }

        .send-btn:hover {
            background: #008f6e;
        }
    </style>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script>
$(document).ready(function(){
  $("#myInput").on("keyup", function() {
    var value = $(this).val().toLowerCase();
    $("#myTable .chat-list").filter(function() {
      $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
    });
  });
});
</script>
</head>

<body>

    <div class="container">

        <!-- LEFT PANEL -->
        <div class="left-panel">

            <div class="top-bar">
                <h3>Chats</h3>
            </div>

            <div class="search-box">
                <input type="text" id='myInput' placeholder="Search or start a new chat">
            </div>
<div class="" id="myTable">
    
              @foreach($abc as $valu)
            <div class="chat-list">              
                <div class="chat-item">
                    <div class="avatar">
                        <img src="{{url('/user_img')}}/{{$valu->uimg}}" alt="">
                    </div>
                    <div class="chat-info">
                        <div class="chat-msg">
                            <a href="{{url('/chatdetails')}}/{{$valu->id}}">
                                <p>{{$valu->name}}</p>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
</div>
    

        </div>

        <!-- RIGHT PANEL -->
        <div class="right-panel">

            <div class="right-header">
                <div class="user-info">
                    <div class="avatar small">
                        <img src="{{url('/user_img')}}/{{$value->uimg}}" alt="">
                    </div>
                    <div class="user-name">
                            <p>{{$value->name}}</p>
                    </div>
                </div>

            </div>
            <div class="chat-area">
                @foreach ($obj3 as $obj3)    
                <div class="msg @if (Auth::user()->id==$obj3->snd_id) sent @else received @endif ">{{$obj3->msg}}</div>
                @endforeach
               
            </div>

            <!-- UPDATED MESSAGE BOX WITH SEND BUTTON -->
            <form action="{{route("msginsert")}}" method="post">
                @csrf
                <div class="msg-box">
                    <input type="hidden" name="sndid" value="{{Auth::user()->id}}">
                    <input type="hidden" name="rcvid" value="{{$rcvid}}">
                    <input type="text" placeholder="Type a message" name="message" id="messageInput">
                    <button class="send-btn">➤</button>
                </div>
            </form>

        </div>

    </div>

</body>

</html>
