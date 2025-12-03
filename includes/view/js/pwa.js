(function() {
    var deferredPrompt = null;
    var bannerEl = null;
    var iosModalEl = null;
    var iosOverlayEl = null;
    
    // ===== ANALYTICS: Device Info Collection =====
    var deviceId = getOrCreateDeviceId();
    var deviceInfo = collectDeviceInfo();
    
    function getOrCreateDeviceId() {
        var id = localStorage.getItem('pwa_device_id');
        if (!id) {
            id = 'dev_' + Date.now().toString(36) + '_' + Math.random().toString(36).substr(2, 9);
            localStorage.setItem('pwa_device_id', id);
        }
        return id;
    }
    
    function collectDeviceInfo() {
        var ua = navigator.userAgent || '';
        var info = {
            device_id: deviceId,
            user_agent: ua,
            screen_width: window.screen.width,
            screen_height: window.screen.height,
            language: navigator.language || navigator.userLanguage,
            timezone: Intl.DateTimeFormat().resolvedOptions().timeZone,
            referrer: document.referrer,
            page_url: window.location.href
        };
        
        // Detect platform
        if (/iPad|iPhone|iPod/.test(ua)) {
            info.platform = 'iOS';
            info.device_type = /iPad/.test(ua) ? 'tablet' : 'mobile';
        } else if (/Android/.test(ua)) {
            info.platform = 'Android';
            info.device_type = /Mobile/.test(ua) ? 'mobile' : 'tablet';
        } else if (/Windows/.test(ua)) {
            info.platform = 'Windows';
            info.device_type = 'desktop';
        } else if (/Mac OS X/.test(ua)) {
            info.platform = navigator.maxTouchPoints > 1 ? 'iOS' : 'macOS';
            info.device_type = navigator.maxTouchPoints > 1 ? 'tablet' : 'desktop';
        } else if (/Linux/.test(ua)) {
            info.platform = 'Linux';
            info.device_type = 'desktop';
        } else {
            info.platform = 'Unknown';
            info.device_type = 'unknown';
        }
        
        // Detect browser
        if (/Edg\//.test(ua)) {
            info.browser = 'Edge';
            info.browser_version = (ua.match(/Edg\/(\d+)/) || [])[1];
        } else if (/Chrome\//.test(ua) && !/Chromium/.test(ua)) {
            info.browser = 'Chrome';
            info.browser_version = (ua.match(/Chrome\/(\d+)/) || [])[1];
        } else if (/Safari\//.test(ua) && !/Chrome/.test(ua)) {
            info.browser = 'Safari';
            info.browser_version = (ua.match(/Version\/(\d+)/) || [])[1];
        } else if (/Firefox\//.test(ua)) {
            info.browser = 'Firefox';
            info.browser_version = (ua.match(/Firefox\/(\d+)/) || [])[1];
        } else {
            info.browser = 'Other';
        }
        
        // Detect OS version
        if (info.platform === 'iOS') {
            var match = ua.match(/OS (\d+)[_.](\d+)/);
            if (match) info.os_version = match[1] + '.' + match[2];
            info.os_name = 'iOS';
        } else if (info.platform === 'Android') {
            var match = ua.match(/Android (\d+\.?\d*)/);
            if (match) info.os_version = match[1];
            info.os_name = 'Android';
        } else if (info.platform === 'Windows') {
            if (/Windows NT 10/.test(ua)) info.os_version = '10/11';
            else if (/Windows NT 6.3/.test(ua)) info.os_version = '8.1';
            else if (/Windows NT 6.2/.test(ua)) info.os_version = '8';
            info.os_name = 'Windows';
        } else if (info.platform === 'macOS') {
            var match = ua.match(/Mac OS X (\d+)[_.](\d+)/);
            if (match) info.os_version = match[1] + '.' + match[2];
            info.os_name = 'macOS';
        }
        
        // Detect device model (rough)
        if (/iPhone/.test(ua)) info.device_model = 'iPhone';
        else if (/iPad/.test(ua)) info.device_model = 'iPad';
        else if (/SM-/.test(ua)) info.device_model = 'Samsung';
        else if (/Pixel/.test(ua)) info.device_model = 'Google Pixel';
        else if (/Xiaomi|Redmi|POCO/.test(ua)) info.device_model = 'Xiaomi';
        else if (/HUAWEI|Honor/.test(ua)) info.device_model = 'Huawei';
        
        return info;
    }
    
    function sendAnalytics(endpoint, data) {
        try {
            var xhr = new XMLHttpRequest();
            xhr.open('POST', '/pwa-analytics/api/' + endpoint, true);
            xhr.setRequestHeader('Content-Type', 'application/json');
            xhr.send(JSON.stringify(data));
        } catch (e) {
            console.log('PWA Analytics error:', e);
        }
    }
    
    function trackInstall(source) {
        var data = Object.assign({}, deviceInfo, { install_source: source });
        sendAnalytics('install', data);
        console.log('PWA Analytics: Install tracked', source);
    }
    
    function trackPing() {
        sendAnalytics('ping', {
            device_id: deviceId,
            page_url: window.location.href
        });
    }
    // ===== END ANALYTICS =====
    
    // Улучшенное определение iOS (Safari не поддерживает beforeinstallprompt)
    var isIOS = (function() {
        var ua = navigator.userAgent || '';
        var platform = navigator.platform || '';
        
        // Проверяем iOS устройства
        if (/iPad|iPhone|iPod/.test(ua)) return true;
        
        // iPad на iOS 13+ представляется как Mac
        if (platform === 'MacIntel' && navigator.maxTouchPoints > 1) return true;
        
        return false;
    })();
    
    // Проверяем, запущено ли как standalone приложение
    var isStandalone = window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone === true;

    // Если standalone - отправляем пинг активности
    if (isStandalone) {
        console.log('PWA: Работает в standalone режиме');
        trackPing();
        return;
    }

    // Регистрация Service Worker с обработкой ошибок
    if ('serviceWorker' in navigator) {
        navigator.serviceWorker.register('/service-worker.js')
            .then(function(registration) {
                console.log('PWA: Service Worker зарегистрирован:', registration.scope);
            })
            .catch(function(error) {
                console.error('PWA: Ошибка регистрации Service Worker:', error);
            });
    }

    function init() {
        createBanner();
        if (isIOS) createIOSModal();

        // Слушаем событие beforeinstallprompt (работает только на Android/Chrome)
        window.addEventListener('beforeinstallprompt', function(e) {
            // Предотвращаем автоматический показ браузерного баннера
            e.preventDefault();
            // Сохраняем событие для использования позже
            deferredPrompt = e;
            console.log('PWA: beforeinstallprompt сработал');
            
            // Показываем наш кастомный баннер
            if (!localStorage.getItem('pwa_banner_dismissed')) {
                showBanner();
            }
        });

        // Слушаем успешную установку
        window.addEventListener('appinstalled', function() {
            console.log('PWA: Приложение установлено');
            localStorage.setItem('pwa_installed', 'true');
            trackInstall('browser');
            deferredPrompt = null;
            hideBanner();
        });

        // Для iOS показываем баннер с задержкой (beforeinstallprompt не поддерживается)
        if (isIOS && !localStorage.getItem('pwa_banner_dismissed') && !localStorage.getItem('pwa_installed')) {
            setTimeout(showBanner, 3000);
        }
    }

    function createBanner() {
        var div = document.createElement('div');
        div.className = 'pwa-install-banner';
        div.id = 'pwa-install-banner';
        div.innerHTML = '<div class="pwa-install-banner__close" onclick="PWA.closeBanner()"><svg viewBox="0 0 24 24"><path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/></svg></div><div class="pwa-install-banner__content"><button class="pwa-install-banner__button" onclick="PWA.install()"><svg viewBox="0 0 24 24"><path d="M19 9h-4V3H9v6H5l7 7 7-7zM5 18v2h14v-2H5z"/></svg>Установить приложение</button></div><div class="pwa-install-banner__logo"><img src="/images/pwa/icon-192x192.png" alt="KF Samara"></div>';
        document.body.appendChild(div);
        bannerEl = div;
    }

    function createIOSModal() {
        var overlay = document.createElement('div');
        overlay.className = 'pwa-ios-overlay';
        overlay.onclick = closeIOSModal;
        document.body.appendChild(overlay);
        iosOverlayEl = overlay;

        var modal = document.createElement('div');
        modal.className = 'pwa-ios-modal';
        modal.innerHTML = '<div class="pwa-ios-modal__header"><div class="pwa-ios-modal__close" onclick="PWA.closeIOSModal()"><svg viewBox="0 0 24 24"><path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/></svg></div><div class="pwa-ios-modal__logo"><img src="/images/pwa/icon-192x192.png" alt="KF Samara"></div><div class="pwa-ios-modal__title">KF Samara</div><div class="pwa-ios-modal__subtitle">Установите приложение на главный экран</div></div><div class="pwa-ios-modal__content"><div class="pwa-ios-modal__instructions-title">Как установить приложение:</div><ol class="pwa-ios-modal__steps"><li class="pwa-ios-modal__step"><span class="pwa-ios-modal__step-number">1</span><span class="pwa-ios-modal__step-text">Откройте приложение <strong>Safari</strong> <img class="pwa-ios-modal__step-icon--safari" src="https://upload.wikimedia.org/wikipedia/commons/thumb/5/52/Safari_browser_logo.svg/120px-Safari_browser_logo.svg.png" alt="Safari" width="30" height="30"> на устройстве iPhone или iPad.</span></li><li class="pwa-ios-modal__step"><span class="pwa-ios-modal__step-number">2</span><span class="pwa-ios-modal__step-text">Перейдите на сайт, для которого вы хотите создать ярлык.</span></li><li class="pwa-ios-modal__step"><span class="pwa-ios-modal__step-number">3</span><span class="pwa-ios-modal__step-text">В нижней панели Safari нажмите на значок <strong>«Поделиться»</strong> <img class="pwa-ios-modal__step-icon--share" src="https://cdn-icons-png.flaticon.com/512/10495/10495796.png" alt="Поделиться" width="30" height="30"></span></li><li class="pwa-ios-modal__step"><span class="pwa-ios-modal__step-number">4</span><span class="pwa-ios-modal__step-text">Выберите <strong>«Добавить на главный экран»</strong> <svg class="pwa-ios-modal__step-icon--add" viewBox="0 0 24 24" width="30" height="30"><path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/></svg></span></li><li class="pwa-ios-modal__step"><span class="pwa-ios-modal__step-number">5</span><span class="pwa-ios-modal__step-text">Измените или подтвердите сведения о сайте и нажмите <strong>«Добавить»</strong>.</span></li></ol><div class="pwa-ios-modal__success"><div class="pwa-ios-modal__success-icon"><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg></div><div class="pwa-ios-modal__success-text"><strong>✓ Готово!</strong> На главный экран добавлен ярлык для быстрого доступа к сайту.</div></div><div class="pwa-ios-modal__note"><div class="pwa-ios-modal__note-icon">💡</div><div class="pwa-ios-modal__note-text"><strong>Важно:</strong> Push-уведомления доступны только после установки приложения на главный экран (iOS 16.4+).</div></div></div>';
        document.body.appendChild(modal);
        iosModalEl = modal;
    }

    function showBanner() {
        if (bannerEl && !localStorage.getItem('pwa_installed')) {
            bannerEl.classList.add('show');
            console.log('PWA: Баннер показан');
        }
    }

    function hideBanner() {
        if (bannerEl) {
            bannerEl.classList.remove('show');
            console.log('PWA: Баннер скрыт');
        }
    }

    function closeBanner() {
        hideBanner();
        localStorage.setItem('pwa_banner_dismissed', Date.now());
    }

    function showIOSModal() {
        if (iosOverlayEl && iosModalEl) {
            iosOverlayEl.classList.add('show');
            iosModalEl.classList.add('show');
            document.body.style.overflow = 'hidden';
        }
    }

    function closeIOSModal() {
        if (iosOverlayEl && iosModalEl) {
            iosOverlayEl.classList.remove('show');
            iosModalEl.classList.remove('show');
            document.body.style.overflow = '';
        }
    }

    function install() {
        console.log('PWA: Нажата кнопка установки, deferredPrompt:', !!deferredPrompt, ', isIOS:', isIOS);
        
        // ВАЖНО: Если есть deferredPrompt - это точно НЕ iOS (beforeinstallprompt не работает на iOS)
        // Поэтому сначала проверяем deferredPrompt, а потом isIOS
        if (deferredPrompt) {
            console.log('PWA: Вызываем prompt()...');
            // Показываем системный диалог установки
            deferredPrompt.prompt();
            
            // Ждём результат выбора пользователя
            deferredPrompt.userChoice.then(function(result) {
                console.log('PWA: Результат выбора пользователя:', result.outcome);
                if (result.outcome === 'accepted') {
                    localStorage.setItem('pwa_installed', 'true');
                    trackInstall('prompt');
                    console.log('PWA: Пользователь принял установку');
                } else {
                    console.log('PWA: Пользователь отклонил установку');
                }
                deferredPrompt = null;
                hideBanner();
            }).catch(function(err) {
                console.error('PWA: Ошибка при установке:', err);
            });
            return;
        }
        
        // Если нет deferredPrompt и это iOS - показываем инструкции и трекаем
        if (isIOS) {
            trackInstall('ios_manual');
            showIOSModal();
            return;
        }
        
        // Если нет deferredPrompt и не iOS - показываем подсказку
        console.log('PWA: deferredPrompt недоступен, isIOS:', isIOS);
        trackInstall('manual');
        if (confirm('Для установки приложения:\n\n1. Откройте меню браузера (три точки)\n2. Выберите "Установить приложение" или "Добавить на главный экран"\n\nХотите закрыть это сообщение?')) {
            closeBanner();
        }
    }

    // Экспортируем функции для вызова из HTML
    window.PWA = {
        install: install,
        closeBanner: closeBanner,
        closeIOSModal: closeIOSModal,
        showBanner: showBanner,
        // Для отладки
        getDeferredPrompt: function() { return deferredPrompt; },
        isInstallable: function() { return deferredPrompt !== null; },
        isIOSDevice: function() { return isIOS; }
    };

    // Инициализация при загрузке DOM
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
