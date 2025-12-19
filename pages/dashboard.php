<?php
session_start();
require_once '../includes/auth_check.php';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Личный кабинет - IT Academy</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/vue@3.3.4/dist/vue.global.js"></script>
</head>
<body class="bg-gray-50">
    <?php include '../includes/header.php'; ?>

    <div class="container mx-auto px-4 py-8">
        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Боковая панель -->
            <div class="lg:w-1/4">
                <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
                    <div class="flex items-center mb-6">
                        <div class="w-20 h-20 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                            <i class="fas fa-user text-3xl text-blue-600"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold"><?php echo $_SESSION['user_name']; ?></h3>
                            <p class="text-gray-600"><?php echo $_SESSION['user_email']; ?></p>
                            <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm">Студент</span>
                        </div>
                    </div>
                    
                    <nav class="space-y-2">
                        <a href="dashboard.php" class="flex items-center p-3 bg-blue-50 text-blue-700 rounded-lg">
                            <i class="fas fa-tachometer-alt mr-3"></i>
                            <span>Обзор</span>
                        </a>
                        <a href="courses.php?my=1" class="flex items-center p-3 hover:bg-gray-100 rounded-lg">
                            <i class="fas fa-book mr-3"></i>
                            <span>Мои курсы</span>
                        </a>
                        <a href="certificates.php" class="flex items-center p-3 hover:bg-gray-100 rounded-lg">
                            <i class="fas fa-certificate mr-3"></i>
                            <span>Сертификаты</span>
                        </a>
                        <a href="profile.php" class="flex items-center p-3 hover:bg-gray-100 rounded-lg">
                            <i class="fas fa-chart-bar mr-3"></i>
                            <span>Прогресс</span>
                        </a>
                        <a href="profile.php" class="flex items-center p-3 hover:bg-gray-100 rounded-lg">
                            <i class="fas fa-cog mr-3"></i>
                            <span>Настройки</span>
                        </a>
                    </nav>
                </div>
                
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h4 class="font-bold mb-4">Ближайшие занятия</h4>
                    <div class="space-y-4">
                        <div class="border-l-4 border-blue-500 pl-4">
                            <div class="font-medium">JavaScript Advanced</div>
                            <div class="text-sm text-gray-600">Завтра, 19:00</div>
                        </div>
                        <div class="border-l-4 border-green-500 pl-4">
                            <div class="font-medium">React Hooks</div>
                            <div class="text-sm text-gray-600">Послезавтра, 20:00</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Основной контент -->
            <div class="lg:w-3/4">
                <h1 class="text-3xl font-bold mb-8">Панель управления</h1>
                
                <!-- Статистика -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                    <div class="bg-white rounded-xl shadow-lg p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <div class="text-3xl font-bold text-blue-800"><?php echo rand(3, 8); ?></div>
                                <div class="text-gray-600">Активных курсов</div>
                            </div>
                            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-book text-blue-600 text-xl"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-white rounded-xl shadow-lg p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <div class="text-3xl font-bold text-green-800"><?php echo rand(25, 80); ?>%</div>
                                <div class="text-gray-600">Средний прогресс</div>
                            </div>
                            <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-chart-line text-green-600 text-xl"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-white rounded-xl shadow-lg p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <div class="text-3xl font-bold text-purple-800"><?php echo rand(15, 45); ?></div>
                                <div class="text-gray-600">Пройдено уроков</div>
                            </div>
                            <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-check-circle text-purple-600 text-xl"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-white rounded-xl shadow-lg p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <div class="text-3xl font-bold text-yellow-800"><?php echo rand(1, 5); ?></div>
                                <div class="text-gray-600">Сертификатов</div>
                            </div>
                            <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-award text-yellow-600 text-xl"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- График прогресса -->
                <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
                    <h3 class="text-xl font-bold mb-4">Прогресс обучения</h3>
                    <div class="h-64">
                        <canvas id="progressChart"></canvas>
                    </div>
                </div>

                <!-- Активные курсы -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-xl font-bold">Активные курсы</h3>
                        <a href="courses.php" class="text-blue-600 hover:text-blue-800">Все курсы →</a>
                    </div>
                    
                    <div id="vue-active-courses">
                        <div v-if="courses.length === 0" class="text-center py-8">
                            <i class="fas fa-book text-5xl text-gray-300 mb-4"></i>
                            <p class="text-gray-600">У вас нет активных курсов</p>
                            <a href="courses.php" class="inline-block mt-4 px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                                Выбрать курс
                            </a>
                        </div>
                        
                        <div v-else class="space-y-4">
                            <div v-for="course in courses" :key="course.id" 
                                 class="border border-gray-200 rounded-lg p-4 hover:border-blue-300 transition">
                                <div class="flex items-center space-x-4">
                                    <div class="w-20 h-20 flex-shrink-0">
                                        <div class="w-full h-full bg-blue-100 rounded-lg flex items-center justify-center">
                                            <i :class="course.icon" class="text-2xl text-blue-600"></i>
                                        </div>
                                    </div>
                                    <div class="flex-1">
                                        <h4 class="font-bold text-lg">{{ course.title }}</h4>
                                        <p class="text-gray-600 text-sm mb-2">{{ course.instructor }}</p>
                                        <div class="flex items-center justify-between">
                                            <div class="w-3/4">
                                                <div class="text-sm text-gray-600 mb-1">Прогресс: {{ course.progress }}%</div>
                                                <div class="w-full bg-gray-200 rounded-full h-2">
                                                    <div class="bg-blue-600 h-2 rounded-full" :style="{ width: course.progress + '%' }"></div>
                                                </div>
                                            </div>
                                            <div>
                                                <a :href="'learn.php?course=' + course.id" 
                                                   class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                                                    Продолжить
                                                </a>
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

    <script src="../assets/js/dashboard.js"></script>
    <script>
        // Vue приложение для активных курсов
        Vue.createApp({
            data() {
                return {
                    courses: [
                        {
                            id: 1,
                            title: "JavaScript с нуля до PRO",
                            instructor: "Иван Петров",
                            icon: "fab fa-js",
                            progress: 65
                        },
                        {
                            id: 2,
                            title: "React & Redux 2024",
                            instructor: "Анна Сидорова",
                            icon: "fab fa-react",
                            progress: 30
                        },
                        {
                            id: 3,
                            title: "Python для веб-разработки",
                            instructor: "Петр Иванов",
                            icon: "fab fa-python",
                            progress: 80
                        }
                    ]
                }
            }
        }).mount('#vue-active-courses');

        // Chart.js для графика прогресса
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('progressChart').getContext('2d');
            const progressChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['Янв', 'Фев', 'Мар', 'Апр', 'Май', 'Июн', 'Июл'],
                    datasets: [{
                        label: 'Часов обучения',
                        data: [12, 19, 15, 25, 22, 30, 28],
                        borderColor: 'rgb(59, 130, 246)',
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                display: true
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
        });
    </script>
</body>
</html>
