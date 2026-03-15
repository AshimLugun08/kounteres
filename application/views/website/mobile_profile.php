<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mobile Profile</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .profile-header {
            text-align: center;
            padding: 20px 0;
            background-color: #007bff;
            color: white;
        }
        .profile-header img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            margin-bottom: 10px;
        }
        .list-group-item {
            font-size: 16px;
        }
        .list-group-item i {
            margin-right: 10px;
        }
    </style>
</head>
<body>
    <div class="profile-header">
        <img src="https://via.placeholder.com/100" alt="Profile Picture">
        <h4>John Doe</h4>
        <p>johndoe@example.com</p>
    </div>

    <div class="container mt-4">
        <ul class="list-group">
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <i class="fas fa-user-edit"></i> Edit Profile
                <span class="badge badge-primary badge-pill">></span>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <i class="fas fa-shopping-bag"></i> Your Orders
                <span class="badge badge-primary badge-pill">></span>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <i class="fas fa-file-alt"></i> Terms and Conditions
                <span class="badge badge-primary badge-pill">></span>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <i class="fas fa-shield-alt"></i> Privacy Policy
                <span class="badge badge-primary badge-pill">></span>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <i class="fas fa-info-circle"></i> About Us
                <span class="badge badge-primary badge-pill">></span>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <i class="fas fa-question-circle"></i> Help & Support
                <span class="badge badge-primary badge-pill">></span>
            </li>
        </ul>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.4.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</body>
</html>