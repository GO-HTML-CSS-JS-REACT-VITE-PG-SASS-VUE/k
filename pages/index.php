<?php
session_start();
require_once '../includes/config.php';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IT Academy - Онлайн курсы программирования</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/vue@3.3.4/dist/vue.global.js"></script>
</head>
<body class="bg-gray-50">
    <!-- Навигация -->
    <?php include '../includes/header.php'; ?>

    <!-- Hero секция -->
    <section class="bg-gradient-to-r from-blue-800 to-indigo-900 text-white py-20">
        <div class="container mx-auto px-4">
            <div class="max-w-3xl">
                <h1 class="text-5xl font-bold mb-6">Начни карьеру в IT с нуля</h1>
                <p class="text-xl mb-8 opacity-90">Практические курсы по программированию с трудоустройством. Обучайтесь у лучших экспертов индустрии.</p>
                <div class="flex flex-wrap gap-4">
                    <a href="courses.php" class="bg-white text-blue-800 px-8 py-4 rounded-lg font-bold hover:bg-blue-100 transition">
                        Выбрать курс
                    </a>
                    <a href="#courses" class="border-2 border-white px-8 py-4 rounded-lg font-bold hover:bg-white hover:text-blue-800 transition">
                        Бесплатные уроки
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Статистика -->
    <section class="py-12 bg-white">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                <div>
                    <div class="text-4xl font-bold text-blue-800 mb-2" id="stat-students">15000+</div>
                    <div class="text-gray-600">Студентов</div>
                </div>
                <div>
                    <div class="text-4xl font-bold text-blue-800 mb-2" id="stat-courses">85+</div>
                    <div class="text-gray-600">Курсов</div>
                </div>
                <div>
                    <div class="text-4xl font-bold text-blue-800 mb-2" id="stat-lessons">1200+</div>
                    <div class="text-gray-600">Уроков</div>
                </div>
                <div>
                    <div class="text-4xl font-bold text-blue-800 mb-2" id="stat-hired">3200+</div>
                    <div class="text-gray-600">Трудоустроено</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Популярные курсы -->
    <section id="courses" class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold mb-2 text-center">Популярные курсы</h2>
            <p class="text-gray-600 text-center mb-12">Выберите направление для старта карьеры</p>
            
            <div id="app-courses" class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div v-for="course in courses" :key="course.id" class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition">
                    <div class="h-48 bg-blue-100 flex items-center justify-center">
                        <i :class="course.icon" class="text-6xl text-blue-600"></i>
                    </div>
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-4">
                            <h3 class="text-xl font-bold">{{ course.title }}</h3>
                            <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm">{{ course.level }}</span>
                        </div>
                        <p class="text-gray-600 mb-4">{{ course.description }}</p>
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center">
                                <i class="fas fa-clock text-gray-400 mr-2"></i>
                                <span>{{ course.duration }}</span>
                            </div>
                            <div class="text-2xl font-bold text-blue-800">{{ course.price }} ₽</div>
                        </div>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <i class="fas fa-users text-gray-400 mr-2"></i>
                                <span>{{ course.students }} студентов</span>
                            </div>
                            <a :href="'course.php?id=' + course.id" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                                Подробнее
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Преимущества -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold mb-12 text-center">Почему выбирают нас</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center p-6">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-video text-3xl text-blue-600"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Видеоуроки</h3>
                    <p class="text-gray-600">Доступ к записям всех занятий в HD качестве</p>
                </div>
                <div class="text-center p-6">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-tasks text-3xl text-green-600"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Практика</h3>
                    <p class="text-gray-600">Реальные проекты и домашние задания с проверкой</p>
                </div>
                <div class="text-center p-6">
                    <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-chart-line text-3xl text-purple-600"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Статистика</h3>
                    <p class="text-gray-600">Отслеживание прогресса и рекомендации по обучению</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Футер -->
    <?php include '../includes/footer.php'; ?>

    <script src="../assets/js/main.js"></script>
    <script>
        // Vue приложение для курсов
        const appCourses = Vue.createApp({
            data() {
                return {
                    courses: [
                        {
                            id: 1,
                            title: "JavaScript PRO",
                            description: "Полный курс современного JavaScript",
                            icon: "fab fa-js",
                            duration: "40 часов",
                            price: 14990,
                            students: 1250,
                            level: "Продвинутый"
                        },
                        {
                            id: 2,
                            title: "React & Redux",
                            description: "Создание SPA приложений",
                            icon: "fab fa-react",
                            duration: "35 часов",
                            price: 17990,
                            students: 980,
                            level: "Средний"
                        },
                        {
                            id: 3,
                            title: "Python Backend",
                            description: "Разработка на Django и FastAPI",
                            icon: "fab fa-python",
                            duration: "50 часов",
                            price: 19990,
                            students: 750,
                            level: "Начальный"
                        }
                    ]
                }
            }
        }).mount('#app-courses');

        // Анимация счетчиков
        document.addEventListener('DOMContentLoaded', function() {
            const counters = document.querySelectorAll('[id^="stat-"]');
            
            counters.forEach(counter => {
                const target = parseInt(counter.textContent);
                let current = 0;
                const increment = target / 100;
                
                const updateCounter = () => {
                    if (current < target) {
                        current += increment;
                        counter.textContent = Math.floor(current) + '+';
                        setTimeout(updateCounter, 20);
                    } else {
                        counter.textContent = target + '+';
                    }
                };
                
                updateCounter();
            });
        });
    </script>
</body>
</html>
