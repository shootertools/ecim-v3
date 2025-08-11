<?php
if ( ! defined('ABSPATH') ) { exit; }

add_action('init', function(){
  register_post_type('sk_course',[
    'label'=>'Cursos','public'=>true,'menu_icon'=>'dashicons-welcome-learn-more',
    'supports'=>['title','editor','thumbnail','excerpt','page-attributes'],'show_in_rest'=>true
  ]);
  register_post_type('sk_module',[
    'label'=>'Módulos','public'=>true,'menu_icon'=>'dashicons-index-card',
    'supports'=>['title','editor','thumbnail','excerpt','page-attributes'],'show_in_rest'=>true
  ]);
  register_post_type('sk_lesson',[
    'label'=>'Lecciones','public'=>true,'menu_icon'=>'dashicons-welcome-write-blog',
    'supports'=>['title','editor','thumbnail','excerpt','page-attributes'],'show_in_rest'=>true
  ]);
  register_post_type('sk_educator',[
    'label'=>'Educadores','public'=>true,'menu_icon'=>'dashicons-groups',
    'supports'=>['title','editor','thumbnail','excerpt','page-attributes'],'show_in_rest'=>true
  ]);
  register_post_type('sk_footer',[
    'label'=>'Footer','public'=>false,'show_ui'=>true,'show_in_menu'=>true,'menu_icon'=>'dashicons-admin-appearance',
    'supports'=>['title'],'show_in_rest'=>false
  ]);
});

add_action('add_meta_boxes', function(){
  add_meta_box('sk_module_course','Curso del módulo','ecim_sk_mb_module_course','sk_module','side');
  add_meta_box('sk_lesson_module','Módulo de la lección','ecim_sk_mb_lesson_module','sk_lesson','side');
  add_meta_box('sk_lesson_video','Video (URL o embed)','ecim_sk_mb_lesson_video','sk_lesson','normal');
  add_meta_box('sk_course_educator','Educador del curso','ecim_sk_mb_course_educator','sk_course','side');
  add_meta_box('sk_footer_content','Contenido del Footer','ecim_sk_mb_footer_content','sk_footer','normal');
});
function ecim_sk_mb_module_course($post){
  $sel = get_post_meta($post->ID,'_sk_course_id',true);
  $courses = get_posts(['post_type'=>'sk_course','numberposts'=>-1]);
  echo '<select name="sk_course_id" style="width:100%"><option value="">— Selecciona curso —</option>';
  foreach($courses as $c){ printf('<option value="%d" %s>%s</option>',$c->ID, selected($sel,$c->ID,false), esc_html($c->post_title)); }
  echo '</select>';
}
function ecim_sk_mb_lesson_module($post){
  $sel = get_post_meta($post->ID,'_sk_module_id',true);
  $mods = get_posts(['post_type'=>'sk_module','numberposts'=>-1]);
  echo '<select name="sk_module_id" style="width:100%"><option value="">— Selecciona módulo —</option>';
  foreach($mods as $m){ printf('<option value="%d" %s>%s</option>',$m->ID, selected($sel,$m->ID,false), esc_html($m->post_title)); }
  echo '</select>';
}
function ecim_sk_mb_lesson_video($post){
  $url = get_post_meta($post->ID,'_sk_video',true);
  echo '<input type="text" name="sk_video" value="'.esc_attr($url).'" style="width:100%" placeholder="https://... (Vimeo/YouTube/Loom/CF Stream)" />';
}
function ecim_sk_mb_course_educator($post){
  $sel = get_post_meta($post->ID,'_sk_educator_id',true);
  $educators = get_posts(['post_type'=>'sk_educator','numberposts'=>-1,'post_status'=>'publish']);
  echo '<select name="sk_educator_id" style="width:100%"><option value="">— Selecciona educador —</option>';
  foreach($educators as $e){ 
    printf('<option value="%d" %s>%s</option>',$e->ID, selected($sel,$e->ID,false), esc_html($e->post_title)); 
  }
  echo '</select>';
  echo '<p style="margin-top:10px;"><small>Asigna un educador responsable de este curso.</small></p>';
}
function ecim_sk_mb_footer_content($post){
  $footer_text = get_post_meta($post->ID,'_sk_footer_text',true) ?: '© 2025 ECIM V2. Todos los derechos reservados.';
  $footer_link = get_post_meta($post->ID,'_sk_footer_link',true) ?: '';
  $footer_link_text = get_post_meta($post->ID,'_sk_footer_link_text',true) ?: '';
  
  wp_nonce_field('sk_footer_save','sk_footer_nonce');
  
  echo '<table class="form-table">';
  echo '<tr><th><label for="sk_footer_text">Texto del Footer</label></th>';
  echo '<td><input type="text" id="sk_footer_text" name="sk_footer_text" value="'.esc_attr($footer_text).'" style="width:100%" /></td></tr>';
  echo '<tr><th><label for="sk_footer_link">Enlace (URL)</label></th>';
  echo '<td><input type="url" id="sk_footer_link" name="sk_footer_link" value="'.esc_attr($footer_link).'" style="width:100%" placeholder="https://ejemplo.com" /></td></tr>';
  echo '<tr><th><label for="sk_footer_link_text">Texto del Enlace</label></th>';
  echo '<td><input type="text" id="sk_footer_link_text" name="sk_footer_link_text" value="'.esc_attr($footer_link_text).'" style="width:100%" placeholder="Política de Privacidad" /></td></tr>';
  echo '</table>';
  echo '<p><small>Configura el texto del footer y opcionalmente un enlace adicional.</small></p>';
}
add_action('save_post_sk_module', function($id){ if(isset($_POST['sk_course_id'])) update_post_meta($id,'_sk_course_id',(int)$_POST['sk_course_id']); });
add_action('save_post_sk_lesson', function($id){
  if(isset($_POST['sk_module_id'])) update_post_meta($id,'_sk_module_id',(int)$_POST['sk_module_id']);
  if(isset($_POST['sk_video'])) update_post_meta($id,'_sk_video',esc_url_raw($_POST['sk_video']));
});
add_action('save_post_sk_course', function($id){ if(isset($_POST['sk_educator_id'])) update_post_meta($id,'_sk_educator_id',(int)$_POST['sk_educator_id']); });
add_action('save_post_sk_footer', function($id){
  if(!isset($_POST['sk_footer_nonce']) || !wp_verify_nonce($_POST['sk_footer_nonce'], 'sk_footer_save')) return;
  if(isset($_POST['sk_footer_text'])) update_post_meta($id,'_sk_footer_text',sanitize_text_field($_POST['sk_footer_text']));
  if(isset($_POST['sk_footer_link'])) update_post_meta($id,'_sk_footer_link',esc_url_raw($_POST['sk_footer_link']));
  if(isset($_POST['sk_footer_link_text'])) update_post_meta($id,'_sk_footer_link_text',sanitize_text_field($_POST['sk_footer_link_text']));
});

