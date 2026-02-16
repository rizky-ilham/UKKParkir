<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Smart Parking</title>

<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;700;800&display=swap" rel="stylesheet">

<style>

/* RESET */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Manrope', sans-serif;
}

body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:
        radial-gradient(circle at 10% 20%, rgba(37,99,235,0.25), transparent 40%),
        radial-gradient(circle at 90% 80%, rgba(30,64,175,0.20), transparent 40%),
        linear-gradient(135deg,#eef2ff,#ffffff,#f8fafc);
    overflow:hidden;
}

/* MAIN CARD */
.wrapper{
    width:950px;
    height:560px;
    display:flex;
    border-radius:34px;
    background:rgba(255,255,255,0.75);
    backdrop-filter:blur(35px);
    box-shadow:
        0 50px 120px rgba(15,23,42,0.12),
        0 20px 50px rgba(15,23,42,0.08);
    overflow:hidden;
    position:relative;
    animation:fadeUp 0.9s ease;
}

/* animation */
@keyframes fadeUp{
    from{
        opacity:0;
        transform:translateY(50px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}

/* LEFT */
.left{
    flex:1;
    background:linear-gradient(160deg,#1e3a8a,#2563eb 60%,#3b82f6);
    color:white;
    padding:90px 80px;
    position:relative;
    display:flex;
    flex-direction:column;
    justify-content:center;
    overflow:hidden;
}

/* Decorative floating light */
.left::before{
    content:"";
    position:absolute;
    width:420px;
    height:420px;
    background:rgba(255,255,255,0.08);
    border-radius:50%;
    top:-120px;
    right:-120px;
    filter:blur(90px);
}

.left::after{
    content:"";
    position:absolute;
    width:300px;
    height:300px;
    background:rgba(255,255,255,0.06);
    border-radius:50%;
    bottom:-100px;
    left:-100px;
    filter:blur(90px);
}

/* Logo */
.logo-box{
    display:flex;
    align-items:center;
    margin-bottom:45px;
    z-index:2;
}

.logo-icon{
    width:80px;
    height:72px;
    border-radius:22px;
    background:white;
    display:flex;
    justify-content:center;
    align-items:center;
    font-size:34px;
    font-weight:800;
    color:#2563eb;
    margin-right:20px;
    box-shadow:0 20px 40px rgba(0,0,0,0.25);
}

.logo-text{
    font-size:28px;
    font-weight:800;
    letter-spacing:2px;
}

.left h1{
    font-size:34px;
    font-weight:800;
    line-height:1.3;
    margin-bottom:18px;
    z-index:2;
}

.left p{
    font-size:15px;
    max-width:340px;
    opacity:0.92;
    line-height:1.7;
    z-index:2;
}

/* RIGHT */
.right{
    flex:1;
    padding:100px 90px;
    display:flex;
    flex-direction:column;
    justify-content:center;
}

.right h2{
    font-size:28px;
    font-weight:800;
    color:#0f172a;
    margin-bottom:50px;
    position:relative;
}

/* FORM */
.form-group{
    margin-bottom:28px;
}

input{
    width:100%;
    padding:18px 22px;
    border-radius:18px;
    border:1px solid #e2e8f0;
    background:white;
    font-size:15px;
    transition:all 0.3s ease;
    outline:none;
}

input:focus{
    border-color:#2563eb;
    box-shadow:0 0 0 6px rgba(37,99,235,0.15);
    transform:translateY(-2px);
}

/* BUTTON */
button{
    width:100%;
    padding:18px;
    border-radius:18px;
    border:none;
    background:linear-gradient(90deg,#1e40af,#2563eb);
    color:white;
    font-weight:700;
    font-size:15px;
    cursor:pointer;
    transition:all 0.3s ease;
    letter-spacing:0.6px;
}

button:hover{
    transform:translateY(-4px);
    box-shadow:0 25px 50px rgba(37,99,235,0.40);
}

button:active{
    transform:scale(0.98);
}

/* ERROR */
.error-message{
    margin-top:18px;
    font-size:14px;
    color:#dc2626;
}

</style>
</head>
<body>

<div class="wrapper">

    <!-- LEFT -->
    <div class="left">

        <div class="logo-box">
            <div class="logo-icon">P</div>
            <div class="logo-text">SMART PARKING</div>
        </div>

    </div>

    <!-- RIGHT -->
    <div class="right">

        <h2>Login Smart Parking</h2>

        <form method="POST" action="/login">
            @csrf

            <div class="form-group">
                <input type="email" name="email" placeholder="Email address" required>
            </div>

            <div class="form-group">
                <input type="password" name="password" placeholder="Password" required>
            </div>

            <button type="submit">Login</button>
        </form>

        @if(session('error'))
            <p class="error-message">{{ session('error') }}</p>
        @endif

    </div>

</div>

</body>
</html>
