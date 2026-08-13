<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Family Member</title>

    <style>
        :root {
            --primary: #4f46e5;
            --primary-dark: #4338ca;
            --primary-light: #eef2ff;

            --success: #10b981;
            --danger: #ef4444;

            --text: #0f172a;
            --text-secondary: #64748b;
            --muted: #94a3b8;

            --border: #e2e8f0;
            --background: #f8fafc;
            --white: #ffffff;

            --radius-lg: 20px;
            --radius-md: 12px;

            --shadow:
                0 20px 50px rgba(15, 23, 42, 0.08),
                0 4px 12px rgba(15, 23, 42, 0.04);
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
            background:
                radial-gradient(circle at 10% 10%,
                    rgba(79, 70, 229, 0.08),
                    transparent 28%),
                radial-gradient(circle at 90% 90%,
                    rgba(14, 165, 233, 0.07),
                    transparent 28%),
                var(--background);

            padding: 40px 20px;
        }

        /* ========================================
           PAGE
        ======================================== */

        .page-wrapper {
            width: 100%;
            max-width: 760px;
            margin: 0 auto;
        }

        /* ========================================
           HEADER
        ======================================== */

        .page-header {
            margin-bottom: 24px;
        }

        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 8px;

            margin-bottom: 14px;

            color: var(--text-secondary);
            font-size: 13px;
            font-weight: 500;
        }

        .breadcrumb span {
            color: var(--muted);
        }

        .page-title {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .title-icon {
            width: 48px;
            height: 48px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 14px;

            color: white;

            background:
                linear-gradient(135deg,
                    var(--primary),
                    #6366f1);

            box-shadow:
                0 10px 25px rgba(79, 70, 229, 0.25);
        }

        .title-icon svg {
            width: 23px;
            height: 23px;
        }

        .page-title h1 {
            font-size: 27px;
            line-height: 1.2;
            font-weight: 750;
            letter-spacing: -0.5px;
        }

        .page-title p {
            margin-top: 4px;

            color: var(--text-secondary);

            font-size: 14px;
        }

        /* ========================================
           CARD
        ======================================== */

        .form-card {
            background: rgba(255, 255, 255, 0.94);

            border: 1px solid rgba(226, 232, 240, 0.9);

            border-radius: var(--radius-lg);

            box-shadow: var(--shadow);

            overflow: hidden;

            backdrop-filter: blur(12px);
        }

        .card-header {
            padding: 24px 28px;

            border-bottom: 1px solid var(--border);

            background:
                linear-gradient(180deg,
                    rgba(248, 250, 252, 0.8),
                    rgba(255, 255, 255, 0.6));
        }

        .card-header h2 {
            font-size: 16px;
            font-weight: 700;
        }

        .card-header p {
            margin-top: 5px;

            color: var(--text-secondary);

            font-size: 13px;
        }

        .form-body {
            padding: 30px 28px;
        }

        /* ========================================
           FORM
        ======================================== */

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));

            gap: 22px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .label-row {
            display: flex;
            align-items: center;
            justify-content: space-between;

            margin-bottom: 8px;
        }

        label {
            color: var(--text);

            font-size: 13px;
            font-weight: 650;
        }

        .required {
            color: var(--danger);
            margin-left: 3px;
        }

        .optional {
            color: var(--muted);

            font-size: 11px;
            font-weight: 500;
        }

        /* ========================================
           INPUTS
        ======================================== */

        .input-wrapper {
            position: relative;
        }

        .input-icon {
            position: absolute;

            left: 14px;
            top: 50%;

            width: 18px;
            height: 18px;

            transform: translateY(-50%);

            color: var(--muted);

            pointer-events: none;

            transition: color 0.2s ease;
        }

        input,
        select {
            width: 100%;
            height: 48px;

            border: 1px solid var(--border);

            border-radius: var(--radius-md);

            background: #ffffff;

            color: var(--text);

            padding: 0 14px;

            font-family: inherit;
            font-size: 14px;

            outline: none;

            transition:
                border-color 0.2s ease,
                box-shadow 0.2s ease,
                background 0.2s ease;
        }

        input.has-icon,
        select.has-icon {
            padding-left: 44px;
        }

        input::placeholder {
            color: #b0bac7;
        }

        input:hover,
        select:hover {
            border-color: #cbd5e1;
        }

        input:focus,
        select:focus {
            border-color: var(--primary);

            box-shadow:
                0 0 0 4px rgba(79, 70, 229, 0.10);

            background: #ffffff;
        }

        .input-wrapper:focus-within .input-icon {
            color: var(--primary);
        }

        select {
            appearance: none;

            cursor: pointer;

            padding-right: 40px;

            background-image:
                linear-gradient(45deg,
                    transparent 50%,
                    #94a3b8 50%),
                linear-gradient(135deg,
                    #94a3b8 50%,
                    transparent 50%);

            background-position:
                calc(100% - 18px) 21px,
                calc(100% - 13px) 21px;

            background-size:
                5px 5px,
                5px 5px;

            background-repeat: no-repeat;
        }

        /* ========================================
           HELP TEXT
        ======================================== */

        .help-text {
            display: flex;
            align-items: flex-start;
            gap: 7px;

            margin-top: 8px;

            color: var(--text-secondary);

            font-size: 11.5px;
            line-height: 1.5;
        }

        .help-text svg {
            flex-shrink: 0;

            width: 14px;
            height: 14px;

            margin-top: 1px;

            color: var(--primary);
        }

        /* ========================================
           ERROR
        ======================================== */

        .error {
            display: flex;
            align-items: center;
            gap: 6px;

            margin-top: 7px;

            color: var(--danger);

            font-size: 12px;
            font-weight: 500;
        }

        .error svg {
            width: 14px;
            height: 14px;
            flex-shrink: 0;
        }

        .has-error input,
        .has-error select {
            border-color: rgba(239, 68, 68, 0.65);
        }

        .has-error input:focus,
        .has-error select:focus {
            box-shadow:
                0 0 0 4px rgba(239, 68, 68, 0.08);
        }

        /* ========================================
           FORM FOOTER
        ======================================== */

        .form-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;

            gap: 15px;

            padding: 22px 28px;

            border-top: 1px solid var(--border);

            background: #f8fafc;
        }

        .footer-info {
            display: flex;
            align-items: center;
            gap: 8px;

            color: var(--text-secondary);

            font-size: 12px;
        }

        .footer-info svg {
            width: 16px;
            height: 16px;

            color: var(--success);
        }

        .actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* ========================================
           BUTTONS
        ======================================== */

        .btn {
            height: 44px;

            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;

            padding: 0 18px;

            border: 1px solid transparent;

            border-radius: 10px;

            font-family: inherit;

            font-size: 13px;
            font-weight: 650;

            text-decoration: none;

            cursor: pointer;

            transition:
                transform 0.2s ease,
                box-shadow 0.2s ease,
                background 0.2s ease,
                border-color 0.2s ease;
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
                0 8px 18px rgba(79, 70, 229, 0.20);
        }

        .btn-primary:hover {
            transform: translateY(-1px);

            background:
                linear-gradient(135deg,
                    var(--primary-dark),
                    #4f46e5);

            box-shadow:
                0 12px 24px rgba(79, 70, 229, 0.28);
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        .btn-secondary {
            color: #475569;

            background: white;

            border-color: var(--border);
        }

        .btn-secondary:hover {
            color: var(--text);

            background: #f8fafc;

            border-color: #cbd5e1;
        }

        /* ========================================
           RESPONSIVE
        ======================================== */

        @media (max-width: 700px) {

            body {
                padding: 25px 14px;
            }

            .page-header {
                margin-bottom: 18px;
            }

            .page-title h1 {
                font-size: 23px;
            }

            .title-icon {
                width: 44px;
                height: 44px;
            }

            .form-grid {
                grid-template-columns: 1fr;
                gap: 19px;
            }

            .form-group.full-width {
                grid-column: auto;
            }

            .card-header {
                padding: 20px;
            }

            .form-body {
                padding: 22px 20px;
            }

            .form-footer {
                align-items: stretch;
                flex-direction: column;

                padding: 18px 20px;
            }

            .footer-info {
                justify-content: center;
            }

            .actions {
                width: 100%;
            }

            .actions .btn {
                flex: 1;
            }
        }

        @media (max-width: 420px) {

            .breadcrumb {
                font-size: 12px;
            }

            .page-title {
                align-items: flex-start;
            }

            .page-title p {
                font-size: 12px;
            }

            .actions {
                flex-direction: column-reverse;
            }

            .actions .btn {
                width: 100%;
            }
        }

        /* ========================================
           ACCESSIBILITY
        ======================================== */

        button:focus-visible,
        a:focus-visible,
        input:focus-visible,
        select:focus-visible {
            outline: 3px solid rgba(79, 70, 229, 0.25);
            outline-offset: 2px;
        }

        @media (prefers-reduced-motion: reduce) {

            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                transition: none !important;
            }
        }
    </style>
</head>

<body>

    <main class="page-wrapper">

        <!-- ========================================
             PAGE HEADER
        ========================================= -->

        <header class="page-header">

            <div class="breadcrumb">
                <span>Family Tree</span>
                <span>/</span>
                <strong>Add Member</strong>
            </div>

            <div class="page-title">

                <div class="title-icon">

                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                        <circle cx="9" cy="7" r="4" />
                        <line x1="19" y1="8" x2="19" y2="14" />
                        <line x1="16" y1="11" x2="22" y2="11" />
                    </svg>

                </div>

                <div>
                    <h1>Add Family Member</h1>
                    <p>Create a new person and connect them to your family tree.</p>
                </div>

            </div>

        </header>


        <!-- ========================================
             FORM CARD
        ========================================= -->

        <section class="form-card">

            <div class="card-header">
                <h2>Member Information</h2>
                <p>Enter the basic information for this family member.</p>
            </div>


            <form
                action="{{ route('family-tree.store') }}"
                method="POST">

                @csrf


                <!-- ========================================
                     FORM BODY
                ========================================= -->

                <div class="form-body">

                    <div class="form-grid">


                        <!-- NAME -->

                        <div
                            class="form-group full-width
                            @error('name') has-error @enderror">

                            <div class="label-row">

                                <label for="name">
                                    Full Name
                                    <span class="required">*</span>
                                </label>

                            </div>

                            <div class="input-wrapper">

                                <svg
                                    class="input-icon"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M20 21a8 8 0 0 0-16 0" />
                                    <circle cx="12" cy="7" r="4" />
                                </svg>

                                <input
                                    type="text"
                                    id="name"
                                    name="name"
                                    class="has-icon"
                                    value="{{ old('name') }}"
                                    placeholder="Enter full name"
                                    autocomplete="name"
                                    required>

                            </div>

                            @error('name')

                            <div class="error">

                                <svg
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2">
                                    <circle cx="12" cy="12" r="10" />
                                    <line x1="12" y1="8" x2="12" y2="12" />
                                    <line x1="12" y1="16" x2="12.01" y2="16" />
                                </svg>

                                {{ $message }}

                            </div>

                            @enderror

                        </div>


                        <!-- GENDER -->

                        <div
                            class="form-group
                            @error('gender') has-error @enderror">

                            <div class="label-row">

                                <label for="gender">
                                    Gender
                                </label>

                                <span class="optional">Optional</span>

                            </div>

                            <div class="input-wrapper">

                                <svg
                                    class="input-icon"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <circle cx="12" cy="8" r="4" />
                                    <path d="M6 21a6 6 0 0 1 12 0" />
                                </svg>

                                <select
                                    id="gender"
                                    name="gender"
                                    class="has-icon">

                                    <option value="">
                                        Select gender
                                    </option>

                                    <option
                                        value="male"
                                        {{ old('gender') == 'male' ? 'selected' : '' }}>
                                        Male
                                    </option>

                                    <option
                                        value="female"
                                        {{ old('gender') == 'female' ? 'selected' : '' }}>
                                        Female
                                    </option>



                                </select>

                            </div>

                            @error('gender')

                            <div class="error">
                                {{ $message }}
                            </div>

                            @enderror

                        </div>


                        <!-- BIRTH DATE -->

                        {{-- Spouse Selection --}}
                        <div class="form-group">
                            <label for="spouse_id">Spouse / Wife / Husband</label>

                            <!-- The text input where the user types -->
                            <input type="text" id="spouse_id" name="spouse_id" list="spouse_list" value="{{ old('spouse_id') }}" placeholder="Type to search or enter ID..." autocomplete="off">

                            <!-- The hidden list of suggestions -->
                            <datalist id="spouse_list">
                                @foreach($people as $person)
                                <!-- The value must be the ID because the database expects an ID, but we show the name next to it -->
                                <option value="{{ $person->id }}">{{ $person->name }}</option>
                                @endforeach
                            </datalist>

                            @error('spouse_id') <div class="error">{{ $message }}</div> @enderror
                        </div>
                        @error('birth_date')

                        <div class="error">

                            {{ $message }}

                        </div>

                        @enderror

                    </div>


                    <!-- PARENT -->

                    <div
                        class="form-group full-width
                            @error('parent_id') has-error @enderror">

                        <div class="label-row">

                            <label for="parent_id">
                                Parent
                            </label>

                            <span class="optional">Optional</span>

                        </div>

                        <div class="input-wrapper">

                            <svg
                                class="input-icon"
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

                            <select
                                id="parent_id"
                                name="parent_id"
                                class="has-icon">

                                <option value="">
                                    None — Top Ancestor / Root
                                </option>

                                @foreach($people as $person)

                                <option
                                    value="{{ $person->id }}"
                                    {{ old('parent_id') == $person->id ? 'selected' : '' }}>
                                    {{ $person->name }}
                                </option>

                                @endforeach

                            </select>

                        </div>

                        <div class="help-text">

                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10" />
                                <line x1="12" y1="16" x2="12" y2="12" />
                                <line x1="12" y1="8" x2="12.01" y2="8" />
                            </svg>

                            <span>
                                Select the person's parent to automatically
                                connect them to the family tree.
                                Leave this empty if they are the root ancestor.
                            </span>

                        </div>

                        @error('parent_id')

                        <div class="error">
                            {{ $message }}
                        </div>

                        @enderror

                    </div>

                </div>

                </div>


                <!-- ========================================
                     FOOTER
                ========================================= -->

                <div class="form-footer">

                    <div class="footer-info">

                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                            <path d="M9 12l2 2 4-4" />
                        </svg>

                        <span>
                            Your family data is securely stored.
                        </span>

                    </div>


                    <div class="actions">

                        <a
                            href="{{ route('family-tree') }}"
                            class="btn btn-secondary">

                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round">
                                <line x1="19" y1="12" x2="5" y2="12" />
                                <polyline points="12 19 5 12 12 5" />
                            </svg>

                            Cancel

                        </a>


                        <button
                            type="submit"
                            class="btn btn-primary">

                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z" />
                                <polyline points="17 21 17 13 7 13 7 21" />
                                <polyline points="7 3 7 8 15 8" />
                            </svg>

                            Save Member

                        </button>

                    </div>

                </div>

            </form>

        </section>

    </main>

</body>

</html>