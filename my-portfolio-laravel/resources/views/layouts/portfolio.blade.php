<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Professional Portfolio</title>
  <style>
    :root {
      --primary: #1b2a49;
      --accent: #00a8e8;
      --bg: #f5f7fa;
      --text: #333;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: "Segoe UI", sans-serif;
    }

    body {
      display: flex;
      min-height: 100vh;
      background: var(--bg);
      color: var(--text);
    }

    /* Sidebar */
    aside {
      width: 280px;
      background: var(--primary);
      color: #fff;
      display: flex;
      flex-direction: column;
      align-items: center;
      padding: 30px 20px;
      position: fixed;
      height: 100%;
      text-align: center;
    }

    aside img {
      width: 120px;
      height: 120px;
      border-radius: 50%;
      border: 3px solid var(--accent);
      margin-bottom: 20px;
    }

    aside h1 {
      font-size: 22px;
      margin-bottom: 5px;
      color: var(--accent);
    }

    aside p {
      font-size: 14px;
      margin-bottom: 30px;
      color: #ddd;
    }

    aside nav a {
      display: block;
      margin: 15px 0;
      text-decoration: none;
      color: #fff;
      font-weight: 500;
      transition: color 0.3s;
    }
    aside nav a:hover {
      color: var(--accent);
    }

    /* Main content */
    main {
      margin-left: 280px;
      padding: 60px;
      flex: 1;
    }

    section {
      margin-bottom: 100px;
      opacity: 0;
      transform: translateY(30px);
      transition: opacity 0.6s, transform 0.6s;
    }
    section.show {
      opacity: 1;
      transform: translateY(0);
    }

    h2 {
      font-size: 28px;
      margin-bottom: 20px;
      color: var(--primary);
    }

    .hero {
      background: linear-gradient(120deg, var(--primary), var(--accent));
      color: #fff;
      padding: 60px;
      border-radius: 12px;
    }
    .hero h2 {
      font-size: 36px;
      margin-bottom: 10px;
    }

    .btn {
      margin-top: 20px;
      padding: 12px 25px;
      border: none;
      border-radius: 6px;
      background: var(--accent);
      color: #fff;
      font-weight: bold;
      cursor: pointer;
      transition: background 0.3s;
    }
    .btn:hover {
      background: #0077b6;
    }

    /* Skills & Projects */
    .grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
    }

    .card {
      background: #fff;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.05);
      transition: transform 0.3s;
    }
    .card:hover {
      transform: translateY(-5px);
    }

    footer {
      text-align: center;
      padding: 20px;
      font-size: 14px;
      color: #666;
    }

    /* Responsive */
    @media (max-width: 768px) {
      body {
        flex-direction: column;
      }
      aside {
        position: relative;
        width: 100%;
        flex-direction: row;
        justify-content: space-between;
        align-items: center;
        padding: 15px 20px;
        height: auto;
        text-align: left;
      }
      aside img {
        width: 50px;
        height: 50px;
        margin: 0;
      }
      aside h1, aside p {
        display: none;
      }
      main {
        margin-left: 0;
        padding: 30px 20px;
      }
      .hero h2 {
        font-size: 28px;
      }
    }
  </style>
</head>
<body>
  <aside>
    <img src="{{ asset('image/profile.jpeg') }}" alt="Profile">

    <h1>KHRIZMAR AARON M. DICHOSO</h1>
    <p>Game Developer | UI/UX Designer</p>
    <nav>
      <a href="#home">Home</a>
      <a href="#skills">Skills</a>
      <a href="#projects">Projects</a>
      <a href="#contact">Contact</a>
    </nav>
  </aside>

  <main>
    <section id="home" class="hero">
      <h2>Hello, I'm Aaron</h2>
      <p id="typing"></p>
      <button class="btn">Download CV</button>
    </section>

    <section id="skills">
      <h2>Skills</h2>
      <div class="grid">
        <div class="card">HTML5 / CSS3</div>
        <div class="card">JavaScript / TypeScript</div>
        <div class="card">React / Angular</div>
        <div class="card">Node.js / Express</div>
        <div class="card">SQL / MongoDB</div>
      </div>
    </section>

    <section id="projects">
      <h2>Projects</h2>
      <div class="grid">
        <div class="card">🌐 Business Website</div>
        <div class="card">📱 Mobile App</div>
        <div class="card">📊 Dashboard</div>
        <div class="card">🛒 E-Commerce</div>
      </div>
    </section>

    <section id="contact">
      <h2>Contact</h2>
      <p>📧 dichosokhrizmaraaron@gmail.com</p>
      <p>📱 09944296079</p>
    </section>

    <footer>
      <p>© 2025 Aaron Dichoso | All Rights Reserved</p>
    </footer>
  </main>

  <script>
    // Typing effect
    const typingText = ["Web Developer", "Frontend Engineer", "Problem Solver"];
    let count = 0, index = 0, currentText = "", letter = "";
    (function type() {
      if (count === typingText.length) count = 0;
      currentText = typingText[count];
      letter = currentText.slice(0, ++index);
      document.getElementById("typing").textContent = letter;
      if (letter.length === currentText.length) {
        count++; index = 0;
        setTimeout(type, 1000);
      } else {
        setTimeout(type, 100);
      }
    })();

    // Scroll reveal
    const sections = document.querySelectorAll("section");
    window.addEventListener("scroll", () => {
      const trigger = window.innerHeight * 0.8;
      sections.forEach(sec => {
        const top = sec.getBoundingClientRect().top;
        if (top < trigger) sec.classList.add("show");
      });
    });
  </script>
</body>
</html>
