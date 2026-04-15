$file = "C:\Users\Galal\OneDrive\الصور\Screenshots\presentation_final.html"
$content = [System.IO.File]::ReadAllText($file, [System.Text.Encoding]::UTF8)

# === 1. CSS INJECTION (before </style>) ===
$cssBlock = @'

        /* NARRATIVE SLIDES — Glassmorphism Design */
        .narrative-slide {
            background: linear-gradient(135deg, #0a0a1a 0%, #1a0a2e 30%, #0d1b2a 70%, #0a0a1a 100%);
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }
        .narrative-slide::before {
            content: '';
            position: absolute;
            top: -50%; left: -50%;
            width: 200%; height: 200%;
            background: radial-gradient(circle at 30% 40%, rgba(212,175,55,0.06) 0%, transparent 50%),
                        radial-gradient(circle at 70% 60%, rgba(147,51,234,0.05) 0%, transparent 50%);
            animation: narrativeBgFloat 20s ease-in-out infinite;
        }
        @keyframes narrativeBgFloat {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            50% { transform: translate(-3%, 3%) rotate(2deg); }
        }
        .narrative-content {
            position: relative;
            z-index: 2;
            max-width: 800px;
            margin: 0 auto;
            padding: 50px 45px;
            background: rgba(255,255,255,0.03);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(212,175,55,0.15);
            border-radius: 24px;
            box-shadow: 0 0 60px rgba(212,175,55,0.06), inset 0 0 30px rgba(255,255,255,0.02);
            text-align: center;
            direction: rtl;
        }
        .narrative-icon {
            font-size: 3.5rem;
            color: var(--accent);
            margin-bottom: 25px;
            display: inline-block;
            animation: narrativeIconPulse 3s ease-in-out infinite;
            text-shadow: 0 0 30px rgba(212,175,55,0.4);
        }
        @keyframes narrativeIconPulse {
            0%, 100% { transform: scale(1); filter: brightness(1); }
            50% { transform: scale(1.08); filter: brightness(1.3); }
        }
        .narrative-title {
            font-size: clamp(1.6rem, 3vw, 2.2rem);
            font-weight: 700;
            background: linear-gradient(135deg, #d4af37, #f5d77a, #d4af37);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 20px;
            line-height: 1.6;
        }
        .narrative-quote {
            font-size: clamp(1rem, 1.8vw, 1.15rem);
            color: rgba(255,255,255,0.75);
            line-height: 2;
            font-style: italic;
            border-right: 3px solid var(--accent);
            padding-right: 20px;
            margin: 25px 0;
            text-align: right;
            font-family: 'Amiri', 'Georgia', serif;
        }
        .narrative-desc {
            font-size: 1rem;
            color: rgba(255,255,255,0.55);
            line-height: 1.9;
            margin-top: 15px;
        }
        .narrative-divider {
            width: 80px;
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--accent), transparent);
            margin: 25px auto;
            position: relative;
        }
        .narrative-divider::after {
            content: '◆';
            position: absolute;
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            color: var(--accent);
            font-size: 0.6rem;
            background: #0a0a1a;
            padding: 0 8px;
        }
        .hero-narrative-sub {
            font-size: 0.95rem;
            color: rgba(255,255,255,0.45);
            font-style: italic;
            margin-top: 10px;
            letter-spacing: 0.5px;
        }
        @media(max-width:768px) {
            .narrative-content { padding: 35px 25px; margin: 0 15px; }
            .narrative-icon { font-size: 2.5rem; }
            .narrative-quote { font-size: 0.95rem; padding-right: 15px; }
        }
    </style>
'@
$content = $content -replace '    </style>\r?\n</head>', "$cssBlock`n</head>"

