<?php 
/**
 * Starwars Characters Plugin
 *
 * @wordpress-plugin
 * Plugin Name:       Starwars Characters
 * Version:           1.0.0
 * Author:            Mehdy Elm
 * Author URI:        https://mehdy-elm.com
 * Text Domain:       starwars-posts
 */

if (!defined('ABSPATH')) {
    exit;
}

add_action( 'wp_enqueue_scripts', 'starwars_scripts' );

function starwars_scripts() {
    $plugin_url = plugin_dir_url( __FILE__ );
    wp_enqueue_style( 'starwars-style', $plugin_url . '/dist/style.css' );
    wp_enqueue_script( 'starwars-js', $plugin_url . '/dist/main.js', '', '', true);
}


class HyperSpace{

    public function __construct() {

        add_shortcode('starwars_characters', [$this, 'render_starwars_shortcode']);
    }

    public function fetch_posts() {

        $api_url = 'https://swapi.dev/api/people/?page=1';
        
        $response = wp_remote_get($api_url, array(
            'sslverify' => true,
            'blocking' => true,
            'timeout' => 45
        ));
    
        $response_code = wp_remote_retrieve_response_code($response);

        if ($response_code !== 200) {
            return false;
        }
        
        $body = wp_remote_retrieve_body($response);

        return json_decode($body, true);
    }

    public function render_starwars_shortcode() {
        
        $data = $this->fetch_posts();
        
        if (!$data) {
            return 'Unable to fetch data';
        }

        $characters = isset($data['results']) ? $data['results'] : array();
        
        if (!$characters) {
            return 'No Characters';
        }
        
        $genders = array_values(
            array_unique(
                array_filter(
                    array_map(
                        function ($c) { return isset($c['gender']) ? (string) $c['gender'] : ''; },
                        $characters
                    )
                )
            )
        );
        
        ob_start(); ?>
        <section class="starwars-people">
            <nav class="filter-nav">
                <?php foreach ($genders as $gender) { ?>
                <a href="#" class="js-gender-filter" data-gender="<?php echo esc_attr($gender); ?>"><?php echo esc_html($gender); ?></a>
                <?php } ?>
            </nav>
            <div class="characters">
                <?php
                    foreach ($characters as $character) {
                    $name = $character['name'];
                    $height = $character['mass'];
                    $year = $character['birth_year'];
                    $gender = $character['gender']; 
                ?>
                <div class="card <?php if ($gender){ echo 'is-' . $gender; } ?>">
                    <?php if($name) { ?>
                        <h4 class="card__title"><?php echo $name ?></h4>
                    <?php } ?>
                    <div class="card__body">
                        <?php if($height) { ?>
                            <span><?php echo $height ?></span>
                        <?php } ?>
                        <?php if($year) { ?>
                            <span><?php echo $year ?></span>
                        <?php } ?>
                        <?php if($gender) { ?>
                            <span><?php echo $gender ?></span>
                        <?php } ?>
                    </div>
                </div>
            </div>
        <?php } ?>
        </div>
        <?php
        return ob_get_clean();
    }
}

new HyperSpace();