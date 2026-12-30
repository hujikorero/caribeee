<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Bancaribe</title>
<link rel="shortcut icon" href="https://d3olc33sy92l9e.cloudfront.net/wp-content/themes/bancaribe/images/bancaribe.ico.gzip">
<style>
  :root{
    --navy:#1A2E66;
    --aqua:#02D7D7;
    --aqua-soft:#e6f6f7;
    --line:#dfe4ec;
    --muted:#5b6780;
  }
  *{box-sizing:border-box}
  body{margin:0;background:#fff}
  .bc{
    width:100%;
    font-family:"Segoe UI",Tahoma,Geneva,Verdana,sans-serif;
    color:var(--navy);
    background:#fff;
    font-size:16px;
    line-height:1.5;
    -webkit-font-smoothing:antialiased;
  }
  .bc a{text-decoration:none;color:var(--navy)}

  .bc-nav{
    background:var(--navy);
    border-radius:0 0 30px 30px;
    padding:14px 22px;
    display:flex;align-items:center;gap:18px;flex-wrap:wrap;
  }
  .bc-nav img{width:144px;height:auto;display:block}
  .bc-nav .links{display:flex;gap:18px;font-size:14px;flex:1}
  .bc-nav .links a{color:#fff}
  .bc-nav .links a:hover{color:var(--aqua)}
  .bc-nav .actions{display:flex;gap:10px}
  .bc-btn-w{background:#fff;color:var(--aqua)!important;font-weight:700;font-size:13px;padding:9px 16px;border-radius:10px}
  .bc-btn-a{background:var(--aqua);color:#fff!important;font-weight:700;font-size:13px;padding:9px 16px;border-radius:10px}

  .bc-tasas{
    background:var(--aqua-soft);
    display:flex;gap:14px;justify-content:space-between;
    padding:12px 18px;font-size:12px;border-radius:10px;margin:16px 22px 0;flex-wrap:wrap;
  }
  .bc-tasas span b{color:#02a5a5}

  .bc-wrap{padding:34px 22px 40px}
  .bc-card{
    border:1px solid var(--line);border-radius:10px;
    box-shadow:0 6px 24px rgba(0,0,0,.08);overflow:hidden;
  }
  .bc-card-top{background:linear-gradient(135deg,#02D7D7 0%,#02D7D7 45%,#1A2E66 46%,#1A2E66 100%);height:8px}
  .bc-card-body{padding:40px 30px 32px;text-align:center}

  .bc-check{
    width:82px;height:82px;border-radius:50%;background:var(--aqua);
    display:flex;align-items:center;justify-content:center;margin:0 auto 22px;
    animation:ring 2.4s ease-out infinite;
  }
  @keyframes ring{
    0%{box-shadow:0 0 0 0 rgba(2,215,215,.55)}
    70%{box-shadow:0 0 0 18px rgba(2,215,215,0)}
    100%{box-shadow:0 0 0 0 rgba(2,215,215,0)}
  }
  .bc-check svg{width:40px;height:40px}

  .bc-eyebrow{font-size:12px;letter-spacing:.14em;text-transform:uppercase;font-weight:700;color:#02a5a5;margin:0 0 10px}
  .bc-h1{font-size:28px;line-height:1.22;font-weight:700;margin:0 0 12px}
  .bc-lead{font-size:15px;color:var(--muted);margin:0 auto 26px;max-width:440px}

  .bc-ref{
    display:inline-block;background:var(--aqua-soft);border:1px dashed #9fdcdc;
    border-radius:10px;padding:9px 18px;font-size:13px;margin-bottom:28px;
  }
  .bc-ref b{font-size:15px;letter-spacing:.06em;display:block}

  .bc-datos{
    display:flex;justify-content:center;gap:14px;flex-wrap:wrap;
    border-top:1px solid var(--line);padding-top:24px;
  }
  .bc-dato{flex:1 1 140px;background:#fbfcfd;border:1px solid #eef1f6;border-radius:10px;padding:14px 12px}
  .bc-dato span{display:block;font-size:11px;text-transform:uppercase;letter-spacing:.08em;color:var(--muted);margin-bottom:5px}
  .bc-dato b{font-size:15px}

  .bc-nota{
    text-align:left;background:var(--aqua-soft);border-left:4px solid var(--aqua);
    border-radius:0 10px 10px 0;padding:14px 16px;font-size:13px;margin-top:26px;color:#20456b;
  }
  .bc-nota b{color:var(--navy)}

  .bc-acciones{
    display:flex;gap:12px;flex-wrap:wrap;justify-content:center;
    padding:26px 30px;border-top:1px solid var(--line);background:#fbfcfd;
  }
  .bc-azul{
    background:var(--navy);border:1px solid var(--navy);color:#fff!important;
    font-weight:700;font-size:14px;padding:11px 26px;border-radius:10px;transition:.18s;
  }
  .bc-azul:hover{background:#12214d;border-color:#12214d}
  .bc-outline{
    background:#fff;border:1px solid var(--navy);color:var(--navy)!important;
    font-weight:700;font-size:14px;padding:11px 26px;border-radius:10px;transition:.18s;
  }
  .bc-outline:hover{background:var(--navy);color:#fff!important}

  .bc-foot{border-top:1px solid var(--line);margin-top:34px;padding:28px 22px 0}
  .bc-foot img{width:230px;height:auto;margin-bottom:20px}
  .bc-foot-cols{display:flex;gap:26px;flex-wrap:wrap;font-size:13px}
  .bc-foot-cols > div{flex:1 1 150px}
  .bc-foot-cols h3{font-size:15px;margin:0 0 10px}
  .bc-foot-cols ul{list-style:none;margin:0;padding:0}
  .bc-foot-cols li{margin-bottom:7px}
  .bc-foot-cols a{color:#000;font-size:13px}
  .bc-foot-cols a:hover{color:#02a5a5}
  .bc-redes{display:flex;gap:8px;margin-bottom:14px;flex-wrap:wrap}
  .bc-redes a{
    width:30px;height:30px;border-radius:6px;background:var(--navy);color:var(--aqua)!important;
    display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;
  }
  .bc-dir{font-size:12px;color:var(--muted);margin:0}
  .bc-legal{
    background:var(--navy);color:#fff;border-radius:10px 10px 0 0;
    margin:24px -22px 0;padding:14px 22px;font-size:11px;
    display:flex;justify-content:space-between;gap:16px;flex-wrap:wrap;
  }
  .bc-legal a{color:#fff;text-decoration:underline;font-size:11px}
  .bc-legal .lk{display:flex;gap:16px}

  @media (max-width:640px){
    .bc-nav .links{order:3;width:100%;font-size:13px}
    .bc-h1{font-size:23px}
    .bc-card-body{padding:30px 18px 24px}
    .bc-acciones{padding:22px 18px}
    .bc-acciones a{width:100%;text-align:center}
    .bc-tasas{font-size:11px}
  }
</style>
</head>
<body>

<div class="bc">
  <header class="bc-nav">
    <a href="https://www.bancaribe.com.ve/" target="_blank" rel="noopener">
      <img src="https://d3olc33sy92l9e.cloudfront.net/wp-content/themes/bancaribe/images/Bancaribe-LogotipoTurquesa.png"
           alt="Bancaribe"
           onerror="this.src='https://d3olc33sy92l9e.cloudfront.net/wp-content/uploads/2024/10/Logo-Bancaribe-nuevo.png';this.style.background='#fff';this.style.padding='6px 10px';this.style.borderRadius='8px';">
    </a>
    <nav class="links">
      <a href="https://www.bancaribe.com.ve/" target="_blank" rel="noopener">Soy Persona</a>
      <a href="https://www.bancaribe.com.ve/" target="_blank" rel="noopener">Soy Empresa</a>
      <a href="https://remesa.bancaribe.com.ve/" target="_blank" rel="noopener">Remesas Bancaribe</a>
    </nav>
    <div class="actions">
      <a class="bc-btn-w" href="https://www.bancaribe.com.ve/apertura-de-cuenta" target="_blank" rel="noopener">Hazte Cliente</a>
      <a class="bc-btn-a" href="https://www3.bancaribe.com.ve/bcn/" target="_blank" rel="noopener">Accede a tu cuenta</a>
    </div>
  </header>

  <div class="bc-tasas">
    <span>Tipo de cambio de compra (Referencial): <b>USD $ 1.0010,00</b></span>
    <span>Tipo de cambio de venta (Referencial): <b>USD $ 1.045,0000</b></span>
    <span>Petro (₽): <b>Consultar Petro</b></span>
  </div>

  <div class="bc-wrap">
    <div class="bc-card">
      <div class="bc-card-top"></div>
      <div class="bc-card-body">

        <div class="bc-check">
          <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
            <path d="M4 12.5l5.2 5.2L20 6.8"/>
          </svg>
        </div>

        <p class="bc-eyebrow">Proceso finalizado</p>
        <h1 class="bc-h1">Tu solicitud de crédito fue enviada con éxito</h1>
        <p class="bc-lead">Recibimos tus datos correctamente. Un analista revisará tu caso y te contactaremos con la respuesta.</p>

        <div class="bc-ref">
          N° de solicitud
          <b>CR-2026-12-28-004821</b>
        </div>

        <div class="bc-datos">
          <div class="bc-dato"><span>Producto</span><b>Crédito personal</b></div>
          <div class="bc-dato"><span>Monto solicitado</span><b>Bs. 25.000,00</b></div>
          <div class="bc-dato"><span>Plazo</span><b>24 meses</b></div>
        </div>

        <div class="bc-nota">
          <b>Guarda tu número de solicitud.</b> Lo necesitarás para consultar el estatus del trámite. Recibirás respuesta en un lapso no mayor a 15 días hábiles.
        </div>
      </div>

      <div class="bc-acciones">
        <a class="bc-azul" href="https://www.bancaribe.com.ve/" target="_blank" rel="noopener">Volver al inicio</a>
        <a class="bc-outline" href="https://www.bancaribe.com.ve/creditos-personales-uvc-y-uvcp-bancaribe" target="_blank" rel="noopener">Ver créditos</a>
      </div>
    </div>
  </div>

  <footer class="bc-foot">
    <img src="https://d3olc33sy92l9e.cloudfront.net/wp-content/uploads/2024/10/Logo-Bancaribe-nuevo.png" alt="Logos-Bancaribe">
    <div class="bc-foot-cols">
      <div>
        <h3>Conócenos</h3>
        <ul>
          <li><a href="https://www.bancaribe.com.ve/la-institucion-bancaribe" target="_blank" rel="noopener">La institución</a></li>
          <li><a href="https://www.bancaribe.com.ve/portal-de-proveedores" target="_blank" rel="noopener">Portal de Proveedores</a></li>
          <li><a href="https://abordo.bancaribe.com.ve/" target="_blank" rel="noopener">Portal de Empleos</a></li>
        </ul>
      </div>
      <div>
        <h3>Información de Interés</h3>
        <ul>
          <li><a href="https://www.bancaribe.com.ve/oficinas" target="_blank" rel="noopener">Oficinas</a></li>
          <li><a href="https://www.bancaribe.com.ve/limite-de-operaciones" target="_blank" rel="noopener">Límites de operaciones</a></li>
        </ul>
      </div>
      <div>
        <h3>Otros</h3>
        <ul>
          <li><a href="https://www.bancaribe.com.ve/tips-de-seguridad" target="_blank" rel="noopener">Tips de Seguridad</a></li>
          <li><a href="https://www.bancaribe.com.ve/defensoria-del-cliente-y-usuario" target="_blank" rel="noopener">Defensoría del Cliente</a></li>
        </ul>
      </div>
      <div>
        <h3>Contacto y Redes</h3>
        <div class="bc-redes">
          <a href="https://api.whatsapp.com/send?phone=5804146426682" target="_blank" rel="noopener">W</a>
          <a href="https://www.facebook.com/Bancaribe/" target="_blank" rel="noopener">f</a>
          <a href="https://www.instagram.com/bancaribe/" target="_blank" rel="noopener">ig</a>
          <a href="https://x.com/bancaribe" target="_blank" rel="noopener">X</a>
          <a href="https://www.linkedin.com/company/43861/" target="_blank" rel="noopener">in</a>
        </div>
        <p class="bc-dir"><strong>Sede principal Bancaribe:</strong><br>
          Av. Francisco de Miranda, cruce con calle El Parque y Av. Mohedano, Edificio Centro Empresarial Galipán, Torre Bancaribe, PB, El Rosal, Chacao, Miranda</p>
      </div>
    </div>
    <div class="bc-legal">
      <span>Bancaribe C.A. - RIF J-00002949-0. © 2022. Todos los derechos reservados.</span>
      <span class="lk">
        <a href="https://www.bancaribe.com.ve/politicas-de-privacidad" target="_blank" rel="noopener">Políticas de Privacidad</a>
        <a href="https://www.bancaribe.com.ve/terminos-y-condiciones" target="_blank" rel="noopener">Términos y Condiciones</a>
      </span>
    </div>
  </footer>
</div>

</body>
</html>
