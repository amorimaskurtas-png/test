<!DOCTYPE html>
<html lang="uz" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'MedExam AI') - Tibbiyot Imtihon Baholash Tizimi</title>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --primary-light: #3b82f6;
            --secondary: #64748b;
            --success: #10b981;
            --danger: #ef4444;
            --warning: #f59e0b;
            --info: #06b6d4;
            --dark: #1e293b;
            --light: #f8fafc;
            --white: #ffffff;
            --border: #e2e8f0;
            --shadow: 0 1px 3px rgba(0,0,0,0.1);
            --shadow-lg: 0 10px 40px rgba(0,0,0,0.1);
            --radius: 12px;
            --radius-sm: 8px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
            min-height: 100vh;
            color: var(--dark);
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 280px;
            height: 100vh;
            background: linear-gradient(180deg, var(--dark) 0%, #0f172a 100%);
            padding: 24px;
            z-index: 1000;
            overflow-y: auto;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding-bottom: 24px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            margin-bottom: 24px;
        }

        .sidebar-brand-icon {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--info) 100%);
            border-radius: var(--radius);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: white;
        }

        .sidebar-brand-text {
            color: white;
        }

        .sidebar-brand-text h1 {
            font-size: 20px;
            font-weight: 700;
        }

        .sidebar-brand-text span {
            font-size: 12px;
            color: rgba(255,255,255,0.6);
        }

        .sidebar-nav {
            list-style: none;
        }

        .sidebar-nav-item {
            margin-bottom: 4px;
        }

        .sidebar-nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            border-radius: var(--radius-sm);
            transition: all 0.2s ease;
        }

        .sidebar-nav-link:hover {
            background: rgba(255,255,255,0.1);
            color: white;
        }

        .sidebar-nav-link.active {
            background: var(--primary);
            color: white;
        }

        .sidebar-nav-link i {
            width: 20px;
            text-align: center;
        }

        .sidebar-section {
            margin-top: 24px;
            padding-top: 24px;
            border-top: 1px solid rgba(255,255,255,0.1);
        }

        .sidebar-section-title {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: rgba(255,255,255,0.4);
            margin-bottom: 12px;
            padding: 0 16px;
        }

        /* Main Content */
        .main-content {
            margin-left: 280px;
            min-height: 100vh;
        }

        /* Student layout (no sidebar) */
        .main-content.no-sidebar {
            margin-left: 0;
        }

        /* Header */
        .header {
            background: var(--white);
            padding: 16px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: var(--shadow);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-title {
            font-size: 24px;
            font-weight: 600;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        /* Content */
        .content {
            padding: 32px;
        }

        /* Cards */
        .card {
            background: var(--white);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        .card-header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .card-title {
            font-size: 18px;
            font-weight: 600;
        }

        .card-body {
            padding: 24px;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 24px;
            margin-bottom: 32px;
        }

        .stat-card {
            background: var(--white);
            border-radius: var(--radius);
            padding: 24px;
            display: flex;
            align-items: flex-start;
            gap: 16px;
            box-shadow: var(--shadow);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-lg);
        }

        .stat-icon {
            width: 56px;
            height: 56px;
            border-radius: var(--radius);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .stat-icon.primary { background: rgba(37, 99, 235, 0.1); color: var(--primary); }
        .stat-icon.success { background: rgba(16, 185, 129, 0.1); color: var(--success); }
        .stat-icon.warning { background: rgba(245, 158, 11, 0.1); color: var(--warning); }
        .stat-icon.info { background: rgba(6, 182, 212, 0.1); color: var(--info); }
        .stat-icon.danger { background: rgba(239, 68, 68, 0.1); color: var(--danger); }

        .stat-content h3 {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .stat-content p {
            color: var(--secondary);
            font-size: 14px;
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            font-size: 14px;
            font-weight: 500;
            border-radius: var(--radius-sm);
            border: none;
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background: var(--primary-dark);
        }

        .btn-success {
            background: var(--success);
            color: white;
        }

        .btn-danger {
            background: var(--danger);
            color: white;
        }

        .btn-secondary {
            background: var(--secondary);
            color: white;
        }

        .btn-outline {
            background: transparent;
            border: 2px solid var(--border);
            color: var(--dark);
        }

        .btn-outline:hover {
            border-color: var(--primary);
            color: var(--primary);
        }

        .btn-sm {
            padding: 6px 12px;
            font-size: 13px;
        }

        .btn-lg {
            padding: 14px 28px;
            font-size: 16px;
        }

        /* Tables */
        .table-container {
            overflow-x: auto;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .table th,
        .table td {
            padding: 14px 16px;
            text-align: left;
            border-bottom: 1px solid var(--border);
        }

        .table th {
            font-weight: 600;
            color: var(--secondary);
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            background: var(--light);
        }

        .table tr:hover {
            background: var(--light);
        }

        /* Badges */
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 4px 12px;
            font-size: 12px;
            font-weight: 500;
            border-radius: 100px;
        }

        .badge-success { background: rgba(16, 185, 129, 0.1); color: var(--success); }
        .badge-danger { background: rgba(239, 68, 68, 0.1); color: var(--danger); }
        .badge-warning { background: rgba(245, 158, 11, 0.1); color: var(--warning); }
        .badge-info { background: rgba(6, 182, 212, 0.1); color: var(--info); }
        .badge-primary { background: rgba(37, 99, 235, 0.1); color: var(--primary); }
        .badge-secondary { background: rgba(100, 116, 139, 0.1); color: var(--secondary); }

        /* Grade badges */
        .grade-badge {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 16px;
        }

        .grade-A { background: var(--success); color: white; }
        .grade-B { background: var(--info); color: white; }
        .grade-C { background: var(--warning); color: white; }
        .grade-D { background: var(--secondary); color: white; }
        .grade-F { background: var(--danger); color: white; }

        /* Forms */
        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            font-weight: 500;
            margin-bottom: 8px;
            color: var(--dark);
        }

        .form-control {
            width: 100%;
            padding: 12px 16px;
            font-size: 14px;
            border: 2px solid var(--border);
            border-radius: var(--radius-sm);
            transition: border-color 0.2s ease;
            font-family: inherit;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
        }

        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }

        /* File Upload */
        .file-upload {
            border: 2px dashed var(--border);
            border-radius: var(--radius);
            padding: 48px;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .file-upload:hover {
            border-color: var(--primary);
            background: rgba(37, 99, 235, 0.02);
        }

        .file-upload.dragover {
            border-color: var(--primary);
            background: rgba(37, 99, 235, 0.05);
        }

        .file-upload-icon {
            font-size: 48px;
            color: var(--secondary);
            margin-bottom: 16px;
        }

        .file-upload h4 {
            margin-bottom: 8px;
        }

        .file-upload p {
            color: var(--secondary);
            font-size: 14px;
        }

        /* Progress Bar */
        .progress {
            height: 8px;
            background: var(--border);
            border-radius: 100px;
            overflow: hidden;
        }

        .progress-bar {
            height: 100%;
            background: var(--primary);
            border-radius: 100px;
            transition: width 0.3s ease;
        }

        .progress-bar.success { background: var(--success); }
        .progress-bar.danger { background: var(--danger); }

        /* Alerts */
        .alert {
            padding: 16px 20px;
            border-radius: var(--radius-sm);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .alert-success {
            background: rgba(16, 185, 129, 0.1);
            color: var(--success);
            border-left: 4px solid var(--success);
        }

        .alert-danger {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger);
            border-left: 4px solid var(--danger);
        }

        .alert-warning {
            background: rgba(245, 158, 11, 0.1);
            color: var(--warning);
            border-left: 4px solid var(--warning);
        }

        .alert-info {
            background: rgba(6, 182, 212, 0.1);
            color: var(--info);
            border-left: 4px solid var(--info);
        }

        /* Modal */
        .modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 2000;
        }

        .modal-backdrop.show {
            display: flex;
        }

        .modal {
            background: var(--white);
            border-radius: var(--radius);
            width: 100%;
            max-width: 600px;
            max-height: 90vh;
            overflow-y: auto;
            animation: modalSlide 0.3s ease;
        }

        @keyframes modalSlide {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .modal-header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .modal-title {
            font-size: 18px;
            font-weight: 600;
        }

        .modal-close {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            border: none;
            background: var(--light);
            cursor: pointer;
            font-size: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .modal-body {
            padding: 24px;
        }

        .modal-footer {
            padding: 16px 24px;
            border-top: 1px solid var(--border);
            display: flex;
            justify-content: flex-end;
            gap: 12px;
        }

        /* Grid */
        .grid {
            display: grid;
            gap: 24px;
        }

        .grid-2 { grid-template-columns: repeat(2, 1fr); }
        .grid-3 { grid-template-columns: repeat(3, 1fr); }
        .grid-4 { grid-template-columns: repeat(4, 1fr); }

        /* Pagination */
        .pagination {
            display: flex;
            gap: 8px;
            justify-content: center;
            margin-top: 24px;
        }

        .pagination a,
        .pagination span {
            padding: 8px 14px;
            border-radius: var(--radius-sm);
            text-decoration: none;
            color: var(--dark);
            border: 1px solid var(--border);
        }

        .pagination a:hover {
            background: var(--light);
        }

        .pagination .active {
            background: var(--primary);
            color: white;
            border-color: var(--primary);
        }

        /* Loading Spinner */
        .spinner {
            width: 40px;
            height: 40px;
            border: 3px solid var(--border);
            border-top-color: var(--primary);
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
        }

        .empty-state-icon {
            font-size: 64px;
            color: var(--border);
            margin-bottom: 20px;
        }

        .empty-state h3 {
            font-size: 20px;
            margin-bottom: 8px;
        }

        .empty-state p {
            color: var(--secondary);
            margin-bottom: 24px;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .sidebar {
                transform: translateX(-100%);
            }
            
            .main-content {
                margin-left: 0;
            }

            .grid-2,
            .grid-3,
            .grid-4 {
                grid-template-columns: 1fr;
            }
        }

        /* Utils */
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .mb-0 { margin-bottom: 0; }
        .mb-2 { margin-bottom: 8px; }
        .mb-4 { margin-bottom: 16px; }
        .mt-4 { margin-top: 16px; }
        .flex { display: flex; }
        .items-center { align-items: center; }
        .justify-between { justify-content: space-between; }
        .gap-2 { gap: 8px; }
        .gap-4 { gap: 16px; }
    </style>
    
    @stack('styles')
</head>
<body>
    <!-- Sidebar (faqat teacher uchun) -->
    @auth
        @if(auth()->user()->isTeacher())
    <aside class="sidebar">
        <div class="sidebar-brand">
            <div class="sidebar-brand-icon">
                <i class="fas fa-stethoscope"></i>
            </div>
            <div class="sidebar-brand-text">
                <h1>ZokirMed AI</h1>
                <span>Baholash Tizimi</span>
            </div>
        </div>

        <ul class="sidebar-nav">
            <li class="sidebar-nav-item">
                <a href="{{ route('dashboard') }}" class="sidebar-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="fas fa-home"></i>
                    <span>Bosh sahifa</span>
                </a>
            </li>
            <li class="sidebar-nav-item">
                <a href="{{ route('teacher.exams.index') }}" class="sidebar-nav-link {{ request()->routeIs('teacher.exams.*') ? 'active' : '' }}">
                    <i class="fas fa-file-alt"></i>
                    <span>Imtihonlar</span>
                </a>
            </li>
            <li class="sidebar-nav-item">
                <a href="{{ route('teacher.students.index') }}" class="sidebar-nav-link {{ request()->routeIs('teacher.students.*') ? 'active' : '' }}">
                    <i class="fas fa-user-graduate"></i>
                    <span>Talabalar</span>
                </a>
            </li>
            <li class="sidebar-nav-item">
                <a href="{{ route('teacher.grades.index') }}" class="sidebar-nav-link {{ request()->routeIs('teacher.grades.*') ? 'active' : '' }}">
                    <i class="fas fa-chart-bar"></i>
                    <span>Baholar</span>
                </a>
            </li>
        </ul>

        <div class="sidebar-section">
            <div class="sidebar-section-title">Tezkor havolalar</div>
            <ul class="sidebar-nav">
                <li class="sidebar-nav-item">
                    <a href="{{ route('teacher.exams.create') }}" class="sidebar-nav-link">
                        <i class="fas fa-plus"></i>
                        <span>Yangi imtihon</span>
                    </a>
                </li>
                <li class="sidebar-nav-item">
                    <a href="{{ route('teacher.students.create') }}" class="sidebar-nav-link">
                        <i class="fas fa-user-plus"></i>
                        <span>Talaba qo'shish</span>
                    </a>
                </li>
                <li class="sidebar-nav-item">
                    <a href="{{ route('teacher.grades.statistics') }}" class="sidebar-nav-link">
                        <i class="fas fa-chart-pie"></i>
                        <span>Statistika</span>
                    </a>
                </li>
            </ul>
        </div>
        @endif
    @endauth
    </aside>

    <!-- Main Content -->
    <main class="main-content @auth @if(auth()->user()->isStudent()) no-sidebar @endif @endauth">
        <!-- Header -->
        <header class="header">
            @auth
                @if(auth()->user()->isTeacher())
                    <a href="{{ route('dashboard') }}" style="text-decoration: none; display: flex; align-items: center; gap: 12px;">
                        <div style="width: 48px; height: 48px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);">
                            <i class="fas fa-stethoscope" style="color: white; font-size: 20px;"></i>
                        </div>
                        <div>
                            <h2 style="margin: 0; font-size: 24px; font-weight: 700; color: var(--dark); letter-spacing: -0.5px;">@yield('header', 'Dashboard')</h2>
                            <p style="margin: 0; font-size: 12px; color: var(--secondary); font-weight: 500;">O'qituvchi Paneli</p>
                        </div>
                    </a>
                @else
                    <a href="{{ route('student.dashboard') }}" style="text-decoration: none; display: flex; align-items: center; gap: 12px;">
                        <div style="width: 48px; height: 48px; background: linear-gradient(135deg, #10b981 0%, #059669 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 12px rgba(16, 185, 129, 0.4);">
                            <i class="fas fa-user-graduate" style="color: white; font-size: 20px;"></i>
                        </div>
                        <div>
                            <h2 style="margin: 0; font-size: 24px; font-weight: 700; color: var(--dark); letter-spacing: -0.5px;">@yield('header', 'Dashboard')</h2>
                            <p style="margin: 0; font-size: 12px; color: var(--secondary); font-weight: 500;">Talaba Paneli</p>
                        </div>
                    </a>
                @endif
            @else
                <div style="display: flex; align-items: center; gap: 12px;">
                    <div style="width: 48px; height: 48px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);">
                        <i class="fas fa-stethoscope" style="color: white; font-size: 20px;"></i>
                    </div>
                    <div>
                        <h2 style="margin: 0; font-size: 24px; font-weight: 700; color: var(--dark); letter-spacing: -0.5px;">@yield('header', 'Dashboard')</h2>
                        <p style="margin: 0; font-size: 12px; color: var(--secondary); font-weight: 500;">Baholash Tizimi</p>
                    </div>
                </div>
            @endauth
            <div class="header-actions">
                @yield('header-actions')

                @auth
                <div style="display: flex; align-items: center; gap: 16px; margin-left: 20px; padding-left: 20px; border-left: 2px solid var(--border);">
                    <!-- Language Switcher -->
                    <div class="language-switcher" style="position: relative;">
                        <button onclick="toggleLanguageDropdown()" style="background: white; border: 2px solid #e2e8f0; padding: 8px 14px; border-radius: 8px; display: flex; align-items: center; gap: 6px; cursor: pointer; transition: all 0.2s;">
                            <svg style="width: 18px; height: 18px; color: #667eea;" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M7 2a1 1 0 011 1v1h3a1 1 0 110 2H9.578a18.87 18.87 0 01-1.724 4.78c.29.354.596.696.914 1.026a1 1 0 11-1.44 1.389c-.188-.196-.373-.396-.554-.6a19.098 19.098 0 01-3.107 3.567 1 1 0 01-1.334-1.49 17.087 17.087 0 003.13-3.733 18.992 18.992 0 01-1.487-2.494 1 1 0 111.79-.89c.234.47.489.928.764 1.372.417-.934.752-1.913.997-2.927H3a1 1 0 110-2h3V3a1 1 0 011-1zm6 6a1 1 0 01.894.553l2.991 5.982a.869.869 0 01.02.037l.99 1.98a1 1 0 11-1.79.895L15.383 16h-4.764l-.724 1.447a1 1 0 11-1.788-.894l.99-1.98.019-.038 2.99-5.982A1 1 0 0113 8zm-1.382 6h2.764L13 11.236 11.618 14z" clip-rule="evenodd"/>
                            </svg>
                            <span style="font-weight: 600; color: #1e293b; font-size: 13px; text-transform: uppercase;">
                                {{ session('locale', 'uz') }}
                            </span>
                            <svg style="width: 14px; height: 14px; color: #64748b;" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                            </svg>
                        </button>

                        <div id="languageDropdown" style="display: none; position: absolute; top: calc(100% + 8px); right: 0; background: white; border-radius: 12px; box-shadow: 0 10px 40px rgba(0,0,0,0.15); min-width: 180px; z-index: 1000; overflow: hidden;">
                            <a href="{{ route('language.switch', 'uz') }}" style="display: flex; align-items: center; gap: 10px; padding: 12px 16px; text-decoration: none; color: #1e293b; transition: background 0.2s; {{ session('locale', 'uz') === 'uz' ? 'background: #f8fafc;' : '' }}">
                                <span style="font-size: 20px;">🇺🇿</span>
                                <span style="font-weight: 600;">O'zbekcha</span>
                                @if(session('locale', 'uz') === 'uz')
                                    <svg style="width: 16px; height: 16px; color: #10b981; margin-left: auto;" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                @endif
                            </a>
                            <a href="{{ route('language.switch', 'ru') }}" style="display: flex; align-items: center; gap: 10px; padding: 12px 16px; text-decoration: none; color: #1e293b; transition: background 0.2s; {{ session('locale', 'uz') === 'ru' ? 'background: #f8fafc;' : '' }}">
                                <span style="font-size: 20px;">🇷🇺</span>
                                <span style="font-weight: 600;">Русский</span>
                                @if(session('locale', 'uz') === 'ru')
                                    <svg style="width: 16px; height: 16px; color: #10b981; margin-left: auto;" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                @endif
                            </a>
                            <a href="{{ route('language.switch', 'en') }}" style="display: flex; align-items: center; gap: 10px; padding: 12px 16px; text-decoration: none; color: #1e293b; transition: background 0.2s; {{ session('locale', 'uz') === 'en' ? 'background: #f8fafc;' : '' }}">
                                <span style="font-size: 20px;">🇬🇧</span>
                                <span style="font-weight: 600;">English</span>
                                @if(session('locale', 'uz') === 'en')
                                    <svg style="width: 16px; height: 16px; color: #10b981; margin-left: auto;" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                @endif
                            </a>
                        </div>
                    </div>

                    <div style="display: flex; align-items: center; gap: 10px;">
                        <div style="width: 40px; height: 40px; border-radius: 50%; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 16px;">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <div>
                            <div style="font-weight: 600; font-size: 14px; color: var(--dark);">
                                {{ auth()->user()->name }}
                            </div>
                            <div style="font-size: 12px; color: var(--secondary);">
                                @if(auth()->user()->isTeacher())
                                    <i class="fas fa-chalkboard-teacher" style="margin-right: 4px;"></i> O'qituvchi
                                @else
                                    <i class="fas fa-user-graduate" style="margin-right: 4px;"></i> Talaba
                                @endif
                            </div>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                        @csrf
                        <button type="submit" class="btn btn-outline btn-sm" style="display: flex; align-items: center; gap: 6px;">
                            <i class="fas fa-sign-out-alt"></i>
                            Chiqish
                        </button>
                    </form>
                </div>
                @endauth
            </div>
        </header>

        <!-- Content -->
        <div class="content">
            @if(session('success'))
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i>
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle"></i>
                    <ul class="mb-0" style="list-style: none;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <script>
        // CSRF token for AJAX requests
        window.csrfToken = '{{ csrf_token() }}';

        // Global AJAX setup
        function fetchApi(url, options = {}) {
            return fetch(url, {
                ...options,
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': window.csrfToken,
                    'Accept': 'application/json',
                    ...options.headers
                }
            }).then(res => res.json());
        }

        // Confirm dialog
        function confirmAction(message, callback) {
            if (confirm(message)) {
                callback();
            }
        }

        // Format number
        function formatNumber(num) {
            return new Intl.NumberFormat('uz-UZ').format(num);
        }

        // Toggle language dropdown
        function toggleLanguageDropdown() {
            const dropdown = document.getElementById('languageDropdown');
            dropdown.style.display = dropdown.style.display === 'none' ? 'block' : 'none';
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const languageSwitcher = document.querySelector('.language-switcher');
            const dropdown = document.getElementById('languageDropdown');

            if (languageSwitcher && !languageSwitcher.contains(event.target)) {
                dropdown.style.display = 'none';
            }
        });

        // Hover effect for language dropdown links
        document.querySelectorAll('#languageDropdown a').forEach(link => {
            link.addEventListener('mouseenter', function() {
                if (!this.style.background) {
                    this.style.background = '#f8fafc';
                }
            });
            link.addEventListener('mouseleave', function() {
                if (this.style.background === 'rgb(248, 250, 252)') {
                    const isActive = this.querySelector('svg[style*="margin-left: auto"]');
                    if (!isActive) {
                        this.style.background = '';
                    }
                }
            });
        });
    </script>
    
    @stack('scripts')
</body>
</html>
