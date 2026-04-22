<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Home - OBD-II Diagnostic System</title>
	<link rel="stylesheet" href="../css/style.css">
</head>
<body>

	<header class="app-header">
		<div class="header-left">
			<span class="header-site-name">OBD-II Diagnostic System</span>
		</div>
		<!-- WCAG 4.1.2: Hamburger icon has accessible label and shows whether it has been expanded. -->
		<button class="hamburger" id="hamburger" aria-label="Toggle navigation" aria-expanded="false">&#9776;</button>
	</header>

	<nav class="sidebar" id="sidebar">
		<ul>
			<li class="active"><a href="index.php">Home</a></li>
			<li><a href="scan.php">Run Scan</a></li>
			<li><a href="manual.php">Manual Lookup</a></li>
			<li><a href="history.php">Scan History</a></li>
		</ul>
	</nav>

	<main class="app-main">

		<h2 class="page-heading">Home</h2>

		<div id="connection-status">
			<!-- WCAG 1.4.3: Minimum 4:5:1 colour contrast on all text. -->
			<p class="status-connected">OBD-II Device Connected</p>
			<p>Vehicle ECU is ready. Select an option below to continue.</p>
		</div>

		<h3>What would you like to do?</h3>
		<!-- WCAG 2.5.5: Button at least 44 by 44 pixels. -->
		<a href="scan.php" class="btn-primary">Run OBD Scan</a>
		<a href="manual.php" class="btn-primary">Manual Code Lookup</a>
		<a href="history.php" class="btn-primary">View Scan History</a>

	</main>

	<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
	<script src="../js/app.js"></script>

</body>
</html>
