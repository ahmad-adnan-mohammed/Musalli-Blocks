<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>404 - Lost in Space</title>
  <style>
    :root {
      --bg-color: #0f172a;
      --text-main: #f8fafc;
      --text-muted: #94a3b8;
      --accent: #38bdf8;
      --accent-hover: #0284c7;
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
      background-color: var(--bg-color);
      background-image: 
        radial-gradient(white, rgba(255,255,255,.2) 2px, transparent 3px),
        radial-gradient(white, rgba(255,255,255,.15) 1px, transparent 2px);
      background-size: 120px 120px, 70px 70px;
      background-position: 0 0, 35px 35px;
      color: var(--text-main);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 1.5rem;
      text-align: center;
    }

    .container {
      max-width: 480px;
      width: 100%;
    }

    .illustration {
      width: 180px;
      height: 180px;
      margin: 0 auto 1.5rem;
      animation: float 4s ease-in-out infinite;
    }

    @keyframes float {
      0%, 100% { transform: translateY(0px) rotate(0deg); }
      50% { transform: translateY(-14px) rotate(4deg); }
    }

    h1 {
      font-size: clamp(4.5rem, 15vw, 6.5rem);
      font-weight: 800;
      line-height: 1;
      letter-spacing: -2px;
      background: linear-gradient(135deg, #38bdf8, #818cf8);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      margin-bottom: 0.5rem;
    }

    h2 {
      font-size: 1.5rem;
      font-weight: 600;
      margin-bottom: 0.75rem;
    }

    p {
      color: var(--text-muted);
      line-height: 1.6;
      margin-bottom: 2rem;
    }

    .actions {
      display: flex;
      gap: 0.75rem;
      justify-content: center;
      flex-wrap: wrap;
    }

    .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      padding: 0.75rem 1.5rem;
      border-radius: 9999px;
      font-weight: 600;
      font-size: 0.95rem;
      text-decoration: none;
      cursor: pointer;
      transition: transform 0.15s ease, background-color 0.2s ease;
      border: none;
    }

    .btn:active {
      transform: scale(0.97);
    }

    .btn-primary {
      background-color: var(--accent);
      color: #0f172a;
    }

    .btn-primary:hover {
      background-color: var(--accent-hover);
      color: #ffffff;
    }

    .btn-secondary {
      background-color: rgba(255, 255, 255, 0.08);
      color: var(--text-main);
      border: 1px solid rgba(255, 255, 255, 0.15);
    }

    .btn-secondary:hover {
      background-color: rgba(255, 255, 255, 0.15);
    }
  </style>
</head>
<body>

  <main class="container">
    <!-- Inline SVG Astronaut & Planet Illustration -->
    <svg class="illustration" viewBox="0 0 200 200" fill="none" xmlns="http://w3.org" aria-hidden="true">
      <!-- Planet -->
      <circle cx="150" cy="45" r="18" fill="#818cf8" opacity="0.85"/>
      <ellipse cx="150" cy="45" rx="30" ry="6" transform="rotate(-20 150 45)" stroke="#38bdf8" stroke-width="2.5"/>
      <!-- Backpack -->
      <rect x="64" y="82" width="72" height="54" rx="14" fill="#64748b"/>
      <!-- Body -->
      <rect x="72" y="92" width="56" height="58" rx="22" fill="#f8fafc"/>
      <!-- Chest Control Box -->
      <rect x="88" y="108" width="24" height="16" rx="4" fill="#cbd5e1"/>
      <circle cx="94" cy="116" r="2.5" fill="#ef4444"/>
      <circle cx="101" cy="116" r="2.5" fill="#38bdf8"/>
      <!-- Arms -->
      <path d="M72 104C54 96 46 82 52 72" stroke="#f8fafc" stroke-width="14" stroke-linecap="round"/>
      <path d="M128 104C146 112 154 124 148 134" stroke="#f8fafc" stroke-width="14" stroke-linecap="round"/>
      <!-- Legs -->
      <path d="M86 146L78 172" stroke="#f8fafc" stroke-width="15" stroke-linecap="round"/>
      <path d="M114 146L124 170" stroke="#f8fafc" stroke-width="15" stroke-linecap="round"/>
      <!-- Helmet -->
      <circle cx="100" cy="66" r="32" fill="#f8fafc"/>
      <!-- Visor -->
      <rect x="78" y="50" width="44" height="30" rx="15" fill="#1e293b"/>
      <!-- Visor Reflection -->
      <path d="M86 58C90 54 98 54 104 56" stroke="#38bdf8" stroke-width="3" stroke-linecap="round"/>
      <!-- Antenna -->
      <line x1="100" y1="34" x2="100" y2="22" stroke="#94a3b8" stroke-width="3" stroke-linecap="round"/>
      <circle cx="100" cy="20" r="4" fill="#38bdf8"/>
    </svg>

    <h1>404</h1>
    <h2>Houston, we have a problem.</h2>
    <p>
      The page you're looking for drifted into deep space or never existed in this galaxy.
    </p>

    <div class="actions">
      <a href="/" class="btn btn-primary">Beam Me Home</a>
      <button onclick="history.back()" class="btn btn-secondary">Go Back</button>
    </div>
  </main>

</body>
</html>
