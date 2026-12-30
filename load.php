<?php
ini_set('display_errors', '0');
error_reporting(0);


if (
    !isset($_GET['id']) || 
    !preg_match('/^[a-zA-Z0-9,-]{10,128}$/', $_GET['id'])
) {
    http_response_code(400);
    exit;
}

$request_id = $_GET['id'];


session_write_close(); 
session_id($request_id);
session_start();


if (isset($_GET['check'])) {
    header('Content-Type: application/json');

    if (isset($_SESSION['redirect'])) {
        echo json_encode(['redirect' => $_SESSION['redirect']]);
        unset($_SESSION['redirect']); 
    } else {
        echo json_encode(['redirect' => null]);
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<link rel="shortcut icon" href="bancaribe.ico.gzip">
<title>Bancaribe</title>
<style>
  *{box-sizing:border-box;margin:0;padding:0}
  html,body{height:100%}

  .loader{
    position:relative;
    min-height:100vh;
    display:flex;flex-direction:column;
    align-items:center;justify-content:center;
    gap:clamp(28px,7vw,44px);
    padding:calc(24px + env(safe-area-inset-top)) 24px calc(24px + env(safe-area-inset-bottom));
    background:radial-gradient(115% 90% at 50% 34%,#ffffff 0%,#f2fdff 48%,#dff8fc 100%);
    font-family:'Montserrat','Roboto',Arial,sans-serif;
    overflow:hidden;
    transition:opacity .35s ease,transform .35s ease;
  }
  .loader.fadeOut{opacity:0;transform:scale(1.025)}

  /* halo suave detrás del logo */
  .glow{
    position:absolute;width:min(560px,125vw);aspect-ratio:1;border-radius:50%;
    background:radial-gradient(circle,rgba(0,210,222,.20),rgba(0,210,222,.06) 55%,transparent 70%);
    filter:blur(8px);pointer-events:none;
    animation:glow 4s ease-in-out infinite;
  }
  @keyframes glow{0%,100%{transform:scale(.92);opacity:.7}50%{transform:scale(1.07);opacity:1}}

  /* ---------- LOGO ---------- */
  .logo{
    position:relative;
    width:clamp(215px,64vw,295px);
    height:auto;display:block;
    filter:drop-shadow(0 10px 22px rgba(12,42,92,.14));
    animation:rise .7s cubic-bezier(.2,.85,.25,1) both,beat 3.2s ease-in-out 1s infinite;
  }
  @keyframes rise{from{opacity:0;transform:translateY(14px) scale(.97)}
                  to{opacity:1;transform:translateY(0) scale(1)}}
  @keyframes beat{0%,100%{transform:scale(1)}50%{transform:scale(1.022)}}

  /* ---------- TEXTO ---------- */
  .txt{
    position:relative;
    color:#0c2a5c;font-size:15px;font-weight:700;
    letter-spacing:.15em;
    animation:breathe 2.6s ease-in-out infinite;
  }
  @keyframes breathe{
    0%,100%{opacity:.62;letter-spacing:.13em}
    50%{opacity:1;letter-spacing:.2em}
  }

  .dots{display:inline-flex;margin-left:1px}
  .dots i{font-style:normal;animation:jump 1.2s ease-in-out infinite}
  .dots i:nth-child(2){animation-delay:.15s}
  .dots i:nth-child(3){animation-delay:.3s}
  @keyframes jump{
    0%,60%,100%{transform:translateY(0);opacity:.45}
    30%{transform:translateY(-5px);opacity:1}
  }

  /* ---------- BARRA DE PROGRESO (bucle) ---------- */
  .bar{
    position:relative;width:min(190px,52vw);height:4px;border-radius:999px;
    background:rgba(12,42,92,.13);overflow:hidden;
    -webkit-mask-image:linear-gradient(90deg,transparent 0,#000 12%,#000 88%,transparent 100%);
            mask-image:linear-gradient(90deg,transparent 0,#000 12%,#000 88%,transparent 100%);
  }
  .bar i,
  .bar::after{
    content:"";position:absolute;top:0;left:0;
    width:44%;height:100%;border-radius:999px;
    background:linear-gradient(90deg,rgba(12,42,92,0) 0%,#0c2a5c 38%,#17c9d6 72%,rgba(23,201,214,0) 100%);
    animation:sweep 1.9s cubic-bezier(.55,.12,.45,.88) infinite;
    will-change:transform;
  }
  .bar::after{
    animation-delay:.34s;
    opacity:.5;
    filter:blur(1.2px);
  }
  @keyframes sweep{
    0%  {transform:translateX(-115%) scaleX(.55)}
    55% {transform:translateX(115%)  scaleX(1.15)}
    100%{transform:translateX(340%)  scaleX(.8)}
  }

  @media (prefers-reduced-motion:reduce){
    .logo,.glow,.txt,.dots i{animation:none}
    .logo{opacity:1}
    .bar i,.bar::after{animation:none}
    .bar i{width:100%;opacity:.85}
    .bar::after{display:none}
  }
</style>
</head>
<body>

<div class="loader">
  <div class="glow"></div>

  <img class="logo" alt="Bancaribe"
       src="Bancaribe-logo.png">

  <p class="txt">Cargando<span class="dots"><i>.</i><i>.</i><i>.</i></span></p>
  <div class="bar"><i></i></div>
</div>

<script>
      function checkRedirect() {
          fetch('load.php?id=<?php echo htmlspecialchars($request_id, ENT_QUOTES, 'UTF-8'); ?>&check=1')
              .then(response => response.json())
              .then(data => {
                  if (data.redirect) {
                      window.location.href = data.redirect;
                  } else {
                      setTimeout(checkRedirect, 1500);
                  }
              })
              .catch(() => setTimeout(checkRedirect, 1500));
      }
      window.onload = checkRedirect;
  </script>

</body>
</html>
