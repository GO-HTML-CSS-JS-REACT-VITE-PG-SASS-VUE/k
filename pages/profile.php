<?php
session_start();
require_once '../includes/auth_check.php';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Профиль - IT Academy</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="bg-gray-50">
    <?php include '../includes/header.php'; ?>

    <div class="container mx-auto px-4 py-8">
        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Боковая панель профиля -->
            <div class="lg:w-1/3">
                <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
                    <div class="text-center mb-6">
                        <div class="w-32 h-32 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-user text-5xl text-blue-600"></i>
                        </div>
                        <h2 class="text-2xl font-bold"><?php echo $_SESSION['user_name']; ?></h2>
                        <p class="text-gray-600"><?php echo $_SESSION['user_email']; ?></p>
                        <span class="inline-block mt-2 px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm">
                            Студент
                        </span>
                    </div>
                    
                    <div class="space-y-4">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Дата регистрации:</span>
                            <span class="font-medium">15.10.2023</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Последний вход:</span>
                            <span class="font-medium">Сегодня, 14:30</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Статус:</span>
                            <span class="font-medium text-green-600">Активный</span>
                        </div>
                    </div>
                </div>
                
                <!-- Контактная информация -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-xl font-bold mb-4">Контактная информация</h3>
                    <div class="space-y-3">
                        <div class="flex items-center">
                            <i class="fas fa-phone text-gray-400 mr-3 w-5"></i>
                            <span>+7 (900) 123-45-67</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-map-marker-alt text-gray-400 mr-3 w-5"></i>
                            <span>Москва, Россия</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-calendar text-gray-400 mr-3 w-5"></i>
                            <span>Дата рождения: 15.05.1990</span>
                        </div>
                    </div>
                    
                    <button class="w-full mt-6 px-4 py-2 border border-blue-600 text-blue-600 rounded-lg hover:bg-blue-50">
                        Редактировать профиль
                    </button>
                </div>
            </div>

            <!-- Основной контент -->
            <div class="lg:w-2/3">
                <!-- Статистика обучения -->
                <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
                    <h3 class="text-xl font-bold mb-6">Статистика обучения</h3>
                    
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                        <div class="text-center p-4 bg-blue-50 rounded-lg">
                            <div class="text-2xl font-bold text-blue-800">8</div>
                            <div class="text-gray-600">Курсов</div>
                        </div>
                        <div class="text-center p-4 bg-green-50 rounded-lg">
                            <div class="text-2xl font-bold text-green-800">65%</div>
                            <div class="text-gray-600">Средний прогресс</div>
                        </div>
                        <div class="text-center p-4 bg-purple-50 rounded-lg">
                            <div class="text-2xl font-bold text-purple-800">42</div>
                            <div class="text-gray-600">Пройдено уроков</div>
                        </div>
                        <div class="text-center p-4 bg-yellow-50 rounded-lg">
                            <div class="text-2xl font-bold text-yellow-800">3</div>
                            <div class="text-gray-600">Сертификата</div>
                        </div>
                    </div>
                    
                    <!-- График активности -->
                    <div class="h-64 bg-gray-50 rounded-lg flex items-center justify-center">
                        <div class="text-center">
                            <i class="fas fa-chart-line text-4xl text-gray-300 mb-2"></i>
                            <p class="text-gray-500">График активности обучения</p>
                        </div>
                    </div>
                </div>

                <!-- Активность -->
                <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
                    <h3 class="text-xl font-bold mb-4">Последняя активность</h3>
                    
                    <div class="space-y-4">
                        <div class="flex items-center space-x-3 p-3 hover:bg-gray-50 rounded-lg">
                            <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-play text-blue-600"></i>
                            </div>
                            <div class="flex-1">
                                <div class="font-medium">Начал курс "React & Redux"</div>
                                <div class="text-sm text-gray-500">Сегодня, 14:30</div>
                            </div>
                        </div>
                        
                        <div class="flex items-center space-x-3 p-3 hover:bg-gray-50 rounded-lg">
                            <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-check text-green-600"></i>
                            </div>
                            <div class="flex-1">
                                <div class="font-medium">Завершил урок "Основы JavaScript"</div>
                                <div class="text-sm text-gray-500">Вчера, 20:15</div>
                            </div>
                        </div>
                        
                        <div class="flex items-center space-x-3 p-3 hover:bg-gray-50 rounded-lg">
                            <div class="w-10 h-10 bg-yellow-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-award text-yellow-600"></i>
                            </div>
                            <div class="flex-1">
                                <div class="font-medium">Получен сертификат "HTML & CSS"</div>
                                <div class="text-sm text-gray-500">3 дня назад</div>
                            </div>
                        </div>
                        
                        <div class="flex items-center space-x-3 p-3 hover:bg-gray-50 rounded-lg">
                            <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-comment text-purple-600"></i>
                            </div>
                            <div class="flex-1">
                                <div class="font-medium">Оставил отзыв на курс "Python Django"</div>
                                <div class="text-sm text-gray-500">5 дней назад</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Настройки -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-xl font-bold mb-6">Настройки профиля</h3>
                    
                    <form class="space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-gray-700 mb-2">Имя</label>
                                <input type="text" value="<?php echo $_SESSION['user_name']; ?>" 
                                       class="w-full px-4 py-2 border rounded-lg">
                            </div>
                            <div>
                                <label class="block text-gray-700 mb-2">Email</label>
                                <input type="email" value="<?php echo $_SESSION['user_email']; ?>" 
                                       class="w-full px-4 py-2 border rounded-lg">
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 mb-2">О себе</label>
                            <textarea class="w-full px-4 py-2 border rounded-lg" rows="3"></textarea>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-gray-700 mb-2">Новый пароль</label>
                                <input type="password" class="w-full px-4 py-2 border rounded-lg">
                            </div>
                            <div>
                                <label class="block text-gray-700 mb-2">Подтверждение пароля</label>
                                <input type="password" class="w-full px-4 py-2 border rounded-lg">
                            </div>
                        </div>
                        
                        <div class="flex justify-end">
                            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                                Сохранить изменения
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>
</body>
</html>
