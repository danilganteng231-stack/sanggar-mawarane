<link rel="stylesheet" href="css/navbar.css">/* NAVBAR FIX */
.navbar{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:70px;

    display:flex;
    justify-content:space-between;
    align-items:center;

    padding:0 10%;

    background:rgba(0,0,0,0.6);
    backdrop-filter:blur(8px);

    z-index:1000;
}

/* LOGO */
.logo{
    color:white;
    font-weight:bold;
    font-size:20px;
}

/* MENU */
.menu{
    display:flex;
    gap:20px;
}

.menu a{
    color:white;
    text-decoration:none;
}

.login-btn{
    background:#ff4d4d;
    padding:8px 15px;
    border-radius:6px;
}