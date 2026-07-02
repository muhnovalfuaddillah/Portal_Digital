<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login | MA Bahrul Ulum</title>
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#1a1a2e">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <link rel="apple-touch-icon" href="/icons/icon-192x192.png">
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* Your existing CSS styles here (same as template) */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #0a0a0a;
            min-height: 100vh;
            overflow: hidden;
        }

        .login-container {
            display: flex;
            width: 100%;
            height: 100vh;
            overflow: hidden;
        }

        .login-image {
            flex: 1;
            position: relative;
            background: url('https://ppbubesukprobolinggo.com/wp-content/uploads/2025/11/foto-bersama.jpg');
            background-size: cover;
            background-position: center;
            overflow: hidden;
        }

        .image-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(0, 0, 0, 0.85) 0%, rgba(88, 28, 135, 0.75) 50%, rgba(0, 0, 0, 0.85) 100%);
        }

        .image-content {
            position: relative;
            z-index: 2;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 3rem;
            color: white;
            animation: fadeInLeft 0.8s ease-out;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 3rem;
        }

        .brand-icon {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, #a855f7, #ec4899);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            box-shadow: 0 0 20px rgba(168, 85, 247, 0.5);
        }

        .brand-icon i {
            color: white;
        }

        .brand-text {
            font-size: 1.5rem;
            font-weight: 800;
            letter-spacing: -0.5px;
            background: linear-gradient(135deg, #fff, #e9d5ff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .welcome-text h1 {
            font-size: 3rem;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 1.5rem;
            letter-spacing: -1px;
        }

        .gradient-text {
            background: linear-gradient(135deg, #a855f7, #ec4899, #fbbf24);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .welcome-text p {
            font-size: 1rem;
            line-height: 1.6;
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 2.5rem;
        }

        .stats-grid {
            display: flex;
            gap: 1.5rem;
            margin-top: 2rem;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border-radius: 1rem;
            padding: 1rem 1.5rem;
            border: 1px solid rgba(255, 255, 255, 0.1);
            flex: 1;
        }

        .stat-number {
            font-size: 1.5rem;
            font-weight: 800;
            background: linear-gradient(135deg, #a855f7, #ec4899);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .stat-label {
            font-size: 0.75rem;
            color: rgba(255, 255, 255, 0.6);
            margin-top: 0.25rem;
        }

        .login-form-side {
            flex: 1;
            background: linear-gradient(135deg, #0f0f0f 0%, #1a1a1a 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            position: relative;
            overflow-y: auto;
        }

        .login-card {
            width: 100%;
            max-width: 480px;
            position: relative;
            z-index: 2;
            animation: fadeInRight 0.8s ease-out;
        }

        .form-header {
            text-align: center;
            margin-bottom: 2.5rem;
        }

        .form-header h2 {
            font-size: 2rem;
            font-weight: 700;
            background: linear-gradient(135deg, #fff, #e9d5ff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 0.5rem;
        }

        .form-header p {
            color: rgba(255, 255, 255, 0.5);
            font-size: 0.875rem;
        }

        .input-group {
            margin-bottom: 1.5rem;
            position: relative;
        }

        .input-group i:not(.password-toggle) {
            position: absolute;
            left: 1.25rem;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255, 255, 255, 0.4);
            font-size: 1rem;
            transition: all 0.3s;
            z-index: 1;
        }

        .input-group input {
            width: 100%;
            padding: 1rem 1rem 1rem 3rem;
            background: rgba(255, 255, 255, 0.05);
            border: 1.5px solid rgba(255, 255, 255, 0.1);
            border-radius: 1rem;
            font-size: 0.95rem;
            color: white;
            transition: all 0.3s;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .input-group input:focus {
            outline: none;
            border-color: #a855f7;
            background: rgba(255, 255, 255, 0.08);
            box-shadow: 0 0 0 3px rgba(168, 85, 247, 0.2);
        }

        .input-group input:focus + i:not(.password-toggle) {
            color: #a855f7;
        }

        .input-group input::placeholder {
            color: rgba(255, 255, 255, 0.3);
        }

        .password-toggle {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: rgba(255, 255, 255, 0.4);
            transition: color 0.3s;
            z-index: 2;
            font-size: 1rem;
        }

        .password-toggle:hover {
            color: #a855f7;
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 2rem;
            font-size: 0.875rem;
        }

        .checkbox-group label {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: rgba(255, 255, 255, 0.6);
            cursor: pointer;
        }

        .checkbox-group input[type="checkbox"] {
            width: 1rem;
            height: 1rem;
            accent-color: #a855f7;
            cursor: pointer;
        }

        .forgot-link {
            color: #a855f7;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s;
        }

        .forgot-link:hover {
            color: #ec4899;
        }

        .login-btn {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(135deg, #a855f7, #ec4899);
            color: white;
            border: none;
            border-radius: 1rem;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            font-family: 'Plus Jakarta Sans', sans-serif;
            margin-bottom: 1.5rem;
        }

        .login-btn i {
            margin-right: 0.5rem;
        }

        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px -5px rgba(168, 85, 247, 0.5);
        }

        .login-btn:disabled {
            opacity: 0.7;
            transform: none;
            cursor: not-allowed;
        }

        .divider {
            display: flex;
            align-items: center;
            text-align: center;
            margin: 1.5rem 0;
            color: rgba(255, 255, 255, 0.3);
            font-size: 0.75rem;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .divider span {
            margin: 0 1rem;
        }

        .social-login {
            display: flex;
            gap: 1rem;
            justify-content: center;
            margin-bottom: 1.5rem;
        }

        .social-btn {
            flex: 1;
            padding: 0.75rem;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 0.75rem;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            font-size: 0.875rem;
            color: rgba(255, 255, 255, 0.7);
        }

        .social-btn i {
            font-size: 1rem;
        }

        .social-btn:hover {
            background: rgba(168, 85, 247, 0.2);
            border-color: #a855f7;
            transform: translateY(-2px);
        }

        .register-link {
            text-align: center;
            margin-top: 1rem;
            font-size: 0.875rem;
            color: rgba(255, 255, 255, 0.5);
        }

        .register-link a {
            color: #a855f7;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s;
        }

        .register-link a:hover {
            color: #ec4899;
        }

        .error-message {
            background: rgba(239, 68, 68, 0.15);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #f87171;
            padding: 0.75rem;
            border-radius: 0.75rem;
            font-size: 0.875rem;
            margin-bottom: 1rem;
            display: none;
            align-items: center;
            gap: 0.5rem;
            backdrop-filter: blur(10px);
        }

        .error-message i {
            font-size: 1rem;
        }

        .error-message.show {
            display: flex;
        }

        .success-message {
            background: rgba(34, 197, 94, 0.15);
            border: 1px solid rgba(34, 197, 94, 0.3);
            color: #4ade80;
            padding: 0.75rem;
            border-radius: 0.75rem;
            font-size: 0.875rem;
            margin-bottom: 1rem;
            display: none;
            align-items: center;
            gap: 0.5rem;
            backdrop-filter: blur(10px);
        }

        .success-message i {
            font-size: 1rem;
        }

        .success-message.show {
            display: flex;
        }

        @keyframes fadeInLeft {
            from {
                opacity: 0;
                transform: translateX(-50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes fadeInRight {
            from {
                opacity: 0;
                transform: translateX(50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @media (max-width: 968px) {
            .login-image {
                display: none;
            }
            
            .login-form-side {
                flex: 1;
            }
            
            body {
                overflow: auto;
            }
        }

        @media (max-width: 640px) {
            .login-form-side {
                padding: 1rem;
            }
            
            .form-header h2 {
                font-size: 1.5rem;
            }
        }

        ::-webkit-scrollbar {
            width: 6px;
        }

        ::-webkit-scrollbar-track {
            background: #1a1a1a;
        }

        ::-webkit-scrollbar-thumb {
            background: #a855f7;
            border-radius: 3px;
        }

        /* PWA Vanilla CSS Styling */
        #pwa-install-section {
            margin-top: 1.5rem;
            width: 100%;
        }
        .pwa-card-luxury {
            position: relative;
            overflow: hidden;
            border-radius: 1rem;
            padding: 1rem;
            background: linear-gradient(135deg, rgba(30, 27, 75, 0.4) 0%, rgba(15, 12, 35, 0.6) 100%);
            border: 1px solid rgba(168, 85, 247, 0.25);
            box-shadow: 0 15px 35px -10px rgba(0, 0, 0, 0.4), inset 0 1px 1px rgba(255, 255, 255, 0.05);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .pwa-card-luxury:hover {
            transform: translateY(-2px);
            border-color: rgba(168, 85, 247, 0.5);
            box-shadow: 0 20px 40px -10px rgba(168, 85, 247, 0.25), inset 0 1px 1px rgba(255, 255, 255, 0.1);
        }
        .pwa-card-glow-1 {
            position: absolute;
            top: -2.5rem;
            right: -2.5rem;
            width: 5rem;
            height: 5rem;
            background: rgba(168, 85, 247, 0.1);
            border-radius: 50%;
            filter: blur(20px);
            pointer-events: none;
        }
        .pwa-card-glow-2 {
            position: absolute;
            bottom: -2.5rem;
            left: -2.5rem;
            width: 5rem;
            height: 5rem;
            background: rgba(99, 102, 241, 0.1);
            border-radius: 50%;
            filter: blur(20px);
            pointer-events: none;
        }
        .pwa-card-body {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            position: relative;
            z-index: 2;
        }
        @media (max-width: 380px) {
            .pwa-card-body {
                flex-direction: column;
                align-items: stretch;
                text-align: center;
                gap: 0.75rem;
            }
            .pwa-card-info {
                justify-content: center;
            }
            .pwa-text-box h6, .pwa-text-box p {
                text-align: center !important;
            }
            .pwa-download-btn {
                justify-content: center;
                width: 100%;
            }
        }
        .pwa-card-info {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        .pwa-icon-box {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 2.5rem;
            height: 2.5rem;
            border-radius: 0.75rem;
            background: linear-gradient(135deg, #a855f7, #6366f1);
            color: white;
            box-shadow: 0 0 15px rgba(168, 85, 247, 0.3);
            flex-shrink: 0;
        }
        .pwa-icon-box i {
            font-size: 1.15rem;
            animation: pwaBounce 3s infinite;
        }
        @keyframes pwaBounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-4px); }
        }
        .pwa-text-box h6 {
            color: white;
            font-size: 0.8rem;
            font-weight: 700;
            letter-spacing: 0.5px;
            margin-bottom: 0.1rem;
            text-align: left;
        }
        .pwa-text-box p {
            color: rgba(255, 255, 255, 0.5);
            font-size: 0.65rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            text-align: left;
            margin: 0;
        }
        .pwa-download-btn {
            padding: 0.5rem 1rem;
            background: linear-gradient(135deg, #a855f7, #6366f1);
            color: white;
            border: none;
            border-radius: 0.75rem;
            font-size: 0.75rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 0.4rem;
            box-shadow: 0 4px 10px rgba(168, 85, 247, 0.2);
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .pwa-download-btn:hover {
            transform: scale(1.03);
            box-shadow: 0 6px 15px rgba(168, 85, 247, 0.3);
        }

        /* PWA Modal Styling */
        .pwa-modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.75);
            backdrop-filter: blur(10px);
            z-index: 10000;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }
        .pwa-modal-overlay.flex {
            display: flex;
        }
        .pwa-modal-card {
            width: 100%;
            max-width: 600px;
            max-height: calc(100vh - 2rem);
            display: flex;
            flex-direction: column;
            border-radius: 1.5rem;
            overflow: hidden;
            background: linear-gradient(135deg, #16161a 0%, #0b0b0d 100%);
            border: 1px solid rgba(168, 85, 247, 0.2);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            transform: scale(0.95);
            opacity: 0;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .pwa-modal-card.scale-100 {
            transform: scale(1);
        }
        .pwa-modal-card.opacity-100 {
            opacity: 1;
        }
        .pwa-modal-header {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: rgba(0, 0, 0, 0.2);
        }
        .pwa-modal-brand {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        .pwa-modal-logo {
            width: 2.5rem;
            height: 2.5rem;
            border-radius: 0.75rem;
            border: 1px solid rgba(251, 191, 36, 0.2);
            object-fit: contain;
            background: #0f172a;
        }
        .pwa-modal-title {
            text-align: left;
        }
        .pwa-modal-title h5 {
            color: white;
            font-size: 0.95rem;
            font-weight: 700;
            margin: 0;
        }
        .pwa-modal-title p {
            color: rgba(255, 255, 255, 0.4);
            font-size: 0.7rem;
            font-weight: 500;
            margin: 0;
        }
        .pwa-modal-close {
            width: 2rem;
            height: 2rem;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.05);
            border: none;
            color: rgba(255, 255, 255, 0.6);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s;
        }
        .pwa-modal-close:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
        }
        .pwa-modal-body {
            padding: 1.5rem;
            overflow-y: auto;
            flex: 1;
        }
        .pwa-modal-intro {
            color: rgba(255, 255, 255, 0.6);
            font-size: 0.75rem;
            text-align: center;
            margin-bottom: 1.25rem;
        }
        .pwa-platform-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1rem;
            margin-bottom: 1.5rem;
        }
        @media (max-width: 640px) {
            .pwa-platform-grid {
                grid-template-columns: 1fr;
            }
        }
        .pwa-platform-card {
            padding: 1.25rem 1rem;
            border-radius: 1.25rem;
            border: 1px solid rgba(255, 255, 255, 0.05);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
            text-align: center;
            transition: all 0.3s;
        }
        .pwa-platform-card.android {
            background: rgba(34, 197, 94, 0.03);
            border-color: rgba(34, 197, 94, 0.15);
        }
        .pwa-platform-card.android:hover {
            border-color: rgba(34, 197, 94, 0.4);
        }
        .pwa-platform-card.ios {
            background: rgba(14, 165, 233, 0.03);
            border-color: rgba(14, 165, 233, 0.15);
        }
        .pwa-platform-card.ios:hover {
            border-color: rgba(14, 165, 233, 0.4);
        }
        .pwa-platform-card.desktop {
            background: rgba(168, 85, 247, 0.03);
            border-color: rgba(168, 85, 247, 0.15);
        }
        .pwa-platform-card.desktop:hover {
            border-color: rgba(168, 85, 247, 0.4);
        }
        .pwa-platform-icon {
            width: 2.75rem;
            height: 2.75rem;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            margin-bottom: 0.75rem;
            transition: transform 0.3s;
        }
        .pwa-platform-card:hover .pwa-platform-icon {
            transform: scale(1.1);
        }
        .android .pwa-platform-icon {
            background: rgba(34, 197, 94, 0.15);
            color: #4ade80;
            box-shadow: 0 0 15px rgba(34, 197, 94, 0.1);
        }
        .ios .pwa-platform-icon {
            background: rgba(14, 165, 233, 0.15);
            color: #38bdf8;
            box-shadow: 0 0 15px rgba(14, 165, 233, 0.1);
        }
        .desktop .pwa-platform-icon {
            background: rgba(168, 85, 247, 0.15);
            color: #c084fc;
            box-shadow: 0 0 15px rgba(168, 85, 247, 0.1);
        }
        .pwa-platform-card h6 {
            color: white;
            font-weight: 700;
            font-size: 0.8rem;
            margin-bottom: 0.25rem;
        }
        .pwa-platform-card p {
            color: rgba(255, 255, 255, 0.45);
            font-size: 0.65rem;
            line-height: 1.4;
            margin-bottom: 1rem;
        }
        .pwa-platform-btn {
            width: 100%;
            padding: 0.5rem;
            border-radius: 0.75rem;
            border: none;
            color: white;
            font-weight: 700;
            font-size: 0.7rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            text-decoration: none;
            transition: all 0.3s;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .android .pwa-platform-btn {
            background: linear-gradient(135deg, #22c55e, #10b981);
            box-shadow: 0 4px 10px rgba(34, 197, 94, 0.2);
        }
        .android .pwa-platform-btn:hover {
            background: linear-gradient(135deg, #16a34a, #059669);
            transform: scale(1.02);
        }
        .ios .pwa-platform-btn {
            background: linear-gradient(135deg, #0ea5e9, #0284c7);
            box-shadow: 0 4px 10px rgba(14, 165, 233, 0.2);
        }
        .ios .pwa-platform-btn:hover {
            background: linear-gradient(135deg, #0284c7, #0369a1);
            transform: scale(1.02);
        }
        .desktop .pwa-platform-btn {
            background: linear-gradient(135deg, #a855f7, #6366f1);
            box-shadow: 0 4px 10px rgba(168, 85, 247, 0.2);
        }
        .desktop .pwa-platform-btn:hover {
            background: linear-gradient(135deg, #9333ea, #4f46e5);
            transform: scale(1.02);
        }

        /* Instructions Panel */
        .pwa-instructions-card {
            display: none;
            padding: 1rem;
            border-radius: 1rem;
            background: rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.05);
            margin-bottom: 1.5rem;
            text-align: left;
        }
        .pwa-instructions-card.show {
            display: block;
        }
        .pwa-instructions-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            padding-bottom: 0.5rem;
            margin-bottom: 0.75rem;
        }
        .pwa-instructions-header h6 {
            color: white;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            display: flex;
            align-items: center;
            gap: 0.4rem;
            margin: 0;
        }
        .pwa-instructions-header button {
            background: none;
            border: none;
            color: rgba(255, 255, 255, 0.4);
            font-size: 0.65rem;
            font-weight: 700;
            cursor: pointer;
            text-transform: uppercase;
        }
        .pwa-instructions-header button:hover {
            color: white;
        }
        .pwa-step-list {
            display: flex;
            flex-direction: column;
            gap: 0.6rem;
        }
        .pwa-step-item {
            display: flex;
            align-items: start;
            gap: 0.6rem;
            font-size: 0.7rem;
            line-height: 1.4;
            color: rgba(255, 255, 255, 0.6);
        }
        .pwa-step-number {
            width: 1.15rem;
            height: 1.15rem;
            border-radius: 50%;
            background: rgba(14, 165, 233, 0.15);
            color: #38bdf8;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.65rem;
            flex-shrink: 0;
            margin-top: 0.1rem;
        }

        /* QR Scan Section */
        .pwa-qr-box {
            display: flex;
            align-items: center;
            gap: 1.25rem;
            padding: 1rem;
            border-radius: 1rem;
            background: rgba(0, 0, 0, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
        @media (max-width: 520px) {
            .pwa-qr-box {
                flex-direction: column;
                text-align: center;
            }
        }
        .pwa-qr-image-wrapper {
            background: white;
            padding: 0.5rem;
            border-radius: 1rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            border: 1px solid rgba(168, 85, 247, 0.2);
            flex-shrink: 0;
        }
        .pwa-qr-image-wrapper div {
            width: 6.5rem;
            height: 6.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .pwa-qr-image-wrapper span {
            font-size: 0.5rem;
            color: #64748b;
            font-weight: 700;
            margin-top: 0.4rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .pwa-qr-info {
            text-align: left;
        }
        @media (max-width: 520px) {
            .pwa-qr-info {
                text-align: center;
            }
        }
        .pwa-qr-info h6 {
            color: white;
            font-size: 0.75rem;
            font-weight: 700;
            margin-bottom: 0.25rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .pwa-qr-info p {
            color: rgba(255, 255, 255, 0.55);
            font-size: 0.7rem;
            line-height: 1.45;
            margin: 0;
        }
        .pwa-modal-footer {
            padding: 1rem;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            background: rgba(0, 0, 0, 0.15);
            text-align: center;
        }
        .pwa-modal-footer p {
            color: rgba(255, 255, 255, 0.4);
            font-size: 0.65rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            margin: 0;
        }
        .pwa-modal-footer p i {
            color: #c084fc;
        }
    </style>
</head>
<body>

<div class="login-container">
    <!-- SISI KIRI -->
    <div class="login-image">
        <div class="image-overlay"></div>
        <div class="image-content">
            <div class="brand">
                <div class="brand-icon">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <span class="brand-text">MA BAHRUL ULUM</span>
            </div>
            
            <div class="welcome-text">
                <h1>
                    Aplikasi<br>
                    <span class="gradient-text">Pembelajaran Digital</span>
                </h1>
                <p>Sistem pembelajaran digital modern untuk MA Bahrul Ulum.</p>
            </div>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number">10K+</div>
                    <div class="stat-label">Total Siswa</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">100+</div>
                    <div class="stat-label">Total Guru</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">24/7</div>
                    <div class="stat-label">Akses</div>
                </div>
            </div>
        </div>
    </div>

    <!-- SISI KANAN -->
    <div class="login-form-side">
        <div class="login-card">
            <div class="form-header">
                <h2>Selamat Datang</h2>
                <p>Masuk ke akun Anda</p>
            </div>

            <div id="error-message" class="error-message">
                <i class="fas fa-exclamation-triangle"></i>
                <span id="error-text"></span>
            </div>

            <div id="success-message" class="success-message">
                <i class="fas fa-check-circle"></i>
                <span id="success-text"></span>
            </div>

            <form id="loginForm" method="POST" action="{{ route('login') }}">
                @csrf
                <div class="input-group">
                    <i class="fas fa-user"></i>
                    <input type="text" id="email" name="email" placeholder="Email atau NIS" value="{{ old('email') }}" required autofocus>
                </div>
                
                <div class="input-group">
                    <i class="fas fa-lock"></i>
                    <input type="password" id="password" name="password" placeholder="Password" required>
                    <i class="fas fa-eye password-toggle" onclick="togglePassword()"></i>
                </div>
                
                <div class="checkbox-group">
                    <label>
                        <input type="checkbox" name="remember" id="remember">
                        <span>Ingat saya</span>
                    </label>
                    <a href="#" class="forgot-link" onclick="forgotPassword(event)">Lupa Password?</a>
                </div>
                
                <button type="submit" class="login-btn" id="loginBtn">
                    <i class="fas fa-arrow-right"></i>
                    Masuk
                </button>
            </form>

            <div class="divider">
                <span>Lupa Password?</span>
                <a href="#" class="forgot-link" onclick="forgotPassword(event)">Klik di sini</a>
            </div>

            {{-- PWA INSTALL WIDGET --}}
            <div id="pwa-install-section">
                <div class="pwa-card-luxury">
                    <div class="pwa-card-glow-1"></div>
                    <div class="pwa-card-glow-2"></div>
                    
                    <div class="pwa-card-body">
                        <div class="pwa-card-info">
                            <div class="pwa-icon-box">
                                <i class="fas fa-mobile-alt"></i>
                            </div>
                            <div class="pwa-text-box">
                                <h6>Versi Aplikasi</h6>
                                <p>Android • iOS • PWA</p>
                            </div>
                        </div>
                        <button onclick="openPwaModal()" class="pwa-download-btn">
                            <i class="fas fa-cloud-download-alt"></i>
                            <span>Unduh</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Toggle Password
function togglePassword() {
    const passwordInput = document.getElementById('password');
    const toggleIcon = document.querySelector('.password-toggle');
    
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        toggleIcon.classList.remove('fa-eye');
        toggleIcon.classList.add('fa-eye-slash');
    } else {
        passwordInput.type = 'password';
        toggleIcon.classList.remove('fa-eye-slash');
        toggleIcon.classList.add('fa-eye');
    }
}

// Handle Form Submit dengan AJAX
document.getElementById('loginForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const form = this;
    const formData = new FormData(form);
    const btn = document.getElementById('loginBtn');
    const errorDiv = document.getElementById('error-message');
    const errorText = document.getElementById('error-text');
    const successDiv = document.getElementById('success-message');
    const successText = document.getElementById('success-text');
    
    // Hide messages
    errorDiv.classList.remove('show');
    successDiv.classList.remove('show');
    
    // Disable button
    const originalHTML = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
    btn.disabled = true;
    
    // Submit via AJAX
    fetch(form.action, {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            successText.innerHTML = data.message;
            successDiv.classList.add('show');
            
            // Redirect after success
            setTimeout(() => {
                window.location.href = data.redirect;
            }, 1000);
        } else {
            errorText.innerHTML = data.message;
            errorDiv.classList.add('show');
            btn.innerHTML = originalHTML;
            btn.disabled = false;
        }
    })
    .catch(error => {
        errorText.innerHTML = 'Terjadi kesalahan. Silakan coba lagi.';
        errorDiv.classList.add('show');
        btn.innerHTML = originalHTML;
        btn.disabled = false;
    });
});

function forgotPassword(event) {
    event.preventDefault();
    const errorDiv = document.getElementById('error-message');
    const errorText = document.getElementById('error-text');
    errorText.innerHTML = 'Silakan hubungi administrator untuk reset password.';
    errorDiv.classList.add('show');
    
    setTimeout(() => {
        errorDiv.classList.remove('show');
    }, 4000);
}

function socialLogin(provider) {
    const errorDiv = document.getElementById('error-message');
    const errorText = document.getElementById('error-text');
    errorText.innerHTML = `Login dengan ${provider} akan segera hadir.`;
    errorDiv.classList.add('show');
    
    setTimeout(() => {
        errorDiv.classList.remove('show');
    }, 3000);
}

// Auto clear messages after page load
document.addEventListener('DOMContentLoaded', function() {
    const errorDiv = document.getElementById('error-message');
    const successDiv = document.getElementById('success-message');
    
    if (errorDiv) errorDiv.classList.remove('show');
    if (successDiv) successDiv.classList.remove('show');
});
</script>

<!-- ========== MODAL DOWNLOAD/INSTALL APLIKASI PWA ========== -->
<div id="pwa-modal" class="pwa-modal-overlay">
    <!-- Modal Content -->
    <div class="pwa-modal-card" id="pwa-modal-content">
        
        <!-- Header -->
        <div class="pwa-modal-header">
            <div class="pwa-modal-brand">
                <img src="/icons/icon-192x192.png" class="pwa-modal-logo" alt="Logo Sekolah" onerror="this.src='/favicon.ico'">
                <div class="pwa-modal-title">
                    <h5>Pusat Unduh Aplikasi</h5>
                    <p>Pembelajaran Digital MA Bahrul Ulum</p>
                </div>
            </div>
            <button onclick="closePwaModal()" class="pwa-modal-close">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <!-- Body -->
        <div class="pwa-modal-body">
            <p class="pwa-modal-intro">
                Silakan pilih metode unduhan yang sesuai dengan perangkat Anda:
            </p>
            
            <!-- 3 Platform Download Cards -->
            <div class="pwa-platform-grid">
                
                <!-- Card 1: Android APK -->
                <div class="pwa-platform-card android">
                    <div class="pwa-platform-icon">
                        <i class="fab fa-android"></i>
                    </div>
                    <div>
                        <h6>Android App</h6>
                        <p>Unduh file APK langsung untuk smartphone Android Anda.</p>
                    </div>
                    <a href="/downloads/pembelajaran_digital.apk" download class="pwa-platform-btn">
                        <i class="fas fa-download"></i>
                        <span>Download APK</span>
                    </a>
                </div>
                
                <!-- Card 2: iOS / iPhone -->
                <div class="pwa-platform-card ios">
                    <div class="pwa-platform-icon">
                        <i class="fab fa-apple"></i>
                    </div>
                    <div>
                        <h6>iOS / iPhone</h6>
                        <p>Tambahkan aplikasi ke layar utama melalui Safari.</p>
                    </div>
                    <button onclick="showIosInstructions()" class="pwa-platform-btn">
                        <i class="fas fa-info-circle"></i>
                        <span>Petunjuk Pasang</span>
                    </button>
                </div>
                
                <!-- Card 3: PWA / Desktop -->
                <div class="pwa-platform-card desktop">
                    <div class="pwa-platform-icon">
                        <i class="fas fa-desktop"></i>
                    </div>
                    <div>
                        <h6>Desktop PWA</h6>
                        <p>Instal cepat di PC/Laptop tanpa mengunduh file.</p>
                    </div>
                    <button id="pwa-modal-install-btn" class="pwa-platform-btn">
                        <i class="fas fa-plus-circle"></i>
                        <span>Instal Langsung</span>
                    </button>
                </div>
                
            </div>
            
            <!-- Hidden Instructions Panel (Expands when iOS is clicked) -->
            <div id="pwa-instructions-panel" class="pwa-instructions-card">
                <div class="pwa-instructions-header">
                    <h6>
                        <i class="fab fa-apple"></i> Panduan Instalasi iOS / iPhone
                    </h6>
                    <button onclick="hideIosInstructions()">Tutup</button>
                </div>
                <div class="pwa-step-list">
                    <div class="pwa-step-item">
                        <span class="pwa-step-number">1</span>
                        <p>Buka kamera iPhone, scan QR code di bawah (atau kunjungi web ini di browser Safari).</p>
                    </div>
                    <div class="pwa-step-item">
                        <span class="pwa-step-number">2</span>
                        <p>Ketuk tombol <strong>Share</strong> (ikon kotak dengan panah ke atas) di bagian bawah layar Safari.</p>
                    </div>
                    <div class="pwa-step-item">
                        <span class="pwa-step-number">3</span>
                        <p>Gulir ke bawah dan ketuk pilihan <strong>"Tambahkan ke Layar Utama"</strong> (Add to Home Screen).</p>
                    </div>
                </div>
            </div>
            
            <!-- QR Code & Scan Section -->
            <div class="pwa-qr-box">
                <div class="pwa-qr-image-wrapper">
                    <div id="pwa-qrcode">
                        <i class="fas fa-qrcode" style="font-size: 2.5rem; color: #cbd5e1; animation: pulse 2s infinite;"></i>
                    </div>
                    <span>Pindai QR</span>
                </div>
                
                <div class="pwa-qr-info">
                    <h6>Pindai untuk Mengakses di HP:</h6>
                    <p>
                        Arahkan kamera HP Anda ke kode QR untuk membuka web secara instan di HP, lalu unduh APK atau pasang web app (PWA) sesuai petunjuk.
                    </p>
                </div>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="pwa-modal-footer">
            <p>
                <i class="fas fa-shield-alt"></i> Ringan • Bebas Virus • Resmi Sekolah
            </p>
        </div>
    </div>
</div>

<script>
// PWA Registration and Installation Script
if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js')
            .then((reg) => console.log('Service Worker registered successfully from Login page.', reg.scope))
            .catch((err) => console.error('Service Worker registration failed.', err));
    });
}

let deferredPrompt;
const pwaInstallSection = document.getElementById('pwa-install-section');
const pwaModal = document.getElementById('pwa-modal');
const pwaModalContent = document.getElementById('pwa-modal-content');
const pwaModalInstallBtn = document.getElementById('pwa-modal-install-btn');

// Load QR Code dynamically
function generatePwaQrCode() {
    const qrCodeContainer = document.getElementById('pwa-qrcode');
    if (qrCodeContainer) {
        const currentUrl = window.location.origin;
        const qrUrl = `https://api.qrserver.com/v1/create-qr-code/?size=150x150&color=4f46e5&data=${encodeURIComponent(currentUrl)}`;
        qrCodeContainer.innerHTML = `<img src="${qrUrl}" class="w-full h-full object-contain rounded-lg" alt="QR Code Link">`;
    }
}

// Open Modal
function openPwaModal() {
    if (pwaModal && pwaModalContent) {
        pwaModal.classList.add('flex');
        generatePwaQrCode();
        
        setTimeout(() => {
            pwaModalContent.classList.add('scale-100', 'opacity-100');
        }, 10);
    }
}

// Close Modal
function closePwaModal() {
    if (pwaModal && pwaModalContent) {
        pwaModalContent.classList.remove('scale-100', 'opacity-100');
        hideIosInstructions();
        
        setTimeout(() => {
            pwaModal.classList.remove('flex');
        }, 300);
    }
}

// Show/Hide iOS Guide
function showIosInstructions() {
    const iosPanel = document.getElementById('pwa-instructions-panel');
    if (iosPanel) {
        iosPanel.classList.add('show');
    }
}

function hideIosInstructions() {
    const iosPanel = document.getElementById('pwa-instructions-panel');
    if (iosPanel) {
        iosPanel.classList.remove('show');
    }
}

window.addEventListener('beforeinstallprompt', (e) => {
    e.preventDefault();
    deferredPrompt = e;
});

// Handle direct install from modal
if (pwaModalInstallBtn) {
    pwaModalInstallBtn.addEventListener('click', async () => {
        if (!deferredPrompt) {
            alert('Instalasi langsung tidak didukung di browser ini. Silakan pasang secara manual atau scan QR Code menggunakan HP.');
            return;
        }
        
        closePwaModal();
        deferredPrompt.prompt();
        const { outcome } = await deferredPrompt.userChoice;
        console.log(`User response to install prompt: ${outcome}`);
        deferredPrompt = null;
    });
}

window.addEventListener('appinstalled', () => {
    if (pwaInstallSection) pwaInstallSection.style.display = 'none';
    alert('Aplikasi Pembelajaran Digital MA Bahrul Ulum berhasil terpasang!');
});
</script>

</body>
</html>