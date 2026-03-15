

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete User</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 50px;
        }

        .form-container {
            max-width: 400px;
            margin: auto;
            border: 1px solid #ccc;
            padding: 20px;
            border-radius: 5px;
        }

        input[type="text"],
        input[type="submit"] {
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        input[type="submit"] {
            background-color: #f44336;
            color: white;
            border: none;
        }

        .message {
            margin: 20px 0;
            font-weight: bold;
            color: #007b00;
        }
    </style>
</head>

<body>

    <div class="form-container">
        <h2>Delete User</h2>
        <?php if (!empty($message)): ?>
            <div class="message"><?php echo $message; ?></div>
        <?php endif; ?>
        <form method="POST" action="">
            <label for="user_id">Enter User ID:</label>
            <input type="text" id="user_id" name="user_id" placeholder="User ID" required>
            <input type="submit" value="Delete User">
        </form>
    </div>

</body>

</html>