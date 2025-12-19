<?php
// Файл заголовка для всех страниц
?>
<header class="bg-white shadow-md">
    <div class="container mx-auto px-4">
        <div class="flex justify-between items-center h-16">
            <!-- Логотип и основная навигация -->
            <div class="flex items-center space-x-8">
                <a href="/pages/index.php" class="flex items-center space-x-2">
                    <i class="fas fa-graduation-cap text-blue-600 text-2xl"></i>
                    <span class="text-xl font-bold text-gray-900">IT Academy</span>
                </a>
                <!-- Десктопная навигация -->
                <nav class="hidden md:flex space-x-6">
                    <a href="/pages/index.php" class="text-gray-700 hover:text-blue-600 font-medium">Главная</a>
                    <a href="/pages/courses.php" class="text-gray-700 hover:text-blue-600 font-medium">Курсы</a>
                    <a href="#" class="text-gray-700 hover:text-blue-600 font-medium">О нас</a>
                    <a href="#" class="text-gray-700 hover:text-blue-600 font-medium">Контакты</a>
                </nav>
            </div>

            <!-- Бургер-меню для мобильных -->
            <div class="md:hidden">
                <button id="burger-menu" class="text-gray-700 hover:text-blue-600 focus:outline-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path id="burger-icon" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                              d="M4 6h16M4 12h16M4 18h16"></path>
                        <path id="close-icon" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                              d="M6 18L18 6M6 6l12 12" class="hidden"></path>
                    </svg>
                </button>
            </div>

            <!-- Десктопные кнопки входа/регистрации -->
            <div class="hidden md:flex items-center space-x-4">
                <?php if (isset($_SESSION['logged_in']) && $_SESSION['logged_in']): ?>
                    <?php if ($_SESSION['user_role'] === 'admin'): ?>
                        <a href="/online-courses-platform/pages/admin/index.php" class="text-gray-700 hover:text-blue-600">
                            <i class="fas fa-cog mr-1"></i> Админ
                        </a>
                    <?php else: ?>
                        <a href="/pages/dashboard.php" class="text-gray-700 hover:text-blue-600">
                            <i class="fas fa-user mr-1"></i> Кабинет
                        </a>
                    <?php endif; ?>
                    <a href="/api/auth/logout.php" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                        Выйти
                    </a>
                <?php else: ?>
                    <a href="/pages/login.html" class="text-gray-700 hover:text-blue-600">Войти</a>
                    <a href="/pages/register.html" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                        Регистрация
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <!-- Мобильное меню (скрыто по умолчанию) -->
        <div id="mobile-menu" class="md:hidden hidden">
            <div class="px-2 pt-2 pb-3 space-y-1 bg-white border-t shadow-lg">
                <!-- Основные ссылки -->
                <a href="/pages/index.php" class="block px-3 py-2 text-gray-700 hover:text-blue-600 hover:bg-gray-50 rounded-md font-medium">
                    Главная
                </a>
                <a href="/pages/courses.php" class="block px-3 py-2 text-gray-700 hover:text-blue-600 hover:bg-gray-50 rounded-md font-medium">
                    Курсы
                </a>
                <a href="#" class="block px-3 py-2 text-gray-700 hover:text-blue-600 hover:bg-gray-50 rounded-md font-medium">
                    О нас
                </a>
                <a href="#" class="block px-3 py-2 text-gray-700 hover:text-blue-600 hover:bg-gray-50 rounded-md font-medium">
                    Контакты
                </a>

                <!-- Разделитель -->
                <div class="border-t my-2"></div>

                <!-- Пользовательские ссылки -->
                <?php if (isset($_SESSION['logged_in']) && $_SESSION['logged_in']): ?>
                    <?php if ($_SESSION['user_role'] === 'admin'): ?>
                        <a href="/online-courses-platform/pages/admin/index.php" class="block px-3 py-2 text-gray-700 hover:text-blue-600 hover:bg-gray-50 rounded-md">
                            <i class="fas fa-cog mr-2"></i> Админ-панель
                        </a>
                    <?php else: ?>
                        <a href="/pages/dashboard.php" class="block px-3 py-2 text-gray-700 hover:text-blue-600 hover:bg-gray-50 rounded-md">
                            <i class="fas fa-user mr-2"></i> Личный кабинет
                        </a>
                    <?php endif; ?>
                    
                    <!-- Информация о пользователе -->
                    <div class="px-3 py-2 bg-gray-50 rounded-md">
                        <p class="text-sm text-gray-600">Вы вошли как:</p>
                        <p class="font-medium text-gray-900"><?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Пользователь'); ?></p>
                    </div>
                    
                    <a href="/api/auth/logout.php" class="block px-3 py-2 text-white bg-blue-600 hover:bg-blue-700 rounded-md text-center font-medium mt-2">
                        <i class="fas fa-sign-out-alt mr-2"></i> Выйти
                    </a>
                <?php else: ?>
                    <a href="/pages/login.html" class="block px-3 py-2 text-gray-700 hover:text-blue-600 hover:bg-gray-50 rounded-md">
                        <i class="fas fa-sign-in-alt mr-2"></i> Войти
                    </a>
                    <a href="/pages/register.html" class="block px-3 py-2 text-white bg-blue-600 hover:bg-blue-700 rounded-md text-center font-medium">
                        <i class="fas fa-user-plus mr-2"></i> Регистрация
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</header>

