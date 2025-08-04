<?php
/*
Plugin Name: Animated Cloud Background
Description: Adds a customizable Vanta.js Clouds background effect with Elementor support.
Version: 1.1
Author: WP DESIGN LAB
*/

add_action('admin_menu', function () {
    add_options_page('Vanta Background Settings', 'Vanta Background', 'manage_options', 'vanta-effects-admin', 'vanta_effects_settings_page');
});

add_action('admin_init', function () {
    register_setting('vanta_effects_group', 'vanta_sky_color');
    register_setting('vanta_effects_group', 'vanta_cloud_color');
    register_setting('vanta_effects_group', 'vanta_speed');
    register_setting('vanta_effects_group', 'vanta_cloud_shadow_color');
    register_setting('vanta_effects_group', 'vanta_sun_color');
    register_setting('vanta_effects_group', 'vanta_sun_glare_color');
    register_setting('vanta_effects_group', 'vanta_sunlight_color');
});

function vanta_effects_settings_page()
{
    ?>
    <div class="wrap">
        <h1>Vanta Background Settings</h1>
        <p><strong>Short Instruction to Use Vanta.Clouds in Elementor:</strong></p>
        <ol>
            <li>In Elementor, select the section or container you want the effect on.</li>
            <li>Go to <strong>Advanced  CSS Classes</strong>.</li>
            <li>Add the class: <code>vanta-bg</code></li>
            <li>Make sure the necessary JS is loaded:
                <ul>
                    <li><code>three.min.js</code></li>
                    <li><code>vanta.clouds.min.js</code></li>
                    <li>Your custom init script</li>
                </ul>
            </li>
        </ol>

        <form method="post" action="options.php">
            <?php settings_fields('vanta_effects_group'); ?>
            <?php do_settings_sections('vanta_effects_group'); ?>
            <table class="form-table">
                <tr>
                    <th scope="row">Sky Color</th>
                    <td><input type="text" name="vanta_sky_color" class="color-picker" value="<?php echo esc_attr(get_option('vanta_sky_color', '#224e64')); ?>" /></td>
                </tr>
                <tr>
                    <th scope="row">Cloud Color</th>
                    <td><input type="text" name="vanta_cloud_color" class="color-picker" value="<?php echo esc_attr(get_option('vanta_cloud_color', '#4e88dc')); ?>" /></td>
                </tr>
              
                    <th scope="row">Cloud Shadow Color</th>
                    <td><input type="text" name="vanta_cloud_shadow_color" class="color-picker" value="<?php echo esc_attr(get_option('vanta_cloud_shadow_color', '#0c202a')); ?>" /></td>
                </tr>
                <tr>
                    <th scope="row">Sun Color</th>
                    <td><input type="text" name="vanta_sun_color" class="color-picker" value="<?php echo esc_attr(get_option('vanta_sun_color', '#ffffff')); ?>" /></td>
                </tr>
                <tr>
                    <th scope="row">Sun Glare Color</th>
                    <td><input type="text" name="vanta_sun_glare_color" class="color-picker" value="<?php echo esc_attr(get_option('vanta_sun_glare_color', '#ff6633')); ?>" /></td>
                </tr>
                <tr>
                    <th scope="row">Sunlight Color</th>
                    <td><input type="text" name="vanta_sunlight_color" class="color-picker" value="<?php echo esc_attr(get_option('vanta_sunlight_color', '#ffcc00')); ?>" /></td>
                </tr>
                  <tr>
                    <th scope="row">Speed (e.g. 1)</th>
                    <td><input type="number" step="0.1" name="vanta_speed" value="<?php echo esc_attr(get_option('vanta_speed', '1')); ?>" /></td>
                </tr>
                <tr>
            </table>
            <?php submit_button(); ?>
        </form>
    </div>
    <?php
}

add_action('admin_enqueue_scripts', function () {
    wp_enqueue_style('wp-color-picker');
    wp_enqueue_script('vanta-color-picker', plugin_dir_url(__FILE__) . 'color-picker.js', ['wp-color-picker'], false, true);
});

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_script('three-js', 'https://cdnjs.cloudflare.com/ajax/libs/three.js/r121/three.min.js', [], null, true);
    wp_enqueue_script('vanta-clouds', 'https://cdn.jsdelivr.net/npm/vanta@latest/dist/vanta.clouds.min.js', ['three-js'], null, true);
    wp_enqueue_script('vanta-init', plugin_dir_url(__FILE__) . 'vanta-init.js', ['three-js', 'vanta-clouds'], null, true);

    $options = [
        'skyColor' => get_option('vanta_sky_color', '#224e64'),
        'cloudColor' => get_option('vanta_cloud_color', '#4e88dc'),
        'speed' => get_option('vanta_speed', '1'),
        'cloudShadowColor' => get_option('vanta_cloud_shadow_color', '#0c202a'),
        'sunColor' => get_option('vanta_sun_color', '#ffffff'),
        'sunGlareColor' => get_option('vanta_sun_glare_color', '#ff6633'),
        'sunlightColor' => get_option('vanta_sunlight_color', '#ffcc00'),
    ];

    wp_localize_script('vanta-init', 'vantaOptions', $options);
});
