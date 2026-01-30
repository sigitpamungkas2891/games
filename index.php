<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Kuis Islami – Siap Jadi Milyoder?</title>
  <style>
    * { box-sizing: border-box; font-family: 'Segoe UI', Tahoma, sans-serif; }
    body {
      margin: 0;
      min-height: 100vh;
      background: radial-gradient(circle at top, #1e3c72, #0f2027);
      color: #fff;
      display: flex;
      justify-content: center;
      align-items: center;
    }
    .game {
      width: 100%;
      max-width: 900px;
      background: linear-gradient(180deg, #16213e, #0f3460);
      border-radius: 20px;
      padding: 24px;
      box-shadow: 0 20px 60px rgba(0,0,0,.5);
    }
    h1 { text-align: center; margin-top: 0; }
    .level, .score {
      text-align: center;
      font-size: 14px;
      opacity: .85;
      margin-bottom: 6px;
    }
    .question {
      background: rgba(255,255,255,.08);
      border-radius: 14px;
      padding: 20px;
      font-size: 20px;
      margin-bottom: 20px;
      text-align: center;
    }
    .options {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 16px;
    }
    button.option {
      background: linear-gradient(135deg, #f9a826, #f76b1c);
      border: none;
      border-radius: 14px;
      padding: 18px;
      font-size: 18px;
      font-weight: 600;
      cursor: pointer;
    }
    button.correct { background: linear-gradient(135deg, #2ecc71, #27ae60); color:#fff; }
    button.wrong { background: linear-gradient(135deg, #e74c3c, #c0392b); color:#fff; }
    .footer { text-align: center; font-size: 14px; opacity: .8; margin-top: 15px; }
    .start, .end { text-align: center; }
    .start button, .end button {
      margin-top: 20px;
      padding: 16px 28px;
      font-size: 18px;
      border-radius: 14px;
      border: none;
      background: linear-gradient(135deg, #00c6ff, #0072ff);
      color: #fff;
      font-weight: 600;
      cursor: pointer;
    }
  </style>
</head>
<body>

<div class="game" id="game"></div>

<script>
  // =====================
  // DATA SOAL (10 SOAL)
  // =====================
  const questions = [
    // Level 1 – Mudah
    {
      level: 1,
      q: 'Siapakah nabi terakhir dalam Islam?',
      options: ['Nabi Musa AS', 'Nabi Isa AS', 'Nabi Muhammad SAW', 'Nabi Ibrahim AS'],
      answer: 2
    },
    {
      level: 1,
      q: 'Kitab suci umat Islam adalah …',
      options: ['Taurat', 'Zabur', 'Injil', 'Al-Qur\'an'],
      answer: 3
    },
    {
      level: 1,
      q: 'Rukun Islam yang pertama adalah …',
      options: ['Shalat', 'Puasa', 'Zakat', 'Syahadat'],
      answer: 3
    },
    {
      level: 1,
      q: 'Bulan puasa bagi umat Islam adalah …',
      options: ['Syawal', 'Ramadhan', 'Muharram', 'Dzulhijjah'],
      answer: 1
    },

    // Level 2 – Menengah
    {
      level: 2,
      q: 'Jumlah rukun Islam ada …',
      options: ['3', '4', '5', '6'],
      answer: 2
    },
    {
      level: 2,
      q: 'Shalat wajib dalam sehari semalam berjumlah … rakaat',
      options: ['15', '16', '17', '18'],
      answer: 2
    },
    {
      level: 2,
      q: 'Zakat fitrah wajib ditunaikan pada bulan …',
      options: ['Rajab', 'Sya\'ban', 'Ramadhan', 'Syawal'],
      answer: 2
    },

    // Level 3 – Sulit
    {
      level: 3,
      q: 'Peristiwa hijrah Nabi Muhammad SAW terjadi dari … ke …',
      options: ['Madinah ke Mekah', 'Mekah ke Thaif', 'Mekah ke Madinah', 'Thaif ke Mekah'],
      answer: 2
    },
    {
      level: 3,
      q: 'Surat pertama yang diturunkan dalam Al-Qur\'an adalah …',
      options: ['Al-Fatihah', 'Al-Ikhlas', 'Al-\'Alaq', 'An-Nas'],
      answer: 2
    },
    {
      level: 3,
      q: 'Malaikat yang bertugas menyampaikan wahyu adalah …',
      options: ['Israfil', 'Mikail', 'Izrail', 'Jibril'],
      answer: 3
    }
  ];

  let index = 0;
  let score = 0;
  const game = document.getElementById('game');

  function startScreen() {
    game.innerHTML = `
      <div class="start">
        <h1>Kuis Islami</h1>
        <p>Jawab pertanyaan Islami dari mudah hingga sulit.<br>Siap jadi <b>Milyoder Islami</b>?</p>
        <button onclick="startGame()">Mulai Game</button>
      </div>
    `;
  }

  function startGame() {
    index = 0;
    score = 0;
    renderQuestion();
  }

  function renderQuestion() {
    const data = questions[index];
    game.innerHTML = `
      <h1>Kuis Islami</h1>
      <div class="level">Level ${data.level} | Soal ${index + 1} / 10</div>
      <div class="score">Skor: ${score}</div>
      <div class="question">${data.q}</div>
      <div class="options">
        ${data.options.map((opt, i) => `
          <button class="option" onclick="checkAnswer(${i})">
            ${String.fromCharCode(65+i)}. ${opt}
          </button>
        `).join('')}
      </div>
      <div class="footer">Pilih jawaban A, B, C, atau D</div>
    `;
  }

  function checkAnswer(choice) {
    const data = questions[index];
    const buttons = document.querySelectorAll('.option');
    buttons.forEach(btn => btn.disabled = true);

    if (choice === data.answer) {
      score += 10;
      buttons[choice].classList.add('correct');
      setTimeout(() => {
        index++;
        index < questions.length ? renderQuestion() : endScreen();
      }, 800);
    } else {
      buttons[choice].classList.add('wrong');
      buttons[data.answer].classList.add('correct');
      setTimeout(endScreen, 1200);
    }
  }

  function endScreen() {
    game.innerHTML = `
      <div class="end">
        <h1>Game Selesai</h1>
        <p><b>Skor Akhir:</b></p>
        <h2>${score} / 100</h2>
        <p>${score === 100 ? '🏆 Milyoder Islami!' : 'Terus belajar dan murajaah ✨'}</p>
        <button onclick="startGame()">Main Lagi</button>
      </div>
    `;
  }

  startScreen();
</script>

</body>
</html>
