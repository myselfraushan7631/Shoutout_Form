<?php
// Define base path depending on current page
$currentPage = basename($_SERVER['PHP_SELF']);

if ($currentPage === 'index.php') {
    $basePath = './';
} 
else if($currentPage === 'rd.php'){
    $basePath = '../';
}
else if($currentPage === 'csm.php'){
    $basePath = '../';
}
else if($currentPage === 'rmd.php'){
    $basePath = '../';
}
else if($currentPage === 'under_const.php'){
    $basePath = '';
}
else {
    $basePath = '../';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CX-Manager Dashboard</title>
    <link rel="icon" type="image/x-icon" href="https://github.com/Sweety-Vigneshg/Vdart_Asset_Images/blob/main/vdartorginallogo.png?raw=true">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Custom styles for enhanced sidebar */
        body {
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f3f4f6;
            margin: 0;
            padding: 0;
        }
        
        .sidebar {
            background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            overflow-x: hidden;
            z-index: 999;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            width: 256px;
        }
        
        .sidebar-divider {
            height: 1px;
            background: linear-gradient(90deg, rgba(255,255,255,0) 0%, rgba(255,255,255,0.1) 50%, rgba(255,255,255,0) 100%);
            margin: 8px 16px;
        }
        
        .menu-item {
            transition: all 0.2s ease;
            border-radius: 0.375rem;
            margin: 0 0.5rem;
            position: relative;
        }
        
        .menu-item:hover {
            background-color: rgba(255, 255, 255, 0.1);
            transform: translateX(5px);
        }
        
        .menu-item.active {
            background-color: rgba(59, 130, 246, 0.2);
            border-left: 3px solid #3b82f6;
        }
        
        .submenu-item {
            transition: all 0.2s ease;
            border-radius: 0.375rem;
            margin: 0 0.5rem;
            position: relative;
        }
        
        .submenu-item:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }
        
        .submenu-item.active {
            background-color: rgba(59, 130, 246, 0.1);
            color: #60a5fa !important;
        }
        
        .sidebar-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 24px;
            width: 24px;
            transition: all 0.3s ease;
        }
        
        .sidebar-text {
            transition: all 0.3s ease;
            opacity: 1;
        }
        
        .hamburger {
            width: 24px;
            height: 24px;
            position: relative;
            cursor: pointer;
            z-index: 10;
        }
        
        .hamburger span {
            display: block;
            position: absolute;
            height: 2px;
            width: 100%;
            background: white;
            border-radius: 9px;
            opacity: 1;
            left: 0;
            transform: rotate(0deg);
            transition: .25s ease-in-out;
        }
        
        .hamburger span:nth-child(1) {
            top: 6px;
        }
        
        .hamburger span:nth-child(2) {
            top: 12px;
        }
        
        .hamburger span:nth-child(3) {
            top: 18px;
        }
        
        .hamburger.open span:nth-child(1) {
            top: 12px;
            transform: rotate(135deg);
        }
        
        .hamburger.open span:nth-child(2) {
            opacity: 0;
            left: -60px;
        }
        
        .hamburger.open span:nth-child(3) {
            top: 12px;
            transform: rotate(-135deg);
        }
        
        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            min-width: 18px;
            height: 18px;
            padding: 0 5px;
            border-radius: 9px;
            background: #ef4444;
            color: white;
            font-size: 10px;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            animation: pulse 1.5s ease-in-out infinite;
        }
        
        @keyframes pulse {
            0% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.1);
            }
            100% {
                transform: scale(1);
            }
        }
        
        .tooltip {
            position: relative;
        }
        
        .tooltip .tooltip-text {
            visibility: hidden;
            width: 120px;
            background-color: #1f2937;
            color: white;
            text-align: center;
            border-radius: 6px;
            padding: 5px;
            position: absolute;
            z-index: 1;
            left: 125%;
            opacity: 0;
            transition: opacity 0.3s;
            font-size: 12px;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }
        
        .tooltip .tooltip-text::after {
            content: "";
            position: absolute;
            top: 50%;
            right: 100%;
            margin-top: -5px;
            border-width: 5px;
            border-style: solid;
            border-color: transparent #1f2937 transparent transparent;
        }
        
        .tooltip:hover .tooltip-text {
            visibility: visible;
            opacity: 1;
        }
        
        /* Dark scrollbar for sidebar */
        .sidebar::-webkit-scrollbar {
            width: 4px;
        }
        
        .sidebar::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.05);
        }
        
        .sidebar::-webkit-scrollbar-thumb {
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 20px;
        }
        
        /* Animation for submenu expansion */
        .submenu-animation {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.4s ease-in-out;
        }
        
        .submenu-animation.open {
            max-height: 500px;
        }
        
        /* Status indicator dot */
        .status-indicator {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            margin-right: 6px;
        }
        
        .status-online {
            background-color: #10b981;
            box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.2);
        }
        
        /* Fancy background pattern */
        .sidebar::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%232d3748' fill-opacity='0.1'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
            opacity: 0.03;
            pointer-events: none;
        }
        
        /* Hover indicator line */
        .menu-item::after {
            content: '';
            position: absolute;
            width: 3px;
            height: 0;
            left: 0;
            top: 50%;
            background: #3b82f6;
            transition: height 0.2s ease, top 0.2s ease;
        }
        
        .menu-item:hover::after {
            height: 50%;
            top: 25%;
        }
        
        .menu-item.active::after {
            height: 100%;
            top: 0;
        }
        
        /* Ripple effect */
        .ripple {
            position: relative;
            overflow: hidden;
        }
        
        .ripple:after {
            content: "";
            display: block;
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            pointer-events: none;
            background-image: radial-gradient(circle, #fff 10%, transparent 10.01%);
            background-repeat: no-repeat;
            background-position: 50%;
            transform: scale(10, 10);
            opacity: 0;
            transition: transform .5s, opacity 1s;
        }
        
        .ripple:active:after {
            transform: scale(0, 0);
            opacity: 0.3;
            transition: 0s;
        }
        
        /* Main content spacing - this ensures content doesn't overlap with sidebar */
        .content-wrapper {
            margin-left: 256px; /* Same as sidebar width */
            transition: margin-left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            width: calc(100% - 256px);
        }
        
        /* For mobile view */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            
            .sidebar.mobile-active {
                transform: translateX(0);
            }
            
            .content-wrapper {
                margin-left: 0;
                width: 100%;
            }
            
            .mobile-menu-toggle {
                display: block;
            }
        }

        /* Logout button styles */
        .logout-btn {
            color: #f87171;
            transition: all 0.2s ease;
        }
        
        .logout-btn:hover {
            color: #ef4444;
            background-color: rgba(239, 68, 68, 0.1);
        }
    </style>
