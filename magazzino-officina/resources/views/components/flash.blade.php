<div class="flash-container" id="flash-container">
    @if(session('success'))
        <div class="flash success" onclick="this.remove()">
            <span>✓</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="flash error" onclick="this.remove()">
            <span>✕</span>
            <span>{{ session('error') }}</span>
        </div>
    @endif
    @if(session('warning'))
        <div class="flash warning" onclick="this.remove()">
            <span>⚠</span>
            <span>{{ session('warning') }}</span>
        </div>
    @endif
</div>

<script>
(function() {
    setTimeout(function() {
        document.querySelectorAll('.flash').forEach(function(el) {
            el.style.transition = 'opacity 0.4s';
            el.style.opacity = '0';
            setTimeout(function() { el.remove(); }, 400);
        });
    }, 4000);
})();
</script>
