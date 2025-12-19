// Основные функции платформы
class OnlineCoursePlatform {
    constructor() {
        this.apiBaseUrl = '/online-courses-platform/api';
        this.userData = null;
        this.init();
    }

    init() {
        this.checkAuth();
        this.initEventListeners();
        this.loadUserData();
    }

    checkAuth() {
        const token = localStorage.getItem('auth_token');
        if (token) {
            this.validateToken(token);
        }
    }

    async validateToken(token) {
        try {
            const response = await fetch(`${this.apiBaseUrl}/auth/validate.php`, {
                headers: {
                    'Authorization': `Bearer ${token}`
                }
            });
            
            if (response.ok) {
                const data = await response.json();
                this.userData = data.user;
                this.updateUIForLoggedInUser();
            } else {
                localStorage.removeItem('auth_token');
            }
        } catch (error) {
            console.error('Token validation error:', error);
        }
    }

    updateUIForLoggedInUser() {
        const authButtons = document.querySelectorAll('.auth-buttons');
        const userMenu = document.querySelectorAll('.user-menu');
        
        authButtons.forEach(el => el.style.display = 'none');
        userMenu.forEach(el => el.style.display = 'block');
        
        if (this.userData) {
            document.querySelectorAll('.user-name').forEach(el => {
                el.textContent = this.userData.name;
            });
        }
    }

    async login(email, password) {
        try {
            const response = await fetch(`${this.apiBaseUrl}/auth/login.php`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ email, password })
            });
            
            const data = await response.json();
            
            if (data.success) {
                localStorage.setItem('auth_token', data.token);
                this.userData = data.user;
                this.updateUIForLoggedInUser();
                this.showNotification('Успешный вход!', 'success');
                
                setTimeout(() => {
                    window.location.href = data.user.role === 'admin' ? 
                        '/online-courses-platform/pages/admin/index.php' : 
                        '/online-courses-platform/pages/dashboard.php';
                }, 1000);
                
                return true;
            } else {
                this.showNotification(data.message, 'error');
                return false;
            }
        } catch (error) {
            console.error('Login error:', error);
            this.showNotification('Ошибка сервера', 'error');
            return false;
        }
    }

    async register(userData) {
        try {
            const response = await fetch(`${this.apiBaseUrl}/auth/register.php`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(userData)
            });
            
            const data = await response.json();
            
            if (data.success) {
                this.showNotification('Регистрация успешна!', 'success');
                return true;
            } else {
                this.showNotification(data.message, 'error');
                return false;
            }
        } catch (error) {
            console.error('Registration error:', error);
            this.showNotification('Ошибка сервера', 'error');
            return false;
        }
    }

    logout() {
        localStorage.removeItem('auth_token');
        this.userData = null;
        
        fetch(`${this.apiBaseUrl}/auth/logout.php`, {
            method: 'POST'
        });
        
        window.location.href = '/online-courses-platform/pages/index.php';
    }

    async loadUserData() {
        const token = localStorage.getItem('auth_token');
        if (!token) return;
        
        try {
            const response = await fetch(`${this.apiBaseUrl}/user/profile.php`, {
                headers: {
                    'Authorization': `Bearer ${token}`
                }
            });
            
            if (response.ok) {
                const data = await response.json();
                this.userData = data.user;
                this.updateUIForLoggedInUser();
            }
        } catch (error) {
            console.error('Error loading user data:', error);
        }
    }

    async enrollCourse(courseId) {
        const token = localStorage.getItem('auth_token');
        if (!token) {
            this.showNotification('Войдите в систему', 'error');
            return false;
        }
        
        try {
            const response = await fetch(`${this.apiBaseUrl}/courses/enroll.php`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Authorization': `Bearer ${token}`
                },
                body: JSON.stringify({ course_id: courseId })
            });
            
            const data = await response.json();
            
            if (data.success) {
                this.showNotification('Вы успешно записаны на курс!', 'success');
                return true;
            } else {
                this.showNotification(data.message, 'error');
                return false;
            }
        } catch (error) {
            console.error('Enrollment error:', error);
            this.showNotification('Ошибка записи на курс', 'error');
            return false;
        }
    }

    showNotification(message, type = 'info') {
        const notification = document.createElement('div');
        notification.className = `fixed top-4 right-4 px-6 py-3 rounded-lg shadow-lg z-50 transform transition-transform duration-300 translate-x-full ${this.getNotificationClass(type)}`;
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

    getNotificationClass(type) {
        switch(type) {
            case 'success':
                return 'bg-green-100 text-green-800 border border-green-200';
            case 'error':
                return 'bg-red-100 text-red-800 border border-red-200';
            case 'warning':
                return 'bg-yellow-100 text-yellow-800 border border-yellow-200';
            default:
                return 'bg-blue-100 text-blue-800 border border-blue-200';
        }
    }

    initEventListeners() {
        document.addEventListener('submit', async (e) => {
            if (e.target.id === 'login-form') {
                e.preventDefault();
                const email = e.target.querySelector('[name="email"]').value;
                const password = e.target.querySelector('[name="password"]').value;
                await this.login(email, password);
            }
            
            if (e.target.id === 'register-form') {
                e.preventDefault();
                const formData = {
                    name: e.target.querySelector('[name="name"]').value,
                    email: e.target.querySelector('[name="email"]').value,
                    password: e.target.querySelector('[name="password"]').value,
                    confirm_password: e.target.querySelector('[name="confirm_password"]').value
                };
                
                await this.register(formData);
            }
        });
        
        document.addEventListener('click', (e) => {
            if (e.target.closest('[data-action="logout"]')) {
                e.preventDefault();
                this.logout();
            }
            
            if (e.target.closest('[data-action="enroll"]')) {
                e.preventDefault();
                const courseId = e.target.closest('[data-action="enroll"]').dataset.courseId;
                this.enrollCourse(courseId);
            }
        });
    }
}

