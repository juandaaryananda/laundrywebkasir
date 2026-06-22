<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div style="border:1px solid #990000;padding:20px;margin:10px 0;background:#fff;color:#333;font-family:sans-serif;border-radius:10px;box-shadow:0 10px 20px rgba(0,0,0,0.05);">
	<h4 style="margin:0 0 10px 0;color:#990000;font-weight:bold;">A PHP Error was encountered</h4>
	<p style="margin:0 0 5px 0;">Severity: <?php echo $severity; ?></p>
	<p style="margin:0 0 5px 0;">Message:  <?php echo $message; ?></p>
	<p style="margin:0 0 5px 0;">Filename: <?php echo $filepath; ?></p>
	<p style="margin:0 0 0 0;">Line Number: <?php echo $line; ?></p>

	<?php if (defined('SHOW_DEBUG_BACKTRACE') && SHOW_DEBUG_BACKTRACE === TRUE): ?>
		<p style="margin:10px 0 5px 0;font-weight:bold;">Backtrace:</p>
		<?php foreach (debug_backtrace() as $error): ?>
			<?php if (isset($error['file']) && strpos($error['file'], realpath(BASEPATH)) !== 0): ?>
				<p style="margin:0 0 5px 20px;font-size:13px;color:#666;">
					File: <?php echo $error['file']; ?><br />
					Line: <?php echo $error['line']; ?><br />
					Function: <?php echo $error['function']; ?>
				</p>
			<?php endif; ?>
		<?php endforeach; ?>
	<?php endif; ?>
</div>