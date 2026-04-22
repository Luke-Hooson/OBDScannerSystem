<?php
// Set default state variables for the template
$result = null;
$errorMsg = '';
$notFound = false;
$searchCode = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {

	// Trim whitespace and convert to uppercase so the code is always in a consistent format
	$searchCode = strtoupper(trim($_POST['dtc_code'] ?? ''));

	if($searchCode === '') {
		$errorMsg = 'Please enter a DTC code.';
	}
	else {
		// Reads the DTC codes from the JSON file
		$dtcCodes = json_decode(file_get_contents('../data/dtc_codes.json'), true);

		// Checks if there is any data for this code and stores the result if it finds any
		if(isset($dtcCodes[$searchCode])) {
			$result = $dtcCodes[$searchCode];
		}
		else {
			$notFound = true;
		}
	}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Manual Lookup - OBD-II Diagnostic System</title>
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
			<li class="active"><a href="manual.php">Manual Lookup</a></li>
			<li><a href="history.php">Scan History</a></li>
		</ul>
	</nav>

	<main class="app-main">

		<h2 class="page-heading">Manual Code Lookup</h2>

		<form method="post" action="manual.php">
			<div class="form-group">
				<!-- WCAG 1.3.1: All form inputs have labels. -->
				<label for="dtc_code">DTC Code:</label>
				<input type="text" id="dtc_code" name="dtc_code" placeholder="e.g. P0300" value="<?php echo htmlspecialchars($searchCode); ?>">
			</div>
			<!-- WCAG 2.5.5: Button at least 44 by 44 pixels. -->
			<button type="submit" class="btn-primary">Look Up Code</button>
		</form>

		<?php if($errorMsg !== ''): ?>
			<!-- WCAG 3.3.1: Tells user if there is an error and what it is. -->
			<p class="error-message" role="alert"><?php echo htmlspecialchars($errorMsg); ?></p>

		<?php elseif($notFound): ?>
			<!-- WCAG 3.3.1: Tells user if there is an error and what it is. -->
			<p class="error-message" role="alert">Code <strong><?php echo htmlspecialchars($searchCode); ?></strong> was not found in the database.</p>

		<?php elseif($result !== null): ?>
			<div class="table-section">
				<h3>Result</h3>
				<!-- WCAG 1.3.1: Table has organised structure to help users understand the relationships. -->
				<table class="data-table">
					<tbody>
						<tr>
							<th>Code</th>
							<td><?php echo htmlspecialchars($result['code']); ?></td>
						</tr>
						<tr>
							<th>Description</th>
							<td><?php echo htmlspecialchars($result['meaning']); ?></td>
						</tr>
						<tr>
							<th>Severity</th>
							<!-- WCAG 1.4.3: Minimum 4:5:1 colour contrast on all text. -->
							<td class="severity-<?php echo strtolower($result['severity']); ?>"><?php echo htmlspecialchars($result['severity']); ?></td>
						</tr>
					</tbody>
				</table>
			</div>

		<?php endif; ?>

	</main>

	<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
	<script src="../js/app.js"></script>

</body>
</html>
