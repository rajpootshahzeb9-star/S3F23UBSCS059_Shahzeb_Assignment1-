<?php
// Roll No: S3F23UBSCS059 | Name: Shahzeb | Web Programming (CASE-2163) | Assignment 1 - Question 2 (form action page)

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'POST') {
    $data = $_POST;
} else {
    $data = $_GET;
}

$labels = array(
    'roll_number'    => 'Roll number (hidden field)',
    'full_name'      => 'Full name',
    'email'          => 'Email address',
    'available_from' => 'Available to start from',
    'expected_rate'  => 'Expected pay per hour (Rs.)',
    'work_mode'      => 'Preferred work mode',
    'job_interests'  => 'Job categories of interest',
    'about_me'       => 'About the applicant',
    'apply'          => 'Submit button value'
);

$protocol = isset($_SERVER['HTTPS']) ? 'https' : 'http';
$full_url = $protocol . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Application Received | StudentGig Board&trade;</title>
  <style>
    body { font-family: Arial, Helvetica, sans-serif; max-width: 760px; margin: 20px auto; padding: 0 16px; line-height: 1.5; }
    table { border-collapse: collapse; width: 100%; }
    th, td { border: 1px solid #333; padding: 8px; text-align: left; vertical-align: top; }
    th { background-color: #e6e6e6; }
    .urlbox { border: 1px solid #333; padding: 8px; background-color: #f4f4f4; word-break: break-all; }
  </style>
</head>
<body>

  <h1>StudentGig Board&trade;</h1>
  <h2>Application Received</h2>

  <p><strong>Method used to send the form:</strong> <?php echo htmlspecialchars($method); ?></p>

  <p><strong>URL of this page (as seen in the address bar):</strong></p>
  <p class="urlbox"><?php echo htmlspecialchars($full_url); ?></p>

  <?php if ($method === 'POST') { ?>
    <p>The URL above carries no form values, because POST sends them inside the body of the request.</p>
  <?php } else { ?>
    <p>The form values are visible in the URL after the <code>?</code>, because GET sends them in the address.</p>
  <?php } ?>

  <?php if (count($data) === 0) { ?>
    <p>No form data was received. Please fill in the <a href="project_form.html">application form</a> first.</p>
  <?php } else { ?>
    <table>
      <caption><strong>Values received by the server</strong></caption>
      <thead>
        <tr><th>Field name</th><th>Field</th><th>Value received</th></tr>
      </thead>
      <tbody>
        <?php foreach ($data as $name => $value) {
            if (is_array($value)) {
                $value = implode(', ', $value);
            }
            $label = isset($labels[$name]) ? $labels[$name] : $name;
        ?>
        <tr>
          <td><code><?php echo htmlspecialchars($name); ?></code></td>
          <td><?php echo htmlspecialchars($label); ?></td>
          <td><?php echo nl2br(htmlspecialchars($value)); ?></td>
        </tr>
        <?php } ?>
      </tbody>
    </table>
  <?php } ?>

  <p><a href="project_form.html">&larr; Back to the form</a> | <a href="index.html">Home</a></p>

</body>
</html>
