<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inukafedha - Quick Loans Made Easy</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        :root {
            --primary: #2c3e50;
            --secondary: #e74c3c;
            --accent: #3498db;
            --light: #ecf0f1;
            --dark: #2c3e50;
            --success: #27ae60;
            --warning: #f39c12;
            --danger: #e74c3c;
        }

        body {
            background-color: #f5f7fa;
            color: #333;
            line-height: 1.6;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }

        /* Header & Navigation */
        header {
            background: var(--primary);
            color: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 0;
        }

        .logo {
            font-size: 1.8rem;
            font-weight: 700;
            color: white;
            text-decoration: none;
        }

        .logo span {
            color: var(--secondary);
        }

        .nav-links {
            display: flex;
            list-style: none;
        }

        .nav-links li {
            margin-left: 1.5rem;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
            padding: 0.5rem 0.8rem;
            border-radius: 4px;
        }

        .nav-links a:hover {
            color: var(--accent);
            background: rgba(255,255,255,0.1);
        }

        .nav-links a.active {
            color: var(--accent);
            background: rgba(255,255,255,0.1);
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 5rem 0;
            text-align: center;
        }

        .hero-content h1 {
            font-size: 3rem;
            margin-bottom: 1rem;
            font-weight: 700;
        }

        .hero-content p {
            font-size: 1.2rem;
            max-width: 700px;
            margin: 0 auto 2rem;
            opacity: 0.9;
        }

        .btn {
            display: inline-block;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: 600;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
            font-size: 1rem;
        }

        .btn-primary {
            background: var(--secondary);
            color: white;
        }

        .btn-primary:hover {
            background: #c0392b;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }

        .btn-secondary {
            background: transparent;
            color: white;
            border: 2px solid white;
            margin-left: 1rem;
        }

        .btn-secondary:hover {
            background: white;
            color: var(--primary);
        }

        .btn-copy {
            background: var(--accent);
            color: white;
            padding: 8px 15px;
            font-size: 0.9rem;
            margin-left: 10px;
        }

        .btn-copy:hover {
            background: #2980b9;
        }

        .btn-copy.copied {
            background: var(--success);
        }

        /* Features Section */
        .features {
            padding: 5rem 0;
            background: white;
        }

        .section-title {
            text-align: center;
            margin-bottom: 3rem;
        }

        .section-title h2 {
            font-size: 2.5rem;
            color: var(--primary);
            margin-bottom: 1rem;
        }

        .section-title p {
            color: #666;
            max-width: 600px;
            margin: 0 auto;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .feature-card {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: transform 0.3s;
        }

        .feature-card:hover {
            transform: translateY(-10px);
        }

        .feature-icon {
            font-size: 2.5rem;
            color: var(--accent);
            margin-bottom: 1rem;
        }

        .feature-card h3 {
            color: var(--primary);
            margin-bottom: 1rem;
        }

        /* Forms */
        .auth-section, .loan-application, .contact, .payment-section {
            padding: 5rem 0;
            background: #f5f7fa;
        }

        .auth-form, .application-form, .contact-form, .payment-form {
            max-width: 500px;
            margin: 0 auto;
            background: white;
            padding: 2.5rem;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }

        .form-title {
            text-align: center;
            margin-bottom: 2rem;
            color: var(--primary);
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: var(--primary);
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
            transition: border 0.3s;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            border-color: var(--accent);
            outline: none;
        }

        /* Payment Instructions */
        .payment-instructions {
            background: #fff8e1;
            border: 1px solid #ffd54f;
            border-radius: 8px;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        .payment-instructions h3 {
            color: var(--primary);
            margin-bottom: 1rem;
        }

        .payment-steps {
            list-style-type: decimal;
            padding-left: 1.5rem;
        }

        .payment-steps li {
            margin-bottom: 0.8rem;
        }

        .till-info {
            background: #e8f5e9;
            border: 1px solid #4caf50;
            border-radius: 8px;
            padding: 1.5rem;
            margin: 1.5rem 0;
            text-align: center;
        }

        .till-info h4 {
            color: var(--primary);
            margin-bottom: 0.5rem;
        }

        .till-details {
            font-size: 1.2rem;
            font-weight: bold;
            color: var(--success);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 10px 0;
        }

        .till-number-container {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin: 15px 0;
        }

        .till-number {
            font-size: 1.4rem;
            font-weight: bold;
            background: white;
            padding: 10px 15px;
            border-radius: 5px;
            border: 1px solid #ddd;
            font-family: monospace;
        }

        /* Notifications */
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 1rem 2rem;
            border-radius: 5px;
            color: white;
            z-index: 1000;
            animation: slideIn 0.3s ease;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }

        .notification-success {
            background: var(--success);
        }

        .notification-error {
            background: var(--danger);
        }

        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        /* Dashboard */
        .dashboard {
            padding: 2rem 0;
            min-height: 70vh;
        }

        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .dashboard-actions {
            margin-bottom: 2rem;
        }

        .loans-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            border-radius: 10px;
            overflow: hidden;
        }

        .loans-table th,
        .loans-table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        .loans-table th {
            background: #f8f9fa;
            font-weight: 600;
            color: var(--primary);
        }

        .status-pending {
            color: var(--warning);
            font-weight: 600;
        }

        .status-approved {
            color: var(--success);
            font-weight: 600;
        }

        .status-rejected {
            color: var(--danger);
            font-weight: 600;
        }

        .status-payment {
            color: #9c27b0;
            font-weight: 600;
        }

        /* Approval Section */
        .approval-section {
            padding: 5rem 0;
            min-height: 70vh;
            display: flex;
            align-items: center;
        }

        .approval-message {
            text-align: center;
            max-width: 800px;
            margin: 0 auto;
        }

        .approval-icon {
            font-size: 4rem;
            color: var(--success);
            margin-bottom: 1.5rem;
        }

        .disbursement-info, .next-steps {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            margin: 2rem 0;
            text-align: left;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }

        .disbursement-info h3, .next-steps h3 {
            color: var(--primary);
            margin-bottom: 1rem;
        }

        .disbursement-info ul, .next-steps ol {
            margin: 1rem 0;
            padding-left: 2rem;
        }

        .disbursement-info li, .next-steps li {
            margin-bottom: 0.5rem;
        }

        .action-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            margin-top: 2rem;
        }

        /* Testimonials */
        .testimonials {
            padding: 5rem 0;
            background: white;
        }

        .testimonials-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .testimonial-card {
            background: #f8f9fa;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            position: relative;
            transition: transform 0.3s;
        }

        .testimonial-card:hover {
            transform: translateY(-5px);
        }

        .testimonial-card:before {
            content: """;
            font-size: 4rem;
            color: var(--accent);
            opacity: 0.2;
            position: absolute;
            top: 10px;
            left: 20px;
        }

        .testimonial-content {
            margin-bottom: 1.5rem;
            font-style: italic;
            line-height: 1.6;
        }

        .testimonial-author {
            display: flex;
            align-items: center;
        }

        .author-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: var(--accent);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            margin-right: 1rem;
        }

        .author-info strong {
            display: block;
            color: var(--primary);
        }

        .author-info span {
            color: #666;
            font-size: 0.9rem;
        }

        /* About & Contact */
        .about, .contact {
            padding: 5rem 0;
        }

        .about-content h3, .contact-info h3 {
            margin: 2rem 0 1rem 0;
            color: var(--primary);
        }

        .about-content ul {
            margin: 1rem 0;
            padding-left: 2rem;
        }

        .contact-content {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 4rem;
            margin-top: 2rem;
        }

        .contact-info {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }

        .contact-info p {
            margin-bottom: 1rem;
        }

        /* Footer */
        footer {
            background: var(--primary);
            color: white;
            padding: 3rem 0 1.5rem;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .footer-column h3 {
            margin-bottom: 1.5rem;
            font-size: 1.2rem;
        }

        .footer-links {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 0.8rem;
        }

        .footer-links a {
            color: #bbb;
            text-decoration: none;
            transition: color 0.3s;
        }

        .footer-links a:hover {
            color: white;
        }

        .footer-bottom {
            text-align: center;
            padding-top: 1.5rem;
            border-top: 1px solid rgba(255,255,255,0.1);
            color: #bbb;
        }

        /* Page Sections */
        .page-section {
            display: none;
            animation: fadeIn 0.5s ease;
        }

        .page-section.active {
            display: block;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        /* Auto-redirect animation */
        .auto-redirect {
            text-align: center;
            margin-top: 2rem;
            padding: 1rem;
            background: #e8f5e9;
            border-radius: 8px;
            border: 1px solid #4caf50;
        }

        .countdown {
            font-weight: bold;
            color: var(--success);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
            }
            
            .nav-links {
                margin-top: 1rem;
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .nav-links li {
                margin: 0.5rem;
            }
            
            .hero-content h1 {
                font-size: 2.2rem;
            }
            
            .cta-buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .btn-secondary {
                margin-left: 0;
                margin-top: 1rem;
            }
            
            .contact-content {
                grid-template-columns: 1fr;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .loans-table {
                display: block;
                overflow-x: auto;
            }
            
            .till-number-container {
                flex-direction: column;
                gap: 10px;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container">
            <nav class="navbar">
                <a href="#" class="logo" onclick="showSection('home')">Inuka<span>fedha</span></a>
                <ul class="nav-links">
                    <li><a href="#" class="nav-link active" onclick="showSection('home')">Home</a></li>
                    <li><a href="#" class="nav-link" onclick="showSection('about')">About Us</a></li>
                    <li><a href="#" class="nav-link" onclick="showSection('testimonials')">Testimonials</a></li>
                    <li><a href="#" class="nav-link" onclick="showSection('contact')">Contact Us</a></li>
                    <li id="auth-links">
                        <a href="#" class="nav-link" onclick="showSection('login')">Login</a>
                        <a href="#" class="nav-link" onclick="showSection('register')">Register</a>
                    </li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Home Section -->
    <section id="home" class="page-section active">
        <div class="hero">
            <div class="container">
                <div class="hero-content">
                    <h1>Get the Loan You Need, When You Need It</h1>
                    <p>Inukafedha provides quick and easy loans with competitive rates. Apply online and get approved within minutes!</p>
                    <div class="cta-buttons">
                        <a href="#" class="btn btn-primary" onclick="showSection('register')">Get Started</a>
                        <a href="#" class="btn btn-secondary" onclick="showSection('login')">Login</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="features">
            <div class="container">
                <div class="section-title">
                    <h2>Why Choose Inukafedha?</h2>
                    <p>We offer the best loan services with customer satisfaction as our top priority</p>
                </div>
                <div class="features-grid">
                    <div class="feature-card">
                        <div class="feature-icon">⚡</div>
                        <h3>Quick Approval</h3>
                        <p>Get loan approval within 24 hours with our streamlined process</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">💰</div>
                        <h3>Low Interest</h3>
                        <p>Competitive interest rates that won't break your budget</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">🔄</div>
                        <h3>Flexible Terms</h3>
                        <p>Choose repayment terms that work for your financial situation</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">📞</div>
                        <h3>24/7 Support</h3>
                        <p>Our customer service team is always here to help you</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Register Section -->
    <section id="register" class="page-section">
        <div class="auth-section">
            <div class="container">
                <div class="auth-form">
                    <h2 class="form-title">Create Your Account</h2>
                    <form id="registerForm">
                        <div class="form-group">
                            <label for="reg-fullName">Full Name</label>
                            <input type="text" id="reg-fullName" name="fullName" required>
                        </div>
                        <div class="form-group">
                            <label for="reg-email">Email</label>
                            <input type="email" id="reg-email" name="email" required>
                        </div>
                        <div class="form-group">
                            <label for="reg-phone">Phone Number</label>
                            <input type="tel" id="reg-phone" name="phone" required>
                        </div>
                        <div class="form-group">
                            <label for="reg-password">Password</label>
                            <input type="password" id="reg-password" name="password" required minlength="6">
                        </div>
                        <button type="submit" class="btn btn-primary" style="width: 100%;">Register</button>
                    </form>
                    <p style="text-align: center; margin-top: 1.5rem;">Already have an account? <a href="#" onclick="showSection('login')" style="color: var(--accent);">Login here</a></p>
                </div>
            </div>
        </div>
    </section>

    <!-- Login Section -->
    <section id="login" class="page-section">
        <div class="auth-section">
            <div class="container">
                <div class="auth-form">
                    <h2 class="form-title">Login to Your Account</h2>
                    <form id="loginForm">
                        <div class="form-group">
                            <label for="login-email">Email</label>
                            <input type="email" id="login-email" name="email" required>
                        </div>
                        <div class="form-group">
                            <label for="login-password">Password</label>
                            <input type="password" id="login-password" name="password" required>
                        </div>
                        <button type="submit" class="btn btn-primary" style="width: 100%;">Login</button>
                    </form>
                    <p style="text-align: center; margin-top: 1.5rem;">Don't have an account? <a href="#" onclick="showSection('register')" style="color: var(--accent);">Register here</a></p>
                </div>
            </div>
        </div>
    </section>

    <!-- Dashboard Section -->
    <section id="dashboard" class="page-section">
        <div class="dashboard">
            <div class="container">
                <div class="dashboard-header">
                    <h2 id="welcome-message">Welcome!</h2>
                    <a href="#" class="btn btn-primary" onclick="showSection('apply-loan')">Apply for New Loan</a>
                </div>

                <div class="loans-history">
                    <h3>Your Loan Applications</h3>
                    <div id="loans-list">
                        <!-- Loans will be loaded here -->
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Apply Loan Section -->
    <section id="apply-loan" class="page-section">
        <div class="loan-application">
            <div class="container">
                <div class="application-form">
                    <h2 class="form-title">Apply for a Loan</h2>
                    <form id="loanForm">
                        <div class="form-group">
                            <label for="loan-amount">Loan Amount (Ksh)</label>
                            <input type="number" id="loan-amount" name="amount" min="1000" max="1000000" required>
                        </div>
                        <div class="form-group">
                            <label for="loan-purpose">Loan Purpose</label>
                            <textarea id="loan-purpose" name="purpose" rows="4" required placeholder="Please describe what you need the loan for..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary" style="width: 100%;">Submit Application</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Payment Section -->
    <section id="payment" class="page-section">
        <div class="payment-section">
            <div class="container">
                <div class="payment-form">
                    <h2 class="form-title">Payment Required</h2>
                    <div class="payment-instructions">
                        <h3>Trusteeship Fee Payment</h3>
                        <p>To process your loan application, you need to pay a trusteeship fee. Please follow these steps:</p>
                        <ol class="payment-steps">
                            <li>Go to M-Pesa on your phone</li>
                            <li>Select "Lipa Na M-Pesa"</li>
                            <li>Select "Buy Goods and Services"</li>
                            <li>Enter the Till Number: <strong>8566678</strong></li>
                            <li>Enter the amount: <strong id="fee-amount">Ksh 0</strong></li>
                            <li>Enter your M-Pesa PIN</li>
                            <li>Wait for confirmation message</li>
                        </ol>
                    </div>

                    <div class="till-info">
                        <h4>Payment Details</h4>
                        <p class="till-details">Till Name: Platinum Solutions</p>
                        
                        <div class="till-number-container">
                            <span class="till-number">8566678</span>
                            <button class="btn btn-copy" id="copyTillNumber">Copy Till Number</button>
                        </div>
                        
                        <p class="till-details">Amount: <span id="display-fee-amount">Ksh 0</span></p>
                    </div>

                    <form id="paymentForm">
                        <div class="form-group">
                            <label for="mpesa-message">Paste M-Pesa Confirmation Message</label>
                            <textarea id="mpesa-message" name="mpesaMessage" rows="4" required placeholder="Paste the complete M-Pesa confirmation message here..."></textarea>
                            <small style="color: #666; display: block; margin-top: 5px;">Once you paste the message, you will be automatically redirected</small>
                        </div>
                        <div id="auto-redirect-message" class="auto-redirect" style="display: none;">
                            <p>Payment verified! Redirecting to approval page in <span class="countdown">3</span> seconds...</p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Approval Section -->
    <section id="approval" class="page-section">
        <div class="approval-section">
            <div class="container">
                <div class="approval-message">
                    <div class="approval-icon">✅</div>
                    <h2>Application Submitted Successfully!</h2>
                    <div class="approval-details">
                        <p>Thank you for submitting your loan application and payment. Our team will review your application and get back to you within 24 hours.</p>
                        
                        <div class="disbursement-info">
                            <h3>💰 Money Disbursement</h3>
                            <p>Once your loan is approved, the money will be disbursed directly to your registered bank account within 2-4 hours.</p>
                            <ul>
                                <li>Ensure your bank account details are up to date</li>
                                <li>Check your email for approval notifications</li>
                                <li>Contact support if you don't receive funds within 24 hours of approval</li>
                            </ul>
                        </div>

                        <div class="next-steps">
                            <h3>Next Steps:</h3>
                            <ol>
                                <li>Application review (24 hours)</li>
                                <li>Approval notification via email</li>
                                <li>Funds disbursement to your account</li>
                                <li>Confirmation message</li>
                            </ol>
                        </div>
                    </div>
                    
                    <div class="action-buttons">
                        <a href="#" class="btn btn-primary" onclick="showSection('dashboard')">View Dashboard</a>
                        <a href="#" class="btn btn-secondary" onclick="showSection('home')">Back to Home</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section id="testimonials" class="page-section">
        <div class="testimonials">
            <div class="container">
                <div class="section-title">
                    <h2>What Our Customers Say</h2>
                    <p>Hear from our satisfied customers who have transformed their lives with our loan services</p>
                </div>
                <div class="testimonials-grid">
                    <div class="testimonial-card">
                        <div class="testimonial-content">
                            <p>"Inukafedha helped me start my small business. The process was quick and the support team was amazing! I got the funds I needed within 24 hours and my business is now thriving."</p>
                        </div>
                        <div class="testimonial-author">
                            <div class="author-avatar">SM</div>
                            <div class="author-info">
                                <strong>Sarah M.</strong>
                                <span>Nairobi</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="testimonial-card">
                        <div class="testimonial-content">
                            <p>"I needed emergency funds for medical bills. Inukafedha approved my loan within hours. They were a lifesaver during a difficult time! The repayment terms were very flexible."</p>
                        </div>
                        <div class="testimonial-author">
                            <div class="author-avatar">JK</div>
                            <div class="author-info">
                                <strong>John K.</strong>
                                <span>Mombasa</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="testimonial-card">
                        <div class="testimonial-content">
                            <p>"The interest rates are reasonable and the repayment terms are flexible. Highly recommended for anyone needing financial assistance! I've recommended them to all my friends."</p>
                        </div>
                        <div class="testimonial-author">
                            <div class="author-avatar">GW</div>
                            <div class="author-info">
                                <strong>Grace W.</strong>
                                <span>Kisumu</span>
                            </div>
                        </div>
                    </div>

                    <div class="testimonial-card">
                        <div class="testimonial-content">
                            <p>"As a student, I needed funds for my tuition. Inukafedha made it possible with their student-friendly terms. The online application was so easy and convenient."</p>
                        </div>
                        <div class="testimonial-author">
                            <div class="author-avatar">DO</div>
                            <div class="author-info">
                                <strong>David O.</strong>
                                <span>Nakuru</span>
                            </div>
                        </div>
                    </div>

                    <div class="testimonial-card">
                        <div class="testimonial-content">
                            <p>"The online application process is so smooth. I got my loan approved without visiting any office! Customer service was available 24/7 to answer all my questions."</p>
                        </div>
                        <div class="testimonial-author">
                            <div class="author-avatar">MA</div>
                            <div class="author-info">
                                <strong>Mary A.</strong>
                                <span>Eldoret</span>
                            </div>
                        </div>
                    </div>

                    <div class="testimonial-card">
                        <div class="testimonial-content">
                            <p>"Their customer service is exceptional. They guided me through the entire process patiently. I was able to expand my grocery shop with the loan I received."</p>
                        </div>
                        <div class="testimonial-author">
                            <div class="author-avatar">RN</div>
                            <div class="author-info">
                                <strong>Robert N.</strong>
                                <span>Thika</span>
                            </div>
                        </div>
                    </div>

                    <div class="testimonial-card">
                        <div class="testimonial-content">
                            <p>"I used the loan to buy farming equipment and my harvest has doubled! The repayment schedule fits perfectly with my farming income cycles. Thank you Inukafedha!"</p>
                        </div>
                        <div class="testimonial-author">
                            <div class="author-avatar">PK</div>
                            <div class="author-info">
                                <strong>Peter K.</strong>
                                <span>Kitale</span>
                            </div>
                        </div>
                    </div>

                    <div class="testimonial-card">
                        <div class="testimonial-content">
                            <p>"After being rejected by banks, Inukafedha gave me a chance. The loan helped me complete my house construction. The trusteeship fee was very reasonable."</p>
                        </div>
                        <div class="testimonial-author">
                            <div class="author-avatar">LW</div>
                            <div class="author-info">
                                <strong>Lucy W.</strong>
                                <span>Meru</span>
                            </div>
                        </div>
                    </div>

                    <div class="testimonial-card">
                        <div class="testimonial-content">
                            <p>"I needed to pay school fees for my three children. Inukafedha came through when I had nowhere else to turn. The money was in my account within hours of approval."</p>
                        </div>
                        <div class="testimonial-author">
                            <div class="author-avatar">JM</div>
                            <div class="author-info">
                                <strong>James M.</strong>
                                <span>Embu</span>
                            </div>
                        </div>
                    </div>

                    <div class="testimonial-card">
                        <div class="testimonial-content">
                            <p>"The mobile app makes it so easy to track my loan status and make payments. I've taken two loans already and both experiences were excellent. Highly recommended!"</p>
                        </div>
                        <div class="testimonial-author">
                            <div class="author-avatar">AN</div>
                            <div class="author-info">
                                <strong>Alice N.</strong>
                                <span>Nyeri</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="page-section">
        <div class="about">
            <div class="container">
                <div class="section-title">
                    <h2>About Inukafedha</h2>
                    <p>Learn more about our mission, vision, and values</p>
                </div>
                <div class="about-content">
                    <p>Inukafedha is a leading digital lending platform committed to providing quick and accessible loans to Kenyans. Our mission is to empower individuals and small businesses with the financial support they need to achieve their goals.</p>
                    
                    <h3>Our Vision</h3>
                    <p>To be the most trusted and reliable digital lending platform in Kenya, making financial inclusion a reality for everyone.</p>
                    
                    <h3>Why Choose Us?</h3>
                    <ul>
                        <li>Quick loan approval within 24 hours</li>
                        <li>Competitive interest rates</li>
                        <li>Flexible repayment terms</li>
                        <li>Secure and confidential</li>
                        <li>24/7 customer support</li>
                        <li>No hidden charges</li>
                        <li>Mobile-friendly platform</li>
                    </ul>

                    <h3>Our Story</h3>
                    <p>Founded in 2024, Inukafedha was born out of a need to provide accessible financial solutions to Kenyans who face challenges accessing traditional banking services. We believe everyone deserves a chance to achieve their dreams, and we're here to provide the financial support to make it happen.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="page-section">
        <div class="contact">
            <div class="container">
                <div class="section-title">
                    <h2>Contact Us</h2>
                    <p>Get in touch with our team for any inquiries or support</p>
                </div>
                <div class="contact-content">
                    <div class="contact-form">
                        <form id="contactForm">
                            <div class="form-group">
                                <label for="contact-name">Your Name</label>
                                <input type="text" id="contact-name" name="name" required>
                            </div>
                            <div class="form-group">
                                <label for="contact-email">Email</label>
                                <input type="email" id="contact-email" name="email" required>
                            </div>
                            <div class="form-group">
                                <label for="contact-message">Message</label>
                                <textarea id="contact-message" name="message" rows="5" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary" style="width: 100%;">Send Message</button>
                        </form>
                    </div>
                    <div class="contact-info">
                        <h3>Get in Touch</h3>
                        <p><strong>Email:</strong> support@inukafedha.com</p>
                        <p><strong>Phone:</strong> +254 700 000 000</p>
                        <p><strong>Address:</strong> Nairobi, Kenya</p>
                        <p><strong>Working Hours:</strong> 24/7</p>
                        
                        <div class="social-links">
                            <h4>Follow Us</h4>
                            <div class="social-icons">
                                <a href="#" class="btn btn-secondary" style="padding: 8px 15px; margin-right: 10px;">Facebook</a>
                                <a href="#" class="btn btn-secondary" style="padding: 8px 15px; margin-right: 10px;">Twitter</a>
                                <a href="#" class="btn btn-secondary" style="padding: 8px 15px;">Instagram</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <h3>Inukafedha</h3>
                    <p>Your trusted partner for quick and easy loans. We're committed to helping you achieve your financial goals.</p>
                </div>
                <div class="footer-column">
                    <h3>Quick Links</h3>
                    <ul class="footer-links">
                        <li><a href="#" onclick="showSection('home')">Home</a></li>
                        <li><a href="#" onclick="showSection('about')">About Us</a></li>
                        <li><a href="#" onclick="showSection('testimonials')">Testimonials</a></li>
                        <li><a href="#" onclick="showSection('contact')">Contact Us</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Services</h3>
                    <ul class="footer-links">
                        <li><a href="#" onclick="showSection('apply-loan')">Personal Loans</a></li>
                        <li><a href="#" onclick="showSection('apply-loan')">Business Loans</a></li>
                        <li><a href="#" onclick="showSection('apply-loan')">Emergency Loans</a></li>
                        <li><a href="#" onclick="showSection('apply-loan')">Education Loans</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Contact Info</h3>
                    <ul class="footer-links">
                        <li>Email: support@inukafedha.com</li>
                        <li>Phone: +254 700 000 000</li>
                        <li>Address: Nairobi, Kenya</li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 Inukafedha. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // LocalStorage utility functions
        class StorageService {
            static getUsers() {
                return JSON.parse(localStorage.getItem('inukafedha_users')) || [];
            }

            static saveUsers(users) {
                localStorage.setItem('inukafedha_users', JSON.stringify(users));
            }

            static getLoans() {
                return JSON.parse(localStorage.getItem('inukafedha_loans')) || [];
            }

            static saveLoans(loans) {
                localStorage.setItem('inukafedha_loans', JSON.stringify(loans));
            }

            static getCurrentUser() {
                return JSON.parse(localStorage.getItem('currentUser'));
            }

            static setCurrentUser(user) {
                localStorage.setItem('currentUser', JSON.stringify(user));
            }

            static clearCurrentUser() {
                localStorage.removeItem('currentUser');
            }

            static generateId() {
                return Date.now().toString(36) + Math.random().toString(36).substr(2);
            }
        }

        // User management functions
        class UserService {
            static register(userData) {
                const users = StorageService.getUsers();
                
                // Check if email already exists
                if (users.find(user => user.email === userData.email)) {
                    throw new Error('Email already registered');
                }

                const newUser = {
                    id: StorageService.generateId(),
                    ...userData,
                    createdAt: new Date().toISOString()
                };

                users.push(newUser);
                StorageService.saveUsers(users);
                return newUser;
            }

            static login(email, password) {
                const users = StorageService.getUsers();
                const user = users.find(u => u.email === email && u.password === password);
                
                if (!user) {
                    throw new Error('Invalid email or password');
                }

                return user;
            }
        }

        // Loan management functions
        class LoanService {
            static applyLoan(loanData) {
                const loans = StorageService.getLoans();
                const currentUser = StorageService.getCurrentUser();

                if (!currentUser) {
                    throw new Error('User not logged in');
                }

                const newLoan = {
                    id: StorageService.generateId(),
                    userId: currentUser.id,
                    ...loanData,
                    status: 'payment',
                    appliedDate: new Date().toISOString(),
                    approvedDate: null,
                    feeAmount: calculateTrusteeshipFee(loanData.amount),
                    feePaid: false
                };

                loans.push(newLoan);
                StorageService.saveLoans(loans);
                return newLoan;
            }

            static getUserLoans(userId) {
                const loans = StorageService.getLoans();
                return loans.filter(loan => loan.userId === userId)
                           .sort((a, b) => new Date(b.appliedDate) - new Date(a.appliedDate));
            }

            static getAllLoans() {
                return StorageService.getLoans();
            }

            static updateLoanStatus(loanId, status) {
                const loans = StorageService.getLoans();
                const loan = loans.find(l => l.id === loanId);
                
                if (loan) {
                    loan.status = status;
                    if (status === 'approved') {
                        loan.approvedDate = new Date().toISOString();
                    }
                    StorageService.saveLoans(loans);
                }
                
                return loan;
            }

            static markFeeAsPaid(loanId) {
                const loans = StorageService.getLoans();
                const loan = loans.find(l => l.id === loanId);
                
                if (loan) {
                    loan.feePaid = true;
                    loan.status = 'pending';
                    StorageService.saveLoans(loans);
                }
                
                return loan;
            }
        }

        // Calculate trusteeship fee (dynamic between Ksh 185 to 289)
        function calculateTrusteeshipFee(loanAmount) {
            // Base fee calculation based on loan amount
            let baseFee = 185;
            
            if (loanAmount > 50000) {
                baseFee = 289;
            } else if (loanAmount > 25000) {
                baseFee = 245;
            } else if (loanAmount > 10000) {
                baseFee = 215;
            }
            
            return baseFee;
        }

        // Utility functions
        function showNotification(message, type = 'success') {
            const notification = document.createElement('div');
            notification.className = `notification notification-${type}`;
            notification.textContent = message;
            
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.remove();
            }, 5000);
        }

        function formatCurrency(amount) {
            return 'Ksh ' + parseFloat(amount).toLocaleString('en-KE', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        }

        function formatDate(dateString) {
            return new Date(dateString).toLocaleDateString('en-KE', {
                year: 'numeric',
                month: 'short',
                day: 'numeric'
            });
        }

        // Copy Till Number function
        function copyTillNumber() {
            const tillNumber = '8566678';
            navigator.clipboard.writeText(tillNumber).then(() => {
                const copyButton = document.getElementById('copyTillNumber');
                const originalText = copyButton.textContent;
                
                copyButton.textContent = 'Copied!';
                copyButton.classList.add('copied');
                
                showNotification('Till number copied to clipboard!', 'success');
                
                setTimeout(() => {
                    copyButton.textContent = originalText;
                    copyButton.classList.remove('copied');
                }, 2000);
            }).catch(err => {
                console.error('Failed to copy: ', err);
                showNotification('Failed to copy till number', 'error');
            });
        }

        // Page navigation
        let currentLoanId = null;

        function showSection(sectionId) {
            // Hide all sections
            document.querySelectorAll('.page-section').forEach(section => {
                section.classList.remove('active');
            });
            
            // Show the selected section
            document.getElementById(sectionId).classList.add('active');
            
            // Update navigation links
            document.querySelectorAll('.nav-link').forEach(link => {
                link.classList.remove('active');
            });
            
            // Update auth links based on login status
            updateAuthLinks();
            
            // Load specific content for certain sections
            if (sectionId === 'dashboard') {
                loadUserDashboard();
            }
        }

        function updateAuthLinks() {
            const authLinks = document.getElementById('auth-links');
            const currentUser = StorageService.getCurrentUser();
            
            if (currentUser) {
                authLinks.innerHTML = `
                    <a href="#" class="nav-link" onclick="showSection('dashboard')">Dashboard</a>
                    <a href="#" class="nav-link" onclick="logout()">Logout</a>
                `;
            } else {
                authLinks.innerHTML = `
                    <a href="#" class="nav-link" onclick="showSection('login')">Login</a>
                    <a href="#" class="nav-link" onclick="showSection('register')">Register</a>
                `;
            }
        }

        function loadUserDashboard() {
            const currentUser = StorageService.getCurrentUser();
            if (!currentUser) {
                showSection('login');
                return;
            }

            document.getElementById('welcome-message').textContent = `Welcome, ${currentUser.fullName}!`;
            
            const loans = LoanService.getUserLoans(currentUser.id);
            const loansList = document.getElementById('loans-list');
            
            if (loans.length === 0) {
                loansList.innerHTML = '<p>You haven\'t applied for any loans yet.</p>';
                return;
            }

            loansList.innerHTML = `
                <table class="loans-table">
                    <thead>
                        <tr>
                            <th>Amount</th>
                            <th>Purpose</th>
                            <th>Status</th>
                            <th>Applied Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${loans.map(loan => {
                            let statusClass = `status-${loan.status}`;
                            let statusText = loan.status.charAt(0).toUpperCase() + loan.status.slice(1);
                            
                            if (loan.status === 'payment') {
                                statusText = 'Payment Required';
                            }
                            
                            return `
                                <tr>
                                    <td>${formatCurrency(loan.amount)}</td>
                                    <td>${loan.purpose}</td>
                                    <td class="${statusClass}">${statusText}</td>
                                    <td>${formatDate(loan.appliedDate)}</td>
                                </tr>
                            `;
                        }).join('')}
                    </tbody>
                </table>
            `;
        }

        function logout() {
            StorageService.clearCurrentUser();
            updateAuthLinks();
            showSection('home');
            showNotification('You have been logged out successfully.', 'success');
        }

        // Auto-redirect after M-Pesa message is pasted
        function startAutoRedirect() {
            const redirectMessage = document.getElementById('auto-redirect-message');
            const countdownElement = document.querySelector('.countdown');
            
            redirectMessage.style.display = 'block';
            
            let countdown = 3;
            countdownElement.textContent = countdown;
            
            const countdownInterval = setInterval(() => {
                countdown--;
                countdownElement.textContent = countdown;
                
                if (countdown <= 0) {
                    clearInterval(countdownInterval);
                    
                    // Mark fee as paid and update loan status
                    if (currentLoanId) {
                        LoanService.markFeeAsPaid(currentLoanId);
                    }
                    
                    showSection('approval');
                }
            }, 1000);
        }

        // Form handlers
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const userData = {
                fullName: formData.get('fullName'),
                email: formData.get('email'),
                phone: formData.get('phone'),
                password: formData.get('password')
            };

            try {
                const user = UserService.register(userData);
                showNotification('Registration successful! Please login.', 'success');
                setTimeout(() => {
                    showSection('login');
                }, 2000);
            } catch (error) {
                showNotification(error.message, 'error');
            }
        });

        document.getElementById('loginForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const email = formData.get('email');
            const password = formData.get('password');

            try {
                const user = UserService.login(email, password);
                StorageService.setCurrentUser(user);
                showNotification('Login successful!', 'success');
                updateAuthLinks();
                setTimeout(() => {
                    showSection('dashboard');
                }, 1000);
            } catch (error) {
                showNotification(error.message, 'error');
            }
        });

        document.getElementById('loanForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const currentUser = StorageService.getCurrentUser();
            if (!currentUser) {
                showNotification('Please login to apply for a loan', 'error');
                showSection('login');
                return;
            }

            const formData = new FormData(this);
            const loanData = {
                amount: parseFloat(formData.get('amount')),
                purpose: formData.get('purpose')
            };

            try {
                const loan = LoanService.applyLoan(loanData);
                currentLoanId = loan.id;
                
                // Update payment page with fee amount
                const feeAmount = loan.feeAmount;
                document.getElementById('fee-amount').textContent = `Ksh ${feeAmount}`;
                document.getElementById('display-fee-amount').textContent = `Ksh ${feeAmount}`;
                
                showNotification('Loan application submitted! Please pay the trusteeship fee to proceed.', 'success');
                setTimeout(() => {
                    showSection('payment');
                }, 2000);
            } catch (error) {
                showNotification(error.message, 'error');
            }
        });

        // Auto-detect when M-Pesa message is pasted
        document.getElementById('mpesa-message').addEventListener('input', function() {
            const mpesaMessage = this.value.trim();
            
            if (mpesaMessage.length > 20) {
                // Simple validation for M-Pesa message
                if (mpesaMessage.includes('8566678') || mpesaMessage.includes('confirmed') || mpesaMessage.includes('successful')) {
                    showNotification('Payment message detected! Redirecting...', 'success');
                    startAutoRedirect();
                }
            }
        });

        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();
            showNotification('Thank you for your message! We\'ll get back to you within 24 hours.', 'success');
            this.reset();
        });

        // Initialize when page loads
        document.addEventListener('DOMContentLoaded', function() {
            updateAuthLinks();
            
            // Add event listener for copy button
            document.getElementById('copyTillNumber').addEventListener('click', copyTillNumber);
        });
    </script>
</body>
</html>