        </div> <!-- /.page-content -->
    </div> <!-- /.browser-frame -->
</div> <!-- /.layout -->
<div class="toast-wrap" id="toast-wrap"></div>

<script src="/assets/js/script.js"></script>

<?php if(isset($_SESSION['success'])): ?>
    <script>showToast('success', '<?= addslashes($_SESSION['success']) ?>');</script>
<?php unset($_SESSION['success']); endif; ?>

<?php if(isset($_SESSION['error'])): ?>
    <script>showToast('error', '<?= addslashes($_SESSION['error']) ?>');</script>
<?php unset($_SESSION['error']); endif; ?>

</body>
</html>