/* Skool WP Theme – JS global */
(function($){

  /* ===== Utilidades seguras ===== */
  const ECIM = window.ECIMSK || {};
  const AJAXURL = ECIM.ajaxurl || '';   // si no se localizó, se queda vacío (evita errores)
  const NONCE   = ECIM.nonce   || '';

  /* ===== Función de depuración ===== */
  function debugAjaxConfig(){
    console.log('=== DEBUG ECIM SKOOL AJAX ===');
    console.log('window.ECIMSK:', window.ECIMSK);
    console.log('AJAXURL:', AJAXURL);
    console.log('NONCE:', NONCE);
    console.log('jQuery version:', $.fn.jquery);
    console.log('============================');
  }
  
  // Ejecutar debug al cargar la página
  $(document).ready(function(){
    debugAjaxConfig();
    
    // Botón de prueba removido - debugging completado
  });
  
  // Función de prueba AJAX
  $(document).on('click','#test-ajax-btn',function(){
    console.log('=== PRUEBA AJAX ===');
    $.ajax({
      url: AJAXURL,
      type: 'POST',
      data: {
        action: 'ecimsk_test',
        nonce: NONCE
      },
      dataType: 'json',
      timeout: 5000
    }).done(function(res){
      console.log('✅ PRUEBA EXITOSA:', res);
      alert('✅ AJAX funciona! Mensaje: ' + (res.data ? res.data.message : 'Sin mensaje'));
    }).fail(function(xhr, status, error){
      console.error('❌ PRUEBA FALLÓ:', status, error, xhr.responseText);
      alert('❌ AJAX falló: ' + status + ' - ' + error);
    });
  });

  /* ===== Modal Registro/Login ===== */
  function openModal(){ $('#sk-modal').addClass('is-open').attr('aria-hidden','false'); }
  function closeModal(){ $('#sk-modal').removeClass('is-open').attr('aria-hidden','true'); }
  $(document).on('click','.sk-open-register',function(e){ e.preventDefault(); openModal(); });
  $(document).on('click','#sk-close-modal',function(){ closeModal(); });
  $(document).on('click','#sk-modal',function(e){ if(e.target===this) closeModal(); });

  // Tabs
  $(document).on('click','.sk-tab',function(){
    const tab = $(this).data('tab');
    $('.sk-tab').removeClass('sk-tab--active'); $(this).addClass('sk-tab--active');
    $('.sk-tabpanel').removeClass('sk-tabpanel--active');
    $('#sk-tab-'+tab).addClass('sk-tabpanel--active');
  });
  $(document).on('click','.sk-switch-login',function(e){ e.preventDefault(); $('.sk-tab[data-tab="login"]').trigger('click'); });
  $(document).on('click','.sk-switch-register',function(e){ e.preventDefault(); $('.sk-tab[data-tab="register"]').trigger('click'); });

  // Envío AJAX para registro con mejor manejo de errores
  $(document).on('submit','#sk-register-form, #sk-register-form-modal',function(e){
    e.preventDefault();
    
    // Validación de variables AJAX
    if(!AJAXURL || !NONCE){ 
      alert('Error de configuración: Variables AJAX no disponibles. Contacta al administrador.'); 
      return; 
    }
    
    // Recopilar datos del formulario manualmente
    const formData = {
      action: 'ecimsk_register',
      nonce: NONCE,
      first_name: $(this).find('input[name="first_name"]').val() || '',
      last_name: $(this).find('input[name="last_name"]').val() || '',
      email: $(this).find('input[name="email"]').val() || '',
      password: $(this).find('input[name="password"]').val() || ''
    };
    
    console.log('Datos a enviar:', formData);
    
    $.ajax({
      url: AJAXURL,
      type: 'POST',
      data: formData,
      dataType: 'json',
      timeout: 10000
    }).done(function(res){
      if(res && res.success){ 
        if(res.data && res.data.redirect){
          window.location.href = res.data.redirect;
        } else {
          location.reload(); 
        }
      } else { 
        const errorMsg = (res && res.data && res.data.message) || 'No pudimos completar el registro.';
        alert(errorMsg); 
      }
    }).fail(function(xhr, status, error){
      console.error('Error AJAX:', status, error, xhr.responseText);
      if(status === 'timeout'){
        alert('Error: La conexión tardó demasiado. Intenta de nuevo.');
      } else {
        alert('Error de conexión. Verifica tu internet y vuelve a intentar.');
      }
    });
  });
  $(document).on('submit','#sk-login-form, #sk-login-form-modal',function(e){
    e.preventDefault();
    
    // Validación de variables AJAX
    if(!AJAXURL || !NONCE){ 
      alert('Error de configuración: Variables AJAX no disponibles. Contacta al administrador.'); 
      return; 
    }
    
    // Recopilar datos del formulario manualmente
    const formData = {
      action: 'ecimsk_login',
      nonce: NONCE,
      email: $(this).find('input[name="email"]').val() || '',
      password: $(this).find('input[name="password"]').val() || ''
    };
    
    console.log('Datos de login a enviar:', formData);
    
    $.ajax({
      url: AJAXURL,
      type: 'POST',
      data: formData,
      dataType: 'json',
      timeout: 10000
    }).done(function(res){
      if(res && res.success){ 
        if(res.data && res.data.redirect){
          window.location.href = res.data.redirect;
        } else {
          location.reload(); 
        }
      } else { 
        const errorMsg = (res && res.data && res.data.message) || 'No pudimos iniciar sesión.';
        alert(errorMsg); 
      }
    }).fail(function(xhr, status, error){
      console.error('Error AJAX:', status, error, xhr.responseText);
      if(status === 'timeout'){
        alert('Error: La conexión tardó demasiado. Intenta de nuevo.');
      } else {
        alert('Error de conexión. Verifica tu internet y vuelve a intentar.');
      }
    });
  });

  /* ===== Paywall 2025: copiar y modal QR ===== */
  $(document).on('click','.btn-copy',function(){
    const v=$(this).data('copy')||''; if(!v) return;
    navigator.clipboard.writeText(String(v)).then(()=>{ $(this).text('Copiado'); setTimeout(()=>$(this).text('Copiar'),1600); });
  });
  $(document).on('click','.qr-zoom',function(){
    const src=$(this).data('src'); if(!src) return;
    $('#qr-modal-img').attr('src',src); $('#qr-modal').attr('aria-hidden','false').addClass('is-open');
  });
  $(document).on('click','.qr-close,#qr-modal',function(e){
    if(e.target!==this && !$(e.target).hasClass('qr-close')) return;
    $('#qr-modal').attr('aria-hidden','true').removeClass('is-open'); $('#qr-modal-img').attr('src','');
  });

  /* ===== Marcar lección como completada ===== */
  $(document).on('click','#sk-toggle-complete',function(e){
    e.preventDefault();
    const $btn = $(this);
    const lessonId = $btn.data('lesson');
    
    if(!ECIMSK.ajaxurl){ 
      alert('AJAX no disponible.'); 
      return; 
    }
    
    const originalText = $btn.text();
    $btn.text('Procesando...').prop('disabled', true);
    
    $.ajax({
      url: ECIMSK.ajaxurl,
      type: 'POST',
      data: {
        action: 'ecimsk_toggle_complete',
        lesson_id: lessonId,
        nonce: ECIMSK.nonce
      },
      dataType: 'json',
      timeout: 10000
    }).done(function(res){
      if(res && res.success){
        const isDone = res.data.done;
        $btn.text(isDone ? 'Marcar como no completada' : 'Marcar como completada')
            .toggleClass('is-done', isDone)
            .prop('disabled', false);
        
        // Actualizar botón de siguiente lección si existe
        const $nextBtn = $('.lesson-nav a[href*="lesson"], .lesson-nav button[disabled]').last();
        if($nextBtn.length && isDone){
          if($nextBtn.is('button')){
            const href = $nextBtn.attr('title') ? '' : $nextBtn.data('href') || '';
            if(href){
              $nextBtn.replaceWith('<a class="sk-btn sk-btn--primary" href="' + href + '">Siguiente lección →</a>');
            }
          }
        }
        
        // Recargar página para actualizar progreso
        setTimeout(function(){
          location.reload();
        }, 1000);
        
      } else {
        const message = (res && res.data && res.data.message) ? res.data.message : 'Error al procesar la solicitud.';
        alert(message);
        $btn.text(originalText).prop('disabled', false);
      }
    }).fail(function(xhr, status, error){
      console.error('Error AJAX:', status, error, xhr.responseText);
      alert('Error de conexión. Inténtalo de nuevo.');
      $btn.text(originalText).prop('disabled', false);
    });
  });

  /* ===== Subida de comprobante Yape (AJAX) ===== */
  $(document).on('submit','#yape-proof-form',function(e){
    e.preventDefault();
    const $msg = $('#yape-proof-msg');
    if(!ECIMSK.ajaxurl){ $msg.css('color','#b91c1c').text('AJAX no disponible.'); return; }
    $msg.text('Subiendo...');
    const fd = new FormData(this);
    fd.append('action', 'ecimsk_upload_voucher');
    fd.append('payment_method', 'yape');
    fd.append('nonce', ECIMSK.nonce); // Usando la variable global correcta
    $.ajax({ url: ECIMSK.ajaxurl, method:'POST', data:fd, processData:false, contentType:false })
     .done(function(res){
        if(res && res.success){
          $msg.css('color','green').text('¡Comprobante enviado! Redirigiendo...');
          $('#yape-proof-form')[0].reset();
          // Redirigir a página de agradecimiento si está disponible
          if(res.data && res.data.redirect){
            setTimeout(function(){
              window.location.href = res.data.redirect;
            }, 1500);
          }
        }else{
          const m=(res && res.data && res.data.message) ? res.data.message : 'No pudimos subir el archivo.';
          $msg.css('color','#b91c1c').text(m);
        }
     })
     .fail(function(){ $msg.css('color','#b91c1c').text('Error de red.'); });
  });

  /* ===== Protección anti-descarga y anti-copia de videos ===== */
  $(document).ready(function(){
    // Deshabilitar botón derecho en toda la página
    $(document).on('contextmenu', function(e) {
      e.preventDefault();
      return false;
    });
    
    // Deshabilitar selección de texto en videos y contenido protegido
    $(document).on('selectstart dragstart', '.lesson-player, .player-embed, video', function(e) {
      e.preventDefault();
      return false;
    });
    
    // Deshabilitar teclas de desarrollador y atajos comunes
    $(document).on('keydown', function(e) {
      // F12, Ctrl+Shift+I, Ctrl+Shift+J, Ctrl+U, Ctrl+S, Ctrl+A, Ctrl+P
      if (e.keyCode === 123 || 
          (e.ctrlKey && e.shiftKey && (e.keyCode === 73 || e.keyCode === 74)) ||
          (e.ctrlKey && (e.keyCode === 85 || e.keyCode === 83 || e.keyCode === 65 || e.keyCode === 80))) {
        e.preventDefault();
        return false;
      }
    });
    
    // Limpiar consola periódicamente
    setInterval(function() {
      console.clear();
    }, 2000);

    // REPRODUCTOR DE VIDEO PERSONALIZADO ECIM
    function initCustomVideoPlayer() {
      const video = document.getElementById('ecim-video-player');
      if (!video) return;

      const container = video.closest('.ecim-player-wrapper');
      const playOverlay = document.getElementById('ecim-play-overlay');
      const mainPlayBtn = document.getElementById('ecim-main-play');
      const playPauseBtn = document.getElementById('ecim-play-pause');
      const playIcon = playPauseBtn?.querySelector('.ecim-play-icon');
      const pauseIcon = playPauseBtn?.querySelector('.ecim-pause-icon');
      const progressBar = document.getElementById('ecim-progress');
      const progressContainer = document.querySelector('.ecim-progress-container');
      const progressHandle = document.getElementById('ecim-handle');
      const currentTimeSpan = document.getElementById('ecim-current-time');
      const durationSpan = document.getElementById('ecim-duration');
      const volumeSlider = document.getElementById('ecim-volume');
      const muteBtn = document.getElementById('ecim-mute');
      const fullscreenBtn = document.getElementById('ecim-fullscreen');
      const loadingOverlay = document.getElementById('ecim-loading');

      let isDragging = false;
      let wasPlaying = false;

      // Formatear tiempo
      function formatTime(seconds) {
        const mins = Math.floor(seconds / 60);
        const secs = Math.floor(seconds % 60);
        return `${mins}:${secs.toString().padStart(2, '0')}`;
      }

      // Mostrar loading
      function showLoading() {
        if (container) container.classList.add('loading');
      }

      // Ocultar loading
      function hideLoading() {
        if (container) container.classList.remove('loading');
      }

      // Reproducir/pausar
      function togglePlay() {
        if (video.paused) {
          video.play();
        } else {
          video.pause();
        }
      }

      // Actualizar UI de play/pause
      function updatePlayPauseUI() {
        if (video.paused) {
          if (playIcon) playIcon.style.display = 'block';
          if (pauseIcon) pauseIcon.style.display = 'none';
          if (container) container.classList.remove('playing');
          if (playOverlay) playOverlay.style.display = 'flex';
        } else {
          if (playIcon) playIcon.style.display = 'none';
          if (pauseIcon) pauseIcon.style.display = 'block';
          if (container) container.classList.add('playing');
          if (playOverlay) playOverlay.style.display = 'none';
        }
      }

      // Actualizar progreso
      function updateProgress() {
        if (video.duration && progressBar) {
          const progress = (video.currentTime / video.duration) * 100;
          progressBar.style.width = progress + '%';
          if (currentTimeSpan) currentTimeSpan.textContent = formatTime(video.currentTime);
        }
      }

      // Buscar en el video
      function seekTo(percentage) {
        if (video.duration) {
          video.currentTime = (percentage / 100) * video.duration;
        }
      }

      // Event listeners del video
      video.addEventListener('loadstart', showLoading);
      video.addEventListener('canplay', hideLoading);
      video.addEventListener('waiting', showLoading);
      video.addEventListener('playing', hideLoading);

      video.addEventListener('loadedmetadata', function() {
        if (durationSpan) durationSpan.textContent = formatTime(video.duration);
        hideLoading();
      });

      video.addEventListener('timeupdate', updateProgress);
      video.addEventListener('play', updatePlayPauseUI);
      video.addEventListener('pause', updatePlayPauseUI);

      video.addEventListener('ended', function() {
        if (container) container.classList.remove('playing');
        if (playOverlay) playOverlay.style.display = 'flex';
        if (progressBar) progressBar.style.width = '0%';
        video.currentTime = 0;
      });

      // Botones de play
      if (mainPlayBtn) mainPlayBtn.addEventListener('click', togglePlay);
      if (playPauseBtn) playPauseBtn.addEventListener('click', togglePlay);

      // Click en el video
      video.addEventListener('click', function(e) {
        e.preventDefault();
        togglePlay();
      });

      // Barra de progreso
      if (progressContainer) {
        progressContainer.addEventListener('mousedown', function(e) {
          isDragging = true;
          wasPlaying = !video.paused;
          if (wasPlaying) video.pause();
          
          const rect = progressContainer.getBoundingClientRect();
          const percentage = ((e.clientX - rect.left) / rect.width) * 100;
          seekTo(Math.max(0, Math.min(100, percentage)));
        });
      }

      document.addEventListener('mousemove', function(e) {
        if (!isDragging || !progressContainer) return;
        
        const rect = progressContainer.getBoundingClientRect();
        const percentage = ((e.clientX - rect.left) / rect.width) * 100;
        seekTo(Math.max(0, Math.min(100, percentage)));
      });

      document.addEventListener('mouseup', function() {
        if (isDragging) {
          isDragging = false;
          if (wasPlaying) video.play();
        }
      });

      // Control de volumen
      if (volumeSlider) {
        volumeSlider.addEventListener('input', function() {
          video.volume = this.value / 100;
          if (muteBtn) {
            const svg = muteBtn.querySelector('svg');
            if (svg) {
              if (video.volume === 0) {
                svg.innerHTML = '<path fill="currentColor" d="M16.5 12c0-1.77-1.02-3.29-2.5-4.03v2.21l2.45 2.45c.03-.2.05-.41.05-.63zm2.5 0c0 .94-.2 1.82-.54 2.64l1.51 1.51C20.63 14.91 21 13.5 21 12c0-4.28-2.99-7.86-7-8.77v2.06c2.89.86 5 3.54 5 6.71zM4.27 3L3 4.27 7.73 9H3v6h4l5 5v-6.73l4.25 4.25c-.67.52-1.42.93-2.25 1.18v2.06c1.38-.31 2.63-.95 3.69-1.81L19.73 21 21 19.73l-9-9L4.27 3zM12 4L9.91 6.09 12 8.18V4z"/>';
              } else {
                svg.innerHTML = '<path fill="currentColor" d="M3 9v6h4l5 5V4L7 9H3zm13.5 3c0-1.77-1.02-3.29-2.5-4.03v8.05c1.48-.73 2.5-2.25 2.5-4.02zM14 3.23v2.06c2.89.86 5 3.54 5 6.71s-2.11 5.85-5 6.71v2.06c4.01-.91 7-4.49 7-8.77s-2.99-7.86-7-8.77z"/>';
              }
            }
          }
        });
      }

      // Botón mute
      if (muteBtn) {
        muteBtn.addEventListener('click', function() {
          const svg = this.querySelector('svg');
          if (!svg) return;
          
          if (video.muted) {
            video.muted = false;
            if (volumeSlider) volumeSlider.value = video.volume * 100;
            svg.innerHTML = '<path fill="currentColor" d="M3 9v6h4l5 5V4L7 9H3zm13.5 3c0-1.77-1.02-3.29-2.5-4.03v8.05c1.48-.73 2.5-2.25 2.5-4.02zM14 3.23v2.06c2.89.86 5 3.54 5 6.71s-2.11 5.85-5 6.71v2.06c4.01-.91 7-4.49 7-8.77s-2.99-7.86-7-8.77z"/>';
          } else {
            video.muted = true;
            if (volumeSlider) volumeSlider.value = 0;
            svg.innerHTML = '<path fill="currentColor" d="M16.5 12c0-1.77-1.02-3.29-2.5-4.03v2.21l2.45 2.45c.03-.2.05-.41.05-.63zm2.5 0c0 .94-.2 1.82-.54 2.64l1.51 1.51C20.63 14.91 21 13.5 21 12c0-4.28-2.99-7.86-7-8.77v2.06c2.89.86 5 3.54 5 6.71zM4.27 3L3 4.27 7.73 9H3v6h4l5 5v-6.73l4.25 4.25c-.67.52-1.42.93-2.25 1.18v2.06c1.38-.31 2.63-.95 3.69-1.81L19.73 21 21 19.73l-9-9L4.27 3zM12 4L9.91 6.09 12 8.18V4z"/>';
          }
        });
      }

      // Pantalla completa
      if (fullscreenBtn) {
        fullscreenBtn.addEventListener('click', function() {
          if (!document.fullscreenElement && container) {
            container.requestFullscreen().catch(err => {
              console.log('Error al entrar en pantalla completa:', err);
            });
          } else {
            document.exitFullscreen();
          }
        });
      }

      // Teclas de acceso rápido
      document.addEventListener('keydown', function(e) {
        if (video && container && container.matches(':hover')) {
          switch(e.code) {
            case 'Space':
              e.preventDefault();
              togglePlay();
              break;
            case 'ArrowLeft':
              e.preventDefault();
              video.currentTime = Math.max(0, video.currentTime - 10);
              break;
            case 'ArrowRight':
              e.preventDefault();
              video.currentTime = Math.min(video.duration, video.currentTime + 10);
              break;
            case 'ArrowUp':
              e.preventDefault();
              video.volume = Math.min(1, video.volume + 0.1);
              if (volumeSlider) volumeSlider.value = video.volume * 100;
              break;
            case 'ArrowDown':
              e.preventDefault();
              video.volume = Math.max(0, video.volume - 0.1);
              if (volumeSlider) volumeSlider.value = video.volume * 100;
              break;
            case 'KeyM':
              e.preventDefault();
              if (muteBtn) muteBtn.click();
              break;
            case 'KeyF':
              e.preventDefault();
              if (fullscreenBtn) fullscreenBtn.click();
              break;
          }
        }
      });

      // Inicializar estado
      updatePlayPauseUI();
      if (volumeSlider) volumeSlider.value = video.volume * 100;
    }

    // Inicializar reproductor cuando el DOM esté listo
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', initCustomVideoPlayer);
    } else {
      initCustomVideoPlayer();
    }
  });

})(jQuery);

