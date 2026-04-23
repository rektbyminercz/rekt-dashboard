<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-900 text-slate-100 min-h-screen p-8 font-sans">

<?php
session_start();
if (isset($_SESSION['username'])) {
    // Horní profilová lišta s Logoutem
    echo '<div class="flex items-center justify-between bg-slate-800 p-3 rounded-2xl border border-slate-700 max-w-4xl mb-8 shadow-lg">
        <div class="flex items-center gap-4">
            <div class="bg-indigo-500 w-12 h-12 rounded-full flex items-center justify-center font-bold text-xl shadow-inner border-2 border-indigo-400">
                ' . strtoupper(substr($_SESSION['username'], 0, 1)) . '
            </div>
            <h2 class="text-lg font-medium">' . htmlspecialchars($_SESSION['username']) . '</h2>
        </div>
        <a href="logout.php" class="bg-red-500/10 hover:bg-red-500 text-red-500 hover:text-white px-4 py-2 rounded-xl border border-red-500/50 transition-all font-medium text-sm">
            Odhlásit se
        </a>
    </div>';
}
?>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 max-w-6xl">
    
    <div class="lg:col-span-1">
        <div class="bg-slate-800 p-8 rounded-3xl border border-slate-700 shadow-2xl">
            <form action="register.php" method="POST" class="flex flex-col gap-4">
                <h3 class="text-xl font-bold mb-2 text-indigo-400">Registrace</h3>
                <input type="text" name="username" placeholder="Username" class="bg-slate-900 border border-slate-700 p-3 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none transition-all">
                <input type="password" name="password" placeholder="Password" class="bg-slate-900 border border-slate-700 p-3 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none transition-all">
                <input type="password" name="confirm_password" placeholder="Confirm Password" class="bg-slate-900 border border-slate-700 p-3 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none transition-all">
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-500 text-white font-semibold py-3 rounded-xl transition-colors mt-2 shadow-md">Register</button>
            </form>
        </div>
    </div>

    <div class="lg:col-span-2">
        <div class="bg-slate-800 rounded-3xl border border-slate-700 shadow-2xl overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-700/50">
                        <th class="p-4 font-bold text-indigo-400 border-b border-slate-700">ID</th>
                        <th class="p-4 font-bold text-indigo-400 border-b border-slate-700">Uživatel</th>
                        <th class="p-4 font-bold text-indigo-400 border-b border-slate-700 text-right">Status</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $conn = mysqli_connect('localhost', 'root', '', 'rekt_dashboard');
                $sql = "SELECT * FROM uzivatele";
                $result = mysqli_query($conn, $sql);

                while ($uzivatele = mysqli_fetch_assoc($result)) {
                    echo '<tr class="hover:bg-slate-700/30 transition-colors border-b border-slate-700/50 last:border-0">
                        <td class="p-4 text-slate-400 text-sm">#' . $uzivatele['ID'] . '</td>
                        <td class="p-4 font-medium">' . htmlspecialchars($uzivatele['nickname']) . '</td>
                        <td class="p-4 text-right">
                            <span class="inline-block w-2 h-2 rounded-full bg-green-500 shadow-[0_0_8px_rgba(34,197,94,0.6)]"></span>
                        </td>
                    </tr>';
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="lg:col-span-1">
        <div class="bg-slate-800 p-8 rounded-3xl border border-slate-700 shadow-2xl">
            <form action="remover.php" method="POST" class="flex flex-col gap-4">
                <h3 class="text-xl font-bold mb-2 text-indigo-400">Vymazat účet</h3>
                <input type="number" name="id" placeholder="Napište sem vaše ID" class="bg-slate-900 border border-slate-700 p-3 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none transition-all">
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-500 text-white font-semibold py-3 rounded-xl transition-colors mt-2 shadow-md">Vymazat účet</button>
            </form>
        </div>
    </div>
</div>

</body>
</html>