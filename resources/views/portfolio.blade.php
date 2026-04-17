<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $biodata->name ?? 'Portfolio' }} - Biodata</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        :root {
            --primary: #667eea;
            --secondary: #764ba2;
            --dark: #1a1a2e;
            --light: #f8f9fa;
            --gray: #6c757d;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0f0c29 0%, #302b63 50%, #24243e 100%);
            min-height: 100vh;
            color: white;
            overflow-x: hidden;
        }
        
        .background-animation {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 0;
        }
        
        .circle {
            position: absolute;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            opacity: 0.1;
            animation: float 20s infinite ease-in-out;
        }
        
        .circle:nth-child(1) { width: 400px; height: 400px; top: -100px; left: -100px; animation-delay: 0s; }
        .circle:nth-child(2) { width: 300px; height: 300px; top: 50%; right: -50px; animation-delay: -5s; }
        .circle:nth-child(3) { width: 250px; height: 250px; bottom: -50px; left: 30%; animation-delay: -10s; }
        
        @keyframes float {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            33% { transform: translate(30px, -30px) rotate(120deg); }
            66% { transform: translate(-20px, 20px) rotate(240deg); }
        }
        
        .container {
            position: relative;
            z-index: 1;
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
        }
        
        .header {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 30px;
        }
        
        .admin-link {
            color: rgba(255,255,255,0.3);
            text-decoration: none;
            font-size: 0.9em;
            transition: color 0.3s ease;
        }
        
        .admin-link:hover {
            color: rgba(255,255,255,0.6);
        }
        
        .hero {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border-radius: 30px;
            padding: 60px;
            margin-bottom: 40px;
            border: 1px solid rgba(255,255,255,0.1);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }
        
        .hero-content {
            display: flex;
            align-items: center;
            gap: 50px;
        }
        
        .profile-image-container {
            position: relative;
        }
        
        .profile-image {
            width: 220px;
            height: 220px;
            border-radius: 50%;
            object-fit: cover;
            border: 5px solid transparent;
            background: linear-gradient(var(--dark), var(--dark)) padding-box,
                        linear-gradient(135deg, var(--primary), var(--secondary)) border-box;
            box-shadow: 0 20px 40px rgba(0,0,0,0.4);
        }
        
        .profile-image-placeholder {
            width: 220px;
            height: 220px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 4em;
            font-weight: 800;
            border: 5px solid transparent;
            box-shadow: 0 20px 40px rgba(0,0,0,0.4);
        }
        
        .profile-glow {
            position: absolute;
            top: -10px;
            left: -10px;
            right: -10px;
            bottom: -10px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            z-index: -1;
            filter: blur(20px);
            opacity: 0.5;
            animation: pulse 3s infinite ease-in-out;
        }
        
        @keyframes pulse {
            0%, 100% { opacity: 0.5; transform: scale(1); }
            50% { opacity: 0.8; transform: scale(1.05); }
        }
        
        .hero-text h1 {
            font-size: 3.5em;
            font-weight: 800;
            margin-bottom: 10px;
            background: linear-gradient(135deg, #fff 0%, #a8b5ff 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .hero-text .title {
            font-size: 1.3em;
            color: #a8b5ff;
            font-weight: 500;
            margin-bottom: 20px;
        }
        
        .hero-text .age {
            display: inline-block;
            padding: 8px 20px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 30px;
            font-weight: 600;
        }
        
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 30px;
            margin-bottom: 30px;
        }
        
        .card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border-radius: 25px;
            padding: 35px;
            border: 1px solid rgba(255,255,255,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 30px 60px -15px rgba(0, 0, 0, 0.5);
        }
        
        .card-icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            font-size: 1.5em;
        }
        
        .card h3 {
            font-size: 1.5em;
            margin-bottom: 15px;
            font-weight: 700;
        }
        
        .card-content {
            color: #c7c7d4;
            line-height: 1.8;
        }
        
        .info-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 12px;
        }
        
        .info-item:last-child {
            margin-bottom: 0;
        }
        
        .info-label {
            min-width: 100px;
            font-weight: 600;
            color: #a8b5ff;
        }
        
        .info-value {
            color: #c7c7d4;
        }
        
        @media (max-width: 768px) {
            .hero {
                padding: 40px 30px;
            }
            
            .hero-content {
                flex-direction: column;
                text-align: center;
            }
            
            .hero-text h1 {
                font-size: 2.5em;
            }
            
            .grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="background-animation">
        <div class="circle"></div>
        <div class="circle"></div>
        <div class="circle"></div>
    </div>
    
    <div class="container">
        <div class="header">
            <a href="{{ route('admin.login') }}" class="admin-link">Admin</a>
        </div>
        
        @if ($biodata)
            <div class="hero">
                <div class="hero-content">
                    <div class="profile-image-container">
                        <div class="profile-glow"></div>
                        @if ($biodata->profile_image)
                            <img src="{{ asset('storage/' . $biodata->profile_image) }}" alt="{{ $biodata->name }}" class="profile-image">
                        @else
                            <div class="profile-image-placeholder">
                                {{ strtoupper(substr($biodata->name, 0, 1)) }}
                            </div>
                        @endif
                    </div>
                    <div class="hero-text">
                        <h1>{{ $biodata->name }}</h1>
                        <div class="title">{{ $biodata->course }} Student</div>
                        <div class="age">{{ $biodata->age }} years old</div>
                    </div>
                </div>
            </div>
            
            <div class="grid">
                <div class="card">
                    <div class="card-icon">🏫</div>
                    <h3>Education</h3>
                    <div class="card-content">
                        <div class="info-item">
                            <span class="info-label">Institution:</span>
                            <span class="info-value">{{ $biodata->institution }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Course:</span>
                            <span class="info-value">{{ $biodata->course }}</span>
                        </div>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-icon">📍</div>
                    <h3>Address</h3>
                    <div class="card-content">
                        {{ $biodata->address }}
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-icon">💼</div>
                    <h3>Experience</h3>
                    <div class="card-content">
                        {{ $biodata->experience }}
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-icon">🎮</div>
                    <h3>Hobbies</h3>
                    <div class="card-content">
                        {{ $biodata->hobby }}
                    </div>
                </div>
                
                <div class="card" style="grid-column: 1 / -1;">
                    <div class="card-icon">✨</div>
                    <h3>Skills</h3>
                    <div class="card-content">
                        {{ $biodata->skills }}
                    </div>
                </div>
            </div>
        @endif
    </div>
</body>
</html>