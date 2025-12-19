// Админ JavaScript
class AdminDashboard {
    constructor() {
        this.apiBaseUrl = '/online-courses-platform/api';
        this.init();
    }

    init() {
        this.loadStats();
        this.initEventListeners();
    }

    async loadStats() {
        try {
            const response = await fetch(`${this.apiBaseUrl}/admin/stats.php`);
            const data = await response.json();
            
            if (data.success) {
                this.updateDashboard(data.data);
            }
        } catch (error) {
            console.error('Error loading stats:', error);
        }
    }

    updateDashboard(stats) {
        // Обновление счетчиков
        if (stats.users) {
            document.querySelectorAll('.stat-total-users').forEach(el => {
                el.textContent = stats.users.total_users.toLocaleString();
            });
            
            document.querySelectorAll('.stat-new-users').forEach(el => {
                el.textContent = stats.users.new_users_30d.toLocaleString();
            });
        }
        
        if (stats.courses) {
            document.querySelectorAll('.stat-total-courses').forEach(el => {
                el.textContent = stats.courses.total_courses.toLocaleString();
            });
        }
        
        if (stats.revenue) {
            document.querySelectorAll('.stat-total-revenue').forEach(el => {
                el.textContent = this.formatCurrency(stats.revenue.total_revenue);
            });
        }
    }

    formatCurrency(amount) {
        return new Intl.NumberFormat('ru-RU', {
            style: 'currency',
            currency: 'RUB',
            minimumFractionDigits: 0,
            maximumFractionDigits: 0
        }).format(amount);
    }

    initEventListeners() {
        // Кнопка добавления курса
        const addCourseBtn = document.querySelector('[data-action="add-course"]');
        if (addCourseBtn) {
            addCourseBtn.addEventListener('click', () => {
                this.openAddCourseModal();
            });
        }

        // Кнопка добавления пользователя
        const addUserBtn = document.querySelector('[data-action="add-user"]');
        if (addUserBtn) {
            addUserBtn.addEventListener('click', () => {
                this.openAddUserModal();
            });
        }

        // Кнопка генерации отчета
        const generateReportBtn = document.querySelector('[data-action="generate-report"]');
        if (generateReportBtn) {
            generateReportBtn.addEventListener('click', () => {
                this.generateReport();
            });
        }
    }