<!-- JavaScript для бургер-меню -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const burgerButton = document.getElementById('burger-menu');
    const mobileMenu = document.getElementById('mobile-menu');
    const burgerIcon = document.getElementById('burger-icon');
    const closeIcon = document.getElementById('close-icon');
    
    if (burgerButton && mobileMenu) {
        burgerButton.addEventListener('click', function() {
            // Переключаем видимость меню
            const isHidden = mobileMenu.classList.contains('hidden');
            
            if (isHidden) {
                // Показываем меню
                mobileMenu.classList.remove('hidden');
                mobileMenu.classList.add('block');
                burgerIcon.classList.add('hidden');
                closeIcon.classList.remove('hidden');
                
                // Анимация появления
                mobileMenu.style.opacity = '0';
                mobileMenu.style.transform = 'translateY(-10px)';
                
                setTimeout(() => {
                    mobileMenu.style.opacity = '1';
                    mobileMenu.style.transform = 'translateY(0)';
                    mobileMenu.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
                }, 10);
            } else {
                // Скрываем меню
                mobileMenu.style.opacity = '0';
                mobileMenu.style.transform = 'translateY(-10px)';
                
                setTimeout(() => {
                    mobileMenu.classList.add('hidden');
                    mobileMenu.classList.remove('block');
                    burgerIcon.classList.remove('hidden');
                    closeIcon.classList.add('hidden');
                    mobileMenu.style.opacity = '';
                    mobileMenu.style.transform = '';
                }, 300);
            }
        });
        
        // Закрытие меню при клике вне его
        document.addEventListener('click', function(event) {
            if (!burgerButton.contains(event.target) && !mobileMenu.contains(event.target)) {
                if (!mobileMenu.classList.contains('hidden')) {
                    mobileMenu.style.opacity = '0';
                    mobileMenu.style.transform = 'translateY(-10px)';
                    
                    setTimeout(() => {
                        mobileMenu.classList.add('hidden');
                        mobileMenu.classList.remove('block');
                        burgerIcon.classList.remove('hidden');
                        closeIcon.classList.add('hidden');
                        mobileMenu.style.opacity = '';
                        mobileMenu.style.transform = '';
                    }, 300);
                }
            }
        });
        
        // Закрытие меню при нажатии Escape
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape' && !mobileMenu.classList.contains('hidden')) {
                mobileMenu.style.opacity = '0';
                mobileMenu.style.transform = 'translateY(-10px)';
                
                setTimeout(() => {
                    mobileMenu.classList.add('hidden');
                    mobileMenu.classList.remove('block');
                    burgerIcon.classList.remove('hidden');
                    closeIcon.classList.add('hidden');
                    mobileMenu.style.opacity = '';
                    mobileMenu.style.transform = '';
                }, 300);
            }
        });
    }
});
</script>

<!-- Стили для анимации -->
<style>
#mobile-menu {
    transition: opacity 0.3s ease, transform 0.3s ease;
}

/* Адаптивность */
@media (max-width: 768px) {
    .container {
        padding-left: 1rem;
        padding-right: 1rem;
    }
    
    #mobile-menu {
        position: absolute;
        left: 0;
        right: 0;
        z-index: 50;
        background: white;
    }
}

/* Плавная анимация иконок */
#burger-menu svg {
    transition: transform 0.3s ease;
}

#burger-menu:hover svg {
    transform: scale(1.1);
}

/* Анимация для пунктов меню */
#mobile-menu a {
    transition: all 0.2s ease;
    transform: translateX(0);
}

#mobile-menu a:hover {
    transform: translateX(5px);
}
</style>