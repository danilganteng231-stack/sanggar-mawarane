<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Login Admin</title>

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

    background:#edf1f5;

}

.box{

    width:400px;

    background:white;

    padding:40px;

    border-radius:20px;

    box-shadow:0 5px 15px rgba(0,0,0,0.08);

}

h1{

    text-align:center;

    margin-bottom:30px;

}

input{

    width:100%;

    padding:15px;

    margin-bottom:20px;

    border:1px solid #ddd;

    border-radius:10px;

}

button{

    width:100%;

    padding:15px;

    border:none;

    border-radius:10px;

    background:#ff5757;

    color:white;

    font-size:18px;

}

</style>

</head>

<body>

<div class="box">

    <h1>Login Admin</h1>

    <form action="/admin/dashboard">

        <input type="text"
        placeholder="Username">

        <input type="password"
        placeholder="Password">

        <button type="submit">

            Login

        </button>

    </form>

</div>

</body>
</html>