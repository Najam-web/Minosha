<?php
/**
 * The template for displaying the 404 template in the Twenty Twenty theme.
 *
 * @package WordPress
 * @subpackage Twenty_Twenty
 * @since Twenty Twenty 1.0
 */

get_header();
?>

<div class="error-page">
	<h2>
		404
	</h2>
	<p>
		Page Not Found  
	</p>
	<p>
		This Page Doesn't Exist
	</p>
</div>
<script>
window.setTimeout(function() {
    window.location.href = 'https://www.minosha.in';
}, 3000);
</script>
<?php
get_footer();
