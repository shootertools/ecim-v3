<?php
get_header();
$lid = get_the_ID();
$mid = (int)get_post_meta($lid,'_sk_module_id',true);
$uid = get_current_user_id();
$can = ecim_sk_user_can_access_module($uid,$mid);
$video = get_post_meta($lid,'_sk_video',true);
$lessons = ecim_sk_lessons_by_module($mid);
$ids = wp_list_pluck($lessons,'ID');
$idx = array_search($lid,$ids,true);
$prev = ($idx!==false && $idx>0) ? $ids[$idx-1] : 0;
$next = ($idx!==false && $idx < count($ids)-1) ? $ids[$idx+1] : 0;
$completed = $uid ? ecim_sk_completed_lessons($uid) : [];
$is_done = in_array($lid,$completed,true);
$progress = 0; if(count($lessons)>0){ $done=count(array_intersect($completed,$ids)); $progress = round(($done/count($lessons))*100); }
?>
<main class="container" style="padding:1rem 0;">
  <?php if(!$can): ?><div class="sk-locked"><p>Contenido bloqueado. <a class="sk-link" href="<?php echo esc_url( home_url('/pago') ); ?>">Ir a pagar</a>.</p></div>
  <?php else: ?>
  <div class="lesson-layout">
    <section>
      <div class="custom-video-player" oncontextmenu="return false;" ondragstart="return false;" onselectstart="return false;">
        <?php if($video): ?>
          <?php 
          // Obtener URL del video
          $video_url = '';
          if (filter_var($video, FILTER_VALIDATE_URL) && (strpos($video, 'youtube') !== false || strpos($video, 'vimeo') !== false || strpos($video, 'loom') !== false)) {
            // Video externo - usar oembed (mantener como está)
            $embed = wp_oembed_get($video);
            if ($embed) {
              echo '<div class="external-video-wrapper">' . $embed . '</div>';
            } else {
              echo '<p>Error: No se pudo cargar el video externo.</p>';
            }
          } else {
            // Video local - usar reproductor personalizado
            if (filter_var($video, FILTER_VALIDATE_URL)) {
              $video_url = $video;
            } elseif (is_numeric($video)) {
              $video_url = wp_get_attachment_url($video);
            }
            
            if ($video_url): ?>
              <div class="ecim-player-container">
                <div class="ecim-player-wrapper">
                  <video 
                    id="ecim-video-player"
                    class="ecim-video"
                    preload="metadata"
                    oncontextmenu="return false;"
                    controlslist="nodownload nofullscreen noremoteplayback" 
                    disablepictureinpicture
                  >
                    <source src="<?php echo esc_url($video_url); ?>" type="video/mp4">
                    <p>Tu navegador no soporta el elemento video.</p>
                  </video>
                  
                  <!-- Overlay de carga -->
                  <div class="ecim-loading-overlay" id="ecim-loading">
                    <div class="ecim-spinner"></div>
                    <p>Cargando video...</p>
                  </div>
                  
                  <!-- Botón de play principal -->
                  <div class="ecim-play-overlay" id="ecim-play-overlay">
                    <button class="ecim-play-btn" id="ecim-main-play">
                      <svg viewBox="0 0 24 24" width="60" height="60">
                        <path fill="currentColor" d="M8 5v14l11-7z"/>
                      </svg>
                    </button>
                  </div>
                  
                  <!-- Controles personalizados -->
                  <div class="ecim-controls" id="ecim-controls">
                    <div class="ecim-progress-container">
                      <div class="ecim-progress-bar">
                        <div class="ecim-progress-filled" id="ecim-progress"></div>
                        <div class="ecim-progress-handle" id="ecim-handle"></div>
                      </div>
                    </div>
                    
                    <div class="ecim-controls-row">
                      <div class="ecim-controls-left">
                        <button class="ecim-control-btn" id="ecim-play-pause">
                          <svg class="ecim-play-icon" viewBox="0 0 24 24" width="20" height="20">
                            <path fill="currentColor" d="M8 5v14l11-7z"/>
                          </svg>
                          <svg class="ecim-pause-icon" viewBox="0 0 24 24" width="20" height="20" style="display:none;">
                            <path fill="currentColor" d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/>
                          </svg>
                        </button>
                        
                        <div class="ecim-volume-container">
                          <button class="ecim-control-btn" id="ecim-mute">
                            <svg class="ecim-volume-icon" viewBox="0 0 24 24" width="18" height="18">
                              <path fill="currentColor" d="M3 9v6h4l5 5V4L7 9H3zm13.5 3c0-1.77-1.02-3.29-2.5-4.03v8.05c1.48-.73 2.5-2.25 2.5-4.02zM14 3.23v2.06c2.89.86 5 3.54 5 6.71s-2.11 5.85-5 6.71v2.06c4.01-.91 7-4.49 7-8.77s-2.99-7.86-7-8.77z"/>
                            </svg>
                          </button>
                          <div class="ecim-volume-slider">
                            <input type="range" id="ecim-volume" min="0" max="100" value="100">
                          </div>
                        </div>
                        
                        <span class="ecim-time">
                          <span id="ecim-current-time">0:00</span> / 
                          <span id="ecim-duration">0:00</span>
                        </span>
                      </div>
                      
                      <div class="ecim-controls-right">
                        <button class="ecim-control-btn" id="ecim-settings">
                          <svg viewBox="0 0 24 24" width="18" height="18">
                            <path fill="currentColor" d="M12 15.5A3.5 3.5 0 0 1 8.5 12A3.5 3.5 0 0 1 12 8.5a3.5 3.5 0 0 1 3.5 3.5a3.5 3.5 0 0 1-3.5 3.5m7.43-2.53c.04-.32.07-.64.07-.97c0-.33-.03-.66-.07-1l2.11-1.63c.19-.15.24-.42.12-.64l-2-3.46c-.12-.22-.39-.31-.61-.22l-2.49 1c-.52-.39-1.06-.73-1.69-.98l-.37-2.65A.506.506 0 0 0 14 2h-4c-.25 0-.46.18-.5.42l-.37 2.65c-.63.25-1.17.59-1.69.98l-2.49-1c-.22-.09-.49 0-.61.22l-2 3.46c-.13.22-.07.49.12.64L4.57 11c-.04.34-.07.67-.07 1c0 .33.03.65.07.97l-2.11 1.66c-.19.15-.25.42-.12.64l2 3.46c.12.22.39.3.61.22l2.49-1.01c.52.4 1.06.74 1.69.99l.37 2.65c.04.24.25.42.5.42h4c.25 0 .46-.18.5-.42l.37-2.65c.63-.26 1.17-.59 1.69-.99l2.49 1.01c.22.08.49 0 .61-.22l2-3.46c.12-.22.07-.49-.12-.64l-2.11-1.66Z"/>
                          </svg>
                        </button>
                        
                        <button class="ecim-control-btn" id="ecim-fullscreen">
                          <svg viewBox="0 0 24 24" width="18" height="18">
                            <path fill="currentColor" d="M7 14H5v5h5v-2H7v-3zm-2-4h2V7h3V5H5v5zm12 7h-3v2h5v-5h-2v3zM14 5v2h3v3h2V5h-5z"/>
                          </svg>
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            <?php else: ?>
              <p>Error: No se pudo cargar el video.</p>
            <?php endif;
          }
          ?>
        <?php else: ?>
          <p>No hay video disponible para esta lección.</p>
        <?php endif; ?>
      </div>
      <article class="sk-card" style="margin-top:.6rem">
        <h1 style="margin:0 0 .5rem"><?php the_title(); ?></h1>
        <div class="content"><?php the_content(); ?></div>
        <div class="lesson-nav">
          <div><?php if($prev): ?><a class="sk-btn" href="<?php echo esc_url( get_permalink($prev) ); ?>">&larr; Lección anterior</a><?php endif; ?></div>
          <div>
            <?php if($next): ?>
              <?php if($is_done): ?><a class="sk-btn sk-btn--primary" href="<?php echo esc_url( get_permalink($next) ); ?>">Siguiente lección &rarr;</a>
              <?php else: ?><button class="sk-btn" disabled title="Marca esta lección como completada para continuar">Siguiente lección &rarr;</button><?php endif; ?>
            <?php endif; ?>
          </div>
        </div>
      </article>
    </section>
    <aside class="lesson-sidebar">
      <div class="sk-card">
        <strong>Progreso del Módulo</strong>
        <div class="progress-container" style="margin: 1rem 0;">
          <div class="progress-bar" style="background: #e0e0e0; border-radius: 10px; height: 20px; overflow: hidden; position: relative;">
            <div class="progress-fill" style="background: linear-gradient(90deg, #4CAF50, #45a049); height: 100%; width: <?php echo esc_attr($progress); ?>%; transition: width 0.3s ease; border-radius: 10px;"></div>
            <span class="progress-text" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); font-size: 12px; font-weight: bold; color: <?php echo $progress > 50 ? 'white' : '#333'; ?>;">
              <?php echo esc_html($progress); ?>%
            </span>
          </div>
          <div style="display: flex; justify-content: space-between; margin-top: 0.5rem; font-size: 0.85rem; color: #666;">
            <span><?php echo count(array_intersect($completed,$ids)); ?> completadas</span>
            <span><?php echo count($lessons); ?> total</span>
          </div>
        </div>
        <button id="sk-toggle-complete" class="sk-btn <?php echo $is_done?'is-done':''; ?>" data-lesson="<?php echo esc_attr($lid); ?>" style="width: 100%; margin-top: 0.5rem;">
          <?php echo $is_done ? '✅ Completada' : '⭕ Marcar como completada'; ?>
        </button>
      </div>
      <div class="sk-card" style="margin-top:.6rem"><strong>Lecciones del módulo</strong><ul class="lesson-list" style="margin-top:.6rem">
        <?php foreach($lessons as $l): $done=in_array($l->ID,$completed,true); ?>
          <li><div class="lesson-left"><span class="dot <?php echo $done?'done':''; ?>"></span><a href="<?php echo esc_url( get_permalink($l->ID) ); ?>"><?php echo esc_html($l->post_title); ?></a></div><?php if($l->ID===$lid): ?><span class="chip">Actual</span><?php endif; ?></li>
        <?php endforeach; ?>
      </ul></div>
    </aside>
  </div>
  <?php endif; ?>
</main>
<?php get_footer(); ?>
