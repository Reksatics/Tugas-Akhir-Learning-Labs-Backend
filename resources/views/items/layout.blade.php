<!DOCTYPE html>
<html>
<head>
    <title>Inventaris Pendakian</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body { font-family:'Poppins',sans-serif; background:#f5f5f5; }
        .container { margin-top:50px; }
        .logo { display:flex; align-items:center; gap:10px; margin-bottom:30px; }
        .logo img { width:50px; height:50px; }
        .logo h1 { font-size:28px; font-weight:700; color:#007bff; }

        
        .info-boxes { display:flex; gap:15px; margin-bottom:20px; }
        .info-box { flex:1; padding:20px; border-radius:12px; text-align:center; background:#007bff; color:white;
                    transition: transform 0.3s ease, box-shadow 0.3s ease, background 0.3s; cursor:pointer;
                    box-shadow: 0 5px 15px rgba(0,0,0,0.2);}
        .info-box:hover { transform: translateY(-8px); box-shadow:0 20px 30px rgba(0,0,0,0.3); background:#00c6ff;}
        .info-box h5 { font-weight:600; margin-bottom:10px; }
        .info-box p { font-size:24px; font-weight:700; margin:0; }

       
        .card { border-radius:15px; box-shadow:0 8px 25px rgba(0,0,0,0.1); transition: transform 0.3s; }
        .card:hover { transform: translateY(-5px); }

        
        .btn-primary { background: linear-gradient(90deg, #00c6ff, #0072ff); color:white; transition: all 0.3s; }
        .btn-primary:hover { transform: scale(1.1); box-shadow:0 8px 20px rgba(0,0,0,0.3); }
        .btn-warning { background: linear-gradient(90deg, #ffe259, #ffa751); color:black; }
        .btn-danger { background: linear-gradient(90deg, #ff416c, #ff4b2b); }

        table tr:hover { background:#e9ecef; }
    </style>
</head>
<body>
<div class="container">
    <div class="logo">
        <img src="https://img.icons8.com/ios-filled/50/mountain.png" alt="Logo">
        <h1>Inventaris Pendakian</h1>
    </div>
    @yield('content')
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
