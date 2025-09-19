<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kartu Profil</title>
    <!-- Import Google Fonts Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background: linear-gradient(135deg, #5a189a, #9d4edd, #c77dff);
            font-family: 'Poppins', sans-serif;
        }

        .card {
            width: 300px;
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.25);
            text-align: left;
            padding: 20px;
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-10px) scale(1.05);
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.3);
        }

        .card img {
            width: 110px;
            height: 110px;
            border-radius: 50%;
            border: 4px solid #7b2cbf;
            object-fit: cover;
            display: block;
            margin: 0 auto;
            transition: transform 0.3s ease, border-color 0.3s ease;
        }

        .card img:hover {
            transform: rotate(5deg) scale(1.1);
            border-color: #c77dff;
        }

        .card h2 {
            text-align: center;
            color: #5a189a;
            margin: 15px 0 10px;
            font-size: 1.4em;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .info {
            margin-top: 20px;
        }

        .info div {
            background: #f3e9ff;
            padding: 12px;
            margin: 10px 0;
            border-left: 6px solid #7b2cbf;
            border-radius: 8px;
            font-weight: 600;
            color: #3c096c;
            transition: background 0.3s ease, transform 0.3s ease;
        }

        .info div:hover {
            background: #e0c3fc;
            transform: translateX(5px);
        }
    </style>
</head>

<body>
    <div class="card">
        <img src="{{ asset('images/profile.jpg') }}" alt="Foto Profil">
        <h2>Profil Mahasiswa</h2>

        <div class="info">
            <div>Nama: {{ $Nama }}</div>
            <div>Kelas: {{ $Kelas }}</div>
            <div>NPM: {{ $Npm }}</div>
        </div>
    </div>
</body>

</html>