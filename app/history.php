<?php
// Set default state variables for the template
$reg = '';
$scans = null;
$errorMsg = '';
$notFound = false;

if($_SERVER['REQUEST_METHOD'] == 'POST') {

	// Trim whitespace and convert to uppercase so the registration is always in a consistent format
	$reg = strtoupper(trim($_POST['registration'] ?? ''));

	if($reg === '') {
		$errorMsg = 'Please enter a registration number.';
	}
	else {
		// Reads the history from the JSON file
		$history = json_decode(file_get_contents('../data/history.json'), true);

		// Checks if there are any scan results for this registration
		if(!isset($history[$reg]) || count($history[$reg]) === 0) {
			$notFound = true;
		}
		else {
			// Reads the DTC codes from the JSON file to get the details
			$dtcCodes = json_decode(file_get_contents('../data/dtc_codes.json'), true);
			$scans = $history[$reg];
		}
	}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Scan History - OBD-II Diagnostic System</title>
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
			<li><a href="scan.php">Run Scan</a></li>
			<li><a href="manual.php">Manual Lookup</a></li>
			<li class="active"><a href="history.php">Scan History</a></li>
		</ul>
	</nav>

	<main class="app-main">

		<h2 class="page-heading">Scan History</h2>

		<form method="post" action="history.php">
			<div class="form-group">
				<!-- WCAG 1.3.1: All form inputs have labels. -->
				<label for="registration">Registration Number:</label>
				<input type="text" id="registration" name="registration" placeholder="e.g. AB12CDE" value="<?php echo htmlspecialchars($reg); ?>">
			</div>
			<!-- WCAG 2.5.5: Button at least 44 by 44 pixels. -->
			<button type="submit" class="btn-primary">View History</button>
		</form>

		<?php if($errorMsg !== ''): ?>
			<!-- WCAG 3.3.1: Tells user if there is an error and what it is. -->
			<p class="error-message" role="alert"><?php echo htmlspecialchars($errorMsg); ?></p>

		<?php elseif($notFound): ?>
			<!-- WCAG 3.3.1: Tells user if there is an error and what it is. -->
			<p class="error-message" role="alert">No scan history found for registration <strong><?php echo htmlspecialchars($reg); ?></strong>.</p>

		<?php elseif($scans !== null): ?>
			<h3>History for <?php echo htmlspecialchars($reg); ?></h3>
			<p><?php echo count($scans); ?> scan(s) on record.</p>

			<?php foreach($scans as $index => $scan): ?>
			<div class="table-section">
				<h3>Scan <?php echo $index + 1; ?> - <?php echo htmlspecialchars($scan['date']); ?></h3>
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
						<?php foreach($scan['codes'] as $code): ?>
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
			<?php endforeach; ?>

		<?php endif; ?>

	</main>

	<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
	<script src="../js/app.js"></script>

</body>
</html>
