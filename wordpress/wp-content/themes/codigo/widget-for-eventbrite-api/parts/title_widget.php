<?php
/**
 *  @var mixed $data Custom data for the template.
 * phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- template files escaped at output
 */
?>
<h3 class="eaw-title <?php echo $data->event->popup; ?>">
	<?php
	the_title_attribute();
	?>
</h3>
