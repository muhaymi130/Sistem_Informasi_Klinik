<?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>
    
<form action="<?= base_url('auth/sendResetLink') ?>" method="post">
    <input type="email" name="email" placeholder="Email" required>
    <button type="submit">Kirim Link Reset</button>
</form>