# === 2. HERO SUBTITLE ===
$heroOld = 'الأمر.' + "`n" + '            </p>' + "`n" + '            <div class="hero-btns'
$heroNew = 'الأمر.' + "`n" + '            </p>' + "`n" + '            <p class="hero-narrative-sub reveal-el reveal-delay-4">' + "`n" + '                ليس مجرد نظام تقني... إنه قصة إنسان فهم أن التعليم يستحق الأفضل' + "`n" + '            </p>' + "`n" + '            <div class="hero-btns'
$content = $content.Replace($heroOld, $heroNew)

# === 3. NARRATIVE SLIDE A (after Hero, before Overview) ===
$slideA = @'

    <!-- SLIDE — ما وراء الكود (NARRATIVE A) -->
    <section class="slide narrative-slide">
        <div class="slide-number">02</div>
        <div class="narrative-content reveal-el">
            <div class="narrative-icon"><i class="fas fa-feather-alt"></i></div>
            <h2 class="narrative-title">ما وراء الكود</h2>
            <div class="narrative-divider"></div>
            <blockquote class="narrative-quote">
                أمسكتُ بالورقة والقلم، ونقشتُ اسمي على رأسها — ليس اسمًا عابرًا في سجلات الحياة، بل هو عنوان قصتي بأكملها.
                بدأتُ كما يفعل الجميع... لكن تلك الكلمات القليلة لم تكن تصف الروح التي تسكنه.
            </blockquote>
            <blockquote class="narrative-quote">
                كتبتُ عن الطفل الذي كان يُجبر على الاستيقاظ كل صباح للذهاب إلى المدرسة، حاملًا حقيبة أثقل من أحلامه الصغيرة — 
                وكيف تعلم الانضباط ليس حبًا في الدرس، بل لأنه كان واجبه الأول في معركة الحياة.
            </blockquote>
            <p class="narrative-desc">
                هذا النظام لم يُولد من فراغ تقني — بل من رحلة إنسان عاش تجربة التعليم بكل تفاصيلها،
                وأدرك أن القوة لا تكمن دائمًا في فعل ما نحب، بل في إيجاد المعنى فيما نفعله.
            </p>
        </div>
    </section>

'@
$heroEndMarker = "SLIDE 2 — OVERVIEW"
$content = $content.Replace($heroEndMarker, "SLIDE A-END -->`n$slideA    <!-- ═══════════════════════════════════════════`n     SLIDE 2 — OVERVIEW")

# === 4. NARRATIVE SLIDE B (after Overview, before Admin) ===
$slideB = @'

    <!-- SLIDE — القصة الحقيقية (NARRATIVE B) -->
    <section class="slide narrative-slide">
        <div class="slide-number">04</div>
        <div class="narrative-content reveal-el">
            <div class="narrative-icon"><i class="fas fa-book-open"></i></div>
            <h2 class="narrative-title">القصة الحقيقية</h2>
            <div class="narrative-divider"></div>
            <blockquote class="narrative-quote">
                هناك أشياء في الحياة لا تُفهم بالعقل وحده، ولا تُلتقط من الكتب.
                أشياء لا تُدركها لأنك تملك مفردات عنها — بل لأنك تدفع ثمنها من داخلك.
            </blockquote>
            <blockquote class="narrative-quote">
                قد تعرف معنى كلمة "المسؤولية"، لكنك لا تفهمها حقًّا إلا عندما تستيقظ يومًا
                وأنت تعلم أن انهيارك ليس خيارًا، وأن التعب ليس عذرًا،
                وأن هناك من يعتمد على تماسكك حتى لو لم تستطع أنت الاعتماد على نفسك.
            </blockquote>
            <p class="narrative-desc">
                نظامنا يفهم المدارس — لأن من بناه يفهم الحياة.
                كل سطر كود يحمل خلفه تجربة حقيقية في عالم التعليم.
            </p>
        </div>
    </section>

'@
$adminMarker = "SLIDE 3 — ADMIN DASHBOARD"
$content = $content.Replace($adminMarker, "SLIDE B-END -->`n$slideB    <!-- ═══════════════════════════════════════════`n     SLIDE 3 — ADMIN DASHBOARD")

