<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Farmers Info Chat Bot</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            background-color: #f4f4f4;
        }
        .chat-container {
            width: 300px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 20px;
        }
        .chat-log {
            max-height: 300px;
            overflow-y: auto;
            margin-bottom: 10px;
        }
        .chat-log div {
            margin-bottom: 10px;
        }
        .bot-message {
            background: #e2e2e2;
            padding: 10px;
            border-radius: 10px;
        }
        .user-message {
            background: #6fbf73;
            padding: 10px;
            border-radius: 10px;
            color: white;
            text-align: right;
        }
        .input-container {
            display: flex;
        }
        .input-container input {
            flex: 1;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .input-container button {
            padding: 10px 20px;
            background: #6fbf73;
            border: none;
            color: white;
            border-radius: 5px;
            margin-left: 10px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="chat-container">
        <div class="chat-log" id="chatLog">
            <!-- FIRST BOT MESSAGE IN ENGLISH -->
            <div class="bot-message" id="botMessage">Hello! Please enter the farmer's name:</div>
        </div>
        <div class="input-container">
            <input type="text" id="userInput" placeholder="Type here...">
            <button onclick="sendMessage()">Send</button>
        </div>

        <!-- Hidden form that finally posts to action.php -->
        <form id="farmersForm" style="display:none;" method="POST" action="action.php" enctype="multipart/form-data">
            <input type="file" id="photoUpload" name="photo" accept="image/*">
            <input type="hidden" name="name" id="hiddenName">
            <input type="hidden" name="packetsPurchased" id="hiddenPacketsPurchased">
            <input type="hidden" name="village" id="hiddenVillage">
            <input type="hidden" name="taluka" id="hiddenTaluka">
            <input type="hidden" name="district" id="hiddenDistrict">
            <button type="submit">Submit</button>
        </form>
    </div>

    <script>
        let step = 0;
        let farmerData = {
            name: '',
            packetPurchased: '',
            village: '',
            taluka: '',
            district: '',
            photo: ''
        };

        function sendMessage() {
            const userInput = document.getElementById('userInput').value.trim();
            if (!userInput && step < 4) return;

            if (step === 1 && isNaN(userInput)) {
                alert('Please enter a valid number for packets purchased.');
                return;
            }

            const chatLog = document.getElementById('chatLog');
            const userMessage = document.createElement('div');
            userMessage.classList.add('user-message');
            userMessage.innerText = userInput;
            chatLog.appendChild(userMessage);
            chatLog.scrollTop = chatLog.scrollHeight;

            document.getElementById('userInput').value = '';

            setTimeout(() => {
                botResponse(userInput);
            }, 500);
        }

        function botResponse(input) {
            const botMessage = document.createElement('div');
            botMessage.classList.add('bot-message');
            const chatLog = document.getElementById('chatLog');

            // ENGLISH QUESTION FLOW
            switch (step) {
                case 0:
                    farmerData.name = input;
                    botMessage.innerText = 'How many packets were purchased?';
                    break;
                case 1:
                    farmerData.packetPurchased = input;
                    botMessage.innerText = 'Enter village name:';
                    break;
                case 2:
                    farmerData.village = input;
                    botMessage.innerText = 'Enter block / taluka name:';
                    break;
                case 3:
                    farmerData.taluka = input;
                    botMessage.innerText = 'Enter district name:';
                    break;
                case 4:
                    farmerData.district = input;
                    botMessage.innerText = 'Please upload the photo and click Submit:';
                    // Hide chat input and show form
                    document.getElementById('userInput').style.display = 'none';
                    document.querySelector('.input-container button').style.display = 'none';
                    document.getElementById('farmersForm').style.display = 'block';
                    // Fill hidden fields
                    document.getElementById('hiddenName').value = farmerData.name;
                    document.getElementById('hiddenPacketsPurchased').value = farmerData.packetPurchased;
                    document.getElementById('hiddenVillage').value = farmerData.village;
                    document.getElementById('hiddenTaluka').value = farmerData.taluka;
                    document.getElementById('hiddenDistrict').value = farmerData.district;
                    break;
                default:
                    botMessage.innerText = 'Thank you!';
                    break;
            }

            chatLog.appendChild(botMessage);
            chatLog.scrollTop = chatLog.scrollHeight;
            step++;
        }

        // Resize uploaded photo to fixed size before submit
        document.getElementById('photoUpload').addEventListener('change', function(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const img = new Image();
                    img.src = e.target.result;
                    img.onload = function() {
                        const canvas = document.createElement('canvas');
                        canvas.width = 263;
                        canvas.height = 333;
                        const ctx = canvas.getContext('2d');
                        ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
                        canvas.toBlob(function(blob) {
                            const newFile = new File([blob], file.name, {type: 'image/jpeg'});
                            const dataTransfer = new DataTransfer();
                            dataTransfer.items.add(newFile);
                            document.getElementById('photoUpload').files = dataTransfer.files;
                        }, 'image/jpeg');
                    }
                };
                reader.readAsDataURL(file);
            }
        });
    </script>
</body>
</html>