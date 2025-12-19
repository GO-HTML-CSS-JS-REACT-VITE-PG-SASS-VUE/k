<?php
session_start();
require_once '../../includes/admin_check.php';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Админ-панель - IT Academy</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../../assets/css/admin.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/vue@3.3.4/dist/vue.global.js"></script>
</head>
<body class="bg-gray-100">
    <?php include '../../includes/admin_nav.php'; ?>

    <div class="admin-content">
        <h1 class="text-3xl font-bold mb-8">Панель администратора</h1>
        
        <!-- Ключевые метрики -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mr-4">
                        <i class="fas fa-users text-blue-600 text-xl"></i>
                    </div>
                    <div>
                        <div class="text-2xl font-bold">5,432</div>
                        <div class="text-gray-600">Всего пользователей</div>
                    </div>
                </div>
                <div class="mt-4 flex items-center text-sm">
                    <i class="fas fa-arrow-up text-green-500 mr-1"></i>
                    <span class="text-green-500 mr-2">12%</span>
                    <span class="text-gray-500">за месяц</span>
                </div>
            </div>
            
            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mr-4">
                        <i class="fas fa-book text-green-600 text-xl"></i>
                    </div>
                    <div>
                        <div class="text-2xl font-bold">48</div>
                        <div class="text-gray-600">Активных курсов</div>
                    </div>
                </div>
                <div class="mt-4 flex items-center text-sm">
                    <i class="fas fa-arrow-up text-green-500 mr-1"></i>
                    <span class="text-green-500 mr-2">5%</span>
                    <span class="text-gray-500">за месяц</span>
                </div>
            </div>
            
            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mr-4">
                        <i class="fas fa-graduation-cap text-purple-600 text-xl"></i>
                    </div>
                    <div>
                        <div class="text-2xl font-bold">3,210</div>
                        <div class="text-gray-600">Активных студентов</div>
                    </div>
                </div>
                <div class="mt-4 flex items-center text-sm">
                    <i class="fas fa-arrow-up text-green-500 mr-1"></i>
                    <span class="text-green-500 mr-2">8%</span>
                    <span class="text-gray-500">за месяц</span>
                </div>
            </div>
            
            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center mr-4">
                        <i class="fas fa-ruble-sign text-yellow-600 text-xl"></i>
                    </div>
                    <div>
                        <div class="text-2xl font-bold">2.45M ₽</div>
                        <div class="text-gray-600">Общий доход</div>
                    </div>
                </div>
                <div class="mt-4 flex items-center text-sm">
                    <i class="fas fa-arrow-up text-green-500 mr-1"></i>
                    <span class="text-green-500 mr-2">15%</span>
                    <span class="text-gray-500">за месяц</span>
                </div>
            </div>
        </div>

        <!-- Графики и аналитика -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
            <!-- График дохода -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-xl font-bold mb-4">Динамика дохода</h3>
                <div class="h-64">
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>
            
            <!-- Распределение по курсам -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-xl font-bold mb-4">Распределение студентов</h3>
                <div class="h-64">
                    <canvas id="coursesChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Последние активности -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
            <h3 class="text-xl font-bold mb-4">Последние активности</h3>
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead>
                        <tr class="bg-gray-50">
                            <th class="py-3 px-4 text-left">Пользователь</th>
                            <th class="py-3 px-4 text-left">Действие</th>
                            <th class="py-3 px-4 text-left">Курс</th>
                            <th class="py-3 px-4 text-left">Время</th>
                            <th class="py-3 px-4 text-left">Статус</th>
                        </tr>
                    </thead>
                    <tbody id="vue-activities">
                        <tr v-for="activity in activities" :key="activity.id" class="border-t">
                            <td class="py-3 px-4">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                                        <i class="fas fa-user text-blue-600"></i>
                                    </div>
                                    <div>
                                        <div class="font-medium">{{ activity.user }}</div>
                                        <div class="text-sm text-gray-500">{{ activity.email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 px-4">
                                <span :class="getActionClass(activity.action)">
                                    {{ activity.action }}
                                </span>
                            </td>
                            <td class="py-3 px-4">{{ activity.course }}</td>
                            <td class="py-3 px-4">{{ activity.time }}</td>
                            <td class="py-3 px-4">
                                <span :class="getStatusClass(activity.status)" class="px-2 py-1 rounded-full text-xs">
                                    {{ activity.status }}
                                </span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Быстрые действия -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-xl font-bold mb-4">Быстрые действия</h3>
                <div class="space-y-3">
                    <button class="w-full bg-blue-600 text-white py-2 px-4 rounded-lg hover:bg-blue-700 flex items-center justify-center">
                        <i class="fas fa-plus mr-2"></i> Добавить курс
                    </button>
                    <button class="w-full bg-green-600 text-white py-2 px-4 rounded-lg hover:bg-green-700 flex items-center justify-center">
                        <i class="fas fa-user-plus mr-2"></i> Добавить пользователя
                    </button>
                    <button class="w-full bg-purple-600 text-white py-2 px-4 rounded-lg hover:bg-purple-700 flex items-center justify-center">
                        <i class="fas fa-chart-bar mr-2"></i> Сформировать отчет
                    </button>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-xl font-bold mb-4">Статистика платформы</h3>
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span>Конверсия в покупку:</span>
                        <span class="font-bold">8.5%</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Средний чек:</span>
                        <span class="font-bold">12,450 ₽</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Прохождение курсов:</span>
                        <span class="font-bold">67%</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Средний рейтинг:</span>
                        <span class="font-bold">4.7/5</span>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-xl font-bold mb-4">Системная информация</h3>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <span>Версия платформы:</span>
                        <span class="font-mono">v2.4.1</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Сервер:</span>
                        <span class="font-mono">Apache/2.4</span>
                    </div>
                    <div class="flex justify-between">
                        <span>PHP:</span>
                        <span class="font-mono">8.1.12</span>
                    </div>
                    <div class="flex justify-between">
                        <span>База данных:</span>
                        <span class="font-mono">MySQL 8.0</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Пользователей онлайн:</span>
                        <span class="font-bold text-green-600">142</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="../../assets/js/admin.js"></script>
    <script>
        // Vue приложение для активностей
        Vue.createApp({
            data() {
                return {
                    activities: [
                        {
                            id: 1,
                            user: "Иван Иванов",
                            email: "ivan@mail.ru",
                            action: "Зачисление на курс",
                            course: "JavaScript PRO",
                            time: "15 мин назад",
                            status: "Успешно"
                        },
                        {
                            id: 2,
                            user: "Петр Петров",
                            email: "petr@mail.ru",
                            action: "Завершение курса",
                            course: "React & Redux",
                            time: "1 час назад",
                            status: "Успешно"
                        },
                        {
                            id: 3,
                            user: "Ольга Сидорова",
                            email: "olga@mail.ru",
                            action: "Покупка курса",
                            course: "Python Backend",
                            time: "3 часа назад",
                            status: "Оплачено"
                        },
                        {
                            id: 4,
                            user: "Алексей Смирнов",
                            email: "alex@mail.ru",
                            action: "Оставлен отзыв",
                            course: "Vue.js Продвинутый",
                            time: "5 часов назад",
                            status: "Опубликован"
                        },
                        {
                            id: 5,
                            user: "Мария Козлова",
                            email: "maria@mail.ru",
                            action: "Запрос поддержки",
                            course: "Все курсы",
                            time: "8 часов назад",
                            status: "В обработке"
                        }
                    ]
                }
            },
            methods: {
                getActionClass(action) {
                    const classes = {
                        'Зачисление на курс': 'text-blue-600',
                        'Завершение курса': 'text-green-600',
                        'Покупка курса': 'text-purple-600',
                        'Оставлен отзыв': 'text-yellow-600',
                        'Запрос поддержки': 'text-red-600'
                    };
                    return classes[action] || 'text-gray-600';
                },
                getStatusClass(status) {
                    const classes = {
                        'Успешно': 'bg-green-100 text-green-800',
                        'Оплачено': 'bg-blue-100 text-blue-800',
                        'Опубликован': 'bg-purple-100 text-purple-800',
                        'В обработке': 'bg-yellow-100 text-yellow-800'
                    };
                    return classes[status] || 'bg-gray-100 text-gray-800';
                }
            }
        }).mount('#vue-activities');

        // Инициализация графиков Chart.js
        document.addEventListener('DOMContentLoaded', function() {
            // График дохода
            const revenueCtx = document.getElementById('revenueChart').getContext('2d');
            new Chart(revenueCtx, {
                type: 'bar',
                data: {
                    labels: ['Янв', 'Фев', 'Мар', 'Апр', 'Май', 'Июн', 'Июл', 'Авг', 'Сен', 'Окт', 'Ноя', 'Дек'],
                    datasets: [{
                        label: 'Доход (тыс. ₽)',
                        data: [120, 190, 150, 210, 180, 250, 220, 300, 280, 350, 320, 400],
                        backgroundColor: 'rgba(59, 130, 246, 0.5)',
                        borderColor: 'rgb(59, 130, 246)',
                        borderWidth: 1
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

            // График распределения по курсам
            const coursesCtx = document.getElementById('coursesChart').getContext('2d');
            new Chart(coursesCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Frontend', 'Backend', 'Database', 'DevOps', 'Mobile'],
                    datasets: [{
                        data: [35, 25, 15, 10, 15],
                        backgroundColor: [
                            'rgb(59, 130, 246)',
                            'rgb(16, 185, 129)',
                            'rgb(245, 158, 11)',
                            'rgb(139, 92, 246)',
                            'rgb(239, 68, 68)'
                        ]
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });
        });
    </script>
</body>
</html>
