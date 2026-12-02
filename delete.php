<?php
header('Location: index.php?action=delete&id='.(int)($_GET['id'] ?? 0));
exit;
