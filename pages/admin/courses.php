<?php
session_start();
require_once '../../includes/admin_check.php';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Управление курсами - IT Academy Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../../assets/css/admin.css">
    <script src="https://cdn.jsdelivr.net/npm/vue@3.3.4/dist/vue.global.js"></script>
</head>
<body class="bg-gray-100">
    <?php include '../../includes/admin_nav.php'; ?>

    <div class="admin-content">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold">Управление курсами</h1>
            <button class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 flex items-center">
                <i class="fas fa-plus mr-2"></i> Добавить курс
            </button>
        </div>

        <!-- Фильтры и поиск -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-gray-700 mb-2">Поиск</label>
                    <input type="text" placeholder="Название курса..." 
                           class="w-full px-4 py-2 border rounded-lg">
                </div>
                <div>
                    <label class="block text-gray-700 mb-2">Категория</label>
                    <select class="w-full px-4 py-2 border rounded-lg">
                        <option value="">Все категории</option>
                        <option value="frontend">Frontend</option>
                        <option value="backend">Backend</option>
                        <option value="database">Database</option>
                        <option value="devops">DevOps</option>
                    </select>
                </div>
                <div>
                    <label class="block text-gray-700 mb-2">Статус</label>
                    <select class="w-full px-4 py-2 border rounded-lg">
                        <option value="">Все статусы</option>
                        <option value="published">Опубликованные</option>
                        <option value="draft">Черновики</option>
                    </select>
                </div>
                <div class="flex items-end">
                    <button class="w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Применить
                    </button>
                </div>
            </div>
        </div>

        <!-- Таблица курсов -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="py-3 px-6 text-left">
                                <label class="flex items-center">
                                    <input type="checkbox" class="form-checkbox">
                                </label>
                            </th>
                            <th class="py-3 px-6 text-left">Курс</th>
                            <th class="py-3 px-6 text-left">Категория</th>
                            <th class="py-3 px-6 text-left">Студенты</th>
                            <th class="py-3 px-6 text-left">Рейтинг</th>
                            <th class="py-3 px-6 text-left">Доход</th>
                            <th class="py-3 px-6 text-left">Статус</th>
                            <th class="py-3 px-6 text-left">Действия</th>
                        </tr>
                    </thead>
                    <tbody id="vue-courses">
                        <tr v-for="course in courses" :key="course.id" class="border-t hover:bg-gray-50">
                            <td class="py-4 px-6">
                                <input type="checkbox" class="form-checkbox">
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center">
                                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                                        <i :class="course.icon" class="text-blue-600"></i>
                                    </div>
                                    <div>
                                        <div class="font-medium">{{ course.title }}</div>
                                        <div class="text-sm text-gray-500">{{ course.instructor }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <span class="px-3 py-1 bg-gray-100 text-gray-800 rounded-full text-sm">
                                    {{ course.category }}
                                </span>
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center">
                                    <i class="fas fa-users text-gray-400 mr-2"></i>
                                    <span>{{ course.students }}</span>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center">
                                    <i class="fas fa-star text-yellow-500 mr-2"></i>
                                    <span>{{ course.rating }}</span>
                                    <span class="text-gray-500 text-sm ml-1">({{ course.reviews }})</span>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="font-medium">{{ course.revenue }}</div>
                            </td>
                            <td class="py-4 px-6">
                                <span :class="course.statusClass" class="px-3 py-1 rounded-full text-sm">
                                    {{ course.status }}
                                </span>
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex space-x-2">
                                    <button class="text-blue-600 hover:text-blue-800">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="text-green-600 hover:text-green-800">
                                        <i class="fas fa-chart-line"></i>
                                    </button>
                                    <button class="text-red-600 hover:text-red-800">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            
            <!-- Пагинация -->
            <div class="flex justify-between items-center p-6 border-t">
                <div class="text-gray-600">
                    Показано 1-10 из 48 курсов
                </div>
                <div class="flex items-center space-x-2">
                    <button class="w-10 h-10 flex items-center justify-center border rounded-lg hover:bg-gray-100">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <button class="w-10 h-10 flex items-center justify-center bg-blue-600 text-white rounded-lg">1</button>
                    <button class="w-10 h-10 flex items-center justify-center border rounded-lg hover:bg-gray-100">2</button>
                    <button class="w-10 h-10 flex items-center justify-center border rounded-lg hover:bg-gray-100">3</button>
                    <button class="w-10 h-10 flex items-center justify-center border rounded-lg hover:bg-gray-100">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="../../assets/js/admin.js"></script>
    <script>
        Vue.createApp({
            data() {
                return {
                    courses: [
                        {
                            id: 1,
                            title: "JavaScript с нуля",
                            instructor: "Иван Петров",
                            icon: "fab fa-js",
                            category: "Frontend",
                            students: "1,250",
                            rating: "4.8",
                            reviews: "320",
                            revenue: "1,874,250 ₽",
                            status: "Опубликован",
                            statusClass: "bg-green-100 text-green-800"
                        },
                        {
                            id: 2,
                            title: "Python Django",
                            instructor: "Анна Сидорова",
                            icon: "fab fa-python",
                            category: "Backend",
                            students: "890",
                            rating: "4.7",
                            reviews: "215",
                            revenue: "1,334,120 ₽",
                            status: "Опубликован",
                            statusClass: "bg-green-100 text-green-800"
                        },
                        {
                            id: 3,
                            title: "React & Redux",
                            instructor: "Петр Иванов",
                            icon: "fab fa-react",
                            category: "Frontend",
                            students: "1,120",
                            rating: "4.9",
                            reviews: "285",
                            revenue: "1,680,000 ₽",
                            status: "Черновик",
                            statusClass: "bg-yellow-100 text-yellow-800"
                        },
                        {
                            id: 4,
                            title: "DevOps практики",
                            instructor: "Сергей Смирнов",
                            icon: "fas fa-server",
                            category: "DevOps",
                            students: "540",
                            rating: "4.6",
                            reviews: "120",
                            revenue: "810,000 ₽",
                            status: "Опубликован",
                            statusClass: "bg-green-100 text-green-800"
                        },
                        {
                            id: 5,
                            title: "Базы данных SQL",
                            instructor: "Ольга Козлова",
                            icon: "fas fa-database",
                            category: "Database",
                            students: "760",
                            rating: "4.5",
                            reviews: "185",
                            revenue: "1,140,000 ₽",
                            status: "Опубликован",
                            statusClass: "bg-green-100 text-green-800"
                        }
                    ]
                }
            }
        }).mount('#vue-courses');
    </script>
</body>
</html>
