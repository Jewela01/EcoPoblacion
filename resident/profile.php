<?php
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "resident") {
    header("Location: ../login.html");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile | EcoPoblacion</title>
    <link rel="stylesheet" href="../css/style.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f0f5ee;
            color: #344b3a;
            font-family: Arial, sans-serif;
        }

        /* PROFILE CONTAINER */

        .profile-container {
            max-width: 1000px;
            min-height: calc(100vh - 180px);
            margin: 0 auto;
            padding: 45px 25px 30px;
        }

        /* PAGE HEADER */

        .page-header {
            margin-bottom: 30px;
        }

        .page-heading h1 {
            color: #174b2e;
            font-size: 31px;
            margin: 0 0 9px;
            font-weight: 800;
        }

        .page-heading p {
            color: #778779;
            font-size: 14px;
            line-height: 1.7;
            margin: 0;
        }

        .heading-line {
            width: 55px;
            height: 4px;
            background: linear-gradient(90deg, #176b3b, #72d38e);
            border-radius: 10px;
            margin-top: 16px;
        }

        /* PROFILE CARD */

        .profile-card {
            position: relative;
            overflow: hidden;
            background: #ffffff;
            padding: 38px;
            border-radius: 22px;
            border: 1px solid #dce8d9;
            box-shadow: 0 10px 30px rgba(34, 75, 43, .08);
            transition: .3s ease;
            animation: fadeUp .6s ease;
        }

        .profile-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 7px;
            background: linear-gradient(90deg, #176b3b, #43ad69, #91d6a0);
        }

        .profile-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 16px 38px rgba(34, 75, 43, .12);
        }

        /* PROFILE HEADER */

        .profile-header {
            display: flex;
            align-items: center;
            gap: 25px;
            padding-bottom: 30px;
            margin-bottom: 30px;
            border-bottom: 1px solid #e5eee2;
        }

        .profile-avatar {
            position: relative;
            width: 105px;
            height: 105px;
            flex-shrink: 0;
            border-radius: 50%;
            background: linear-gradient(145deg, #e3f3e3, #b9ddc0);
            border: 5px solid #ffffff;
            outline: 2px solid #a9d2ad;
            box-shadow: 0 7px 20px rgba(44, 105, 57, .14);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 48px;
            transition: .35s ease;
        }

        .profile-avatar:hover {
            transform: scale(1.08) rotate(5deg);
            box-shadow: 0 10px 25px rgba(44, 105, 57, .22);
        }

        .profile-avatar::after {
            content: "";
            position: absolute;
            width: 17px;
            height: 17px;
            right: 3px;
            bottom: 5px;
            border: 3px solid #ffffff;
            border-radius: 50%;
            background: #55b96b;
        }

        .profile-heading {
            min-width: 0;
        }

        .profile-heading h2 {
            color: #174b2e;
            font-size: 25px;
            margin: 0 0 12px;
            overflow-wrap: anywhere;
        }

        .profile-role {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #287143;
            background: #e8f5e9;
            border: 1px solid #cde7d0;
            padding: 9px 15px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: bold;
            margin: 0;
        }

        .role-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #50b96a;
            box-shadow: 0 0 0 3px rgba(80, 185, 106, .15);
        }

        /* SECTION HEADING */

        .details-heading {
            display: flex;
            align-items: center;
            gap: 11px;
            color: #245d37;
            font-size: 17px;
            margin: 0 0 20px;
        }

        .details-heading::before {
            content: "";
            width: 5px;
            height: 21px;
            background: #43ad69;
            border-radius: 5px;
        }

        /* PROFILE DETAILS */

        .profile-details {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 17px;
        }

        .detail-box {
            position: relative;
            overflow: hidden;
            min-width: 0;
            background: #f7faf5;
            padding: 22px;
            border: 1px solid #e0eadd;
            border-radius: 15px;
            transition: all .3s ease;
        }

        .detail-box::after {
            content: "";
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 3px;
            background: linear-gradient(90deg, #176b3b, #72d38e);
            transition: width .3s ease;
        }

        .detail-box:hover {
            background: #f0f8ef;
            border-color: #b9d9b9;
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(48, 95, 54, .08);
        }

        .detail-box:hover::after {
            width: 100%;
        }

        .detail-label {
            display: flex;
            align-items: center;
            gap: 9px;
            color: #829184;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 12px;
        }

        .detail-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 30px;
            height: 30px;
            flex-shrink: 0;
            background: #e6f2e5;
            border-radius: 9px;
            font-size: 15px;
        }

        .detail-box strong {
            display: block;
            color: #315b40;
            font-size: 15px;
            overflow-wrap: anywhere;
            line-height: 1.7;
            padding-left: 39px;
        }

        /* SECURITY NOTE */

        .profile-note {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            margin-top: 27px;
            padding: 19px 21px;
            background: linear-gradient(110deg, #edf6eb, #f5faf2);
            border: 1px solid #d6e8d1;
            border-radius: 14px;
            color: #607560;
            font-size: 13px;
            line-height: 1.8;
            transition: .3s ease;
        }

        .profile-note:hover {
            border-color: #b6d5b3;
            transform: translateY(-2px);
        }

        .security-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            flex-shrink: 0;
            background: #dcefdc;
            border-radius: 11px;
            font-size: 19px;
        }

        .profile-note strong {
            display: block;
            color: #356444;
            margin-bottom: 3px;
        }

        /* BOTTOM BACK BUTTON */

        .back-button-container {
            display: flex;
            justify-content: flex-end;
            margin: 35px 0 15px;
        }

        .back-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 13px;
            padding: 16px 28px;
            background: linear-gradient(135deg, #176b3b, #35a65e);
            color: #ffffff;
            text-decoration: none;
            font-size: 14px;
            font-weight: 700;
            letter-spacing: .3px;
            border-radius: 13px;
            border: 1px solid rgba(255,255,255,.2);
            box-shadow: 0 7px 19px rgba(23, 107, 59, .25);
            transition: all .3s ease;
        }

        .back-button:hover {
            background: linear-gradient(135deg, #12552f, #238c4c);
            transform: translateY(-5px);
            box-shadow: 0 13px 27px rgba(23, 107, 59, .35);
        }

        .back-button .arrow {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 27px;
            height: 27px;
            background: rgba(255,255,255,.18);
            border-radius: 8px;
            font-size: 19px;
            transition: transform .3s ease;
        }

        .back-button:hover .arrow {
            transform: translateX(-5px);
        }

        /* ANIMATION */

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(18px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* RESPONSIVE */

        @media (max-width: 650px) {
            .profile-container {
                padding: 30px 16px 25px;
            }

            .page-heading h1 {
                font-size: 26px;
            }

            .profile-card {
                padding: 28px 20px;
            }

            .profile-header {
                gap: 18px;
            }

            .profile-avatar {
                width: 82px;
                height: 82px;
                font-size: 37px;
            }

            .profile-heading h2 {
                font-size: 20px;
            }

            .profile-details {
                grid-template-columns: 1fr;
            }

            .back-button-container {
                justify-content: stretch;
            }

            .back-button {
                width: 100%;
            }
        }

        @media (max-width: 380px) {
            .profile-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .profile-card {
                padding: 25px 16px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation-duration: .01ms !important;
                transition-duration: .01ms !important;
            }
        }
    </style>
</head>

<body>

<main class="profile-container">

    <!-- PAGE HEADER -->

    <div class="page-header">
        <div class="page-heading">
            <h1>My Profile</h1>
            <p>View your EcoPoblacion account information.</p>
            <div class="heading-line"></div>
        </div>
    </div>

    <!-- PROFILE CARD -->

    <section class="profile-card">

        <!-- PROFILE HEADER -->

        <div class="profile-header">

            <div class="profile-avatar">👤</div>

            <div class="profile-heading">
                <h2>
                    <?php echo htmlspecialchars($_SESSION["full_name"] ?? "Resident"); ?>
                </h2>

                <p class="profile-role">
                    <span class="role-dot"></span>
                    Resident Account
                </p>
            </div>

        </div>

        <!-- ACCOUNT INFORMATION -->

        <h3 class="details-heading">Account Information</h3>

        <div class="profile-details">

            <div class="detail-box">
                <div class="detail-label">
                    <span class="detail-icon">🆔</span>
                    Account ID
                </div>
                <strong>
                    <?php echo htmlspecialchars((string)$_SESSION["user_id"]); ?>
                </strong>
            </div>

            <div class="detail-box">
                <div class="detail-label">
                    <span class="detail-icon">👤</span>
                    Full Name
                </div>
                <strong>
                    <?php echo htmlspecialchars($_SESSION["full_name"] ?? "Not available"); ?>
                </strong>
            </div>

            <div class="detail-box">
                <div class="detail-label">
                    <span class="detail-icon">✉️</span>
                    Email Address
                </div>
                <strong>
                    <?php echo htmlspecialchars($_SESSION["email"] ?? "Not available"); ?>
                </strong>
            </div>

            <div class="detail-box">
                <div class="detail-label">
                    <span class="detail-icon">🌱</span>
                    Account Type
                </div>
                <strong>Resident</strong>
            </div>

        </div>

        <!-- PROFILE SECURITY NOTE -->

        <div class="profile-note">
            <div class="security-icon">🛡️</div>
            <div>
                <strong>Keep Your Account Secure</strong>
                For your security, never share your account password
                or login credentials with anyone. Keep your account
                information private.
            </div>
        </div>

    </section>

    <!-- BOTTOM RIGHT BUTTON -->

    <div class="back-button-container">
        <a href="dashboard.html" class="back-button">
            <span class="arrow">←</span>
            Back to Dashboard
        </a>
    </div>

</main>

</body>
</html>
