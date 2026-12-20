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
  .cert-box{background:#f8f9fa;border-left:4px solid #37856f;padding:15px 20px;margin:20px 0;border-radius:0 8px 8px 0;}
  .cert-box p{margin:5px 0;}
  .note{font-size:.85rem;color:#888;margin-top:16px;}
  .footer{background:#f8f9fa;padding:18px 30px;text-align:center;color:#888;font-size:.85rem;border-top:1px solid #eee;}
</style>
</head>
<body>
<div class="wrap">
  <div class="header">
    <h1>🎓 Your Certificate is Ready!</h1>
  </div>
  <div class="body">
    <p>Dear <strong>{{ $enrollment->user->name }}</strong>,</p>
    <p>Congratulations on successfully completing the internship programme! Please find your certificate attached to this email.</p>
    <div class="cert-box">
      <p><strong>Certificate No.:</strong> {{ $certificate->certificate_number }}</p>
      <p><strong>Programme:</strong> {{ $enrollment->program->title }}</p>
      <p><strong>Issued By:</strong> {{ $certificate->issued_by_company }}</p>
      <p><strong>Issue Date:</strong> {{ $certificate->issue_date->format('d F Y') }}</p>
    </div>
    <p>You can also <strong>view and download</strong> your certificate anytime by logging in to your account at <a href="{{ url('/my-internships') }}">My Internships</a>.</p>
    <p class="note">The certificate HTML file is attached. Open it in any browser and use <em>Print → Save as PDF</em> to get a PDF copy.</p>
    <p>Well done and best wishes for your career!</p>
    <p>Warm regards,<br><strong>MakeMyCareers Team</strong></p>
  </div>
  <div class="footer">© {{ date('Y') }} MakeMyCareers. All rights reserved.</div>
</div>
</body>
</html>
