<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Family Tree</title>

    <style>
        .couple-box {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .heart-link {
            color: #ef4444;
            font-size: 16px;
            font-weight: bold;
        }

        :root {
            /* اللون الرئيسي */
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --primary-soft: #dbeafe;

            /* الذكور */
            --male: #0369a1;
            --male-soft: #e0f2fe;

            /* الإناث */
            --female: #be185d;
            --female-soft: #fce7f3;

            /* النصوص */
            --text: #111827;
            --text-secondary: #475569;
            --muted: #64748b;

            /* الحدود والخطوط */
            --border: #cbd5e1;
            --line: #94a3b8;

            /* الخلفية */
            --background: #cbd5e1;
            --white: #ffffff;

            /* النجاح */
            --success: #15803d;
            --success-soft: #dcfce7;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            min-height: 100vh;

            font-family:
                Inter,
                ui-sans-serif,
                system-ui,
                -apple-system,
                BlinkMacSystemFont,
                "Segoe UI",
                sans-serif;

            color: var(--text);

            background: #cbd5e1;

            overflow-x: hidden;
        }

        /* =====================================================
           PAGE
        ===================================================== */

        .page {
            min-height: 100vh;
            padding: 35px;
        }

        .container {
            width: 100%;
            max-width: 1500px;
            margin: 0 auto;
        }

        /* =====================================================
           HEADER
        ===================================================== */

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;

            gap: 25px;

            margin-bottom: 28px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .brand-icon {
            width: 52px;
            height: 52px;

            display: flex;
            align-items: center;
            justify-content: center;

            flex-shrink: 0;

            color: white;

            border-radius: 16px;

            background:
                linear-gradient(135deg,
                    var(--primary),
                    #6366f1);

            box-shadow:
                0 12px 25px rgba(79, 70, 229, .22);
        }

        .brand-icon svg {
            width: 26px;
            height: 26px;
        }

        .brand-text h1 {
            font-size: 27px;
            font-weight: 800;
            letter-spacing: -.7px;
            line-height: 1.15;
        }

        .brand-text p {
            margin-top: 5px;

            color: var(--text-secondary);

            font-size: 13px;
        }

        /* =====================================================
           ACTIONS
        ===================================================== */

        .header-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn {
            height: 44px;

            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;

            padding: 0 17px;

            border-radius: 11px;

            border: 1px solid transparent;

            font-family: inherit;

            font-size: 13px;
            font-weight: 650;

            text-decoration: none;

            cursor: pointer;

            transition:
                transform .2s ease,
                box-shadow .2s ease,
                background .2s ease,
                border-color .2s ease;
        }

        .btn svg {
            width: 17px;
            height: 17px;
        }

        .btn-primary {
            color: white;

            background:
                linear-gradient(135deg,
                    var(--primary),
                    #6366f1);

            box-shadow:
                0 8px 20px rgba(79, 70, 229, .20);
        }

        .btn-primary:hover {
            transform: translateY(-1px);

            box-shadow:
                0 12px 26px rgba(79, 70, 229, .28);
        }

        .btn-secondary {
            color: #475569;

            background: white;

            border-color: var(--border);

            box-shadow: var(--shadow-sm);
        }

        .btn-secondary:hover {
            background: #f8fafc;

            border-color: #cbd5e1;
        }

        /* =====================================================
           SUCCESS ALERT
        ===================================================== */

        .success-alert {
            display: flex;
            align-items: center;
            justify-content: space-between;

            gap: 15px;

            margin-bottom: 22px;

            padding: 14px 17px;

            border: 1px solid #bbf7d0;

            border-radius: 13px;

            color: #166534;

            background:
                linear-gradient(135deg,
                    #f0fdf4,
                    #ffffff);

            box-shadow: var(--shadow-sm);

            animation: slideDown .35s ease;
        }

        .success-content {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .success-icon {
            width: 32px;
            height: 32px;

            display: flex;
            align-items: center;
            justify-content: center;

            flex-shrink: 0;

            border-radius: 9px;

            background: #dcfce7;
        }

        .success-icon svg {
            width: 17px;
            height: 17px;
        }

        .success-text {
            font-size: 13px;
            font-weight: 600;
        }

        .close-alert {
            width: 30px;
            height: 30px;

            display: flex;
            align-items: center;
            justify-content: center;

            border: none;

            border-radius: 8px;

            color: #64748b;

            background: transparent;

            cursor: pointer;
        }

        .close-alert:hover {
            background: #dcfce7;
        }

        .close-alert svg {
            width: 16px;
            height: 16px;
        }

        /* =====================================================
           TREE TOOLBAR
        ===================================================== */

        .tree-header {
            display: flex;
            align-items: center;
            justify-content: space-between;

            padding: 18px 22px;

            border: 1px solid var(--border);
            border-bottom: none;

            border-radius: 18px 18px 0 0;

            background: #b9c5d3;

            backdrop-filter: blur(12px);
        }

        .tree-title {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .tree-title-icon {
            width: 36px;
            height: 36px;

            display: flex;
            align-items: center;
            justify-content: center;

            color: var(--primary);

            border-radius: 10px;

            background: var(--primary-soft);
        }

        .tree-title-icon svg {
            width: 19px;
            height: 19px;
        }

        .tree-title h2 {
            font-size: 15px;
            font-weight: 750;
        }

        .tree-title span {
            display: block;

            margin-top: 2px;

            color: var(--text-secondary);

            font-size: 11px;
        }

        .tree-controls {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .zoom-btn {
            width: 34px;
            height: 34px;

            display: flex;
            align-items: center;
            justify-content: center;

            border: 1px solid var(--border);

            border-radius: 9px;

            color: #475569;

            background: white;

            font-size: 17px;
            font-weight: 700;

            cursor: pointer;

            transition: .2s ease;
        }

        .zoom-btn:hover {
            color: var(--primary);

            border-color: #c7d2fe;

            background: var(--primary-soft);
        }

        .zoom-level {
            min-width: 48px;

            text-align: center;

            color: var(--text-secondary);

            font-size: 11px;
            font-weight: 600;
        }

        /* =====================================================
           TREE AREA
        ===================================================== */

        .tree-wrapper {
            position: relative;

            min-height: 600px;

            border: 1px solid var(--border);

            border-radius: 0 0 18px 18px;

            background: #d6dee8;

            box-shadow: var(--shadow-lg);

            overflow: auto;

            scrollbar-width: thin;
            scrollbar-color: #94a3b8 transparent;
        }

        .tree-wrapper::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        .tree-wrapper::-webkit-scrollbar-track {
            background: transparent;
        }

        .tree-wrapper::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 20px;
        }

        .tree-canvas {
            min-width: max-content;

            display: flex;
            justify-content: center;

            padding: 70px 80px 100px;

            transform-origin: top center;

            transition: transform .25s ease;
        }

        /* =====================================================
           TREE
        ===================================================== */

        .tree ul {
            position: relative;

            display: flex;
            justify-content: center;

            padding-top: 35px;

            margin: 0;

            list-style: none;
        }

        .tree>ul {
            padding-top: 0;
        }

        .tree li {
            position: relative;

            display: flex;
            flex-direction: column;
            align-items: center;

            padding: 35px 12px 0;

            list-style: none;
        }

        /* =====================================================
           CONNECTING LINES
        ===================================================== */

        .tree li::before,
        .tree li::after {
            content: "";

            position: absolute;

            top: 0;

            width: 50%;
            height: 35px;

            border-top: 2px solid var(--line);
        }

        .tree li::before {
            right: 50%;
        }

        .tree li::after {
            left: 50%;

            border-left: 2px solid var(--line);
        }

        .tree>ul>li::before,
        .tree>ul>li::after {
            display: none;
        }

        .tree li:only-child::before,
        .tree li:only-child::after {
            display: none;
        }

        .tree li:only-child {
            padding-top: 0;
        }

        .tree li:first-child::before {
            border: none;
        }

        .tree li:last-child::after {
            border: none;
        }

        .tree li:first-child::after {
            border-radius: 8px 0 0 0;
        }

        .tree li:last-child::before {
            border-right: 2px solid var(--line);
            border-radius: 0 8px 0 0;
        }

        .tree ul ul::before {
            content: "";

            position: absolute;

            top: 0;
            left: 50%;

            width: 0;
            height: 35px;

            border-left: 2px solid var(--line);
        }

        /* =====================================================
           PERSON NODE
        ===================================================== */

        .tree-node {
            position: relative;

            min-width: 190px;

            display: flex;
            align-items: center;
            gap: 12px;

            padding: 13px 15px;

            border: 1px solid var(--border);

            border-radius: 15px;

            text-decoration: none;

            color: var(--text);

            background: rgba(255, 255, 255, .97);

            box-shadow:
                0 5px 15px rgba(15, 23, 42, .06);

            transition:
                transform .22s ease,
                box-shadow .22s ease,
                border-color .22s ease;
        }

        .tree-node:hover {
            z-index: 10;

            transform: translateY(-5px);

            box-shadow:
                0 16px 35px rgba(15, 23, 42, .12);
        }

        /* =====================================================
           AVATAR
        ===================================================== */

        .tree-node::before {
            content: "";

            width: 42px;
            height: 42px;

            display: block;

            flex-shrink: 0;

            border-radius: 12px;

            background:
                linear-gradient(135deg,
                    #e2e8f0,
                    #f8fafc);
        }

        .tree-node.male {
            border: 2px solid #60a5fa;

            background:
                linear-gradient(135deg,
                    #dbeafe,
                    #ffffff);
        }

        .tree-node.female {
            border: 2px solid #f472b6;

            background:
                linear-gradient(135deg,
                    #fce7f3,
                    #ffffff);
        }

        .tree-node.male::before {
            background:
                linear-gradient(135deg,
                    #bfdbfe,
                    #eff6ff);
        }

        .tree-node.female::before {
            background:
                linear-gradient(135deg,
                    #fbcfe8,
                    #fdf2f8);
        }

        /* =====================================================
           NODE CONTENT
        ===================================================== */

        .node-content {
            min-width: 0;

            text-align: left;
        }

        .node-name {
            display: block;

            max-width: 130px;

            overflow: hidden;

            color: var(--text);

            font-size: 13px;
            font-weight: 750;

            white-space: nowrap;
            text-overflow: ellipsis;
        }

        .node-meta {
            display: flex;
            align-items: center;
            gap: 6px;

            margin-top: 4px;

            color: var(--text-secondary);

            font-size: 10px;
            font-weight: 500;
        }

        .node-meta svg {
            width: 12px;
            height: 12px;
        }

        .node-gender {
            display: inline-flex;
            align-items: center;
            justify-content: center;

            margin-top: 6px;

            padding: 2px 7px;

            border-radius: 20px;

            font-size: 9px;
            font-weight: 700;
        }

        .male .node-gender {
            color: var(--male);

            background: #dbeafe;
        }

        .female .node-gender {
            color: var(--female);

            background: #fce7f3;
        }

        /* =====================================================
           ROOT NODE
        ===================================================== */

        .tree>ul>li>.tree-node {
            border-color: rgba(79, 70, 229, .28);

            box-shadow:
                0 15px 35px rgba(79, 70, 229, .12);
        }

        .tree>ul>li>.tree-node::after {
            content: "ROOT";

            position: absolute;

            top: -10px;
            right: 12px;

            padding: 3px 7px;

            border-radius: 5px;

            color: white;

            background: var(--primary);

            font-size: 8px;
            font-weight: 800;

            letter-spacing: .5px;
        }

        /* =====================================================
           LEGEND
        ===================================================== */

        .legend {
            display: flex;
            align-items: center;
            justify-content: center;

            gap: 20px;

            margin-top: 18px;

            color: var(--text-secondary);

            font-size: 11px;
        }

        .legend-item {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .legend-dot {
            width: 10px;
            height: 10px;

            border-radius: 50%;
        }

        .legend-dot.male {
            background: var(--male);
        }

        .legend-dot.female {
            background: var(--female);
        }

        .legend-line {
            width: 22px;
            height: 2px;

            background: var(--line);
        }

        /* =====================================================
           ANIMATION
        ===================================================== */

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-8px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* =====================================================
           RESPONSIVE
        ===================================================== */

        @media (max-width: 800px) {

            .page {
                padding: 20px 12px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .header-actions {
                width: 100%;
            }

            .header-actions .btn {
                flex: 1;
            }

            .tree-header {
                padding: 15px;
            }

            .tree-wrapper {
                min-height: 500px;
            }

            .tree-canvas {
                padding: 50px 60px 80px;
            }

            .tree-node {
                min-width: 170px;
            }
        }

        @media (max-width: 480px) {

            .brand-text h1 {
                font-size: 23px;
            }

            .brand-text p {
                font-size: 12px;
            }

            .brand-icon {
                width: 46px;
                height: 46px;
            }

            .tree-title span {
                display: none;
            }

            .tree-controls {
                gap: 3px;
            }

            .zoom-level {
                min-width: 40px;
            }

            .legend {
                flex-wrap: wrap;
                gap: 12px;
            }
        }

        /* =====================================================
           ACCESSIBILITY
        ===================================================== */

        button:focus-visible,
        a:focus-visible {
            outline: 3px solid rgba(79, 70, 229, .25);
            outline-offset: 2px;
        }


        /* =====================================================
   FAMILY TREE NAVIGATION
===================================================== */

        .family-navigation-card {
            cursor: pointer;

            will-change: transform, opacity, filter;

            transition:
                transform .55s cubic-bezier(.22, 1, .36, 1),
                opacity .45s ease,
                filter .45s ease,
                box-shadow .45s ease;
        }


        /* البطاقة المختارة */

        .family-navigation-card.tree-selected {
            z-index: 999;

            transform:
                scale(1.18) translateY(-8px);

            box-shadow:
                0 30px 80px rgba(37, 99, 235, .35),
                0 0 0 8px rgba(37, 99, 235, .08);

            filter: brightness(1.08);
        }


        /* باقي أفراد العائلة */

        .family-navigation-card.tree-fade-away {
            opacity: 0;

            transform:
                scale(.82) translateY(15px);

            filter: blur(5px);
        }


        /* =====================================================
   DEEP TREE TRANSITION
===================================================== */

        .tree-canvas.tree-deep-transition {

            transform:
                scale(1.35);

            opacity: 0;

            filter: blur(10px);

            transition:
                transform .65s cubic-bezier(.76, 0, .24, 1),
                opacity .55s ease,
                filter .55s ease;
        }


        /* =====================================================
   NAVIGATION OVERLAY
===================================================== */

        .tree-wrapper::after {

            content: "";

            position: absolute;

            inset: 0;

            pointer-events: none;

            opacity: 0;

            background:
                radial-gradient(circle at center,
                    rgba(37, 99, 235, .08),
                    transparent 55%);

            transition: opacity .45s ease;
        }


        body.tree-navigating .tree-wrapper::after {

            opacity: 1;
        }


        /* =====================================================
   ACCESSIBILITY
===================================================== */

        .family-navigation-card:focus-visible {

            outline:
                3px solid rgba(37, 99, 235, .45);

            outline-offset: 4px;
        }

        /* =====================================================
   ENTERING NEW TREE
===================================================== */

        body.tree-entering .tree-header,
        body.tree-entering .legend {

            animation:
                treeHeaderEnter .65s cubic-bezier(.22, 1, .36, 1) both;
        }


        body.tree-entering .tree-wrapper {

            animation:
                treeWrapperEnter .75s cubic-bezier(.22, 1, .36, 1) both;
        }


        body.tree-entering .tree-canvas {

            animation:
                treeCanvasEnter .85s cubic-bezier(.16, 1, .3, 1) both;
        }


        @keyframes treeHeaderEnter {

            from {
                opacity: 0;
                transform: translateY(-20px);
                filter: blur(6px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
                filter: blur(0);
            }
        }


        @keyframes treeWrapperEnter {

            from {
                opacity: 0;
                transform: scale(.92);
                filter: blur(8px);
            }

            to {
                opacity: 1;
                transform: scale(1);
                filter: blur(0);
            }
        }


        @keyframes treeCanvasEnter {

            from {
                opacity: 0;
                transform: scale(.72) translateY(30px);
                filter: blur(12px);
            }

            60% {
                opacity: 1;
                transform: scale(1.03) translateY(-4px);
                filter: blur(0);
            }

            to {
                opacity: 1;
                transform: scale(1) translateY(0);
                filter: blur(0);
            }
        }
    </style>
</head>


<body class="{{ isset($currentPerson) && $currentPerson ? 'tree-entering' : '' }}">
    <div class="page">

        <div class="container">

            <!-- =================================================
                 HEADER
            ================================================== -->

            <header class="topbar">

                <div class="brand">

                    <div class="brand-icon">

                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round">
                            <circle cx="12" cy="5" r="3" />

                            <circle cx="5" cy="19" r="3" />

                            <circle cx="19" cy="19" r="3" />

                            <line x1="12" y1="8" x2="12" y2="12" />

                            <line x1="12" y1="12" x2="5" y2="16" />

                            <line x1="12" y1="12" x2="19" y2="16" />
                        </svg>

                    </div>

                    <div class="brand-text">

                        <h1>Family Tree</h1>

                        <p>
                            Explore and manage your family lineage
                        </p>

                    </div>

                </div>


                <div class="header-actions">
                    @if(isset($currentPerson) && $currentPerson)

                    @if(isset($backPerson) && $backPerson)

                    <a
                        href="{{ route('family-tree.view', $backPerson) }}"
                        class="btn btn-secondary tree-back-btn">

                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round">

                            <path d="M19 12H5"></path>
                            <path d="M12 19l-7-7 7-7"></path>

                        </svg>

                        Back
                    </a>

                    @else

                    <a
                        href="{{ route('family-tree') }}"
                        class="btn btn-secondary tree-back-btn">

                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round">

                            <path d="M19 12H5"></path>
                            <path d="M12 19l-7-7 7-7"></path>

                        </svg>

                        Back
                    </a>

                    @endif

                    @endif
                    <a
                        href="{{ route('family-tree.create') }}"
                        class="btn btn-primary">

                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round">
                            <line x1="12" y1="5" x2="12" y2="19" />
                            <line x1="5" y1="12" x2="19" y2="12" />
                        </svg>

                        Add Family Member

                    </a>

                </div>

            </header>


            <!-- =================================================
                 SUCCESS MESSAGE
            ================================================== -->

            @if(session('success'))

            <div
                class="success-alert"
                id="successAlert">

                <div class="success-content">

                    <div class="success-icon">

                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12" />
                        </svg>

                    </div>

                    <div class="success-text">
                        {{ session('success') }}
                    </div>

                </div>


                <button
                    type="button"
                    class="close-alert"
                    onclick="closeAlert()"
                    aria-label="Close notification">

                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round">
                        <line x1="18" y1="6" x2="6" y2="18" />
                        <line x1="6" y1="6" x2="18" y2="18" />
                    </svg>

                </button>

            </div>

            @endif


            <!-- =================================================
                 TREE HEADER
            ================================================== -->

            <section class="tree-header">

                <div class="tree-title">

                    <div class="tree-title-icon">

                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round">
                            <circle cx="12" cy="5" r="3" />
                            <circle cx="5" cy="19" r="3" />
                            <circle cx="19" cy="19" r="3" />
                            <line x1="12" y1="8" x2="12" y2="12" />
                            <line x1="12" y1="12" x2="5" y2="16" />
                            <line x1="12" y1="12" x2="19" y2="16" />
                        </svg>

                    </div>

                    <div>

                        <h2>
                            {{ isset($currentPerson) && $currentPerson
        ? $currentPerson->name . "'s Family"
        : 'Family Lineage'
    }}
                        </h2>

                        <span>
                            {{ isset($currentPerson) && $currentPerson
        ? 'Exploring this branch of the family'
        : 'An overview of your family relationships'
    }}
                        </span>

                    </div>

                </div>


                <div class="tree-controls">

                    <button
                        type="button"
                        class="zoom-btn"
                        onclick="zoomOut()"
                        title="Zoom out">
                        −
                    </button>

                    <span
                        class="zoom-level"
                        id="zoomLevel">
                        100%
                    </span>

                    <button
                        type="button"
                        class="zoom-btn"
                        onclick="zoomIn()"
                        title="Zoom in">
                        +
                    </button>

                    <button
                        type="button"
                        class="zoom-btn"
                        onclick="resetZoom()"
                        title="Reset zoom">

                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            style="width:15px;height:15px;">
                            <polyline points="1 4 1 10 7 10" />
                            <polyline points="23 20 23 14 17 14" />
                            <path d="M20.49 9A9 9 0 0 0 5.64 5.64L1 10" />
                            <path d="M3.51 15A9 9 0 0 0 18.36 18.36L23 14" />
                        </svg>

                    </button>

                </div>

            </section>


            <!-- =================================================
                 TREE
            ================================================== -->

            <section class="tree-wrapper">

                <div
                    class="tree-canvas"
                    id="treeCanvas">

                    <div class="tree">

                        <ul>

                            @foreach($roots as $person)

                            @include('family-tree.node', [
                            'person' => $person,
                            'showSpouse' => true,
                            'showChildren' => true,
                            ])

                            @endforeach

                        </ul>

                    </div>

                </div>

            </section>


            <!-- =================================================
                 LEGEND
            ================================================== -->

            <div class="legend">

                <div class="legend-item">

                    <span class="legend-dot male"></span>

                    <span>Male</span>

                </div>

                <div class="legend-item">

                    <span class="legend-dot female"></span>

                    <span>Female</span>

                </div>

                <div class="legend-item">

                    <span class="legend-line"></span>

                    <span>Family relationship</span>

                </div>

            </div>

        </div>

    </div>


    <!-- =====================================================
         JAVASCRIPT
    ===================================================== -->

    <script>
        let zoom = 1;

        const MIN_ZOOM = 0.5;
        const MAX_ZOOM = 1.5;
        const STEP = 0.1;

        const canvas = document.getElementById("treeCanvas");
        const zoomLabel = document.getElementById("zoomLevel");


        function updateZoom() {

            canvas.style.transform =
                `scale(${zoom})`;

            zoomLabel.textContent =
                `${Math.round(zoom * 100)}%`;
        }


        function zoomIn() {

            if (zoom < MAX_ZOOM) {

                zoom = Math.min(
                    MAX_ZOOM,
                    +(zoom + STEP).toFixed(2)
                );

                updateZoom();
            }
        }


        function zoomOut() {

            if (zoom > MIN_ZOOM) {

                zoom = Math.max(
                    MIN_ZOOM,
                    +(zoom - STEP).toFixed(2)
                );

                updateZoom();
            }
        }


        function resetZoom() {

            zoom = 1;

            updateZoom();
        }


        function closeAlert() {

            const alert =
                document.getElementById("successAlert");

            if (!alert) return;

            alert.style.opacity = "0";
            alert.style.transform = "translateY(-8px)";

            setTimeout(() => {
                alert.remove();
            }, 250);
        }


        /*
         * Automatically hide success message
         * after 5 seconds.
         */

        setTimeout(() => {

            const alert =
                document.getElementById("successAlert");

            if (alert) {
                closeAlert();
            }

        }, 5000);


        /*
         * Keyboard zoom controls.
         */

        document.addEventListener(
            "keydown",
            function(event) {

                if (
                    event.ctrlKey ||
                    event.metaKey
                ) {

                    if (event.key === "+") {

                        event.preventDefault();
                        zoomIn();

                    }

                    if (event.key === "-") {

                        event.preventDefault();
                        zoomOut();

                    }

                    if (event.key === "0") {

                        event.preventDefault();
                        resetZoom();

                    }

                }

            }
        );
    </script>

</body>

</html>