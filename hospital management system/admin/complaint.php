<!DOCTYPE html>
<?php
include"conn.php";
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Whats Your Complaint??</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .form-container {
            background-color: #ffffff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 5px 5px 15px rgba(0, 0, 0, 0.2);
            width: 600px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            margin-bottom: 20px;
        }

        label {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        input, textarea {
            width: 100%;
            height: 50px;
            font-size: 16px;
            padding: 10px;
            border: 2px solid #ccc;
            border-radius: 5px;
        }

        textarea {
            height: 150px;
            resize: vertical;
        }

        input:focus, textarea:focus {
            border-color: #007bff;
            outline: none;
        }

        .submit-btn {
            background-color: #007bff;
            color: white;
            font-size: 18px;
            padding: 12px;
            border: none;
            cursor: pointer;
            width: 100%;
            border-radius: 5px;
            font-weight: bold;
        }

        .submit-btn:hover {
            background-color: #0056b3;
        }
        .message
        {
        
            text-align: center;
            font-size: 19px;
            color: crimson;
        }
        body {
            background-image: url('https://media.istockphoto.com/id/2153813386/photo/hospital-teamwork-and-doctors-with-folder-tablet-and-brainstorming-for-healthcare-and.jpg?s=1024x1024&w=is&k=20&c=5t8SiP4fSgVCbeZ3PnMTjEWbvpjSPPxFgSB2VRwCmsg=');
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center;
        }
    </style>
</head>
<body>
<?php
if (isset($_POST['report'])) {
    $email = $_POST['email'];
    $complaint = $_POST['description'];

    $stmt = $connection->prepare("INSERT INTO complaints (email,complaints,Complaintday) VALUES (?,?,NOW())");
    $stmt->bind_param("ss", $email,$complaint);

    if ($stmt->execute()) {
        $value = "complaint Received";
    }
}


?>
    <div class="form-container">
        <div class="message" id="dissapear">
    <?php if (isset($value)) { echo "<p>$value</p>"; } ?>
        </div>
        <h2 style="text-align: center; color: #007bff;">Whats Your Complaint</h2>
        <form action="complaint.php" method="post">

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="Enter your email (e.g., kelvinthairu20@gmail.com)" required>
            </div>

            <div class="form-group">
                <label>Complaint Description</label>
                <textarea name="description" placeholder="Write your complaint here..." required></textarea>
            </div>

            <input type="submit" value="Submit Complaint" class="submit-btn"  name="report">
        </form>
    </div>
    <script>
           var ss=document.getElementById("dissapear");
    setTimeout(function()  {
        ss.style.display="none";
    }, 3900);
        </script>
</body>
</html>
