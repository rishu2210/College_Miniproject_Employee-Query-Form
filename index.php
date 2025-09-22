<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.html");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>GlobalTech - Employee Query Form</title>

    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(to right, #ece9e6, #ffffff);
        }

        .header {
            background-color: #007BFF;
            color: white;
            padding: 20px 0;
            text-align: center;
            font-size: 28px;
            font-weight: bold;
            letter-spacing: 1px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.2);
        }

        .form-container {
            background: white;
            max-width: 550px;
            margin: 40px auto;
            padding: 35px 30px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        }

        .form-container h2 {
            margin-bottom: 15px;
            text-align: center;
            color: #333;
        }

        .form-description {
            text-align: center;
            font-size: 14px;
            color: #666;
            margin-bottom: 25px;
        }

        label {
            color: #333;
            font-weight: 500;
            display: block;
            margin-bottom: 5px;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 15px;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        button {
            background: #28a745;
            color: white;
            padding: 12px;
            border: none;
            width: 100%;
            font-size: 16px;
            border-radius: 6px;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        button:hover {
            background: #218838;
        }

        .logout {
            text-align: right;
            margin-bottom: 15px;
        }

        .logout a {
            text-decoration: none;
            color: #dc3545;
            font-weight: bold;
            transition: color 0.3s ease;
        }

        .logout a:hover {
            color: #a71d2a;
        }

        .icon {
            margin-right: 8px;
            color: #007BFF;
        }

        @media (max-width: 600px) {
            .form-container {
                margin: 20px;
                padding: 25px;
            }

            .header {
                font-size: 22px;
            }
        }
    </style>
</head>
<body>

<div class="header">
    <i class="fas fa-building"></i> GlobalTech
</div>

<div class="form-container">
    <div class="logout">
        <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

    <h2><i class="fas fa-question-circle icon"></i> Employee Query Form</h2>
    <p class="form-description">
        This form is for employees to submit their queries or concerns.<br>
        If you have any issue, feel free to fill out the form below.
    </p>

    <form action="submit.php" method="POST" onsubmit="return validateForm()">
        <label><i class="fas fa-user icon"></i>Full Name *</label>
        <input type="text" name="name" required>

        <label><i class="fas fa-envelope icon"></i>Email *</label>
        <input type="email" name="email" required>

        <label><i class="fas fa-building-user icon"></i>Department</label>
        <select name="department">
            <option value="">Select</option>
            <option value="HR">HR</option>
            <option value="IT">IT</option>
            <option value="Finance">Finance</option>
            <option value="Cyber">Cyber</option>
            <option value="AIML">AIML</option>
            <option value="IoT">IoT</option>
            <option value="Data Science">Data Science</option>
        </select>

        <label><i class="fas fa-comment-dots icon"></i>Your Query *</label>
        <textarea name="query" required></textarea>

        <button type="submit"><i class="fas fa-paper-plane icon"></i> Submit Query</button>
    </form>
</div>

<script>
function validateForm() {
    const inputs = document.querySelectorAll('input[required], textarea[required]');
    for (const input of inputs) {
        if (!input.value.trim()) {
            alert("Please fill in all required fields.");
            return false;
        }
    }
    return true;
}
</script>

</body>
</html>
