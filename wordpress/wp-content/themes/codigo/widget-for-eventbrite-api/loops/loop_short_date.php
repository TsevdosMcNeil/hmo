<?php
/**
 * @var mixed $data Custom data for the template.
 * phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- template files escaped at output
 */

$start_timestamp = strtotime( $data->utilities->get_event_start()->local );
$end_timestamp   = strtotime( $data->utilities->get_event_end()->local );
?>
<article
    class="<?php echo esc_attr( $data->event->layout_class ); ?>_event
        wfea-short-date-item
        post
        <?php echo $data->event->classes; ?>
    "
>
	<?php $data->template_loader->get_template_part( 'short_date_item_date' ); ?>
    <div class="wfea-short-date-item-content">
        <div class="wfea-short-date-item-title">
            <?php $data->template_loader->get_template_part( 'title_widget' ); ?>

			<?php if ( $data->utilities->get_element( 'date', $data->args ) ) {
                $date = $data->utilities->get_event_time($data->args);
                $date = esc_html( $date );

                $day = substr($date, 0, strrpos($date, ','));
                $formattedDay = date("d/m/y", strtotime($day));

                printf(
                    '<time class="eaw-time published" datetime="%1$s">%2$s</time>',
                    esc_html( get_the_modified_date( 'c' ) ),
                    $formattedDay
                );
            } ?>

        </div>
        <div class="wfea-short-date-item-meta">

			<?php if ( $data->utilities->get_element( 'location', $data->args ) ): ?>
                <div class="wfea-short-date-item-location">
                    <span class="wfea-short-date-item-location-icon-wrapper">
                        <svg version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                             x="0px" y="0px" viewBox="0 0 48 64" xml:space="preserve"
                             class="wfea-short-date-item-location-icon">
                          <g>
                             <path d="M24,0C10.7,0,0,11.2,0,25.3c0,12,16.5,31.7,21.6,37.6c0.5,0.8,1.6,1.1,2.4,1.1c1.1,0,1.9-0.5,2.4-1.1 C31.5,57.1,48,37.1,48,25.3C48,11.2,37.3,0,24,0z M24,57.6C14.9,46.9,5.3,32.8,5.3,25.3c0-11.2,8.3-20,18.7-20s18.7,9.1,18.7,20 C42.7,32.8,33.1,46.9,24,57.6z"></path>
                             <path d="M24,13.3c-5.9,0-10.7,4.8-10.7,10.7S18.1,34.7,24,34.7S34.7,29.9,34.7,24S29.9,13.3,24,13.3z M24,29.3 c-2.9,0-5.3-2.4-5.3-5.3s2.4-5.3,5.3-5.3s5.3,2.4,5.3,5.3S26.9,29.3,24,29.3z"></path>
                          </g>
                       </svg>
                    </span>
                    <span><?php $data->template_loader->get_template_part( 'location' ); ?></span>
                </div>
			<?php endif; ?>
			<?php if ( $data->utilities->get_element( 'excerpt', $data->args ) ) { ?>
                <div class="eventbrite-item-description">
					<?php
					echo wp_trim_words( apply_filters( 'eawp_excerpt', get_the_excerpt() ), $data->utilities->get_element( 'length', $data->args ), ' &hellip;' );
					?>
                </div>
			<?php } ?>

            <div class="wfea-short-date-item-tags">
				<?php $data->template_loader->get_template_part( 'prices' ); ?>
            </div>

            <div class="wfea-short-date-item-buttons">
				<?php $data->template_loader->get_template_part( 'booknow' ); ?>
				<?php $data->template_loader->get_template_part( 'full_modal_details_button' ); ?>
            </div>
        </div>
    </div>
</article>
