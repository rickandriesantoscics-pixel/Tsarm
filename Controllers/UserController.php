<?php
session_start();
require_once '../bl/UserManagement.php';
require_once '../helper/sendEmail.php';

$userManagement = new UserManagement();

if(isset($_POST['fName'], $_POST['lName'], $_POST['suffix'], $_POST['email'], $_POST['password'], $_POST['phoneNumber'],  $_POST['birthdate'], $_POST['houseNumStreet'], $_POST['barangay'], $_POST['cityMunicipality'])) {
    
    // 1. Add user to the database
    $userManagement->addUserFunc($_POST['fName'], $_POST['lName'], $_POST['suffix'], $_POST['email'], $_POST['password'], $_POST['phoneNumber'],  $_POST['birthdate'], $_POST['houseNumStreet'], $_POST['barangay'], $_POST['cityMunicipality']);

    // 2. Grab the email and name from the AJAX POST request
    $toEmail = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $toName = htmlspecialchars($_POST['fName'] . ' ' . $_POST['lName']);

    if (!filter_var($toEmail, FILTER_VALIDATE_EMAIL)) {
        die("Invalid email format");
    }

    // 3. Use Heredoc (<<<HTML) to paste your design safely. 
    $body = <<<HTML
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>The Whimsical Atelier</title>
</head>
<body style="margin: 0; padding: 0; font-family: 'Manrope', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #faf9f6; color: #1a1c1a;">
    <table border="0" cellpadding="0" cellspacing="0" width="100%" style="border-collapse: collapse;">
        <tr>
            <td style="padding: 20px 0 30px 0;">
                <table align="center" border="0" cellpadding="0" cellspacing="0" width="600" style="background-color: #faf9f6; border: 1px solid #e3e2e0;">
                    
                    <tr>
                        <td align="center" style="padding: 40px 0 20px 0; background-color: #faf9f6;">
                            <h1 style="font-family: 'Noto Serif', serif; font-style: italic; font-size: 24px; color: #775a19; margin: 0; padding: 0;">The Whimsical Atelier</h1>
                            <table border="0" cellpadding="0" cellspacing="0" style="margin-top: 20px;">
                                <tr>
                                    <td style="padding: 0 15px;"><a href="#" style="text-decoration: none; color: #7f7663; font-weight: 500; font-size: 14px;">Collections</a></td>
                                    <td style="padding: 0 15px;"><a href="#" style="text-decoration: none; color: #7f7663; font-weight: 500; font-size: 14px;">Boutique</a></td>
                                    <td style="padding: 0 15px;"><a href="#" style="text-decoration: none; color: #7f7663; font-weight: 500; font-size: 14px;">Archive</a></td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding: 40px 30px 40px 30px;">
                            <table border="0" cellpadding="0" cellspacing="0" width="100%">
                                <tr>
                                    <td align="center" style="padding: 0 0 20px 0;">
                                        <h2 style="font-family: 'Noto Serif', serif; font-style: italic; font-size: 36px; line-height: 44px; color: #1a1c1a; margin: 0; padding: 0;">Welcome to the Inner Circle, $toName</h2>
                                        <p style="font-size: 16px; line-height: 24px; color: #4d4635; margin-top: 15px; margin-bottom: 0;">We're delighted to have you. As a member of our atelier, you'll be the first to know about limited blindbox drops, artisanal charm releases, and exclusive gallery events.</p>
                                    </td>
                                </tr>
                                
                                <tr>
                                    <td align="center">
                                        <div style="width: 100%; border: 1px solid #e3e2e0; border-radius: 10px; overflow: hidden; background-color: #efeeeb;">
                                            <img src="https://i.ibb.co/8nLMgYqK/Tsarm-Logo.jpg" alt="TSARM Anik-Anik Shop Logo" width="100%" style="display: block; width: 100%; height: auto;" />                                        </div>
                                    </td>
                                </tr>
                                
                                <tr>
                                    <td align="center" style="padding: 30px 0 0 0;">
                                        <a href="http://localhost/BusinessProject/views/home.php" style="background: linear-gradient(135deg, #775a19 0%, #d4ad65 100%); color: #ffffff; text-decoration: none; font-weight: bold; font-size: 14px; text-transform: uppercase; letter-spacing: 1px; padding: 15px 40px; border-radius: 50px; display: inline-block;">Start Exploring</a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <tr>
                        <td align="center" style="padding: 30px; background-color: #efeeeb; border-top: 1px solid #e3e2e0;">
                            <p style="font-family: 'Noto Serif', serif; font-style: italic; color: #7f7663; margin: 0 0 15px 0;">The Whimsical Atelier</p>
                            <table border="0" cellpadding="0" cellspacing="0" style="margin-bottom: 15px;">
                                <tr>
                                    <td style="padding: 0 10px;"><a href="#" style="text-decoration: none; color: #4d4635; font-size: 11px;">Privacy Policy</a></td>
                                    <td style="padding: 0 10px;"><a href="#" style="text-decoration: none; color: #4d4635; font-size: 11px;">Terms of Service</a></td>
                                    <td style="padding: 0 10px;"><a href="#" style="text-decoration: none; color: #4d4635; font-size: 11px;">Returns</a></td>
                                    <td style="padding: 0 10px;"><a href="#" style="text-decoration: none; color: #4d4635; font-size: 11px;">Contact Us</a></td>
                                </tr>
                            </table>
                            <p style="font-size: 10px; color: #7f7663; margin: 0; text-transform: uppercase;">© 2024 The Whimsical Atelier.</p>
                        </td>
                    </tr>
                    
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
HTML;

    // 4. Send the email using the live data
    $result = sendEmail(
        $toEmail,
        $toName,
        "Welcome to The Whimsical Atelier!",
        $body
    );

    if ($result === true) {
        // Output format matching your sweet alert expectations
        echo "true";
    } else {
        echo "Failed: $result";
    }

    exit;
            
} elseif (isset($_POST['lEmail'], $_POST['lPassword'])) {
    $userManagement->loginUserFunc($_POST['lEmail'], $_POST['lPassword']);
}
?>