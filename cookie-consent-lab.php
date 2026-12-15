<?php
/**
 * Plugin Name: VP Cookie Preferences
 * Description: Purpose-based consent controls and a cookie inventory for integrated site features.
 * Version: 1.0.0
 * Requires PHP: 8.0
 * Requires at least: 6.5
 * Author: Vivek Patel
 */
defined('ABSPATH') || exit;

function vpcl_inventory($raw) {
    $out = array();
    foreach (explode("\n", (string) $raw) as $line) {
        $parts = array_map('trim', explode('|', $line));
        if ($parts[0] === '') continue;
        $key = $parts[0];
        if (!preg_match('/^[A-Za-z0-9_.-]{1,80}$/D', $key)) continue;
        $type = $parts[1] ?? '';
        if (!in_array($type, ['essential','analytics','marketing'], true) || isset($out[$key])) {
            $type = 'review';
        }
        $out[$key] = $type;
    }
    return $out;
}

add_action('admin_init', function () {
    register_setting('vpcl_group','vpcl_list', [
        'type'=>'string', 'sanitize_callback'=>'sanitize_textarea_field', 'default'=>''
    ]);
});
add_action('admin_menu', function () {
    add_options_page('Cookie preferences', 'Cookie preferences','manage_options','vpcl', 'vpcl_settings');
});
function vpcl_settings() {
    if (!current_user_can('manage_options')) return;
    $list = get_option('vpcl_list','');
    ?>
    <div class="wrap"><h1>Cookie preferences</h1>
    <form method="post" action="options.php">
    <?php settings_fields('vpcl_group'); ?>
    <p><label for="vpcl-list">One name and purpose per line. Use essential, analytics or marketing.
    Missing or duplicate purposes require review. Changing the inventory resets visitor choices.</label></p>
    <textarea rows="8" cols="54" id="vpcl-list" name="vpcl_list" placeholder="page_count|analytics"><?php echo esc_textarea($list); ?></textarea>
    <?php submit_button(); ?></form><h2>Current inventory</h2>
    <?php foreach (vpcl_inventory($list) as $name=>$purpose) {
        echo '<p><code>'.esc_html($name).'</code> &middot; '.esc_html($purpose).'</p>';
    } ?></div>
    <?php
}
add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('vpcl',plugins_url('banner.css',__FILE__),[],'1.0.0');
    wp_enqueue_script_module('vpcl',plugins_url('banner.js',__FILE__),[],'1.0.0');
});
add_action('wp_footer', function () {
    $json = wp_json_encode((object) vpcl_inventory(get_option('vpcl_list','')));
    ?>
    <aside id="vpcl" aria-label="Cookie preferences" data-map="<?php echo esc_attr($json); ?>" data-version="<?php echo esc_attr(hash('sha256',$json)); ?>">
      <button type="button" id="vpcl-edit" hidden>Cookie settings</button>
      <div id="vpcl-panel">
        <strong>Choose your cookie preferences</strong>
        <p>Essential features stay on. Optional features start off. You can change your choices here later.</p>
        <label><input type="checkbox" id="vpcl-analytics"> Analytics</label>
        <label><input type="checkbox" id="vpcl-marketing"> Marketing</label>
        <details><summary>Registered purposes</summary><ul>
        <?php foreach (json_decode($json, true) as $key=>$type) {
            echo '<li>'.esc_html($key).' &middot; '.esc_html($type).'</li>';
        } ?></ul></details>
        <button type="button" id="vpcl-reject">Reject optional</button>
        <button type="button" id="vpcl-save">Save choices</button>
      </div>
      <div role="status" id="vpcl-status"></div>
    </aside>
    <?php
});
