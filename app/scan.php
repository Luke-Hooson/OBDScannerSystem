<?php
session_start();

// Set default state variables for the template
$selected = null;
$saveSuccess = false;
$saveError = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {

	$action = $_POST['action'] ?? '';

	if($action === 'scan') {

		// Read the DTC codes file and decode it into an array
		$dtcCodes = json_decode(file_get_contents('../data/dtc_codes.json'), true);

		// Pick a random number of fault codes between 1 and 5
		$count = mt_rand(1, 5);

		// Select that many codes at random from the array
		$selected = array_rand($dtcCodes, $count);

		// Convert to an array if only one code was returned
		if(!is_array($selected)) {
			$selected = [$selected];
		}

		// Store the selected codes in the session for the save step
		$_SESSION['codes'] = $selected;
	}
	else if($action === 'save') {

		// Trim whitespace and convert to uppercase so the registration is always in a consistent format
		$reg = strtoupper(trim($_POST['registration'] ?? ''));

		// Get the codes from the session
		$codes = $_SESSION['codes'] ?? [];

		if($reg === '' || empty($codes)) {
			$saveError = 'Could not save. Missing registration or scan data.';
		}
		else {
			// Read the existing scan history from the JSON file
			$history = json_decode(file_get_contents('../data/history.json'), true);

			// Fall back to an empty array if the file is empty or invalid
			if(!is_array($history)) {
				$history = [];
			}

			// Get today's date to store with the scan
			$today = date("Y-m-d");

			// Add the new scan under this registration number
			$history[$reg][] = [
				"date"  => $today,
				"codes" => $codes
			];

			// Write the updated history back to the file
			file_put_contents('../data/history.json', json_encode($history, JSON_PRETTY_PRINT));

			$saveSuccess = true;
		}
	}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Run Scan - OBD-II Diagnostic System</title>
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
			<li><a href="index.php">Home</a></li>
			<li class="active"><a href="scan.php">Run Scan</a></li>
			<li><a href="manual.php">Manual Lookup</a></li>
			<li><a href="history.php">Scan History</a></li>
		</ul>
	</nav>

	<main class="app-main">

		<h2 class="page-heading">Run Scan</h2>

		<div id="connection-status">
			<!-- WCAG 1.4.3: Minimum 4:5:1 colour contrast on all text. -->
			<p class="status-connected">OBD-II Device Connected</p>
		</div>

		<?php if($saveSuccess): ?>
			<div class="success-message">
				<p>Scan results saved for <strong><?php echo htmlspecialchars($reg); ?></strong> on <?php echo htmlspecialchars($today); ?>.</p>
				<p><a href="history.php">View scan history</a> | <a href="scan.php">Run another scan</a></p>
			</div>

		<?php else: ?>
			<?php if($saveError !== ''): ?>
			<!-- WCAG 3.3.1: Tells user if there is an error and what it is. -->
			<p class="error-message" role="alert"><?php echo htmlspecialchars($saveError); ?></p>
			<?php endif; ?>

			<?php if($selected !== null): ?>
			<div class="table-section">
				<h3>Scan Results</h3>
				<p>ECU returned <?php echo $count; ?> fault code(s).</p>
				<!-- WCAG 1.3.1: Table has organised structure to help users understand the relationships. -->
				<table class="data-table">
					<thead>
						<tr>
							<th>Code</th>
							<th>Description</th>
							<th>Severity</th>
						</tr>
					</thead>
					<tbody>
						<?php foreach($selected as $code): ?>
						<?php $entry = $dtcCodes[$code]; ?>
						<tr>
							<td><?php echo htmlspecialchars($entry['code']); ?></td>
							<td><?php echo htmlspecialchars($entry['meaning']); ?></td>
							<!-- WCAG 1.4.3: Minimum 4:5:1 colour contrast on all text. -->
							<td class="severity-<?php echo strtolower($entry['severity']); ?>"><?php echo htmlspecialchars($entry['severity']); ?></td>
						</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>

			<h3>Save to History</h3>
			<p>Enter your vehicle registration to save these results.</p>
			<form method="post" action="scan.php">
				<input type="hidden" name="action" value="save">
				<div class="form-group">
					<!-- WCAG 1.3.1: All form inputs have labels. -->
					<label for="registration">Registration Number:</label>
					<input type="text" id="registration" name="registration" placeholder="e.g. AB12CDE">
				</div>
				<!-- WCAG 2.5.5: Button at least 44 by 44 pixels. -->
				<button type="submit" class="btn-primary">Save Results</button>
			</form>

		<?php else: ?>
			<p>Press the button below to simulate retrieving fault codes from the vehicle ECU.</p>
			<form method="post" action="scan.php">
				<input type="hidden" name="action" value="scan">
				<!-- WCAG 2.5.5: Button at least 44 by 44 pixels. -->
				<button type="submit" class="btn-primary">Run OBD Scan</button>
			</form>

		<?php endif; ?>

		<?php endif; ?>

	</main>

	<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
	<script src="../js/app.js"></script>

</body>
</html>
