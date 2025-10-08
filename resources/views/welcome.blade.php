<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>NCG Express Special Hire </title>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/docx/7.1.2/docx.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.31/jspdf.plugin.autotable.min.js"></script>
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
  <script src="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.js"></script>
  <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCoKTgeqUC261jJYZ169gPSo5-qxvmTOiI&libraries=places" defer></script>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>


  <style>
      :root {
        --primary: #2563eb;
        --primary-dark: #1e40af;
        --secondary: #16a34a;
        --danger: #dc2626;
        --warning: #f59e0b;
        --background: #f8fafc;
        --card-bg: #ffffff;
        --text: #1f2937;
        --text-light: #6b7280;
        --border: #e5e7eb;
        --shadow: 0 4px 6px rgba(0, 0, 0, 0.07);
        --shadow-lg: 0 10px 25px rgba(0, 0, 0, 0.1);
        --gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --border-radius: 12px;
      }

      [data-theme="dark"] {
        --primary: #60a5fa;
        --primary-dark: #3b82f6;
        --background: #0f172a;
        --card-bg: #1e293b;
        --text: #f1f5f9;
        --text-light: #94a3b8;
        --border: #334155;
      }

      * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
      }

      body {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        background: var(--background);
        color: var(--text);
        line-height: 1.6;
        transition: all 0.3s ease;
      }

      header {
        background: var(--gradient);
        color: white;
        padding: 1.5rem 0;
        box-shadow: var(--shadow-lg);
        position: sticky;
        top: 0;
        z-index: 100;
      }

      .container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 2rem;
      }

      .header-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
      }

      .logo {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        font-size: 1.75rem;
        font-weight: 700;
      }

      .nav-buttons {
        display: flex;
        gap: 0.5rem;
        align-items: center;
        flex-wrap: wrap;
      }

      .nav-btn {
        padding: 0.75rem 1.5rem;
        border: none;
        border-radius: var(--border-radius);
        cursor: pointer;
        color: white;
        font-weight: 500;
        transition: all 0.3s ease;
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
      }

      .nav-btn.active {
        background: rgba(255, 255, 255, 0.2);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
      }

      .nav-btn:hover:not(.active) {
        background: rgba(255, 255, 255, 0.15);
        transform: translateY(-1px);
      }

      .theme-toggle {
        background: none;
        border: none;
        cursor: pointer;
        color: white;
        font-size: 1.5rem;
        padding: 0.5rem;
        border-radius: 50%;
        transition: all 0.3s ease;
      }

      .theme-toggle:hover {
        background: rgba(255, 255, 255, 0.1);
        transform: rotate(180deg);
      }

      .main-content {
        padding: 2rem 0;
      }

      .card {
        background: var(--card-bg);
        border-radius: var(--border-radius);
        box-shadow: var(--shadow);
        padding: 2rem;
        margin-bottom: 2rem;
        border: 1px solid var(--border);
        transition: all 0.3s ease;
      }

      .card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-lg);
      }

      .card-header {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 2rem;
        padding-bottom: 1rem;
        border-bottom: 2px solid var(--border);
      }

      .card-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--text);
      }

      .grid {
        display: grid;
        gap: 1.5rem;
      }

      .grid-2 { grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); }
      .grid-3 { grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); }
      .grid-4 { grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); }

      .form-group {
        margin-bottom: 1.5rem;
      }

      .form-label {
        display: block;
        font-size: 0.9rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
        color: var(--text);
      }

      .form-input {
        width: 100%;
        padding: 0.875rem;
        border: 2px solid var(--border);
        border-radius: var(--border-radius);
        font-size: 1rem;
        background: var(--card-bg);
        color: var(--text);
        transition: all 0.3s ease;
      }

      .form-input:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        transform: translateY(-1px);
      }

      .error-message {
        color: var(--danger);
        font-size: 0.8rem;
        margin-top: 0.25rem;
        display: none;
      }

      .error-message.show {
        display: block;
        animation: slideIn 0.3s ease;
      }

      @keyframes slideIn {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
      }

      .btn {
        padding: 0.875rem 1.75rem;
        border: none;
        border-radius: var(--border-radius);
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        color: white;
        font-weight: 600;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        text-decoration: none;
        position: relative;
        overflow: hidden;
      }

      .btn::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
        transition: left 0.5s;
      }

      .btn:hover::before {
        left: 100%;
      }

      .btn:disabled {
        background: #9ca3af;
        cursor: not-allowed;
        transform: none;
      }

      .btn-primary {
        background: var(--primary);
      }

      .btn-primary:hover:not(:disabled) {
        background: var(--primary-dark);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(37, 99, 235, 0.3);
      }

      .btn-secondary {
        background: var(--secondary);
      }

      .btn-secondary:hover:not(:disabled) {
        background: #15803d;
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(22, 163, 74, 0.3);
      }

      .btn-danger {
        background: var(--danger);
      }

      .btn-danger:hover:not(:disabled) {
        background: #b91c1c;
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(220, 38, 38, 0.3);
      }

      .btn-warning {
        background: var(--warning);
      }

      .btn-warning:hover:not(:disabled) {
        background: #d97706;
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(245, 158, 11, 0.3);
      }

      .cost-display {
        background: linear-gradient(135deg, rgba(37, 99, 235, 0.1), rgba(139, 92, 246, 0.1));
        border: 2px solid var(--primary);
        border-radius: var(--border-radius);
        padding: 1.5rem;
        margin: 1.5rem 0;
        position: relative;
        overflow: hidden;
      }

      .cost-display::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: var(--gradient);
      }

      .distance-info {
        background: linear-gradient(135deg, rgba(22, 163, 74, 0.1), rgba(34, 197, 94, 0.1));
        border: 2px solid var(--secondary);
        border-radius: var(--border-radius);
        padding: 1.5rem;
        margin: 1.5rem 0;
      }

      .map-container {
        height: 400px;
        border-radius: var(--border-radius);
        overflow: hidden;
        box-shadow: var(--shadow);
        margin: 1.5rem 0;
        border: 2px solid var(--border);
      }

      .loading {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
      }

      .spinner {
        width: 20px;
        height: 20px;
        border: 2px solid var(--primary);
        border-top: 2px solid transparent;
        border-radius: 50%;
        animation: spin 1s linear infinite;
      }

      @keyframes spin {
        to { transform: rotate(360deg); }
      }

      .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
      }

      .stat-card {
        padding: 1.5rem;
        border-radius: var(--border-radius);
        text-align: center;
        transition: all 0.3s ease;
        cursor: pointer;
        position: relative;
        overflow: hidden;
      }

      .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: var(--gradient);
      }

      .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-lg);
      }

      .stat-card h3 {
        font-size: 0.9rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
        opacity: 0.8;
      }

      .stat-card p {
        font-size: 2rem;
        font-weight: 700;
      }

      .stat-blue { background: rgba(37, 99, 235, 0.1); color: var(--primary); }
      .stat-green { background: rgba(22, 163, 74, 0.1); color: var(--secondary); }
      .stat-yellow { background: rgba(245, 158, 11, 0.1); color: var(--warning); }
      .stat-purple { background: rgba(139, 92, 246, 0.1); color: #8b5cf6; }

      .booking-item {
        border: 2px solid var(--border);
        border-radius: var(--border-radius);
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        transition: all 0.3s ease;
        background: var(--card-bg);
        position: relative;
        overflow: hidden;
      }

      .booking-item::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 4px;
        height: 100%;
        background: var(--gradient);
      }

      .booking-item:hover {
        transform: translateY(-3px);
        box-shadow: var(--shadow-lg);
        border-color: var(--primary);
      }

      .status-badge {
        padding: 0.4rem 0.8rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        text-transform: uppercase;
      }

      .status-pending { background: #fef3c7; color: #92400e; }
      .status-confirmed { background: #d1fae5; color: #065f46; }
      .status-cancelled { background: #fee2e2; color: #991b1b; }
      .status-completed { background: #dbeafe; color: #1e40af; }
      .status-in-progress { background: #e0e7ff; color: #3730a3; }

      .hidden { display: none !important; }

      .progress-bar {
        background: var(--border);
        border-radius: 10px;
        height: 8px;
        overflow: hidden;
        margin: 1rem 0;
        position: relative;
      }

      .progress-fill {
        background: var(--gradient);
        height: 100%;
        transition: width 0.5s ease;
        position: relative;
        overflow: hidden;
      }

      .progress-fill::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        bottom: 0;
        right: 0;
        background-image: linear-gradient(
          -45deg,
          rgba(255, 255, 255, .2) 25%,
          transparent 25%,
          transparent 50%,
          rgba(255, 255, 255, .2) 50%,
          rgba(255, 255, 255, .2) 75%,
          transparent 75%,
          transparent
        );
        background-size: 50px 50px;
        animation: move 2s linear infinite;
      }

      @keyframes move {
        0% { background-position: 0 0; }
        100% { background-position: 50px 50px; }
      }

      .alert {
        padding: 1rem 1.5rem;
        border-radius: var(--border-radius);
        margin: 1rem 0;
        border-left: 4px solid;
        animation: slideIn 0.3s ease;
      }

      .alert-info {
        background: rgba(59, 130, 246, 0.1);
        border-color: var(--primary);
        color: var(--primary-dark);
      }

      .alert-success {
        background: rgba(34, 197, 94, 0.1);
        border-color: var(--secondary);
        color: #15803d;
      }

      .alert-warning {
        background: rgba(245, 158, 11, 0.1);
        border-color: var(--warning);
        color: #d97706;
      }

      .alert-error {
        background: rgba(239, 68, 68, 0.1);
        border-color: var(--danger);
        color: #b91c1c;
      }

      .floating-action {
        position: fixed;
        bottom: 2rem;
        right: 2rem;
        z-index: 1000;
      }

      .floating-btn {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: var(--gradient);
        border: none;
        color: white;
        cursor: pointer;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
      }

      .floating-btn:hover {
        transform: scale(1.1) rotate(90deg);
        box-shadow: 0 12px 35px rgba(0, 0, 0, 0.2);
      }

      .modal {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 10000;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
      }

      .modal.show {
        opacity: 1;
        visibility: visible;
      }

      .modal-content {
        background: var(--card-bg);
        border-radius: var(--border-radius);
        padding: 2rem;
        max-width: 500px;
        width: 90%;
        max-height: 80vh;
        overflow-y: auto;
        transform: scale(0.8);
        transition: transform 0.3s ease;
      }

      .modal.show .modal-content {
        transform: scale(1);
      }

      .filter-pills {
        display: flex;
        gap: 0.5rem;
        margin-bottom: 1.5rem;
        flex-wrap: wrap;
      }

      .filter-pill {
        padding: 0.5rem 1rem;
        border: 2px solid var(--border);
        border-radius: 25px;
        background: var(--card-bg);
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 0.9rem;
        font-weight: 500;
      }

      .filter-pill:hover {
        border-color: var(--primary);
        background: rgba(37, 99, 235, 0.1);
      }

      .filter-pill.active {
        background: var(--primary);
        color: white;
        border-color: var(--primary);
      }

      table {
        width: 100%;
        border-collapse: collapse;
        background: var(--card-bg);
        border-radius: var(--border-radius);
        overflow: hidden;
        box-shadow: var(--shadow);
      }

      th, td {
        padding: 1rem;
        text-align: left;
        border-bottom: 1px solid var(--border);
      }

      th {
        background: var(--gradient);
        color: white;
        font-weight: 600;
        font-size: 0.9rem;
      }

      tbody tr:hover {
        background: rgba(37, 99, 235, 0.05);
      }

      .chart-container {
        position: relative;
        height: 300px;
        margin: 1.5rem 0;
      }

      .accordion {
        border: 1px solid var(--border);
        border-radius: var(--border-radius);
        overflow: hidden;
        margin: 1rem 0;
      }

      .accordion-header {
        background: var(--card-bg);
        padding: 1rem 1.5rem;
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid var(--border);
        transition: background 0.3s ease;
      }

      .accordion-header:hover {
        background: rgba(37, 99, 235, 0.05);
      }

      .accordion-content {
        padding: 0 1.5rem;
        max-height: 0;
        overflow: hidden;
        transition: all 0.3s ease;
      }

      .accordion-content.open {
        padding: 1.5rem;
        max-height: 1000px;
      }

      .feature-highlight {
        background: linear-gradient(135deg, rgba(99, 102, 241, 0.1), rgba(168, 85, 247, 0.1));
        border: 2px solid rgba(99, 102, 241, 0.2);
        border-radius: var(--border-radius);
        padding: 1.5rem;
        margin: 1rem 0;
        position: relative;
      }

      .route-summary {
        background: linear-gradient(135deg, rgba(99, 102, 241, 0.1), rgba(168, 85, 247, 0.1));
        padding: 1rem;
        border-radius: var(--border-radius);
        margin: 1rem 0;
        border: 1px solid rgba(99, 102, 241, 0.2);
      }

      .notification {
        position: fixed;
        top: 2rem;
        right: 2rem;
        padding: 1rem 1.5rem;
        background: var(--card-bg);
        border-radius: var(--border-radius);
        box-shadow: var(--shadow-lg);
        border-left: 4px solid var(--primary);
        z-index: 10001;
        transform: translateX(400px);
        transition: transform 0.3s ease;
      }

      .notification.show {
        transform: translateX(0);
      }

      .autocomplete-dropdown {
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        background: var(--card-bg);
        border: 2px solid var(--border);
        border-radius: var(--border-radius);
        box-shadow: var(--shadow-lg);
        max-height: 200px;
        overflow-y: auto;
        z-index: 1000;
      }

      .autocomplete-item {
        padding: 0.75rem;
        cursor: pointer;
        border-bottom: 1px solid var(--border);
        transition: background 0.2s ease;
      }

      .autocomplete-item:hover {
        background: rgba(37, 99, 235, 0.1);
      }

      @media (max-width: 768px) {
        .container { padding: 0 1rem; }
        .header-content { flex-direction: column; text-align: center; }
        .nav-buttons { justify-content: center; }
        .card { padding: 1.5rem; }
        .grid-2, .grid-3, .grid-4 { grid-template-columns: 1fr; }
        .floating-action { bottom: 1rem; right: 1rem; }
      }

      .leaflet-routing-container {
        background: var(--card-bg) !important;
        color: var(--text) !important;
        border-radius: var(--border-radius) !important;
        box-shadow: var(--shadow) !important;
      }
      </style>
      <style>
      .grid-3 {
              display: grid;
              grid-template-columns: repeat(3, 1fr);
              gap: 1.5rem; /* Adjust spacing as needed */
              }  
  </style>

</head>


<body class="bg-gray-100">
    
    <header>
            <div class="container">
                <div class="header-content">
                    {{-- <div class="logo">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2"/>
                        <path d="M15 18H9"/>
                        <path d="M19 18h2a1 1 0 0 0 1-1v-3.65a1 1 0 0 0-.22-.624l-3.48-4.35A1 1 0 0 0 17.52 8H14"/>
                        <circle cx="17" cy="18" r="2"/>
                        <circle cx="7" cy="18" r="2"/>
                    </svg>
                    NCG Express Special Hire Service
                    </div> --}}

                    <div class="logo">
                        <img src="{{ asset('assets/img/ncg.jpg') }}" alt="NCG Logo" width="200" height="140">
                        NCG Express Special Hire Service
                    </div>


                    <div class="nav-buttons">
                    {{-- <button id="customer-tab" class="nav-btn active">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                        <circle cx="12" cy="7" r="4"/>
                        </svg>
                        Customer Panel
                    </button>
                    <button id="driver-tab" class="nav-btn">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"/>
                        <path d="M12 6v6l4 2"/>
                        </svg>
                        Driver Panel
                    </button>
                    <button id="reports-tab" class="nav-btn">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M3 3v18h18"/>
                        <path d="M18.7 8l-5.1 5.2-2.8-2.7L7 14.3"/>
                        </svg>
                        Reports
                    </button>
                    <button id="theme-toggle" class="theme-toggle" title="Toggle Theme">🌙</button>
                    </div> --}}
                </div>
            </div>
    </header>

    <main class="container main-content">
       
      
      <form action="/download-quotation-pdf" method="POST" id="quotation-form" id="pdf-form" target="_blank">
            @csrf
            <section id="customer-section" class="card p-6 bg-white rounded-lg shadow-md max-w-5xl mx-auto my-10">
                <div class="card-header flex items-center gap-2 mb-4">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                    <h2 class="card-title text-xl font-semibold">Customer Details</h2>
                </div>

                <div class="grid grid-cols-3 gap-4">
                    <!-- Personal Information -->

                    <div class="form-group">
                        <label for="company-name" class="form-label">Company Name</label>
                        <input type="text" id="company-name" name="company_name" class="form-input" placeholder="Enter company name">
                    </div>



                    <div class="form-group">
                        <label for="customer-name" class="form-label">Customer Name *</label>
                        <input type="text" id="customer-name" name="customer_name" class="form-input" placeholder="Enter full name" required>
                        <div id="customer-name-error" class="error-message"></div>
                    </div>

                    <div class="form-group">
                        <label for="customer-phone" class="form-label">Phone Number *</label>
                        <input type="tel" id="customer-phone" name="phone_number" class="form-input" placeholder="+94 77 123 4567" required>
                        <div id="customer-phone-error" class="error-message"></div>
                    </div>

                    <div class="form-group">
                        <label for="customer-email" class="form-label">Email Address *</label>
                        <input type="email" id="customer-email" name="email_address" class="form-input" placeholder="customer@example.com" required>
                        <div id="customer-email-error" class="error-message"></div>
                    </div>

                   

                    <div class="form-group col-span-2">
                        <label for="special-requests" class="form-label">Special Requests</label>
                        <textarea id="special-requests" name="special_requests" class="form-input" rows="3" placeholder="Baby seats, wheelchair accessibility, music system, decorations, etc."></textarea>
                    </div>
                </div>
            </section>

            <section id="customer-section" class="card p-6 bg-white rounded-lg shadow-md max-w-5xl mx-auto my-10">
                <div class="card-header flex items-center gap-2 mb-6">
                <svg class="text-gray-700" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                    <circle cx="9" cy="7" r="4" />
                    <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                    <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                </svg>
                <h2 class="card-title text-xl font-semibold text-gray-800">Trip Details</h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <!-- Bus Type -->
                <div class="form-group flex flex-col gap-1">
                    <label for="bus-type" class="form-label text-sm font-medium text-gray-700">Bus Type *</label>
                    <select id="bus-type" name="bus_type_id" class="form-input border border-gray-300 rounded-md p-2" required>
                        <option value="">Select Bus Type</option>
                        @foreach ($busTypes as $id => $name)
                            <option value="{{ $id }}">{{ $name }}</option>
                        @endforeach
                    </select>
                </div>


                <div class="form-group flex flex-col gap-1">
                    <label for="hire-type" class="form-label text-sm font-medium text-gray-700">Hire Type *</label>
                    <select id="hire-type" name="hire_type" class="form-input border border-gray-300 rounded-md p-2" required>
                    <option value="">Select Hire Type</option>
                    <option value="Outside">Outside Hires</option>
                    <option value="Lyceum">Lyceum Hires</option>
                    </select>
                </div>

               

                <!-- Number of Buses -->
                <div class="form-group flex flex-col gap-1">
                    <label for="number-of-buses" class="form-label text-sm font-medium text-gray-700">Number of Buses *</label>
                    <input type="number" name="number_of_buses" id="number-of-buses" class="form-input border border-gray-300 rounded-md p-2"
                        min="1" max="10" value="1" required />
                </div>

              

                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <!-- Pickup Location -->
                <div class="form-group flex flex-col gap-1 col-span-1 md:col-span-2">
                    <label for="pickup" class="form-label text-sm font-medium text-gray-700">Pickup Location *</label>
                    <input type="text" id="pickup" name="pickup_location" class="form-input location border border-gray-300 rounded-md p-2"
                        placeholder="Pickup Location (e.g., Colombo)" />
                </div>

                <!-- Drop Locations -->
                <div class="form-group flex flex-col gap-1 col-span-1 md:col-span-2" id="drop-container">
                    <label class="form-label text-sm font-medium text-gray-700">Drop Location *</label>
                    <div class="flex gap-2">
                    <input type="text" class="form-input location drop border border-gray-300 rounded-md p-2 w-full drop"
                            placeholder="Where to?" />
                    <button type="button" onclick="addStop()"
                            class="text-xl px-3 bg-blue-500 text-white rounded hover:bg-blue-600">➕</button>
                    </div>
                </div>

                                  <!-- Pickup Date & Time -->
                  <div class="form-group flex flex-col gap-1">
                      <label for="pickup_date" class="form-label">Pickup Date *</label>
                      <input type="date" id="pickup_date" name="pickup_date" class="form-input" required>
                  </div>

                  <div class="form-group flex flex-col gap-1">
                      <label for="pickup_time" class="form-label">Pickup Time *</label>
                      <input type="time" id="pickup_time" name="pickup_time" class="form-input" required>
                  </div>

                  <!-- Drop Date & Time -->
                  <div class="form-group flex flex-col gap-1">
                      <label for="drop_date" class="form-label">Drop Date *</label>
                      <input type="date" id="drop_date" name="drop_date" class="form-input" required>
                  </div>

                  <div class="form-group flex flex-col gap-1">
                      <label for="drop_time" class="form-label">Drop Time *</label>
                      <input type="time" id="drop_time" name="drop_time" class="form-input" required>
                  </div>


                <!-- Calculate Button -->
                <div class="col-span-full">
                    <button onclick="calculateDistance()" type="button"
                            class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 mt-4">
                    Calculate Distance
                    </button>
                    <div id="result" class="mt-3 text-blue-700 font-semibold"></div>

                    <div id="summary-section" class="mt-6 hidden bg-gray-100 p-4 rounded shadow">
                        <h3 class="text-lg font-semibold mb-2">Quotation Summary</h3>
                        <ul class="text-sm space-y-1" id="summary-list"></ul>
                        <form action="/download-quotation-pdf" method="POST" id="pdf-form" target="_blank">
                            @csrf
                            <input type="hidden" name="quotation_data" id="quotation-data">
                            <button type="submit" class="mt-4 bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                                Download PDF
                            </button>
                            <button type="button"
                                class="mt-2 bg-yellow-600 text-white px-4 py-2 rounded hover:bg-yellow-700"
                                onclick="openConfirmModal()">
                                Confirm Quotation
                            </button>

                            
                        </form>
                    </div>

                </div>


                 


            </section>


        </form>

                    <div id="confirm-modal" class="fixed inset-0 z-50 hidden bg-black bg-opacity-50 flex items-center justify-center">
                <div class="bg-white rounded-lg shadow-lg p-6 w-full max-w-md">
                    <h2 class="text-lg font-semibold mb-4">Confirm Quotation</h2>
                    <p class="mb-6">Are you sure you want to confirm this quotation?</p>
                    <div class="flex justify-end gap-3">
                        <button onclick="closeConfirmModal()" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded">
                            Cancel
                        </button>
                        <button onclick="confirmQuotation()" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
                            Confirm
                        </button>
                    </div>
                </div>
            </div>


    </main>

    


      
<script>
    // ➕ Add stop input
    function addStop() {
        const container = document.getElementById('drop-container');
        const div = document.createElement('div');
        div.classList.add('flex', 'mt-2', 'gap-2');
        div.innerHTML = `<input type="text" class="form-input location drop border border-gray-300 rounded-md p-2 w-full" placeholder="Stop Location">`;
        container.appendChild(div);
        initAutocomplete(); // Re-bind autocomplete
    }

    // ✅ Google Places Autocomplete
    function initAutocomplete() {
        const inputs = document.querySelectorAll('.location');
        inputs.forEach(input => {
            if (!input.dataset.bound) {
                new google.maps.places.Autocomplete(input);
                input.dataset.bound = "true";
            }
        });
    }

    window.onload = () => setTimeout(initAutocomplete, 1000);

    // ✅ Calculate Distance + Save + Show Summary
    function calculateDistance() {
        const pickup = document.getElementById('pickup').value;
        const stops = Array.from(document.querySelectorAll('.drop'))
            .map(input => input.value.trim())
            .filter(val => val !== "");

        if (!pickup || stops.length === 0) {
            alert("Please enter both pickup and at least one drop location.");
            return;
        }

        const origin = pickup;
        const destination = stops.pop();
        const waypoints = stops.map(loc => ({ location: loc, stopover: true }));

        const service = new google.maps.DirectionsService();
        service.route({
            origin: origin,
            destination: destination,
            waypoints: waypoints,
            travelMode: google.maps.TravelMode.DRIVING,
            optimizeWaypoints: false
        }, function (response, status) {
            if (status === 'OK') {
                const legs = response.routes[0].legs;
                let total = 0;
                legs.forEach(leg => total += leg.distance.value);
                const km = (total / 1000).toFixed(2);

                document.getElementById('result').innerText = `Total Distance: ${km} km`;

                const hireType = document.getElementById('hire-type').value;
                const busTypeId = document.getElementById('bus-type').value;

                if (!hireType || !busTypeId) {
                    alert("Please select both Bus Type and Hire Type.");
                    return;
                }

                fetch("/calculate-hire-cost", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        hire_type: hireType,
                        bus_type_id: busTypeId,
                        distance: parseFloat(km)
                    })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.total !== undefined) {
                        const km = parseFloat(document.getElementById('result').innerText.match(/[\d.]+/)[0]);

                        const formData = {
                            company_name: document.getElementById('company-name').value,
                            pickup_date: document.getElementById('pickup_date').value,
                            pickup_time: document.getElementById('pickup_time').value,
                            drop_date: document.getElementById('drop_date').value,
                            drop_time: document.getElementById('drop_time').value,

                            customer_name: document.getElementById('customer-name').value,
                            phone_number: document.getElementById('customer-phone').value,
                            email_address: document.getElementById('customer-email').value,
                            special_requests: document.getElementById('special-requests').value,
                            bus_type_id: document.getElementById('bus-type').value,
                                bus_type_name: document.querySelector('#bus-type option:checked').textContent,

                            hire_type: document.getElementById('hire-type').value,
                            number_of_buses: document.getElementById('number-of-buses').value,
                            pickup_location: document.getElementById('pickup').value,
                            drop_locations: Array.from(document.querySelectorAll('.drop'))
                                .map(input => input.value.trim())
                                .filter(val => val !== ""),
                            total_distance: km,
                            estimated_amount: data.total
                        };

                        fetch("/store-quotation", {
                            method: "POST",
                            headers: {
                                "Content-Type": "application/json",
                                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            },
                            body: JSON.stringify(formData)
                        })
                        .then(res => res.json())
                        .then(resp => {
                            if (resp.success) {
                                formData.id = resp.id;
                                formData.quotation_no = resp.quotation_no;

                                const summaryList = document.getElementById("summary-list");
                                summaryList.innerHTML = `
                                    <li><strong>Quotation No:</strong> ${formData.quotation_no}</li>
                                    <li><strong>Name:</strong> ${formData.customer_name}</li>
                                    <li><strong>Phone:</strong> ${formData.phone_number}</li>
                                    <li><strong>Email:</strong> ${formData.email_address}</li>
                                    <li><strong>Bus Type:</strong> ${document.querySelector('#bus-type option:checked').textContent}</li>
                                    
                                    <li><strong>Hire Type:</strong> ${formData.hire_type}</li>
                                    <li><strong>Number of Buses:</strong> ${formData.number_of_buses}</li>
                                    <li><strong>Pickup:</strong> ${formData.pickup_location}</li>
                                    <li><strong>Drops:</strong> ${formData.drop_locations.join(", ")}</li>
                                    <li><strong>Distance:</strong> ${formData.total_distance} km</li>
                                    <li><strong>Estimated Amount:</strong> ₹${formData.estimated_amount}</li>
                                    <li><strong>Company:</strong> ${formData.company_name}</li>
                                    <li><strong>Pickup Date:</strong> ${formData.pickup_date}</li>
                                    <li><strong>Pickup Time:</strong> ${formData.pickup_time}</li>
                                    <li><strong>Drop Date:</strong> ${formData.drop_date}</li>
                                    <li><strong>Drop Time:</strong> ${formData.drop_time}</li>
                                `;

                                document.getElementById("quotation-data").value = JSON.stringify(formData);
                                document.getElementById("summary-section").classList.remove("hidden");
                            } else {
                                alert("Failed to save quotation.");
                            }
                        })
                        .catch(() => alert("Something went wrong while saving data."));
                    } else {
                        alert(data.error || "Failed to calculate cost.");
                    }
                });
            } else {
                document.getElementById('result').innerText = "Error: " + status;
            }
        });
    }

    // ✅ Modal open/close
    function openConfirmModal() {
        document.getElementById('confirm-modal').classList.remove('hidden');
    }

    function closeConfirmModal() {
        document.getElementById('confirm-modal').classList.add('hidden');
    }

    // ✅ Confirm Quotation and Reload
    function confirmQuotation() {
        const data = JSON.parse(document.getElementById('quotation-data').value);

        fetch('/confirm-quotation', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ quotation_id: data.id })
        })
        .then(res => res.json())
        .then(response => {
            if (response.success) {
                closeConfirmModal();
                alert("Quotation confirmed successfully. Our team will contact you.");
                location.reload(); // ✅ reload after alert
            } else {
                alert(response.error || 'Failed to confirm quotation.');
            }
        })
        .catch(() => alert("Something went wrong during confirmation."));
    }
</script>



</body>
</html>


