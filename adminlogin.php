<?php
	$error="";
	if(isset($_POST['submit'])){
		  	$username=$_POST['username'];
			$password=$_POST['password'];
			if($username=="admin"){
				if($password=="admin"){
						echo "<script>window.location='admindashboard.php'</script>";
				}
				else{
					echo"<script>alert('Invalid Password')</script>";
					echo "<script>window.location='adminlogin.php'</script>";
				}
			}
			else{
				echo "<script>alert('Invalid Username')</script>";
				echo "<script>window.location='adminlogin.php'</script>";
			}
	}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkyManage - Admin Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            display: flex;
            height: 100vh;
            background-color: #f4f7f6;
        }

        .split-left {
            width: 50%;
            background: linear-gradient(135deg, rgba(21, 101, 192, 0.9), rgba(25, 118, 210, 0.8)), url('plane.jpg') center/cover;
            color: white;
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .split-right {
            width: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #f8fafc;
        }

        .branding-header {
            display: flex;
            align-items: center;
            margin-bottom: 30px;
        }

        .branding-header svg {
            width: 40px;
            height: 40px;
            margin-right: 15px;
        }

        .branding-header h2 {
            font-size: 28px;
            font-weight: 700;
        }

        .branding-header p {
            font-size: 14px;
            opacity: 0.8;
            margin-top: 5px;
        }

        .hero-text h1 {
            font-size: 40px;
            font-weight: 700;
            margin-bottom: 20px;
            line-height: 1.2;
        }

        .hero-text p {
            font-size: 16px;
            opacity: 0.9;
            margin-bottom: 40px;
            max-width: 400px;
            line-height: 1.5;
        }

        .features {
            list-style: none;
        }

        .features li {
            display: flex;
            align-items: center;
            font-size: 15px;
            margin-bottom: 15px;
        }

        .features li::before {
            content: "✓";
            background-color: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            width: 24px;
            height: 24px;
            display: flex;
            justify-content: center;
            align-items: center;
            margin-right: 15px;
            font-weight: bold;
        }

        .login-card {
            background: white;
            padding: 40px 50px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            width: 100%;
            max-width: 450px;
        }

        .login-card h2 {
            color: #333;
            font-size: 24px;
            margin-bottom: 8px;
        }

        .login-card p {
            color: #666;
            font-size: 14px;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            color: #555;
            margin-bottom: 8px;
            font-weight: 500;
        }

        .form-group input[type="text"],
        .form-group input[type="password"] {
            width: 100%;
            padding: 12px 15px 12px 40px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
            outline: none;
            transition: border-color 0.3s;
        }

        .form-group input:focus {
            border-color: #1976D2;
        }

        .input-icon-wrap {
            position: relative;
        }

        .input-icon-wrap svg {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            width: 18px;
            height: 18px;
            fill: #999;
        }

        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .form-options label {
            font-size: 13px;
            color: #666;
            display: flex;
            align-items: center;
            cursor: pointer;
        }

        .form-options input[type="checkbox"] {
            margin-right: 8px;
            cursor: pointer;
        }

        .form-options a {
            font-size: 13px;
            color: #1976D2;
            text-decoration: none;
        }

        .submit-btn {
            width: 100%;
            padding: 12px;
            background-color: #1976D2;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .submit-btn:hover {
            background-color: #1565C0;
        }

        .social-login {
            margin-top: 30px;
            text-align: center;
        }

        .social-login p {
            font-size: 12px;
            color: #999;
            position: relative;
            margin-bottom: 20px;
        }

        .social-login p::before,
        .social-login p::after {
            content: "";
            position: absolute;
            top: 50%;
            width: 30%;
            height: 1px;
            background-color: #eee;
        }

        .social-login p::before { left: 0; }
        .social-login p::after { right: 0; }

        .social-btns {
            display: flex;
            gap: 15px;
        }

        .social-btn {
            flex: 1;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 6px;
            background: white;
            color: #555;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .footer-links {
            margin-top: 25px;
            text-align: center;
            font-size: 12px;
            color: #888;
        }

        .footer-links a {
            color: #1976D2;
            text-decoration: none;
        }

        nav.top-nav {
            position: absolute;
            top: 20px;
            right: 20px;
        }
        nav.top-nav a {
            color: #888;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            padding: 8px 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            transition: 0.3s;
        }
        nav.top-nav a:hover {
            background-color: #f0f0f0;
        }
    </style>
</head>
<body>

    <div class="split-left">
        <div>
            <div class="branding-header">
                <svg viewBox="0 0 24 24" fill="white">
                    <path d="M21 16v-2l-8-5V3.5c0-.83-.67-1.5-1.5-1.5S10 2.67 10 3.5V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5l8 2.5z"/>
                </svg>
                <div>
                    <h2>SkyManage</h2>
                    <p>Aviation Management Platform</p>
                </div>
            </div>
            
            <div class="hero-text">
                <h1>Streamline Your Airline Operations</h1>
                <p>Access flight schedules, crew management, fleet tracking, and comprehensive analytics all in one place.</p>
            </div>
            
            <ul class="features">
                <li>Real-time flight tracking</li>
                <li>Crew scheduling & management</li>
                <li>Advanced reporting & analytics</li>
            </ul>
        </div>
    </div>

    <div class="split-right">
        <nav class="top-nav">
            <a href="index.html">Back to Home</a>
        </nav>

        <div class="login-card">
            <h2>Welcome back</h2>
            <p>Enter your credentials to access your dashboard</p>

            <form method="post">
                <div class="form-group">
                    <label>Username / Email</label>
                    <div class="input-icon-wrap">
                        <svg viewBox="0 0 24 24"><path d="M22 6c0-1.1-.9-2-2-2H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6zm-2 0l-8 5-8-5h16zm0 12H4V8l8 5 8-5v10z"/></svg>
                        <input type="text" name="username" placeholder="admin" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <div class="input-icon-wrap">
                        <svg viewBox="0 0 24 24"><path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm3.1-9H8.9V6c0-1.71 1.39-3.1 3.1-3.1 1.71 0 3.1 1.39 3.1 3.1v2z"/></svg>
                        <input type="password" name="password" placeholder="••••••••" required>
                    </div>
                </div>

                <div class="form-options">
                    <label><input type="checkbox"> Remember me for 30 days</label>
                    <a href="#">Forgot password?</a>
                </div>

                <input type="submit" name="submit" value="Sign in" class="submit-btn">
            </form>

            <div class="social-login">
                <p>OR CONTINUE WITH</p>
                <div class="social-btns">
                    <button class="social-btn">
                        <svg viewBox="0 0 24 24" width="16" height="16"><path fill="#4285F4" d="M23.74 12.27c0-.79-.07-1.54-.19-2.27h-11.3v4.51h6.47c-.29 1.48-1.14 2.73-2.4 3.58v3h3.86c2.26-2.09 3.56-5.17 3.56-8.82z"/><path fill="#34A853" d="M12.25 24c3.24 0 5.95-1.08 7.93-2.91l-3.86-3c-1.08.72-2.45 1.16-4.07 1.16-3.13 0-5.78-2.11-6.73-4.96h-3.98v3.09C3.51 21.3 7.53 24 12.25 24z"/><path fill="#FBBC05" d="M5.52 14.29c-.25-.72-.38-1.49-.38-2.29s.14-1.57.38-2.29V6.62H1.54C.56 8.56 0 10.74 0 13s.56 4.44 1.54 6.38l3.98-3.09z"/><path fill="#EA4335" d="M12.25 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C18.18 1.19 15.47 0 12.25 0 7.53 0 3.51 2.7 1.54 6.62l3.98 3.09c.95-2.85 3.6-4.96 6.73-4.96z"/></svg>
                        Google
                    </button>
                    <button class="social-btn">
                        <svg viewBox="0 0 24 24" width="16" height="16"><path fill="#000" d="M17.05 20.28c-.98.95-2.05.8-3.08.35-1.09-.46-2.09-.48-3.24 0-1.44.62-2.2.44-3.06-.35C2.79 15.25 3.51 7.59 9.05 7.31c1.35.07 2.29.74 3.08.8 1.18-.04 2.26-.8 3.52-.77 1.82.02 3.19.88 4.05 2.18-3.23 1.95-2.73 5.92.51 7.23-.74 1.84-1.74 3.73-3.16 3.53zm-2.8-14.8c.61-1.8 0-3.32-1.39-4.48-1.5 0-3.1 1.05-3.69 2.82-.54 1.57.17 3.3 1.63 4.34 1.34-1 2.89-1.29 3.45-2.68z"/></svg>
                        Apple
                    </button>
                </div>
            </div>

            <div class="footer-links">
                By signing in, you agree to our <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a>
                <br><br>
                Don't have an account? <a href="#">Contact your administrator</a>
            </div>
        </div>
    </div>

</body>
</html>