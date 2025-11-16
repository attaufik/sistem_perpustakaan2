<!DOCTYPE html>
<html>
<head>
    <title>Welcome Email</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 20px auto;
            background-color: #ffffff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .header {
            background-color: #3498db;
            color: white;
            text-align: center;
            padding: 30px;
        }
        .content {
            padding: 30px;
        }
        .footer {
            background-color: #f1f1f1;
            text-align: center;
            padding: 20px;
            font-size: 12px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Selamat Datang di Aplikasi Kami!</h1>
        </div>
        <div class="content">
            <h2>Halo {{ $user->name }},</h2>
            <p>Email Anda: {{ $user->email }}</p>
            <p>Terima kasih telah bergabung dengan kami. Kami sangat senang Anda menjadi bagian dari komunitas kami.</p>
            <p>Jika Anda memiliki pertanyaan, jangan ragu untuk menghubungi kami.</p>
            <br>
            <p>Salam Hormat,</p>
            <p>Tim Kami</p>
        </div>
        <div class="footer">
            <p>&copy; {{ date('Y') }} Nama Aplikasi. Semua Hak Dilindungi.</p>
        </div>
    </div>
</body>
</html>