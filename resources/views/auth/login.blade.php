<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>EMPLOYEE SYSTEME - Login</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:"Segoe UI",Tahoma,Geneva,Verdana,sans-serif;}
body{min-height:100vh;display:flex;justify-content:center;align-items:center;padding:25px;background:linear-gradient(135deg,#e8f1ff,#ffffff,#dbeafe);position:relative;overflow:hidden;}
body::before{content:"";position:absolute;width:400px;height:400px;background:rgba(13,110,253,0.15);border-radius:50%;top:-120px;left:-120px;filter:blur(50px);}
body::after{content:"";position:absolute;width:450px;height:450px;background:rgba(59,130,246,0.15);border-radius:50%;bottom:-150px;right:-150px;filter:blur(60px);}
.container{width:100%;max-width:1100px;background:white;border-radius:22px;overflow:hidden;display:flex;box-shadow:0px 25px 80px rgba(0,0,0,0.15);border:1px solid rgba(13,110,253,0.12);animation:fadeIn 0.6s ease-in-out;position:relative;z-index:10;}
@keyframes fadeIn {from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); }}
.left{width:45%;padding:55px 45px;color:white;background:linear-gradient(135deg,#0b5ed7,#0d6efd,#3b82f6);position:relative;overflow:hidden;}
.left::before{content:"";position:absolute;top:-80px;left:-80px;width:280px;height:280px;background:rgba(255,255,255,0.14);border-radius:50%;}
.left::after{content:"";position:absolute;bottom:-140px;right:-140px;width:360px;height:360px;background:rgba(255,255,255,0.10);border-radius:50%;}
.brand{display:flex;align-items:center;gap:12px;position:relative;z-index:2;}
.logo{width:58px;height:58px;border-radius:16px;background:rgba(255,255,255,0.18);display:flex;justify-content:center;align-items:center;box-shadow:0px 12px 30px rgba(0,0,0,0.20);}
.logo svg{width:28px;height:28px;}
.brand h2{font-size:22px;font-weight:900;letter-spacing:0.5px;}
.badge{margin-top:25px;display:inline-block;padding:8px 14px;background:rgba(255,255,255,0.18);border-radius:12px;font-size:12px;font-weight:700;letter-spacing:0.4px;position:relative;z-index:2;}
.left-content{margin-top:40px;position:relative;z-index:2;}
.left-content h1{font-size:40px;font-weight:900;line-height:1.2;}
.left-content p{margin-top:18px;font-size:15px;line-height:1.7;color:rgba(255,255,255,0.92);max-width:350px;}
.features{margin-top:35px;display:flex;flex-direction:column;gap:14px;}
.feature{display:flex;align-items:center;gap:12px;font-size:14px;font-weight:700;color:rgba(255,255,255,0.95);}
.feature span{width:44px;height:44px;border-radius:14px;background:rgba(255,255,255,0.18);display:flex;justify-content:center;align-items:center;}
.feature span svg{width:20px;height:20px;}
.footer{margin-top:60px;font-size:12px;opacity:0.9;position:relative;z-index:2;}
.right{width:55%;padding:60px 55px;background:white;}
.right h1{font-size:32px;font-weight:900;color:#0f172a;}
.right small{display:block;margin-top:8px;font-size:14px;color:#64748b;}
form{margin-top:35px;}
.input-group{margin-bottom:18px;}
label{display:block;font-size:13px;margin-bottom:8px;font-weight:800;color:#334155;}
.input-box{position:relative;}
.input-box svg{position:absolute;top:50%;left:14px;transform:translateY(-50%);width:18px;height:18px;color:#64748b;}
input{width:100%;padding:14px 55px 14px 45px;border:1px solid #cbd5e1;border-radius:14px;font-size:14px;outline:none;transition:0.2s;font-weight:600;}
input:focus{border-color:#0d6efd;box-shadow:0 0 0 5px rgba(13,110,253,0.15);}
.toggle-password {
    position: absolute;
    top: 6%;
    right: 14px;
    transform: translateY(-50%);
    width: 44px;
    height: 42px;
    border-radius: 12px;
    border: none;
    background: #f1f5f9;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: 0.2s;
    padding: 0;
}.toggle-password:hover{background:#e2e8f0;}
.toggle-password svg{width:20px;height:20px;color:#334155;pointer-events:none;}
.row{display:flex;justify-content:space-between;align-items:center;margin-top:10px;}
.remember{display:flex;align-items:center;gap:8px;font-size:13px;color:#475569;font-weight:700;}
.remember input{width:16px;height:16px;padding:0;}
.forgot{font-size:13px;text-decoration:none;font-weight:900;color:#0d6efd;}
.forgot:hover{text-decoration:underline;}
button{width:100%;margin-top:22px;padding:14px;border:none;border-radius:14px;background:linear-gradient(135deg,#0d6efd,#0b5ed7);color:white;font-size:15px;font-weight:900;cursor:pointer;display:flex;justify-content:center;align-items:center;gap:10px;box-shadow:0px 14px 35px rgba(13,110,253,0.25);}
button:hover{transform:translateY(-2px);box-shadow:0px 20px 45px rgba(13,110,253,0.32);}
button svg{width:18px;height:18px;}
.error-box{background:#fff1f2;border:1px solid #fecdd3;padding:12px;border-radius:14px;margin-top:20px;color:#b91c1c;font-size:13px;}
.error-box ul{padding-left:18px;}
@media(max-width:900px){.container{flex-direction:column;max-width:520px;}.left,.right{width:100%;}.left{padding:45px 35px;}.right{padding:45px 35px;}}
</style>
</head>
<body>

<div class="container">

<!-- LEFT SIDE -->
<div class="left">
<div class="brand">
<div class="logo">
<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21h18M6 18V9a3 3 0 013-3h6a3 3 0 013 3v9M9 21V12m6 9V12" />
</svg>
</div>
<h2>EMPLOYEE SYSTEME</h2>
</div>
<div class="badge">SECURE COMPANY ACCESS</div>
<div class="left-content">
<h1>Employee & HR<br>Management</h1>
<p>Welcome to EMPLOYEE SYSTEME. Manage employees, absences, and internal HR operations securely.</p>
<div class="features">
<div class="feature"><span><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a4 4 0 00-4-4h-1M9 20H2v-2a4 4 0 014-4h1m4-4a4 4 0 100-8 4 4 0 000 8zm8 4a4 4 0 10-8 0" /></svg></span>Employees Database</div>
<div class="feature"><span><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3M4 11h16M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg></span>Absence & Attendance</div>
<div class="feature"><span><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3l8 4v6c0 5-3.5 9-8 9s-8-4-8-9V7l8-4z" /></svg></span>Secure Authentication</div>
</div>
</div>
<div class="footer">© {{ date('Y') }} EMPLOYEE SYSTEME • All Rights Reserved</div>
</div>

<!-- RIGHT SIDE -->
<div class="right">
<h1>Welcome Back </h1>
<small>Login to access your <b>EMPLOYEE SYSTEME</b> dashboard.</small>

@if ($errors->any())
<div class="error-box">
<ul>
@foreach ($errors->all() as $error)
<li>{{ $error }}</li>
@endforeach
</ul>
</div>
@endif

<form method="POST" action="{{ route('login') }}">
@csrf
<div class="input-group">
<label>Email Address</label>
<div class="input-box">
<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
</svg>
<input type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="example@company.com">
</div>
</div>

<div class="input-group">
<label>Password</label>
<div class="input-box">
<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c1.657 0 3 1.343 3 3v1c0 1.657-1.343 3-3 3s-3-1.343-3-3v-1c0-1.657 1.343-3 3-3z" />
<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 11V8a5 5 0 00-10 0v3" />
</svg>
<input id="password" type="password" name="password" required placeholder="Enter your password">
<button type="button" class="toggle-password" onclick="togglePassword()">
<svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
</svg>
</button>
</div>
</div>

<div class="row">
<label class="remember">
<input type="checkbox" name="remember"> Remember me
</label>
@if (Route::has('password.request'))
<a class="forgot" href="{{ route('password.request') }}">Forgot password?</a>
@endif
</div>

<button type="submit">
<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4M10 17l5-5-5-5M15 12H3" />
</svg>
Login to System
</button>
</form>
</div>
</div>

<script>
function togglePassword() {
    let passwordInput = document.getElementById("password");
    let eyeIcon = document.getElementById("eyeIcon");
    if(passwordInput.type==="password"){
        passwordInput.type="text";
        eyeIcon.innerHTML=`
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3l18 18"/>
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.477 10.48a3 3 0 104.243 4.243"/>
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6.228 6.228A9.957 9.957 0 002.458 12C3.732 16.057 7.523 19 12 19c1.32 0 2.58-.255 3.728-.72"/>
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.88 9.88A3 3 0 0112 9c1.657 0 3 1.343 3 3 0 .61-.182 1.178-.494 1.652"/>
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.12 14.12A3 3 0 0112 15c-1.657 0-3-1.343-3-3 0-.61.182-1.178.494-1.652"/>
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.772 19.772A9.957 9.957 0 0021.542 12C20.268 7.943 16.477 5 12 5c-1.53 0-2.98.344-4.228.96"/>
        `;
    } else {
        passwordInput.type="password";
        eyeIcon.innerHTML=`
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
        `;
    }
}
</script>
</body>
</html>