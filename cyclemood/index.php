<?php
/**
 * CycleMood - User-Friendly Mobile-First Web Interface with Account Auth
 */
require_once __DIR__ . '/db.php';
getDB();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
  <title>CycleMood — Kenali Siklusmu, Jaga Moodmu</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@500;600;700;800&family=Quicksand:wght@600;700&display=swap" rel="stylesheet" />
  <style>
    :root {
      --bg-page: #fdf5f8;
      --bg-card: #ffffff;
      --pink-50: #fff0f5;
      --pink-100: #fce4ec;
      --pink-200: #f8bbd0;
      --pink-300: #f48fb1;
      --pink-400: #ec6b98;
      --pink-500: #df5b8a;
      --matcha-50: #f1f8f3;
      --matcha-100: #e2f2e7;
      --matcha-200: #c3e4cd;
      --matcha-400: #7cb892;
      --matcha-600: #508d67;
      --text-main: #4a3542;
      --text-muted: #7f6674;
      --border-soft: #f3dce5;
      --shadow-soft: 0 10px 28px rgba(223, 91, 138, 0.10);
      --shadow-card: 0 4px 16px rgba(120, 75, 95, 0.06);
      --radius-lg: 22px;
      --radius-md: 16px;
    }

    body.theme-matcha {
      --bg-page: #f3f9f5;
      --pink-50: #edf7f0;
      --pink-100: #dcf0e2;
      --pink-200: #bfe2ca;
      --pink-300: #93cfa7;
      --pink-400: #6cb887;
      --pink-500: #559f70;
      --border-soft: #d6eadc;
      --shadow-soft: 0 10px 28px rgba(85, 159, 112, 0.12);
    }

    * { box-sizing: border-box; -webkit-tap-highlight-color: transparent; }

    body {
      margin: 0;
      padding: 0;
      font-family: 'Nunito', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
      background: linear-gradient(160deg, #fce7ef 0%, #f5f9f4 55%, #fcebf2 100%);
      color: var(--text-main);
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: flex-start;
    }

    h1, h2, h3, .font-display { font-family: 'Quicksand', 'Nunito', sans-serif; margin: 0; }

    .app-frame {
      width: 100%;
      max-width: 430px;
      min-height: 100vh;
      background: var(--bg-page);
      position: relative;
      overflow-x: hidden;
      box-shadow: 0 20px 60px rgba(95, 55, 75, 0.15);
      display: flex;
      flex-direction: column;
    }

    @media (min-width: 480px) {
      body { padding: 18px 0; }
      .app-frame {
        min-height: calc(100vh - 36px);
        max-height: 900px;
        border-radius: 34px;
        border: 4px solid #ffffff;
      }
    }

    .floral-backdrop {
      position: fixed;
      bottom: 0;
      left: 50%;
      transform: translateX(-50%);
      width: 100%;
      max-width: 430px;
      pointer-events: none;
      z-index: 0;
      opacity: 0.75;
    }

    .hidden { display: none !important; }

    .screen-full {
      flex: 1;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 24px 20px 40px;
      text-align: center;
      position: relative;
      z-index: 5;
      background: linear-gradient(180deg, #ffeaf2 0%, #fff9fb 52%, #eaf6ed 100%);
    }

    .auth-card {
      width: 100%;
      background: rgba(255, 255, 255, 0.94);
      border: 1.5px solid var(--border-soft);
      border-radius: 24px;
      padding: 18px 16px;
      box-shadow: var(--shadow-soft);
      text-align: left;
      margin-top: 14px;
    }

    .auth-mode-tabs {
      display: grid;
      grid-template-columns: 1fr 1fr;
      background: var(--pink-50);
      padding: 4px;
      border-radius: 14px;
      margin-bottom: 14px;
      gap: 4px;
    }

    .auth-mode-btn {
      border: none;
      background: transparent;
      padding: 8px;
      border-radius: 11px;
      font-family: inherit;
      font-size: 13px;
      font-weight: 800;
      color: var(--text-muted);
      cursor: pointer;
    }

    .auth-mode-btn.active {
      background: #ffffff;
      color: var(--pink-500);
      box-shadow: var(--shadow-card);
    }

    .field-group {
      margin-bottom: 11px;
    }

    .field-label {
      display: block;
      font-size: 12px;
      font-weight: 700;
      color: var(--text-main);
      margin-bottom: 4px;
    }

    .splash-logo { font-size: 32px; font-weight: 700; letter-spacing: -0.5px; margin-top: 10px; }
    .splash-logo .c-pink { color: #e56b9a; }
    .splash-logo .c-matcha { color: #67a77e; }
    .splash-tagline { margin-top: 4px; font-size: 13.5px; color: var(--text-muted); font-weight: 600; }

    .pin-dots { display: flex; gap: 16px; margin: 20px 0 22px; }
    .pin-dot {
      width: 16px; height: 16px; border-radius: 50%;
      border: 2px solid var(--pink-300); background: transparent; transition: all 0.15s ease;
    }
    .pin-dot.filled { background: var(--pink-500); border-color: var(--pink-500); transform: scale(1.1); }

    .pin-keypad { display: grid; grid-template-columns: repeat(3, 66px); gap: 12px 18px; justify-content: center; }
    .pin-key {
      width: 66px; height: 66px; border-radius: 50%;
      border: 1.5px solid var(--border-soft); background: #ffffff;
      color: var(--text-main); font-size: 21px; font-weight: 700; font-family: inherit;
      cursor: pointer; box-shadow: var(--shadow-card);
      display: flex; align-items: center; justify-content: center;
    }
    .pin-key:active { transform: scale(0.93); background: var(--pink-50); }
    .pin-key.confirm { background: var(--pink-400); color: #ffffff; border-color: var(--pink-400); }
    .pin-error { color: #d94a6c; font-size: 13px; font-weight: 700; min-height: 20px; margin-bottom: 6px; }

    @keyframes shake {
      0%, 100% { transform: translateX(0); }
      25% { transform: translateX(-8px); }
      75% { transform: translateX(8px); }
    }
    .shake { animation: shake 0.3s ease; }

    .app-shell {
      flex: 1;
      display: flex;
      flex-direction: column;
      position: relative;
      z-index: 2;
      padding-bottom: 88px;
    }

    .tab-view {
      padding: 16px 14px 24px;
      display: flex;
      flex-direction: column;
      gap: 13px;
      animation: fadeIn 0.2s ease;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(4px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .top-bar {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 8px;
      min-width: 0;
    }

    .greeting-sub {
      font-size: 11.5px;
      color: var(--text-muted);
      font-weight: 600;
      white-space: nowrap;
    }

    .greeting-name {
      font-size: 20px;
      font-weight: 700;
      color: var(--text-main);
      line-height: 1.15;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      max-width: 130px;
    }

    .header-actions {
      display: flex;
      align-items: center;
      gap: 6px;
      flex-shrink: 0;
    }

    .header-pill-btn {
      border: 1.5px solid var(--border-soft);
      background: #ffffff;
      border-radius: 99px;
      padding: 7px 10px;
      font-family: inherit;
      font-size: 11.5px;
      font-weight: 800;
      color: var(--text-main);
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 4px;
      box-shadow: var(--shadow-card);
      position: relative;
      white-space: nowrap;
    }

    .icon-btn {
      width: 36px; height: 36px; border-radius: 50%;
      border: 1.5px solid var(--border-soft); background: #ffffff;
      display: flex; align-items: center; justify-content: center;
      cursor: pointer; position: relative; box-shadow: var(--shadow-card);
      color: var(--text-main); font-size: 16px; flex-shrink: 0;
    }

    .badge-dot {
      position: absolute; top: -2px; right: -2px;
      width: 10px; height: 10px; border-radius: 50%;
      background: #ff5b84; border: 2px solid #ffffff;
    }

    .guide-card {
      background: var(--matcha-50);
      border: 1.5px solid var(--matcha-200);
      border-radius: var(--radius-md);
      padding: 13px;
      font-size: 12.5px;
      color: #2f5b40;
      line-height: 1.45;
    }
    .guide-card strong { display: block; font-size: 13.5px; margin-bottom: 4px; }

    .hero-card {
      background: linear-gradient(135deg, var(--pink-200) 0%, var(--pink-100) 100%);
      border-radius: var(--radius-lg);
      padding: 15px 16px;
      box-shadow: var(--shadow-soft);
      border: 1.5px solid rgba(255,255,255,0.85);
    }

    .hero-top {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
    }

    .hero-label { font-size: 12px; font-weight: 700; color: #6d4759; }
    .hero-main { font-size: 22px; font-weight: 800; color: var(--text-main); margin: 2px 0; line-height: 1.2; }
    .hero-date { font-size: 12px; font-weight: 600; color: #6f5261; }

    .hero-actions {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 8px;
      margin-top: 13px;
    }

    .btn-hero-primary {
      border: none;
      border-radius: 12px;
      background: var(--pink-500);
      color: #ffffff;
      font-family: inherit;
      font-size: 12px;
      font-weight: 800;
      padding: 10px 8px;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 5px;
      box-shadow: 0 4px 12px rgba(223, 91, 138, 0.25);
    }

    .btn-hero-secondary {
      border: 1.5px solid rgba(255,255,255,0.9);
      border-radius: 12px;
      background: rgba(255,255,255,0.88);
      color: var(--text-main);
      font-family: inherit;
      font-size: 12px;
      font-weight: 800;
      padding: 10px 8px;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 5px;
    }

    .stat-row { display: grid; grid-template-columns: 1fr 1fr; gap: 9px; }
    .stat-pill {
      background: var(--bg-card);
      border-radius: var(--radius-md);
      padding: 11px;
      display: flex;
      align-items: center;
      gap: 9px;
      border: 1.5px solid var(--border-soft);
      box-shadow: var(--shadow-card);
      min-width: 0;
    }
    .stat-icon {
      width: 34px; height: 34px; border-radius: 12px;
      display: flex; align-items: center; justify-content: center;
      font-size: 17px; flex-shrink: 0;
    }
    .stat-icon.pink { background: var(--pink-100); }
    .stat-icon.matcha { background: var(--matcha-100); }
    .stat-val { font-size: 14.5px; font-weight: 800; color: var(--text-main); line-height: 1.2; }
    .stat-sub { font-size: 10.5px; color: var(--text-muted); font-weight: 600; }

    .card {
      background: var(--bg-card);
      border-radius: var(--radius-lg);
      padding: 15px 14px;
      border: 1.5px solid var(--border-soft);
      box-shadow: var(--shadow-card);
    }

    .section-title { font-size: 15px; font-weight: 800; color: var(--text-main); margin-bottom: 2px; }
    .section-sub { font-size: 11.5px; color: var(--text-muted); margin-bottom: 11px; line-height: 1.35; }

    .mood-quick-row {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 8px;
      margin-bottom: 11px;
    }
    .mood-chip {
      border: 1.5px solid var(--border-soft);
      background: var(--pink-50);
      border-radius: 14px;
      padding: 7px 4px;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 4px;
      cursor: pointer;
      min-width: 0;
    }
    .mood-chip .label { font-size: 11px; font-weight: 700; color: var(--text-muted); }
    .mood-chip.active { background: var(--pink-100); border-color: var(--pink-400); }
    .mood-chip.active .label { color: var(--pink-500); font-weight: 800; }

    .note-trigger {
      width: 100%;
      border: 1.5px solid var(--border-soft);
      background: #fff9fb;
      border-radius: 12px;
      padding: 10px 12px;
      font-family: inherit;
      font-size: 12px;
      font-weight: 700;
      color: var(--pink-500);
      text-align: left;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 8px;
    }
    .note-trigger span:first-child {
      overflow: hidden;
      text-overflow: ellipsis;
      white-space: nowrap;
    }
    .note-trigger span:last-child {
      flex-shrink: 0;
      font-size: 11.5px;
    }

    .reminder-banner {
      background: linear-gradient(135deg, #ffe2ec 0%, #fff2f6 100%);
      border: 1.5px solid #f7bdd0;
      border-radius: var(--radius-md);
      padding: 12px;
      display: flex;
      align-items: center;
      gap: 8px;
      box-shadow: var(--shadow-card);
    }
    .reminder-text { flex: 1; font-size: 12px; font-weight: 700; color: #7c3b55; line-height: 1.3; }

    .btn-pill-sm {
      background: #ffffff;
      border: 1px solid #f3b5c9;
      color: #c84574;
      border-radius: 20px;
      padding: 6px 10px;
      font-size: 11px;
      font-weight: 800;
      cursor: pointer;
      white-space: nowrap;
      font-family: inherit;
    }

    .btn-snooze {
      background: transparent;
      border: none;
      color: #a97e8f;
      font-size: 18px;
      cursor: pointer;
      padding: 2px 4px;
    }

    .quick-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 8px;
      margin-top: 8px;
    }
    .habit-tile {
      border-radius: 15px;
      padding: 10px 8px;
      background: #f9f6f8;
      border: 1.5px solid var(--border-soft);
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-align: center;
      gap: 3px;
      cursor: pointer;
      min-height: 82px;
    }
    .habit-tile .h-ico { font-size: 19px; line-height: 1.1; }
    .habit-tile .h-lbl { font-size: 11.5px; font-weight: 700; color: var(--text-main); line-height: 1.25; }
    .habit-tile .h-status { font-size: 10px; font-weight: 800; color: var(--text-muted); line-height: 1.2; }
    .habit-tile.done { background: var(--matcha-100); border-color: var(--matcha-400); }
    .habit-tile.done .h-lbl, .habit-tile.done .h-status { color: var(--matcha-600); }

    .cal-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px; }
    .cal-nav-btn {
      width: 34px; height: 34px; border-radius: 50%;
      border: 1px solid var(--border-soft); background: var(--pink-50);
      color: var(--text-main); font-weight: 800; cursor: pointer;
    }
    .cal-weekdays {
      display: grid; grid-template-columns: repeat(7, 1fr);
      text-align: center; font-size: 11px; font-weight: 700;
      color: var(--text-muted); margin-bottom: 8px;
    }
    .cal-grid { display: grid; grid-template-columns: repeat(7, 1fr); gap: 6px 2px; }
    .cal-day {
      height: 36px; display: flex; flex-direction: column;
      align-items: center; justify-content: center;
      border-radius: 50%; font-size: 12.5px; font-weight: 700;
      cursor: pointer; position: relative; margin: 0 auto; width: 34px;
    }
    .cal-day.muted { color: #cbb6c0; cursor: default; }
    .cal-day.today { box-shadow: inset 0 0 0 1.5px var(--pink-500); }
    .cal-day.selected { outline: 2.5px solid #4a3542; outline-offset: 1px; }
    .cal-day.period { background: var(--pink-300); color: #ffffff; }
    .cal-day.fertile { background: var(--matcha-100); color: var(--matcha-600); border: 1.5px solid var(--matcha-400); }
    .cal-day.predicted { border: 1.5px dashed var(--pink-400); color: var(--pink-500); background: var(--pink-50); }

    .cal-log-dot {
      width: 5px; height: 5px; border-radius: 50%;
      background: #d85a88; position: absolute; bottom: 2px;
    }
    .cal-day.period .cal-log-dot { background: #ffffff; }

    .cal-legend {
      display: flex; justify-content: center; flex-wrap: wrap; gap: 12px;
      margin-top: 14px; font-size: 11px; font-weight: 700; color: var(--text-muted);
    }
    .legend-item { display: flex; align-items: center; gap: 5px; }
    .dot-swatch { width: 10px; height: 10px; border-radius: 50%; display: inline-block; }

    .day-detail-box {
      background: #ffffff;
      border: 1.5px solid var(--border-soft);
      border-radius: var(--radius-md);
      padding: 14px;
      box-shadow: var(--shadow-card);
    }

    .seg-tabs {
      display: grid; grid-template-columns: repeat(3, 1fr);
      background: #ffffff; border: 1.5px solid var(--border-soft);
      border-radius: 16px; padding: 4px; gap: 4px;
    }
    .seg-btn {
      border: none; background: transparent; border-radius: 12px;
      padding: 8px 4px; font-family: inherit; font-size: 11.5px;
      font-weight: 700; color: var(--text-muted); cursor: pointer;
    }
    .seg-btn.active { background: var(--pink-100); color: var(--pink-500); }

    .bar-row { display: flex; align-items: center; gap: 10px; margin-bottom: 10px; font-size: 13px; }
    .bar-track { flex: 1; height: 10px; background: var(--pink-50); border-radius: 99px; overflow: hidden; }
    .bar-fill { height: 100%; background: linear-gradient(90deg, var(--pink-300), var(--matcha-400)); border-radius: 99px; }

    .profile-card {
      background: linear-gradient(135deg, #ffeaf2 0%, #ffffff 100%);
      border-radius: var(--radius-lg); padding: 13px 14px;
      display: flex; align-items: center; gap: 10px;
      border: 1.5px solid var(--border-soft); box-shadow: var(--shadow-card);
    }
    .setting-list {
      background: #ffffff; border-radius: var(--radius-lg);
      border: 1.5px solid var(--border-soft); overflow: hidden; box-shadow: var(--shadow-card);
    }
    .setting-item {
      padding: 13px 14px; display: flex; align-items: center;
      justify-content: space-between; border-bottom: 1px solid #f7eaef; cursor: pointer;
      gap: 8px;
    }
    .setting-item:last-child { border-bottom: none; }
    .setting-left { display: flex; align-items: center; gap: 11px; min-width: 0; }
    .setting-ico {
      width: 34px; height: 34px; border-radius: 10px;
      background: var(--pink-50); display: flex; align-items: center;
      justify-content: center; font-size: 17px; flex-shrink: 0;
    }
    .setting-title { font-size: 13.5px; font-weight: 700; color: var(--text-main); }
    .setting-val { font-size: 11.5px; color: var(--text-muted); font-weight: 600; }

    .switch {
      width: 44px; height: 24px; border-radius: 99px;
      background: #ddd; position: relative; transition: background 0.2s; flex-shrink: 0;
    }
    .switch.on { background: var(--matcha-400); }
    .switch::after {
      content: ''; width: 18px; height: 18px; border-radius: 50%;
      background: #fff; position: absolute; top: 3px; left: 3px;
      transition: transform 0.2s; box-shadow: 0 2px 4px rgba(0,0,0,0.15);
    }
    .switch.on::after { transform: translateX(20px); }

    .bottom-nav {
      position: fixed; bottom: 0; left: 50%; transform: translateX(-50%);
      width: 100%; max-width: 430px; background: rgba(255, 255, 255, 0.96);
      backdrop-filter: blur(10px); border-top: 1.5px solid var(--border-soft);
      display: grid; grid-template-columns: repeat(4, 1fr);
      padding: 8px 6px 12px; z-index: 20;
    }
    @media (min-width: 480px) {
      .bottom-nav { border-bottom-left-radius: 30px; border-bottom-right-radius: 30px; }
    }
    .nav-btn {
      border: none; background: transparent; display: flex; flex-direction: column;
      align-items: center; gap: 3px; color: var(--text-muted);
      font-family: inherit; font-size: 11px; font-weight: 700; cursor: pointer;
    }
    .nav-btn .n-ico { font-size: 20px; }
    .nav-btn.active { color: var(--pink-500); }

    .sheet-overlay {
      position: fixed; inset: 0; background: rgba(74, 53, 66, 0.35);
      backdrop-filter: blur(3px); z-index: 50;
      display: flex; justify-content: center; align-items: flex-end;
    }
    .sheet-panel {
      width: 100%; max-width: 430px; max-height: 92vh; overflow-y: auto;
      background: var(--bg-page); border-top-left-radius: 28px; border-top-right-radius: 28px;
      padding: 20px 18px 28px; box-shadow: 0 -10px 40px rgba(0,0,0,0.15);
      animation: slideUp 0.22s ease;
    }
    @keyframes slideUp {
      from { transform: translateY(30px); opacity: 0; }
      to { transform: translateY(0); opacity: 1; }
    }
    .sheet-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px; }

    .btn-primary {
      width: 100%; border: none; border-radius: 99px;
      background: linear-gradient(135deg, var(--pink-400), var(--pink-500));
      color: #ffffff; font-family: inherit; font-size: 15px; font-weight: 800;
      padding: 13px; cursor: pointer; box-shadow: 0 6px 18px rgba(223, 91, 138, 0.3);
      margin-top: 8px;
    }
    .btn-primary:active { transform: scale(0.98); }

    .mood-grid-6 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; margin-bottom: 14px; }
    .mood-card-lg {
      background: #ffffff; border: 1.5px solid var(--border-soft); border-radius: 16px;
      padding: 12px 8px; display: flex; flex-direction: column;
      align-items: center; gap: 6px; cursor: pointer; font-weight: 700; font-size: 12.5px;
    }
    .mood-card-lg.active { background: var(--pink-100); border-color: var(--pink-400); color: var(--pink-500); }

    .chip-wrap { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 14px; }
    .pill-toggle {
      border: 1.5px solid var(--border-soft); background: #ffffff;
      border-radius: 99px; padding: 7px 14px; font-size: 12.5px;
      font-weight: 700; color: var(--text-main); cursor: pointer; font-family: inherit;
    }
    .pill-toggle.active { background: var(--pink-200); border-color: var(--pink-400); color: #6b2640; }

    .input-soft {
      width: 100%; border: 1.5px solid var(--border-soft); background: #ffffff;
      border-radius: 14px; padding: 10px 13px; font-family: inherit;
      font-size: 13px; color: var(--text-main); outline: none;
    }
    .input-soft:focus { border-color: var(--pink-400); }

    .check-row {
      display: flex; align-items: center; gap: 10px;
      padding: 10px 12px; background: #ffffff;
      border: 1.5px solid var(--border-soft); border-radius: 14px;
      margin-bottom: 8px; cursor: pointer; font-size: 13.5px; font-weight: 700;
    }
    .check-box {
      width: 22px; height: 22px; border-radius: 7px;
      border: 2px solid var(--pink-300); display: flex;
      align-items: center; justify-content: center;
      font-size: 13px; color: #ffffff; flex-shrink: 0;
    }
    .check-row.checked .check-box { background: var(--matcha-400); border-color: var(--matcha-400); }

    .cycle-row {
      display: flex; align-items: center; justify-content: space-between;
      padding: 12px 14px; background: #ffffff;
      border: 1.5px solid var(--border-soft); border-radius: 16px; margin-bottom: 8px;
    }

    .edu-box {
      background: #ffffff;
      border: 1.5px solid var(--border-soft);
      border-radius: 16px;
      padding: 13px 14px;
      margin-bottom: 10px;
      font-size: 13px;
      line-height: 1.55;
    }
    .edu-box h4 {
      margin: 0 0 6px;
      font-size: 14px;
      font-weight: 800;
      color: var(--pink-500);
    }
    .edu-box.matcha-accent {
      background: var(--matcha-50);
      border-color: var(--matcha-200);
    }
    .edu-box.matcha-accent h4 {
      color: var(--matcha-600);
    }
    .edu-list {
      margin: 6px 0 0;
      padding-left: 18px;
    }
    .edu-list li {
      margin-bottom: 4px;
    }

    .toast {
      position: fixed; top: 20px; left: 50%; transform: translateX(-50%);
      background: #4a3542; color: #ffffff; padding: 10px 18px;
      border-radius: 99px; font-size: 13px; font-weight: 700;
      z-index: 100; box-shadow: 0 8px 24px rgba(0,0,0,0.2);
    }
  </style>
</head>
<body>
  <div class="app-frame" id="app-frame">
    <div id="toast" class="toast hidden"></div>

    <svg class="floral-backdrop" viewBox="0 0 430 90" fill="none" xmlns="http://www.w3.org/2000/svg">
      <path d="M0 90 C 90 55, 160 85, 230 68 C 310 48, 370 80, 430 58 L 430 90 Z" fill="#E3F2E7" opacity="0.75"/>
      <path d="M18 88 C 12 72, 24 60, 28 72 C 32 60, 44 72, 38 88 Z" fill="#F48FB1" opacity="0.65"/>
      <path d="M365 88 C 360 72, 372 60, 376 72 C 380 60, 392 72, 386 88 Z" fill="#F48FB1" opacity="0.65"/>
    </svg>

    <!-- 1. AUTH SCREEN (DAFTAR AKUN / MASUK AKUN) -->
    <section id="screen-auth" class="screen-full">
      <img src="assets/login.jpg" alt="CycleMood" style="width:140px; max-width:55%; border-radius:22px; box-shadow:0 10px 24px rgba(223,91,138,0.16); object-fit:cover;" />
      <div class="splash-logo font-display">
        <span class="c-pink">Cycle</span><span class="c-matcha">Mood</span>
      </div>
      <div class="splash-tagline">Buat akun atau masuk untuk menyimpan catatan pribadimu ♡</div>

      <div class="auth-card">
        <div class="auth-mode-tabs">
          <button type="button" id="tab-auth-register" class="auth-mode-btn active" onclick="switchAuthMode('register')">Daftar Akun</button>
          <button type="button" id="tab-auth-login" class="auth-mode-btn" onclick="switchAuthMode('login')">Masuk</button>
        </div>

        <form id="form-register" onsubmit="handleRegister(event)">
          <div class="field-group">
            <label class="field-label" for="reg-fullname">Nama Lengkap *</label>
            <input type="text" id="reg-fullname" class="input-soft" placeholder="Contoh: Innayatu Nur Azizah" required />
          </div>
          <div class="field-group">
            <label class="field-label" for="reg-nickname">Nama Panggilan</label>
            <input type="text" id="reg-nickname" class="input-soft" placeholder="Contoh: Innay" />
          </div>
          <div class="field-group">
            <label class="field-label" for="reg-email">Email *</label>
            <input type="email" id="reg-email" class="input-soft" placeholder="nama@email.com" required />
          </div>
          <div class="field-group">
            <label class="field-label" for="reg-password">Kata Sandi (min. 6 karakter) *</label>
            <input type="password" id="reg-password" class="input-soft" minlength="6" placeholder="••••••••" required />
          </div>
          <button type="submit" class="btn-primary">Buat Akun Baru →</button>
        </form>

        <form id="form-login" class="hidden" onsubmit="handleLogin(event)">
          <div class="field-group">
            <label class="field-label" for="login-email">Email *</label>
            <input type="email" id="login-email" class="input-soft" placeholder="nama@email.com" required />
          </div>
          <div class="field-group">
            <label class="field-label" for="login-password">Kata Sandi *</label>
            <input type="password" id="login-password" class="input-soft" placeholder="••••••••" required />
          </div>
          <button type="submit" class="btn-primary">Masuk ke Akun →</button>
        </form>
      </div>
    </section>

    <!-- 2. PIN LOCK SCREEN -->
    <section id="screen-pin" class="screen-full hidden">
      <img src="assets/pin_lock_cute.jpg" alt="PIN Lock" style="width:115px; height:115px; border-radius:24px; object-fit:cover; mix-blend-mode:multiply;" />
      <h2 class="font-display" style="margin-top:10px; font-size:19px;">Kunci Privasi CycleMood</h2>
      <div style="font-size:12.5px; color:var(--text-muted); margin-top:4px;">Masukkan 4 digit PIN untuk membuka catatanmu<br/>(PIN awal: <strong id="pin-hint-code">1234</strong>)</div>
      <div class="pin-dots" id="pin-dots">
        <div class="pin-dot"></div><div class="pin-dot"></div><div class="pin-dot"></div><div class="pin-dot"></div>
      </div>
      <div class="pin-error" id="pin-error"></div>
      <div class="pin-keypad">
        <button class="pin-key" onclick="pressPin('1')">1</button>
        <button class="pin-key" onclick="pressPin('2')">2</button>
        <button class="pin-key" onclick="pressPin('3')">3</button>
        <button class="pin-key" onclick="pressPin('4')">4</button>
        <button class="pin-key" onclick="pressPin('5')">5</button>
        <button class="pin-key" onclick="pressPin('6')">6</button>
        <button class="pin-key" onclick="pressPin('7')">7</button>
        <button class="pin-key" onclick="pressPin('8')">8</button>
        <button class="pin-key" onclick="pressPin('9')">9</button>
        <button class="pin-key" onclick="backspacePin()">⌫</button>
        <button class="pin-key" onclick="pressPin('0')">0</button>
        <button class="pin-key confirm" onclick="submitPin()">✓</button>
      </div>
      <button type="button" class="btn-pill-sm" style="margin-top:18px;" onclick="logoutAccount()">Ganti Akun / Keluar</button>
    </section>

    <!-- 3. MAIN APP SHELL -->
    <main id="app-shell" class="app-shell hidden">

      <!-- VIEW: BERANDA -->
      <section id="view-home" class="tab-view">
        <div class="top-bar">
          <div style="display:flex; align-items:center; gap:9px; min-width:0;">
            <img id="home-avatar-img" src="assets/kucing.png" alt="Mascot" style="width:42px; height:42px; border-radius:50%; object-fit:cover; background:#fce4ec; border:2px solid #ffffff; box-shadow:0 4px 12px rgba(223,91,138,0.18); flex-shrink:0;" />
            <div style="min-width:0;">
              <div class="greeting-sub">Halo 💕</div>
              <div class="greeting-name font-display" id="home-nickname">Pengguna!</div>
            </div>
          </div>
          <div class="header-actions">
            <button class="header-pill-btn" onclick="openGuideSheet('siklus')" title="Panduan Siklus & Fiqih">📖 <span>Panduan</span></button>
            <button class="header-pill-btn" onclick="openChecklistSheet()">
              🔔 <span>Persiapan</span>
              <span id="bell-dot" class="badge-dot hidden"></span>
            </button>
          </div>
        </div>

        <div id="new-user-guide" class="guide-card hidden">
          <strong>👋 Selamat datang di akun barumu!</strong>
          1. Tekan tombol <b>"+ Catat Haid"</b> di bawah untuk memasukkan tanggal mulai haid terakhirmu.<br/>
          2. Pilih <b>Mood Hari Ini</b> agar aplikasi bisa menghitung prediksi jadwal & pola moodmu.
        </div>

        <div class="hero-card">
          <div class="hero-top">
            <div>
              <div class="hero-label">Perkiraan Siklus Berikutnya</div>
              <div class="hero-main font-display" id="home-countdown">Belum ada data</div>
              <div class="hero-date" id="home-next-date">Catat tanggal mulai haid dulu ya</div>
            </div>
            <img src="assets/hero_cat.jpg" alt="Kalender" style="width:62px; height:62px; object-fit:cover; border-radius:18px; border:2px solid #fff; flex-shrink:0;" />
          </div>
          <div class="hero-actions">
            <button class="btn-hero-primary" onclick="openCyclesSheet(true)">+ Catat Haid</button>
            <button class="btn-hero-secondary" onclick="openCyclesSheet(false)">📋 Riwayat Siklus</button>
          </div>
        </div>

        <div class="stat-row">
          <div class="stat-pill">
            <div class="stat-icon pink">🩸</div>
            <div>
              <div class="stat-val" id="home-cycle-day">Hari ke--</div>
              <div class="stat-sub">Siklus Saat Ini</div>
            </div>
          </div>
          <div class="stat-pill">
            <div class="stat-icon matcha">📊</div>
            <div>
              <div class="stat-val" id="home-avg-cycle">28 hari</div>
              <div class="stat-sub">Rata-rata Siklus</div>
            </div>
          </div>
        </div>

        <div class="card">
          <div class="section-title">1. Pilih Mood Hari Ini</div>
          <div class="section-sub">Ketuk salah satu ikon untuk langsung menyimpan mood hari ini</div>
          <div class="mood-quick-row" id="home-mood-row"></div>
          <button class="note-trigger" onclick="openMoodSheet()">
            <span id="home-note-preview">✏️ Tambah keluhan fisik & catatan harian...</span>
            <span>Buka Form ›</span>
          </button>
        </div>

        <div id="home-reminder-banner" class="reminder-banner hidden">
          <img src="assets/love.png" alt="Reminder" style="width:34px; height:34px; border-radius:50%; object-fit:cover; background:#fff; border:1.5px solid #f48fb1; flex-shrink:0;" />
          <div class="reminder-text" id="home-reminder-text">H-3 lagi menuju siklus berikutnya!</div>
          <button class="btn-pill-sm" onclick="openChecklistSheet()">Persiapan →</button>
          <button class="btn-snooze" onclick="snoozeReminder()" title="Tutup sementara">×</button>
        </div>

        <div class="card">
          <div style="display:flex; align-items:center; justify-content:space-between; gap:8px; margin-bottom:4px;">
            <div>
              <div class="section-title">2. Quick Check Kebiasaan Baik</div>
              <div style="font-size:11.5px; color:var(--text-muted);">Ketuk kartu yang sudah kamu lakukan hari ini</div>
            </div>
            <img src="assets/selfcare_mood.jpg" alt="Self Care" style="width:44px; height:44px; border-radius:12px; object-fit:cover; mix-blend-mode:multiply; flex-shrink:0;" />
          </div>
          <div class="quick-grid" id="home-quick-grid">
            <div class="habit-tile" data-key="hydrated" onclick="toggleQuickHabit('hydrated')">
              <div class="h-ico">💧</div>
              <div class="h-lbl">Minum air cukup</div>
              <div class="h-status">Ketuk</div>
            </div>
            <div class="habit-tile" data-key="slept_well" onclick="toggleQuickHabit('slept_well')">
              <div class="h-ico">🌙</div>
              <div class="h-lbl">Tidur cukup</div>
              <div class="h-status">Ketuk</div>
            </div>
            <div class="habit-tile" data-key="stretching" onclick="toggleQuickHabit('stretching')">
              <div class="h-ico">🧘‍♀️</div>
              <div class="h-lbl">Stretching</div>
              <div class="h-status">Ketuk</div>
            </div>
            <div class="habit-tile" data-key="me_time" onclick="toggleQuickHabit('me_time')">
              <div class="h-ico">💗</div>
              <div class="h-lbl">Me time</div>
              <div class="h-status">Ketuk</div>
            </div>
          </div>
        </div>

        <div class="card" style="background:linear-gradient(135deg, #ffffff 0%, var(--matcha-50) 100%);">
          <div style="display:flex; align-items:center; justify-content:space-between; gap:10px;">
            <div style="min-width:0;">
              <div class="section-title">🌙 Siklus, Fiqih Haid & Hal Lainnya</div>
              <div style="font-size:11.5px; color:var(--text-muted); margin-top:2px; line-height:1.35;">Fase siklus, fiqih bersuci & ibadah, serta tips self-care</div>
            </div>
            <button type="button" class="btn-pill-sm" onclick="openGuideSheet('siklus')">Buka →</button>
          </div>
        </div>
      </section>

      <!-- VIEW: KALENDER -->
      <section id="view-calendar" class="tab-view hidden">
        <div class="top-bar">
          <h2 class="font-display" style="font-size:20px;">📅 Kalender Siklus</h2>
          <button class="btn-pill-sm" onclick="openCyclesSheet(true)">+ Catat Haid</button>
        </div>

        <div class="card">
          <div class="cal-header">
            <button class="cal-nav-btn" onclick="changeMonth(-1)">‹</button>
            <div class="font-display" style="font-weight:700; font-size:16px;" id="cal-month-title">Juli 2026</div>
            <button class="cal-nav-btn" onclick="changeMonth(1)">›</button>
          </div>
          <div class="cal-weekdays">
            <div>Min</div><div>Sen</div><div>Sel</div><div>Rab</div><div>Kam</div><div>Jum</div><div>Sab</div>
          </div>
          <div class="cal-grid" id="cal-grid"></div>
          <div class="cal-legend">
            <div class="legend-item"><span class="dot-swatch" style="background:var(--pink-300)"></span>Menstruasi</div>
            <div class="legend-item"><span class="dot-swatch" style="background:var(--matcha-400)"></span>Masa Subur</div>
            <div class="legend-item"><span class="dot-swatch" style="border:1.5px dashed var(--pink-400)"></span>Prediksi</div>
          </div>
        </div>

        <div class="day-detail-box" id="cal-selected-box">
          <div style="display:flex; justify-content:space-between; align-items:center; gap:8px;">
            <div>
              <div style="font-size:12px; color:var(--text-muted); font-weight:700;">Detail Tanggal Dipilih</div>
              <div style="font-size:15px; font-weight:800;" id="cal-sel-date">Hari Ini</div>
            </div>
            <button class="btn-pill-sm" id="cal-edit-btn" onclick="openMoodSheet(selectedCalDate)">✏️ Catat / Edit</button>
          </div>
          <div style="font-size:12.5px; color:var(--text-main); margin-top:8px; line-height:1.4;" id="cal-sel-desc">
            Ketuk tanggal pada kalender untuk melihat status siklus dan catatan mood.
          </div>
        </div>

        <div class="hero-card" style="padding:14px 16px;">
          <div class="hero-top">
            <div>
              <div class="hero-label">🌟 Prediksi Menstruasi Berikutnya</div>
              <div style="font-size:15px; font-weight:800; margin-top:3px;" id="cal-pred-range">--</div>
            </div>
            <button class="btn-pill-sm" onclick="openCyclesSheet(false)">Lihat Riwayat</button>
          </div>
        </div>
      </section>

      <!-- VIEW: ANALITIK -->
      <section id="view-analytics" class="tab-view hidden">
        <div class="top-bar">
          <h2 class="font-display" style="font-size:20px;">📊 Analitik & Pola</h2>
          <div style="display:flex; align-items:center; gap:6px;">
            <button class="btn-pill-sm" onclick="copyCycleSummary()">📋 Salin</button>
            <img src="assets/tulip_cat.jpg" alt="Tulip Cat" style="width:36px; height:36px; border-radius:50%; object-fit:cover; border:1.5px solid #f8bbd0;" />
          </div>
        </div>

        <div class="seg-tabs">
          <button class="seg-btn active" onclick="switchAnalyticsTab('siklus', this)">Siklus</button>
          <button class="seg-btn" onclick="switchAnalyticsTab('mood', this)">Mood</button>
          <button class="seg-btn" onclick="switchAnalyticsTab('gejala', this)">Keluhan</button>
        </div>

        <div id="analytics-siklus" class="card">
          <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
            <div class="section-title">Riwayat Jarak Siklus</div>
            <span class="btn-pill-sm" id="ana-avg-badge">Rata-rata 28 hari</span>
          </div>
          <div id="cycle-chart-container"></div>
        </div>

        <div id="analytics-mood" class="card hidden">
          <div class="section-title" style="margin-bottom:10px;">Mood yang Sering Muncul</div>
          <div id="mood-analytics-container"></div>
        </div>

        <div id="analytics-gejala" class="card hidden">
          <div class="section-title" style="margin-bottom:10px;">Keluhan Tubuh Tercatat</div>
          <div id="symptom-analytics-container"></div>
        </div>
      </section>

      <!-- VIEW: PENGATURAN -->
      <section id="view-settings" class="tab-view hidden">
        <div class="top-bar">
          <h2 class="font-display" style="font-size:20px;">⚙️ Pengaturan</h2>
        </div>

        <div class="profile-card">
          <img id="set-avatar-img" src="assets/love.png" alt="Profil" style="width:52px; height:52px; border-radius:50%; object-fit:cover; background:#fce4ec; border:2px solid #f8bbd0; flex-shrink:0;" />
          <div style="flex:1; min-width:0; cursor:pointer;" onclick="openSettingModal('nickname')">
            <div class="font-display" style="font-size:16px; font-weight:700; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;" id="set-nickname-display">Pengguna ♡</div>
            <div style="font-size:11.5px; color:var(--text-muted); font-weight:600;" id="set-user-email">Ketuk nama untuk ubah ›</div>
          </div>
          <button type="button" class="btn-pill-sm" onclick="triggerAvatarPicker()">📷 Foto</button>
          <input type="file" id="avatar-file-input" accept="image/jpeg,image/png,image/webp,image/gif" class="hidden" onchange="uploadAvatarFile(this)" />
        </div>

        <div class="setting-list">
          <div class="setting-item" onclick="openGuideSheet('fiqih')">
            <div class="setting-left">
              <div class="setting-ico">📖</div>
              <div>
                <div class="setting-title">Panduan Siklus & Fiqih Haid</div>
                <div class="setting-val">Penjelasan fase haid, hukum fiqih, & amalan</div>
              </div>
            </div>
            <span>›</span>
          </div>

          <div class="setting-item" onclick="openSettingModal('default_cycle_length')">
            <div class="setting-left">
              <div class="setting-ico">🗓️</div>
              <div>
                <div class="setting-title">Panjang Siklus Default</div>
                <div class="setting-val" id="set-cycle-val">28 hari (dipakai jika data masih sedikit)</div>
              </div>
            </div>
            <span>›</span>
          </div>

          <div class="setting-item" onclick="openSettingModal('reminder_days_before')">
            <div class="setting-left">
              <div class="setting-ico">🔔</div>
              <div>
                <div class="setting-title">Pengingat Persiapan (H-N)</div>
                <div class="setting-val" id="set-reminder-val">3 hari sebelumnya</div>
              </div>
            </div>
            <span>›</span>
          </div>

          <div class="setting-item" onclick="togglePinSetting()">
            <div class="setting-left">
              <div class="setting-ico">🔒</div>
              <div>
                <div class="setting-title">Kunci Aplikasi dengan PIN</div>
                <div class="setting-val" id="set-pin-val">Nonaktif</div>
              </div>
            </div>
            <div class="switch" id="set-pin-switch"></div>
          </div>

          <div class="setting-item" onclick="openSettingModal('pin_code')">
            <div class="setting-left">
              <div class="setting-ico">🔑</div>
              <div>
                <div class="setting-title">Ubah Kode PIN (4 Digit)</div>
                <div class="setting-val" id="set-pin-code-preview">PIN 4 digit tersimpan aman</div>
              </div>
            </div>
            <span>›</span>
          </div>

          <div class="setting-item" onclick="toggleThemeSetting()">
            <div class="setting-left">
              <div class="setting-ico">🎨</div>
              <div>
                <div class="setting-title">Warna Tema</div>
                <div class="setting-val" id="set-theme-val">Pink Pastel</div>
              </div>
            </div>
            <span>›</span>
          </div>

          <div class="setting-item" onclick="lockAppNow()">
            <div class="setting-left">
              <div class="setting-ico">🚪</div>
              <div>
                <div class="setting-title">Kunci Layar Sekarang</div>
                <div class="setting-val">Uji tampilan layar kunci PIN</div>
              </div>
            </div>
            <span>›</span>
          </div>

          <div class="setting-item" onclick="logoutAccount()">
            <div class="setting-left">
              <div class="setting-ico">↩️</div>
              <div>
                <div class="setting-title" style="color:#c84574;">Keluar dari Akun</div>
                <div class="setting-val">Kembali ke halaman masuk / daftar akun</div>
              </div>
            </div>
            <span>›</span>
          </div>
        </div>
      </section>

      <nav class="bottom-nav">
        <button class="nav-btn active" data-tab="home" onclick="switchTab('home')">
          <span class="n-ico">🏠</span><span>Beranda</span>
        </button>
        <button class="nav-btn" data-tab="calendar" onclick="switchTab('calendar')">
          <span class="n-ico">📅</span><span>Kalender</span>
        </button>
        <button class="nav-btn" data-tab="analytics" onclick="switchTab('analytics')">
          <span class="n-ico">📊</span><span>Analitik</span>
        </button>
        <button class="nav-btn" data-tab="settings" onclick="switchTab('settings')">
          <span class="n-ico">⚙️</span><span>Pengaturan</span>
        </button>
      </nav>
    </main>

    <!-- MODAL SHEET: LAMAN SIKLUS, FIQIH & HAL LAINNYA -->
    <div id="sheet-guide" class="sheet-overlay hidden" onclick="closeOnBackdrop(event, 'sheet-guide')">
      <div class="sheet-panel">
        <div class="sheet-header">
          <button class="icon-btn" style="width:34px; height:34px; font-size:15px;" onclick="closeSheet('sheet-guide')">✕</button>
          <h3 class="font-display" style="font-size:17px;">Siklus, Fiqih & Hal Lainnya</h3>
          <span>🌙</span>
        </div>

        <div class="seg-tabs" style="margin-bottom:14px;">
          <button type="button" id="guide-tab-siklus" class="seg-btn active" onclick="switchGuideTab('siklus')">Siklus Haid</button>
          <button type="button" id="guide-tab-fiqih" class="seg-btn" onclick="switchGuideTab('fiqih')">Fiqih Islam</button>
          <button type="button" id="guide-tab-lainnya" class="seg-btn" onclick="switchGuideTab('lainnya')">Hal Lainnya</button>
        </div>

        <div id="guide-panel-siklus">
          <div class="edu-box">
            <h4>🌸 Apa Itu Siklus Menstruasi?</h4>
            Siklus menstruasi dihitung sejak <b>hari pertama haid</b> sampai <b>hari pertama haid berikutnya</b>. Rentang umum siklus pada dewasa muda sering berada di sekitar 21–35 hari, dan tiap tubuh bisa punya ritme yang sedikit berbeda dari bulan ke bulan.
          </div>
          <div class="edu-box matcha-accent">
            <h4>🌿 Fase Utama dalam Siklus</h4>
            <ul class="edu-list">
              <li><b>Fase Menstruasi:</b> Luruhnya lapisan dinding rahim disertai keluarnya darah haid; tubuh biasanya lebih butuh istirahat dan asupan hangat.</li>
              <li><b>Fase Pra-Ovulasi & Masa Subur:</b> Tubuh bersiap melepaskan sel telur; energi dan suasana hati sering terasa lebih stabil atau segar.</li>
              <li><b>Fase Luteal (Menjelang Haid):</b> Perubahan hormon bisa memicu sensitivitas emosi, lelah, pegal, atau ingin menyendiri sejenak.</li>
            </ul>
          </div>
          <div class="edu-box">
            <h4>💡 Kenapa Mencatat Itu Membantu?</h4>
            Catatan rutin membantumu mengenali pola tubuh sendiri—misalnya kapan biasanya merasa lelah atau sensitif—sehingga persiapan H-N bisa dilakukan lebih tenang.
          </div>
        </div>

        <div id="guide-panel-fiqih" class="hidden">
          <div class="edu-box">
            <h4>📖 Pengertian Haid secara Fiqih</h4>
            Dalam fiqih Islam, <b>haid</b> adalah darah alami yang keluar dari rahim perempuan sehat (bukan karena melahirkan atau penyakit/luka tertentu) pada usia baligh/memungkinkan haid.
          </div>
          <div class="edu-box matcha-accent">
            <h4>🕌 Hukum Ibadah Saat Haid</h4>
            <ul class="edu-list">
              <li><b>Shalat & Puasa Wajib:</b> Tidak wajib dikerjakan saat haid. Puasa Ramadhan yang tertinggal wajib diganti (<i>qadha</i>) di luar bulan Ramadhan, sedangkan shalat wajib tidak di-<i>qadha</i>.</li>
              <li><b>Mushaf Al-Qur'an & Thawaf:</b> Mayoritas ulama melarang menyentuh mushaf langsung tanpa penghalang serta melarang thawaf saat haid.</li>
              <li><b>Boleh Tetap Beribadah:</b> Berdzikir, berdoa, beristighfar, bershalawat, bersedekah, serta mendengarkan kajian/tilawah tetap sangat dianjurkan.</li>
            </ul>
          </div>
          <div class="edu-box">
            <h4>🚿 Tanda Suci & Mandi Wajib (Ghusl)</h4>
            Tanda suci umumnya dikenali lewat <b>keluarnya cairan putih bening (<i>qashshatul baidha'</i>)</b> atau <b>keringnya bagian dalam</b> setelah darah berhenti. Setelah suci, wajib mandi besar (<i>ghusl</i>) dengan niat bersuci dari hadats haid sebelum kembali shalat dan berpuasa.
            <div style="font-size:11.5px; color:var(--text-muted); margin-top:6px;">
              *Jika darah keluar terus-menerus di luar kebiasaan/batas haid hingga dicurigai <i>istihadhah</i>, sebaiknya konsultasikan detail waktunya kepada guru ngaji/ulama terpercaya.
            </div>
          </div>
        </div>

        <div id="guide-panel-lainnya" class="hidden">
          <div class="edu-box matcha-accent">
            <h4>🤍 Amalan Lembut Saat Berhalangan</h4>
            <ul class="edu-list">
              <li><b>Dzikir Pagi-Petang & Istighfar:</b> Menjaga hati tetap tenang meski rutinitas shalat sedang jeda.</li>
              <li><b>Doa & Sedekah Harian:</b> Tetap menyambungkan hati kepada Allah kapan saja, termasuk saat beraktivitas ringan.</li>
              <li><b>Membaca Buku / Menuntut Ilmu:</b> Mengisi waktu luang dengan ilmu yang bermanfaat tanpa membebani pikiran.</li>
            </ul>
          </div>
          <div class="edu-box">
            <h4>🍵 Self-Care Ramah Tubuh & Emosi</h4>
            <ul class="edu-list">
              <li><b>Kurangi Beban Berlebih:</b> Beri izin pada diri sendiri untuk mengatur tempo saat energi sedang turun.</li>
              <li><b>Jaga Hidrasi & Hangat:</b> Minum air cukup, pilih makanan hangat bergizi, dan kurangi kafein berlebihan bila memicu tidak nyaman.</li>
              <li><b>Jujur pada Emosi:</b> Menulis catatan singkat di <i>CycleMood</i> bisa membantu mengurai rasa cemas atau lelah tanpa menghakimi diri sendiri.</li>
            </ul>
          </div>
        </div>

        <button class="btn-primary" onclick="closeSheet('sheet-guide')">Tutup Laman ♡</button>
      </div>
    </div>

    <!-- MODAL SHEET: CATAT MOOD & DIARY -->
    <div id="sheet-mood" class="sheet-overlay hidden" onclick="closeOnBackdrop(event, 'sheet-mood')">
      <div class="sheet-panel">
        <div class="sheet-header">
          <button class="icon-btn" style="width:34px; height:34px; font-size:15px;" onclick="closeSheet('sheet-mood')">✕</button>
          <h3 class="font-display" style="font-size:18px;">Catat Mood & Keluhan</h3>
          <span style="font-size:18px;">💗</span>
        </div>

        <label style="font-size:12px; font-weight:700; color:var(--text-muted); display:block; margin-bottom:4px;">Tanggal Catatan</label>
        <div style="margin-bottom:12px;">
          <input type="date" id="mood-log-date" class="input-soft" onchange="loadMoodSheetForDate(this.value)" />
        </div>

        <div class="section-sub" style="margin-bottom:8px; font-weight:700;">1. Bagaimana perasaanmu?</div>
        <div class="mood-grid-6" id="sheet-mood-grid"></div>

        <div class="section-sub" style="margin-bottom:8px; font-weight:700;">2. Kondisi Tubuh (boleh pilih lebih dari satu)</div>
        <div class="chip-wrap" id="sheet-symptom-chips"></div>

        <div class="section-sub" style="margin-bottom:6px; font-weight:700;">3. Catatan Harian (opsional)</div>
        <textarea id="sheet-note-input" rows="2" class="input-soft" placeholder="Tulis ceritamu hari ini... ♡" style="margin-bottom:14px;"></textarea>

        <div class="section-sub" style="margin-bottom:8px; font-weight:700;">4. Checklist Self-Care</div>
        <div id="sheet-habits-list">
          <div class="check-row" data-habit="hydrated" onclick="toggleSheetHabit(this)">
            <div class="check-box">✓</div><span>💧 Minum air cukup</span>
          </div>
          <div class="check-row" data-habit="slept_well" onclick="toggleSheetHabit(this)">
            <div class="check-box">✓</div><span>🌙 Tidur cukup</span>
          </div>
          <div class="check-row" data-habit="stretching" onclick="toggleSheetHabit(this)">
            <div class="check-box">✓</div><span>🧘‍♀️ Stretching / jalan santai</span>
          </div>
          <div class="check-row" data-habit="me_time" onclick="toggleSheetHabit(this)">
            <div class="check-box">✓</div><span>💗 Me time</span>
          </div>
        </div>

        <button class="btn-primary" onclick="saveMoodSheet()">Simpan Catatan ♡</button>
      </div>
    </div>

    <!-- MODAL SHEET: PREP CHECKLIST H-N -->
    <div id="sheet-checklist" class="sheet-overlay hidden" onclick="closeOnBackdrop(event, 'sheet-checklist')">
      <div class="sheet-panel">
        <div class="sheet-header">
          <button class="icon-btn" style="width:34px; height:34px; font-size:15px;" onclick="closeSheet('sheet-checklist')">✕</button>
          <h3 class="font-display" style="font-size:18px;">Checklist Persiapan Haid</h3>
          <span style="font-size:13px; font-weight:800; color:var(--pink-500);" id="checklist-counter">0 / 3</span>
        </div>

        <div class="hero-card" style="margin-bottom:14px; padding:14px 16px;">
          <div class="hero-top">
            <img src="assets/kucing.png" alt="Persiapan Siklus" style="width:56px; height:56px; border-radius:16px; object-fit:cover; background:#fff; flex-shrink:0; border:1.5px solid #f8bbd0;" />
            <div>
              <div style="font-weight:800; font-size:15px;" id="checklist-banner-title">🔔 Persiapan Siklus</div>
              <div style="font-size:12.5px; color:#6d4759; margin-top:2px;">Centang barang atau persiapan yang sudah siap menjelang jadwal haidmu:</div>
            </div>
          </div>
        </div>

        <div style="display:flex; gap:8px; margin-bottom:12px;">
          <input type="text" id="new-prep-input" class="input-soft" placeholder="Tambah barang persiapan sendiri..." />
          <button type="button" class="btn-pill-sm" style="padding:0 14px; border-radius:14px;" onclick="addPrepItem()">+ Tambah</button>
        </div>

        <div id="checklist-items-container"></div>

        <button class="btn-primary" onclick="markAllReady()">Tandai Semua Sudah Siap ✓</button>
      </div>
    </div>

    <!-- MODAL SHEET: RIWAYAT & CATAT SIKLUS -->
    <div id="sheet-cycles" class="sheet-overlay hidden" onclick="closeOnBackdrop(event, 'sheet-cycles')">
      <div class="sheet-panel">
        <div class="sheet-header">
          <button class="icon-btn" style="width:34px; height:34px; font-size:15px;" onclick="closeSheet('sheet-cycles')">✕</button>
          <h3 class="font-display" style="font-size:18px;">Catat & Riwayat Haid</h3>
          <span>🩸</span>
        </div>

        <div class="card" id="cycle-form-card" style="margin-bottom:14px; background:var(--pink-50);">
          <div class="section-title" style="margin-bottom:4px;">+ Catat Tanggal Haid Baru</div>
          <div style="font-size:12px; color:var(--text-muted); margin-bottom:10px;">Isi tanggal hari pertama haid. Tanggal selesai boleh dikosongkan dulu.</div>
          <div style="display:grid; grid-template-columns:1fr 1fr; gap:8px; margin-bottom:10px;">
            <div>
              <label style="font-size:11px; font-weight:700; color:var(--text-main);">Tanggal Mulai *</label>
              <input type="date" id="cycle-start-input" class="input-soft" />
            </div>
            <div>
              <label style="font-size:11px; font-weight:700; color:var(--text-main);">Tanggal Selesai (Opsional)</label>
              <input type="date" id="cycle-end-input" class="input-soft" />
            </div>
          </div>
          <button class="btn-primary" style="margin-top:0; padding:11px;" onclick="addCycle()">Simpan Tanggal Haid ♡</button>
        </div>

        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
          <div class="section-title">Riwayat Siklus Sebelumnya</div>
          <span class="btn-pill-sm" id="cycles-avg-display">Rata-rata 28 hari</span>
        </div>
        <div id="cycles-list-container"></div>

        <div id="cycles-insight" class="reminder-banner" style="margin-top:12px;">
          <span>💡</span>
          <span class="reminder-text" id="cycles-insight-text">Polamu cenderung stabil ♡</span>
        </div>
      </div>
    </div>

    <!-- MODAL SHEET: EDIT SETTING -->
    <div id="sheet-setting" class="sheet-overlay hidden" onclick="closeOnBackdrop(event, 'sheet-setting')">
      <div class="sheet-panel">
        <div class="sheet-header">
          <button class="icon-btn" style="width:34px; height:34px; font-size:15px;" onclick="closeSheet('sheet-setting')">✕</button>
          <h3 class="font-display" style="font-size:18px;" id="setting-modal-title">Ubah Pengaturan</h3>
          <span>⚙️</span>
        </div>
        <div id="setting-modal-body"></div>
        <button class="btn-primary" onclick="saveSettingModal()">Simpan Perubahan ♡</button>
      </div>
    </div>
  </div>

  <script>
    const MOODS = [
      { key: 'Senang', img: 'assets/mood_senang.jpg' },
      { key: 'Tenang', img: 'assets/mood_tenang.jpg' },
      { key: 'Biasa', img: 'assets/mood_biasa.jpg' },
      { key: 'Cemas', img: 'assets/mood_cemas.jpg' },
      { key: 'Sedih', img: 'assets/mood_sedih.jpg' },
      { key: 'Marah', img: 'assets/mood_marah.jpg' }
    ];
    const SYMPTOMS = ['Kram Perut', 'Pusing', 'Lelah', 'Aliran Darah', 'Lainnya...'];
    const MONTHS_ID = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    const MONTHS_SHORT = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];

    let state = { user: {}, summary: {}, cycles: [], logs: [], checklist: [], settings: {} };
    let pinBuffer = '';
    let calYear = new Date().getFullYear();
    let calMonth = new Date().getMonth();
    let selectedCalDate = null;
    let selectedSheetMood = '';
    let selectedSheetSymptoms = new Set();
    let activeSettingKey = null;

    async function apiCall(action, payload = null) {
      const opts = payload
        ? { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ action, ...payload }) }
        : { method: 'GET' };
      const res = await fetch(`api.php?action=${encodeURIComponent(action)}`, opts);
      const data = await res.json();
      if (!res.ok || data.ok === false) {
        if (data.unauthenticated) {
          showAuthScreen();
        }
        throw new Error(data.message || 'Gagal memproses permintaan');
      }
      return data;
    }

    function showToast(msg) {
      const el = document.getElementById('toast');
      el.textContent = msg;
      el.classList.remove('hidden');
      clearTimeout(window._toastTimer);
      window._toastTimer = setTimeout(() => el.classList.add('hidden'), 2400);
    }

    function formatDateId(iso) {
      if (!iso) return '--';
      const [y, m, d] = iso.split('-').map(Number);
      return `${d} ${MONTHS_SHORT[m - 1]} ${y}`;
    }

    function switchAuthMode(mode) {
      const isReg = mode === 'register';
      document.getElementById('tab-auth-register').classList.toggle('active', isReg);
      document.getElementById('tab-auth-login').classList.toggle('active', !isReg);
      document.getElementById('form-register').classList.toggle('hidden', !isReg);
      document.getElementById('form-login').classList.toggle('hidden', isReg);
    }

    function showAuthScreen() {
      document.body.classList.remove('theme-matcha');
      document.getElementById('app-shell').classList.add('hidden');
      document.getElementById('screen-pin').classList.add('hidden');
      document.getElementById('screen-auth').classList.remove('hidden');
    }

    function enterAuthenticatedApp(data) {
      applyState(data);
      selectedCalDate = state.summary.today;
      renderCalendarDetail(selectedCalDate);
      document.getElementById('screen-auth').classList.add('hidden');

      if (Number(state.settings.pin_enabled) === 1) {
        pinBuffer = '';
        renderPinDots();
        document.getElementById('screen-pin').classList.remove('hidden');
        document.getElementById('app-shell').classList.add('hidden');
      } else {
        document.getElementById('screen-pin').classList.add('hidden');
        document.getElementById('app-shell').classList.remove('hidden');
      }
    }

    async function bootApp() {
      try {
        const res = await fetch('api.php?action=check_session');
        const data = await res.json();
        if (data && data.authenticated) {
          enterAuthenticatedApp(data);
        } else {
          showAuthScreen();
        }
      } catch (err) {
        showAuthScreen();
        showToast(err.message);
      }
    }

    async function handleRegister(e) {
      e.preventDefault();
      const payload = {
        full_name: document.getElementById('reg-fullname').value.trim(),
        nickname: document.getElementById('reg-nickname').value.trim(),
        email: document.getElementById('reg-email').value.trim(),
        password: document.getElementById('reg-password').value,
      };
      try {
        const data = await apiCall('register', payload);
        document.getElementById('form-register').reset();
        showToast('Akun berhasil dibuat! Selamat datang ♡');
        enterAuthenticatedApp(data);
      } catch (err) {
        showToast(err.message);
      }
    }

    async function handleLogin(e) {
      e.preventDefault();
      const payload = {
        email: document.getElementById('login-email').value.trim(),
        password: document.getElementById('login-password').value,
      };
      try {
        const data = await apiCall('login', payload);
        document.getElementById('form-login').reset();
        showToast('Berhasil masuk ♡');
        enterAuthenticatedApp(data);
      } catch (err) {
        showToast(err.message);
      }
    }

    async function logoutAccount() {
      try {
        await apiCall('logout', {});
      } catch (_) {}
      state = { user: {}, summary: {}, cycles: [], logs: [], checklist: [], settings: {} };
      showAuthScreen();
      switchAuthMode('login');
      showToast('Kamu sudah keluar dari akun');
    }

    function pressPin(digit) {
      if (pinBuffer.length >= 4) return;
      pinBuffer += digit;
      renderPinDots();
      if (pinBuffer.length === 4) setTimeout(submitPin, 120);
    }

    function backspacePin() {
      pinBuffer = pinBuffer.slice(0, -1);
      document.getElementById('pin-error').textContent = '';
      renderPinDots();
    }

    function renderPinDots() {
      document.querySelectorAll('#pin-dots .pin-dot').forEach((d, idx) => d.classList.toggle('filled', idx < pinBuffer.length));
    }

    async function submitPin() {
      try {
        await apiCall('verify_pin', { pin: pinBuffer });
        document.getElementById('pin-error').textContent = '';
        document.getElementById('screen-pin').classList.add('hidden');
        document.getElementById('app-shell').classList.remove('hidden');
      } catch (err) {
        document.getElementById('pin-error').textContent = err.message;
        const dotsEl = document.getElementById('pin-dots');
        dotsEl.classList.add('shake');
        setTimeout(() => dotsEl.classList.remove('shake'), 350);
        pinBuffer = '';
        renderPinDots();
      }
    }

    function lockAppNow() {
      if (Number(state.settings.pin_enabled) !== 1) {
        showToast('Aktifkan "Kunci Aplikasi dengan PIN" dulu di atas');
        return;
      }
      pinBuffer = '';
      renderPinDots();
      document.getElementById('app-shell').classList.add('hidden');
      document.getElementById('screen-pin').classList.remove('hidden');
    }

    function applyState(data) {
      state = {
        user: data.user || {},
        summary: data.summary || {},
        cycles: data.cycles || [],
        logs: data.logs || [],
        checklist: data.checklist || [],
        settings: data.settings || {}
      };
      document.body.classList.toggle('theme-matcha', state.settings.theme_name === 'matcha');
      renderHome();
      renderCalendar();
      if (selectedCalDate) renderCalendarDetail(selectedCalDate);
      renderAnalytics();
      renderSettings();
      renderChecklistSheet();
      renderCyclesSheet();
    }

    function getLogByDate(dateStr) {
      return state.logs.find(l => l.log_date === dateStr) || null;
    }

    function renderHome() {
      const s = state.summary;
      const st = state.settings;
      const nick = st.nickname || state.user.nickname || 'Pengguna';
      document.getElementById('home-nickname').textContent = `${nick}!`;
      document.getElementById('home-avatar-img').src = st.avatar_path ? st.avatar_path : 'assets/kucing.png';
      document.getElementById('new-user-guide').classList.toggle('hidden', state.cycles.length > 0);

      if (s.days_until_next !== null && s.days_until_next !== undefined) {
        if (s.days_until_next > 0) {
          document.getElementById('home-countdown').textContent = `Dalam ${s.days_until_next} hari`;
        } else if (s.days_until_next === 0) {
          document.getElementById('home-countdown').textContent = 'Hari ini perkiraan mulai!';
        } else {
          document.getElementById('home-countdown').textContent = `Terlambat ${Math.abs(s.days_until_next)} hari`;
        }
        document.getElementById('home-next-date').textContent = `Perkiraan mulai: ${formatDateId(s.next_predicted_date)}`;
        document.getElementById('home-cycle-day').textContent = `Hari ke-${s.current_cycle_day || 1}`;
      } else {
        document.getElementById('home-countdown').textContent = 'Belum ada data haid';
        document.getElementById('home-next-date').textContent = 'Tekan "+ Catat Haid" di bawah untuk mulai';
        document.getElementById('home-cycle-day').textContent = 'Hari ke--';
      }

      document.getElementById('home-avg-cycle').textContent = `${s.average_cycle_length || st.default_cycle_length || 28} hari`;

      const todayLog = getLogByDate(s.today);
      const moodRow = document.getElementById('home-mood-row');
      moodRow.innerHTML = MOODS.map(m => `
        <button class="mood-chip ${todayLog && todayLog.mood === m.key ? 'active' : ''}" onclick="quickSaveMood('${m.key}')">
          <img src="${m.img}" alt="${m.key}" style="width:38px; height:38px; border-radius:11px; object-fit:cover; background:#fff;" />
          <span class="label">${m.key}</span>
        </button>
      `).join('');

      document.getElementById('home-note-preview').textContent = todayLog && (todayLog.note || todayLog.physical_condition)
        ? `📝 ${[todayLog.physical_condition, todayLog.note].filter(Boolean).join(' • ')}`
        : '✏️ Tambah keluhan fisik & catatan harian...';

      document.querySelectorAll('#home-quick-grid .habit-tile').forEach(tile => {
        const k = tile.dataset.key;
        const isDone = !!(todayLog && Number(todayLog[k]) === 1);
        tile.classList.toggle('done', isDone);
        tile.querySelector('.h-status').textContent = isDone ? 'Selesai ✓' : 'Ketuk';
      });

      const snoozed = sessionStorage.getItem('cyclemood_snoozed') === s.today;
      const showBanner = Boolean(s.is_reminder_active) && !snoozed;
      document.getElementById('home-reminder-banner').classList.toggle('hidden', !showBanner);
      document.getElementById('bell-dot').classList.toggle('hidden', !s.is_reminder_active);
      if (s.days_until_next !== null) {
        const hLabel = s.days_until_next === 0 ? 'Hari H!' : `H-${s.days_until_next}`;
        document.getElementById('home-reminder-text').textContent = `${hLabel} lagi menuju perkiraan haid!`;
      }
    }

    async function quickSaveMood(moodKey) {
      try {
        const data = await apiCall('save_log', { log_date: state.summary.today, mood: moodKey });
        applyState(data);
        showToast(`Mood "${moodKey}" tersimpan ♡`);
      } catch (err) {
        showToast(err.message);
      }
    }

    async function toggleQuickHabit(habitKey) {
      const todayLog = getLogByDate(state.summary.today);
      const nextVal = (todayLog && Number(todayLog[habitKey]) === 1) ? 0 : 1;
      try {
        const data = await apiCall('save_log', { log_date: state.summary.today, [habitKey]: nextVal });
        applyState(data);
      } catch (err) {
        showToast(err.message);
      }
    }

    function snoozeReminder() {
      sessionStorage.setItem('cyclemood_snoozed', state.summary.today);
      document.getElementById('home-reminder-banner').classList.add('hidden');
      showToast('Pengingat ditutup sementara hari ini');
    }

    function openGuideSheet(initialTab = 'siklus') {
      switchGuideTab(initialTab);
      document.getElementById('sheet-guide').classList.remove('hidden');
    }

    function switchGuideTab(tabName) {
      ['siklus', 'fiqih', 'lainnya'].forEach(key => {
        document.getElementById(`guide-tab-${key}`).classList.toggle('active', key === tabName);
        document.getElementById(`guide-panel-${key}`).classList.toggle('hidden', key !== tabName);
      });
    }

    function changeMonth(delta) {
      calMonth += delta;
      if (calMonth < 0) { calMonth = 11; calYear--; }
      if (calMonth > 11) { calMonth = 0; calYear++; }
      renderCalendar();
    }

    function getDateStatusSets() {
      const s = state.summary;
      const periodDates = new Set();
      state.cycles.forEach(c => {
        const start = new Date(c.start_date + 'T00:00:00');
        const end = c.end_date ? new Date(c.end_date + 'T00:00:00') : new Date(start.getTime() + 4 * 86400000);
        for (let d = new Date(start); d <= end; d.setDate(d.getDate() + 1)) {
          periodDates.add(d.toISOString().slice(0, 10));
        }
      });

      const predictedDates = new Set();
      if (s.next_predicted_date && s.next_predicted_end) {
        const pStart = new Date(s.next_predicted_date + 'T00:00:00');
        const pEnd = new Date(s.next_predicted_end + 'T00:00:00');
        for (let d = new Date(pStart); d <= pEnd; d.setDate(d.getDate() + 1)) {
          predictedDates.add(d.toISOString().slice(0, 10));
        }
      }

      const fertileDates = new Set();
      if (s.fertile_window_start && s.fertile_window_end) {
        const fStart = new Date(s.fertile_window_start + 'T00:00:00');
        const fEnd = new Date(s.fertile_window_end + 'T00:00:00');
        for (let d = new Date(fStart); d <= fEnd; d.setDate(d.getDate() + 1)) {
          fertileDates.add(d.toISOString().slice(0, 10));
        }
      }
      return { periodDates, predictedDates, fertileDates };
    }

    function renderCalendar() {
      document.getElementById('cal-month-title').textContent = `${MONTHS_ID[calMonth]} ${calYear}`;
      const grid = document.getElementById('cal-grid');
      const firstDay = new Date(calYear, calMonth, 1).getDay();
      const daysInMonth = new Date(calYear, calMonth + 1, 0).getDate();
      const s = state.summary;
      const { periodDates, predictedDates, fertileDates } = getDateStatusSets();
      const logDates = new Set(state.logs.map(l => l.log_date));

      let html = '';
      for (let i = 0; i < firstDay; i++) html += `<div class="cal-day muted"></div>`;

      for (let day = 1; day <= daysInMonth; day++) {
        const mm = String(calMonth + 1).padStart(2, '0');
        const dd = String(day).padStart(2, '0');
        const iso = `${calYear}-${mm}-${dd}`;
        let cls = 'cal-day';
        if (iso === s.today) cls += ' today';
        if (iso === selectedCalDate) cls += ' selected';
        if (periodDates.has(iso)) cls += ' period';
        else if (predictedDates.has(iso)) cls += ' predicted';
        else if (fertileDates.has(iso)) cls += ' fertile';

        const dot = logDates.has(iso) ? '<span class="cal-log-dot"></span>' : '';
        html += `<div class="${cls}" onclick="selectCalendarDate('${iso}')">${day}${dot}</div>`;
      }
      grid.innerHTML = html;

      document.getElementById('cal-pred-range').textContent = s.next_predicted_date
        ? `${formatDateId(s.next_predicted_date)} – ${formatDateId(s.next_predicted_end)}`
        : 'Belum ada data (catat haid terlebih dahulu)';
    }

    function selectCalendarDate(iso) {
      selectedCalDate = iso;
      renderCalendar();
      renderCalendarDetail(iso);
    }

    function renderCalendarDetail(iso) {
      if (!iso) return;
      const { periodDates, predictedDates, fertileDates } = getDateStatusSets();
      const log = getLogByDate(iso);

      document.getElementById('cal-sel-date').textContent = formatDateId(iso) + (iso === state.summary.today ? ' (Hari Ini)' : '');

      const tags = [];
      if (periodDates.has(iso)) tags.push('🩸 Hari Menstruasi');
      else if (predictedDates.has(iso)) tags.push('🌸 Perkiraan Menstruasi');
      else if (fertileDates.has(iso)) tags.push('🌿 Perkiraan Masa Subur');
      else tags.push('Hari biasa');

      const logLines = [];
      if (log && log.mood) logLines.push(`Mood: <b>${log.mood}</b>`);
      if (log && log.physical_condition) logLines.push(`Kondisi: ${log.physical_condition}`);
      if (log && log.note) logLines.push(`Catatan: "${log.note}"`);

      document.getElementById('cal-sel-desc').innerHTML =
        `Status: <b>${tags.join(', ')}</b><br/>` +
        (logLines.length ? logLines.join(' • ') : '<span style="color:var(--text-muted);">Belum ada catatan mood pada tanggal ini.</span>');
    }

    function switchAnalyticsTab(tab, btn) {
      document.querySelectorAll('.seg-btn').forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      ['siklus', 'mood', 'gejala'].forEach(t => {
        document.getElementById(`analytics-${t}`).classList.toggle('hidden', t !== tab);
      });
    }

    function renderAnalytics() {
      const s = state.summary;
      document.getElementById('ana-avg-badge').textContent = `Rata-rata ${s.average_cycle_length || 28} hari`;

      const trend = s.cycle_trend || [];
      const chartEl = document.getElementById('cycle-chart-container');
      if (trend.length === 0) {
        chartEl.innerHTML = '<div style="font-size:13px; color:var(--text-muted); padding:12px 0;">Grafik akan muncul otomatis setelah kamu mencatat minimal <b>2 tanggal mulai haid</b>.</div>';
      } else {
        const w = 320, h = 130, pad = 28;
        const vals = trend.map(t => t.cycle_length);
        const minV = Math.min(...vals) - 2;
        const maxV = Math.max(...vals) + 2;
        const span = Math.max(1, maxV - minV);
        const pts = trend.map((t, i) => {
          const x = trend.length === 1 ? w / 2 : pad + (i * (w - 2 * pad) / (trend.length - 1));
          const y = h - pad - ((t.cycle_length - minV) / span) * (h - 2 * pad);
          return { x, y, ...t };
        });
        const poly = pts.map(p => `${p.x},${p.y}`).join(' ');
        chartEl.innerHTML = `
          <svg viewBox="0 0 ${w} ${h}" style="width:100%; height:auto;">
            <polyline fill="none" stroke="#7cb892" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" points="${poly}" />
            ${pts.map(p => `
              <circle cx="${p.x}" cy="${p.y}" r="5" fill="#e56b9a" stroke="#ffffff" stroke-width="2" />
              <text x="${p.x}" y="${p.y - 10}" text-anchor="middle" font-size="11" font-weight="700" fill="#4a3542">${p.cycle_length}h</text>
              <text x="${p.x}" y="${h - 6}" text-anchor="middle" font-size="11" fill="#8e7482">${p.label}</text>
            `).join('')}
          </svg>`;
      }

      const moodEl = document.getElementById('mood-analytics-container');
      const totalMoods = s.total_moods || 0;
      if (totalMoods === 0) {
        moodEl.innerHTML = '<div style="font-size:13px; color:var(--text-muted);">Belum ada data mood. Pilih mood di halaman Beranda untuk mulai melihat statistik.</div>';
      } else {
        const topMoodObj = MOODS.find(m => m.key === s.top_mood) || MOODS[0];
        let rowsHtml = Object.entries(s.mood_counts || {}).map(([k, v]) => {
          const pct = Math.round((v / totalMoods) * 100);
          const mObj = MOODS.find(m => m.key === k) || MOODS[0];
          return `<div class="bar-row"><img src="${mObj.img}" alt="${k}" style="width:26px; height:26px; border-radius:8px; object-fit:cover;" /><span style="width:60px; font-weight:700;">${k}</span><div class="bar-track"><div class="bar-fill" style="width:${pct}%"></div></div><span style="width:36px; text-align:right; font-weight:700;">${pct}%</span></div>`;
        }).join('');
        moodEl.innerHTML = `
          <div style="display:flex; align-items:center; gap:12px; margin-bottom:14px; background:var(--pink-50); padding:12px; border-radius:16px;">
            <img src="${topMoodObj.img}" alt="${s.top_mood}" style="width:52px; height:52px; border-radius:16px; object-fit:cover; background:#fff; border:1.5px solid #f8bbd0;" />
            <div>
              <div style="font-weight:800; font-size:15px;">Dominan: ${s.top_mood} (${s.top_mood_pct}%)</div>
              <div style="font-size:12px; color:var(--text-muted);">Dari total ${totalMoods} hari tercatat</div>
            </div>
          </div>
          ${rowsHtml}`;
      }

      const symEl = document.getElementById('symptom-analytics-container');
      const symEntries = Object.entries(s.symptom_counts || {});
      if (symEntries.length === 0) {
        symEl.innerHTML = '<div style="font-size:13px; color:var(--text-muted);">Belum ada keluhan fisik yang dicatat.</div>';
      } else {
        const maxSym = Math.max(...symEntries.map(([, v]) => v));
        symEl.innerHTML = symEntries.map(([k, v]) => {
          const pct = Math.round((v / maxSym) * 100);
          return `<div class="bar-row"><span style="width:95px; font-weight:700;">${k}</span><div class="bar-track"><div class="bar-fill" style="width:${pct}%"></div></div><span style="width:28px; text-align:right; font-weight:700;">${v}x</span></div>`;
        }).join('');
      }
    }

    async function copyCycleSummary() {
      const s = state.summary;
      const st = state.settings;
      const nick = st.nickname || state.user.nickname || 'Pengguna';
      const recentCycles = state.cycles.slice(0, 3).map(c =>
        `- ${formatDateId(c.start_date)}${c.end_date ? ' s/d ' + formatDateId(c.end_date) : ''} (${c.cycle_length ? c.cycle_length + ' hari' : 'Awal'})`
      ).join('\n');

      const reportText = [
        `🌸 Ringkasan CycleMood — ${nick}`,
        `• Rata-rata Siklus: ${s.average_cycle_length || st.default_cycle_length || 28} hari`,
        `• Perkiraan Haid Berikutnya: ${s.next_predicted_date ? formatDateId(s.next_predicted_date) : 'Belum ada data'}`,
        `• Mood Terbanyak: ${s.top_mood ? `${s.top_mood} (${s.top_mood_pct}%)` : 'Belum tercatat'}`,
        `• Riwayat Terakhir:\n${recentCycles || '- Belum ada riwayat'}`
      ].join('\n');

      try {
        await navigator.clipboard.writeText(reportText);
        showToast('Ringkasan siklus disalin ke clipboard 📋♡');
      } catch (_) {
        prompt('Salin ringkasan berikut:', reportText);
      }
    }

    function renderSettings() {
      const st = state.settings;
      const nick = st.nickname || state.user.nickname || 'Pengguna';
      const avatarSrc = st.avatar_path ? st.avatar_path : 'assets/love.png';
      document.getElementById('set-avatar-img').src = avatarSrc;
      document.getElementById('set-nickname-display').textContent = `${nick} ♡`;
      document.getElementById('set-user-email').textContent = state.user.email ? `${state.user.email} • Ubah nama ›` : 'Ketuk nama untuk ubah ›';
      document.getElementById('set-cycle-val').textContent = `${st.default_cycle_length || 28} hari`;
      document.getElementById('set-reminder-val').textContent = `${st.reminder_days_before || 3} hari sebelum perkiraan haid`;
      const pinOn = Number(st.pin_enabled) === 1;
      document.getElementById('set-pin-val').textContent = pinOn ? 'Aktif (diminta saat buka aplikasi)' : 'Nonaktif';
      document.getElementById('set-pin-switch').classList.toggle('on', pinOn);
      document.getElementById('set-pin-code-preview').textContent = 'PIN 4 digit tersimpan aman';
      document.getElementById('pin-hint-code').textContent = '1234';
      document.getElementById('set-theme-val').textContent = st.theme_name === 'matcha' ? 'Matcha Green' : 'Pink Pastel';
    }

    function triggerAvatarPicker() {
      document.getElementById('avatar-file-input').click();
    }

    async function uploadAvatarFile(input) {
      const file = input.files && input.files[0];
      if (!file) return;

      const formData = new FormData();
      formData.append('action', 'upload_avatar');
      formData.append('avatar', file);

      try {
        const res = await fetch('api.php?action=upload_avatar', {
          method: 'POST',
          body: formData
        });
        const data = await res.json();
        if (!res.ok || data.ok === false) {
          throw new Error(data.message || 'Gagal mengganti foto profil');
        }
        applyState(data);
        showToast('Foto profil berhasil diperbarui ♡');
      } catch (err) {
        showToast(err.message);
      } finally {
        input.value = '';
      }
    }

    async function togglePinSetting() {
      const next = Number(state.settings.pin_enabled) === 1 ? 0 : 1;
      try {
        const data = await apiCall('update_settings', { pin_enabled: next });
        applyState(data);
        showToast(next === 1 ? 'Kunci PIN diaktifkan 🔒' : 'Kunci PIN dimatikan');
      } catch (err) {
        showToast(err.message);
      }
    }

    async function toggleThemeSetting() {
      const next = state.settings.theme_name === 'matcha' ? 'pink' : 'matcha';
      const data = await apiCall('update_settings', { theme_name: next });
      applyState(data);
      showToast(`Tema diubah ke ${next === 'matcha' ? 'Matcha Green' : 'Pink Pastel'}`);
    }

    function openSettingModal(key) {
      activeSettingKey = key;
      const body = document.getElementById('setting-modal-body');
      const title = document.getElementById('setting-modal-title');
      const st = state.settings;

      if (key === 'nickname') {
        title.textContent = 'Ubah Nama Panggilan';
        body.innerHTML = `<input id="setting-input" type="text" class="input-soft" value="${st.nickname || ''}" placeholder="Masukkan nama panggilan" />`;
      } else if (key === 'default_cycle_length') {
        title.textContent = 'Panjang Siklus Default (Hari)';
        body.innerHTML = `<input id="setting-input" type="number" min="15" max="60" class="input-soft" value="${st.default_cycle_length || 28}" />`;
      } else if (key === 'reminder_days_before') {
        title.textContent = 'Pengingat H-N (Hari Sebelumnya)';
        body.innerHTML = `<input id="setting-input" type="number" min="1" max="14" class="input-soft" value="${st.reminder_days_before || 3}" />`;
      } else if (key === 'pin_code') {
        title.textContent = 'Ubah Kode PIN (4 Digit Angka)';
        body.innerHTML = `<input id="setting-input" type="password" maxlength="4" pattern="\\d{4}" inputmode="numeric" class="input-soft" value="" placeholder="Masukkan 4 digit PIN baru" />`;
      }
      document.getElementById('sheet-setting').classList.remove('hidden');
    }

    async function saveSettingModal() {
      const val = document.getElementById('setting-input').value.trim();
      try {
        const data = await apiCall('update_settings', { [activeSettingKey]: val });
        applyState(data);
        closeSheet('sheet-setting');
        showToast('Pengaturan tersimpan ♡');
      } catch (err) {
        showToast(err.message);
      }
    }

    function openMoodSheet(dateStr = null) {
      const targetDate = dateStr || state.summary.today;
      document.getElementById('mood-log-date').value = targetDate;
      loadMoodSheetForDate(targetDate);
      document.getElementById('sheet-mood').classList.remove('hidden');
    }

    function loadMoodSheetForDate(dateStr) {
      const existing = getLogByDate(dateStr);
      selectedSheetMood = existing ? (existing.mood || '') : '';
      selectedSheetSymptoms = new Set(
        existing && existing.physical_condition
          ? existing.physical_condition.split(',').map(s => s.trim()).filter(Boolean)
          : []
      );
      document.getElementById('sheet-note-input').value = existing ? (existing.note || '') : '';

      document.getElementById('sheet-mood-grid').innerHTML = MOODS.map(m => `
        <div class="mood-card-lg ${selectedSheetMood === m.key ? 'active' : ''}" onclick="selectSheetMood('${m.key}')">
          <img src="${m.img}" alt="${m.key}" style="width:54px; height:54px; border-radius:16px; object-fit:cover; background:#fff;" />
          <span>${m.key}</span>
        </div>
      `).join('');

      document.getElementById('sheet-symptom-chips').innerHTML = SYMPTOMS.map(sym => `
        <button type="button" class="pill-toggle ${selectedSheetSymptoms.has(sym) ? 'active' : ''}" onclick="toggleSheetSymptom('${sym}', this)">${sym}</button>
      `).join('');

      document.querySelectorAll('#sheet-habits-list .check-row').forEach(row => {
        const k = row.dataset.habit;
        row.classList.toggle('checked', !!(existing && Number(existing[k]) === 1));
      });
    }

    function selectSheetMood(key) {
      selectedSheetMood = key;
      document.querySelectorAll('#sheet-mood-grid .mood-card-lg').forEach(el => {
        el.classList.toggle('active', el.textContent.trim() === key);
      });
    }

    function toggleSheetSymptom(sym, btn) {
      if (selectedSheetSymptoms.has(sym)) {
        selectedSheetSymptoms.delete(sym);
        btn.classList.remove('active');
      } else {
        selectedSheetSymptoms.add(sym);
        btn.classList.add('active');
      }
    }

    function toggleSheetHabit(row) { row.classList.toggle('checked'); }

    async function saveMoodSheet() {
      const payload = {
        log_date: document.getElementById('mood-log-date').value,
        mood: selectedSheetMood,
        physical_condition: Array.from(selectedSheetSymptoms).join(', '),
        note: document.getElementById('sheet-note-input').value.trim(),
      };
      document.querySelectorAll('#sheet-habits-list .check-row').forEach(row => {
        payload[row.dataset.habit] = row.classList.contains('checked') ? 1 : 0;
      });
      try {
        const data = await apiCall('save_log', payload);
        applyState(data);
        closeSheet('sheet-mood');
        showToast('Catatan harian tersimpan ♡');
      } catch (err) {
        showToast(err.message);
      }
    }

    function openChecklistSheet() {
      renderChecklistSheet();
      document.getElementById('sheet-checklist').classList.remove('hidden');
    }

    function renderChecklistSheet() {
      const s = state.summary;
      const doneCount = state.checklist.filter(i => Number(i.is_checked) === 1).length;
      document.getElementById('checklist-counter').textContent = `${doneCount} / ${state.checklist.length}`;
      if (s.days_until_next !== null && s.days_until_next !== undefined) {
        const hText = s.days_until_next === 0 ? 'Hari H!' : (s.days_until_next > 0 ? `H-${s.days_until_next} lagi!` : 'Siklus sudah dekat!');
        document.getElementById('checklist-banner-title').textContent = `🔔 ${hText}`;
      }
      document.getElementById('checklist-items-container').innerHTML = state.checklist.map(item => `
        <div class="check-row ${Number(item.is_checked) === 1 ? 'checked' : ''}" style="justify-content:space-between;">
          <div style="display:flex; align-items:center; gap:10px; flex:1;" onclick="toggleChecklistItem(${item.id})">
            <div class="check-box">✓</div>
            <span>${item.item_label}</span>
          </div>
          <button type="button" class="icon-btn" style="width:28px; height:28px; font-size:12px;" onclick="deletePrepItem(${item.id})" title="Hapus">🗑️</button>
        </div>
      `).join('');
    }

    async function addPrepItem() {
      const input = document.getElementById('new-prep-input');
      const item_label = input.value.trim();
      if (!item_label) {
        showToast('Tulis nama barang persiapan dulu ya');
        return;
      }
      try {
        const data = await apiCall('add_checklist_item', { item_label });
        input.value = '';
        applyState(data);
        showToast('Item persiapan ditambahkan ♡');
      } catch (err) {
        showToast(err.message);
      }
    }

    async function deletePrepItem(id) {
      try {
        const data = await apiCall('delete_checklist_item', { id });
        applyState(data);
        showToast('Item persiapan dihapus');
      } catch (err) {
        showToast(err.message);
      }
    }

    async function toggleChecklistItem(id) {
      try {
        const data = await apiCall('toggle_checklist', { id });
        applyState(data);
      } catch (err) {
        showToast(err.message);
      }
    }

    async function markAllReady() {
      try {
        const data = await apiCall('mark_all_ready', {});
        applyState(data);
        showToast('Semua perlengkapan siap! ♡');
      } catch (err) {
        showToast(err.message);
      }
    }

    function openCyclesSheet(focusForm = false) {
      document.getElementById('cycle-start-input').value = state.summary.today || '';
      document.getElementById('cycle-end-input').value = '';
      renderCyclesSheet();
      document.getElementById('sheet-cycles').classList.remove('hidden');
      if (focusForm) {
        setTimeout(() => document.getElementById('cycle-start-input').focus(), 180);
      }
    }

    function renderCyclesSheet() {
      const s = state.summary;
      document.getElementById('cycles-avg-display').textContent = `Rata-rata ${s.average_cycle_length || 28} hari`;
      const container = document.getElementById('cycles-list-container');
      if (state.cycles.length === 0) {
        container.innerHTML = '<div style="font-size:13px; color:var(--text-muted);">Belum ada riwayat siklus tercatat. Silakan isi form di atas.</div>';
      } else {
        container.innerHTML = state.cycles.map(c => `
          <div class="cycle-row">
            <div>
              <div style="font-weight:800; font-size:13.5px;">📅 ${formatDateId(c.start_date)}${c.end_date ? ' – ' + formatDateId(c.end_date) : ''}</div>
              <div style="font-size:11.5px; color:var(--text-muted); margin-top:2px;">
                ${c.cycle_length ? `Jarak dari siklus sebelumnya: ${c.cycle_length} hari` : 'Data awal siklus'}
              </div>
            </div>
            <div style="display:flex; align-items:center; gap:8px;">
              ${c.cycle_length ? `<span class="btn-pill-sm">${c.cycle_length} hari</span>` : ''}
              <button class="icon-btn" style="width:30px; height:30px; font-size:13px;" onclick="deleteCycle(${c.id})" title="Hapus">🗑️</button>
            </div>
          </div>
        `).join('');
      }

      document.getElementById('cycles-insight-text').textContent = s.is_stable
        ? `Polamu cenderung stabil setiap ${s.average_cycle_length} hari ♡`
        : `Rata-rata siklusmu saat ini ${s.average_cycle_length || 28} hari ♡`;
    }

    async function addCycle() {
      const start_date = document.getElementById('cycle-start-input').value;
      const end_date = document.getElementById('cycle-end-input').value;
      if (!start_date) {
        showToast('Pilih tanggal mulai haid terlebih dahulu');
        return;
      }
      try {
        const data = await apiCall('add_cycle', { start_date, end_date });
        applyState(data);
        showToast('Tanggal haid tersimpan & prediksi diperbarui ♡');
      } catch (err) {
        showToast(err.message);
      }
    }

    async function deleteCycle(id) {
      try {
        const data = await apiCall('delete_cycle', { id });
        applyState(data);
        showToast('Data siklus dihapus');
      } catch (err) {
        showToast(err.message);
      }
    }

    function switchTab(tab) {
      document.querySelectorAll('.tab-view').forEach(v => v.classList.add('hidden'));
      document.getElementById(`view-${tab}`).classList.remove('hidden');
      document.querySelectorAll('.nav-btn').forEach(b => b.classList.toggle('active', b.dataset.tab === tab));
    }

    function closeSheet(id) { document.getElementById(id).classList.add('hidden'); }
    function closeOnBackdrop(e, id) { if (e.target.id === id) closeSheet(id); }

    bootApp();
  </script>
</body>
</html>