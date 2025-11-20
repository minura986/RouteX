
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JB Chatbot</title>
    <link rel="stylesheet" href="https://kit.fontawesome.com/a076d05399.js">
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <style>
        /* General Body Styling */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(to right, #ff7e5f, #feb47b);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .wrapper {
            width: 100%;
            max-width: 1200px;
            height: 90vh;
            background: white;
            border-radius: 15px;
            box-shadow: 0px 10px 30px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            animation: fadeIn 1s ease-in-out;
        }

        .title {
            background: linear-gradient(135deg, #6a11cb, #2575fc);
            color: #fff;
            padding: 20px;
            text-align: center;
            font-size: 28px;
            font-weight: bold;
            letter-spacing: 2px;
            animation: titleAnimation 2s ease-in-out;
        }

        .form {
            padding: 20px;
            height: 100%;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            background: linear-gradient(to bottom, #ffffff, #f1f1f1);
        }

        .inbox {
            display: flex;
            align-items: flex-end;
            margin: 10px 0;
            animation: slideIn 0.5s ease-in-out;
        }

        .user-inbox .msg-header, .bot-inbox .msg-header {
            padding: 10px 20px;
            border-radius: 20px;
            max-width: 60%;
            word-wrap: break-word;
            font-size: 16px;
            animation: fadeIn 0.7s ease;
        }

        .user-inbox .msg-header {
            background: linear-gradient(135deg, #ff512f, #dd2476);
            color: #fff;
            margin-left: auto;
        }

        .bot-inbox .msg-header {
            background: linear-gradient(135deg, #36d1dc, #5b86e5);
            color: #fff;
        }

        .bot-inbox .icon {
            margin-right: 10px;
            color: #36d1dc;
            font-size: 24px;
            animation: bounce 2s infinite;
        }

        .typing-field {
            display: flex;
            align-items: center;
            padding: 20px;
            background: linear-gradient(to right, #ff9966, #ff5e62);
            border-top: 1px solid #ccc;
            animation: fadeInUp 0.7s ease-in-out;
        }

        .input-data {
            display: flex;
            width: 100%;
            position: relative;
        }

        .input-data input {
            width: 100%;
            padding: 15px;
            border: 2px solid #ff5e62;
            border-radius: 30px;
            outline: none;
            font-size: 16px;
            background: #fff;
            color: #333;
            transition: 0.3s;
        }

        .input-data input:focus {
            border-color: #ff7e5f;
            box-shadow: 0 0 8px rgba(255, 94, 98, 0.8);
        }

        .input-data button {
            padding: 15px;
            border: none;
            background: linear-gradient(135deg, #00c6ff, #0072ff);
            color: white;
            border-radius: 50%;
            margin-left: 10px;
            cursor: pointer;
            font-size: 16px;
            transition: 0.3s;
            animation: buttonBounce 1s infinite alternate;
        }

        .input-data button:hover {
            background: linear-gradient(135deg, #0072ff, #00c6ff);
            transform: scale(1.1);
        }

        /* Scrollbar customization */
        .form::-webkit-scrollbar {
            width: 8px;
        }

        .form::-webkit-scrollbar-thumb {
            background: #36d1dc;
            border-radius: 5px;
        }

        /* Animations */
        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        @keyframes slideIn {
            from {
                transform: translateX(100%);
            }
            to {
                transform: translateX(0);
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes titleAnimation {
            0% {
                letter-spacing: 0px;
            }
            100% {
                letter-spacing: 2px;
            }
        }

        @keyframes bounce {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-10px);
            }
        }

        @keyframes buttonBounce {
            0% {
                transform: scale(1);
            }
            100% {
                transform: scale(1.05);
            }
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="title">RouteX Chatbot</div> <!-- Updated the title to JB -->
        <div class="form">
            <div class="bot-inbox inbox">
                <div class="icon">
                    <i class="fas fa-user"></i>
                </div>
                <div class="msg-header">
                    <p>Hello there, I'm RBOT! How can I help you today?</p> <!-- Updated bot message to reflect "JB" -->
                </div>
            </div>
        </div>
        <div class="typing-field">
            <div class="input-data">
                <input id="data" type="text" placeholder="Type something here..." required>
                <button id="send-btn"><i class="fas fa-paper-plane"></i></button>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function(){
            $("#send-btn").on("click", function(){
                $value = $("#data").val();
                $msg = '<div class="user-inbox inbox"><div class="msg-header"><p>'+ $value +'</p></div></div>';
                $(".form").append($msg);
                $("#data").val('');
                
                $.ajax({
                    url: 'message.php',
                    type: 'POST',
                    data: 'text='+$value,
                    success: function(result){
                        $replay = '<div class="bot-inbox inbox"><div class="icon"><i class="fas fa-user"></i></div><div class="msg-header"><p>'+ result +'</p></div></div>';
                        $(".form").append($replay);
                        // when chat goes down the scroll bar automatically comes to the bottom
                        $(".form").scrollTop($(".form")[0].scrollHeight);
                    }
                });
            });
        });
    </script>
    
</body>
</html>