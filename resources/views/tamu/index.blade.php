<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Tamu - BRMP-Unggas dan Aneka Ternak</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/glightbox/3.2.0/css/glightbox.min.css" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
    :root {
        --primary-50: #eff6ff;
        --primary-100: #dbeafe;
        --primary-500: #3b82f6;
        --primary-600: #2563eb;
        --primary-700: #1d4ed8;
        --primary-900: #1e3a8a;
        
        --secondary-50: #f8fafc;
        --secondary-100: #f1f5f9;
        --secondary-200: #e2e8f0;
        --secondary-300: #cbd5e1;
        --secondary-400: #94a3b8;
        --secondary-500: #64748b;
        --secondary-600: #475569;
        --secondary-700: #334155;
        --secondary-800: #1e293b;
        --secondary-900: #0f172a;
        
        --success-50: #f0fdf4;
        --success-500: #22c55e;
        --warning-50: #fffbeb;
        --warning-500: #f59e0b;
        --error-50: #fef2f2;
        --error-500: #ef4444;
        
        --gradient-primary: linear-gradient(135deg, #169DE0 0%, #6BDD13 100%);
        --gradient-secondary: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        --gradient-success: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        
        --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        
        --border-radius-sm: 6px;
        --border-radius-md: 12px;
        --border-radius-lg: 16px;
        --border-radius-xl: 20px;
        
        --spacing-xs: 0.25rem;
        --spacing-sm: 0.5rem;
        --spacing-md: 1rem;
        --spacing-lg: 1.5rem;
        --spacing-xl: 2rem;
        --spacing-2xl: 3rem;
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        line-height: 1.6;
        color: var(--secondary-700);
        background: var(--secondary-50);
    }

    .modern-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: var(--spacing-lg);
    }

   
    .hero-section {
        background: var(--gradient-primary);
        border-radius: var(--border-radius-xl);
        padding: var(--spacing-2xl);
        margin-bottom: var(--spacing-xl);
        color: white;
        position: relative;
        overflow: hidden;
    }

    .hero-content {
        display: grid;
        grid-template-columns: 1fr auto;
        gap: var(--spacing-xl);
        align-items: center;
        position: relative;
        z-index: 2;
    }

    .hero-badge {
        display: inline-flex;
        align-items: center;
        gap: var(--spacing-sm);
        background: rgba(255, 255, 255, 0.15);
        padding: var(--spacing-sm) var(--spacing-md);
        border-radius: 50px;
        font-size: 0.875rem;
        font-weight: 500;
        margin-bottom: var(--spacing-md);
        backdrop-filter: blur(10px);
    }

    .hero-title {
        font-size: 2rem;
        font-weight: 800;
        margin-bottom: var(--spacing-md);
        line-height: 1.2;
        background: linear-gradient(135deg, #ffffff 0%, #f0f9ff 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .hero-subtitle {
        font-size: 1.125rem;
        line-height: 1.7;
        opacity: 0.9;
        margin-bottom: var(--spacing-xl);
        max-width: 600px;
    }

    .hero-stats {
        display: flex;
        gap: var(--spacing-lg);
    }

    .stat-card {
        background: rgba(255, 255, 255, 0.1);
        padding: var(--spacing-md);
        border-radius: var(--border-radius-md);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        text-align: center;
        min-width: 120px;
    }

    .stat-number {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: var(--spacing-xs);
    }

    .stat-label {
        font-size: 0.875rem;
        opacity: 0.8;
    }

    .hero-visual {
        position: relative;
        width: 200px;
        height: 200px;
    }

    .floating-elements {
        position: relative;
        width: 100%;
        height: 100%;
    }

    .float-element {
        position: absolute;
        width: 80px;
        height: 80px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        animation: float 6s ease-in-out infinite;
    }

    .float-element img {
        width: 32px;
        height: 40px;
        object-fit: cover;
    }

    .float-1 { top: 0; left: 0; animation-delay: 0s; }
    .float-2 { top: 0; right: 0; animation-delay: 2s; }
    .float-3 { bottom: 0; left: 50%; transform: translateX(-50%); animation-delay: 4s; }

    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-20px); }
    }

    .action-bar {
        background: white;
        padding: var(--spacing-lg);
        border-radius: var(--border-radius-lg);
        box-shadow: var(--shadow-sm);
        margin-bottom: var(--spacing-xl);
        border: 1px solid var(--secondary-200);
    }

    .action-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: var(--spacing-lg);
    }

    .section-title {
        font-size: 1.875rem;
        font-weight: 700;
        color: var(--secondary-900);
        margin-bottom: var(--spacing-xs);
    }

    .section-subtitle {
        color: var(--secondary-500);
        font-size: 1rem;
    }

    .btn-primary {
        background: var(--gradient-primary);
        color: white;
        border: none;
        padding: var(--spacing-md) var(--spacing-lg);
        border-radius: var(--border-radius-md);
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: var(--spacing-sm);
        transition: all 0.3s ease;
        box-shadow: var(--shadow-md);
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-lg);
        color: white;
    }


    .alert-success {
        background: var(--success-50);
        border: 1px solid var(--success-500);
        border-radius: var(--border-radius-md);
        padding: var(--spacing-md);
        margin-bottom: var(--spacing-lg);
        display: flex;
        align-items: flex-start;
        gap: var(--spacing-md);
    }

    .alert-icon {
        color: var(--success-500);
        font-size: 1.25rem;
        margin-top: 2px;
    }

    .alert-content {
        flex: 1;
    }

    .alert-title {
        font-weight: 600;
        color: var(--success-500);
        margin-bottom: var(--spacing-xs);
    }

    .alert-message {
        color: var(--secondary-700);
    }

    .alert-close {
        background: none;
        border: none;
        color: var(--success-500);
        cursor: pointer;
        padding: var(--spacing-xs);
        border-radius: var(--border-radius-sm);
        transition: background-color 0.2s;
    }

    .alert-close:hover {
        background: var(--success-500);
        color: white;
    }

 
    .cards-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: var(--spacing-lg);
        margin-bottom: var(--spacing-xl);
    }

    .guest-card {
        background: white;
        border-radius: var(--border-radius-lg);
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--secondary-200);
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .guest-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-xl);
    }

    .card-header {
        background: linear-gradient(135deg, var(--secondary-50) 0%, var(--primary-50) 100%);
        padding: var(--spacing-lg);
        display: flex;
        align-items: center;
        gap: var(--spacing-md);
    }

    .guest-avatar {
        position: relative;
        flex-shrink: 0;
    }

    .avatar-img {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid white;
        box-shadow: var(--shadow-md);
        cursor: pointer;
        transition: transform 0.2s;
    }

    .avatar-img:hover {
        transform: scale(1.05);
    }

    .avatar-placeholder {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: var(--gradient-primary);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.5rem;
        border: 3px solid white;
        box-shadow: var(--shadow-md);
    }

    .status-dot {
        position: absolute;
        bottom: 5px;
        right: 5px;
        width: 16px;
        height: 16px;
        background: var(--success-500);
        border-radius: 50%;
        border: 2px solid white;
        box-shadow: var(--shadow-sm);
    }

    .guest-info {
        flex: 1;
    }

    .guest-name {
        font-size: 1.25rem;
        font-weight: 600;
        color: var(--secondary-900);
        margin-bottom: var(--spacing-xs);
    }

    .visit-info {
        display: flex;
        align-items: center;
        gap: var(--spacing-sm);
        color: var(--secondary-500);
        font-size: 0.875rem;
        background: white;
        padding: var(--spacing-sm) var(--spacing-md);
        border-radius: 20px;
        width: fit-content;
    }

    .card-body {
        padding: var(--spacing-lg);
    }

    .detail-item {
        display: flex;
        align-items: center;
        gap: var(--spacing-md);
        margin-bottom: var(--spacing-md);
    }

    .detail-item:last-child {
        margin-bottom: 0;
    }

    .detail-icon {
        width: 40px;
        height: 40px;
        background: var(--primary-50);
        border-radius: var(--border-radius-sm);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--primary-500);
        font-size: 0.875rem;
        flex-shrink: 0;
    }

    .detail-content {
        flex: 1;
    }

    .detail-label {
        display: block;
        font-size: 0.75rem;
        color: var(--secondary-400);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: var(--spacing-xs);
    }

    .detail-value {
        font-weight: 500;
        color: var(--secondary-700);
    }

    .card-footer {
        padding: var(--spacing-md) var(--spacing-lg);
        background: var(--secondary-50);
        border-top: 1px solid var(--secondary-200);
    }

    .action-group {
        display: flex;
        gap: var(--spacing-sm);
    }

    .btn-action {
        flex: 1;
        padding: var(--spacing-sm) var(--spacing-md);
        border-radius: var(--border-radius-sm);
        border: 1px solid;
        background: white;
        text-decoration: none;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: var(--spacing-xs);
        font-size: 0.875rem;
        font-weight: 500;
        transition: all 0.2s ease;
        cursor: pointer;
    }

    .btn-view {
        border-color: var(--primary-500);
        color: var(--primary-500);
    }

    .btn-view:hover {
        background: var(--primary-500);
        color: white;
        transform: translateY(-1px);
    }

    .btn-edit {
        border-color: var(--warning-500);
        color: var(--warning-500);
    }

    .btn-edit:hover {
        background: var(--warning-500);
        color: white;
        transform: translateY(-1px);
    }

    .btn-delete {
        border-color: var(--error-500);
        color: var(--error-500);
    }

    .btn-delete:hover {
        background: var(--error-500);
        color: white;
        transform: translateY(-1px);
    }

    .modal-content {
        border-radius: var(--border-radius-lg);
        border: none;
        box-shadow: var(--shadow-xl);
    }

    .modal-header {
        border-bottom: 1px solid var(--secondary-200);
        padding: var(--spacing-lg);
    }

    .modal-title {
        font-weight: 600;
        color: var(--secondary-900);
    }

    .modal-body {
        padding: var(--spacing-xl);
        text-align: center;
    }

    .modal-image {
        max-width: 100%;
        max-height: 400px;
        border-radius: var(--border-radius-md);
        box-shadow: var(--shadow-md);
    }

    .modal-placeholder {
        padding: var(--spacing-2xl) 0;
        color: var(--secondary-400);
    }

    .modal-placeholder i {
        font-size: 3rem;
        margin-bottom: var(--spacing-md);
    }

  
    .empty-state {
        text-align: center;
        padding: var(--spacing-2xl);
        background: white;
        border-radius: var(--border-radius-lg);
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--secondary-200);
        max-width: 500px;
        margin: 0 auto;
        margin-bottom: 35px;
    }

    .empty-icon {
        color: var(--secondary-300);
        font-size: 4rem;
        margin-bottom: var(--spacing-lg);
        animation: float 3s ease-in-out infinite;
    }

    .empty-title {
        font-size: 1.5rem;
        font-weight: 600;
        color: var(--secondary-700);
        margin-bottom: var(--spacing-md);
    }

    .empty-subtitle {
        color: var(--secondary-500);
        margin-bottom: var(--spacing-xl);
        line-height: 1.6;
    }


    .location-section {
        background: white;
        border-radius: var(--border-radius-lg);
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--secondary-200);
        overflow: hidden;
        margin-bottom: var(--spacing-xl);
    }

    .location-header {
        padding: var(--spacing-xl);
        background: linear-gradient(135deg, var(--secondary-50) 0%, var(--primary-50) 100%);
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: var(--spacing-lg);
    }

    .location-title {
        font-size: 1.5rem;
        font-weight: 600;
        color: var(--secondary-900);
        margin-bottom: var(--spacing-xs);
    }

    .location-subtitle {
        color: var(--secondary-500);
        font-size: 1rem;
    }

    .location-meta {
        display: flex;
        gap: var(--spacing-lg);
    }

    .meta-item {
        display: flex;
        align-items: center;
        gap: var(--spacing-sm);
        color: var(--secondary-600);
        font-size: 0.875rem;
        background: white;
        padding: var(--spacing-sm) var(--spacing-md);
        border-radius: var(--border-radius-sm);
        box-shadow: var(--shadow-sm);
    }

    .map-wrapper {
        position: relative;
        height: 400px;
    }

    .map-container {
        width: 100%;
        height: 100%;
    }

    .map-container iframe {
        width: 100%;
        height: 100%;
        border: none;
    }

    .map-overlay {
        position: absolute;
        top: var(--spacing-md);
        left: var(--spacing-md);
        background: rgba(255, 255, 255, 0.95);
        padding: var(--spacing-md);
        border-radius: var(--border-radius-md);
        box-shadow: var(--shadow-md);
        backdrop-filter: blur(10px);
        max-width: 250px;
    }

    .map-info h4 {
        font-size: 1rem;
        font-weight: 600;
        color: var(--secondary-900);
        margin-bottom: var(--spacing-xs);
    }

    .map-info p {
        color: var(--secondary-600);
        font-size: 0.875rem;
        margin-bottom: var(--spacing-md);
    }

    .map-link {
        color: var(--primary-500);
        text-decoration: none;
        font-size: 0.875rem;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: var(--spacing-xs);
        transition: color 0.2s;
    }

    .map-link:hover {
        color: var(--primary-600);
    }

    .clock-widget {
        position: fixed;
        bottom: var(--spacing-lg);
        right: var(--spacing-lg);
        background: rgba(0, 0, 0, 0.8);
        color: white;
        padding: var(--spacing-md);
        border-radius: var(--border-radius-md);
        backdrop-filter: blur(10px);
        z-index: 1000;
        text-align: center;
        min-width: 160px;
        box-shadow: var(--shadow-lg);
    }

    .clock-time {
        font-size: 1.25rem;
        font-weight: 600;
        margin-bottom: var(--spacing-xs);
    }

    .clock-date {
        font-size: 0.875rem;
        opacity: 0.8;
    }

    .pagination-container {
        display: flex;
        justify-content: center;
        margin-top: var(--spacing-xl);
    }

    @media (max-width: 768px) {
        .modern-container {
            padding: var(--spacing-md);
        }

        .hero-content {
            grid-template-columns: 1fr;
            text-align: center;
        }

        .hero-title {
            font-size: 2rem;
        }

        .hero-stats {
            justify-content: center;
        }

        .action-content {
            flex-direction: column;
            text-align: center;
        }

        .cards-grid {
            grid-template-columns: 1fr;
        }

        .location-header {
            flex-direction: column;
            text-align: center;
        }

        .location-meta {
            flex-direction: column;
            gap: var(--spacing-sm);
        }

        .map-wrapper {
            height: 300px;
        }

        .map-overlay {
            position: static;
            margin: var(--spacing-md);
            max-width: none;
        }

        .action-group {
            flex-direction: column;
        }

        .btn-action span {
            display: none;
        }

        .clock-widget {
            bottom: var(--spacing-md);
            right: var(--spacing-md);
            min-width: 120px;
        }
    }

    @media (max-width: 480px) {
        .hero-section {
            padding: var(--spacing-lg);
        }

        .hero-title {
            font-size: 1.75rem;
        }

        .hero-stats {
            flex-direction: column;
            gap: var(--spacing-md);
        }

        .cards-grid {
            grid-template-columns: 1fr;
            gap: var(--spacing-md);
        }

        .guest-card .card-header {
            flex-direction: column;
            text-align: center;
            gap: var(--spacing-md);
        }

        .guest-info {
            text-align: center;
        }
    }

 
