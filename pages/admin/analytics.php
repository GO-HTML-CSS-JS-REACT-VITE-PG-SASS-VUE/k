<?php
session_start();
require_once '../../includes/admin_check.php';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Аналитика - IT Academy Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../../assets/css/admin.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/vue@3.3.4/dist/vue.global.js"></script>
</head>
<body class="bg-gray-100">
    <?php include '../../includes/admin_nav.php'; ?>

    <div class="admin-content">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold">Аналитика платформы</h1>
            <div class="flex space-x-2">
                <select class="px-4 py-2 border rounded-lg">
                    <option>Последние 7 дней</option>
                    <option>Последние 30 дней</option>
                    <option>Последние 90 дней</option>
                    <option>Весь период</option>
                </select>
                <button class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 flex items-center">
                    <i class="fas fa-download mr-2"></i> Экспорт
                </button>
            </div>
        </div>

        <!-- Ключевые метрики -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <div class="text-2xl font-bold text-blue-800">8.5%</div>
                        <div class="text-gray-600">Конверсия в покупку</div>
                    </div>
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-percentage text-blue-600"></i>
                    </div>
                </div>
                <div class="text-sm text-gray-500">+0.3% за месяц</div>
            </div>
            
            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <div class="text-2xl font-bold text-green-800">12,450 ₽</div>
                        <div class="text-gray-600">Средний чек</div>
                    </div>
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-shopping-cart text-green-600"></i>
                    </div>
                </div>
                <div class="text-sm text-gray-500">+1,200 ₽ за месяц</div>
            </div>
            
            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <div class="text-2xl font-bold text-purple-800">67%</div>
                        <div class="text-gray-600">Прохождение курсов</div>
                    </div>
                    <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-graduation-cap text-purple-600"></i>
                    </div>
                </div>
                <div class="text-sm text-gray-500">+5% за месяц</div>
            </div>
            
            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <div class="text-2xl font-bold text-yellow-800">4.7/5</div>
                        <div class="text-gray-600">Средний рейтинг</div>
                    </div>
                    <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-star text-yellow-600"></i>
                    </div>
                </div>
                <div class="text-sm text-gray-500">+0.1 за месяц</div>
            </div>
        </div>

        <!-- Графики -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
            <!-- График роста пользователей -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-xl font-bold mb-4">Рост пользователей</h3>
                <div class="h-64">
                    <canvas id="usersChart"></canvas>
                </div>
            </div>
            
            <!-- График дохода -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-xl font-bold mb-4">Динамика дохода</h3>
                <div class="h-64">
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>
        </div>

        <!-- География пользователей -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
            <h3 class="text-xl font-bold mb-4">География пользователей</h3>
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead>
                        <tr class="bg-gray-50">
                            <th class="py-3 px-6 text-left">Страна</th>
                            <th class="py-3 px-6 text-left">Пользователи</th>
                            <th class="py-3 px-6 text-left">Курсы куплено</th>
                            <th class="py-3 px-6 text-left">Общий доход</th>
                            <th class="py-3 px-6 text-left">Конверсия</th>
                        </tr>
                    </thead>
                    <tbody id="vue-geography">
                        <tr v-for="country in countries" :key="country.id" class="border-t hover:bg-gray-50">
                            <td class="py-4 px-6">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 rounded-full mr-3 overflow-hidden">
                                        <img :src="country.flag" :alt="country.name" class="w-full h-full object-cover">
                                    </div>
                                    <span>{{ country.name }}</span>
                                </div>
                            </td>
                            <td class="py-4 px-6">{{ country.users }}</td>
                            <td class="py-4 px-6">{{ country.courses }}</td>
                            <td class="py-4 px-6">{{ country.revenue }}</td>
                            <td class="py-4 px-6">
                                <div class="flex items-center">
                                    <div class="w-24 bg-gray-200 rounded-full h-2 mr-3">
                                        <div class="bg-blue-600 h-2 rounded-full" :style="{ width: country.conversion + '%' }"></div>
                                    </div>
                                    <span>{{ country.conversion }}%</span>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Топ контента -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Топ курсов -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-xl font-bold mb-4">Топ курсов по доходу</h3>
                <div class="space-y-4">
                    <div v-for="course in topCourses" :key="course.id" class="flex items-center justify-between p-3 hover:bg-gray-50 rounded">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                                <i :class="course.icon" class="text-blue-600"></i>
                            </div>
                            <div>
                                <div class="font-medium">{{ course.title }}</div>
                                <div class="text-sm text-gray-600">{{ course.instructor }}</div>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="font-bold">{{ course.revenue }}</div>
                            <div class="text-sm text-gray-600">{{ course.students }} студентов</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Топ преподавателей -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-xl font-bold mb-4">Топ преподавателей</h3>
                <div class="space-y-4">
                    <div v-for="instructor in topInstructors" :key="instructor.id" class="flex items-center justify-between p-3 hover:bg-gray-50 rounded">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                                <i class="fas fa-user-tie text-blue-600"></i>
                            </div>
                            <div>
                                <div class="font-medium">{{ instructor.name }}</div>
                                <div class="text-sm text-gray-600">{{ instructor.courses }} курсов</div>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="font-bold">{{ instructor.revenue }}</div>
                            <div class="text-sm text-gray-600">Рейтинг: {{ instructor.rating }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="../../assets/js/admin.js"></script>
    <script>
        // Vue приложение для географии
        Vue.createApp({
            data() {
                return {
                    countries: [
                        {
                            id: 1,
                            name: "Россия",
                            flag: "https://flagcdn.com/w40/ru.png",
                            users: "3,250",
                            courses: "4,850",
                            revenue: "1,450,000 ₽",
                            conversion: 12.5
                        },
                        {
                            id: 2,
                            name: "Казахстан",
                            flag: "https://flagcdn.com/w40/kz.png",
                            users: "850",
                            courses: "1,120",
                            revenue: "340,000 ₽",
                            conversion: 10.2
                        },
                        {
                            id: 3,
                            name: "Беларусь",
                            flag: "https://flagcdn.com/w40/by.png",
                            users: "420",
                            courses: "580",
                            revenue: "175,000 ₽",
                            conversion: 9.8
                        },
                        {
                            id: 4,
                            name: "Украина",
                            flag: "https://flagcdn.com/w40/ua.png",
                            users: "380",
                            courses: "520",
                            revenue: "155,000 ₽",
                            conversion: 8.5
                        },
                        {
                            id: 5,
                            name: "Узбекистан",
                            flag: "https://flagcdn.com/w40/uz.png",
                            users: "320",
                            courses: "450",
                            revenue: "135,000 ₽",
                            conversion: 7.9
                        }
                    ],
                    topCourses: [
                        {
                            id: 1,
                            title: "JavaScript с нуля",
                            instructor: "Иван Петров",
                            icon: "fab fa-js",
                            revenue: "1,874,250 ₽",
                            students: "1,250"
                        },
                        {
                            id: 2,
                            title: "React & Redux",
                            instructor: "Анна Сидорова",
                            icon: "fab fa-react",
                            revenue: "1,680,000 ₽",
                            students: "1,120"
                        },
                        {
                            id: 3,
                            title: "Python Django",
                            instructor: "Петр Иванов",
                            icon: "fab fa-python",
                            revenue: "1,334,120 ₽",
                            students: "890"
                        }
                    ],
                    topInstructors: [
                        {
                            id: 1,
                            name: "Иван Петров",
                            courses: 5,
                            revenue: "2,450,000 ₽",
                            rating: "4.9"
                        },
                        {
                            id: 2,
                            name: "Анна Сидорова",
                            courses: 3,
                            revenue: "1,980,000 ₽",
                            rating: "4.8"
                        },
                        {
                            id: 3,
                            name: "Петр Иванов",
                            courses: 4,
                            revenue: "1,750,000 ₽",
                            rating: "4.7"
                        }
                    ]
                }
            }
        }).mount('#vue-geography');

        // Инициализация графиков Chart.js
        document.addEventListener('DOMContentLoaded', function() {
            // График роста пользователей
            const usersCtx = document.getElementById('usersChart').getContext('2d');
            new Chart(usersCtx, {
                type: 'line',
                data: {
                    labels: ['Янв', 'Фев', 'Мар', 'Апр', 'Май', 'Июн'],
                    datasets: [{
                        label: 'Новые пользователи',
                        data: [120, 190, 150, 210, 180, 250],
                        borderColor: 'rgb(59, 130, 246)',
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });

            // График дохода
            const revenueCtx = document.getElementById('revenueChart').getContext('2d');
            new Chart(revenueCtx, {
                type: 'bar',
                data: {
                    labels: ['Янв', 'Фев', 'Мар', 'Апр', 'Май', 'Июн'],
                    datasets: [{
                        label: 'Доход (тыс. ₽)',
                        data: [220, 340, 280, 410, 380, 520],
                        backgroundColor: [
                            'rgba(59, 130, 246, 0.7)',
                            'rgba(16, 185, 129, 0.7)',
                            'rgba(245, 158, 11, 0.7)',
                            'rgba(139, 92, 246, 0.7)',
                            'rgba(239, 68, 68, 0.7)',
                            'rgba(59, 130, 246, 0.7)'
                        ]
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        });
    </script>
</body>
</html>
