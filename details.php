<?php
header('Location: index.php?action=view&id='.(int)($_GET['id'] ?? 0));
exit;
