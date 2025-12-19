<?php
session_start();
require_once '../../includes/admin_check.php';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Настройки - IT Academy Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../../assets/css/admin.css">
    <script src="https://cdn.jsdelivr.net/npm/vue@3.3.4/dist/vue.global.js"></script>
</head>
<body class="bg-gray-100">
    <?php include '../../includes/admin_nav.php'; ?>

    <div class="admin-content">
        <h1 class="text-3xl font-bold mb-8">Настройки системы</h1>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            <!-- Боковое меню настроек -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                    <nav class="space-y-1">
                        <a href="#general" class="flex items-center p-4 bg-blue-50 text-blue-700 border-l-4 border-blue-600">
                            <i class="fas fa-cog mr-3"></i>
                            <span>Основные настройки</span>
                        </a>
                        <a href="#payment" class="flex items-center p-4 hover:bg-gray-50">
                            <i class="fas fa-credit-card mr-3"></i>
                            <span>Платежные системы</span>
                        </a>
                        <a href="#email" class="flex items-center p-4 hover:bg-gray-50">
                            <i class="fas fa-envelope mr-3"></i>
                            <span>Настройки email</span>
                        </a>
                        <a href="#notifications" class="flex items-center p-4 hover:bg-gray-50">
                            <i class="fas fa-bell mr-3"></i>
                            <span>Уведомления</span>
                        </a>
                        <a href="#security" class="flex items-center p-4 hover:bg-gray-50">
                            <i class="fas fa-shield-alt mr-3"></i>
                            <span>Безопасность</span>
                        </a>
                        <a href="#backup" class="flex items-center p-4 hover:bg-gray-50">
                            <i class="fas fa-database mr-3"></i>
                            <span>Резервное копирование</span>
                        </a>
                        <a href="#api" class="flex items-center p-4 hover:bg-gray-50">
                            <i class="fas fa-code mr-3"></i>
                            <span>API настройки</span>
                        </a>
                    </nav>
                </div>
            </div>

            <!-- Основной контент настроек -->
            <div class="lg:col-span-3">
                <!-- Основные настройки -->
                <div id="general" class="bg-white rounded-xl shadow-lg p-6 mb-6">
                    <h2 class="text-2xl font-bold mb-6">Основные настройки</h2>
                    
                    <form class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-gray-700 mb-2">Название платформы</label>
                                <input type="text" value="IT Academy" 
                                       class="w-full px-4 py-2 border rounded-lg">
                            </div>
                            <div>
                                <label class="block text-gray-700 mb-2">Email администратора</label>
                                <input type="email" value="admin@itacademy.ru" 
                                       class="w-full px-4 py-2 border rounded-lg">
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 mb-2">Описание платформы</label>
                            <textarea class="w-full px-4 py-2 border rounded-lg" rows="3">Платформа онлайн-обучения программированию</textarea>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-gray-700 mb-2">Язык по умолчанию</label>
                                <select class="w-full px-4 py-2 border rounded-lg">
                                    <option>Русский</option>
                                    <option>Английский</option>
                                    <option>Испанский</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-gray-700 mb-2">Часовой пояс</label>
                                <select class="w-full px-4 py-2 border rounded-lg">
                                    <option>Москва (UTC+3)</option>
                                    <option>Лондон (UTC+0)</option>
                                    <option>Нью-Йорк (UTC-5)</option>
                                </select>
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 mb-2">Валюты</label>
                            <div class="flex flex-wrap gap-2">
                                <label class="inline-flex items-center">
                                    <input type="checkbox" class="form-checkbox" checked>
                                    <span class="ml-2">RUB (₽)</span>
                                </label>
                                <label class="inline-flex items-center">
                                    <input type="checkbox" class="form-checkbox">
                                    <span class="ml-2">USD ($)</span>
                                </label>
                                <label class="inline-flex items-center">
                                    <input type="checkbox" class="form-checkbox">
                                    <span class="ml-2">EUR (€)</span>
                                </label>
                            </div>
                        </div>
                        
                        <div class="flex justify-end">
                            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                                Сохранить изменения
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Платежные системы -->
                <div id="payment" class="bg-white rounded-xl shadow-lg p-6 mb-6">
                    <h2 class="text-2xl font-bold mb-6">Платежные системы</h2>
                    
                    <div class="space-y-6">
                        <!-- Stripe -->
                        <div class="border border-gray-200 rounded-lg p-6">
                            <div class="flex items-center justify-between mb-4">
                                <div class="flex items-center">
                                    <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mr-4">
                                        <i class="fab fa-stripe text-purple-600 text-xl"></i>
                                    </div>
                                    <div>
                                        <h3 class="font-bold">Stripe</h3>
                                        <p class="text-sm text-gray-600">Кредитные карты, Apple Pay, Google Pay</p>
                                    </div>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" class="sr-only peer" checked>
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                                </label>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-gray-700 mb-2">Publishable Key</label>
                                    <input type="text" placeholder="pk_live_..." 
                                           class="w-full px-4 py-2 border rounded-lg">
                                </div>
                                <div>
                                    <label class="block text-gray-700 mb-2">Secret Key</label>
                                    <input type="password" placeholder="sk_live_..." 
                                           class="w-full px-4 py-2 border rounded-lg">
                                </div>
                            </div>
                        </div>

                        <!-- PayPal -->
                        <div class="border border-gray-200 rounded-lg p-6">
                            <div class="flex items-center justify-between mb-4">
                                <div class="flex items-center">
                                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mr-4">
                                        <i class="fab fa-paypal text-blue-600 text-xl"></i>
                                    </div>
                                    <div>
                                        <h3 class="font-bold">PayPal</h3>
                                        <p class="text-sm text-gray-600">Международные платежи</p>
                                    </div>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" class="sr-only peer">
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                                </label>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-gray-700 mb-2">Client ID</label>
                                    <input type="text" placeholder="AeA..." 
                                           class="w-full px-4 py-2 border rounded-lg">
                                </div>
                                <div>
                                    <label class="block text-gray-700 mb-2">Client Secret</label>
                                    <input type="password" placeholder="EC..." 
                                           class="w-full px-4 py-2 border rounded-lg">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Безопасность -->
                <div id="security" class="bg-white rounded-xl shadow-lg p-6">
                    <h2 class="text-2xl font-bold mb-6">Безопасность</h2>
                    
                    <div class="space-y-6">
                        <div>
                            <h3 class="font-bold mb-4">Настройки входа</h3>
                            <div class="space-y-4">
                                <label class="flex items-center">
                                    <input type="checkbox" class="form-checkbox" checked>
                                    <span class="ml-2">Требовать подтверждение email при регистрации</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" class="form-checkbox">
                                    <span class="ml-2">Двухфакторная аутентификация для администраторов</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" class="form-checkbox" checked>
                                    <span class="ml-2">Ограничение попыток входа</span>
                                </label>
                            </div>
                        </div>
                        
                        <div>
                            <h3 class="font-bold mb-4">Политика паролей</h3>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-gray-700 mb-2">Минимальная длина пароля</label>
                                    <select class="w-full md:w-64 px-4 py-2 border rounded-lg">
                                        <option>6 символов</option>
                                        <option selected>8 символов</option>
                                        <option>12 символов</option>
                                        <option>16 символов</option>
                                    </select>
                                </div>
                                <label class="flex items-center">
                                    <input type="checkbox" class="form-checkbox" checked>
                                    <span class="ml-2">Требовать цифры в пароле</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" class="form-checkbox" checked>
                                    <span class="ml-2">Требовать заглавные буквы в пароле</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" class="form-checkbox">
                                    <span class="ml-2">Требовать специальные символы в пароле</span>
                                </label>
                            </div>
                        </div>
                        
                        <div>
                            <h3 class="font-bold mb-4">Настройки сессии</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-gray-700 mb-2">Время жизни сессии (минут)</label>
                                    <input type="number" value="120" 
                                           class="w-full px-4 py-2 border rounded-lg">
                                </div>
                                <div>
                                    <label class="block text-gray-700 mb-2">Максимум сессий на пользователя</label>
                                    <input type="number" value="3" 
                                           class="w-full px-4 py-2 border rounded-lg">
                                </div>
                            </div>
                        </div>
                        
                        <div class="flex justify-end">
                            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                                Применить настройки безопасности
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="../../assets/js/admin.js"></script>
</body>
</html>
