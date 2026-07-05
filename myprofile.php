// i love you kub white
// test sudo
// i white i ouan
<?php
// ตั้งค่าโซนเวลาสำหรับประเทศไทยเพื่อให้แสดงเวลาทักทายถูกต้อง
date_default_timezone_set('Asia/Bangkok');
$hour = date('H');

// ระบบคำทักทายอัตโนมัติตามช่วงเวลา
if ($hour >= 5 && $hour < 12) {
    $greeting = "สวัสดีตอนเช้าครับ ☀️";
} elseif ($hour >= 12 && $hour < 17) {
    $greeting = "สวัสดีตอนบ่ายครับ 🌤️";
} elseif ($hour >= 17 && $hour < 22) {
    $greeting = "สวัสดีตอนเย็นครับ 🌙";
} else {
    $greeting = "สวัสดีตอนดึกครับ 🌌";
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ยินดีต้อนรับสู่พื้นที่ของ พิพัฒน์ | Personal Website</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Chakra+Petch:ital,wght@0,400;0,600;0,700;1,400&family=IBM+Plex+Sans+Thai:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <style>
        :root {
            --bg-dark: #0f172a;
            --card-bg: #1e293b;
            --accent-color: #38bdf8;
            --accent-hover: #0ea5e9;
            --text-main: #f8fafc;
            --text-muted: #cbd5e1; /* ปรับสีเทาเดิมที่มืดเกินไป ให้เป็นสีเทาอมขาวที่สว่างขึ้น อ่านง่ายขึ้น */
        }

        /* เปลี่ยนฟอนต์หลักทั้งเว็บเป็น IBM Plex Sans Thai */
        body {
            font-family: 'IBM Plex Sans Thai', sans-serif;
            background-color: var(--bg-dark);
            color: var(--text-main);
            overflow-x: hidden;
            scroll-behavior: smooth;
        }

        /* เปลี่ยนฟอนต์หัวข้อและปุ่มต่างๆ เป็น Chakra Petch ให้อารมณ์ Cyber/Gamer */
        h1, h2, h3, h4, h5, .navbar-brand, .badge-it, .game-tag {
            font-family: 'Chakra Petch', sans-serif;
            font-weight: 600;
        }

        /* Navbar Styling */
        .navbar {
            background-color: rgba(15, 23, 42, 0.8) !important;
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }
        .navbar-brand, .nav-link {
            color: var(--text-main) !important;
        }
        .nav-link:hover {
            color: var(--accent-color) !important;
        }

        /* Hero Section */
        .hero-section {
            padding: 150px 0 100px 0;
            background: radial-gradient(circle at 80% 20%, rgba(56, 189, 248, 0.15) 0%, transparent 50%),
                        radial-gradient(circle at 20% 80%, rgba(99, 102, 241, 0.15) 0%, transparent 50%);
        }
        
        .avatar-placeholder {
            width: 180px;
            height: 180px;
            background: linear-gradient(135deg, #38bdf8, #6366f1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 4rem;
            color: white;
            margin: 0 auto 25px auto;
            box-shadow: 0 0 25px rgba(56, 189, 248, 0.4);
            animation: float 4s ease-in-out infinite;
        }

        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }

        .badge-it {
            background-color: rgba(56, 189, 248, 0.1);
            color: var(--accent-color);
            border: 1px solid rgba(56, 189, 248, 0.3);
            padding: 6px 16px;
            border-radius: 30px;
            font-size: 0.95rem;
            display: inline-block;
            letter-spacing: 0.5px;
        }

        /* Cards Styling */
        .custom-card {
            background-color: var(--card-bg);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 16px;
            padding: 25px;
            transition: all 0.3s ease;
            height: 100%;
        }
        .custom-card:hover {
            transform: translateY(-5px);
            border-color: rgba(56, 189, 248, 0.3);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        .icon-box {
            width: 50px;
            height: 50px;
            background-color: rgba(56, 189, 248, 0.1);
            color: var(--accent-color);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 20px;
        }

        /* ================================================================= */
        /* แต่งสีและสไตล์พิเศษสำหรับส่วน "เกี่ยวกับตัวผม" (About Section) */
        /* ================================================================= */
        #about .about-header-title {
            background: linear-gradient(135deg, #38bdf8 0%, #c084fc 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            display: inline-block;
            font-weight: 700;
        }
        
        #about .about-subtitle {
            color: #cbd5e1;
            font-size: 1.1rem;
        }

        #about .about-card {
            background: linear-gradient(145deg, #1e293b, #172033);
            border: 1px solid rgba(56, 189, 248, 0.2);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.25);
        }
        
        #about .about-card:hover {
            border-color: #38bdf8;
            box-shadow: 0 8px 25px rgba(56, 189, 248, 0.15);
        }

        #about .about-card-title {
            color: #38bdf8;
            letter-spacing: 0.5px;
        }

        #about .about-card-text {
            color: #e0f2fe !important;
            font-size: 1.05rem;
            line-height: 1.8;
            font-weight: 400;
        }
        
        #about .about-card-text strong {
            color: #facc15;
            font-weight: 600;
        }
        /* ================================================================= */

        /* ================================================================= */
        /* แต่งสีและสไตล์พิเศษสำหรับส่วน "ปุ่มกดเล่นแก้เบื่อ" & "มาเชื่อมต่อกันเถอะ" */
        /* ================================================================= */
        .counter-card {
            background: linear-gradient(145deg, #1e293b, #131c2e);
            border: 1px solid rgba(244, 63, 94, 0.3);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.25);
        }
        .counter-card:hover {
            border-color: #f43f5e;
            box-shadow: 0 8px 25px rgba(244, 63, 94, 0.15);
        }
        .counter-title {
            color: #f43f5e; /* เปลี่ยนเป็นสีชมพูแดงอมม่วง ให้เข้ากับไอคอน */
            font-weight: 700;
        }
        .counter-subtitle {
            color: #f1f5f9 !important; /* เปลี่ยนเป็นสีขาวสว่าง อ่านง่ายชัดเจน */
            font-size: 0.95rem;
        }

        #connect .connect-title {
            background: linear-gradient(135deg, #facc15 0%, #f97316 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            display: inline-block;
            font-weight: 700;
        }
        #connect .connect-subtitle {
            color: #f1f5f9 !important; /* เปลี่ยนเป็นสีขาวสว่าง อ่านง่าย ไม่จมไปกับพื้นหลัง */
            font-size: 1.1rem;
        }
        /* ================================================================= */

        /* Game Section Highlights */
        .game-tag {
            background-color: rgba(244, 63, 94, 0.1);
            color: #f43f5e;
            border: 1px solid rgba(244, 63, 94, 0.2);
            padding: 4px 12px;
            border-radius: 8px;
            font-size: 0.9rem;
            margin-right: 5px;
            margin-bottom: 5px;
            display: inline-block;
        }

        /* Social Buttons */
        .btn-social {
            background-color: #24292e;
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 12px 28px;
            border-radius: 12px;
            transition: all 0.2s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
        }
        .btn-social:hover {
            background-color: #1a1e22;
            color: var(--accent-color);
            transform: scale(1.05);
            border-color: var(--accent-color);
        }
        .btn-social span {
            color: #cbd5e1 !important; /* สีข้อความ Follow on ให้สว่างขึ้น */
        }
        .btn-social strong {
            color: #ffffff;
            font-size: 1.05rem;
        }

        /* Footer */
        footer {
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            padding: 40px 0;
            color: var(--text-muted);
            font-size: 0.9rem;
        }

        /* Interactive Counter Card */
        .click-counter-btn {
            background: linear-gradient(135deg, #f43f5e, #8b5cf6);
            border: none;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s;
            font-family: 'Chakra Petch', sans-serif;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(244, 63, 94, 0.3);
        }
        .click-counter-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(244, 63, 94, 0.5);
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#"><i class="fa-solid fa-code text-info me-2"></i>Phipat.dev</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-expand navbar-nav gap-2">
                    <li class="nav-item"><a class="nav-link" href="#about">เกี่ยวกับผม</a></li>
                    <li class="nav-item"><a class="nav-link" href="#hobbies">งานอดิเรก</a></li>
                    <li class="nav-item"><a class="nav-link" href="#connect">ช่องทางติดต่อ</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <section class="hero-section text-center">
        <div class="container">
            <div class="mb-3 text-info fw-semibold"><?php echo $greeting; ?></div>
            
            <div class="avatar-placeholder">
                <i class="fa-solid fa-user-astronaut"></i>
            </div>
            
            <h1 class="display-4 text-white mb-2">พิพัฒน์ ประวาสุข</h1>
            <div class="mb-4">
                <span class="badge-it">
                    <i class="fa-solid fa-graduation-cap me-2"></i>นักศึกษา สาขาเทคโนโลยีสารสนเทศ (IT)
                </span>
            </div>
            
            <p class="lead text-secondary max-w-2xl mx-auto" style="max-width: 600px; margin: 0 auto; color: #cbd5e1 !important;">
                ยินดีต้อนรับสู่เว็บแนะนำตัวเองแบบสบายๆ ของผมครับ พื้นที่นี้สร้างขึ้นมาขำๆ เพื่อแชร์ไลฟ์สไตล์ สิ่งที่ชอบ และพื้นที่ทดลองเล่นสนุกของเด็กไอทีคนหนึ่งครับ!
            </p>
            
            <div class="mt-5">
                <a href="#about" class="btn btn-outline-info px-4 py-2 rounded-pill me-3">ทำความรู้จักกันหน่อย</a>
                <a href="#connect" class="btn btn-info text-dark fw-semibold px-4 py-2 rounded-pill">ทักทายกันได้นะ</a>
            </div>
        </div>
    </section>

    <div class="container my-5">
        
        <section id="about" class="row g-4 py-5">
            <div class="col-12 text-center mb-4">
                <h2><i class="fa-solid fa-address-card text-info me-2"></i><span class="about-header-title">เกี่ยวกับตัวผม</span></h2>
                <p class="about-subtitle">เรื่องราวคร่าวๆ ในรั้วการศึกษาไอที</p>
            </div>
            
            <div class="col-md-6">
                <div class="custom-card about-card">
                    <div class="icon-box">
                        <i class="fa-solid fa-laptop-code"></i>
                    </div>
                    <h3 class="about-card-title">สายการเรียน</h3>
                    <p class="about-card-text">
                        ปัจจุบันกำลังศึกษาในสาขา <strong>เทคโนโลยีสารสนเทศ (Information Technology)</strong> คลุกคลีอยู่กับโค้ด เทคโนโลยี การจัดการระบบ และการพัฒนาซอฟต์แวร์รูปแบบต่างๆ ชอบเรียนรู้เครื่องมือใหม่ๆ อยู่เสมอครับ
                    </p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="custom-card about-card">
                    <div class="icon-box">
                        <i class="fa-solid fa-wand-magic-sparkles"></i>
                    </div>
                    <h3 class="about-card-title">Fun Facts & สไตล์ที่ชอบ</h3>
                    <p class="about-card-text">
                        เป็นคนชอบคิด ชอบลงมือทำ มักจะใช้เวลาว่างหน้าคอมพิวเตอร์เพื่อศึกษาอะไรแปลกๆ ใหม่ๆ รวมถึงชอบทดลองสร้างโปรเจกต์สนุกๆ เล่นกับเพื่อนอยู่เป็นประจำครับ!
                    </p>
                </div>
            </div>
        </section>

        <section id="hobbies" class="row g-4 py-5">
            <div class="col-12 text-center mb-4">
                <h2><i class="fa-solid fa-gamepad text-danger me-2"></i>งานอดิเรก & ความชอบ</h2>
                <p style="color: #cbd5e1;">เวลาว่างของผมหมดไปกับสิ่งนี้!</p>
            </div>

            <div class="col-md-8 mx-auto">
                <div class="custom-card text-center">
                    <div class="d-flex justify-content-center mb-3">
                        <div class="icon-box bg-danger-subtle text-danger" style="background-color: rgba(244, 63, 94, 0.1);">
                            <i class="fa-solid fa-headset"></i>
                        </div>
                    </div>
                    <h3>"ชอบเล่นเกมมม"</h3>
                    <p class="px-md-4" style="color: #e0f2fe; font-size: 1.05rem; line-height: 1.8;">
                        ชีวิตขาดเกมเหมือนขาดใจ! เวลาว่างส่วนใหญ่ของผมจะทุ่มเทให้กับโลกแห่งเกม ไม่ว่าจะเป็นแนวลุยด่าน วางแผน หรือเล่นกับกลุ่มเพื่อนๆ มันคือการผ่อนคลายและสร้างความบันเทิงที่ดีที่สุดสำหรับผมเลยล่ะครับ
                    </p>
                    <div class="mt-3">
                        <span class="game-tag">MMORPG</span>
                        <span class="game-tag">Sandbox</span>
                        <span class="game-tag">MOBA</span>
                        <span class="game-tag">Co-op with Friends</span>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mx-auto mt-4 text-center">
                <div class="custom-card counter-card">
                    <h5 class="counter-title">🕹️ ปุ่มกดเล่นแก้เบื่อ</h5>
                    <p class="counter-subtitle">แวะมากดปุ่มสะสมคะแนนความเหงากัน</p>
                    <h3 id="counterDisplay" class="my-3" style="color: #38bdf8; font-size: 2.5rem;">0</h3>
                    <button class="click-counter-btn" onclick="increaseCounter()">คลิกเลย!</button>
                </div>
            </div>
        </section>

        <section id="connect" class="py-5 text-center">
            <div class="mb-4">
                <h2><i class="fa-solid fa-paper-plane text-warning me-2"></i><span class="connect-title">มาเชื่อมต่อกันเถอะ</span></h2>
                <p class="connect-subtitle">ช่องทางติดตามผลงานหรือแวะมาทักทายพูดคุยกันได้</p>
            </div>
            
            <div class="d-flex justify-content-center gap-3 flex-wrap">
                <a href="https://github.com/tonnoy736-hue" target="_blank" class="btn-social">
                    <i class="fa-brands fa-github fs-3"></i>
                    <div>
                        <span class="d-block small text-start">Follow on</span>
                        <strong>GitHub (tonnoy736-hue)</strong>
                    </div>
                </a>
            </div>
        </section>

    </div>

    <footer class="text-center">
        <div class="container">
            <p class="mb-2" style="color: #cbd5e1;">สร้างด้วยความสนุกสนานโดย พิพัฒน์ ประวาสุข &copy; <?php echo date('Y'); ?></p>
            <p class="small" style="color: #94a3b8;">Powered by PHP, Bootstrap 5 & Passion 🎮</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        let count = 0;
        function increaseCounter() {
            count++;
            document.getElementById('counterDisplay').innerText = count;
            
            // Easter egg เล็กๆ เมื่อกดครบ 10 ครั้ง
            if(count === 10) {
                alert('ยินดีด้วย! คุณว่างงานเหมือนผมเลย กดไป 10 ครั้งแล้วนะ 🤣');
            }
        }
    </script>
</body>
</html>