.card-footer {
    padding: var(--spacing-md);
    background: var(--secondary-50);
    border-top: 1px solid var(--secondary-200);
}

.footer-content {
    display: flex;
    flex-direction: column;
    gap: var(--spacing-md);
}

.rating-wrapper {
    display: flex;
    flex-direction: column;
    gap: var(--spacing-xs);
    padding-top: var(--spacing-sm);
    border-top: 1px dashed var(--secondary-200);
}

.rating-label {
    display: block;
    color: var(--secondary-500);
    font-size: 1rem;
    text-align: center;
    margin-bottom: 2px;
}

.rating-options {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 4px;
}

.rating-btn {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 4px 2px;
    font-size: 0.65rem;
    background: white;
    border: 1px solid var(--secondary-200);
    border-radius: var(--border-radius-sm);
    cursor: pointer;
    transition: all 0.2s ease;
}

.rating-btn i {
    font-size: 0.9rem;
    margin-bottom: 2px;
}

.rating-btn span {
    font-size: 0.6rem;
}

.rating-btn:hover {
    transform: translateY(-1px);
    box-shadow: var(--shadow-sm);
}


.rating-btn[data-rating="1"]:hover {
    background: var(--error-50);
    border-color: var(--error-300);
    color: var(--error-600);
}

.rating-btn[data-rating="2"]:hover {
    background: var(--warning-50);
    border-color: var(--warning-300);
    color: var(--warning-600);
}

