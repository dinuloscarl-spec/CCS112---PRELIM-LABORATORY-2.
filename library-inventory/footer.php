</main>

<footer class="site-footer">
    <div class="container">CCS112 Prelim Laboratory 2 &middot; Library Book Inventory</div>
</footer>

<script>
    (function () {
        var toggle = document.getElementById('navToggle');
        var nav = document.getElementById('siteNav');
        toggle.addEventListener('click', function () {
            var open = nav.classList.toggle('open');
            toggle.classList.toggle('open', open);
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
        window.addEventListener('resize', function () {
            if (window.innerWidth > 700) {
                nav.classList.remove('open');
                toggle.classList.remove('open');
                toggle.setAttribute('aria-expanded', 'false');
            }
        });
    })();
</script>
</body>
</html>