</head>
<body>
    <!-- Mobile Menu Toggle (visible only on small screens) -->
    <div class="mobile-menu-toggle fixed top-4 left-4 z-50 bg-blue-600 rounded-full p-2 shadow-lg cursor-pointer hidden md:hidden">
        <i class="fas fa-bars text-white"></i>
    </div>

    <!-- Enhanced Sidebar -->
    <aside class="sidebar w-64 overflow-y-auto" id="sidebar">
       <!-- Header with Logo -->
<div class="flex items-center justify-between px-6 h-16 border-b border-gray-700">
    <div class="flex items-center">
        <div class="w-8 h-8 flex items-center justify-center rounded-lg overflow-hidden">
            <img src="https://github.com/Sweety-Vigneshg/Vdart_Asset_Images/blob/main/vdartwhitelogo.png?raw=true" 
                 alt="VDart Logo" 
                 class="w-full h-full object-contain">
        </div>
        <h1 class="ml-3 text-white font-bold text-lg sidebar-text">Manager Portal</h1>
    </div>
</div>
        
        <!-- Search Bar -->
       <!-- <div class="px-4 py-3">
            <div class="relative">
                <input type="text" placeholder="Search..." class="w-full bg-gray-700 text-white text-sm rounded-md px-3 py-2 pl-9 focus:outline-none focus:ring-2 focus:ring-blue-500 transition duration-200">
                <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
            </div>
        </div> -->
        
        <div class="sidebar-divider"></div>
        
        <!-- Main Navigation Menu -->
        <nav class="flex-1 px-2 py-4">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider px-3 mb-3 sidebar-text">Main</p>
            
            <!-- Team Dashboard -->
            <div class="menu-item ripple active px-3 py-2 flex items-center cursor-pointer mb-1">
                <div class="sidebar-icon text-blue-400 mr-3">
                    <i class="fas fa-users"></i>
                </div>
                <a href="<?= $basePath ?>index.php" class="text-white sidebar-text">Team Dashboard</a>
            </div>
            
            <!-- Reports Section with Dropdown -->
            <div class="mb-1">
                <div class="menu-item ripple px-3 py-2 flex items-center justify-between cursor-pointer" id="reportsHeader">
                    <div class="flex items-center">
                        <div class="sidebar-icon text-gray-400 mr-3">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <span class="text-gray-300 sidebar-text">Reports</span>
                    </div>
                    <i class="fas fa-chevron-down text-gray-400 text-sm transition-transform sidebar-text" id="reportsChevron"></i>
                </div>
                
                <!-- Reports Submenu -->
                <div class="submenu-animation" id="reportsSubmenu">
                    <!-- Weekly Reports -->
                    <div class="mb-1">
                        <div class="submenu-item ripple px-3 py-2 flex items-center justify-between cursor-pointer pl-10" id="weeklyHeader">
                            <div class="flex items-center">
                                <div class="sidebar-icon text-gray-400 mr-3">
                                    <i class="fas fa-file-alt text-sm"></i>
                                </div>
                                <span class="text-gray-300 text-sm sidebar-text">Weekly</span>
                            </div>
                            <i class="fas fa-chevron-down text-gray-400 text-xs transition-transform sidebar-text" id="weeklyChevron"></i>
                        </div>
                        
                        <!-- Weekly Submenu -->
                        <div class="submenu-animation" id="weeklySubmenu">
                            <a href="<?= $basePath ?>RD/rd.php" class="submenu-item ripple block px-3 py-2 text-sm text-gray-400 hover:text-white pl-14" data-page="rd">
                                <div class="flex items-center">
                                    <i class="fas fa-angle-right mr-2 text-xs"></i>
                                    <span class="sidebar-text">RD Dashboard</span>
                                </div>
                            </a>

                            <a href="<?= $basePath ?>RMD/rmd.php" class="submenu-item ripple block px-3 py-2 text-sm text-gray-400 hover:text-white pl-14" data-page="rmd">
                                <div class="flex items-center">
                                    <i class="fas fa-angle-right mr-2 text-xs"></i>
                                    <span class="sidebar-text">RM Dashboard</span>
                                </div>
                            </a>
                            <a href="<?= $basePath ?>CSM/csm.php" class="submenu-item ripple block px-3 py-2 text-sm text-gray-400 hover:text-white pl-14" data-page="csm">
                                <div class="flex items-center">
                                    <i class="fas fa-angle-right mr-2 text-xs"></i>
                                    <span class="sidebar-text">CSM Dashboard</span>
                                </div>
                            </a>
                        </div>
                    </div>

                    <!-- Other Report Periods -->
                    <!-- <a href="<?= $basePath ?>under_const.php" class="submenu-item ripple block px-3 py-2 text-sm text-gray-400 hover:text-white pl-10">
                        <div class="flex items-center">
                            <i class="fas fa-calendar-week mr-2 text-xs"></i>
                            <span class="sidebar-text">Quarterly</span>
                            <span class="ml-auto bg-blue-500 text-xs text-white px-1.5 py-0.5 rounded-full sidebar-text">New</span>
                        </div>
                    </a>
                    <a href="<?= $basePath ?>under_const.php" class="submenu-item ripple block px-3 py-2 text-sm text-gray-400 hover:text-white pl-10">
                        <div class="flex items-center">
                            <i class="fas fa-calendar-alt mr-2 text-xs"></i>
                            <span class="sidebar-text">Half-Yearly</span>
                            <span class="ml-auto bg-blue-500 text-xs text-white px-1.5 py-0.5 rounded-full sidebar-text">New</span>
                        </div>
                    </a>
                    <a href="<?= $basePath ?>under_const.php" class="submenu-item ripple block px-3 py-2 text-sm text-gray-400 hover:text-white pl-10">
                        <div class="flex items-center">
                            <i class="fas fa-calendar-check mr-2 text-xs"></i>
                            <span class="sidebar-text">Annual</span>
                            <span class="ml-auto bg-blue-500 text-xs text-white px-1.5 py-0.5 rounded-full sidebar-text">New</span>
                        </div>
                    </a> -->
                </div>
            </div>

            <!-- Team Structure -->
            <div class="menu-item ripple px-3 py-2 flex items-center cursor-pointer mb-1">
                <div class="sidebar-icon text-blue-400 mr-3">
                    <i class="fas fa-sitemap"></i>
                </div>
                <a href="<?= $basePath ?>team_struct.php" class="text-white sidebar-text">Team Structure</a>
            </div>


            <!-- Notifications item with badge -->
             <!--
            <div class="menu-item ripple px-3 py-2 flex items-center cursor-pointer mb-1">
                <div class="sidebar-icon text-yellow-400 mr-3 relative">
                    <i class="fas fa-bell"></i>
                    <span class="notification-badge">1</span>
                </div>
                <span class="text-gray-300 sidebar-text">Notifications</span>
            </div>  -->
            
            <!-- Google Sheets -->
            <div class="menu-item ripple px-3 py-2 flex items-center cursor-pointer mb-1">
                <div class="sidebar-icon text-green-400 mr-3">
                    <i class="fas fa-table"></i>
                </div>
                <a class="text-gray-300 sidebar-text" href="spreadsheets.php">Google Sheets</a>
                <!-- <span class="text-gray-300 sidebar-text">Google Sheets</span> -->
            </div>
            
            <div class="sidebar-divider"></div>
            
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider px-3 mb-3 mt-3 sidebar-text">Settings</p>
            
            <!-- Settings -->
            <div class="menu-item ripple px-3 py-2 flex items-center cursor-pointer mb-1">
                <div class="sidebar-icon text-gray-400 mr-3">
                    <i class="fas fa-cog"></i>
                </div>
                <a class="text-gray-300 sidebar-text" href="./settings.php">Settings</a>
            </div>
            
            <!-- Support -->
            <div class="menu-item ripple px-3 py-2 flex items-center cursor-pointer mb-1">
                <div class="sidebar-icon text-gray-400 mr-3">
                    <i class="fas fa-question-circle"></i>
                </div>
                <a class="text-gray-300 sidebar-text" href="./support.php">Support</a>
            </div>

            <!-- Logout -->
            <div class="menu-item ripple px-3 py-2 flex items-center cursor-pointer mb-1 logout-btn">
                <div class="sidebar-icon mr-3">
                    <i class="fas fa-sign-out-alt"></i>
                </div>
                <a href="logout.php" class="text-inherit sidebar-text">Logout</a>
            </div>
        </nav>
        
        <!-- User Profile - FIXED VERSION -->
        <div class="p-4 border-t border-gray-700 mt-auto">
            <div class="flex items-center">
                <div class="w-10 h-10 rounded-full bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center shadow-lg">
                    <span class="font-semibold text-white" id="user-initial">
                        <?php 
                        if(isset($_SESSION['user_name']) && !empty($_SESSION['user_name'])) {
                            echo strtoupper(substr($_SESSION['user_name'], 0, 1));
                        } else {
                            echo 'U';
                        }
                        ?>
                    </span>
                </div>
                <div class="ml-3">
                    <div class="flex items-center">
                        <div class="status-indicator status-online"></div>
                        <p class="text-sm font-medium text-white sidebar-text" id="user-name">
                            <?php 
                            if(isset($_SESSION['user_name']) && !empty($_SESSION['user_name'])) {
                                echo htmlspecialchars($_SESSION['user_name']);
                            } else {
                                echo 'User';
                            }
                            ?>
                        </p>
                    </div>
                    <p class="text-xs text-gray-400 sidebar-text" id="user-role">
                        <?php
                        if(isset($_SESSION['user_is_admin']) && $_SESSION['user_is_admin']) {
                            echo 'Administrator';
                        } else {
                            echo 'Regular User';
                        }
                        ?>
                    </p>
                </div>
                <div class="ml-auto">
                    <button class="text-gray-400 hover:text-white focus:outline-none">
                        <i class="fas fa-ellipsis-v"></i>
                    </button>
                </div>
            </div>
        </div>
    </aside>

    <!-- JavaScript for Enhanced Sidebar interactivity -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebar');
            const reportsHeader = document.getElementById('reportsHeader');
            const reportsSubmenu = document.getElementById('reportsSubmenu');
            const reportsChevron = document.getElementById('reportsChevron');
            const weeklyHeader = document.getElementById('weeklyHeader');
            const weeklySubmenu = document.getElementById('weeklySubmenu');
            const weeklyChevron = document.getElementById('weeklyChevron');
            const sidebarText = document.querySelectorAll('.sidebar-text');
            const mobileMenuToggle = document.querySelector('.mobile-menu-toggle');
            
            // Helper function to save sidebar state to localStorage
            function saveSidebarState(reportsOpen, weeklyOpen) {
                localStorage.setItem('sidebarState', JSON.stringify({
                    reportsOpen: reportsOpen,
                    weeklyOpen: weeklyOpen
                }));
            }
            
            // Helper function to load sidebar state from localStorage
            function loadSidebarState() {
                const savedState = localStorage.getItem('sidebarState');
                if (savedState) {
                    return JSON.parse(savedState);
                }
                return { reportsOpen: false, weeklyOpen: false };
            }
            
            // Initialize sidebar state from localStorage
            function initSidebarState() {
                const state = loadSidebarState();
                
                // Apply state to UI
                if (state.reportsOpen) {
                    reportsSubmenu.classList.add('open');
                    reportsChevron.style.transform = 'rotate(180deg)';
                }
                
                if (state.weeklyOpen) {
                    weeklySubmenu.classList.add('open');
                    weeklyChevron.style.transform = 'rotate(180deg)';
                }
            }
            
            // Determine current page
            function getCurrentPage() {
                const path = window.location.pathname;
                
                if (path.includes('rd.php')) {
                    return 'rd';
                } else if (path.includes('rmd.php')) {
                    return 'rmd';
                } else if (path.includes('csm.php')) {
                    return 'csm';
                }
                
                return null;
            }
            
            // Auto-expand sidebar for dashboard pages
            function autoExpandForDashboard() {
                const currentPage = getCurrentPage();
                
                if (currentPage) {
                    // If we're on a dashboard page, ensure menus are expanded
                    if (!reportsSubmenu.classList.contains('open')) {
                        reportsSubmenu.classList.add('open');
                        reportsChevron.style.transform = 'rotate(180deg)';
                    }
                    
                    if (!weeklySubmenu.classList.contains('open')) {
                        weeklySubmenu.classList.add('open');
                        weeklyChevron.style.transform = 'rotate(180deg)';
                    }
                    
                    // Save this state
                    saveSidebarState(true, true);
                    
                    // Add active class to the correct dashboard link
                    const dashboardLinks = document.querySelectorAll('[data-page]');
                    dashboardLinks.forEach(link => {
                        if (link.dataset.page === currentPage) {
                            link.classList.add('active');
                        } else {
                            link.classList.remove('active');
                        }
                    });
                }
            }
            
            // Mobile menu functionality
            if (mobileMenuToggle) {
                mobileMenuToggle.addEventListener('click', function() {
                    sidebar.classList.toggle('mobile-active');
                });
            }
            
            // Toggle Reports Submenu with state persistence
            if (reportsHeader && reportsSubmenu && reportsChevron) {
                reportsHeader.addEventListener('click', () => {
                    const wasOpen = reportsSubmenu.classList.contains('open');
                    reportsSubmenu.classList.toggle('open');
                    
                    // Animate chevron rotation
                    if (!wasOpen) {
                        reportsChevron.style.transform = 'rotate(180deg)';
                        saveSidebarState(true, weeklySubmenu.classList.contains('open'));
                    } else {
                        reportsChevron.style.transform = 'rotate(0deg)';
                        // Close weekly submenu when reports menu closes
                        if (weeklySubmenu) {
                            weeklySubmenu.classList.remove('open');
                            if (weeklyChevron) {
                                weeklyChevron.style.transform = 'rotate(0deg)';
                            }
                        }
                        saveSidebarState(false, false);
                    }
                });
            }
            
            // Toggle Weekly Submenu with state persistence
            if (weeklyHeader && weeklySubmenu && weeklyChevron) {
                weeklyHeader.addEventListener('click', (e) => {
                    e.stopPropagation(); // Prevent triggering the reports toggle
                    
                    const wasOpen = weeklySubmenu.classList.contains('open');
                    weeklySubmenu.classList.toggle('open');
                    
                    // Animate chevron rotation
                    if (!wasOpen) {
                        weeklyChevron.style.transform = 'rotate(180deg)';
                        saveSidebarState(reportsSubmenu.classList.contains('open'), true);
                    } else {
                        weeklyChevron.style.transform = 'rotate(0deg)';
                        saveSidebarState(reportsSubmenu.classList.contains('open'), false);
                    }
                });
            }
            
            // Save state when clicking on dashboard links
            const dashboardLinks = document.querySelectorAll('[data-page]');
            dashboardLinks.forEach(link => {
                link.addEventListener('click', function() {
                    // Save expanded state to persist after navigation
                    saveSidebarState(true, true);
                });
            });
            
            // Active menu item highlighting
            const menuItems = document.querySelectorAll('.menu-item, .submenu-item');
            menuItems.forEach(item => {
                if (item !== reportsHeader && item !== weeklyHeader) {
                    item.addEventListener('click', function(e) {
                        // Only apply to items that aren't submenu toggles
                        if (this !== reportsHeader && this !== weeklyHeader) {
                            menuItems.forEach(i => i.classList.remove('active'));
                            this.classList.add('active');
                        }
                    });
                }
            });
            
            // Add ripple effect
            document.querySelectorAll('.ripple').forEach(element => {
                element.addEventListener('click', function(e) {
                    const ripple = document.createElement('span');
                    this.appendChild(ripple);
                    
                    const x = e.clientX - this.getBoundingClientRect().left;
                    const y = e.clientY - this.getBoundingClientRect().top;
                    
                    ripple.style.cssText = `
                        position: absolute;
                        background: rgba(255, 255, 255, 0.3);
                        border-radius: 50%;
                        pointer-events: none;
                        width: 100px;
                        height: 100px;
                        left: ${x - 50}px;
                        top: ${y - 50}px;
                        transform: scale(0);
                        animation: ripple-effect 0.6s linear;
                    `;
                    
                    ripple.addEventListener('animationend', function() {
                        ripple.remove();
                    });
                });
            });
            
            // Add CSS animation for ripple
            const style = document.createElement('style');
            style.textContent = `
                @keyframes ripple-effect {
                    0% {
                        transform: scale(0);
                        opacity: 1;
                    }
                    80% {
                        transform: scale(1);
                        opacity: 0.3;
                    }
                    100% {
                        transform: scale(1);
                        opacity: 0;
                    }
                }
            `;
            document.head.appendChild(style);
            
            // Call initialization functions
            initSidebarState();
            autoExpandForDashboard();
        });
    </script>
</body>
</html>