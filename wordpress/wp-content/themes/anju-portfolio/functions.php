<?php
function anju_enqueue_scripts() {
  // CSS
  wp_enqueue_style('ress', 'https://unpkg.com/ress@4.0.0/dist/ress.min.css');
  wp_enqueue_style('main', get_template_directory_uri() . '/src/css/style.css');

  // JS
  wp_enqueue_script(
    'main-js',
    get_template_directory_uri() . '/src/js/index.js',
    ['jquery'],
    filemtime(get_template_directory() . '/src/js/index.js'), // ← コレ！
    true
  );
  
}
add_action('wp_enqueue_scripts', 'anju_enqueue_scripts');