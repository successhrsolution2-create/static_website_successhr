<?php include 'comman/header.php';
$messages = ['application'=>'Your job application has been received.', 'contact'=>'Your message has been received.', 'feedback'=>'Your feedback has been received.'];
?>
<main class="container py-5 text-center"><h1>Thank you</h1><p><?= $messages[$_GET['form'] ?? ''] ?? 'Thank you for visiting Success HR.' ?></p><a href="/" class="btn btn-primary">Back to home</a></main>
<?php include 'comman/footer.php'; ?>
