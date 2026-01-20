<!DOCTYPE html>
<html lang="id">

<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <meta name="csrf-token" content="{{ csrf_token() }}">
   <title>ChatNiaga AI - Marketplace Assistant</title>
   <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
   <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800&display=swap" rel="stylesheet">
   <style>
      * {
         margin: 0;
         padding: 0;
         box-sizing: border-box;
      }

      :root {
         --primary-gradient: linear-gradient(135deg, #ff6b35 0%, #f7931e 50%, #ed8600 100%);
         --primary-color: #ed8600;
         --secondary-color: #ff6b35;
         --accent-color: #f7931e;
         --bg-light: #ffffff;
         --bg-medium: #f8f9fc;
         --bg-dark: #1a1d2e;
         --border-color: #e8ecf4;
         --text-dark: #1e293b;
         --text-light: #64748b;
         --shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.04);
         --shadow-md: 0 4px 16px rgba(0, 0, 0, 0.08);
         --shadow-lg: 0 8px 32px rgba(0, 0, 0, 0.12);
         --font-family: 'Nunito', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      }

      body {
         font-family: var(--font-family);
         background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
         color: var(--text-dark);
         height: 100dvh;
         overflow: hidden;
      }

      .ai-chat-container {
         display: flex;
         height: 100dvh;
         position: relative;
         overflow: hidden;
      }

      /* Animated Background */
      .ai-chat-container::before {
         content: '';
         position: absolute;
         top: -50%;
         left: -50%;
         width: 200%;
         height: 200%;
         background: radial-gradient(circle, rgba(255, 107, 53, 0.05) 0%, transparent 70%);
         animation: rotate 30s linear infinite;
         pointer-events: none;
         z-index: 0;
      }

      @keyframes rotate {
         0% {
            transform: rotate(0deg);
         }

         100% {
            transform: rotate(360deg);
         }
      }

      /* Sidebar Styles */
      .sidebar {
         width: 300px;
         background: rgba(255, 255, 255, 0.95);
         backdrop-filter: blur(20px);
         border-right: 1px solid var(--border-color);
         display: flex;
         flex-direction: column;
         transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
         overflow-y: auto;
         box-shadow: var(--shadow-lg);
         position: relative;
         z-index: 10;
      }

      .sidebar::before {
         content: '';
         position: absolute;
         top: 0;
         left: 0;
         right: 0;
         height: 200px;
         background: var(--primary-gradient);
         opacity: 0.05;
         border-radius: 0 0 50% 50%;
         transform: scaleX(1.5);
      }

      .sidebar-header {
         padding: 25px 20px;
         border-bottom: 1px solid var(--border-color);
         display: flex;
         align-items: center;
         gap: 15px;
         position: relative;
         z-index: 1;
      }

      .sidebar-logo {
         width: 52px;
         height: 52px;
         background: var(--primary-gradient);
         border-radius: 16px;
         display: flex;
         align-items: center;
         justify-content: center;
         color: white;
         font-size: 24px;
         flex-shrink: 0;
         box-shadow: 0 8px 24px rgba(237, 134, 0, 0.3);
         animation: float 3s ease-in-out infinite;
         position: relative;
      }

      .sidebar-logo::after {
         content: '';
         position: absolute;
         top: -3px;
         left: -3px;
         right: -3px;
         bottom: -3px;
         background: var(--primary-gradient);
         border-radius: 18px;
         z-index: -1;
         opacity: 0.3;
         filter: blur(10px);
      }

      @keyframes float {

         0%,
         100% {
            transform: translateY(0px);
         }

         50% {
            transform: translateY(-8px);
         }
      }

      .sidebar-title h3 {
         margin: 0;
         font-size: 20px;
         font-weight: 800;
         background: var(--primary-gradient);
         -webkit-background-clip: text;
         -webkit-text-fill-color: transparent;
         background-clip: text;
      }

      .sidebar-title p {
         margin: 4px 0 0 0;
         font-size: 13px;
         color: var(--text-light);
         font-weight: 600;
      }

      .sidebar-menu {
         flex: 1;
         padding: 25px 15px;
         overflow-y: auto;
         position: relative;
         z-index: 1;
      }

      .menu-item {
         display: flex;
         align-items: center;
         gap: 14px;
         padding: 14px 18px;
         margin: 6px 0;
         border-radius: 14px;
         cursor: pointer;
         transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
         color: var(--text-dark);
         text-decoration: none;
         font-size: 15px;
         font-weight: 600;
         position: relative;
         overflow: hidden;
      }

      .menu-item::before {
         content: '';
         position: absolute;
         top: 0;
         left: -100%;
         width: 100%;
         height: 100%;
         background: var(--primary-gradient);
         transition: all 0.4s ease;
         z-index: -1;
      }

      .menu-item:hover::before {
         left: 0;
      }

      .menu-item:hover {
         color: white;
         transform: translateX(5px);
         box-shadow: 0 6px 20px rgba(237, 134, 0, 0.2);
      }

      .menu-item.active {
         background: var(--primary-gradient);
         color: white;
         box-shadow: 0 6px 24px rgba(237, 134, 0, 0.3);
         transform: translateX(0);
      }

      .menu-item.active::before {
         left: 0;
      }

      .menu-item i {
         width: 22px;
         text-align: center;
         flex-shrink: 0;
         font-size: 18px;
      }

      .sidebar-footer {
         padding: 20px 15px;
         border-top: 1px solid var(--border-color);
         display: flex;
         flex-direction: column;
         gap: 10px;
         position: relative;
         z-index: 1;
      }

      .sidebar-btn {
         padding: 13px 18px;
         border-radius: 12px;
         border: none;
         cursor: pointer;
         font-weight: 700;
         font-size: 14px;
         transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
         display: flex;
         align-items: center;
         justify-content: center;
         gap: 10px;
         position: relative;
         overflow: hidden;
      }

      .sidebar-btn::before {
         content: '';
         position: absolute;
         top: 50%;
         left: 50%;
         width: 0;
         height: 0;
         border-radius: 50%;
         background: rgba(255, 255, 255, 0.3);
         transform: translate(-50%, -50%);
         transition: width 0.6s, height 0.6s;
      }

      .sidebar-btn:hover::before {
         width: 300px;
         height: 300px;
      }

      .sidebar-btn-primary {
         background: var(--primary-gradient);
         color: white;
         box-shadow: 0 6px 20px rgba(237, 134, 0, 0.25);
      }

      .sidebar-btn-primary:hover {
         transform: translateY(-2px);
         box-shadow: 0 8px 28px rgba(237, 134, 0, 0.35);
      }

      .sidebar-btn-secondary {
         background: var(--bg-medium);
         color: var(--primary-color);
         border: 2px solid var(--border-color);
      }

      .sidebar-btn-secondary:hover {
         border-color: var(--primary-color);
         background: white;
         transform: translateY(-2px);
         box-shadow: var(--shadow-md);
      }

      /* History Modal Styles */
      .chat-history-modal {
         position: fixed;
         top: 0;
         left: 0;
         right: 0;
         bottom: 0;
         background: rgba(26, 29, 46, 0.6);
         backdrop-filter: blur(8px);
         display: flex;
         align-items: center;
         justify-content: center;
         z-index: 999;
         animation: fadeIn 0.3s ease;
      }

      @keyframes fadeIn {
         from {
            opacity: 0;
         }

         to {
            opacity: 1;
         }
      }

      .chat-history-container {
         background: white;
         border-radius: 24px;
         box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
         width: 90%;
         max-width: 500px;
         max-height: 600px;
         display: flex;
         flex-direction: column;
         animation: slideUp 0.4s cubic-bezier(0.4, 0, 0.2, 1);
         overflow: hidden;
      }

      @keyframes slideUp {
         from {
            transform: translateY(50px);
            opacity: 0;
         }

         to {
            transform: translateY(0);
            opacity: 1;
         }
      }

      .history-header {
         padding: 25px;
         background: var(--primary-gradient);
         color: white;
         display: flex;
         justify-content: space-between;
         align-items: center;
      }

      .history-header h3 {
         margin: 0;
         font-size: 20px;
         font-weight: 700;
         display: flex;
         align-items: center;
         gap: 10px;
      }

      .history-close {
         background: rgba(255, 255, 255, 0.2);
         border: none;
         width: 36px;
         height: 36px;
         border-radius: 50%;
         font-size: 20px;
         cursor: pointer;
         color: white;
         transition: all 0.3s ease;
         display: flex;
         align-items: center;
         justify-content: center;
      }

      .history-close:hover {
         background: rgba(255, 255, 255, 0.3);
         transform: rotate(90deg);
      }

      .history-list {
         flex: 1;
         overflow-y: auto;
         padding: 15px;
      }

      .history-item {
         padding: 18px 20px;
         margin-bottom: 12px;
         border-radius: 16px;
         cursor: pointer;
         transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
         background: var(--bg-medium);
         border: 2px solid transparent;
      }

      .history-item:hover {
         background: white;
         border-color: var(--primary-color);
         transform: translateX(5px);
         box-shadow: var(--shadow-md);
      }

      .history-item-title {
         font-weight: 700;
         color: var(--text-dark);
         margin-bottom: 8px;
         font-size: 15px;
      }

      .history-item-preview {
         font-size: 13px;
         color: var(--text-light);
         margin-bottom: 8px;
         line-height: 1.5;
      }

      .history-item-meta {
         font-size: 12px;
         color: #94a3b8;
         display: flex;
         align-items: center;
         gap: 15px;
      }

      .history-item-meta i {
         color: var(--primary-color);
      }

      /* Confirmation Modal Styles */
      .confirmation-modal,
      .delete-confirmation-modal {
         position: fixed;
         top: 0;
         left: 0;
         right: 0;
         bottom: 0;
         background: rgba(26, 29, 46, 0.6);
         backdrop-filter: blur(8px);
         display: flex;
         align-items: center;
         justify-content: center;
         z-index: 1000;
         animation: fadeIn 0.3s ease;
      }

      .confirmation-content,
      .delete-confirmation-content {
         background: white;
         border-radius: 24px;
         box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
         width: 90%;
         max-width: 420px;
         padding: 35px;
         text-align: center;
         animation: slideUp 0.4s cubic-bezier(0.4, 0, 0.2, 1);
      }

      .confirmation-icon,
      .delete-confirmation-icon {
         width: 80px;
         height: 80px;
         background: linear-gradient(135deg, rgba(239, 68, 68, 0.15), rgba(220, 38, 38, 0.15));
         border-radius: 50%;
         display: flex;
         align-items: center;
         justify-content: center;
         margin: 0 auto 25px;
         font-size: 36px;
         color: #ef4444;
         animation: pulse-icon 2s ease-in-out infinite;
      }

      @keyframes pulse-icon {

         0%,
         100% {
            transform: scale(1);
         }

         50% {
            transform: scale(1.05);
         }
      }

      .confirmation-content h3,
      .delete-confirmation-content h3 {
         margin: 0 0 12px 0;
         font-size: 22px;
         font-weight: 800;
         color: var(--text-dark);
      }

      .confirmation-content p,
      .delete-confirmation-content p {
         margin: 0 0 30px 0;
         font-size: 15px;
         color: var(--text-light);
         line-height: 1.6;
      }

      .confirmation-buttons,
      .delete-confirmation-buttons {
         display: flex;
         gap: 12px;
         justify-content: center;
      }

      .confirmation-btn,
      .delete-confirmation-btn {
         padding: 13px 28px;
         border-radius: 12px;
         border: none;
         cursor: pointer;
         font-weight: 700;
         font-size: 15px;
         transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
         flex: 1;
      }

      .confirmation-btn-cancel,
      .delete-confirmation-btn-cancel {
         background: var(--bg-medium);
         color: var(--text-dark);
         border: 2px solid var(--border-color);
      }

      .confirmation-btn-cancel:hover,
      .delete-confirmation-btn-cancel:hover {
         background: white;
         border-color: var(--text-dark);
         transform: translateY(-2px);
         box-shadow: var(--shadow-md);
      }

      .confirmation-btn-confirm,
      .delete-confirmation-btn-confirm {
         background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
         color: white;
         box-shadow: 0 6px 20px rgba(239, 68, 68, 0.3);
      }

      .confirmation-btn-confirm:hover,
      .delete-confirmation-btn-confirm:hover {
         transform: translateY(-2px);
         box-shadow: 0 8px 28px rgba(239, 68, 68, 0.4);
      }

      /* Main Chat Area */
      .chat-area {
         flex: 1;
         display: flex;
         flex-direction: column;
         background: rgba(255, 255, 255, 0.7);
         backdrop-filter: blur(20px);
         position: relative;
         z-index: 5;
      }

      .chat-header {
         padding: 22px 35px;
         border-bottom: 1px solid var(--border-color);
         display: flex;
         align-items: center;
         justify-content: space-between;
         background: rgba(255, 255, 255, 0.95);
         backdrop-filter: blur(20px);
         box-shadow: var(--shadow-sm);
         transition: height 0.3s ease;
      }

      .chat-header-left {
         display: flex;
         align-items: center;
         gap: 18px;
      }

      .chat-header-avatar {
         width: 56px;
         height: 56px;
         background: var(--primary-gradient);
         border-radius: 18px;
         display: flex;
         align-items: center;
         justify-content: center;
         color: white;
         font-size: 26px;
         box-shadow: 0 8px 24px rgba(237, 134, 0, 0.3);
         animation: float 3s ease-in-out infinite;
         position: relative;
      }

      .chat-header-avatar::after {
         content: '';
         position: absolute;
         top: -3px;
         right: -3px;
         width: 18px;
         height: 18px;
         background: #10b981;
         border-radius: 50%;
         border: 3px solid white;
         animation: pulse 2s infinite;
      }

      .chat-header-info h4 {
         margin: 0;
         font-size: 18px;
         font-weight: 800;
         color: var(--text-dark);
      }

      .chat-header-info span {
         display: flex;
         align-items: center;
         gap: 8px;
         font-size: 13px;
         color: var(--text-light);
         margin-top: 4px;
         font-weight: 600;
      }

      .status-indicator {
         width: 8px;
         height: 8px;
         background: #10b981;
         border-radius: 50%;
         animation: pulse 2s infinite;
      }

      @keyframes pulse {
         0% {
            box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
         }

         70% {
            box-shadow: 0 0 0 12px rgba(16, 185, 129, 0);
         }

         100% {
            box-shadow: 0 0 0 0 rgba(16, 185, 129, 0);
         }
      }

      .chat-header-actions {
         display: flex;
         gap: 10px;
      }

      .header-btn {
         width: 42px;
         height: 42px;
         border-radius: 12px;
         border: none;
         background: var(--bg-medium);
         cursor: pointer;
         display: flex;
         align-items: center;
         justify-content: center;
         color: var(--text-light);
         transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
         font-size: 18px;
      }

      .header-btn:hover {
         background: white;
         color: var(--primary-color);
         transform: translateY(-2px);
         box-shadow: var(--shadow-md);
      }

      .header-btn.active {
         background: var(--primary-gradient);
         color: white;
         box-shadow: 0 6px 20px rgba(237, 134, 0, 0.3);
      }

      .header-btn.tts-disabled {
         opacity: 0.5;
      }

      /* Messages Area */
      .messages-area {
         flex: 1;
         padding: 35px;
         overflow-y: auto;
         display: flex;
         flex-direction: column;
         gap: 24px;
      }

      .messages-area::-webkit-scrollbar {
         width: 10px;
      }

      .messages-area::-webkit-scrollbar-track {
         background: transparent;
      }

      .messages-area::-webkit-scrollbar-thumb {
         background: linear-gradient(180deg, var(--primary-color), var(--secondary-color));
         border-radius: 10px;
      }

      .messages-area::-webkit-scrollbar-thumb:hover {
         background: var(--primary-gradient);
      }

      .welcome-message {
         text-align: center;
         padding: 50px 30px;
         margin: auto;
         animation: fadeInUp 0.6s ease;
      }

      @keyframes fadeInUp {
         from {
            opacity: 0;
            transform: translateY(30px);
         }

         to {
            opacity: 1;
            transform: translateY(0);
         }
      }

      .welcome-icon {
         width: 100px;
         height: 100px;
         background: linear-gradient(135deg, rgba(255, 107, 53, 0.15), rgba(237, 134, 0, 0.15));
         border-radius: 50%;
         display: flex;
         align-items: center;
         justify-content: center;
         margin: 0 auto 25px;
         font-size: 48px;
         color: var(--primary-color);
         animation: float 3s ease-in-out infinite;
         position: relative;
      }

      .welcome-icon::after {
         content: '';
         position: absolute;
         top: -5px;
         left: -5px;
         right: -5px;
         bottom: -5px;
         background: var(--primary-gradient);
         border-radius: 50%;
         z-index: -1;
         opacity: 0.2;
         filter: blur(20px);
         animation: pulse-glow 2s ease-in-out infinite;
      }

      @keyframes pulse-glow {

         0%,
         100% {
            opacity: 0.2;
         }

         50% {
            opacity: 0.4;
         }
      }

      .welcome-message h2 {
         font-size: 28px;
         font-weight: 800;
         background: var(--primary-gradient);
         -webkit-background-clip: text;
         -webkit-text-fill-color: transparent;
         background-clip: text;
         margin-bottom: 12px;
      }

      .welcome-message p {
         color: var(--text-light);
         margin-bottom: 35px;
         line-height: 1.7;
         font-size: 16px;
      }

      .quick-prompts {
         display: grid;
         grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
         gap: 16px;
         margin-top: 35px;
         max-width: 700px;
         margin-left: auto;
         margin-right: auto;
      }

      .prompt-card {
         background: white;
         padding: 20px;
         border-radius: 18px;
         cursor: pointer;
         transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
         border: 2px solid var(--border-color);
         text-align: left;
         position: relative;
         overflow: hidden;
      }

      .prompt-card::before {
         content: '';
         position: absolute;
         top: 0;
         left: -100%;
         width: 100%;
         height: 100%;
         background: var(--primary-gradient);
         opacity: 0.05;
         transition: all 0.4s ease;
      }

      .prompt-card:hover::before {
         left: 0;
      }

      .prompt-card:hover {
         border-color: var(--primary-color);
         transform: translateY(-5px);
         box-shadow: 0 12px 32px rgba(237, 134, 0, 0.2);
      }

      .prompt-card-icon {
         font-size: 24px;
         color: var(--primary-color);
         margin-bottom: 12px;
         display: inline-block;
         transition: all 0.3s ease;
      }

      .prompt-card:hover .prompt-card-icon {
         transform: scale(1.2) rotate(5deg);
      }

      .prompt-card-text {
         font-size: 14px;
         font-weight: 700;
         color: var(--text-dark);
         line-height: 1.5;
      }

      .message {
         display: flex;
         gap: 14px;
         animation: messageFadeIn 0.5s cubic-bezier(0.4, 0, 0.2, 1);
      }

      @keyframes messageFadeIn {
         from {
            opacity: 0;
            transform: translateY(20px);
         }

         to {
            opacity: 1;
            transform: translateY(0);
         }
      }

      .message.user {
         flex-direction: row-reverse;
      }

      .message-avatar {
         width: 42px;
         height: 42px;
         border-radius: 14px;
         display: flex;
         align-items: center;
         justify-content: center;
         flex-shrink: 0;
         font-size: 20px;
         box-shadow: var(--shadow-sm);
      }

      .bot .message-avatar {}

      .user .message-avatar {
         background: linear-gradient(135deg, #e2e8f0 0%, #cbd5e1 100%);
         color: #475569;
      }

      .message-content {
         max-width: 65%;
         padding: 16px 20px;
         border-radius: 18px;
         word-wrap: break-word;
         line-height: 1.6;
         font-size: 15px;
         display: flex;
         flex-direction: column;
         gap: 10px;
         box-shadow: var(--shadow-sm);
         transition: all 0.3s ease;
      }

      .message-content:hover {
         box-shadow: var(--shadow-md);
      }

      .bot .message-content {
         background: white;
         color: var(--text-dark);
         border-bottom-left-radius: 6px;
         border: 1px solid var(--border-color);
      }

      .user .message-content {
         background: var(--primary-gradient);
         color: white;
         border-bottom-right-radius: 6px;
      }

      .message-actions {
         display: flex;
         gap: 8px;
         margin-top: 10px;
      }

      .message-btn {
         padding: 8px 14px;
         background: var(--bg-medium);
         border: none;
         border-radius: 10px;
         cursor: pointer;
         font-size: 13px;
         font-weight: 600;
         transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
         color: var(--text-dark);
         display: flex;
         align-items: center;
         gap: 6px;
      }

      .bot .message-btn {
         background: var(--bg-medium);
         color: var(--text-dark);
      }

      .message-btn:hover {
         background: var(--primary-color);
         color: white;
         transform: translateY(-2px);
         box-shadow: var(--shadow-md);
      }

      .play-audio-btn {
         background: var(--primary-gradient);
         color: white;
         border: none;
         border-radius: 50%;
         width: 32px;
         height: 32px;
         cursor: pointer;
         display: inline-flex;
         align-items: center;
         justify-content: center;
         margin-left: 8px;
         font-size: 13px;
         transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
         flex-shrink: 0;
         box-shadow: 0 4px 12px rgba(237, 134, 0, 0.3);
      }

      .play-audio-btn:hover {
         transform: scale(1.15);
         box-shadow: 0 6px 16px rgba(237, 134, 0, 0.4);
      }

      .typing-indicator {
         display: flex;
         gap: 5px;
         padding: 16px 20px;
         background: white;
         border-radius: 18px;
         width: fit-content;
         border-bottom-left-radius: 6px;
         box-shadow: var(--shadow-sm);
         border: 1px solid var(--border-color);
      }

      .typing-dot {
         width: 10px;
         height: 10px;
         background: var(--primary-gradient);
         border-radius: 50%;
         animation: typing 1.4s infinite;
      }

      .typing-dot:nth-child(2) {
         animation-delay: 0.2s;
      }

      .typing-dot:nth-child(3) {
         animation-delay: 0.4s;
      }

      Check... @keyframes typing {

         0%,
         60%,
         100% {
            transform: translateY(0);
            opacity: 0.5;
         }

         30% {
            transform: translateY(-10px);
            opacity: 1;
         }
      }

      /* Input Area */
      .input-area {
         padding: 25px 35px;
         border-top: 1px solid var(--border-color);
         background: rgba(255, 255, 255, 0.95);
         backdrop-filter: blur(20px);
      }

      .input-container {
         display: flex;
         gap: 12px;
         align-items: flex-end;
      }

      .input-actions {
         display: flex;
         gap: 8px;
         flex-shrink: 0;
      }

      .input-btn {
         width: 48px;
         height: 48px;
         border-radius: 14px;
         border: 2px solid var(--border-color);
         background: white;
         cursor: pointer;
         display: flex;
         align-items: center;
         justify-content: center;
         color: var(--text-dark);
         transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
         font-size: 18px;
      }

      .input-btn:hover {
         background: var(--bg-medium);
         border-color: var(--primary-color);
         color: var(--primary-color);
         transform: translateY(-2px);
         box-shadow: var(--shadow-md);
      }

      .input-btn.recording {
         background: var(--primary-gradient);
         color: white;
         border-color: var(--primary-color);
         animation: pulse-btn 1.5s infinite;
         box-shadow: 0 6px 20px rgba(237, 134, 0, 0.3);
      }

      @keyframes pulse-btn {

         0%,
         100% {
            box-shadow: 0 0 0 0 rgba(237, 134, 0, 0.7);
         }

         50% {
            box-shadow: 0 0 0 12px rgba(237, 134, 0, 0);
         }
      }

      .input-field-wrapper {
         flex: 1;
         display: flex;
         flex-direction: column;
         gap: 10px;
      }

      .input-field {
         width: 100%;
         padding: 14px 20px;
         border: 2px solid var(--border-color);
         border-radius: 16px;
         font-family: var(--font-family);
         font-size: 15px;
         background: white;
         resize: none;
         max-height: 120px;
         transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
         font-weight: 500;
      }

      .input-field:focus {
         outline: none;
         border-color: var(--primary-color);
         background: white;
         box-shadow: 0 0 0 4px rgba(237, 134, 0, 0.1);
      }

      .input-field::placeholder {
         color: var(--text-light);
      }

      .input-info {
         display: flex;
         justify-content: space-between;
         align-items: center;
         font-size: 13px;
         color: var(--text-light);
         padding: 0 8px;
         font-weight: 600;
      }

      .send-btn {
         width: 48px;
         height: 48px;
         background: var(--primary-gradient);
         border: none;
         border-radius: 14px;
         cursor: pointer;
         display: flex;
         align-items: center;
         justify-content: center;
         color: white;
         font-size: 20px;
         transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
         flex-shrink: 0;
         box-shadow: 0 6px 20px rgba(237, 134, 0, 0.3);
      }

      .send-btn:hover:not(:disabled) {
         transform: translateY(-3px) scale(1.05);
         box-shadow: 0 10px 32px rgba(237, 134, 0, 0.4);
      }

      .send-btn:active:not(:disabled) {
         transform: translateY(-1px) scale(1.02);
      }

      .send-btn:disabled {
         opacity: 0.5;
         cursor: not-allowed;
         box-shadow: none;
      }

      /* Toast Notification */
      .toast {
         position: fixed;
         bottom: 35px;
         right: 35px;
         background: var(--text-dark);
         color: white;
         padding: 16px 24px;
         border-radius: 14px;
         font-size: 15px;
         font-weight: 600;
         display: flex;
         align-items: center;
         gap: 12px;
         z-index: 9999;
         animation: slideInRight 0.4s cubic-bezier(0.4, 0, 0.2, 1);
         box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
         backdrop-filter: blur(10px);
      }

      @keyframes slideInRight {
         from {
            transform: translateX(400px);
            opacity: 0;
         }

         to {
            transform: translateX(0);
            opacity: 1;
         }
      }

      .toast.success {
         background: linear-gradient(135deg, #10b981 0%, #059669 100%);
      }

      .toast.error {
         background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
      }

      .toast.info {
         background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
      }

      .toast::before {
         content: '';
         width: 4px;
         height: 100%;
         position: absolute;
         left: 0;
         top: 0;
         background: white;
         border-radius: 14px 0 0 14px;
      }


      /* --- CSS PERBAIKAN MOBILE (SCROLLABLE HEADER) --- */

      /* 1. Sembunyikan navigasi scroll di desktop */
      .mobile-nav-scroll {
         display: none;
      }

      /* 2. Sembunyikan tombol hamburger (jika ada) */
      #mobile-menu-toggle {
         display: none;
      }


      /* Responsive */
      @media (max-width: 1024px) {
         .sidebar {
            width: 260px;
         }

         .message-content {
            max-width: 75%;
         }
      }

      /* --- BLOK 768px YANG DIPERBARUI --- */
      @media (max-width: 768px) {

         /* Buat header bisa memuat banyak baris */
         .chat-header {
            flex-wrap: wrap;
            /* PENTING */
            height: auto;
            /* Izinkan ketinggian dinamis */
            padding: 15px 20px;
            align-items: center;
            /* Merapikan baris 1 */
         }

         /* Baris 1 (Kiri): Judul */
         .chat-header-left {
            flex-basis: auto;
            flex-grow: 1;
            order: 1;
            /* Urutan pertama */
            gap: 15px;
            /* Kurangi gap */
         }

         /* PERUBAHAN BARU 1: Kecilkan Judul & Status */
         .chat-header-info h4 {
            font-size: 16px;
            /* Lebih kecil dari 18px */
         }

         .chat-header-info span {
            font-size: 12px;
            /* Lebih kecil dari 13px */
            gap: 6px;
            /* Lebih rapat dari 8px */
         }

         /* Baris 1 (Kanan): Tombol Aksi */
         .chat-header-actions {
            flex-basis: auto;
            order: 2;
            /* Pindah ke baris 1 */
            padding-top: 0;
            justify-content: flex-end;
            border-top: none;
            margin-top: 0;
         }

         /* Baris 2: Navigasi Scroll */
         .mobile-nav-scroll {
            display: flex;
            /* Aktifkan di mobile */
            flex-basis: 100%;
            /* Ambil 1 baris penuh */
            order: 3;
            /* Pindah ke baris 2 */
            overflow-x: auto;
            white-space: nowrap;
            padding: 12px 0 8px 0;

            /* Sembunyikan scrollbar visual */
            -ms-overflow-style: none;
            /* IE/Edge */
            scrollbar-width: none;
            /* Firefox */
         }

         .mobile-nav-scroll::-webkit-scrollbar {
            display: none;
            /* Chrome/Safari */
         }

         /* PERUBAHAN BARU 2: Kecilkan Nav Item */
         .mobile-nav-item {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            /* Lebih rapat dari 8px */
            padding: 4px 12px;
            /* Lebih ramping dari 5px 14px */
            margin-right: 10px;
            border-radius: 12px;
            background: var(--bg-medium);
            color: var(--text-dark);
            font-size: 13px;
            /* Lebih kecil dari 14px */
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
         }

         .mobile-nav-item:hover,
         .mobile-nav-item.active {
            background: var(--primary-gradient);
            color: white;
            box-shadow: var(--shadow-md);
         }

         /* Sembunyikan .sidebar di mobile */
         .sidebar {
            display: none;
         }

         /* Dan pastikan chat-area mengambil 100% lebar */
         .chat-area {
            width: 100%;
         }

         /* Penyesuaian lain dari kode asli Anda */
         .messages-area {
            padding: 20px;
            gap: 20px;
         }

         .input-area {
            padding: 18px 20px;
            flex-shrink: 0;
         }

         .message-content {
            max-width: 80%;
            font-size: 14px;
         }

         .quick-prompts {
            grid-template-columns: 1fr;
            max-width: 100%;
         }

         .welcome-icon {
            width: 80px;
            height: 80px;
            font-size: 40px;
         }

         .welcome-message h2 {
            font-size: 24px;
         }

         .welcome-message p {
            font-size: 15px;
         }
      }

      /* --- BLOK 768px BERAKHIR --- */


      @media (max-width: 480px) {
         /* Blok ini menyesuaikan layout dari 768px */

         .chat-header {
            padding: 12px 15px;
         }

         /* PERUBAHAN BARU 3: Kecilkan Judul lebih lanjut */
         .chat-header-info h4 {
            font-size: 15px;
            /* Lebih kecil dari 16px */
         }

         /* Sesuaikan tombol aksi di baris 1 */
         .chat-header-actions {
            gap: 5px;
            /* Rapatkan tombol */
         }

         /* PERUBAHAN BARU 4: Kecilkan Nav Item lebih lanjut */
         .mobile-nav-item {
            padding: 3px 10px;
            /* Lebih ramping dari 4px 10px */
            font-size: 12px;
            gap: 4px;
            /* Lebih rapat dari 5px */
         }

         .header-btn {
            width: 38px;
            height: 38px;
            font-size: 16px;
         }

         .messages-area {
            padding: 15px;
            gap: 18px;
         }

         .input-area {
            padding: 15px;
            flex-shrink: 0;
         }

         .input-btn,
         .send-btn {
            width: 44px;
            height: 44px;
            font-size: 16px;
         }

         .message-content {
            max-width: 85%;
            font-size: 14px;
            padding: 14px 16px;
         }

         .message-avatar {
            width: 38px;
            height: 38px;
            font-size: 18px;
         }

         .toast {
            bottom: 20px;
            right: 20px;
            font-size: 14px;
            padding: 14px 20px;
         }
      }

      /* Fix image size in chat */
      .message-content img {
         max-width: 100%;
         height: auto;
         border-radius: 8px;
         margin-top: 8px;
         display: block;
      }
   </style>
</head>

<body>
   <div class="ai-chat-container">
      <div class="sidebar">
         <div class="sidebar-header">
            <div class="">
               <img src="assets/images/logo-icon.png" alt="Logo" class="chat-logo">
            </div>
            <div class="sidebar-title">
               <h3>ChatNiaga</h3>
               <p>AI Service</p>
            </div>
         </div>

         <div class="sidebar-menu">
            <a href="javascript:void(0)" class="menu-item active" data-route="/">
               <i class="fas fa-home"></i>
               <span>Home</span>
            </a>
            <a href="javascript:void(0)" class="menu-item" data-route="/products">
               <i class="fas fa-box"></i>
               <span>Produk</span>
            </a>
            <a href="javascript:void(0)" class="menu-item" data-route="/cart-list">
               <i class="fas fa-shopping-cart"></i>
               <span>Keranjang</span>
            </a>
            <a href="javascript:void(0)" class="menu-item" data-route="/my-wish-list">
               <i class="fas fa-heart"></i>
               <span>Wishlist</span>
            </a>
            <a href="javascript:void(0)" class="menu-item" data-route="/login">
               <i class="fas fa-sign-in-alt"></i>
               <span>Login</span>
            </a>
            <a href="javascript:void(0)" class="menu-item" data-route="/blogs">
               <i class="fas fa-newspaper"></i>
               <span>Blog</span>
            </a>
         </div>

         <div class="sidebar-footer">
            <button class="sidebar-btn sidebar-btn-primary">
               <i class="fas fa-plus"></i> Chat Baru
            </button>
            <button class="sidebar-btn sidebar-btn-secondary">
               <i class="fas fa-history"></i> Riwayat
            </button>
         </div>
      </div>

      <div class="chat-area">
         <div class="chat-header">
            <div class="chat-header-left">
               <div class="">
                  <img src="assets/images/logo-icon.png" alt="Logo" class="chat-logo">
               </div>
               <div class="chat-header-info">
                  <h4>ChatNiaga AI Service</h4>
                  <span>
                     <span class="status-indicator"></span>
                     Online
                  </span>
               </div>
            </div>

            <div class="mobile-nav-scroll">
               <a href="javascript:void(0)" class="mobile-nav-item active" data-route="/">
                  <i class="fas fa-home"></i> <span>Home</span>
               </a>
               <a href="javascript:void(0)" class="mobile-nav-item" data-route="/products">
                  <i class="fas fa-box"></i> <span>Produk</span>
               </a>
               <a href="javascript:void(0)" class="mobile-nav-item" data-route="/cart-list">
                  <i class="fas fa-shopping-cart"></i> <span>Keranjang</span>
               </a>
               <a href="javascript:void(0)" class="mobile-nav-item" data-route="/my-wish-list">
                  <i class="fas fa-heart"></i> <span>Wishlist</span>
               </a>
               <a href="javascript:void(0)" class="mobile-nav-item" data-route="/login">
                  <i class="fas fa-sign-in-alt"></i> <span>Login</span>
               </a>
               <a href="javascript:void(0)" class="mobile-nav-item" data-route="/blogs">
                  <i class="fas fa-newspaper"></i> <span>Blog</span>
               </a>
            </div>

            <div class="chat-header-actions">
               <button class="header-btn" id="tts-toggle" title="Toggle TTS">
                  <i class="fas fa-volume-up"></i>
               </button>
               <button class="header-btn" id="mute-btn" title="Mute">
                  <i class="fas fa-volume-mute"></i>
               </button>
               <button class="header-btn" id="clear-chat" title="Clear Chat">
                  <i class="fas fa-trash"></i>
               </button>
            </div>
         </div>

         <div class="messages-area" id="messages-area">
            <div class="welcome-message">
               <div class="welcome-icon">
                  <i class="fas fa-sparkles"></i>
               </div>
               <h2>Selamat datang di ChatNiaga AI</h2>
               <p>Saya siap membantu Anda dengan pertanyaan tentang produk, pesanan, pengiriman, dan layanan
                  marketplace kami.</p>

               <div class="quick-prompts">
                  <div class="prompt-card" onclick="setPrompt('Apa produk terbaru yang tersedia?')">
                     <div class="prompt-card-icon">
                        <i class="fas fa-star"></i>
                     </div>
                     <div class="prompt-card-text">Produk Terbaru</div>
                  </div>
                  <div class="prompt-card" onclick="setPrompt('Berapa lama waktu pengiriman ke kota saya?')">
                     <div class="prompt-card-icon">
                        <i class="fas fa-clock"></i>
                     </div>
                     <div class="prompt-card-text">Informasi Pengiriman</div>
                  </div>
                  <div class="prompt-card" onclick="setPrompt('Apa kebijakan pengembalian produk Anda?')">
                     <div class="prompt-card-icon">
                        <i class="fas fa-undo"></i>
                     </div>
                     <div class="prompt-card-text">Kebijakan Pengembalian</div>
                  </div>
               </div>
            </div>
         </div>

         <div class="input-area">
            <div class="input-container">
               <div class="input-actions">
                  <button class="input-btn" id="mic-btn" title="Voice Input (STT)">
                     <i class="fas fa-microphone"></i>
                  </button>
               </div>
               <div class="input-field-wrapper">
                  <textarea id="input-field" class="input-field"
                     placeholder="Ketik pesan Anda atau gunakan voice input..." rows="1"></textarea>
                  <div class="input-info">
                     <span id="char-count">0/1000</span>
                  </div>
               </div>
               <button class="send-btn" id="send-btn" disabled>
                  <i class="fas fa-paper-plane"></i>
               </button>
            </div>
         </div>
      </div>
   </div>

   <script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>
   <script>
      // State
      let isRecording = false;
      let isTTSEnabled = localStorage.getItem('ai_tts_enabled') === 'true';
      let isMuted = localStorage.getItem('ai_muted') === 'true';
      let currentAudio = null;
      let audioCache = {};
      const MAX_CHARS = 1000;
      let currentChatId = null;
      let chatHistory = {};

      // DOM Elements
      const messagesArea = document.getElementById('messages-area');
      const inputField = document.getElementById('input-field');
      const sendBtn = document.getElementById('send-btn');
      const micBtn = document.getElementById('mic-btn');
      const clearChatBtn = document.getElementById('clear-chat');
      const ttsToggleBtn = document.getElementById('tts-toggle');
      const muteBtn = document.getElementById('mute-btn');
      const charCountSpan = document.getElementById('char-count');

      // Web Speech API
      const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
      let recognition = null;
      if (SpeechRecognition) {
         recognition = new SpeechRecognition();
         recognition.lang = 'id-ID';
         recognition.continuous = false;
         recognition.interimResults = true;
      }

      // Initialize
      document.addEventListener('DOMContentLoaded', function() {
         updateTTSUI();
         setupEventListeners();
         setupAutoResize();
         setupMenuNavigation(); // Perhatikan ini
         loadChatHistory();
         initializeNewChat();
      });

      function setupEventListeners() {
         inputField.addEventListener('input', handleInput);
         inputField.addEventListener('keypress', handleKeyPress);
         sendBtn.addEventListener('click', sendMessage);
         micBtn.addEventListener('click', toggleVoiceInput);
         clearChatBtn.addEventListener('click', showDeleteConfirmation);
         ttsToggleBtn.addEventListener('click', toggleTTS);
         muteBtn.addEventListener('click', toggleMute);

         document.querySelector('.sidebar-btn-primary').addEventListener('click', startNewChat);
         document.querySelector('.sidebar-btn-secondary').addEventListener('click', showChatHistory);

         if (recognition) {
            recognition.onstart = () => {
               micBtn.classList.add('recording');
               isRecording = true;
               showToast('Dengarkan...', 'info');
            };

            recognition.onresult = (event) => {
               let interimTranscript = '';
               let finalTranscript = '';

               for (let i = event.resultIndex; i < event.results.length; i++) {
                  const transcript = event.results[i][0].transcript;
                  if (event.results[i].isFinal) {
                     finalTranscript += transcript + ' ';
                  } else {
                     interimTranscript += transcript;
                  }
               }

               inputField.value = finalTranscript || interimTranscript;
               handleInput();
            };

            recognition.onerror = (event) => {
               let errorMsg = 'Gagal mengenali suara';
               if (event.error === 'no-speech') {
                  errorMsg = 'Tidak ada suara terdeteksi. Coba lagi.';
               } else if (event.error === 'audio-capture') {
                  errorMsg = 'Mikrofon tidak tersedia. Izinkan akses mikrofon.';
               } else if (event.error === 'network') {
                  errorMsg = 'Kesalahan jaringan. Coba lagi.';
               }
               showToast(errorMsg, 'error');
            };

            recognition.onend = () => {
               micBtn.classList.remove('recording');
               isRecording = false;
            };
         }
      }

      function setupAutoResize() {
         inputField.addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = (this.scrollHeight) + 'px';
         });
      }

      // --- FUNGSI YANG DIPERBARUI ---
      function setupMenuNavigation() {
         // Kode ini menyeleksi SEMUA tombol navigasi (desktop dan mobile)
         document.querySelectorAll('.menu-item, .mobile-nav-item').forEach(item => {
            item.addEventListener('click', function(e) {
               e.preventDefault();
               const route = this.getAttribute('data-route');

               // Cek apakah ini tombol mobile atau desktop
               if (this.classList.contains('mobile-nav-item')) {
                  // Jika ini tombol MOBILE, update status .active HANYA untuk grup mobile
                  document.querySelectorAll('.mobile-nav-item').forEach(m => m.classList.remove('active'));
               } else {
                  // Jika ini tombol DESKTOP, update status .active HANYA untuk grup desktop
                  document.querySelectorAll('.menu-item').forEach(m => m.classList.remove('active'));
               }

               // Tambahkan .active ke tombol yang baru diklik
               this.classList.add('active');

               // Navigasi ke halaman baru
               window.location.href = route;
            });
         });
      }
      // --- AKHIR FUNGSI YANG DIPERBARUI ---

      function handleInput() {
         const length = inputField.value.length;
         charCountSpan.textContent = `${length}/${MAX_CHARS}`;
         sendBtn.disabled = length === 0;

         if (length > MAX_CHARS) {
            inputField.value = inputField.value.substring(0, MAX_CHARS);
            charCountSpan.textContent = `${MAX_CHARS}/${MAX_CHARS}`;
         }
      }

      function handleKeyPress(e) {
         if (e.key === 'Enter' && !e.shiftKey && !sendBtn.disabled) {
            e.preventDefault();
            sendMessage();
         }
      }

      function setPrompt(text) {
         inputField.value = text;
         inputField.style.height = 'auto';
         inputField.style.height = (inputField.scrollHeight) + 'px';
         handleInput();
         inputField.focus();
      }

      function sendMessage() {
         const message = inputField.value.trim();
         if (!message) return;

         addMessage(message, 'user');

         inputField.value = '';
         inputField.style.height = 'auto';
         handleInput();

         sendBtn.disabled = true;
         showTypingIndicator();

         const requestData = {
            message: message
         };

         fetch('/chatbot/chat', {
               method: 'POST',
               headers: {
                  'Content-Type': 'application/json',
                  'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
               },
               body: JSON.stringify(requestData)
            })
            .then(res => res.json())
            .then(data => {
               removeTypingIndicator();
               if (data.success) {
                  const messageElement = addMessage(data.message, 'bot');
                  if (isTTSEnabled && !isMuted) {
                     playTTS(data.message, messageElement);
                  }
               } else {
                  addMessage('Maaf, terjadi kesalahan. Silakan coba lagi.', 'bot');
               }
            })
            .catch(error => {
               console.error('Error:', error);
               removeTypingIndicator();
               addMessage('Maaf, terjadi kesalahan koneksi.', 'bot');
            });
      }

      function addMessage(content, type, shouldSave = true) {
         const messageDiv = document.createElement('div');
         messageDiv.className = `message ${type}`;

         const avatar = document.createElement('div');
         avatar.className = 'message-avatar';
         avatar.innerHTML = `
                ${type === 'bot'
                    ? '<img src="assets/images/logo-icon.png" class="chat-avatar-img" alt="Bot Avatar">'
                    : '<i class="fas fa-user"></i>'
                }
            `;

         const contentDiv = document.createElement('div');
         contentDiv.className = 'message-content';

         if (type === 'bot') {
             // Parse Markdown for bot messages
             contentDiv.innerHTML = marked.parse(content);
         } else {
             // Plain text for user messages
             const text = document.createElement('p');
             text.textContent = content;
             contentDiv.appendChild(text);
         }

         if (type === 'bot') {
            const actions = document.createElement('div');
            actions.className = 'message-actions';

            const copyBtn = document.createElement('button');
            copyBtn.className = 'message-btn';
            copyBtn.innerHTML = '<i class="fas fa-copy"></i> Salin';
            copyBtn.onclick = () => copyToClipboard(content);

            const shareBtn = document.createElement('button');
            shareBtn.className = 'message-btn';
            shareBtn.innerHTML = '<i class="fas fa-share-alt"></i> Bagikan';
            shareBtn.onclick = () => shareMessage(content);

            const playBtn = document.createElement('button');
            playBtn.className = 'play-audio-btn';
            playBtn.title = 'Putar audio';
            playBtn.innerHTML = '<i class="fas fa-play"></i>';
            playBtn.onclick = () => {
               if (isTTSEnabled) {
                  playTTS(content, messageDiv);
               } else {
                  showToast('Aktifkan TTS terlebih dahulu', 'info');
               }
            };

            actions.appendChild(copyBtn);
            actions.appendChild(shareBtn);
            actions.appendChild(playBtn);
            contentDiv.appendChild(actions);
         }

         messageDiv.appendChild(avatar);
         messageDiv.appendChild(contentDiv);

         const welcomeMsg = messagesArea.querySelector('.welcome-message');
         if (welcomeMsg) {
            welcomeMsg.remove();
         }

         messagesArea.appendChild(messageDiv);

         if (shouldSave) {
            saveChatMessage(content, type);
         }

         scrollToBottom();
         return messageDiv;
      }

      function showTypingIndicator() {
         const indicator = document.createElement('div');
         indicator.className = 'message bot';
         indicator.id = 'typing-indicator';
         indicator.innerHTML = `
                <div class="message-avatar">
                    <img src="assets/images/logo-icon.png" alt="Logo" class="chat-avatar-img">
                </div>
                <div class="typing-indicator">
                    <span class="typing-dot"></span>
                    <span class="typing-dot"></span>
                    <span class="typing-dot"></span>
                </div>
                `;
         messagesArea.appendChild(indicator);
         scrollToBottom();
      }

      function removeTypingIndicator() {
         const indicator = document.getElementById('typing-indicator');
         if (indicator) indicator.remove();
      }

      function scrollToBottom() {
         setTimeout(() => {
            messagesArea.scrollTop = messagesArea.scrollHeight;
         }, 100);
      }

      function copyToClipboard(text) {
         if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(text).then(() => {
               showToast('Teks berhasil disalin!', 'success');
            }).catch(err => {
               copyToClipboardFallback(text);
            });
         } else {
            copyToClipboardFallback(text);
         }
      }

      function copyToClipboardFallback(text) {
         const textarea = document.createElement('textarea');
         textarea.value = text;
         textarea.style.position = 'fixed';
         textarea.style.opacity = '0';
         textarea.style.pointerEvents = 'none';
         document.body.appendChild(textarea);

         try {
            textarea.select();
            textarea.setSelectionRange(0, 99999);
            const successful = document.execCommand('copy');
            if (successful) {
               showToast('Teks berhasil disalin!', 'success');
            } else {
               showToast('Gagal menyalin teks.', 'error');
            }
         } catch (err) {
            console.error('Copy fallback error:', err);
            showToast('Gagal menyalin teks.', 'error');
         } finally {
            document.body.removeChild(textarea);
         }
      }

      function shareMessage(text) {
         if (navigator.share) {
            navigator.share({
               title: 'ChatNiaga AI',
               text: text
            }).catch(err => {
               console.log('Share dibatalkan:', err);
            });
         } else {
            copyToClipboard(text);
            showToast('Tidak ada app share, teks sudah disalin ke clipboard', 'info');
         }
      }

      function toggleVoiceInput() {
         if (!recognition) {
            showToast('Web Speech API tidak didukung oleh browser Anda. Gunakan Chrome, Edge, atau Safari terbaru.', 'error');
            return;
         }

         if (!isRecording) {
            startSpeechRecognition();
         } else {
            stopSpeechRecognition();
         }
      }

      function startSpeechRecognition() {
         if (!recognition) return;

         try {
            recognition.start();
         } catch (err) {
            console.warn('Speech recognition already running:', err);
         }
      }

      function stopSpeechRecognition() {
         if (!recognition) return;
         recognition.abort();
      }

      function simpleHash(str) {
         let hash = 0;
         for (let i = 0; i < str.length; i++) {
            const char = str.charCodeAt(i);
            hash = ((hash << 5) - hash) + char;
            hash = hash & hash;
         }
         return 'hash_' + Math.abs(hash).toString(36);
      }

      function playTTS(text, messageElement = null) {
         if (!text.trim()) return;

         if (currentAudio) {
            currentAudio.pause();
            currentAudio = null;
         }

         const textHash = simpleHash(text);

         if (audioCache[textHash]) {
            playAudioBlob(audioCache[textHash], messageElement);
            return;
         }

         fetch('/chatbot/tts', {
               method: 'POST',
               headers: {
                  'Content-Type': 'application/json',
                  'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
               },
               body: JSON.stringify({
                  text: text,
                  voice_id: '21m00Tcm4TlvDq8ikWAM'
               })
            })
            .then(res => res.blob())
            .then(blob => {
               audioCache[textHash] = blob;
               playAudioBlob(blob, messageElement);
            })
            .catch(err => {
               console.error('TTS error:', err);
               showToast('Gagal memutar audio.', 'error');
            });
      }

      function playAudioBlob(blob, messageElement = null) {
         if (!isTTSEnabled || isMuted) {
            showToast('TTS sedang dinonaktifkan atau dibisukan', 'info');
            return;
         }

         const audioUrl = URL.createObjectURL(blob);
         currentAudio = new Audio(audioUrl);

         if (messageElement) {
            const textContent = messageElement.querySelector('p');
            if (textContent) {
               textContent.style.display = 'block';
            }
         }

         currentAudio.addEventListener('ended', () => {
            currentAudio = null;
         });

         currentAudio.addEventListener('pause', () => {
            if (!currentAudio || currentAudio.paused) {
               currentAudio = null;
            }
         });

         currentAudio.play().catch(err => {
            console.error('Playback failed:', err);
            showToast('Gagal memutar audio.', 'error');
         });
      }

      function toggleTTS() {
         isTTSEnabled = !isTTSEnabled;
         localStorage.setItem('ai_tts_enabled', isTTSEnabled);

         if (!isTTSEnabled && currentAudio) {
            currentAudio.pause();
            currentAudio.currentTime = 0;
            currentAudio = null;
            showToast('Audio TTS dihentikan', 'info');
         }

         updateTTSUI();
      }

      function toggleMute() {
         isMuted = !isMuted;
         localStorage.setItem('ai_muted', isMuted);

         if (isMuted && currentAudio) {
            currentAudio.pause();
            currentAudio.currentTime = 0;
            currentAudio = null;
            showToast('Audio TTS dibisukan', 'info');
         }

         updateTTSUI();
      }

      function updateTTSUI() {
         if (isTTSEnabled) {
            ttsToggleBtn.classList.remove('tts-disabled');
            ttsToggleBtn.classList.add('active');
            ttsToggleBtn.title = 'Disable TTS';
         } else {
            ttsToggleBtn.classList.add('tts-disabled');
            ttsToggleBtn.classList.remove('active');
            ttsToggleBtn.title = 'Enable TTS';
         }

         if (isMuted) {
            muteBtn.classList.add('active');
            muteBtn.title = 'Unmute';
         } else {
            muteBtn.classList.remove('active');
            muteBtn.title = 'Mute';
         }
      }

      function showDeleteConfirmation() {
         const modal = document.createElement('div');
         modal.className = 'delete-confirmation-modal';

         const container = document.createElement('div');
         container.className = 'delete-confirmation-content';

         const icon = document.createElement('div');
         icon.className = 'delete-confirmation-icon';
         icon.innerHTML = '<i class="fas fa-trash"></i>';
         container.appendChild(icon);

         const title = document.createElement('h3');
         title.textContent = 'Hapus Semua Pesan?';
         container.appendChild(title);

         const message = document.createElement('p');
         message.textContent = 'Pesan-pesan yang sudah dihapus tidak dapat dipulihkan. Apakah Anda yakin ingin melanjutkan?';
         container.appendChild(message);

         const buttonsDiv = document.createElement('div');
         buttonsDiv.className = 'delete-confirmation-buttons';

         const cancelBtn = document.createElement('button');
         cancelBtn.className = 'delete-confirmation-btn delete-confirmation-btn-cancel';
         cancelBtn.textContent = 'Batal';
         cancelBtn.onclick = () => modal.remove();
         buttonsDiv.appendChild(cancelBtn);

         const confirmBtn = document.createElement('button');
         confirmBtn.className = 'delete-confirmation-btn delete-confirmation-btn-confirm';
         confirmBtn.textContent = 'Hapus';
         confirmBtn.onclick = () => {
            modal.remove();
            clearChat();
         };
         buttonsDiv.appendChild(confirmBtn);

         container.appendChild(buttonsDiv);
         modal.appendChild(container);

         modal.onclick = (e) => {
            if (e.target === modal) {
               modal.remove();
            }
         };

         document.body.appendChild(modal);
      }

      function clearChat() {
         fetch('/chatbot/clear', {
               method: 'POST',
               headers: {
                  'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
               }
            })
            .then(res => res.json())
            .then(data => {
               if (data.success) {
                  messagesArea.innerHTML = `
                            <div class="welcome-message">
                                <div class="welcome-icon">
                                    <i class="fas fa-sparkles"></i>
                                </div>
                                <h2>Selamat datang di ChatNiaga AI</h2>
                                <p>Saya siap membantu Anda dengan pertanyaan tentang produk, pesanan, pengiriman, dan layanan marketplace kami.</p>
                            </div>
                        `;
                  showToast('Chat berhasil dihapus!', 'success');
               }
            });
      }

      function showToast(message, type = 'info') {
         const toast = document.createElement('div');
         toast.className = `toast ${type}`;
         toast.innerHTML = `<i class="fas ${type === 'success' ? 'fa-check-circle' : type === 'error' ? 'fa-exclamation-circle' : 'fa-info-circle'}"></i> ${message}`;
         document.body.appendChild(toast);

         setTimeout(() => {
            toast.remove();
         }, 3000);
      }

      function initializeNewChat() {
         const savedChatId = localStorage.getItem('current_chat_id');
         if (savedChatId && chatHistory[savedChatId]) {
            currentChatId = savedChatId;
            loadChatMessages(savedChatId);
         } else {
            startNewChat();
         }
      }

      function startNewChat() {
         currentChatId = 'chat_' + Date.now();
         chatHistory[currentChatId] = {
            id: currentChatId,
            title: 'Chat Baru',
            messages: [],
            createdAt: new Date().toLocaleString('id-ID')
         };

         localStorage.setItem('chat_history', JSON.stringify(chatHistory));
         localStorage.setItem('current_chat_id', currentChatId);

         messagesArea.innerHTML = `
                <div class="welcome-message">
                    <div class="welcome-icon">
                        <i class="fas fa-sparkles"></i>
                    </div>
                    <h2>Selamat datang di ChatNiaga AI</h2>
                    <p>Saya siap membantu Anda dengan pertanyaan tentang produk, pesanan, pengiriman, dan layanan marketplace kami.</p>
                    
                    <div class="quick-prompts">
                        <div class="prompt-card" onclick="setPrompt('Apa produk terbaru yang tersedia?')">
                            <div class="prompt-card-icon">
                                <i class="fas fa-star"></i>
                            </div>
                            <div class="prompt-card-text">Produk Terbaru</div>
                        </div>
                        <div class="prompt-card" onclick="setPrompt('Berapa lama waktu pengiriman ke kota saya?')">
                            <div class="prompt-card-icon">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="prompt-card-text">Informasi Pengiriman</div>
                        </div>
                        <div class="prompt-card" onclick="setPrompt('Apa kebijakan pengembalian produk Anda?')">
                            <div class="prompt-card-icon">
                                <i class="fas fa-undo"></i>
                            </div>
                            <div class="prompt-card-text">Kebijakan Pengembalian</div>
                        </div>
                    </div>
                </div>
                `;

         showToast('Chat baru telah dibuat', 'success');
      }

      function loadChatHistory() {
         const savedHistory = localStorage.getItem('chat_history');
         if (savedHistory) {
            try {
               chatHistory = JSON.parse(savedHistory);
            } catch (e) {
               chatHistory = {};
            }
         }
      }

      function showChatHistory() {
         if (Object.keys(chatHistory).length === 0) {
            showToast('Tidak ada riwayat chat', 'info');
            return;
         }

         const modal = document.createElement('div');
         modal.className = 'chat-history-modal';

         const container = document.createElement('div');
         container.className = 'chat-history-container';

         const header = document.createElement('div');
         header.className = 'history-header';
         header.innerHTML = '<h3><i class="fas fa-history"></i> Riwayat Chat</h3>';

         const closeBtn = document.createElement('button');
         closeBtn.className = 'history-close';
         closeBtn.innerHTML = '<i class="fas fa-times"></i>';
         closeBtn.onclick = () => modal.remove();

         header.appendChild(closeBtn);
         container.appendChild(header);

         const list = document.createElement('div');
         list.className = 'history-list';

         Object.values(chatHistory).reverse().forEach(chat => {
            const messageCount = chat.messages.length;
            const preview = chat.messages.length > 0 ? chat.messages[0].content.substring(0, 50) + '...' : 'Tidak ada pesan';

            const item = document.createElement('div');
            item.className = 'history-item';
            item.innerHTML = `
                        <div class="history-item-title">${chat.title}</div>
                        <div class="history-item-preview">${preview}</div>
                        <div class="history-item-meta">
                            <span><i class="fas fa-calendar"></i> ${chat.createdAt}</span>
                            <span><i class="fas fa-comments"></i> ${messageCount} pesan</span>
                        </div>
                    `;
            item.onclick = () => {
               loadChatMessages(chat.id);
               modal.remove();
            };

            list.appendChild(item);
         });

         container.appendChild(list);
         modal.appendChild(container);

         modal.onclick = (e) => {
            if (e.target === modal) {
               modal.remove();
            }
         };

         document.body.appendChild(modal);
      }

      function loadChatMessages(chatId) {
         const chat = chatHistory[chatId];
         if (!chat) return;

         currentChatId = chatId;
         localStorage.setItem('current_chat_id', chatId);

         messagesArea.innerHTML = '';

         if (chat.messages.length === 0) {
            messagesArea.innerHTML = `
                    <div class="welcome-message">
                        <div class="welcome-icon">
                            <i class="fas fa-comment-dots"></i>
                        </div>
                        <h2>Mulai Percakapan</h2>
                        <p>Tidak ada pesan dalam chat ini. Mulai dengan mengetik pertanyaan Anda.</p>
                    </div>
                `;
         } else {
            chat.messages.forEach(msg => {
               addMessage(msg.content, msg.type, false);
            });
            scrollToBottom();
         }

         showToast('Chat dimuat', 'success');
      }

      function saveChatMessage(content, type) {
         if (!currentChatId || !chatHistory[currentChatId]) return;

         chatHistory[currentChatId].messages.push({
            content: content,
            type: type,
            timestamp: new Date().toISOString()
         });

         if (type === 'user' && chatHistory[currentChatId].title === 'Chat Baru') {
            chatHistory[currentChatId].title = content.substring(0, 30) + (content.length > 30 ? '...' : '');
         }

         localStorage.setItem('chat_history', JSON.stringify(chatHistory));
      }
   </script>
</body>

</html>