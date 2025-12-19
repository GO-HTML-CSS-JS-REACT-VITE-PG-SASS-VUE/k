<?php
session_start();
require_once '../../includes/admin_check.php';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Управление пользователями - IT Academy Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../../assets/css/admin.css">
    <script src="https://cdn.jsdelivr.net/npm/vue@3.3.4/dist/vue.global.js"></script>
</head>
<body class="bg-gray-100">
    <?php include '../../includes/admin_nav.php'; ?>

    <div class="admin-content">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold">Управление пользователями</h1>
            <button class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 flex items-center">
                <i class="fas fa-user-plus mr-2"></i> Добавить пользователя
            </button>
        </div>

        <!-- Фильтры и поиск -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-gray-700 mb-2">Поиск</label>
                    <input type="text" placeholder="Имя или email..." 
                           class="w-full px-4 py-2 border rounded-lg">
                </div>
                <div>
                    <label class="block text-gray-700 mb-2">Роль</label>
                    <select class="w-full px-4 py-2 border rounded-lg">
                        <option value="">Все роли</option>
                        <option value="student">Студент</option>
                        <option value="instructor">Преподаватель</option>
                        <option value="admin">Администратор</option>
                    </select>
                </div>
                <div>
                    <label class="block text-gray-700 mb-2">Статус</label>
                    <select class="w-full px-4 py-2 border rounded-lg">
                        <option value="">Все статусы</option>
                        <option value="active">Активные</option>
                        <option value="blocked">Заблокированные</option>
                    </select>
                </div>
                <div class="flex items-end">
                    <button class="w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Применить
                    </button>
                </div>
            </div>
        </div>

        <!-- Таблица пользователей -->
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
                            <th class="py-3 px-6 text-left">Пользователь</th>
                            <th class="py-3 px-6 text-left">Роль</th>
                            <th class="py-3 px-6 text-left">Курсы</th>
                            <th class="py-3 px-6 text-left">Прогресс</th>
                            <th class="py-3 px-6 text-left">Статус</th>
                            <th class="py-3 px-6 text-left">Дата регистрации</th>
                            <th class="py-3 px-6 text-left">Действия</th>
                        </tr>
                    </thead>
                    <tbody id="vue-users">
                        <tr v-for="user in users" :key="user.id" class="border-t hover:bg-gray-50">
                            <td class="py-4 px-6">
                                <input type="checkbox" class="form-checkbox">
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                                        <i class="fas fa-user text-blue-600"></i>
                                    </div>
                                    <div>
                                        <div class="font-medium">{{ user.name }}</div>
                                        <div class="text-sm text-gray-500">{{ user.email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <span :class="user.roleClass" class="px-3 py-1 rounded-full text-sm">
                                    {{ user.role }}
                                </span>
                            </td>
                            <td class="py-4 px-6">{{ user.courses }}</td>
                            <td class="py-4 px-6">
                                <div class="flex items-center">
                                    <div class="w-24 bg-gray-200 rounded-full h-2 mr-3">
                                        <div class="bg-blue-600 h-2 rounded-full" 
                                             :style="{ width: user.progress + '%' }"></div>
                                    </div>
                                    <span>{{ user.progress }}%</span>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <span :class="user.statusClass" class="px-3 py-1 rounded-full text-sm">
                                    {{ user.status }}
                                </span>
                            </td>
                            <td class="py-4 px-6">{{ user.registered }}</td>
                            <td class="py-4 px-6">
                                <div class="flex space-x-2">
                                    <button class="text-blue-600 hover:text-blue-800">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="text-red-600 hover:text-red-800">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                    <button class="text-green-600 hover:text-green-800">
                                        <i class="fas fa-envelope"></i>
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
                    Показано 1-10 из 256 пользователей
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
                    users: [
                        {
                            id: 1,
                            name: "Иван Иванов",
                            email: "ivan@mail.ru",
                            role: "Студент",
                            roleClass: "bg-blue-100 text-blue-800",
                            courses: 5,
                            progress: 65,
                            status: "Активный",
                            statusClass: "bg-green-100 text-green-800",
                            registered: "15.10.2023"
                        },
                        {
                            id: 2,
                            name: "Петр Петров",
                            email: "petr@mail.ru",
                            role: "Преподаватель",
                            roleClass: "bg-purple-100 text-purple-800",
                            courses: 3,
                            progress: 0,
                            status: "Активный",
                            statusClass: "bg-green-100 text-green-800",
                            registered: "10.09.2023"
                        },
                        {
                            id: 3,
                            name: "Анна Сидорова",
                            email: "anna@mail.ru",
                            role: "Студент",
                            roleClass: "bg-blue-100 text-blue-800",
                            courses: 8,
                            progress: 42,
                            status: "Активный",
                            statusClass: "bg-green-100 text-green-800",
                            registered: "25.11.2023"
                        },
                        {
                            id: 4,
                            name: "Сергей Смирнов",
                            email: "sergey@mail.ru",
                            role: "Администратор",
                            roleClass: "bg-red-100 text-red-800",
                            courses: 12,
                            progress: 0,
                            status: "Активный",
                            statusClass: "bg-green-100 text-green-800",
                            registered: "01.08.2023"
                        },
                        {
                            id: 5,
                            name: "Ольга Козлова",
                            email: "olga@mail.ru",
                            role: "Студент",
                            roleClass: "bg-blue-100 text-blue-800",
                            courses: 3,
                            progress: 90,
                            status: "Заблокирован",
                            statusClass: "bg-red-100 text-red-800",
                            registered: "05.11.2023"
                        }
                    ]
                }
            }
        }).mount('#vue-users');
    </script>
</body>
</html>
