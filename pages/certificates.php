<?php
session_start();
require_once '../includes/auth_check.php';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Мои сертификаты - IT Academy</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/vue@3.3.4/dist/vue.global.js"></script>
</head>
<body class="bg-gray-50">
    <?php include '../includes/header.php'; ?>

    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold mb-8">Мои сертификаты</h1>
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Список сертификатов -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold">Полученные сертификаты</h2>
                        <div class="text-gray-600">Всего: <span class="font-bold text-blue-800">3</span></div>
                    </div>
                    
                    <div id="vue-certificates" class="space-y-6">
                        <div v-for="certificate in certificates" :key="certificate.id" 
                             class="border border-gray-200 rounded-lg p-6 hover:border-blue-300 transition">
                            <div class="flex items-start justify-between mb-4">
                                <div>
                                    <h3 class="text-xl font-bold">{{ certificate.course }}</h3>
                                    <p class="text-gray-600">{{ certificate.description }}</p>
                                </div>
                                <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm">
                                    Выдан: {{ certificate.date }}
                                </span>
                            </div>
                            
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-4">
                                    <div class="flex items-center">
                                        <i class="fas fa-clock text-gray-400 mr-2"></i>
                                        <span class="text-sm">{{ certificate.duration }}</span>
                                    </div>
                                    <div class="flex items-center">
                                        <i class="fas fa-star text-yellow-500 mr-2"></i>
                                        <span class="text-sm">Оценка: {{ certificate.grade }}/10</span>
                                    </div>
                                </div>
                                
                                <div class="flex space-x-2">
                                    <button class="px-4 py-2 border border-blue-600 text-blue-600 rounded-lg hover:bg-blue-50">
                                        <i class="fas fa-eye mr-2"></i> Просмотр
                                    </button>
                                    <button class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                                        <i class="fas fa-download mr-2"></i> Скачать
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Если сертификатов нет -->
                    <div v-if="certificates.length === 0" class="text-center py-12">
                        <i class="fas fa-award text-5xl text-gray-300 mb-4"></i>
                        <h3 class="text-xl font-bold mb-2">У вас пока нет сертификатов</h3>
                        <p class="text-gray-600 mb-6">Завершите курсы, чтобы получить сертификаты</p>
                        <a href="courses.php" class="inline-block px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            Перейти к курсам
                        </a>
                    </div>
                </div>
            </div>

            <!-- Информация о сертификатах -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
                    <h3 class="text-xl font-bold mb-4">О сертификатах</h3>
                    
                    <div class="space-y-4">
                        <div class="p-4 bg-blue-50 rounded-lg">
                            <h4 class="font-bold mb-2 flex items-center">
                                <i class="fas fa-shield-alt text-blue-600 mr-2"></i>
                                <span>Проверка подлинности</span>
                            </h4>
                            <p class="text-sm text-gray-600">Каждый сертификат имеет уникальный ID для проверки подлинности.</p>
                        </div>
                        
                        <div class="p-4 bg-green-50 rounded-lg">
                            <h4 class="font-bold mb-2 flex items-center">
                                <i class="fas fa-globe text-green-600 mr-2"></i>
                                <span>Международный формат</span>
                            </h4>
                            <p class="text-sm text-gray-600">Сертификаты соответствуют международным стандартам.</p>
                        </div>
                        
                        <div class="p-4 bg-purple-50 rounded-lg">
                            <h4 class="font-bold mb-2 flex items-center">
                                <i class="fas fa-briefcase text-purple-600 mr-2"></i>
                                <span>Для работодателей</span>
                            </h4>
                            <p class="text-sm text-gray-600">Добавляйте сертификаты в резюме и портфолио.</p>
                        </div>
                    </div>
                </div>
                
                <!-- Статистика -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-xl font-bold mb-4">Статистика</h3>
                    
                    <div class="space-y-4">
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Всего курсов:</span>
                            <span class="font-bold">8</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Завершено курсов:</span>
                            <span class="font-bold text-green-600">3</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Процент завершения:</span>
                            <span class="font-bold">37.5%</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Средняя оценка:</span>
                            <span class="font-bold">8.7/10</span>
                        </div>
                    </div>
                    
                    <div class="mt-6 pt-6 border-t">
                        <h4 class="font-bold mb-3">Советы для получения сертификатов:</h4>
                        <ul class="space-y-2 text-sm">
                            <li class="flex items-center">
                                <i class="fas fa-check-circle text-green-500 mr-2"></i>
                                <span>Завершайте все уроки курса</span>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check-circle text-green-500 mr-2"></i>
                                <span>Выполняйте практические задания</span>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check-circle text-green-500 mr-2"></i>
                                <span>Сдавайте финальный тест</span>
                            </li>
                        </ul>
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
                    certificates: [
                        {
                            id: 1,
                            course: "JavaScript с нуля до PRO",
                            description: "Сертификат о прохождении полного курса JavaScript",
                            date: "15.11.2023",
                            duration: "40 часов",
                            grade: "9.2",
                            certificateId: "JS-2023-001234"
                        },
                        {
                            id: 2,
                            course: "HTML & CSS для начинающих",
                            description: "Сертификат об основах веб-верстки",
                            date: "05.10.2023",
                            duration: "25 часов",
                            grade: "8.5",
                            certificateId: "HC-2023-008765"
                        },
                        {
                            id: 3,
                            course: "React & Redux 2023",
                            description: "Сертификат о современных фреймворках",
                            date: "20.09.2023",
                            duration: "35 часов",
                            grade: "8.8",
                            certificateId: "RR-2023-005432"
                        }
                    ]
                }
            }
        }).mount('#vue-certificates');
    </script>
</body>
</html>