    openAddCourseModal() {
        const modal = document.createElement('div');
        modal.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50';
        modal.innerHTML = `
            <div class="bg-white rounded-xl p-8 max-w-2xl w-full mx-4">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-2xl font-bold">Добавить курс</h3>
                    <button class="close-modal text-gray-500 hover:text-gray-700">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                <form id="add-course-form">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-gray-700 mb-2">Название курса</label>
                            <input type="text" name="title" class="w-full px-4 py-2 border rounded-lg" required>
                        </div>
                        <div>
                            <label class="block text-gray-700 mb-2">Категория</label>
                            <select name="category" class="w-full px-4 py-2 border rounded-lg" required>
                                <option value="">Выберите категорию</option>
                                <option value="1">Frontend</option>
                                <option value="2">Backend</option>
                                <option value="3">Database</option>
                                <option value="4">DevOps</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 mb-2">Описание</label>
                        <textarea name="description" rows="4" class="w-full px-4 py-2 border rounded-lg" required></textarea>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                        <div>
                            <label class="block text-gray-700 mb-2">Цена (₽)</label>
                            <input type="number" name="price" class="w-full px-4 py-2 border rounded-lg" required>
                        </div>
                        <div>
                            <label class="block text-gray-700 mb-2">Уровень</label>
                            <select name="level" class="w-full px-4 py-2 border rounded-lg" required>
                                <option value="beginner">Начальный</option>
                                <option value="intermediate">Средний</option>
                                <option value="advanced">Продвинутый</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-gray-700 mb-2">Длительность (часы)</label>
                            <input type="number" name="duration" class="w-full px-4 py-2 border rounded-lg" required>
                        </div>
                    </div>
                    <div class="flex justify-end space-x-4">
                        <button type="button" class="close-modal px-6 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">
                            Отмена
                        </button>
                        <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            Сохранить
                        </button>
                    </div>
                </form>
            </div>
        `;

        document.body.appendChild(modal);

        // Закрытие модального окна
        modal.querySelector('.close-modal').addEventListener('click', () => {
            document.body.removeChild(modal);
        });

        // Отправка формы
        modal.querySelector('#add-course-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(e.target);
            const data = Object.fromEntries(formData.entries());

            try {
                const response = await fetch(`${this.apiBaseUrl}/admin/courses_manage.php`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(data)
                });

                const result = await response.json();

                if (result.success) {
                    this.showNotification('Курс успешно добавлен', 'success');
                    document.body.removeChild(modal);
                    this.loadStats(); // Обновляем статистику
                } else {
                    this.showNotification(result.message, 'error');
                }
            } catch (error) {
                console.error('Error adding course:', error);
                this.showNotification('Ошибка при добавлении курса', 'error');
            }
        });
    }

    openAddUserModal() {
        const modal = document.createElement('div');
        modal.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50';
        modal.innerHTML = `
            <div class="bg-white rounded-xl p-8 max-w-md w-full mx-4">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-2xl font-bold">Добавить пользователя</h3>
                    <button class="close-modal text-gray-500 hover:text-gray-700">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                <form id="add-user-form">
                    <div class="mb-4">
                        <label class="block text-gray-700 mb-2">Имя</label>
                        <input type="text" name="name" class="w-full px-4 py-2 border rounded-lg" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 mb-2">Email</label>
                        <input type="email" name="email" class="w-full px-4 py-2 border rounded-lg" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 mb-2">Пароль</label>
                        <input type="password" name="password" class="w-full px-4 py-2 border rounded-lg" required>
                    </div>
                    <div class="mb-6">
                        <label class="block text-gray-700 mb-2">Роль</label>
                        <select name="role" class="w-full px-4 py-2 border rounded-lg" required>
                            <option value="student">Студент</option>
                            <option value="instructor">Преподаватель</option>
                            <option value="admin">Администратор</option>
                        </select>
                    </div>
                    <div class="flex justify-end space-x-4">
                        <button type="button" class="close-modal px-6 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">
                            Отмена
                        </button>
                        <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            Сохранить
                        </button>
                    </div>
                </form>
            </div>
        `;

        document.body.appendChild(modal);

        // Закрытие модального окна
        modal.querySelector('.close-modal').addEventListener('click', () => {
            document.body.removeChild(modal);
        });

        // Отправка формы
        modal.querySelector('#add-user-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(e.target);
            const data = Object.fromEntries(formData.entries());

            try {
                const response = await fetch(`${this.apiBaseUrl}/admin/users.php`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(data)
                });

                const result = await response.json();

                if (result.success) {
                    this.showNotification('Пользователь успешно добавлен', 'success');
                    document.body.removeChild(modal);
                    this.loadStats(); // Обновляем статистику
                } else {
                    this.showNotification(result.message, 'error');
                }
            } catch (error) {
                console.error('Error adding user:', error);
                this.showNotification('Ошибка при добавлении пользователя', 'error');
            }
        });
    }

    async generateReport() {
        try {
            const response = await fetch(`${this.apiBaseUrl}/admin/analytics.php?type=report`);
            const data = await response.json();

            if (data.success) {
                // Создаем и скачиваем CSV файл
                this.downloadCSV(data.data, 'report.csv');
                this.showNotification('Отчет успешно сгенерирован', 'success');
            } else {
                this.showNotification(data.message, 'error');
            }
        } catch (error) {
            console.error('Error generating report:', error);
            this.showNotification('Ошибка при генерации отчета', 'error');
        }
    }

    downloadCSV(data, filename) {
        const csv = this.convertToCSV(data);
        const blob = new Blob([csv], { type: 'text/csv' });
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = filename;
        a.click();
        window.URL.revokeObjectURL(url);
    }

    convertToCSV(data) {
        if (!data || data.length === 0) return '';
        
        const headers = Object.keys(data[0]);
        const rows = data.map(row => 
            headers.map(header => {
                const value = row[header];
                // Экранируем кавычки и запятые
                if (typeof value === 'string' && (value.includes(',') || value.includes('"'))) {
                    return `"${value.replace(/"/g, '""')}"`;
                }
                return value;
            }).join(',')
        );
        
        return [headers.join(','), ...rows].join('\n');
    }

    showNotification(message, type = 'info') {
        const notification = document.createElement('div');
        notification.className = `fixed top-4 right-4 px-6 py-3 rounded-lg shadow-lg z-50 transform transition-transform duration-300 translate-x-full ${
            type === 'success' ? 'bg-green-100 text-green-800 border border-green-200' :
            type === 'error' ? 'bg-red-100 text-red-800 border border-red-200' :
            type === 'warning' ? 'bg-yellow-100 text-yellow-800 border border-yellow-200' :
            'bg-blue-100 text-blue-800 border border-blue-200'
        }`;
        notification.textContent = message;
        
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.classList.remove('translate-x-full');
        }, 10);
        
        setTimeout(() => {
            notification.classList.add('translate-x-full');
            setTimeout(() => {
                document.body.removeChild(notification);
            }, 300);
        }, 5000);
    }
}

// Инициализация при загрузке страницы
document.addEventListener('DOMContentLoaded', () => {
    window.adminDashboard = new AdminDashboard();
});