# === 5. NARRATIVE SLIDE C (before Impact) ===
$slideC = @'

    <!-- SLIDE — لماذا نبني هذا (NARRATIVE C) -->
    <section class="slide narrative-slide">
        <div class="slide-number">15</div>
        <div class="narrative-content reveal-el">
            <div class="narrative-icon"><i class="fas fa-heart"></i></div>
            <h2 class="narrative-title">لماذا نبني هذا</h2>
            <div class="narrative-divider"></div>
            <blockquote class="narrative-quote">
                أحيانًا، أفكر وأتساءل: من أنا حقًا؟
                لستُ ألقابي الوظيفية، ولا إنجازاتي، ولا حتى أخطائي التي أخجل منها.
                عندما أجرّد نفسي من كل هذا — لا يتبقى في النهاية إلا شيء واحد: هُنا مُجرد إنسان.
            </blockquote>
            <blockquote class="narrative-quote">
                أحلم بباب رزق يُفتح ليُغلق باب حاجة.
                أحلم بأن أستيقظ يومًا، وأشعر بأن ذلك الثقل الذي في صدري قد رحل أخيرًا.
                دعواتي ليست طموحة — إنها مجرد همهمات قلب بسيط، يتمنى أن تكون الحياة ألطف قليلًا.
            </blockquote>
            <p class="narrative-desc">
                كل ميزة في نظامنا بُنيت بفهم إنساني عميق —
                لأن من يبني بإحساس، يصنع ما يُلامس القلوب قبل الشاشات.
            </p>
        </div>
    </section>

'@
$impactMarker = "SLIDE 14 — IMPACT NUMBERS"
$content = $content.Replace($impactMarker, "SLIDE C-END -->`n$slideC    <!-- ═══════════════════════════════════════════`n     SLIDE 14 — IMPACT NUMBERS")

# === 6. NARRATIVE SLIDE D (before Contact/CTA) ===
$slideD = @'

    <!-- SLIDE — أكثر من مجرد نظام (NARRATIVE D) -->
    <section class="slide narrative-slide">
        <div class="slide-number">19</div>
        <div class="narrative-content reveal-el">
            <div class="narrative-icon"><i class="fas fa-star"></i></div>
            <h2 class="narrative-title">أكثر من مجرد نظام</h2>
            <div class="narrative-divider"></div>
            <blockquote class="narrative-quote">
                أدركتُ أنني لستُ مجرد نصف صفحة — بل أنا كتابٌ كامل،
                مليءٌ بالقصص والمعارك والانتصارات الصامتة.
            </blockquote>
            <blockquote class="narrative-quote">
                الحياة لا تُهزمك لتكسرك فقط — أحيانًا تهزمك لتُنقذك من غرورك.
                لتُعلّمك أن الإنسان هشّ... وأن الهشاشة ليست ضعفًا، بل حقيقة.
                وأن أجمل ما في النضج ليس أنك أصبحت تعرف كل شيء —
                بل أنك أصبحت تعرف كم كنت لا تعرف.
            </blockquote>
            <p class="narrative-desc">
                هذا النظام ليس مجرد أكواد وقواعد بيانات — إنه خلاصة رحلة إنسانية كاملة.
                بُني بالإحساس، وصُمم بالتجربة، ويعمل من أجل مستقبل تعليمي يليق بأبنائنا.
            </p>
        </div>
    </section>

'@
$contactMarker = "SLIDE 16 — CONTACT / CTA"
$content = $content.Replace($contactMarker, "SLIDE D-END -->`n$slideD    <!-- ═══════════════════════════════════════════`n     SLIDE 16 — CONTACT / CTA")

# === WRITE OUTPUT ===
[System.IO.File]::WriteAllText($file, $content, [System.Text.Encoding]::UTF8)
Write-Host "SUCCESS: All narrative slides and CSS injected into presentation_final.html"
