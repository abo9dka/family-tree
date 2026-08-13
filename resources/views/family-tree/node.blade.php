<li class="family-node">

    <div class="family-unit">

        <div
            class="person-card {{ $person->gender }} family-navigation-card"
            data-person-url="{{ route('family-tree.view', $person) }}"
            data-person-name="{{ $person->name }}"
            role="button"
            tabindex="0">
            {{-- Actions --}}
            <div class="node-actions">

                <button
                    type="button"
                    class="actions-button"
                    onclick="toggleNodeMenu(this)"
                    aria-label="Node actions">
                    ⋮
                </button>

                <div class="actions-menu">

                    <a
                        href="{{ route('family-tree.edit', $person) }}"
                        class="action-item edit-action">
                        <span>✏️</span>
                        Edit
                    </a>

                    <form
                        action="{{ route('family-tree.destroy', $person) }}"
                        method="POST"
                        onsubmit="return confirmDelete('{{ addslashes($person->name) }}')">
                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            class="action-item delete-action">
                            <span>🗑️</span>
                            Delete
                        </button>

                    </form>

                </div>

            </div>


            {{-- Avatar --}}

            <div class="person-avatar">

                <svg
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round">
                    <circle cx="12" cy="7" r="4" />
                    <path d="M5 21a7 7 0 0 1 14 0" />
                </svg>

            </div>


            {{-- Information --}}

            <div class="person-info">

                <div class="person-name">
                    {{ $person->name }}
                </div>

                <div class="person-meta">

                    @if($person->birth_date)

                    <span>
                        {{ \Carbon\Carbon::parse($person->birth_date)->format('Y') }}
                    </span>

                    @endif

                    @if($person->gender)

                    <span class="gender-dot"></span>

                    <span>
                        {{ ucfirst($person->gender) }}
                    </span>

                    @endif

                </div>

            </div>


            {{-- Root --}}

            @if(
            !$person->parent_id ||
            (isset($currentPerson) && $currentPerson && $person->id === $currentPerson->id)
            )

            <span class="root-label">
                ROOT
            </span>

            @endif

        </div>



        @if(($showSpouse ?? true) && $person->spouse)

        <div class="marriage">

            <span class="marriage-line"></span>

            <span class="marriage-heart">
                ♥
            </span>

            <span class="marriage-line"></span>

        </div>

        <div class="person-card {{ $person->spouse->gender }}">

            {{-- Spouse Actions --}}

            <div class="node-actions">

                <button
                    type="button"
                    class="actions-button"
                    onclick="toggleNodeMenu(this)"
                    aria-label="Spouse actions">
                    ⋮
                </button>

                <div class="actions-menu">

                    <a
                        href="{{ route('family-tree.edit', $person->spouse) }}"
                        class="action-item edit-action">
                        <span>✏️</span>
                        Edit
                    </a>

                    <form
                        action="{{ route('family-tree.destroy', $person->spouse) }}"
                        method="POST"
                        onsubmit="return confirmDelete('{{ addslashes($person->spouse->name) }}')">

                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            class="action-item delete-action">
                            <span>🗑️</span>
                            Delete
                        </button>

                    </form>

                </div>

            </div>

            <div class="person-avatar">

                <svg
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round">

                    <circle cx="12" cy="7" r="4" />

                    <path d="M5 21a7 7 0 0 1 14 0" />

                </svg>

            </div>

            <div class="person-info">

                <div class="person-name">
                    {{ $person->spouse->name }}
                </div>

                <div class="person-meta">

                    @if($person->spouse->birth_date)

                    <span>
                        {{ \Carbon\Carbon::parse($person->spouse->birth_date)->format('Y') }}
                    </span>

                    @endif

                    @if($person->spouse->gender)

                    <span class="gender-dot"></span>

                    <span>
                        {{ ucfirst($person->spouse->gender) }}
                    </span>

                    @endif

                </div>

            </div>

        </div>

        @endif

    </div>


    {{-- =====================================================
     CHILDREN
====================================================== --}}

    @if($showChildren ?? true)

    @php

    $ownChildren = $person->children ?? collect();

    $spouseChildren = $person->spouse
    ? ($person->spouse->children ?? collect())
    : collect();

    $allChildren = $ownChildren
    ->merge($spouseChildren)
    ->unique('id');

    @endphp

    @if($allChildren->count() > 0)

    <ul>

        @foreach($allChildren as $child)

        @include('family-tree.node', [
        'person' => $child,
        'showSpouse' => false,
        'showChildren' => false,
        ])

        @endforeach

    </ul>

    @endif

    @endif
    <style>
        .family-node {
            position: relative;
            list-style: none;
        }

        .family-unit {
            display: flex;
            align-items: center;
            justify-content: center;

            width: max-content;

            margin: 0 auto;

            position: relative;

            z-index: 10;
        }


        /* ==========================================
           PERSON CARD
        =========================================== */

        .person-card {
            position: relative;

            width: 215px;
            min-height: 78px;

            display: flex;
            align-items: center;

            gap: 12px;

            padding: 12px 14px;

            border: 1px solid #e2e8f0;
            border-radius: 16px;

            background: #ffffff;

            box-shadow:
                0 7px 22px rgba(15, 23, 42, .07);

            transition:
                transform .2s ease,
                box-shadow .2s ease;
        }


        .person-card:hover {
            transform: translateY(-3px);

            box-shadow:
                0 16px 35px rgba(15, 23, 42, .13);
        }


        /* ==========================================
           MALE
        =========================================== */

        .person-card.male {
            border-color: #bfdbfe;

            background:
                linear-gradient(135deg,
                    #eff6ff,
                    #ffffff);
        }


        /* ==========================================
           FEMALE
        =========================================== */

        .person-card.female {
            border-color: #fbcfe8;

            background:
                linear-gradient(135deg,
                    #fdf2f8,
                    #ffffff);
        }


        /* ==========================================
           AVATAR
        =========================================== */

        .person-avatar {
            width: 44px;
            height: 44px;

            display: flex;
            align-items: center;
            justify-content: center;

            flex-shrink: 0;

            border-radius: 13px;
        }


        .person-avatar svg {
            width: 22px;
            height: 22px;
        }


        .male .person-avatar {
            color: #075985;
            background: #bae6fd;
        }

        .female .person-avatar {
            color: #9d174d;
            background: #f9a8d4;
        }


        /* ==========================================
           INFORMATION
        =========================================== */

        .person-info {
            min-width: 0;
            padding-right: 15px;
        }


        .person-name {
            max-width: 130px;

            overflow: hidden;

            color: #0f172a;

            font-size: 13px;
            font-weight: 750;

            white-space: nowrap;
            text-overflow: ellipsis;
        }


        .person-meta {
            display: flex;
            align-items: center;

            gap: 6px;

            margin-top: 5px;

            color: #64748b;

            font-size: 10px;
        }


        .gender-dot {
            width: 4px;
            height: 4px;

            border-radius: 50%;

            background: #94a3b8;
        }


        /* ==========================================
           ROOT
        =========================================== */

        .root-label {
            position: absolute;

            top: -9px;
            right: 12px;

            padding: 3px 8px;

            border-radius: 6px;

            color: white;

            background:
                linear-gradient(135deg,
                    #2563eb,
                    #1d4ed8);

            font-size: 7px;
            font-weight: 800;

            letter-spacing: .6px;
        }


        /* ==========================================
           MARRIAGE
        =========================================== */

        .marriage {
            width: 42px;

            display: flex;
            align-items: center;
            justify-content: center;
        }


        .marriage-line {
            width: 8px;
            height: 2px;

            background: #cbd5e1;
        }


        .marriage-heart {
            width: 24px;
            height: 24px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 50%;

            color: #be123c;
            background: #fecdd3;

            font-size: 11px;
        }


        /* ==========================================
           ACTION MENU
        =========================================== */

        .node-actions {
            position: absolute;

            top: 7px;
            right: 7px;

            z-index: 100;
        }


        .actions-button {
            width: 25px;
            height: 25px;

            display: flex;
            align-items: center;
            justify-content: center;

            border: none;
            border-radius: 7px;

            color: #64748b;

            background: rgba(255, 255, 255, .75);

            font-size: 19px;
            line-height: 1;

            cursor: pointer;

            transition:
                background .15s ease,
                color .15s ease;
        }


        .actions-button:hover {
            color: #0f172a;

            background: #e2e8f0;
        }


        /* ==========================================
           DROPDOWN
        =========================================== */

        .actions-menu {
            position: absolute;

            top: 30px;
            right: 0;

            width: 135px;

            display: none;

            padding: 5px;

            border: 1px solid #e2e8f0;
            border-radius: 10px;

            background: #ffffff;

            box-shadow:
                0 15px 35px rgba(15, 23, 42, .15);

            z-index: 9999;
        }


        .actions-menu.show {
            display: block;
        }


        .action-item {
            width: 100%;

            display: flex;
            align-items: center;

            gap: 8px;

            padding: 8px 9px;

            border: none;
            border-radius: 7px;

            background: transparent;

            text-decoration: none;

            font-family: inherit;
            font-size: 11px;
            font-weight: 600;

            cursor: pointer;

            box-sizing: border-box;
        }


        .edit-action {
            color: #334155;
        }


        .edit-action:hover {
            background: #f1f5f9;
        }


        .delete-action {
            color: #dc2626;
        }


        .delete-action:hover {
            background: #fef2f2;
        }


        .actions-menu form {
            margin: 0;
        }


        /* ==========================================
           CHILDREN
        =========================================== */

        .family-node>ul {
            position: relative;

            display: flex;
            justify-content: center;

            padding-top: 35px;

            margin: 0;

            list-style: none;
        }


        /* ==========================================
           MOBILE
        =========================================== */

        @media (max-width: 700px) {

            .person-card {
                width: 175px;
                min-height: 68px;

                padding: 10px;
            }


            .person-avatar {
                width: 38px;
                height: 38px;
            }


            .person-name {
                max-width: 105px;
            }


            .marriage {
                width: 28px;
            }


            .marriage-line {
                width: 5px;
            }

        }
    </style>


    {{-- =====================================================
         JAVASCRIPT
    ====================================================== --}}

    <script>
        function toggleNodeMenu(button) {

            const menu = button.nextElementSibling;

            document
                .querySelectorAll('.actions-menu.show')
                .forEach(function(openMenu) {

                    if (openMenu !== menu) {
                        openMenu.classList.remove('show');
                    }

                });

            menu.classList.toggle('show');
        }


        document.addEventListener('click', function(event) {

            if (!event.target.closest('.node-actions')) {

                document
                    .querySelectorAll('.actions-menu.show')
                    .forEach(function(menu) {

                        menu.classList.remove('show');

                    });

            }

        });


        function confirmDelete(name) {

            return confirm(
                'Are you sure you want to delete "' +
                name +
                '"?\n\nThis action cannot be undone.'
            );

        }

        document.addEventListener('click', function(event) {

            const card = event.target.closest('.family-navigation-card');

            if (!card) {
                return;
            }

            /*
             * إذا ضغط المستخدم على قائمة العمليات
             * لا ننتقل إلى شجرة الشخص.
             */
            if (event.target.closest('.node-actions')) {
                return;
            }

            const url = card.dataset.personUrl;

            if (!url) {
                return;
            }

            startFamilyTreeTransition(card, url);
        });


        document.addEventListener('keydown', function(event) {

            const card = event.target.closest('.family-navigation-card');

            if (!card) {
                return;
            }

            if (
                event.key === 'Enter' ||
                event.key === ' '
            ) {

                event.preventDefault();

                const url = card.dataset.personUrl;

                if (url) {
                    startFamilyTreeTransition(card, url);
                }
            }
        });


        function startFamilyTreeTransition(card, url) {

            /*
             * منع الضغط المتكرر
             */
            if (document.body.classList.contains('tree-navigating')) {
                return;
            }

            document.body.classList.add('tree-navigating');

            /*
             * البطاقة التي ضغط عليها المستخدم
             */
            card.classList.add('tree-selected');

            /*
             * باقي البطاقات تتراجع للخلف
             */
            document
                .querySelectorAll('.family-navigation-card')
                .forEach(function(item) {

                    if (item !== card) {
                        item.classList.add('tree-fade-away');
                    }

                });

            /*
             * حركة الشجرة نفسها
             */
            const treeCanvas = document.getElementById('treeCanvas');

            if (treeCanvas) {
                treeCanvas.classList.add('tree-deep-transition');
            }

            /*
             * الانتقال بعد انتهاء الجزء الأساسي
             * من الـ animation
             */
            setTimeout(function() {

                window.location.href = url;

            }, 650);
        }
    </script>

</li>