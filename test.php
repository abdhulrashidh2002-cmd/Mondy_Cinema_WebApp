<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>User Profile</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: url('cinema-bg.jpg') no-repeat center center/cover;
      margin: 0;
      padding: 0;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
    }

    .profile-container {
      background: rgba(0, 0, 0, 0.85);
      padding: 30px 40px;
      border-radius: 15px;
      box-shadow: 0 0 20px rgba(255, 0, 70, 0.6);
      width: 500px;
      max-width: 95%;
      color: #fff;
    }

    /* Header */
    .profile-header {
      text-align: center;
      margin-bottom: 25px;
    }

    .profile-header img {
      width: 120px;
      height: 120px;
      border-radius: 50%;
      border: 3px solid #ff0046;
      margin-bottom: 10px;
      object-fit: cover;
    }

    .profile-header h2 {
      margin: 0;
      color: #ff0046;
      text-transform: uppercase;
      letter-spacing: 1px;
    }

    .profile-header p {
      margin: 5px 0;
      color: #bbb;
      font-size: 14px;
    }

    /* Blocks */
    .detail-block {
      background: #1a1a1a;
      padding: 15px;
      border-radius: 12px;
      margin-bottom: 15px;
      box-shadow: inset 0 0 8px rgba(255, 0, 70, 0.4);
    }

    .detail-block h3 {
      margin: 0 0 8px;
      font-size: 13px;
      color: #ff6600;
      text-transform: uppercase;
    }

    .detail-block p {
      margin: 0;
      font-size: 15px;
      color: #fff;
    }

    /* Buttons */
    .profile-actions {
      margin-top: 20px;
      text-align: center;
    }

    .btn {
      display: inline-block;
      padding: 12px 20px;
      border-radius: 8px;
      margin: 5px;
      border: none;
      font-size: 14px;
      font-weight: bold;
      cursor: pointer;
      transition: transform 0.2s ease, background 0.3s ease;
      color: #fff;
      background: linear-gradient(90deg, #ff0046, #ff6600);
      text-decoration: none;
    }

    .btn:hover {
      transform: scale(1.05);
      background: linear-gradient(90deg, #ff6600, #ff0046);
    }
  </style>
</head>
<body>
  <div class="profile-container">
    <!-- Profile Header -->
    <div class="profile-header">
      <img src="user-avatar.jpg" alt="User Avatar">
      <h2>John Doe</h2>
      <p>Gold Member</p>
    </div>

    <!-- Profile Details in Block Style -->
    <div class="detail-block">
      <h3>Email</h3>
      <p>john.doe@example.com</p>
    </div>

    <div class="detail-block">
      <h3>Phone</h3>
      <p>+94 77 123 4567</p>
    </div>

    <div class="detail-block">
      <h3>Date of Birth</h3>
      <p>12 Jan 1995</p>
    </div>

    <div class="detail-block">
      <h3>Last Booking</h3>
      <p>Avengers: Endgame (2023)</p>
    </div>

    <div class="detail-block">
      <h3>Membership</h3>
      <p>Gold</p>
    </div>

    <!-- Actions -->
    <div class="profile-actions">
      <a href="editProfile.php" class="btn">Edit Profile</a>
      <a href="logout.php" class="btn">Logout</a>
    </div>
  </div>
</body>
</html>
