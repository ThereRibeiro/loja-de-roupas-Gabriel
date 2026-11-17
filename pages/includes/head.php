<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CLOTHING CO. - Loja de Roupas</title>
    <link href="https://jsdelivr.net" rel="stylesheet">
    <link href="https://jsdelivr.net" rel="stylesheet">
    <link href="https://googleapis.com" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Poppins', Arial, sans-serif;
        }

        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            background-color: #f4f4f6;
            color: #1a1a1a;
        }


        header {
            background-color: #111111;
            color: #ffffff;
            text-align: center;
            padding: 32px 16px;
            border-bottom: 1px solid #333;
        }

        header h1 {
            font-weight: 700;
            letter-spacing: 4px;
            margin-bottom: 4px;
        }

        header small {
            color: #aaaaaa;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-size: 0.75rem;
        }


        nav {
            background-color: #1c1c1c;
            padding: 16px;
            text-align: center;
        }

        nav a {
            display: block;
            color: #ffffff;
            text-decoration: none;
            font-weight: 500;
            padding: 8px 16px;
            margin: 4px auto;
            max-width: 240px;
            border-radius: 6px;
            transition: background 0.2s ease;
        }

        nav a:hover {
            background-color: #333333;
            color: #ffffff;
        }

        s main {
            flex: 1;
            max-width: 1100px;
            width: 100%;
            margin: 40px auto;
            padding: 0 20px;
        }

        main h2 {
            text-align: center;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 32px;
        }

        .row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 24px;
        }

        .card {
            background: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.12);
        }

        .img-vitrine-custom {
            width: 100%;
            height: 280px;
            object-fit: cover;
            background-color: #e9ecef;
        }

        .card-body {
            padding: 20px;
            text-align: center;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .badge {
            display: inline-block;
            background: #f0f0f0;
            color: #555;
            font-size: 0.75rem;
            padding: 4px 10px;
            border-radius: 20px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .card-title {
            font-size: 1.15rem;
            font-weight: 600;
            color: #111;
        }

        .text-success {
            color: #198754 !important;
            font-size: 1.25rem;
            font-weight: 700;
        }

        .btn-dark {
            background-color: #111111;
            color: #ffffff;
            border: none;
            padding: 12px;
            width: 100%;
            border-radius: 8px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            cursor: pointer;
            transition: background 0.2s ease;
        }

        .btn-dark:hover {
            background-color: #333333;
        }

        footer {
            background-color: #111111;
            color: #aaaaaa;
            text-align: center;
            padding: 20px;
            margin-top: 40px;
            font-size: 0.85rem;
        }
    </style>
</head>

<body>