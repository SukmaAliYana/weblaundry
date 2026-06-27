<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['status'] != 'login') {
    header("Location: ../login.php");
    exit;
}

$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Laundry CH Avenue</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="../assets/css/bootstrap.min.css"/>
  <style>
    :root {
      --bg-base:      #080810;
      --bg-card:      #111120;
      --bg-sidebar:   #0c0c1a;
      --bg-hover:     #1a1a30;
      --accent-cyan:  #00d4ff;
      --accent-purple:#7b2fbe;
      --accent-green: #00e5a0;
      --accent-amber: #f59e0b;
      --text-primary: #e2e8f0;
      --text-muted:   #64748b;
      --text-dim:     #94a3b8;
      --border:       rgba(255,255,255,0.06);
      --glow-cyan:    0 0 20px rgba(0,212,255,0.25);
      --glow-purple:  0 0 20px rgba(123,47,190,0.25);
      --sidebar-w:    240px;
      --radius:       14px;
    }

    /* ============================================================
       LIGHT MODE - OVERRIDE VARIABLES
       ============================================================ */
    body.light-mode {
      --bg-base:      #f0f2f5;
      --bg-card:      #ffffff;
      --bg-sidebar:   #ffffff;
      --bg-hover:     #f1f3f5;
      --text-primary: #1a1a2e;
      --text-dim:     #374151;
      --text-muted:   #6b7280;
      --border:       rgba(0,0,0,0.08);
      --shadow:       rgba(0,0,0,0.1);
    }

    /* Transisi halus untuk semua elemen saat ganti tema */
    body, .sidebar, .dark-card, .nav-item, .topbar, .stat-card, .revenue-card,
    .weather-widget, .user-pill, .btn-logout-sidebar, .btn-ghost, .btn-primary-dark,
    .dark-input, .dropdown-menu, .dark-table thead th, .dark-table tbody tr,
    .stat-card::before, .revenue-card, .skeleton, .skeleton-stat {
      transition: background 0.35s ease, color 0.35s ease, border-color 0.35s ease, 
                  box-shadow 0.35s ease, transform 0.35s ease, opacity 0.35s ease;
    }

    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      background: var(--bg-base);
      color: var(--text-primary);
      font-family: 'Inter', sans-serif;
      font-size: 14px;
      min-height: 100vh;
      display: flex;
    }

    /* ── SIDEBAR ── */
    .sidebar {
      width: var(--sidebar-w);
      min-height: 100vh;
      background: var(--bg-sidebar);
      border-right: 1px solid var(--border);
      display: flex;
      flex-direction: column;
      position: fixed;
      top: 0; left: 0;
      z-index: 100;
    }

    .sidebar-brand {
      padding: 28px 24px 20px;
      border-bottom: 1px solid var(--border);
    }
    .sidebar-brand .brand-icon {
      width: 38px; height: 38px;
      background: linear-gradient(135deg, var(--accent-cyan), var(--accent-purple));
      border-radius: 10px;
      display: flex; align-items: center; justify-content: center;
      font-size: 18px;
      margin-bottom: 10px;
      box-shadow: var(--glow-cyan);
    }
    .sidebar-brand .brand-name {
      font-family: 'Space Grotesk', sans-serif;
      font-size: 15px;
      font-weight: 700;
      color: var(--text-primary);
      letter-spacing: -0.3px;
      line-height: 1.2;
    }
    .sidebar-brand .brand-sub {
      font-size: 11px;
      color: var(--text-muted);
      text-transform: uppercase;
      letter-spacing: 1px;
      margin-top: 2px;
    }

    .sidebar-nav {
      flex: 1;
      padding: 16px 12px;
      display: flex;
      flex-direction: column;
      gap: 2px;
    }

    .nav-label {
      font-size: 10px;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 1.2px;
      color: var(--text-muted);
      padding: 12px 12px 6px;
    }

    .nav-item {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 10px 12px;
      border-radius: 10px;
      color: var(--text-dim);
      text-decoration: none;
      font-size: 13.5px;
      font-weight: 500;
      transition: all 0.18s ease;
      position: relative;
    }
    .nav-item:hover {
      background: var(--bg-hover);
      color: var(--text-primary);
      text-decoration: none;
    }
    .nav-item.active {
      background: linear-gradient(135deg, rgba(0,212,255,0.12), rgba(123,47,190,0.12));
      color: var(--accent-cyan);
      border: 1px solid rgba(0,212,255,0.15);
    }
    .nav-item.active::before {
      content: '';
      position: absolute;
      left: 0; top: 20%; bottom: 20%;
      width: 3px;
      background: linear-gradient(180deg, var(--accent-cyan), var(--accent-purple));
      border-radius: 0 4px 4px 0;
    }
    .nav-item .nav-icon {
      width: 20px;
      text-align: center;
      font-size: 16px;
      opacity: 0.9;
    }

    /* ── SIDEBAR FOOTER ── */
    .sidebar-footer {
      padding: 16px 12px;
      border-top: 1px solid var(--border);
    }
    .user-pill {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 10px 12px;
      border-radius: 10px;
      background: var(--bg-hover);
      position: relative;
    }
    .user-avatar {
      width: 34px;
      height: 34px;
      border-radius: 8px;
      background: linear-gradient(135deg, var(--accent-cyan), var(--accent-purple));
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 14px;
      font-weight: 700;
      color: #fff;
      flex-shrink: 0;
    }
    .user-info {
      flex: 1;
      min-width: 0;
    }
    .user-info .user-name {
      font-size: 13px;
      font-weight: 600;
      color: var(--text-primary);
    }
    .user-info .user-role {
      font-size: 10px;
      color: var(--text-muted);
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    /* ── LOGOUT BUTTON ── */
    .btn-logout-sidebar {
      display: flex;
      align-items: center;
      justify-content: center;
      width: 34px;
      height: 34px;
      border-radius: 8px;
      background: rgba(239,68,68,0.1);
      border: 1px solid rgba(239,68,68,0.15);
      color: #f87171;
      text-decoration: none;
      font-size: 16px;
      transition: all 0.2s;
      flex-shrink: 0;
      margin-left: 4px;
    }
    .btn-logout-sidebar:hover {
      background: rgba(239,68,68,0.2);
      border-color: rgba(239,68,68,0.3);
      color: #fca5a5;
      text-decoration: none;
      transform: scale(1.05);
    }
    .btn-logout-sidebar .tooltip-text {
      position: absolute;
      bottom: calc(100% + 8px);
      right: 0;
      background: #1a1a2e;
      color: var(--text-primary);
      padding: 4px 10px;
      border-radius: 6px;
      font-size: 11px;
      font-weight: 500;
      white-space: nowrap;
      opacity: 0;
      pointer-events: none;
      transition: opacity 0.2s;
      border: 1px solid var(--border);
    }
    .btn-logout-sidebar:hover .tooltip-text {
      opacity: 1;
    }

    /* ============================================================
       THEME TOGGLE SWITCH
       ============================================================ */
    .theme-switch-wrapper {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 8px 12px;
      margin: 0 12px 8px;
      border-radius: 10px;
      background: var(--bg-hover);
    }

    .theme-switch {
      position: relative;
      display: inline-block;
      width: 48px;
      height: 26px;
      flex-shrink: 0;
    }

    .theme-switch input {
      opacity: 0;
      width: 0;
      height: 0;
    }

    .theme-switch .slider {
      position: absolute;
      cursor: pointer;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: #2a2a40;
      transition: 0.3s;
      border-radius: 26px;
    }

    .theme-switch .slider::before {
      content: '';
      position: absolute;
      height: 18px;
      width: 18px;
      left: 4px;
      bottom: 4px;
      background: #fff;
      transition: 0.3s;
      border-radius: 50%;
    }

    .theme-switch input:checked + .slider {
      background: linear-gradient(135deg, var(--accent-cyan), var(--accent-purple));
    }

    .theme-switch input:checked + .slider::before {
      transform: translateX(22px);
    }

    body.light-mode .theme-switch .slider {
      background: #d1d5db;
    }

    body.light-mode .theme-switch input:checked + .slider {
      background: linear-gradient(135deg, var(--accent-cyan), var(--accent-purple));
    }

    /* ============================================================
       SKELETON LOADING
       ============================================================ */
    .skeleton {
      background: linear-gradient(90deg, var(--bg-hover) 25%, var(--border) 50%, var(--bg-hover) 75%);
      background-size: 200% 100%;
      animation: skeleton-loading 1.8s ease-in-out infinite;
      border-radius: 6px;
    }

    @keyframes skeleton-loading {
      0% { background-position: 200% 0; }
      100% { background-position: -200% 0; }
    }

    .skeleton-text {
      height: 14px;
      width: 100%;
      margin-bottom: 6px;
    }
    .skeleton-text.short { width: 60%; }
    .skeleton-text.medium { width: 80%; }

    .skeleton-circle {
      width: 40px;
      height: 40px;
      border-radius: 50%;
    }

    .skeleton-table-row {
      display: flex;
      gap: 12px;
      padding: 12px 0;
      border-bottom: 1px solid var(--border);
    }
    .skeleton-table-row .skeleton-cell {
      height: 16px;
      flex: 1;
      border-radius: 4px;
    }
    .skeleton-table-row .skeleton-cell:first-child { flex: 0.5; }
    .skeleton-table-row .skeleton-cell:last-child { flex: 0.7; }

    .skeleton-stats-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 16px;
      margin-bottom: 24px;
    }

    .skeleton-stat {
      background: var(--bg-card);
      border: 1px solid var(--border);
      border-radius: var(--radius);
      padding: 22px 20px;
    }
    .skeleton-stat .skeleton-icon {
      width: 40px;
      height: 40px;
      border-radius: 10px;
      margin-bottom: 16px;
    }
    .skeleton-stat .skeleton-value {
      height: 32px;
      width: 60%;
      margin-bottom: 6px;
    }
    .skeleton-stat .skeleton-label {
      height: 12px;
      width: 80%;
    }

    @media (max-width: 1100px) {
      .skeleton-stats-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 600px) {
      .skeleton-stats-grid { grid-template-columns: 1fr; }
    }

    /* ============================================================
       HOVER EFFECT INTERAKTIF
       ============================================================ */
    .card-3d {
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
      cursor: pointer;
      position: relative;
      overflow: hidden;
    }
    .card-3d:hover {
      transform: translateY(-8px) scale(1.01);
      box-shadow: 0 20px 60px rgba(0,212,255,0.15);
      border-color: rgba(0,212,255,0.3);
    }
    .card-3d::after {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: linear-gradient(135deg, rgba(0,212,255,0.05), rgba(123,47,190,0.05));
      opacity: 0;
      transition: opacity 0.4s;
      border-radius: var(--radius);
    }
    .card-3d:hover::after { opacity: 1; }

    .icon-hover {
      transition: all 0.3s;
      display: inline-block;
    }
    .icon-hover:hover {
      transform: scale(1.2) rotate(10deg);
      color: var(--accent-cyan);
    }

    .stat-card-hover {
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
      cursor: default;
      position: relative;
      overflow: hidden;
    }
    .stat-card-hover:hover {
      transform: translateY(-8px) scale(1.02);
      box-shadow: 0 20px 60px rgba(0,0,0,0.4);
    }
    .stat-card-hover .stat-icon {
      transition: all 0.4s;
    }
    .stat-card-hover:hover .stat-icon {
      transform: scale(1.1) rotate(5deg);
    }
    .stat-card-hover .stat-value {
      transition: all 0.4s;
    }
    .stat-card-hover:hover .stat-value {
      transform: scale(1.05);
    }

    /* ============================================================
       TOOLTIP INTERAKTIF
       ============================================================ */
    .tooltip-trigger {
      position: relative;
      cursor: help;
      display: inline-flex;
      align-items: center;
      gap: 4px;
    }

    .tooltip-trigger .tooltip-content {
      visibility: hidden;
      opacity: 0;
      position: absolute;
      bottom: calc(100% + 10px);
      left: 50%;
      transform: translateX(-50%) translateY(10px);
      background: var(--bg-card);
      color: var(--text-primary);
      padding: 8px 14px;
      border-radius: 8px;
      font-size: 12px;
      font-weight: 400;
      white-space: nowrap;
      border: 1px solid var(--border);
      box-shadow: 0 10px 40px var(--shadow);
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      z-index: 1000;
      pointer-events: none;
    }

    .tooltip-trigger .tooltip-content::after {
      content: '';
      position: absolute;
      top: 100%;
      left: 50%;
      transform: translateX(-50%);
      border: 6px solid transparent;
      border-top-color: var(--border);
    }

    .tooltip-trigger:hover .tooltip-content {
      visibility: visible;
      opacity: 1;
      transform: translateX(-50%) translateY(0);
    }

    .tooltip-trigger .tooltip-icon {
      font-size: 16px;
      color: var(--text-muted);
      transition: all 0.3s;
    }
    .tooltip-trigger:hover .tooltip-icon {
      color: var(--accent-cyan);
      transform: scale(1.1);
    }

    .tooltip-trigger .tooltip-content.bottom {
      bottom: auto;
      top: calc(100% + 10px);
    }
    .tooltip-trigger .tooltip-content.bottom::after {
      top: auto;
      bottom: 100%;
      border-top-color: transparent;
      border-bottom-color: var(--border);
    }

    .tooltip-trigger .tooltip-content.gradient {
      background: linear-gradient(135deg, var(--bg-card), var(--bg-hover));
      border-color: rgba(0,212,255,0.2);
    }

    @media (max-width: 640px) {
      .tooltip-trigger .tooltip-content {
        font-size: 11px;
        padding: 6px 12px;
        white-space: normal;
        max-width: 200px;
      }
    }

    /* ============================================================
       PARTICLE BACKGROUND
       ============================================================ */
    #particleCanvas {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      z-index: -1;
      pointer-events: none;
      opacity: 0.6;
    }

    body.light-mode #particleCanvas {
      opacity: 0.3;
    }

    /* ============================================================
       WIDGET CUACA
       ============================================================ */
    .weather-widget {
      background: var(--bg-card);
      border: 1px solid var(--border);
      border-radius: var(--radius);
      padding: 16px 24px;
      margin-bottom: 24px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      transition: all 0.3s;
      position: relative;
      overflow: hidden;
      min-height: 80px;
    }

    .weather-widget::before {
      content: '';
      position: absolute;
      top: -50%;
      right: -20%;
      width: 200px;
      height: 200px;
      border-radius: 50%;
      background: radial-gradient(circle, rgba(0,212,255,0.05), transparent);
    }

    .weather-content {
      display: flex;
      align-items: center;
      gap: 20px;
      width: 100%;
      position: relative;
      z-index: 1;
    }

    .weather-icon {
      font-size: 48px;
      animation: weatherPulse 3s ease-in-out infinite;
    }

    @keyframes weatherPulse {
      0%, 100% { transform: scale(1); }
      50% { transform: scale(1.05); }
    }

    .weather-info { flex: 1; }
    .weather-city {
      font-size: 14px;
      font-weight: 600;
      color: var(--text-primary);
    }
    .weather-temp {
      font-family: 'Space Grotesk', sans-serif;
      font-size: 28px;
      font-weight: 700;
      background: linear-gradient(135deg, var(--accent-cyan), var(--accent-purple));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }
    .weather-desc {
      font-size: 12px;
      color: var(--text-muted);
    }

    .weather-details {
      display: flex;
      gap: 20px;
    }
    .weather-detail {
      display: flex;
      align-items: center;
      gap: 4px;
      font-size: 13px;
      color: var(--text-dim);
    }

    .weather-loading {
      color: var(--text-muted);
      font-size: 14px;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    /* Weather effect - realistic animation */
    .weather-effect {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      pointer-events: none;
      overflow: hidden;
      border-radius: var(--radius);
      z-index: 0;
    }

    /* Rain effect */
    .weather-effect .rain-drop {
      position: absolute;
      width: 2px;
      background: rgba(0,212,255,0.3);
      animation: rainFall linear infinite;
    }

    @keyframes rainFall {
      0% { transform: translateY(-20px) rotate(15deg); opacity: 1; }
      100% { transform: translateY(calc(100% + 20px)) rotate(15deg); opacity: 0; }
    }

    /* Cloud effect */
    .weather-effect .cloud {
      position: absolute;
      font-size: 60px;
      opacity: 0.08;
      animation: cloudFloat 20s ease-in-out infinite;
    }

    @keyframes cloudFloat {
      0%, 100% { transform: translateX(-20px); }
      50% { transform: translateX(20px); }
    }

    /* Sun glow */
    .weather-effect .sun-glow {
      position: absolute;
      width: 120px;
      height: 120px;
      border-radius: 50%;
      background: radial-gradient(circle, rgba(255,200,50,0.08), transparent);
      top: -40px;
      right: -20px;
      animation: sunPulse 4s ease-in-out infinite;
    }

    @keyframes sunPulse {
      0%, 100% { transform: scale(1); opacity: 0.6; }
      50% { transform: scale(1.2); opacity: 1; }
    }

    @media (max-width: 640px) {
      .weather-content {
        flex-direction: column;
        text-align: center;
      }
      .weather-details { justify-content: center; }
      .weather-icon { font-size: 36px; }
      .weather-temp { font-size: 22px; }
    }

    /* ── MAIN CONTENT ── */
    .main-content {
      margin-left: var(--sidebar-w);
      flex: 1;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    .topbar {
      background: rgba(8,8,16,0.8);
      backdrop-filter: blur(12px);
      border-bottom: 1px solid var(--border);
      padding: 0 28px;
      height: 60px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      position: sticky;
      top: 0;
      z-index: 50;
    }
    .topbar-title {
      font-family: 'Space Grotesk', sans-serif;
      font-size: 16px;
      font-weight: 600;
      color: var(--text-primary);
    }
    .topbar-right {
      display: flex;
      align-items: center;
      gap: 14px;
    }
    .topbar-badge {
      display: flex; align-items: center; gap: 6px;
      font-size: 12px; color: var(--text-muted);
    }
    .status-dot {
      width: 7px; height: 7px;
      border-radius: 50%;
      background: var(--accent-green);
      box-shadow: 0 0 6px var(--accent-green);
      animation: pulse 2s infinite;
    }
    @keyframes pulse {
      0%, 100% { opacity: 1; }
      50% { opacity: 0.4; }
    }

    .page-body {
      padding: 28px;
      flex: 1;
    }

    /* ── DROPDOWN OVERRIDE ── */
    .dropdown-menu {
      background: var(--bg-card);
      border: 1px solid var(--border);
      border-radius: var(--radius);
      padding: 6px;
      box-shadow: 0 10px 40px rgba(0,0,0,0.5);
    }
    .dropdown-menu > li > a {
      color: var(--text-dim);
      border-radius: 8px;
      padding: 8px 14px;
      font-size: 13px;
      transition: all 0.15s;
    }
    .dropdown-menu > li > a:hover {
      background: var(--bg-hover);
      color: var(--text-primary);
    }

    /* ── CARDS ── */
    .dark-card {
      background: var(--bg-card);
      border: 1px solid var(--border);
      border-radius: var(--radius);
      padding: 24px;
      transition: border-color 0.2s;
    }
    .dark-card:hover {
      border-color: rgba(0,212,255,0.15);
    }

    /* ── TABLES ── */
    .dark-table {
      width: 100%;
      border-collapse: collapse;
    }
    .dark-table thead th {
      font-size: 11px;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.8px;
      color: var(--text-muted);
      padding: 10px 16px;
      border-bottom: 1px solid var(--border);
      background: rgba(255,255,255,0.02);
    }
    .dark-table tbody tr {
      border-bottom: 1px solid var(--border);
      transition: background 0.15s;
    }
    .dark-table tbody tr:last-child { border-bottom: none; }
    .dark-table tbody tr:hover { background: var(--bg-hover); }
    .dark-table tbody td {
      padding: 13px 16px;
      font-size: 13.5px;
      color: var(--text-dim);
      vertical-align: middle;
    }

    /* ── BADGES ── */
    .badge-selesai {
      display: inline-flex; align-items: center; gap: 5px;
      background: rgba(0,229,160,0.12);
      color: var(--accent-green);
      border: 1px solid rgba(0,229,160,0.25);
      padding: 3px 10px; border-radius: 20px;
      font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;
    }
    .badge-dicuci {
      display: inline-flex; align-items: center; gap: 5px;
      background: rgba(0,212,255,0.1);
      color: var(--accent-cyan);
      border: 1px solid rgba(0,212,255,0.2);
      padding: 3px 10px; border-radius: 20px;
      font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;
    }
    .badge-proses {
      display: inline-flex; align-items: center; gap: 5px;
      background: rgba(245,158,11,0.1);
      color: var(--accent-amber);
      border: 1px solid rgba(245,158,11,0.2);
      padding: 3px 10px; border-radius: 20px;
      font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;
    }

    /* ── BUTTONS ── */
    .btn-primary-dark {
      background: linear-gradient(135deg, var(--accent-cyan), var(--accent-purple));
      color: #fff;
      border: none;
      padding: 9px 20px;
      border-radius: 9px;
      font-size: 13px;
      font-weight: 600;
      cursor: pointer;
      transition: opacity 0.2s, box-shadow 0.2s;
      text-decoration: none;
      display: inline-flex; align-items: center; gap: 6px;
    }
    .btn-primary-dark:hover {
      opacity: 0.88;
      box-shadow: var(--glow-cyan);
      color: #fff;
      text-decoration: none;
    }
    .btn-ghost {
      background: transparent;
      color: var(--text-dim);
      border: 1px solid var(--border);
      padding: 8px 16px;
      border-radius: 9px;
      font-size: 13px;
      font-weight: 500;
      cursor: pointer;
      transition: all 0.18s;
      text-decoration: none;
      display: inline-flex; align-items: center; gap: 6px;
    }
    .btn-ghost:hover {
      background: var(--bg-hover);
      color: var(--text-primary);
      border-color: rgba(255,255,255,0.12);
      text-decoration: none;
    }
    .btn-danger-dark {
      background: rgba(239,68,68,0.1);
      color: #f87171;
      border: 1px solid rgba(239,68,68,0.2);
      padding: 7px 14px;
      border-radius: 8px;
      font-size: 12.5px;
      font-weight: 500;
      cursor: pointer;
      transition: all 0.18s;
      text-decoration: none;
      display: inline-flex; align-items: center; gap: 5px;
    }
    .btn-danger-dark:hover {
      background: rgba(239,68,68,0.2);
      color: #fca5a5;
      text-decoration: none;
    }

    /* ── FORM INPUTS ── */
    .dark-input {
      background: var(--bg-base);
      border: 1px solid var(--border);
      border-radius: 9px;
      color: var(--text-primary);
      padding: 10px 14px;
      font-size: 13.5px;
      width: 100%;
      transition: border-color 0.2s, box-shadow 0.2s;
      outline: none;
      font-family: 'Inter', sans-serif;
    }
    .dark-input:focus {
      border-color: var(--accent-cyan);
      box-shadow: 0 0 0 3px rgba(0,212,255,0.1);
    }
    .dark-input::placeholder { color: var(--text-muted); }
    .dark-label {
      font-size: 12px;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.6px;
      color: var(--text-muted);
      margin-bottom: 6px;
      display: block;
    }
    select.dark-input option { background: var(--bg-card); }

    /* Scrollbar */
    ::-webkit-scrollbar { width: 5px; }
    ::-webkit-scrollbar-track { background: transparent; }
    ::-webkit-scrollbar-thumb { background: var(--bg-hover); border-radius: 99px; }

    /* ── RESPONSIVE ── */
    @media (max-width: 768px) {
      .sidebar { transform: translateX(-100%); }
      .main-content { margin-left: 0; }
    }
    /* ── SIDEBAR FOOTER - PERBAIKAN ── */
.sidebar-footer {
  padding: 16px 12px;
  border-top: 1px solid var(--border);
  flex-shrink: 0;
}

.user-pill {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 10px 12px;
  border-radius: 10px;
  background: var(--bg-hover);
  position: relative;
  width: 100%;
  box-sizing: border-box;
}

.user-avatar {
  width: 34px;
  height: 34px;
  border-radius: 8px;
  background: linear-gradient(135deg, var(--accent-cyan), var(--accent-purple));
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 14px;
  font-weight: 700;
  color: #fff;
  flex-shrink: 0;
}

.user-info {
  flex: 1;
  min-width: 0;
  overflow: hidden;
}

.user-info .user-name {
  font-size: 13px;
  font-weight: 600;
  color: var(--text-primary);
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.user-info .user-role {
  font-size: 10px;
  color: var(--text-muted);
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

/* ── LOGOUT BUTTON ── */
.btn-logout-sidebar {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 34px;
  height: 34px;
  border-radius: 8px;
  background: rgba(239,68,68,0.1);
  border: 1px solid rgba(239,68,68,0.15);
  color: #f87171;
  text-decoration: none;
  font-size: 16px;
  transition: all 0.2s;
  flex-shrink: 0;
  position: relative;
}

.btn-logout-sidebar:hover {
  background: rgba(239,68,68,0.2);
  border-color: rgba(239,68,68,0.3);
  color: #fca5a5;
  text-decoration: none;
  transform: scale(1.05);
}

.btn-logout-sidebar .tooltip-text {
  position: absolute;
  bottom: calc(100% + 8px);
  right: 0;
  background: #1a1a2e;
  color: var(--text-primary);
  padding: 4px 10px;
  border-radius: 6px;
  font-size: 11px;
  font-weight: 500;
  white-space: nowrap;
  opacity: 0;
  pointer-events: none;
  transition: opacity 0.2s;
  border: 1px solid var(--border);
}

.btn-logout-sidebar:hover .tooltip-text {
  opacity: 1;
}
  </style>
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar">
  <div class="sidebar-brand">
    <div class="brand-icon">🧺</div>
    <div class="brand-name">CH Avenue</div>
    <div class="brand-sub">Laundry System</div>
  </div>

  <!-- Theme Toggle -->
  <div class="theme-switch-wrapper">
    <span style="font-size:14px;">🌙</span>
    <label class="theme-switch">
      <input type="checkbox" id="themeToggle">
      <span class="slider"></span>
    </label>
    <span style="font-size:14px;">☀️</span>
  </div>

  <nav class="sidebar-nav">
    <div class="nav-label">Menu</div>
    <a href="index.php" class="nav-item <?= $current_page == 'index.php' ? 'active' : '' ?>">
      <span class="nav-icon">📊</span> Dashboard
    </a>
    <a href="pelanggan.php" class="nav-item <?= $current_page == 'pelanggan.php' ? 'active' : '' ?>">
      <span class="nav-icon">🙋</span> Pelanggan
    </a>
    <a href="transaksi.php" class="nav-item <?= $current_page == 'transaksi.php' ? 'active' : '' ?>">
      <span class="nav-icon">📋</span> Transaksi
    </a>
    <a href="laporan.php" class="nav-item <?= $current_page == 'laporan.php' ? 'active' : '' ?>">
      <span class="nav-icon">📈</span> Laporan
    </a>

    <div class="nav-label" style="margin-top:8px;">Pengaturan</div>
    <a href="harga.php" class="nav-item <?= $current_page == 'harga.php' ? 'active' : '' ?>">
      <span class="nav-icon">💰</span> Harga
    </a>
    <a href="ganti_password.php" class="nav-item <?= $current_page == 'ganti_password.php' ? 'active' : '' ?>">
      <span class="nav-icon">🔑</span> Ganti Password
    </a>
  </nav>

<!-- SIDEBAR FOOTER - DIPERBAIKI -->
<div class="sidebar-footer">
  <div class="user-pill">
    <div class="user-avatar"><?= isset($_SESSION['username']) ? strtoupper(substr($_SESSION['username'], 0, 1)) : 'A' ?></div>
    <div class="user-info">
      <div class="user-name"><?= isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'Admin' ?></div>
      <div class="user-role">Administrator</div>
    </div>
    <a href="logout.php" class="btn-logout-sidebar" title="Logout">
      <span>⏻</span>
      <span class="tooltip-text">Logout</span>
    </a>
  </div>
</div>
</aside>

<!-- TOPBAR -->
<div class="main-content">
<div class="topbar">
  <div class="topbar-title">
    <?php
    $titles = [
      'index.php'           => 'Dashboard',
      'pelanggan.php'       => 'Pelanggan',
      'pelanggan_tambah.php'=> 'Tambah Pelanggan',
      'pelanggan_edit.php'  => 'Edit Pelanggan',
      'transaksi.php'       => 'Transaksi',
      'transaksi_tambah.php'=> 'Tambah Transaksi',
      'transaksi_edit.php'  => 'Edit Transaksi',
      'laporan.php'         => 'Laporan',
      'harga.php'           => 'Pengaturan Harga',
      'ganti_password.php'  => 'Ganti Password',
    ];
    echo $titles[$current_page] ?? 'Admin Panel';
    ?>
  </div>
  <div class="topbar-right">
    <div class="topbar-badge">
      <span class="status-dot"></span>
      <span>Sistem Online</span>
    </div>
    <div style="font-size:12px; color: var(--text-muted);">
      <?= date('d M Y, H:i') ?>
    </div>
      <div style="font-size:11px; color: var(--text-muted); opacity:0.7;">
    &copy; <?= date('Y') ?> CH Avenue. All Rights Reserved.
  </div>
  </div>
</div>
<div class="page-body">

<!-- PARTICLE CANVAS -->
<canvas id="particleCanvas"></canvas>