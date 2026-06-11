<?php
// 1. Database Connection
require_once 'db_config.php';

// 2. Default Query (Agar search nahi kiya toh sabhi donors dikhenge)
$sql = "SELECT name, blood_group, city, phone, email FROM donors WHERE 1=1";

$search_blood = "";
$search_city = "";

// 3. Filtering Logic (Agar user ne search button click kiya hai)
if (isset($_GET['search'])) {
    if (!empty($_GET['blood_group']) && $_GET['blood_group'] != "Select Blood Group") {
        $search_blood = mysqli_real_escape_string($conn, $_GET['blood_group']);
        $sql .= " AND blood_group = '$search_blood'";
    }
    if (!empty($_GET['city'])) {
        $search_city = mysqli_real_escape_string($conn, $_GET['city']);
        $sql .= " AND city LIKE '%$search_city%'";
    }
}

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Search Blood - Raktdaan</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{
    margin:0;
    padding:0;
    background-image: linear-gradient(rgba(0,0,0,0.45), rgba(0,0,0,0.45)),
    url("https://images.unsplash.com/photo-1615461066841-6116e61058f4?auto=format&fit=crop&w=1600&q=80");
    background-size: cover;
    background-position: center;
    background-attachment: fixed;
}

body::before{
    content:"";
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background: rgba(0,0,0,0.45);
    z-index:-1;
}

header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:15px 40px;
    background: linear-gradient(135deg,#e53935,#ff9933);
    color:white;
}

.logo{
    display:flex;
    align-items:center;
    gap:10px;
}

.logo img{
    width:55px;
    border-radius:50%;
}

.logo h1{
    font-size:26px;
}

.logo p{
    font-size:12px;
}

nav a{
    color:white;
    text-decoration:none;
    margin-left:25px;
    font-weight:bold;
}

nav a:hover{
    color:#ffe0b2;
}

.search-container{
    padding:50px 20px;
    max-width:900px;
    margin:auto;
    min-height:70vh;
}

.search-container h2{
    color:white;
    margin-bottom:20px;
    text-align:center;
}

/* SEARCH BAR FORM */
.search-bar{
    display:flex;
    gap:15px;
    background: rgba(255,255,255,0.92);
    padding:20px;
    border-radius:12px;
    box-shadow:0 5px 15px rgba(0,0,0,0.2);
    margin-bottom:30px;
}

.search-bar select,
.search-bar input{
    padding:10px;
    border:1px solid #ddd;
    border-radius:6px;
}

.search-bar button{
    background:#e53935;
    color:white;
    border:none;
    padding:10px 25px;
    border-radius:6px;
    cursor:pointer;
    font-weight: bold;
}

.donor-table{
    width:100%;
    border-collapse:collapse;
    background: rgba(255,255,255,0.95);
    border-radius:10px;
    overflow:hidden;
}

.donor-table th{
    background:#e53935;
    color:white;
    padding:15px;
    text-align:left;
}

.donor-table td{
    padding:15px;
    border-bottom:1px solid #eee;
    color: #333;
}

.contact-info {
    font-size: 14px;
    line-height: 1.4;
}

.call-btn{
    display: inline-block;
    color:#e53935;
    text-decoration:none;
    font-weight:bold;
    border:1px solid #e53935;
    padding:4px 12px;
    border-radius:20px;
    margin-top: 5px;
}

.call-btn:hover {
    background: #e53935;
    color: white;
}

.no-records {
    text-align: center;
    padding: 20px;
    color: #666;
    font-weight: bold;
}

footer{
    background:#b71c1c;
    color:white;
    text-align:center;
    padding:15px;
}
</style>
</head>

<body>

<header>
    <div class="logo">
        <img src="logo.png" alt="Logo">
        <div>
            <h1>Raktdaan</h1>
            <p>Sabse bada daan</p>
        </div>
    </div>

    <nav>
        <a href="index.html">Home</a>
        <a href="register.html">Donate</a>
        <a href="search.php">Find Blood</a>
    </nav>
</header>

