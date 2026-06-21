<?php
session_start();
include 'db_connect.php';

// ===================== SIGN UP =====================
if (isset($_POST['signUp'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password']; 

   
    $checkEmail = "SELECT * FROM user WHERE email='$email'";
    $res = mysqli_query($conn, $checkEmail);

    if (mysqli_num_rows($res) > 0) {
        echo "<p style='color:red;'>Email Address Already Exists!</p>";
    } else {
     
        $password_hashed = password_hash($password, PASSWORD_DEFAULT);

        
        $insertQuery = "INSERT INTO user(email, password_hash) VALUES ('$email', '$password_hashed')";
        if (mysqli_query($conn, $insertQuery)) {
            header("Location: level.html");
            exit();
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}

// ===================== SIGN IN =====================
if (isset($_POST['signIn'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // جلب المستخدم حسب البريد الإلكتروني فقط
    $sql = "SELECT * FROM user WHERE email='$email'";
    $res = mysqli_query($conn, $sql);

    if (mysqli_num_rows($res) > 0) {
        $row = mysqli_fetch_assoc($res);

        // تحقق من كلمة المرور باستخدام password_verify
        if (password_verify($password, $row['password_hash'])) {
            $_SESSION['email'] = $row['email'];
            $_SESSION['user_id'] = $row['id'];
            header("Location: level.html");
            exit();
        } else {
            echo "<p style='color:red;'>Incorrect Email or Password</p>";
        }
    } else {
        echo "<p style='color:red;'>Incorrect Email or Password</p>";
    }
}
?>


<!DOCTYPE html>
<html class="dark" lang="en">
<head>
<meta charset="utf-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Login - Type Master</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,typography"></script>
<link href="https://fonts.googleapis.com" rel="preconnect"/>
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
<script>
tailwind.config = {
  darkMode: "class",
  theme: {
    extend: {
      colors: {
        primary: "#2563eb",
        "background-light": "#e0f2fe",
        "background-dark": "#0c4a6e",
      },
      fontFamily: {
        display: ["Poppins", "sans-serif"],
      },
      borderRadius: {
        DEFAULT: "1rem",
      },
    },
  },
};
</script>
<style>
body {
  -webkit-font-smoothing: antialiased;
  -moz-osx-font-smoothing: grayscale;
}
</style>
</head>
<body class="bg-background-light dark:bg-background-dark font-display text-slate-800 dark:text-slate-200 min-h-screen">
<div class="relative min-h-screen overflow-hidden">
  <div class="absolute inset-0 z-0 opacity-10 dark:opacity-5">
    <img alt="Abstract background" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDhuFGGsogW2NQjUqJdswLafqR0c-rRwzJ8EJaYVavh4kwrC5DYflYpJfvD33wQroWkcIMIMWxtIr1AxoV6yk-m1ljJtwzJFU4PwDavSQ2Uwrm1XmDQ2EyK9bWDoMFc166kguShJ2y-D_w2xGodfu_Wwzg27_j7KGSvY3poT3eSUoj_ZSCLIA0vny-slu26eA1dXv-HSsiN4spfZ5jpPE1SfE7sUdqbRj2gW3g0E97FPpWBEpV4bVL5WNbYRLCiXiP6I7PDArOT1r5s"/>
  </div>
  <div class="relative z-10">
    <header class="container mx-auto px-6 py-4">
      <nav class="flex justify-between items-center">
        <a class="text-xl font-bold text-slate-900 dark:text-white" href="home.html">Type Master</a>
        <div class="hidden md:flex items-center space-x-6 text-sm">
          <a class="text-slate-700 dark:text-slate-300 hover:text-primary transition-colors duration-300" href="home.html">Home</a>
          <a class="text-slate-700 dark:text-slate-300 hover:text-primary transition-colors duration-300" href="level.html">Level</a>
          <a class="text-slate-700 dark:text-slate-300 hover:text-primary transition-colors duration-300" href="state.php">State</a>
          <a class="text-slate-700 dark:text-slate-300 hover:text-primary transition-colors duration-300" href="about.html">About</a>
        </div>
      </nav>
    </header>

    <main class="container mx-auto px-6 pt-8 pb-16">
      <div class="max-w-md mx-auto">
        <div class="bg-white/80 dark:bg-slate-800/80 backdrop-blur-sm p-8 rounded-2xl shadow-xl">
          <h2 class="text-3xl font-bold text-center text-slate-900 dark:text-white mb-6">Login to Type Master</h2>



          <!-- الفورم -->
          <form action="" method="POST" class="space-y-4">
            <div>
              <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Email</label>
              <input type="email" name="email" class="w-full px-4 py-3 border border-slate-300 dark:border-slate-600 rounded-lg bg-white/50 dark:bg-slate-700/50 focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-300" placeholder="Enter your email" required>
            </div>
            <div>
              <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Password</label>
              <input type="password" name="password" class="w-full px-4 py-3 border border-slate-300 dark:border-slate-600 rounded-lg bg-white/50 dark:bg-slate-700/50 focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-300" placeholder="Enter your password" required>
            </div>
            <button type="submit" name="signIn" class="w-full bg-primary hover:bg-blue-700 text-white font-semibold py-3 px-4 rounded-lg transition-colors duration-300 shadow-lg">Sign In</button>
            <button type="submit" name="signUp" class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-3 px-4 rounded-lg transition-colors duration-300 shadow-lg mt-2">Sign Up</button>
          </form>

          <div class="mt-6 text-center">
            <p class="text-sm text-slate-600 dark:text-slate-400">
              Don't have an account? 
              <a href="#" class="text-primary font-semibold hover:underline">Create one</a>
            </p>
          </div>

        </div>
      </div>
    </main>
  </div>
</div>
</body>
</html>