document.addEventListener('DOMContentLoaded', () => {
    window.platform = new OnlineCoursePlatform();
});

class CourseUtils {
    static formatDuration(minutes) {
        const hours = Math.floor(minutes / 60);
        const mins = minutes % 60;
        return hours > 0 ? `${hours} ч ${mins} мин` : `${mins} мин`;
    }

    static formatPrice(price) {
        return new Intl.NumberFormat('ru-RU', {
            style: 'currency',
            currency: 'RUB',
            minimumFractionDigits: 0
        }).format(price);
    }

    static calculateProgress(completed, total) {
        return total > 0 ? Math.round((completed / total) * 100) : 0;
    }
}

class VideoPlayer {
    constructor(containerId, options = {}) {
        this.container = document.getElementById(containerId);
        this.videoSrc = options.src || '';
        this.autoplay = options.autoplay || false;
        this.controls = options.controls !== false;
        this.onProgress = options.onProgress || null;
        this.onComplete = options.onComplete || null;
        
        this.init();
    }

    init() {
        this.createPlayer();
        this.setupEventListeners();
    }

    createPlayer() {
        this.player = document.createElement('video');
        this.player.className = 'w-full h-full';
        this.player.src = this.videoSrc;
        this.player.autoplay = this.autoplay;
        this.player.controls = this.controls;
        this.player.preload = 'metadata';
        
        this.container.innerHTML = '';
        this.container.appendChild(this.player);
        
        if (!this.controls) {
            this.createCustomControls();
        }
    }

    createCustomControls() {
        const controls = document.createElement('div');
        controls.className = 'video-controls flex items-center justify-center space-x-4 mt-4';
        
        const playBtn = document.createElement('button');
        playBtn.innerHTML = '<i class="fas fa-play"></i>';
        playBtn.className = 'play-btn bg-blue-600 text-white p-3 rounded-full hover:bg-blue-700';
        
        const progress = document.createElement('input');
        progress.type = 'range';
        progress.className = 'progress-slider flex-1';
        progress.min = 0;
        progress.max = 100;
        progress.value = 0;
        
        const time = document.createElement('span');
        time.className = 'time-display text-gray-600';
        time.textContent = '00:00 / 00:00';
        
        controls.appendChild(playBtn);
        controls.appendChild(progress);
        controls.appendChild(time);
        
        this.container.appendChild(controls);
        
        this.playBtn = playBtn;
        this.progressSlider = progress;
        this.timeDisplay = time;
    }

    setupEventListeners() {
        if (this.player) {
            this.player.addEventListener('timeupdate', () => {
                this.updateProgress();
            });
            
            this.player.addEventListener('ended', () => {
                if (this.onComplete) {
                    this.onComplete();
                }
            });
            
            if (this.playBtn) {
                this.playBtn.addEventListener('click', () => {
                    this.togglePlay();
                });
            }
            
            if (this.progressSlider) {
                this.progressSlider.addEventListener('input', (e) => {
                    const time = (e.target.value / 100) * this.player.duration;
                    this.player.currentTime = time;
                });
            }
        }
    }

    togglePlay() {
        if (this.player.paused) {
            this.player.play();
            this.playBtn.innerHTML = '<i class="fas fa-pause"></i>';
        } else {
            this.player.pause();
            this.playBtn.innerHTML = '<i class="fas fa-play"></i>';
        }
    }

    updateProgress() {
        if (!this.player.duration) return;
        
        const percent = (this.player.currentTime / this.player.duration) * 100;
        
        if (this.progressSlider) {
            this.progressSlider.value = percent;
        }
        
        if (this.timeDisplay) {
            const current = this.formatTime(this.player.currentTime);
            const total = this.formatTime(this.player.duration);
            this.timeDisplay.textContent = `${current} / ${total}`;
        }
        
        if (this.onProgress && percent > 0) {
            this.onProgress(percent);
        }
    }

    formatTime(seconds) {
        const mins = Math.floor(seconds / 60);
        const secs = Math.floor(seconds % 60);
        return `${mins.toString().padStart(2, '0')}:${secs.toString().padStart(2, '0')}`;
    }

    play() {
        this.player.play();
    }

    pause() {
        this.player.pause();
    }

    setSource(src) {
        this.player.src = src;
        this.player.load();
    }
}

if (typeof module !== 'undefined' && module.exports) {
    module.exports = { OnlineCoursePlatform, CourseUtils, VideoPlayer };
}