.rating-btn[data-rating="3"]:hover {
    background: var(--primary-50);
    border-color: var(--primary-300);
    color: var(--primary-600);
}

.rating-btn[data-rating="4"]:hover {
    background: var(--success-50);
    border-color: var(--success-300);
    color: var(--success-600);
}

.current-rating {
    text-align: center;
    font-size: 1rem;
    color: var(--secondary-600);
    margin-top: 4px;
}


@media (max-width: 992px) {
    .rating-options {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 576px) {
    .rating-btn span {
        display: none;
    }
    
    .rating-btn i {
        font-size: 1rem;
    }
}

.rating-feedback {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background: white;
    padding: var(--spacing-xs) var(--spacing-sm);
    border-radius: var(--border-radius-sm);
    box-shadow: var(--shadow-md);
    display: flex;
    align-items: center;
    gap: var(--spacing-xs);
    z-index: 10;
    animation: fadeInOut 2s ease-in-out;
}

@keyframes fadeInOut {
    0%, 100% { opacity: 0; }
    20%, 80% { opacity: 1; }
}

.rating-wrapper {
        transition: all 0.3s ease;
    }

    .rating-options {
        transition: all 0.3s ease;
    }

    .current-rating {
        animation: fadeIn 0.5s ease;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .rating-step {
    display: none;
    animation: fadeIn 0.3s ease;
}

.rating-step.active {
    display: block;
}

.thank-you-message {
    display: none;
    text-align: center;
    padding: var(--spacing-sm);
    color: var(--success-600);
    font-size: 0.9rem;
    gap: var(--spacing-xs);
    align-items: center;
    justify-content: center;
}

.thank-you-message.show {
    display: flex;
    animation: fadeIn 0.5s ease;
}


.glightbox-container .gslide-image img {
    max-height: 80vh;
    max-width: 80vw;
}

.glightbox-clean .gclose, 
.glightbox-clean .gnext, 
.glightbox-clean .gprev {
    background-color: rgba(0,0,0,0.5);
    color: white;
    border-radius: 50%;
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.glightbox-clean .gslide-description {
    background: rgba(0,0,0,0.7);
    color: white;
    padding: 1rem;
    border-radius: 0.5rem;
    margin: 1rem auto;
    max-width: 80%;
}

.glightbox-clean .gclose {
    top: 20px;
    right: 20px;
}

.glightbox-clean .gnext, 
.glightbox-clean .gprev {
    top: 50%;
    transform: translateY(-50%);
}

.glightbox-clean .gprev {
    left: 20px;
}

.glightbox-clean .gnext {
    right: 20px;
}
    </style>
</head>
<body>
    <div class="modern-container">
        
        <div class="hero-section">
            <div class="hero-content">
                <div class="hero-text">
                    <div class="hero-badge">
                        <i class="fas fa-building"></i>
                        <span>BRMP-Unggas dan Aneka Ternak</span>
                    </div>
                    <h1 class="hero-title">Sistem Manajemen Tamu</h1>
                    <p class="hero-subtitle">Kelola data kunjungan dengan mudah dan efisien melalui sistem digital yang terintegrasi</p>
                    <div class="hero-stats">
                      
                        <div class="stat-card">
                            <div class="stat-number">{{ isset($data) ? $data->count() : 0 }}</div>
                            <div class="stat-label">Hari Ini</div>
                        </div>
                    </div>
                </div>
                <div class="hero-visual">
                    <div class="floating-elements">
                        <div class="float-element float-1">
                            <img src="/image/bl.png" alt="">
                        </div>
                        <div class="float-element float-2">
                            <img src="/image/ag.png" alt="">
                        </div>
                        <div class="float-element float-3">
                            <i class="fas fa-clipboard-list"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

      
        <div class="action-bar">
            <div class="action-content">
                <div class="action-left">
                    <h2 class="section-title">Daftar Tamu</h2>
                    <p class="section-subtitle">Semua data tamu yang terdaftar dalam sistem</p>
                </div>
                <div class="action-right">
                    <a href="{{ route('tamu.create') }}" class="btn-primary">
                        <i class="fas fa-plus"></i>
                        <span>Daftar Tamu Baru</span>
                    </a>
                    {{-- <a href="{{ route('tamu.history') }}" class="btn-primary">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                        <span>History</span>
                    </a> --}}
                </div>
            </div>
        </div>

     
        @if(session('success'))
        <div class="alert-success">
            <div class="alert-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="alert-content">
                <div class="alert-title">Berhasil!</div>
                <div class="alert-message">{{ session('success') }}</div>
            </div>
            <button class="alert-close" onclick="this.parentElement.remove()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        @endif

        @if(isset($data) && $data->count() > 0)
        <div class="cards-grid">
            @foreach($data as $item)
            <div class="guest-card">
                <div class="card-header">
                   <div class="guest-avatar">
    @if($item->foto)
        @if(strpos($item->foto, 'data:image') === 0)
            <a href="{{ $item->foto }}" class="glightbox">
                <img src="{{ $item->foto }}" alt="Foto {{ $item->nama }}" class="avatar-img">
            </a>
        @else
            @php
                $storagePath = 'storage/' . $item->foto;
                $fullPath = public_path($storagePath);
            @endphp
            @if(file_exists($fullPath))
                <a href="{{ asset($storagePath) }}" class="glightbox">
                    <img src="{{ asset($storagePath) }}" alt="Foto {{ $item->nama }}" class="avatar-img">
                </a>
            @else
                <div class="avatar-placeholder">
                    <i class="fas fa-user"></i>
                </div>
            @endif
        @endif
    @else
        <div class="avatar-placeholder">
            <i class="fas fa-user"></i>
        </div>
    @endif
    <div class="status-dot"></div>
</div>
                    <div class="guest-info">
                        <h3 class="guest-name">{{ $item->nama ?? 'Nama tidak tersedia' }}</h3>
                        <div class="visit-info">
                            <i class="fas fa-calendar-alt"></i>
                            <span>{{ $item->tgl_berkunjung ? date('d M Y', strtotime($item->tgl_berkunjung)) : 'Tanggal tidak tersedia' }}</span>
                        </div>
                    </div>
                </div>
                
                <div class="card-body">
                    <div class="detail-item">
                        <div class="detail-icon">
                            <i class="fas fa-building"></i>
                        </div>
                        <div class="detail-content">
                            <span class="detail-label">Instansi</span>
                            <span class="detail-value">{{ $item->instansi ?? 'Tidak tersedia' }}</span>
                        </div>
                    </div>
                    
                    <div class="detail-item">
                        <div class="detail-icon">
                            <i class="fas fa-bullseye"></i>
                        </div>
                        <div class="detail-content">
                            <span class="detail-label">Tujuan</span>
                            <span class="detail-value">{{ $item->tujuan ?? 'Tidak tersedia' }}</span>
                        </div>
                    </div>
                </div>
                

<div class="card-footer">
    <div class="footer-content">
        <!-- Action Buttons -->
        {{-- <div class="action-group">
            <a href="{{ route('tamu.show', $item->id) }}" class="btn-action btn-view">
                <i class="fas fa-eye"></i>
                <span>Detail</span>
            </a>
        </div> --}}
        
        <!-- Rating Section -->
        <div class="rating-wrapper" data-tamu-id="{{ $item->id }}">
            @if(!$item->rating_text)
                <!-- Rating Pelayanan -->
                <div class="rating-step step-1 active">
                    <small class="rating-label">Bagaimana pelayanan petugas kami?</small>
                    <div class="rating-options">
                        <button type="button" class="rating-btn" data-rating="1">
                            <i class="far fa-frown"></i>
                            <span>Tidak Puas</span>
                        </button>
                        <button type="button" class="rating-btn" data-rating="2">
                            <i class="far fa-meh"></i>
                            <span>Cukup Puas</span>
                        </button>
                        <button type="button" class="rating-btn" data-rating="3">
                            <i class="far fa-smile"></i>
                            <span>Puas</span>
                        </button>
                        <button type="button" class="rating-btn" data-rating="4">
                            <i class="far fa-grin-stars"></i>
                            <span>Sangat Puas</span>
                        </button>
                    </div>
                </div>
                
                <!-- Rating Fasilitas -->
                <div class="rating-step step-2">
                    <small class="rating-label">Bagaimana fasilitas di kantor kami?</small>
                    <div class="rating-options">
                        <button type="button" class="rating-btn" data-rating="1">
                            <i class="far fa-frown"></i>
                            <span>Tidak Puas</span>
                        </button>
                        <button type="button" class="rating-btn" data-rating="2">
                            <i class="far fa-meh"></i>
                            <span>Cukup Puas</span>
                        </button>
                        <button type="button" class="rating-btn" data-rating="3">
                            <i class="far fa-smile"></i>
                            <span>Puas</span>
                        </button>
                        <button type="button" class="rating-btn" data-rating="4">
                            <i class="far fa-grin-stars"></i>
                            <span>Sangat Puas</span>
                        </button>
                    </div>
                </div>
                
                <!-- Rating Kebersihan -->
                <div class="rating-step step-3">
                    <small class="rating-label">Bagaimana kebersihan lingkungan kami?</small>
                    <div class="rating-options">
                        <button type="button" class="rating-btn" data-rating="1">
                            <i class="far fa-frown"></i>
                            <span>Tidak Puas</span>
                        </button>
                        <button type="button" class="rating-btn" data-rating="2">
                            <i class="far fa-meh"></i>
                            <span>Cukup Puas</span>
                        </button>
                        <button type="button" class="rating-btn" data-rating="3">
                            <i class="far fa-smile"></i>
                            <span>Puas</span>
                        </button>
                        <button type="button" class="rating-btn" data-rating="4">
                            <i class="far fa-grin-stars"></i>
                            <span>Sangat Puas</span>
                        </button>
                    </div>
                </div>
                
                <!-- Thank You Message -->
                <div class="thank-you-message">
                    <i class="fas fa-check-circle text-success"></i>
                    <span>Terima kasih telah memberikan penilaian!</span>
                </div>
            @else
                
                <div class="current-rating">
                    <small>
                        <span>Penilaian: </span>
                        @if($item->rating_text == 'Tidak Puas')
                            <i class="fas fa-frown text-danger"></i> {{ $item->rating_text }}
                        @elseif($item->rating_text == 'Cukup Puas')
                            <i class="fas fa-meh text-warning"></i> {{ $item->rating_text }}
                        @elseif($item->rating_text == 'Puas')
                            <i class="fas fa-smile text-primary"></i> {{ $item->rating_text }}
                        @elseif($item->rating_text == 'Sangat Puas')
                            <i class="fas fa-grin-stars text-success"></i> {{ $item->rating_text }}
                        @endif
                    </small>
                </div>
            @endif
        </div>
    </div>
</div>
    


                <!-- Photo Modal -->
                <div class="modal fade" id="photoModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">{{ $item->nama }}</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                @if($item->foto)
                                    @if(strpos($item->foto, 'data:image') === 0)
                                        <img src="{{ $item->foto }}" class="modal-image" alt="Foto {{ $item->nama }}">
                                    @else
                                        @php
                                            $storagePath = 'storage/' . $item->foto;
                                            $fullPath = public_path($storagePath);
                                        @endphp
                                        @if(file_exists($fullPath))
                                            <img src="{{ asset($storagePath) }}" class="modal-image" alt="Foto {{ $item->nama }}">
                                        @else
                                            <div class="modal-placeholder">
                                                <i class="fas fa-exclamation-triangle"></i>
                                                <p>Foto tidak dapat ditemukan</p>
                                            </div>
                                        @endif
                                    @endif
                                @else
                                    <div class="modal-placeholder">
                                        <i class="fas fa-user"></i>
                                        <p>Foto tidak tersedia</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="pagination-container">
            {{ $data->links() }}
        </div>
        @else
        <!-- Empty State -->
        <div class="empty-state">
            <div class="empty-icon">
                <i class="fas fa-users"></i>
            </div>
            <h3 class="empty-title">Belum ada data tamu</h3>
            <p class="empty-subtitle">Mulai tambahkan data tamu pertama untuk mengelola kunjungan dengan lebih efisien</p>
            <a href="{{ route('tamu.create') }}" class="btn-primary">
                <i class="fas fa-plus"></i>
                <span>Tambah Tamu Pertama</span>
            </a>
        </div>
        @endif

        <!-- Location Section -->
        <div class="location-section">
            <div class="location-header">
                <div class="location-info">
                    <h2 class="location-title">Lokasi BRMP-Unggas dan Aneka Ternak</h2>
                    <p class="location-subtitle">Temukan lokasi kami untuk kunjungan yang lebih mudah</p>
                </div>
                <div class="location-meta">
                    <div class="meta-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>Bogor, Jawa Barat</span>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-clock"></i>
                        <span>Buka 08.00 - 16.00 </span>
                    </div>
                </div>
            </div>
            
            <div class="map-wrapper">
                <div class="map-container">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3962.8195489771592!2d106.8556362745373!3d-6.669269665198333!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69c900000bb5cf%3A0x9019c05f7af75523!2sBalai%20Perakitan%20Dan%20Pengujian%20Unggas%20Dan%20Aneka%20Ternak!5e0!3m2!1sid!2sid!4v1751610962481!5m2!1sid!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                        width="100%" 
                        height="100%" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
                
            </div>
        </div>

        <!-- Clock Widget -->
        <div class="clock-widget">
            <div class="clock-time" id="current-time"></div>
            <div class="clock-date" id="current-date"></div>
        </div>
    </div>

    <!-- JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
    document.addEventListener('DOMContentLoaded', function() {
    // Fungsi clock 
    function updateClock() {
        const now = new Date();
        
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        const seconds = String(now.getSeconds()).padStart(2, '0');
        const timeString = `${hours}:${minutes}:${seconds}`;
        
        const options = { 
            weekday: 'long', 
            year: 'numeric', 
            month: 'long', 
            day: 'numeric' 
        };
        const dateString = now.toLocaleDateString('id-ID', options);
        
        const timeElement = document.getElementById('current-time');
        const dateElement = document.getElementById('current-date');
        
        if (timeElement) timeElement.textContent = timeString;
        if (dateElement) dateElement.textContent = dateString;
    }
    
    updateClock();
    setInterval(updateClock, 1000);

    // Fungsi zoom gambar 
    document.querySelectorAll('.modal-image').forEach(img => {
        img.addEventListener('click', function(e) {
            e.stopPropagation();
            this.classList.toggle('zoomed');
        });
    });

    // Auto-hide alerts 
    document.querySelectorAll('.alert-success').forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.5s ease';
            alert.style.opacity = '0';
            setTimeout(() => {
                alert.remove();
            }, 500);
        }, 5000);
    });

    // Rating System - Improved Version
    document.querySelectorAll('.rating-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const ratingWrapper = this.closest('.rating-wrapper');
            const currentStep = ratingWrapper.querySelector('.rating-step.active');
            const nextStep = currentStep.nextElementSibling;
            
            // Validasi rating terpilih
            const ratingValue = this.getAttribute('data-rating');
            if (!ratingValue) {
                console.error('Rating value not found');
                return;
            }
            
            // Simpan rating sementara dengan key yang lebih spesifik
            const stepName = currentStep.classList.contains('step-1') ? 'pelayanan' : 
                           currentStep.classList.contains('step-2') ? 'fasilitas' : 
                           currentStep.classList.contains('step-3') ? 'kebersihan' : '';
                           
            ratingWrapper.dataset[stepName] = ratingValue;
            
            // Animasi transisi step
            currentStep.style.opacity = '0';
            currentStep.style.transition = 'opacity 0.3s ease';
            
            setTimeout(() => {
                currentStep.classList.remove('active');
                
                if (nextStep && nextStep.classList.contains('rating-step')) {
                    nextStep.classList.add('active');
                    nextStep.style.opacity = '1';
                } else {
                    // Jika sudah step terakhir, kirim semua rating ke server
                    sendAllRatings(ratingWrapper);
                }
            }, 300);
        });
    });

    function convertRatingToText(ratingValue) {
    const ratings = {
        1: 'Tidak Puas',
        2: 'Cukup Puas',
        3: 'Puas',
        4: 'Sangat Puas'
    };
    return ratings[ratingValue] || 'Cukup Puas';
}

   async function sendAllRatings(ratingWrapper) {
    const tamuId = ratingWrapper.dataset.tamuId;
    const pelayanan = ratingWrapper.dataset.pelayanan; 
    const fasilitas = ratingWrapper.dataset.fasilitas; 
    const kebersihan = ratingWrapper.dataset.kebersihan; 
        
        // Validasi client-side
        if (!tamuId || !pelayanan || !fasilitas || !kebersihan) {
            showRatingError(ratingWrapper, 'Harap lengkapi semua penilaian');
            return;
        }

        // Get CSRF token
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
        if (!csrfToken) {
            showRatingError(ratingWrapper, 'Token keamanan tidak ditemukan');
            return;
        }

        // Tampilkan loading state
        ratingWrapper.querySelectorAll('.rating-btn').forEach(btn => {
            btn.disabled = true;
        });
        
        const loadingElement = document.createElement('div');
        loadingElement.className = 'rating-loading';
        loadingElement.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mengirim penilaian...';
        ratingWrapper.appendChild(loadingElement);

        try {
                const response = await fetch('/tamu/rate', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrfToken
        },
        body: JSON.stringify({
            tamu_id: tamuId,
            ratings: {
                pelayanan: parseInt(pelayanan),
                fasilitas: parseInt(fasilitas),
                kebersihan: parseInt(kebersihan)
            }
                })
            });

            // Handle response
            if (!response.ok) {
                const error = await response.json().catch(() => null);
                throw new Error(error?.message || 'Terjadi kesalahan pada server');
            }

            const data = await response.json();
            
            if (!data.success) {
                throw new Error(data.message || 'Gagal menyimpan rating');
            }

            // Tampilkan feedback sukses
            showRatingSuccess(ratingWrapper);
            
            // Setelah 3 detik, reload halaman
            setTimeout(() => {
                location.reload();
            }, 3000);

        } catch (error) {
            console.error('Rating submission error:', error);
            showRatingError(ratingWrapper, error.message);
        } finally {
            
            const loadingEl = ratingWrapper.querySelector('.rating-loading');
            if (loadingEl) loadingEl.remove();
        }
    }

    function showRatingSuccess(ratingWrapper) {
        // Sembunyikan semua step
        ratingWrapper.querySelectorAll('.rating-step').forEach(step => {
            step.style.display = 'none';
        });
        
        // Tampilkan pesan sukses
        const thankYou = ratingWrapper.querySelector('.thank-you-message');
        if (thankYou) {
            thankYou.style.display = 'flex';
            thankYou.style.opacity = '0';
            thankYou.style.animation = 'fadeIn 0.5s forwards';
        }
    }

    function showRatingError(ratingWrapper, message) {
        // Tampilkan pesan error
        const errorElement = document.createElement('div');
        errorElement.className = 'rating-error';
        errorElement.innerHTML = `<i class="fas fa-exclamation-circle"></i> ${message}`;
        
        // Hapus error sebelumnya jika ada
        const existingError = ratingWrapper.querySelector('.rating-error');
        if (existingError) existingError.remove();
        
        ratingWrapper.appendChild(errorElement);
        
        // Aktifkan kembali tombol rating
        ratingWrapper.querySelectorAll('.rating-btn').forEach(btn => {
            btn.disabled = false;
        });
        
        // Hilangkan pesan error setelah 5 detik
        setTimeout(() => {
            errorElement.remove();
        }, 5000);
    }
});

// Style tambahan untuk rating system
const style = document.createElement('style');
style.textContent = `
    .rating-loading {
        text-align: center;
        padding: 10px;
        color: var(--primary-500);
        font-size: 0.9rem;
    }
    
    .rating-error {
        color: var(--error-500);
        background: var(--error-50);
        padding: 8px 12px;
        border-radius: var(--border-radius-sm);
        margin-top: 10px;
        font-size: 0.85rem;
        display: flex;
        align-items: center;
        gap: 8px;
        animation: fadeIn 0.3s ease;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
`;
document.head.appendChild(style);
    
    </script>

    <script>
    // Inisialisasi GLightbox
    const lightbox = GLightbox({
        selector: '.glightbox',
        touchNavigation: true,
        loop: true,
        zoomable: true,
        openEffect: 'zoom',
        closeEffect: 'fade',
        slideEffect: 'slide',
        moreText: 'Lihat lebih detail',
        moreLength: 60,
        closeButton: true
    });
</script>
</body>
</html>