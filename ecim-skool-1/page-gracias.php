<?php
get_header();
?>

<div class="container" style="min-height: 70vh; display: flex; align-items: center; justify-content: center;">
    <div style="text-align: center; max-width: 600px; padding: 2rem; background: #f8f9fa; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.1);">
        <div style="font-size: 4rem; color: #28a745; margin-bottom: 1rem;">✅</div>
        <h1 style="color: #333; margin-bottom: 1rem;">¡Gracias por tu comprobante!</h1>
        <p style="font-size: 1.2rem; color: #666; margin-bottom: 2rem;">
            Hemos recibido tu comprobante de pago correctamente. En cuanto se apruebe tu pago, nos estaremos contactando contigo para darte acceso al contenido.
        </p>
        
        <div style="background: #e3f2fd; padding: 1.5rem; border-radius: 8px; margin-bottom: 2rem;">
            <h3 style="color: #1976d2; margin-bottom: 1rem;">📞 ¿Tienes consultas?</h3>
            <p style="color: #333; font-size: 1.1rem; margin: 0;">
                Contáctanos al: <strong style="color: #1976d2;">937167682</strong>
            </p>
        </div>
        
        <p style="color: #888; font-size: 0.9rem;">
            Cerrando sesión automáticamente en <span id="countdown">3</span> segundos...
        </p>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let countdown = 3;
    const countdownElement = document.getElementById('countdown');
    
    const timer = setInterval(function() {
        countdown--;
        countdownElement.textContent = countdown;
        
        if (countdown <= 0) {
            clearInterval(timer);
            // Hacer logout inmediato y redirigir al home
            window.location.href = '<?php echo wp_logout_url(home_url()); ?>';
        }
    }, 1000);
});
</script>

<?php
get_footer();
?>
