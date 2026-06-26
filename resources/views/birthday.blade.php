<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Happy Birthday Sahabat Terbaik! 🎂🐱</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Comic Sans MS', 'Segoe UI', cursive, sans-serif;
            background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 50%, #ff9a9e 100%);
            min-height: 100vh;
            overflow-x: hidden;
            cursor: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"><text y="18" font-size="18">🐱</text></svg>'), auto;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
            padding: 20px;
            position: relative;
            z-index: 2;
        }

        /* Header Section */
        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .main-cat {
            font-size: 120px;
            animation: mainBounce 1.5s ease-in-out infinite;
            cursor: pointer;
            transition: transform 0.3s;
        }

        .main-cat:active {
            transform: scale(1.5) rotate(360deg);
            transition: transform 0.5s;
        }

        @keyframes mainBounce {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            25% { transform: translateY(-30px) rotate(-5deg); }
            75% { transform: translateY(-15px) rotate(5deg); }
        }

        .title {
            font-size: 3.5rem;
            background: linear-gradient(45deg, #ff6b6b, #ee5a24, #f093fb);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-shadow: none;
            animation: rainbow 3s infinite;
            margin: 20px 0;
        }

        @keyframes rainbow {
            0% { filter: hue-rotate(0deg); }
            100% { filter: hue-rotate(360deg); }
        }

        /* Interactive Cat Card */
        .interactive-cat-section {
            background: white;
            border-radius: 30px;
            padding: 30px;
            margin: 30px 0;
            box-shadow: 0 20px 60px rgba(0,0,0,0.15);
            border: 5px solid #ffb6c1;
            position: relative;
        }

        .cat-play-area {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin: 30px 0;
            flex-wrap: wrap;
        }

        .cat-button {
            background: linear-gradient(135deg, #ffecd2, #fcb69f);
            border: 3px solid #ffb6c1;
            border-radius: 20px;
            padding: 20px;
            cursor: pointer;
            transition: all 0.3s;
            text-align: center;
            min-width: 120px;
        }

        .cat-button:hover {
            transform: translateY(-10px) scale(1.05);
            box-shadow: 0 15px 30px rgba(255,107,107,0.3);
            background: linear-gradient(135deg, #ffb6c1, #ff9a9e);
        }

        .cat-button .emoji {
            font-size: 50px;
            display: block;
            margin-bottom: 10px;
            animation: wiggle 0.5s ease-in-out infinite;
        }

        .cat-button:nth-child(2) .emoji { animation-delay: 0.2s; }
        .cat-button:nth-child(3) .emoji { animation-delay: 0.4s; }
        .cat-button:nth-child(4) .emoji { animation-delay: 0.6s; }

        @keyframes wiggle {
            0%, 100% { transform: rotate(0deg); }
            25% { transform: rotate(-10deg); }
            75% { transform: rotate(10deg); }
        }

        .cat-button p {
            font-weight: bold;
            color: #666;
            margin-top: 10px;
        }

        /* Message Boxes */
        .message-box {
            background: white;
            border-radius: 20px;
            padding: 25px;
            margin: 20px 0;
            display: none;
            border: 3px solid #ffb6c1;
            animation: slideIn 0.5s ease-out;
        }

        .message-box.active {
            display: block;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Wish Message Styles */
        .malay-message {
            font-size: 1.3rem;
            color: #444;
            line-height: 2;
            text-align: left;
            padding: 20px;
            background: #fff5f5;
            border-radius: 15px;
            border-left: 5px solid #ff6b6b;
        }

        .malay-message .highlight {
            color: #ff6b6b;
            font-weight: bold;
            font-size: 1.4rem;
        }

        /* Cat Paw Cursor Effect */
        .paw-cursor {
            position: fixed;
            pointer-events: none;
            z-index: 9999;
            font-size: 30px;
            transition: transform 0.1s;
        }

        /* Interactive Scratch Area */
        .scratch-area {
            background: linear-gradient(45deg, #ffb6c1, #ff9a9e);
            border-radius: 20px;
            padding: 30px;
            margin: 20px 0;
            position: relative;
            overflow: hidden;
            cursor: pointer;
            transition: all 0.3s;
        }

        .scratch-area:hover {
            transform: scale(1.02);
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .hidden-message {
            opacity: 0;
            transition: opacity 0.3s;
            color: white;
            font-size: 1.2rem;
            text-align: center;
        }

        .scratch-area.scratched .hidden-message {
            opacity: 1;
        }

        .scratch-area.scratched .scratch-text {
            display: none;
        }

        /* Confetti */
        .confetti-piece {
            position: fixed;
            pointer-events: none;
            z-index: 1;
            animation: confettiFall linear forwards;
        }

        @keyframes confettiFall {
            0% {
                transform: translateY(-100vh) rotate(0deg);
                opacity: 1;
            }
            100% {
                transform: translateY(100vh) rotate(720deg);
                opacity: 0;
            }
        }

        /* Particle Cat */
        .particle-cat {
            position: fixed;
            pointer-events: none;
            z-index: 1;
            font-size: 20px;
            animation: floatUp 3s ease-out forwards;
        }

        @keyframes floatUp {
            0% {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
            100% {
                opacity: 0;
                transform: translateY(-200px) scale(0);
            }
        }

        /* Gallery */
        .cat-gallery {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin: 30px 0;
        }

        .cat-card-small {
            background: linear-gradient(135deg, #fff5f5, #ffe0e0);
            border-radius: 20px;
            padding: 20px;
            text-align: center;
            border: 3px solid #ffb6c1;
            transition: all 0.3s;
            cursor: pointer;
        }

        .cat-card-small:hover {
            transform: rotate(5deg) scale(1.1);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }

        .cat-card-small .emoji-large {
            font-size: 60px;
        }

        /* Doa Section */
        .doa-section {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border-radius: 20px;
            padding: 30px;
            margin: 20px 0;
            text-align: center;
        }

        .doa-section h2 {
            margin-bottom: 20px;
        }

        .doa-text {
            font-size: 1.2rem;
            line-height: 2;
            font-style: italic;
        }

        /* Responsive */
        @media (max-width: 600px) {
            .title {
                font-size: 2rem;
            }
            .cat-play-area {
                gap: 10px;
            }
            .cat-button {
                padding: 15px;
                min-width: 80px;
            }
            .malay-message {
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="main-cat" id="mainCat">🐱</div>
            <h1 class="title">Selamat Hari Jadi!</h1>
            <h2 style="color: #ff6b6b; font-size: 2rem;">Untuk Sahabat Terbaikku! 🎉</h2>
        </div>

        <!-- Interactive Cat Section -->
        <div class="interactive-cat-section">
            <h3 style="text-align: center; color: #666;">🐾 Klik Kucing-Kucing Ni! 🐾</h3>
            
            <div class="cat-play-area">
                <div class="cat-button" onclick="showMessage('semangat')">
                    <span class="emoji">😸</span>
                    <p>Kucing Semangat</p>
                </div>
                <div class="cat-button" onclick="showMessage('doa')">
                    <span class="emoji">🙏</span>
                    <p>Kucing Doa</p>
                </div>
                <div class="cat-button" onclick="showMessage('nasihat')">
                    <span class="emoji">🐱</span>
                    <p>Kucing Nasihat</p>
                </div>
                <div class="cat-button" onclick="showMessage('jodoh')">
                    <span class="emoji">💕</span>
                    <p>Kucing Jodoh</p>
                </div>
            </div>

            <!-- Message Boxes -->
            <div id="messageSemangat" class="message-box">
                <div class="malay-message">
                    <p class="highlight">🐱 Meow! Kucing Semangat Kat...</p>
                    <p>
                        Assalamualaikum sahabat terbaikku! ✨<br><br>
                        Selamat hari jadi! Semoga hari ni penuh dengan kegembiraan dan kebahagiaan!<br><br>
                        Aku tau kau tengah berjuang di universiti sekarang. Belajar tu memang penat, tapi ingatlah yang setiap usaha kau tu pasti berbaloi! <span class="highlight">Jangan give up!</span> Aku percaya kau boleh buat!<br><br>
                        Macam kucing yang jatuh dari tempat tinggi pun tetap landing dengan selamat, kau pun kena bangkit setiap kali jatuh! 💪<br><br>
                        <span class="highlight">Kau adalah yang terbaik! Teruskan berjuang!</span>
                    </p>
                </div>
            </div>

            <div id="messageDoa" class="message-box">
                <div class="malay-message">
                    <p class="highlight">🙏 Doa Dari Kucing Comel...</p>
                    <p>
                        Ya Allah, Ya Rahman, Ya Rahim...<br><br>
                        Aku doakan sahabatku yang tersayang ni:<br>
                        • Dipanjangkan umur dalam kebaikan<br>
                        • Dimurahkan rezeki yang halal<br>
                        • Dipermudahkan segala urusan dunia dan akhirat<br>
                        • Diberikan kesihatan yang baik selalu<br>
                        • Dikuatkan semangat untuk belajar<br>
                        • Dilindungi dari segala keburukan<br><br>
                        <span class="highlight">Jadilah hamba-Mu yang sentiasa bersyukur ya Allah...</span> 🤲<br><br>
                        Aamiin ya Rabbal 'alamiin...
                    </p>
                </div>
            </div>

            <div id="messageNasihat" class="message-box">
                <div class="malay-message">
                    <p class="highlight">🐱 Nasihat Kucing Bijak...</p>
                    <p>
                        Hai sahabatku! Ada beberapa benda nak kucing ni pesan:<br><br>
                        1. <span class="highlight">Jaga diri baik-baik</span> - Makan teratur, tidur cukup, jangan stress sangat!<br><br>
                        2. <span class="highlight">Belajar rajin-rajin</span> - Ilmu tu pelita hidup. Tapi jangan lupa rehat juga!<br><br>
                        3. <span class="highlight">Sentiasa jadi orang baik</span> - Tolong orang, senyum selalu, jangan dendam. Kebaikan tu akan balik pada kau!<br><br>
                        4. <span class="highlight">Jaga hubungan dengan keluarga</span> - Mereka penyokong terkuat kau!<br><br>
                        5. <span class="highlight">Jangan lupa pada Allah</span> - Solat, doa, zikir. Itu senjata paling power!<br><br>
                        Ingat, <span class="highlight">kau tak keseorangan!</span> Aku selalu ada untuk kau! 🐾
                    </p>
                </div>
            </div>

            <div id="messageJodoh" class="message-box">
                <div class="malay-message">
                    <p class="highlight">💕 Doa Jodoh Dari Kucing Cupid...</p>
                    <p>
                        Untuk sahabatku yang tersayang... 💝<br><br>
                        Aku doakan semoga kau dipertemukan dengan jodoh yang:<br>
                        • <span class="highlight">Memahami kau sepenuh hati</span> - Yang terima kau apa adanya<br>
                        • <span class="highlight">Menyokong impian kau</span> - Yang selalu ada time susah dan senang<br>
                        • <span class="highlight">Mencintai kau kerana Allah</span> - Yang bimbing kau ke syurga<br>
                        • <span class="highlight">Baik hati dan penyayang</span> - Macam kucing! 😸<br>
                        • <span class="highlight">Setia dan jujur</span> - Yang takkan tinggalkan kau<br><br>
                        <span class="highlight">Jodoh yang baik untuk orang yang baik!</span> Dan kau adalah orang yang sangat baik!<br><br>
                        Sabar ya... Allah sedang siapkan yang terbaik untuk kau! 🌹<br><br>
                        Doa kucing ni: <span class="highlight">"Semoga kau cepat jumpa soulmate yang buatkan hidup kau lebih bermakna!"</span> 💕
                    </p>
                </div>
            </div>
        </div>

        <!-- Scratch Card Surprise -->
        <div class="scratch-area" id="scratchCard">
            <div class="scratch-text" style="text-align: center; color: white; font-size: 1.2rem;">
                🐾 Garu sini macam kucing! Ada kejutan! 🐾
            </div>
            <div class="hidden-message">
                <h3>🎉 KEJUTAN! 🎉</h3>
                <p style="font-size: 1.3rem; margin-top: 15px;">
                    Kau adalah sahabat yang paling <strong>TERBAIK</strong>!<br>
                    Terima kasih sebab selalu ada! 🐱💕<br>
                    Semoga persahabatan kita kekal sampai bila-bila!
                </p>
            </div>
        </div>

        <!-- Cat Gallery -->
        <div class="cat-gallery">
            <div class="cat-card-small" onclick="createParticleCats(event)">
                <div class="emoji-large">🎂</div>
                <p>Kek Hari Jadi!</p>
            </div>
            <div class="cat-card-small" onclick="createParticleCats(event)">
                <div class="emoji-large">🎁</div>
                <p>Hadiah Istimewa!</p>
            </div>
            <div class="cat-card-small" onclick="createParticleCats(event)">
                <div class="emoji-large">🌟</div>
                <p>Kau Bintang!</p>
            </div>
            <div class="cat-card-small" onclick="createParticleCats(event)">
                <div class="emoji-large">🐱</div>
                <p>Meowww!</p>
            </div>
        </div>

        <!-- Doa Section -->
        <div class="doa-section">
            <h2>🤲 Doa Untuk Sahabat Terbaik</h2>
            <div class="doa-text">
                "Ya Allah, berkahilah sahabatku ini.<br>
                Jadikanlah dia hamba-Mu yang soleh/solehah,<br>
                pintar dalam belajar, sukses dalam hidup,<br>
                dipertemukan jodoh yang baik dan memahami,<br>
                serta sentiasa dalam lindungan-Mu.<br>
                Aamiin..." 🤲✨
            </div>
        </div>
    </div>

    <div class="paw-cursor" id="pawCursor">🐾</div>

    <script>
        // Custom cursor
        const pawCursor = document.getElementById('pawCursor');
        let mouseX = 0, mouseY = 0;
        
        document.addEventListener('mousemove', (e) => {
            mouseX = e.clientX;
            mouseY = e.clientY;
            pawCursor.style.left = (mouseX - 15) + 'px';
            pawCursor.style.top = (mouseY - 15) + 'px';
        });

        document.addEventListener('click', () => {
            pawCursor.style.transform = 'scale(1.5) rotate(30deg)';
            setTimeout(() => {
                pawCursor.style.transform = 'scale(1) rotate(0deg)';
            }, 200);
        });

        // Show messages
        function showMessage(type) {
            // Hide all messages first
            const messages = document.querySelectorAll('.message-box');
            messages.forEach(msg => msg.classList.remove('active'));
            
            // Show selected message
            const messageMap = {
                'semangat': 'messageSemangat',
                'doa': 'messageDoa',
                'nasihat': 'messageNasihat',
                'jodoh': 'messageJodoh'
            };
            
            const targetMessage = document.getElementById(messageMap[type]);
            if (targetMessage) {
                targetMessage.classList.add('active');
                targetMessage.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
            
            // Create cat particles
            for (let i = 0; i < 5; i++) {
                setTimeout(() => createParticleCats(null, event), i * 100);
            }
        }

        // Scratch card
        const scratchCard = document.getElementById('scratchCard');
        scratchCard.addEventListener('click', function() {
            this.classList.add('scratched');
            createConfetti();
            
            // Reset after 5 seconds
            setTimeout(() => {
                this.classList.remove('scratched');
            }, 5000);
        });

        // Create particle cats
        function createParticleCats(event) {
            const cats = ['🐱', '😺', '😸', '😹', '😻', '😼', '😽', '🙀', '😿', '😾'];
            
            for (let i = 0; i < 8; i++) {
                const particle = document.createElement('div');
                particle.className = 'particle-cat';
                particle.textContent = cats[Math.floor(Math.random() * cats.length)];
                
                if (event) {
                    particle.style.left = (event.clientX || event.pageX) + 'px';
                    particle.style.top = (event.clientY || event.pageY) + 'px';
                } else {
                    particle.style.left = Math.random() * window.innerWidth + 'px';
                    particle.style.top = Math.random() * window.innerHeight + 'px';
                }
                
                particle.style.animationDuration = (Math.random() * 2 + 2) + 's';
                document.body.appendChild(particle);
                
                setTimeout(() => {
                    particle.remove();
                }, 3000);
            }
        }

        // Confetti
        function createConfetti() {
            const colors = ['#ff6b6b', '#ffd93d', '#6bcb77', '#4d96ff', '#ffb6c1', '#ff8b94', '#f093fb'];
            
            for (let i = 0; i < 50; i++) {
                const confetti = document.createElement('div');
                confetti.className = 'confetti-piece';
                confetti.style.left = Math.random() * 100 + '%';
                confetti.style.width = Math.random() * 10 + 5 + 'px';
                confetti.style.height = Math.random() * 10 + 5 + 'px';
                confetti.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];
                confetti.style.animationDuration = (Math.random() * 3 + 2) + 's';
                confetti.style.animationDelay = Math.random() * 2 + 's';
                document.body.appendChild(confetti);
                
                setTimeout(() => {
                    confetti.remove();
                }, 5000);
            }
        }

        // Main cat interaction
        const mainCat = document.getElementById('mainCat');
        let clickCount = 0;
        
        mainCat.addEventListener('click', function() {
            clickCount++;
            createParticleCats(event);
            
            if (clickCount >= 5) {
                createConfetti();
                clickCount = 0;
                this.style.transform = 'scale(2) rotate(360deg)';
                setTimeout(() => {
                    this.style.transform = 'scale(1) rotate(0deg)';
                }, 500);
            }
        });

        // Auto confetti setiap 30 detik
        setInterval(createConfetti, 30000);

        // Inisialisasi confetti pertama
        setTimeout(createConfetti, 2000);
    </script>
</body>
</html>