<?php

/**
 * Theme shortcodes.
 * php version 8.2.0
 *
 * @package    Codigo
 * @author     Pablo Rica <pablo@codigo.co.uk>
 * @license    MIT
 * @since      Codigo 0.4.0
 */

namespace App;

use App\Controllers\App;

/**
 * Return if Shortcodes already exists.
 */
if (class_exists('Shortcodes')) {
    return;
}

/**
 * Shortcodes
 */
class Shortcodes
{
    /**
     * Constructor
     */
    public function __construct()
    {
        $shortcodes = [
            'box',
            'date',
            'month',
            'day',
            'year',
            'cdg-pdf-career-content',
            'cdg-test-shortcodes'
        ];

        return collect($shortcodes)
            ->map(function ($shortcode) {
                $callback = strtr($shortcode, ['-' => '_']);
                //error_log('Adding shortcode: ' .$callback. ' with callback: ' .$callback);
                return add_shortcode(
                    $shortcode ,
                    [$this, $callback]
                );
            });
    }

    /**
     * Box
     * Wraps content in a box.
     *
     * @param  array  $atts
     * @param  string $content
     * @return string
     */
    public function box($atts, $content = null)
    {
        return '<div class="box">' . do_shortcode($content) . '</div>';
    }

    /**
     * Date
     * Returns the current date.
     *
     * @param  array  $atts
     * @param  string $content
     * @return string
     */
    public function date($atts, $content = null)
    {
        return date('F d, Y');
    }

    /**
     * Month
     * Returns the current month.
     *
     * @param  array  $atts
     * @param  string $content
     * @return string
     */
    public function month($atts, $content = null)
    {
        return date('F');
    }

    /**
    * Day
    * Returns the current day.
    *
    * @param  array  $atts
    * @param  string $content
    * @return string
    */
    public function day($atts, $content = null)
    {
        return date('d');
    }

    /**
     * Year
     * Returns the current year.
     *
     * @param  array  $atts
     * @param  string $content
     * @return string
     */
    public function year($atts, $content = null)
    {
        return date('Y');
    }

    /**
     * PDF: Displays the career content
     * [cdg-pdf-career-content]
     *
     *
     * @param array $atts - Attributes
     * @return string
     */
    public function cdg_pdf_career_content(
        $atts = array(),
    ) {

        $atts = apply_filters('e2pdf_model_shortcode_e2pdf_wp_atts', $atts);

        $id = null;
        if( isset( $_REQUEST['pdf_career'] ) ){
            $id = $_REQUEST['pdf_career'];
        }
        else if( isset( $_REQUEST['dataset'] ) ){
            $id = $_REQUEST['dataset'];
        }
        else if( isset( $atts['id'] ) ){
            $id = $atts['id'];
        }

        //error_log('ID:');
        //error_log(print_r($id, true));

        $pdf_html = '';

        if( $id ) {
            $wp_post = get_post($id);
            $content = $wp_post->post_content;
            //error_log(print_r($content, true));

            //Remove breaklines
            $content = str_replace(array("\r", "\n"), '', $content);

            //Remove <h1> tag
            $regexp_h1 = '/<h1(?:[^>]+)?>.*?<\/h1>/';
            $content = preg_replace($regexp_h1, '', $content);

            //Remove fontSize: 5xl subtitle
            $regexp_subtitle = '/<!-- wp:paragraph {"fontSize":"5xl"} -->[\s\S]*?<!-- \/wp:paragraph -->/';
            $content  = preg_replace($regexp_subtitle, '', $content );

            //Remove Apply buttons
            $regexp_buttons = '/<!-- wp:buttons.*?<!-- \/wp:buttons -->/s';
            $content = preg_replace($regexp_buttons, '', $content);


            //Remove contact form
            $regexp_form = '/<!-- wp:contact-form-7(?:[^>]+)?>.*?\/contact-form-selector -->/';
            $content = preg_replace($regexp_form, '', $content);

            //error_log(print_r($content, true));

            //Remove Downoad PDF buttons
            $regexp_pdf = '/<!-- wp:acf\/download-p-d-f(?:[^>]+)?>.*?/';
            $content = preg_replace($regexp_pdf, '', $content);

            //Remove download ACF block
            $regexp_download = '/<!-- wp:acf\/download-pdf-block(?:[^>]+)?>.*?/';
            $content = preg_replace($regexp_download, '', $content);

            //error_log(print_r($content, true));

            remove_filter('the_content', 'wpautop');
            $content = apply_filters('the_content', $content, $id);
            add_filter('the_content', 'wpautop');

            $pdf_html = $content;

        //error_log(print_r($pdf_html, true));

        }

        return $pdf_html;
    }

    // To place [cdg-test-shortcodes]
    /**
     * Test Shortcodes
     * [cdg-test-shortcodes]
     *
     * @return string
     */
    public function cdg_test_shortcodes()
    {
        error_log('Shortcodes are working!');
        return 'Shortcodes are working!';
    }
}


new Shortcodes();
