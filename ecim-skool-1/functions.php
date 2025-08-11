<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

// Crear página de agradecimiento automáticamente
add_action('after_switch_theme', 'ecim_sk_create_thank_you_page');
add_action('init', 'ecim_sk_create_thank_you_page'); // También ejecutar en init para asegurar que existe
function ecim_sk_create_thank_you_page() {
    // Verificar si la página ya existe
    $existing_page = get_page_by_path('gracias');
    if (!$existing_page) {
        // Crear la página
        $page_data = array(
            'post_title'    => 'Gracias',
            'post_content'  => '<!-- Página de agradecimiento manejada por template -->',
            'post_status'   => 'publish',
            'post_type'     => 'page',
            'post_name'     => 'gracias'
        );
        wp_insert_post($page_data);
    }
}

// Ocultar barra de administración de WordPress para usuarios no administradores
add_action('after_setup_theme', 'ecim_sk_hide_admin_bar');
function ecim_sk_hide_admin_bar() {
    if (!current_user_can('administrator') && !is_admin()) {
        show_admin_bar(false);
    }
}

// Agregar CSS de protección anti-copia en el head
add_action('wp_head', 'ecim_sk_add_protection_css');
function ecim_sk_add_protection_css() {
    ?>
    <style>
    /* Protección anti-selección y anti-copia */
    .lesson-player, .player-embed, video {
        -webkit-user-select: none !important;
        -moz-user-select: none !important;
        -ms-user-select: none !important;
        user-select: none !important;
        -webkit-touch-callout: none !important;
        -webkit-tap-highlight-color: transparent !important;
        pointer-events: auto;
    }
    
    /* Deshabilitar arrastrar imágenes y videos */
    img, video {
        -webkit-user-drag: none !important;
        -khtml-user-drag: none !important;
        -moz-user-drag: none !important;
        -o-user-drag: none !important;
        user-drag: none !important;
        draggable: false !important;
    }
    
    /* Ocultar controles de descarga en videos */
    video::-webkit-media-controls-download-button {
        display: none !important;
    }
    
    video::-webkit-media-controls-fullscreen-button {
        display: none !important;
    }
    
    /* Protección adicional para contenido */
    .lesson-content, .mod-card, .sk-card {
        -webkit-user-select: none;
        -moz-user-select: none;
        -ms-user-select: none;
        user-select: none;
    }
    
    /* Permitir selección solo en textos de lecciones */
    .content, .lesson-content p, .lesson-content div {
        -webkit-user-select: text;
        -moz-user-select: text;
        -ms-user-select: text;
        user-select: text;
    }
    
    /* Reproductor de video personalizado ECIM */
    .custom-video-player {
        margin-bottom: 2rem;
    }
    
    .external-video-wrapper {
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 10px 40px rgba(0,0,0,0.15);
    }
    
    .ecim-player-container {
        background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
        border-radius: 20px;
        padding: 20px;
        box-shadow: 0 15px 50px rgba(0,0,0,0.3);
        position: relative;
        overflow: hidden;
    }
    
    .ecim-player-container::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(45deg, rgba(255,255,255,0.05) 0%, transparent 100%);
        pointer-events: none;
    }
    
    .ecim-player-wrapper {
        position: relative;
        background: #000;
        border-radius: 16px;
        overflow: hidden;
        aspect-ratio: 16/9;
        box-shadow: inset 0 0 20px rgba(0,0,0,0.5);
    }
    
    .ecim-video {
        width: 100%;
        height: 100%;
        object-fit: contain;
        background: #000;
    }
    
    /* Overlay de carga */
    .ecim-loading-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, #1a1a2e, #16213e);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: white;
        z-index: 10;
    }
    
    .ecim-spinner {
        width: 50px;
        height: 50px;
        border: 4px solid rgba(255,255,255,0.1);
        border-left: 4px solid #00d4ff;
        border-radius: 50%;
        animation: ecim-spin 1s linear infinite;
        margin-bottom: 15px;
    }
    
    @keyframes ecim-spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
    
    /* Botón de play principal */
    .ecim-play-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(0,0,0,0.3);
        z-index: 5;
        transition: all 0.3s ease;
    }
    
    .ecim-play-btn {
        background: linear-gradient(135deg, #00d4ff, #0099cc);
        border: none;
        border-radius: 50%;
        width: 80px;
        height: 80px;
        color: white;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 8px 25px rgba(0,212,255,0.3);
    }
    
    .ecim-play-btn:hover {
        transform: scale(1.1);
        box-shadow: 0 12px 35px rgba(0,212,255,0.5);
    }
    
    /* Controles personalizados */
    .ecim-controls {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: linear-gradient(to top, rgba(0,0,0,0.9), rgba(0,0,0,0.7), transparent);
        padding: 15px 20px;
        transform: translateY(100%);
        transition: transform 0.3s ease;
        z-index: 8;
    }
    
    .ecim-player-wrapper:hover .ecim-controls,
    .ecim-controls:hover {
        transform: translateY(0);
    }
    
    .ecim-progress-container {
        margin-bottom: 12px;
        position: relative;
        height: 6px;
        cursor: pointer;
    }
    
    .ecim-progress-bar {
        width: 100%;
        height: 6px;
        background: rgba(255,255,255,0.2);
        border-radius: 3px;
        position: relative;
        overflow: hidden;
    }
    
    .ecim-progress-filled {
        height: 100%;
        background: linear-gradient(90deg, #00d4ff, #0099cc);
        border-radius: 3px;
        width: 0%;
        transition: width 0.1s ease;
        position: relative;
    }
    
    .ecim-progress-handle {
        position: absolute;
        top: 50%;
        right: -6px;
        width: 12px;
        height: 12px;
        background: #00d4ff;
        border-radius: 50%;
        transform: translateY(-50%);
        opacity: 0;
        transition: opacity 0.3s ease;
        box-shadow: 0 2px 8px rgba(0,212,255,0.5);
    }
    
    .ecim-progress-container:hover .ecim-progress-handle {
        opacity: 1;
    }
    
    .ecim-controls-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    
    .ecim-controls-left,
    .ecim-controls-right {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    
    .ecim-control-btn {
        background: none;
        border: none;
        color: white;
        cursor: pointer;
        padding: 8px;
        border-radius: 6px;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .ecim-control-btn:hover {
        background: rgba(255,255,255,0.1);
        transform: scale(1.1);
    }
    
    .ecim-volume-container {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .ecim-volume-slider {
        width: 80px;
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    
    .ecim-volume-container:hover .ecim-volume-slider {
        opacity: 1;
    }
    
    .ecim-volume-slider input[type="range"] {
        width: 100%;
        height: 4px;
        background: rgba(255,255,255,0.2);
        border-radius: 2px;
        outline: none;
        -webkit-appearance: none;
    }
    
    .ecim-volume-slider input[type="range"]::-webkit-slider-thumb {
        -webkit-appearance: none;
        width: 12px;
        height: 12px;
        background: #00d4ff;
        border-radius: 50%;
        cursor: pointer;
    }
    
    .ecim-time {
        color: white;
        font-size: 14px;
        font-weight: 500;
        white-space: nowrap;
    }
    
    /* Estados del reproductor */
    .ecim-player-wrapper.playing .ecim-play-overlay {
        opacity: 0;
        pointer-events: none;
    }
    
    .ecim-player-wrapper.loading .ecim-loading-overlay {
        display: flex;
    }
    
    .ecim-player-wrapper:not(.loading) .ecim-loading-overlay {
        display: none;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .ecim-player-container {
            padding: 15px;
            border-radius: 16px;
        }
        
        .ecim-player-wrapper {
            border-radius: 12px;
        }
        
        .ecim-play-btn {
            width: 60px;
            height: 60px;
        }
        
        .ecim-controls {
            padding: 12px 15px;
        }
        
        .ecim-controls-left,
        .ecim-controls-right {
            gap: 8px;
        }
        
        .ecim-volume-slider {
            width: 60px;
        }
        
        .ecim-time {
            font-size: 12px;
        }
    }
    </style>
    <?php
}

define('ECIM_SK_VERSION','2.3.0');
define('ECIM_SK_PATH', get_template_directory().'/' );
define('ECIM_SK_URI',  get_template_directory_uri().'/' );

require_once ECIM_SK_PATH.'inc/enqueue.php';
require_once ECIM_SK_PATH.'inc/cpt.php';
require_once ECIM_SK_PATH.'inc/ajax.php';
require_once ECIM_SK_PATH.'inc/shortcodes.php';
require_once ECIM_SK_PATH.'inc/shortcodes-dark.php';
require_once ECIM_SK_PATH.'inc/payments.php';
require_once ECIM_SK_PATH.'inc/admin.php';
require_once ECIM_SK_PATH.'inc/admin-courses.php';
require_once ECIM_SK_PATH.'inc/admin-modules.php';
require_once ECIM_SK_PATH.'inc/admin-lessons.php';
require_once ECIM_SK_PATH.'inc/admin-educators.php';

add_action('after_setup_theme', function(){
  add_theme_support('title-tag');
  add_theme_support('post-thumbnails');
  add_theme_support('custom-logo', ['height'=>80,'width'=>240,'flex-height'=>true,'flex-width'=>true]);
  register_nav_menus(['primary'=>'Primary Menu']);
});

// Crear páginas y menú
function ecim_sk_create_page($title,$slug,$tpl=''){
  $p = get_page_by_path($slug);
  if(!$p){ $id = wp_insert_post(['post_title'=>$title,'post_name'=>$slug,'post_status'=>'publish','post_type'=>'page']); }
  else { $id = $p->ID; }
  if($tpl){ update_post_meta($id,'_wp_page_template',$tpl); }
  return (int)$id;
}

add_action('after_switch_theme', function(){
  $home = ecim_sk_create_page('Inicio','inicio','templates/template-home-skool.php');
  $plat = ecim_sk_create_page('Plataforma','plataforma','templates/template-plataforma.php');
  $pago = ecim_sk_create_page('Pago','pago','templates/template-paywall.php');
  update_option('show_on_front','page');
  update_option('page_on_front',$home);

  $menu = wp_get_nav_menu_object('Principal');
  $menu_id = $menu ? $menu->term_id : wp_create_nav_menu('Principal');
  if(!wp_get_nav_menu_items($menu_id)){
    wp_update_nav_menu_item($menu_id,0,['menu-item-title'=>'Inicio','menu-item-url'=>home_url('/'),'menu-item-status'=>'publish']);
    wp_update_nav_menu_item($menu_id,0,['menu-item-title'=>'Plataforma','menu-item-object'=>'page','menu-item-object-id'=>$plat,'menu-item-type'=>'post_type','menu-item-status'=>'publish']);
  }
  $loc = (array)get_theme_mod('nav_menu_locations'); $loc['primary'] = $menu_id; set_theme_mod('nav_menu_locations',$loc);
  flush_rewrite_rules();
});

// Redirecciones de acceso
add_action('template_redirect', function(){
  if(is_page('plataforma') && is_user_logged_in()){
    $uid = get_current_user_id();
    $paid = get_user_meta($uid,'skwp_paid',true)==='yes';
    $mods = (array)get_user_meta($uid,'skwp_enrolled_modules',true);
    if(!$paid && empty($mods)){ wp_safe_redirect( home_url('/pago') ); exit; }
  }
  // Post-login redirect safeguard
  if(is_user_logged_in() && !is_admin() && !wp_doing_ajax()){
    $uid = get_current_user_id(); $flag = get_user_meta($uid,'ecimsk_after_login',true);
    if($flag==='pago'){ delete_user_meta($uid,'ecimsk_after_login'); wp_safe_redirect( home_url('/pago') ); exit; }
  }
});

// Ocultar "Plataforma" del menú si no hay acceso
add_filter('wp_nav_menu_objects', function($items,$args){
  if(!isset($args->theme_location) || $args->theme_location!=='primary'){ return $items; }
  $has = false;
  if(is_user_logged_in()){
    $uid = get_current_user_id();
    $paid = get_user_meta($uid,'skwp_paid',true)==='yes';
    $mods = (array)get_user_meta($uid,'skwp_enrolled_modules',true);
    $has = $paid || !empty($mods);
  }
  if(!$has){
    foreach($items as $k=>$it){
      $title = is_object($it) ? strtolower(trim($it->title)) : '';
      if($title==='plataforma'){ unset($items[$k]); }
    }
  }
  return $items;
},10,2);

// Gating secuencial: exige completar la lección previa
add_action('template_redirect', function(){
  if(is_singular('sk_lesson') && is_user_logged_in()){
    $lid = get_queried_object_id();
    $mid = (int)get_post_meta($lid,'_sk_module_id',true);
    $uid = get_current_user_id();
    if(!ecim_sk_user_can_access_module($uid,$mid)){
      wp_safe_redirect( home_url('/pago') ); exit;
    }
    $less = ecim_sk_lessons_by_module($mid);
    $ids = wp_list_pluck($less,'ID');
    $idx = array_search($lid,$ids,true);
    $completed = array_map('intval',(array)get_user_meta($uid,'skwp_completed_lessons',true));
    if($idx!==false && $idx>0){
      $prev = $ids[$idx-1];
      if(!in_array($prev,$completed,true)){
        wp_safe_redirect( get_permalink($prev) ); exit;
      }
    }
  }
});

// Helpers
function ecim_sk_user_can_access_module($uid,$module_id){
  if(!$uid) return false;
  
  // Obtener módulos específicos a los que tiene acceso
  $mods = array_map('intval',(array)get_user_meta($uid,'skwp_enrolled_modules',true));
  
  // Solo permitir acceso a módulos específicamente asignados
  // Removemos la verificación de 'skwp_paid' para control granular
  return in_array((int)$module_id,$mods,true);
}
function ecim_sk_completed_lessons($uid){
  return array_map('intval',(array)get_user_meta($uid,'skwp_completed_lessons',true));
}
