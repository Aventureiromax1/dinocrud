    </main>

    <footer class="page-footer black" style="border-top: 1px solid #333; margin-top: 50px;">
        <div class="container center-align">
            <p class="grey-text text-lighten-1">
                🦖 DinoCRUD &copy; <?php echo e(date('Y')); ?> — Acervo de Paleontologia e Pré-História em Laravel
            </p>
        </div>
    </footer>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var selects = document.querySelectorAll('select');
            M.FormSelect.init(selects);
        });
    </script>
</body>
</html>
<?php /**PATH /Users/aventureiromax/dinocrud/resources/views/layout/_rodape.blade.php ENDPATH**/ ?>