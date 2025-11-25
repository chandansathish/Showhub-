<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShowHub - Movie Ticket Booking</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .header h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
        }

        .nav {
            background: #333;
            padding: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .nav-links {
            display: flex;
            gap: 20px;
        }

        .nav a {
            color: white;
            text-decoration: none;
            padding: 8px 15px;
            border-radius: 5px;
            transition: background 0.3s;
        }

        .nav a:hover {
            background: #555;
        }

        .content {
            padding: 30px;
        }

        .section {
            display: none;
        }

        .section.active {
            display: block;
            animation: fadeIn 0.5s;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
        }

        .form-group input, .form-group select {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            transition: border 0.3s;
        }

        .form-group input:focus, .form-group select:focus {
            outline: none;
            border-color: #667eea;
        }

        .btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: transform 0.3s;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .movie-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .movie-card {
            border: 2px solid #ddd;
            border-radius: 10px;
            padding: 15px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .movie-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            border-color: #667eea;
        }

        .movie-card img {
            width: 100%;
            height: 300px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 10px;
        }

        .movie-card h3 {
            color: #333;
            margin-bottom: 10px;
        }

        .movie-card p {
            color: #666;
            font-size: 14px;
        }

        .showtime-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }

        .showtime-btn {
            padding: 15px;
            border: 2px solid #ddd;
            border-radius: 8px;
            background: white;
            cursor: pointer;
            transition: all 0.3s;
            text-align: center;
        }

        .showtime-btn:hover, .showtime-btn.selected {
            background: #667eea;
            color: white;
            border-color: #667eea;
        }

        .seat-layout {
            margin: 30px 0;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .screen {
            width: 80%;
            height: 10px;
            background: linear-gradient(to bottom, #667eea, transparent);
            margin-bottom: 40px;
            border-radius: 50% 50% 0 0;
            text-align: center;
            color: #667eea;
            padding-top: 15px;
            font-weight: 600;
        }

        .seat-row {
            display: flex;
            gap: 10px;
            margin-bottom: 10px;
        }

        .seat {
            width: 35px;
            height: 35px;
            border: 2px solid #ddd;
            border-radius: 8px 8px 0 0;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
        }

        .seat:hover:not(.booked) {
            background: #667eea;
            color: white;
            transform: scale(1.1);
        }

        .seat.selected {
            background: #667eea;
            color: white;
            border-color: #667eea;
        }

        .seat.booked {
            background: #ccc;
            cursor: not-allowed;
        }

        .legend {
            display: flex;
            gap: 30px;
            margin: 20px 0;
            justify-content: center;
        }

        .legend-item {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .legend-box {
            width: 30px;
            height: 30px;
            border-radius: 5px;
        }

        .booking-summary {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
        }

        .booking-summary h3 {
            margin-bottom: 15px;
            color: #333;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding-bottom: 10px;
            border-bottom: 1px solid #ddd;
        }

        .total {
            font-size: 1.3em;
            font-weight: bold;
            color: #667eea;
        }

        .payment-options {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 15px;
            margin: 20px 0;
        }

        .payment-option {
            border: 2px solid #ddd;
            padding: 20px;
            border-radius: 10px;
            cursor: pointer;
            text-align: center;
            transition: all 0.3s;
        }

        .payment-option:hover, .payment-option.selected {
            border-color: #667eea;
            background: #f0f4ff;
        }

        .ticket {
            background: white;
            border: 3px dashed #667eea;
            border-radius: 15px;
            padding: 30px;
            max-width: 500px;
            margin: 20px auto;
        }

        .ticket-header {
            text-align: center;
            border-bottom: 2px dashed #ddd;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }

        .ticket-info {
            margin: 15px 0;
        }

        .ticket-info strong {
            color: #667eea;
        }

        .qr-code {
            width: 150px;
            height: 150px;
            background: #f0f4ff;
            margin: 20px auto;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #ddd;
            border-radius: 10px;
        }

        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .user-info {
            color: white;
            font-weight: 600;
        }

        .logout-btn {
            background: #dc3545;
            padding: 8px 15px;
            border-radius: 5px;
            color: white;
            text-decoration: none;
            transition: background 0.3s;
        }

        .logout-btn:hover {
            background: #c82333;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🎬 ShowHub</h1>
            <p>Your Ultimate Movie Ticket Booking Experience</p>
        </div>

        <div class="nav" id="navbar">
            <div class="nav-links" id="navLinks">
                <a href="#" onclick="showSection('login')">Login</a>
                <a href="#" onclick="showSection('signup')">Sign Up</a>
            </div>
            <div id="userSection" style="display: none;">
                <span class="user-info" id="userName"></span>
                <a href="#" class="logout-btn" onclick="logout()">Logout</a>
            </div>
        </div>

        <div class="content">
            <!-- Login Section -->
            <div id="login" class="section active">
                <h2>Login to ShowHub</h2>
                <div id="loginAlert"></div>
                <form onsubmit="handleLogin(event)">
                    <div class="form-group">
                        <label>Email:</label>
                        <input type="email" id="loginEmail" required>
                    </div>
                    <div class="form-group">
                        <label>Password:</label>
                        <input type="password" id="loginPassword" required>
                    </div>
                    <button type="submit" class="btn">Login</button>
                </form>
            </div>

            <!-- Signup Section -->
            <div id="signup" class="section">
                <h2>Create Your Account</h2>
                <div id="signupAlert"></div>
                <form onsubmit="handleSignup(event)">
                    <div class="form-group">
                        <label>Full Name:</label>
                        <input type="text" id="signupName" required>
                    </div>
                    <div class="form-group">
                        <label>Email:</label>
                        <input type="email" id="signupEmail" required>
                    </div>
                    <div class="form-group">
                        <label>Phone:</label>
                        <input type="tel" id="signupPhone" required>
                    </div>
                    <div class="form-group">
                        <label>Password:</label>
                        <input type="password" id="signupPassword" required minlength="6">
                    </div>
                    <button type="submit" class="btn">Sign Up</button>
                </form>
            </div>

            <!-- Movies List Section -->
            <div id="movies" class="section">
                <h2>Now Showing</h2>
                <div class="movie-grid" id="movieGrid"></div>
            </div>

            <!-- Showtime Section -->
            <div id="showtime" class="section">
                <h2 id="selectedMovieTitle"></h2>
                <p>Select your preferred showtime:</p>
                <div class="showtime-grid" id="showtimeGrid"></div>
                <br>
                <button class="btn" onclick="proceedToSeats()">Continue to Seat Selection</button>
            </div>

            <!-- Seat Selection Section -->
            <div id="seats" class="section">
                <h2>Select Your Seats</h2>
                <div class="legend">
                    <div class="legend-item">
                        <div class="legend-box" style="border: 2px solid #ddd; background: white;"></div>
                        <span>Available</span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-box" style="background: #667eea;"></div>
                        <span>Selected</span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-box" style="background: #ccc;"></div>
                        <span>Booked</span>
                    </div>
                </div>
                <div class="seat-layout">
                    <div class="screen">SCREEN</div>
                    <div id="seatGrid"></div>
                </div>
                <div class="booking-summary" id="bookingSummary"></div>
                <button class="btn" onclick="confirmBooking()">Confirm Booking</button>
            </div>

            <!-- Payment Section -->
            <div id="payment" class="section">
                <h2>Payment Options</h2>
                <div class="booking-summary" id="paymentSummary"></div>
                <div class="payment-options">
                    <div class="payment-option" onclick="selectPayment('card')">
                        <h3>💳 Credit/Debit Card</h3>
                    </div>
                    <div class="payment-option" onclick="selectPayment('upi')">
                        <h3>📱 UPI</h3>
                    </div>
                    <div class="payment-option" onclick="selectPayment('wallet')">
                        <h3>👛 Digital Wallet</h3>
                    </div>
                    <div class="payment-option" onclick="selectPayment('netbanking')">
                        <h3>🏦 Net Banking</h3>
                    </div>
                </div>
                <br>
                <button class="btn" onclick="processPayment()">Make Payment</button>
            </div>

            <!-- Ticket Section -->
            <div id="ticket" class="section">
                <h2 style="text-align: center;">Booking Confirmed!</h2>
                <div class="ticket" id="ticketDetails">
                    <div class="ticket-header">
                        <h2>🎬 ShowHub</h2>
                        <p>E-Ticket</p>
                    </div>
                    <div class="ticket-info">
                        <p><strong>Booking ID:</strong> <span id="bookingId"></span></p>
                        <p><strong>Name:</strong> <span id="ticketName"></span></p>
                        <p><strong>Movie:</strong> <span id="ticketMovie"></span></p>
                        <p><strong>Showtime:</strong> <span id="ticketShowtime"></span></p>
                        <p><strong>Seats:</strong> <span id="ticketSeats"></span></p>
                        <p><strong>Total Amount:</strong> ₹<span id="ticketAmount"></span></p>
                    </div>
                    <div class="qr-code">
                        <p>QR Code</p>
                    </div>
                </div>
                <div style="text-align: center;">
                    <button class="btn" onclick="downloadTicket()">Download Ticket</button>
                    <button class="btn" onclick="bookAnother()">Book Another Movie</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Data Storage (in real app, this would be in database)
        let users = JSON.parse(localStorage.getItem('showhub_users')) || [];
        let bookings = JSON.parse(localStorage.getItem('showhub_bookings')) || [];
        let currentUser = JSON.parse(localStorage.getItem('showhub_current_user')) || null;

        const movies = [
            { id: 1, title: "Avatar: The Way of Water", genre: "Sci-Fi", duration: "192 min", rating: "PG-13", price: 250, image: "images/avatar.jpg" },
            { id: 2, title: "Top Gun: Maverick", genre: "Action", duration: "131 min", rating: "PG-13", price: 200, image: "images/topgun.jpg" },
            { id: 3, title: "The Batman", genre: "Action/Crime", duration: "176 min", rating: "PG-13", price: 220, image: "images/batman.jpg" },
            { id: 4, title: "Spider-Man: No Way Home", genre: "Action/Adventure", duration: "148 min", rating: "PG-13", price: 230, image: "images/spider.jpg" },
            { id: 5, title: "Doctor Strange", genre: "Fantasy/Action", duration: "126 min", rating: "PG-13", price: 210, image: "images/doctor.jpg" },
            { id: 6, title: "Jurassic World", genre: "Adventure/Sci-Fi", duration: "147 min", rating: "PG-13", price: 200, image: "images/jurassic.jpg" }
        ];

        // TO USE YOUR OWN IMAGE NAMES, JUST CHANGE THE PATHS ABOVE
        // Example: image: "images/movie1.jpg"
        //          image: "images/my_poster.jpg"

        const showtimes = ["10:00 AM", "01:00 PM", "04:00 PM", "07:00 PM", "10:00 PM"];

        let selectedMovie = null;
        let selectedShowtime = null;
        let selectedSeats = [];
        let selectedPayment = null;

        // Initialize
        if (currentUser) {
            showLoggedIn();
            showSection('movies');
        }

        function showSection(sectionId) {
            document.querySelectorAll('.section').forEach(s => s.classList.remove('active'));
            document.getElementById(sectionId).classList.add('active');
        }

        function handleSignup(e) {
            e.preventDefault();
            const name = document.getElementById('signupName').value.trim();
            const email = document.getElementById('signupEmail').value.trim();
            const phone = document.getElementById('signupPhone').value.trim();
            const password = document.getElementById('signupPassword').value;

            console.log('Signup attempt:', email); // Debug log

            if (users.find(u => u.email === email)) {
                showAlert('signupAlert', 'Email already registered! Please login instead.', 'error');
                return;
            }

            users.push({ name, email, phone, password });
            localStorage.setItem('showhub_users', JSON.stringify(users));
            console.log('User registered successfully!'); // Debug log
            showAlert('signupAlert', 'Account created successfully! Please login.', 'success');
            
            setTimeout(() => {
                showSection('login');
            }, 1500);
        }

        function handleLogin(e) {
            e.preventDefault();
            const email = document.getElementById('loginEmail').value.trim();
            const password = document.getElementById('loginPassword').value;

            console.log('Login attempt:', email); // Debug log
            console.log('Total users:', users.length); // Debug log
            
            if (users.length === 0) {
                showAlert('loginAlert', 'No users registered yet! Please sign up first.', 'error');
                return;
            }

            const user = users.find(u => u.email === email && u.password === password);
            
            if (user) {
                currentUser = { name: user.name, email: user.email, phone: user.phone };
                localStorage.setItem('showhub_current_user', JSON.stringify(currentUser));
                showLoggedIn();
                loadMovies();
                showSection('movies');
                showAlert('loginAlert', 'Login successful! Redirecting...', 'success');
            } else {
                showAlert('loginAlert', 'Invalid email or password! Please check your credentials or sign up first.', 'error');
            }
        }

        function showLoggedIn() {
            document.getElementById('navLinks').style.display = 'none';
            document.getElementById('userSection').style.display = 'block';
            document.getElementById('userName').textContent = `Welcome, ${currentUser.name}!`;
        }

        function logout() {
            currentUser = null;
            localStorage.removeItem('showhub_current_user');
            location.reload();
        }

        function showAlert(elementId, message, type) {
            const alertDiv = document.getElementById(elementId);
            alertDiv.innerHTML = `<div class="alert alert-${type}">${message}</div>`;
            setTimeout(() => alertDiv.innerHTML = '', 3000);
        }

        function loadMovies() {
            const grid = document.getElementById('movieGrid');
            grid.innerHTML = movies.map(movie => `
                <div class="movie-card" onclick="selectMovie(${movie.id})">
                    <img src="${movie.image}" alt="${movie.title}" onerror="this.src='https://via.placeholder.com/250x300/667eea/ffffff?text=${encodeURIComponent(movie.title)}'">
                    <h3>${movie.title}</h3>
                    <p>${movie.genre} | ${movie.duration}</p>
                    <p><strong>₹${movie.price}</strong></p>
                </div>
            `).join('');
        }

        function selectMovie(movieId) {
            selectedMovie = movies.find(m => m.id === movieId);
            document.getElementById('selectedMovieTitle').textContent = selectedMovie.title;
            loadShowtimes();
            showSection('showtime');
        }

        function loadShowtimes() {
            const grid = document.getElementById('showtimeGrid');
            grid.innerHTML = showtimes.map(time => `
                <button class="showtime-btn" onclick="selectShowtime('${time}')">${time}</button>
            `).join('');
        }

        function selectShowtime(time) {
            selectedShowtime = time;
            document.querySelectorAll('.showtime-btn').forEach(btn => {
                btn.classList.toggle('selected', btn.textContent === time);
            });
        }

        function proceedToSeats() {
            if (!selectedShowtime) {
                alert('Please select a showtime!');
                return;
            }
            loadSeats();
            showSection('seats');
        }

        function loadSeats() {
            const rows = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H'];
            const seatsPerRow = 10;
            const bookedSeats = ['A5', 'B3', 'C7', 'D2', 'E8']; // Simulated booked seats
            
            const grid = document.getElementById('seatGrid');
            grid.innerHTML = rows.map(row => `
                <div class="seat-row">
                    ${Array.from({length: seatsPerRow}, (_, i) => {
                        const seatNum = row + (i + 1);
                        const isBooked = bookedSeats.includes(seatNum);
                        return `<div class="seat ${isBooked ? 'booked' : ''}" 
                                     onclick="toggleSeat('${seatNum}')" 
                                     data-seat="${seatNum}">${i + 1}</div>`;
                    }).join('')}
                </div>
            `).join('');
            
            selectedSeats = [];
            updateBookingSummary();
        }

        function toggleSeat(seatNum) {
            const seatEl = document.querySelector(`[data-seat="${seatNum}"]`);
            if (seatEl.classList.contains('booked')) return;
            
            if (selectedSeats.includes(seatNum)) {
                selectedSeats = selectedSeats.filter(s => s !== seatNum);
                seatEl.classList.remove('selected');
            } else {
                selectedSeats.push(seatNum);
                seatEl.classList.add('selected');
            }
            updateBookingSummary();
        }

        function updateBookingSummary() {
            const summary = document.getElementById('bookingSummary');
            const total = selectedSeats.length * selectedMovie.price;
            
            summary.innerHTML = `
                <h3>Booking Summary</h3>
                <div class="summary-row">
                    <span>Movie:</span>
                    <span>${selectedMovie.title}</span>
                </div>
                <div class="summary-row">
                    <span>Showtime:</span>
                    <span>${selectedShowtime}</span>
                </div>
                <div class="summary-row">
                    <span>Seats:</span>
                    <span>${selectedSeats.join(', ') || 'None selected'}</span>
                </div>
                <div class="summary-row">
                    <span>Price per ticket:</span>
                    <span>₹${selectedMovie.price}</span>
                </div>
                <div class="summary-row total">
                    <span>Total Amount:</span>
                    <span>₹${total}</span>
                </div>
            `;
        }

        function confirmBooking() {
            if (selectedSeats.length === 0) {
                alert('Please select at least one seat!');
                return;
            }
            
            document.getElementById('paymentSummary').innerHTML = document.getElementById('bookingSummary').innerHTML;
            showSection('payment');
        }

        function selectPayment(method) {
            selectedPayment = method;
            document.querySelectorAll('.payment-option').forEach(opt => opt.classList.remove('selected'));
            event.target.closest('.payment-option').classList.add('selected');
        }

        function processPayment() {
            if (!selectedPayment) {
                alert('Please select a payment method!');
                return;
            }
            
            const bookingId = 'BK' + Date.now();
            const booking = {
                id: bookingId,
                user: currentUser.name,
                movie: selectedMovie.title,
                showtime: selectedShowtime,
                seats: selectedSeats,
                amount: selectedSeats.length * selectedMovie.price,
                date: new Date().toLocaleDateString()
            };
            
            bookings.push(booking);
            localStorage.setItem('showhub_bookings', JSON.stringify(bookings));
            
            displayTicket(booking);
        }

        function displayTicket(booking) {
            document.getElementById('bookingId').textContent = booking.id;
            document.getElementById('ticketName').textContent = booking.user;
            document.getElementById('ticketMovie').textContent = booking.movie;
            document.getElementById('ticketShowtime').textContent = booking.showtime;
            document.getElementById('ticketSeats').textContent = booking.seats.join(', ');
            document.getElementById('ticketAmount').textContent = booking.amount;
            
            showSection('ticket');
        }

        function downloadTicket() {
            const ticketContent = document.getElementById('ticketDetails').outerHTML;
            const blob = new Blob([`
                <!DOCTYPE html>
                <html>
                <head>
                    <title>ShowHub Ticket</title>
                    <style>
                        body { font-family: Arial, sans-serif; padding: 20px; }
                        .ticket { border: 3px dashed #667eea; padding: 30px; max-width: 500px; margin: 0 auto; }
                        .ticket-header { text-align: center; border-bottom: 2px dashed #ddd; padding-bottom: 20px; margin-bottom: 20px; }
                        .ticket-info { margin: 15px 0; }
                        .ticket-info strong { color: #667eea; }
                    </style>
                </head>
                <body>${ticketContent}</body>
                </html>
            `], { type: 'text/html' });
            
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `ShowHub_Ticket_${document.getElementById('bookingId').textContent}.html`;
            a.click();
        }

        function bookAnother() {
            selectedMovie = null;
            selectedShowtime = null;
            selectedSeats = [];
            selectedPayment = null;
            showSection('movies');
        }
    </script>
</body>
</html>