/* ==== VIDA 100% – JS (tilt, reveal, ripple, contador) ==== */
jQuery(function($){

  // Marcamos los grids como "reveal-ready" para que el CSS oculte sólo si el JS corre
  $('.mod-grid').addClass('reveal-ready');

  // Reveal on scroll con fallback
  const cards = $('.mod-card').toArray();
  if ('IntersectionObserver' in window){
    const io = new IntersectionObserver((entries)=>{
      entries.forEach(e=>{
        if(e.isIntersecting){
          e.target.classList.add('is-in');
          io.unobserve(e.target);
        }
      });
    }, {threshold:.12});
    cards.forEach(el=>io.observe(el));
  } else {
    $('.mod-card').addClass('is-in');
  }

  // Tilt/parallax suave (desktop)
  const isTouch = 'ontouchstart' in window || navigator.maxTouchPoints>0;
  if(!isTouch){
    $(document).on('mousemove','.mod-card',function(e){
      const $el = $(this);
      $el.attr('data-tilt','1');
      const rect = this.getBoundingClientRect();
      const cx = rect.left + rect.width/2;
      const cy = rect.top + rect.height/2;
      const dx = (e.clientX - cx)/rect.width;
      const dy = (e.clientY - cy)/rect.height;
      const rx = (dy * -6).toFixed(2);
      const ry = (dx *  6).toFixed(2);
      $el.css('transform',`translateY(-4px) rotateX(${rx}deg) rotateY(${ry}deg)`);
    }).on('mouseleave','.mod-card',function(){
      $(this).css('transform','').removeAttr('data-tilt');
    });
  }

  // Ripple en botones
  $(document).on('click','.sk-btn',function(e){
    const $btn = $(this);
    const off  = $btn.offset() || {left:0,top:0};
    const x    = e.pageX - off.left, y = e.pageY - off.top;
    const $r   = $('<span class="ripple"></span>').css({left:x, top:y});
    $btn.append($r);
    setTimeout(()=> $r.remove(), 650);
  });

  // Contador de progreso (0 -> %)
  $('.mod-card').each(function(){
    const $bar = $(this).find('.progress > span');
    if(!$bar.length) return;
    const m = ($bar.attr('style')||'').match(/width:\s*([\d.]+)%/i);
    if(!m) return;
    const target = Math.round(parseFloat(m[1]));
    const $val = $('<div class="progress-val">0%</div>');
    $(this).find('.mod-body').append($val);
    let now = 0;
    const step = () => {
      now += Math.max(1, Math.ceil(target/24));
      if(now >= target){ now = target; }
      $val.text(now + '%');
      if(now < target) requestAnimationFrame(step);
    };
    requestAnimationFrame(step);
  });

});
