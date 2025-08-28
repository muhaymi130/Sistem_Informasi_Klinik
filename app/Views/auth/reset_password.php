<form action="<?= base_url('auth/updatePassword') ?>" method="post">
    <input type="hidden" name="token" value="<?= $token ?>">
    <input type="password" name="password" placeholder="Password Baru" required>
    <button type="submit">Reset Password</button>
</form>