<?php if (isset($_SESSION['user_id'])): ?>
        </div><!-- /.content-area -->
    </main>
</div><!-- /.app-wrapper -->
<?php endif; ?>

<!-- Toast container -->
<div class="toast-container" id="toastContainer"></div>

<!-- Confirmation modal (reusable) -->
<div class="modal-overlay" id="confirmModal">
    <div class="modal confirm-modal">
        <div class="modal-header">
            <h3 id="confirmTitle">Confirm Action</h3>
            <button class="modal-close" onclick="closeConfirm()">&times;</button>
        </div>
        <div class="modal-body">
            <p id="confirmMessage">Are you sure?</p>
        </div>
        <div class="modal-footer">
            <button class="btn btn-secondary" onclick="closeConfirm()">Cancel</button>
            <button class="btn btn-danger" id="confirmBtn">Delete</button>
        </div>
    </div>
</div>

<script src="/studyflow/assets/js/app.js"></script>

<?php

$flash = get_flash();
if ($flash): ?>
<script>
    document.addEventListener('DOMContentLoaded', function(){
        showToast('<?php echo e($flash['msg']); ?>', '<?php echo e($flash['type']); ?>');
    });
</script>
<?php endif; ?>
</body>
</html>
