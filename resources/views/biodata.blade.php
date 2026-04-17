<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $biodata['name'] }} - Biodata</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 40px 20px;
            min-height: 100vh;
        }
        
        .container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 50px 40px;
            text-align: center;
        }
        
        .header h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
        }
        
        .header .title {
            font-size: 1.3em;
            opacity: 0.9;
        }
        
        .content {
            padding: 40px;
        }
        
        .section {
            margin-bottom: 40px;
        }
        
        .section-title {
            font-size: 1.5em;
            color: #667eea;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 3px solid #667eea;
        }
        
        .contact-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
        }
        
        .contact-item {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .contact-item svg {
            width: 20px;
            height: 20px;
            color: #667eea;
        }
        
        .about-text {
            line-height: 1.8;
            color: #333;
        }
        
        .skills-list {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        
        .skill-tag {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 10px 20px;
            border-radius: 25px;
            font-weight: 500;
        }
        
        .education-item, .project-item {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 15px;
            border-left: 4px solid #667eea;
        }
        
        .education-item h4, .project-item h4 {
            color: #333;
            margin-bottom: 8px;
        }
        
        .education-item .institution, .project-item .description {
            color: #666;
            margin-bottom: 5px;
        }
        
        .education-item .year {
            color: #667eea;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>{{ $biodata['name'] }}</h1>
            <div class="title">{{ $biodata['title'] }}</div>
        </div>
        
        <div class="content">
            <div class="section">
                <h2 class="section-title">Contact Information</h2>
                <div class="contact-info">
                    <div class="contact-item">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        <span>{{ $biodata['email'] }}</span>
                    </div>
                    <div class="contact-item">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                        </svg>
                        <span>{{ $biodata['phone'] }}</span>
                    </div>
                    <div class="contact-item">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span>{{ $biodata['address'] }}</span>
                    </div>
                </div>
            </div>
            
            <div class="section">
                <h2 class="section-title">About Me</h2>
                <p class="about-text">{{ $biodata['about'] }}</p>
            </div>
            
            <div class="section">
                <h2 class="section-title">Education</h2>
                @foreach ($biodata['education'] as $edu)
                    <div class="education-item">
                        <h4>{{ $edu['degree'] }}</h4>
                        <div class="institution">{{ $edu['institution'] }}</div>
                        <div class="year">{{ $edu['year'] }}</div>
                    </div>
                @endforeach
            </div>
            
            <div class="section">
                <h2 class="section-title">Skills</h2>
                <div class="skills-list">
                    @foreach ($biodata['skills'] as $skill)
                        <div class="skill-tag">{{ $skill }}</div>
                    @endforeach
                </div>
            </div>
            
            <div class="section">
                <h2 class="section-title">Projects</h2>
                @foreach ($biodata['projects'] as $project)
                    <div class="project-item">
                        <h4>{{ $project['title'] }}</h4>
                        <div class="description">{{ $project['description'] }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</body>
</html>