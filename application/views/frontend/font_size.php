<div class="ep-font-size" role="group" aria-label="Text size">
    <button type="button" data-font-step="-10" aria-label="Smaller text">A &minus;</button>
    <button type="button" data-font-step="0" class="ep-font-reset" title="Reset text size">100%</button>
    <button type="button" data-font-step="10" aria-label="Larger text">A +</button>
</div>
<script>
    // Use the saved size before the page is drawn, so the text does not jump
    try {
        var epFont = parseInt(localStorage.getItem('eprapFontSize'), 10);
        if (epFont >= 80 && epFont <= 140) {
            document.documentElement.style.setProperty('--ep-font-scale', epFont / 100);
        }
    } catch (e) {}
</script>
