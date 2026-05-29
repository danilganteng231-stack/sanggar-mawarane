<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Sanggar Mawa Rane</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Poppins',sans-serif;
        }

        body{
            background: radial-gradient(circle at top left, rgba(59,130,246,0.16), transparent 32%),
                        linear-gradient(180deg, #f8fafc 0%, #e8eff7 100%);
            min-height:100vh;
            overflow-x:hidden;
            color:#111827;
        }

        .wrapper{
            display:flex;
            width:100%;
            min-height:100vh;
        }

        /* SIDEBAR */

        .sidebar{
            width:300px;
            background: radial-gradient(circle at top left, #0f172a 0%, #111827 100%);
            color:#f8fafc;
            min-height:100vh;
            position:fixed;
            left:0;
            top:0;
            padding:38px 26px;
            display:flex;
            flex-direction:column;
            justify-content:space-between;
            gap:30px;
            border-right:1px solid rgba(148,163,184,0.12);
            box-shadow:8px 0 40px rgba(15,23,42,0.2);
            z-index:999;
        }

        .logo{
            font-size:2rem;
            font-weight:800;
            letter-spacing:0.4em;
            text-transform:uppercase;
            line-height:1.1;
        }

        .menu{
            display:flex;
            flex-direction:column;
            gap:14px;
        }

        .menu a{
            text-decoration:none;
            color:#e2e8f0;
            padding:16px 18px;
            border-radius:16px;
            font-size:1rem;
            font-weight:600;
            transition:0.25s ease;
            display:flex;
            align-items:center;
            gap:14px;
            background:rgba(255,255,255,0.04);
            border:1px solid transparent;
        }

        .menu a:hover{
            background:rgba(255,255,255,0.08);
            border-color:rgba(255,255,255,0.12);
        }

        .menu a.active{
            background:linear-gradient(135deg, rgba(37,99,235,0.16), rgba(59,130,246,0.08));
            border-color:rgba(37,99,235,0.24);
            color:#eff6ff;
        }

        .logout a{
            text-decoration:none;
            background:linear-gradient(135deg,#ef4444,#fb7185);
            color:white;
            padding:16px 18px;
            border-radius:18px;
            display:block;
            text-align:center;
            font-weight:700;
            font-size:1rem;
            transition:0.25s ease;
        }

        .logout a:hover{
            transform:translateY(-1px);
            box-shadow:0 18px 30px rgba(239,68,68,0.22);
        }

        /* CONTENT */

        .content{
            margin-left:300px;
            width:calc(100% - 300px);
            min-height:100vh;
            overflow-y:auto;
            padding:44px 42px 60px;
        }

        .content::-webkit-scrollbar{
            width:10px;
        }

        .content::-webkit-scrollbar-thumb{
            background:rgba(148,163,184,0.45);
            border-radius:12px;
        }

        .content::-webkit-scrollbar-track{
            background:transparent;
        }

        /* CARD */

        .card{
            background:rgba(255,255,255,0.92);
            border-radius:32px;
            padding:32px;
            box-shadow:0 24px 50px rgba(15,23,42,0.08);
            margin-bottom:32px;
            border:1px solid rgba(148,163,184,0.16);
            backdrop-filter:blur(10px);
            display:flex;
            flex-direction:column;
            min-height:420px;
        }

        .card-footer{
            display:flex;
            gap:12px;
            flex-wrap:wrap;
            margin-top:auto;
        }

        .tag-pill{
            display:inline-flex;
            padding:8px 14px;
            border-radius:999px;
            background:rgba(148,163,184,0.14);
            color:#374151;
            font-size:0.9rem;
            font-weight:700;
            margin-top:18px;
        }

        h1{
            font-size:2.8rem;
            color:#0f172a;
            margin-bottom:12px;
            line-height:1.05;
        }

        p{
            color:#475569;
            line-height:1.8;
        }

        /* BUTTON */

        .btn,
        .add-btn,
        .admin-action-btn,
        .btn-save,
        .btn-edit,
        .btn-delete,
        .btn-back,
        .btn.back,
        .edit-btn,
        .delete-btn{
            border:none;
            padding:14px 22px;
            border-radius:16px;
            text-decoration:none;
            font-size:0.95rem;
            font-weight:700;
            cursor:pointer;
            transition:transform .2s ease, box-shadow .2s ease, background-color .2s ease, color .2s ease, border-color .2s ease;
            display:inline-flex;
            align-items:center;
            justify-content:center;
            gap:10px;
            min-height:46px;
            letter-spacing:0.01em;
            background:#e5e7eb;
            color:#111827;
            border:1px solid #d1d5db;
            box-shadow:0 10px 24px rgba(15,23,42,0.06);
        }

        .btn:focus,
        .btn:hover,
        .add-btn:hover,
        .admin-action-btn:hover,
        .btn-save:hover,
        .btn-edit:hover,
        .btn-delete:hover,
        .btn-back:hover,
        .edit-btn:hover,
        .delete-btn:hover{
            transform:translateY(-1px);
            background:#d1d5db;
            border-color:#cbd5e1;
        }

        .btn.save,
        .btn.back{
            background:#e5e7eb !important;
            color:#111827 !important;
            border-color:#d1d5db !important;
        }

        .btn.save:hover,
        .btn.back:hover{
            background:#d1d5db !important;
            border-color:#cbd5e1 !important;
        }

        .logout a{
            background:#f3f4f6;
            color:#111827;
            border:1px solid #d1d5db;
            box-shadow:0 10px 24px rgba(15,23,42,0.06);
        }

        .logout a:hover{
            transform:translateY(-1px);
            background:#e2e8f0;
            border-color:#cbd5e1;
            box-shadow:0 12px 28px rgba(15,23,42,0.08);
        }

        .admin-page{
            width:100%;
            max-width:1120px;
            margin:0 auto;
            padding:0 20px;
        }

        .admin-form-shell{
            width:100%;
            display:flex;
            justify-content:center;
            padding:0 20px 20px;
        }

        .admin-form-header{
            display:flex;
            justify-content:space-between;
            align-items:flex-start;
            gap:20px;
            flex-wrap:wrap;
            margin-bottom:32px;
            padding-bottom:18px;
            border-bottom:1px solid rgba(148,163,184,0.14);
        }

        .admin-form-card{
            width:100%;
            max-width:760px;
            margin:0 auto;
            background:linear-gradient(180deg, #ffffff 0%, #f8fbff 100%);
            border-radius:32px;
            padding:36px 34px;
            box-shadow:0 28px 80px rgba(15,23,42,0.12);
            border:1px solid rgba(148,163,184,0.16);
        }

        .form-grid{
            display:grid;
            grid-template-columns:repeat(2,minmax(0,1fr));
            gap:24px;
            margin-bottom:22px;
        }

        .form-grid .form-group:nth-child(n+3){
            grid-column:1 / -1;
        }

        input[type="file"]{
            padding:14px 16px;
            border-radius:14px;
            border:1px solid rgba(148,163,184,0.28);
            background:#f3f4f6;
            color:#111827;
            cursor:pointer;
        }

        .admin-page-title{
            font-size:clamp(2rem,2.8vw,2.8rem);
            margin-bottom:10px;
            color:#111827;
        }

        .admin-page-subtitle{
            color:#475569;
            max-width:760px;
            line-height:1.75;
        }

        .admin-form-card-intro{
            margin-bottom:24px;
            padding-bottom:12px;
            border-bottom:1px solid rgba(148,163,184,0.16);
        }

        .admin-form-card-intro h2{
            font-size:1.4rem;
            margin-bottom:8px;
            color:#0f172a;
        }

        .admin-form-card-intro p{
            color:#64748b;
            line-height:1.7;
            margin:0;
        }

        .form-group{
            display:flex;
            flex-direction:column;
            gap:10px;
            margin-bottom:22px;
        }

        .form-group label{
            display:block;
            margin-bottom:10px;
            font-weight:700;
            color:#0f172a;
            letter-spacing:0.01em;
        }

        .error-list{
            background:#f8fafc;
            border:1px solid rgba(148,163,184,0.24);
            border-radius:18px;
            padding:18px 20px;
            margin-bottom:24px;
            color:#0f172a;
        }

        .error-list ul{
            margin:0;
            padding-left:18px;
        }

        .error-list li{
            margin-bottom:8px;
            color:#334155;
        }

        .form-actions{
            display:flex;
            gap:14px;
            flex-wrap:wrap;
            align-items:center;
            justify-content:flex-end;
            margin-top:12px;
        }

        .admin-action-btn,
        .add-btn,
        .edit-btn,
        .delete-btn,
        .btn,
        .btn.save,
        .btn.back,
        .btn-edit,
        .btn-delete,
        .btn-back,
        .btn-save{
            background:#e5e7eb !important;
            color:#111827 !important;
            border:1px solid #d1d5db !important;
            padding:14px 22px;
            border-radius:16px;
            display:inline-flex;
            align-items:center;
            justify-content:center;
            text-decoration:none;
            font-size:0.95rem;
            font-weight:700;
            cursor:pointer;
            transition:transform .2s ease, box-shadow .2s ease, background-color .2s ease, color .2s ease, border-color .2s ease;
            gap:10px;
            min-height:46px;
            box-shadow:0 10px 24px rgba(15,23,42,0.06) !important;
        }

        .admin-action-btn{
            padding:14px 22px;
        }

        .admin-action-btn:hover,
        .add-btn:hover,
        .edit-btn:hover,
        .delete-btn:hover,
        .btn:hover,
        .btn.save:hover,
        .btn.back:hover,
        .btn-edit:hover,
        .btn-delete:hover,
        .btn-back:hover,
        .btn-save:hover{
            transform:translateY(-1px);
            background:#d1d5db !important;
            border-color:#cbd5e1 !important;
            color:#111827 !important;
        }

        .admin-page-header{
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:20px;
            flex-wrap:wrap;
            margin-bottom:30px;
            padding-bottom:18px;
            border-bottom:1px solid rgba(148,163,184,0.14);
        }

        .alert-success{
            background:#ecfdf5;
            border:1px solid #a7f3d0;
            color:#166534;
            padding:16px 18px;
            border-radius:18px;
            margin-bottom:24px;
            box-shadow:0 12px 30px rgba(16,185,129,0.08);
        }

        .empty-card{
            background:#f8fafc;
            border:1px dashed rgba(148,163,184,0.4);
            border-radius:24px;
            padding:28px;
            color:#475569;
            text-align:center;
            font-weight:700;
        }

        .image-preview{
            margin-top:16px;
            border-radius:22px;
            overflow:hidden;
            border:1px solid rgba(148,163,184,0.22);
        }

        .image-preview img{
            width:100%;
            display:block;
            object-fit:cover;
            max-height:320px;
        }

        .cards{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
            gap:24px;
            align-items:stretch;
        }

        .card{
            display:flex;
            flex-direction:column;
            height:100%;
        }

        .card img{
            width:100%;
            border-radius:22px;
            object-fit:cover;
            max-height:280px;
            margin-bottom:20px;
            display:block;
        }

        .card h2{
            font-size:1.5rem;
            margin-bottom:10px;
            color:#111827;
        }

        .card p{
            color:#475569;
            line-height:1.8;
            margin-bottom:14px;
            min-height:calc(1.8em * 4);
        }

        .card-footer{
            margin-top:auto;
            display:flex;
            gap:12px;
            flex-wrap:wrap;
        }

        .read-more{
            color:#2563eb;
            font-weight:700;
            display:inline-block;
            margin-bottom:12px;
        }

        .tag-pill{
            display:inline-flex;
            padding:8px 14px;
            border-radius:999px;
            background:rgba(148,163,184,0.14);
            color:#374151;
            font-size:0.9rem;
            font-weight:700;
            margin-bottom:18px;
        }

        .card-footer a,
        .card-footer button{
            min-width:110px;
            min-height:44px;
            transition:transform .2s ease, box-shadow .2s ease, background-color .2s ease, border-color .2s ease;
        }

        .add-btn,
        .edit-btn,
        .delete-btn{
            padding:12px 20px;
            border-radius:14px;
            display:inline-flex;
            align-items:center;
            justify-content:center;
            font-weight:700;
            text-decoration:none;
        }

        /* FORM */

        input,
        textarea{
            width:100%;
            padding:18px;
            border-radius:20px;
            border:1px solid rgba(148,163,184,0.28);
            background:#f8fafc;
            font-size:1rem;
            margin-top:10px;
            margin-bottom:25px;
            outline:none;
            transition:border-color .2s ease, box-shadow .2s ease;
        }

        input:focus,
        textarea:focus{
            border-color:#2563eb;
            box-shadow:0 0 0 4px rgba(37,99,235,0.12);
        }

        textarea{
            min-height:180px;
            resize:none;
        }

        /* DASHBOARD */

        .dashboard-header{
            display:flex;
            justify-content:space-between;
            align-items:flex-start;
            gap:28px;
            flex-wrap:wrap;
            margin-bottom:30px;
        }

        .dashboard-title{
            max-width:720px;
        }

        .dashboard-title h1{
            margin-bottom:14px;
            font-size:clamp(2.4rem,3.4vw,3.5rem);
        }

        .dashboard-title p{
            font-size:1rem;
            color:#475569;
            line-height:1.75;
        }

        .dashboard-grid{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(240px,1fr));
            gap:24px;
            align-items:stretch;
        }

        .stat-card{
            background:white;
            border:1px solid rgba(37,99,235,0.12);
            border-radius:28px;
            padding:28px;
            box-shadow:0 22px 48px rgba(15,23,42,0.09);
            display:flex;
            flex-direction:column;
            gap:16px;
            min-height:240px;
        }

        .stat-card .stat-label{
            color:#64748b;
            font-size:0.95rem;
            letter-spacing:0.04em;
            text-transform:uppercase;
            font-weight:700;
        }

        .stat-card strong{
            color:#1d4ed8;
            font-size:3.4rem;
            line-height:1;
        }

        .stat-card p{
            color:#475569;
            line-height:1.8;
            margin-bottom:16px;
        }

        .stat-card a{
            align-self:flex-start;
            padding:13px 24px;
            background:linear-gradient(135deg,#2563eb,#3b82f6);
            color:white;
            border-radius:999px;
            text-decoration:none;
            font-weight:700;
            box-shadow:0 16px 32px rgba(37,99,235,0.18);
        }

        .stat-card.accent{
            background:linear-gradient(180deg,#eff6ff,#ffffff);
            border-color:rgba(59,130,246,0.24);
        }

        @media(max-width:900px){
            body{
                overflow:auto;
            }

            .wrapper{
                flex-direction:column;
                min-height:auto;
            }

            .sidebar{
                position:relative;
                width:100%;
                height:auto;
                padding:24px 20px;
                min-height:auto;
                border-right:none;
                border-radius:0 0 24px 24px;
                box-shadow:0 20px 40px rgba(15,23,42,0.12);
            }

            .menu{
                flex-direction:row;
                flex-wrap:wrap;
                gap:10px;
                justify-content:center;
            }

            .menu a{
                flex:1 1 calc(50% - 10px);
                min-width:140px;
                white-space:nowrap;
                padding:14px 16px;
                font-size:0.95rem;
            }

            .logout a{
                width:100%;
            }

            .content{
                margin-left:0;
                width:100%;
                padding:28px 20px 40px;
            }

            .form-grid{
                grid-template-columns:1fr;
            }

            .form-actions{
                justify-content:flex-start;
                width:100%;
            }
        }

        @media(max-width:640px){
            .menu a{
                flex:1 1 100%;
            }

            .dashboard-header{
                gap:18px;
            }

            .content{
                padding:20px 16px 32px;
            }

            .card,
            .admin-form-card{
                padding:24px;
            }

            .stat-card{
                padding:24px;
            }

            .btn,
            .add-btn,
            .admin-action-btn,
            .btn-back,
            .edit-btn,
            .delete-btn{
                width:100%;
            }

            .card-footer{
                flex-direction:column;
                gap:14px;
            }

            .card-footer a{
                width:100%;
                flex:1 1 100%;
            }

            .form-actions{
                flex-direction:column;
                width:100%;
            }
        }

        /* Additional responsive fixes to ensure consistent heights and alignment */
        @media (max-width:900px){
            .form-grid{
                grid-template-columns:1fr !important;
            }
            .admin-form-card{
                padding:24px !important;
            }
            .cards{
                grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
                align-items:stretch;
            }
            .card{
                min-height:auto;
            }
        }

        @media (max-width:480px){
            .card{
                padding:20px;
                min-height:auto;
            }
            .btn,
            .add-btn,
            .edit-btn,
            .delete-btn,
            .admin-action-btn{
                width:100% !important;
            }
            input,
            textarea{
                padding:12px !important;
            }
            .admin-page-title{
                font-size:1.6rem !important;
            }
            .admin-page-subtitle{
                font-size:0.95rem !important;
            }
        }

    </style>

</head>
<body>

<div class="wrapper">

    <!-- SIDEBAR -->

    <div class="sidebar">

        <div>

            <div class="logo">
                MAWA RANE
            </div>

            <div class="menu">

                <a href="{{ url('/admin/dashboard') }}">
                    🏠 Dashboard
                </a>

                <a href="{{ url('/admin/kegiatans') }}">
                    📄 Kegiatan
                </a>

                <a href="{{ url('/admin/galeris') }}">
                    🖼️ Galeri
                </a>

                <a href="{{ url('/admin/layanans') }}">
                    💼 Layanan
                </a>

                <a href="{{ url('/admin/setting') }}">
                    🎨 Background
                </a>

            </div>

        </div>

        <div class="logout">

            <a href="{{ url('/logout') }}">
                Logout
            </a>

        </div>

    </div>

    <!-- CONTENT -->

    <div class="content">

        @yield('content')

    </div>

</div>

</body>
</html>