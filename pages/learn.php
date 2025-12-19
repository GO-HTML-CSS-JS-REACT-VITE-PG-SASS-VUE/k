<?php
session_start();
require_once '../includes/auth_check.php';

$course_id = isset($_GET['course']) ? (int)$_GET['course'] : 0;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Обучение - IT Academy</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/vue@3.3.4/dist/vue.global.js"></script>
</head>
<body class="bg-gray-50">
    <?php include '../includes/header.php'; ?>

    <div class="container mx-auto px-4 py-8">
        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Список уроков -->
            <div class="lg:w-1/4">
                <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-xl font-bold">Содержание курса</h3>
                        <div class="text-sm text-gray-600">Прогресс: <span class="font-bold text-blue-600">65%</span></div>
                    </div>
                    
                    <div id="vue-lessons" class="space-y-2">
                        <div v-for="(module, index) in modules" :key="index" class="mb-4">
                            <div class="font-bold text-gray-700 mb-2">{{ module.title }}</div>
                            <div class="space-y-1">
                                <a v-for="lesson in module.lessons" 
                                   :key="lesson.id"
                                   :href="'learn.php?course=1&lesson=' + lesson.id"
                                   :class="{'bg-blue-50 text-blue-700': lesson.active}"
                                   class="flex items-center justify-between p-3 rounded-lg hover:bg-gray-100 transition">
                                    <div class="flex items-center">
                                        <i v-if="lesson.completed" class="fas fa-check-circle text-green-500 mr-3"></i>
                                        <i v-else class="far fa-circle text-gray-400 mr-3"></i>
                                        <span>{{ lesson.title }}</span>
                                    </div>
                                    <div class="text-sm text-gray-500">{{ lesson.duration }}</div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Материалы курса -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h4 class="font-bold mb-4">Материалы курса</h4>
                    <div class="space-y-3">
                        <a href="#" class="flex items-center p-3 hover:bg-gray-100 rounded-lg">
                            <i class="fas fa-file-pdf text-red-500 mr-3"></i>
                            <span>Презентация курса</span>
                        </a>
                        <a href="#" class="flex items-center p-3 hover:bg-gray-100 rounded-lg">
                            <i class="fas fa-code text-blue-500 mr-3"></i>
                            <span>Исходный код</span>
                        </a>
                        <a href="#" class="flex items-center p-3 hover:bg-gray-100 rounded-lg">
                            <i class="fas fa-book text-green-500 mr-3"></i>
                            <span>Дополнительные материалы</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Видео и контент -->
            <div class="lg:w-3/4">
                <!-- Видео плеер -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden mb-6">
                    <div class="bg-black h-96 flex items-center justify-center">
                        <div class="text-center">
                            <i class="fas fa-play-circle text-white text-6xl mb-4"></i>
                            <p class="text-white text-xl">Видео урок #5: Основы JavaScript</p>
                        </div>
                    </div>
                    
                    <div class="p-6">
                        <div class="flex justify-between items-center mb-4">
                            <h2 class="text-2xl font-bold">Основы JavaScript: Синтаксис и переменные</h2>
                            <div class="flex items-center space-x-4">
                                <button class="flex items-center text-blue-600 hover:text-blue-800">
                                    <i class="fas fa-download mr-2"></i>
                                    <span>Материалы</span>
                                </button>
                                <button class="flex items-center text-blue-600 hover:text-blue-800">
                                    <i class="fas fa-comment mr-2"></i>
                                    <span>Вопрос</span>
                                </button>
                            </div>
                        </div>
                        
                        <div class="flex items-center justify-between mb-6">
                            <div class="flex items-center space-x-4">
                                <div class="flex items-center">
                                    <i class="fas fa-clock text-gray-400 mr-2"></i>
                                    <span>25 минут</span>
                                </div>
                                <div class="flex items-center">
                                    <i class="fas fa-calendar text-gray-400 mr-2"></i>
                                    <span>Добавлено: 15.11.2023</span>
                                </div>
                            </div>
                            
                            <div class="flex items-center space-x-2">
                                <button class="px-4 py-2 bg-gray-100 rounded-lg hover:bg-gray-200">
                                    <i class="fas fa-arrow-left mr-2"></i> Предыдущий
                                </button>
                                <button class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                                    Следующий <i class="fas fa-arrow-right ml-2"></i>
                                </button>
                            </div>
                        </div>
                        
                        <div class="prose max-w-none">
                            <h3>Описание урока</h3>
                            <p>В этом уроке мы изучим основы синтаксиса JavaScript, объявление переменных, типы данных и основные операторы.</p>
                            
                            <h4>Что вы узнаете:</h4>
                            <ul>
                                <li>Как объявлять переменные с помощью let, const и var</li>
                                <li>Основные типы данных в JavaScript</li>
                                <li>Операторы присваивания и сравнения</li>
                                <li>Основы работы с функциями</li>
                            </ul>
                            
                            <div class="mt-6 p-4 bg-blue-50 rounded-lg">
                                <h4 class="font-bold mb-2">Задание:</h4>
                                <p>Создайте переменные для хранения информации о пользователе (имя, возраст, email) и выведите их в консоль.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Комментарии и обсуждение -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-xl font-bold mb-6">Обсуждение урока</h3>
                    
                    <!-- Форма комментария -->
                    <div class="mb-8">
                        <textarea class="w-full p-4 border rounded-lg mb-3" 
                                  placeholder="Задайте вопрос или поделитесь мнением..." 
                                  rows="3"></textarea>
                        <div class="flex justify-end">
                            <button class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                                Отправить
                            </button>
                        </div>
                    </div>
                    
                    <!-- Комментарии -->
                    <div class="space-y-6">
                        <div class="border-b pb-6">
                            <div class="flex items-start space-x-3">
                                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-user text-blue-600"></i>
                                </div>
                                <div class="flex-1">
                                    <div class="flex justify-between mb-2">
                                        <div>
                                            <span class="font-bold">Иван Петров</span>
                                            <span class="text-gray-500 text-sm ml-2">2 дня назад</span>
                                        </div>
                                        <button class="text-gray-400 hover:text-gray-600">
                                            <i class="fas fa-ellipsis-h"></i>
                                        </button>
                                    </div>
                                    <p class="text-gray-700 mb-2">Отличный урок! Всё очень понятно объяснено. Спасибо!</p>
                                    <div class="flex items-center space-x-4 text-sm text-gray-500">
                                        <button class="hover:text-blue-600">
                                            <i class="far fa-thumbs-up mr-1"></i> 12
                                        </button>
                                        <button class="hover:text-blue-600">
                                            Ответить
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div>
                            <div class="flex items-start space-x-3">
                                <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-user text-green-600"></i>
                                </div>
                                <div class="flex-1">
                                    <div class="flex justify-between mb-2">
                                        <div>
                                            <span class="font-bold">Мария Сидорова</span>
                                            <span class="text-gray-500 text-sm ml-2">5 дней назад</span>
                                        </div>
                                    </div>
                                    <p class="text-gray-700 mb-2">Не очень понятно про разницу между let и const. Можно подробнее?</p>
                                    <div class="flex items-center space-x-4 text-sm text-gray-500">
                                        <button class="hover:text-blue-600">
                                            <i class="far fa-thumbs-up mr-1"></i> 3
                                        </button>
                                        <button class="hover:text-blue-600">
                                            Ответить
                                        </button>
                                    </div>
                                    
                                    <!-- Ответ -->
                                    <div class="ml-12 mt-4 p-4 bg-gray-50 rounded-lg">
                                        <div class="flex items-start space-x-3">
                                            <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                                                <i class="fas fa-user-tie text-blue-600 text-sm"></i>
                                            </div>
                                            <div>
                                                <div class="font-bold mb-1">Преподаватель</div>
                                                <p class="text-gray-700">Let позволяет изменять значение переменной, а const создает константу, которую нельзя изменить после инициализации.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>

    <script>
        Vue.createApp({
            data() {
                return {
                    modules: [
                        {
                            title: "Модуль 1: Основы JavaScript",
                            lessons: [
                                { id: 1, title: "Введение в JavaScript", duration: "15 мин", completed: true, active: false },
                                { id: 2, title: "Синтаксис и переменные", duration: "25 мин", completed: true, active: true },
                                { id: 3, title: "Типы данных", duration: "20 мин", completed: false, active: false },
                                { id: 4, title: "Операторы", duration: "30 мин", completed: false, active: false }
                            ]
                        },
                        {
                            title: "Модуль 2: Функции",
                            lessons: [
                                { id: 5, title: "Объявление функций", duration: "25 мин", completed: false, active: false },
                                { id: 6, title: "Параметры и возврат", duration: "20 мин", completed: false, active: false },
                                { id: 7, title: "Стрелочные функции", duration: "15 мин", completed: false, active: false }
                            ]
                        }
                    ]
                }
            }
        }).mount('#vue-lessons');
    </script>
</body>
</html>
