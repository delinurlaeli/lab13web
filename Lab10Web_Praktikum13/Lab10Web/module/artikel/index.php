<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Artikel - Lab10Web</title>
    <style>
        body {
            font-family: system-ui, -apple-system, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 24px;
            color: #1f2937;
        }
        .container {
            max-width: 780px;
            margin: 0 auto;
            background: #fff;
            padding: 24px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
        }
        h2 { margin-top: 0; }
        label { display: block; font-weight: 600; margin-bottom: 6px; }
        input[type="search"] {
            width: 100%;
            box-sizing: border-box;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 14px;
        }
        #status { font-size: 13px; color: #64748b; margin: 10px 0 16px; }
        article {
            padding: 12px 0;
            border-bottom: 1px solid #e2e8f0;
        }
        article h3 { margin: 0 0 4px; font-size: 16px; }
        article p { margin: 0; font-size: 14px; color: #475569; }
        nav#pagination {
            margin-top: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        button {
            padding: 8px 14px;
            border: none;
            border-radius: 6px;
            background: #2563eb;
            color: #fff;
            cursor: pointer;
        }
        button:disabled {
            background: #cbd5e1;
            cursor: not-allowed;
        }
    </style>
</head>
<body>
    <section class="container">
        <h2>Daftar Artikel</h2>

        <label for="keyword">Cari artikel</label>
        <input
            type="search"
            id="keyword"
            placeholder="Ketik judul artikel..."
            autocomplete="off"
        >

        <p id="status" aria-live="polite"></p>
        <div id="article-list"></div>
        <nav id="pagination" aria-label="Navigasi halaman"></nav>
    </section>

    <script src="../../assets/js/artikel-list.js"></script>
</body>
</html>
