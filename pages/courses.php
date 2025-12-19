<?php
session_start();
require_once '../includes/config.php';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Курсы - IT Academy</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/vue@3.3.4/dist/vue.global.js"></script>
</head>
<body class="bg-gray-50">
    <?php include '../includes/header.php'; ?>

    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold mb-8">Все курсы</h1>
        
        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Фильтры -->
            <div class="lg:w-1/4">
                <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
                    <h3 class="text-xl font-bold mb-4">Фильтры</h3>
                    
                    <div class="mb-6">
                        <h4 class="font-bold mb-2">Категории</h4>
                        <div class="space-y-2">
                            <label class="flex items-center">
                                <input type="checkbox" class="form-checkbox" checked>
                                <span class="ml-2">Все</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" class="form-checkbox">
                                <span class="ml-2">Frontend</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" class="form-checkbox">
                                <span class="ml-2">Backend</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" class="form-checkbox">
                                <span class="ml-2">Database</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" class="form-checkbox">
                                <span class="ml-2">DevOps</span>
                            </label>
                        </div>
                    </div>
                    
                    <div class="mb-6">
                        <h4 class="font-bold mb-2">Уровень</h4>
                        <div class="space-y-2">
                            <label class="flex items-center">
                                <input type="checkbox" class="form-checkbox" checked>
                                <span class="ml-2">Все уровни</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" class="form-checkbox">
                                <span class="ml-2">Начальный</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" class="form-checkbox">
                                <span class="ml-2">Средний</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" class="form-checkbox">
                                <span class="ml-2">Продвинутый</span>
                            </label>
                        </div>
                    </div>
                    
                    <div class="mb-6">
                        <h4 class="font-bold mb-2">Цена</h4>
                        <div class="space-y-2">
                            <label class="flex items-center">
                                <input type="radio" name="price" class="form-radio" checked>
                                <span class="ml-2">Все</span>
                            </label>
                            <label class="flex items-center">
                                <input type="radio" name="price" class="form-radio">
                                <span class="ml-2">Бесплатные</span>
                            </label>
                            <label class="flex items-center">
                                <input type="radio" name="price" class="form-radio">
                                <span class="ml-2">Платные</span>
                            </label>
                        </div>
                    </div>
                    
                    <button class="w-full bg-blue-600 text-white py-2 px-4 rounded-lg hover:bg-blue-700">
                        Применить фильтры
                    </button>
                </div>
            </div>

            <!-- Список курсов -->
            <div class="lg:w-3/4">
                <div class="flex flex-col md:flex-row justify-between items-center mb-6">
                    <div class="relative w-full md:w-64 mb-4 md:mb-0">
                        <input type="text" placeholder="Поиск курсов..." 
                               class="w-full pl-10 pr-4 py-2 border rounded-lg">
                        <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                    </div>
                    
                    <div class="flex space-x-2">
                        <select class="border rounded-lg px-3 py-2">
                            <option>Сначала новые</option>
                            <option>Сначала популярные</option>
                            <option>Сначала дешевые</option>
                            <option>Сначала дорогие</option>
                        </select>
                    </div>
                </div>
                
                <div id="vue-courses" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div v-for="course in courses" :key="course.id" 
                         class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition">
                        <div class="h-48 bg-gradient-to-r from-blue-500 to-indigo-600 flex items-center justify-center">
                            <i :class="course.icon" class="text-6xl text-white"></i>
                        </div>
                        <div class="p-6">
                            <div class="flex justify-between items-start mb-3">
                                <h3 class="text-xl font-bold">{{ course.title }}</h3>
                                <span :class="course.levelClass" class="px-2 py-1 rounded-full text-xs">
                                    {{ course.level }}
                                </span>
                            </div>
                            <p class="text-gray-600 text-sm mb-4">{{ course.description }}</p>
                            
                            <div class="flex items-center justify-between mb-4">
                                <div class="flex items-center space-x-4">
                                    <div class="flex items-center">
                                        <i class="fas fa-clock text-gray-400 mr-1"></i>
                                        <span class="text-sm">{{ course.duration }}</span>
                                    </div>
                                    <div class="flex items-center">
                                        <i class="fas fa-users text-gray-400 mr-1"></i>
                                        <span class="text-sm">{{ course.students }}</span>
                                    </div>
                                </div>
                                <div class="text-lg font-bold text-blue-800">{{ course.price }}</div>
                            </div>
                            
                            <div class="flex justify-between items-center">
                                <div class="flex items-center">
                                    <i class="fas fa-star text-yellow-500 mr-1"></i>
                                    <span class="font-medium">{{ course.rating }}</span>
                                    <span class="text-gray-500 text-sm ml-1">({{ course.reviews }})</span>
                                </div>
                                <a :href="'course.php?id=' + course.id" 
                                   class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 text-sm">
                                    Подробнее
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Пагинация -->
                <div class="flex justify-center mt-8">
                    <nav class="flex items-center space-x-2">
                        <button class="w-10 h-10 flex items-center justify-center border rounded-lg hover:bg-gray-100">
                            <i class="fas fa-chevron-left"></i>
                        </button>
                        <button class="w-10 h-10 flex items-center justify-center bg-blue-600 text-white rounded-lg">1</button>
                        <button class="w-10 h-10 flex items-center justify-center border rounded-lg hover:bg-gray-100">2</button>
                        <button class="w-10 h-10 flex items-center justify-center border rounded-lg hover:bg-gray-100">3</button>
                        <button class="w-10 h-10 flex items-center justify-center border rounded-lg hover:bg-gray-100">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>

    <script>
        Vue.createApp({
            data() {
                return {
                    courses: [
                        {
                            id: 1,
                            title: "JavaScript с нуля",
                            description: "Изучите основы JavaScript для веб-разработки",
                            icon: "fab fa-js",
                            duration: "40ч",
                            students: "1,250",
                            price: "14,990 ₽",
                            rating: "4.8",
                            reviews: "320",
                            level: "Начальный",
                            levelClass: "bg-green-100 text-green-800"
                        },
                        {
                            id: 2,
                            title: "React & Redux",
                            description: "Создание современных SPA приложений",
                            icon: "fab fa-react",
                            duration: "35ч",
                            students: "980",
                            price: "17,990 ₽",
                            rating: "4.9",
                            reviews: "215",
                            level: "Средний",
                            levelClass: "bg-blue-100 text-blue-800"
                        },
                        {
                            id: 3,
                            title: "Python Django",
                            description: "Backend разработка на Python и Django",
                            icon: "fab fa-python",
                            duration: "50ч",
                            students: "750",
                            price: "19,990 ₽",
                            rating: "4.7",
                            reviews: "180",
                            level: "Продвинутый",
                            levelClass: "bg-red-100 text-red-800"
                        },
                        {
                            id: 4,
                            title: "Vue.js 3",
                            description: "Современный фреймворк для фронтенда",
                            icon: "fab fa-vuejs",
                            duration: "30ч",
                            students: "620",
                            price: "15,990 ₽",
                            rating: "4.9",
                            reviews: "150",
                            level: "Средний",
                            levelClass: "bg-blue-100 text-blue-800"
                        },
                        {
                            id: 5,
                            title: "Node.js Express",
                            description: "Создание REST API на Node.js",
                            icon: "fab fa-node-js",
                            duration: "45ч",
                            students: "890",
                            price: "18,990 ₽",
                            rating: "4.6",
                            reviews: "240",
                            level: "Продвинутый",
                            levelClass: "bg-red-100 text-red-800"
                        },
                        {
                            id: 6,
                            title: "HTML & CSS",
                            description: "Основы верстки для начинающих",
                            icon: "fab fa-html5",
                            duration: "25ч",
                            students: "2,100",
                            price: "9,990 ₽",
                            rating: "4.5",
                            reviews: "410",
                            level: "Начальный",
                            levelClass: "bg-green-100 text-green-800"
                        }
                    ]
                }
            }
        }).mount('#vue-courses');
    </script>
</body>
</html>
