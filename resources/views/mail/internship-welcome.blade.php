<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
  body{font-family:Arial,sans-serif;background:#f4f4f4;margin:0;padding:0;}
  .wrap{max-width:600px;margin:30px auto;background:#fff;border-radius:8px;overflow:hidden;box-shadow:0 2px 10px rgba(0,0,0,.1);}
  .header{background:linear-gradient(135deg,#37856f,#ff6b35);padding:30px;text-align:center;color:#fff;}
  .header h1{margin:0;font-size:1.6rem;}
  .body{padding:30px;color:#333;line-height:1.7;}
  .cred-box{background:#f8f9fa;border-left:4px solid #ff6b35;padding:15px 20px;margin:20px 0;border-radius:0 8px 8px 0;}
  .cred-box p{margin:5px 0;}
  .btn{display:inline-block;background:linear-gradient(135deg,#ff6b35,#37856f);color:#fff !important;text-decoration:none;padding:14px 32px;border-radius:8px;font-weight:700;font-size:1rem;margin:20px 0;}
  .footer{background:#f8f9fa;padding:18px 30px;text-align:center;color:#888;font-size:.85rem;border-top:1px solid #eee;}
</style>
</head>
<body>
<div class="wrap">
  <div class="header">
    <h1>🎓 Welcome to MakeMyCareers!</h1>
  </div>
  <div class="body">
    <p>Hi <strong>{{ $user->name }}</strong>,</p>
    <p>Congratulations! Your internship enquiry has been received. We have created an account for you.</p>
    <p>Here are your login credentials:</p>
    <div class="cred-box">
      <p><strong>Email:</strong> {{ $user->email }}</p>
      <p><strong>Password:</strong> {{ $rawPassword }}</p>
    </div>
    <p>To complete your enrolment, please click the button below to make the payment:</p>
    <p style="text-align:center;">
      <a href="{{ $paymentUrl }}" class="btn">Complete Enrolment &amp; Pay Now</a>
    </p>
    <p style="font-size:.85rem;color:#888;">This payment link will expire in 48 hours. If you face any issues, reply to this email.</p>
    <p>We look forward to having you with us!</p>
    <p>Warm regards,<br><strong>MakeMyCareers Team</strong></p>
  </div>
  <div class="footer">© {{ date('Y') }} MakeMyCareers. All rights reserved.</div>
</div>
</body>
</html>