function ecim_sk_modules_by_course($course_id){
  return get_posts(['post_type'=>'sk_module','numberposts'=>-1,'meta_key'=>'_sk_course_id','meta_value'=>$course_id,'orderby'=>'menu_order','order'=>'ASC']);
}
function ecim_sk_lessons_by_module($module_id){
  return get_posts(['post_type'=>'sk_lesson','numberposts'=>-1,'meta_key'=>'_sk_module_id','meta_value'=>$module_id,'orderby'=>'menu_order','order'=>'ASC']);
}
function ecim_sk_courses_by_educator($educator_id){
  return get_posts(['post_type'=>'sk_course','numberposts'=>-1,'meta_key'=>'_sk_educator_id','meta_value'=>$educator_id,'orderby'=>'menu_order','order'=>'ASC']);
}
function ecim_sk_get_course_educator($course_id){
  $educator_id = get_post_meta($course_id,'_sk_educator_id',true);
  return $educator_id ? get_post($educator_id) : null;
}
function ecim_sk_get_footer_config(){
  $footer_posts = get_posts(['post_type'=>'sk_footer','numberposts'=>1,'post_status'=>'publish']);
  if(empty($footer_posts)) {
    return [
      'text' => '© 2025 ECIM V2. Todos los derechos reservados.',
      'link' => '',
      'link_text' => ''
    ];
  }
  $footer_post = $footer_posts[0];
  return [
    'text' => get_post_meta($footer_post->ID,'_sk_footer_text',true) ?: '© 2025 ECIM V2. Todos los derechos reservados.',
    'link' => get_post_meta($footer_post->ID,'_sk_footer_link',true) ?: '',
    'link_text' => get_post_meta($footer_post->ID,'_sk_footer_link_text',true) ?: ''
  ];
}

// ACF para Educadores (si ACF está activo)
add_action('init', function(){
  if(function_exists('acf_add_local_field_group')){
    acf_add_local_field_group([
      'key'=>'group_ecim_educadores',
      'title'=>'Datos del Educador',
      'fields'=>[
        ['key'=>'field_ecim_role','label'=>'Rol','name'=>'ecim_role','type'=>'text'],
        ['key'=>'field_ecim_avatar','label'=>'Foto (1:1)','name'=>'ecim_avatar','type'=>'image','return_format'=>'array','preview_size'=>'medium','library'=>'all'],
        ['key'=>'field_ecim_shortbio','label'=>'Bio corta','name'=>'ecim_shortbio','type'=>'textarea','rows'=>3,'new_lines'=>'br'],
        ['key'=>'field_ecim_links','label'=>'Redes','name'=>'ecim_links','type'=>'repeater','layout'=>'table','button_label'=>'+ Red','sub_fields'=>[
          ['key'=>'field_ecim_link_label','label'=>'Nombre','name'=>'label','type'=>'text'],
          ['key'=>'field_ecim_link_url','label'=>'URL','name'=>'url','type'=>'url'],
        ]],
        ['key'=>'field_ecim_courses','label'=>'Cursos','name'=>'ecim_courses','type'=>'relationship','post_type'=>['sk_course'],'return_format'=>'id'],
      ],
      'location'=>[[['param'=>'post_type','operator'=>'==','value'=>'sk_educator']]],
      'position'=>'acf_after_title','style'=>'seamless'
    ]);
  }
});
