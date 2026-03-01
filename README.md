This is a web-based Live Polling System built using PHP and MySQL. It allows administrators to create polls, users to vote securely, and displays real-time results using graphical visualization. The system prevents duplicate voting using IP-based validation and automatically closes polls after the defined expiry time.

🚀 Features
🔐 Session-based User Authentication
📝 Poll Creation with Multiple Options
🌐 IP-Based Duplicate Vote Prevention
📊 Real-Time Results with Chart.js
⏳ Automatic Poll Expiry System
🔄 Auto Refresh Results
🗄 Relational Database with Foreign Keys

🏗 Tech Stack
Backend: PHP
Database: MySQL
Frontend: HTML, Bootstrap
Visualization: Chart.js
Server: XAMPP (Apache + MySQL)

How It Works
Admin logs in and creates a poll with options and expiry time.
Poll data is stored in the MySQL database.
When a user votes:
The system captures their IP address.
Checks if the IP has already voted for that poll.
If not, the vote is recorded.
Results are calculated using SQL JOIN and COUNT() functions.
Chart.js displays real-time graphical results.
Poll automatically closes after the expiry time.

🗄 Database Structure
Tables Used
userss – Stores user login credentials
polls – Stores poll questions and expiry details
poll_options – Stores options linked to polls
votes – Stores vote records with IP addresses
Foreign key relationships maintain data integrity.
🛡 Duplicate Vote Prevention Logic

The system captures user IP using:
$_SERVER['REMOTE_ADDR'];

Before inserting a vote:

SELECT * FROM votes 
WHERE poll_id = ? AND ip_address = ?;

If a record exists, voting is blocked.

⚠ Limitations
Users on shared networks may share the same IP.
VPN users can bypass IP restriction.
MD5 hashing can be upgraded to password_hash() for better security.

🔮 Future Improvements
Role-based Admin Panel
User Registration for Voting
Token-based Validation
WebSocket Real-Time Updates
Cloud Deployment
