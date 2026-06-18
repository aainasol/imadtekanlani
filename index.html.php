<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Happy Birthday Imad</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        :root {
            --bg-color: #faf5f5;
            --card-bg: #ffffff;
            --primary-pink: #f2bec6;
            --dark-pink: #d9919c;
            --text-dark: #3a3535;
            --text-muted: #7d7274;
            --sage-green: #e1ebdf;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background-color: var(--bg-color);
            color: var(--text-dark);
            font-family: 'Plus Jakarta Sans', sans-serif;
            padding: 20px 15px;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            min-height: 100vh;
            background-image: radial-gradient(#ebd3d6 1.2px, transparent 1.2px);
            background-size: 20px 20px;
        }

        .grid-layout {
            max-width: 450px; /* Dioptimumkan khas untuk skrin phone */
            width: 100%;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .aesthetic-card {
            background-color: var(--card-bg);
            border: 1px solid rgba(217, 145, 156, 0.2);
            border-radius: 16px;
            padding: 30px 20px;
            box-shadow: 0 4px 15px rgba(217, 145, 156, 0.04);
            position: relative;
            transition: all 0.3s ease;
            width: 100%;
        }

        /* Polaroid Section */
        .polaroid-section {
            text-align: center;
            background: #fff;
            padding: 12px 12px 25px 12px;
            border: 1px solid #ebd3d6;
            border-radius: 4px; /* Lebih petak untuk gaya klasik/minimal */
            width: 100%;
            margin: 20px 0;
            box-shadow: 0 2px 8px rgba(0,0,0,0.02);
        }

        .polaroid-frame {
            width: 100%;
            aspect-ratio: 1015 / 720; 
            overflow: hidden;
            background-color: #f7f3f3;
            border-radius: 2px;
        }

        .polaroid-frame img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .polaroid-caption {
            font-family: 'Playfair Display', serif;
            font-style: italic;
            font-size: 1.1rem;
            color: var(--text-muted);
            margin-top: 12px;
        }

        h1 {
            font-family: 'Playfair Display', serif;
            font-size: 2.2rem; 
            font-weight: 500;
            color: var(--text-dark);
            margin-bottom: 6px;
            line-height: 1.2;
        }

        .serif-text {
            font-family: 'Playfair Display', serif;
            font-size: 1.3rem;
            font-style: italic;
            color: var(--dark-pink);
            margin-bottom: 15px;
        }

        h2 {
            font-family: 'Playfair Display', serif;
            font-size: 1.6rem;
            font-weight: 500;
            margin-bottom: 12px;
            color: var(--dark-pink);
        }

        p {
            font-size: 0.95rem; 
            line-height: 1.6;
            color: var(--text-muted);
            margin-bottom: 12px;
        }

        .flower-icon {
            color: var(--primary-pink);
            margin-right: 8px;
            font-size: 0.95rem;
        }

        .step-hidden {
            display: none;
            animation: fadeIn 0.5s ease forwards;
        }

        .dating-card {
            background-color: #fffafb;
            border: 1px dashed var(--primary-pink);
            text-align: center;
        }

        .date-badge {
            display: inline-block;
            background-color: var(--primary-pink);
            color: #fff;
            padding: 5px 16px;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 600;
            margin: 10px 0 15px 0;
            letter-spacing: 0.5px;
        }

        .button-group {
            display: flex;
            justify-content: center;
            gap: 12px;
            margin-top: 10px;
        }

        .btn {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 500;
            font-size: 0.88rem;
            padding: 10px 24px;
            border-radius: 50px;
            cursor: pointer;
            transition: all 0.2s ease;
            border: none;
            flex: 1;
            max-width: 140px;
        }

        .btn-yes {
            background-color: var(--dark-pink);
            color: white;
        }

        .btn-no {
            background-color: transparent;
            color: var(--text-muted);
            border: 1px solid rgba(125, 114, 116, 0.25);
        }

        /* Kotak Akhir Sage Green (Minimalist Edition) */
        .final-gift-card {
            background-color: var(--sage-green);
            border: none;
            color: #3b5239;
            text-align: center;
        }

        .final-gift-card h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.7rem;
            font-weight: 500;
            margin-bottom: 12px;
            color: #2b3d29;
        }

        .info-box {
            background: rgba(255, 255, 255, 0.4);
            padding: 18px;
            border-radius: 12px;
            margin: 15px 0;
            text-align: left;
            border: 1px solid rgba(108, 140, 104, 0.15);
        }

        .info-item {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 0.95rem;
            font-weight: 500;
            color: #2b3d29;
            margin-bottom: 12px;
        }
        
        .info-item:last-child {
            margin-bottom: 0;
        }

        .info-item i {
            color: #6c8c68;
            font-size: 1rem;
            width: 18px;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

    <div class="grid-layout">
        
        <div class="aesthetic-card">
            <h1>For my favorite human.</h1>
            <p class="serif-text">Happy Birthday, Imad.</p>
            
            <div class="polaroid-section">
                <div class="polaroid-frame">
                    <img src="imad.jpeg" alt="Our Pic">
                </div>
                <div class="polaroid-caption">Aina & Imad comel.</div>
            </div>

            <h2><i class="fa-solid fa-feather-pointed flower-icon"></i>My Wish for You</h2>
            <p>Happy birthday Imad,</p>
            <p>Thank you sebab hadir dalam hidup aina. This is our 482 days. Aina doakan semoga imad dapat capai semua impian dan doa-doa imad dimakbulkan. Semoga imad panjang umur dan sihat walafiat.</p>
            <p>Thanks sebab selalu sabar dengan aina, usahakan future kita, selalu ajak aina jalan-jalan, belanja aina makan or any stuff and spend masa despite your busy time. Semoga imad dikelilingi org baik dan dijauhkan dari manusia yang pengkhianat.</p>
            <p>Terima kasih selalu ada time aina susah and usahakan kebahagiaan aina. You are the best for me, for your siblings and parents. Imad lelaki hebat, i love you so much.</p>
        </div>

        <div class="aesthetic-card" id="question1Card" style="text-align: center;">
            <h2><i class="fa-solid fa-gift flower-icon"></i>Aina ada surprise</h2>
            <p>Aina ada 2 hadiahh nak bagi sempena birthday imad ni. Nak ke Tak?</p>
            
            <div class="button-group">
                <button class="btn btn-yes" onclick="chooseNak()">Nak</button>
                <button class="btn btn-no" onclick="merajukHadiah()">Tak nak</button>
            </div>
        </div>

        <div class="aesthetic-card dating-card step-hidden" id="datingCard">
            <h2><i class="fa-solid fa-calendar-days flower-icon"></i>Eh, tapi ada syaratnyaa</h2>
            <p>Kalau nak hadiah tu, kite kena gi <strong>dating</strong> dulu baru boleh dapat. Hahaha.</p>
            <span class="date-badge">SABTU INI • 20 JUN 2026</span>
            <p>Sudi ke dok sudi ni?</p>
            
            <div class="button-group">
                <button class="btn btn-yes" onclick="chooseSudi()">Sudi sangat</button>
                <button class="btn btn-no" onclick="merajukDating()">Tak sudi</button>
            </div>
        </div>

        <div class="aesthetic-card final-gift-card step-hidden" id="finalGiftCard">
            <h3>Yeayy imad nakk!</h3>
            <p style="font-size: 0.9rem; color: #4a6348;">Please freekan time imad untuk ni :</p>
            
            <div class="info-box">
                <div class="info-item">
                    <i class="fa-regular fa-calendar"></i>
                    <span>TARIKH: Sabtu, 20 Jun 2026</span>
                </div>
                <div class="info-item">
                    <i class="fa-regular fa-clock"></i>
                    <span>MASA: 2.30 PM</span>
                </div>
                <div class="info-item">
                    <i class="fa-solid fa-umbrella-beach"></i>
                    <span>TEMPAT: Pantai</span>
                </div>
            </div>
            
            <p style="font-size: 0.9rem; color: #4a6348; font-style: italic; margin-top: 10px;">
                "Pasal 2 hadiah tu, tunggu masa kita jumpa baru imad akan tahu. Secret werkk."
            </p>
            <p style="margin-top: 15px; font-weight: 600; color: #2b3d29;">Kalau imad dok free time ni, bincang tepi. Can't wait to see you.</p>
        </div>

    </div>

    <script>
        function chooseNak() {
            const datingSection = document.getElementById('datingCard');
            datingSection.style.display = 'block';
            setTimeout(() => {
                datingSection.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }, 100);
        }

        function chooseSudi() {
            const finalSection = document.getElementById('finalGiftCard');
            finalSection.style.display = 'block';
            setTimeout(() => {
                finalSection.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }, 100);
        }

        function merajukHadiah() {
            alert("Berani sangat Imad, tekan NAK skrg. Aku pi satgi boleh sakit");
        }

        function merajukDating() {
            alert("Ok takpe, aina akan block imad! bye");
        }
    </script>
</body>
</html> 