Menghapus session aktif dan mengarahkan kembali ke `login.php`[cite: 23].

```php
<?php
session_start();
session_unset();
session_destroy();
header("location:login.php");
exit;
?>