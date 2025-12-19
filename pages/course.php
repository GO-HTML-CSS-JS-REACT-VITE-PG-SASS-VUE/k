<?php
session_start();
require_once '../includes/config.php';

$course_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Курс - IT Academy</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/vue@3.3.4/dist/vue.global.js"></script>
</head>
<body class="bg-gray-50">
    <?php include '../includes/header.php'; ?>

    <div class="container mx-auto px-4 py-8">
        <!-- Хлебные крошки -->
        <nav class="mb-6">
            <ol class="flex items-center space-x-2 text-sm text-gray-600">
                <li><a href="index.php" class="hover:text-blue-600">Главная</a></li>
                <li><i class="fas fa-chevron-right"></i></li>
                <li><a href="courses.php" class="hover:text-blue-600">Курсы</a></li>
                <li><i class="fas fa-chevron-right"></i></li>
                <li class="text-gray-900">Название курса</li>
            </ol>
        </nav>

        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Основной контент -->
            <div class="lg:w-2/3">
                <!-- Заголовок и метаданные -->
                <div class="bg-white rounded-xl shadow-lg p-8 mb-6">
                    <div class="flex flex-col md:flex-row md:items-start gap-6">
                        <div class="md:w-1/3">
                            <div class="w-full h-48 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-lg flex items-center justify-center">
                                <i class="fab fa-js text-6xl text-white"></i>
                            </div>
                        </div>
                        <div class="md:w-2/3">
                            <h1 class="text-3xl font-bold mb-4">JavaScript с нуля до PRO</h1>
                            <p class="text-gray-600 mb-4">Полный курс современного JavaScript для веб-разработки. Изучите основы, продвинутые темы и современные практики разработки.</p>
                            
                            <div class="flex flex-wrap gap-4 mb-6">
                                <div class="flex items-center">
                                    <i class="fas fa-chalkboard-teacher text-blue-600 mr-2"></i>
                                    <span>Иван Петров</span>
                                </div>
                                <div class="flex items-center">
                                    <i class="fas fa-clock text-blue-600 mr-2"></i>
                                    <span>40 часов</span>
                                </div>
                                <div class="flex items-center">
                                    <i class="fas fa-users text-blue-600 mr-2"></i>
                                    <span>1,250 студентов</span>
                                </div>
                                <div class="flex items-center">
                                    <i class="fas fa-star text-yellow-500 mr-2"></i>
                                    <span>4.8 (320 отзывов)</span>
                                </div>
                            </div>
                            
                            <div class="flex items-center justify-between">
                                <div>
                                    <span class="text-3xl font-bold text-blue-800">14,990 ₽</span>
                                    <span class="text-gray-500 line-through ml-2">19,990 ₽</span>
                                    <span class="bg-red-100 text-red-800 px-2 py-1 rounded text-sm ml-2">-25%</span>
                                </div>
                                <div class="flex space-x-4">
                                    <button class="px-6 py-3 border border-blue-600 text-blue-600 rounded-lg hover:bg-blue-50">
                                        <i class="far fa-heart mr-2"></i> В избранное
                                    </button>
                                    <button class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                                        <i class="fas fa-shopping-cart mr-2"></i> Купить курс
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Описание курса -->
                <div class="bg-white rounded-xl shadow-lg p-8 mb-6">
                    <h2 class="text-2xl font-bold mb-6">О курсе</h2>
                    
                    <div class="prose max-w-none">
                        <h3>Что вы узнаете</h3>
                        <ul>
                            <li>Основы JavaScript: переменные, типы данных, операторы</li>
                            <li>Работа с функциями и объектами</li>
                            <li>DOM manipulation и работа с событиями</li>
                            <li>Асинхронное программирование и работа с API</li>
                            <li>Современный ES6+ синтаксис</li>
                            <li>ООП в JavaScript</li>
                            <li>Работа с Webpack и сборка проектов</li>
                        </ul>
                        
                        <h3 class="mt-6">Для кого этот курс</h3>
                        <ul>
                            <li>Начинающие разработчики, которые хотят изучить JavaScript</li>
                            <li>Frontend разработчики, желающие углубить знания</li>
                            <li>Студенты IT-специальностей</li>
                            <li>Все, кто хочет начать карьеру в веб-разработке</li>
                        </ul>
                        
                        <h3 class="mt-6">Требования</h3>
                        <ul>
                            <li>Базовые знания HTML и CSS</li>
                            <li>Компьютер с доступом в интернет</li>
                            <li>Желание учиться и практиковаться</li>
                        </ul>
                    </div>
                </div>

                <!-- Программа курса -->
                <div class="bg-white rounded-xl shadow-lg p-8 mb-6">
                    <h2 class="text-2xl font-bold mb-6">Программа курса</h2>
                    
                    <div id="vue-curriculum" class="space-y-4">
                        <div v-for="module in modules" :key="module.id" class="border border-gray-200 rounded-lg overflow-hidden">
                            <div class="bg-gray-50 p-4 flex justify-between items-center cursor-pointer hover:bg-gray-100" 
                                 @click="module.expanded = !module.expanded">
                                <div>
                                    <h3 class="font-bold">{{ module.title }}</h3>
                                    <p class="text-sm text-gray-600">{{ module.lessons }} уроков • {{ module.duration }}</p>
                                </div>
                                <i :class="module.expanded ? 'fas fa-chevron-up' : 'fas fa-chevron-down'"></i>
                            </div>
                            
                            <div v-if="module.expanded" class="p-4 border-t">
                                <div v-for="lesson in module.lessonsList" :key="lesson.id" 
                                     class="flex items-center justify-between p-3 hover:bg-gray-50 rounded">
                                    <div class="flex items-center">
                                        <i class="far fa-play-circle text-blue-600 mr-3"></i>
                                        <div>
                                            <div class="font-medium">{{ lesson.title }}</div>
                                            <div class="text-sm text-gray-600">{{ lesson.duration }}</div>
                                        </div>
                                    </div>
                                    <span v-if="lesson.free" class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs">
                                        Бесплатно
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Отзывы -->
                <div class="bg-white rounded-xl shadow-lg p-8">
                    <h2 class="text-2xl font-bold mb-6">Отзывы студентов</h2>
                    
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center">
                            <div class="text-4xl font-bold mr-4">4.8</div>
                            <div>
                                <div class="flex mb-1">
                                    <i class="fas fa-star text-yellow-500"></i>
                                    <i class="fas fa-star text-yellow-500"></i>
                                    <i class="fas fa-star text-yellow-500"></i>
                                    <i class="fas fa-star text-yellow-500"></i>
                                    <i class="fas fa-star-half-alt text-yellow-500"></i>
                                </div>
                                <div class="text-gray-600">320 отзывов</div>
                            </div>
                        </div>
                        
                        <button class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            Написать отзыв
                        </button>
                    </div>
                    
                    <div id="vue-reviews" class="space-y-6">
                        <div v-for="review in reviews" :key="review.id" class="border-b pb-6 last:border-0">
                            <div class="flex items-start justify-between mb-3">
                                <div class="flex items-center">
                                    <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                                        <i class="fas fa-user text-blue-600"></i>
                                    </div>
                                    <div>
                                        <div class="font-bold">{{ review.name }}</div>
                                        <div class="text-sm text-gray-600">{{ review.date }}</div>
                                    </div>
                                </div>
                                <div class="flex">
                                    <i v-for="n in 5" :key="n" 
                                       :class="n <= review.rating ? 'fas fa-star text-yellow-500' : 'far fa-star text-gray-300'"></i>
                                </div>
                            </div>
                            <p class="text-gray-700">{{ review.comment }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Боковая панель -->
            <div class="lg:w-1/3">
                <!-- Детали курса -->
                <div class="bg-white rounded-xl shadow-lg p-6 mb-6 sticky top-6">
                    <h3 class="text-xl font-bold mb-4">Детали курса</h3>
                    
                    <div class="space-y-4">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Уровень:</span>
                            <span class="font-medium">Начальный</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Язык:</span>
                            <span class="font-medium">Русский</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Субтитры:</span>
                            <span class="font-medium">Есть</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Доступ:</span>
                            <span class="font-medium">Пожизненный</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Сертификат:</span>
                            <span class="font-medium">Есть</span>
                        </div>
                    </div>
                    
                    <div class="mt-6 p-4 bg-blue-50 rounded-lg">
                        <h4 class="font-bold mb-2">Что включено:</h4>
                        <ul class="space-y-2 text-sm">
                            <li class="flex items-center">
                                <i class="fas fa-check text-green-600 mr-2"></i>
                                <span>40 часов видео</span>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check text-green-600 mr-2"></i>
                                <span>15 практических заданий</span>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check text-green-600 mr-2"></i>
                                <span>Доступ к сообществу</span>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check text-green-600 mr-2"></i>
                                <span>Поддержка преподавателя</span>
                            </li>
                        </ul>
                    </div>
                    
                    <button class="w-full mt-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-bold">
                        Купить сейчас
                    </button>
                    
                    <div class="text-center mt-4 text-sm text-gray-600">
                        Гарантия возврата денег 30 дней
                    </div>
                </div>

                <!-- Преподаватель -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-xl font-bold mb-4">Преподаватель</h3>
                    
                    <div class="flex items-center mb-4">
                        <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                            <i class="fas fa-user-tie text-blue-600 text-2xl"></i>
                        </div>
                        <div>
                            <div class="font-bold text-lg">Иван Петров</div>
                            <div class="text-gray-600">Senior Frontend Developer</div>
                        </div>
                    </div>
                    
                    <p class="text-gray-600 mb-4">
                        10+ лет опыта в веб-разработке. Работал в крупных IT-компаниях. Обучил более 5000 студентов.
                    </p>
                    
                    <div class="space-y-2">
                        <div class="flex items-center">
                            <i class="fas fa-briefcase text-gray-400 mr-2 w-5"></i>
                            <span class="text-sm">Ex-Google, Facebook</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-graduation-cap text-gray-400 mr-2 w-5"></i>
                            <span class="text-sm">5 курсов на платформе</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-star text-gray-400 mr-2 w-5"></i>
                            <span class="text-sm">Средний рейтинг 4.9</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>

    <script>
        // Vue приложение для программы курса
        Vue.createApp({
            data() {
                return {
                    modules: [
                        {
                            id: 1,
                            title: "Модуль 1: Основы JavaScript",
                            lessons: 8,
                            duration: "4 часа",
                            expanded: true,
                            lessonsList: [
                                { id: 1, title: "Введение в JavaScript", duration: "15 мин", free: true },
                                { id: 2, title: "Переменные и типы данных", duration: "25 мин", free: true },
                                { id: 3, title: "Операторы и выражения", duration: "20 мин", free: false },
                                { id: 4, title: "Условные операторы", duration: "30 мин", free: false }
                            ]
                        },
                        {
                            id: 2,
                            title: "Модуль 2: Функции и объекты",
                            lessons: 6,
                            duration: "5 часов",
                            expanded: false,
                            lessonsList: [
                                { id: 5, title: "Объявление функций", duration: "25 мин", free: false },
                                { id: 6, title: "Объекты в JavaScript", duration: "35 мин", free: false }
                            ]
                        }
                    ]
                }
            }
        }).mount('#vue-curriculum');

        // Vue приложение для отзывов
        Vue.createApp({
            data() {
                return {
                    reviews: [
                        {
                            id: 1,
                            name: "Анна Смирнова",
                            date: "2 недели назад",
                            rating: 5,
                            comment: "Отличный курс! Всё очень понятно объяснено, много практических заданий. Преподаватель всегда отвечает на вопросы."
                        },
                        {
                            id: 2,
                            name: "Дмитрий Иванов",
                            date: "Месяц назад",
                            rating: 4,
                            comment: "Хороший курс для начинающих. Материал изложен доступно, но хотелось бы больше практики с реальными проектами."
                        },
                        {
                            id: 3,
                            name: "Ольга Петрова",
                            date: "3 месяца назад",
                            rating: 5,
                            comment: "Прошла курс и устроилась на работу junior разработчиком. Спасибо за качественный материал!"
                        }
                    ]
                }
            }
        }).mount('#vue-reviews');
    </script>
</body>
</html>
