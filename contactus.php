<?php
include 'includes/nav.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Us | Professional Support</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    

    <style>
       :root {
          --primary-color: #9f7aea;
          --primary-dark: #6b46c1;
          --secondary-color: #b794f4;
          --dark-bg: #12091f;
          --darker-bg: #0b0415;
          --text-light: #f3e8ff;
          --text-muted: #c4b5fd;
          --border-color: #2a1f3d;
          --card-bg: #1b102d;
          --accent-color: #7c3aed;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(  #1d0e35ff,  #2a1f3d);
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            color: var(--dark);
            min-height: 100vh;
   
        }

        .container {
            max-width: 1200px;
            width: 100%;
            margin: 0 auto;
        }

        /* Contact Card */
        .contact-card {
            background: white;
            border-radius: var(--radius);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            display: grid;
            grid-template-columns: 1fr 1.2fr;
            min-height: 700px;
            margin:100px;
        }

        @media (max-width: 992px) {
            .contact-card {
                grid-template-columns: 1fr;
                min-height: auto;
            }
        }

        /* Left Side */
 .contact-left {
    background-color: #1e0538ff; /* dark purple */
    color: #ffffff;
    padding: 50px 40px;
    display: flex;
    flex-direction: column;
    justify-content: center;
}


        .contact-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 20px;
            line-height: 1.2;
        }

        .contact-subtitle {
            font-size: 1.1rem;
            opacity: 0.9;
            margin-bottom: 40px;
            line-height: 1.6;
        }

        /* Contact Methods */
        .contact-method {
            display: flex;
            align-items: flex-start;
            gap: 20px;
            margin-bottom: 30px;
            padding-bottom: 30px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }

        .contact-method:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .method-icon {
            width: 60px;
            height: 60px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            flex-shrink: 0;
        }

        .method-content h4 {
            font-size: 1.3rem;
            margin-bottom: 8px;
            font-weight: 600;
        }

        .method-content p {
            opacity: 0.9;
            margin-bottom: 5px;
            font-size: 0.95rem;
        }

        .method-content a {
            color: white;
            text-decoration: none;
            display: block;
            margin-top: 5px;
            transition: opacity 0.3s;
            font-weight: 500;
        }

        .method-content a:hover {
            opacity: 0.8;
            text-decoration: underline;
        }

        /* Social Links */
        .social-links {
            display: flex;
            gap: 15px;
            margin-top: 40px;
        }

        .social-link {
            width: 45px;
            height: 45px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.2rem;
            text-decoration: none;
            transition: var(--transition);
        }

        .social-link:hover {
            background: white;
            color: #1b102d;
            transform: translateY(-3px);
        }

        /* Right Side */
        .contact-right {
            padding: 50px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: white;
        }

        .form-title {
            font-size: 2rem;
            color: var(--dark);
            margin-bottom: 15px;
            font-weight: 700;
        }

        .form-description {
            color: var(--gray);
            margin-bottom: 40px;
            font-size: 1.05rem;
        }

        /* Form Styles */
        .form-group {
            margin-bottom: 25px;
        }

        .form-label {
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--dark);
            font-size: 1.05rem;
        }

        .form-control {
            padding: 15px 20px;
            border: 2px solid #e9ecef;
            border-radius: 10px;
            font-size: 1rem;
            transition: var(--transition);
            background: #f8f9fa;
        }

        .form-control:focus {
            outline: none;
            border-color: #392757ff;
            box-shadow: 0 0 0 3px rgba(147, 67, 238, 0.1);
            background: white;
        }

        textarea.form-control {
            min-height: 150px;
            resize: vertical;
        }

        select.form-control {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%231f2937' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 20px center;
            background-size: 16px;
        }

        /* Submit Button */
        .submit-btn {
            background: linear-gradient(#1b102d);
            color: white;
            border: none;
            padding: 18px 40px;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 10px;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 10px;
            width: 100%;
        }

        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(141, 67, 238, 0.3);
        }

        /* Status Messages */
        .alert {
            padding: 15px;
            border-radius: 10px;
            margin-top: 20px;
            display: none;
            animation: fadeIn 0.5s;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .alert-success {
            background: #d4edda;
            color: #123019ff;
            border: 1px solid #c3e6cb;
        }

        .alert-danger {
            background: #f8d7da;
            color: #29153aff;
            border: 1px solid #f5c6cb;
        }

        /* Chatbot Styles */
        .chatbot-container {
            position: fixed;
            bottom: 25px;
            right: 25px;
            z-index: 1000;
        }

        .chatbot-toggle {
            width: 65px;
            height: 65px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            border: none;
            font-size: 1.8rem;
            cursor: pointer;
            box-shadow: 0 10px 30px rgba(147, 67, 238, 0.4);
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .chatbot-toggle:hover {
            transform: scale(1.1);
            box-shadow: 0 15px 40px rgba(133, 75, 228, 0.5);
        }

        .chatbot-window {
            position: absolute;
            bottom: 85px;
            right: 0;
            width: 350px;
            max-width: 90vw;
            height: 450px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
            display: none;
            flex-direction: column;
            overflow: hidden;
            border: 1px solid #e9ecef;
        }

        .chatbot-window.active {
            display: flex;
        }

        .chatbot-header {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .chatbot-header h3 {
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.2rem;
        }

        .chatbot-body {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
            background: #f8f9fa;
        }

        .message {
            margin-bottom: 15px;
            padding: 12px 15px;
            border-radius: 12px;
            max-width: 85%;
            line-height: 1.5;
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .bot-message {
            background: white;
            border: 1px solid #e9ecef;
            border-bottom-left-radius: 5px;
        }

        .user-message {
            background: var(--primary);
            color: white;
            margin-left: auto;
            border-bottom-right-radius: 5px;
        }

        .chatbot-input {
            padding: 15px;
            border-top: 1px solid #e9ecef;
            display: flex;
            gap: 10px;
            background: white;
        }

        .chatbot-input input {
            flex: 1;
            padding: 12px 15px;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            font-size: 1rem;
            transition: var(--transition);
        }

        .chatbot-input input:focus {
            outline: none;
            border-color: var(--primary);
        }

        .chatbot-input button {
            background: var(--primary);
            color: white;
            border: none;
            width: 45px;
            height: 45px;
            border-radius: 8px;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .chatbot-input button:hover {
            background: var(--secondary);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .contact-left, .contact-right {
                padding: 40px 30px;
            }
            
            .contact-title {
                font-size: 2rem;
            }
            
            .form-title {
                font-size: 1.8rem;
            }
            
            .chatbot-window {
                width: 320px;
                right: 10px;
            }
        }

        @media (max-width: 480px) {
            .contact-left, .contact-right {
                padding: 30px 20px;
            }
            
            .contact-method {
                flex-direction: column;
                text-align: center;
            }
            
            .method-icon {
                margin: 0 auto 15px;
            }
            
            body {
                padding: 10px;
            }
            
            .chatbot-window {
                width: 300px;
                right: 5px;
            }
        }

        /* Map Container */
        .map-container {
            margin-top: 30px;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .map-container iframe {
            width: 100%;
            height: 250px;
            border: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="contact-card">
            <!-- Left Side - Contact Information -->
            <div class="contact-left">
                <h1 class="contact-title">Contact Us</h1>
                <p class="contact-subtitle">Get in touch with our team. We're here to help you with any questions or support needs.</p>
                
                <div class="contact-methods">
                    <div class="contact-method">
                        <div class="method-icon">
                            <i class="fas fa-phone-alt"></i>
                        </div>
                        <div class="method-content">
                            <h4>Call Us</h4>
                            <p>Speak directly with our support team</p>
                            <a href="tel:+11234567890">+1 (234) 567-8900</a>
                            <a href="tel:+11234567891">+1 (234) 567-8901 (Sales)</a>
                        </div>
                    </div>
                    
                    <div class="contact-method">
                        <div class="method-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="method-content">
                            <h4>Email Us</h4>
                            <p>Send us a detailed message</p>
                            <a href="mailto:support@company.com">support@company.com</a>
                            <a href="mailto:info@company.com">info@company.com</a>
                        </div>
                    </div>
                    
                    <div class="contact-method">
                        <div class="method-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="method-content">
                            <h4>Visit Office</h4>
                            <p>Schedule an in-person meeting</p>
                            <a href="https://maps.google.com" target="_blank">123 Business Avenue</a>
                            <p>Suite 500, New York, NY 10001</p>
                        </div>
                    </div>
                </div>

                <!-- Map -->
                <div class="map-container">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3024.177858804427!2d-73.9878446845942!3d40.70555197933205!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c25a315cdf4c9b%3A0x8b934de5cae6faca!2sWall%20St%2C%20New%20York%2C%20NY%2C%20USA!5e0!3m2!1sen!2s!4v1623931234567!5m2!1sen!2s"
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
                
                <div class="social-section mt-4">
                    <h5 class="mb-3">Follow Us</h5>
                    <div class="social-links">
                        <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
            </div>
            
            <!-- Right Side - Contact Form -->
            <div class="contact-right">
                <h2 class="form-title">Send a Message</h2>
                <p class="form-description">Fill out the form below and we'll respond within 24 hours.</p>
                
                <form id="contactForm">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">First Name *</label>
                                <input type="text" class="form-control" id="firstName" placeholder="Enter your first name" required>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Last Name *</label>
                                <input type="text" class="form-control" id="lastName" placeholder="Enter your last name" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Email Address *</label>
                        <input type="email" class="form-control" id="email" placeholder="Enter your email address" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Phone Number</label>
                        <input type="tel" class="form-control" id="phone" placeholder="Enter your phone number (optional)">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Subject *</label>
                        <select class="form-control" id="subject" required>
                            <option value="" disabled selected>Select a subject</option>
                            <option value="general">General Inquiry</option>
                            <option value="support">Technical Support</option>
                            <option value="sales">Sales Question</option>
                            <option value="billing">Billing Inquiry</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Message *</label>
                        <textarea class="form-control" id="message" rows="5" placeholder="Please type your message here..." required></textarea>
                        <div class="d-flex justify-content-between mt-2">
                            <small class="text-muted">Please be as detailed as possible</small>
                            <small class="text-muted" id="charCount">0/500 characters</small>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="newsletter" checked>
                            <label class="form-check-label" for="newsletter">
                                Subscribe to our newsletter for updates
                            </label>
                        </div>
                    </div>
                    
                    <button type="submit" class="submit-btn" id="submitBtn">
                        <i class="fas fa-paper-plane me-2"></i> Send Message
                    </button>
                    
                    <!-- Status Messages -->
                    <div id="successAlert" class="alert alert-success" role="alert">
                        <i class="fas fa-check-circle me-2"></i> Thank you! Your message has been sent successfully.
                    </div>
                    
                    <div id="errorAlert" class="alert alert-danger" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i> Please fill in all required fields.
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Chatbot -->
    <div class="chatbot-container">
        <button class="chatbot-toggle" id="chatbotToggle">
            <i class="fas fa-robot"></i>
        </button>
        
        <div class="chatbot-window" id="chatbotWindow">
            <div class="chatbot-header">
                <h3>
                    <i class="fas fa-robot"></i>
                    AI Assistant
                </h3>
                <button class="btn btn-sm btn-light" onclick="toggleChatbot()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <div class="chatbot-body" id="chatBody">
                <div class="message bot-message">
                    <strong>AI Assistant:</strong> Hello! 👋 How can I help you today?
                </div>
                <div class="message bot-message">
                    You can ask me about:
                    <ul class="mb-0 mt-2">
                        <li>Contact information</li>
                        <li>Business hours</li>
                        <li>Service details</li>
                        <li>General inquiries</li>
                    </ul>
                </div>
            </div>
            
            <div class="chatbot-input">
                <input type="text" id="chatInput" placeholder="Type your message...">
                <button onclick="sendChatMessage()">
                    <i class="fas fa-paper-plane"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Custom JavaScript -->
    <script>
        // Chatbot Functions
        function toggleChatbot() {
            const chatbot = document.getElementById('chatbotWindow');
            chatbot.classList.toggle('active');
            
            // Focus on input when chatbot opens
            if (chatbot.classList.contains('active')) {
                setTimeout(() => {
                    document.getElementById('chatInput').focus();
                }, 100);
            }
        }

        function sendChatMessage() {
            const input = document.getElementById('chatInput');
            const body = document.getElementById('chatBody');
            
            if (!input.value.trim()) return;

            // Add user message
            const userMsg = document.createElement('div');
            userMsg.className = 'message user-message';
            userMsg.innerHTML = `<strong>You:</strong> ${input.value}`;
            body.appendChild(userMsg);

            // Generate AI response
            let reply = "Thank you for contacting us! Our team will respond within 24 hours.";
            const msg = input.value.toLowerCase();
            
            if (msg.includes('hello') || msg.includes('hi') || msg.includes('hey')) {
                reply = "Hello! 😊 How can I assist you today?";
            } else if (msg.includes('phone') || msg.includes('call') || msg.includes('number')) {
                reply = "Our phone number is +1 (234) 567-8900. We're available 24/7 for urgent matters.";
            } else if (msg.includes('email') || msg.includes('mail')) {
                reply = "You can email us at support@company.com. We typically respond within 2 hours.";
            } else if (msg.includes('location') || msg.includes('address') || msg.includes('where')) {
                reply = "Our office is located at 123 Business Avenue, New York, NY 10001. You can find us on the map above.";
            } else if (msg.includes('hour') || msg.includes('open') || msg.includes('time')) {
                reply = "Business hours: Monday-Friday 9AM-6PM, Saturday 10AM-4PM. Sunday closed.";
            } else if (msg.includes('support') || msg.includes('help') || msg.includes('issue')) {
                reply = "For technical support, please fill out the contact form above or call our support line.";
            }

            // Add bot response after delay
            setTimeout(() => {
                const botMsg = document.createElement('div');
                botMsg.className = 'message bot-message';
                botMsg.innerHTML = `<strong>AI Assistant:</strong> ${reply}`;
                body.appendChild(botMsg);
                
                // Scroll to bottom
                body.scrollTop = body.scrollHeight;
            }, 500);

            // Clear input
            input.value = '';
        }

        // Enter key support for chatbot
        document.getElementById('chatInput').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                sendChatMessage();
            }
        });

        // Toggle chatbot with button
        document.getElementById('chatbotToggle').addEventListener('click', toggleChatbot);

        // Form Handling
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Hide alerts
            document.getElementById('successAlert').style.display = 'none';
            document.getElementById('errorAlert').style.display = 'none';
            
            // Validate form
            const firstName = document.getElementById('firstName').value.trim();
            const lastName = document.getElementById('lastName').value.trim();
            const email = document.getElementById('email').value.trim();
            const subject = document.getElementById('subject').value;
            const message = document.getElementById('message').value.trim();
            
            if (!firstName || !lastName || !email || !subject || !message) {
                document.getElementById('errorAlert').style.display = 'block';
                return;
            }
            
            // Email validation
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                document.getElementById('errorAlert').innerHTML = '<i class="fas fa-exclamation-circle me-2"></i> Please enter a valid email address.';
                document.getElementById('errorAlert').style.display = 'block';
                return;
            }
            
            // Show loading
            const submitBtn = document.getElementById('submitBtn');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Sending...';
            submitBtn.disabled = true;
            
            // Simulate API call
            setTimeout(() => {
                // Show success
                document.getElementById('successAlert').style.display = 'block';
                
                // Reset form
                this.reset();
                document.getElementById('charCount').textContent = '0/500 characters';
                
                // Reset button
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
                
                // Scroll to success message
                document.getElementById('successAlert').scrollIntoView({ 
                    behavior: 'smooth', 
                    block: 'center' 
                });
                
                // Log data
                console.log('Form submitted:', {
                    firstName, lastName, email,
                    phone: document.getElementById('phone').value,
                    subject, message,
                    newsletter: document.getElementById('newsletter').checked,
                    timestamp: new Date().toISOString()
                });
            }, 1500);
        });

        // Character counter
        document.getElementById('message').addEventListener('input', function() {
            const count = this.value.length;
            document.getElementById('charCount').textContent = `${count}/500 characters`;
            
            if (count > 500) {
                this.value = this.value.substring(0, 500);
                document.getElementById('charCount').textContent = '500/500 characters';
            }
        });

        // Auto-scroll chatbot messages
        const chatBody = document.getElementById('chatBody');
        const observer = new MutationObserver(function() {
            chatBody.scrollTop = chatBody.scrollHeight;
        });
        
        observer.observe(chatBody, { childList: true });

        // Close chatbot when clicking outside
        document.addEventListener('click', function(event) {
            const chatbot = document.getElementById('chatbotWindow');
            const chatToggle = document.getElementById('chatbotToggle');
            
            if (chatbot.classList.contains('active') && 
                !chatbot.contains(event.target) && 
                !chatToggle.contains(event.target)) {
                chatbot.classList.remove('active');
            }
        });
    </script>
</body>
</html>
<?php
include 'includes/footer.php';
?>