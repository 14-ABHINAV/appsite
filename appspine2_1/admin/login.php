<?php
session_start();

// --- 1. REDIRECT IF ALREADY LOGGED IN ---
if(isset($_SESSION['admin']) && $_SESSION['admin'] === true){
    header("Location: dashboard.php");
    exit;
}

// --- 2. LOGIN LOGIC ---
if(isset($_POST['submit_login'])){ // Changed name to be unique
  if($_POST['username'] == "admin" && $_POST['password'] == "12345"){
    $_SESSION['admin'] = true;
    header("Location: dashboard.php");
    exit;
  } else {
    $error = "Access Denied: Invalid Credentials";
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Access | Appspine</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;800&display=swap" rel="stylesheet">
</head>
<body class="bg-slate-50">

    <?php include '../components/header.php'; ?>

    <main class="min-h-screen flex items-center justify-center p-6">
        <div class="max-w-[440px] w-full bg-white p-10 rounded-[2rem] shadow-xl">
            <h2 class="text-3xl font-black mb-6">Welcome back.</h2>
            
            <?php if(isset($error)): ?>
                <div class="mb-6 p-4 bg-red-50 text-red-700 text-xs font-bold rounded-xl border border-red-100">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="space-y-4">
                    <input type="text" name="username" placeholder="Username" required
                           class="w-full px-6 py-4 rounded-2xl border border-slate-200 outline-none focus:border-blue-600">
                    
                    <input type="password" name="password" placeholder="Password" required
                           class="w-full px-6 py-4 rounded-2xl border border-slate-200 outline-none focus:border-blue-600">
                    
                    <button type="submit" name="submit_login" 
                            class="w-full bg-slate-900 text-white py-5 rounded-2xl font-black uppercase tracking-widest text-[10px] hover:bg-blue-600 transition-all">
                        Unlock Systems
                    </button>
                </div>
            </form>
        </div>
    </main>

    <?php include '../components/footer.php'; ?>

</body>
</html>