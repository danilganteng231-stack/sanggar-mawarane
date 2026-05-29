<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Login</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Poppins,sans-serif;
}

body{

    width:100%;
    height:100vh;

    display:flex;
    justify-content:center;
    align-items:center;

    background:#000;
    color:#f7f7f7;

}

.box{

    width:clamp(300px,90%,400px);
    background:#121212;
    color:#f7f7f7;
    padding:40px;
    border-radius:20px;
    box-shadow:0 5px 15px rgba(0,0,0,0.4);

}

h1{

    text-align:center;
    margin-bottom:30px;
    color:#fff;

}

input{

    width:100%;
    padding:15px;
    margin-bottom:20px;
    border:1px solid #333;
    border-radius:10px;
    background:#181818;
    color:#f7f7f7;
}

button{

    width:100%;
    padding:15px;
    border:none;
    border-radius:10px;
    background:#ff5757;
    color:white;
    font-size:18px;
    cursor:pointer;
}

button:hover{
    background:#e04f4f;
}

.error-box{
    margin-bottom:20px;
    padding:15px;
    border:1px solid #ff4d4d;
    background:#ffe5e5;
    border-radius:10px;
    color:#a70000;
}

@media(max-width:620px){
    .box{
        padding:28px;
    }
    input, button{
        font-size:16px;
    }
}

</style>

</head>

<body>

<div class="box">

    <h1>Login Admin</h1>

    @if ($errors->any())
        <div class="error-box">
            {{ $errors->first() }}
        </div>
    @endif

    @if (session('error'))
        <div class="error-box">
            {{ session('error') }}
        </div>
    @endif

    <form action="/admin/login" method="POST">
        @csrf
        <input type="text" name="username" value="{{ old('username') }}" placeholder="Username" autocomplete="username" required>
        <input type="password" name="password" placeholder="Password" autocomplete="current-password" required>
        <button type="submit">Login</button>
    </form>

</div>

</body>
</html>