        </main>
    </div>
</div>

<!-- Loader -->
<div id="loader" class="d-none">
    <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;">
        <span class="visually-hidden">Loading...</span>
    </div>
</div>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<!-- Bootstrap 5 Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.12/dist/sweetalert2.all.min.js"></script>
<!-- Global JS variables -->
<script>
    const BASE_URL = '<?php echo BASE_URL; ?>';
    const CSRF_TOKEN = '<?php echo generate_csrf_token(); ?>';
</script>
<script src="<?php echo BASE_URL; ?>/assets/js/app.js"></script>
<!-- Additional Page Scripts -->
<?php if (isset($extra_js)) echo $extra_js; ?>
</body>
</html>
