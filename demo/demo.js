// Quiz Master — browser demo for GitHub Pages.
// GitHub Pages cannot run PHP or MySQL, so this file plays the server's part:
// it keeps the same data as database.sql in localStorage (each visitor gets
// their own copy) and draws the same pages and markup as the PHP version.

(function () {
  "use strict";

  const STORE_KEY = "quiz-master-demo-v1";
  const USER_KEY = "quiz-master-demo-user";
  const REPO_URL = "https://github.com/saljutyli/quiz-master";

  /* ===== Demo data (same as database.sql) ===== */
  function seedData() {
    const choiceRows = [
      [1, "لغة برمجة", 0], [1, "لغة ترميز لبناء هيكل صفحات الويب", 1], [1, "قاعدة بيانات", 0], [1, "خادم ويب", 0],
      [2, "<link>", 0], [2, "<a>", 1], [2, "<href>", 0], [2, "<url>", 0],
      [3, "تنسيق وتصميم الصفحات", 1], [3, "تخزين البيانات", 0], [3, "تشغيل الخادم", 0], [3, "إدارة الملفات", 0],
      [4, "background", 0], [4, "font-color", 0], [4, "color", 1], [4, "text-color", 0],
      [5, "تنسيق الألوان فقط", 0], [5, "إضافة التفاعل والمنطق للصفحة", 1], [5, "تخزين الصور", 0], [5, "إنشاء قاعدة البيانات", 0],
      [6, "GET", 0], [6, "POST", 1], [6, "HEAD", 0], [6, "LINK", 0],
      [7, "start_session()", 0], [7, "session_open()", 0], [7, "session_start()", 1], [7, "session_begin()", 0],
      [8, "دمج مدخلات المستخدم مباشرة في نص الاستعلام", 0], [8, "استخدام prepare() مع تمرير القيم في execute()", 1],
      [8, "إخفاء رسائل الخطأ فقط", 0], [8, "استخدام GET بدل POST", 0],
      [9, "INSERT", 0], [9, "UPDATE", 0], [9, "SELECT", 1], [9, "DELETE", 0],
    ];

    return {
      users: [
        { id: 1, name: "المدرب", email: "test@gmail.com", password: "Aa123", role: "coach" },
        { id: 2, name: "المتدرب", email: "tst@gmail.com", password: "Aa123", role: "trainee" },
      ],
      scenarios: [
        { id: 1, title: "المستوى: مبتدئ", description: "بداية الفهم واختبار الأساسيات", difficulty: "easy", points: 10, is_active: 1 },
        { id: 2, title: "المستوى: متقدم", description: "هل أنت جاهز لرفع المستوى وإثبات قدرتك؟", difficulty: "medium", points: 15, is_active: 1 },
        { id: 3, title: "المستوى: محترف", description: "هل أنت جاهز للتحدي؟", difficulty: "hard", points: 20, is_active: 1 },
      ],
      questions: [
        { id: 1, scenario_id: 1, question_text: "ما هو HTML؟", order_no: 1 },
        { id: 2, scenario_id: 1, question_text: "أي وسم يُستخدم لإضافة رابط في الصفحة؟", order_no: 2 },
        { id: 3, scenario_id: 1, question_text: "ما وظيفة CSS؟", order_no: 3 },
        { id: 4, scenario_id: 2, question_text: "أي خاصية CSS تغيّر لون النص؟", order_no: 1 },
        { id: 5, scenario_id: 2, question_text: "ما دور JavaScript في صفحة الويب؟", order_no: 2 },
        { id: 6, scenario_id: 2, question_text: "أي طريقة ترسل بيانات النموذج داخل جسم الطلب بدل الرابط؟", order_no: 3 },
        { id: 7, scenario_id: 3, question_text: "أي دالة في PHP تبدأ الجلسة (Session)؟", order_no: 1 },
        { id: 8, scenario_id: 3, question_text: "ما أفضل طريقة لحماية الاستعلامات من حقن SQL عند استخدام PDO؟", order_no: 2 },
        { id: 9, scenario_id: 3, question_text: "أي أمر SQL يُستخدم لجلب البيانات من جدول؟", order_no: 3 },
      ],
      choices: choiceRows.map(([question_id, choice_text, is_correct], i) => ({ id: i + 1, question_id, choice_text, is_correct })),
      attempts: [],
      answers: [],
    };
  }

  /* ===== Storage ===== */
  function loadData() {
    try {
      const saved = JSON.parse(localStorage.getItem(STORE_KEY));
      if (saved && Array.isArray(saved.users)) return saved;
    } catch (e) {
      /* broken or missing data: start again from the demo data */
    }
    const fresh = seedData();
    localStorage.setItem(STORE_KEY, JSON.stringify(fresh));
    return fresh;
  }

  const db = loadData();
  const saveData = () => localStorage.setItem(STORE_KEY, JSON.stringify(db));
  const nextId = (list) => list.reduce((max, row) => Math.max(max, row.id), 0) + 1;

  /* ===== Helpers ===== */
  const params = new URLSearchParams(location.search);
  const page = document.body.dataset.page;
  const access = document.body.dataset.access || "user";

  function e(value) {
    return String(value ?? "").replace(/[&<>"']/g, (c) => (
      { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c]
    ));
  }

  function now() {
    const d = new Date();
    const p = (n) => String(n).padStart(2, "0");
    return `${d.getFullYear()}-${p(d.getMonth() + 1)}-${p(d.getDate())} ${p(d.getHours())}:${p(d.getMinutes())}:${p(d.getSeconds())}`;
  }

  function pointsLabel(points) {
    return points + (points >= 3 && points <= 10 ? " نقاط" : " نقطة");
  }

  const byOrder = (a, b) => (a.order_no ?? 1e9) - (b.order_no ?? 1e9) || a.id - b.id;
  const questionsOf = (scenarioId) => db.questions.filter((q) => q.scenario_id === scenarioId).sort(byOrder);
  const choicesOf = (questionId) => db.choices.filter((c) => c.question_id === questionId);
  const scenarioById = (id) => db.scenarios.find((s) => s.id === id);

  /* ===== Session ===== */
  const currentUser = db.users.find((u) => u.id === Number(localStorage.getItem(USER_KEY))) || null;
  const isCoach = currentUser && currentUser.role === "coach";

  // Same rules as auth.php: guests go to login, trainees cannot open coach pages.
  if (access === "guest" && currentUser) {
    location.replace("home.html");
    return;
  }
  if (access !== "guest" && !currentUser) {
    location.replace("index.html");
    return;
  }
  if (access === "coach" && !isCoach) {
    location.replace("home.html");
    return;
  }

  /* ===== Shared header and footer ===== */
  function header() {
    let nav = "";
    if (currentUser) {
      const links = [
        ["home.html", "الصفحة الرئيسية"],
        ["scenarios.html", "السيناريوهات"],
        ["result.html", "النتائج"],
      ];
      if (isCoach) links.push(["admin.html", "لوحة المدرب"]);
      const here = location.pathname.split("/").pop() || "index.html";
      nav = `
        <nav class="right-nav">
          <ul class="nav">
            ${links.map(([href, label]) => `<li><a href="${href}"${href === here ? ' class="active"' : ""}>${label}</a></li>`).join("")}
            <li><a href="#" id="logout">تسجيل الخروج</a></li>
          </ul>
        </nav>`;
    }

    return `
      <header class="main-header">
        <div class="left-info">
          <h1 class="logo">Quiz Master</h1>
          ${currentUser ? `<p class="user-name"><img class="logo-header" src="img/img-usser.png" width="35" height="35" alt=""> ${e(currentUser.name)}</p>` : ""}
        </div>
        ${nav}
      </header>
      <div class="demo-bar">
        <span>نسخة تجريبية تعمل في المتصفح، وبياناتك تنحفظ في جهازك فقط.</span>
        <button type="button" id="demo-reset">إعادة ضبط البيانات</button>
        <a href="${REPO_URL}" target="_blank" rel="noopener">الكود على GitHub</a>
      </div>`;
  }

  function footer() {
    return `
      <footer>
        <p dir="ltr">Follow us on social media apps:</p>
        <div class="social-icons">
          <a href="https://x.com" target="_blank" rel="noopener"><img src="https://cdn.simpleicons.org/x/000000" width="30" alt="X"></a>
          <a href="https://instagram.com" target="_blank" rel="noopener"><img src="https://cdn-icons-png.flaticon.com/512/2111/2111463.png" width="25" alt="Instagram"></a>
          <a href="https://youtube.com" target="_blank" rel="noopener"><img src="https://cdn-icons-png.flaticon.com/512/1384/1384060.png" width="25" alt="YouTube"></a>
          <a href="https://www.tiktok.com" target="_blank" rel="noopener"><img src="https://cdn-icons-png.flaticon.com/512/3046/3046126.png" width="25" alt="TikTok"></a>
        </div>
      </footer>`;
  }

  /* ===== Pages ===== */
  const pages = {};

  pages.login = () => `
    <section id="login">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-lg-10 col-xl-9">
            <div class="card shadow login-box">
              <div class="login-img"><img src="img/img_Login.jpg" alt=""></div>
              <div class="login-form">
                <h3 class="text-center mb-4">تسجيل الدخول</h3>
                <div class="alert alert-danger" id="login-error" hidden>الإيميل أو كلمة المرور غير صحيحة</div>
                <form id="login-form">
                  <div class="mb-3 user">
                    <label class="form-label" for="email">البريد الإلكتروني</label>
                    <input type="email" name="email" id="email" class="form-control" placeholder="ادخل بريدك" autocomplete="username" required>
                    <i class="fa-solid fa-user"></i>
                  </div>
                  <div class="mb-3 pass">
                    <label class="form-label" for="password">كلمة المرور</label>
                    <input type="password" name="password" id="password" class="form-control" placeholder="كلمة المرور" autocomplete="current-password" required>
                    <i class="fa-solid fa-eye eye open" title="إظهار كلمة المرور"></i>
                    <i class="fa-solid fa-eye-slash eye close" title="إخفاء كلمة المرور"></i>
                  </div>
                  <button type="submit" class="btn btn-primary w-100">دخول</button>
                </form>
                <div class="demo-accounts">
                  <p>جرّب بحساب تجريبي:</p>
                  <button type="button" class="dash-btn" data-email="test@gmail.com">مدرب</button>
                  <button type="button" class="dash-btn" data-email="tst@gmail.com">متدرب</button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>`;

  pages.home = () => {
    const card = (img, title, text, href, button) => `
      <div class="home-card">
        <img class="home-card-img" src="${img}" alt="">
        <div class="home-card-content">
          <h2>${title}</h2>
          <p>${text}</p>
          <a class="home-btn" href="${href}">${button}</a>
        </div>
      </div>`;

    return `
      <div class="home-container">
        <div class="home-top">
          <div class="home-welcome">
            <h1>مرحباً بك، <span>${e(currentUser.name)}</span> 👋</h1>
            <p>
              هنا تبدأ رحلتك نحو التعلم والتطور بأسلوب بسيط واحترافي،<br>
              نوفر لك بيئة متكاملة تساعدك على اكتساب المهارات، متابعة تقدمك،
              والوصول إلى أهدافك بثقة.
            </p>
          </div>
          <img class="home-avatar" src="img/img-Home.jpg" alt="">
        </div>
        <div class="home-grid">
          ${isCoach ? card("img/img-Dashboard-btn.jpg", "لوحة المدرب", "إدارة المحتوى + السيناريوهات + التقارير", "admin.html", "الدخول إلى لوحة المدرب") : ""}
          ${card("img/img-Start-btn.jpg", "السيناريوهات", "عرض السيناريوهات المتاحة", "scenarios.html", "استعراض السيناريوهات")}
          ${card("img/img-Result-btn.jpg", "النتائج", isCoach ? "متابعة أداء المتدربين والاختبارات" : "متابعة نتائج اختباراتك", "result.html", "عرض النتائج")}
        </div>
      </div>`;
  };

  const levels = {
    easy: { label: "سهل", level: "مبتدئ 🧩", img: "img/img-Easy.jpeg", btn: "btn-success" },
    medium: { label: "متوسط", level: "متقدم ⚡️", img: "img/img-Medium.jpeg", btn: "btn-warning" },
    hard: { label: "صعب", level: "محترف 🔥", img: "img/img-Hard.jpeg", btn: "btn-danger" },
  };
  const levelOrder = { easy: 0, medium: 1, hard: 2 };

  pages.scenarios = () => {
    const list = db.scenarios
      .filter((s) => s.is_active)
      .sort((a, b) => levelOrder[a.difficulty] - levelOrder[b.difficulty] || a.id - b.id);

    return `
      <main class="container page">
        <h3 class="title">السيناريوهات التدريبية</h3>
        <p class="subtitle">اختر سيناريو وابدأ التدريب</p>
        <div class="search-box mb-4">
          <input type="search" id="scenario-search" class="form-control" placeholder="ابحث عن سيناريو...">
          <i class="fa fa-search"></i>
        </div>
        ${list.length ? "" : '<p class="empty-state">لا توجد سيناريوهات متاحة حاليًا.</p>'}
        <div class="row g-4">
          ${list.map((s) => {
            const lv = levels[s.difficulty] || levels.easy;
            return `
              <div class="col-md-4 scenario-item">
                <div class="card shadow-sm p-3">
                  <img src="${lv.img}" alt="">
                  <h5 class="card-title">${e(s.title)}</h5>
                  <p class="card-text">${e(s.description)}</p>
                  <div class="d-flex justify-content-between mb-3">
                    <span class="badge badge-${e(s.difficulty)}">${lv.label} · ${lv.level}</span>
                    <span>${pointsLabel(s.points)}</span>
                  </div>
                  <a href="questions.html?id=${s.id}" class="btn ${lv.btn}">ابدأ السيناريو</a>
                </div>
              </div>`;
          }).join("")}
        </div>
        <p class="empty-state" id="no-match" hidden>لا يوجد سيناريو بهذا الاسم.</p>
      </main>`;
  };

  pages.questions = () => {
    const scenario = scenarioById(Number(params.get("id")));
    if (!scenario) {
      location.replace("scenarios.html");
      return "";
    }
    const list = questionsOf(scenario.id);
    document.title = `${scenario.title} | Quiz Master`;

    return `
      <main class="container page quiz-page">
        <h3 class="title">${e(scenario.title)}</h3>
        <p class="subtitle">${e(scenario.description)}</p>
        ${!list.length ? `
          <p class="empty-state">لا توجد أسئلة في هذا السيناريو بعد.</p>
          <a class="btn btn-secondary btn-lg" href="scenarios.html">الرجوع إلى السيناريوهات</a>` : `
          <form id="quiz-form" class="quiz-form" data-scenario="${scenario.id}">
            ${list.map((q, i) => `
              <fieldset class="question-card">
                <legend><span class="question-num">${i + 1}/${list.length}</span> ${e(q.question_text)}</legend>
                ${choicesOf(q.id).map((c) => `
                  <label class="choice">
                    <input type="radio" name="answer-${q.id}" value="${c.id}" required>
                    <span>${e(c.choice_text)}</span>
                  </label>`).join("")}
              </fieldset>`).join("")}
            <button type="submit" class="btn btn-primary btn-lg">عرض النتيجة</button>
          </form>`}
      </main>`;
  };

  function attemptSummary(attempt) {
    const answers = db.answers.filter((a) => a.attempt_id === attempt.id);
    const correct = answers.filter((a) => a.is_correct).length;
    const total = questionsOf(attempt.scenario_id).length || answers.length;
    return { correct, total, wrong: Math.max(total - correct, 0) };
  }

  pages.result = () => {
    const attemptId = Number(params.get("attempt"));
    let attempt = attemptId ? db.attempts.find((a) => a.id === attemptId) : null;
    if (attempt && !isCoach && attempt.user_id !== currentUser.id) attempt = null;

    if (attempt) {
      const s = scenarioById(attempt.scenario_id);
      const { correct, total, wrong } = attemptSummary(attempt);
      return `
        <div class="result-wrapper">
          <div class="result-icon"><i class="fa ${attempt.passed ? "fa-trophy" : "fa-rotate-right"}"></i></div>
          <h1 class="result-title">${attempt.passed ? "تهانينا! أنهيت السيناريو بنجاح" : "أنهيت السيناريو، حاول مرة ثانية لرفع نتيجتك"}</h1>
          <p class="result-label">${e(s ? s.title : "")}</p>
          <div class="result-score">${correct}/${total}</div>
          <p class="result-label">النتيجة الإجمالية (${attempt.score}%)</p>
          <div class="result-stats">
            <div class="stat-card stat-wrong">
              <i class="fa fa-times-circle"></i>
              <span class="stat-num">${wrong}</span>
              <span class="stat-text">إجابات خاطئة</span>
            </div>
            <div class="stat-card stat-right">
              <i class="fa fa-check-circle"></i>
              <span class="stat-num">${correct}</span>
              <span class="stat-text">إجابات صحيحة</span>
            </div>
          </div>
          <div class="result-actions">
            <a class="btn btn-primary btn-lg" href="questions.html?id=${attempt.scenario_id}"><i class="fa fa-redo"></i> أعد المحاولة</a>
            <a class="btn btn-secondary btn-lg" href="home.html"><i class="fa fa-home"></i> الصفحة الرئيسية</a>
          </div>
        </div>`;
    }

    const history = db.attempts
      .filter((a) => a.user_id === currentUser.id)
      .sort((a, b) => b.id - a.id);

    return `
      <main class="container page">
        <h3 class="title">نتائجي</h3>
        <p class="subtitle">كل السيناريوهات اللي أنهيتها ونتيجتك في كل محاولة</p>
        ${!history.length ? `
          <p class="empty-state">ما عندك نتائج للحين. ابدأ أول سيناريو وبتظهر نتيجتك هنا.</p>
          <a class="btn btn-primary btn-lg results-cta" href="scenarios.html">استعراض السيناريوهات</a>` : `
          <div class="history-list">
            ${history.map((a) => `
              <a class="history-item" href="result.html?attempt=${a.id}">
                <span class="history-title">${e((scenarioById(a.scenario_id) || {}).title)}</span>
                <span class="history-date">${e(a.finished_at)}</span>
                <span class="history-score ${a.passed ? "pass" : "fail"}">${a.score}%</span>
              </a>`).join("")}
          </div>`}
      </main>`;
  };

  pages.admin = () => {
    const results = [...db.attempts].sort((a, b) => b.id - a.id).slice(0, 24);
    const stat = (title, n) => `<div class="dash-card"><h3>${title}</h3><p class="dash-num">${n}</p></div>`;

    return `
      <div class="dash-layout">
        <aside class="dash-sidebar">
          <h2 class="dash-sidebar-title">Dashboard</h2>
          <a class="dash-sidebar-link active" data-page="home" href="#home">Home</a>
          <a class="dash-sidebar-link" data-page="scenarios" href="#scenarios">Scenarios</a>
          <a class="dash-sidebar-link" data-page="questions" href="#questions">Questions</a>
          <a class="dash-sidebar-link" data-page="results" href="#results">Results</a>
        </aside>
        <main class="dash-main">
          <section id="home" class="dash-page active">
            <h2 class="dash-title">Home</h2>
            <div class="dash-grid">
              ${stat("المستخدمين", db.users.length)}
              ${stat("السيناريوهات", db.scenarios.length)}
              ${stat("الأسئلة", db.questions.length)}
              ${stat("النتائج", db.attempts.length)}
            </div>
          </section>
          <section id="scenarios" class="dash-page">
            <h2 class="dash-title">Scenarios</h2>
            <div class="dash-card">
              <h3>إدارة السيناريوهات</h3>
              <p>إضافة / تعديل / حذف السيناريوهات</p>
              <a class="dash-btn" href="manage_scenarios.html">الدخول</a>
            </div>
          </section>
          <section id="questions" class="dash-page">
            <h2 class="dash-title">Questions</h2>
            <div class="dash-card">
              <h3>إدارة الأسئلة</h3>
              <p>إضافة / تعديل / حذف الأسئلة</p>
              <a class="dash-btn" href="manage_questions.html">الدخول</a>
            </div>
          </section>
          <section id="results" class="dash-page">
            <h2 class="dash-title">Results</h2>
            ${!results.length ? `
              <div class="dash-card"><p>لا توجد نتائج بعد. ستظهر هنا بعد أن يُنهي المتدربون أول سيناريو.</p></div>` : `
              <div class="dash-grid">
                ${results.map((a) => {
                  const u = db.users.find((x) => x.id === a.user_id) || {};
                  const s = scenarioById(a.scenario_id) || {};
                  return `
                    <div class="dash-card result-card">
                      <div class="dash-result-top">
                        <img src="img/img-usser.png" alt="" width="35" height="35">
                        <div><h3>${e(u.name)}</h3><p>${e(s.title)}</p></div>
                      </div>
                      <div class="dash-result-score">${a.score}%</div>
                    </div>`;
                }).join("")}
              </div>`}
          </section>
        </main>
      </div>`;
  };

  const difficultyNames = { easy: "سهل", medium: "متوسط", hard: "صعب" };
  const difficultySelect = (selected) => `
    <select name="difficulty" class="form-select">
      ${Object.entries(difficultyNames).map(([v, l]) => `<option value="${v}"${v === selected ? " selected" : ""}>${l}</option>`).join("")}
    </select>`;

  pages.manage_scenarios = () => `
    <main class="container page manage-page">
      <a class="back-link" href="admin.html#scenarios"><i class="fa fa-arrow-right"></i> لوحة المدرب</a>
      <h3 class="title">إدارة السيناريوهات</h3>
      <form class="manage-card" data-action="add-scenario">
        <h4>سيناريو جديد</h4>
        <div class="manage-row">
          <input type="text" name="title" class="form-control" placeholder="العنوان" required>
          <input type="text" name="description" class="form-control" placeholder="الوصف" required>
        </div>
        <div class="manage-row">
          ${difficultySelect("easy")}
          <input type="number" name="points" class="form-control" placeholder="النقاط" min="0" value="10" required>
          <label class="check"><input type="checkbox" name="is_active" checked> ظاهر للمتدربين</label>
        </div>
        <button name="add" class="dash-btn">إضافة</button>
      </form>
      ${[...db.scenarios].sort((a, b) => a.id - b.id).map((s) => `
        <form class="manage-card" data-action="edit-scenario" data-id="${s.id}">
          <div class="manage-row">
            <input type="text" name="title" class="form-control" value="${e(s.title)}" required>
            <input type="text" name="description" class="form-control" value="${e(s.description)}" required>
          </div>
          <div class="manage-row">
            ${difficultySelect(s.difficulty)}
            <input type="number" name="points" class="form-control" min="0" value="${s.points}" required>
            <label class="check"><input type="checkbox" name="is_active"${s.is_active ? " checked" : ""}> ظاهر للمتدربين</label>
          </div>
          <div class="manage-actions">
            <button name="update" class="dash-btn">تعديل</button>
            <button name="delete" class="dash-btn danger" formnovalidate data-confirm="حذف السيناريو بكل أسئلته ونتائجه؟">حذف</button>
          </div>
        </form>`).join("")}
    </main>`;

  pages.manage_questions = () => {
    const list = [...db.questions].sort((a, b) => a.scenario_id - b.scenario_id || a.id - b.id);
    return `
      <main class="container page manage-page">
        <a class="back-link" href="admin.html#questions"><i class="fa fa-arrow-right"></i> لوحة المدرب</a>
        <h3 class="title">إدارة الأسئلة</h3>
        <div class="alert alert-danger" id="manage-error" hidden>أضف خيارين على الأقل وحدّد الإجابة الصحيحة.</div>
        <form class="manage-card" data-action="add-question">
          <h4>سؤال جديد</h4>
          <div class="manage-row">
            <select name="scenario_id" class="form-select" required>
              ${[...db.scenarios].sort((a, b) => a.id - b.id).map((s) => `<option value="${s.id}">${e(s.title)}</option>`).join("")}
            </select>
            <input type="text" name="question_text" class="form-control" placeholder="السؤال" required>
          </div>
          <p class="manage-hint">اكتب الخيارات وحدّد الإجابة الصحيحة:</p>
          ${[0, 1, 2, 3].map((i) => `
            <div class="choice-input">
              <input type="radio" name="correct" value="${i}"${i === 0 ? " required" : ""}>
              <input type="text" name="choice-${i}" class="form-control" placeholder="الخيار ${i + 1}">
            </div>`).join("")}
          <button name="add" class="dash-btn">إضافة</button>
        </form>
        ${list.map((q) => `
          <form class="manage-card" data-action="edit-question" data-id="${q.id}">
            <h4>${e((scenarioById(q.scenario_id) || {}).title)} <small>(${choicesOf(q.id).length} خيارات)</small></h4>
            <input type="text" name="question_text" class="form-control" value="${e(q.question_text)}" required>
            <div class="manage-actions">
              <button name="update" class="dash-btn">تعديل</button>
              <button name="delete" class="dash-btn danger" formnovalidate data-confirm="حذف السؤال وخياراته؟">حذف</button>
            </div>
          </form>`).join("")}
      </main>`;
  };

  /* ===== Form actions (what the PHP pages do on POST) ===== */
  function deleteQuestion(id) {
    db.answers = db.answers.filter((a) => a.question_id !== id);
    db.choices = db.choices.filter((c) => c.question_id !== id);
    db.questions = db.questions.filter((q) => q.id !== id);
  }

  function deleteScenario(id) {
    const attemptIds = db.attempts.filter((a) => a.scenario_id === id).map((a) => a.id);
    db.answers = db.answers.filter((a) => !attemptIds.includes(a.attempt_id));
    db.attempts = db.attempts.filter((a) => a.scenario_id !== id);
    questionsOf(id).forEach((q) => deleteQuestion(q.id));
    db.scenarios = db.scenarios.filter((s) => s.id !== id);
  }

  function scenarioFields(form) {
    return {
      title: form.title.value.trim(),
      description: form.description.value.trim(),
      difficulty: difficultyNames[form.difficulty.value] ? form.difficulty.value : "easy",
      points: Math.max(0, parseInt(form.points.value, 10) || 0),
      is_active: form.is_active.checked ? 1 : 0,
    };
  }

  function handleSubmit(event) {
    const form = event.target;
    const button = event.submitter;

    if (form.id === "login-form") {
      event.preventDefault();
      const user = db.users.find((u) => u.email === form.email.value.trim() && u.password === form.password.value);
      if (!user) {
        document.getElementById("login-error").hidden = false;
        return;
      }
      localStorage.setItem(USER_KEY, String(user.id));
      location.href = "home.html";
      return;
    }

    if (form.id === "quiz-form") {
      event.preventDefault();
      const scenarioId = Number(form.dataset.scenario);
      const list = questionsOf(scenarioId);
      const attempt = { id: nextId(db.attempts), user_id: currentUser.id, scenario_id: scenarioId, score: 0, started_at: now(), finished_at: now(), passed: 0 };
      let correct = 0;
      list.forEach((q) => {
        const picked = form.querySelector(`input[name="answer-${q.id}"]:checked`);
        const choice = picked && db.choices.find((c) => c.id === Number(picked.value) && c.question_id === q.id);
        if (!choice) return;
        if (choice.is_correct) correct++;
        db.answers.push({ id: nextId(db.answers), attempt_id: attempt.id, question_id: q.id, choice_id: choice.id, is_correct: choice.is_correct ? 1 : 0 });
      });
      attempt.score = list.length ? Math.round((correct / list.length) * 100) : 0;
      attempt.passed = attempt.score >= 50 ? 1 : 0;
      db.attempts.push(attempt);
      saveData();
      location.href = `result.html?attempt=${attempt.id}`;
      return;
    }

    const action = form.dataset.action;
    if (!action) return;
    event.preventDefault();
    const id = Number(form.dataset.id);
    const name = button ? button.name : "";

    if (action === "add-scenario") {
      db.scenarios.push({ id: nextId(db.scenarios), ...scenarioFields(form) });
    } else if (action === "edit-scenario" && name === "update") {
      Object.assign(scenarioById(id), scenarioFields(form));
    } else if (action === "edit-scenario" && name === "delete") {
      deleteScenario(id);
    } else if (action === "add-question") {
      const texts = [0, 1, 2, 3].map((i) => form[`choice-${i}`].value.trim());
      const correct = Number((form.querySelector('input[name="correct"]:checked') || {}).value);
      if (texts.filter(Boolean).length < 2 || !texts[correct]) {
        document.getElementById("manage-error").hidden = false;
        return;
      }
      const question = { id: nextId(db.questions), scenario_id: Number(form.scenario_id.value), question_text: form.question_text.value.trim(), order_no: null };
      db.questions.push(question);
      texts.forEach((text, i) => {
        if (text) db.choices.push({ id: nextId(db.choices), question_id: question.id, choice_text: text, is_correct: i === correct ? 1 : 0 });
      });
    } else if (action === "edit-question" && name === "update") {
      db.questions.find((q) => q.id === id).question_text = form.question_text.value.trim();
    } else if (action === "edit-question" && name === "delete") {
      deleteQuestion(id);
    }

    saveData();
    location.reload();
  }

  /* ===== Draw the page ===== */
  const content = (pages[page] || pages.login)();
  if (!content) return;

  document.body.insertAdjacentHTML("afterbegin", header() + content);
  document.body.insertAdjacentHTML("beforeend", footer());

  document.addEventListener("submit", handleSubmit);

  document.addEventListener("click", (event) => {
    const target = event.target;
    if (target.id === "logout") {
      event.preventDefault();
      localStorage.removeItem(USER_KEY);
      location.href = "index.html";
    } else if (target.id === "demo-reset") {
      if (confirm("ترجع البيانات التجريبية زي أول وتنحذف نتائجك وتعديلاتك؟")) {
        localStorage.removeItem(STORE_KEY);
        location.reload();
      }
    } else if (target.dataset && target.dataset.email) {
      document.getElementById("email").value = target.dataset.email;
      document.getElementById("password").value = "Aa123";
    }
  });
})();
