<?php
session_start();
include("../../config/db.php");

// Handle AI query
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['query'])){
    $query = strtolower(trim($_POST['query']));
    $response = [];
    
    // Search for properties based on query
    if(preg_match('/(\d+)/', $query, $matches)){
        $budget = (int)$matches[1];
        $stmt = mysqli_prepare($conn, "SELECT * FROM houses WHERE status = 'available' AND price <= ? LIMIT 5");
        if($stmt){
            mysqli_stmt_bind_param($stmt, "i", $budget);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            $houses = mysqli_fetch_all($result, MYSQLI_ASSOC);
            mysqli_stmt_close($stmt);
            
            if(count($houses) > 0){
                $response['type'] = 'properties';
                $response['message'] = "I found " . count($houses) . " property/properties within your budget of " . number_format($budget) . " RWF:";
                $response['properties'] = $houses;
            } else {
                $response['type'] = 'text';
                $response['message'] = "Sorry, I couldn't find any properties within " . number_format($budget) . " RWF. Try increasing your budget or check our available properties.";
            }
        }
    } elseif(strpos($query, 'kigali') !== false || strpos($query, 'location') !== false){
        $stmt = mysqli_prepare($conn, "SELECT * FROM houses WHERE status = 'available' AND location LIKE ? LIMIT 5");
        if($stmt){
            $location = "%kigali%";
            mysqli_stmt_bind_param($stmt, "s", $location);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            $houses = mysqli_fetch_all($result, MYSQLI_ASSOC);
            mysqli_stmt_close($stmt);
            
            if(count($houses) > 0){
                $response['type'] = 'properties';
                $response['message'] = "Here are properties in Kigali:";
                $response['properties'] = $houses;
            } else {
                $response['type'] = 'text';
                $response['message'] = "No properties found in Kigali at the moment.";
            }
        }
    } else {
        $response['type'] = 'text';
        $responses = [
            "I'd be happy to help you find a rental property! Try asking me about houses within your budget (e.g., 'houses under 150000 RWF') or specify a location like 'Kigali'.",
            "You can ask me things like: 'Show houses under 200000 RWF', 'What's available in Kigali?', or 'Find affordable apartments'.",
            "I can help you filter properties by price and location. What are you looking for in your dream home?"
        ];
        $response['message'] = $responses[array_rand($responses)];
    }
    
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}

