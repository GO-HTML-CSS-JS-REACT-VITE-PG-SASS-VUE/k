<?php
// Навигация для админ панели
?>
<nav class="bg-gray-900 text-white shadow-lg">
    <div class="container mx-auto px-4">
        <div class="flex justify-between items-center h-16">
            <div class="flex items-center space-x-8">
                <a href="../../index.php" class="flex items-center space-x-2">
                    <i class="fas fa-graduation-cap text-blue-400 text-xl"></i>
                    <span class="text-lg font-bold">IT Academy Admin</span>
                </a>
                <div class="hidden md:flex space-x-4">
                    <a href="index.php" 
                       class="px-3 py-2 <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'bg-gray-800' : 'hover:bg-gray-800'; ?> rounded">
                        <i class="fas fa-tachometer-alt mr-2"></i>Дашборд
                    </a>
                    <a href="users.php" 
                       class="px-3 py-2 <?php echo basename($_SERVER['PHP_SELF']) == 'users.php' ? 'bg-gray-800' : 'hover:bg-gray-800'; ?> rounded">
                        <i class="fas fa-users mr-2"></i>Пользователи
                    </a>
                    <a href="courses.php" 
                       class="px-3 py-2 <?php echo basename($_SERVER['PHP_SELF']) == 'courses.php' ? 'bg-gray-800' : 'hover:bg-gray-800'; ?> rounded">
                        <i class="fas fa-book mr-2"></i>Курсы
                    </a>
                    <a href="analytics.php" 
                       class="px-3 py-2 <?php echo basename($_SERVER['PHP_SELF']) == 'analytics.php' ? 'bg-gray-800' : 'hover:bg-gray-800'; ?> rounded">
                        <i class="fas fa-chart-bar mr-2"></i>Аналитика
                    </a>
                    <a href="settings.php" 
                       class="px-3 py-2 <?php echo basename($_SERVER['PHP_SELF']) == 'settings.php' ? 'bg-gray-800' : 'hover:bg-gray-800'; ?> rounded">
                        <i class="fas fa-cog mr-2"></i>Настройки
                    </a>
                </div>
            </div>
            <div class="flex items-center space-x-4">
                <div class="hidden md:block text-right">
                    <div class="text-sm font-medium"><?php echo $_SESSION['user_name']; ?></div>
                    <div class="text-xs text-gray-400">Администратор</div>
                </div>
                <div class="relative">
                    <button class="p-2 hover:bg-gray-800 rounded-full">
                        <i class="fas fa-bell"></i>
                        <span class="absolute top-0 right-0 w-2 h-2 bg-red-500 rounded-full"></span>
                    </button>
                </div>
                <a href="../../api/auth/logout.php" class="p-2 hover:bg-gray-800 rounded">
                    <i class="fas fa-sign-out-alt"></i>
                </a>
            </div>
        </div>
    </div>
</nav>
