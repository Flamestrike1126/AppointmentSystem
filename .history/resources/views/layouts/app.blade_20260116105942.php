<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eyewear Clinic System - Routes Documentation</title>
    
    <!-- Google Fonts: Playfair Display & IBM Plex -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=IBM+Plex+Sans:wght@400;500;600&family=IBM+Plex+Mono:wght@400&display=swap" rel="stylesheet">
    
    <style>
        /* ============================================
           MINIMALIST PROFESSIONAL DESIGN SYSTEM
           Clean typography, generous whitespace, teal accents
           ============================================ */
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        :root {
            --primary: #4B9B8E;
            --primary-dark: #3D7A6F;
            --bg-main: #FAFAF9;
            --bg-secondary: #F5F5F0;
            --bg-card: #FFFFFF;
            --text-primary: #1A1A1A;
            --text-secondary: #3F3F46;
            --text-muted: #71717A;
            --border-color: #E4E4E7;
            --accent: #4B9B8E;
        }
        
        body {
            font-family: 'IBM Plex Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background-color: var(--bg-main);
            color: var(--text-primary);
            line-height: 1.6;
        }
        
        /* Typography */
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Playfair Display', Georgia, serif;
            font-weight: 700;
            line-height: 1.2;
            color: var(--text-primary);
            margin-bottom: 1rem;
        }
        
        h1 {
            font-size: 3.5rem;
            margin-bottom: 1.5rem;
        }
        
        h2 {
            font-size: 2.5rem;
            margin-top: 3rem;
            margin-bottom: 1.5rem;
        }
        
        h3 {
            font-size: 1.75rem;
            margin-top: 2rem;
            margin-bottom: 1rem;
        }
        
        h4 {
            font-size: 1.25rem;
            margin-top: 1.5rem;
            margin-bottom: 0.75rem;
        }
        
        p {
            font-size: 1rem;
            color: var(--text-secondary);
            margin-bottom: 1rem;
            line-height: 1.8;
        }
        
        a {
            color: var(--accent);
            text-decoration: none;
            border-bottom: 1px solid var(--accent);
            transition: all 150ms cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        a:hover {
            color: var(--primary-dark);
            border-bottom-color: var(--primary-dark);
        }
        
        /* Layout */
        .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 2rem;
        }
        
        @media (max-width: 768px) {
            .container {
                padding: 1.5rem;
            }
            
            h1 {
                font-size: 2.5rem;
            }
            
            h2 {
                font-size: 1.75rem;
            }
            
            h3 {
                font-size: 1.25rem;
            }
        }
        
        /* Header */
        header {
            border-bottom: 1px solid var(--border-color);
            padding: 2rem 0;
            margin-bottom: 3rem;
        }
        
        .header-content {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 2rem;
        }
        
        .logo {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
        }
        
        .tagline {
            color: var(--text-muted);
            font-size: 0.95rem;
        }
        
        /* Section Divider */
        .divider {
            border-top: 1px solid var(--border-color);
            margin: 3rem 0;
        }
        
        /* Accent Line */
        .accent-line {
            border-left: 4px solid var(--accent);
            padding-left: 1.5rem;
            margin: 2rem 0;
        }
        
        /* Card */
        .card {
            background-color: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 0.5rem;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            transition: all 200ms ease-out;
        }
        
        .card:hover {
            border-color: var(--accent);
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }
        
        /* Code/Monospace */
        code {
            font-family: 'IBM Plex Mono', 'Courier New', monospace;
            font-size: 0.9rem;
            background-color: var(--bg-secondary);
            padding: 0.25rem 0.5rem;
            border-radius: 0.25rem;
            color: var(--text-primary);
        }
        
        pre {
            font-family: 'IBM Plex Mono', 'Courier New', monospace;
            background-color: var(--bg-secondary);
            padding: 1.5rem;
            border-radius: 0.5rem;
            overflow-x: auto;
            margin-bottom: 1.5rem;
            border: 1px solid var(--border-color);
        }
        
        pre code {
            background-color: transparent;
            padding: 0;
            border-radius: 0;
        }
        
        /* Lists */
        ul, ol {
            margin-left: 1.5rem;
            margin-bottom: 1.5rem;
        }
        
        li {
            margin-bottom: 0.5rem;
            color: var(--text-secondary);
        }
        
        /* Table */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 1.5rem;
        }
        
        th {
            background-color: var(--bg-secondary);
            padding: 0.75rem;
            text-align: left;
            font-weight: 600;
            border-bottom: 2px solid var(--border-color);
            color: var(--text-primary);
        }
        
        td {
            padding: 0.75rem;
            border-bottom: 1px solid var(--border-color);
            color: var(--text-secondary);
        }
        
        tr:hover {
            background-color: var(--bg-secondary);
        }
        
        /* Route Section */
        .route-section {
            margin-bottom: 2.5rem;
        }
        
        .route-group {
            background-color: var(--bg-card);
            border-left: 4px solid var(--accent);
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            border-radius: 0.25rem;
        }
        
        .route-group h4 {
            color: var(--accent);
            margin-top: 0;
        }
        
        .route-item {
            background-color: var(--bg-secondary);
            padding: 1rem;
            margin-bottom: 0.75rem;
            border-radius: 0.25rem;
            font-family: 'IBM Plex Mono', 'Courier New', monospace;
            font-size: 0.9rem;
            color: var(--text-primary);
        }
        
        .route-method {
            display: inline-block;
            font-weight: 600;
            color: var(--accent);
            margin-right: 0.5rem;
        }
        
        /* Button */
        .btn {
            display: inline-block;
            background-color: var(--accent);
            color: var(--bg-main);
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-family: 'IBM Plex Sans', sans-serif;
            font-weight: 500;
            transition: all 200ms ease-out;
            border: 1px solid var(--accent);
        }
        
        .btn:hover {
            background-color: var(--primary-dark);
            border-color: var(--primary-dark);
            transform: translateY(-1px);
        }
        
        .btn-outline {
            background-color: transparent;
            color: var(--accent);
            border: 1px solid var(--accent);
        }
        
        .btn-outline:hover {
            background-color: var(--bg-secondary);
            border-color: var(--primary-dark);
            color: var(--primary-dark);
        }
        
        /* Footer */
        footer {
            border-top: 1px solid var(--border-color);
            padding: 2rem;
            margin-top: 4rem;
            text-align: center;
            color: var(--text-muted);
            font-size: 0.9rem;
        }
        
        /* Responsive Grid */
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        /* Utility Classes */
        .text-center {
            text-align: center;
        }
        
        .text-muted {
            color: var(--text-muted);
        }
        
        .mt-4 {
            margin-top: 2rem;
        }
        
        .mb-4 {
            margin-bottom: 2rem;
        }
        
        .py-4 {
            padding-top: 2rem;
            padding-bottom: 2rem;
        }
        
        /* Scroll behavior */
        html {
            scroll-behavior: smooth;
        }
        
        /* Focus states for accessibility */
        a:focus, button:focus {
            outline: 2px solid var(--accent);
            outline-offset: 2px;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="header-content">
            <div class="logo">Eyewear Clinic System</div>
            <p class="tagline">Professional Routes & Architecture Documentation</p>
        </div>
    </header>
    
    <!-- Main Content -->
    <main class="container">
        <!-- Introduction -->
        <section>
            <h1>System Architecture Overview</h1>
            <p>This documentation outlines the complete routing structure for the Eyewear Clinic Management System, built with Laravel. The system serves both authenticated users and administrators with role-based access control.</p>
            
            <div class="accent-line">
                <p><strong>Technology Stack:</strong> Laravel Framework with Livewire components, role-based middleware, and comprehensive appointment management system.</p>
            </div>
        </section>
        
        <div class="divider"></div>
        
        <!-- Public Routes -->
        <section class="route-section">
            <h2>Public Routes</h2>
            <p>Accessible to all visitors without authentication.</p>
            
            <div class="route-group">
                <h4>Welcome Page</h4>
                <div class="route-item">
                    <span class="route-method">GET</span>
                    <code>/</code> → <code>welcome</code>
                </div>
            </div>
        </section>
        
        <div class="divider"></div>
        
        <!-- Authenticated User Routes -->
        <section class="route-section">
            <h2>Authenticated & Verified User Routes</h2>
            <p>Protected routes requiring authentication and email verification. Includes role-based redirect logic.</p>
            
            <div class="route-group">
                <h4>Dashboard & Navigation</h4>
                <div class="route-item">
                    <span class="route-method">GET</span>
                    <code>/redirect</code> → Role-based redirect (admin or user dashboard)
                </div>
                <div class="route-item">
                    <span class="route-method">GET</span>
                    <code>/dashboard</code> → User dashboard
                </div>
            </div>
            
            <div class="route-group">
                <h4>Eyewear & Frames Management</h4>
                <div class="route-item">
                    <span class="route-method">GET</span>
                    <code>/eyewear</code> → View eyewear collection
                </div>
                <div class="route-item">
                    <span class="route-method">GET</span>
                    <code>/gallery</code> → User gallery
                </div>
            </div>
            
            <div class="route-group">
                <h4>Virtual Try-On System</h4>
                <div class="route-item">
                    <span class="route-method">POST</span>
                    <code>/tryon/capture</code> → Capture try-on image
                </div>
                <div class="route-item">
                    <span class="route-method">POST</span>
                    <code>/tryon/capture/delete</code> → Delete capture
                </div>
                <div class="route-item">
                    <span class="route-method">POST</span>
                    <code>/tryon/add-to-gallery</code> → Save to gallery
                </div>
                <div class="route-item">
                    <span class="route-method">DELETE</span>
                    <code>/gallery/{id}</code> → Delete gallery image
                </div>
                <div class="route-item">
                    <span class="route-method">POST</span>
                    <code>/tryon/save</code> → Save try-on result
                </div>
            </div>
            
            <div class="route-group">
                <h4>Chatbot & Support</h4>
                <div class="route-item">
                    <span class="route-method">GET</span>
                    <code>/chatbot</code> → Chatbot interface
                </div>
                <div class="route-item">
                    <span class="route-method">GET</span>
                    <code>/chat/fetch-messages</code> → Fetch chat messages
                </div>
                <div class="route-item">
                    <span class="route-method">POST</span>
                    <code>/chatbot/send</code> → Send message
                </div>
                <div class="route-item">
                    <span class="route-method">POST</span>
                    <code>/chatbot/attachment</code> → Send attachment
                </div>
                <div class="route-item">
                    <span class="route-method">GET</span>
                    <code>/chatbot/gallery</code> → Fetch gallery
                </div>
            </div>
            
            <div class="route-group">
                <h4>Appointment Management</h4>
                <div class="route-item">
                    <span class="route-method">GET</span>
                    <code>/appointments</code> → View appointments
                </div>
                <div class="route-item">
                    <span class="route-method">POST</span>
                    <code>/appointments</code> → Create appointment
                </div>
                <div class="route-item">
                    <span class="route-method">GET</span>
                    <code>/appointments/booked/{date}</code> → Check booked dates
                </div>
                <div class="route-item">
                    <span class="route-method">GET</span>
                    <code>/my_appointments</code> → View user's appointments
                </div>
                <div class="route-item">
                    <span class="route-method">POST</span>
                    <code>/appointments/payment/process</code> → Process payment
                </div>
                <div class="route-item">
                    <span class="route-method">POST</span>
                    <code>/appointments/payment/upload</code> → Upload payment proof
                </div>
                <div class="route-item">
                    <span class="route-method">PATCH</span>
                    <code>/my_appointments/{id}/cancel</code> → Cancel appointment
                </div>
            </div>
            
            <div class="route-group">
                <h4>Notifications</h4>
                <div class="route-item">
                    <span class="route-method">GET</span>
                    <code>/notifications</code> → Get notifications
                </div>
   
(Content truncated due to size limit. Use line ranges to read remaining content)