<?php
get_header();

if (have_posts()) : while (have_posts()) : the_post();
    $educator_id = get_the_ID();
    $courses = ecim_sk_courses_by_educator($educator_id);
?>

<div class="container" style="padding: 2rem 0;">
    <div class="educator-profile" style="max-width: 800px; margin: 0 auto;">
        
        <!-- Header del Educador -->
        <div class="educator-header" style="text-align: center; margin-bottom: 3rem; padding: 2rem; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 12px;">
            <?php if (has_post_thumbnail()): ?>
                <div style="margin-bottom: 1rem;">
                    <?php the_post_thumbnail('medium', ['style' => 'width: 120px; height: 120px; border-radius: 50%; object-fit: cover; border: 4px solid rgba(255,255,255,0.3);']); ?>
                </div>
            <?php endif; ?>
            
            <h1 style="margin: 0 0 1rem 0; font-size: 2.5rem;"><?php the_title(); ?></h1>
            
            <?php if (get_the_excerpt()): ?>
                <p style="font-size: 1.2rem; opacity: 0.9; margin: 0;"><?php the_excerpt(); ?></p>
            <?php endif; ?>
        </div>

        <!-- Descripción del Educador -->
        <?php if (get_the_content()): ?>
            <div class="educator-bio" style="margin-bottom: 3rem; padding: 2rem; background: #f8f9fa; border-radius: 8px;">
                <h3 style="color: #333; margin-bottom: 1rem;">📋 Sobre el Educador</h3>
                <div style="color: #666; line-height: 1.6;">
                    <?php the_content(); ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Cursos Asignados -->
        <div class="educator-courses">
            <h3 style="color: #333; margin-bottom: 2rem; display: flex; align-items: center;">
                <span style="margin-right: 0.5rem;">🎓</span>
                Cursos a cargo (<?php echo count($courses); ?>)
            </h3>
            
            <?php if ($courses): ?>
                <div class="courses-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem;">
                    <?php foreach ($courses as $course): 
                        $modules = ecim_sk_modules_by_course($course->ID);
                        $total_lessons = 0;
                        foreach ($modules as $module) {
                            $lessons = ecim_sk_lessons_by_module($module->ID);
                            $total_lessons += count($lessons);
                        }
                    ?>
                        <div class="course-card" style="background: white; border-radius: 8px; padding: 1.5rem; box-shadow: 0 2px 10px rgba(0,0,0,0.1); border-left: 4px solid #667eea;">
                            
                            <?php if (has_post_thumbnail($course->ID)): ?>
                                <div style="margin-bottom: 1rem;">
                                    <?php echo get_the_post_thumbnail($course->ID, 'medium', ['style' => 'width: 100%; height: 150px; object-fit: cover; border-radius: 6px;']); ?>
                                </div>
                            <?php endif; ?>
                            
                            <h4 style="margin: 0 0 1rem 0; color: #333;">
                                <a href="<?php echo get_permalink($course->ID); ?>" style="text-decoration: none; color: inherit;">
                                    <?php echo esc_html($course->post_title); ?>
                                </a>
                            </h4>
                            
                            <?php if ($course->post_excerpt): ?>
                                <p style="color: #666; font-size: 0.9rem; margin-bottom: 1rem;"><?php echo esc_html($course->post_excerpt); ?></p>
                            <?php endif; ?>
                            
                            <div class="course-stats" style="display: flex; justify-content: space-between; align-items: center; font-size: 0.85rem; color: #888;">
                                <span>📚 <?php echo count($modules); ?> módulos</span>
                                <span>🎬 <?php echo $total_lessons; ?> lecciones</span>
                            </div>
                            
                            <div style="margin-top: 1rem;">
                                <a href="<?php echo get_permalink($course->ID); ?>" class="btn" style="display: inline-block; background: #667eea; color: white; padding: 0.5rem 1rem; border-radius: 4px; text-decoration: none; font-size: 0.9rem;">
                                    Ver Curso →
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div style="text-align: center; padding: 3rem; background: #f8f9fa; border-radius: 8px; color: #666;">
                    <div style="font-size: 3rem; margin-bottom: 1rem;">📚</div>
                    <h4 style="margin-bottom: 1rem;">No hay cursos asignados</h4>
                    <p>Este educador aún no tiene cursos asignados. Los administradores pueden asignar cursos desde el panel de WordPress.</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Botón de regreso -->
        <div style="text-align: center; margin-top: 3rem;">
            <a href="<?php echo home_url(); ?>" style="display: inline-block; background: #6c757d; color: white; padding: 0.75rem 1.5rem; border-radius: 6px; text-decoration: none;">
                ← Volver al inicio
            </a>
        </div>

    </div>
</div>

<?php
endwhile; endif;
get_footer();
?>