// Handle AI rating
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['rate_ai'])){
    $rating = (int)$_POST['rating'];
    $feedback = trim($_POST['feedback']);
    
    if($rating >= 1 && $rating <= 5){
        mysqli_query($conn, "INSERT INTO ai_ratings (rating, feedback, session_id, created_at) VALUES ('$rating', '$feedback', '" . session_id() . "', NOW())");
        echo json_encode(['success' => true, 'message' => 'Thank you for your feedback!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid rating.']);
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Assistant | RentalHouse</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://fontsource.org/files/inter/400.css">
    <link rel="stylesheet" href="https://fontsource.org/files/inter/500.css">
    <link rel="stylesheet" href="https://fontsource.org/files/inter/600.css">
    <link rel="stylesheet" href="https://fontsource.org/files/inter/700.css">
    <style>
        :root {
            --primary-color: #1e3a5f;
            --primary-light: #2c5282;
            --accent-color: #059669;
            --accent-light: #10b981;
            --secondary-color: #7c3aed;
            --text-dark: #1a202c;
            --text-muted: #718096;
            --glass-bg: rgba(255, 255, 255, 0.98);
            --gradient-primary: linear-gradient(135deg, #1e3a5f 0%, #2c5282 100%);
            --gradient-accent: linear-gradient(135deg, #059669 0%, #10b981 100%);
            --gradient-ai: linear-gradient(135deg, #7c3aed 0%, #059669 100%);
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            min-height: 100vh;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('https://image.qwenlm.ai/public_source/b6dfccd5-f523-4bbd-9c4f-1cb33b71a1eb/18fe17dc1-a03c-4700-8b0e-7c9082d1ed63.png') no-repeat center center fixed;
            background-size: cover;
            opacity: 0.3;
            z-index: -1;
        }

        .navbar-professional {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand {
            font-weight: 800;
            background: var(--gradient-ai);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .chat-container {
            max-width: 900px;
            margin: 2rem auto;
            background: var(--glass-bg);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
        }

        .chat-header {
            background: var(--gradient-ai);
            padding: 1.5rem;
            text-align: center;
        }

        .chat-header h2 {
            color: white;
            font-weight: 700;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .chat-header p {
            color: rgba(255, 255, 255, 0.9);
            margin: 0.5rem 0 0 0;
            font-size: 0.9rem;
        }

        .chat-messages {
            height: 500px;
            overflow-y: auto;
            padding: 1.5rem;
            background: #f8fafc;
        }

        .message {
            margin-bottom: 1.5rem;
            display: flex;
            gap: 1rem;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .message.user {
            flex-direction: row-reverse;
        }

        .message-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .message.ai .message-avatar {
            background: var(--gradient-ai);
        }

        .message.user .message-avatar {
            background: var(--gradient-primary);
        }

        .message-avatar i {
            color: white;
            font-size: 1.2rem;
        }

        .message-content {
            max-width: 70%;
            padding: 1rem 1.5rem;
            border-radius: 15px;
            background: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .message.user .message-content {
            background: var(--gradient-primary);
            color: white;
        }

        .message-content p {
            margin: 0;
            line-height: 1.6;
        }

        .property-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            margin-top: 1rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .property-card:hover {
            transform: translateY(-5px);
        }

        .property-card img {
            width: 100%;
            height: 150px;
            object-fit: cover;
        }

        .property-card-body {
            padding: 1rem;
        }

        .property-card-title {
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 0.5rem;
        }

        .property-card-location {
            color: var(--text-muted);
            font-size: 0.85rem;
            margin-bottom: 0.5rem;
        }

        .property-card-price {
            font-size: 1.25rem;
            font-weight: 800;
            background: var(--gradient-accent);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .property-card-btn {
            background: var(--gradient-primary);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
            display: inline-block;
            margin-top: 0.5rem;
            transition: all 0.3s ease;
        }

        .property-card-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(30, 58, 95, 0.3);
            color: white;
        }

        .chat-input {
            padding: 1.5rem;
            background: white;
            border-top: 1px solid #e2e8f0;
        }

        .chat-input-form {
            display: flex;
            gap: 1rem;
        }

        .chat-input input {
            flex: 1;
            padding: 1rem 1.5rem;
            border: 2px solid #e2e8f0;
            border-radius: 50px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .chat-input input:focus {
            outline: none;
            border-color: #7c3aed;
            box-shadow: 0 0 0 4px rgba(124, 58, 237, 0.1);
        }

        .chat-input button {
            background: var(--gradient-ai);
            color: white;
            border: none;
            padding: 1rem 2rem;
            border-radius: 50px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .chat-input button:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 20px rgba(124, 58, 237, 0.4);
        }

        .chat-input button:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .typing-indicator {
            display: flex;
            gap: 0.5rem;
            padding: 1rem;
        }

        .typing-indicator span {
            width: 10px;
            height: 10px;
            background: #7c3aed;
            border-radius: 50%;
            animation: typing 1.4s infinite;
        }

        .typing-indicator span:nth-child(2) { animation-delay: 0.2s; }
        .typing-indicator span:nth-child(3) { animation-delay: 0.4s; }

        @keyframes typing {
            0%, 60%, 100% { transform: translateY(0); }
            30% { transform: translateY(-10px); }
        }

        .rating-section {
            padding: 1.5rem;
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
            text-align: center;
        }

        .rating-stars {
            display: flex;
            justify-content: center;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }

        .rating-star {
            font-size: 2rem;
            color: #e2e8f0;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .rating-star:hover,
        .rating-star.active {
            color: #fbbf24;
            transform: scale(1.2);
        }

        .rating-feedback {
            width: 100%;
            padding: 0.75rem 1.5rem;
            border: 2px solid #e2e8f0;
            border-radius: 50px;
            font-size: 0.9rem;
            margin-bottom: 1rem;
        }

        .rating-feedback:focus {
            outline: none;
            border-color: #7c3aed;
        }

        .suggestions {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            padding: 1rem 1.5rem;
            background: #f1f5f9;
        }

        .suggestion-chip {
            background: white;
            padding: 0.5rem 1rem;
            border-radius: 50px;
            font-size: 0.85rem;
            color: var(--primary-color);
            cursor: pointer;
            transition: all 0.3s ease;
            border: 1px solid #e2e8f0;
        }

        .suggestion-chip:hover {
            background: var(--gradient-ai);
            color: white;
            border-color: #7c3aed;
        }

        .scrollbar-custom::-webkit-scrollbar {
            width: 6px;
        }

        .scrollbar-custom::-webkit-scrollbar-track {
            background: #f1f5f9;
        }

        .scrollbar-custom::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 3px;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-professional fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fa-solid fa-robot me-2"></i>AI Assistant
            </a>
            <div class="d-flex align-items-center gap-3">
                <a href="../houses.php" class="btn btn-outline-success btn-sm">
                    <i class="fa-solid fa-building me-1"></i> Properties
                </a>
            </div>
        </div>
    </nav>

    <!-- Chat Container -->
    <div class="container" style="padding-top: 100px;">
        <div class="chat-container">
            <!-- Header -->
            <div class="chat-header">
                <h2>
                    <i class="fa-solid fa-robot"></i>
                    RentalHouse AI Assistant
                </h2>
                <p>Ask me anything about available properties!</p>
            </div>

            <!-- Messages -->
            <div class="chat-messages scrollbar-custom" id="chatMessages">
                <!-- Welcome Message -->
                <div class="message ai">
                    <div class="message-avatar">
                        <i class="fa-solid fa-robot"></i>
                    </div>
                    <div class="message-content">
                        <p>Hello! 👋 I'm your AI rental assistant. I can help you find properties based on your budget and preferences.</p>
                        <p style="margin-top: 0.5rem;"><strong>Try asking me:</strong></p>
                        <ul style="margin: 0.5rem 0 0 1.5rem; padding: 0;">
                            <li>"Show houses under 150000 RWF"</li>
                            <li>"What's available in Kigali?"</li>
                            <li>"Find affordable apartments"</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Suggestions -->
            <div class="suggestions">
                <span class="suggestion-chip" onclick="sendSuggestion('Show houses under 100000 RWF')">
                    <i class="fa-solid fa-tag me-1"></i>Under 100,000 RWF
                </span>
                <span class="suggestion-chip" onclick="sendSuggestion('Show houses under 200000 RWF')">
                    <i class="fa-solid fa-tag me-1"></i>Under 200,000 RWF
                </span>
                <span class="suggestion-chip" onclick="sendSuggestion('What properties are in Kigali?')">
                    <i class="fa-solid fa-location-dot me-1"></i>Kigali Properties
                </span>
                <span class="suggestion-chip" onclick="sendSuggestion('Find 3-bedroom houses')">
                    <i class="fa-solid fa-bed me-1"></i>3-Bedroom Houses
                </span>
            </div>

            <!-- Input -->
            <div class="chat-input">
                <form class="chat-input-form" id="chatForm">
                    <input type="text" id="userQuery" placeholder="Ask me about available properties..." autocomplete="off">
                    <button type="submit" id="sendBtn">
                        <i class="fa-solid fa-paper-plane me-2"></i>Send
                    </button>
                </form>
            </div>

            <!-- Rating Section -->
            <div class="rating-section">
                <p class="mb-3 fw-semibold">How helpful was the AI assistant?</p>
                <div class="rating-stars" id="ratingStars">
                    <i class="fa-solid fa-star rating-star" data-rating="1"></i>
                    <i class="fa-solid fa-star rating-star" data-rating="2"></i>
                    <i class="fa-solid fa-star rating-star" data-rating="3"></i>
                    <i class="fa-solid fa-star rating-star" data-rating="4"></i>
                    <i class="fa-solid fa-star rating-star" data-rating="5"></i>
                </div>
                <input type="text" class="rating-feedback" id="ratingFeedback" placeholder="Add your feedback (optional)...">
                <button class="btn btn-primary btn-sm" id="submitRating" disabled>
                    <i class="fa-solid fa-paper-plane me-1"></i>Submit Rating
                </button>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        const chatForm = document.getElementById('chatForm');
        const userQuery = document.getElementById('userQuery');
        const chatMessages = document.getElementById('chatMessages');
        const sendBtn = document.getElementById('sendBtn');
        const ratingStars = document.querySelectorAll('.rating-star');
        const submitRating = document.getElementById('submitRating');
        const ratingFeedback = document.getElementById('ratingFeedback');
        
        let selectedRating = 0;

        // Send message
        chatForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const query = userQuery.value.trim();
            if(!query) return;
            
            // Add user message
            addMessage(query, 'user');
            userQuery.value = '';
            
            // Show typing indicator
            showTyping();
            
            // Send to server (same folder - no path needed)
            try {
                const formData = new FormData();
                formData.append('query', query);
                
                const response = await fetch('assistant.php', {
                    method: 'POST',
                    body: formData
                });
                
                const data = await response.json();
                hideTyping();
                
                if(data.type === 'properties' && data.properties){
                    addMessage(data.message, 'ai');
                    addProperties(data.properties);
                } else {
                    addMessage(data.message, 'ai');
                }
            } catch(error) {
                hideTyping();
                addMessage("Sorry, I encountered an error. Please try again.", 'ai');
                console.error('AI Error:', error);
            }
        });

        // Add message to chat
        function addMessage(text, type) {
            const messageDiv = document.createElement('div');
            messageDiv.className = `message ${type}`;
            messageDiv.innerHTML = `
                <div class="message-avatar">
                    <i class="fa-solid ${type === 'user' ? 'fa-user' : 'fa-robot'}"></i>
                </div>
                <div class="message-content">
                    <p>${text}</p>
                </div>
            `;
            chatMessages.appendChild(messageDiv);
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }

        // Add properties to chat
        function addProperties(properties) {
            const propertiesDiv = document.createElement('div');
            propertiesDiv.className = 'row g-3 mt-2';
            
            properties.forEach(prop => {
                const col = document.createElement('div');
                col.className = 'col-md-6 col-lg-4';
                col.innerHTML = `
                    <div class="property-card">
                        <img src="../../uploads/houses/${prop.image}" alt="${prop.title}" onerror="this.src='https://via.placeholder.com/300x200?text=Property'">
                        <div class="property-card-body">
                            <h6 class="property-card-title">${prop.title}</h6>
                            <p class="property-card-location">
                                <i class="fa-solid fa-location-dot me-1"></i>${prop.location}
                            </p>
                            <p class="property-card-price">${parseInt(prop.price).toLocaleString()} RWF</p>
                            <a href="../booking.php?id=${prop.id}" class="property-card-btn">
                                <i class="fa-solid fa-calendar-check me-1"></i>Book Now
                            </a>
                        </div>
                    </div>
                `;
                propertiesDiv.appendChild(col);
            });
            
            chatMessages.appendChild(propertiesDiv);
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }

        // Show typing indicator
        function showTyping() {
            const typingDiv = document.createElement('div');
            typingDiv.className = 'message ai';
            typingDiv.id = 'typingIndicator';
            typingDiv.innerHTML = `
                <div class="message-avatar">
                    <i class="fa-solid fa-robot"></i>
                </div>
                <div class="message-content">
                    <div class="typing-indicator">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                </div>
            `;
            chatMessages.appendChild(typingDiv);
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }

        // Hide typing indicator
        function hideTyping() {
            const typing = document.getElementById('typingIndicator');
            if(typing) typing.remove();
        }

        // Send suggestion
        function sendSuggestion(text) {
            userQuery.value = text;
            chatForm.dispatchEvent(new Event('submit'));
        }

        // Rating system
        ratingStars.forEach(star => {
            star.addEventListener('click', function() {
                selectedRating = this.dataset.rating;
                ratingStars.forEach(s => {
                    s.classList.toggle('active', s.dataset.rating <= selectedRating);
                });
                submitRating.disabled = false;
            });
        });

        // Submit rating
        submitRating.addEventListener('click', async () => {
            if(selectedRating === 0) return;
            
            const formData = new FormData();
            formData.append('rate_ai', '1');
            formData.append('rating', selectedRating);
            formData.append('feedback', ratingFeedback.value);
            
            try {
                const response = await fetch('assistant.php', {
                    method: 'POST',
                    body: formData
                });
                
                const data = await response.json();
                if(data.success){
                    alert('Thank you for your feedback! 🎉');
                    ratingStars.forEach(s => s.classList.remove('active'));
                    ratingFeedback.value = '';
                    submitRating.disabled = true;
                    selectedRating = 0;
                }
            } catch(error) {
                console.error('Rating Error:', error);
            }
        });
    </script>
</body>
</html>