<div class="search-container">

    <h2>Search for Donors</h2>

    <!-- HTML Form Added for GET Request -->
    <form action="search.php" method="GET" class="search-bar">
        <select name="blood_group" style="flex:1;">
            <option value="">Select Blood Group</option>
            <option value="A+" <?php if($search_blood == 'A+') echo 'selected'; ?>>A+</option>
            <option value="A-" <?php if($search_blood == 'A-') echo 'selected'; ?>>A-</option>
            <option value="B+" <?php if($search_blood == 'B+') echo 'selected'; ?>>B+</option>
            <option value="B-" <?php if($search_blood == 'B-') echo 'selected'; ?>>B-</option>
            <option value="AB+" <?php if($search_blood == 'AB+') echo 'selected'; ?>>AB+</option>
            <option value="AB-" <?php if($search_blood == 'AB-') echo 'selected'; ?>>AB-</option>
            <option value="O+" <?php if($search_blood == 'O+') echo 'selected'; ?>>O+</option>
            <option value="O-" <?php if($search_blood == 'O-') echo 'selected'; ?>>O-</option>
        </select>

        <input type="text" name="city" placeholder="Enter City..." value="<?php echo htmlspecialchars($search_city); ?>" style="flex:2;">

        <button type="submit" name="search">Search</button>
    </form>

    <table class="donor-table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Group</th>
                <th>City</th>
                <th>Contact Details</th>
            </tr>
        </thead>
        <tbody>
    <?php
    // Checking if database has any matching donors
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['name'] ?? '') . "</td>";
            echo "<td><strong>" . htmlspecialchars($row['blood_group'] ?? '') . "</strong></td>";
            echo "<td>" . htmlspecialchars($row['city'] ?? '') . "</td>";
            
            // ?? '' lagane se agar email ya phone NULL hua to warning nahi aayegi
            echo "<td class='contact-info'>";
            echo "✉️ " . htmlspecialchars($row['email'] ?? '') . "<br>";
            echo "📞 " . htmlspecialchars($row['phone'] ?? '') . "<br>";
            echo "<a href='tel:" . htmlspecialchars($row['phone'] ?? '') . "' class='call-btn'>Call Now</a>";
            echo "</td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='4' class='no-records'>No Donors Found for this combination.</td></tr>";
    }
    ?>
</tbody>
        
    </table>

</div>

<footer>
    <p>© 2026 Raktdaan | Made with ❤️ in India</p>
</footer>

<!-- Code injected by live-server -->
<script>
	// <![CDATA[  <-- For SVG support
	if ('WebSocket' in window) {
		(function () {
			function refreshCSS() {
				var sheets = [].slice.call(document.getElementsByTagName("link"));
				var head = document.getElementsByTagName("head")[0];
				for (var i = 0; i < sheets.length; ++i) {
					var elem = sheets[i];
					var parent = elem.parentElement || head;
					parent.removeChild(elem);
					var rel = elem.rel;
					if (elem.href && typeof rel != "string" || rel.length == 0 || rel.toLowerCase() == "stylesheet") {
						var url = elem.href.replace(/(&|\?)_cacheOverride=\d+/, '');
						elem.href = url + (url.indexOf('?') >= 0 ? '&' : '?') + '_cacheOverride=' + (new Date().valueOf());
					}
					parent.appendChild(elem);
				}
			}
			var protocol = window.location.protocol === 'http:' ? 'ws://' : 'wss://';
			var address = protocol + window.location.host + window.location.pathname + '/ws';
			var socket = new WebSocket(address);
			socket.onmessage = function (msg) {
				if (msg.data == 'reload') window.location.reload();
				else if (msg.data == 'refreshcss') refreshCSS();
			};
			if (sessionStorage && !sessionStorage.getItem('IsThisFirstTime_Log_From_LiveServer')) {
				console.log('Live reload enabled.');
				sessionStorage.setItem('IsThisFirstTime_Log_From_LiveServer', true);
			}
		})();
	}
	else {
		console.error('Upgrade your browser. This Browser is NOT supported WebSocket for Live-Reloading.');
	}
	// ]]>
</script>
</body>
</html>