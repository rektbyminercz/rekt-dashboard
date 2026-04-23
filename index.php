<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Rekt Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-[#0f172a] text-slate-100 min-h-screen flex items-center justify-center p-6 font-sans selection:bg-indigo-500/30">

    <div class="w-full max-w-md">
        <?php
        session_start();
        if (isset($_SESSION['username'])) {
            echo '<div class="mb-8 p-4 bg-indigo-500/10 border border-indigo-500/30 rounded-2xl text-center">
                    <p class="text-indigo-400 text-sm">Jsi přihlášen jako <strong>' . htmlspecialchars($_SESSION['username']) . '</strong></p>
                    <a href="dashboard.php" class="text-white font-bold underline text-sm mt-1 inline-block">Přejít do dashboardu</a>
                  </div>';
        }
        ?>

        <div class="text-center mb-8">
            <div class="inline-flex bg-gradient-to-tr from-indigo-600 to-violet-500 w-16 h-16 rounded-2xl items-center justify-center font-black text-2xl shadow-2xl mb-4 rotate-3 hover:rotate-0 transition-transform duration-300">
                R
            </div>
            <h1 class="text-3xl font-black tracking-tight text-white">Vítej zpět</h1>
            <p class="text-slate-400 mt-2 font-medium">Přihlas se do systému</p>
        </div>

        <div class="bg-slate-800/40 backdrop-blur-xl p-8 rounded-[2.5rem] border border-slate-700/50 shadow-2xl relative overflow-hidden">
            <div class="absolute top-0 right-0 w-32 h-32 bg-indigo-500/5 rounded-full -mr-16 -mt-16 blur-3xl"></div>
            
            <form action="login.php" method="POST" class="flex flex-col gap-5 relative z-10">
                
                <div class="space-y-1">
                    <label class="text-xs font-bold text-slate-500 ml-1 uppercase tracking-wider">Uživatelské jméno</label>
                    <input type="text" name="username" placeholder="Username" required
                        class="w-full bg-slate-900/80 border border-slate-700 p-4 rounded-2xl focus:ring-2 focus:ring-indigo-500/50 focus:border-indigo-500 outline-none transition-all placeholder:text-slate-600 text-white">
                </div>

                <div class="space-y-1">
                    <div class="flex justify-between items-center px-1">
                        <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Heslo</label>
                    </div>
                    <input type="password" name="password" placeholder="••••••••" required
                        class="w-full bg-slate-900/80 border border-slate-700 p-4 rounded-2xl focus:ring-2 focus:ring-indigo-500/50 focus:border-indigo-500 outline-none transition-all placeholder:text-slate-600 text-white">
                </div>

                <button type="submit"
                    class="bg-indigo-600 hover:bg-indigo-500 text-white font-bold py-4 rounded-2xl transition-all mt-4 shadow-[0_10px_20px_-10px_rgba(79,70,229,0.4)] active:scale-[0.98] flex items-center justify-center gap-2 group">
                    <a>Vstoupit</a>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l4-4m0 0l-4-4m4 4H3" />
                    </svg>
                </button>
            </form>

        <p class="text-center text-slate-600 text-[10px] mt-8 tracking-[0.3em] uppercase font-black">
            &copy; 2026 REKT_DASHBOARD
        </p>
    </div>

</body>
</html>