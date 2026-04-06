<!DOCTYPE html>
<html lang="mn">
<head>
    <meta charset="UTF-8">
    <title>Их Засаг Их Сургууль - Инженерийн Алба</title>
    <style>
        /* Арын зураг */
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: url('IT.jpg') no-repeat center center fixed;
            background-size: cover;
            color: #fff;
        }

        /* Header */
        header {
            background: linear-gradient(to right, rgba(0,64,128,0.85), rgba(0,115,230,0.85));
            color: white;
            padding: 25px;
            position: relative;
            text-align: center;
        }
        header h1 {
            margin: 0;
            font-size: 2em;
            letter-spacing: 2px;
        }

        /* Нэвтрэх товч */
        .login-btn {
            position: absolute;
            top: 25px;
            right: 25px;
        }
        .login-btn a {
            text-decoration: none;
            color: white;
            background-color: rgba(255, 215, 0, 0.9);
            padding: 10px 20px;
            border-radius: 25px;
            font-weight: bold;
            transition: 0.3s;
        }
        .login-btn a:hover {
            background-color: rgba(255, 200, 0, 1);
            color: black;
        }

        /* Content */
        .content {
            max-width: 1100px;
            margin: 40px auto;
            padding: 30px;
            background-color: rgba(0, 0, 0, 0.65);
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.6);
            line-height: 1.8;
        }

        h2 {
            color: #ffdd00;
            margin-bottom: 15px;
            text-align: center;
            font-size: 1.8em;
            border-bottom: 2px solid #ffdd00;
            display: inline-block;
            padding-bottom: 5px;
        }

        p {
            font-size: 1.1em;
            text-align: justify;
        }

        ul {
            list-style-type: none;
            padding: 0;
        }
        ul li {
            background: rgba(255,255,255,0.1);
            margin: 10px 0;
            padding: 12px 18px;
            border-radius: 8px;
            font-size: 1.05em;
            transition: 0.3s;
        }
        ul li:hover {
            background: rgba(255,215,0,0.3);
            transform: translateX(8px);
        }

        /* Footer */
        footer {
            text-align: center;
            padding: 20px;
            background-color: rgba(0,64,128,0.8);
            color: white;
            margin-top: 40px;
            font-size: 0.95em;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <h1>Их Засаг Их Сургууль - Инженерийн Алба</h1>
        <div class="login-btn">
            <a href="login.php">Нэвтрэх</a>
        </div>
    </header>

    <!-- Content -->
    <div class="content">
        <h2>Инженерийн албаны тухай</h2>
        <p>
            Инженерийн алба нь Их Засаг Их Сургуулийн дотоодын техник, технологийн үйл ажиллагааг 
            хариуцан ажилладаг чухал нэгж юм. Бид сургалтын орчин, лаборатори, тоног төхөөрөмжийн хэвийн 
            ажиллагааг хангаж, шинэчлэлт засварын ажлыг цаг тухайд нь хийдэг.
        </p>

        <h2>Үйл ажиллагааны чиглэлүүд</h2>
        <ul>
            <li>Сургалтын зориулалттай техник, тоног төхөөрөмжийн бүрэн бүтэн байдлыг хангах</li>
            <li>Лаборатори, сервер, компьютерийн ангиудын техник хангамжийг шинэчлэх</li>
            <li>Цахилгаан, сүлжээ болон интернетийн найдвартай ажиллагааг хангах</li>
            <li>Шинэ тоног төхөөрөмжийн угсралт, суурилуулалт, тохиргоо хийх</li>
            <li>Хөрөнгийн бүртгэл, ашиглалт, засвар үйлчилгээний тайлан гаргах</li>
        </ul>

        <h2>Манай зорилго</h2>
        <p>
            Сургалтын үйл ажиллагаа тасралтгүй, орчин үеийн дэвшилтэт технологийн шийдлээр хангагдсан 
            орчинд явагдахад хувь нэмэр оруулах нь бидний эрхэм зорилго юм.
        </p>
    </div>

    <!-- Footer -->
    <footer>
        &copy; 2025 Их Засаг Их Сургууль - Инженерийн Алба. Бүх эрх хуулиар хамгаалагдсан.
    </footer>
</body>
</html>
