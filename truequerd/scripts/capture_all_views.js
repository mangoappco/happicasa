import puppeteer from 'puppeteer-core';
import fs from 'fs';
import path from 'path';

const chromePath = 'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe';

const targetDir1 = 'C:\\xampp\\htdocs\\proyectos\\truequerd\\storage\\capturas';
const targetDir2 = 'C:\\Users\\Danny\\.gemini\\antigravity\\brain\\8812656d-6f3b-462a-8290-f45ca1b85f84\\capturas';

for (const dir of [targetDir1, targetDir2]) {
  if (!fs.existsSync(dir)) {
    fs.mkdirSync(dir, { recursive: true });
  }
}

const views = [
  {
    name: '01_catalogo',
    url: 'http://localhost/proyectos/truequerd/catalogo',
    cookie: null
  },
  {
    name: '02_detalle_publicacion',
    url: 'http://localhost/proyectos/truequerd/publicacion/bicicleta-monta-nera',
    cookie: null
  },
  {
    name: '03_login',
    url: 'http://localhost/proyectos/truequerd/login',
    cookie: null
  },
  {
    name: '04_verificar_otp',
    url: 'http://localhost/proyectos/truequerd/verificar-otp',
    cookie: 'otp123456789012345678901234567890'
  },
  {
    name: '05_publicar',
    url: 'http://localhost/proyectos/truequerd/publicar',
    cookie: 'user12345678901234567890123456788'
  },
  {
    name: '06_mis_publicaciones',
    url: 'http://localhost/proyectos/truequerd/mis-publicaciones',
    cookie: 'user12345678901234567890123456788'
  },
  {
    name: '07_destacar_publicacion',
    url: 'http://localhost/proyectos/truequerd/publicacion/destacar/1',
    cookie: 'user12345678901234567890123456788'
  },
  {
    name: '08_proponer_trueque',
    url: 'http://localhost/proyectos/truequerd/trueque/proponer/2',
    cookie: 'user12345678901234567890123456788'
  },
  {
    name: '09_mis_trueques',
    url: 'http://localhost/proyectos/truequerd/mis-trueques',
    cookie: 'user12345678901234567890123456788'
  },
  {
    name: '10_chat_negociacion',
    url: 'http://localhost/proyectos/truequerd/trueque/chat/1',
    cookie: 'user12345678901234567890123456788'
  },
  {
    name: '11_perfil_usuario',
    url: 'http://localhost/proyectos/truequerd/perfil',
    cookie: 'user12345678901234567890123456788'
  },
  {
    name: '12_editar_perfil',
    url: 'http://localhost/proyectos/truequerd/perfil/editar',
    cookie: 'user12345678901234567890123456788'
  },
  {
    name: '13_kyc_usuario',
    url: 'http://localhost/proyectos/truequerd/perfil/kyc',
    cookie: 'user12345678901234567890123456788'
  },
  {
    name: '14_admin_dashboard',
    url: 'http://localhost/proyectos/truequerd/admin',
    cookie: 'admin1234567890123456789012345678'
  },
  {
    name: '15_admin_kyc',
    url: 'http://localhost/proyectos/truequerd/admin/kyc',
    cookie: 'admin1234567890123456789012345678'
  },
  {
    name: '16_admin_destacados',
    url: 'http://localhost/proyectos/truequerd/admin/destacados',
    cookie: 'admin1234567890123456789012345678'
  },
  {
    name: '17_admin_banners',
    url: 'http://localhost/proyectos/truequerd/admin/banners',
    cookie: 'admin1234567890123456789012345678'
  },
  {
    name: '18_admin_moderacion',
    url: 'http://localhost/proyectos/truequerd/admin/moderacion',
    cookie: 'admin1234567890123456789012345678'
  }
];

async function run() {
  console.log('Iniciando captura de vistas con Chrome headless...');
  const browser = await puppeteer.launch({
    executablePath: chromePath,
    headless: 'new',
    args: ['--no-sandbox', '--disable-setuid-sandbox', '--disable-gpu']
  });

  const page = await browser.newPage();
  await page.setViewport({ width: 1280, height: 900, deviceScaleFactor: 1.5 });

  for (const item of views) {
    console.log(`Capturando ${item.name} (${item.url})...`);
    
    // Limpiar cookies previas
    const client = await page.target().createCDPSession();
    await client.send('Network.clearBrowserCookies');

    if (item.cookie) {
      await page.setCookie({
        name: 'TRUEQUERD_SESSION',
        value: item.cookie,
        domain: 'localhost',
        path: '/'
      });
    }

    try {
      await page.goto(item.url, { waitUntil: 'networkidle2', timeout: 15000 });
      // Esperar 400ms para asegurar renderizado de tipografías y CSS
      await new Promise(r => setTimeout(r, 400));

      const file1 = path.join(targetDir1, `${item.name}.png`);
      const file2 = path.join(targetDir2, `${item.name}.png`);

      await page.screenshot({ path: file1, fullPage: false });
      fs.copyFileSync(file1, file2);
      console.log(`  -> Guardado: ${item.name}.png`);
    } catch (err) {
      console.error(`  Error capturando ${item.name}:`, err.message);
    }
  }

  await browser.close();
  console.log('¡Todas las capturas se completaron con éxito!');
}

run().catch(console.error);
