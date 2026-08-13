<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Edit Family Member</title>
</head>

<body>
    <style>
        css * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --primary: #4f46e5;
            --primary-light: #eef2ff;
            --primary-hover: #4338ca;

            --text: #0f172a;
            --text-secondary: #64748b;
            --text-muted: #94a3b8;

            --border: #e2e8f0;
            --background: #f8fafc;
            --white: #ffffff;

            --danger: #dc2626;
            --danger-light: #fef2f2;
        }


        /* =========================================
   BODY
========================================= */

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
                radial-gradient(circle at 10% 0%,
                    rgba(99, 102, 241, 0.10),
                    transparent 30%),
                radial-gradient(circle at 90% 100%,
                    rgba(59, 130, 246, 0.07),
                    transparent 30%),
                var(--background);

            padding: 45px 20px;
        }


        /* =========================================
   MAIN CONTAINER
========================================= */

        body>form,
        body>h1,
        body>h2 {
            width: 100%;
            max-width: 680px;
            margin-left: auto;
            margin-right: auto;
        }


        /* =========================================
   TITLE
========================================= */

        h1 {
            margin-bottom: 8px;

            font-size: 32px;
            font-weight: 800;

            letter-spacing: -0.8px;

            color: var(--text);
        }

        h2 {
            margin-bottom: 30px;

            color: var(--text-secondary);

            font-size: 14px;
            font-weight: 500;
        }


        /* =========================================
   FORM CARD
========================================= */

        form {
            position: relative;

            padding: 32px;

            border: 1px solid rgba(226, 232, 240, 0.9);

            border-radius: 22px;

            background: rgba(255, 255, 255, 0.94);

            box-shadow:
                0 25px 60px rgba(15, 23, 42, 0.08),
                0 5px 15px rgba(15, 23, 42, 0.03);

            backdrop-filter: blur(15px);
        }


        /* =========================================
   FORM GROUP
========================================= */

        form>div {
            margin-bottom: 20px;
        }


        /* =========================================
   LABEL
========================================= */

        label {
            display: block;

            margin-bottom: 8px;

            color: #334155;

            font-size: 12px;
            font-weight: 750;

            letter-spacing: 0.1px;
        }


        /* =========================================
   INPUTS
========================================= */

        input,
        select {
            width: 100%;

            height: 48px;

            padding: 0 14px;

            border: 1px solid var(--border);

            border-radius: 11px;

            outline: none;

            color: var(--text);

            background: var(--white);

            font-family: inherit;

            font-size: 13px;

            transition:
                border-color 0.2s ease,
                box-shadow 0.2s ease,
                transform 0.15s ease,
                background 0.2s ease;
        }


        /* =========================================
   INPUT HOVER
========================================= */

        input:hover,
        select:hover {
            border-color: #cbd5e1;
        }


        /* =========================================
   INPUT FOCUS
========================================= */

        input:focus,
        select:focus {
            border-color: #818cf8;

            background: #ffffff;

            box-shadow:
                0 0 0 4px rgba(99, 102, 241, 0.10);
        }


        /* =========================================
   SELECT
========================================= */

        select {
            cursor: pointer;

            appearance: none;

            background-image:
                linear-gradient(45deg, transparent 50%, #64748b 50%),
                linear-gradient(135deg, #64748b 50%, transparent 50%);

            background-position:
                calc(100% - 17px) 20px,
                calc(100% - 12px) 20px;

            background-size:
                5px 5px,
                5px 5px;

            background-repeat: no-repeat;

            padding-right: 35px;
        }


        /* =========================================
   BUTTONS
========================================= */

        button,
        a {
            font-family: inherit;
        }


        /* =========================================
   SAVE BUTTON
========================================= */

        button[type="submit"] {
            height: 46px;

            padding: 0 22px;

            border: none;

            border-radius: 11px;

            color: #ffffff;

            background:
                linear-gradient(135deg,
                    #4f46e5,
                    #6366f1);

            font-size: 13px;
            font-weight: 700;

            cursor: pointer;

            box-shadow:
                0 8px 18px rgba(79, 70, 229, 0.22);

            transition:
                transform 0.18s ease,
                box-shadow 0.18s ease,
                background 0.18s ease;
        }


        button[type="submit"]:hover {
            transform: translateY(-2px);

            background:
                linear-gradient(135deg,
                    #4338ca,
                    #4f46e5);

            box-shadow:
                0 12px 25px rgba(79, 70, 229, 0.30);
        }


        button[type="submit"]:active {
            transform: translateY(0);
        }


        /* =========================================
   CANCEL BUTTON
========================================= */

        a {
            display: inline-flex;

            align-items: center;
            justify-content: center;

            height: 46px;

            margin-left: 8px;

            padding: 0 20px;

            border: 1px solid var(--border);

            border-radius: 11px;

            color: #475569;

            background: #ffffff;

            font-size: 13px;
            font-weight: 650;

            text-decoration: none;

            transition:
                background 0.18s ease,
                border-color 0.18s ease,
                transform 0.18s ease;
        }


        a:hover {
            border-color: #cbd5e1;

            background: #f8fafc;

            transform: translateY(-1px);
        }


        /* =========================================
   FORM ACTION AREA
========================================= */

        form>a,
        form>button {
            margin-top: 8px;
        }


        /* =========================================
   REQUIRED INPUT VISUAL
========================================= */

        input:required:invalid:not(:placeholder-shown) {
            border-color: #fca5a5;
        }


        /* =========================================
   DATE INPUT
========================================= */

        input[type="date"] {
            cursor: pointer;
        }


        /* =========================================
   MOBILE
========================================= */

        @media (max-width: 700px) {

            body {
                padding: 25px 14px;
            }

            h1 {
                font-size: 25px;
            }

            h2 {
                font-size: 13px;

                margin-bottom: 22px;
            }

            form {
                padding: 22px 18px;

                border-radius: 18px;
            }

            input,
            select {
                height: 46px;
            }

            button[type="submit"],
            a {
                height: 44px;

                padding: 0 16px;

                font-size: 12px;
            }

        }


        /* =========================================
   VERY SMALL SCREENS
========================================= */

        @media (max-width: 420px) {

            body {
                padding: 20px 10px;
            }

            form {
                padding: 18px 14px;
            }

            h1 {
                font-size: 22px;
            }

            h2 {
                margin-bottom: 18px;
            }

            button[type="submit"] {
                width: 100%;

                margin-bottom: 8px;
            }

            form>a {
                width: 100%;

                margin-left: 0;
            }

        }
    </style>
    <h1>Edit Family Member</h1>

    <h2>{{ $person->name }}</h2>

    <form
        action="{{ route('family-tree.update', $person) }}"
        method="POST">

        @csrf
        @method('PUT')

        <div>
            <label>Name</label>

            <input
                type="text"
                name="name"
                value="{{ old('name', $person->name) }}"
                required>
        </div>

        <br>

        <div>
            <label>Gender</label>

            <select name="gender">

                <option value="">
                    Select gender
                </option>

                <option
                    value="male"
                    @selected(old('gender', $person->gender) === 'male')
                    >
                    Male
                </option>

                <option
                    value="female"
                    @selected(old('gender', $person->gender) === 'female')
                    >
                    Female
                </option>

                <option
                    value="other"
                    @selected(old('gender', $person->gender) === 'other')
                    >
                    Other
                </option>

            </select>
        </div>

        <br>

        <div>
            <label>Birth Date</label>

            <input
                type="date"
                name="birth_date"
                value="{{ old('birth_date', $person->birth_date) }}">
        </div>

        <br>

        <div>
            <label>Parent</label>

            <select name="parent_id">

                <option value="">
                    None / Root
                </option>

                @foreach($people as $candidate)

                <option
                    value="{{ $candidate->id }}"
                    @selected(old('parent_id', $person->parent_id) == $candidate->id)
                    >
                    {{ $candidate->name }}
                </option>

                @endforeach

            </select>
        </div>

        <br>

        <div>
            <label>Spouse</label>

            <select name="spouse_id">

                <option value="">
                    No spouse
                </option>

                @foreach($people as $candidate)

                <option
                    value="{{ $candidate->id }}"
                    @selected(old('spouse_id', $person->spouse_id) == $candidate->id)
                    >
                    {{ $candidate->name }}
                </option>

                @endforeach

            </select>
        </div>

        <br>

        <button type="submit">
            Save Changes
        </button>

        <a href="{{ route('family-tree') }}">
            Cancel
        </a>

    </form>

</body>

</html>